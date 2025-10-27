<?php
// api/controllers/ReporteController.php
require_once __DIR__ . '/../../vendor/fpdf.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Personal.php';
session_start();

$user = $_SESSION['user'] ?? null;
if (!$user) { http_response_code(401); echo json_encode(['error'=>'No autenticado']); exit; }

$db = (new Database())->getConnection();
$item = new Personal($db);

if ($user['rol'] == 'empleado') {
    $rows = $item->listAll();
} else {
    $rows = $item->listByUser($user['id']);
}

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,utf8_decode('Reporte de personales'),0,1,'C');
$pdf->Ln(4);
$pdf->SetFont('Arial','',11);
foreach ($rows as $r) {
    $line = sprintf("%s — %s — %s", $r['titulo'], $r['creador'] ?? '—', $r['creado_en']);
    $pdf->MultiCell(0,7,utf8_decode($line));
    $pdf->MultiCell(0,6,utf8_decode($r['descripcion'] ?? ''));
    $pdf->Ln(3);
}
$pdf->Output('I','reporte_personales.pdf');
exit;
