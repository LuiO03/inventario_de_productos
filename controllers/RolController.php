<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Mpdf\Mpdf;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

require_once 'models/PermisoModel.php';

class RolController extends Controller
{
    protected $model;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->loadModel('Rol');
    }

    // ==================== EXPORTAR PDF ====================
    public function exportarPdf()
    {
        $this->requirePermiso('rol', 'exportar', 'rol');
        $modo = 'todos'; // valor por defecto
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ids'])) {
            $idsArray = array_filter(array_map('intval', explode(',', $_POST['ids'])));
            $roles = !empty($idsArray) ? $this->model->getByIds($idsArray) : [];
            if (empty($roles)) {
                $this->redirigirConMensaje('rol', 'warning', 'Nada seleccionado', 'No se seleccionaron roles.');
                return;
            }
            $modo = 'seleccionados'; // si mandaron IDs
        } else {
            $roles = $this->model->getAll();
        }

        ob_start();
        include './views/admin/templates/pdfs/rol-pdf.php';
        $html = ob_get_clean();

        $mpdf = new Mpdf([
            'default_font' => 'dejavusans',
            'tempDir' => __DIR__ . '/../tmp'
        ]);

        $fechaHora = date('Y-m-d_H-i-s');
        $nombreArchivo = (!empty($idsArray))
            ? "roles_seleccionados_$fechaHora.pdf"
            : "roles_$fechaHora.pdf";

        $mpdf->WriteHTML($html);
        $mpdf->Output($nombreArchivo, 'I');
        AuditoriaHelper::registrarAuditoria(
            Session::get('usuario_id'),
            EntidadHelper::getIdPorNombre('rol'),
            null,
            'exportar',
            null,
            [
                'formato' => 'PDF',
                'modo'    => $modo,
                'total'   => count($roles)
            ]
        );
    }
    // ==================== EXPORTAR EXCEL ====================
    public function exportarExcel()
    {
        $this->requirePermiso('rol', 'exportar', 'rol');
        $modo = 'todos';
        if (isset($_POST['ids']) && !empty($_POST['ids'])) {
            $idsArray = explode(',', $_POST['ids']);
            $roles = $this->model->getByIds($idsArray);
            $titulo = 'Lista de Roles Seleccionados';
            $nombreArchivoBase = 'roles_seleccionados';
            $modo = 'seleccionados';
        } else {
            $roles = $this->model->getAll();
            $titulo = 'Lista de Roles';
            $nombreArchivoBase = 'roles';
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Roles');

        // ===== TÍTULO =====
        $sheet->mergeCells('A1:E1');
        $sheet->setCellValue('A1', $titulo);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ===== ENCABEZADOS =====
        $encabezados = ['ID', 'Nombre', 'Descripción', 'Estado', 'Creado', 'Actualizado'];
        $col = 'A';
        foreach ($encabezados as $header) {
            $sheet->setCellValue($col . '2', $header);
            $col++;
        }

        $sheet->getStyle('A2:F2')->getFont()->setBold(true);
        $sheet->getStyle('A2:F2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ===== DATOS =====
        $fila = 3;
        foreach ($roles as $rol) {
            $sheet->setCellValue("A{$fila}", $rol->getId());
            $sheet->setCellValue("B{$fila}", $rol->getNombre());
            $sheet->setCellValue("C{$fila}", $rol->getDescripcion() ?? '---');
            $sheet->setCellValue("D{$fila}", $rol->getEstado() ? 'Activo' : 'Inactivo');
            $sheet->setCellValue("E{$fila}", FechaHelper::formatoCorto($rol->getCreatedAt()));
            $sheet->setCellValue("F{$fila}", FechaHelper::formatoCorto($rol->getUpdatedAt()));
            $fila++;
        }

        foreach (range('A', 'F') as $col) $sheet->getColumnDimension($col)->setAutoSize(true);
        $sheet->setSelectedCell('A1');

        $fechaHora = date('Y-m-d_H-i-s');
        $nombreArchivo = "{$nombreArchivoBase}_$fechaHora.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$nombreArchivo\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        AuditoriaHelper::registrarAuditoria(
            Session::get('usuario_id'),
            EntidadHelper::getIdPorNombre('rol'),
            null,
            'exportar',
            null,
            [
                'formato' => 'Excel',
                'modo'    => $modo,
                'total'   => count($roles)
            ]
        );
        exit;
    }

    // ==================== CRUD ====================
    public function index()
    {
        $this->requirePermiso('rol', 'ver', 'main');
        $GLOBALS['pageTitle'] = 'Lista de Roles';
        $roles = $this->model->getAll();
        $this->view->render('rol/index', [
            'mensaje' => $this->view->mensaje,
            'roles' => $roles
        ]);
    }
    public function create()
    {
        $this->requirePermiso('rol', 'crear', 'rol');
        $GLOBALS['pageTitle'] = 'Agregar Rol';
        $this->view->render('rol/create', [
            'mensaje' => $this->view->mensaje,
            'old' => FlashHelper::getOld()
        ]);
    }
    public function store()
    {
        $this->requirePermiso('rol', 'crear', 'rol');
        protegerContraCSRF();
        if (!$this->validarDatosRol($nombre, $descripcion, $estado, $errores)) {
            FlashHelper::setOld($_POST);
            FlashHelper::setValidate($errores);
            header('Location: ' . BASE_URL . 'rol/create');
            exit;
        }

        $rol = new Rol(
            nombre: TextoHelper::formatearNombre($_POST['nombre']),
            descripcion: $_POST['descripcion'] ?? null,
            estado: isset($_POST['estado']) && $_POST['estado'] === '1' ? 1 : 0,
            creadoPor: Session::get('usuario_id') ?? null
        );

        // 👇 Solo una vez
        $rolId = $this->model->create($rol);

        if ($rolId) {
            AuditoriaHelper::registrarAuditoria(
                Session::get('usuario_id'),
                EntidadHelper::getIdPorNombre('rol'),
                $rolId,
                'crear',
                $rol->getNombre()
            );
            $this->redirigirConMensaje('rol', 'success', 'Registro exitoso', 'Rol <strong>"' . htmlspecialchars($nombre) . '"</strong> creado correctamente.');
        } else {
            FlashHelper::setOld($_POST);
            $this->redirigirConMensaje('rol/create', 'danger', 'Error', 'No se pudo registrar el rol <strong>"' . htmlspecialchars($nombre) . '"</strong>.');
        }
    }
    public function edit($id)
    {
        $this->requirePermiso('rol', 'editar', 'rol');
        $rol = $this->model->getById((int)$id);
        if (!$rol) $this->redirigirConMensaje('rol', 'warning', 'No encontrado', 'Rol no encontrado.');

        $GLOBALS['pageTitle'] = 'Editar Rol';
        $this->view->render('rol/edit', [
            'rol' => $rol,
            'mensaje' => $this->view->mensaje
        ]);
    }

    public function update($id)
    {
        $this->requirePermiso('rol', 'editar', 'rol');
        protegerContraCSRF();
        if (!$this->validarDatosRol( $nombre, $descripcion, $estado, $errores)) {
            FlashHelper::setValidate($errores);
            header('Location: ' . BASE_URL . 'rol/edit/' . urlencode($id));
            exit;
        }

        $rol = $this->model->getById((int)$id);
        if (!$rol) $this->redirigirConMensaje('rol', 'danger', 'No encontrado', 'El rol no existe.');

        $rol->setNombre(TextoHelper::formatearNombre($_POST['nombre']));
        $rol->setDescripcion($_POST['descripcion'] ?? null);
        $rol->setEstado(isset($_POST['estado']) && $_POST['estado'] === '1' ? 1 : 0);
        $rol->setModificadoPor(Session::get('usuario_id') ?? null);

        if ($this->model->update($rol)) {
            AuditoriaHelper::registrarAuditoria(
                Session::get('usuario_id'),
                EntidadHelper::getIdPorNombre('rol'),
                $rol->getId(),
                'editar',
                $rol->getNombre()
            );
            $this->redirigirConMensaje('rol', 'success', 'Actualizado', 'Rol <strong>"' . htmlspecialchars($nombre) . '"</strong> actualizado correctamente.');
        } else {
            $this->redirigirConMensaje('rol', 'danger', 'Error', 'No se pudo actualizar el rol <strong>"' . htmlspecialchars($nombre) . '"</strong>.');
        }
    }

    public function delete($id)
    {
        $this->requirePermiso('rol', 'eliminar', 'rol');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_numeric($id)) {
            protegerContraCSRF();

            // Obtener el rol antes de eliminarlo
            $rol = $this->model->getById((int)$id);

            if (!$rol) {
                $this->redirigirConMensaje('rol', 'danger', 'Error', 'El rol no existe.');
                return;
            }

            if ($this->model->delete((int)$id)) {
                // Registrar auditoría
                AuditoriaHelper::registrarAuditoria(
                    Session::get('usuario_id'),
                    EntidadHelper::getIdPorNombre('rol'),
                    $rol->getId(),
                    'eliminar',
                    $rol->getNombre()
                );
                $this->redirigirConMensaje('rol', 'success', 'Eliminado', 'Rol <strong>"' . htmlspecialchars($rol->getNombre()) . '"</strong> eliminado correctamente.');
            } else {
                $this->redirigirConMensaje('rol', 'danger', 'Error', 'No se pudo eliminar el rol <strong>"' . htmlspecialchars($rol->getNombre()) . '"</strong>.');
            }
        } else {
            $this->redirigirConMensaje('rol', 'danger', 'Error', 'Solicitud inválida.');
        }
    }

    public function toggleEstado($id)
    {
    $this->requirePermiso('rol', 'cambiar_estado', 'rol');
        if (
            $_SERVER['REQUEST_METHOD'] === 'POST' &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
        ) {
            $data = json_decode(file_get_contents('php://input'), true);
            $nuevoEstado = isset($data['estado']) ? (int)$data['estado'] : null;
            $usuarioSesion = Session::get('usuario_id') ?? null;

            if ($nuevoEstado !== null && $usuarioSesion) {
                $rol = $this->model->getById((int)$id);
                if ($rol) {

                    $resultado = $this->model->actualizarEstado($id, $nuevoEstado, $usuarioSesion);
                    if ($resultado) {
                        // Obtener usuario para registrar su nombre
                        $rol = $this->model->getById($id);

                        AuditoriaHelper::registrarAuditoria(
                            $usuarioSesion,
                            EntidadHelper::getIdPorNombre('rol'),
                            $id,
                            'cambiar_estado',
                            $rol->getNombre(),
                            ['estado' => $nuevoEstado ? 'Activo' : 'Inactivo'] // Extra: nuevo estado
                        );
                    }

                    echo json_encode(['success' => $this->model->actualizarEstado($id, $nuevoEstado, $usuarioSesion)]);
                    exit;
                }
            }
        }
        echo json_encode(['success' => false]);
        exit;
    }
    public function deleteMultiple()
    {
        $this->requirePermiso('rol', 'eliminar', 'rol');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            protegerContraCSRF();
            $ids = $_POST['ids'] ?? '';
            $idsArray = array_filter(array_map('intval', explode(',', $ids)));

            if (empty($idsArray)) {
                $this->redirigirConMensaje('rol', 'warning', 'Nada seleccionado', 'No se seleccionaron roles.');
                return;
            }

            // Obtener roles antes de eliminarlos (para capturar nombres)
            $roles = $this->model->getByIds($idsArray); // 👈 asegúrate de tener este método en tu modelo
            $nombres = array_map(fn($r) => $r->getNombre(), $roles);

            // Eliminar en BD
            $eliminados = $this->model->deleteMultiple($idsArray);

            if ($eliminados > 0) {
                // Registrar auditoría
                AuditoriaHelper::registrarAuditoria(
                    Session::get('usuario_id'),
                    EntidadHelper::getIdPorNombre('rol'),
                    null,
                    'eliminar',
                    null,
                    [
                        'total'   => $eliminados,
                        'nombres' => $nombres
                    ]
                );

                // Construir mensaje con nombres
                $nombresStr = implode('<br>• ', $nombres);
                $total = count($nombres);
                $this->redirigirConMensaje(
                    'rol',
                    'success',
                    'Eliminación múltiple',
                    "Se <strong>eliminaron</strong> correctamente {$total} roles:<br>• <strong>{$nombresStr}</strong>"
                );
            } else {
                $this->redirigirConMensaje('rol', 'danger', 'Error', 'No se pudieron eliminar los roles seleccionados.');
            }
        } else {
            $this->redirigirConMensaje('rol', 'danger', 'Acceso denegado', 'Solicitud no válida.');
        }
    }
    // ==================== VALIDACIONES ====================
    private function validarDatosRol(&$nombre, &$descripcion, &$estado, &$errores): bool
    {
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $estado = isset($_POST['estado']) && $_POST['estado'] === '1' ? 1 : 0;

        $errores = [];
        if ($e = Validador::campoObligatorio($nombre, 'Nombre')) $errores[] = $e;
        if ($e = Validador::limitarTexto($descripcion, 'Descripción', 0, 255)) $errores[] = $e;
        if ($e = Validador::booleano($estado, 'Estado')) $errores[] = $e;
        return empty($errores);
    }
    private function redirigirConMensaje($ruta, $tipo, $header, $mensaje)
    {
        
        FlashHelper::set('mensaje', [
            'type' => $tipo,
            'header' => $header,
            'message' => $mensaje
        ]);
        header('Location: ' . BASE_URL . $ruta);
        exit;
    }
    public function permisos($id)
    {
        $permisoModel = new PermisoModel();
        $rol = $this->model->getById((int)$id);
        if (!$rol) $this->redirigirConMensaje('rol', 'warning', 'No encontrado', 'Rol no encontrado.');

        $permisos = $permisoModel->getAllWithEntidad();
        $permisosAsignados = $permisoModel->getByRolId($rol->getId());

        // 💡 Definir acciones
        $accionesMap = [
            'ver' => 'Ver',
            'crear' => 'Crear',
            'editar' => 'Editar',
            'eliminar' => 'Eliminar',
            'cambiar_estado' => 'Estado',
            'exportar' => 'Exportar'
        ];

        // Agrupar permisos por entidad
        $permisosPorEntidad = [];
        foreach ($permisos as $p) {
            $permisosPorEntidad[$p['entidad']][] = $p;
        }

        // 🔹 Crear estructura completa para evitar warnings en la vista
        $permisosPorEntidadCompleto = [];
        foreach ($permisosPorEntidad as $entidad => $acciones) {
            foreach ($accionesMap as $accionKey => $accionLabel) {
                $permiso = array_filter($acciones, fn($a) => $a['accion'] === $accionKey);
                $permiso = reset($permiso) ?: null;
                $permisosPorEntidadCompleto[$entidad][$accionKey] = $permiso;
            }
        }

        $GLOBALS['pageTitle'] = 'Permisos del Rol';
        $this->view->render('rol/permisos', [
            'rol' => $rol,
            'permisosPorEntidadCompleto' => $permisosPorEntidadCompleto, // 🔹 Pasamos la versión completa
            'accionesMap' => $accionesMap,
            'permisosAsignados' => $permisosAsignados
        ]);
    }

    public function guardarPermisos($id)
    {
        protegerContraCSRF();
        $permisoModel = new PermisoModel();
        $permisosSeleccionados = $_POST['permisos'] ?? [];
        $permisoModel->actualizarPermisosDeRol((int)$id, $permisosSeleccionados);
        PermisoHelper::cargarPermisos();
        $rol = $this->model->getById((int)$id); // 👈 Obtener rol para usar su nombre
        $nombreRol = $rol ? $rol->getNombre() : 'desconocido';

        $this->redirigirConMensaje(
            'rol',
            'success',
            'Permisos actualizados',
            'Los <strong>permisos</strong> del rol <strong>"' . htmlspecialchars($nombreRol) . '"</strong> se guardaron correctamente.'
        );
    }

    public function show($id)
    {
        $rol = $this->model->getById((int)$id);
        if ($_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
            if ($rol) {
                echo json_encode([
                    'id' => '#' . $rol->getId(),
                    'nombre' => $rol->getNombre(),
                    'descripcion' => $rol->getDescripcion(),
                    'estado' => $rol->getEstado(),
                    'usuarios_count' => $rol->getUsuariosCount(),
                    'creado_por' => $rol->nombreCreador ?? 'Desconocido',
                    'modificado_por' => $rol->nombreModificador ?? 'Desconocido',
                    'created_at' => FechaHelper::formatoCorto($rol->getCreatedAt()),
                    'updated_at' => FechaHelper::formatoCorto($rol->getUpdatedAt())]);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'No encontrado']);
            }
        } else {
            $this->view->render('rol/show', ['rol' => $rol]);
        }
    }
}
