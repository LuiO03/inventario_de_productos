<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Mpdf\Mpdf;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
require_once 'models/UsuarioModel.php';
class AuditoriaController extends Controller
{
    protected $model;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->loadModel('Auditoria');
    }

    // ==================== LISTADO ====================
    public function index()
    {
        $this->requirePermiso('acceso', 'ver', 'main');
        $GLOBALS['pageTitle'] = 'Registro de Auditoría';

        $auditorias = $this->model->getAll();

        // Cargar usuarios para el select
        $usuarioModel = new UsuarioModel();
        $usuarios = $usuarioModel->getAll();

        $this->view->render('auditoria/index', [
            'mensaje' => $this->view->mensaje,
            'auditorias' => $auditorias,
            'usuarios' => $usuarios
        ]);
    }

    // ==================== DETALLE ====================
    public function show($id)
    {
        $auditoria = $this->model->getById((int)$id);

        if ($_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
            if ($auditoria) {
                echo json_encode([
                    'id' => '#' . $auditoria->getId(),
                    'usuario' => $auditoria->nombreUsuario ?? 'Sistema',
                    'entidad' => $auditoria->nombreEntidad ?? 'Desconocida',
                    'registro_id' => $auditoria->getRegistroId() ?? '---',
                    'accion' => ucfirst($auditoria->getAccion()),
                    'descripcion' => $auditoria->getDescripcion() ?? '---',
                    'ip' => $auditoria->getIp() ?? '---',
                    'user_agent' => $auditoria->getUserAgent() ?? '---',
                    'fecha' => FechaHelper::formatoCorto($auditoria->getCreatedAt())
                ]);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'No encontrado']);
            }
        } else {
            $this->view->render('auditoria/show', ['auditoria' => $auditoria]);
        }
    }

    // ==================== EXPORTAR PDF ====================
    public function exportarPdf()
    {
        $this->requirePermiso('auditoria', 'exportar', 'auditoria');
        $modo = 'todos'; // valor por defecto
        $auditorias = $this->model->getAll();

        ob_start();
        include './views/admin/templates/pdfs/auditoria-pdf.php';
        $html = ob_get_clean();

        $mpdf = new Mpdf([
            'default_font' => 'dejavusans',
            'tempDir' => __DIR__ . '/../tmp'
        ]);

        $fechaHora = date('Y-m-d_H-i-s');
        $nombreArchivo = "auditoria_$fechaHora.pdf";

        $mpdf->WriteHTML($html);
        $mpdf->Output($nombreArchivo, 'I');
        AuditoriaHelper::registrarAuditoria(
            Session::get('usuario_id'),
            EntidadHelper::getIdPorNombre('auditoria'),
            null,
            'exportar',
            null,
            [
                'formato' => 'PDF',
                'modo'    => $modo,
                'total'   => count($auditorias)
            ]
        );
    }

    // ==================== EXPORTAR EXCEL ====================
    public function exportarExcel()
    {
        $this->requirePermiso('auditoria', 'exportar', 'auditoria');
        $modo = 'todos';
        $auditorias = $this->model->getAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Auditoría');

        // ===== TÍTULO =====
        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'Registro de Auditoría');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ===== ENCABEZADOS =====
        $encabezados = ['ID', 'Usuario', 'Entidad', 'Registro', 'Acción', 'Descripción', 'IP', 'Fecha'];
        $col = 'A';
        foreach ($encabezados as $header) {
            $sheet->setCellValue($col . '2', $header);
            $col++;
        }
        $sheet->getStyle('A2:H2')->getFont()->setBold(true);
        $sheet->getStyle('A2:H2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ===== DATOS =====
        $fila = 3;
        foreach ($auditorias as $a) {
            $sheet->setCellValue("A{$fila}", $a->getId());
            $sheet->setCellValue("B{$fila}", $a->nombreUsuario ?? 'Sistema');
            $sheet->setCellValue("C{$fila}", $a->nombreEntidad ?? '---');
            $sheet->setCellValue("D{$fila}", $a->getRegistroId() ?? '---');
            $sheet->setCellValue("E{$fila}", ucfirst($a->getAccion()));
            $sheet->setCellValue("F{$fila}", $a->getDescripcion() ?? '---');
            $sheet->setCellValue("G{$fila}", $a->getIp() ?? '---');
            $sheet->setCellValue("H{$fila}", FechaHelper::formatoCorto($a->getCreatedAt()));
            $fila++;
        }

        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->setSelectedCell('A1');

        $fechaHora = date('Y-m-d_H-i-s');
        $nombreArchivo = "auditoria_$fechaHora.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$nombreArchivo\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        AuditoriaHelper::registrarAuditoria(
            Session::get('usuario_id'),
            EntidadHelper::getIdPorNombre('auditoria'),
            null,
            'exportar',
            "Exportó la auditoria del sistema a Excel"
        );
        AuditoriaHelper::registrarAuditoria(
            Session::get('usuario_id'),
            EntidadHelper::getIdPorNombre('auditoria'),
            null,
            'exportar',
            null,
            [
                'formato' => 'Excel',
                'modo'    => $modo,
                'total'   => count($auditorias)
            ]
        );
        exit;
    }
}
