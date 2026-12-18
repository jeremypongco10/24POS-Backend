<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	$_SESSION['employeeid'] = '';
	$_SESSION['employeename'] = '';

if ($q <> ""){
	if($q=="login"){
		$txtusername = $_GET["txtusername"];
		$txtpassword = $_GET["txtpassword"];
		@$result=mssql_query("select * FROM tbluser where uEmployeeID = '$txtusername' and uPinNo = '$txtpassword'");
		$count = mssql_num_rows($result);
		
		if ($count<>0){
				$row=mssql_fetch_array($result);
				
				$_SESSION['employeeid'] = $txtusername;
				$_SESSION['employeename'] = $row['uName'];
				echo"<script>document.location.href='MainMenu.php'</script>";
				exit();
			}else{
				echo"<script>
						document.getElementById('txterror').innerHTML = 'WRONG USERNAME OR PASSWORD!'
						document.getElementById('divusername').className= 'form-group has-error'
						document.getElementById('divpassword').className= 'form-group has-error'
						$('#txtusername').focus();
						$('#txtusername').val('');
						$('#txtpassword').val('');
					</script>";
				exit();
			}
	}
}
?>
		
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>POS SYSTEM</title>

<link href="../media/lumino/css/bootstrap.min.css" rel="stylesheet">
<link href="../media/lumino/css/datepicker3.css" rel="stylesheet">
<link href="../media/lumino/css/styles.css" rel="stylesheet">
<link href="../media/lumino/css/modern.css" rel="stylesheet">
<script src="../media/js/compat.js"></script>

<!--[if lt IE 9]>
<script src="js/html5shiv.js"></script>
<script src="js/respond.min.js"></script>
<![endif]-->

</head>
<script src="../media/lumino/js/jquery-1.11.1.min.js"></script>
	<script src="../media/lumino/js/bootstrap.min.js"></script>
	<script src="../media/lumino/js/chart.min.js"></script>
	<script src="../media/lumino/js/chart-data.js"></script>
	<script src="../media/lumino/js/easypiechart.js"></script>
	<script src="../media/lumino/js/easypiechart-data.js"></script>
	<script src="../media/lumino/js/bootstrap-datepicker.js"></script>
	
<body class="login-page">

	<form action="" method="get">
                <div id="Data" style="width:100%;"></div>
            </form>

	<button type="button" class="theme-toggle" data-theme-toggle title="Switch to dark mode" aria-label="Switch to dark mode">
		<svg class="i-moon" viewBox="0 0 24 24"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
		<svg class="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
	</button>

	<div class="login-shell">
		<div class="login-hero">
			<div class="login-hero-inner">
				<b class="brand-mark">E</b>
				<h1><span>Execute</span> POS<br>Back office</h1>
				<p>Manage your items, stock and purchasing, and see how the store is selling.</p>
				<ul class="login-points">
					<li>Live sales dashboard</li>
					<li>Inventory, purchase and receive orders</li>
					<li>Printable reports and Excel export</li>
				</ul>
			</div>
		</div>

		<div class="login-main">
			<div class="login-card">
				<div class="login-mobile-brand"><b class="brand-mark">E</b><div><span>Execute</span> POS System</div></div>
				<h2>Welcome back</h2>
				<p class="login-hint">Log in with your employee ID and PIN.</p>
				<form>
					<fieldset>
						<div class="form-group" id="divusername">
							<label for="txtusername">Employee ID</label>
							<input class="form-control" onKeyPress="logIn(event)" placeholder="Employee ID" name="txtusername" id="txtusername" type="text" autofocus="" autocomplete="username">
						</div>
						<div class="form-group" id="divpassword">
							<label for="txtpassword">PIN</label>
							<input class="form-control" onKeyPress="logIn(event)" placeholder="PIN" name="txtpassword" id="txtpassword" type="password" value="" autocomplete="current-password">
						</div>
						<label id="txterror" name="txterror"></label>
						<button type="button" class="btn btn-primary btn-lg btn-block" onclick="checktext()">Log in</button>
					</fieldset>
				</form>
				<div class="login-foot">Execute POS System &middot; Back office</div>
			</div>
		</div>
	</div>
	
		

	
</body>

</html>

<script type="text/javascript" charset="utf-8">
	function executeData(str){
				$.ajax({
							url: "login.php",
							type: "GET",
							data: 'action='+str,
								beforeSend: function() {
					
								},
								success: function(Data){
								
									$("#Data").html(Data);
									
								
							}				
						});	
							
			}
			
	function checktext(){
		
		var txtusername = $("#txtusername").val();
		var txtpassword = $("#txtpassword").val();
		var toggleyeah	= "true"
		
		
		if (txtusername==""){
			document.getElementById("divusername").className= "form-group has-error"
			toggleyeah="false"
			
		}else{
			document.getElementById("divusername").className= "form-group"
		}
		
		if (txtpassword ==""){
			document.getElementById("divpassword").className= "form-group has-error"
			toggleyeah="false"
		}else{
			document.getElementById("divpassword").className= "form-group"
		}
		
		if (toggleyeah=="false"){
			document.getElementById("txterror").innerHTML = "PLEASE ENTER EMPLOYEE ID OR PASSWORD!"
			if (txtusername==""){
				$("#txtusername").focus()
				return;
			}
			if (txtpassword==""){
				$("#txtpassword").focus()
				return;
			}
		}else{
			executeData("login&txtusername="+encodeURIComponent(txtusername)+"&txtpassword="+encodeURIComponent(txtpassword))
			
		}
		
	}
	
	function logIn(evt){
	kyCde = evt.keyCode|evt.which;
	
	if(kyCde == 13){
		checktext()
		}
	}
</script>
