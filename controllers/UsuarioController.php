<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Mpdf\Mpdf;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
require_once 'models/RolModel.php';

class UsuarioController extends Controller
{
    protected $model;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->loadModel('Usuario');
    }

    // ==================== EXPORTAR PDF ====================
    public function exportarPdf()
    {
        $this->requirePermiso('usuario', 'exportar', 'usuario');
        $modo = 'todos'; // valor por defecto
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ids'])) {
            $idsArray = array_filter(array_map('intval', explode(',', $_POST['ids'])));
            $usuarios = !empty($idsArray) ? $this->model->getByIds($idsArray) : [];
            if (empty($usuarios)) {
                $this->redirigirConMensaje('usuario', 'warning', 'Nada seleccionado', 'No se seleccionaron usuarios.');
                return;
            }
            $modo = 'seleccionados'; // si mandaron IDs
        } else {
            $usuarios = $this->model->getAll();
        }

        ob_start();
        include './views/admin/templates/pdfs/usuario-pdf.php';
        $html = ob_get_clean();

        $mpdf = new Mpdf([
            'default_font' => 'dejavusans',
            'tempDir' => __DIR__ . '/../tmp'
        ]);

        $fechaHora = date('Y-m-d_H-i-s');
        $nombreArchivo = (!empty($idsArray))
            ? "usuarios_seleccionados_$fechaHora.pdf"
            : "usuarios_$fechaHora.pdf";

        $mpdf->WriteHTML($html);
        $mpdf->Output($nombreArchivo, 'I');
        AuditoriaHelper::registrarAuditoria(
            Session::get('usuario_id'),
            EntidadHelper::getIdPorNombre('usuario'),
            null,
            'exportar',
            null,
            [
                'formato' => 'PDF',
                'modo'    => $modo,
                'total'   => count($usuarios)
            ]
        );
    }
    // ==================== EXPORTAR EXCEL ====================
    public function exportarExcel()
    {
        $this->requirePermiso('usuario', 'exportar', 'usuario');
        $modo = 'todos';
        if (isset($_POST['ids']) && !empty($_POST['ids'])) {
            $idsArray = explode(',', $_POST['ids']);
            $usuarios = $this->model->getByIds($idsArray);
            $titulo = 'Lista de Usuarios Seleccionados';
            $nombreArchivoBase = 'usuarios_seleccionados';
            $modo = 'seleccionados';
        } else {
            $usuarios = $this->model->getAll();
            $titulo = 'Lista de Usuarios';
            $nombreArchivoBase = 'usuarios';
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Usuarios');

        // ===== TÍTULO =====
        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', $titulo);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ===== ENCABEZADOS =====
        $encabezados = ['ID', 'Nombre', 'Apellido', 'Correo', 'Teléfono', 'Rol', 'Estado', 'Creado'];
        $col = 'A';
        foreach ($encabezados as $header) {
            $sheet->setCellValue($col . '2', $header);
            $col++;
        }
        $sheet->getStyle('A2:H2')->getFont()->setBold(true);
        $sheet->getStyle('A2:H2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ===== DATOS =====
        $fila = 3;
        foreach ($usuarios as $u) {
            $sheet->setCellValue("A{$fila}", $u->getId());
            $sheet->setCellValue("B{$fila}", $u->getNombre());
            $sheet->setCellValue("C{$fila}", $u->getApellido());
            $sheet->setCellValue("D{$fila}", $u->getCorreo());
            $sheet->setCellValue("E{$fila}", $u->getTelefono() ?? 'Sin teléfono');
            $sheet->setCellValue("F{$fila}", $u->getNombreRol());
            $sheet->setCellValue("G{$fila}", $u->getEstado() ? 'Activo' : 'Inactivo');
            $sheet->setCellValue("H{$fila}", FechaHelper::formatoCorto($u->getCreatedAt()));
            $fila++;
        }

        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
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
            EntidadHelper::getIdPorNombre('usuario'),
            null,
            'exportar',
            null,
            [
                'formato' => 'Excel',
                'modo'    => $modo,
                'total'   => count($usuarios)
            ]
        );
        exit;
    }
    // ==================== CRUD ====================
    public function index()
    {
        $this->requirePermiso('usuario', 'ver', 'main');
        $GLOBALS['pageTitle'] = 'Lista de Usuarios';
        $usuarios = $this->model->getAll();
        foreach ($usuarios as $u) {
            $u->imagen_url = verificarImagen('images/usuarios', $u->getImagen());
        }

        $rolModel = new RolModel();
        $roles = $rolModel->getAll();

        $this->view->render('usuario/index', [
            'mensaje' => $this->view->mensaje,
            'usuarios' => $usuarios,
            'roles' => $roles
        ]);
    }
    public function create()
    {
        $this->requirePermiso('usuario', 'crear', 'usuario');
        $GLOBALS['pageTitle'] = 'Agregar Usuario';

        $rolModel = new RolModel();
        $roles = $rolModel->getAll();

        $this->view->render('usuario/create', [
            'mensaje' => $this->view->mensaje,
            'roles' => $roles,
            'old' => FlashHelper::getOld()
        ]);
    }
    public function store()
    {
        $this->requirePermiso('usuario', 'crear', 'usuario');
        protegerContraCSRF();

        if (!$this->validarDatosUsuario($nombre, $apellido, $correo, $contrasena, $telefono, $direccion, $dni, $rolId, $estado, $imagen, $errores)) {
            FlashHelper::setOld($_POST);
            FlashHelper::setValidate($errores);
            header('Location: ' . BASE_URL . 'usuario/create');
            exit;
        }

        $nombreArchivo = null;
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $nombreArchivo = uniqid('user_') . '.' . strtolower($extension);
            $ruta = 'public/images/usuarios/';
            if (!file_exists($ruta)) mkdir($ruta, 0777, true);
            move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta . $nombreArchivo);
        }

        $nombreCompleto = TextoHelper::formatearNombre($nombre) . ' ' . TextoHelper::formatearNombre($apellido);
        $slug = generarSlug($nombreCompleto);

        // Validar duplicado antes de crear
        if ($this->model->findBySlug($slug)) {
            FlashHelper::setOld($_POST);
            $this->redirigirConMensaje('usuario/create','warning','Duplicado','Ya existe un usuario con el mismo nombre y apellido.'
            );
        }

        if ($this->model->findByCorreo($correo)) {
            FlashHelper::setOld($_POST);
            $this->redirigirConMensaje('usuario/create', 'warning', 'Duplicado', 'Ya existe un correo con el nombre <strong>' . htmlspecialchars($correo) . '</strong>.');
        }

        if ($dni && $this->model->findByDni($dni)) {
            FlashHelper::setOld($_POST);
            $this->redirigirConMensaje(
                'usuario/create',
                'warning',
                'Duplicado',
                'Ya existe un usuario registrado con el DNI <strong>' . htmlspecialchars($dni) . '</strong>.'
            );
        }

        $usuario = new Usuario(
            nombre: TextoHelper::formatearNombre($nombre),
            apellido: TextoHelper::formatearNombre($apellido),
            correo: $correo,
            contrasena: password_hash($contrasena, PASSWORD_BCRYPT),
            dni: $dni,
            telefono: $telefono,
            direccion: $direccion,
            rolId: (int)$rolId,
            imagen: $nombreArchivo,
            estado: $estado,
            slug: $slug,
            creadoPor: Session::get('usuario_id') ?? null
        );

        $usuarioId = $this->model->create($usuario);
        if ($usuarioId) {
            AuditoriaHelper::registrarAuditoria(
                Session::get('usuario_id'),
                EntidadHelper::getIdPorNombre('usuario'),
                $usuarioId,
                'crear',
                $usuario->getNombre()
            );
            $this->redirigirConMensaje('usuario', 'success', 'Registro exitoso', 'Usuario <strong>"' . htmlspecialchars($nombre) . '"</strong> creado correctamente.');
        } else {
            FlashHelper::setOld($_POST);
            $this->redirigirConMensaje('usuario/create', 'danger', 'Error', 'No se pudo registrar el usuario <strong>"' . htmlspecialchars($nombre) . '"</strong>.');
        }
    }
    public function edit($slugOrId)
    {
        $this->requirePermiso('usuario', 'editar', 'usuario');
        $usuario = $this->obtenerUsuarioPorIdOSlug($slugOrId);

        if (!$usuario) $this->redirigirConMensaje('usuario', 'warning', 'No encontrado', 'Usuario no encontrado.');

        if (!verificarImagen('images/usuarios', $usuario->getImagen())) {
            $usuario->setImagen(null);
        }
        $GLOBALS['pageTitle'] = 'Editar Usuario';
        $rolModel = new RolModel();
        $roles = $rolModel->getAll();

        $this->view->render('usuario/edit', [
            'usuario' => $usuario,
            'roles' => $roles,
            'mensaje' => $this->view->mensaje
        ]);
    }
    public function update($id)
    {
        $this->requirePermiso('usuario', 'editar', 'usuario');
        protegerContraCSRF();

        if (!$this->validarDatosUsuario($nombre, $apellido, $correo, $contrasena, $telefono, $direccion, $dni, $rolId, $estado, $imagen, $errores, true)) {
            FlashHelper::setValidate($errores);
            header('Location: ' . BASE_URL . 'usuario/edit/' . urlencode($id));
            exit;
        }

        $usuario = $this->model->getById((int)$id);
        if (!$usuario) $this->redirigirConMensaje('usuario', 'danger', 'No encontrado', 'El usuario no existe.');

        $nombreCompleto = TextoHelper::formatearNombre($nombre) . ' ' . TextoHelper::formatearNombre($apellido);
        $slug = generarSlug($nombreCompleto);

        // ============================
        // VALIDACIONES DE DUPLICADOS
        // ============================

        // 1. Validar correo
        $usuarioDuplicado = $this->model->findByCorreo($correo);
        if ($usuarioDuplicado && $usuarioDuplicado->getId() !== $usuario->getId()) {
            $this->redirigirConMensaje(
                'usuario/edit/' . urlencode($id),
                'warning',
                'Duplicado',
                'Ya existe un usuario con el correo <strong>' . htmlspecialchars($correo) . '</strong>.'
            );
        }

        // 2. Validar DNI (si no es null/vacío)
        if (!empty($dni)) {
            $usuarioDuplicadoDni = $this->model->findByDni($dni);
            if ($usuarioDuplicadoDni && $usuarioDuplicadoDni->getId() !== $usuario->getId()) {
                $this->redirigirConMensaje(
                    'usuario/edit/' . urlencode($id),
                    'warning',
                    'Duplicado',
                    'Ya existe un usuario con el DNI <strong>' . htmlspecialchars($dni) . '</strong>.'
                );
            }
        }

        // 3. Validar slug
        $usuarioDuplicadoSlug = $this->model->findBySlug($slug);
        if ($usuarioDuplicadoSlug && $usuarioDuplicadoSlug->getId() !== $usuario->getId()) {
            $this->redirigirConMensaje(
                'usuario/edit/' . urlencode($id),
                'warning',
                'Duplicado',
                'Ya existe un usuario con el mismo nombre y apellido.'
            );
        }

        $usuario->setNombre(TextoHelper::formatearNombre($nombre));
        $usuario->setApellido(TextoHelper::formatearNombre($apellido));
        $usuario->setCorreo($correo);
        if (!empty($contrasena)) {
            $usuario->setContrasena(password_hash($contrasena, PASSWORD_BCRYPT));
            $usuario->setUltimaActualizacionPassword(date('Y-m-d H:i:s')); // 👈 aquí
        }
        $usuario->setTelefono($telefono);
        $usuario->setDni($dni);
        $usuario->setDireccion($direccion);
        $usuario->setRolId((int)$rolId);
        $usuario->setEstado($estado);
        $usuario->setSlug($slug);
        $usuario->setModificadoPor(Session::get('usuario_id') ?? null);

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $nuevoArchivo = uniqid('user_') . '.' . strtolower($extension);
            $ruta = 'public/images/usuarios/';
            if (!file_exists($ruta)) mkdir($ruta, 0777, true);
            move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta . $nuevoArchivo);

            if ($usuario->getImagen() && file_exists($ruta . $usuario->getImagen())) {
                unlink($ruta . $usuario->getImagen());
            }

            $usuario->setImagen($nuevoArchivo);
        }

        if ($this->model->update($usuario)) {
            AuditoriaHelper::registrarAuditoria(
                Session::get('usuario_id'),
                EntidadHelper::getIdPorNombre('usuario'),
                $usuario->getId(),
                'editar',
                $usuario->getNombre()
            );
            $this->redirigirConMensaje('usuario', 'success', 'Actualizado', 'Usuario <strong>"' . htmlspecialchars($nombre) . '"</strong> actualizado correctamente.');
        } else {
            $this->redirigirConMensaje('usuario', 'danger', 'Error', 'No se pudo actualizar el usuario <strong>"' . htmlspecialchars($nombre) . '"</strong>.');
        }
    }
    // ==================== SLUG HELPERS ====================
    private function obtenerUsuarioPorIdOSlug(string $valor): ?Usuario
    {
        return ctype_digit($valor) ? $this->model->getById((int)$valor) : $this->model->findBySlug($valor);
    }
    // ==================== VALIDACIONES ====================
    private function validarDatosUsuario(&$nombre, &$apellido, &$correo, &$contrasena, &$telefono, &$direccion, &$dni, &$rolId, &$estado, &$imagen, &$errores, $esEdicion = false
    ): bool {
        $nombre = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $contrasena = trim($_POST['contrasena'] ?? '');

        $telefono = trim($_POST['telefono'] ?? '');
        $telefono = $telefono === '' ? null : $telefono;

        $dni = trim($_POST['dni'] ?? '');
        $dni = $dni === '' ? null : $dni;

        $direccion = trim($_POST['direccion'] ?? '');
        $direccion = $direccion === '' ? null : $direccion;

        $rolId = isset($_POST['rol_id']) ? (int)$_POST['rol_id'] : null;
        $estado = isset($_POST['estado']) && $_POST['estado'] === '1' ? 1 : 0;
        $imagen = $_FILES['imagen'] ?? null;

        $errores = [];

        if ($e = Validador::campoObligatorio($nombre, 'Nombre')) $errores[] = $e;
        if ($e = Validador::campoObligatorio($apellido, 'Apellido')) $errores[] = $e;
        if ($e = Validador::email($correo, 'Correo')) $errores[] = $e;

        if (!$esEdicion || !empty($contrasena)) {
            if ($e = Validador::limitarTexto($contrasena, 'Contraseña', 6, 50)) $errores[] = $e;
        }
        if ($e = Validador::dni($dni, 'DNI')) $errores[] = $e;
        if ($e = Validador::telefono($telefono, 'Teléfono')) $errores[] = $e;
        if ($e = Validador::limitarTexto($direccion, 'Dirección', 0, 255)) $errores[] = $e;
        if ($e = Validador::entero($rolId, 'Rol')) $errores[] = $e;
        if ($e = Validador::booleano($estado, 'Estado')) $errores[] = $e;
        if ($imagen && $e = Validador::imagen($imagen)) $errores[] = $e;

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

    public function delete($id)
    {
        $this->requirePermiso('usuario', 'eliminar', 'usuario');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_numeric($id)) {
            protegerContraCSRF();

            $usuario = $this->model->getById((int)$id);
            if ((int)$id === (int)Session::get('usuario_id')) {
                $this->redirigirConMensaje('usuario', 'danger', 'Acción no permitida', '<strong>' . htmlspecialchars($usuario->getNombre()) . '</strong>, no puedes <strong>eliminar tu propia cuenta</strong> mientras tienes la sesión iniciada.');
            }
            if ($usuario && $usuario->getImagen()) {
                $ruta = 'public/images/usuarios/' . $usuario->getImagen();
                if (file_exists($ruta)) unlink($ruta);
            }

            if ($this->model->delete((int)$id)) {
                // Registrar auditoría
                AuditoriaHelper::registrarAuditoria(
                    Session::get('usuario_id'),
                    EntidadHelper::getIdPorNombre('usuario'),
                    $usuario->getId(),
                    'eliminar',
                    $usuario->getNombre()
                );
                $this->redirigirConMensaje('usuario', 'success', 'Eliminado', 'Usuario <strong>"' . htmlspecialchars($usuario->getNombre()) . '"</strong> eliminado correctamente.');
            } else {
                $this->redirigirConMensaje('usuario', 'danger', 'Error', 'No se pudo eliminar el usuario <strong>"' . htmlspecialchars($usuario->getNombre()) . '"</strong>.');
            }
        } else {
            $this->redirigirConMensaje('usuario', 'danger', 'Error', 'Solicitud inválida.');
        }
    }

    public function show($id)
    {
        $usuario = $this->model->getById((int)$id);
        if ($_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
            if ($usuario) {
                echo json_encode([
                    'id' => '#' . $usuario->getId(),
                    'nombre' => $usuario->getNombre(),
                    'apellido' => $usuario->getApellido(),
                    'correo' => $usuario->getCorreo(),
                    'telefono' => $usuario->getTelefono(),
                    'direccion' => $usuario->getDireccion(),
                    'dni' => $usuario->getDni(),
                    'rol' => $usuario->getNombreRol(),
                    'estado' => $usuario->getEstado(),
                    'ultimo_login' => $usuario->getUltimoLogin() ? FechaHelper::formatoRelativo($usuario->getUltimoLogin()) : null,
                    'slug' => $usuario->getSlug(),
                    'imagen' => $usuario->getImagen(),
                    'imagen_url' => verificarImagen('images/usuarios', $usuario->getImagen()),
                    'creado_por' => $usuario->nombreCreador ?? 'Desconocido',
                    'modificado_por' => $usuario->nombreModificador ?? 'Desconocido',
                    'created_at' => FechaHelper::formatoCorto($usuario->getCreatedAt()),
                    'updated_at' => FechaHelper::formatoCorto($usuario->getUpdatedAt())
                ]);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'No encontrado']);
            }
        } else {
            $this->view->render('usuario/show', ['usuario' => $usuario]);
        }
    }

    public function toggleEstado($id)
    {
        $this->requirePermiso('usuario', 'cambiar_estado', 'usuario');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest') {
            $data = json_decode(file_get_contents('php://input'), true);
            $nuevoEstado = isset($data['estado']) ? (int)$data['estado'] : null;
            $usuarioSesion = Session::get('usuario_id') ?? null;
            if ($nuevoEstado !== null && $usuarioSesion) {

                $resultado = $this->model->actualizarEstado($id, $nuevoEstado, $usuarioSesion);
                if ($resultado) {
                    // Obtener usuario para registrar su nombre
                    $usuario = $this->model->getById($id);

                    AuditoriaHelper::registrarAuditoria(
                        $usuarioSesion,
                        EntidadHelper::getIdPorNombre('usuario'),
                        $id,
                        'cambiar_estado',
                        $usuario->getNombre(),
                        ['estado' => $nuevoEstado ? 'Activo' : 'Inactivo'] // Extra: nuevo estado
                    );
                }
                
                echo json_encode(['success' => $this->model->actualizarEstado($id, $nuevoEstado, $usuarioSesion)]);
                exit;
            }
        }
        echo json_encode(['success' => false]);
        exit;
    }

    public function deleteMultiple()
    {
        $this->requirePermiso('usuario', 'eliminar', 'usuario');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            protegerContraCSRF();
            $ids = $_POST['ids'] ?? '';
            $idsArray = array_filter(array_map('intval', explode(',', $ids)));

            if (empty($idsArray)) {
                $this->redirigirConMensaje('usuario', 'warning', 'Nada seleccionado', 'No se seleccionaron usuarios.');
                return;
            }

            // Obtener usuarios antes de eliminarlos (para capturar nombres e imágenes)
            $usuarios = $this->model->getByIds($idsArray);
            $nombres  = array_map(fn($u) => $u->getNombre(), $usuarios);

            // Eliminar imágenes asociadas
            foreach ($usuarios as $usuario) {
                if ($usuario->getImagen()) {
                    $ruta = 'public/images/usuarios/' . $usuario->getImagen();
                    if (file_exists($ruta)) {
                        unlink($ruta);
                    }
                }
            }

            // Eliminar en BD
            $eliminados = $this->model->deleteMultiple($idsArray);

            if ($eliminados > 0) {
                // Registrar auditoría
                AuditoriaHelper::registrarAuditoria(
                    Session::get('usuario_id'),
                    EntidadHelper::getIdPorNombre('usuario'),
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
                    'usuario',
                    'success',
                    'Eliminación múltiple',
                    "Se <strong>eliminaron</strong> correctamente {$total} usuarios:<br>• <strong>{$nombresStr}</strong>"
                );
            } else {
                $this->redirigirConMensaje('usuario', 'danger', 'Error', 'No se pudieron eliminar los usuarios seleccionados.');
            }
        } else {
            $this->redirigirConMensaje('usuario', 'danger', 'Acceso denegado', 'Solicitud no válida.');
        }
    }
    public function perfil()
    {
        $this->requireLogin();

        $usuarioId = Session::get('usuario_id');
        $usuario = $this->model->getById($usuarioId);

        if (!$usuario) {
            $this->redirigirConMensaje('main', 'danger', 'Error', 'No se encontró el usuario.');
        }

        if (!verificarImagen('images/usuarios', $usuario->getImagen())) {
            $usuario->setImagen(null);
        }

        $GLOBALS['pageTitle'] = 'Mi Perfil';

        $this->view->render('usuario/perfil', [
            'usuario' => $usuario,
            'mensaje' => $this->view->mensaje
        ]);
    }

    public function actualizarPerfil()
    {
        $this->requireLogin();
        protegerContraCSRF();

        $id = (int)($_POST['id'] ?? 0);
        $usuario = $this->model->getById($id);

        if (!$usuario || $usuario->getId() !== Session::get('usuario_id')) {
            $this->redirigirConMensaje('usuario/perfil', 'danger', 'Acceso denegado', 'No puedes editar este perfil.');
        }

        // Campos
        $nombre = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $dni = trim($_POST['dni'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $quitarImagen = (int)($_POST['quitar_imagen'] ?? 0);

        $errores = [];
        if ($e = Validador::campoObligatorio($nombre, 'Nombre')) $errores[] = $e;
        if ($e = Validador::campoObligatorio($apellido, 'Apellido')) $errores[] = $e;
        if ($e = Validador::email($correo, 'Correo')) $errores[] = $e;
        if ($e = Validador::dni($dni, 'DNI')) $errores[] = $e;
        if ($e = Validador::telefono($telefono, 'Teléfono')) $errores[] = $e;
        if ($e = Validador::limitarTexto($direccion, 'Dirección', 0, 255)) $errores[] = $e;

        if (!empty($errores)) {
            FlashHelper::setValidate($errores);
            FlashHelper::setOld($_POST);
            header('Location: ' . BASE_URL . 'usuario/perfil');
            exit;
        }

        // Imagen
        $ruta = 'public/images/usuarios/';
        if ($quitarImagen === 1) {
            if ($usuario->getImagen() && file_exists($ruta . $usuario->getImagen())) {
                unlink($ruta . $usuario->getImagen());
            }
            $usuario->setImagen(null);
        } elseif (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $nuevoArchivo = uniqid('user_') . '.' . strtolower($extension);
            if (!file_exists($ruta)) mkdir($ruta, 0777, true);
            move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta . $nuevoArchivo);

            if ($usuario->getImagen() && file_exists($ruta . $usuario->getImagen())) {
                unlink($ruta . $usuario->getImagen());
            }
            $usuario->setImagen($nuevoArchivo);
        }

        $nombreCompleto = TextoHelper::formatearNombre($nombre) . ' ' . TextoHelper::formatearNombre($apellido);
        $slug = generarSlug($nombreCompleto);

        // ============================
        // VALIDACIONES DE DUPLICADOS
        // ============================

        // 1. Validar correo
        $usuarioDuplicado = $this->model->findByCorreo($correo);
        if ($usuarioDuplicado && $usuarioDuplicado->getId() !== $usuario->getId()) {
            $this->redirigirConMensaje(
                'usuario/perfil',
                'warning',
                'Duplicado',
                'Ya existe un usuario con el correo <strong>' . htmlspecialchars($correo) . '</strong>.'
            );
        }

        // 2. Validar DNI (si no es null/vacío)
        if (!empty($dni)) {
            $usuarioDuplicadoDni = $this->model->findByDni($dni);
            if ($usuarioDuplicadoDni && $usuarioDuplicadoDni->getId() !== $usuario->getId()) {
                $this->redirigirConMensaje(
                    'usuario/perfil',
                    'warning',
                    'Duplicado',
                    'Ya existe un usuario con el DNI <strong>' . htmlspecialchars($dni) . '</strong>.'
                );
            }
        }

        // 3. Validar slug
        $usuarioDuplicadoSlug = $this->model->findBySlug($slug);
        if ($usuarioDuplicadoSlug && $usuarioDuplicadoSlug->getId() !== $usuario->getId()) {
            $this->redirigirConMensaje(
                'usuario/perfil',
                'warning',
                'Duplicado',
                'Ya existe un usuario con el mismo nombre y apellido.'
            );
        }

        // Actualizar datos
        $usuario->setNombre(TextoHelper::formatearNombre($nombre));
        $usuario->setApellido(TextoHelper::formatearNombre($apellido));
        $usuario->setCorreo($correo);
        $usuario->setDni($dni ?: null);
        $usuario->setTelefono($telefono ?: null);
        $usuario->setDireccion($direccion ?: null);
        $usuario->setSlug($slug);
        $usuario->setModificadoPor(Session::get('usuario_id'));

        if ($this->model->update($usuario)) {
            Session::set('nombre_usuario', $usuario->getNombre());
            Session::set('apellido_usuario', $usuario->getApellido());
            Session::set('usuario_avatar', $usuario->getAvatar());
            Session::set('iniciales_avatar', $usuario->getIniciales());
            Session::set('color_avatar', $usuario->getColorAvatar());
            $this->redirigirConMensaje('usuario/perfil', 'success', 'Perfil actualizado', 'Tu información personal fue actualizada.');
        } else {
            $this->redirigirConMensaje('usuario/perfil', 'danger', 'Error', 'No se pudo actualizar tu perfil.');
        }
    }

    public function actualizarAvatar($id)
    {
        $this->requireLogin();
        protegerContraCSRF();

        $usuario = $this->model->getById((int)$id);

        if (!$usuario || $usuario->getId() !== Session::get('usuario_id')) {
            $this->redirigirConMensaje('usuario/perfil', 'danger', 'Acceso denegado', 'No puedes modificar este perfil.');
        }

        $ruta = 'public/images/usuarios/';
        $imagenAnterior = $usuario->getImagen();

        // ====================== QUITAR IMAGEN ======================
        if (!empty($_POST['quitar_imagen']) && $_POST['quitar_imagen'] == 1) {
            if ($imagenAnterior && file_exists($ruta . $imagenAnterior)) {
                unlink($ruta . $imagenAnterior);
            }
            $usuario->setImagen(null);

            if ($this->model->update($usuario)) {
                Session::set('usuario_avatar', $usuario->getAvatar());
                Session::set('iniciales_avatar', $usuario->getIniciales());
                Session::set('color_avatar', $usuario->getColorAvatar());
                $this->redirigirConMensaje('usuario/perfil', 'success', 'Imagen eliminada', 'Tu avatar fue quitado correctamente.');
            } else {
                $this->redirigirConMensaje('usuario/perfil', 'danger', 'Error', 'No se pudo quitar tu avatar.');
            }
            exit; // importante para no seguir con el resto del código
        }
        // ====================== SUBIR NUEVA IMAGEN ======================
        elseif (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $nuevoArchivo = uniqid('user_') . '.' . strtolower($extension);

            if (!file_exists($ruta)) mkdir($ruta, 0777, true);
            move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta . $nuevoArchivo);

            // Borrar imagen anterior solo si existe y no se ha quitado previamente
            if ($imagenAnterior && file_exists($ruta . $imagenAnterior)) {
                unlink($ruta . $imagenAnterior);
            }

            $usuario->setImagen($nuevoArchivo);
        }

        if ($this->model->update($usuario)) {
            Session::set('usuario_avatar', $usuario->getAvatar());
            Session::set('iniciales_avatar', $usuario->getIniciales());
            Session::set('color_avatar', $usuario->getColorAvatar());
            $this->redirigirConMensaje('usuario/perfil', 'success', 'Actualizado', 'Avatar actualizado correctamente.');
        } else {
            $this->redirigirConMensaje('usuario/perfil', 'danger', 'Error', 'No se pudo actualizar el avatar.');
        }
    }

    public function actualizarPassword()
    {
        $this->requireLogin();
        protegerContraCSRF();

        $id = (int)($_POST['id'] ?? 0);
        $usuario = $this->model->getById($id);

        if (!$usuario || $usuario->getId() !== Session::get('usuario_id')) {
            $this->redirigirConMensaje('usuario/perfil', 'danger', 'Acceso denegado', 'No puedes cambiar la contraseña de este usuario.');
        }

        $contrasena = trim($_POST['contrasena'] ?? '');
        $contrasenaConfirm = trim($_POST['contrasena-confirm'] ?? '');

        if ($contrasena === '' && $contrasenaConfirm === '') {
            $this->redirigirConMensaje('usuario/perfil', 'warning', 'Sin cambios', 'No ingresaste una nueva contraseña.');
        }

        $errores = [];
        if ($contrasena !== $contrasenaConfirm) {
            $errores[] = 'Las contraseñas no coinciden.';
        }
        if ($e = Validador::limitarTexto($contrasena, 'Contraseña', 6, 50)) {
            $errores[] = $e;
        }
        if ($e = Validador::campoObligatorio($contrasena, 'Contraseña')) $errores[] = $e;

        if (!empty($errores)) {
            FlashHelper::setValidate($errores);
            header('Location: ' . BASE_URL . 'usuario/perfil');
            exit;
        }

        // 👉 Generar el hash
        $hash = password_hash($contrasena, PASSWORD_BCRYPT);
        $usuario->setUltimaActualizacionPassword(date('Y-m-d H:i:s')); // opcional
        $modificadoPor = Session::get('usuario_id') ?? $id;
        
        if ($this->model->updatePassword($id, $hash, $modificadoPor)) {
            $this->redirigirConMensaje('auth/logout', 'success', 'Contraseña actualizada', 'Tu contraseña fue cambiada. Vuelve a iniciar sesión.');
        exit; 
        } else {
            $this->redirigirConMensaje('usuario/perfil', 'danger', 'Error', 'No se pudo actualizar tu contraseña.');
        }
    }
}
