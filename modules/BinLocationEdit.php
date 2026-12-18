<?php
	if(!isset($_SESSION)) { session_start(); }
	include("../dbconfig/config.php");
	$uCode = $_SESSION['itemno'];
	
	$q = $_GET["action"];
	

if ($q <> ""){
	if ($q=="SaveItem"){
		
		$txtbinlocation = strtoupper($_GET["txtbinlocation"]);
		$txtcode = $_GET["txtcode"];
		
		
		
		@$result=mssql_query("SELECT * FROM tblBinLocation where uBinLocationName = '$txtbinlocation' and uBinLocationCode != '$txtcode'");
		$row=mssql_num_rows($result);
		
			if ($row<>0){

				echo "<script>errorMessage('sku')</script>";
				exit();

			}else{

		@$result=mssql_query("update tblBinLocation set uBinLocationName = '$txtbinlocation' where uBinLocationCode = '$txtcode'");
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
				<li class="active"><a href="BinLocationMaintenance.php" >Main</a> / Bin Location Edit</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header">Bin Location Maintenance</h1>
			</div>
		</div><!--/.row-->
				
			<form action="" method="get">
                <div id="Data" style="width:100%;"></div>
            </form>
        
        
		<div class="row">
			<div class="col-lg-12">
				<div class="panel panel-default">
					<div class="panel-heading">Edit Bin Location Record</div>
                    
                    
                    		<div id="panelSuccess" class="alert bg-success" role="alert">
								<svg class="glyph stroked checkmark"><use xlink:href="#stroked-checkmark"></use></svg> Bin location saved successfully <a href="#" onClick="closePanel('success')" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
                
                       		<div id="panelError" class="alert bg-danger" role="alert">
								<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error: Please fill out all the required fields. <a onClick="closePanel('error')" href="#" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
							
                            
					<div class="panel-body">
						<div class="col-md-6">
							<form role="form" method="post" autocomplete ="off">
								<div class="form-group" id="divbinlocation">
									<label>Bin Location Name</label>
									<input type="text" class="form-control" id="txtbinlocation" name="txtbinlocation" required autofocus="">
								</div>
								
								<div class="form-group">
									<button onClick="checkFields()" type="button" name="btn_save" class="btn btn-primary" >Save Bin Location</button>
									<button type="button" onclick="document.location.href='BinLocationMaintenance.php'" class="btn btn-primary">Back To Main</button>
								</div>
                                	
                                    <div class="form-group" >
									
									<input type="hidden" class="form-control" name="txtcode" id="txtcode" >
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
	
	if ($uCode == ""){
	}else{
		
		@$result=mssql_query("SELECT * FROM tblBinLocation where uBinLocationCode = '$uCode'");
		if ($result==0){
		}else{
			$row=mssql_fetch_array($result);
			
			$txtbinlocation = $row['uBinLocationName'];
			$txtcode = $row['uBinLocationCode'];
	
		echo "<script>
			document.getElementById('txtbinlocation').value = '".$txtbinlocation."'
			document.getElementById('txtcode').value = '".$txtcode."'
			</script>";
		}
	}
?>


<script type="text/javascript" charset="utf-8">
	function executeData(str){
		$.ajax({
					url: "BinLocationEdit.php",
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
		var txtbinlocation = $("#txtbinlocation").val();
		var txtcode = $("#txtcode").val();
		
		if (txtbinlocation == ""){
			document.getElementById("divbinlocation").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please fill out all the required fields.";
				$("#txtbinlocation").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
			return;
		}else{

			executeData("SaveItem&txtbinlocation="+txtbinlocation+"&txtcode="+txtcode);
			
			}
		
	}
	
	function loadPannel(ss){
		if (ss == "true"){
			$(panelError).fadeIn(300);
		}else{
			
					document.location.href='BinLocationMaintenance.php'
				
			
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
				document.getElementById("divbinlocation").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Bin location name already exist";
				$("#txtbinlocation").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
	}

</script>