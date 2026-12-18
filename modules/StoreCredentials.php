<?php
	if(!isset($_SESSION)) { session_start(); }
	include("../dbconfig/config.php");
	
	$q = $_GET["action"];
	

if ($q <> ""){
	if ($q=="SaveItem"){
		
		$txtstorename = strtoupper($_GET["txtstorename"]);
		$txtstoreaddress = strtoupper($_GET["txtstoreaddress"]);
		$txttelno = $_GET["txttelno"];
		
		
	

		@$result=mssql_query("update tblStoreCredentials set StoreName = '$txtstorename', 
													 StoreAddress = '$txtstoreaddress',
													 StoreTelNo = '$txttelno'");
				echo "<script>loadPannel('success')</script>";
				
				echo "<script>
								document.getElementById('txtstorename').value = '".$txtstorename."'
								document.getElementById('txtstoreaddress').value = '".$txtstoreaddress."'
								document.getElementById('txttelno').value = '".$txttelno."'
								</script>";
				
				exit();		
			
		
		
		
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
				<li class="active">Main</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header">Store Credentials</h1>
			</div>
		</div><!--/.row-->
				
			<form action="" method="get">
                <div id="Data" style="width:100%;"></div>
            </form>
        
        
		<div class="row">
			<div class="col-lg-12">
				<div class="panel panel-default">
					<div class="panel-heading">Store Details</div>
                    
                    
                    		<div id="panelSuccess" class="alert bg-success" role="alert">
								<svg class="glyph stroked checkmark"><use xlink:href="#stroked-checkmark"></use></svg> Store Credentials saved successfully <a href="#" onClick="closePanel('success')" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
                
                       		<div id="panelError" class="alert bg-danger" role="alert">
								<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error: Please fill out all the required fields. <a onClick="closePanel('error')" href="#" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
							
                            
					<div class="panel-body">
						<div class="col-md-6">
							<form role="form" method="post" autocomplete ="off">
								<div class="form-group" id="divstorename">
									<label>Store Name <i>(Max of 20 char including spaces)</i></label>
									<input type="text" class="form-control" id="txtstorename" name="txtstorename" required autofocus="">
								</div>
                                
                                <div class="form-group" id="divstoreaddress">
									<label>Store Address</label>
									<input type="text" class="form-control" id="txtstoreaddress" name="txtstoreaddress" required>
								</div>
                                
                                <div class="form-group" id="divtelno">
									<label>Tel/Cel No</label>
									<input type="text" class="form-control" id="txttelno" name="txttelno" required>
								</div>
                                
								
								<div class="form-group">
									<button onClick="checkFields()" type="button" name="btn_save" class="btn btn-primary" >Save Store Credentials</button>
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

<?php
	
		@$result=mssql_query("SELECT * FROM tblStoreCredentials");
		if ($result==0){
		}else{
			$row=mssql_fetch_array($result);


			$txtStoreName = $row['StoreName'];
			$txtStoreAddress =$row['StoreAddress'];
			$txtStoreTelNo = $row['StoreTelNo'];
	
		echo "<script>
			document.getElementById('txtstorename').value = '".$txtStoreName."'
			document.getElementById('txtstoreaddress').value = '".$txtStoreAddress."'
			document.getElementById('txttelno').value = '".$txtStoreTelNo."'
			</script>";
		}

?>


<script type="text/javascript" charset="utf-8">
	function executeData(str){
		$.ajax({
					url: "StoreCredentials.php",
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
		var txtstorename = $("#txtstorename").val();
		var txtstoreaddress = $("#txtstoreaddress").val();
		var txttelno = $("#txttelno").val();
		
		
		if (txtstorename == ""){
			document.getElementById("divstorename").className= "form-group has-error"
			emptyfields = "false"
		}else{
			document.getElementById("divstorename").className= "form-group"
		}
		
		if (txtstoreaddress == ""){
			document.getElementById("divstoreaddress").className= "form-group has-error"
			emptyfields = "false"
		}else{
			document.getElementById("divstoreaddress").className= "form-group"
		}
		
		if (txttelno == ""){
			document.getElementById("divtelno").className= "form-group has-error"
			emptyfields = "false"
		}else{
			document.getElementById("divtelno").className= "form-group"
		}
		
		if (emptyfields == "false"){			
				$("#divstorename").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
						
				return;
			
		}else{
			
			executeData("SaveItem&txtstorename="+txtstorename+"&txtstoreaddress="+txtstoreaddress+"&txttelno="+txttelno);
		}
		
		
	}
	
	function loadPannel(ss){
		if (ss == "true"){
			$(panelError).fadeIn(300);
		}else{
			
					$(panelSuccess).fadeIn(300);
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
	

</script>