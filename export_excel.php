<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$usuarios = [
    ["id" => 1, "nombre" => "Juan", "email" => "juan@mail.com", "salario" => 500],
    ["id" => 2, "nombre" => "Ana", "email" => "ana@mail.com", "salario" => 700],
    ["id" => 3, "nombre" => "Luis", "email" => "luis@mail.com", "salario" => 900],
];

$spreadsheet = new Spreadsheet();

$sheet = $spreadsheet->getActiveSheet();
$headers = ['ID', 'Nombre', 'Email', 'Salario'];
$sheet->fromArray($headers, null, 'A1');
$sheet->getStyle('A1:D1')->getFont()->setBold(true);
$row = 2;

foreach ($usuarios as $usuario) {
    $sheet->setCellValue("A{$row}", $usuario['id']);
    $sheet->setCellValue("B{$row}", $usuario['nombre']);
    $sheet->setCellValue("C{$row}", $usuario['email']);
    $sheet->setCellValue("D{$row}", $usuario['salario']);
    $row++;
}

foreach (range('A', 'D') as $col) {
    $sheet->getColumnDimension($col)->setAutosize(true);
}

$sheet->setAutoFilter('A1:D1');

$sheet->getProtection()->setPassword('1234');
$sheet->getProtection()->setSheet(true);

$writer = new Xlsx($spreadsheet);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="usuarios.xlsx');
header('Cache-Control: max-age=0');

if(ob_get_length()){
    ob_end_clean();
}

$writer->save('php://output');

exit;
?>