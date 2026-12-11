<?php

namespace App\Controllers;

use App\Controllers\Mantenimientos\AuditoriaController;
use App\Helpers\FuncionesVarias;
use App\Models\EspecialidadesRequeridasParaSubespecialidades as ERPSE;

class EspecialidadesRequeridasParaSubespecialidadesController{

    private $ERPSE;
    private $auditoria;

    public function __construct(){
        $this->ERPSE = new ERPSE();
        $this->auditoria = new AuditoriaController();
    }

    public function getEspecialidadesRequeridasParaSubespecialidades(int $id_subespecialidad){
        $data = $this->ERPSE->getEspecialidadesRequeridasParaSubespecialidades($id_subespecialidad);
        return $data;
    }

    public function store(array $data, int $id_subespecialidad){
        $contador = 0;
        $return = false;
        foreach($data AS $i => $valor){
            $id_incertado = $this->ERPSE->store($valor, $id_subespecialidad);
            
            $data_nueva = $this->ERPSE->show($id_incertado)[0];
            $this->auditoria->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'La subespecialidad #' . $id_subespecialidad . ' se vinculo a la especialidad #' . $valor, 'entidad_afectada' => 'especialidades_requeridas_para_subespecialidades', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva)]);
            AlertasController::success('Registro exitoso.');
        }
        return true;
    }

    public function update(array $data, $id_subespecialidad){
        $this->delete($id_subespecialidad);
        $this->store($data, $id_subespecialidad);
        return true;
    }

    public function delete(int $id_subespecialidad){
        $data = $this->ERPSE->getEspecialidadesRequeridasParaSubespecialidades($id_subespecialidad);
        $contador = 0;
        $return = false;
        foreach($data AS $i => $valor){
            // FuncionesVarias::imprimirDatosRecibidosEstructura($valor);
            $data_antigua = $this->ERPSE->show($valor['id_especialidad_requerida_para_subespecialidad'])[0];
            $result = $this->ERPSE->delete($valor['id_especialidad_requerida_para_subespecialidad']);
            if($result['error'] == 0){
                $contador++;
                $this->auditoria->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'La subespecialidad #' . $id_subespecialidad . ' se desvinculo de la especialidad #' . $valor['id_especialidad'], 'entidad_afectada' => 'especialidades_requeridas_para_subespecialidades', 'valores_anteriores' => json_encode($data_antigua), 'valores_nuevos' => json_encode([])]);
            }
        }
        if($contador == count($data)){
            $return = true;
        }
        return $return;
    }

}

?>