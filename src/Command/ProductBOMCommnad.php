<?php

namespace App\Command;

use App\Service\OptimikService;
use Pimcore\Console\AbstractCommand;
use Pimcore\Model\DataObject\Product;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'optimik:fetch-bom',
    description: 'Fetching BOM for specific product from Optimik REST API',
)]
class ProductBOMCommnad extends AbstractCommand
{
    public function __construct(private readonly OptimikService $optimikService)
    {
        parent::__construct();
    }

    protected function configure()
    {
        $this->addArgument('product_id', InputArgument::OPTIONAL, "Product Id");
        $this->addOption("offset", "o", InputOption::VALUE_REQUIRED, "Offset");
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $id = (int)$input->getArgument('product_id');

        if($id)
        {
            $this->fetchProductBom($id);
            return Command::SUCCESS;
        }

        $offset = (int)$input->getOption('offset');

        $products = new Product\Listing();
        $products->setUnpublished(true);
        $products->setCondition("`ObjectType` IN ('ACTUAL', 'SKU')");
        $ids = $products->loadIdList();
        sort($ids);

        $ids = array_slice($ids, $offset);

        $TOTAL = count($ids);
        $i = 0;

        while($i<$TOTAL)
        {
            $this->fetchProductBom($ids[$i++]);
            $this->writeInfo("[~][$i / $TOTAL] #{$ids[$i]}");
        }

        return Command::SUCCESS;
    }

    private function fetchProductBom(int $id): void
    {
        if(!Product::getByID($id))
        {
            return;
        }

        $product = Product::getByID($id);

        try {

            $bom = $this->optimikService->getBOMForSku($product->getKey());

            if(!$bom)
            {
                return;
            }

            $product->setBOM($bom);
            $product->save(["versionNote" => "Update BOM from optimik"]);

            return;
        }
        catch(\Throwable $e)
        {
            $this->writeError($e->getMessage());
        }
    }
}
