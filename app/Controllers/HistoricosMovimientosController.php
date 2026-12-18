<?php

namespace App\Controllers;

use App\Config\PermisosHelper;
use App\Models\HistoricosMovimientos;
use App\Models\MedicosDetalles;
use App\Models\Mantenimientos\Usuarios;

class HistoricosMovimientosController
{
    private object $historicosMovimientosModel;
    private object $medicosDetallesModel;
    private object $usuariosModel;

    public function __construct()
    {
        $this->historicosMovimientosModel = new HistoricosMovimientos();
        $this->medicosDetallesModel = new MedicosDetalles();
        $this->usuariosModel = new Usuarios();
    }

    public function index()
    {
        // Verificar permiso de ver
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_EXPEDIENTES, PermisosHelper::VER)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_EXPEDIENTES, PermisosHelper::VER);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        $data = $this->historicosMovimientosModel->index();
        if (!$data['result']) {
            AlertasController::error('Error', $data['message']);
            header('Location: ' . $_ENV['BASE_PATH'] . '/home');
            die();
        }
        $data = $data['result'];
        $data = json_encode(json_encode($data));
        require_once 'app/Views/expedientes/index.php';
    }

    public function create()
    {
        
    }
}
