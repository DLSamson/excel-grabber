<?php

namespace ExcelGrabber\Domains\ExcelGrabber\Actions;

class SaveRenderToFileAction
{
    public function execute(string $render, string $path): void
    {
        $dir = dirname($path);

        if(!is_dir($dir)) {
            mkdir($dir, recursive: true);
        }

        file_put_contents($path, $render);
    }
}