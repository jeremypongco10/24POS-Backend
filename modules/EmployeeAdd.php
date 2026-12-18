
<?php

	include("../dbconfig/config.php");
	$q = $_GET["action"];
	

if ($q <> ""){
	if ($q=="AddItem"){
		
		$txtemployeeid = strtoupper($_GET["txtemployeeid"]);
		$txtempname = strtoupper($_GET["txtempname"]);
		$txtposition = $_GET["txtposition"];
		$txtpassword = $_GET["txtpassword"];
		
		@$result=mssql_query("SELECT * FROM tbluser where uEmployeeID = '$txtemployeeid'");
		$row=mssql_num_rows($result);
		
			if ($row<>0){

				echo "<script>errorMessage()</script>";
				exit();
			}else{
								
				
				
				@$result=mssql_query("insert into tbluser values('$txtempname','$txtposition','$txtemployeeid','$txtpassword','0','')");
				echo "<script>loadPannel('success')</script>";
				
				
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

<!--Icons-->


</head>
<script src="../media/lumino/js/lumino.glyphs.js"></script>
<script src="../media/lumino/js/jquery-1.11.1.min.js"></script>
<script src="../media/lumino/js/bootstrap.min.js"></script>
<script src="../media/lumino/js/chart.min.js"></script>
<script src="../media/lumino/js/chart-data.js"></script>
<script src="../media/lumino/js/easypiechart.js"></script>
<script src="../media/lumino/js/easypiechart-data.js"></script>
<script src="../media/lumino/js/bootstrap-datepicker.js"></script>
<body>
	
	<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">			
		<div class="row">
			<ol class="breadcrumb">
				<li><a href="#"><svg class="glyph stroked home"><use xlink:href="#stroked-home"></use></svg></a></li>
				<li class="active"><a href="EmployeeMaintenance.php" >Main</a> / Employee Add</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header">Employee Maintenance</h1>
			</div>
		</div><!--/.row-->
				
			<form action="" method="get">
                <div id="Data" style="width:100%;"></div>
            </form>
        
        
		<div class="row">
			<div class="col-lg-12">
				<div class="panel panel-default">
					<div class="panel-heading">Insert New Employee Record</div>
                    
                    
                    		<div id="panelSuccess" class="alert bg-success" role="alert">
								<svg class="glyph stroked checkmark"><use xlink:href="#stroked-checkmark"></use></svg> Employee saved successfully <a href="#" onClick="closePanel('success')" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
                
                       		<div id="panelError" class="alert bg-danger" role="alert">
								<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error: Please fill out all the required fields. <a onClick="closePanel('error')" href="#" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
				
					<div class="panel-body">
						<div class="col-md-6">
							<form role="form" method="post" autocomplete ="off">
								<div class="form-group" id="divemployeeid">
									<label>Employee ID (Numbers only)</label>
									<input type="text" class="form-control" id="txtemployeeid" name="txtemployeeid" required autofocus="">
								</div>
                                
                                <div class="form-group" id="divempname">
									<label>Full Name</label>
									<input type="text" class="form-control" id="txtempname" name="txtempname" required>
								</div>
                                
                                <div class="form-group" id="divposition">
									<label>Position</label>
									<select class="form-control" name="txtposition" id="txtposition" required>
                                    	<option value=""></option>
                                        <option value="Manager">Manager</option>
                                        <option value="Supervisor">Supervisor</option>
                                        <option value="Cashier">Cashier</option>
									</select>
								</div>
                                
                                <div class="form-group" id="divpassword">
									<label>Pin No (Numbers only)</label>
									<input type="password" class="form-control" id="txtpassword" name="txtpassword" required>
								</div>
								
								<div class="form-group">
									<button onClick="checkFields()" type="button" name="btn_save" class="btn btn-primary" >Save Employee</button>
									<button type="reset" class="btn btn-primary">Clear Fields</button>
                                    
                                    <button type="button" onclick="document.location.href='EmployeeMaintenance.php'" class="btn btn-primary">Back To Main</button>
								</div>
                                
                                
							</form>		
                            			
						</div>
					</div>
                    
				</div>
                
			</div><!-- /.col-->
            
		</div><!-- /.row -->
			
	</div><!--/.main-->

	
    
    
</body>

</html>

<script type="text/javascript" charset="utf-8">
	function executeData(str){
		$.ajax({
					url: "EmployeeAdd.php",
					type: "GET",
					data: 'action='+str,
						beforeSend: function() {
			
						},
						success: function(Data){
						
							$("#Data").html(Data);
							
						
					}				
				});	
					
	}		

	
	function checkFields(){		
		var emptyfields = "true";
		var txtemployeeid = $("#txtemployeeid").val();
		var txtempname = $("#txtempname").val();
		var txtposition = $("#txtposition").val();
		var txtpassword = $("#txtpassword").val();
		
		if (txtemployeeid == ""){
			document.getElementById("divemployeeid").className= "form-group has-error"
			document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please fill out all the required fields.";
			emptyfields = "false"
		}else{
			document.getElementById("divemployeeid").className= "form-group"
		}
		
		if (txtempname == ""){
			document.getElementById("divempname").className= "form-group has-error"
			document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please fill out all the required fields.";
			emptyfields = "false"
		}else{
			document.getElementById("divempname").className= "form-group"
		}
		
		if (txtposition == ""){
			document.getElementById("divposition").className= "form-group has-error"
			document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please fill out all the required fields.";
			emptyfields = "false"
		}else{
			document.getElementById("divposition").className= "form-group"
		}
		
		if (txtpassword == ""){
			document.getElementById("divpassword").className= "form-group has-error"
			document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please fill out all the required fields.";
			emptyfields = "false"
		}else{
			document.getElementById("divpassword").className= "form-group"
		}

		
		if (emptyfields == "false"){			
				$("#txtemployeeid").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
						
				return;
			
		}else{
			
			if(isNaN(document.getElementById('txtemployeeid').value)){
				document.getElementById("divemployeeid").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Employee ID must be a number";
				$(panelError).fadeIn(300);
					$("#panelSuccess").css({ 				
								'display': "none"
													
							});
				return;
			}else{
				document.getElementById("divemployeeid").className= "form-group"
			}
			
			if(isNaN(document.getElementById('txtpassword').value)){
				document.getElementById("divpassword").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Pin must be a number";
				$(panelError).fadeIn(300);
					$("#panelSuccess").css({ 				
								'display': "none"
													
							});
				return;
			}else{
				document.getElementById("divpassword").className= "form-group"
			}
						
			executeData("AddItem&txtemployeeid="+txtemployeeid+"&txtempname="+txtempname+"&txtposition="+txtposition+"&txtpassword="+txtpassword);
			
		}
		
	}
	
	function loadPannel(ss){
		if (ss == "true"){
			$(panelError).fadeIn(300);
		}else{
			$(panelSuccess).fadeIn(300);
			document.getElementById("txtemployeeid").value = ""
			document.getElementById("txtempname").value = ""
			document.getElementById("txtposition").value = ""
			document.getElementById("txtpassword").value = ""
			$("#txtemployeeid").focus();
			
			$("#panelError").css({ 				
							'display': "none"
												
						});
			
		}
	}
	
	function closePanel(str){
		if (str=="error"){
			$("#panelError").css({ 				
							'display': "none"
												
						});
		}else if (str=="success"){
			$("#panelSuccess").css({ 				
							'display': "none"
												
						});
		}
	}
	
	function errorMessage(str){
				document.getElementById("divemployeeid").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Employee ID already exist";
				$("#txtemployeeid").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
	}

</script>