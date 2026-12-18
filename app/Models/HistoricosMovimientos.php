<?php

namespace App\Models;

use App\config\Conexion;
use Exception;

class HistoricosMovimientos
{

    private object $conexion;

    public function __construct()
    {
        $this->conexion = new Conexion();
    }

    public function index()
    {
        try {
            $sql = "SELECT HME.id_historico_movimiento_expediente, MD.id_medico_detalles, M.id_medico, U.id_usuario, M.cedula, M.numero_colegio, CONCAT_WS(' ', M.nombres, M.apellidos) AS medico, MD.numero_expediente, MD.estado_expediente, CONCAT_WS(' ', U.nombres, U.apellidos) AS usuario, HME.motivo, HME.creado_el, HME.actualizado_el
                    FROM historicos_movimientos_expedientes HME
                    INNER JOIN medicos_detalles AS MD ON MD.id_medico_detalles = HME.id_medico_detalles
                    INNER JOIN medicos AS M ON M.id_medico = MD.id_medico
                    INNER JOIN usuarios AS U ON U.id_usuario = HME.id_usuario;";
            $parametros = [];
            $result = $this->conexion->consulta($sql, $parametros);
            return ['result' => true, 'data' => $result];
        } catch (Exception $e) {
            return ['result' => false, 'message' => "Error al traer el historial de movimientos (Model): " . $e->getMessage()];
        }
    }

    public function store(array $data)
    {
        try {
            $sql = "INSERT INTO historicos_movimientos_expedientes (id_medico_detalles, id_usuario, motivo, creado_el, actualizado_el)
                    VALUES (:id_medico_detalles, :id_usuario, :motivo, NOW(), NOW());";
            $parametros = [
                ':id_medico_detalles' => $data['id_medico_detalles'],
                ':id_usuario' => $data['id_usuario'],
                ':motivo' => $data['motivo']
            ];
            $result = $this->conexion->consulta($sql, $parametros);
            return ['result' => true, 'data' => $result];
        } catch (Exception $e) {
            return ['result' => false, 'message' => "Error al crear el historial de movimientos (Model): " . $e->getMessage()];
        }
    }

    public function update(array $data)
    {
        try {
            $sql = "UPDATE historicos_movimientos_expedientes 
                    SET id_medico_detalles = :id_medico_detalles, id_usuario = :id_usuario, motivo = :motivo, actualizado_el = NOW() 
                    WHERE id_historico_movimiento_expediente = :id_historico_movimiento_expediente";
            $parametros = [
                ':id_historico_movimiento_expediente' => $data['id_historico_movimiento_expediente'],
                ':id_medico_detalles' => $data['id_medico_detalles'],
                ':id_usuario' => $data['id_usuario'],
                ':motivo' => $data['motivo']
            ];
            $result = $this->conexion->consulta($sql, $parametros);
            return ['result' => true, 'data' => $result];
        } catch (Exception $e) {
            return ['result' => false, 'message' => "Error al actualizar el historial de movimientos (Model): " . $e->getMessage()];
        }
    }

    public function show(int $id_historico_movimiento_expediente)
    {
        try
        {
            $sql = "SELECT HME.*
                    FROM historicos_movimientos_expedientes HME
                    WHERE HME.id_historico_movimiento_expediente = :id_historico_movimiento_expediente;";
            $parametros = [
                ':id_historico_movimiento_expediente' => $id_historico_movimiento_expediente
            ];
            $result = $this->conexion->consulta($sql, $parametros);
            return ['result' => true, 'data' => $result];
        }catch(Exception $e){
            return ['result' => false, 'message' => "Error al mostrar el historial de movimientos (Model): " . $e->getMessage()];
        }
    }

    public function delete(array $data)
    {
        try {
            $sql = "DELETE FROM historicos_movimientos_expedientes 
                    WHERE id_historico_movimiento_expediente = :id_historico_movimiento_expediente";
            $parametros = [
                ':id_historico_movimiento_expediente' => $data['id_historico_movimiento_expediente']
            ];
            $result = $this->conexion->consulta($sql, $parametros);
            return ['result' => true, 'data' => $result];
        } catch (Exception $e) {
            return ['result' => false, 'message' => "Error al eliminar el historial de movimientos (Model): " . $e->getMessage()];
        }
    }
}