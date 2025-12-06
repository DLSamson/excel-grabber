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
}