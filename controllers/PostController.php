<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Mpdf\Mpdf;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class PostController extends Controller
{
    protected $model;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->loadModel('Post');
    }

    /** ========================
     *  EXPORTACIONES
     *  ======================== */
    public function exportarPdf()
    {
        $this->requirePermiso('post', 'exportar', 'post');
        $modo = 'todos';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ids'])) {
            $idsArray = array_filter(array_map('intval', explode(',', $_POST['ids'])));
            if (!empty($idsArray)) {
                $posts = $this->model->getByIds($idsArray);
            } else {
                $this->redirigirConMensaje('post', 'warning', 'Nada seleccionado', 'No se seleccionaron posts para exportar.');
                return;
            }
            $modo = 'seleccionados';
        } else {
            $posts = $this->model->getAll();
        }

        ob_start();
        include './views/admin/templates/pdfs/post-pdf.php';
        $html = ob_get_clean();

        $mpdf = new Mpdf([
            'default_font' => 'dejavusans',
            'tempDir' => __DIR__ . '/../tmp'
        ]);

        $fechaHora = date('Y-m-d_H-i-s');
        $nombreArchivo = ($modo === 'seleccionados')
            ? "posts_seleccionados_$fechaHora.pdf"
            : "posts_$fechaHora.pdf";

        $mpdf->WriteHTML($html);
        $mpdf->Output($nombreArchivo, 'I');

        AuditoriaHelper::registrarAuditoria(
            Session::get('usuario_id'),
            EntidadHelper::getIdPorNombre('post'),
            null,
            'exportar',
            null,
            ['formato' => 'PDF', 'modo' => $modo, 'total' => count($posts)]
        );
    }

    public function exportarExcel()
    {
        $this->requirePermiso('post', 'exportar', 'post');
        $modo = 'todos';

        if (isset($_POST['ids']) && !empty($_POST['ids'])) {
            $idsArray = explode(',', $_POST['ids']);
            $posts = $this->model->getByIds($idsArray);
            $titulo = 'Lista de Posts Seleccionados';
            $nombreArchivoBase = 'posts_seleccionados';
            $modo = 'seleccionados';
        } else {
            $posts = $this->model->getAll();
            $titulo = 'Lista de Posts';
            $nombreArchivoBase = 'posts';
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Posts');

        $sheet->mergeCells('A1:F1');
        $sheet->setCellValue('A1', $titulo);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $encabezados = ['ID', 'Título', 'Slug', 'Estado', 'Visitas', 'Creado'];
        $col = 'A';
        foreach ($encabezados as $header) {
            $sheet->setCellValue($col . '2', $header);
            $col++;
        }
        $sheet->getStyle('A2:F2')->getFont()->setBold(true);
        $sheet->getStyle('A2:F2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $fila = 3;
        foreach ($posts as $post) {
            $sheet->setCellValue("A{$fila}", $post->getId());
            $sheet->setCellValue("B{$fila}", $post->getTitulo());
            $sheet->setCellValue("C{$fila}", $post->getSlug());
            $sheet->setCellValue("D{$fila}", ucfirst($post->getEstado()));
            $sheet->setCellValue("E{$fila}", $post->getVisitas());
            $sheet->setCellValue("F{$fila}", FechaHelper::formatoCorto($post->getCreatedAt()));
            $fila++;
        }

        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fechaHora = date('Y-m-d_H-i-s');
        $nombreArchivo = "{$nombreArchivoBase}_$fechaHora.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$nombreArchivo\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');

        AuditoriaHelper::registrarAuditoria(
            Session::get('usuario_id'),
            EntidadHelper::getIdPorNombre('post'),
            null,
            'exportar',
            null,
            ['formato' => 'Excel', 'modo' => $modo, 'total' => count($posts)]
        );
        exit;
    }

    /** ========================
     *  VALIDACIONES
     *  ======================== */
    private function validarDatosPost(&$titulo, &$contenido, &$estado, &$errores): bool
    {
        $titulo = trim($_POST['titulo'] ?? '');
        $contenido = trim($_POST['contenido'] ?? '');
        $estado = $_POST['estado'] ?? 'borrador';

        $errores = [];

        if ($e = Validador::campoObligatorio($titulo, 'Título')) $errores[] = $e;
        if ($e = Validador::limitarTexto($titulo, 'Título', 3, 255)) $errores[] = $e;
        if ($e = Validador::noSoloNumeros($titulo, 'Título')) $errores[] = $e;

        if ($e = Validador::campoObligatorio($contenido, 'Contenido')) $errores[] = $e;
        if ($e = Validador::textoLargo($contenido, 'Contenido', 10000)) $errores[] = $e;
        if ($e = Validador::imagen($_FILES['imagen'] ?? [])) $errores[] = $e;

        return empty($errores);
    }

    private function obtenerPostPorIdOSlug(string $valor): ?Post
    {
        return ctype_digit($valor) ? $this->model->getById((int)$valor) : $this->model->findBySlug($valor);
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

    /** ========================
     *  CRUD
     *  ======================== */

    public function index()
    {
        $this->requirePermiso('post', 'ver', 'main');

        $rol = Session::get('rol_id');
        $usuarioId = Session::get('usuario_id');
        $GLOBALS['pageTitle'] = 'Lista de Posts';

        if (in_array($rol, ['1', '2'])) {
            // Ver todos los posts
            $posts = $this->model->getAll();
        } else {
            // Ver solo los posts propios
            $posts = $this->model->getByUser($usuarioId);
        }

        foreach ($posts as $post) {
            $post->imagen_url = verificarImagen('images/posts', $post->getImagen());
        }
        $this->view->render('post/index', [
            'mensaje' => $this->view->mensaje,
            'posts'   => $posts
        ]);
    }
    public function create()
    {
        $this->requirePermiso('post', 'crear', 'post');
        $GLOBALS['pageTitle'] = 'Agregar Post';
        $this->view->render('post/create', [
            'mensaje' => $this->view->mensaje,
            'old' => FlashHelper::getOld()
        ]);
    }

    public function store()
    {
        $this->requirePermiso('post', 'crear', 'post');
        protegerContraCSRF();

        if (!$this->validarDatosPost($titulo, $contenido, $estado, $errores)) {
            FlashHelper::setOld($_POST);
            FlashHelper::setValidate($errores);
            header('Location: ' . BASE_URL . 'post/create');
            exit;
        }

        $slug = generarSlug($titulo);
        if ($this->model->findBySlug($slug)) {
            $slug .= '-' . uniqid();
        }

        $nombreArchivo = null;
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $nombreArchivo = uniqid('post_') . '.' . strtolower($extension);
            $rutaCarpeta = 'public/images/posts/';
            if (!file_exists($rutaCarpeta)) mkdir($rutaCarpeta, 0777, true);
            move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaCarpeta . $nombreArchivo);
        }

        $estado = $_POST['accion'] ?? 'borrador';
        if (!in_array($estado, ['borrador', 'pendiente'])) {
            $estado = 'borrador';
        }

        $post = new Post(
            titulo: $titulo,
            contenido: $contenido,
            estado: $estado,
            slug: $slug,
            visitas: 0,
            imagen: $nombreArchivo,
            creadoPor: Session::get('usuario_id') ?? null
        );

        $postId = $this->model->create($post);
        if ($postId) {
            if (isset($_FILES['imagenes']) && !empty($_FILES['imagenes']['name'][0])) {
                $this->guardarImagenes($postId, $_FILES['imagenes']);
            }
            AuditoriaHelper::registrarAuditoria(
                Session::get('usuario_id'),
                EntidadHelper::getIdPorNombre('post'),
                $postId,
                'crear',
                $post->getTitulo()
            );
            $this->redirigirConMensaje('post', 'success', 'Registro exitoso', 'Post <strong>"' . htmlspecialchars($titulo) . '"</strong> creado correctamente.');
        } else {
            FlashHelper::setOld($_POST);
            $this->redirigirConMensaje('post/create', 'danger', 'Error', 'No se pudo registrar el post.');
        }
    }

    public function edit($slugOrId)
    {
        $this->requirePermiso('post', 'editar', 'post');
        $post = $this->obtenerPostPorIdOSlug($slugOrId);
        if (!$post) {
            $this->redirigirConMensaje('post', 'warning', 'No encontrado', 'Post no encontrado.');
        }

        if (!verificarImagen('images/posts', $post->getImagen())) {
            $post->setImagen(null);
        }
        $galeria = $this->model->getImagenesByPostId($post->getId());
        $GLOBALS['pageTitle'] = 'Editar Post';
        $this->view->render('post/edit', [
            'post' => $post,
            'mensaje' => $this->view->mensaje,
            'galeria' => $galeria
        ]);
    }

    public function update($slugOrId)
    {
        $this->requirePermiso('post', 'editar', 'post');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigirConMensaje('post', 'danger', 'Acceso denegado', 'Solicitud inválida.');
        }

        protegerContraCSRF();

        if (!$this->validarDatosPost($titulo, $contenido, $estado, $errores)) {
            FlashHelper::setValidate($errores);
            header('Location: ' . BASE_URL . 'post/edit/' . urlencode($slugOrId));
            exit;
        }

        $post = $this->obtenerPostPorIdOSlug($slugOrId);
        if (!$post) {
            $this->redirigirConMensaje('post', 'danger', 'No encontrado', 'El post no existe.');
        }

        $post->setTitulo($titulo);
        $post->setContenido($contenido);
        $post->setEstado($estado);
        $post->setModificadoPor(Session::get('usuario_id') ?? null);

        $nuevoSlug = generarSlug($titulo);
        if ($this->model->findBySlug($nuevoSlug) && $nuevoSlug != $post->getSlug()) {
            $nuevoSlug .= '-' . uniqid();
        }
        $post->setSlug($nuevoSlug);

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $nuevoArchivo = uniqid('post_') . '.' . strtolower($extension);
            $ruta = 'public/images/posts/';
            if (!file_exists($ruta)) mkdir($ruta, 0777, true);
            move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta . $nuevoArchivo);

            if ($post->getImagen() && file_exists($ruta . $post->getImagen())) {
                unlink($ruta . $post->getImagen());
            }

            $post->setImagen($nuevoArchivo);
        }

        if (isset($_FILES['imagenes']) && !empty($_FILES['imagenes']['name'][0])) {
            $this->guardarImagenes($post->getId(), $_FILES['imagenes']);
        }

        // Eliminar imágenes de la galería quitadas en el form
        if (!empty($_POST['quitar_galeria'])) {
            $idsAEliminar = array_map('intval', $_POST['quitar_galeria']);
            foreach ($idsAEliminar as $imgId) {
                $img = $this->model->getImagenById($imgId);
                if ($img) {
                    $ruta = 'public/images/posts/' . $img['ruta'];
                    if (file_exists($ruta)) unlink($ruta);

                    $this->model->deleteImagen($img['id']);
                }
            }
        }

        if ($this->model->update($post)) {
            AuditoriaHelper::registrarAuditoria(
                Session::get('usuario_id'),
                EntidadHelper::getIdPorNombre('post'),
                $post->getId(),
                'editar',
                $post->getTitulo()
            );
            $this->redirigirConMensaje('post', 'success', 'Actualizado', 'Post <strong>"' . htmlspecialchars($titulo) . '"</strong> actualizado correctamente.');
        } else {
            $this->redirigirConMensaje('post', 'danger', 'Error', 'No se pudo actualizar el post.');
        }
    }

    public function delete($id)
    {
        $this->requirePermiso('post', 'eliminar', 'post');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_numeric($id)) {
            protegerContraCSRF();

            $post = $this->model->getById($id);
            if ($post && $post->getImagen()) {
                $ruta = 'public/images/posts/' . $post->getImagen();
                if (file_exists($ruta)) unlink($ruta);
            }

            $imagenes = $this->model->getImagenesByPostId($id);
            foreach ($imagenes as $img) {
                $ruta = 'public/images/posts/' . $img['ruta'];
                if (file_exists($ruta)) unlink($ruta);
                $this->model->deleteImagen($img['id']);
            }

            if ($this->model->delete((int)$id)) {
                AuditoriaHelper::registrarAuditoria(
                    Session::get('usuario_id'),
                    EntidadHelper::getIdPorNombre('post'),
                    $post->getId(),
                    'eliminar',
                    $post->getTitulo()
                );
                $this->redirigirConMensaje('post', 'success', 'Eliminado', 'Post <strong>"' . htmlspecialchars($post->getTitulo()) . '"</strong> eliminada correctamente.');
            } else {
                $this->redirigirConMensaje('post', 'danger', 'Error', 'No se pudo eliminar el post <strong>"' . htmlspecialchars($post->getTitulo()) . '"</strong>.');
            }
        } else {
            $this->redirigirConMensaje('post', 'danger', 'Error', 'Solicitud inválida.');
        }
    }

    public function show($id)
    {
        $post = $this->model->getById($id);
        if ($_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
            if ($post) {
                $imagenes = [];
                foreach ($post->getImagenes() as $img) {
                    $url = verificarImagen('images/posts', $img['ruta']);
                    $imagenes[] = [
                        'id'   => $img['id'],
                        'ruta' => $img['ruta'],
                        'url'  => $url ?: null // 👈 si no existe, no ponemos nada
                    ];
                }

                echo json_encode([
                    'id'           => $post->getId(),
                    'slug'         => $post->getSlug(),
                    'titulo'       => $post->getTitulo(),
                    'contenido'    => $post->getContenido(),
                    'estado'       => $post->getEstado(),

                    'visitas'      => $post->getVisitas(),
                    'imagen'       => $post->getImagen(),
                    'imagen_url'   => verificarImagen('images/posts', $post->getImagen()) ?: null,
                    'imagenes'     => $imagenes,
                    'creado_por'   => $post->nombreCreador ?? '',
                    'modificado_por' => $post->nombreModificador ?? '',
                    'revisado_por' => $post->nombreRevisor ?? '',
                    'revisado'       => $post->getRevisadoEn() ? FechaHelper::formatoCorto($post->getRevisadoEn()) : '—',
                    'creado'       => FechaHelper::formatoCorto($post->getCreatedAt()),
                    'modificado'   => FechaHelper::formatoCorto($post->getUpdatedAt()),
                ]);
            } else {
                echo json_encode(['error' => 'Post no encontrado']);
            }
        }
    }

    public function aprobar($id)
    {
        $this->requirePermiso('post', 'cambiar_estado', 'post');
        protegerContraCSRF();
        $post = $this->model->getById((int)$id);
        if (!$post) {
            $this->redirigirConMensaje('post', 'danger', 'Error', 'El post no existe.');
        }

        $resultado = $this->model->revisarPost($post->getId(), Session::get('usuario_id'), 'publicado');

        if ($resultado) {
            AuditoriaHelper::registrarAuditoria(
                Session::get('usuario_id'),
                EntidadHelper::getIdPorNombre('post'),
                $post->getId(),
                'cambiar_estado',
                $post->getTitulo(),
                [
                    'estado_anterior' => $post->getEstado(),
                    'estado_nuevo'    => 'Publicado',
                    'titulo'          => $post->getTitulo()
                ]
            );
            $this->redirigirConMensaje('post', 'success', 'Aprobado', 'El post <strong>"' . htmlspecialchars($post->getTitulo()) . '"</strong> fue <strong>aprobado</strong> correctamente.');
        } else {
            $this->redirigirConMensaje('post', 'danger', 'Error', 'No se pudo aprobar el post.');
        }
    }

    public function rechazar($id)
    {
        $this->requirePermiso('post', 'cambiar_estado', 'post');
        protegerContraCSRF();
        $post = $this->model->getById((int)$id);
        if (!$post) {
            $this->redirigirConMensaje('post', 'danger', 'Error', 'El post no existe.');
        }

        $resultado = $this->model->revisarPost($post->getId(), Session::get('usuario_id'), 'rechazado');

        if ($resultado) {
            AuditoriaHelper::registrarAuditoria(
                Session::get('usuario_id'),
                EntidadHelper::getIdPorNombre('post'),
                $post->getId(),
                'cambiar_estado',
                $post->getTitulo(),
                [
                    'estado_anterior' => $post->getEstado(),
                    'estado_nuevo'    => 'Rechazado',
                    'titulo'          => $post->getTitulo()
                ]
            );
            $this->redirigirConMensaje('post', 'success', 'Rechazado', 'El post <strong>"' . htmlspecialchars($post->getTitulo()) . '"</strong> fue <strong>rechazado</strong> correctamente.');
        } else {
            $this->redirigirConMensaje('post', 'danger', 'Error', 'No se pudo rechazar el post <strong>"' . htmlspecialchars($post->getTitulo()) . '"</strong>.');
        }
    }
    private function guardarImagenes(int $postId, array $imagenes): void
    {
        $rutaCarpeta = 'public/images/posts/';
        if (!file_exists($rutaCarpeta)) {
            mkdir($rutaCarpeta, 0777, true);
        }

        $orden = 1;
        foreach ($imagenes['tmp_name'] as $key => $tmpName) {
            if ($imagenes['error'][$key] === UPLOAD_ERR_OK) {
                $extension = pathinfo($imagenes['name'][$key], PATHINFO_EXTENSION);
                $nombreArchivo = uniqid('post_img_') . '.' . strtolower($extension);
                move_uploaded_file($tmpName, $rutaCarpeta . $nombreArchivo);

                // Usar método del modelo
                $this->model->agregarImagen($postId, $nombreArchivo, $orden++);
            }
        }
    }

    public function deleteMultiple()
    {
        $this->requirePermiso('post', 'eliminar', 'post');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            protegerContraCSRF();

            $ids = $_POST['ids'] ?? '';
            $idsArray = array_filter(array_map('intval', explode(',', $ids)));

            if (empty($idsArray)) {
                $this->redirigirConMensaje('post', 'warning', 'Nada seleccionado', 'No se seleccionaron posts para eliminar.');
                return;
            }

            // Obtener posts antes de eliminarlos (para capturar títulos e imágenes)
            $posts   = $this->model->getByIds($idsArray); // 👈 asegúrate de tener este método en PostModel
            $titulos = array_map(fn($p) => $p->getTitulo(), $posts);

            // Eliminar imágenes asociadas
            foreach ($posts as $post) {
                // Imagen principal
                if ($post->getImagen()) {
                    $ruta = 'public/images/posts/' . $post->getImagen();
                    if (file_exists($ruta)) {
                        unlink($ruta);
                    }
                }

                // Galería
                $imagenes = $this->model->getImagenesByPostId($post->getId());
                foreach ($imagenes as $img) {
                    $ruta = 'public/images/posts/' . $img['ruta'];
                    if (file_exists($ruta)) {
                        unlink($ruta);
                    }
                    $this->model->deleteImagen($img['id']);
                }
            }

            // Eliminar en BD
            $eliminados = $this->model->deleteMultiple($idsArray); // 👈 igual que en marcas

            if ($eliminados > 0) {
                // Registrar auditoría
                AuditoriaHelper::registrarAuditoria(
                    Session::get('usuario_id'),
                    EntidadHelper::getIdPorNombre('post'),
                    null,
                    'eliminar',
                    null,
                    [
                        'total'   => $eliminados,
                        'titulos' => $titulos
                    ]
                );

                // Construir mensaje con títulos
                $titulosStr = implode('<br>• ', $titulos);
                $total = count($titulos);

                $this->redirigirConMensaje(
                    'post',
                    'success',
                    'Eliminación múltiple',
                    "Se <strong>eliminaron</strong> correctamente {$total} posts:<br>• <strong>{$titulosStr}</strong>"
                );
            } else {
                $this->redirigirConMensaje('post', 'danger', 'Error', 'No se pudieron eliminar los posts seleccionados.');
            }
        } else {
            $this->redirigirConMensaje('post', 'danger', 'Acceso denegado', 'Solicitud no válida.');
        }
    }
}
