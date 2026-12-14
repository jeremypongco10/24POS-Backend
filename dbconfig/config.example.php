<?php
	// Copy this file to config.php and fill in your database details.
	// config.php is excluded from git so credentials are never committed.

	//Timezone, do not change!!
	//$timezone = "Asia/Manila";
	$timezone = "Australia/Melbourne";
	if(function_exists('date_default_timezone_set')) date_default_timezone_set($timezone);

	// Connect to MSSQL
	$link = mssql_connect('YOUR_SQL_SERVER', 'YOUR_DB_USER', 'YOUR_DB_PASSWORD');

	if (!$link) {
	    die('Something went wrong while connecting to MSSQL');
	}
	$msdb = mssql_select_db('POS_DB_SERVER');
	if(!$msdb) {
		die("Unable to select database");
	}


?>
