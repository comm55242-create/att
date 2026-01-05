<?php
include('../../includes/connexion20.php');

	$data = [];
			$sql = $connn->query("SELECT * from mst_bith_days ");
    while($sqll = $sql->fetch()){

		
		$line = [
      	 	'Name' => $sqll['name'],
      	 	'Email' => $sqll['email'],
      	 	'Date' => $sqll['Date'],
      	 	'Month' => $sqll['Month'],
      	 	'Mobile' => $sqll['Mobile'],
      	 	'status' => $sqll['Status']
      	 ];

		array_push($data, $line);
		
	}

	header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename=birthdayUsersList.csv');

    
    $header = array('Name', 'Email','Date','Month', 'mobile', 'Status');
    $fp = fopen('php://output', 'wb');
    fputcsv($fp, $header, ',');
    foreach ($data as $line) {
        fputcsv($fp, $line, ',');
    }
    fclose($fp);


