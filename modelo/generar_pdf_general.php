<?php
require_once('fpdf.php');  // Archivo en la misma carpeta
require_once('conex.php');

$con = conectar();
$res = mysqli_query($con, "SELECT * FROM usuario");

// Crear PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetMargins(15, 20, 15);

// Título
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, utf8_decode('Reporte General de Usuarios'), 0, 1, 'C');
$pdf->Ln(5);

// Cabecera con fondo gris oscuro y texto blanco
$pdf->SetFillColor(50, 50, 50);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 11);

// Ancho de columnas
$w = [10, 25, 50, 35, 30, 30];

// Imprimir encabezados centrados
$pdf->Cell($w[0], 8, '#', 1, 0, 'C', true);
$pdf->Cell($w[1], 8, utf8_decode('Cédula'), 1, 0, 'C', true);
$pdf->Cell($w[2], 8, utf8_decode('Nombre'), 1, 0, 'C', true);
$pdf->Cell($w[3], 8, utf8_decode('Login'), 1, 0, 'C', true);
$pdf->Cell($w[4], 8, utf8_decode('Clave'), 1, 0, 'C', true);
$pdf->Cell($w[5], 8, utf8_decode('Nivel'), 1, 1, 'C', true);

// Datos con texto negro y centrado
$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(0);
$i = 1;
while ($fila = mysqli_fetch_array($res)) {
    $cedula = utf8_decode(mb_convert_case(mb_convert_encoding($fila["cedula"], 'ISO-8859-1'), MB_CASE_TITLE, 'ISO-8859-1'));
    $nombre = utf8_decode(mb_convert_case(mb_convert_encoding($fila["nombrecompleto"], 'ISO-8859-1'), MB_CASE_TITLE, 'ISO-8859-1'));
    $login  = utf8_decode($fila["login"]);
    $clave  = str_repeat('*', strlen($fila["clave"]));
    $nivel  = utf8_decode(mb_convert_case(mb_convert_encoding($fila["nivel"], 'ISO-8859-1'), MB_CASE_TITLE, 'ISO-8859-1'));

    $pdf->Cell($w[0], 7, $i++, 1, 0, 'C');
    $pdf->Cell($w[1], 7, $cedula, 1, 0, 'C');
    $pdf->Cell($w[2], 7, $nombre, 1, 0, 'C');
    $pdf->Cell($w[3], 7, $login, 1, 0, 'C');
    $pdf->Cell($w[4], 7, $clave, 1, 0, 'C');
    $pdf->Cell($w[5], 7, $nivel, 1, 1, 'C');
}

// Añadir logo centrado abajo del reporte
$logoPath = 'LOGO.png'; // Ruta de tu logo
if (file_exists($logoPath)) {
    $logoWidth = 40; // ancho en mm
    $pageWidth = $pdf->GetPageWidth();
    $x = ($pageWidth - $logoWidth) / 2;
    $y = $pdf->GetY() + 10;
    $pdf->Image($logoPath, $x, $y, $logoWidth);
}

$pdf->Output('reporte_general.pdf', 'I');
?>