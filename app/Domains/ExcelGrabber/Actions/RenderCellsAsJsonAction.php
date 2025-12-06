<?php

namespace ExcelGrabber\Domains\ExcelGrabber\Actions;

class RenderCellsAsJsonAction
{
    public function execute(array $cells): string {
        return json_encode($cells, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}