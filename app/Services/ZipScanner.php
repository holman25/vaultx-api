<?php

namespace App\Services;

use ZipArchive;

class ZipScanner
{
    public function hasForbiddenEntry(string $zipPath, callable $isForbiddenExt): ?string
    {
        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            return 'ZIP_INVALIDO';
        }

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            // saltar directorios
            if (str_ends_with($name, '/')) continue;

            $ext = pathinfo($name, PATHINFO_EXTENSION);
            if ($ext && $isForbiddenExt(strtolower($ext))) {
                $zip->close();
                return $name; // devuelve el archivo problemático
            }
        }
        $zip->close();
        return null; // todo ok
    }
}
