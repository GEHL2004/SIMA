<?php

namespace App\Controllers\Mantenimientos;

use DateTime;
use Error;
use Exception;
use PhpOffice\PhpSpreadsheet\Reader\{Xlsx, Csv};
use PhpOffice\PhpSpreadsheet\Reader\Exception as PhpSpreadsheetExceptionReader;
use PhpOffice\PhpSpreadsheet\Shared\Date;

use function PHPUnit\Framework\returnCallback;

class LeerExcelController
{

    /*
        LECTURA DE LA CARGA MASIVA DE LOS MEDICOS
        COINCIDENCIAS DE SIMA SON 22
        COINCIDENCIAS DE A2 SON 19
    */

    public static function procesarArchivo(array $file)
    {
        $extensionArchivo = explode('.', $file['name'])[1];
        if (!hash_equals($extensionArchivo, 'xlsx')) {
            return ['result' => false, 'title' => 'FORMATO INVALIDO', 'message' => 'El archivo recibido no se encuentra en el formato solicitado.'];
        }
        $columnasVerificarSIMA = ['Cédula', 'Nombres', 'Apellidos', 'RIF', 'Correo', 'Teléfono', 'Fecha de nacimiento', 'Lugar de nacimiento', 'Municipio', 'Parroquia', 'Dirección', 'Nacionalidad', 'Tipo de Sangre', 'Núm. Colegio', 'Fecha de inscripción', 'Núm. IMPRES', 'Universidad donde se graduó', 'Fecha de egreso', 'Matricula del ministerio', 'Grado académico', 'Lugar de trabajo', 'Estado'];
        $columnasVerificarA2 = ['Cedula', 'Nombres y Apellidos', 'Rif', 'Email', 'Telefono', 'Fecha Nacimiento', 'Lugar de Nacimiento', 'Direccion', 'Sexo', 'Tipo de Sangre', 'CMA', 'Fecha Inscripcion CMA', 'Universidad de Egreso', 'Fecha Egreso', 'MPPS', 'MIC', 'Lugar de Trabajo', 'Especialidad', 'Estatus'];
        $resultadoSIMA = self::validacionDeArchivo($file, $extensionArchivo, $columnasVerificarSIMA);
        $resultadoA2 = self::validacionDeArchivo($file, $extensionArchivo, $columnasVerificarA2);
        $clavesParaColumnasSIMA = ['A' => 'cedula', 'B' => 'nombres', 'C' => 'apellidos', 'D' => 'rif', 'E' => 'correo', 'F' => 'telefono', 'G' => 'fecha_nacimiento', 'H' => 'lugar_nacimiento', 'I' => 'nombre_municipio', 'J' => 'nombre_parroquia', 'K' => 'direccion', 'L' => 'nacionalidad', 'M' => 'tipo_sangre', 'N' => 'numero_colegio', 'O' => 'fecha_incripcion', 'P' => 'impre', 'Q' => 'universidad_graduado', 'R' => 'fecha_egreso_universidad', 'S' => 'matricula_ministerio', 'T' => 'nombre_grado_academico', 'U' => 'lugar_de_trabajo', 'V' => 'estado'];
        $clavesParaColumnasA2 = ['A' => 'cedula', 'B' => 'nombres_apellidos', 'D' => 'correo', 'E' => 'telefono', 'F' => 'lugar_nacimiento', 'G' => 'fecha_nacimiento', 'H' => 'direccion', 'J' => 'tipo_sangre', 'K' => 'numero_colegio', 'L' => 'universidad_graduado', 'M' => 'matricula_ministerio', 'O' => 'fecha_egreso_universidad', 'P' => 'lugar_de_trabajo', 'Q' => 'especialidad', 'R' => 'fecha_incripcion', 'S' => 'estado'];
        $datos = [];
        if(!$resultadoSIMA['result'] && !$resultadoA2['result']){
            return $resultadoSIMA;
        }
        $coincidencias = $resultadoSIMA['cantidadCoincidencias'] ?? $resultadoA2['cantidadCoincidencias'];
        switch($coincidencias){
            case 19:
                $datos = self::leerArchivo($file, $clavesParaColumnasA2, 2);
                break;
            case 22:
                $datos = self::leerArchivo($file, $clavesParaColumnasSIMA, 11);
                break;
        }
        // echo "<pre>";
        // print_r($datos);
        // echo "</pre>";
        // die();
        return ['result' => true, 'datos' => $datos];
    }

    public static function leerArchivo(array $file, array $columas, int $filaDeInicio): array
    {
        $datos = [];
        try {
            $xlsx = new Xlsx();
            $csv = new Csv();
            $archivo = '';
            $excel = $xlsx->load($file['tmp_name']);
            $archivo = $excel->getActiveSheet();
            $maxDataRow = $archivo->getHighestRow();
            foreach ($archivo->getRowIterator($filaDeInicio, $maxDataRow) as $i => $fila) {
                $celdaIterator = $fila->getCellIterator();
                $celdaIterator->setIterateOnlyExistingCells(false);
                $datosTemporales = [];
                foreach ($celdaIterator as $j => $celda) {
                    if (!array_key_exists($j, $columas)) {
                        continue;
                    }
                    $valor = trim($celda->getValue());
                    if ($j === 'G' || $j === 'O' || $j === 'R') {
                        $fecha = '01/01/1900';
                        if (!is_null($valor) && !empty($valor)) {
                            $fecha = $valor;
                        }
                        if(!str_contains($fecha, '/') && !str_contains($fecha, '-')){
                            $fecha = strval((Date::excelToDateTimeObject($fecha))->format('d/m/Y'));
                        }
                        $fecha_objeto = DateTime::createFromFormat('d/m/Y', $fecha);
                        $datosTemporales[$columas[$j]] = $fecha_objeto->format('Y-m-d');
                    } else {
                        $datosTemporales[$columas[$j]] = empty($valor) ? null : $valor;
                    }
                }
                if (!empty($datosTemporales)) {
                    $datos[] = $datosTemporales;
                }
            }
            return $datos;
        } catch (PhpSpreadsheetExceptionReader $e) {
            echo "Error al leer el archivo: " . $e->getMessage();
            return ['result' => false, 'title' => 'Error al leer', 'message' => "Error al leer el archivo: " . $e->getMessage()];
        } catch (Exception|Error $e) {
            echo "Error: " . $e->getMessage();
            return ['result' => false, 'title' => 'Error al validar', 'message' => $e->getMessage()];
        }
    }

    private static function validacionDeArchivo(array $file, string $extensionArchivo, array $Columnas_A_Verificar): array
    {
        try {
            $xlsx = new Xlsx();
            $csv = new Csv();
            $archivo = '';
            $cantidadCoincidencias = 0;
            $excel = $xlsx->load($file['tmp_name']);
            $archivo = $excel->getActiveSheet();
            foreach ($archivo->getRowIterator(1, 10) as $i => $fila) {
                $celdaIterator = $fila->getCellIterator();
                $celdaIterator->setIterateOnlyExistingCells(false);
                foreach ($celdaIterator as $j => $celda) {
                    $valor = trim($celda->getValue());
                    if (!empty($valor)) {
                        if (in_array($valor, $Columnas_A_Verificar)) {
                            $cantidadCoincidencias++;
                        }
                    }
                }
            }
            return self::ProcesarValidacionArchivo(['result' => true, 'cantidadCoincidencias' => $cantidadCoincidencias]);
        } catch (PhpSpreadsheetExceptionReader $e) {
            echo "Error al leer el archivo: " . $e->getMessage();
            return ['result' => false, 'title' => 'Error al leer', 'message' => "Error al leer el archivo: " . $e->getMessage()];
        } catch (Exception|Error $e) {
            echo "Error: " . $e->getMessage();
            return ['result' => false, 'title' => 'Error al validar', 'message' => $e->getMessage()];
        }
    }

    private static function ProcesarValidacionArchivo(array $result): array {
        if(!$result['result']){
            return $result;
        }
        if($result['cantidadCoincidencias'] != 19 && $result['cantidadCoincidencias'] != 22){
            return ['result' => false, 'title' => 'Archivo incorrecto', 'message' => 'El archivo excel esta incompleto o falta información requerida, por favor verifique el archivo y vuelva a intentarlo'];
        }
        return $result;
    }
}
