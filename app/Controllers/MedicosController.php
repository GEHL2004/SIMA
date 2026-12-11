<?php

namespace App\Controllers;

use App\Controllers\Mantenimientos\{AuditoriaController, LeerExcelController, MunicipiosController};
use App\Models\Mantenimientos\Grados;
use App\Models\{BaseModels, Deportes, Medicos, MedicosCursos, MedicosDeportes, MedicosDetalles, MedicosDiplomados, MedicosDocumentos, MedicosEspecialidades, MedicosSubespecialidades};
use App\Models\Mantenimientos\Usuarios;
use App\Config\PermisosHelper;
use App\Helpers\FuncionesVarias;

class MedicosController
{

    private $medicos;
    private $medicos_detalles;
    private $grados;
    private $especialidades;
    private $subespecialidades;
    private $deportes;
    private $medicos_especialidades;
    private $medicos_reconocimientos;
    private $medicos_subespecialidades;
    private $medicos_documentos;
    private $medicos_cursos;
    private $medicos_diplomados;
    private $medicos_deportes;
    private $cambios_estados;
    private $municipios;
    private $imagenes;
    private $documentos;
    private $audi;
    private $baseModel;
    private $usuarios;
    const camposEsperados = [
        'cedula',
        'nombres',
        'apellidos',
        'fecha_nacimiento',
        'tipo_sangre',
        'telefono_inicio',
        'telefono_restante',
        'id_municipio',
        'id_parroquia',
        'direccion',
        'numero_colegio',
        'matricula_ministerio',
        'universidad_graduado',
        'fecha_egreso_universidad',
        'fecha_incripcion',
        'id_grado_academico',
        'lugar_de_trabajo',
        'estado'
    ];

    public function __construct()
    {
        $this->medicos = new Medicos();
        $this->medicos_detalles = new MedicosDetalles();
        $this->grados = new Grados();
        $this->especialidades = new EspecialidadesController();
        $this->subespecialidades = new SubEspecialidadesController();
        $this->medicos_especialidades = new MedicosEspecialidades();
        $this->medicos_reconocimientos = new MedicosReconocimientosController();
        $this->medicos_subespecialidades = new MedicosSubespecialidades();
        $this->medicos_documentos = new MedicosDocumentos();
        $this->medicos_cursos = new MedicosCursos();
        $this->medicos_diplomados = new MedicosDiplomados();
        $this->medicos_deportes = new MedicosDeportes();
        $this->cambios_estados = new CambiosEstadosController();
        $this->municipios = new MunicipiosController();
        $this->imagenes = new ImagesController();
        $this->documentos = new DocumentosController();
        $this->audi = new AuditoriaController();
        $this->baseModel = new BaseModels();
        $this->deportes = new Deportes();
        $this->usuarios = new Usuarios();
    }

    public function index()
    {
        // Verificar permiso de ver
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_MEDICOS, PermisosHelper::VER)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_MEDICOS, PermisosHelper::VER);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }

        $data = $this->medicos->index();

        $dataListado = [];
        $i = 0;

        $puedeRegistrar = PermisosHelper::tienePermiso(PermisosHelper::MODULO_MEDICOS, PermisosHelper::REGISTRAR);
        $puedeActualizar = PermisosHelper::tienePermiso(PermisosHelper::MODULO_MEDICOS, PermisosHelper::ACTUALIZAR);
        $puedeEliminar = PermisosHelper::tienePermiso(PermisosHelper::MODULO_MEDICOS, PermisosHelper::ELIMINAR);

        foreach ($data as $valor) {
            $id = (int) $valor['id_medico'];

            // ── Acciones: misma estructura HTML que tenías en JS
            $acciones  = '<div class="btn-group" role="group" aria-label="Basic example">';
            $acciones .= '<a href="/SIMA/medicos-edit/' . $id . '">'
                .  '<button type="button" class="btn btn-warning btn-sm" '
                .  'style="border-top-right-radius: 0%; border-bottom-right-radius: 0%;" '
                .  ($puedeActualizar ? '' : 'disabled') . '>'
                .  '<i class="fa-regular fa-pen-to-square"></i>'
                .  '</button></a>';

            $acciones .= '<a href="/SIMA/medicos-show/' . $id . '">'
                .  '<button type="button" class="btn btn-info btn-sm" style="border-radius: 0%;">'
                .  '<i class="fa-solid fa-magnifying-glass"></i>'
                .  '</button></a>';

            $acciones .= '<button type="button" class="btn btn-danger btn-sm" '
                .  'onclick="eliminar(' . $id . ');" '
                .  ($puedeEliminar ? '' : 'disabled') . '>'
                .  '<i class="fa-solid fa-x"></i>'
                .  '</button>';
            $acciones .= '</div>';

            // ── Fila final lista para DataTables
            $dataListado[] = [
                'contador'          => $i + 1,
                'Nombres_Apellidos' => str_replace('_', ' ', $valor['nombres_apellidos']),
                'NumColegio'        => $valor['numero_colegio'],
                'Cedula'            => $valor['cedula'],
                'Acciones'          => $acciones,
            ];
            $i++;
        }
        $dataJ = json_encode($dataListado);
        $dataJ = json_encode($dataJ);
        // echo "<pre>";
        // print_r($data);
        // echo "</pre>";
        require_once "public/views/medicos/index.php";
    }

    public function create()
    {
        // Verificar permiso de registrar
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_MEDICOS, PermisosHelper::REGISTRAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_MEDICOS, PermisosHelper::REGISTRAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }

        $grados = $this->grados->getAllGrados();
        $especialidades = $this->especialidades->getAllEspecialidades();
        $subespecialidades = $this->subespecialidades->getAllSubespecialidades();
        $especialiades_subespecialdiades = [];
        // Procesar especialidades
        foreach ($especialidades as $especialidad) {
            $especialiades_subespecialdiades[] = [
                'id' => 'esp_' . $especialidad['id_especialidad'],
                'nombre' => $especialidad['nombre'],
                'tipo' => 'especialidad',
                'id_original' => $especialidad['id_especialidad']
            ];
        }

        // Procesar subespecialidades
        foreach ($subespecialidades as $subespecialidad) {
            $especialiades_subespecialdiades[] = [
                'id' => 'sub_' . $subespecialidad['id_subespecialidad'],
                'nombre' => $subespecialidad['nombre'],
                'tipo' => 'subespecialidad',
                'id_original' => $subespecialidad['id_subespecialidad']
            ];
        }
        // echo "<pre>";
        // print_r($especialiades_subespecialdiades);
        // echo "</pre>";
        $municipios = $this->municipios->getMunicipios();
        $deportes = $this->deportes->getAllDeportes();
        $especialiades_subespecialdiadesJ = json_encode($especialiades_subespecialdiades);
        $especialiades_subespecialdiadesJ = json_encode($especialiades_subespecialdiadesJ);
        require_once "public/views/medicos/create.php";
    }

    public function store(array $request, array $files)
    {
        // Verificar permiso de registrar
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_MEDICOS, PermisosHelper::REGISTRAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_MEDICOS, PermisosHelper::REGISTRAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        // FuncionesVarias::imprimirDatosRecibidosEstructura($request);
        $request = self::validarNullosPermitidos($request);
        if (!self::validarExistenciaCampos($request)) {
            AlertasController::error('Campos incompletos', 'Por favor complete todos los campos requeridos del formulario');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        // Procesamiento de datos basicos
        foreach (self::camposEsperados as $i => $valor) {
            $request[$valor] = trim($request[$valor]);
        }
        $request['nombres'] = mb_strtoupper(str_replace(' ', '_', $request['nombres']), 'UTF-8');
        $request['apellidos'] = mb_strtoupper(str_replace(' ', '_', $request['apellidos']), 'UTF-8');
        $request['estado_expediente'] = empty($request['numero_expediente']) ? 0 : 1;
        // FuncionesVarias::imprimirDatosRecibidosEstructura($request);
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'cedula', $request['cedula']);
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'La cédula ingresada ya se encuentra registrada en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'rif', $request['rif']);
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'El RIF ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'impre', $request['impre']);
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'El número de IMPRE ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'numero_mic', $request['numero_mic']);
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'El número de MIC ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'numero_mcm', $request['numero_mcm']);
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'El número de MCM ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'correo', $request['correo']);
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'El correo electrónico ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'numero_colegio', $request['numero_colegio']);
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'El numero de colegio de medicos del Estado Aragua ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos_detalles', 'matricula_ministerio', $request['matricula_ministerio']);
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'La matricula del ministerio ingresada ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos_detalles', 'numero_expediente', $request['numero_expediente']);
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'El número de expediente ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        if (self::validarExistenciaCampo($request, 'cursos')) {
            if (!self::validarArrays($request['cursos'], false)) {
                AlertasController::error('Data Incompleta', 'Los cursos no fueron recibidos');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
        }
        if (self::validarExistenciaCampo($request, 'diplomados')) {
            if (!self::validarArrays($request['diplomados'], false)) {
                AlertasController::error('Data Incompleta', 'Los diplomados no fueron recibidos');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
        }
        if (self::validarExistenciaCampo($request, 'deportes')) {
            if (!self::validarArrays($request['deportes'], false)) {
                AlertasController::error('Data Incompleta', 'Los deportes no fueron recibidos');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
        }
        if (self::validarExistenciaCampo($request, 'especialidades')) {
            if (!self::validarArrays($request['especialidades'], false)) {
                AlertasController::error('Data Incompleta', 'Las especialidades no fueron recibidas');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
            // Procesar especialidades
            $request['especialidades'] = self::procesarEspecialidades($request['especialidades']);
        }
        if ($files['nombre_foto']['error'] === 0) {
            if (!self::validarArrays($files['nombre_foto'], false)) {
                AlertasController::error('Data Incompleta', 'La foto del medico no fue recibida');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
            $validacionFoto = self::validarFoto($files['nombre_foto'] ?? []);
            if (!$validacionFoto['valido']) {
                AlertasController::error('Error en la foto', implode($validacionFoto['errores']));
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
            // Procesar foto del medico
            $nombreDeLaFoto = $request['nombres'] . '_' . $request['apellidos'] . '_' . $request['cedula'];
            $request['nombre_foto'] = $this->imagenes->guardarImagen($files['nombre_foto'], 'medicos', $nombreDeLaFoto)['archivo'];
        } else {
            $request['nombre_foto'] = null;
        }
        if (self::validarExistenciaCampo($files, 'documentos')) {
            if (!self::validarArrays($files['documentos'], false)) {
                AlertasController::error('Data Incompleta', 'Los documentos individuales no fueron recibidos');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
            $validacionDocs = self::validarDocumentosMultiples(
                $files['documentos'] ?? [],
                [
                    'campo_nombre' => 'documentos',
                    'requerido' => false,
                    'max_archivos' => 10,
                    'tamano_maximo' => 5 * 1024 * 1024 // 5MB
                ]
            );
            if (!$validacionDocs['valido']) {
                AlertasController::error('Error en documentos', implode('<br>', $validacionDocs['errores']));
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
            $nombreSubDirectorio = $request['nombres'] . '_' . $request['apellidos'] . '_' . $request['cedula'];
            $resultadoSubidaDocs = $this->documentos->guardarMultiplesDocumentos($files['documentos'], 'documentos_medicos', $nombreSubDirectorio);
            foreach ($resultadoSubidaDocs['resultados'] as $i => $valor) {
                $request['nombresDocumentos'][] = ['nombre_en_directorio' => $valor['archivo'], 'nombre_original' => $valor['nombre_original']];
            }
        }
        $error_documentos = 0;
        foreach ($files['nuevos_documentos']['error'] as $valor) {
            if ($valor != 0) {
                $error_documentos = $valor;
                break;
            }
        }
        if ($error_documentos === 0) {
            if (!self::validarArrays($files['documentos_multiples'], false)) {
                AlertasController::error('Data Incompleta', 'Los documentos individuales no fueron recibidos');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
            $validacionDocsMultiples = self::validarDocumentosMultiples(
                $files['documentos_multiples'] ?? [],
                [
                    'campo_nombre' => 'documentos_multiples',
                    'requerido' => false,
                    'max_archivos' => 20,
                    'tamano_maximo' => 5 * 1024 * 1024 // 5MB
                ]
            );
            if (!$validacionDocsMultiples['valido']) {
                AlertasController::error('Error en documentos múltiples', implode('<br>', $validacionDocsMultiples['errores']));
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
            // Procesar documentos multples
            $nombreSubDirectorio = $request['nombres'] . '_' . $request['apellidos'] . '_' . $request['cedula'];
            $resultadoSubidaDocs = $this->documentos->guardarMultiplesDocumentos($files['documentos_multiples'], 'documentos_medicos', $nombreSubDirectorio);
            foreach ($resultadoSubidaDocs['resultados'] as $i => $valor) {
                $request['nombresDocumentos'][] = ['nombre_en_directorio' => $valor['archivo'], 'nombre_original' =>
                $valor['nombre_original']];
            }
        }
        $resultMedicos = $this->medicos->store($request);
        $request['id_medico'] = $resultMedicos['id_medico'];
        $resultMedicosDetalles = $this->medicos_detalles->store($request);
        // FuncionesVarias::imprimirDatosRecibidosEstructura($resultMedicosDetalles);
        $data_nueva_medicos = $this->medicos->show($request['id_medico'])[0];
        $data_nueva_medicos_detalles = $this->medicos_detalles->show($request['id_medico'])[0];
        $nombreMedico = str_replace('_', ' ', $request['nombres'] . ' ' . $request['apellidos']);
        if ($resultMedicos['error'] == 0 && $resultMedicosDetalles['error'] == 0) {
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' registro los datos basicos del médico ' . $nombreMedico . '.', 'entidad_afectada' => 'medicos', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva_medicos)]);
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' registro los datos detallados del médico ' . $nombreMedico . '.', 'entidad_afectada' => 'medicos_detalles', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva_medicos_detalles)]);
            AlertasController::success('Registro exitoso.');
        }
        if ($resultMedicos['error'] == 1) {
            AlertasController::error('Dato duplicado', 'La cédula ingresada ya se encuentra registrada en el sistema, verifique y vuelvalo a intentar.');
        }
        if ($resultMedicos['error'] == 2) {
            AlertasController::error('Dato duplicado', 'El correo electrónico ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
        }
        if ($resultMedicos['error'] == 3) {
            AlertasController::error('Dato duplicado', 'El numero de colegio de medicos del Estado Aragua ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
        }
        if ($resultMedicos['error'] == 4) {
            AlertasController::error('Dato duplicado', 'La matricula del ministerio ingresada ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
        }
        if (self::validarExistenciaCampo($request, 'cursos')) {
            foreach ($request['cursos'] as $i => $valor) {
                $valor['id_medico'] = $request['id_medico'];
                $id = $this->medicos_cursos->store($valor)['result'];
                $data_nueva_cursos = $this->medicos_cursos->show_curso($id)[0];
                $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' registro el curso del médico ' . $nombreMedico . ', cuyo curso es: ' . $data_nueva_cursos['nombre'] . '.', 'entidad_afectada' => 'medicos_cursos', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva_cursos)]);
            }
        }
        if (self::validarExistenciaCampo($request, 'diplomados')) {
            foreach ($request['diplomados'] as $i => $valor) {
                $valor['id_medico'] = $request['id_medico'];
                $id = $this->medicos_diplomados->store($valor)['result'];
                $data_nueva_diplomados = $this->medicos_diplomados->show_diplomado($id)[0];
                $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' registro el diplomado del médico ' . $nombreMedico . ', cuyo diplomado es: ' . $data_nueva_diplomados['nombre'] . '.', 'entidad_afectada' => 'medicos_diplomados', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva_diplomados)]);
            }
        }
        if (self::validarExistenciaCampo($request, 'deportes')) {
            foreach ($request['deportes'] as $i => $valor) {
                $id = $this->medicos_deportes->store($valor, $request['id_medico'])['result'];
                $data_nueva_deportes = $this->medicos_deportes->show_deporte($id)[0];
                $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' registro que el médico ' . $nombreMedico . ', practica el deporte: ' . $data_nueva_deportes['nombre'] . '.', 'entidad_afectada' => 'medicos_deportes', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva_deportes)]);
            }
        }
        // FuncionesVarias::imprimirDatosRecibidosEstructura($request);
        if (self::validarExistenciaCampo($request, 'especialidades')) {
            foreach ($request['especialidades'] as $i => $valor) {
                $valor['id_medico'] = $request['id_medico'];
                if ($valor['tipo'] == 'especialidad') {
                    $id = $this->medicos_especialidades->store($valor)['result'];
                    $data_nueva_especialidades = $this->medicos_especialidades->show_especialidad($id)[0];
                    $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' registro la especialidad del médico ' . $nombreMedico . ', cuya especialidad es: ' . $data_nueva_especialidades['nombre'] . '.', 'entidad_afectada' => 'medicos_especialidades', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva_especialidades)]);
                } else {
                    $id = $this->medicos_subespecialidades->store($valor)['result'];
                    $data_nueva_subespecialidades = $this->medicos_subespecialidades->show_subespecialidad($id)[0];
                    $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' registro la subespecialidad del médico ' . $nombreMedico . ', cuya subespecialidad es: ' . $data_nueva_subespecialidades['nombre'] . '.', 'entidad_afectada' => 'medicos_subespecialidades', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva_subespecialidades)]);
                }
            }
        }
        // FuncionesVarias::imprimirDatosRecibidosEstructura($request);
        if (self::validarExistenciaCampo($files, 'documentos') || self::validarExistenciaCampo($files, 'documentos_multiples')) {
            foreach ($request['nombresDocumentos'] as $i => $valor) {
                $valor['id_medico'] = $request['id_medico'];
                $id = $this->medicos_documentos->store($valor)['result'];
                $data_nueva_documentos = $this->medicos_documentos->show_documento($id)[0];
                $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' registro el documento del médico ' . $nombreMedico . ', cuyo documento es: ' . $data_nueva_documentos['nombre_documento'] . '.', 'entidad_afectada' => 'medicos_documentos', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva_documentos)]);
            }
        }
        $this->cambios_estados->store($request['id_medico'], $request['estado'], $nombreMedico);
        $this->medicos_reconocimientos->store($request['id_medico'], $nombreMedico);
        // FuncionesVarias::imprimirDatosRecibidosEstructura($request);
        header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
        die();
    }

    public function vista_carga_masiva()
    {
        require_once "public/views/medicos/carga_masiva.php";
    }

    public function carga_masiva(array $file)
    {
        if (!isset($file['file'])) {
            AlertasController::error('Archivo no recibido', 'No se recibió ningún archivo, por favor seleccione un archivo y vuelva a intentarlo.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos-carga-masiva');
            die();
        }
        set_time_limit(1200);
        $datos = LeerExcelController::procesarArchivo($file['file']);
        if (!$datos['result']) {
            AlertasController::error($datos['title'], $datos['message']);
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos-carga-masiva');
            die();
        }
        $datos = $datos['datos'];
        $contador_registros_incompletos = 0;
        //Procesar y Limpiar los campos de los medicos
        foreach ($datos as $i => $valor) {
            $datos[$i]['cedula'] = str_replace(' ', '', $valor['cedula']);
            $datos[$i]['cedula'] = preg_replace('/[^0-9]/', '', $datos[$i]['cedula']);
            $datos[$i]['cedula'] = (empty($datos[$i]['cedula']) || is_null($datos[$i]['cedula']) || (mb_strlen($datos[$i]['cedula']) == 0)) ? '1' : $datos[$i]['cedula'];
            // if($datos[$i]['nombres_apellidos'] == 'SANDY GONZALEZ'){
            //     var_dump($datos[$i]['cedula']);
            //     die();
            // }

            $datos[$i]['id_grado_academico'] = array_key_exists('nombre_grado_academico', $valor) ? $this->grados->searchGrados($valor['nombre_grado_academico'])[0]['id_grado_academico'] : 1;
            $datos[$i]['nombre_grado_academico'] = array_key_exists('nombre_grado_academico', $valor) ? $valor['nombre_grado_academico'] : $this->grados->searchGradosID($datos[$i]['id_grado_academico'])[0]['nombre_grado'];
            $datos[$i]['impre'] = $valor['impre'] ?? $datos[$i]['cedula'];
            $datos[$i]['id_municipio'] = array_key_exists('nombre_municipio', $valor) ? $this->municipios->searchMunicipio($valor['nombre_municipio'])[0]['id_municipio'] : 1;
            $datos[$i]['id_parroquia'] = array_key_exists('nombre_parroquia', $valor) ? $this->municipios->searchParroquias($valor['nombre_parroquia'])[0]['id_parroquia'] : 1;
            if (str_contains($valor['telefono'], '-')) {
                $datos[$i]['telefono_inicio'] = explode('-', $valor['telefono'])[0];
                $datos[$i]['telefono_restante'] = explode('-', $valor['telefono'])[1];
            } else {
                // if($datos[$i]['cedula'] == 82290989){
                //     var_dump($datos[$i]['telefono']);
                //     die();
                // }
                $numero_temporal = (is_null($valor['telefono']) || empty($valor['telefono'])) ? '1111111111' : $valor['telefono'];
                $numero_temporal = mb_strlen($numero_temporal) >= 10 ? $numero_temporal : '1111111111';
                $numero_temporal = preg_replace('/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s]/u', '', $numero_temporal);
                $numero_temporal = str_replace(' ', '', $numero_temporal);
                $numero_temporal = str_contains($numero_temporal, '0') ? $numero_temporal : '0' . $numero_temporal;
                $datos[$i]['telefono'] = $numero_temporal;
                $datos[$i]['telefono_inicio'] = substr($numero_temporal, 0, 4);
                $datos[$i]['telefono_restante'] = substr($numero_temporal, 4, 7);
                // if($datos[$i]['cedula'] == 82290989){
                //     var_dump($datos[$i]);
                //     die();
                // }
            }
            $datos[$i]['lugar_de_trabajo'] = empty($valor['lugar_de_trabajo']) ? '-- No Posee --' : $valor['lugar_de_trabajo'];
            if (!array_key_exists('nombres', $valor) && !array_key_exists('apellidos', $valor)) {
                $nombres_apellidos_separados = self::separarNombreCompleto($valor['nombres_apellidos']);
                $datos[$i]['nombres'] = mb_strtoupper(str_replace(' ', '_', $nombres_apellidos_separados['nombres']), 'UTF-8');
                $datos[$i]['apellidos'] = mb_strtoupper(str_replace(' ', '_', $nombres_apellidos_separados['apellidos']), 'UTF-8');
            } else {
                $datos[$i]['nombres'] = mb_strtoupper(str_replace(' ', '_', $valor['nombres']), 'UTF-8');
                $datos[$i]['apellidos'] = mb_strtoupper(str_replace(' ', '_', $valor['apellidos']), 'UTF-8');
            }
            $datos[$i]['tipo_sangre'] = empty($valor['tipo_sangre']) ? 'O-' : $valor['tipo_sangre'];
            $datos[$i]['numero_colegio'] = (str_contains($valor['numero_colegio'], 'MIC')) ? '' : $valor['numero_colegio'];
            $datos[$i]['numero_colegio'] = empty($datos[$i]['numero_colegio']) ? '1' : $valor['numero_colegio'];
            $datos[$i]['matricula_ministerio'] = empty($datos[$i]['matricula_ministerio']) ? '1' : $valor['matricula_ministerio'];
            $datos[$i]['direccion'] = empty($datos[$i]['direccion']) ? '-- No Posee --' : $valor['direccion'];
            $datos[$i]['lugar_nacimiento'] = empty($datos[$i]['lugar_nacimiento']) ? '-- No Posee --' : $valor['lugar_nacimiento'];
            $datos[$i]['nacionalidad'] = $valor['nacionalidad'] ?? 'Venezuela';
            $datos[$i]['universidad_graduado'] = empty($datos[$i]['universidad_graduado']) ? '-- No Posee --' : $valor['universidad_graduado'];
            $datos[$i]['estado'] = empty($datos[$i]['estado']) ? 'Activo' : $valor['estado'];
            $datos[$i]['nombre_foto'] = '';

            if (array_key_exists('especialidad', $valor)) {
                $datos[$i]['especialidad'] = (!isset($valor['especialidad']) || empty($valor['especialidad']) || is_null($valor['especialidad'])) ? '-- No Posee --' : $valor['especialidad'];
                $search_especialidad = $this->especialidades->searchEspecialidadText($datos[$i]['especialidad']);
                $search_subespecialidad = $this->subespecialidades->searchSubespecialidadText($datos[$i]['especialidad']);
                // if ($i == 10) {
                //     echo "<pre>";
                //     print_r($search_especialidad);
                //     echo "</pre>";
                //     die();
                // }
                if (!empty($search_especialidad) && empty($search_subespecialidad)) {
                    $datos[$i]['especialidad'] = $search_especialidad[0]['nombre'];
                    $datos[$i]['id_especialidad'] = $search_especialidad[0]['id_especialidad'];
                    $datos[$i]['universidad_obtenido'] = '-- No Posee ---';
                    $datos[$i]['fecha_obtencion'] = date('Y-m-d', strtotime('1900-01-01'));
                    $datos[$i]['id_grado_academico'] = array_key_exists('nombre_grado_academico', $valor) ? $this->grados->searchGrados($valor['nombre_grado_academico'])[0]['id_grado_academico'] : 2;
                    $datos[$i]['nombre_grado_academico'] = array_key_exists('nombre_grado_academico', $valor) ? $valor['nombre_grado_academico'] : $this->grados->searchGradosID($datos[$i]['id_grado_academico'])[0]['nombre_grado'];
                } else if (empty($search_especialidad) && !empty($search_subespecialidad)) {
                    $datos[$i]['especialidad'] = $search_subespecialidad[0]['nombre'];
                    $datos[$i]['id_subespecialidad'] = $search_subespecialidad[0]['id_subespecialidad'];
                    $datos[$i]['universidad_obtenido'] = '-- No Posee ---';
                    $datos[$i]['fecha_obtencion'] = date('Y-m-d', strtotime('1900-01-01'));
                    $datos[$i]['id_grado_academico'] = array_key_exists('nombre_grado_academico', $valor) ? $this->grados->searchGrados($valor['nombre_grado_academico'])[0]['id_grado_academico'] : 3;
                    $datos[$i]['nombre_grado_academico'] = array_key_exists('nombre_grado_academico', $valor) ? $valor['nombre_grado_academico'] : $this->grados->searchGradosID($datos[$i]['id_grado_academico'])[0]['nombre_grado'];
                } else {
                    $datos[$i]['id_grado_academico'] = array_key_exists('nombre_grado_academico', $valor) ? $this->grados->searchGrados($valor['nombre_grado_academico'])[0]['id_grado_academico'] : 1;
                    $datos[$i]['nombre_grado_academico'] = array_key_exists('nombre_grado_academico', $valor) ? $valor['nombre_grado_academico'] : $this->grados->searchGradosID($datos[$i]['id_grado_academico'])[0]['nombre_grado'];
                    $datos[$i]['especialidad'] = '-- No Posee --';
                }
            } else {
                $datos[$i]['especialidad'] = '-- No Posee --';
            }

            switch ($datos[$i]['estado']) {
                case 'Activo':
                    $datos[$i]['estado'] = 1;
                    break;
                case 'Desincorporado':
                    $datos[$i]['estado'] = 2;
                    break;
                case 'Jubilado':
                    $datos[$i]['estado'] = 3;
                    break;
                case 'Fallecido':
                    $datos[$i]['estado'] = 4;
                    break;
                case 'Traslado':
                    $datos[$i]['estado'] = 5;
                    break;
                default:
                    $datos[$i]['estado'] = 1;
            }
            $datos[$i] = self::validarNullosPermitidos($datos[$i]);
            $contador_registros_incompletos += !self::validarExistenciaCampos($datos[$i]) ? 1 : 0;
            if ($contador_registros_incompletos > 0) {
                AlertasController::error('Datos incompletos', 'No se recibieron todos los campos requeridos para uno o varios médicos, por favor verifique el archivo y vuelva a intentarlo.');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos-carga-masiva');
                die();
            }
        }
        $medicos_registrados = 0;
        $medicos_no_registrados = 0;
        $resultados = [];
        //Registro y validaciones para cada medico
        $resultados['registrados'] = [];
        $resultados['no_registrados'] = [];
        foreach ($datos as $i => $valor) {
            $validateDateDuplicate = $this->baseModel->validateData('medicos', 'cedula', $valor['cedula']);
            if (!empty($validateDateDuplicate) && $valor['cedula'] != '1') {
                $resultados['no_registrados'][] = ['resultado' => 'duplicado', 'codigo_validacion' => 1, 'mensaje' => 'La cédula ingresada ya se encuentra registrada en el sistema, verifique y vuelvalo a intentar.', 'data' => $valor];
                $medicos_no_registrados += 1;
                continue;
            }
            $validateDateDuplicate = $this->baseModel->validateData('medicos', 'rif', $valor['rif']);
            if (!empty($validateDateDuplicate)) {
                $resultados['no_registrados'][] = ['resultado' => 'duplicado', 'codigo_validacion' => 2, 'mensaje' => 'El RIF ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.', 'data' => $valor];
                $medicos_no_registrados += 1;
                continue;
            }
            $validateDateDuplicate = $this->baseModel->validateData('medicos', 'impre', $valor['impre']);
            if (!empty($validateDateDuplicate) && $valor['impre'] != '1') {
                $resultados['no_registrados'][] = ['resultado' => 'duplicado', 'codigo_validacion' => 3, 'mensaje' => 'El número de IMPRE ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.', 'data' => $valor];
                $medicos_no_registrados += 1;
                continue;
            }
            $validateDateDuplicate = $this->baseModel->validateData('medicos', 'correo', $valor['correo']);
            if (!empty($validateDateDuplicate)) {
                $resultados['no_registrados'][] = ['resultado' => 'duplicado', 'codigo_validacion' => 4, 'mensaje' => 'El correo electrónico ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.', 'data' => $valor];
                $medicos_no_registrados += 1;
                continue;
            }
            $validateDateDuplicate = $this->baseModel->validateData('medicos', 'numero_colegio', $valor['numero_colegio']);
            if (!empty($validateDateDuplicate) && $valor['numero_colegio'] != '1') {
                $resultados['no_registrados'][] = ['resultado' => 'duplicado', 'codigo_validacion' => 5, 'mensaje' => 'El numero de colegio de medicos del Estado Aragua ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.', 'data' => $valor];
                $medicos_no_registrados += 1;
                continue;
            }
            // echo "<pre>";
            // print_r($datos);
            // echo "</pre>";
            // die();
            $resultMedicos = $this->medicos->store($valor);
            $data = $valor;
            $data['id_medico'] = $resultMedicos['id_medico'];
            $resultMedicosDetalles = $this->medicos_detalles->store($data);
            // $this->cambios_estados->store($data['id_medico'], $valor['estado']);
            // $this->medicos_reconocimientos->store($data['id_medico']);
            if (array_key_exists('id_especialidad', $valor) || array_key_exists('id_subespecialidad', $valor)) {
                if (array_key_exists('id_especialidad', $data)) {
                    $this->medicos_especialidades->store($data);
                } else if (array_key_exists('id_subespecialidad', $data)) {
                    $this->medicos_subespecialidades->store($data);
                }
            }
            $resultados['registrados'][] = ['resultado' => 'registrado', 'id_medico' => $data['id_medico'], 'data' => $valor];
            $medicos_registrados += 1;
            $mensaje = "El usuario " . $_SESSION["nombres_apellidos"] . " registró al médico " . $valor['nombres'] . " " . $valor['apellidos'] . " (V-" . $valor['cedula'] . ")";
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => $mensaje]);
        }
        $resultados['resumen'] = ['total_registros' => count($datos), 'medicos_registrados' => $medicos_registrados, 'medicos_no_registrados' => $medicos_no_registrados];
        // echo "<pre>";
        // print_r($resultados);
        // echo "</pre>";
        // die();
        require_once "public/views/medicos/carga_masiva_resultados.php";
        die();
    }

    public function edit(int $id_medico)
    {
        // Verificar permiso de actualizar
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_MEDICOS, PermisosHelper::ACTUALIZAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_MEDICOS, PermisosHelper::ACTUALIZAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }

        $grados = $this->grados->getAllGrados();
        $especialidades = $this->especialidades->getAllEspecialidades();
        $subespecialidades = $this->subespecialidades->getAllSubespecialidades();
        $especialiades_subespecialdiades = [];
        // Procesar especialidades
        foreach ($especialidades as $especialidad) {
            $especialiades_subespecialdiades[] = [
                'id' => 'esp_' . $especialidad['id_especialidad'],
                'nombre' => $especialidad['nombre'],
                'tipo' => 'especialidad',
                'id_original' => $especialidad['id_especialidad']
            ];
        }

        // Procesar subespecialidades
        foreach ($subespecialidades as $subespecialidad) {
            $especialiades_subespecialdiades[] = [
                'id' => 'sub_' . $subespecialidad['id_subespecialidad'],
                'nombre' => $subespecialidad['nombre'],
                'tipo' => 'subespecialidad',
                'id_original' => $subespecialidad['id_subespecialidad']
            ];
        }
        $medico = $this->medicos->show($id_medico)[0];
        $especialidades_medico  = array_merge($this->medicos_especialidades->show($id_medico), $this->medicos_subespecialidades->show($id_medico));
        $documentos_medico = $this->medicos_documentos->show($id_medico);
        $DIRECTORIO_BASE = $_ENV['APP_URL'] . $_ENV['BASE_PATH'] . $_ENV['APP_PUBLIC'] . '/assets/documents/documentos_medicos/' . $medico['directorio'] . '/';
        foreach ($documentos_medico as $i => $valor) {
            $documentos_medico[$i]['ruta_archivo'] = $DIRECTORIO_BASE . $valor['ruta_archivo'];
        }
        $cursos_medico = $this->medicos_cursos->show($id_medico);
        $diplomados_medico = $this->medicos_diplomados->show($id_medico);
        $deportes = $this->medicos_deportes->show($id_medico);
        $deportes_medico = [];
        foreach ($deportes as $i => $valor) {
            $deportes_medico[] = $valor['id_deporte'];
        }
        $deportes = $this->deportes->getAllDeportes();
        $parroquias = $this->municipios->getParroquiasSinJSON($medico['id_municipio']);
        $datos = ['$medicos' => $medico, '$especialidades_medico' => $especialidades_medico, '$cursos_medico' => $cursos_medico, '$diplomados_medico' => $diplomados_medico, '$documentos_medico' => $documentos_medico, '$deportes_medico' => $deportes_medico, '$parroquias' => $parroquias];
        // self::imprimirDatosRecibidos($datos, true);
        $medico['nombres'] = str_replace('_', ' ', $medico['nombres']);
        $medico['apellidos'] = str_replace('_', ' ', $medico['apellidos']);
        $municipios = $this->municipios->getMunicipios();
        $especialiades_subespecialdiadesJ = json_encode($especialiades_subespecialdiades);
        $especialiades_subespecialdiadesJ = json_encode($especialiades_subespecialdiadesJ);
        require_once "public/views/medicos/edit.php";
    }

    public function update(array $request, array $files)
    {
        // Verificar permiso de actualizar
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_MEDICOS, PermisosHelper::ACTUALIZAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_MEDICOS, PermisosHelper::ACTUALIZAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }
        // $datos = ['$request' => $request, '$files' => $files];
        // self::imprimirDatosRecibidos($datos, true);
        $request = self::validarNullosPermitidos($request);
        if (!self::validarExistenciaCampos($request)) {
            AlertasController::error('Campos incompletos', 'Por favor complete todos los campos requeridos del formulario');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        // Procesamiento de datos basicos
        foreach (self::camposEsperados as $i => $valor) {
            $request[$valor] = trim($request[$valor]);
        }
        $request['nombres'] = mb_strtoupper(str_replace(' ', '_', $request['nombres']), 'UTF-8');
        $request['apellidos'] = mb_strtoupper(str_replace(' ', '_', $request['apellidos']), 'UTF-8');
        $request['estado_expediente'] = empty($request['numero_expediente']) ? 0 : 1;
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'cedula', $request['cedula'], 'update', $request['id_medico'], 'id_medico');
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'La cédula ingresada ya se encuentra registrada en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'rif', $request['rif'], 'update', $request['id_medico'], 'id_medico');
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'El RIF ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'impre', $request['impre'], 'update', $request['id_medico'], 'id_medico');
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'El número de IMPRE ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'correo', $request['correo'], 'update', $request['id_medico'], 'id_medico');
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'El correo electrónico ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'numero_colegio', $request['numero_colegio'], 'update', $request['id_medico'], 'id_medico');
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'El numero de colegio de medicos del Estado Aragua ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'numero_mic', $request['numero_mic'], 'update', $request['id_medico'], 'id_medico');
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', '');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos', 'numero_mcm', $request['numero_mcm'], 'update', $request['id_medico'], 'id_medico');
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', '');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos_detalles', 'matricula_ministerio', $request['matricula_ministerio'], 'update', $request['id_medico'], 'id_medico');
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'La matricula del ministerio ingresada ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        $validateDateDuplicate = $this->baseModel->validateData('medicos_detalles', 'matricula_ministerio', $request['matricula_ministerio'], 'update', $request['id_medico'], 'id_medico');
        if (!empty($validateDateDuplicate)) {
            AlertasController::warning('Dato duplicado', 'La matricula del ministerio ingresada ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
            header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
            die();
        }
        if (self::validarExistenciaCampo($request, 'cursos')) {
            if (!self::validarArrays($request['cursos'], false)) {
                AlertasController::error('Data Incompleta', 'Los cursos no fueron recibidos');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
        }
        if (self::validarExistenciaCampo($request, 'diplomados')) {
            if (!self::validarArrays($request['diplomados'], false)) {
                AlertasController::error('Data Incompleta', 'Los diplomados no fueron recibidos');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
        }
        if (self::validarExistenciaCampo($request, 'deportes')) {
            if (!self::validarArrays($request['deportes'], false)) {
                AlertasController::error('Data Incompleta', 'Los deportes no fueron recibidos');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
        }
        if (self::validarExistenciaCampo($request, 'especialidades')) {
            if (!self::validarArrays($request['especialidades'], false)) {
                AlertasController::error('Data Incompleta', 'Las especialidades no fueron recibidas');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
            // Procesar especialidades
            $request['especialidades'] = self::procesarEspecialidades($request['especialidades']);
        }
        if (self::validarExistenciaCampo($files, 'nombre_foto')) {
            if (!self::validarArrays($files['nombre_foto'], false)) {
                AlertasController::error('Data Incompleta', 'La foto del medico no fue recibida');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
            $validacionFoto = self::validarFoto($files['nombre_foto'] ?? []);
            if (!$validacionFoto['valido']) {
                AlertasController::error('Error en la foto', implode($validacionFoto['errores']));
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
            if ($request['accion_foto'] == 'cambiar') {
                $this->imagenes->eliminarImagen($request['foto_actual'], 'medicos');
                $nombreDeLaFoto = $request['nombres'] . '_' . $request['apellidos'] . '_' . $request['cedula'];
                $request['nombre_foto'] = $this->imagenes->guardarImagen($files['nombre_foto'], 'medicos', $nombreDeLaFoto)['archivo'];
            } else if ($request['accion_foto'] == 'eliminar') {
                $this->imagenes->eliminarImagen('medicos', $request['foto_actual']);
                $request['nombre_foto'] = null;
            } else if ($request['accion_foto'] == 'conservar') {
                $request['nombre_foto'] = $request['foto_actual'];
            } else {
                $request['nombre_foto'] = null;
            }
        } else {
            $request['nombre_foto'] = $request['foto_actual'];
        }
        $error_documentos = 0;
        foreach ($files['nuevos_documentos']['error'] as $valor) {
            if ($valor != 0) {
                $error_documentos = $valor;
                break;
            }
        }
        if (self::validarExistenciaCampo($files, 'nuevos_documentos') && $error_documentos === 0) {
            if (!self::validarArrays($files['nuevos_documentos'], false)) {
                AlertasController::error('Data Incompleta', 'Los documentos nuevos no fueron recibidos');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
            $validacionDocsMultiples = self::validarDocumentosMultiples(
                $files['nuevos_documentos'] ?? [],
                [
                    'campo_nombre' => 'nuevos_documentos',
                    'requerido' => false,
                    'max_archivos' => 20,
                    'tamano_maximo' => 39 * 1024 * 1024 // 5MB
                ]
            );
            if (!$validacionDocsMultiples['valido']) {
                AlertasController::error('Error en documentos múltiples', implode('<br>', $validacionDocsMultiples['errores']));
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
            // Procesar documentos multples
            $nombreSubDirectorio = $request['nombres'] . '_' . $request['apellidos'] . '_' . $request['cedula'];
            $resultadoSubidaDocs = $this->documentos->guardarMultiplesDocumentos($files['nuevos_documentos'], 'documentos_medicos', $nombreSubDirectorio);
            $request['nombresDocumentos'] = [];
            foreach ($resultadoSubidaDocs['resultados'] as $i => $valor) {
                $request['nombresDocumentos'][] = ['nombre_en_directorio' => $valor['archivo'], 'nombre_original' => $valor['nombre_original']];
            }
        }
        if (self::validarExistenciaCampo($request, 'documentos_existentes')) {
            if (!self::validarArrays($request['documentos_existentes'], false)) {
                AlertasController::error('Data Incompleta', 'Los documentos existentes no fueron recibidos');
                header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
                die();
            }
            $subdirectorio = $request['nombres'] . '_' . $request['apellidos'] . '_' . $request['cedula'];
            foreach ($request['documentos_existentes'] as $i => $valor) {
                if (!array_key_exists('conservar', $valor)) {
                    $nombre_en_directorio = $this->medicos_documentos->buscar_nombre_en_directorio($valor['id']);
                    $this->documentos->eliminarDocumento($nombre_en_directorio[0]['nombre_documento_directorio'], 'documentos_medicos', $subdirectorio);
                    $documento_anterior = $this->medicos_documentos->show_documento($valor['id'])[0];
                    $this->medicos_documentos->delete_documento_individual($valor['id']);
                    $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' eliminó el documento ' . $valor['nombre'] . ' del médico ' . str_replace('_', ' ', $request['nombres'] . ' ' . $request['apellidos']) . '.', 'entidad_afectada' => 'medicos_documentos', 'valores_anteriores' => json_encode($documento_anterior), 'valores_nuevos' => json_encode([])]);
                }
            }
        }
        $nombreMedico = str_replace('_', ' ', $request['nombres'] . $request['apellidos']);
        $data_antigua_medicos = $this->medicos->show_medico($request['id_medico'])[0];
        $resultMedicos = $this->medicos->update($request);
        $data_nueva_medicos = $this->medicos->show_medico($request['id_medico'])[0];
        $data_antigua_medicos_detalles = $this->medicos_detalles->show($request['id_medico'])[0];
        $resultMedicosDetalles = $this->medicos_detalles->update($request);
        $data_nueva_medicos_detalles = $this->medicos_detalles->show($request['id_medico'])[0];
        if ($resultMedicos['error'] == 0 && $resultMedicosDetalles['error'] == 0) {
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' actualizó los datos basicos del médico ' . $nombreMedico . '.', 'entidad_afectada' => 'medicos', 'valores_anteriores' => json_encode($data_antigua_medicos), 'valores_nuevos' => json_encode($data_nueva_medicos)]);
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' actualizó los datos detallados del médico ' . $nombreMedico . '.', 'entidad_afectada' => 'medicos_detalles', 'valores_anteriores' => json_encode($data_antigua_medicos_detalles), 'valores_nuevos' => json_encode($data_nueva_medicos_detalles)]);
            AlertasController::success('Actualización Exitosa.');
        }
        if ($resultMedicos['error'] == 1) {
            AlertasController::error('Dato duplicado', 'La cédula ingresada ya se encuentra registrada en el sistema, verifique y vuelvalo a intentar.');
        }
        if ($resultMedicos['error'] == 2) {
            AlertasController::error('Dato duplicado', 'El correo electrónico ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
        }
        if ($resultMedicos['error'] == 3) {
            AlertasController::error('Dato duplicado', 'El numero de colegio de medicos del Estado Aragua ingresado ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
        }
        if ($resultMedicos['error'] == 4) {
            AlertasController::error('Dato duplicado', 'La matricula del ministerio ingresada ya se encuentra registrado en el sistema, verifique y vuelvalo a intentar.');
        }
        if (self::validarExistenciaCampo($request, 'cursos')) {
            $data_antigua_cursos = $this->medicos_cursos->show($request['id_medico']);
            $this->medicos_cursos->update($request['id_medico'], $request['cursos']);
            $data_nueva_cursos = $this->medicos_cursos->show($request['id_medico']);
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' actualizó los cursos del médico ' . $nombreMedico . '.', 'entidad_afectada' => 'medicos_cursos', 'valores_anteriores' => json_encode($data_antigua_cursos[0]), 'valores_nuevos' => json_encode($data_nueva_cursos[0])]);
        }
        if (self::validarExistenciaCampo($request, 'diplomados')) {
            $data_antigua_diplomados = $this->medicos_diplomados->show($request['id_medico']);
            $this->medicos_diplomados->update($request['id_medico'], $request['diplomados']);
            $data_nueva_diplomados = $this->medicos_diplomados->show($request['id_medico']);
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' actualizó los diplomados del médico ' . $nombreMedico . '.', 'entidad_afectada' => 'medicos_diplomados', 'valores_anteriores' => json_encode($data_antigua_diplomados[0]), 'valores_nuevos' => json_encode($data_nueva_diplomados[0])]);
        }
        if (self::validarExistenciaCampo($request, 'deportes')) {
            $data_antigua_deportes = $this->medicos_deportes->show($request['id_medico']);
            $this->medicos_deportes->update($request['id_medico'], $request['deportes']);
            $data_nueva_deportes = $this->medicos_deportes->show($request['id_medico']);
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' actualizó los deportes del médico ' . $nombreMedico . '.', 'entidad_afectada' => 'medicos_deportes', 'valores_anteriores' => json_encode($data_antigua_deportes[0]), 'valores_nuevos' => json_encode($data_nueva_deportes[0])]);
        }
        if (self::validarExistenciaCampo($request, 'especialidades')) {
            $data_antigua_especialidades = $this->medicos_especialidades->show($request['id_medico']);
            $data_antigua_subespecialidades = $this->medicos_subespecialidades->show($request['id_medico']);
            $this->medicos_especialidades->delete($request['id_medico']);
            $this->medicos_subespecialidades->delete($request['id_medico']);
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' eliminó las especialidades del médico ' . $nombreMedico . '.', 'entidad_afectada' => 'medicos_especialidades', 'valores_anteriores' => json_encode($data_antigua_especialidades), 'valores_nuevos' => json_encode([])]);
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' eliminó las subespecialidades del médico ' . $nombreMedico . '.', 'entidad_afectada' => 'medicos_subespecialidades', 'valores_anteriores' => json_encode($data_antigua_subespecialidades), 'valores_nuevos' => json_encode([])]);
            // $datos = ['$request' => $request, '$files' => $files];
            // FuncionesVarias::imprimirDatosRecibidosEstructura($datos);
            foreach ($request['especialidades'] as $i => $valor) {
                $valor['id_medico'] = $request['id_medico'];
                // FuncionesVarias::imprimirDatosRecibidosEstructura($valor);
                if (str_contains($valor['id_especialidad'], 'esp_')) {
                    $id = $this->medicos_especialidades->update($request['id_medico'], $valor)['result'];
                    $data_nueva_especialidades = $this->medicos_especialidades->show_especialidad($id)[0];
                    $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' le registro al médico ' . $nombreMedico . ' la especialidad ' . $data_nueva_especialidades['nombre'], 'entidad_afectada' => 'medicos_especialidades', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva_especialidades)]);
                    // FuncionesVarias::imprimirDatosRecibidosEstructura($data_nueva_especialidades);
                } else {
                    $id = $this->medicos_subespecialidades->update($request['id_medico'], $valor)['result'];
                    $data_nueva_subespecialidades = $this->medicos_subespecialidades->show_subespecialidad($id)[0];
                    // FuncionesVarias::imprimirDatosRecibidosEstructura($data_nueva_subespecialidades);
                    $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' le registro al médico ' . $nombreMedico . ' la subespecialidad ' . $data_nueva_subespecialidades['nombre'], 'entidad_afectada' => 'medicos_subespecialidades', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva_subespecialidades)]);
                }
            }
        }
        $error_documentos = 0;
        foreach ($files['nuevos_documentos']['error'] as $valor) {
            if ($valor != 0) {
                $error_documentos = $valor;
                break;
            }
        }
        if (self::validarExistenciaCampo($files, 'nuevos_documentos') && $error_documentos === 0) {
            foreach ($request['nombresDocumentos'] as $i => $valor) {
                $valor['id_medico'] = $request['id_medico'];
                $id = $this->medicos_documentos->store($valor)['result'];
                $data_nueva_documentos = $this->medicos_documentos->show_documento($id)[0];
                $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' registro el documento del médico ' . $nombreMedico . ', cuyo documento es: ' . $data_nueva_documentos['nombre_documento'] . '.', 'entidad_afectada' => 'medicos_documentos', 'valores_anteriores' => json_encode([]), 'valores_nuevos' => json_encode($data_nueva_documentos)]);
            }
        }
        $this->cambios_estados->update($request['id_medico'], $request['estado'], $nombreMedico);
        // $datos = ['$request' => $request, '$files' => $files];
        // FuncionesVarias::imprimirDatosRecibidosEstructura($datos);
        header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
        die();
    }

    public function getdatashow(int $id_medico)
    {
        $grados = $this->grados->getAllGrados();
        $especialidades_medicos = $this->medicos_especialidades->show($id_medico);
        $subespecialidades_medicos = $this->medicos_subespecialidades->show($id_medico);
        $medico = $this->medicos->show($id_medico)[0];
        $medico['nombres'] = str_replace('_', ' ', $medico['nombres']);
        $medico['apellidos'] = str_replace('_', ' ', $medico['apellidos']);
        $documentos_medico = $this->medicos_documentos->show($id_medico);
        $DIRECTORIO_BASE = $_ENV['APP_URL'] . $_ENV['BASE_PATH'] . $_ENV['APP_PUBLIC'] . '/assets/documents/documentos_medicos/' . $medico['directorio'] . '/';
        foreach ($documentos_medico as $i => $valor) {
            $documentos_medico[$i]['ruta_archivo'] = $DIRECTORIO_BASE . $valor['ruta_archivo'];
        }
        $cursos_medico = $this->medicos_cursos->show($id_medico);
        $diplomados_medico = $this->medicos_diplomados->show($id_medico);
        $deportes_medico = $this->medicos_deportes->show($id_medico);
        $municipios = $this->municipios->getMunicipios();
        $parroquias = $this->municipios->getParroquiasSinJSON($medico['id_municipio']);
        $usuario_creador = $this->usuarios->show($_SESSION['id_usuario'])[0];
        $datos = [
            'medico' => $medico,
            'especialidades_medicos' => $especialidades_medicos,
            'subespecialidades_medicos' => $subespecialidades_medicos,
            'documentos_medico' => $documentos_medico,
            'cursos_medico' => $cursos_medico,
            'diplomados_medico' => $diplomados_medico,
            'deportes_medico' => $deportes_medico,
            'grados' => $grados,
            'municipios' => $municipios,
            'parroquias' => $parroquias,
            'usuario_creador' => $usuario_creador
        ];
        return $datos;
    }

    public function search(string $cadena)
    {
        $data = $this->medicos->search($cadena);
        foreach ($data as $i => &$valor) {
            $valor['nombres'] = str_replace('_', ' ', $valor['nombres']);
            $valor['apellidos'] = str_replace('_', ' ', $valor['apellidos']);
            $valor['nombres_apellidos'] = $valor['nombres'] . ' ' . $valor['apellidos'];
        }
        header('Content-Type: application/json');
        $dataJSON = json_encode($data);
        echo json_encode($data);
    }

    public function show(int $id_medico)
    {
        // Verificar permiso de ver
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_MEDICOS, PermisosHelper::VER)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_MEDICOS, PermisosHelper::VER);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }

        $grados = $this->grados->getAllGrados();
        $especialidades_medicos = $this->medicos_especialidades->show($id_medico);
        $subespecialidades_medicos = $this->medicos_subespecialidades->show($id_medico);
        $medico = $this->medicos->show($id_medico)[0];
        $medico['nombres'] = str_replace('_', ' ', $medico['nombres']);
        $medico['apellidos'] = str_replace('_', ' ', $medico['apellidos']);
        $documentos_medico = $this->medicos_documentos->show($id_medico);
        $DIRECTORIO_BASE = $_ENV['APP_URL'] . $_ENV['BASE_PATH'] . $_ENV['APP_PUBLIC'] . '/assets/documents/documentos_medicos/' . $medico['directorio'] . '/';
        foreach ($documentos_medico as $i => $valor) {
            $documentos_medico[$i]['ruta_archivo'] = $DIRECTORIO_BASE . $valor['ruta_archivo'];
        }
        $cursos_medico = $this->medicos_cursos->show($id_medico);
        $diplomados_medico = $this->medicos_diplomados->show($id_medico);
        $deportes_medico = $this->medicos_deportes->show($id_medico);
        $municipios = $this->municipios->getMunicipios();
        $parroquias = $this->municipios->getParroquiasSinJSON($medico['id_municipio']);
        $usuario_creador = $this->usuarios->show($_SESSION['id_usuario'])[0];
        $datos = ['$medico' => $medico, '$especialidades_medicos' => $especialidades_medicos, '$subespecialidades_medicos' => $subespecialidades_medicos, '$documentos_medico' => $documentos_medico, '$cursos_medico' => $cursos_medico, '$diplomados_medico' => $diplomados_medico, '$deportes_medico' => $deportes_medico, 'usuario_creador' => $usuario_creador, 'grados' => $grados, 'municipios' => $municipios, 'parroquias' => $parroquias];
        // self::imprimirDatosRecibidos($datos, true);
        require_once "public/views/medicos/show.php";
    }

    public function changeStatus(string $cadena)
    {
        $id_medico = intval(explode('__', $cadena)[0]);
        $estado = intval(explode('__', $cadena)[1]);
        $cedulaMedico = $this->medicos->show($id_medico)[0]['cedula'];
        $especialidades_medicos = $this->medicos_especialidades->show($id_medico);
        $subespecialidades_medicos = $this->medicos_subespecialidades->show($id_medico);
        $medico = $this->medicos->show($id_medico)[0];
        $medico['nombres'] = str_replace('_', ' ', $medico['nombres']);
        $medico['apellidos'] = str_replace('_', ' ', $medico['apellidos']);
        $documentos_medico = $this->medicos_documentos->show($id_medico);
        $DIRECTORIO_BASE = $_ENV['APP_URL'] . $_ENV['BASE_PATH'] . $_ENV['APP_PUBLIC'] . '/assets/documents/documentos_medicos/' . $medico['directorio'] . '/';
        foreach ($documentos_medico as $i => $valor) {
            $documentos_medico[$i]['ruta_archivo'] = $DIRECTORIO_BASE . $valor['ruta_archivo'];
        }
        $cursos_medico = $this->medicos_cursos->show($id_medico);
        $diplomados_medico = $this->medicos_diplomados->show($id_medico);
        $deportes_medico = $this->medicos_deportes->show($id_medico);
        $usuario_creador = $this->usuarios->show($_SESSION['id_usuario'])[0];
        $datos = ['medicos' => $medico, 'especialidades_medicos' => $especialidades_medicos, 'subespecialidades_medicos' => $subespecialidades_medicos, 'documentos_medico' => $documentos_medico, 'cursos_medico' => $cursos_medico, 'diplomados_medico' => $diplomados_medico, 'deportes_medico' => $deportes_medico, 'usuario_creador' => $usuario_creador];
        $result = $this->medicos_detalles->changeStatus($id_medico, $estado);
        if ($result['error'] == 0) {
            $this->audi->store(['ID' => $_SESSION["id_usuario"], 'accion' => 'El usuario ' . $_SESSION["nombres_apellidos"] . ' elimino al médico perteneciente de la cedula de indentidad ' . $cedulaMedico . ', cuyo nombre es ' . str_replace('_', ' ', $medico['nombres'] . ' ' . $medico['apellidos']) . '.', 'entidad_afectada' => 'medico, especialidades_medicos, subespecialidades_medicos, documentos_medico, cursos_medico, diplomados_medico, deportes_medico, usuario_creador', 'valores_anteriores' => json_encode($datos), 'valores_nuevos' => json_encode([])]);
            AlertasController::success('Medico eliminado exitosamente.');
        } else {
            AlertasController::error('Error al eliminar el medico.', 'Por favor intente nuevamente.');
        }
        header('Location:' . $_ENV['BASE_PATH'] . '/medicos');
        die();
    }

    public function delete(int $id_medico)
    {
        // Verificar permiso de eliminar
        if (!PermisosHelper::tienePermiso(PermisosHelper::MODULO_MEDICOS, PermisosHelper::ELIMINAR)) {
            PermisosHelper::registrarIntentoNoAutorizado(PermisosHelper::MODULO_MEDICOS, PermisosHelper::ELIMINAR);
            PermisosHelper::mostrarErrorAcceso();
            return;
        }

        // Aquí continúa la lógica de eliminación si existe
    }

    public static function imprimirDatosRecibidos(array $datos, bool $imprimirIndice = false): void
    {
        foreach ($datos as $indice => $valor) {
            if ($imprimirIndice) {
                echo "----- " . $indice . " -----<br>";
            }
            echo "<pre>";
            var_dump($valor);
            echo "</pre>";
            echo "<br>";
            echo "<br>";
            echo "<br>";
        }
        // die();
    }

    private static function validarExistenciaCampos(array $arrayData): bool
    {
        foreach (self::camposEsperados as $i => $valor) {
            if (!array_key_exists($valor, $arrayData)) {
                return false;
            }
            if ($valor === 'estado') {
                if (!isset($arrayData[$valor])) {
                    return false;
                }
            } elseif (empty($arrayData[$valor])) {
                return false;
            }
        }
        return true;
    }

    private static function validarNullosPermitidos(array $arrayData): array
    {
        $CamposNulosPermitidos = [
            'rif',
            'correo',
            'impre',
            'numero_mic',
            'numero_mcm',
            'numero_expediente'
        ];
        foreach ($CamposNulosPermitidos as $i => $valor) {
            if (!array_key_exists($valor, $arrayData)) {
                $arrayData[$valor] = null;
                continue;
            }
            continue;
        }
        return $arrayData;
    }

    private static function validarExistenciaCampo(array $arrayData, string $clave_a_buscar): bool
    {
        if (!array_key_exists($clave_a_buscar, $arrayData)) {
            // echo "El campo {$clave_a_buscar} no existe en el array de datos.";
            return false;
        }
        if ($clave_a_buscar === 'estado') {
            if (!isset($arrayData[$clave_a_buscar])) {
                // echo "El campo {$clave_a_buscar} no está definido en el array de datos.";
                return false;
            }
        } elseif (empty($arrayData[$clave_a_buscar])) {
            // echo "El campo {$clave_a_buscar} está vacío en el array de datos.";
            return false;
        }
        // echo "El campo {$clave_a_buscar} existe y tiene un valor válido en el array de datos.";
        return true;
    }

    private static function validarArrays($arrayData, bool $permitirVacio = false): bool
    {
        if (!is_array($arrayData)) {
            return false;
        }
        if (!$permitirVacio && empty($arrayData)) {
            return false;
        }
        return true;
    }

    public static function separarNombreCompleto(string $nombreCompleto): array
    {
        $nombreCompleto = trim($nombreCompleto);

        // Normalizar espacios múltiples
        $nombreCompleto = preg_replace('/\s+/', ' ', $nombreCompleto);

        if (empty($nombreCompleto)) {
            return ['nombres' => '', 'apellidos' => ''];
        }

        // Prefijos o conectores comunes que forman una sola unidad con la siguiente palabra
        $prefijos = ['de', 'del', 'la', 'las', 'los', 'san', 'santa', 'von', 'van', 'di', 'da'];

        $palabras = explode(' ', $nombreCompleto);
        $partes = [];

        // Agrupar prefijos con su sustantivo correspondiente (ej. "de la Cruz" -> una sola palabra)
        for ($i = 0; $i < count($palabras); $i++) {
            $palabraActual = $palabras[$i];
            $palabraLower = mb_strtolower($palabraActual, 'UTF-8');

            if (in_array($palabraLower, $prefijos) && isset($palabras[$i + 1])) {
                // Unir con el siguiente token
                $palabras[$i + 1] = $palabraActual . ' ' . $palabras[$i + 1];
            } else {
                $partes[] = $palabraActual;
            }
        }

        $cantPartes = count($partes);
        $nombres = [];
        $apellidos = [];

        switch ($cantPartes) {
            case 1:
                // Caso: Solo 1 palabra (ej: "Pedro")
                $nombres[] = $partes[0];
                break;

            case 2:
                // Caso: 1 nombre + 1 apellido (ej: "Juan Pérez")
                $nombres[] = $partes[0];
                $apellidos[] = $partes[1];
                break;

            case 3:
                // Caso: 2 nombres + 1 apellido (ej: "Juan Carlos Pérez")
                // Regla: Se asume habitualmente 2 nombres y 1 apellido
                $nombres[] = $partes[0];
                $nombres[] = $partes[1];
                $apellidos[] = $partes[2];
                break;

            case 4:
                // Caso estándar: 2 nombres + 2 apellidos (ej: "Juan Carlos Pérez Gómez")
                $nombres[] = $partes[0];
                $nombres[] = $partes[1];
                $apellidos[] = $partes[2];
                $apellidos[] = $partes[3];
                break;

            default:
                // Caso: 5 o más palabras (ej: "Juan Carlos Manuel Pérez Gómez")
                // Regla: Los últimos 2 tokens se toman como apellidos, el resto como nombres
                $apellidos = array_slice($partes, -2);
                $nombres = array_slice($partes, 0, $cantPartes - 2);
                break;
        }

        return [
            'nombres' => implode(' ', $nombres),
            'apellidos' => implode(' ', $apellidos)
        ];
    }

    private static function validarDocumentosMultiples(array $archivos, array $configuracion = []): array
    {
        $configuracionPredeterminada = [
            'tipos_permitidos' => [
                'application/pdf' => 'pdf',
                'application/msword' => 'doc',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            ],
            'tamano_maximo' => 5 * 1024 * 1024, // 5MB
            'max_archivos' => 10,
            'requerido' => false,
            'campo_nombre' => 'documentos'
        ];

        $config = array_merge($configuracionPredeterminada, $configuracion);
        $errores = [];
        $archivosValidos = [];

        // Si no hay archivos y no son requeridos, retornar éxito
        if (empty($archivos) && !$config['requerido']) {
            return ['valido' => true, 'errores' => [], 'archivos' => []];
        }

        // Validar estructura básica
        if (!isset($archivos['error']) || !is_array($archivos['error'])) {
            return [
                'valido' => false,
                'errores' => ["Estructura de {$config['campo_nombre']} inválida"],
                'archivos' => []
            ];
        }

        $contador = 0;

        foreach ($archivos['error'] as $indice => $errorCode) {
            $contador++;

            // Validar límite de archivos
            if ($contador > $config['max_archivos']) {
                $errores[] = "Se excedió el límite máximo de {$config['max_archivos']} archivos en {$config['campo_nombre']}";
                break;
            }

            // Si no hay archivo, continuar (son opcionales)
            if ($errorCode === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            // Validar código de error
            if ($errorCode !== UPLOAD_ERR_OK) {
                $errores[] = self::obtenerMensajeErrorUpload($errorCode, $indice, $config['campo_nombre']);
                continue;
            }

            // Validar campos requeridos
            $camposRequeridos = ['name', 'type', 'tmp_name', 'size'];
            foreach ($camposRequeridos as $campo) {
                if (!isset($archivos[$campo][$indice])) {
                    $errores[] = "{$config['campo_nombre']}[{$indice}]: Falta el campo '{$campo}'";
                    continue 2;
                }
            }

            $nombre = $archivos['name'][$indice];
            $tipo = $archivos['type'][$indice];
            $tmpName = $archivos['tmp_name'][$indice];
            $tamano = $archivos['size'][$indice];

            // Validar archivo individual
            $validacionArchivo = self::validarArchivoIndividual(
                $nombre,
                $tipo,
                $tmpName,
                $tamano,
                $config['tipos_permitidos'],
                $config['tamano_maximo']
            );

            if (!$validacionArchivo['valido']) {
                $errores[] = "{$config['campo_nombre']} '{$nombre}': " . $validacionArchivo['error'];
                continue;
            }

            $archivosValidos[] = [
                'name' => $nombre,
                'type' => $tipo,
                'tmp_name' => $tmpName,
                'size' => $tamano,
                'error' => $errorCode
            ];
        }

        // Validar si son requeridos y no hay archivos
        if ($config['requerido'] && empty($archivosValidos)) {
            $errores[] = "Se requiere al menos un archivo en {$config['campo_nombre']}";
        }

        return [
            'valido' => empty($errores),
            'errores' => $errores,
            'archivos' => $archivosValidos
        ];
    }

    private static function validarArchivoIndividual(
        string $nombre,
        string $tipo,
        string $tmpName,
        int $tamano,
        array $tiposPermitidos = null,
        int $tamanoMaximo = null
    ): array {

        // Tipos permitidos por defecto
        $tiposPermitidos = $tiposPermitidos ?? [
            'application/pdf' => 'pdf',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png' => 'png'
        ];

        $tamanoMaximo = $tamanoMaximo ?? (5 * 1024 * 1024); // 5MB por defecto

        // Obtener extensión del archivo
        $extension = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));

        // Validar tamaño
        if ($tamano > $tamanoMaximo) {
            $tamanoMB = number_format($tamanoMaximo / (1024 * 1024), 2);
            return [
                'valido' => false,
                'error' => "El archivo excede el tamaño máximo de {$tamanoMB}MB"
            ];
        }

        // Validar tipo MIME
        if (!array_key_exists($tipo, $tiposPermitidos)) {
            // También validar por extensión como respaldo
            $extensionValida = false;
            foreach ($tiposPermitidos as $extensions) {
                if (is_array($extensions)) {
                    if (in_array($extension, $extensions)) {
                        $extensionValida = true;
                        break;
                    }
                } elseif ($extensions === $extension) {
                    $extensionValida = true;
                    break;
                }
            }

            if (!$extensionValida) {
                $extensionesPermitidas = [];
                foreach ($tiposPermitidos as $ext) {
                    if (is_array($ext)) {
                        $extensionesPermitidas = array_merge($extensionesPermitidas, $ext);
                    } else {
                        $extensionesPermitidas[] = $ext;
                    }
                }
                $extensionesStr = '.' . implode(', .', array_unique($extensionesPermitidas));

                return [
                    'valido' => false,
                    'error' => "Tipo de archivo no permitido. Extensiones válidas: {$extensionesStr}"
                ];
            }
        }

        // Validar que la extensión coincida con el tipo MIME
        $extensionEsperada = $tiposPermitidos[$tipo] ?? null;
        if ($extensionEsperada) {
            if (is_array($extensionEsperada)) {
                if (!in_array($extension, $extensionEsperada)) {
                    return [
                        'valido' => false,
                        'error' => "La extensión del archivo no coincide con su tipo MIME"
                    ];
                }
            } elseif ($extension !== $extensionEsperada) {
                return [
                    'valido' => false,
                    'error' => "La extensión del archivo no coincide con su tipo MIME"
                ];
            }
        }

        // Validar nombre
        if (!self::validarNombreArchivo($nombre)) {
            return [
                'valido' => false,
                'error' => 'Nombre de archivo no válido'
            ];
        }

        // Validar que sea archivo subido
        if (!is_uploaded_file($tmpName)) {
            return [
                'valido' => false,
                'error' => 'No es un archivo subido válido'
            ];
        }

        return ['valido' => true, 'error' => ''];
    }

    private static function validarNombreArchivo(string $nombre): bool
    {
        // Validar longitud
        if (strlen($nombre) > 255) {
            return false;
        }

        // Validar que tenga extensión
        $extension = pathinfo($nombre, PATHINFO_EXTENSION);
        if (empty($extension)) {
            return false;
        }

        // Validar caracteres permitidos
        if (preg_match('/[\/\\\?\*:"<>|]/', $nombre)) {
            return false;
        }

        // Validar que no sea un archivo peligroso
        $extensionesPeligrosas = [
            'php',
            'phtml',
            'php3',
            'php4',
            'php5',
            'php7',
            'phps',
            'exe',
            'bat',
            'cmd',
            'sh',
            'js',
            'vbs',
            'wsf',
            'scr',
            'jar',
            'war',
            'ear',
            'rar',
            'zip' // También podrías bloquear comprimidos si quieres
        ];

        if (in_array(strtolower($extension), $extensionesPeligrosas, true)) {
            return false;
        }

        return true;
    }

    private static function validarFoto(array $foto): array
    {
        $errores = [];

        // Si no hay foto, está bien (es opcional)
        if (!isset($foto['error']) || $foto['error'] === UPLOAD_ERR_NO_FILE) {
            return ['valido' => true, 'errores' => [], 'archivo' => null];
        }

        // Validar error de subida
        if ($foto['error'] !== UPLOAD_ERR_OK) {
            $errores[] = self::obtenerMensajeErrorUpload($foto['error'], null, 'foto');
            return ['valido' => false, 'errores' => $errores, 'archivo' => null];
        }

        // Validar campos requeridos
        $camposRequeridos = ['name', 'type', 'tmp_name', 'size'];
        foreach ($camposRequeridos as $campo) {
            if (!isset($foto[$campo])) {
                $errores[] = "foto: Falta el campo '{$campo}'";
                return ['valido' => false, 'errores' => $errores, 'archivo' => null];
            }
        }

        // Tipos permitidos para foto (solo imágenes)
        $tiposFotoPermitidos = [
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png' => 'png'
            // Nota: según tu lista, GIF no está permitido para documentos generales
            // Si quieres permitir GIF para fotos, agrégalo aquí
        ];

        // Validar archivo individual (solo imágenes, máximo 2MB)
        $validacionArchivo = self::validarArchivoIndividual(
            $foto['name'],
            $foto['type'],
            $foto['tmp_name'],
            $foto['size'],
            $tiposFotoPermitidos,
            2 * 1024 * 1024 // 2MB máximo para fotos
        );

        if (!$validacionArchivo['valido']) {
            $errores[] = "foto: " . $validacionArchivo['error'];
            return ['valido' => false, 'errores' => $errores, 'archivo' => null];
        }

        return [
            'valido' => true,
            'errores' => [],
            'archivo' => $foto
        ];
    }

    private static function obtenerMensajeErrorUpload(int $errorCode, $indice = null, $campo = 'archivo'): string
    {
        $prefijo = $campo . ($indice !== null ? "[{$indice}]" : "") . ": ";

        switch ($errorCode) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return $prefijo . "El archivo excede el tamaño máximo permitido (5MB)";
            case UPLOAD_ERR_PARTIAL:
                return $prefijo . "El archivo fue subido parcialmente";
            case UPLOAD_ERR_NO_TMP_DIR:
                return $prefijo . "No hay carpeta temporal configurada";
            case UPLOAD_ERR_CANT_WRITE:
                return $prefijo . "No se pudo escribir el archivo en disco";
            case UPLOAD_ERR_EXTENSION:
                return $prefijo . "Extensión de archivo no permitida";
            default:
                return $prefijo . "Error desconocido al subir el archivo (código: {$errorCode})";
        }
    }

    private function procesarEspecialidades($especialidades): array
    {
        $especialiades_subespecialdiades = [];

        foreach ($especialidades as $especialidad) {
            // Extraer información
            $tipoReal = $especialidad['tipo_real'] ?? $especialidad['tipo'] ?? '';
            $idOriginal = $especialidad['id_original'] ?? $especialidad['id_especialidad'] ?? '';
            if ($tipoReal && $idOriginal) {
                if ($tipoReal === 'esp' || $tipoReal === 'especialidad') {
                    // Es una especialidad
                    $especialiades_subespecialdiades[] = [
                        'tipo' => 'especialidad',
                        'id_especialidad' => $idOriginal,
                        'id_subespecialidad' => null,
                        'universidad_obtenido' => $especialidad['universidad_obtenido'],
                        'fecha_obtencion' => $especialidad['fecha_obtencion']
                    ];
                } elseif ($tipoReal === 'sub' || $tipoReal === 'subespecialidad') {
                    // Es una subespecialidad
                    $especialiades_subespecialdiades[] = [
                        'tipo' => 'subespecialidad',
                        'id_especialidad' => null,
                        'id_subespecialidad' => $idOriginal,
                        'universidad_obtenido' => $especialidad['universidad_obtenido'],
                        'fecha_obtencion' => $especialidad['fecha_obtencion']
                    ];
                }
            }
        }

        return $especialiades_subespecialdiades;
    }

    public static function codificarDocumentoBase64($file)
    {
        $contenidoFILE = file_get_contents($file['tmp_name']);
        $FILE_base_64 = base64_encode($contenidoFILE);
        return $FILE_base_64;
    }
}
