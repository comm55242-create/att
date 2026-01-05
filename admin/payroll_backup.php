<?php
session_start();
	if(!isset($_SESSION['username'])){
		header('location:login.php');
		exit;
	}
?>
<!DOCTYPE html>
<html>
<head>
	<link href="../css/style.css" rel="stylesheet">
	<link id="bs-css" href="../css/jqD.css" rel="stylesheet">
	<link rel='stylesheet' href='../css/font-awesome/css/font-awesome.min.css'>
<style>
	body{

	}

	#filter{
		margin:30px 0px;
		text-align: center;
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
	input{
		border: 1px solid black;
    	-webkit-appearance: textfield;
   		padding: 6px 5px 8px;
   		margin-bottom: 10px;
   		width: 100%;
	}
	textarea{
		border: 1px solid black;
    	-webkit-appearance: textfield;
   		padding: 6px 5px 8px;
   		margin-bottom: 10px;
   		width: 100%;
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
	#addDiv{
		width: 60%;
		margin: 0px auto 30px;
		

	}
	#addDiv form{
		display:none;
		border-bottom:5px solid #c1bfbf;
		padding-bottom: 20px;
	}
	#addAUser{
		border:1px;
		background-color: black;
		color: white;
		font-weight: bold;
		padding:9px 30px;
		width: unset;
		border-radius:4px;
		cursor:pointer;
	}
	.dayMonth > div{
		width: 50%;
	}

	#updatePopup{
		width: 300px;
		height: 280px;
		background: white;
		z-index:500;
		position: fixed;
		top:calc( 50% - 140px );
		left:calc( 50% - 150px );
		padding:15px;
		border:1px solid black;
		display: none;
		border-radius:2px;
		overflow-y: auto;
	}
	.closeRound{
		background-color:black;
		color:white;
		position: absolute;
		top:2px;
		right: 2px;
		padding:3px 4px 4px 3px;
		border-radius: 30px;
		cursor:pointer;


	}
	#updatePopup form > div{
		display: flex;
		flex-direction: column;
		margin-bottom: 5px;
	}
	.dayMonth{
		display: flex;
		flex-direction: row !important;
	}
</style>
</head>
<body>
<?php
include('../includes/connexion.php');
include('../includes/functions.php');
?>
<header>
</header>
<div id='main'>
<nav>
	<a href='index.php'>Birthday Config</a>
	<a href='bioAutoMail.php'>Bio Mails Config</a>
	<a href='payroll.php'>Payroll</a>
	<a id='actif' href='payroll_backup.php'>Payroll Backup</a>
	<a href='postfolder/logout.php'>Logout</a>

</nav>
<section>
	<?php
		$date=date_create(date('Y-m-d'));
    
	    $from = date_format($date,"Y-m-d");
	    $to = date("Y-m-d");
	?>
	<form  style='display: none' id='exportForm' method='post' action='postfolder/export_backup.php'>
		<input type="text" id='shopCodeA' name="shopCode">
		<input type="date" id='fromDateA' name="fromDate">
		<input type="date" id='toDateA' name="toDate">
		<input type='submit' value='submit'>
	</form>

	
	<div id='filter'>
		<div style="display:inline-block;text-align: center;width: max-content">
		<label>Shop Code</label><br>
		<input type='text' name='shopCode' id='shopCode' placeholder="shop Code" value="">
		</div>
		<div style="display:inline-block;text-align: center;width: max-content">
			<label>From</label><br>
			<input type='date' name='fromDate' id='fromDate' placeholder="Date" value="<?= $from ?>">
		</div>
		<div style="display:inline-block;text-align: center;width: max-content">
			<label>To</label><br>
			<input type='date' name='toDate' id='toDate' placeholder="Date" value="<?= $to ?>">
		</div>
		
		<button id='attBut'>Download Attendance</button>
	</div>
</section>

<script type="text/javascript" src='../js/jq.js'></script>
<script src="../js/jqD.js"></script>
<script>
	$(document).ready(function(){

		var table = $('#table').dataTable()

	})
	var affectedTr;

	
	$('#attBut').click(function(e){
		var from = $('#fromDate').val()
		to = $('#toDate').val()
		shopCode = $('#shopCode').val()
		data = 'from='+from+'&to='+to
		
		
		if(shopCode != ''){
			$('#shopCodeA').val(shopCode)
			$('#fromDateA').val(from)
			$('#toDateA').val(to)
			$('#exportForm').submit()
			return false;
		}
		

		$.ajax({
			url:'postfolder/attDownload_backup.php',
			type:'post',
			data:data,
			dataType:'text',
			success:function(donne,statut){
				console.log(donne)
				if(donne.trim() == 'ok'){
					alert('Download finished')
				}
			}
		})
	})
	
</script>
</body>
</html>