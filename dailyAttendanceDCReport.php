<?php
include('includes/connexion.php');

require 'vendor/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

date_default_timezone_set("Africa/Accra");
$datess = date("d-m-Y");
$dates=date("d/m/Y",strtotime($datess."-1 days"));



$shopList = ['CWH1', 'CWH-CAS', 'CWH2', 'CWH2-CAS', 'TRPT', 'CWH-OFFICE', 'CWH-ES'];

		$data = [];
			$s = [
				'' => '',
				'N' => 'NIGHT',
				'D' => 'DAY'
			];

		// $shopCode = '';
		// $staffID = '';
		$theDate = $dates;
		// $shift =  'D';

		// $sql = $conn->prepare("SELECT * FROM vw_WAREHOUSE 
		// 		WHERE Shop = ? AND UserCode LIKE ? AND theDate LIKE ?");
		// $sql->execute(array($shopCode, '%'.$staffID.'%', '%'.$theDate.'%' ));


foreach ($shopList as $val) {

	// $shopCode = $val;	
	$sql = $conn->prepare("SELECT * FROM vw_WAREHOUSE 
				WHERE Shop = ?  AND theDate LIKE ?"); //AND UserCode LIKE ?
	$sql->execute(array($val, '%'.$staffID.'%', '%'.$theDate.'%' ));

	while($reqq = $sql->fetch()){


		$STAFF_ID = $reqq['UserCode'];
		$NAME = $reqq['Name'];
		$DATE = $reqq['theDate'];
		$IN_TIME = $reqq['Intime'];
		$OUT_TIME = $reqq['Outtime'];
		$LUNCH_IN_TIME = $reqq['Lunchin'];
		$LUNCH_OUT_TIME = $reqq['Lunchout'];
		$SHOP_CODE = $reqq['Shop'];
		$TOTAL_HOURS = $reqq['ttHours'];
		$SHIFT =  $s[$reqq['Shift']];
		$DEPT = $reqq['Specialty'];

		$line = [
			'STAFF_ID'	=> $STAFF_ID,
			'NAME'	=> $NAME,
			'DATE'	=> $DATE,
			'IN_TIME'	=> $IN_TIME,
			'OUT_TIME'	=> $OUT_TIME,
			'LUNCHIN_TIME'	=> $LUNCH_IN_TIME,
			'LUNCHOUT_TIME'	=> $LUNCH_OUT_TIME,
			'SHOP_CODE' => $SHOP_CODE,
			'TOTAL_HOURS' => $TOTAL_HOURS,
			'SHIFT' => $SHIFT,
			'DEPT' => $DEPT
		];
		array_push($data, $line);
	}

		
	$spreadsheet = new Spreadsheet();
	$sheet = $spreadsheet->getActiveSheet(0);


	$sheet->setCellValue('A1', 'STAFF_ID');
	$sheet->setCellValue('B1', 'NAME');
	$sheet->setCellValue('C1', 'DATE');
	$sheet->setCellValue('D1', 'IN_TIME');
	$sheet->setCellValue('E1', 'OUT_TIME');
	$sheet->setCellValue('F1', 'LUNCH_OUT');
	$sheet->setCellValue('G1', 'LUNCH_IN');
	$sheet->setCellValue('H1', 'SHOP_CODE');
	$sheet->setCellValue('I1', 'TOTAL_HOURS');
	$sheet->setCellValue('J1', 'SHIFT');
	$sheet->setCellValue('K1', 'DEPT');

	$rowNo = 2;

		foreach ($data as $row) {

			$sheet->setCellValue('A'.$rowNo, $row['STAFF_ID']);
			$sheet->setCellValue('B'.$rowNo, $row['NAME']);
			$sheet->setCellValue('C'.$rowNo, $row['DATE']);
			$sheet->setCellValue('D'.$rowNo, $row['IN_TIME']);
			$sheet->setCellValue('E'.$rowNo, $row['OUT_TIME']);
			$sheet->setCellValue('F'.$rowNo, $row['LUNCHIN_TIME']);
			$sheet->setCellValue('G'.$rowNo, $row['LUNCHOUT_TIME']);
			$sheet->setCellValue('H'.$rowNo, $row['SHOP_CODE']);
			$sheet->setCellValue('I'.$rowNo, $row['TOTAL_HOURS']);
			$sheet->setCellValue('J'.$rowNo, $row['SHIFT']);
			$sheet->setCellValue('K'.$rowNo, $row['DEPT']);
			
			

			$rowNo++;
		}


	$fileName = $val.'-firstShift.xls';
	header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
	header('Content-Disposition: attachment; filename="'. urlencode($fileName).'"');
	$writer = new Xls($spreadsheet);
	ob_end_clean();
	ob_start();
	$writer->save('d/'.$fileName);
}
    		
//     	if($shift == 'D'){
// 			if($shopCode == 'CWH-ES'){
// 				$sql = $con->prepare("SELECT * FROM vw_Row_att_dat_WH_SEC_DAY 
// 				WHERE Shop = ? AND UserCode LIKE ? AND theDate LIKE ?");
// 			}else{
// 				$sql = $conn->prepare("SELECT * FROM vw_WAREHOUSE 
// 				WHERE Shop = ? AND UserCode LIKE ? AND theDate LIKE ?");
// 			}
// 		}
// 		else{
// 			if($shopCode == 'CWH-ES'){
// 				$sql = $con->prepare("SELECT * FROM vw_Row_att_dat_WAREHOUSE_SECURITY 
// 				WHERE Shop = ? AND UserCode LIKE ? AND theDate LIKE ?");
// 			}else{
// 				$sql = $conn->prepare("SELECT * FROM vw_WAREHOUSE_NIGHT 
// 				WHERE Shop = ? AND UserCode LIKE ? AND theDate LIKE ?");
// 			}
		
// 		}
// 			

// while($reqq = $sql->fetch()){


// 	$STAFF_ID = $reqq['UserCode'];
// 	$NAME = $reqq['Name'];
// 	$DATE = $reqq['theDate'];
// 	$IN_TIME = $reqq['Intime'];
// 	$OUT_TIME = $reqq['Outtime'];
// 	$LUNCH_IN_TIME = $reqq['Lunchin'];
// 	$LUNCH_OUT_TIME = $reqq['Lunchout'];
// 	$SHOP_CODE = $reqq['Shop'];
// 	$TOTAL_HOURS = $reqq['ttHours'];
// 	$SHIFT =  $s[$reqq['Shift']];
// 	$DEPT = $reqq['Specialty'];

// 	$line = [
// 		'STAFF_ID'	=> $STAFF_ID,
// 		'NAME'	=> $NAME,
// 		'DATE'	=> $DATE,
// 		'IN_TIME'	=> $IN_TIME,
// 		'OUT_TIME'	=> $OUT_TIME,
// 		'LUNCHIN_TIME'	=> $LUNCH_IN_TIME,
// 		'LUNCHOUT_TIME'	=> $LUNCH_OUT_TIME,
// 		'SHOP_CODE' => $SHOP_CODE,
// 		'TOTAL_HOURS' => $TOTAL_HOURS,
// 		'SHIFT' => $SHIFT,
// 		'DEPT' => $DEPT
// 	];
// 	array_push($data, $line);
// }

	
// $spreadsheet = new Spreadsheet();
// $sheet = $spreadsheet->getActiveSheet(0);


// $sheet->setCellValue('A1', 'STAFF_ID');
// $sheet->setCellValue('B1', 'NAME');
// $sheet->setCellValue('C1', 'DATE');
// $sheet->setCellValue('D1', 'IN_TIME');
// $sheet->setCellValue('E1', 'OUT_TIME');
// $sheet->setCellValue('F1', 'LUNCH_OUT');
// $sheet->setCellValue('G1', 'LUNCH_IN');
// $sheet->setCellValue('H1', 'SHOP_CODE');
// $sheet->setCellValue('I1', 'TOTAL_HOURS');
// $sheet->setCellValue('J1', 'SHIFT');
// $sheet->setCellValue('K1', 'DEPT');

// $rowNo = 2;

// 	foreach ($data as $row) {

// 		$sheet->setCellValue('A'.$rowNo, $row['STAFF_ID']);
// 		$sheet->setCellValue('B'.$rowNo, $row['NAME']);
// 		$sheet->setCellValue('C'.$rowNo, $row['DATE']);
// 		$sheet->setCellValue('D'.$rowNo, $row['IN_TIME']);
// 		$sheet->setCellValue('E'.$rowNo, $row['OUT_TIME']);
// 		$sheet->setCellValue('F'.$rowNo, $row['LUNCHIN_TIME']);
// 		$sheet->setCellValue('G'.$rowNo, $row['LUNCHOUT_TIME']);
// 		$sheet->setCellValue('H'.$rowNo, $row['SHOP_CODE']);
// 		$sheet->setCellValue('I'.$rowNo, $row['TOTAL_HOURS']);
// 		$sheet->setCellValue('J'.$rowNo, $row['SHIFT']);
// 		$sheet->setCellValue('K'.$rowNo, $row['DEPT']);
		
		

// 		$rowNo++;
// 	}


// $fileName = $shopCode.'.xls';
// header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
// header('Content-Disposition: attachment; filename="'. urlencode($fileName).'"');
// $writer = new Xls($spreadsheet);
// ob_end_clean();
// ob_start();
// $writer->save('d/'.$fileName);
//php://output

		