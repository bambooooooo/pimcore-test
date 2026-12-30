<?php

/**
 * Inheritance: yes
 * Variants: no
 * Title: Produkt
 * Towar, który można sprzedać
 *
 * Fields Summary:
 * - localizedfields [localizedfields]
 * -- Name [input]
 * -- Summary [wysiwyg]
 * -- Infographics [imageGallery]
 * -- Desc1 [wysiwyg]
 * -- Desc2 [wysiwyg]
 * -- Desc3 [wysiwyg]
 * -- Desc4 [wysiwyg]
 * - Group [manyToOneRelation]
 * - Model [input]
 * - Width [quantityValue]
 * - Height [quantityValue]
 * - Depth [quantityValue]
 * - Mass [quantityValue]
 * - COO [country]
 * - CN [input]
 * - GPC [input]
 * - PKWIU [input]
 * - Manufacturer [manyToOneRelation]
 * - Suppliers [manyToManyRelation]
 * - Serie [manyToOneRelation]
 * - Groups [manyToManyObjectRelation]
 * - Parameters [classificationstore]
 * - ParametersAllegro [classificationstore]
 * - GoogleCategory [select]
 * - base [quantityValue]
 * - price_purchase [quantityValue]
 * - price_base [quantityValue]
 * - price_catalog_pln [quantityValue]
 * - price_catalog_eur [quantityValue]
 * - price_custom_cama [quantityValue]
 * - price_custom_mirjan [quantityValue]
 * - price_custom_agata [quantityValue]
 * - price_custom_selsey [quantityValue]
 * - price_custom_lectus [quantityValue]
 * - price_custom_furnidea [quantityValue]
 * - price_custom_bogart [quantityValue]
 * - price_custom_uptrend [quantityValue]
 * - price_custom_bromarkt [quantityValue]
 * - price_custom_lomado [quantityValue]
 * - price_custom_vente [quantityValue]
 * - price_custom_meubella [quantityValue]
 * - price_custom_badplaats [quantityValue]
 * - price_drop23 [quantityValue]
 * - price_drop26 [quantityValue]
 * - price_drop29 [quantityValue]
 * - price_hurt32 [quantityValue]
 * - price_sugerowana [quantityValue]
 * - price_dropeu3 [quantityValue]
 * - price_dropeu12 [quantityValue]
 * - price_dropeu17 [quantityValue]
 * - price_hurteu20 [quantityValue]
 * - price_new_purchase [quantityValue]
 * - date_price_new_purchase [date]
 * - price_new_base [quantityValue]
 * - date_price_new_base [date]
 * - price_new_catalog_pln [quantityValue]
 * - date_price_new_catalog_pln [date]
 * - price_new_catalog_eur [quantityValue]
 * - date_price_new_catalog_eur [date]
 * - price_new_custom_cama [quantityValue]
 * - date_price_new_custom_cama [date]
 * - price_new_custom_mirjan [quantityValue]
 * - date_price_new_custom_mirjan [date]
 * - price_new_custom_agata [quantityValue]
 * - date_price_new_custom_agata [date]
 * - price_new_custom_selsey [quantityValue]
 * - date_price_new_custom_selsey [date]
 * - price_new_custom_lectus [quantityValue]
 * - date_price_new_custom_lectus [date]
 * - price_new_custom_furnidea [quantityValue]
 * - date_price_new_custom_furnidea [date]
 * - price_new_custom_bogart [quantityValue]
 * - date_price_new_custom_bogart [date]
 * - price_new_custom_uptrend [quantityValue]
 * - date_price_new_custom_uptrend [date]
 * - price_new_custom_bromarkt [quantityValue]
 * - date_price_new_custom_bromarkt [date]
 * - price_new_custom_lomado [quantityValue]
 * - date_price_new_custom_lomado [date]
 * - price_new_custom_vente [quantityValue]
 * - date_price_new_custom_vente [date]
 * - price_new_custom_meubella [quantityValue]
 * - date_price_new_custom_meubella [date]
 * - price_new_custom_badplaats [quantityValue]
 * - date_price_new_custom_badplaats [date]
 * - Images [imageGallery]
 * - Photos [imageGallery]
 * - Video [video]
 * - Packages [advancedManyToManyObjectRelation]
 * - PackageCount [numeric]
 * - PackagesMass [quantityValue]
 * - PackagesVolume [quantityValue]
 * - SerieSize [numeric]
 * - LoadCarriers [manyToManyRelation]
 * - WidthBruttoOBI [quantityValue]
 * - HeightBruttoOBI [quantityValue]
 * - LengthBruttoOBI [quantityValue]
 * - PackingDetails [imageGallery]
 * - AccessorySets [block]
 * -- Content [select]
 * -- Length [quantityValue]
 * -- Width [quantityValue]
 * -- Height [quantityValue]
 * -- Set [advancedManyToManyObjectRelation]
 * - BOM [table]
 * - SkipperCNC [manyToManyRelation]
 * - SkipperCNC2 [manyToManyRelation]
 * - MasterCNC [manyToManyRelation]
 * - MasterCNC2 [manyToManyRelation]
 * - Quality [calculatedValue]
 * - Description [fieldcollections]
 * - Drawing [image]
 * - Barcode [input]
 * - Codes [objectbricks]
 * - Documents [manyToManyRelation]
 * - Instruction [manyToOneRelation]
 * - InstructionUS [manyToOneRelation]
 * - CE [checkbox]
 * - WEEE [checkbox]
 * - ROHS [checkbox]
 * - ps_megstyl_pl [booleanSelect]
 * - ps_megstyl_pl_parent [manyToOneRelation]
 * - ps_megstyl_pl_id [numeric]
 * - sgt [checkbox]
 * - BaselinkerCatalog [advancedManyToManyObjectRelation]
 * - OBI [select]
 * - OptimikExportSku [input]
 * - OptimikExportSerieSize [numeric]
 * - BasePrice [quantityValue]
 * - Price [advancedManyToManyObjectRelation]
 * - Pricing [advancedManyToManyObjectRelation]
 * - Image [image]
 * - Ean [input]
 * - MPN [input]
 * - KeyCopy [input]
 * - ImagesModel [imageGallery]
 * - Model3DStep [manyToOneRelation]
 * - Status [select]
 * - ObjectType [select]
 * - InStock [calculatedValue]
 */

return \Pimcore\Model\DataObject\ClassDefinition::__set_state(array(
   'dao' => NULL,
   'id' => 'Product',
   'name' => 'Product',
   'title' => 'Produkt',
   'description' => 'Towar, który można sprzedać',
   'creationDate' => NULL,
   'modificationDate' => 1798624716,
   'userOwner' => 2,
   'userModification' => 2,
   'parentClass' => '',
   'implementsInterfaces' => '\\App\\Model\\Interface\\StockInterface',
   'listingParentClass' => '',
   'useTraits' => '\\App\\Traits\\StockTrait',
   'listingUseTraits' => '',
   'encryption' => false,
   'encryptedTables' => 
  array (
  ),
   'allowInherit' => true,
   'allowVariants' => false,
   'showVariants' => false,
   'layoutDefinitions' => 
  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
     'name' => 'pimcore_root',
     'type' => NULL,
     'region' => NULL,
     'title' => NULL,
     'width' => 0,
     'height' => 0,
     'collapsible' => false,
     'collapsed' => false,
     'bodyStyle' => NULL,
     'datatype' => 'layout',
     'children' => 
    array (
      0 => 
      \Pimcore\Model\DataObject\ClassDefinition\Layout\Region::__set_state(array(
         'name' => 'Layout',
         'type' => NULL,
         'region' => NULL,
         'title' => '',
         'width' => 0,
         'height' => 0,
         'collapsible' => false,
         'collapsed' => false,
         'bodyStyle' => '',
         'datatype' => 'layout',
         'children' => 
        array (
          0 => 
          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
             'name' => 'Layout',
             'type' => NULL,
             'region' => 'center',
             'title' => '',
             'width' => '',
             'height' => '',
             'collapsible' => false,
             'collapsed' => false,
             'bodyStyle' => '',
             'datatype' => 'layout',
             'children' => 
            array (
              0 => 
              \Pimcore\Model\DataObject\ClassDefinition\Layout\Tabpanel::__set_state(array(
                 'name' => 'Layout',
                 'type' => NULL,
                 'region' => NULL,
                 'title' => '',
                 'width' => '',
                 'height' => '',
                 'collapsible' => false,
                 'collapsed' => false,
                 'bodyStyle' => '',
                 'datatype' => 'layout',
                 'children' => 
                array (
                  0 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'System',
                     'type' => NULL,
                     'region' => '',
                     'title' => 'System',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Localizedfields::__set_state(array(
                         'name' => 'localizedfields',
                         'title' => '',
                         'tooltip' => NULL,
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => NULL,
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => true,
                         'visibleSearch' => true,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'children' => 
                        array (
                          0 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
                             'name' => 'Name',
                             'title' => 'Name',
                             'tooltip' => 'Nazwa

Pełna nazwa produktu. Nazwa w językach obcych tłumaczona jest automatycznie w momencie publikacji produktu.',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => '',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => true,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'defaultValue' => NULL,
                             'columnLength' => 100,
                             'regex' => '',
                             'regexFlags' => 
                            array (
                            ),
                             'unique' => false,
                             'showCharCount' => true,
                             'width' => 520,
                             'defaultValueGenerator' => '',
                          )),
                          1 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\Wysiwyg::__set_state(array(
                             'name' => 'Summary',
                             'title' => 'Summary',
                             'tooltip' => 'Podsumowanie produktu

Zwykle zwarty, techniczny opis z najważniejszymi parametrami

Rozważyć opcję automatycznego generowania po uzupełnieniu wymaganych danych',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => '',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'toolbarConfig' => '',
                             'excludeFromSearchIndex' => false,
                             'maxCharacters' => '',
                             'height' => '',
                             'width' => '',
                          )),
                        ),
                         'region' => NULL,
                         'layout' => NULL,
                         'maxTabs' => NULL,
                         'border' => false,
                         'provideSplitView' => false,
                         'tabPosition' => 'top',
                         'hideLabelsWhenTabsReached' => NULL,
                         'referencedFields' => 
                        array (
                          0 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\Localizedfields::__set_state(array(
                             'name' => 'localizedfields',
                             'title' => '',
                             'tooltip' => NULL,
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => NULL,
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => true,
                             'visibleSearch' => true,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\ImageGallery::__set_state(array(
                                 'name' => 'Infographics',
                                 'title' => 'Infographics',
                                 'tooltip' => 'Infografiki dla danego języka',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'uploadPath' => '',
                                 'ratioX' => NULL,
                                 'ratioY' => NULL,
                                 'predefinedDataTemplates' => '',
                                 'height' => '',
                                 'width' => '',
                              )),
                            ),
                             'region' => NULL,
                             'layout' => NULL,
                             'maxTabs' => NULL,
                             'border' => false,
                             'provideSplitView' => false,
                             'tabPosition' => 'top',
                             'hideLabelsWhenTabsReached' => NULL,
                             'referencedFields' => 
                            array (
                            ),
                             'permissionView' => NULL,
                             'permissionEdit' => NULL,
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                             'width' => '',
                             'height' => '',
                             'fieldDefinitionsCache' => NULL,
                          )),
                          1 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\Localizedfields::__set_state(array(
                             'name' => 'localizedfields',
                             'title' => '',
                             'tooltip' => NULL,
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => NULL,
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => true,
                             'visibleSearch' => true,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Wysiwyg::__set_state(array(
                                 'name' => 'Desc1',
                                 'title' => 'Desc1',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'toolbarConfig' => '{
  "modules": {
    "toolbar": [
      ["code-block"],
      [{ "header": [1, 2, false] }],
      [{ "list": "ordered" }, { "list": "bullet" }],
      ["bold"]
    ]
  }
}',
                                 'excludeFromSearchIndex' => false,
                                 'maxCharacters' => '',
                                 'height' => '',
                                 'width' => '',
                              )),
                              1 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Wysiwyg::__set_state(array(
                                 'name' => 'Desc2',
                                 'title' => 'Desc2',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'toolbarConfig' => '{
  "modules": {
    "toolbar": [
      ["code-block"],
      [{ "header": [1, 2, false] }],
      [{ "list": "ordered" }, { "list": "bullet" }],
      ["bold"]
    ]
  }
}',
                                 'excludeFromSearchIndex' => false,
                                 'maxCharacters' => '',
                                 'height' => '',
                                 'width' => '',
                              )),
                              2 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Wysiwyg::__set_state(array(
                                 'name' => 'Desc3',
                                 'title' => 'Desc3',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'toolbarConfig' => '{
  "modules": {
    "toolbar": [
      ["code-block"],
      [{ "header": [1, 2, false] }],
      [{ "list": "ordered" }, { "list": "bullet" }],
      ["bold"]
    ]
  }
}',
                                 'excludeFromSearchIndex' => false,
                                 'maxCharacters' => '',
                                 'height' => '',
                                 'width' => '',
                              )),
                              3 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Wysiwyg::__set_state(array(
                                 'name' => 'Desc4',
                                 'title' => 'Desc4',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'toolbarConfig' => '{
  "modules": {
    "toolbar": [
      ["code-block"],
      [{ "header": [1, 2, false] }],
      [{ "list": "ordered" }, { "list": "bullet" }],
      ["bold"]
    ]
  }
}',
                                 'excludeFromSearchIndex' => false,
                                 'maxCharacters' => '',
                                 'height' => '',
                                 'width' => '',
                              )),
                            ),
                             'region' => NULL,
                             'layout' => NULL,
                             'maxTabs' => NULL,
                             'border' => false,
                             'provideSplitView' => false,
                             'tabPosition' => 'top',
                             'hideLabelsWhenTabsReached' => NULL,
                             'referencedFields' => 
                            array (
                            ),
                             'permissionView' => NULL,
                             'permissionEdit' => NULL,
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                             'width' => '',
                             'height' => '',
                             'fieldDefinitionsCache' => NULL,
                          )),
                        ),
                         'permissionView' => NULL,
                         'permissionEdit' => NULL,
                         'labelWidth' => 100,
                         'labelAlign' => 'left',
                         'width' => '',
                         'height' => '',
                         'fieldDefinitionsCache' => NULL,
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => '',
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/tools.svg',
                     'labelWidth' => 120,
                     'labelAlign' => 'left',
                  )),
                  1 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Model',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Model',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToOneRelation::__set_state(array(
                         'name' => 'Group',
                         'title' => 'Group',
                         'tooltip' => 'Grupa podstawowa

Kategoria podstawowa, do której należy produkt',
                         'mandatory' => true,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => true,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'classes' => 
                        array (
                          0 => 
                          array (
                            'classes' => 'Group',
                          ),
                        ),
                         'displayMode' => 'grid',
                         'pathFormatterClass' => '',
                         'assetInlineDownloadAllowed' => false,
                         'assetUploadPath' => '',
                         'allowToClearRelation' => false,
                         'objectsAllowed' => true,
                         'assetsAllowed' => false,
                         'assetTypes' => 
                        array (
                        ),
                         'documentsAllowed' => false,
                         'documentTypes' => 
                        array (
                        ),
                         'width' => '',
                      )),
                      1 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
                         'name' => 'Model',
                         'title' => 'Model',
                         'tooltip' => 'Model produktu

Projekt bazowy, na podstawie którego powstał dany produkt.

Przykładowo:
- ASPEN-03-BM, ASPEN-03-CAS, ASPEN-03-CM powstały na podstawie modelu ASPEN-03
- CARO-01-*, DALI-01-*, FINIQ-01-* to produkty powstałe na podstawie wspólnej bryły (modelu) RTV-TYP-01',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'columnLength' => 190,
                         'regex' => '',
                         'regexFlags' => 
                        array (
                        ),
                         'unique' => false,
                         'showCharCount' => false,
                         'width' => '',
                         'defaultValueGenerator' => '',
                      )),
                      2 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'Width',
                         'title' => 'Width',
                         'tooltip' => 'Szerokość

Szerokość gabarytowa produktu',
                         'mandatory' => true,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'mm',
                         'validUnits' => 
                        array (
                          0 => 'mm',
                          1 => 'cm',
                          2 => 'm',
                          3 => 'cal',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => true,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      3 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'Height',
                         'title' => 'Height',
                         'tooltip' => 'Wysokość

Wysokość gabarytowa produktu',
                         'mandatory' => true,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'mm',
                         'validUnits' => 
                        array (
                          0 => 'mm',
                          1 => 'cm',
                          2 => 'm',
                          3 => 'cal',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => true,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      4 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'Depth',
                         'title' => 'Depth',
                         'tooltip' => 'Głębokość

Głębokość gabarytowa produktu',
                         'mandatory' => true,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'mm',
                         'validUnits' => 
                        array (
                          0 => 'mm',
                          1 => 'cm',
                          2 => 'm',
                          3 => 'cal',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => true,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      5 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'Mass',
                         'title' => 'Mass',
                         'tooltip' => 'Waga

Waga netto produktu - bez opakowania',
                         'mandatory' => true,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'kg',
                         'validUnits' => 
                        array (
                          0 => 'kg',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => false,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      6 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Country::__set_state(array(
                         'name' => 'COO',
                         'title' => 'Country Of Origin',
                         'tooltip' => 'Kraj pochodzenia produktu',
                         'mandatory' => true,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'columnLength' => 190,
                         'dynamicOptions' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'optionsProviderType' => NULL,
                         'optionsProviderClass' => NULL,
                         'optionsProviderData' => NULL,
                         'restrictTo' => 'CN,PL',
                      )),
                      7 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
                         'name' => 'CN',
                         'title' => 'CN Code',
                         'tooltip' => 'CN

Kod taryfy celnej produktu. Można skorzystać z wyszukiwarki ext-isztar4.mf.gov.pl

Kod CN zawiera automatycznie kod HS.',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'columnLength' => 190,
                         'regex' => '',
                         'regexFlags' => 
                        array (
                        ),
                         'unique' => false,
                         'showCharCount' => false,
                         'width' => '',
                         'defaultValueGenerator' => '',
                      )),
                      8 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
                         'name' => 'GPC',
                         'title' => 'GPC',
                         'tooltip' => 'GPC

Ośmiocyfrowy numer "Brick" klasyfikacji produktowej GS1 GPC. Wyszukiwarka kodów znajduje się pod adresem: https://www.gs1.org/services/gpc-browser ',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'columnLength' => 190,
                         'regex' => '',
                         'regexFlags' => 
                        array (
                        ),
                         'unique' => false,
                         'showCharCount' => false,
                         'width' => '',
                         'defaultValueGenerator' => '',
                      )),
                      9 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
                         'name' => 'PKWIU',
                         'title' => 'Kod PKWiU',
                         'tooltip' => 'Polska Klasyfikacja Wyrobów i Usług (2015)
Uwaga!
Od stycznia 2026 będzie aktualizacja kodów
https://poradnikprzedsiebiorcy.pl/-nowa-pkwiu-2025-juz-ogloszona
',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'columnLength' => 190,
                         'regex' => '',
                         'regexFlags' => 
                        array (
                        ),
                         'unique' => false,
                         'showCharCount' => false,
                         'width' => '',
                         'defaultValueGenerator' => '',
                      )),
                      10 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToOneRelation::__set_state(array(
                         'name' => 'Manufacturer',
                         'title' => 'Manufacturer',
                         'tooltip' => 'Manufacturer

Producent',
                         'mandatory' => true,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => true,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'classes' => 
                        array (
                          0 => 
                          array (
                            'classes' => 'User',
                          ),
                        ),
                         'displayMode' => 'grid',
                         'pathFormatterClass' => '',
                         'assetInlineDownloadAllowed' => false,
                         'assetUploadPath' => '',
                         'allowToClearRelation' => true,
                         'objectsAllowed' => true,
                         'assetsAllowed' => false,
                         'assetTypes' => 
                        array (
                        ),
                         'documentsAllowed' => false,
                         'documentTypes' => 
                        array (
                        ),
                         'width' => '',
                      )),
                      11 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToManyRelation::__set_state(array(
                         'name' => 'Suppliers',
                         'title' => 'Suppliers',
                         'tooltip' => 'Dostawcy produktu lub części składowych (elementów) produktu',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => true,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'classes' => 
                        array (
                          0 => 
                          array (
                            'classes' => 'User',
                          ),
                        ),
                         'displayMode' => NULL,
                         'pathFormatterClass' => '',
                         'maxItems' => NULL,
                         'assetInlineDownloadAllowed' => false,
                         'assetUploadPath' => '',
                         'allowToClearRelation' => true,
                         'objectsAllowed' => true,
                         'assetsAllowed' => false,
                         'assetTypes' => 
                        array (
                        ),
                         'documentsAllowed' => false,
                         'documentTypes' => 
                        array (
                        ),
                         'enableTextSelection' => false,
                         'width' => '',
                         'height' => '',
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/ruler.svg',
                     'labelWidth' => 100,
                     'labelAlign' => 'left',
                  )),
                  2 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Parameters',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Parameters',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToOneRelation::__set_state(array(
                         'name' => 'Serie',
                         'title' => 'Serie',
                         'tooltip' => 'Kolekcja/Seria',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => true,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'classes' => 
                        array (
                          0 => 
                          array (
                            'classes' => 'Group',
                          ),
                        ),
                         'displayMode' => 'grid',
                         'pathFormatterClass' => '',
                         'assetInlineDownloadAllowed' => false,
                         'assetUploadPath' => '',
                         'allowToClearRelation' => true,
                         'objectsAllowed' => true,
                         'assetsAllowed' => false,
                         'assetTypes' => 
                        array (
                        ),
                         'documentsAllowed' => false,
                         'documentTypes' => 
                        array (
                        ),
                         'width' => '',
                      )),
                      1 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToManyObjectRelation::__set_state(array(
                         'name' => 'Groups',
                         'title' => 'Groups',
                         'tooltip' => 'Grupy

Grupy, do których przypisany jest produkt.',
                         'mandatory' => true,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => true,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'classes' => 
                        array (
                          0 => 
                          array (
                            'classes' => 'Group',
                          ),
                        ),
                         'displayMode' => 'grid',
                         'pathFormatterClass' => '',
                         'maxItems' => NULL,
                         'visibleFields' => 'key',
                         'allowToCreateNewObject' => false,
                         'allowToClearRelation' => true,
                         'optimizedAdminLoading' => false,
                         'enableTextSelection' => false,
                         'visibleFieldDefinitions' => 
                        array (
                        ),
                         'width' => '',
                         'height' => '',
                      )),
                      2 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Layout\Tabpanel::__set_state(array(
                         'name' => 'Layout',
                         'type' => NULL,
                         'region' => NULL,
                         'title' => '',
                         'width' => '',
                         'height' => '',
                         'collapsible' => false,
                         'collapsed' => false,
                         'bodyStyle' => '',
                         'datatype' => 'layout',
                         'children' => 
                        array (
                          0 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Layout',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'System',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Classificationstore::__set_state(array(
                                 'name' => 'Parameters',
                                 'title' => 'Parameters',
                                 'tooltip' => 'Parametry

Parametry produktu podzielone na kolekcje i grupy.',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'children' => 
                                array (
                                ),
                                 'labelWidth' => 200,
                                 'localized' => false,
                                 'storeId' => 27,
                                 'hideEmptyData' => false,
                                 'disallowAddRemove' => false,
                                 'referencedFields' => 
                                array (
                                ),
                                 'fieldDefinitionsCache' => NULL,
                                 'allowedGroupIds' => 
                                array (
                                ),
                                 'activeGroupDefinitions' => 
                                array (
                                ),
                                 'maxItems' => NULL,
                                 'height' => NULL,
                                 'width' => NULL,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/tools.svg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                          1 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Layout',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Allegro',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Classificationstore::__set_state(array(
                                 'name' => 'ParametersAllegro',
                                 'title' => 'Parameters Allegro',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'children' => 
                                array (
                                ),
                                 'labelWidth' => 0,
                                 'localized' => false,
                                 'storeId' => 32,
                                 'hideEmptyData' => false,
                                 'disallowAddRemove' => false,
                                 'referencedFields' => 
                                array (
                                ),
                                 'fieldDefinitionsCache' => NULL,
                                 'allowedGroupIds' => 
                                array (
                                ),
                                 'activeGroupDefinitions' => 
                                array (
                                ),
                                 'maxItems' => 1,
                                 'height' => NULL,
                                 'width' => NULL,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/LOGO/allegro.svg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                          2 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Google',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Google',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Select::__set_state(array(
                                 'name' => 'GoogleCategory',
                                 'title' => 'Google Category',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => true,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => '',
                                 'columnLength' => 190,
                                 'dynamicOptions' => false,
                                 'defaultValueGenerator' => '',
                                 'width' => 500,
                                 'optionsProviderType' => 'select_options',
                                 'optionsProviderClass' => 'Pimcore\\Bundle\\CoreBundle\\OptionsProvider\\SelectOptionsOptionsProvider',
                                 'optionsProviderData' => 'GoogleCategory',
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/google.svg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                        ),
                         'locked' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'fieldtype' => 'tabpanel',
                         'border' => false,
                         'tabPosition' => 'top',
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/genealogy.svg',
                     'labelWidth' => 100,
                     'labelAlign' => 'left',
                  )),
                  3 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Sell',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Sell',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'base',
                         'title' => 'Cena bazowa netto (TKW) (old)',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => true,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'PLN',
                         'validUnits' => 
                        array (
                          0 => 'PLN',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => false,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      1 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'price_purchase',
                         'title' => 'Cena zakupu netto (import)',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => NULL,
                         'validUnits' => 
                        array (
                          0 => 'PLN',
                          1 => 'USD',
                          2 => 'EUR',
                          3 => 'GBP',
                        ),
                         'unique' => false,
                         'autoConvert' => true,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => false,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      2 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'price_base',
                         'title' => 'Cena bazowa netto (TKW)',
                         'tooltip' => '',
                         'mandatory' => true,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'PLN',
                         'validUnits' => 
                        array (
                          0 => 'PLN',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => false,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      3 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'price_catalog_pln',
                         'title' => 'Cena katalogowa PLN',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'PLN',
                         'validUnits' => 
                        array (
                          0 => 'PLN',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => true,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      4 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'price_catalog_eur',
                         'title' => 'Cena katalogowa EUR',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'EUR',
                         'validUnits' => 
                        array (
                          0 => 'EUR',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => true,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      5 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Layout\Tabpanel::__set_state(array(
                         'name' => 'Layout',
                         'type' => NULL,
                         'region' => NULL,
                         'title' => '',
                         'width' => '',
                         'height' => '',
                         'collapsible' => false,
                         'collapsed' => false,
                         'bodyStyle' => '',
                         'datatype' => 'layout',
                         'children' => 
                        array (
                          0 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'PL custom',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'PLN',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_custom_cama',
                                 'title' => 'Cama',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              1 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_custom_mirjan',
                                 'title' => 'Mirjan',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              2 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_custom_agata',
                                 'title' => 'Agata meble',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              3 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_custom_selsey',
                                 'title' => 'Selsey',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              4 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_custom_lectus',
                                 'title' => 'Lectus',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              5 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_custom_furnidea',
                                 'title' => 'Furnidea',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              6 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_custom_bogart',
                                 'title' => 'Bogart',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              7 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_custom_uptrend',
                                 'title' => 'Uptrend',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              8 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_custom_bromarkt',
                                 'title' => 'Bromarkt',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/bundles/pimcoreadmin/img/flags/countries/pl.svg',
                             'labelWidth' => 180,
                             'labelAlign' => 'left',
                          )),
                          1 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'EU custom',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'EUR',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_custom_lomado',
                                 'title' => 'Lomado',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'EUR',
                                 'validUnits' => 
                                array (
                                  0 => 'EUR',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => 0.0,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              1 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_custom_vente',
                                 'title' => 'Vente Unique',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'EUR',
                                 'validUnits' => 
                                array (
                                  0 => 'EUR',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => 0.0,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              2 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_custom_meubella',
                                 'title' => 'Meubella',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'EUR',
                                 'validUnits' => 
                                array (
                                  0 => 'EUR',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => 0.0,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              3 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_custom_badplaats',
                                 'title' => 'badplaats',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'EUR',
                                 'validUnits' => 
                                array (
                                  0 => 'EUR',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => 0.0,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/UI/ue.png',
                             'labelWidth' => 180,
                             'labelAlign' => 'left',
                          )),
                          2 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Olds',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Stare cenniki (bc)',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_drop23',
                                 'title' => 'Drop 23%',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              1 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_drop26',
                                 'title' => 'Drop 26%',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              2 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_drop29',
                                 'title' => 'Drop 29%',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              3 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_hurt32',
                                 'title' => 'Hurt 32%',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              4 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_sugerowana',
                                 'title' => 'Sugerowana',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              5 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_dropeu3',
                                 'title' => 'Drop EU 3%',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'EUR',
                                 'validUnits' => 
                                array (
                                  0 => 'EUR',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => 0.0,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              6 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_dropeu12',
                                 'title' => 'Drop EU 12%',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'EUR',
                                 'validUnits' => 
                                array (
                                  0 => 'EUR',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => 0.0,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              7 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_dropeu17',
                                 'title' => 'Drop EU 17%',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'EUR',
                                 'validUnits' => 
                                array (
                                  0 => 'EUR',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => 0.0,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              8 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_hurteu20',
                                 'title' => 'Hurt EU 20%',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'EUR',
                                 'validUnits' => 
                                array (
                                  0 => 'EUR',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => 0.0,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/high_priority.svg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                          3 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Kalkulacja',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Kalkulacje indywidualne',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Layout\Text::__set_state(array(
                                 'name' => 'Layout',
                                 'type' => NULL,
                                 'region' => NULL,
                                 'title' => '',
                                 'width' => '',
                                 'height' => '',
                                 'collapsible' => false,
                                 'collapsed' => false,
                                 'bodyStyle' => '',
                                 'datatype' => 'layout',
                                 'children' => 
                                array (
                                ),
                                 'locked' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'fieldtype' => 'text',
                                 'html' => '',
                                 'renderingClass' => 'App\\Model\\Renderer\\PriceCalculationRenderer',
                                 'renderingData' => 'fixed|present',
                                 'border' => false,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/percent.svg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                          4 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Layout',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Kalkulacje Dropshipping',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Layout\Text::__set_state(array(
                                 'name' => 'Layout',
                                 'type' => NULL,
                                 'region' => NULL,
                                 'title' => '',
                                 'width' => '',
                                 'height' => '',
                                 'collapsible' => false,
                                 'collapsed' => false,
                                 'bodyStyle' => '',
                                 'datatype' => 'layout',
                                 'children' => 
                                array (
                                ),
                                 'locked' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'fieldtype' => 'text',
                                 'html' => '',
                                 'renderingClass' => 'App\\Model\\Renderer\\PriceCalculationRenderer',
                                 'renderingData' => 'drop|present',
                                 'border' => false,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/percent.svg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                          5 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Layout',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Kalkulacje Hurt',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Layout\Text::__set_state(array(
                                 'name' => 'Layout',
                                 'type' => NULL,
                                 'region' => NULL,
                                 'title' => '',
                                 'width' => '',
                                 'height' => '',
                                 'collapsible' => false,
                                 'collapsed' => false,
                                 'bodyStyle' => '',
                                 'datatype' => 'layout',
                                 'children' => 
                                array (
                                ),
                                 'locked' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'fieldtype' => 'text',
                                 'html' => '',
                                 'renderingClass' => 'App\\Model\\Renderer\\PriceCalculationRenderer',
                                 'renderingData' => 'hurt|present',
                                 'border' => false,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/percent.svg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                          6 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Kalkulacja bazowa',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Kalkulacja bazowa',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Layout\Text::__set_state(array(
                                 'name' => 'Layout',
                                 'type' => NULL,
                                 'region' => NULL,
                                 'title' => '',
                                 'width' => '',
                                 'height' => '',
                                 'collapsible' => false,
                                 'collapsed' => false,
                                 'bodyStyle' => '',
                                 'datatype' => 'layout',
                                 'children' => 
                                array (
                                ),
                                 'locked' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'fieldtype' => 'text',
                                 'html' => '',
                                 'renderingClass' => 'App\\Model\\Renderer\\PriceCalculationRenderer',
                                 'renderingData' => 'base|present',
                                 'border' => false,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/percent.svg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                        ),
                         'locked' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'fieldtype' => 'tabpanel',
                         'border' => false,
                         'tabPosition' => 'top',
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/sales_performance.svg',
                     'labelWidth' => 240,
                     'labelAlign' => 'left',
                  )),
                  4 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Sell changes',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Sell changes',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'price_new_purchase',
                         'title' => '(Nowa) Cena zakupu netto (import)',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => 'float: left; margin-right: 8px;',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => NULL,
                         'validUnits' => 
                        array (
                          0 => 'PLN',
                          1 => 'USD',
                          2 => 'EUR',
                          3 => 'GBP',
                        ),
                         'unique' => false,
                         'autoConvert' => true,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => true,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      1 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                         'name' => 'date_price_new_purchase',
                         'title' => 'Od',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'useCurrentDate' => false,
                         'columnType' => 'date',
                         'defaultValueGenerator' => '',
                      )),
                      2 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'price_new_base',
                         'title' => '(Nowa) Cena bazowa netto PLN',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => 'float: left; margin-right: 8px;',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'PLN',
                         'validUnits' => 
                        array (
                          0 => 'PLN',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => true,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      3 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                         'name' => 'date_price_new_base',
                         'title' => 'Od',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'useCurrentDate' => false,
                         'columnType' => 'date',
                         'defaultValueGenerator' => '',
                      )),
                      4 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'price_new_catalog_pln',
                         'title' => '(Nowa cena) Cena katalogowa PLN',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => 'float: left; margin-right: 8px;',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'PLN',
                         'validUnits' => 
                        array (
                          0 => 'PLN',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => true,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      5 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                         'name' => 'date_price_new_catalog_pln',
                         'title' => 'Od',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'useCurrentDate' => false,
                         'columnType' => 'date',
                         'defaultValueGenerator' => '',
                      )),
                      6 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'price_new_catalog_eur',
                         'title' => '(Nowa cena) Cena katalogowa EUR',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => 'float: left; margin-right: 8px;',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'EUR',
                         'validUnits' => 
                        array (
                          0 => 'EUR',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => true,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      7 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                         'name' => 'date_price_new_catalog_eur',
                         'title' => 'Od',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'useCurrentDate' => false,
                         'columnType' => 'date',
                         'defaultValueGenerator' => '',
                      )),
                      8 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Layout\Tabpanel::__set_state(array(
                         'name' => 'Layout',
                         'type' => NULL,
                         'region' => NULL,
                         'title' => '',
                         'width' => '',
                         'height' => '',
                         'collapsible' => false,
                         'collapsed' => false,
                         'bodyStyle' => '',
                         'datatype' => 'layout',
                         'children' => 
                        array (
                          0 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'PL custom',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'PLN',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_new_custom_cama',
                                 'title' => '(Nowa cena) Cama',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => 'float:left; margin-right: 8px;',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              1 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                                 'name' => 'date_price_new_custom_cama',
                                 'title' => 'Od',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'useCurrentDate' => false,
                                 'columnType' => 'date',
                                 'defaultValueGenerator' => '',
                              )),
                              2 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_new_custom_mirjan',
                                 'title' => '(Nowa cena) Mirjan',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => 'float: left; margin-right: 8px;',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              3 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                                 'name' => 'date_price_new_custom_mirjan',
                                 'title' => 'Od',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'useCurrentDate' => false,
                                 'columnType' => 'date',
                                 'defaultValueGenerator' => '',
                              )),
                              4 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_new_custom_agata',
                                 'title' => '(Nowa cena) Agata meble',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => 'float:left; margin-right: 8px;',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              5 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                                 'name' => 'date_price_new_custom_agata',
                                 'title' => 'Od',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'useCurrentDate' => false,
                                 'columnType' => 'date',
                                 'defaultValueGenerator' => '',
                              )),
                              6 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_new_custom_selsey',
                                 'title' => '(Nowa cena) Selsey',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => 'float:left; margin-right: 8px;',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              7 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                                 'name' => 'date_price_new_custom_selsey',
                                 'title' => 'Od',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'useCurrentDate' => false,
                                 'columnType' => 'date',
                                 'defaultValueGenerator' => '',
                              )),
                              8 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_new_custom_lectus',
                                 'title' => '(Nowa cena) Lectus',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => 'float:left; margin-right: 8px;',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              9 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                                 'name' => 'date_price_new_custom_lectus',
                                 'title' => 'Od',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'useCurrentDate' => false,
                                 'columnType' => 'date',
                                 'defaultValueGenerator' => '',
                              )),
                              10 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_new_custom_furnidea',
                                 'title' => '(Nowa cena) Furnidea',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => 'float:left; margin-right: 8px;',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              11 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                                 'name' => 'date_price_new_custom_furnidea',
                                 'title' => 'Od',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'useCurrentDate' => false,
                                 'columnType' => 'date',
                                 'defaultValueGenerator' => '',
                              )),
                              12 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_new_custom_bogart',
                                 'title' => '(Nowa cena) Bogart',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => 'float:left; margin-right: 8px;',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              13 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                                 'name' => 'date_price_new_custom_bogart',
                                 'title' => 'Od',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'useCurrentDate' => false,
                                 'columnType' => 'date',
                                 'defaultValueGenerator' => '',
                              )),
                              14 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_new_custom_uptrend',
                                 'title' => '(Nowa cena) Uptrend',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => 'float:left; margin-right: 8px;',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              15 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                                 'name' => 'date_price_new_custom_uptrend',
                                 'title' => 'Od',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'useCurrentDate' => false,
                                 'columnType' => 'date',
                                 'defaultValueGenerator' => '',
                              )),
                              16 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_new_custom_bromarkt',
                                 'title' => '(Nowa cena) Bromarkt',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => 'float:left; margin-right: 8px;',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'PLN',
                                 'validUnits' => 
                                array (
                                  0 => 'PLN',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              17 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                                 'name' => 'date_price_new_custom_bromarkt',
                                 'title' => 'Od',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'useCurrentDate' => false,
                                 'columnType' => 'date',
                                 'defaultValueGenerator' => '',
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/bundles/pimcoreadmin/img/flags/countries/pl.svg',
                             'labelWidth' => 180,
                             'labelAlign' => 'left',
                          )),
                          1 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'EU custom',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'EUR',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_new_custom_lomado',
                                 'title' => '(Nowa cena) Lomado',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => 'float:left; margin-right: 8px;',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'EUR',
                                 'validUnits' => 
                                array (
                                  0 => 'EUR',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => 0.0,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              1 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                                 'name' => 'date_price_new_custom_lomado',
                                 'title' => 'Od',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'useCurrentDate' => false,
                                 'columnType' => 'date',
                                 'defaultValueGenerator' => '',
                              )),
                              2 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_new_custom_vente',
                                 'title' => '(Nowa cena) Vente Unique',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => 'float:left; margin-right: 8px;',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'EUR',
                                 'validUnits' => 
                                array (
                                  0 => 'EUR',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => 0.0,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              3 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                                 'name' => 'date_price_new_custom_vente',
                                 'title' => 'Od',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'useCurrentDate' => false,
                                 'columnType' => 'date',
                                 'defaultValueGenerator' => '',
                              )),
                              4 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_new_custom_meubella',
                                 'title' => '(Nowa cena) Meubella',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => 'float:left; margin-right: 8px;',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'EUR',
                                 'validUnits' => 
                                array (
                                  0 => 'EUR',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => 0.0,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              5 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                                 'name' => 'date_price_new_custom_meubella',
                                 'title' => 'Od',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'useCurrentDate' => false,
                                 'columnType' => 'date',
                                 'defaultValueGenerator' => '',
                              )),
                              6 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                                 'name' => 'price_new_custom_badplaats',
                                 'title' => '(Nowa cena) Badplaats',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => 'float:left; margin-right: 8px;',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'unitWidth' => '',
                                 'defaultUnit' => 'EUR',
                                 'validUnits' => 
                                array (
                                  0 => 'EUR',
                                ),
                                 'unique' => false,
                                 'autoConvert' => true,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => true,
                                 'minValue' => 0.0,
                                 'maxValue' => NULL,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                              )),
                              7 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Date::__set_state(array(
                                 'name' => 'date_price_new_custom_badplaats',
                                 'title' => 'Od',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'useCurrentDate' => false,
                                 'columnType' => 'date',
                                 'defaultValueGenerator' => '',
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/UI/ue.png',
                             'labelWidth' => 180,
                             'labelAlign' => 'left',
                          )),
                          2 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Kalkulacje indywidualne',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Kalkulacje indywidualne',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Layout\Text::__set_state(array(
                                 'name' => 'Layout',
                                 'type' => NULL,
                                 'region' => NULL,
                                 'title' => '',
                                 'width' => '',
                                 'height' => '',
                                 'collapsible' => false,
                                 'collapsed' => false,
                                 'bodyStyle' => '',
                                 'datatype' => 'layout',
                                 'children' => 
                                array (
                                ),
                                 'locked' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'fieldtype' => 'text',
                                 'html' => '',
                                 'renderingClass' => 'App\\Model\\Renderer\\PriceCalculationRenderer',
                                 'renderingData' => 'fixed|future',
                                 'border' => false,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/percent.svg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                          3 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Kalkulacje Dropshipping',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Kalkulacje Dropshipping',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Layout\Text::__set_state(array(
                                 'name' => 'Layout',
                                 'type' => NULL,
                                 'region' => NULL,
                                 'title' => '',
                                 'width' => '',
                                 'height' => '',
                                 'collapsible' => false,
                                 'collapsed' => false,
                                 'bodyStyle' => '',
                                 'datatype' => 'layout',
                                 'children' => 
                                array (
                                ),
                                 'locked' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'fieldtype' => 'text',
                                 'html' => '',
                                 'renderingClass' => 'App\\Model\\Renderer\\PriceCalculationRenderer',
                                 'renderingData' => 'drop|future',
                                 'border' => false,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/percent.svg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                          4 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Kalkulacje Hurt',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Kalkulacje Hurt',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Layout\Text::__set_state(array(
                                 'name' => 'Layout',
                                 'type' => NULL,
                                 'region' => NULL,
                                 'title' => '',
                                 'width' => '',
                                 'height' => '',
                                 'collapsible' => false,
                                 'collapsed' => false,
                                 'bodyStyle' => '',
                                 'datatype' => 'layout',
                                 'children' => 
                                array (
                                ),
                                 'locked' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'fieldtype' => 'text',
                                 'html' => '',
                                 'renderingClass' => 'App\\Model\\Renderer\\PriceCalculationRenderer',
                                 'renderingData' => 'hurt|future',
                                 'border' => false,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/percent.svg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                          5 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Kalkulacja bazowa',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Kalkulacja bazowa',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Layout\Text::__set_state(array(
                                 'name' => 'Layout',
                                 'type' => NULL,
                                 'region' => NULL,
                                 'title' => '',
                                 'width' => '',
                                 'height' => '',
                                 'collapsible' => false,
                                 'collapsed' => false,
                                 'bodyStyle' => '',
                                 'datatype' => 'layout',
                                 'children' => 
                                array (
                                ),
                                 'locked' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'fieldtype' => 'text',
                                 'html' => '',
                                 'renderingClass' => 'App\\Model\\Renderer\\PriceCalculationRenderer',
                                 'renderingData' => 'base|future',
                                 'border' => false,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/percent.svg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                        ),
                         'locked' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'fieldtype' => 'tabpanel',
                         'border' => false,
                         'tabPosition' => 'top',
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/synchronize.svg',
                     'labelWidth' => 240,
                     'labelAlign' => 'left',
                  )),
                  5 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Media',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Media',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ImageGallery::__set_state(array(
                         'name' => 'Images',
                         'title' => 'Images (2000 x 2000)',
                         'tooltip' => 'Zdjęcia produktu, zwykle na białym tle',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'uploadPath' => '',
                         'ratioX' => NULL,
                         'ratioY' => NULL,
                         'predefinedDataTemplates' => '',
                         'height' => 240,
                         'width' => 240,
                      )),
                      1 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ImageGallery::__set_state(array(
                         'name' => 'Photos',
                         'title' => 'Photos (3127 x 2000 or 2000 x 2000)',
                         'tooltip' => 'Aranżacje',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'uploadPath' => '',
                         'ratioX' => NULL,
                         'ratioY' => NULL,
                         'predefinedDataTemplates' => '',
                         'height' => 240,
                         'width' => 375,
                      )),
                      2 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Localizedfields::__set_state(array(
                         'name' => 'localizedfields',
                         'title' => '',
                         'tooltip' => NULL,
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => NULL,
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => true,
                         'visibleSearch' => true,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'children' => 
                        array (
                          0 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\ImageGallery::__set_state(array(
                             'name' => 'Infographics',
                             'title' => 'Infographics',
                             'tooltip' => 'Infografiki dla danego języka',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => '',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'uploadPath' => '',
                             'ratioX' => NULL,
                             'ratioY' => NULL,
                             'predefinedDataTemplates' => '',
                             'height' => '',
                             'width' => '',
                          )),
                        ),
                         'region' => NULL,
                         'layout' => NULL,
                         'maxTabs' => NULL,
                         'border' => false,
                         'provideSplitView' => false,
                         'tabPosition' => 'top',
                         'hideLabelsWhenTabsReached' => NULL,
                         'referencedFields' => 
                        array (
                        ),
                         'permissionView' => NULL,
                         'permissionEdit' => NULL,
                         'labelWidth' => 100,
                         'labelAlign' => 'left',
                         'width' => '',
                         'height' => '',
                         'fieldDefinitionsCache' => NULL,
                      )),
                      3 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Video::__set_state(array(
                         'name' => 'Video',
                         'title' => 'Video',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'uploadPath' => '',
                         'allowedTypes' => 
                        array (
                          0 => 'youtube',
                        ),
                         'supportedTypes' => 
                        array (
                          0 => 'asset',
                          1 => 'youtube',
                          2 => 'vimeo',
                          3 => 'dailymotion',
                        ),
                         'height' => '',
                         'width' => '',
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/image_file.svg',
                     'labelWidth' => 100,
                     'labelAlign' => 'left',
                  )),
                  6 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Packing',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Packing',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\AdvancedManyToManyObjectRelation::__set_state(array(
                         'name' => 'Packages',
                         'title' => 'Packages',
                         'tooltip' => 'Paczki

Paczki produktu',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => true,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'classes' => 
                        array (
                        ),
                         'displayMode' => NULL,
                         'pathFormatterClass' => '',
                         'maxItems' => NULL,
                         'visibleFields' => 'key,Mass,Depth,Height,Width,Barcode,Volume',
                         'allowToCreateNewObject' => false,
                         'allowToClearRelation' => true,
                         'optimizedAdminLoading' => false,
                         'enableTextSelection' => false,
                         'visibleFieldDefinitions' => 
                        array (
                        ),
                         'width' => '',
                         'height' => '',
                         'allowedClassId' => 'Package',
                         'columns' => 
                        array (
                          0 => 
                          array (
                            'type' => 'number',
                            'position' => 1,
                            'key' => 'Quantity',
                            'label' => 'Quantity',
                            'value' => '1',
                          ),
                        ),
                         'columnKeys' => 
                        array (
                          0 => 'Quantity',
                        ),
                         'enableBatchEdit' => true,
                         'allowMultipleAssignments' => false,
                      )),
                      1 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Numeric::__set_state(array(
                         'name' => 'PackageCount',
                         'title' => 'Package Count',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => true,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => false,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'unique' => false,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                         'width' => '',
                         'defaultValueGenerator' => '',
                      )),
                      2 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'PackagesMass',
                         'title' => 'Packages Mass',
                         'tooltip' => 'Masa paczek

Łączna masa paczek',
                         'mandatory' => false,
                         'noteditable' => true,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'kg',
                         'validUnits' => 
                        array (
                          0 => 'kg',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => false,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      3 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'PackagesVolume',
                         'title' => 'Packages Volume',
                         'tooltip' => 'Objętość paczek

Łączna objętość paczek',
                         'mandatory' => false,
                         'noteditable' => true,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'm3',
                         'validUnits' => 
                        array (
                          0 => 'm3',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => false,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      4 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Numeric::__set_state(array(
                         'name' => 'SerieSize',
                         'title' => 'Serie Size',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => true,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => false,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'unique' => false,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                         'width' => '',
                         'defaultValueGenerator' => '',
                      )),
                      5 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToManyRelation::__set_state(array(
                         'name' => 'LoadCarriers',
                         'title' => 'Load Carriers',
                         'tooltip' => 'Nośniki

Nośniki, na których może być wysyłany towar. Przykładowo: wrażliwe na uszkodzenia towary mogą być ograniczone do transportu wyłącznie na wybranej palecie.

Brak oznacza dostępność na wszystkich nośnikach, z wysyłką "luzem" włącznie',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => true,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'classes' => 
                        array (
                          0 => 
                          array (
                            'classes' => 'LoadCarrier',
                          ),
                        ),
                         'displayMode' => NULL,
                         'pathFormatterClass' => '',
                         'maxItems' => NULL,
                         'assetInlineDownloadAllowed' => false,
                         'assetUploadPath' => '',
                         'allowToClearRelation' => true,
                         'objectsAllowed' => true,
                         'assetsAllowed' => false,
                         'assetTypes' => 
                        array (
                        ),
                         'documentsAllowed' => false,
                         'documentTypes' => 
                        array (
                        ),
                         'enableTextSelection' => false,
                         'width' => '',
                         'height' => '',
                      )),
                      6 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'WidthBruttoOBI',
                         'title' => 'Width Brutto OBI',
                         'tooltip' => 'Szerokość Brutto OBI - Suma szerokości paczek',
                         'mandatory' => false,
                         'noteditable' => true,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => true,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'mm',
                         'validUnits' => 
                        array (
                          0 => 'h',
                          1 => 'K',
                          2 => 'kg',
                          3 => 'y',
                          4 => 'lm',
                          5 => 'm2',
                          6 => 'm3',
                          7 => 'mm',
                          8 => 'N',
                          9 => 'W',
                          10 => 'PLN',
                          11 => 'st_C',
                          12 => 'g',
                          13 => 't',
                          14 => 'cm',
                          15 => 'cal',
                          16 => 'm',
                          17 => 'USD',
                          18 => 'EUR',
                          19 => 'GBP',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => true,
                         'unsigned' => true,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      7 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'HeightBruttoOBI',
                         'title' => 'Height Brutto O B I',
                         'tooltip' => 'Wysokość Brutto OBI - Najwyższa z paczek',
                         'mandatory' => false,
                         'noteditable' => true,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => true,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'mm',
                         'validUnits' => 
                        array (
                          0 => 'h',
                          1 => 'K',
                          2 => 'kg',
                          3 => 'y',
                          4 => 'lm',
                          5 => 'm2',
                          6 => 'm3',
                          7 => 'mm',
                          8 => 'N',
                          9 => 'W',
                          10 => 'PLN',
                          11 => 'st_C',
                          12 => 'g',
                          13 => 't',
                          14 => 'cm',
                          15 => 'cal',
                          16 => 'm',
                          17 => 'USD',
                          18 => 'EUR',
                          19 => 'GBP',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => true,
                         'unsigned' => true,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      8 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'LengthBruttoOBI',
                         'title' => 'Length Brutto O B I',
                         'tooltip' => 'Długość Brutto OBI - Najdłuższa z paczek',
                         'mandatory' => false,
                         'noteditable' => true,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => true,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'mm',
                         'validUnits' => 
                        array (
                          0 => 'h',
                          1 => 'K',
                          2 => 'kg',
                          3 => 'y',
                          4 => 'lm',
                          5 => 'm2',
                          6 => 'm3',
                          7 => 'mm',
                          8 => 'N',
                          9 => 'W',
                          10 => 'PLN',
                          11 => 'st_C',
                          12 => 'g',
                          13 => 't',
                          14 => 'cm',
                          15 => 'cal',
                          16 => 'm',
                          17 => 'USD',
                          18 => 'EUR',
                          19 => 'GBP',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => true,
                         'unsigned' => true,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      9 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ImageGallery::__set_state(array(
                         'name' => 'PackingDetails',
                         'title' => 'Packing Details',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'uploadPath' => '/PACZKI-STANDARDY',
                         'ratioX' => NULL,
                         'ratioY' => NULL,
                         'predefinedDataTemplates' => '',
                         'height' => 250,
                         'width' => 250,
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/deployment.svg',
                     'labelWidth' => 100,
                     'labelAlign' => 'left',
                  )),
                  7 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Accessories',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Accessories',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Block::__set_state(array(
                         'name' => 'AccessorySets',
                         'title' => 'Accessory Sets',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'lazyLoading' => true,
                         'disallowAddRemove' => false,
                         'disallowReorder' => false,
                         'collapsible' => false,
                         'collapsed' => false,
                         'maxItems' => NULL,
                         'styleElement' => '',
                         'children' => 
                        array (
                          0 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\Select::__set_state(array(
                             'name' => 'Content',
                             'title' => 'Content',
                             'tooltip' => '',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => '',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'options' => 
                            array (
                              0 => 
                              array (
                                'key' => 'ACCESSORIES',
                                'value' => 'ACCESSORIES',
                              ),
                              1 => 
                              array (
                                'key' => 'LEGS',
                                'value' => 'LEGS',
                              ),
                              2 => 
                              array (
                                'key' => 'DRAWERS',
                                'value' => 'DRAWERS',
                              ),
                              3 => 
                              array (
                                'key' => 'LEGFRAMES',
                                'value' => 'LEGFRAMES',
                              ),
                              4 => 
                              array (
                                'key' => 'CABLES',
                                'value' => 'CABLES',
                              ),
                              5 => 
                              array (
                                'key' => 'LEDS',
                                'value' => 'LEDS',
                              ),
                            ),
                             'defaultValue' => '',
                             'columnLength' => 190,
                             'dynamicOptions' => false,
                             'defaultValueGenerator' => '',
                             'width' => '',
                             'optionsProviderType' => 'configure',
                             'optionsProviderClass' => '',
                             'optionsProviderData' => '',
                          )),
                          1 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                             'name' => 'Length',
                             'title' => 'Cartoon Length',
                             'tooltip' => '',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => '',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'unitWidth' => '',
                             'defaultUnit' => 'mm',
                             'validUnits' => 
                            array (
                              0 => 'mm',
                            ),
                             'unique' => false,
                             'autoConvert' => false,
                             'defaultValueGenerator' => '',
                             'width' => '',
                             'defaultValue' => NULL,
                             'integer' => false,
                             'unsigned' => false,
                             'minValue' => NULL,
                             'maxValue' => NULL,
                             'decimalSize' => NULL,
                             'decimalPrecision' => NULL,
                          )),
                          2 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                             'name' => 'Width',
                             'title' => 'Cartoon Width',
                             'tooltip' => '',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => '',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'unitWidth' => '',
                             'defaultUnit' => 'mm',
                             'validUnits' => 
                            array (
                              0 => 'mm',
                            ),
                             'unique' => false,
                             'autoConvert' => false,
                             'defaultValueGenerator' => '',
                             'width' => '',
                             'defaultValue' => NULL,
                             'integer' => false,
                             'unsigned' => false,
                             'minValue' => NULL,
                             'maxValue' => NULL,
                             'decimalSize' => NULL,
                             'decimalPrecision' => NULL,
                          )),
                          3 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                             'name' => 'Height',
                             'title' => 'Cartoon Height',
                             'tooltip' => '',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => '',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'unitWidth' => '',
                             'defaultUnit' => 'mm',
                             'validUnits' => 
                            array (
                              0 => 'mm',
                            ),
                             'unique' => false,
                             'autoConvert' => false,
                             'defaultValueGenerator' => '',
                             'width' => '',
                             'defaultValue' => NULL,
                             'integer' => false,
                             'unsigned' => false,
                             'minValue' => NULL,
                             'maxValue' => NULL,
                             'decimalSize' => NULL,
                             'decimalPrecision' => NULL,
                          )),
                          4 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\AdvancedManyToManyObjectRelation::__set_state(array(
                             'name' => 'Set',
                             'title' => 'Set',
                             'tooltip' => '',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => '',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => true,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'classes' => 
                            array (
                            ),
                             'displayMode' => NULL,
                             'pathFormatterClass' => '',
                             'maxItems' => NULL,
                             'visibleFields' => 'Image,id,key,Photo',
                             'allowToCreateNewObject' => false,
                             'allowToClearRelation' => true,
                             'optimizedAdminLoading' => false,
                             'enableTextSelection' => false,
                             'visibleFieldDefinitions' => 
                            array (
                            ),
                             'width' => '',
                             'height' => '',
                             'allowedClassId' => 'Accessory',
                             'columns' => 
                            array (
                              0 => 
                              array (
                                'type' => 'number',
                                'position' => 1,
                                'key' => 'Quantity',
                                'label' => 'Quantity',
                              ),
                            ),
                             'columnKeys' => 
                            array (
                              0 => 'Quantity',
                            ),
                             'enableBatchEdit' => false,
                             'allowMultipleAssignments' => false,
                          )),
                        ),
                         'layout' => NULL,
                         'referencedFields' => 
                        array (
                        ),
                         'fieldDefinitionsCache' => NULL,
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/puzzle.svg',
                     'labelWidth' => 100,
                     'labelAlign' => 'left',
                  )),
                  8 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Factory',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Factory',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Table::__set_state(array(
                         'name' => 'BOM',
                         'title' => 'Elements',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'cols' => 21,
                         'colsFixed' => true,
                         'rows' => NULL,
                         'rowsFixed' => false,
                         'data' => '',
                         'columnConfigActivated' => true,
                         'columnConfig' => 
                        array (
                          0 => 
                          array (
                            'key' => 'id',
                            'label' => 'id',
                          ),
                          1 => 
                          array (
                            'key' => 'Code',
                            'label' => 'Code',
                          ),
                          2 => 
                          array (
                            'key' => 'Name',
                            'label' => 'Name',
                          ),
                          3 => 
                          array (
                            'key' => 'Description',
                            'label' => 'Description',
                          ),
                          4 => 
                          array (
                            'key' => 'Quantity',
                            'label' => 'Quantity',
                          ),
                          5 => 
                          array (
                            'key' => 'Length',
                            'label' => 'Length',
                          ),
                          6 => 
                          array (
                            'key' => 'Width',
                            'label' => 'Width',
                          ),
                          7 => 
                          array (
                            'key' => 'Material',
                            'label' => 'Material',
                          ),
                          8 => 
                          array (
                            'key' => 'BorderTop',
                            'label' => 'BorderTop',
                          ),
                          9 => 
                          array (
                            'key' => 'BorderRight',
                            'label' => 'BorderRight',
                          ),
                          10 => 
                          array (
                            'key' => 'BorderBottom',
                            'label' => 'BorderBottom',
                          ),
                          11 => 
                          array (
                            'key' => 'BorderLeft',
                            'label' => 'BorderLeft',
                          ),
                          12 => 
                          array (
                            'key' => 'Grain',
                            'label' => 'Grain',
                          ),
                          13 => 
                          array (
                            'key' => 'Price',
                            'label' => 'Price',
                          ),
                          14 => 
                          array (
                            'key' => 'Mass',
                            'label' => 'Mass',
                          ),
                          15 => 
                          array (
                            'key' => 'MaterialName',
                            'label' => 'MaterialName',
                          ),
                          16 => 
                          array (
                            'key' => 'MaterialVendor',
                            'label' => 'MaterialVendor',
                          ),
                          17 => 
                          array (
                            'key' => 'extra1Name',
                            'label' => 'Extra1Name',
                          ),
                          18 => 
                          array (
                            'key' => 'extra1Value',
                            'label' => 'Extra1Value',
                          ),
                          19 => 
                          array (
                            'key' => 'extra2Name',
                            'label' => 'Extra2Name',
                          ),
                          20 => 
                          array (
                            'key' => 'extra2Value',
                            'label' => 'Extra2Value',
                          ),
                        ),
                         'height' => '',
                         'width' => '100%',
                      )),
                      1 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Layout\Text::__set_state(array(
                         'name' => 'Layout',
                         'type' => NULL,
                         'region' => NULL,
                         'title' => '',
                         'width' => '',
                         'height' => '',
                         'collapsible' => false,
                         'collapsed' => false,
                         'bodyStyle' => '',
                         'datatype' => 'layout',
                         'children' => 
                        array (
                        ),
                         'locked' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'fieldtype' => 'text',
                         'html' => '<h2>Programy CNC</h2>',
                         'renderingClass' => '',
                         'renderingData' => '',
                         'border' => false,
                      )),
                      2 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Layout\Tabpanel::__set_state(array(
                         'name' => 'Programy CNC',
                         'type' => NULL,
                         'region' => NULL,
                         'title' => '',
                         'width' => '',
                         'height' => '',
                         'collapsible' => false,
                         'collapsed' => false,
                         'bodyStyle' => '',
                         'datatype' => 'layout',
                         'children' => 
                        array (
                          0 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Skipper100',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'BIESSE Skipper 100',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToManyRelation::__set_state(array(
                                 'name' => 'SkipperCNC',
                                 'title' => 'Skipper - programy CNC',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => true,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'classes' => 
                                array (
                                ),
                                 'displayMode' => NULL,
                                 'pathFormatterClass' => '',
                                 'maxItems' => NULL,
                                 'assetInlineDownloadAllowed' => true,
                                 'assetUploadPath' => '/CNC/BIESSE-SKIPPER-100/X1',
                                 'allowToClearRelation' => true,
                                 'objectsAllowed' => false,
                                 'assetsAllowed' => true,
                                 'assetTypes' => 
                                array (
                                ),
                                 'documentsAllowed' => false,
                                 'documentTypes' => 
                                array (
                                ),
                                 'enableTextSelection' => false,
                                 'width' => '',
                                 'height' => '',
                              )),
                              1 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToManyRelation::__set_state(array(
                                 'name' => 'SkipperCNC2',
                                 'title' => 'Skipper - programy CNC podwójne',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => true,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'classes' => 
                                array (
                                ),
                                 'displayMode' => NULL,
                                 'pathFormatterClass' => '',
                                 'maxItems' => NULL,
                                 'assetInlineDownloadAllowed' => true,
                                 'assetUploadPath' => '/CNC/BIESSE-SKIPPER-100/X2',
                                 'allowToClearRelation' => true,
                                 'objectsAllowed' => false,
                                 'assetsAllowed' => true,
                                 'assetTypes' => 
                                array (
                                ),
                                 'documentsAllowed' => false,
                                 'documentTypes' => 
                                array (
                                ),
                                 'enableTextSelection' => false,
                                 'width' => '',
                                 'height' => '',
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/LOGO/biesse.jpg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                          1 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Master',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Lazzoni Master',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToManyRelation::__set_state(array(
                                 'name' => 'MasterCNC',
                                 'title' => 'Master - programy CNC',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => true,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'classes' => 
                                array (
                                ),
                                 'displayMode' => NULL,
                                 'pathFormatterClass' => '',
                                 'maxItems' => NULL,
                                 'assetInlineDownloadAllowed' => true,
                                 'assetUploadPath' => '/CNC/LAZZONI-MASTER/X1',
                                 'allowToClearRelation' => true,
                                 'objectsAllowed' => false,
                                 'assetsAllowed' => true,
                                 'assetTypes' => 
                                array (
                                ),
                                 'documentsAllowed' => false,
                                 'documentTypes' => 
                                array (
                                ),
                                 'enableTextSelection' => false,
                                 'width' => '',
                                 'height' => '',
                              )),
                              1 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToManyRelation::__set_state(array(
                                 'name' => 'MasterCNC2',
                                 'title' => 'Master - programy CNC podwójne',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => true,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'classes' => 
                                array (
                                ),
                                 'displayMode' => NULL,
                                 'pathFormatterClass' => '',
                                 'maxItems' => NULL,
                                 'assetInlineDownloadAllowed' => true,
                                 'assetUploadPath' => '/CNC/LAZZONI-MASTER/X2',
                                 'allowToClearRelation' => true,
                                 'objectsAllowed' => false,
                                 'assetsAllowed' => true,
                                 'assetTypes' => 
                                array (
                                ),
                                 'documentsAllowed' => false,
                                 'documentTypes' => 
                                array (
                                ),
                                 'enableTextSelection' => false,
                                 'width' => '',
                                 'height' => '',
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/LOGO/lazzoni.jpg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                        ),
                         'locked' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'fieldtype' => 'tabpanel',
                         'border' => false,
                         'tabPosition' => 'top',
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/factory.svg',
                     'labelWidth' => 100,
                     'labelAlign' => 'left',
                  )),
                  9 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Quality',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Quality',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\CalculatedValue::__set_state(array(
                         'name' => 'Quality',
                         'title' => 'Quality',
                         'tooltip' => 'Jakość danych

Stopień uzupełnienia danych produktu',
                         'mandatory' => false,
                         'noteditable' => true,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => true,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'elementType' => 'input',
                         'calculatorType' => 'class',
                         'calculatorExpression' => 'calcExprTest',
                         'calculatorClass' => 'App\\Model\\Quality\\QualityRate',
                         'columnLength' => 190,
                         'width' => '',
                      )),
                      1 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Fieldcollections::__set_state(array(
                         'name' => 'Description',
                         'title' => 'Description',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => true,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'allowedTypes' => 
                        array (
                          0 => 'Image',
                          1 => 'ImageText',
                          2 => 'ImageWideo',
                          3 => 'TextImage',
                          4 => 'Text',
                          5 => 'TextWideo',
                          6 => 'WideoImage',
                          7 => 'Wideo',
                          8 => 'WideoText',
                        ),
                         'lazyLoading' => true,
                         'maxItems' => NULL,
                         'disallowAddRemove' => false,
                         'disallowReorder' => false,
                         'collapsed' => false,
                         'collapsible' => false,
                         'border' => false,
                      )),
                      2 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Localizedfields::__set_state(array(
                         'name' => 'localizedfields',
                         'title' => '',
                         'tooltip' => NULL,
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => NULL,
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => true,
                         'visibleSearch' => true,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'children' => 
                        array (
                          0 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\Wysiwyg::__set_state(array(
                             'name' => 'Desc1',
                             'title' => 'Desc1',
                             'tooltip' => '',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => '',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'toolbarConfig' => '{
  "modules": {
    "toolbar": [
      ["code-block"],
      [{ "header": [1, 2, false] }],
      [{ "list": "ordered" }, { "list": "bullet" }],
      ["bold"]
    ]
  }
}',
                             'excludeFromSearchIndex' => false,
                             'maxCharacters' => '',
                             'height' => '',
                             'width' => '',
                          )),
                          1 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\Wysiwyg::__set_state(array(
                             'name' => 'Desc2',
                             'title' => 'Desc2',
                             'tooltip' => '',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => '',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'toolbarConfig' => '{
  "modules": {
    "toolbar": [
      ["code-block"],
      [{ "header": [1, 2, false] }],
      [{ "list": "ordered" }, { "list": "bullet" }],
      ["bold"]
    ]
  }
}',
                             'excludeFromSearchIndex' => false,
                             'maxCharacters' => '',
                             'height' => '',
                             'width' => '',
                          )),
                          2 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\Wysiwyg::__set_state(array(
                             'name' => 'Desc3',
                             'title' => 'Desc3',
                             'tooltip' => '',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => '',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'toolbarConfig' => '{
  "modules": {
    "toolbar": [
      ["code-block"],
      [{ "header": [1, 2, false] }],
      [{ "list": "ordered" }, { "list": "bullet" }],
      ["bold"]
    ]
  }
}',
                             'excludeFromSearchIndex' => false,
                             'maxCharacters' => '',
                             'height' => '',
                             'width' => '',
                          )),
                          3 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\Wysiwyg::__set_state(array(
                             'name' => 'Desc4',
                             'title' => 'Desc4',
                             'tooltip' => '',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => '',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'toolbarConfig' => '{
  "modules": {
    "toolbar": [
      ["code-block"],
      [{ "header": [1, 2, false] }],
      [{ "list": "ordered" }, { "list": "bullet" }],
      ["bold"]
    ]
  }
}',
                             'excludeFromSearchIndex' => false,
                             'maxCharacters' => '',
                             'height' => '',
                             'width' => '',
                          )),
                        ),
                         'region' => NULL,
                         'layout' => NULL,
                         'maxTabs' => NULL,
                         'border' => false,
                         'provideSplitView' => false,
                         'tabPosition' => 'top',
                         'hideLabelsWhenTabsReached' => NULL,
                         'referencedFields' => 
                        array (
                        ),
                         'permissionView' => NULL,
                         'permissionEdit' => NULL,
                         'labelWidth' => 100,
                         'labelAlign' => 'left',
                         'width' => '',
                         'height' => '',
                         'fieldDefinitionsCache' => NULL,
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/star.svg',
                     'labelWidth' => 100,
                     'labelAlign' => 'left',
                  )),
                  10 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Codes',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Codes',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Image::__set_state(array(
                         'name' => 'Drawing',
                         'title' => 'Label Drawing',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'uploadPath' => '/PRODUKTY-RYSUNKI',
                         'width' => 300,
                         'height' => 300,
                      )),
                      1 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
                         'name' => 'Barcode',
                         'title' => 'Barcode',
                         'tooltip' => 'Kod kreksowy

Domyślny kod kreskowy produktu tworzony na podstawie jego unikalnego identyfikatora (id z tabeli objects)',
                         'mandatory' => false,
                         'noteditable' => true,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'columnLength' => 190,
                         'regex' => '',
                         'regexFlags' => 
                        array (
                        ),
                         'unique' => false,
                         'showCharCount' => false,
                         'width' => '',
                         'defaultValueGenerator' => '',
                      )),
                      2 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Objectbricks::__set_state(array(
                         'name' => 'Codes',
                         'title' => 'Additional codes',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'allowedTypes' => 
                        array (
                          0 => 'IndexAgata',
                          1 => 'IndexMirjan24',
                          2 => 'IndexVente',
                          3 => 'IndexBogart',
                          4 => 'IndexCama',
                        ),
                         'maxItems' => NULL,
                         'border' => false,
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/UI/barcode.svg',
                     'labelWidth' => 100,
                     'labelAlign' => 'left',
                  )),
                  11 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Documents',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Documents',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToManyRelation::__set_state(array(
                         'name' => 'Documents',
                         'title' => 'Documents',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => true,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'classes' => 
                        array (
                        ),
                         'displayMode' => NULL,
                         'pathFormatterClass' => '',
                         'maxItems' => NULL,
                         'assetInlineDownloadAllowed' => true,
                         'assetUploadPath' => '',
                         'allowToClearRelation' => true,
                         'objectsAllowed' => false,
                         'assetsAllowed' => true,
                         'assetTypes' => 
                        array (
                          0 => 
                          array (
                            'assetTypes' => 'document',
                          ),
                        ),
                         'documentsAllowed' => false,
                         'documentTypes' => 
                        array (
                        ),
                         'enableTextSelection' => false,
                         'width' => '',
                         'height' => '',
                      )),
                      1 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToOneRelation::__set_state(array(
                         'name' => 'Instruction',
                         'title' => 'Instruction',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => true,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'classes' => 
                        array (
                        ),
                         'displayMode' => 'grid',
                         'pathFormatterClass' => '',
                         'assetInlineDownloadAllowed' => false,
                         'assetUploadPath' => '/INSTRUKCJE',
                         'allowToClearRelation' => true,
                         'objectsAllowed' => false,
                         'assetsAllowed' => true,
                         'assetTypes' => 
                        array (
                          0 => 
                          array (
                            'assetTypes' => 'document',
                          ),
                        ),
                         'documentsAllowed' => false,
                         'documentTypes' => 
                        array (
                        ),
                         'width' => '',
                      )),
                      2 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToOneRelation::__set_state(array(
                         'name' => 'InstructionUS',
                         'title' => 'Instruction US',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => true,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'classes' => 
                        array (
                        ),
                         'displayMode' => 'grid',
                         'pathFormatterClass' => '',
                         'assetInlineDownloadAllowed' => false,
                         'assetUploadPath' => '/INSTRUKCJE',
                         'allowToClearRelation' => true,
                         'objectsAllowed' => false,
                         'assetsAllowed' => true,
                         'assetTypes' => 
                        array (
                          0 => 
                          array (
                            'assetTypes' => 'document',
                          ),
                        ),
                         'documentsAllowed' => false,
                         'documentTypes' => 
                        array (
                        ),
                         'width' => '',
                      )),
                      3 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                         'name' => 'Layout',
                         'type' => NULL,
                         'region' => NULL,
                         'title' => 'Oznaczenia PL / EU',
                         'width' => '',
                         'height' => '',
                         'collapsible' => false,
                         'collapsed' => false,
                         'bodyStyle' => '',
                         'datatype' => 'layout',
                         'children' => 
                        array (
                          0 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\Checkbox::__set_state(array(
                             'name' => 'CE',
                             'title' => 'Oznaczenie CE ',
                             'tooltip' => '',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => 'float: left; margin-right: 24px;',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'defaultValue' => NULL,
                             'defaultValueGenerator' => '',
                          )),
                          1 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Text::__set_state(array(
                             'name' => 'Layout',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => '',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'text',
                             'html' => '<div style="height: 35px; overflow: hidden">
<img src="/UI/ce.jpg" height="35">
</div>',
                             'renderingClass' => '',
                             'renderingData' => '',
                             'border' => false,
                          )),
                          2 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\Checkbox::__set_state(array(
                             'name' => 'WEEE',
                             'title' => 'Oznaczenie WEEE',
                             'tooltip' => '',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => 'float: left; margin-right: 24px;',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'defaultValue' => NULL,
                             'defaultValueGenerator' => '',
                          )),
                          3 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Text::__set_state(array(
                             'name' => 'Layout',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => '',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'text',
                             'html' => '<div style="height: 35px; overflow: hidden">
<img src="/UI/weee.jpg" height="35">
</div>',
                             'renderingClass' => '',
                             'renderingData' => '',
                             'border' => false,
                          )),
                          4 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Data\Checkbox::__set_state(array(
                             'name' => 'ROHS',
                             'title' => 'Oznaczenie ROHS',
                             'tooltip' => '',
                             'mandatory' => false,
                             'noteditable' => false,
                             'index' => false,
                             'locked' => false,
                             'style' => 'float: left; margin-right: 24px;',
                             'permissions' => NULL,
                             'fieldtype' => '',
                             'relationType' => false,
                             'invisible' => false,
                             'visibleGridView' => false,
                             'visibleSearch' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'defaultValue' => NULL,
                             'defaultValueGenerator' => '',
                          )),
                          5 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Text::__set_state(array(
                             'name' => 'Layout',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => '',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'text',
                             'html' => '<div style="height: 35px; overflow: hidden">
<img src="/UI/rohs.jpg" height="35">
</div>',
                             'renderingClass' => '',
                             'renderingData' => '',
                             'border' => false,
                          )),
                        ),
                         'locked' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'fieldtype' => 'panel',
                         'layout' => NULL,
                         'border' => false,
                         'icon' => '',
                         'labelWidth' => 220,
                         'labelAlign' => 'left',
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/file.svg',
                     'labelWidth' => 100,
                     'labelAlign' => 'left',
                  )),
                  12 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Integrations',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Integrations',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Layout\Accordion::__set_state(array(
                         'name' => 'Channels',
                         'type' => NULL,
                         'region' => NULL,
                         'title' => '',
                         'width' => '',
                         'height' => '',
                         'collapsible' => false,
                         'collapsed' => false,
                         'bodyStyle' => '',
                         'datatype' => 'layout',
                         'children' => 
                        array (
                          0 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Prestashop',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Prestashop 8',
                             'width' => '',
                             'height' => '',
                             'collapsible' => true,
                             'collapsed' => true,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\BooleanSelect::__set_state(array(
                                 'name' => 'ps_megstyl_pl',
                                 'title' => 'Publish on megstyl.pl',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'yesLabel' => 'Yes',
                                 'noLabel' => 'No',
                                 'emptyLabel' => '',
                                 'options' => 
                                array (
                                  0 => 
                                  array (
                                    'key' => '',
                                    'value' => 0,
                                  ),
                                  1 => 
                                  array (
                                    'key' => 'Yes',
                                    'value' => 1,
                                  ),
                                  2 => 
                                  array (
                                    'key' => 'No',
                                    'value' => -1,
                                  ),
                                ),
                                 'width' => '',
                              )),
                              1 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToOneRelation::__set_state(array(
                                 'name' => 'ps_megstyl_pl_parent',
                                 'title' => 'Parent group',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => true,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'classes' => 
                                array (
                                  0 => 
                                  array (
                                    'classes' => 'Group',
                                  ),
                                ),
                                 'displayMode' => 'grid',
                                 'pathFormatterClass' => '',
                                 'assetInlineDownloadAllowed' => false,
                                 'assetUploadPath' => '',
                                 'allowToClearRelation' => true,
                                 'objectsAllowed' => true,
                                 'assetsAllowed' => false,
                                 'assetTypes' => 
                                array (
                                ),
                                 'documentsAllowed' => false,
                                 'documentTypes' => 
                                array (
                                ),
                                 'width' => '',
                              )),
                              2 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Numeric::__set_state(array(
                                 'name' => 'ps_megstyl_pl_id',
                                 'title' => 'Id',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'integer' => false,
                                 'unsigned' => false,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'unique' => false,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                                 'width' => 220,
                                 'defaultValueGenerator' => '',
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/LOGO/prestashop.png',
                             'labelWidth' => 90,
                             'labelAlign' => 'left',
                          )),
                          1 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Subiekt GT',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Subiekt GT',
                             'width' => '',
                             'height' => '',
                             'collapsible' => true,
                             'collapsed' => true,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Layout\Text::__set_state(array(
                                 'name' => 'Layout',
                                 'type' => NULL,
                                 'region' => NULL,
                                 'title' => '',
                                 'width' => '',
                                 'height' => '',
                                 'collapsible' => false,
                                 'collapsed' => false,
                                 'bodyStyle' => '',
                                 'datatype' => 'layout',
                                 'children' => 
                                array (
                                ),
                                 'locked' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'fieldtype' => 'text',
                                 'html' => '<div class="alert alert-warning">
Not used in common version. Shown as a placeholder
</div>',
                                 'renderingClass' => '',
                                 'renderingData' => '',
                                 'border' => false,
                              )),
                              1 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Checkbox::__set_state(array(
                                 'name' => 'sgt',
                                 'title' => 'Subiekt GT',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'defaultValueGenerator' => '',
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/LOGO/sgt.png',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                          2 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Baselinker',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Baselinker',
                             'width' => '',
                             'height' => '',
                             'collapsible' => true,
                             'collapsed' => true,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\AdvancedManyToManyObjectRelation::__set_state(array(
                                 'name' => 'BaselinkerCatalog',
                                 'title' => 'Baselinker Catalog',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => true,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'classes' => 
                                array (
                                ),
                                 'displayMode' => NULL,
                                 'pathFormatterClass' => '',
                                 'maxItems' => NULL,
                                 'visibleFields' => 'key,CatalogId,Name',
                                 'allowToCreateNewObject' => false,
                                 'allowToClearRelation' => true,
                                 'optimizedAdminLoading' => false,
                                 'enableTextSelection' => false,
                                 'visibleFieldDefinitions' => 
                                array (
                                ),
                                 'width' => '',
                                 'height' => '',
                                 'allowedClassId' => 'BaselinkerCatalog',
                                 'columns' => 
                                array (
                                  0 => 
                                  array (
                                    'type' => 'number',
                                    'position' => 1,
                                    'key' => 'ProductId',
                                    'label' => 'Product Id',
                                    'id' => 'extModel9950-1',
                                  ),
                                  1 => 
                                  array (
                                    'type' => 'text',
                                    'position' => 2,
                                    'key' => 'Version',
                                    'label' => 'Version',
                                    'id' => 'extModel9950-2',
                                  ),
                                ),
                                 'columnKeys' => 
                                array (
                                  0 => 'ProductId',
                                  1 => 'Version',
                                ),
                                 'enableBatchEdit' => false,
                                 'allowMultipleAssignments' => false,
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/LOGO/base.png',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                          3 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'OBI',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'OBI',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Select::__set_state(array(
                                 'name' => 'OBI',
                                 'title' => 'OBI',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'options' => 
                                array (
                                  0 => 
                                  array (
                                    'key' => 'Yes',
                                    'value' => 'YES',
                                    'id' => 'extModel19334-1',
                                  ),
                                  1 => 
                                  array (
                                    'key' => 'No',
                                    'value' => 'NO',
                                    'id' => 'extModel19334-2',
                                  ),
                                  2 => 
                                  array (
                                    'key' => 'Retired',
                                    'value' => 'RETIRED',
                                    'id' => 'extModel19334-3',
                                  ),
                                ),
                                 'defaultValue' => 'NO',
                                 'columnLength' => 190,
                                 'dynamicOptions' => false,
                                 'defaultValueGenerator' => '',
                                 'width' => '',
                                 'optionsProviderType' => 'configure',
                                 'optionsProviderClass' => '',
                                 'optionsProviderData' => '',
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/LOGO/obi.jpg',
                             'labelWidth' => 100,
                             'labelAlign' => 'left',
                          )),
                          4 => 
                          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                             'name' => 'Optimik 3',
                             'type' => NULL,
                             'region' => NULL,
                             'title' => 'Optimik 3',
                             'width' => '',
                             'height' => '',
                             'collapsible' => false,
                             'collapsed' => false,
                             'bodyStyle' => '',
                             'datatype' => 'layout',
                             'children' => 
                            array (
                              0 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
                                 'name' => 'OptimikExportSku',
                                 'title' => 'Optimik Export Sku',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => 'NO',
                                 'columnLength' => 190,
                                 'regex' => '',
                                 'regexFlags' => 
                                array (
                                ),
                                 'unique' => false,
                                 'showCharCount' => false,
                                 'width' => '',
                                 'defaultValueGenerator' => '',
                              )),
                              1 => 
                              \Pimcore\Model\DataObject\ClassDefinition\Data\Numeric::__set_state(array(
                                 'name' => 'OptimikExportSerieSize',
                                 'title' => 'Optimik Export Serie Size',
                                 'tooltip' => '',
                                 'mandatory' => false,
                                 'noteditable' => false,
                                 'index' => false,
                                 'locked' => false,
                                 'style' => '',
                                 'permissions' => NULL,
                                 'fieldtype' => '',
                                 'relationType' => false,
                                 'invisible' => false,
                                 'visibleGridView' => false,
                                 'visibleSearch' => false,
                                 'blockedVarsForExport' => 
                                array (
                                ),
                                 'defaultValue' => NULL,
                                 'integer' => true,
                                 'unsigned' => true,
                                 'minValue' => NULL,
                                 'maxValue' => NULL,
                                 'unique' => false,
                                 'decimalSize' => NULL,
                                 'decimalPrecision' => NULL,
                                 'width' => '',
                                 'defaultValueGenerator' => '',
                              )),
                            ),
                             'locked' => false,
                             'blockedVarsForExport' => 
                            array (
                            ),
                             'fieldtype' => 'panel',
                             'layout' => NULL,
                             'border' => false,
                             'icon' => '/LOGO/optimik.jpeg',
                             'labelWidth' => 200,
                             'labelAlign' => 'left',
                          )),
                        ),
                         'locked' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'fieldtype' => 'accordion',
                         'border' => false,
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4NCjwhLS0gR2VuZXJhdG9yOiBBZG9iZSBJbGx1c3RyYXRvciAyMi4xLjAsIFNWRyBFeHBvcnQgUGx1Zy1JbiAuIFNWRyBWZXJzaW9uOiA2LjAwIEJ1aWxkIDApICAtLT4NCjxzdmcgdmVyc2lvbj0iMS4xIiBpZD0iRWJlbmVfMSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgeD0iMHB4IiB5PSIwcHgiDQoJIHdpZHRoPSIyNHB4IiBoZWlnaHQ9IjI0cHgiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZW5hYmxlLWJhY2tncm91bmQ9Im5ldyAwIDAgMjQgMjQiIHhtbDpzcGFjZT0icHJlc2VydmUiPg0KPHJlY3QgeD0iMy4yIiB5PSIxNS40IiB0cmFuc2Zvcm09Im1hdHJpeCgwLjc1OTcgLTAuNjUwMyAwLjY1MDMgMC43NTk3IC04LjgzNCA3Ljk5MzQpIiBmaWxsPSIjMjg3OEYwIiB3aWR0aD0iNi4zIiBoZWlnaHQ9IjEiLz4NCjxyZWN0IHg9IjUuOCIgeT0iNC45IiB0cmFuc2Zvcm09Im1hdHJpeCgwLjY1MSAtMC43NTkxIDAuNzU5MSAwLjY1MSAtMy44NjA4IDcuNTk5MykiIGZpbGw9IiMyODc4RjAiIHdpZHRoPSIxIiBoZWlnaHQ9IjYuMSIvPg0KPHJlY3QgeD0iMTAuOSIgeT0iNi4zIiB0cmFuc2Zvcm09Im1hdHJpeCgwLjUzMDQgLTAuODQ3OCAwLjg0NzggMC41MzA0IDAuOTI3MyAxNS4yNzY1KSIgZmlsbD0iIzI4NzhGMCIgd2lkdGg9IjYuNiIgaGVpZ2h0PSIxIi8+DQo8cmVjdCB4PSIxMy43IiB5PSIxMS41IiBmaWxsPSIjMjg3OEYwIiB3aWR0aD0iNi4zIiBoZWlnaHQ9IjEiLz4NCjxyZWN0IHg9IjEzLjgiIHk9IjEzLjkiIHRyYW5zZm9ybT0ibWF0cml4KDAuODQ3OCAtMC41MzAzIDAuNTMwMyAwLjg0NzggLTYuOTUxOSAxMC4xNzYyKSIgZmlsbD0iIzI4NzhGMCIgd2lkdGg9IjEiIGhlaWdodD0iNi42Ii8+DQo8Zz4NCgk8cGF0aCBmaWxsPSIjMjg3OEYwIiBkPSJNMTEsMTBjMS4xLDAsMiwwLjksMiwycy0wLjksMi0yLDJzLTItMC45LTItMlM5LjksMTAsMTEsMTAgTTExLDhjLTIuMiwwLTQsMS44LTQsNHMxLjgsNCw0LDRzNC0xLjgsNC00DQoJCVMxMy4yLDgsMTEsOEwxMSw4eiIvPg0KPC9nPg0KPGNpcmNsZSBmaWxsPSIjMjg3OEYwIiBjeD0iNCIgY3k9IjYiIHI9IjIiLz4NCjxjaXJjbGUgZmlsbD0iIzI4NzhGMCIgY3g9IjQiIGN5PSIxOCIgcj0iMiIvPg0KPGNpcmNsZSBmaWxsPSIjMjg3OEYwIiBjeD0iMTYiIGN5PSI0IiByPSIyIi8+DQo8Y2lyY2xlIGZpbGw9IiMyODc4RjAiIGN4PSIxNiIgY3k9IjIwIiByPSIyIi8+DQo8Y2lyY2xlIGZpbGw9IiMyODc4RjAiIGN4PSIyMCIgY3k9IjEyIiByPSIyIi8+DQo8L3N2Zz4NCg==',
                     'labelWidth' => 100,
                     'labelAlign' => 'left',
                  )),
                  13 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Prices (old)',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Prices (old)',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\QuantityValue::__set_state(array(
                         'name' => 'BasePrice',
                         'title' => 'Base Price',
                         'tooltip' => 'Cena bazowa

Cena zakupu produktu u producenta lub techniczny koszt wytworzenia przy własnej produkcji',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'unitWidth' => '',
                         'defaultUnit' => 'PLN',
                         'validUnits' => 
                        array (
                          0 => 'PLN',
                          1 => 'USD',
                          2 => 'EUR',
                          3 => 'GBP',
                        ),
                         'unique' => false,
                         'autoConvert' => false,
                         'defaultValueGenerator' => '',
                         'width' => '',
                         'defaultValue' => NULL,
                         'integer' => false,
                         'unsigned' => false,
                         'minValue' => NULL,
                         'maxValue' => NULL,
                         'decimalSize' => NULL,
                         'decimalPrecision' => NULL,
                      )),
                      1 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\AdvancedManyToManyObjectRelation::__set_state(array(
                         'name' => 'Price',
                         'title' => 'Price',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => true,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'classes' => 
                        array (
                        ),
                         'displayMode' => NULL,
                         'pathFormatterClass' => '',
                         'maxItems' => NULL,
                         'visibleFields' => 'key',
                         'allowToCreateNewObject' => false,
                         'allowToClearRelation' => false,
                         'optimizedAdminLoading' => false,
                         'enableTextSelection' => false,
                         'visibleFieldDefinitions' => 
                        array (
                        ),
                         'width' => '',
                         'height' => '',
                         'allowedClassId' => 'Offer',
                         'columns' => 
                        array (
                          0 => 
                          array (
                            'type' => 'number',
                            'position' => 1,
                            'key' => 'Price',
                            'label' => 'Price',
                            'value' => '',
                            'width' => NULL,
                          ),
                          1 => 
                          array (
                            'type' => 'text',
                            'position' => 2,
                            'key' => 'Currency',
                            'label' => 'Currency',
                            'value' => '',
                            'width' => NULL,
                          ),
                          2 => 
                          array (
                            'type' => 'bool',
                            'position' => 3,
                            'key' => 'Fixed',
                            'label' => 'Is Fixed?',
                          ),
                        ),
                         'columnKeys' => 
                        array (
                          0 => 'Price',
                          1 => 'Currency',
                          2 => 'Fixed',
                        ),
                         'enableBatchEdit' => false,
                         'allowMultipleAssignments' => false,
                      )),
                      2 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\AdvancedManyToManyObjectRelation::__set_state(array(
                         'name' => 'Pricing',
                         'title' => 'Pricing',
                         'tooltip' => 'Wycena

Wycena produktu lub innej usługi związanej z produktem, np. transport',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => true,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'classes' => 
                        array (
                        ),
                         'displayMode' => NULL,
                         'pathFormatterClass' => '',
                         'maxItems' => NULL,
                         'visibleFields' => 'fullpath,Countries',
                         'allowToCreateNewObject' => false,
                         'allowToClearRelation' => true,
                         'optimizedAdminLoading' => false,
                         'enableTextSelection' => false,
                         'visibleFieldDefinitions' => 
                        array (
                        ),
                         'width' => '',
                         'height' => '',
                         'allowedClassId' => 'Pricing',
                         'columns' => 
                        array (
                          0 => 
                          array (
                            'type' => 'number',
                            'position' => 1,
                            'key' => 'Price',
                            'label' => 'Price',
                          ),
                          1 => 
                          array (
                            'type' => 'text',
                            'position' => 2,
                            'key' => 'Currency',
                            'label' => 'Currency',
                          ),
                        ),
                         'columnKeys' => 
                        array (
                          0 => 'Price',
                          1 => 'Currency',
                        ),
                         'enableBatchEdit' => false,
                         'allowMultipleAssignments' => false,
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/sales_performance.svg',
                     'labelWidth' => 100,
                     'labelAlign' => 'left',
                  )),
                ),
                 'locked' => false,
                 'blockedVarsForExport' => 
                array (
                ),
                 'fieldtype' => 'tabpanel',
                 'border' => false,
                 'tabPosition' => 'top',
              )),
            ),
             'locked' => false,
             'blockedVarsForExport' => 
            array (
            ),
             'fieldtype' => 'panel',
             'layout' => NULL,
             'border' => false,
             'icon' => '',
             'labelWidth' => 100,
             'labelAlign' => 'left',
          )),
          1 => 
          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
             'name' => 'System',
             'type' => NULL,
             'region' => 'east',
             'title' => '',
             'width' => 460,
             'height' => '',
             'collapsible' => false,
             'collapsed' => false,
             'bodyStyle' => '',
             'datatype' => 'layout',
             'children' => 
            array (
              0 => 
              \Pimcore\Model\DataObject\ClassDefinition\Layout\Tabpanel::__set_state(array(
                 'name' => 'Layout',
                 'type' => NULL,
                 'region' => NULL,
                 'title' => '',
                 'width' => '',
                 'height' => '',
                 'collapsible' => false,
                 'collapsed' => false,
                 'bodyStyle' => '',
                 'datatype' => 'layout',
                 'children' => 
                array (
                  0 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Layout',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'System data',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Image::__set_state(array(
                         'name' => 'Image',
                         'title' => 'Image',
                         'tooltip' => 'Zdjęcie

Główne zdjęcie produktu, najczęściej z przeźroczystym tłem',
                         'mandatory' => true,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => true,
                         'visibleSearch' => true,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'uploadPath' => '',
                         'width' => 400,
                         'height' => 400,
                      )),
                      1 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
                         'name' => 'Ean',
                         'title' => 'Ean',
                         'tooltip' => 'Kod EAN

Globalny identyfikator produktu (GTIN) z portalu mojegs1.pl.

Kod mozna przypisać za pomocą przycisku w górnym menu.',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => true,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'columnLength' => 190,
                         'regex' => '',
                         'regexFlags' => 
                        array (
                        ),
                         'unique' => true,
                         'showCharCount' => false,
                         'width' => 400,
                         'defaultValueGenerator' => '',
                      )),
                      2 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
                         'name' => 'MPN',
                         'title' => 'MPN',
                         'tooltip' => 'MPN - Manufacturer Product Number

Kod producenta',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'columnLength' => 190,
                         'regex' => '',
                         'regexFlags' => 
                        array (
                        ),
                         'unique' => false,
                         'showCharCount' => false,
                         'width' => 400,
                         'defaultValueGenerator' => '',
                      )),
                      3 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
                         'name' => 'KeyCopy',
                         'title' => 'Key Copy',
                         'tooltip' => '',
                         'mandatory' => false,
                         'noteditable' => true,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'defaultValue' => NULL,
                         'columnLength' => 400,
                         'regex' => '',
                         'regexFlags' => 
                        array (
                        ),
                         'unique' => false,
                         'showCharCount' => false,
                         'width' => '',
                         'defaultValueGenerator' => '',
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/tools.svg',
                     'labelWidth' => 100,
                     'labelAlign' => 'top',
                  )),
                  1 => 
                  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
                     'name' => 'Layout',
                     'type' => NULL,
                     'region' => NULL,
                     'title' => 'Model',
                     'width' => '',
                     'height' => '',
                     'collapsible' => false,
                     'collapsed' => false,
                     'bodyStyle' => '',
                     'datatype' => 'layout',
                     'children' => 
                    array (
                      0 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ImageGallery::__set_state(array(
                         'name' => 'ImagesModel',
                         'title' => 'Images of model (2000 x 2000)',
                         'tooltip' => 'Zdjęcia wspólne dla modelu produktu

Przykładowo: rysunek z wymiarami',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => 'margin: 0;',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => false,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'uploadPath' => '',
                         'ratioX' => NULL,
                         'ratioY' => NULL,
                         'predefinedDataTemplates' => '',
                         'height' => 380,
                         'width' => 380,
                      )),
                      1 => 
                      \Pimcore\Model\DataObject\ClassDefinition\Data\ManyToOneRelation::__set_state(array(
                         'name' => 'Model3DStep',
                         'title' => 'Model 3D .step',
                         'tooltip' => 'Model 3D z rozszerzeniem .step',
                         'mandatory' => false,
                         'noteditable' => false,
                         'index' => false,
                         'locked' => false,
                         'style' => '',
                         'permissions' => NULL,
                         'fieldtype' => '',
                         'relationType' => true,
                         'invisible' => false,
                         'visibleGridView' => false,
                         'visibleSearch' => false,
                         'blockedVarsForExport' => 
                        array (
                        ),
                         'classes' => 
                        array (
                        ),
                         'displayMode' => 'grid',
                         'pathFormatterClass' => '',
                         'assetInlineDownloadAllowed' => false,
                         'assetUploadPath' => '/MODELE',
                         'allowToClearRelation' => true,
                         'objectsAllowed' => false,
                         'assetsAllowed' => true,
                         'assetTypes' => 
                        array (
                        ),
                         'documentsAllowed' => false,
                         'documentTypes' => 
                        array (
                        ),
                         'width' => 250,
                      )),
                    ),
                     'locked' => false,
                     'blockedVarsForExport' => 
                    array (
                    ),
                     'fieldtype' => 'panel',
                     'layout' => NULL,
                     'border' => false,
                     'icon' => '/bundles/pimcoreadmin/img/flat-color-icons/ruler.svg',
                     'labelWidth' => 50,
                     'labelAlign' => 'top',
                  )),
                ),
                 'locked' => false,
                 'blockedVarsForExport' => 
                array (
                ),
                 'fieldtype' => 'tabpanel',
                 'border' => false,
                 'tabPosition' => 'top',
              )),
            ),
             'locked' => false,
             'blockedVarsForExport' => 
            array (
            ),
             'fieldtype' => 'panel',
             'layout' => '',
             'border' => false,
             'icon' => '',
             'labelWidth' => 120,
             'labelAlign' => 'top',
          )),
          2 => 
          \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
             'name' => 'Layout',
             'type' => NULL,
             'region' => 'south',
             'title' => '',
             'width' => '',
             'height' => '',
             'collapsible' => false,
             'collapsed' => false,
             'bodyStyle' => '',
             'datatype' => 'layout',
             'children' => 
            array (
              0 => 
              \Pimcore\Model\DataObject\ClassDefinition\Data\Select::__set_state(array(
                 'name' => 'Status',
                 'title' => 'Status',
                 'tooltip' => '',
                 'mandatory' => true,
                 'noteditable' => false,
                 'index' => false,
                 'locked' => false,
                 'style' => 'width: 400px; float: left;',
                 'permissions' => NULL,
                 'fieldtype' => '',
                 'relationType' => false,
                 'invisible' => false,
                 'visibleGridView' => false,
                 'visibleSearch' => false,
                 'blockedVarsForExport' => 
                array (
                ),
                 'options' => 
                array (
                  0 => 
                  array (
                    'key' => 'Active (sellable)',
                    'value' => 'Active',
                  ),
                  1 => 
                  array (
                    'key' => 'Sale',
                    'value' => 'Sale',
                  ),
                  2 => 
                  array (
                    'key' => 'End of Life (not sellable)',
                    'value' => 'EoF',
                  ),
                ),
                 'defaultValue' => 'Active',
                 'columnLength' => 190,
                 'dynamicOptions' => false,
                 'defaultValueGenerator' => '',
                 'width' => '',
                 'optionsProviderType' => 'configure',
                 'optionsProviderClass' => '',
                 'optionsProviderData' => '',
              )),
              1 => 
              \Pimcore\Model\DataObject\ClassDefinition\Data\Select::__set_state(array(
                 'name' => 'ObjectType',
                 'title' => 'Product type',
                 'tooltip' => 'Typ produktu

Wyróżnia się następujące typy produktu:

- VIRTUAL - Obiekt wirtualny, który nie może być sprzedany (brakuje mu ukonkretnień), natomiast pomaga w grupowaniu produktów i ułatwia uzupełnianie danych dzięki dziedziczeniu

- MODEL - Obiekt abstrakcyjny, który stanowi Produkt w rozumieniu wariantowości. Zawiera wspólne cechy produktów końcowych, które można opublikować końcowemu klientowi

- SKU - realizacja produktu, którą można składować w magazynie, jednak nie jest przeznaczona do bezpośredniej sprzedaży, ponieważ nie stanowi produktu pełnowartościowego, którym zainteresowany jest klient

- ACTUAL - Konkretna realizacja produktu. Można go sprzedać lub kupić, nie zawiera danych abstrakcyjnych.',
                 'mandatory' => true,
                 'noteditable' => false,
                 'index' => false,
                 'locked' => false,
                 'style' => 'width: 400px; float: right;',
                 'permissions' => NULL,
                 'fieldtype' => '',
                 'relationType' => false,
                 'invisible' => false,
                 'visibleGridView' => false,
                 'visibleSearch' => false,
                 'blockedVarsForExport' => 
                array (
                ),
                 'options' => 
                array (
                  0 => 
                  array (
                    'key' => 'ACTUAL',
                    'value' => 'ACTUAL',
                  ),
                  1 => 
                  array (
                    'key' => 'VIRTUAL',
                    'value' => 'VIRTUAL',
                  ),
                  2 => 
                  array (
                    'key' => 'MODEL',
                    'value' => 'MODEL',
                  ),
                  3 => 
                  array (
                    'key' => 'SKU',
                    'value' => 'SKU',
                  ),
                ),
                 'defaultValue' => 'ACTUAL',
                 'columnLength' => 190,
                 'dynamicOptions' => false,
                 'defaultValueGenerator' => '',
                 'width' => 400,
                 'optionsProviderType' => 'configure',
                 'optionsProviderClass' => '',
                 'optionsProviderData' => '',
              )),
              2 => 
              \Pimcore\Model\DataObject\ClassDefinition\Data\CalculatedValue::__set_state(array(
                 'name' => 'InStock',
                 'title' => 'Stan magazynowy',
                 'tooltip' => '',
                 'mandatory' => false,
                 'noteditable' => true,
                 'index' => false,
                 'locked' => false,
                 'style' => 'float: right; margin-right: 24px;',
                 'permissions' => NULL,
                 'fieldtype' => '',
                 'relationType' => false,
                 'invisible' => false,
                 'visibleGridView' => false,
                 'visibleSearch' => false,
                 'blockedVarsForExport' => 
                array (
                ),
                 'elementType' => 'input',
                 'calculatorType' => 'expression',
                 'calculatorExpression' => 'object.getStock()',
                 'calculatorClass' => '',
                 'columnLength' => 190,
                 'width' => '',
              )),
            ),
             'locked' => false,
             'blockedVarsForExport' => 
            array (
            ),
             'fieldtype' => 'panel',
             'layout' => '',
             'border' => true,
             'icon' => '',
             'labelWidth' => 180,
             'labelAlign' => 'left',
          )),
        ),
         'locked' => false,
         'blockedVarsForExport' => 
        array (
        ),
         'fieldtype' => 'region',
         'icon' => '',
      )),
    ),
     'locked' => false,
     'blockedVarsForExport' => 
    array (
    ),
     'fieldtype' => 'panel',
     'layout' => NULL,
     'border' => false,
     'icon' => NULL,
     'labelWidth' => 100,
     'labelAlign' => 'left',
  )),
   'icon' => '/UI/square-red.svg',
   'group' => '',
   'showAppLoggerTab' => false,
   'linkGeneratorReference' => '',
   'previewGeneratorReference' => '',
   'compositeIndices' => 
  array (
  ),
   'showFieldLookup' => false,
   'propertyVisibility' => 
  array (
    'grid' => 
    array (
      'id' => true,
      'key' => true,
      'path' => true,
      'published' => true,
      'modificationDate' => true,
      'creationDate' => false,
    ),
    'search' => 
    array (
      'id' => true,
      'key' => true,
      'path' => true,
      'published' => false,
      'modificationDate' => true,
      'creationDate' => false,
    ),
  ),
   'enableGridLocking' => false,
   'deletedDataComponents' => 
  array (
  ),
   'blockedVarsForExport' => 
  array (
  ),
   'fieldDefinitionsCache' => 
  array (
  ),
   'activeDispatchingEvents' => 
  array (
  ),
));
