<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Mpdf\Mpdf;
require_once 'models/UsuarioModel.php';

class AccesoController extends Controller
{
    protected $model;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->loadModel('Acceso');
    }

    // ==================== LISTADO ====================
    public function index()
    {
        $this->requirePermiso('acceso', 'ver', 'main');
        $GLOBALS['pageTitle'] = 'Registro de Accesos';

        $accesos = $this->model->getAll();

        $usuarioModel = new UsuarioModel();
        $usuarios = $usuarioModel->getAll();

        $this->view->render('acceso/index', [
            'mensaje'  => $this->view->mensaje,
            'accesos'  => $accesos,
            'usuarios' => $usuarios
        ]);
    }
    // ==================== DETALLE ====================
    public function show($id)
    {
        $acceso = $this->model->getById((int)$id);

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
            if ($acceso) {
                echo json_encode([
                    'id'       => '#' . $acceso->getId(),
                    'usuario'  => $acceso->nombreUsuario ?? $acceso->getCorreo() ?? 'Desconocido',
                    'accion'   => ucfirst($acceso->getAccion()),
                    'exito'    => $acceso->getExito() ? 'Sí' : 'No',
                    'ip'       => $acceso->getIp() ?? '---',
                    'userAgent'=> $acceso->getUserAgent() ?? '---',
                    'fecha'    => FechaHelper::formatoCorto($acceso->getCreatedAt())
                ]);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'No encontrado']);
            }
        } else {
            $this->view->render('acceso/show', ['acceso' => $acceso]);
        }
    }
    // ==================== EXPORTAR PDF ====================
    public function exportarPdf()
    {
        $this->requirePermiso('acceso', 'exportar', 'acceso');
        $modo = 'todos'; // valor por defecto
        $accesos = $this->model->getAll();

        ob_start();
        include './views/admin/templates/pdfs/accesos-pdf.php';
        $html = ob_get_clean();

        $mpdf = new Mpdf([
            'default_font' => 'dejavusans',
            'tempDir'      => __DIR__ . '/../tmp'
        ]);

        $fechaHora     = date('Y-m-d_H-i-s');
        $nombreArchivo = "accesos_$fechaHora.pdf";

        $mpdf->WriteHTML($html);
        $mpdf->Output($nombreArchivo, 'I');
        AuditoriaHelper::registrarAuditoria(
            Session::get('usuario_id'),
            EntidadHelper::getIdPorNombre('acceso'),
            null,
            'exportar',
            null,
            [
                'formato' => 'PDF',
                'modo'    => $modo,
                'total'   => count($accesos)
            ]
        );
    }

    // ==================== EXPORTAR EXCEL ====================
    public function exportarExcel()
    {
        $this->requirePermiso('acceso', 'exportar', 'acceso');
        $modo = 'todos';
        $accesos = $this->model->getAll();

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Accesos');

        // ===== TÍTULO =====
        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'Registro de Accesos');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ===== ENCABEZADOS =====
        $encabezados = ['ID', 'Usuario', 'Correo', 'Acción', 'Éxito', 'IP', 'User Agent', 'Fecha'];
        $col = 'A';
        foreach ($encabezados as $header) {
            $sheet->setCellValue($col . '2', $header);
            $col++;
        }
        $sheet->getStyle('A2:H2')->getFont()->setBold(true);
        $sheet->getStyle('A2:H2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ===== DATOS =====
        $fila = 3;
        foreach ($accesos as $a) {
            $sheet->setCellValue("A{$fila}", $a->getId());
            $sheet->setCellValue("B{$fila}", $a->nombreUsuario ?? '---');
            $sheet->setCellValue("C{$fila}", $a->getCorreo() ?? '---');
            $sheet->setCellValue("D{$fila}", ucfirst($a->getAccion()));
            $sheet->setCellValue("E{$fila}", $a->getExito() ? 'Sí' : 'No');
            $sheet->setCellValue("F{$fila}", $a->getIp() ?? '---');
            $sheet->setCellValue("G{$fila}", $a->getUserAgent() ?? '---');
            $sheet->setCellValue("H{$fila}", FechaHelper::formatoCorto($a->getCreatedAt()));
            $fila++;
        }

        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->setSelectedCell('A1');

        $fechaHora     = date('Y-m-d_H-i-s');
        $nombreArchivo = "accesos_$fechaHora.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$nombreArchivo\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        AuditoriaHelper::registrarAuditoria(
            Session::get('usuario_id'),
            EntidadHelper::getIdPorNombre('acceso'),
            null,
            'exportar',
            null,
            [
                'formato' => 'Excel',
                'modo'    => $modo,
                'total'   => count($accesos)
            ]
        );
        exit;
    }
}
