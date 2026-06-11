<?php
use Bitrix\Crm\CompanyTable;

/**
 * Load all files from folder
 *
 * @param string $pathDirectory
 * @return void
 */
function loadCatalog(string $pathDirectory): void
{
    if (is_dir($pathDirectory)) {
        $directory = new RecursiveDirectoryIterator($pathDirectory);
        $iterator = new RecursiveIteratorIterator($directory);
        foreach ($iterator as $entry)
            if ($entry->isFile())
                require_once $entry->getPathname();
    }
}

/**
 * Get Company Ids by custom filter
 *
 * @param array $arFilter
 *
 * @return array
 * @throws Exception
 */
function getCompanyIds(array $arFilter = []): array
{
    $dbResult = CompanyTable::getList(
        array(
            'filter' => $arFilter,
            'select' => ['ID']
        )
    );
    $results = [];
    while($fields = $dbResult->fetch())
    {
        $results[] = (int)$fields['ID'];
    }

    return $results;
}

/**
 * Send request via curl
 *
 * @param string $url
 * @param array $arHeaders
 * @param array $queryParams
 * @param array $arBody
 * @param bool $isPost
 *
 * @return array
 */
function sendRequest(string $url, array $arHeaders = [], array $queryParams = [], array $arBody = [], bool $isPost = false): array
{
    if ($queryParams)
        $url = "$url?" . http_build_query($queryParams);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_HTTPHEADER, $arHeaders);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    if ($isPost) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($arBody));
        curl_setopt($ch, CURLOPT_POST, true);
    }

    $curl_response = curl_exec($ch);
    $http_info = curl_getinfo($ch);
    curl_close($ch);

    if ($http_info['http_code'] != 200) {
        $arRes = [
            'success' => false,
            'error' => curl_errno($ch),
            'error_description' => curl_error($ch)
        ];
    } else {
        $arRes = [
            'success' => true,
            'data' => json_decode($curl_response, true)
        ];
    }

    return array_merge($arRes, ['http_code' => $http_info['http_code']]);
}
