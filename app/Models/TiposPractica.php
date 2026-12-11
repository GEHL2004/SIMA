<?php

namespace App\Models;

use App\config\Conexion;
use App\Helpers\FuncionesVarias;
use Exception;

class TiposPractica
{

    private $conn;

    public function __construct()
    {
        $this->conn = new Conexion();
    }

    public function index()
    {
        try {
            $sql = "SELECT id_tipo_practica, nombre, codigo 
                    FROM tipos_practica;";
            $parametros = [];
            $result = $this->conn->consultar($sql, $parametros);
            return ['error' => 0, 'data' => $result];
        } catch (Exception $e) {
            return ['error' => 1, 'message' => '(Modelo). Error al obtener los tipos de práctica: ' . $e->getMessage()];
        }
    }

    public function getAllTiposPracticas()
    {
        $sql = "SELECT id_tipo_practica, nombre 
                FROM tipos_practica;";
        $parametros = [];
        $result = $this->conn->consultar($sql, $parametros);
        return $result;
    }

    public function store(array $data)
    {
        try {
            $sql = "SELECT * 
                    FROM tipos_practica 
                    WHERE nombre = :nombre;";
            $parametros = [':nombre' => $data['nombre']];
            $result = $this->conn->consultar($sql, $parametros);
            if (!empty($result)) {
                return ['error' => 1, 'message' => 'El tipo de práctica ya existe.'];
            }
            $sql = "INSERT INTO tipos_practica(nombre, codigo) 
                    VALUES(:nombre, :codigo)";
            $parametros = [':nombre' => $data['nombre'], ':codigo' => $data['codigo']];
            $id_incertado = $this->conn->ejecutar($sql, $parametros);
            return ['error' => 0, 'id_incertado' => $id_incertado];
        } catch (Exception $e) {
            return ['error' => 1, 'message' => '(Modelo). Error al registrar el sistema corporal: ' . $e->getMessage()];
        }
    }

    public function update(array $data)
    {
        try {
            $sql = "SELECT * 
                    FROM tipos_practica 
                    WHERE nombre = :nombre AND id_tipo_practica != :id_tipo_practica;";
            $parametros = [':nombre' => $data['nombre'], ':id_tipo_practica' => $data['id_tipo_practica']];
            $result = $this->conn->consultar($sql, $parametros);
            if (!empty($result)) {
                return ['error' => 1, 'message' => 'El tipo de práctica ya existe.'];
            }
            $sql = "UPDATE tipos_practica 
                    SET nombre = :nombre, codigo = :codigo 
                    WHERE id_tipo_practica = :id_tipo_practica;";
            $parametros = [':nombre' => $data['nombre'], ':codigo' => $data['codigo'], ':id_tipo_practica' => $data['id_tipo_practica']];
            $this->conn->ejecutar($sql, $parametros);
            return ['error' => 0, 'id_actualizado' => $data['id_tipo_practica']];
        } catch (Exception $e) {
            return ['error' => 1, 'message' => '(Modelo). Error al actualizar el sistema corporal: ' . $e->getMessage()];
        }
    }

    public function show(int $id_tipo_practica)
    {
        try {
            $sql = "SELECT id_tipo_practica, nombre, codigo 
                    FROM tipos_practica
                    WHERE id_tipo_practica = :id_tipo_practica;";
            $parametros = [':id_tipo_practica' => $id_tipo_practica];
            $result = $this->conn->consultar($sql, $parametros);
            return ['error' => 0, 'data' => $result];
        } catch (Exception $e) {
            return ['error' => 1, 'message' => '(Modelo). Error al obtener el sistema corporal: ' . $e->getMessage()];
        }
    }

    public function delete(int $id_tipo_practica)
    {
        try {
            $sql = "DELETE 
                    FROM tipos_practica
                    WHERE id_tipo_practica = :id_tipo_practica;";
            $parametros = [':id_tipo_practica' => $id_tipo_practica];
            $result = $this->conn->consultar($sql, $parametros);
            return ['error' => 0, 'id_eliminado' => $id_tipo_practica];
        } catch (Exception $e) {
            return ['error' => 1, 'message' => '(Modelo). Error al eliminar el sistema corporal: ' . $e->getMessage()];
        }
    }
}
