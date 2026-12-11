<?php

namespace App\Controllers;

use App\Controllers\Mantenimientos\AuditoriaController;
use App\Models\SistemasCorporales;
use App\Config\PermisosHelper;

class SistemasCorporalesController
{

    private $sistemas_corporales;
    private $audi;

    public function __construct()
    {
        $this->sistemas_corporales = new SistemasCorporales();
        $this->audi = new AuditoriaController();
    }

    public function index()
    {
        // Verificar permiso de ver
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_SISTEMAS_CORPORALES, PermisosHelper::VER)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_SISTEMAS_CORPORALES, PermisosHelper::VER);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        $data = $this->sistemas_corporales->index();
        if($data['result'] === 1){
            AlertasController::error('Error', 'Error al obtener las categorias: ' . $data['message']);
            header('Location: ' . $_ENV['BASE_PATH'] . '/home');
            die();
        }
        $dataJ = json_encode($data['data']);
        $dataJ = json_encode($dataJ);
        require_once "public/views/sistemas_corporales/index.php";
    }

    public function getAllSistemasCorporales(){
        $data = $this->sistemas_corporales->getAllSistemasCorporales();
        return $data;
    }

    public function store(array $request)
    {
        // Verificar permiso de registrar
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_SISTEMAS_CORPORALES, PermisosHelper::REGISTRAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_SISTEMAS_CORPORALES, PermisosHelper::REGISTRAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        $bool = $this->sistemas_corporales->store($request);
        if ($bool['error'] === 1) {
            AlertasController::warning('Información duplicada.', $bool['message']);
        } else {
            $data_nueva = $this->sistemas_corporales->show($bool['id_incertado'])['data'][0];
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' El usuario registro un nuevo sistema corporal llamado: ' . $request['nombre'], 'entidad_afectada' => 'sistemas_corporales', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva)]);
            AlertasController::success('Registro exitoso.');
        }
        header('Location: ' . $_ENV['BASE_PATH'] . '/sistemas-corporales');
        die();
    }

    public function update(array $request)
    {
        // Verificar permiso de actualizar
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_SISTEMAS_CORPORALES, PermisosHelper::ACTUALIZAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_SISTEMAS_CORPORALES, PermisosHelper::ACTUALIZAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        $data_antigua = $this->sistemas_corporales->show($request['id_sistema_corporal'])['data'][0];
        $bool = $this->sistemas_corporales->update($request);
        if ($bool['error'] === 1) {
            AlertasController::warning('Información duplicada.', $bool['message']);
        } else {
            $data_nueva = $this->sistemas_corporales->show($request['id_sistema_corporal'])['data'][0];
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' actualizo un sistema corporal.', 'entidad_afectada' => 'sistemas_corporales', 'valores_anteriores' => json_encode($data_antigua), 'valores_nuevos' => json_encode($data_nueva)]);
            AlertasController::success('Actualización exitosa.');
        }
        header('Location: ' . $_ENV['BASE_PATH'] . '/sistemas-corporales');
        die();
    }

    public function delete(int $id_sistema_corporal)
    {
        // Verificar permiso de eliminar
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_SISTEMAS_CORPORALES, PermisosHelper::ELIMINAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_SISTEMAS_CORPORALES, PermisosHelper::ELIMINAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        
        $data_antigua = $this->sistemas_corporales->show($id_sistema_corporal)['data'][0];
        $bool = $this->sistemas_corporales->delete($id_sistema_corporal);
        if ($bool['error'] == 1) {
            AlertasController::error('ERROR', 'Error al eliminar el sistema corporal.');
        } else {
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' eliminó el sistema corporal "' . $data_antigua['nombre'] . '".', 'entidad_afectada' => 'sistemas_corporales', 'valores_anteriores' => json_encode($data_antigua), 'valores_nuevos' => json_encode([])]);
            AlertasController::success('Eliminación exitosa.');
        }
        header('Location: ' . $_ENV['BASE_PATH'] . '/sistemas-corporales');
        die();
    }
}
