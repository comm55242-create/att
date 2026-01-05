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
	select{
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
	.radio input{
		width:unset;
	}
</style>
</head>
<body>
<button id='export' style='display:block; margin-bottom: 20px; cursor:pointer'>
	Export in Excel
</button>

<?php

include('includes/functions.php');

	$s = [
		'' => '',
		'N' => 'NIGHT',
		'D' => 'DAY'
	];
	
	$shopList = ['CWH', 'CWH1','CWH1-CAS', 'CWH-CAS', 'CWH2', 'CWH2-CAS','CWH3', 'CWH3-CAS', 'TRPT', 'CWH-OFFICE', 'CWH-ES'];
	date_default_timezone_set("Africa/Accra");
	$datess = date("d-m-Y");
	$dates=date("d/m/Y",strtotime($datess."-1 days"));
	
    
    $theDate = $dates;
	$shopCode = 'CWH';
	$staffID = '';
	$shift = 'D';
	

	if(isset($_POST['staffID'])){
		$shopCode = $_POST['shopCode'];
		$staffID = $_POST['staffID'];
		$theDate = $_POST['theDate'];

		$shift =  $_POST['shift'];
	}
	
	
?>

	<form  style='display: none' id='exportForm' method='post' action='postfolder/exportCWH.php'>
		<input type="text" id="staffIDA" name="staffID" >
		<input type="text" id='shopCodeA' name="shopCode">
		<input type="text" id='theDateA' name="theDate">
		<input type="text" id='shiftA' name="shift">
		<input type='submit' value='submit'>
	</form>

<form method='post' action='cwh.php'>
	<input type='text' name='staffID' id='staffID' placeholder="STAFF ID" value="<?= $staffID ?>" oninput="check(this)">
	<select name='shopCode' id='shopCode'>
		<?php
			foreach( $shopList as $shop){
				$selected = '';
					if($shopCode == $shop) $selected = 'selected';
				?>
				<option <?= $selected ?>><?= $shop ?></option>
			<?php }

		?>
	</select>
	<div style="display:inline-block;text-align: center;width: max-content">
		<label>Date</label><br>
		<input type='text' name='theDate' id='theDate' placeholder="Date" value="<?= $theDate ?>">
	</div>
	<div class='radio' style="display:inline-block;text-align: center;width: max-content">
		<label>Shift</label><br>

		<select name='shift' id='shift'>
			<option value='D' <?php if($shift == 'D'){echo 'selected';} ?> >Day</option>
			<option value='N' <?php if($shift == 'N'){echo 'selected';} ?> >Night</option>
		</select> 
		
		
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
        <th id='lunchIn'>Lunch Out</th>
        <th id='lunchOut'>Lunch In</th>
        <th id='ttHours'>Total Hours</th>
        <th id='shopCode'>Machines</th>
        <th id='Shift'>Shift</th>
        <th id='Dept'>Dept</th>
       
      </tr>
    </thead>
    <tbody>
	<?php
	
if($shift == 'D'){
		if($shopCode == 'CWH-ES'){
			include('includes/connexion20.php');
			$sql = $con->prepare("SELECT * FROM vw_Row_att_dat_WH_SEC_DAY 
			WHERE Shop = ? AND UserCode LIKE ? AND theDate LIKE ?");
		}else{
			include('includes/connexion.php');
			$sql = $connbck->prepare("SELECT * FROM vw_WAREHOUSE 
			WHERE Shop = ? AND UserCode LIKE ? AND theDate LIKE ?");
		}
}
else{
		if($shopCode == 'CWH-ES'){
			include('includes/connexion20.php');
			$sql = $con->prepare("SELECT * FROM vw_Row_att_dat_WAREHOUSE_SECURITY 
			WHERE Shop = ? AND UserCode LIKE ? AND theDate LIKE ?");
		}else{
			include('includes/connexion.php');
			$sql = $connbck->prepare("SELECT * FROM vw_WAREHOUSE_NIGHT 
			WHERE Shop = ? AND UserCode LIKE ? AND theDate LIKE ?");
		}
		
	}

	
	$sql->execute(array($shopCode, '%'.$staffID.'%', '%'.$theDate.'%' ));
	
	while($sqll = $sql->fetch()){
		
	?>
	
		<tr>
			<td><?= $sqll['UserCode']; ?></td>
			<td><?= $sqll['Name']; ?></td>
			<td><?= $sqll['theDate']; ?></td>
			<td><?= $sqll['Intime']; ?></td>
			<td><?= $sqll['Outtime']; ?></td>
			<td><?= $sqll['Lunchin']; ?></td>
			<td><?= $sqll['Lunchout']; ?></td>
			<td><?= $sqll['ttHours']; ?></td>
			<td><?= $sqll['Shop']; ?></td>
			<td><?= $s[$sqll['Shift']]; ?></td>
			<td><?= $sqll['Specialty']; ?></td>
		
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

		var table = $('#table').dataTable( {
	        "lengthMenu": [[10, 100,200, -1], [10, 100,200, "All"]]
	    } );
	})

	$('#export').click(function(){
		
		$('#staffIDA').val($('#staffID').val())
		$('#shopCodeA').val($('#shopCode').val())
		$('#theDateA').val($('#theDate').val())
		$('#shiftA').val($('#shift').val())
		$('#exportForm').submit()
		
	})

	var check = (e)=>{
		e.value = e.value.trim()
		e.value = e.value.toUpperCase()
	}
</script>


