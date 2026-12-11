<?php

namespace App\Models;

use App\config\Conexion;
use Exception;

class Categorias
{

    private $conn;

    public function __construct()
    {
        $this->conn = new Conexion();
    }

    public function index()
    {
        try {
            $sql = "SELECT id_categoria_especialidad, nombre, descripcion 
                    FROM categorias_especialidades;";
            $parametros = [];
            $result = $this->conn->consultar($sql, $parametros);
            return ['error' => 1, 'data' => $result];
        } catch (Exception $e) {
            return ['error' => 0, 'message' => '(Modelo). Error al obtener las categorias: ' . $e->getMessage()];
        }
    }

    public function getAllCategorias()
    {
        $sql = "SELECT id_categoria_especialidad, nombre 
        FROM categorias_especialidades;";
        $parametros = [];
        $result = $this->conn->consultar($sql, $parametros);
        return $result;
    }

    public function store(array $data)
    {
        try {
            $sql = "SELECT * 
                    FROM categorias_especialidades 
                    WHERE nombre = :nombre;";
            $parametros = [':nombre' => $data['nombre']];
            $result = $this->conn->consultar($sql, $parametros);
            if (!empty($result)) {
                return ['error' => 1, 'message' => 'La categoría ya existe.'];
            }
            $sql = "INSERT INTO categorias_especialidades(nombre, descripcion) 
                    VALUES(:nombre, :descripcion)";
            $parametros = [':nombre' => $data['nombre'], ':descripcion' => $data['descripcion']];
            $id_incertado = $this->conn->ejecutar($sql, $parametros);
            return ['error' => 0, 'id_incertado' => $id_incertado];
        } catch (Exception $e) {
            return ['error' => 1, 'message' => '(Modelo). Error al registrar la categoria: ' . $e->getMessage()];
        }
    }

    public function update(array $data)
    {
        try {
            $sql = "SELECT * 
                    FROM categorias_especialidades 
                    WHERE nombre = :nombre AND id_categoria_especialidad != :id_categoria_especialidad;";
            $parametros = [':nombre' => $data['nombre'], ':id_categoria_especialidad' => $data['id_categoria']];
            $result = $this->conn->consultar($sql, $parametros);
            if (!empty($result)) {
                return ['error' => 1, 'id_categoria' => null];
            }
            $sql = "UPDATE categorias_especialidades 
                    SET nombre = :nombre, descripcion = :descripcion 
                    WHERE id_categoria_especialidad = :id_categoria_especialidad;";
            $parametros = [':nombre' => $data['nombre'], ':descripcion' => $data['descripcion'], ':id_categoria_especialidad' => $data['id_categoria']];
            $this->conn->ejecutar($sql, $parametros);
            return ['error' => 0, 'id_actualizado' => $data['id_categoria']];
        } catch (Exception $e) {
            return ['error' => 1, 'message' => '(Modelo). Error al actualizar la categoria: ' . $e->getMessage()];
        }
    }

    public function show(int $id_categoria_especialidad)
    {
        try {
            $sql = "SELECT id_categoria_especialidad, nombre, descripcion, creado_el, actualizado_el
                    FROM categorias_especialidades
                    WHERE id_categoria_especialidad = :id_categoria_especialidad;";
            $parametros = [':id_categoria_especialidad' => $id_categoria_especialidad];
            $result = $this->conn->consultar($sql, $parametros);
            return ['error' => 0, 'data' => $result];
        } catch (Exception $e) {
            return ['error' => 1, 'message' => '(Modelo). Error al obtener la categoria: ' . $e->getMessage()];
        }
    }

    public function delete(int $id_categoria_especialidad)
    {
        try {
            $sql = "DELETE 
                    FROM categorias_especialidades
                    WHERE id_categoria_especialidad = :id_categoria_especialidad;";
            $parametros = [':id_categoria_especialidad' => $id_categoria_especialidad];
            $result = $this->conn->consultar($sql, $parametros);
            return ['error' => 0, 'id_eliminado' => $id_categoria_especialidad];
        } catch (Exception $e) {
            return ['error' => 1, 'message' => '(Modelo). Error al eliminar la categoria: ' . $e->getMessage()];
        }
    }
}
