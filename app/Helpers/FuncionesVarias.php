<?php

namespace App\Helpers;

class FuncionesVarias
{

    public static function imprimirDatosRecibidosIndividuales(array $datos, bool $imprimirIndice = false): void
    {
        foreach ($datos as $indice => $valor) {
            if ($imprimirIndice) {
                echo "----- $" . $indice . " -----<br>";
            }
            echo "<pre>";
            print_r($valor);
            echo "</pre>";
            echo "<br>";
            echo "<br>";
            echo "<br>";
        }
        die();
    }

    public static function imprimirDatosRecibidosEstructura(array|object $datos): void
    {
        echo "<pre>";
        print_r($datos);
        echo "</pre>";
        die();
    }

    public static function validarArrays($arrayData, bool $permitirVacio = false): bool
    {
        if (!is_array($arrayData)) {
            return false;
        }
        if (!$permitirVacio && empty($arrayData)) {
            return false;
        }
        return true;
    }

    public static function conversionFormatoMonetario(string $cadena): float{
        // DE STRING 1.000,00 A FLOAT 1000.00
        $texto_temporal = str_replace('.', '', $cadena);
        $texto_temporal = str_replace(',', '.', $texto_temporal);
        $texto_temporal = floatval($texto_temporal);
        return $texto_temporal;
    }

    public static function Objeto_A_Array(object | array $objeto): array
    {
        if (is_array($objeto) || is_object($objeto)) {  // SE VERIFICA SI ES UN ARRAY O UN OBJETO
            $result = [];
            foreach ($objeto as $indice => $valor) {
                $result[$indice] = self::Objeto_A_Array($valor); // SE USA LA RECURSIVIDAD LLAMANDOSE A SI MISMA
            }
            return $result;
        }
        return $objeto;
    }

    public static function bcround(string $num, int $scale = 2): string
    {
        // 1. Crear el factor: 10^2 = 100
        $factor = bcpow('10', (string)$scale);

        // 2. Mover el punto decimal, conservando precisión
        //    1.2345 * 100 = 123.4500 (conservamos decimales para no perder información)
        $shifted = bcmul($num, $factor, $scale + 2);

        // 3. Aplicar el "truco del 0.5"
        if (bccomp($num, '0', 20) === -1) {
            // Negativo: restamos 0.5, luego truncamos hacia cero
            $adjusted = bcsub($shifted, '0.5', 0);
        } else {
            // Positivo: sumamos 0.5, luego truncamos hacia cero
            $adjusted = bcadd($shifted, '0.5', 0);
        }

        // 4. Volver a la escala original
        return bcdiv($adjusted, $factor, $scale);
    }

    public static function calcularPorcentajes(string $numeroTotal, string $numeroExtraido): array {
        $numeroTotal = strval($numeroTotal);
        $numeroExtraido = strval($numeroExtraido);
        $calculoDecimal = bcdiv($numeroExtraido, $numeroTotal, 5);
        $porcentaje = bcmul($calculoDecimal, '100', 5);
        $porcentajeRedondeado = self::bcround($porcentaje);
        return ['numero_total' => $numeroTotal, 'numero_extraido' => $numeroExtraido, 'porcentaje_calculado' => $porcentajeRedondeado];
    }
}
