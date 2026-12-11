<?php

namespace App\Models;

use App\config\Conexion;
use Exception;

class SistemasCorporales
{

    private $conn;

    public function __construct()
    {
        $this->conn = new Conexion();
    }

    public function index()
    {
        try {
            $sql = "SELECT id_sistema_corporal, nombre, descripcion 
                    FROM sistemas_corporales;";
            $parametros = [];
            $result = $this->conn->consultar($sql, $parametros);
            return ['result' => 0, 'data' => $result];
        } catch (Exception $e) {
            return ['result' => 1, 'error' => 'Error al obtener los sistemas corporales: ' . $e->getMessage()];
        }
    }

    public function getAllSistemasCorporales()
    {
        $sql = "SELECT id_sistema_corporal, nombre 
                FROM sistemas_corporales;";
        $parametros = [];
        $result = $this->conn->consultar($sql, $parametros);
        return $result;
    }

    public function store(array $data)
    {
        try {
            $sql = "SELECT * 
                    FROM sistemas_corporales 
                    WHERE nombre = :nombre;";
            $parametros = [':nombre' => $data['nombre']];
            $result = $this->conn->consultar($sql, $parametros);
            if (!empty($result)) {
                return ['result' => 1, 'message' => 'El nombre de este sistema corporal ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.'];
            }
            $sql = "INSERT INTO sistemas_corporales(nombre, descripcion) 
                    VALUES(:nombre, :descripcion)";
            $parametros = [':nombre' => $data['nombre'], ':descripcion' => $data['descripcion']];
            $id_incertado = $this->conn->ejecutar($sql, $parametros);
            return ['result' => 0, 'id_incertado' => $id_incertado];
        } catch (Exception $e) {
            return ['result' => 1, 'message' => 'Error al registrar el sistema corporal: ' . $e->getMessage()];
        }
    }

    public function update(array $data)
    {
        try {
            $sql = "SELECT * 
                    FROM sistemas_corporales 
                    WHERE nombre = :nombre AND id_sistema_corporal != :id_sistema_corporal;";
            $parametros = [':nombre' => $data['nombre'], ':id_sistema_corporal' => $data['id_sistema_corporal']];
            $result = $this->conn->consultar($sql, $parametros);
            if (!empty($result)) {
                return ['result' => 1, 'message' => 'El nombre de este sistema corporal ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.'];
            }
            $sql = "UPDATE sistemas_corporales 
                    SET nombre = :nombre, descripcion = :descripcion
                    WHERE id_sistema_corporal = :id_sistema_corporal;";
            $parametros = [':nombre' => $data['nombre'], ':descripcion' => $data['descripcion'], ':id_sistema_corporal' => $data['id_sistema_corporal']];
            $this->conn->ejecutar($sql, $parametros);
            return ['result' => 0, 'message' => 'Sistema corporal actualizado correctamente.'];
        } catch (Exception $e) {
            return ['result' => 1, 'error' => 'Error al actualizar el sistema corporal: ' . $e->getMessage()];
        }
    }

    public function show(int $id_sistema_corporal)
    {
        try {
            $sql = "SELECT id_sistema_corporal, nombre, descripcion 
                    FROM sistemas_corporales
                    WHERE id_sistema_corporal = :id_sistema_corporal;";
            $parametros = [':id_sistema_corporal' => $id_sistema_corporal];
            $result = $this->conn->consultar($sql, $parametros);
            return ['result' => 0, 'data' => $result];
        } catch (Exception $e) {
            return ['result' => 1, 'error' => 'Error al obtener el sistema corporal: ' . $e->getMessage()];
        }
    }

    public function delete(int $id_sistema_corporal)
    {
        try {
            $sql = "DELETE 
                    FROM sistemas_corporales
                    WHERE id_sistema_corporal = :id_sistema_corporal;";
            $parametros = [':id_sistema_corporal' => $id_sistema_corporal];
            $result = $this->conn->consultar($sql, $parametros);
            return ['result' => 0, 'message' => 'Sistema corporal eliminado correctamente.'];
        } catch (Exception $e) {
            return ['result' => 1, 'error' => 'Error al eliminar el sistema corporal: ' . $e->getMessage()];
        }
    }
}
