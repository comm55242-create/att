<?php
include('includes/connexion.php');
include('includes/functions.php');

require 'phpmail/PHPMailerAutoload.php';


$machinesToEmail = [];

$sql = $conn->query("SELECT email from Machines 
	WHERE MachineAlias = 'EXTRAMAILS' ");		
$sqll = $sql->fetch();
$ar = explode(',', $sqll['email']);


date_default_timezone_set("Africa/Accra");
$datess = date("d-m-Y");
$dates=date("d-m-Y",strtotime($datess."-1 days"));
$date2=date("d/m/Y",strtotime($datess."-1 days"));


// $reqMachines = $conn->query("SELECT email, MachineAlias FROM Machines WHERE MachineAlias != 'EXTRAMAILS'  ");

// while ($reqqMachines = $reqMachines->fetch()) {
	

// 	$sql = $conn->prepare("SELECT Name, street, checktime, MachineAlias, email FROM userinfo u, checkinout c, Machines m WHERE u.USERID = c.USERID AND c.SENSORID = m.MachineNumber AND MachineAlias = ? AND convert(varchar(30),CheckTime,103) = convert(varchar(30),getdate()-1,103) ORDER BY Name ");
// 	$sql->execute(array($reqqMachines['MachineAlias']));
	
// 	$myfileName = $reqqMachines['MachineAlias'].'.txt';
// 	$myfile = fopen($myfileName,'wb');
	
// 	$fLine = letter10('EmpCode')." ".letter30('Name')." Date/Time                ".letter10('ShopCode')."\r\n";

// 	fwrite($myfile, $fLine);

// 	$sLine = "--------   --------------------------     ----------------------   ----------\r\n";
// 	fwrite($myfile, $sLine);


// 	while ($sqll = $sql->fetch()) {

// 		$line = letter10($sqll['Name'])." ".letter30($sqll['street'])." ".$sqll['checktime']."  ".letter10($sqll['MachineAlias'])."\r\n";
// 		fwrite($myfile, $line);


// 	}
// 	fclose($myfile);

// 	// $to = $reqqMachines['email'];
	

// 	$mail = new PHPMailer;
// 	$mail->setFrom('attendance@melcomgroup.com', 'Biometric Attendance Report');
	
// 	if(strpos($reqqMachines['email'], ',') === false){
// 		$mail->addAddress($reqqMachines['email'], "");
// 	}else{
// 		$arr = explode(',', $reqqMachines['email']);
// 		foreach ($arr as $value) {
// 			$mail->addAddress($value, "");
// 		}
// 	} 
// 	foreach ($ar as $value) {
// 		$mail->AddCC($value, '');
// 	}

// 	$mail->Subject = 'Attendance Report for '.$reqqMachines['MachineAlias'].' on '.$dates;

// 	$mail->Body = "Attached are the Attendance report and Customers Mettings report  for ".$dates;
// 	$mail->AddAttachment($myfileName, '');
// 	$mail->send();
// 	unlink($myfileName);

// }


$sql = $connbck->prepare("SELECT     uT.Name AS UserCode, uT.street AS Name, tT.theDate, MAX(tT.InTime) AS Intime, MAX(tT.OutTime) AS Outtime, MAX(tT.LunchIn) AS Lunchin, MAX(tT.LunchOut) AS Lunchout, MAX(tT.TotalHrs) 
                      AS ttHours, M.MachineAlias AS Shop, uT.Specialty, uT.Shift
FROM         (SELECT     USERID, CONVERT(varchar(30), CHECKTIME, 103) AS theDate, MIN(CONVERT(varchar(30), CHECKTIME, 114)) AS InTime, MAX(CONVERT(varchar(30), CHECKTIME, 114)) AS OutTime, 
                                              '0' AS LunchIn, '0' AS LunchOut, DATEDIFF(hour, MIN(CHECKTIME), MAX(CHECKTIME)) - 1 AS TotalHrs, SENSORID
                       FROM          dbo.CHECKINOUT AS c
                       WHERE (CHECKTIME >= DATEADD(MONTH, - 1, GETDATE())) AND (SENSORID IN (35, 58, 56, 67, 153, 351, 1162, 1163, 1185))
							
                       GROUP BY USERID, CONVERT(varchar(30), CHECKTIME, 103), SENSORID
                       UNION ALL
                       SELECT     USERID, CONVERT(varchar(30), CHECKTIME, 103) AS theDate, '0' AS InTime, '0' AS OutTime, MIN(CONVERT(varchar(30), CHECKTIME, 114)) AS LunchIn, MAX(CONVERT(varchar(30), 
                                             CHECKTIME, 114)) AS LunchOut, DATEDIFF(hour, MIN(CHECKTIME), MAX(CHECKTIME)) - 1 AS TotalHrs, SENSORID
                       FROM         dbo.CHECKINOUT AS c
                       WHERE     (CHECKTIME >= DATEADD(MONTH, - 1, GETDATE())) AND (SENSORID IN (35, 58, 56, 67, 153, 351, 1162, 1163, 1185)) AND (DATEPART(hour, CHECKTIME) >= '12') AND (DATEPART(hour, 
                                             CHECKTIME) <= '15')
                       GROUP BY USERID, CONVERT(varchar(30), CHECKTIME, 103), SENSORID) AS tT LEFT OUTER JOIN
                      dbo.USERINFO AS uT ON tT.USERID = uT.USERID LEFT OUTER JOIN
                      dbo.Machines AS M ON tT.SENSORID = M.MachineNumber
                      WHERE uT.Name LIKE 'EX%'
                      AND tT.theDate = '".$date2."'
GROUP BY tT.theDate, uT.Name, uT.street, M.MachineAlias, uT.Specialty, uT.Shift");
$sql->execute();

$ExData = [];
while ($sqll = $sql->fetch()) {
	// print_r($sqll);
	// echo '<br><br>';
	$line = [
	    'UserCode' => $sqll['UserCode'],
	    'Name' => $sqll['Name'],
	    'Date' => $sqll['theDate'],
	    'Intime' => $sqll['Intime'],
	    'Outtime' => $sqll['Outtime'],
	    'Lunchin' => $sqll['Lunchin'],
	    'Lunchout' => $sqll['Lunchout'],
	    'ttHours' => $sqll['ttHours'],
	    'Shop' => $sqll['Shop'],


	];
	array_push($ExData,$line);
}

$header = array('Emp ID', 'Name','Date','Intime', 'Outtime', 'Lunchin', 'Lunchout', 'ttHours', "Machine" );  
$fileName = 'Expat_attendance.csv';
$fp = fopen($fileName, 'wb');
fputcsv($fp, $header, ',');
foreach ($ExData as $line) {
  fputcsv($fp, $line, ',');
}
fclose($fp);

$to = 'temacwh2@melcomgroup.com, website2@melcomgroup.com, mis@melcomgroup.com';
$from = 'attendance@melcomgroup.com';
$subject = "Attached is the expat attendance for ".$date2;
$htmlContent  = "Attached are the expat attendance for ".$date2;
$fromName = 'Biometric Attendance Report';
$headers = "From: $fromName"." <".$from.">";

//boundary 
  $semi_rand = md5(time()); 
  $mime_boundary = "==Multipart_Boundary_x{$semi_rand}x"; 

//headers for attachment 
  $headers .= "\nMIME-Version: 1.0\n" . "Content-Type: multipart/mixed;\n" . " boundary=\"{$mime_boundary}\""; 

  //multipart boundary 
  $message = "--{$mime_boundary}\n" . "Content-Type: text/html; charset=\"UTF-8\"\n" .
  "Content-Transfer-Encoding: 7bit\n\n" . $htmlContent . "\n\n";

$file = $fileName;
	if(is_file($file)){
	    $message .= "--{$mime_boundary}\n";
	    $fp =    @fopen($file,"rb");
	    $data =  @fread($fp,filesize($file));

	    @fclose($fp);
	    $data = chunk_split(base64_encode($data));
	    $message .= "Content-Type: application/octet-stream; name=\"".basename($file)."\"\n" . 
	    "Content-Description: ".basename($file)."\n" .
	    "Content-Disposition: attachment;\n" . " filename=\"".basename($file)."\"; size=".filesize($file).";\n" . 
	    "Content-Transfer-Encoding: base64\n\n" . $data . "\n\n";
	 }
unlink($file);

$message .= "--{$mime_boundary}--";
$returnpath = "-f" . $from;

$mail = mail($to, $subject, $message, $headers, $returnpath);






