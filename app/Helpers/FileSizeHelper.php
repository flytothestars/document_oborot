<?php

namespace App\Helpers;

class FileSizeHelper
{
    public static function getSizeHumanAttribute(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes . ' B';
        }
        // asd asljdhasldjh 
        $units = ['KB', 'MB', 'GB', 'TB'];
        $i = floor(log($bytes, 1024));

        return round($bytes / pow(1024, $i), 2) . ' ' . $units[$i - 1];
    }
}
