<?php
define("NOT_CHECK_PERMISSIONS", true);

require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

$responsibleIdOne = 3;
$responsibleIdTwo = 25;
$webhookUrl = '';

// get company ids by one responsible
try {
    $arCompanyIdsByResponsible = getCompanyIds([
        'ASSIGNED_BY_ID' => $responsibleIdOne,
    ]);
    echo '<pre>'; print_r($arCompanyIdsByResponsible); echo '</pre>';
} catch (Exception $e) {
    echo '<pre>'; print_r($e->getMessage()); echo '</pre>';
}

// get company ids by several responsible
try {
    $arCompanyIdsBySeveralResponsible = getCompanyIds([
        '@ASSIGNED_BY_ID' => [$responsibleIdOne, $responsibleIdTwo],
    ]);
    echo '<pre>'; print_r($arCompanyIdsBySeveralResponsible); echo '</pre>';
} catch (Exception $e) {
    echo '<pre>'; print_r($e->getMessage()); echo '</pre>';
}

// get company ids by responsible by their id range
try {
    $arCompanyIdsByResponsibleRange = getCompanyIds([
        '>=ASSIGNED_BY_ID' => $responsibleIdOne,
        '<=ASSIGNED_BY_ID' => $responsibleIdTwo,
    ]);
    echo '<pre>'; print_r($arCompanyIdsByResponsibleRange); echo '</pre>';
} catch (Exception $e) {
    echo '<pre>'; print_r($e->getMessage()); echo '</pre>';
}

// get company ids by responsible by their id range
echo '<pre>';
print_r(sendRequest(
    url: "$webhookUrl/custom.api.company.ids.get",
    queryParams: ['responsibleIds' => [$responsibleIdOne, $responsibleIdTwo]]
));
echo '</pre>';
