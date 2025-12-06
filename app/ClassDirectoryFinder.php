<?php

namespace ExcelGrabber;

use FilesystemIterator;
use phpDocumentor\Reflection\Types\ClassString;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

class ClassDirectoryFinder
{
    /**
     * @param string $directory
     * @param string $namespace
     * @return SplFileInfo[]
     */
    public static function find(string $directory, string $namespace = __NAMESPACE__): array
    {
        $iter = RecursiveFileFinder::find($directory);

        return array_filter(
            [...$iter],
            fn(SplFileInfo $file) => $file->getExtension() === 'php'
        );
    }

    /**
     * @param string $directory
     * @param string $namespace
     * @return array<string>
     */
    public static function findPaths(string $directory, string $namespace = __NAMESPACE__): array {
        $iter = ClassDirectoryFinder::find($directory, $namespace);

        return array_map(
            fn(SplFileInfo $file) => $file->getPathname(),
            [...$iter]
        );
    }

    /**
     * @param string $directory
     * @param string $namespace
     * @return ClassString[]|array<string>
     */
    public static function findClasses(string $directory, string $namespace = __NAMESPACE__): array {
        $iter = ClassDirectoryFinder::findPaths($directory, $namespace);

        return array_map(
            fn(string $file) => str_ireplace(
                [
                    __DIR__,
                    DIRECTORY_SEPARATOR,
                    '.php'
                ], [
                    $namespace,
                    '\\',
                    ''
                ],
                $file
            ),
            $iter
        );
    }
}