<?php
	session_start();
	
	
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset='utf-8'>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
	<meta name="HandheldFriendly" content="true" />
	<title></title>
<style type="text/css">
	*{
		box-sizing: border-box;
	}
	html{
		height: 100%;
	}
	body{
		
	}
	#login{
		display: none;
		background-color: black;
		position: fixed;
		height: 100%;
		width: 100%;
		top:0;
		left:0;
		z-index:100;
		text-align: center;
		padding-top:100px;
	}
	#login input{
		width: 50%;
		margin-top: 50px;
	}
	#loginBut{
		display: inline-block;
	    width: 150px;
	    margin-top: 50px;
	    background-color: white;
	    border: 1px solid black;
	    padding: 8px 17px;
	}

	#content{
		padding:20px 10%;
		background-color: #ffffffe6;
		
	}
	
	section form{
		box-sizing: border-box;
		position: relative;
	}
	label{
		display:block;
		font-weight: bold;
		margin-bottom: 5px;
	}
	section input{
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
		width:unset;
	}
</style>
</head>
<body>
<?php
include('../includes/connexion.php');
include('../includes/functions.php');	
?>
<section>
<div id='content'>
	<div id='login'>
		<input type='text' id='username' placeholder="Username">
		<input type='password' id='password' placeholder="Password"><br>
		<button id='loginBut'>Login</button>
	</div>
	
	<form id='suggestionForm'>
		<div id='nameEncloser' style='display: inline-block;position: relative;'>
			<input type='text' name='name' id='name' autocomplete="off">
			<div class='suggestion'>
                    
        	</div>
      	</div>

	</form>

	<form id='editForm'>
		<input type="hidden" name="editTitleEdit">
		<div>
			<label for='id'></label>
			<input type="text" name="id" id='id'  placeholder="Satff ID" readonly>
		</div>
		<div>
			<label for='name'></label>
			<input type="text" name="name" id='nameEdit' placeholder="Staff's Name" readonly>
		</div>
		<div>
			<label for='title'></label>
			<input type="text" name="title" id='title' placeholder="Staff's Title" autocomplete="off">
		</div>
		<div class='radio'>
			<label for='title'>Select Shift</label>
			<span>
				<input type='radio' value='D' name='shift' id='D' required>Day 
				<input type='radio' value='N' name='shift' id='N'> Night
			</span>
		</div>
		<input type='submit' value='UPDATE'>
	</form>
	<button id='clear'>Clear</button>

	
</div>
</section>
<?php

        
?>
<script type="text/javascript" src='../js/jq.js'></script>
<script type="text/javascript">
	$('#loginBut').click(function(){
		var username = $('#username').val()
		password = $('#password').val()

		if(username == 'admin' && password == 'Enter'){
			$('#login').toggle(200)
		}else{
			alert('Credentials incorrect')
		}
	})
	
    $('#name').keyup(function(){
      	
      	var search = $(this).val().toLowerCase()
      	$('.suggestion').empty()
      	if(search.length > 2){
      	$.ajax({
			url:'postfolder/ajaxpost.php',
			type:'get',
			data:'freezoneFetch=ok&staff='+search,
			dataType:'json',
			success:function(donne,statut){
				console.log(donne)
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
						.text(dt['Address'] )
						.attr('data-name',dt['Address'])
					)
					.append(
						$('<span>')
						.attr('class','title')
						// .text(dt['street'] )
						.attr('data-title',dt['Specialty'])
					)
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
    	title = $(this).children('.title').attr('data-title')
    	shift = $(this).children('.shift').attr('data-shift')
    	

    	$('#id').val(id)
    	$('#nameEdit').val(name)
    	$('#title').val(title)
    	$('#'+shift).prop("checked", true);
    	$('.suggestion').empty()
    })

    $('#editForm').submit(function(e){
		e.preventDefault()
		var data = $(this).serialize()
		d = new FormData($(this)[0])

		$.ajax({
			url:'postfolder/ajaxpost.php',
			type:'post',
			data:data,
			dataType:'text',
			success:function(donne,statut){
				console.log(donne)
				if(donne.trim() == 'ok'){
					
					$('#id, #nameEdit, #title').val('')
					$('#name').val('')
					$('#D, #N').prop("checked", false);
					alert('Updated')
					
				}
			}
		})
	})
	$('#clear').click(function(){
		$('#id, #nameEdit, #title').val('')
		$('#name').val('')
	})
</script>
</body>
</html>