<?php
include('../../includes/connexion.php');
include('../../includes/functions.php');


	$machinesList = [];

	date_default_timezone_set("Africa/Accra");
	$savingTime = date("d-m-Y-H-i");
	$savingFolder = "C:\\Users\\Administrator\\Downloads\\".$savingTime."_backup\\";
	mkdir($savingFolder);
	
	
	$from = $_POST['from'];
	
	$newTo = new DateTime($_POST['to']);
	$to = $newTo->format('Y-m-d');
	$to=date("Y-m-d",strtotime($to."1 days"));


$reqMachines = $connbck->query("SELECT MachineAlias FROM Machines WHERE MachineAlias != 'EXTRAMAILS'  ORDER BY MachineAlias DESC");

while ($reqqMachines = $reqMachines->fetch()) {
	array_push($machinesList, $reqqMachines['MachineAlias']);	
}

foreach ($machinesList as $machine) {
	$filenameRaw = $savingFolder.$machine.'.csv';
	
	$header = array('USER ID', 'Name','Date/Time','Device No.', 'Device Name');
      
    $fp = fopen($filenameRaw, 'wb');
    fputcsv($fp, $header, ',');

    
	$sql = $connbck->prepare("SELECT u.USERID, Name, checktime,m.MachineNumber, MachineAlias 
		FROM userinfo u, checkinout c, Machines m 
		WHERE u.USERID = c.USERID 
			AND c.SENSORID = m.MachineNumber 
			AND MachineAlias = ? 
			AND CheckTime >= '$from' 
			AND CheckTime <= '$to'
		 ORDER BY Name, checktime ");
	$sql->execute(array($machine)); //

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

		fputcsv($fp, $line, ',');
		

	}
	fclose($fp);
}


$filenameRawALL = $savingFolder.'ALL.csv';
$fpALL = fopen($filenameRawALL, 'wb');

$headerALL = array('USER ID', 'Name','Date/Time','Device No.', 'Device Name');
fputcsv($fpALL, $headerALL, ',');

$sqlALL = $connbck->query("SELECT u.USERID, Name, checktime,m.MachineNumber, MachineAlias 
		FROM userinfo u, checkinout c, Machines m 
	WHERE u.USERID = c.USERID
		AND c.SENSORID = m.MachineNumber 
 		AND CheckTime >= '$from' 
		AND CheckTime <= '$to'
		ORDER BY Name, checktime ");

while($sqllALL = $sqlALL->fetch()){

		$d = new DateTime($sqllALL['checktime']);
		$dd = $d->format('m/d/y H:i');

		$line = [
      	 	'USER_ID' => strtoupper($sqllALL['USERID']),
      	 	'Name' => strtoupper($sqllALL['Name']),
      	 	'Date' => $dd,
      	 	'DeviceNo' => $sqllALL['MachineNumber'],
      	 	'DeviceName' => $sqllALL['MachineAlias'],
      	 	
      	 ];

		fputcsv($fpALL, $line, ',');
		

	}

fclose($fpALL);



echo 'ok';



