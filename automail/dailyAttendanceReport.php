<?php
include('../includes/connexion.php');
include('../includes/functions.php');


$machinesToEmail = [
	'LFS'=>'',//it-helpdesk@melcomgroup.com,website2@melcomgroup.com
	'IT'=>'',//it-helpdesk@melcomgroup.com,website2@melcomgroup.com
	'ER'=>'',//it-helpdesk@melcomgroup.com,website2@melcomgroup.com
	
];





date_default_timezone_set("Africa/Accra");
$datess = date("d-m-Y");
$dates=date("d-m-Y",strtotime($datess."-1 days"));


$reqMachines = $conn->query("SELECT MachineAlias FROM Machines ");

while ($reqqMachines = $reqMachines->fetch()) {
	
	$sql = $conn->prepare("SELECT Name, street, checktime, MachineAlias FROM userinfo u, checkinout c, Machines m WHERE u.USERID = c.USERID AND c.SENSORID = m.MachineNumber AND MachineAlias = ? AND convert(varchar(30),CheckTime,103) = convert(varchar(30),getdate()-1,103) ORDER BY Name ");
	$sql->execute(array($reqqMachines['MachineAlias']));
	
	$myfileName = $reqqMachines['MachineAlias'].'.txt';
	$myfile = fopen($myfileName,'wb');
	
	$fLine = letter10('EmpCode')." ".letter30('Name')." Date/Time                ".letter10('ShopCode')."\r\n";

	fwrite($myfile, $fLine);

	$sLine = "--------   --------------------------     ----------------------   ----------\r\n";
	fwrite($myfile, $sLine);


	while ($sqll = $sql->fetch()) {

		$line = letter10($sqll['Name'])." ".letter30($sqll['street'])." ".$sqll['checktime']."  ".letter10($sqll['MachineAlias'])."\r\n";
		fwrite($myfile, $line);


	}
	fclose($myfile);

	$to = $machinesToEmail[$reqqMachines['MachineAlias']].',website2@melcomgroup.com, it-helpdesk@melcomgroup.com';

	$from = 'attendance@melcomgroup.com';
	$subject = 'Attendance Report for '.$reqqMachines['MachineAlias'].' on '.$dates;
	$htmlContent  = "Attached are the Attendance report and Customers Mettings report  for ".$dates;
	$fromName = 'Biometric Attendance Report ';
	$headers = "From: $fromName"." <".$from.">";

	//boundary 
	  $semi_rand = md5(time()); 
	  $mime_boundary = "==Multipart_Boundary_x{$semi_rand}x"; 

	//headers for attachment 
	  $headers .= "\nMIME-Version: 1.0\n" . "Content-Type: multipart/mixed;\n" . " boundary=\"{$mime_boundary}\""; 

	  //multipart boundary 
	  $message = "--{$mime_boundary}\n" . "Content-Type: text/html; charset=\"UTF-8\"\n" .
	  "Content-Transfer-Encoding: 7bit\n\n" . $htmlContent . "\n\n";

	  $file = $myfileName;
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
	// echo '<br><br>';
	// echo 
	

}




