<?php


namespace App\Helpers;

class DateHelper
{
    private const MESES = [
        1  => 'Enero',
        2  => 'Febrero',
        3  => 'Marzo',
        4  => 'Abril',
        5  => 'Mayo',
        6  => 'Junio',
        7  => 'Julio',
        8  => 'Agosto',
        9  => 'Septiembre',
        10 => 'Octubre',
        11 => 'Noviembre',
        12 => 'Diciembre',
    ];

    private const MESES_CORTO = [
        1  => 'Ene', 2  => 'Feb', 3  => 'Mar', 4  => 'Abr',
        5  => 'May', 6  => 'Jun', 7  => 'Jul', 8  => 'Ago',
        9  => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic',
    ];

    public static function format(string $date, string $format = 'd/m/Y'): string
    {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return $d ? $d->format($format) : $date;
    }

    public static function formatDateTime(string $dateTime, string $format = 'd/m/Y H:i:s'): string
    {
        $d = new \DateTime($dateTime);
        return $d->format($format);
    }

    public static function formatLong(string $date): string
    {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        if (!$d) return $date;

        $dia = (int) $d->format('j');
        $mes = self::MESES[(int) $d->format('n')] ?? '';
        $anio = $d->format('Y');

        return "{$dia} de {$mes} de {$anio}";
    }

    public static function monthName(int $month, bool $short = false): string
    {
        return $short
            ? (self::MESES_CORTO[$month] ?? '')
            : (self::MESES[$month] ?? '');
    }

    public static function now(): string
    {
        return date('Y-m-d H:i:s');
    }

    public static function today(): string
    {
        return date('Y-m-d');
    }

    public static function year(): int
    {
        return (int) date('Y');
    }

    public static function month(): int
    {
        return (int) date('n');
    }

    public static function daysInMonth(int $year, int $month): int
    {
        return (int) date('t', mktime(0, 0, 0, $month, 1, $year));
    }

    public static function firstDayOfMonth(int $year, int $month): string
    {
        return sprintf('%04d-%02d-01', $year, $month);
    }

    public static function lastDayOfMonth(int $year, int $month): string
    {
        return sprintf('%04d-%02d-%02d', $year, $month, self::daysInMonth($year, $month));
    }

    public static function addDays(string $date, int $days): string
    {
        $d = new \DateTime($date);
        $d->modify("+{$days} days");
        return $d->format('Y-m-d');
    }

    public static function diffDays(string $date1, string $date2): int
    {
        $d1 = new \DateTime($date1);
        $d2 = new \DateTime($date2);
        return (int) $d1->diff($d2)->days;
    }

    public static function isWeekend(string $date): bool
    {
        $d = new \DateTime($date);
        $dayOfWeek = (int) $d->format('N');
        return $dayOfWeek >= 6;
    }

    public static function isValidDate(string $date): bool
    {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    public static function periodName(int $year, int $month): string
    {
        return self::monthName($month) . ' ' . $year;
    }
}
