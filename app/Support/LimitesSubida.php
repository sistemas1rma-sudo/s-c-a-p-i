<?php

namespace App\Support;

/** Límites de subida de PHP (upload_max_filesize / post_max_size) en bytes. */
class LimitesSubida
{
    public static function porArchivo(): int
    {
        return self::aBytes(ini_get('upload_max_filesize')) ?: 2 * 1024 * 1024;
    }

    public static function porEnvio(): int
    {
        $limite = self::aBytes(ini_get('post_max_size'));

        // 0 = sin límite
        return $limite > 0 ? $limite : PHP_INT_MAX;
    }

    public static function aBytes(string|false $valor): int
    {
        $valor = trim((string) $valor);
        if ($valor === '') {
            return 0;
        }
        $numero = (float) $valor;

        return (int) match (strtolower(substr($valor, -1))) {
            'g' => $numero * 1024 ** 3,
            'm' => $numero * 1024 ** 2,
            'k' => $numero * 1024,
            default => $numero,
        };
    }
}
