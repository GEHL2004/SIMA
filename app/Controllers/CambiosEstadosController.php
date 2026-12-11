<?php

namespace App\Controllers;

use App\Controllers\Mantenimientos\AuditoriaController;
use App\Models\CambiosEstados;

class CambiosEstadosController
{
    private object $cambios_estados;
    private object $audi;
    private array $tipos_estados = [
        1 => 'Activo',
        2 => 'Desincorporado',
        3 => 'Jubilado',
        4 => 'Fallecido',
        5 => 'Traslado'
    ];

    public function __construct()
    {
        $this->cambios_estados = new CambiosEstados();
        $this->audi = new AuditoriaController();
    }

    public function listarTodos()
    {
        return $this->cambios_estados->listarTodos();
    }

    public function obtenerPorMedico(int $id_medico)
    {
        return $this->cambios_estados->obtenerPorMedico($id_medico);
    }

    public function obtenerUltimoEstadoMedico(int $medico)
    {
        return $this->cambios_estados->obtenerUltimoEstadoMedico($medico);
    }

    public function obtenerPorId(int $id_medico)
    {
        $ultimo_estado = $this->cambios_estados->obtenerUltimoEstadoMedico($id_medico);
        $id_cambio_estado_medico = $ultimo_estado[0]['id_cambio_estado_medico'];
        return $this->cambios_estados->obtenerPorId($ultimo_estado[0]['id_cambio_estado_medico']);
    }

    public function store(int $id_medico, int $estado, string $nombreMedico): void
    {
        $data = [
            'id_medico' => $id_medico,
            'estado' => $estado,
            'fecha_colocacion' => date('Y-m-d'),
            'fecha_final' => null
        ];
        $result = $this->cambios_estados->store($data)['result'];
        $data_nueva = $this->cambios_estados->show($result)['result'][0];
        $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' le registró al médico ' . $nombreMedico . ', su estatus inicial.', 'entidad_afectada' => 'cambios_estados_medicos', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva)]);
    }

    public function update(int $id_medico, int $estado, string $nombreMedico): void
    {
        $ultimo_estado = $this->cambios_estados->obtenerUltimoEstadoMedico($id_medico);
        if ($ultimo_estado[0]['estado'] != $estado) {
            $data = [
                'id_cambio_estado_medico' => $ultimo_estado[0]['id_cambio_estado_medico'],
                'id_medico' => $id_medico,
                'estado' => $estado,
                'fecha_colocacion' => date('Y-m-d'),
                'fecha_final' => date('Y-m-d')
            ];
            $data_vieja = $this->show($id_medico)['result'][0];
            $this->cambios_estados->update($data);
            $data_nueva = $this->show($id_medico)['result'][0];
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' actualizó el estado del médico ' . $nombreMedico . ', colocalndole el estado ' . $this->tipos_estados[$estado], 'entidad_afectada' => 'cambios_estados_medicos', 'valores_anteriores' => json_encode($data_vieja), 'valores_nuevos' => json_encode($data_nueva)]);
        }
    }

    public function show(int $id_cambio_estado_medico)
    {
        $result = $this->cambios_estados->show($id_cambio_estado_medico);
        return $result;
    }

    public function delete(int $id_medico)
    {
        $ultimo_estado = $this->cambios_estados->obtenerUltimoEstadoMedico($id_medico);
        $id_cambio_estado_medico = $ultimo_estado[0]['id_cambio_estado_medico'];
        return $this->cambios_estados->delete($ultimo_estado[0]['id_cambio_estado_medico']);
    }
}
