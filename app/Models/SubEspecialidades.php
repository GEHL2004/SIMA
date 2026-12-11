<?php

namespace App\Models;

use App\config\Conexion;
use Exception;

class SubEspecialidades
{

    private $conn;

    public function __construct()
    {
        $this->conn = new Conexion();
    }

    public function index()
    {
        try {
            $sql = "SELECT SE.id_subespecialidad, SE.nombre, SE.codigo, SE.activa, 
                        (SELECT COUNT(*) 
                            FROM medicos M 
                            INNER JOIN medicos_subespecialidades MSB ON MSB.id_medico = M.id_medico 
                            WHERE MSB.id_subespecialidad = SE.id_subespecialidad) AS conteo_de_medicos
                    FROM subespecialidades SE
                    WHERE activa = TRUE;";
            $parametros = [];
            $result = $this->conn->consultar($sql, $parametros);
            return ['result' => 1, 'data' => $result];
        } catch (Exception $e) {
            return ['result' => 0, 'message' => '(Modelo). Error al obtener las sub-especialidades: ' . $e->getMessage()];
        }
    }

    public function index_disable()
    {
        try{
            $sql = "SELECT SE.id_subespecialidad, SE.nombre, SE.codigo, SE.activa
                    FROM subespecialidades SE
                    WHERE activa = false;";
            $parametros = [];
            $result = $this->conn->consultar($sql, $parametros);
            return ['result' => 0, 'data' => $result];
        } catch (Exception $e) {
            return ['result' => 1, 'message' => '(Modelo). Error al obtener las sub-especialidades desactivadas: ' . $e->getMessage()];
        }
    }

    public function getAllSubespecialidades()
    {
        $sql = "SELECT SE.id_subespecialidad, SE.nombre, 'subespecialidad' as tipo
                FROM subespecialidades SE
                WHERE activa = true;";
        $parametros = [];
        $result = $this->conn->consultar($sql, $parametros);
        return $result;
    }

    public function searchSubespecialidadText(string $nombre)
    {
        $sql = "SELECT id_subespecialidad, nombre 
                FROM subespecialidades
                WHERE nombre LIKE :nombre;";
        $parametros = [':nombre' => "%$nombre%"];
        $result = $this->conn->consultar($sql, $parametros);
        return $result;
    }

    public function store(array $data)
    {
        try{
            $sql = "SELECT * FROM subespecialidades WHERE nombre = :nombre;";
            $parametros = [':nombre' => $data['nombre']];
            $return = $this->conn->consultar($sql, $parametros);
            if (!empty($return)) {
                return ['error' => 1, 'id_subespecialidad' => null, 'message' => '(Modelo): Ya existe una sub-especialidad con el mismo nombre.'];
            }
            $sql = "SELECT * FROM subespecialidades WHERE codigo = :codigo;";
            $parametros = [':codigo' => $data['codigo']];
            $return = $this->conn->consultar($sql, $parametros);
            if (!empty($return)) {
                return ['error' => 1, 'id_subespecialidad' => null, 'message' => '(Modelo): Ya existe una sub-especialidad con el mismo código.'];
            }
            $sql = "INSERT INTO subespecialidades(nombre, codigo, descripcion)
                        VALUES (:nombre, :codigo, :descripcion);";
            $parametros = [':nombre' => $data['nombre'], ':codigo' => $data['codigo'], ':descripcion' => $data['descripcion']];
            $id_insertado = $this->conn->ejecutar($sql, $parametros);
            return ['error' => 0, 'id_subespecialidad' => $id_insertado];
        }catch(Exception $e){
            return ['error' => 1, 'message' => '(Modelo). Error al crear la sub-especialidad: ' . $e->getMessage()];
        }
    }

    public function update(array $data)
    {
        try{
            $sql = "SELECT * 
                    FROM subespecialidades 
                    WHERE nombre = :nombre AND id_subespecialidad != :id_subespecialidad;";
            $parametros = [':nombre' => $data['nombre'], ':id_subespecialidad' => $data['id_subespecialidad']];
            $return = $this->conn->consultar($sql, $parametros);
            if (!empty($return)) {
                return ['error' => 1, 'id_subespecialidad' => null, 'message' => '(Modelo): Ya existe una sub-especialidad con el mismo nombre.'];
            }
            $sql = "SELECT *
                    FROM subespecialidades
                    WHERE codigo = :codigo AND id_subespecialidad != :id_subespecialidad;";
            $parametros = [':codigo' => $data['codigo'], ':id_subespecialidad' => $data['id_subespecialidad']];
            $return = $this->conn->consultar($sql, $parametros);
            if (!empty($return)) {
                return ['error' => 1, 'id_subespecialidad' => null, 'message' => '(Modelo): Ya existe una sub-especialidad con el mismo código.'];
            }
            $sql = "UPDATE subespecialidades
                    SET nombre = :nombre, codigo = :codigo, descripcion = :descripcion
                    WHERE id_subespecialidad = :id_subespecialidad;";
            $parametros = [':nombre' => $data['nombre'], ':codigo' => $data['codigo'], ':descripcion' => $data['descripcion'],':id_subespecialidad' => $data['id_subespecialidad']];
            $return = $this->conn->ejecutar($sql, $parametros);
            return ['error' => 0, 'id_subespecialidad' => $data['id_subespecialidad']];
        } catch (Exception $e) {
            return ['error' => 1, 'message' => '(Modelo). Error al actualizar la sub-especialidad: ' . $e->getMessage()];
        }
    }

    public function show(int $id_subespecialidad)
    {
        $sql = 'SELECT ERPSE.id_especialidad_requerida_para_subespecialidad, SE.id_subespecialidad, SE.nombre AS nombre_SE, E.id_especialidad, E.nombre AS nombre_E, CE.id_categoria_especialidad, CE.nombre AS nombre_CE, TP.id_tipo_practica, TP.nombre AS nombre_TP, SC.id_sistema_corporal, SC.nombre AS nombre_SC, SE.codigo, SE.descripcion, SE.activa, SE.creado_el, SE.actualizado_el
                FROM subespecialidades SE
                INNER JOIN especialidades_requeridas_para_subespecialidades AS ERPSE ON ERPSE.id_subespecialidad = SE.id_subespecialidad
                INNER JOIN especialidades AS E ON E.id_especialidad = ERPSE.id_especialidad
                INNER JOIN categorias_especialidades AS CE ON CE.id_categoria_especialidad = E.id_categoria_especialidad
                INNER JOIN tipos_practica AS TP ON TP.id_tipo_practica = E.id_tipo_practica
                INNER JOIN sistemas_corporales AS SC ON SC.id_sistema_corporal = E.id_sistema_corporal
                WHERE SE.id_subespecialidad = :id_subespecialidad;';
        $parametros = [':id_subespecialidad' => $id_subespecialidad];
        $result = $this->conn->consultar($sql, $parametros);
        return $result;
    }

    public function getSubespecialidadALL(int $id_subespecialidad)
    {
        $sql = 'SELECT *
                FROM subespecialidades
                WHERE id_subespecialidad = :id_subespecialidad;';
        $parametros = [':id_subespecialidad' => $id_subespecialidad];
        $result = $this->conn->consultar($sql, $parametros);
        return $result;
    }

    public function delete(int $id_subespecialidad)
    {
        try {
            $sql = "DELETE FROM subespecialidades WHERE id_subespecialidad = :id_subespecialidad";
            $parametros = [':id_subespecialidad' => $id_subespecialidad];
            $this->conn->consultar($sql, $parametros);
            return ['error' => 0, 'id_subespecialidad' => $id_subespecialidad];
        } catch (Exception $e) {
            return ['error' => 1, 'message' => '(Modelo). Error al eliminar la sub-especialidad: ' . $e->getMessage()];
        }
    }

    public function disable(int $id_subespecialidad)
    {
        try {
            $sql = "UPDATE subespecialidades 
                    SET activa = :activa
                    WHERE id_subespecialidad = :id_subespecialidad;";
            $parametros = [':activa' => false, ':id_subespecialidad' => $id_subespecialidad];
            $return = $this->conn->ejecutar($sql, $parametros);
            return ['error' => 0, 'id_subespecialidad' => $return];
        } catch (Exception $e) {
            return ['error' => 1, 'message' => '(Modelo). Error al deshabilitar la sub-especialidad: ' . $e->getMessage()];
        }
    }

    public function enable(int $id_subespecialidad)
    {
        try {
            $sql = "UPDATE subespecialidades 
                    SET activa = :activa
                    WHERE id_subespecialidad = :id_subespecialidad;";
            $parametros = [':activa' => true, ':id_subespecialidad' => $id_subespecialidad];
            $return = $this->conn->ejecutar($sql, $parametros);
            return ['error' => 0, 'id_subespecialidad' => $return];
        } catch (Exception $e) {
            return ['error' => 1, 'message' => '(Modelo). Error al habilitar la sub-especialidad: ' . $e->getMessage()];
        }
    }
}
