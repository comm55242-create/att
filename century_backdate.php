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
<?php
include('includes/connexion.php');
include('includes/functions.php');

	$shopList = ['ALL','CENTURY', 'CP'];
	date_default_timezone_set("Africa/Accra");
	$datess = date("d-m-Y");
	$dates=date_create(date("d-m-Y",strtotime($datess."-1 days")));
	
    $startDate = date_format($dates,"Y-m-d");
    $endDate = date("Y-m-d");

	$shopCode = 'ALL';
	$user = '';
	$requiredShift = 'N';
	$currentShift = 'D';

	

	if(isset($_POST['staffID'])){
		$user = $_POST['staffID'];
		$startDate = $_POST['fromDate'];
		$endDate = $_POST['toDate'];

		$requiredShift =  $_POST['requiredShift'];
		$currentShift =  $_POST['currentShift'];
	}

?>	

	<a id='backDateLink' href='century.php'>Normal Attendance</a>
		
	<button style='padding: 5px 15px;' id='export'>Export in Excel</button>
	<form method='post' action='century_backdate.php'>
		<input type='text' name='staffID' id='staffID' placeholder="STAFF ID" value="<?= $user ?>" oninput="check(this)">
		
		<div style="display:inline-block;text-align: center;width: max-content">
			<label>From</label><br>
			<input type='date' name='fromDate' id='fromDate' placeholder="Date" value="<?= $startDate ?>">
		</div>
		<div style="display:inline-block;text-align: center;width: max-content">
			<label>To</label><br>
			<input type='date' name='toDate' id='toDate' placeholder="Date" value="<?= $endDate ?>">
		</div>
		<div class='radio' style="display:inline-block;text-align: center;width: max-content">
			<label>Required Shift</label><br>

			<select name='requiredShift' id='requiredShift'>
				<option value='G' <?php if($requiredShift == 'G'){echo 'selected';} ?> >General</option>
				<option value='D' <?php if($requiredShift == 'D'){echo 'selected';} ?> >Day</option>
				<option value='N' <?php if($requiredShift == 'N'){echo 'selected';} ?> >Night</option>
			</select> 
		</div>
		<div class='radio' style="display:inline-block;text-align: center;width: max-content">
			<label>Current Shift</label><br>

			<select name='currentShift' id='currentShift'>
				<option value='G' <?php if($currentShift == 'G'){echo 'selected';} ?> >General</option>
				<option value='D' <?php if($currentShift == 'D'){echo 'selected';} ?> >Day</option>
				<option value='N' <?php if($currentShift == 'N'){echo 'selected';} ?> >Night</option>
			</select> 
		</div>

		<input type='submit' value='Filter'>
	</form>
	<form  style='display: none' id='exportForm' method='post' action='postfolder/exportCenturyBackDate.php'>
		<input type="text" id="staffIDA" name="staffID" >
		<input type="date" id='fromDateA' name="fromDate">
		<input type="date" id='toDateA' name="toDate">
		<input type="text" id='requiredShiftA' name="requiredShift">
		<input type="text" id='currentShiftA' name="currentShift">
		<input type='submit' value='submit'>
	</form>

<?php

if($requiredShift == 'G'){
		$r = $conn->query("SELECT u.Name AS UserCode
		 , Street As Name
		 , CAST(CONVERT(varchar(30), c.CHECKTIME, 23) AS date) AS theDate
		 , MIN(CONVERT(varchar(30), c.CHECKTIME, 114)) AS Intime
		 , MAX(CONVERT(varchar(30),c.CHECKTIME, 114)) AS Outtime
		 , DATEDIFF(minute, MIN(c.CHECKTIME), MAX(c.CHECKTIME)) AS ttHours
		 , MachineAlias
		FROM         
			dbo.USERINFO AS u INNER JOIN
		    dbo.CHECKINOUT AS c ON u.USERID = c.USERID INNER JOIN
		    dbo.Machines AS m ON c.SENSORID = m.MachineNumber
		WHERE     
			(u.Shift is NULL) 
			AND  (UPPER(m.MachineAlias) IN ('CENTURY', 'CP')) 
			AND CAST(CONVERT(varchar(30), c.CHECKTIME, 23) AS date) >= '$startDate'
			AND CAST(CONVERT(varchar(30), c.CHECKTIME, 23) AS date) <= '$endDate'
			AND u.Name LIKE '%$user%'
		GROUP BY u.Name, u.street, u.TITLE, m.MachineAlias, CONVERT(varchar(30), c.CHECKTIME, 23), u.Shift");
}
elseif($requiredShift == 'D'){

		$r = $conn->query("SELECT u.Name AS UserCode
		 , Street As Name
		 , CAST(CONVERT(varchar(30), c.CHECKTIME, 23) AS date) AS theDate
		 , MIN(CONVERT(varchar(30), c.CHECKTIME, 114)) AS Intime
		 , MAX(CONVERT(varchar(30),c.CHECKTIME, 114)) AS Outtime
		 , DATEDIFF(minute, MIN(c.CHECKTIME), MAX(c.CHECKTIME)) AS ttHours
		 , MachineAlias
		FROM         
			dbo.USERINFO AS u INNER JOIN
		    dbo.CHECKINOUT AS c ON u.USERID = c.USERID INNER JOIN
		    dbo.Machines AS m ON c.SENSORID = m.MachineNumber
		WHERE     
			(u.Shift = '$currentShift') 
			AND  (UPPER(m.MachineAlias) IN ('CENTURY', 'CP')) 
			AND CAST(CONVERT(varchar(30), c.CHECKTIME, 23) AS date) >= '$startDate'
			AND CAST(CONVERT(varchar(30), c.CHECKTIME, 23) AS date) <= '$endDate'
			AND u.Name LIKE '%$user%'
		GROUP BY u.Name, u.street, u.TITLE, m.MachineAlias, CONVERT(varchar(30), c.CHECKTIME, 23), u.Shift");
	}else{
		
		$r = $conn2->query("SELECT    
		 UserCode
		, Name
		, theDate
		, Intime
		, Outtime
		, ttHours
		, MachineAlias
		FROM         
	(SELECT    
		uT.Name AS UserCode
		, uT.street AS Name
		, CAST(CONVERT(varchar(30), tT.CHECKTIME, 23) AS date) AS theDate
		, MIN(CONVERT(varchar(30), tT.CHECKTIME, 114)) AS Intime
		,(SELECT     MAX(CONVERT(varchar(30), CHECKTIME, 114)) AS Expr1 FROM  dbo.CHECKINOUT AS inTT
                                    WHERE      (USERID = tT.USERID) AND (CONVERT(varchar(30), CHECKTIME, 103) = CONVERT(varchar(30), DATEADD(DAY, 1, tT.CHECKTIME), 103)) AND (DATEPART(hour, CHECKTIME) 
                                                           <= '7')) AS Outtime, m.MachineAlias, DATEDIFF(minute, MIN(tT.CHECKTIME),
                                  (SELECT     MAX(CHECKTIME) AS Expr1
                                    FROM          dbo.CHECKINOUT AS inTT
                                    WHERE      (USERID = tT.USERID) AND (CONVERT(varchar(30), CHECKTIME, 103) = CONVERT(varchar(30), DATEADD(DAY, 1, tT.CHECKTIME), 103)) AND (DATEPART(hour, CHECKTIME) 
                                                           <= '7'))) AS ttHours, uT.Shift
       FROM          dbo.CHECKINOUT AS tT LEFT OUTER JOIN
                              dbo.USERINFO AS uT ON tT.USERID = uT.USERID LEFT OUTER JOIN
                              dbo.Machines AS m ON tT.SENSORID = m.MachineNumber
        WHERE
        (uT.Shift = '$currentShift')       
			AND (UPPER(m.MachineAlias) IN ('CENTURY', 'CP')) 
			AND (DATEPART(hour, DATEADD(DAY, 1, tT.CHECKTIME)) >= '16')
			AND CAST(CONVERT(varchar(30), tT.CHECKTIME, 23) AS date) >= '$startDate'
			AND CAST(CONVERT(varchar(30), tT.CHECKTIME, 23) AS date) <= '$endDate'
			AND uT.Name LIKE '%$user%'
        GROUP BY tT.USERID, uT.Name, uT.street, CONVERT(varchar(30), tT.CHECKTIME, 23), CONVERT(varchar(30), DATEADD(DAY, 1, tT.CHECKTIME), 103), m.MachineAlias, uT.Shift) AS tic");
	}

?>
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
		        <!-- <th id='shift'>Shift</th> -->
	       </tr>
	    </thead>
	    <tbody>
		<?php
		
		while($sqll = $r->fetch()){

		?>
			<tr>
				<td><?= $sqll['UserCode']; ?></td>
				<td><?= $sqll['Name']; ?></td>
				<td><?= $sqll['theDate']; ?></td>
				<td><?= $sqll['Intime']; ?></td>
				<td><?= $sqll['Outtime']; ?></td>
				<td><?= $sqll['MachineAlias']; ?></td>
				<td><?= gettime($sqll['ttHours']); ?></td>
				<!-- <td><?= $sqll['Shift']; ?></td>	 -->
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
	

	$('#export').click(function(){
		
		$('#staffIDA').val($('#staffID').val())
		$('#fromDateA').val($('#fromDate').val())
		$('#toDateA').val($('#toDate').val())
		$('#requiredShiftA').val($('#requiredShift').val())
		$('#currentShiftA').val($('#currentShift').val())
		$('#exportForm').submit()
		
	})


	var check = (e)=>{
		e.value = e.value.trim()
		e.value = e.value.toUpperCase()
	}

</script>
</body>
</html>

