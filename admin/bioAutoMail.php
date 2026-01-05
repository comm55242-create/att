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
	<a id='actif' href='bioAutoMail.php'>Bio Mails Config</a>
	<a href='payroll.php'>Payroll</a>
	<a href='postfolder/logout.php'>Logout</a>

</nav>
<section>

	<table id ='table' >
		<thead>
	      <tr>
	      	<th id='name'>Shop Code</th>
	      	<th id='email'>Email</th>
	      	
	        <th id='action'>Actions</th>
	       
	       </tr>
    	</thead>
	    
	    <tbody>
		<?php

			$sql = $conn->query("SELECT MachineAlias, email from Machines ");
			while($sqll = $sql->fetch()){
				?>
				<tr>
					<td class='shopCode'><?= $sqll['MachineAlias']; ?></td>
					<td class='email'><?= $sqll['email']; ?></td>
					<td>
						<button class='edit'>Edit</button>
						<!-- <button class='delete'>Delete</button> -->
					</td>
				</tr>
			<?php
			}

		?>

	    </tbody>
	</table>
</section>
<div id='updatePopup'>
	<i class='closeRound fa fa-remove'></i>
	<h3>Update informations</h3>
	<form id='updateForm'>
		<input type='hidden' name='updateEmail' id='updateHidden' >
		<div>
			<label for='codeInput'>Shop Code</label>
			<input type="text" name='shopCode' id='codeInput' >
		</div>
		<div>
			<label for='emailInput'>Email</label>
			<textarea name='email' id='emailInput' ></textarea>
		</div>
		
		<input type='submit' value='Update'>
	</form>
</div>
<script type="text/javascript" src='../js/jq.js'></script>
<script src="../js/jqD.js"></script>
<script>
	$(document).ready(function(){

		var table = $('#table').dataTable()

	})
	var affectedTr;

	$('.edit').click(function(){
		affectedTr = $(this).parent('td').parent('tr')
		shopCode = affectedTr.children('.shopCode').text()
		email = affectedTr.children('.email').text()
		

		$('#codeInput').val(shopCode)
		$('#emailInput').val(email)
		
		$('#updateHidden').val(shopCode)
		$('#updatePopup').show(200)

	})
	$('#updateForm').submit(function(e){
		e.preventDefault()
		var data = $(this).serialize()
		d = new FormData($(this)[0])

		$.ajax({
			url:'postfolder/ajaxpost.php',
			type:'post',
			data:data,
			dataType:'text',
			success:function(donne,statut){
				if(donne.trim() == 'ok'){
					affectedTr.children('.shopCode').text(d.get('shopCode'))
					affectedTr.children('.email').text(d.get('email'))
					
					$('#updatePopup').slideUp(300)
				}
				console.log(donne)
			}
		})
	})
	$('.closeRound').click(function(){
		$(this).parent().hide()
		affectedTr = null;
	})
</script>
</body>
</html>