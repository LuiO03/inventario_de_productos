<?php

class SerieController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
    }

    public function index()
    {
        $GLOBALS['pageTitle'] = 'Seguimiento de serie numérica';
        $this->view->render('serie/index', [
            'mensaje' => $this->view->mensaje ?? null,
        ]);
    }

    public function progresion()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'serie');
            exit;
        }

        protegerContraCSRF();

        $serieTexto = trim($_POST['serie'] ?? '');

        // Si se adjunta un archivo .txt válido, tiene prioridad sobre el textarea
        if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
            $contenido = @file_get_contents($_FILES['archivo']['tmp_name']);
            if ($contenido !== false) {
                $serieTexto = trim($contenido);
            }
        }

        // Normalizar y extraer únicamente números válidos
        $valoresBrutos = preg_split('/[\s,;]+/', $serieTexto, -1, PREG_SPLIT_NO_EMPTY);
        $numeros = [];

        foreach ($valoresBrutos as $valor) {
            if (is_numeric($valor)) {
                $numeros[] = 0 + $valor; // convierte a int/float según corresponda
            }
        }

        if (empty($numeros)) {
            FlashHelper::set('mensaje', [
                'type'   => 'warning',
                'header' => 'Serie vacía',
                'message'=> 'No se encontraron números válidos en la entrada proporcionada.',
            ]);
            header('Location: ' . BASE_URL . 'serie');
            exit;
        }

        // ID estable para la serie (para usar en localStorage)
        $serieNormalizada = implode(',', $numeros);
        $serieId = substr(hash('sha256', $serieNormalizada), 0, 16);

        $GLOBALS['pageTitle'] = 'Progresión de serie';

        $this->view->render('serie/progresion', [
            'mensaje'        => $this->view->mensaje ?? null,
            'serieOriginal'  => $serieTexto,
            'numeros'        => $numeros,
            'serieId'        => $serieId,
        ]);
    }
}
