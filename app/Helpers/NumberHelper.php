<?php


namespace App\Helpers;

use App\Config\Constants;

class NumberHelper
{

    private const SEPARADOR_MILES = '.';
    private const SEPARADOR_DECIMAL = ',';
    private const DECIMALES_MONEDA = 2;

    public static function parseVES(?string $value): string
    {
        if (empty($value)) return '0.00';
        $value = trim($value);
        $value = str_replace(self::SEPARADOR_MILES, '', $value);
        $value = str_replace(self::SEPARADOR_DECIMAL, '.', $value);
        if (!is_numeric($value)) throw new \Exception("El valor no es un numero valido: {$value}");
        return bcadd($value, '0', self::DECIMALES_MONEDA);
    }

    public static function formatVES(?string $value): string
    {
        if (empty($value)) return '0,00';
        $value = bcadd($value, '0', self::DECIMALES_MONEDA);
        $parts = explode('.', $value);
        $integerPart = $parts[0];
        $decimalPart = $parts[1] ?? '00';
        $integerPart = number_format((int) $integerPart, 0, '', self::SEPARADOR_MILES);
        return $integerPart . self::SEPARADOR_DECIMAL . str_pad($decimalPart, 2, '0', STR_PAD_LEFT);
    }

    public static function add(string $a, string $b, int $scale = 2): string
    {
        return bcadd($a, $b, $scale);
    }

    public static function sub(string $a, string $b, int $scale = 2): string
    {
        return bcsub($a, $b, $scale);
    }

    public static function mul(string $a, string $b, int $scale = 2): string
    {
        return bcmul($a, $b, $scale);
    }

    public static function div(string $a, string $b, int $scale = 2): string
    {
        if (bccomp($b, '0', 10) === 0) throw new \Exception("Division por cero.");
        return bcdiv($a, $b, $scale);
    }

    public static function compare(string $a, string $b, int $scale = 2): int
    {
        return bccomp($a, $b, $scale);
    }

    public static function isZero(string $value, int $scale = 2): bool
    {
        return bccomp($value, '0', $scale) === 0;
    }

    public static function isPositive(string $value, int $scale = 2): bool
    {
        return bccomp($value, '0', $scale) > 0;
    }

    public static function isNegative(string $value, int $scale = 2): bool
    {
        return bccomp($value, '0', $scale) < 0;
    }

    public static function round2(string $value): string
    {
        return bcadd($value, '0', self::DECIMALES_MONEDA);
    }

    public static function abs(string $value): string
    {
        return bccomp($value, '0', 10) < 0 ? bcsub('0', $value, 10) : $value;
    }
}
