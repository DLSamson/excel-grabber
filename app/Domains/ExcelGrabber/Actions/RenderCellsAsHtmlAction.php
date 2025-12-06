<?php

namespace ExcelGrabber\Domains\ExcelGrabber\Actions;

use ExcelGrabber\Domains\ExcelGrabber\Enums\RenderVia;
use Exception;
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

    /**
     * @param array<int, array<int, string|null>> $cells
     * @param string $template
     * @return string
     * @throws Exception
     */
    public function execute(array $cells, string $template): string {
        $this->validateTemplate($template);

        return match($this->renderVia) {
            RenderVia::Fenom => $this->fenom->fetch($this->getActualFenomTemplatePath($template), [
                'rows' => $cells
            ]),
            RenderVia::Php => render($template, [
                'rows' => $cells,
            ]),
        };
    }

    /**
     * @throws Exception
     */
    public function validateTemplate(string $template): void {
        match($this->renderVia) {
            RenderVia::Fenom => $this->validateFenomTemplateName($template),
            RenderVia::Php => $this->validatePhpTemplateName($template),
        };
    }

    protected function validateFenomTemplateName(string $template): void {
        $realTemplatePath = TEMPLATES_DIR ."/".$this->getActualFenomTemplatePath($template);

        if(!is_file($realTemplatePath))
            throw new \RuntimeException("Couldn't resolve template file for $realTemplatePath");
    }

    protected function validatePhpTemplateName(string $template): void {
        $phpRenderTemplate = TEMPLATES_DIR . '/' . str_ireplace('.', '/', $template) . '.php';
        if(!is_file($phpRenderTemplate))
            throw new \RuntimeException("Couldn't resolve template file for $phpRenderTemplate");
    }

    /**
     * @param string $template for example - default, mytpl, subfolder.mytpl
     * @return string for example default.tpl, mytpl.tpl, subfolder/mytpl.tpl
     */
    protected function getActualFenomTemplatePath(string $template): string {
        return str_ireplace('.', '/', $template) . '.tpl';
    }
}