<?php
	require 'dbconfig.php';
	
	$id = $_GET['id'];
	
	$sqlQuery = "UPDATE tbl_employee SET `emp_isDel`=1 WHERE emp_id='$id'";
	mysql_query($sqlQuery);
	
	header("location:employee.php");
?>