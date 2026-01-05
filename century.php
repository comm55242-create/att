<!DOCTYPE html>
<html>
<head>
	<link id="bs-css" href="css/jqD.css" rel="stylesheet">
<style>


	*{
		box-sizing: border-box;
	}
	html{
		height: 100%;
	}
	body{
		
	}
	#head{
		display: flex;
		justify-content: space-between;
		margin-bottom: 20px;
	}
	#editButton{
		padding: 7px 30px;
		background-color: primary;
		background-color: #0572CE;
	    border: 0;
	    color: white;
	    border-radius: 5px;
	    cursor: pointer;
	}
	#editButton:active{
		transform: scale(1.01);
	}


	#editDiv{
		margin: auto;
		margin-bottom: 50px;
		width: 60%;
		padding: 10px;
		border: 1px solid #80808080;
		display: none;
	}
	#editDiv form{
		box-sizing: border-box;
		position: relative;
	}
	#edit label{
		display:block;
		font-weight: bold;
		margin-bottom: 5px;
	}
	#editDiv input{
		width:100%;
		padding: 10px;
		font-weight: bold;
		border:0px;
		border:1px solid black;
	}
	#hideshow{
		display:block;
		text-align: right;
		margin: 10px;
		font-size: 18px;
	}
	#hideshow label{
		display:unset;

	}
	#hideshow input{
		width: unset;
	}
	#editForm input[type=submit]{
		width:50%;
		margin:30px auto;
		display: block;
		background-color: black;
		border:0;
		transition: .3s;
		cursor:pointer;
		color:white;
	}
	#editForm input[type=submit]:hover{
		border:1px solid #02b3e4;
	}
	#editDiv label{
		display: block;
		font-weight: bold;
		font-size: 105%;
		margin-bottom: 5px;
	}
	#accountP{
		text-align: center; 
		position: absolute;
		width: 100%;
		bottom: 10px;
		font-size: 17px;
	}
	#accountP a {
		color:white;
		text-decoration: none;
		border-bottom: 5px solid #02b3e4;
		transition:.3s;
		display:inline-block;
	}
	#accountP a:hover{
		transform: scale(1.15);
	}
	.error{
		background-color:#C83939;
	}
	.error, .success{
		background-color:#C83939;
		padding:2% 4px;
		border-radius:5px;
		text-align: center;
		color:white;
	}
	.message{
		font-weight: bold;
	}
	#suggestionForm{
		background-color: #000000c2;
		padding:50px;
	}
	#nameEncloser{
		width:100%;
	}
	#nameEncloser:hover > .suggestion{
		display: block;
	}
	.suggestion{
	  display: none;
	  position: absolute;
	  background-color: white;
	  width:100%;
	  border:1px solid black;
	  display:none;
	  max-height: 300px;
	  overflow-y: scroll;
	  z-index: 200;
	}
	.suggestion div{
	  /*display:block;*/
	  font-weight: bold;
	  padding:15px;
	  cursor:pointer;
	  color:black;
	  border-bottom: 1px solid black;
	}
	.suggestion div span{
		margin-right: 10px;
	}
	.radio{
		margin-top: 10px;
	}
	.radio span input{
		width:unset !important;
	}
	.radio span label{
		display:inline !important;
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
	#backDateLink{
		position: fixed;
	    right: 10px;
	    padding: 7px 30px;
	    background-color: #757575;
	    color: white;
	    border-radius: 5px;
	    cursor: pointer;
	    text-decoration: none;
	}
</style>
</head>
<body>
	<div id='head'>
		<button id='export' style='  cursor:pointer'>
			Export in Excel
		</button>
		<button id='editButton'>Edit Shift</button>
	</div>

	<?php
	include('includes/connexion.php');
	include('includes/functions.php');

	$s = [
		'' => '',
		'N' => 'NIGHT',
		'D' => 'DAY'
	];
	
	$shopList = ['ALL','CENTURY', 'CP'];
	date_default_timezone_set("Africa/Accra");
	$datess = date("d-m-Y");
	$dates=date_create(date("d-m-Y",strtotime($datess."-1 days")));
	
    $from = date_format($dates,"Y-m-d");
    $to = date("Y-m-d");

	$shopCode = 'ALL';
	$staffID = '';
	$shift = 'D';
	

	if(isset($_POST['staffID'])){
		$shopCode = $_POST['shopCode'];
		$staffID = $_POST['staffID'];
		$from = $_POST['fromDate'];
		$to = $_POST['toDate'];

		$shift =  $_POST['shift'];
	}
	
	?>
	

	<div id='editDiv'>
		<a id='backDateLink' href='century_backdate.php'>Back Date Attendance</a>
		<form id='suggestionForm'>
			<div id='nameEncloser' style='display: inline-block;position: relative;'>
				<input type='text' name='name' id='name' autocomplete="off">
				<div class='suggestion'>
	                    
	        	</div>
	      	</div>

		</form>
		<form id='editForm'>

			<input type="hidden" name="editShift">
			<div>
				<label for='id'></label>
				<input type="text" name="id" id='id'  placeholder="Satff ID" readonly>
			</div>
			<div>
				<label for='name'></label>
				<input type="text" name="name" id='nameEdit' placeholder="Staff's Name" readonly>
			</div>
			<div class='radio'>
				<label for='title'>Select Shift</label>
				<span>
					<input type='radio' value='D' name='shift' id='D' required> <label for='D'>Day </label>
					<input type='radio' value='N' name='shift' id='N'> <label for='N'>Night</label>
					<input type='radio' value='' name='shift' id='G'> <label for='G'>General</label>
				</span>
			</div>
			<div>
				<label for='password'></label>
				<input type="password" name="password" id='password' placeholder="Put the password" >
			</div>
			<input type='submit' value='UPDATE'>
		</form>
		<button id='clear'>Clear</button>
	</div>

	<form  style='display: none' id='exportForm' method='post' action='postfolder/exportCentury.php'>
		<input type="text" id="staffIDA" name="staffID" >
		<input type="text" id='shopCodeA' name="shopCode">
		<input type="date" id='fromDateA' name="fromDate">
		<input type="date" id='toDateA' name="toDate">
		<input type="text" id='shiftA' name="shift">
		<input type='submit' value='submit'>
	</form>

	<form method='post' action='century.php'>
		<input type='text' name='staffID' id='staffID' placeholder="STAFF ID" value="<?= $staffID ?>" oninput="check(this)">
		<div style="display:inline-block;text-align: center;width: max-content">
			<label>Machines</label><br>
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
		</div>
		<div style="display:inline-block;text-align: center;width: max-content">
			<label>From</label><br>
			<input type='date' name='fromDate' id='fromDate' placeholder="Date" value="<?= $from ?>">
		</div>
		<div style="display:inline-block;text-align: center;width: max-content">
			<label>To</label><br>
			<input type='date' name='toDate' id='toDate' placeholder="Date" value="<?= $to ?>">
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
		        <th id='shopCode'>SHOP CODE</th>
		        <th id='ttHours'>Total Hours</th>
		        <th id='shift'>Shift</th>
	       </tr>
	    </thead>
	    <tbody>
		<?php
		$newTo = new DateTime($to);

		$to = $newTo->format('Y-m-d');
		// $to = date("Y-m-d",strtotime($to."1 days"));

		if($shopCode == 'ALL') $shopCode = '';

		if($shift == 'D'){
			$sql = $connbck->prepare("SELECT * FROM CENTURY_DAY_GENERAL_SHIFT
			WHERE MachineAlias LIKE ? AND UserCode LIKE ? AND theDate >= '$from' AND theDate <= '$to' ");
		}else{
			$sql = $connbck->prepare("SELECT * FROM CENTURY_NIGHT_SHIFT
			WHERE MachineAlias LIKE ? AND UserCode LIKE ? AND theDate >= '$from' AND theDate <= '$to' ");
		}
		$sql->execute(array('%'.$shopCode.'%', '%'.$staffID.'%' ));

		while($sqll = $sql->fetch()){

		?>
			<tr>
				<td><?= $sqll['UserCode']; ?></td>
				<td><?= $sqll['Name']; ?></td>
				<td><?= $sqll['theDate']; ?></td>
				<td><?= $sqll['Intime']; ?></td>
				<td><?= $sqll['Outtime']; ?></td>
				<td><?= $sqll['MachineAlias']; ?></td>
				<td><?= gettime($sqll['ttHours']); ?></td>
				<td><?= $sqll['Shift']; ?></td>			
			</tr>
		<?php
		}
		?>
	    </tbody>
	</table>

<script type="text/javascript" src='js/jq.js'></script>
<script src="js/jqD.js"></script>
<script type="text/javascript">

	jQuery(document).ready(function(){

		var table = $('#table').dataTable({
			"order": [[ 2, "asc" ]],
			// "columnDefs" : [{targets:[2,], type:"date"}],
			"lengthMenu": [[50,100,200, -1], [50,100,200, "All"]]
		})

	})
	
	$('#editButton').click(function(){
		$('#editDiv').slideToggle(100)
	})
    $('#name').keyup(function(){
      	console.log('ok')
      	var search = $(this).val().toLowerCase()
      	$('.suggestion').empty()
      	if(search.length > 2){
      	$.ajax({
			url:'postfolder/ajaxpost.php',
			type:'get',
			data:'fetch=ok&staff='+search,
			dataType:'json',
			success:function(donne,statut){
				
				donne.forEach(function(dt){

					$('<div>')
			        .attr('class','ticketList')
					.append(
						$('<span>')
						.attr('class','id')
						.text(dt['Name'] )
						.attr('data-id',dt['Name'])
					)
					.append(
						$('<span>')
						.attr('class','name')
						.text(dt['street'] )
						.attr('data-name',dt['street'])
					)
					/*.append(
						$('<span>')
						.attr('class','title')
						// .text(dt['street'] )
						.attr('data-title',dt['Specialty'])
					)*/
					.append(
						$('<span>')
						.attr('class','shift')
						// .text(dt['street'] )
						.attr('data-shift',dt['Shift'])
					)
					.appendTo($('.suggestion'))
					
				})
			}
		})
      	}else{
      		$('#id, #nameEdit, #title').val('')
      	}
    })
    $(document).on('click', '.suggestion div',function(){
    	
    	var id = $(this).children('.id').attr('data-id')
    	name = $(this).children('.name').attr('data-name')
    	shift = $(this).children('.shift').attr('data-shift')

    	$('#id').val(id)
    	$('#nameEdit').val(name)
    	$('#D,#N').prop("checked", false);
    	$('#'+shift).prop("checked", true);
    	$('.suggestion').empty()
    })

    $('#editForm').submit(function(e){
		e.preventDefault()
		if($('#password').val() != 'thePassword'){
			alert('Wrong password')
			return false;
		}
		var data = $(this).serialize()
		d = new FormData($(this)[0])

		$.ajax({
			url:'postfolder/ajaxpost.php',
			type:'post',
			data:data,
			dataType:'text',
			success:function(donne,statut){
				if(donne.trim() == 'ok'){
					
					$('#id, #nameEdit').val('')
					$('#name').val('')
					$('#D,#N, #G').prop("checked", false);
					alert('Updated')
					
				}
			}
		})
	})
	$('#clear').click(function(){
		$('#id, #nameEdit').val('')
		$('#name').val('')
		$('#D,#N, #G').prop("checked", false);
	})

	$('#export').click(function(){
		
		$('#staffIDA').val($('#staffID').val())
		$('#shopCodeA').val($('#shopCode').val())
		$('#fromDateA').val($('#fromDate').val())
		$('#toDateA').val($('#toDate').val())
		$('#shiftA').val($('#shift').val())
		$('#exportForm').submit()
		
	})


	var check = (e)=>{
		e.value = e.value.trim()
		e.value = e.value.toUpperCase()
	}

</script>
</body>
</html>
