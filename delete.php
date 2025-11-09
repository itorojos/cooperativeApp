<?php
include('conn.php');



	$id = $_GET['deleterecordid'];
	$sql = "DELETE  from register WHERE id = $id";
	$result = mysqli_query($conn, $sql);
	if($result){
		header('location:admin.php?recordsdeletedsuccessfully');
	}else{
		die(mysqli_error($conn));
	}
