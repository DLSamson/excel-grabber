<?php

namespace ExcelGrabber\Domains\ExcelGrabber\Actions;

class ResolveTemplateFileNameForExcelFile
{
    public function execute(string $filename, string $default): string {
        $fileName = pathinfo($filename, PATHINFO_FILENAME);
        $fileDirectory = pathinfo($filename, PATHINFO_DIRNAME);

        $templateName = str_ireplace(INPUT_DIR, TEMPLATES_DIR, $fileDirectory) . "/$fileName";
        if(file_exists($templateName.'.tpl')) {
            return $templateName;
        }
        if(file_exists($templateName.'.php')) {
            return $templateName;
        }

        return $default;
    }
}