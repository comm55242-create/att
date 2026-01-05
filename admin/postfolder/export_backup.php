<?php
include('../../includes/connexion.php');


	


	$data = [];

	$shopCode = $_POST['shopCode'];
	$from = $_POST['fromDate'];
	


	$newTo = new DateTime($_POST['toDate']);
	$to = $newTo->format('Y-m-d');
	$to=date("Y-m-d",strtotime($to."1 days"));

	if($shopCode == 'UNIV'){
		$sql = $connbck->prepare("SELECT u.USERID, Name, checktime,m.MachineNumber, MachineAlias 
			FROM userinfo u, checkinout c, Machines m 
			WHERE u.USERID = c.USERID 
				AND c.SENSORID = m.MachineNumber
				AND MINZU ='UNI'
				AND CheckTime >= '$from' 
				AND CheckTime <= '$to'
			 ORDER BY Name, checktime ");
	}else{
		$sql = $connbck->prepare("SELECT u.USERID, Name, checktime,m.MachineNumber, MachineAlias 
			FROM userinfo u, checkinout c, Machines m 
			WHERE u.USERID = c.USERID 
				AND c.SENSORID = m.MachineNumber 
				AND MachineAlias = ? 
				AND CheckTime >= '$from' 
				AND CheckTime <= '$to'
			 ORDER BY Name, checktime ");
	}
	$sql->execute(array($shopCode));
    		
    while($sqll = $sql->fetch()){

		$d = new DateTime($sqll['checktime']);
		$dd = $d->format('m/d/y H:i');

		$line = [
      	 	'USER_ID' => strtoupper($sqll['USERID']),
      	 	'Name' => strtoupper($sqll['Name']),
      	 	'Date' => $dd,
      	 	'DeviceNo' => $sqll['MachineNumber'],
      	 	'DeviceName' => $sqll['MachineAlias'],
      	 	
      	 ];

		array_push($data, $line);
		
	}

	header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="'.$shopCode.'.csv"');

    
    $header = array('USER ID', 'Name','Date/Time','Device No.', 'Device Name');
    $fp = fopen('php://output', 'wb');
    fputcsv($fp, $header, ',');
    foreach ($data as $line) {
        fputcsv($fp, $line, ',');
    }
    fclose($fp);


