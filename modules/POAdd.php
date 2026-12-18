<?php
	if(!isset($_SESSION)) { session_start(); }
	include("../dbconfig/config.php");

$q = $_GET["action"];
	

if ($q <> ""){
	if($q=="LoadSupplier"){
		$uCode = $_GET["txtsupplier"];
		$_SESSION['itemno'] = $uCode;
		echo"<script>document.location.href='POAdd2.php'</script>";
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
				<li class='active'><a href="POMaintenance.php" >Main</a> / Select Supplier</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Purchase Order</h1>
                
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
                	<div class='panel-body'>
                    		<div id="panelError" class="alert bg-danger" role="alert">
								<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error: Please select supplier</a>
							</div>
                    	<div class="panel-body">
                       		<div class="col-md-6">
                            	<div class="form-group" id="divposition">
                                                <label>Select Supplier</label>
                                                    <select class="form-control" name="txtsupplier" id="txtsupplier"  required autofocus="">
                                                        <option value=""></option>
															<?php 
                                                            
																	@$result=mssql_query("SELECT uSupName FROM tblSupplier order by uSupName asc");
																	
																	if ($result==0){
																		
																	}else{
																		while($row=mssql_fetch_array($result))
																		{
																			 $uSupName = $row['uSupName'];
																			 ?>;
																			 
																			 <option value="<?php echo $uSupName; ?>"><?php echo $uSupName; ?></option>
																			 <?php
																		}
																	}
                                                          
                                                              ?>
                                                    </select>
                                                   
                                                
                                            </div>
                                            
                                            <div class="form-group">
									<button onClick="loadSupplier()" type="button" name="btn_save" class="btn btn-primary" >Load Supplier Item</button>
                                    <button type="button" onclick="document.location.href='POMaintenance.php'" class="btn btn-primary">Back To Main</button>
                               
									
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


										
												

<script type="text/javascript" charset="utf-8">
			function executeData(str){
				$.ajax({
							url: "POAdd.php",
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
				var txtsupplier = $('#txtsupplier').val()
				if (txtsupplier == ""){
					$(panelError).fadeIn(300);
				}else{
					executeData("LoadSupplier&txtsupplier="+txtsupplier);
				}
			}
	
</script>

