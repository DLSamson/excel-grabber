<?php

if(!function_exists("render")) {

    /**
     * @param string $template
     * @param array<string, mixed> $vars
     * @return string
     */
    function render(string $template, array $vars = []): string {
        ob_start();
        (function($template, $vars) {
            extract($vars);
            require TEMPLATES_DIR . '/' . str_ireplace('.', '/', $template) . '.php';
        })($template, $vars);
        return ob_get_clean();
    }
}
