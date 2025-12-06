<?php

namespace ExcelGrabber\Domains\ExcelGrabber\Actions;

use ExcelGrabber\Domains\ExcelGrabber\Enums\RenderVia;
use Fenom;
use function render;

class RenderCellsAsHtmlAction
{
    /**
     * @param RenderVia $renderVia
     * @param Fenom $fenom
     */
    public function __construct(
        protected Fenom $fenom,
        protected RenderVia $renderVia = RenderVia::Fenom,
    ) {}
    public function execute(array $cells, string $template): string {
        return match($this->renderVia) {
            RenderVia::Fenom => $this->fenom->fetch($template . '.tpl', [
                'rows' => $cells
            ]),
            RenderVia::Php => render($template, [
                'rows' => $cells,
            ]),
        };
    }
}