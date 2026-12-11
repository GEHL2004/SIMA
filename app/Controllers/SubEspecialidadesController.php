<?php

namespace App\Controllers;

use App\Config\PermisosHelper;
use App\Controllers\EspecialidadesRequeridasParaSubespecialidadesController as ERPSEC;
use App\Controllers\Mantenimientos\AuditoriaController;
use App\Helpers\FuncionesVarias;
use App\Models\SubEspecialidades;

class SubEspecialidadesController
{

    private $subespecialidades;
    private $especialidades;
    private $audi;
    private $ERPSEC;


    public function __construct()
    {
        $this->subespecialidades = new SubEspecialidades();
        $this->especialidades = new EspecialidadesController();
        $this->audi = new AuditoriaController();
        $this->ERPSEC = new ERPSEC();
    }

    public function index()
    {
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::VER)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::VER);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        $data = $this->subespecialidades->index();
        if($data['result'] === 0){
            AlertasController::error('Error', 'Error al obtener las subespecialidades: ' . $data['message']);
            header('Location: ' . $_ENV['BASE_PATH'] . '/home');
            die();
        }
        $dataJ = json_encode($data['data']);
        $dataJ = json_encode($dataJ);
        // echo "<pre>";
        // print_r($data);
        // echo "</pre>";
        // die();
        require_once "public/views/subespecialidades/index.php";
    }

    public function getAllSubespecialidades()
    {
        $data = $this->subespecialidades->getAllSubespecialidades();
        return $data;
    }

    public function searchSubespecialidadText(string $nombre){
        $data = $this->subespecialidades->searchSubespecialidadText($nombre);
        return $data;
    }

    public function create()
    {
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::REGISTRAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::REGISTRAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        $especialidades = $this->especialidades->getAllEspecialidades();
        $especialidadesJ = json_encode($especialidades);
        $especialidadesJ = json_encode($especialidadesJ);
        // echo "<pre>";
        // print_r($especialidades);
        // echo "<pre>";
        // die();
        require_once "public/views/subespecialidades/create.php";
    }

    public function store(array $request)
    {
        $request['nombre'] = trim($request['nombre']);
        $request['descripcion'] = trim($request['descripcion']);
        $request['codigo'] = trim($request['codigo']);
        // FuncionesVarias::imprimirDatosRecibidosEstructura($request);
        $bool = $this->subespecialidades->store($request);
        if ($bool['error'] == 0) {
            $this->ERPSEC->store($request['especialidades'], $bool['id_subespecialidad']);
        }
        if ($bool['error'] == 1) {
            AlertasController::error('Información Duplicada', $bool['message']);
        } else {
            $data_nueva = $this->subespecialidades->getSubespecialidadALL($bool['id_subespecialidad'])[0];
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' registro una nueva subespecialidad llamada: ' . $request['nombre'], 'entidad_afectada' => 'subespecialidades', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva)]);
            AlertasController::success('Registro exitoso.');
        }
        header('Location: ' . $_ENV['BASE_PATH'] . '/subespecialidades');
        die();
    }

    public function edit(int $id_subespecialidad)
    {
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::ACTUALIZAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::ACTUALIZAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        $especialidades = $this->especialidades->getAllEspecialidades();
        $especialidadesJ = json_encode($especialidades);
        $especialidadesJ = json_encode($especialidadesJ);
        $dataERPSEC = $this->ERPSEC->getEspecialidadesRequeridasParaSubespecialidades($id_subespecialidad);
        $data = $this->subespecialidades->show($id_subespecialidad);
        $contador = 0;
        require_once "public/views/subespecialidades/edit.php";
    }

    public function update(array $request)
    {
        $request['nombre'] = trim($request['nombre']);
        $request['descripcion'] = trim($request['descripcion']);
        $request['codigo'] = trim($request['codigo']);
        $data_antigua = $this->subespecialidades->getSubespecialidadALL($request['id_subespecialidad'])[0];
        $bool = $this->subespecialidades->update($request);
        if ($bool['error'] == 0) {
            $this->ERPSEC->update($request['especialidades'], $request['id_subespecialidad']);
        }
        if ($bool['error'] == 1) {
            AlertasController::error('Información Duplicada', $bool['message']);
        } else {
            $data_nueva = $this->subespecialidades->getSubespecialidadALL($bool['id_subespecialidad'])[0];
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' actualizo la subespecialidad llamada: ' . $request['nombre'], 'entidad_afectada' => 'subespecialidades', 'valores_anteriores' => json_encode($data_antigua), 'valores_nuevos' => json_encode($data_nueva)]);
            AlertasController::success('Actualización exitosa.');
        }
        header('Location: ' . $_ENV['BASE_PATH'] . '/subespecialidades');
        die();
    }

    public function show(int $id_subespecialidad)
    {
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::VER)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::VER);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        $data = $this->subespecialidades->show($id_subespecialidad);
        require_once "public/views/subespecialidades/show.php";
    }

    public function delete(int $id_subespecialidad)
    {
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::ELIMINAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::ELIMINAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        $data_antigua = $this->subespecialidades->getSubespecialidadALL($id_subespecialidad);
        $bool2 = $this->ERPSEC->delete($id_subespecialidad);
        if(!$bool2){
            die('Error al eliminar las especialidades requeridas para la subespecialidad.');
        }
        $bool1 = $this->subespecialidades->delete($id_subespecialidad);
        if ($bool1['error'] == 0 && $bool2) {
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' eliminó la subespecialidad llamada: ' . $data_antigua[0]['nombre'], 'entidad_afectada' => 'subespecialidades', 'valores_anteriores' => json_encode($data_antigua), 'valores_nuevos' => json_encode([])]);
            AlertasController::success('Eliminación exitosa.');
        } else {
            AlertasController::error('ERROR', 'NO se pudo eliminar esta subespecialidad.');
        }
        header('Location: ' . $_ENV['BASE_PATH'] . '/subespecialidades-disable');
        die();
    }

    public function disable_sub_specialties()
    {
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::DESHABILITAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::DESHABILITAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        $data = $this->subespecialidades->index_disable();
        if($data['result'] === 1){
            AlertasController::error('Error', 'Error al obtener las subespecialidades deshabilitadas: ' . $data['message']);
            header('Location: ' . $_ENV['BASE_PATH'] . '/subespecialidades');
            die();
        }
        $dataJ = json_encode($data['data']);
        $dataJ = json_encode($dataJ);
        require_once "public/views/subespecialidades/disable_views.php";
    }

    public function disable(int $id_subespecialidad)
    {
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::DESHABILITAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::DESHABILITAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        $data_antigua = $this->subespecialidades->getSubespecialidadALL($id_subespecialidad)[0];
        $bool = $this->subespecialidades->disable($id_subespecialidad);
        if ($bool['error'] == 1) {
            AlertasController::error('ERROR', 'No se pudo deshabilitar esta subespecialidad.');
        } else {
            $data_nueva = $this->subespecialidades->getSubespecialidadALL($id_subespecialidad)[0];
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' deshabilito la subespecialidad llamada: ' . $data_antigua['nombre_SE'], 'entidad_afectada' => 'subespecialidades', 'valores_anteriores' => json_encode($data_antigua), 'valores_nuevos' => json_encode($data_nueva)]);
            AlertasController::success('Deshabilitación exitosa.');
        }
        header('Location: ' . $_ENV['BASE_PATH'] . '/subespecialidades');
        die();
    }

    public function enable(int $id_subespecialidad)
    {
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::HABILITAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_SUBESPECIALIDADES, PermisosHelper::HABILITAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        $data_antigua = $this->subespecialidades->getSubespecialidadALL($id_subespecialidad)[0];
        $bool = $this->subespecialidades->enable($id_subespecialidad);
        if ($bool['error'] == 1) {
            AlertasController::error('ERROR', 'No se pudo habilitar esta subespecialidad.');
        } else {
            $data_nueva = $this->subespecialidades->getSubespecialidadALL($id_subespecialidad)[0];
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' habilito la subespecialidad llamada: ' . $data_antigua['nombre_SE'], 'entidad_afectada' => 'subespecialidades', 'valores_anteriores' => json_encode($data_antigua), 'valores_nuevos' => json_encode($data_nueva)]);
            AlertasController::success('Habilitación exitosa.');
        }
        header('Location: ' . $_ENV['BASE_PATH'] . '/subespecialidades-disable');
        die();
    }
}
