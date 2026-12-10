<?php

namespace App\Service;

use Pimcore\Model\Asset;
use Pimcore\Model\DataObject\ClassDefinition\Data;
use Pimcore\Model\DataObject\Classificationstore;
use Pimcore\Model\DataObject\Classificationstore\KeyGroupRelation;
use Pimcore\Model\DataObject\Concrete;
use Pimcore\Model\DataObject\Data\AbstractQuantityValue;
use Pimcore\Model\DataObject\Data\ObjectMetadata;
use Pimcore\Model\DataObject\Product;
use Pimcore\Model\DataObject\ProductSet;
use Pimcore\Model\Element\ElementInterface;
use Pimcore\Tool;

/**
 * Dumps a ProductSet (with the full data of every product in it) to JSON,
 * e.g. as input for an LLM that writes product descriptions.
 */
class ProductSetJsonExporter
{
    /** Name of the advanced many-to-many object relation field on ProductSet. */
    private const SET_FIELD = 'Set';

    /** Column KEY (not label) of the quantity column in that relation. */
    private const QUANTITY_KEY = 'Quantity';

    /**
     * Fields that are NOT exported (case-insensitive).
     * Applies to ProductSet and Product fields, fields inside localized fields,
     * and classification store keys (matched by key name or key title).
     */
    private const SKIP_FIELDS = [
	'Mass',
'PackagesMass',
'PackagesVolume',
'PackageCount',
'SerieSize',
'LoadCarriers',
'WidthBruttoOBI',
'HeightBruttoOBI',
'LengthBruttoOBI',
'WidthNettoOBI',
'HeightNettoOBI',
'LengthNettoOBI',
'Quality',
'Groups',
'Pricing',
'EAN',
'CN',
'PKWIU',
'InStock',
'BaselinkerCatalog',
'BasePrice',
'Price',
'price_drop23',
'price_drop26',
'price_drop29',
'price_hurt32',
'price_sugerowana',
'price_dropeu3',
'price_dropeu12',
'price_dropeu17',
'price_hurteu20',
'price_base',
'price_catalog_pln',
'price_catalog_eur',
'price_custom_furnidea',
'price_custom_uptrend',
'price_custom_lomado',
'price_drop23',
'price_drop26',
'price_drop29',
'price_hurt32',
'price_sugerowana',
'price_dropeu3',
'price_dropeu12',
'price_dropeu17',
'price_hurteu20',
'price_new_base',
'price_new_catalog_pln',
'price_new_catalog_eur',
'price_base',
'price_catalog_pln',
'price_catalog_eur',
'price_custom_mirjan',
'price_custom_selsey',
'price_custom_furnidea',
'price_custom_uptrend',
'price_custom_lomado',
'price_custom_vente',
'price_drop23',
'price_drop26',
'price_drop29',
'price_hurt32',
'price_sugerowana',
'price_dropeu3',
'price_dropeu12',
'price_dropeu17',
'price_hurteu20',
'price_new_base',
'price_new_catalog_pln',
'price_new_catalog_eur',
'price_base',
'price_catalog_pln',
'price_catalog_eur',
'price_custom_mirjan',
'price_custom_selsey',
'price_custom_furnidea',
'price_custom_uptrend',
'price_custom_lomado',
'price_custom_vente',
'price_drop23',
'price_drop26',
'price_drop29',
'price_hurt32',
'price_sugerowana',
'price_dropeu3',
'price_dropeu12',
'price_dropeu17',
'price_hurteu20',
'price_new_base',
'price_new_catalog_pln',
'price_new_catalog_eur',
'price_base',
'price_catalog_pln',
'price_catalog_eur',
'price_custom_mirjan',
'price_custom_agata',
'price_custom_selsey',
'price_custom_furnidea',
'price_custom_uptrend',
'price_custom_lomado',
'price_custom_vente',
'price_drop23',
'price_drop26',
'price_drop29',
'price_hurt32',
'price_sugerowana',
'price_dropeu3',
'price_dropeu12',
'price_dropeu17',
'price_hurteu20',
'price_new_base',
'price_new_catalog_pln',
'price_new_catalog_eur',
'price_base',
'price_catalog_pln',
'price_catalog_eur',
'price_custom_furnidea',
'price_custom_uptrend',
'price_custom_lomado',
'price_drop23',
'price_drop26',
'price_drop29',
'price_hurt32',
'price_sugerowana',
'price_dropeu3',
'price_dropeu12',
'price_dropeu17',
'price_hurteu20',
'price_base',
'price_catalog_pln',
'price_catalog_eur',
'price_custom_mirjan',
'price_custom_selsey',
'price_custom_furnidea',
'price_custom_uptrend',
'price_custom_lomado',
'price_custom_vente',
'price_drop23',
'price_drop26',
'price_drop29',
'price_hurt32',
'price_sugerowana',
'price_dropeu3',
'price_dropeu12',
'price_dropeu17',
'price_hurteu20',
'price_new_base',
'price_new_catalog_pln',
'price_new_catalog_eur',
        'Desc1',
        'Desc2',
	'Desc3',
	'Desc4',
	'Status',
        'GPC',
'ps_megstyl_pl',
'ps_megstyl_pl_parent',
'ps_megstyl_pl_id',
'COO',
'Manufacturer',
'Suppliers',
'base',
'BOM',
'Barcode',
'MPN',
'KeyCopy',
'ObjectType',
'AccessorySets',
'OBI',
    ];

/** @var array<string, true> lower-cased SKIP_FIELDS for fast lookup */
    private array $skip;

    public function __construct()
    {
        $this->skip = array_fill_keys(array_map('mb_strtolower', self::SKIP_FIELDS), true);
    }

    /** Classes this exporter can handle (used by the controller, command and admin button). */
    public static function supports(mixed $object): bool
    {
        return $object instanceof ProductSet || $object instanceof Product;
    }

    public function toJson(Product|ProductSet $object, ?array $languages = null): string
    {
        return json_encode(
            $this->export($object, $languages),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
    }

    public function export(Product|ProductSet $object, ?array $languages = null): array
    {
        $languages ??= Tool::getValidLanguages();

        $data = $object instanceof ProductSet
            ? $this->exportProductSet($object, $languages)
            : $this->normalizeObject($object, $languages);

        // Tell the LLM whether it is describing a single product or a set.
        return ['class' => $object->getClassName()] + $data;
    }

    private function exportProductSet(ProductSet $productSet, array $languages): array
    {
        // All ProductSet fields except the relation itself ...
        $data = $this->normalizeObject($productSet, $languages, [self::SET_FIELD]);

        // ... plus every product in the set with its quantity.
        $data['products'] = [];
        foreach ($productSet->get(self::SET_FIELD) ?? [] as $item) {
            /** @var ObjectMetadata $item */
            $product = $item->getObject();
            if (!$product instanceof Product) {
                continue;
            }

            $data['products'][] = [
                'quantity' => $item->getData()[self::QUANTITY_KEY] ?? null,
                'product'  => $this->normalizeObject($product, $languages),
            ];
        }

        return $data;
    }

    /**
     * Generic dump of all data fields of an object, driven by its class definition.
     * Empty values are left out to keep the LLM prompt short.
     */
    private function normalizeObject(Concrete $object, array $languages, array $extraSkip = []): array
    {
        $data = [
            'id'  => $object->getId(),
            'key' => $object->getKey(),
        ];

        foreach ($object->getClass()->getFieldDefinitions() as $name => $fieldDefinition) {
            if ($this->isSkipped($name) || in_array($name, $extraSkip, true)) {
                continue;
            }

            // Localized fields: ["name" => ["en" => "...", "pl" => "..."]]
            if ($fieldDefinition instanceof Data\Localizedfields) {
                foreach ($fieldDefinition->getFieldDefinitions() as $localizedName => $localizedDefinition) {
                    if ($this->isSkipped($localizedName)) {
                        continue;
                    }
                    foreach ($languages as $language) {
                        $value = $this->normalizeFieldValue($object->get($localizedName, $language), $localizedDefinition);
                        if (!$this->isEmpty($value)) {
                            $data[$localizedName][$language] = $value;
                        }
                    }
                }
                continue;
            }

            // Classification store: flat ["Key title" => value] list
            if ($fieldDefinition instanceof Data\Classificationstore) {
                $parameters = $this->normalizeClassificationStore($object, $fieldDefinition, $languages);
                if ($parameters !== []) {
                    $data[$name] = $parameters;
                }
                continue;
            }

            $value = $this->normalizeFieldValue($object->get($name), $fieldDefinition);
            if (!$this->isEmpty($value)) {
                $data[$name] = $value;
            }
        }

        return $data;
    }

    /**
     * Returns all filled keys of all active groups as a flat list:
     *   non-localized store: ["Colour" => "Red", "Weight" => "1.2 kg"]
     *   localized store:     ["Colour" => ["pl" => "Czerwony", "en" => "Red"]]
     * Labels are the key titles (falling back to key names), ordered as in the group.
     */
    private function normalizeClassificationStore(Concrete $object, Data\Classificationstore $fieldDefinition, array $languages): array
    {
        $store = $object->get($fieldDefinition->getName());
        if (!$store instanceof Classificationstore) {
            return [];
        }

        $storeLanguages = $fieldDefinition->isLocalized() ? $languages : ['default'];
        $result = [];

        // Includes groups activated on parent objects when inheritance is on.
        foreach ($fieldDefinition->recursiveGetActiveGroupsIds($object) as $groupId => $active) {
            if (!$active) {
                continue;
            }

            $relations = new KeyGroupRelation\Listing();
            $relations->setCondition('groupId = ?', [$groupId]);
            $relations->setOrderKey('sorter');

            foreach ($relations->load() as $relation) {
                // The relation has no title; it lives on the key config (cached by Pimcore).
                $keyConfig = Classificationstore\KeyConfig::getById($relation->getKeyId());
                if (!$keyConfig instanceof Classificationstore\KeyConfig) {
                    continue;
                }

                $keyName = $keyConfig->getName();
                $label = $keyConfig->getTitle() ?: $keyName;
                if ($this->isSkipped($keyName) || $this->isSkipped($label)) {
                    continue;
                }

                // Field definition of the key (select, numeric, quantity value, ...), used to resolve option labels.
                $keyDefinition = Classificationstore\Service::getFieldDefinitionFromKeyConfig($keyConfig);

                foreach ($storeLanguages as $language) {
                    $value = $this->normalizeFieldValue(
                        $store->getLocalizedKeyValue($groupId, $relation->getKeyId(), $language),
                        $keyDefinition
                    );
                    if ($this->isEmpty($value)) {
                        continue;
                    }

                    if ($fieldDefinition->isLocalized()) {
                        $result[$label][$language] = $value;
                    } else {
                        $result[$label] = $value;
                    }
                }
            }
        }

        return $result;
    }

    /**
     * Like normalizeValue(), but replaces stored select/multiselect values with their
     * human-readable labels, which give the LLM much better input.
     */
    private function normalizeFieldValue(mixed $value, ?Data $definition): mixed
    {
        if ($value !== null && ($definition instanceof Data\Select || $definition instanceof Data\Multiselect)) {
            // Options are stored as [['key' => 'Label', 'value' => 'stored_value'], ...]
            $labels = array_column($definition->getOptions() ?? [], 'key', 'value');
            $value = is_array($value)
                ? array_map(fn (mixed $v) => $labels[$v] ?? $v, $value)
                : ($labels[$value] ?? $value);
        }

        return $this->normalizeValue($value);
    }

    /**
     * Turns a Pimcore field value into something json_encode can handle.
     */
    private function normalizeValue(mixed $value): mixed
    {
        return match (true) {
            $value === null, is_scalar($value)        => $value,
            $value instanceof \DateTimeInterface      => $value->format('Y-m-d'),
            $value instanceof AbstractQuantityValue   => (string) $value,       // e.g. "12 kg"
            $value instanceof Asset                   => null,                  // images etc. are useless for text generation
            $value instanceof ObjectMetadata          => ['object' => $value->getObject()?->getFullPath()] + $value->getData(),
            $value instanceof ElementInterface        => $value->getFullPath(), // other relations: just a readable reference
            is_array($value)                          => array_filter(
                array_map(fn (mixed $v) => $this->normalizeValue($v), $value),
                fn (mixed $v) => !$this->isEmpty($v)
            ),
            $value instanceof \Stringable             => (string) $value,
            default                                   => null,                  // field collections, bricks, etc. not handled
        };
    }

    private function isSkipped(string $name): bool
    {
        return isset($this->skip[mb_strtolower($name)]);
    }

    private function isEmpty(mixed $value): bool
    {
        return $value === null || $value === '' || $value === [];
    }
}
