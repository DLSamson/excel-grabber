<?php

namespace ExcelGrabber;

use SplFileInfo;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class RecursiveFileFinder {

    /**
     * @param string $directory
     * @return SplFileInfo[]
     */
    public static function find(string $directory): array {
        $iter = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        return [...$iter];
    }

    /**
     * @param string $directory
     * @return string[]
     */
    public static function findPaths(string $directory): array {
        $iter = static::find($directory);

        return array_map(fn(SplFileInfo $file) => $file->getPathname(), $iter);
    }

    public static function findExcelFiles(string $directory): array {
        $files = static::findPaths($directory);

        return array_filter($files, fn($file) =>
            is_file($file) && preg_match('/\.(xlsx|xls|csv|xml|ods)$/i', $file)
        );
    }
}