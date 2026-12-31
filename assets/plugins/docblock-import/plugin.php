<?php
include_once MODX_BASE_PATH . 'assets/plugins/docblock-import/DocblockImport.php';

if (event()->name === 'OnPluginFormRender') {
    event()->output(DocblockImport::button());
} elseif (event()->name === 'OnPluginFormSave') {
    DocblockImport::saveProperties((int) event()->params['id'], post_strvar('docblock_properties'));
}
