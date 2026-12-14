<?php
	$host = "localhost";
	$user = "root";
	$password = "";
	$dbname = "inventory";
	
	$con = mysql_connect($host, $user, $password);
	mysql_select_db($dbname, $con);
?>