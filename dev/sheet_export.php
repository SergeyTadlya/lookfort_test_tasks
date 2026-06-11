<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

$spreadsheetId = '';

try {
    $importer = new BitrixSheetImporter();
    $fileUrl = $importer->run($spreadsheetId, __DIR__ . '/result.xls');
    echo '<pre>'; print_r($fileUrl); echo '</pre>';
} catch (Exception $e) {
    echo '<pre>'; print_r($e); echo '</pre>';
}