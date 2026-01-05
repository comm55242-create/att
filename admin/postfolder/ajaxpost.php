<?php
include('../../includes/connexion.php');
include('../../includes/functions.php');

if(isset($_POST['add'])){
include('../../includes/connexion20.php');
	$sql = $connn->prepare("INSERT INTO mst_bith_days(name, email, Mobile,
	 Date, Month, Type, Status) VALUES(?,?,?,?,?,'B',?)");
	$sql->execute(array(htmlspecialchars($_POST['name']),htmlspecialchars($_POST['email']), htmlspecialchars($_POST['mobile']), htmlspecialchars($_POST['day']),htmlspecialchars($_POST['month']),htmlspecialchars($_POST['status'])));

	echo 'ok';
}
if(isset($_POST['update'])){

include('../../includes/connexion20.php');
	$sql = $connn->prepare("UPDATE mst_bith_days SET name = ?, email = ?,
	 Mobile = ?, Date =?, Month = ?, status = ? WHERE name = ?");
	$sql->execute(array(htmlspecialchars($_POST['name']),htmlspecialchars($_POST['email']), htmlspecialchars($_POST['mobile']), htmlspecialchars($_POST['day']),htmlspecialchars($_POST['month']),htmlspecialchars($_POST['status']),htmlspecialchars($_POST['update'])));

	echo 'ok';
}

if(isset($_POST['updateEmail'])){

	$sql = $conn->prepare("UPDATE Machines SET MachineAlias = ?, email = ? WHERE MachineAlias = ?");
	$sql->execute(array(htmlspecialchars($_POST['shopCode']),htmlspecialchars($_POST['email']),htmlspecialchars($_POST['updateEmail'])));

	echo 'ok';
}
if(isset($_GET['name'])){
	include('../../includes/connexion20.php');
	$sql = $connn->prepare("DELETE FROM mst_bith_days WHERE name = ?");
	$sql->execute(array(htmlspecialchars($_GET['name'])));

	echo 'ok';
}
if(isset($_GET['freezone'])){
	$sql = $connbck->prepare("SELECT Name, street, Title, Specialty, Shift FROM USERINFO
		 WHERE (Name LIKE ? OR street LIKE ?) ");
	
	$sql->execute(array('%'.$_GET['staff'].'%','%'.$_GET['staff'].'%'));
	$result = $sql->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($result);
	
	echo $json;
}
if(isset($_POST['editTitle'])){
	$sql = $connbck->prepare("UPDATE USERINFO SET Specialty = ?, Shift = ? WHERE name = ?");
	$sql->execute(array(htmlspecialchars($_POST['title']),htmlspecialchars($_POST['shift']), htmlspecialchars($_POST['id'])));

	echo 'ok';
}

if(isset($_GET['freezoneFetch'])){
	include('../../includes/connexion20.php');
	$sql = $con->prepare("SELECT Name, Address, Specialty, Shift FROM USERINFO
		 WHERE (Name LIKE ? OR Address LIKE ?) ");
	
	$sql->execute(array('%'.$_GET['staff'].'%','%'.$_GET['staff'].'%'));
	$result = $sql->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($result);
	
	echo $json;
}
if(isset($_POST['editTitleEdit'])){
	include('../../includes/connexion20.php');
	$sql = $con->prepare("UPDATE USERINFO SET Specialty = ?, Shift = ? WHERE Name = ?");
	$sql->execute(array(htmlspecialchars($_POST['title']),htmlspecialchars($_POST['shift']),htmlspecialchars($_POST['id'])));

	echo 'ok';
}
