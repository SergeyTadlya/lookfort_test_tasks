<?php
use Bitrix\Main\Loader;

if (!Loader::includeModule('rest')) {
    return;
}

AddEventHandler('rest', 'OnRestServiceBuildDescription', array('\CustomRestAPI', 'OnRestServiceBuildDescription'));

/**
 * Class CustomRestAPI
 */
class CustomRestAPI extends \IRestService
{
    /**
     * @return array[]
     */
    public static function OnRestServiceBuildDescription(): array
    {
        return [
            'custom.api' => [
                'custom.api.company.ids.get' => [
                    'callback' => [__CLASS__, 'getCompanyIdsByResponsibleIds'],
                    'options' => [],
                ],
            ]
        ];
    }

    /**
     * Get Company Ids by responsible list
     *
     * @param array $query
     * @param $nav
     * @param CRestServer $server
     *
     * @return array
     * @throws Exception
     */
    public static function getCompanyIdsByResponsibleIds(array $query, $nav, \CRestServer $server): array
    {
        return getCompanyIds([
            '@ASSIGNED_BY_ID' => (array)$query['responsibleIds']
        ]);
    }
}
