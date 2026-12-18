<?php
	if(!isset($_SESSION)) { session_start(); }
	include("../dbconfig/config.php");

$q = $_GET["action"];
$uCode = $_SESSION['itemno'];
$uPOCode = $_SESSION['uPOCode'];
	

if ($q <> ""){
	if($q=="LoadSupplier"){
		$txtpo = $_GET["txtpo"];
		$txtinvoice = $_GET["txtinvoice"];
		$txtsupplier = $_GET["txtsupplier"];
		$_SESSION['txtpo'] = $txtpo;
		$_SESSION['txtsupplier'] = $txtsupplier;
		$_SESSION['txtinvoice'] = $txtinvoice;
		echo"<script>document.location.href='Receive2.php'</script>";
		exit();
	}
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="../media/lumino/css/bootstrap-table.css" rel="stylesheet">
<link href="../media/lumino/css/bootstrap.min.css" rel="stylesheet">
<link href="../media/lumino/css/datepicker3.css" rel="stylesheet">
<link href="../media/lumino/css/styles.css" rel="stylesheet">
<link href="../media/lumino/css/modern.css" rel="stylesheet">
<script src="../media/js/compat.js"></script>

<!--Icons-->


<!--[if lt IE 9]>
<script src="js/html5shiv.js"></script>
<script src="js/respond.min.js"></script>
<![endif]-->

</head>
	
	
	<script src="../media/lumino/js/lumino.glyphs.js"></script>
	<script src="../media/lumino/js/jquery-1.11.1.min.js"></script>
    <script src="../media/lumino/js/bootstrap-table.js"></script>
	<script src="../media/lumino/js/bootstrap.min.js"></script>
	<script src="../media/lumino/js/chart.min.js"></script>
	<script src="../media/lumino/js/chart-data.js"></script>
	<script src="../media/lumino/js/easypiechart.js"></script>
	<script src="../media/lumino/js/easypiechart-data.js"></script>
	<script src="../media/lumino/js/bootstrap-datepicker.js"></script>
    
    
<body >


    
    <form action="" method="get">
                <div id="Data" style="width:100%;"></div>
            </form>
    
    <div class='col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main'>			
		<div class='row'>
			<ol class='breadcrumb'>
				<li><a href='#'><svg class='glyph stroked home'><use xlink:href='#stroked-home'></use></svg></a></li>
				<li class='active'><a href="ReceiveMaintenance.php" >Main</a> / Receive</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Receive Order</h1>
                
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
                	<div class='panel-body'>
                    		<div id="panelError" class="alert bg-danger" role="alert">
								<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error: Please enter supplier invoice details</a>
							</div>
                    	<div class="panel-body">
                       		<div class="col-md-6">
                            		 <div class="form-group" id="divPurchase">
                                        <label>Purchase Code</label>
                                        <input disabled type="text" class="form-control" id="txtpo" name="txtpo" required>
                                    </div>
                                    <div class="form-group" id="divsupplier">
                                        <label>Supplier Name</label>
                                        <input disabled type="text" class="form-control" id="txtsupplier" name="txtsupplier" required>
                                    </div>
                                    <div class="form-group" id="divinvoice">
                                        <label>Supplier Invoice Details</label>
                                        <input type="text" class="form-control" id="txtinvoice" name="txtinvoice" required autofocus=""> 
                                    </div>

                                    
                                            
                                            <div class="form-group">
									<button onClick="loadSupplier()" type="button" name="btn_save" class="btn btn-primary" >Load Supplier Item</button>
                                    <button type="button" onclick="document.location.href='ReceiveMaintenance.php'" class="btn btn-primary">Back To Main</button>
                               
									
								</div>
                                
                                     </div>
                                </div>
						
                                
					</div>
                    
					</div>
				</div>
            </div>
		</div><!--/.row-->	
		
	</div><!--/.main-->
   
</body>
</html>

<?php
	
	if ($uCode == ""){
	}else{

		echo "<script>
			document.getElementById('txtsupplier').value = '".$uCode."'
			document.getElementById('txtpo').value = '".$uPOCode."'
			</script>";
	}
?>

										
												

<script type="text/javascript" charset="utf-8">
			function executeData(str){
				$.ajax({
							url: "Rereceive.php",
							type: "GET",
							data: 'action='+str,
								beforeSend: function() {
					
								},
								success: function(Data){
								
									$("#Data").html(Data);
									
								
							}				
						});	
							
			}
			function loadSupplier(){
				var txtpo = $('#txtpo').val()
				var txtinvoice = $('#txtinvoice').val()
				var txtsupplier = $('#txtsupplier').val()
				
				if (txtinvoice == ""){
					$(panelError).fadeIn(300);
					$('#txtinvoice').focus();
				}else{
					executeData("LoadSupplier&txtpo="+txtpo+"&txtinvoice="+txtinvoice+"&txtsupplier="+txtsupplier);
				}
			}
	
</script>

