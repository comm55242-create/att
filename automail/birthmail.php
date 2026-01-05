<?php

include('C:\xampp\htdocs\bio\includes/connexion20.php');
include('C:\xampp\htdocs\bio\includes/functions.php');

require 'C:\xampp\htdocs\bio\phpmail/PHPMailerAutoload.php';


$date=date_create(date('Y-m-d'));
$today = date_format($date,"d- F");

$sql = $connn->query("select * from mst_bith_days 
  where Date = DATEPART(DAY,GETDATE()) AND MONTH=MONTH(GETDATE()) AND Status = 'Y' ");
while($sqll = $sql->fetch()){
  
  

  $message  = "Today $today Mr/Ms. ".$sqll['name']." birthday. Kindly send him your best wishes via ".$sqll['email'];

  $to = 'entire-teams@melcomgroup.com';
  $from = 'Birthday@melcomgroup.com';
  $subject = "Birthday Wishes - Mr/Ms. ".$sqll['name'];
  $htmlContent  = $message;
  $fromName = 'HrMail';
  $headers = "From: $fromName"." <".$from.">";

  //boundary 
    $semi_rand = md5(time()); 
    $mime_boundary = "==Multipart_Boundary_x{$semi_rand}x"; 

  //headers for attachment 
    $headers .= "\nMIME-Version: 1.0\n" . "Content-Type: multipart/mixed;\n" . " boundary=\"{$mime_boundary}\""; 

    //multipart boundary 
    $message = "--{$mime_boundary}\n" . "Content-Type: text/html; charset=\"UTF-8\"\n" .
    "Content-Transfer-Encoding: 7bit\n\n" . $htmlContent . "\n\n";



  $message .= "--{$mime_boundary}--";
  $returnpath = "-f" . $from;

  

  $mail = mail($to, $subject, $message, $headers, $returnpath);
 
} 


exit;

// $sql = $connn->query("select * from mst_bith_days 
//   where Date = DATEPART(DAY,GETDATE()) AND MONTH=MONTH(GETDATE()) AND Status = 'Y' ");
// while($sqll = $sql->fetch()){
// 	// $to = 'entire-teams@melcomgroup.com';
//   $to = 'website@melcomgroup.com';

//     $from = 'Birthday@melcomgroup.com';

//     $subject = 'Birthday Wishes - Mr/Ms. '.$sqll['name'];

//     $message  = "Today $today Mr/Ms. ".$sqll['name']." birthday. Kindly send him your best wishes via ".$sqll['email'];
//     if($sqll['Mobile']) $message = $message.". Mobile No. ".$sqll['Mobile'];
    

//     $fromName = 'HrMail';
//     $headers = "From: $fromName"." <".$from.">";
//     $headers .= 'Bcc: website@melcomgroup.com'."\r\n";
//     $mail = mail($to, $subject, $message, $headers );
// } 



