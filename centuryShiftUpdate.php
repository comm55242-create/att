<?php
	include('includes/connexion.php');
	include('includes/functions.php');

	$sql = $conn->query("SELECT * FROM vw_CENTURY_NIGHT_STAFFS");
	$result = $sql->fetchAll(PDO::FETCH_ASSOC);
	
	$string = "";
	$string= $string."'".$result[0]['UserCode']."'";

	
	foreach($result as $value){
		$string = $string.","."'".$value['UserCode']."'";
	}

	
	$sq = $conn->query("UPDATE USERINFO SET Shift = 'N' WHERE Name IN (SELECT * FROM vw_CENTURY_DAY_STAFFS)");

	$sq = $conn->query("UPDATE USERINFO SET Shift = 'D' WHERE Name IN ($string)");
	


require 'phpmail/PHPMailerAutoload.php';

require 'vendor/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

$sql = $conn->query("SELECT UserCode, Name, 'NS' As Shift , MachineAlias  from vw_CENTURY_SHIFT_STAFFS where Shift = 'N'");

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet(0);


$sheet->setCellValue('A1', 'STAFF_ID');
$sheet->setCellValue('B1', 'SHIFT');
$sheet->setCellValue('C1', 'NAME');
$sheet->setCellValue('D1', 'MACHINES');

$rowNo = 2;

while($reqq = $sql->fetch()){
	$sheet->setCellValue('A'.$rowNo, $reqq['UserCode']);
	$sheet->setCellValue('B'.$rowNo, $reqq['Name']);
	$sheet->setCellValue('C'.$rowNo, $reqq['Shift']);
	$sheet->setCellValue('D'.$rowNo, $reqq['MachineAlias']);
	$rowNo++;
}


$fileName = 'NIGHT_STAFFS.xls';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="'. urlencode($fileName).'"');
$writer = new Xls($spreadsheet);
ob_end_clean();
ob_start();
$writer->save($fileName);



$ssql = $conn->query("SELECT UserCode, Name, 'DS' As Shift , MachineAlias  from vw_CENTURY_SHIFT_STAFFS where Shift = 'D'");

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet(0);


$sheet->setCellValue('A1', 'STAFF_ID');
$sheet->setCellValue('B1', 'SHIFT');
$sheet->setCellValue('C1', 'NAME');
$sheet->setCellValue('D1', 'MACHINES');

$rowNo = 2;

while($reqqq = $ssql->fetch()){
	$sheet->setCellValue('A'.$rowNo, $reqqq['UserCode']);
	$sheet->setCellValue('B'.$rowNo, $reqqq['Name']);
	$sheet->setCellValue('C'.$rowNo, $reqqq['Shift']);
	$sheet->setCellValue('D'.$rowNo, $reqqq['MachineAlias']);
	$rowNo++;
}

date_default_timezone_set("Africa/Accra");
$datess = date("d-m-Y");
$dates=date("d-m-Y",strtotime($datess."1 days"));

$fileNamee = 'DAY_STAFFS.xls';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="'. urlencode($fileNamee).'"');
$writer = new Xls($spreadsheet);
ob_end_clean();
ob_start();
$writer->save($fileNamee);

$mail = new PHPMailer;
$mail->setFrom('attendance@melcomgroup.com', 'Biometric Shift Mail');
$mail->addAddress("century.maintennace@melcomgroup.com", "");
$mail->addAddress("century-ops@melcomgroup.com", "");
$mail->addAddress("centuryfactory@melcomgroup.com", "");
$mail->addAddress("cent.plant.manager@melcomgroup.com", "");
$mail->addAddress("cent.toolroom@melcomgroup.com", "");
$mail->addAddress("cent-dataentryy@melcomgroup.com", "");
$mail->addAddress("centsales1@melcomgroup.com", "");
$mail->addAddress("century-wh@melcomgroup.com", "");
$mail->AddCC('website2@melcomgroup.com', '');
$mail->AddCC('it@melcomgroup.com', '');


$mail->Subject = 'Century Shift User for the week starting on '.$dates;

$mail->Body = "Attached are the lists of staffs shifts for centuty factory for the week starting on".$dates;
$mail->AddAttachment($fileName, '');
$mail->AddAttachment($fileNamee, '');
$mail->send();
unlink($fileName);
unlink($fileNamee);