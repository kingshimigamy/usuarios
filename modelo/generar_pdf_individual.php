<?php
require_once("fpdf.php");
require_once("conex.php");

if (!isset($_GET["cedula"])) {
    die("❌ No se especificó ninguna cédula.");
}

$cedula = $_GET["cedula"];
$con = conectar();
$sql = "SELECT * FROM usuario WHERE cedula = '$cedula'";
$res = mysqli_query($con, $sql);

if (!$res || mysqli_num_rows($res) == 0) {
    die("❌ Usuario no encontrado.");
}

$row = mysqli_fetch_assoc($res);

// Crear PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetMargins(30, 25, 30);

// Título
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Reporte Individual de Usuario'), 0, 1, 'C');
$pdf->Ln(10);

// Encabezado de la tabla
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(50, 50, 50); // Gris oscuro
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(50, 10, utf8_decode('Campo'), 1, 0, 'C', true);
$pdf->Cell(110, 10, utf8_decode('Valor'), 1, 1, 'C', true);

// Datos
$pdf->SetFont('Arial', '', 12);
$pdf->SetFillColor(245, 245, 245);
$pdf->SetTextColor(0);

$clave_oculta = str_repeat('*', strlen($row["clave"]));
$datos = [
    "Cédula" => $row["cedula"],
    "Nombre" => $row["nombrecompleto"],
    "Login" => $row["login"],
    "Clave" => $clave_oculta,
    "Nivel" => $row["nivel"]
];

$fill = false;
foreach ($datos as $campo => $valor) {
    $pdf->Cell(50, 10, utf8_decode($campo), 1, 0, 'C', $fill);  // Centrado
    $pdf->Cell(110, 10, utf8_decode($valor), 1, 1, 'C', $fill); // Centrado
    $fill = !$fill;
}

$pdf->Ln(10); // Espacio antes del logo

// Insertar logo centrado abajo
$anchoLogo = 50;
$posX = ($pdf->GetPageWidth() - $anchoLogo) / 2;
$pdf->Image('LOGO.png', $posX, $pdf->GetY(), $anchoLogo);

$pdf->Output("reporte_individual_$cedula.pdf", 'I');
?>