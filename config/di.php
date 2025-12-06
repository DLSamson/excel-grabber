<?php

return [
    Fenom::class => DI\factory(fn(\Psr\Container\ContainerInterface $c) => Fenom::factory(TEMPLATES_DIR)),
];