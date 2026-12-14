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
	
<body>

	<form action="" method="get">
                <div id="Data" style="width:100%;"></div>
            </form>
    
	
	<div class="row">
		<div class="col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
			<div class="login-panel panel panel-default">
				<div class="panel-heading">Log in</div>
				<div class="panel-body">
					<form>
						<fieldset>
							<div class="form-group" id="divusername">
								<input class="form-control" onKeyPress="logIn(event)" placeholder="Employee ID" name="txtusername" id="txtusername" type="text" autofocus="">
							</div>
							<div class="form-group" id="divpassword">
								<input class="form-control" onKeyPress="logIn(event)" placeholder="Password" name="txtpassword" id="txtpassword" type="password" value="">
							</div>
                            <label id="txterror" name="txterror"></label>
						</fieldset>
					</form>
				</div>
			</div>
		</div><!-- /.col-->
	</div><!-- /.row -->	
	
		

	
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
			executeData("login&txtusername="+txtusername+"&txtpassword="+txtpassword)
			
		}
		
	}
	
	function logIn(evt){
	kyCde = evt.keyCode|evt.which;
	
	if(kyCde == 13){
		checktext()
		}
	}
</script>
