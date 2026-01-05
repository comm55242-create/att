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
<button id='export' style='display:block; margin-bottom: 20px; cursor:pointer'>
	Export in Excel
</button>

<?php
include('includes/connexion.php');
include('includes/functions.php');
	
	$whMachines = ['CWH','CWH-CAS','CW2','CWH2-CAS'];

	$date=date_create(date('Y-m-d'));
    
    $from = date_format($date,"Y-m-d");
    $to = date("Y-m-d");

	// $shopCode = '';
	$staffID = '';
	$specialty = '';
	
	

	if(isset($_POST['staffID'])){
		$staffID = $_POST['staffID'];
		$specialty = $_POST['specialty'];
		$from = $_POST['fromDate'];
		$to = $_POST['toDate'];	
	}

?>

	<form  style='display: none' id='exportForm' method='post' action='postfolder/exportecom.php'>
		<input type="text" id="staffIDA" name="staffID" >
		<input type="text" id='specialtyA' name="specialty">
		<input type="date" id='fromDateA' name="fromDate">
		<input type="date" id='toDateA' name="toDate">
		<input type='submit' value='submit'>
	</form>

<form method='post' action='ecom.php'>
	<input type='search' name='staffID' id='staffID' placeholder="STAFF ID" value="<?= $staffID ?>" oninput="check(this)">

	<input type='search' name='specialty' id='specialty' placeholder="Speciality" value="<?= $specialty ?>" oninput="check(this)">
	<!-- <input type='text' name='shopCode' id='shopCode' placeholder="SHOP CODE" value="<?= $shopCode ?>" oninput="check(this)"> -->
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
        <th id='shopCode'>SHOP CODE</th>
        <th id='speciality'>Speciality</th>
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
	
	$sql = $connbck->prepare("SELECT 
		Name, 
			street, 
			MachineAlias, 
			Title, 
			CONVERT(varchar(30),CheckTime, 103) As theDate, 
			'1' AS lunchtime, 
			MIN(CONVERT(varchar(30), CheckTime, 114)) AS InTime, 
			MAX(CONVERT(varchar(30), CheckTime, 114)) AS OutTime, 
			DATEDIFF(hour, MIN(CheckTime), MAX(CheckTime)) - 1 AS TotalHrs,
			Specialty 

		FROM userinfo u, checkinout c, Machines m 

		WHERE u.USERID = c.USERID 
			AND c.SENSORID = m.MachineNumber
			AND TITLE ='DIG'
			AND Name LIKE ? 
			AND Specialty LIKE ? 
			AND CheckTime >= '$from' 
			AND CheckTime <= '$to'

		GROUP BY Name, street, Title, MachineAlias, CONVERT(varchar(30), CheckTime, 103), Specialty

		ORDER BY Name ");
	$sql->execute(array(/*$shopCode,*/ '%'.$staffID.'%', '%'.$specialty.'%' ));
	
	while($sqll = $sql->fetch()){

	?>
		<tr>
			<td><?= $sqll['Name']; ?></td>
			<td><?= $sqll['street']; ?></td>
			<td><?= $sqll['theDate']; ?></td>
			<td><?= $sqll['InTime']; ?></td>
			<td><?= $sqll['OutTime']; ?></td>
			<td><?= $sqll['MachineAlias']; ?></td>
			<td><?= $sqll['Specialty']; ?></td>
			<td><?= $sqll['TotalHrs']; ?></td>
			
			<?php
        	if(isset($_POST['shopCode']) AND in_array($_POST['shopCode'], $whMachines)){
        		?>
        			<td><?= $sqll['Title']; ?></td>
        		<?php
        	}
        ?>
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
		$('#specialtyA').val($('#specialty').val())
		$('#fromDateA').val($('#fromDate').val())
		$('#toDateA').val($('#toDate').val())
		$('#exportForm').submit()
		
	})

	var check = (e)=>{
		e.value = e.value.trim()
		e.value = e.value.toUpperCase()
	}
</script>


