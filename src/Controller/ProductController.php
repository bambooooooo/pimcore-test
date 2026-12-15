<?php

namespace App\Controller;

use App\Service\OptimikService;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Pimcore\Bundle\WebToPrintBundle\Processor;
use Pimcore\Controller\FrontendController;
use Pimcore\Model\DataObject;
use Pimcore\Model\DataObject\Concrete;
use Pimcore\Model\DataObject\Accessory;
use Pimcore\Model\DataObject\Data\BlockElement;
use Pimcore\Model\DataObject\Data\ObjectMetadata;
use Pimcore\Model\DataObject\Product;
use Pimcore\Model\DataObject\ProductSet;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use App\Service\ProductSetJsonExporter;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[Route('/products', name: 'products')]
class ProductController extends FrontendController
{
    public function __construct(private readonly OptimikService $optimikService)
    {

    }

    #[Route('/baselinker/{id}', name: '_baselinkerid')]
    public function defaultAction(Request $request): Response
    {
        $id = (int)$request->get('id');

        $obj = Dataobject::getByID($id);

        if(!$obj)
        {
            return new Response("Product or ProductSet not found", Response::HTTP_NOT_FOUND);
        }

        if($obj instanceof Product || $obj instanceof ProductSet)
        {
            $data = [];
            foreach ($obj->getBaselinkerCatalog() as $li)
            {
                /** @var DataObject\BaselinkerCatalog $catalog */
                $catalog = $li->getElement();

                $data[] = [
                    'catalogId' => $catalog->getCatalogId(),
                    'productId' => (int)$li->getProductId(),
                    'kind' => ($obj instanceof Product) ? "product" : "set",
                ];
            }

            return new JsonResponse($data);
        }

        return new Response("Object type is not supported", Response::HTTP_BAD_REQUEST);
    }

    #[Route('/accessory/{id}', name: '_update_accessory', methods: ['POST'])]
    public function updateProductAccessoryAction(Request $request): Response
    {
        DataObject::setHideUnpublished(false);
        $id = (int)$request->get('id');
        $items = json_decode($request->getContent(), true)['items'];

        if(!Product::getByID($id))
        {
            return new Response("Product not found", Response::HTTP_NOT_FOUND);
        }

        $product = Product::getByID($id);
        $relations = [];

	foreach($items as $item)
        {
            $id = $item['id'];

	    // if 7539 (KN) then add 7495 (A1) x1
	    // always.
	    if($id == 7539) {
		$items[] = [
			"id" => 7495,
			"count" => 1
		];
	    }
	}

        foreach($items as $item)
        {
            $id = $item['id'];
            $count = $item['count'];

            if(!Accessory::getByID($id))
            {
                return new Response("Accessory with id={$id} not found", Response::HTTP_NOT_FOUND);
            }

            $acc = Accessory::getById($id);

            $g = $acc->getSupplier()?->getId() ?? 0;
            $g = $g . "-" . $acc->getSetContent() ?? 0;

                $relation = new ObjectMetadata('AccessorySets', ['Quantity'], DataObject::getById($id));
                $relation->setQuantity((int)$count);
                $relations[$g][] = $relation;
            }

            $accSets = [];

            foreach($relations as $supplierId => $supplierRelations)
            {
            $data = [
                "Content" => new BlockElement('Content', 'select', null),
                "Length" => new BlockElement('Length', 'quantityvalue', new DataObject\Data\QuantityValue(null, DataObject\QuantityValue\Unit::getById('mm'))),
                "Width" => new BlockElement('Width', 'quantityvalue', new DataObject\Data\QuantityValue(null, DataObject\QuantityValue\Unit::getById('mm'))),
                "Height" => new BlockElement('Height', 'quantityvalue', new DataObject\Data\QuantityValue(null, DataObject\QuantityValue\Unit::getById('mm'))),
                "Set" => new BlockElement('Set', 'advancedManyToManyRelation', $supplierRelations),
            ];

            $accSets[] = $data;
        }

        $product->setAccessorySets($accSets);
        $product->save(["skip" => "Update accessory list"]);

        return new Response("Ok", Response::HTTP_OK);
    }

    #[Route("/fillments/{id}", name: '_fillments', methods: ['GET'])]
    public function productPackagesFillmentAction(Request $request): Response
    {
        DataObject::setHideUnpublished(false);

        $id = (int)$request->get('id');

        if(!Product::getByID($id))
        {
            return new Response("Product not found", Response::HTTP_NOT_FOUND);
        }

        $product = Product::getByID($id);

        $data = [];

        foreach($product->getPackages() as $lip)
        {
            /** @var DataObject\Package $p */
            $p = $lip->getElement();

            foreach($p->getFillment() as $fillmentGroup)
            {
                $material = $fillmentGroup["Material"]->getData();
                preg_match("/Plaster miodu - oczko (\d+) mm/i", $material, $matches);
                $type = isset($matches[1]) ? (int)$matches[1] : null;

                $thickness = (int)$fillmentGroup["Thickness"]->getData()->getValue();

                foreach($fillmentGroup["Elements"]->getData() as $fill)
                {
                    $data[] = [
                        'packageId' => $p->getId(),
                        'packageSku' => $p->getKey(),
                        'material' => $material,
                        'length' => (int)$fill[0],
                        'width' => (int)$fill[1],
                        'thickness' => (int)$thickness,
                        'type' => $type,
                        'count' => (int)$fill[2] * (int)$lip->getQuantity(),
                    ];
                }

            }
        }

        usort($data, function($a, $b) {
            return ($a['type'] <=> $b['type'])
                ?: ($a['thickness'] <=> $b['thickness'])
                ?: ($a['length'] <=> $b['length'])
                ?: ($a['width'] <=> $b['width']);
        });

        $spreadsheet = new SpreadSheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle($product->getKey());
        $sheet->setCellValue('A1', '#');
        $sheet->setCellValue('B1', 'Materiał');
        $sheet->setCellValue('C1', 'Długość');
        $sheet->setCellValue('D1', 'Szerokość');
        $sheet->setCellValue('E1', 'Grubość');
        $sheet->setCellValue('F1', 'Rozmiar oczka');
        $sheet->setCellValue('G1', 'Ilość');

        $i = 2;
        foreach($data as $row)
        {
            $sheet->setCellValue("A$i", $i - 1);
            $sheet->setCellValue("B$i", $row['material']);
            $sheet->setCellValue("C$i", $row['length']);
            $sheet->setCellValue("D$i", $row['width']);
            $sheet->setCellValue("E$i", $row['thickness']);
            $sheet->setCellValue("F$i", $row['type']);
            $sheet->setCellValue("G$i", $row['count']);

            $i++;
        }

        for ($j=0; $j<8; $j++)
        {
            $sheet->getColumnDimension(chr(833 + $j))->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        $fileName = $product->getKey() . '.xlsx';

        $response = new Response();
        $response->headers->set('Content-Type', 'application/vnd.ms-excel');
        $response->headers->set('Content-Disposition', 'attachment;filename="' . $fileName . '"');

        ob_start();
        $writer->save('php://output');
        $response->setContent(ob_get_clean());

        return $response;
    }

    #[Route("/bom/{id}", name: '_bom', methods: ['GET'])]
    public function fetchProductBOMFromOptimik(Request $request)
    {
        $id = (int)$request->get('id');

        if(!Product::getByID($id))
        {
            return new Response("Product not found", Response::HTTP_NOT_FOUND);
        }

        $product = Product::getByID($id);

        $bom = $this->optimikService->getBOMForSku($product->getKey());

        if(!$bom)
        {
            return new Response("Product not found", Response::HTTP_NO_CONTENT);
        }

        try {

            $product->setBOM($bom);
            $product->save(["versionNote" => "Update BOM from optimik"]);

            return new Response("Ok.", Response::HTTP_OK);
        }
        catch(\Exception $e)
        {
            return new Response($e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    private const ALLOWED_FIELDS = [
        'Code', 'Description', 'Material', 'MaterialVendor', 'MaterialName',
        'Length', 'Width', 'Quantity', 'Price', 'Grain', 'Mass',
        'BorderTop', 'BorderRight', 'BorderBottom', 'BorderLeft',
        'extra1Name', 'extra1Value', 'extra2Name', 'extra2Value',
    ];

    private const NUMERIC_FIELDS = ['Length', 'Width', 'Quantity', 'Price', 'Mass'];

    private const BORDER_FIELDS = ['BorderTop', 'BorderRight', 'BorderBottom', 'BorderLeft'];

    /**
     * Extra fields from the HTML forms: form field name => label printed in the PDF.
     * Order here = order in the PDF header. Add a line for each new form field
     * (for "name[]" fields use the name without "[]").
     */
    private const EXTRA_FIELDS = [
        'customer' => 'Klient',
        'orderNumber' => 'Nr reklamacji',
        'deliveryDate' => 'Termin realizacji',
        'orderExternalNumber' => 'Nr zewnętrzny reklamacji',
        'orderValue' => 'Wartość netto reklamacji',
        'board' => 'Płyta / dekor',
        'options' => 'Usługi',
        'notes' => 'Uwagi',
        'cnc' => 'Sekcja CNC',
        'packing' => 'Sekcja pakowanie'
    ];

    #[Route("/bom/{id}/pdf", name: '_claim', methods: ['POST'])]
    public function claimRenderPdf(Request $request): Response
    {
        $id = (int)$request->get('id');
        $product = Product::getByID($id);

        if(!$product)
        {
            return new Response("Product not found", Response::HTTP_NOT_FOUND);
        }

        $payload = $request->toArray();

        $columns = $this->sanitizeColumns($payload['columns'] ?? []);
        $rows = $this->sanitizeRows($payload['rows'] ?? [], $columns);
        $extraFields = $this->sanitizeExtraFields($payload['fields'] ?? []);

        $extraFields['Id produktu'] = [
            'name' => 'product_id',
            'label' => 'Id produktu',
            'value' => $product->getId()
        ];
        $extraFields['Kod produktu'] = [
            'name' => 'product_code',
            'label' => 'Kod produktu',
            'value' => $product->getKey()
        ];
        $extraFields['Nazwa produktu'] = [
            'name' => 'product_name',
            'label' => 'Nazwa produktu',
            'value' => $product->getName('pl')
        ];

        $cncSection = array_key_exists('cnc', $payload['fields']);
        $packingSection =  array_key_exists('packing', $payload['fields']);

        if ($columns === [] || $rows === []) {
            throw new BadRequestHttpException('Nothing to print.');
        }

        $totals = [
            'Quantity' => array_sum(array_map(static fn (array $r) => (float) ($r['Quantity'] ?? 0), $rows)),
            'Price' => round(array_sum(array_map(static fn (array $r) => (float) ($r['Price'] ?? 0), $rows)), 2),
            'Mass' => round(array_sum(array_map(static fn (array $r) => (float) ($r['Mass'] ?? 0), $rows)), 2),
        ];

        $data = [];
        foreach($rows as $row)
        {
            $material = $row['Material'];
            $vendor = $row['MaterialVendor'];

            $data[$vendor][$material][] = $row;
        }

        // Border preview in the PDF, shown when the border columns were sent
        $showPreview = array_intersect(self::BORDER_FIELDS, array_column($columns, 'field')) !== [];
        $html = $this->renderView('factory/pdf/claim.html.twig', [
            'id' => $id,
            'columns' => $columns,
            'rows' => $rows,
            'data' => $data,
            'extraFields' => $extraFields,
            'totals' => $totals,
            'numericFields' => self::NUMERIC_FIELDS,
            'showPreview' => $showPreview,
            'product' => $product,
            'showCncSection' => $cncSection,
            'showPackingSection' => $packingSection
        ]);



        $processor = Processor::getInstance();
        $pdf = $processor->getPdfFromString($html);


        return new Response($pdf, Response::HTTP_OK, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => HeaderUtils::makeDisposition(HeaderUtils::DISPOSITION_ATTACHMENT, "Reklamacja-" . $id . ".pdf"),
            'Cache-Control' => 'no-store',
        ]);
    }

    #[Route(
        '/llm-json/{id}',
        name: '_llm_json',
        requirements: ['id' => '\d+'],
        methods: ['GET']
    )]
    public function llmJson(int $id, Request $request, ProductSetJsonExporter $exporter): JsonResponse
    {
        $object = Concrete::getById($id);
        if (!ProductSetJsonExporter::supports($object)) {
            throw new NotFoundHttpException(sprintf('No Product or ProductSet with ID %d.', $id));
        }

        $languages = array_filter(array_map('trim', explode(',', (string) $request->query->get('lang', ''))));

        // Inheritance is off in the admin context by default; enable it only for this export.
        $json = DataObject\Service::useInheritedValues(
            true,
            fn () => $exporter->toJson($object, $languages ?: null)
        );

        $response = new JsonResponse($json, 200, [], true);

        if ($request->query->getBoolean('download')) {
            $response->headers->set('Content-Disposition', $response->headers->makeDisposition(
                ResponseHeaderBag::DISPOSITION_ATTACHMENT,
                sprintf('%d.json', $id)
            ));
        }

        return $response;
    }

    /**
     * Keeps only whitelisted fields, flattens arrays (checkbox groups) to "a, b, c",
     * drops empty values.
     *
     * @return list<array{name: string, label: string, value: string}>
     */
    private function sanitizeExtraFields(mixed $fields): array
    {
        if (!\is_array($fields)) {
            return [];
        }

        $result = [];
        foreach (self::EXTRA_FIELDS as $name => $label) {
            $value = $fields[$name] ?? null;

            if (\is_array($value)) {
                $value = implode(', ', array_filter(
                    array_map(static fn ($v) => \is_scalar($v) ? trim((string) $v) : '', $value),
                    static fn (string $v) => $v !== '',
                ));
            } elseif (\is_scalar($value)) {
                $value = trim((string) $value);
            } else {
                $value = '';
            }

            if ($value === '') {
                continue;
            }

            $result[] = [
                'name' => $name,
                'label' => $label,
                'value' => mb_substr($value, 0, 2000),
            ];
        }

        return $result;
    }

    /** @return list<array{field: string, title: string}> */
    private function sanitizeColumns(mixed $columns): array
    {
        if (!\is_array($columns)) {
            return [];
        }

        $result = [];
        foreach ($columns as $col) {
            $field = \is_array($col) ? ($col['field'] ?? null) : null;
            if (!\in_array($field, self::ALLOWED_FIELDS, true)) {
                continue;
            }
            $result[] = [
                'field' => $field,
                'title' => mb_substr((string) ($col['title'] ?? $field), 0, 50),
            ];
        }

        return $result;
    }

    /**
     * @param list<array{field: string, title: string}> $columns
     *
     * @return list<array<string, scalar|null>>
     */
    private function sanitizeRows(mixed $rows, array $columns): array
    {
        if (!\is_array($rows)) {
            return [];
        }

        // Keep border fields even when not listed as columns, the preview needs them
        $fields = array_unique([...array_column($columns, 'field'), ...self::BORDER_FIELDS]);

        $result = [];
        foreach (\array_slice($rows, 0, 2000) as $row) {
            if (!\is_array($row)) {
                continue;
            }
            $clean = [];
            foreach ($fields as $field) {
                $value = $row[$field] ?? null;
                $clean[$field] = \is_scalar($value) || $value === null ? $value : null;
            }
            $result[] = $clean;
        }

        return $result;
    }
}
