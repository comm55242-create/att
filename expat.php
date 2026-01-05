<!DOCTYPE html>
<html>
<head>
	<link id="bs-css" href="css/jqD.css" rel="stylesheet">
<style>
	body{

	}
	#table{
		width: 90%;
		margin:auto;
		margin-top:20px;
		border-collapse: collapse;
	}
	th{
		border:1px solid #aaa;
	}
	td{
		border:1px solid #aaa;
	}
	.dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_processing, .dataTables_wrapper .dataTables_paginate{
		margin:20px;
	}
	#table_filter{
		display:none;
	}
	input{
		border: 1px solid black;
    	-webkit-appearance: textfield;
   		padding: 6px 5px 8px;
   		margin-bottom: 10px;
   		width: 140px;
	}
	input[type=date]{
		padding: 4px 5px 6px;
	}
	input[type=submit]{
		border:1px;
		background-color: black;
		color: white;
		font-weight: bold;
		padding:9px 30px;
		width: unset;
	}
	#exportDivDiv a{
		border:2px solid black;
		border-radius:30px;
		color:black;
		text-decoration: none;
		padding:3px 10px;
	}
	#activeLink{
		color:white !important;
		background-color: black !important;
	}
</style>
</head>
<body>
<!-- <button id='export' style='display:block; margin-bottom: 20px; cursor:pointer'>
	Export in Excel
</button> -->

<?php
include('includes/connexion20.php');
include('includes/functions.php');
	
	
	$date=date_create(date('Y-m-d'));
    
    $from = date_format($date,"Y-m-d");
    $to = date("Y-m-d");

	$staffID = '';
	
	

	if(isset($_POST['staffID'])){
		$staffID = $_POST['staffID'];
		$from = $_POST['fromDate'];
		$to = $_POST['toDate'];	
	}

?>

<button id='export' style='display:block; margin-bottom: 10px; cursor:pointer'>
	Export in Excel
</button>
<form  style='display: none' id='exportForm' method='post' action='postfolder/exportExpat.php'>
	<input type="text" id="staffIDA" name="staffID" >
	<input type="text" id='fromDateA' name="fromDate">
	<input type="text" id='toDateA' name="toDate">
	<input type='submit' value='submit'>
</form>


<form method='post' action='expat.php'>
	<input type='text' name='staffID' id='staffID' placeholder="STAFF ID" value="<?= $staffID ?>" oninput="check(this)">
	<div style="display:inline-block;text-align: center;width: max-content">
		<label>From</label><br>
		<input type='date' name='fromDate' id='fromDate' placeholder="Date" value="<?= $from ?>">
	</div>
	<div style="display:inline-block;text-align: center;width: max-content">
		<label>To</label><br>
		<input type='date' name='toDate' id='toDate' placeholder="Date" value="<?= $to ?>">
	</div>
	
	<input type='submit' value='Filter'>
</form>

<table id ='table' >
	<thead>
      <tr>
      	<th id='staffID'>STAFF ID</th>
        <th id='name'>NAME</th>
        <th id='date'>DATE</th>
        <th id='inTime'>In time</th>
        <th id='outTime'>Out time</th>
        <th id='ttHours'>Total Hours</th>
        
       
      </tr>
    </thead>
    <tbody>
	<?php

	date_default_timezone_set("Africa/Accra");
	$datess = date("d-m-Y");
	$dates=date("d-m-Y",strtotime($datess."-1 days"));


	$newTo = new DateTime($to);
	$to = $newTo->format('Y-m-d');
	$to = date("Y-m-d",strtotime($to."1 days"));
	
	$sql = $con->prepare("SELECT     
		LEFT(dbo.Userinfo.Name, 10) AS UserCode,
	 LEFT(dbo.Userinfo.Address, 20) AS name,
	 CONVERT(varchar(30), dbo.Checkinout.CheckTime, 103) AS Dates,
	 MIN(CONVERT(varchar(30),dbo.Checkinout.CheckTime, 114)) AS InTime,
	  MAX(CONVERT(varchar(30), dbo.Checkinout.CheckTime, 114)) AS OutTime,
	   DATEDIFF(hour, MIN(dbo.Checkinout.CheckTime),MAX(dbo.Checkinout.CheckTime)) - 1 AS TotalHrs,
	    LEFT(dbo.FingerClient.ClientName, 10) AS Shop
FROM         
	dbo.Checkinout LEFT JOIN
    dbo.Userinfo ON dbo.Checkinout.Userid = dbo.Userinfo.Userid LEFT JOIN
    dbo.FingerClient ON dbo.Checkinout.Sensorid = dbo.FingerClient.ClientNumber 

		WHERE 
			Sensorid =  97
			AND Name LIKE ? 
			AND CheckTime >= '$from' 
			AND CheckTime <= '$to'

		GROUP BY LEFT(dbo.Userinfo.Name, 10), LEFT(dbo.FingerClient.ClientName, 10),
 		LEFT(dbo.Userinfo.Address, 20), CONVERT(varchar(30), dbo.Checkinout.CheckTime, 103) ");
	$sql->execute(array('%'.$staffID.'%' ));
	
	while($sqll = $sql->fetch()){

	?>
		<tr>
			<td><?= $sqll['UserCode']; ?></td>
			<td><?= $sqll['name']; ?></td>
			<td><?= $sqll['Dates']; ?></td>
			<td><?= $sqll['InTime']; ?></td>
			<td><?= $sqll['OutTime']; ?></td>
			<td><?= $sqll['TotalHrs']; ?></td>
			
		</tr>
	<?php
	}
	?>
    </tbody>
</table>
 
<script type="text/javascript" src='js/jq.js'></script>
<script src="js/jqD.js"></script>
<script>

	jQuery(document).ready(function(){

		var table = $('#table').dataTable({
			"order": [[ 2, "asc" ]],
			// "columnDefs" : [{targets:[2,], type:"date"}],
			"lengthMenu": [[100,200, -1], [100,200, "All"]]
		})

	})


	$('#export').click(function(){
		
		$('#staffIDA').val($('#staffID').val())
		$('#fromDateA').val($('#fromDate').val())
		$('#toDateA').val($('#toDate').val())
		$('#exportForm').submit()
		
	})

	var check = (e)=>{
		e.value = e.value.trim()
		e.value = e.value.toUpperCase()
	}
</script>


