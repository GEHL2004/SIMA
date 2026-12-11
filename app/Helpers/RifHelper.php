<?php


namespace App\Helpers;

class RifHelper
{
    private const TIPOS_VALIDOS = ['V', 'E', 'J', 'G', 'P', 'C'];

    public static function validar(string $rif): bool
    {
        // return self::validarFormato($rif) && self::validarDigitoVerificador($rif); // VALIDACIÓN ORIGINAL
        return self::validarFormato($rif);
    }

    public static function validarFormato(string $rif): bool
    {
        $rif = self::limpiar($rif);
        if (strlen($rif) !== 10) return false;
        $tipo = strtoupper($rif[0]);
        if (!in_array($tipo, self::TIPOS_VALIDOS, true)) return false;
        $numero = substr($rif, 1, 8);
        $digito = $rif[9];
        if (!ctype_digit($numero) || !ctype_digit($digito)) return false;
        return true;
    }

    public static function validarDigitoVerificador(string $rif): bool
    {
        $rif = self::limpiar($rif);
        if (!self::validarFormato($rif)) return false;
        $tipo = strtoupper($rif[0]);
        $numero = substr($rif, 1, 8);
        $digitoEsperado = (int) $rif[9];
        $mapaTipo = ['V' => 1, 'E' => 2, 'J' => 3, 'C' => 3, 'P' => 3, 'G' => 3];
        $valorTipo = $mapaTipo[$tipo] ?? 0;
        $coeficientes = [3, 2, 7, 6, 5, 4, 3, 2];
        $suma = $valorTipo;
        for ($i = 0; $i < 8; $i++) {
            $suma += (int) $numero[$i] * $coeficientes[$i];
        }
        $resto = $suma % 11;
        $digitoCalculado = 11 - $resto;
        if ($digitoCalculado === 10) $digitoCalculado = 0;
        if ($digitoCalculado === 11) $digitoCalculado = 1;

        return $digitoCalculado === $digitoEsperado;
    }

    public static function formatear(string $rif): string
    {
        $rif = self::limpiar($rif);
        if (strlen($rif) !== 10) return $rif;
        $tipo = strtoupper($rif[0]);
        $numero = substr($rif, 1, 8);
        $digito = $rif[9];
        return "{$tipo}-{$numero}-{$digito}";
    }

    public static function extraerTipo(string $rif): string
    {
        $rif = self::limpiar($rif);
        $tipo = strtoupper($rif[0] ?? '');
        return match($tipo) {
            'V' => 'Venezolano',
            'E' => 'Extranjero',
            'J' => 'Juridico',
            'G' => 'Gobierno',
            'P' => 'Pasaporte',
            'C' => 'Comuna',
            default => 'Desconocido',
        };
    }

    public static function limpiar(string $rif): string
    {
        return preg_replace('/[^a-zA-Z0-9]/', '', $rif);
    }
}
