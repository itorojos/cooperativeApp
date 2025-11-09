<?php
include('conn.php');

// Deleting loan payment records
$delete_payloan_id = $_GET['deletepayloanrecordid'];
$sql2 = "DELETE  from payloan WHERE id = $delete_payloan_id";
	$result2 = mysqli_query($conn, $sql2);
	if($result2){
		header('location:loan_details.php?recordsdeletedsuccessfully');
	}else{
		die(mysqli_error($conn));
	}