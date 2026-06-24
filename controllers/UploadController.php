<?php

class UploadController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireLogin(); // solo usuarios logueados
    }

    /**
     * Subida de imágenes desde CKEditor
     */
    public function ckeditor()
    {
        file_put_contents('tmp/log.txt', print_r($_FILES, true), FILE_APPEND);
        header('Content-Type: application/json');

        if (!isset($_FILES['upload']) || $_FILES['upload']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode([
                'error' => ['message' => 'No se recibió ningún archivo o hubo un error.']
            ]);
            exit;
        }

        $archivo = $_FILES['upload'];

        // Validar extensión
        $extPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $extPermitidas)) {
            echo json_encode([
                'error' => ['message' => 'Tipo de archivo no permitido.']
            ]);
            exit;
        }

        // Validar tamaño (máx 5MB)
        if ($archivo['size'] > 5 * 1024 * 1024) {
            echo json_encode([
                'error' => ['message' => 'El archivo supera el tamaño máximo permitido (5MB).']
            ]);
            exit;
        }

        // Carpeta de destino
        $rutaCarpeta = 'public/images/posts/ckeditor/';
        if (!file_exists($rutaCarpeta)) mkdir($rutaCarpeta, 0777, true);

        $nombreArchivo = uniqid('ck_') . '.' . $extension;
        $rutaCompleta = $rutaCarpeta . $nombreArchivo;

        if (!move_uploaded_file($archivo['tmp_name'], $rutaCompleta)) {
            echo json_encode(['error' => ['message' => 'No se pudo mover el archivo']]);
            exit;
        }

        // URL pública
        $url = BASE_URL . 'public/images/posts/ckeditor/' . $nombreArchivo;

        echo json_encode([
            'uploaded' => 1,
            'fileName' => $nombreArchivo,
            'url' => $url
        ]);
        exit;
    }
}
