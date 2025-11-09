<?php
include('conn.php');

// Deleting loan payment records
$delete_contribution_id = $_GET['deletecontributionrecordid'];
$sql2 = "DELETE  from contributions WHERE id = $delete_contribution_id";
	$result2 = mysqli_query($conn, $sql2);
	if($result2){
		header('location:view_contributions.php?recordsdeletedsuccessfully');
	}else{
		die(mysqli_error($conn));
	}