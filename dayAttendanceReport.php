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

	$shopCode = '';
	$staffID = '';
	
	if(isset($_COOKIE['shopCode'])) $shopCode = htmlspecialchars($_COOKIE['shopCode']);

	if(isset($_POST['staffID'])){
		$shopCode = $_POST['shopCode'];
		$staffID = $_POST['staffID'];
		$from = $_POST['fromDate'];
		$to = $_POST['toDate'];

		$cookieTime = time() + 60 * 3660;
		setcookie('shopCode',htmlspecialchars($_POST['shopCode']), $cookieTime, '/bio/');

	}


?>

	<form  style='display: none' id='exportForm' method='post' action='postfolder/export.php'>
		<input type="text" id="staffIDA" name="staffID" >
		<input type="text" id='shopCodeA' name="shopCode">
		<input type="date" id='fromDateA' name="fromDate">
		<input type="date" id='toDateA' name="toDate">
		<input type='submit' value='submit'>
	</form>

<form method='post' action='dayAttendanceReport.php'>
	<input type='text' name='staffID' id='staffID' placeholder="STAFF ID" value="<?= $staffID ?>" oninput="check(this)">
	<input type='text' name='shopCode' id='shopCode' placeholder="SHOP CODE" value="<?= $shopCode ?>" oninput="check(this)">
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
        <th id='ttHours'>Total Hours</th>
        <?php
        	if(isset($_POST['shopCode']) AND in_array($_POST['shopCode'], $whMachines)){
        		?>
        			<th id='title'>TITLE</th>
        		<?php
        	}
        ?>
       
      </tr>
    </thead>
    <tbody>
	<?php

	date_default_timezone_set("Africa/Accra");
	$datess = date("d-m-Y");
	$dates=date("d-m-Y",strtotime($datess."-1 days"));

	// $newFrom = new DateTime($from);
	// $from = $newFrom->format('d/m/Y');

	// $newTo = new DateTime($to);
	// $to = $newTo->format('d/m/Y');

	$newTo = new DateTime($_POST['to']);
	$to = $newTo->format('Y-m-d');
	$to = date("Y-m-d",strtotime($to."1 days"));
	echo 'aaa';
	echo $from;
	echo $to;
	
	$sql = $conn->prepare("SELECT 
		Name, street, MachineAlias, Title, CONVERT(varchar(30),CheckTime, 103) As theDate, '1' AS lunchtime, MIN(CONVERT(varchar(30), CheckTime, 114)) AS InTime, MAX(CONVERT(varchar(30), CheckTime, 114)) AS OutTime, DATEDIFF(hour, MIN(CheckTime), MAX(CheckTime)) - 1 AS TotalHrs  

		FROM userinfo u, checkinout c, Machines m 

		WHERE u.USERID = c.USERID 
			AND c.SENSORID = m.MachineNumber 
			AND MachineAlias = ? 
			AND Name LIKE ? 
			AND CheckTime >= '$from' 
			AND CheckTime <= '$to'

		GROUP BY Name, street, Title, MachineAlias, CONVERT(varchar(30), CheckTime, 103)

		ORDER BY Name ");
	$sql->execute(array($shopCode, '%'.$staffID.'%' ));
	
	while($sqll = $sql->fetch()){
	?>
		<tr>
			<td><?= $sqll['Name']; ?></td>
			<td><?= $sqll['street']; ?></td>
			<td><?= $sqll['theDate']; ?></td>
			<td><?= $sqll['InTime']; ?></td>
			<td><?= $sqll['OutTime']; ?></td>
			<td><?= $sqll['MachineAlias']; ?></td>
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
	$(document).ready(function(){

		var table = $('#table').dataTable()

	})

	$('#export').click(function(){
		
		$('#staffIDA').val($('#staffID').val())
		$('#shopCodeA').val($('#shopCode').val())
		$('#fromDateA').val($('#fromDate').val())
		$('#toDateA').val($('#toDateA').val())

		$('#exportForm').submit()
		
	})

	var check = (e)=>{
		e.value = e.value.trim()
		e.value = e.value.toUpperCase()
	}
</script>
</body>
</html>


