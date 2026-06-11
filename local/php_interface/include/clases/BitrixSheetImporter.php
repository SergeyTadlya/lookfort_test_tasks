<?php
use Bitrix\Crm\Service\Container;

/**
 * Class BitrixSheetImporter
 */
class BitrixSheetImporter
{
    private int $entityTypeId = 169;
    private string $domain = 'https://bitrix.lookfort.com';

    /**
     * Report generation and file capture
     *
     * @param string $spreadsheetId
     * @param string $outputFile
     *
     * @return string
     * @throws Exception
     */
    public function run(string $spreadsheetId, string $outputFile): string
    {
        $arRows = $this->readGoogleSheet($spreadsheetId);
        $arData = $this->saveCrmEntity($arRows);
        $this->exportExcel($arData, $outputFile);
        $relativePath = str_replace($_SERVER['DOCUMENT_ROOT'], '', $outputFile);

        return $this->domain . $relativePath;
    }

    /**
     * Save crm entity in bitrix
     *
     * @param array $rows
     *
     * @return array
     * @throws Exception
     */
    private function saveCrmEntity(array $rows): array
    {
        $factory = Container::getInstance()->getFactory($this->entityTypeId);
        if (!$factory) {
            throw new \Exception("Factory not found");
        }
        $data = [];
        foreach ($rows as $row) {
            $title = trim($row[0]);
            $assignedById = (int)$row[1];
            $item = $factory->createItem();
            $item->set('TITLE', $title);
            $item->set('ASSIGNED_BY_ID', $assignedById);
            $result = $item->save();
            if ($result->isSuccess()) {
                $id = $item->getId();
                $link = "{$this->domain}/crm/type/{$this->entityTypeId}/details/$id/";
            } else {
                $link = $result->getError()->getMessage();
            }

            $data[] = [$title, $assignedById, $link];
        }

        return $data;
    }

    /**
     * Get all data from Google sheet document by ID
     *
     * @param string $spreadsheetId
     *
     * @return array
     * @throws Exception
     */
    private function readGoogleSheet(string $spreadsheetId): array
    {
        // read google sheet document
        $sheetUrl = "https://docs.google.com/spreadsheets/d/{$spreadsheetId}/export?format=csv";
        $ch = curl_init($sheetUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 30,
        ]);
        $csv = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        if ($csv === false || $httpCode !== 200) {
            throw new \Exception("Cannot open CSV (HTTP $httpCode: $curlError)");
        }
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $csv);
        rewind($handle);
        // set data from document
        $rows = [];
        $i = 0;
        while (($row = fgetcsv($handle)) !== false) {
            if ($i++ === 0) continue;
            if (!empty($row[0]) && !empty($row[1])) {
                $rows[] = $row;
            }
        }
        fclose($handle);

        return $rows;
    }

    /**
     * Generate Excel file with data
     *
     * @param array $rows
     * @param string $filePath
     *
     * @return void
     */
    private function exportExcel(array $rows, string $filePath): void
    {
        $xml = '<?xml version="1.0"?>';
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet">';
        $xml .= '<Worksheet ss:Name="Sheet1"><Table>';
        foreach ($rows as $row) {
            $xml .= '<Row>';
            foreach ($row as $col) {
                $col = htmlspecialchars((string)$col);
                $xml .= "<Cell><Data ss:Type='String'>{$col}</Data></Cell>";
            }
            $xml .= '</Row>';
        }

        $xml .= '</Table></Worksheet></Workbook>';

        file_put_contents($filePath, $xml);
    }
}