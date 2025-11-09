<?php
include('conn.php');

$delete_loan_id = $_GET['deletereloancordid'];
$sql = "DELETE  from loan WHERE id = $delete_loan_id";
	$result = mysqli_query($conn, $sql);
	if($result){
		header('location:view_loan.php?recordsdeletedsuccessfully');
	}else{
		die(mysqli_error($conn));
	}

	