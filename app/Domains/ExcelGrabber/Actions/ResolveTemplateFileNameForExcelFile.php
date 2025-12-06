<?php

namespace ExcelGrabber\Domains\ExcelGrabber\Actions;

class ResolveTemplateFileNameForExcelFile
{
    public function execute(string $filename): string {
        return pathinfo($filename, PATHINFO_FILENAME);
    }
}