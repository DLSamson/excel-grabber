<?php

namespace ExcelGrabber\Domains\ExcelGrabber\Actions;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class ExtractCellsFromFileAction
{
    /**
     * @param string $filename
     * @return array<int, array<int, string|null>>
     */
    public function execute(string $filename): array
    {
        $reader = IOFactory::createReaderForFile($filename);
        $spreadsheet = $reader->load($filename);
        $sheet = $spreadsheet->getActiveSheet();
        $cells = $sheet->toArray(null, true, true, false, true);

        return array_map(array_values(...), array_values($cells));
    }
}