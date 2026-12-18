<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	
	$employeeid = $_SESSION['employeeid'];
	$employeename = $_SESSION['employeename'];
	
if($employeeid==''){
	$_SESSION['employeeid']='';
	echo"<script>document.location.href='login.php'</script>";
}else{
}
	
	$gmt = time() + (8 * 60 * 60);
			$date = date("m/d/Y");

if ($q <> ""){
	if ($q=="verifysku"){
		
		$txtsku = $_GET["txtsku"];
		@$result=mssql_query("SELECT * FROM tblproduct where uSKU = '$txtsku'");
		$row=mssql_num_rows($result);
		
			if ($row==0){
				echo "<script>errorMessage()</script>";
				exit();
			}
			
		$row=mssql_fetch_array($result);
		$txtproductdescription = $row['uDescription'];
		$uStockOnHand = $row['uStockOnHand'];
		
		echo "<script>$('#panelError').css({ 				
								'display': 'none'
													
							});
						document.getElementById('divsku').className= 'form-group'
						document.getElementById('txtproductdescription').value = '".$txtproductdescription."'
						document.getElementById('txtstockonhand').value = '".$uStockOnHand."'
						$('#txtquantity').focus();
			  </script>";
		
		exit();
	}else if ($q=="verifyupc"){
		$txtsku = $_GET["txtsku"];
		@$result=mssql_query("SELECT * FROM tblproduct where uupc = '$txtsku'");
		$row=mssql_num_rows($result);
		
			if ($row==0){
				echo "<script>errorMessage()</script>";
				exit();
			}
			
		$row=mssql_fetch_array($result);
		$txtproductdescription = $row['uDescription'];
		$uStockOnHand = $row['uStockOnHand'];
		
		echo "<script>$('#panelError').css({ 				
								'display': 'none'
													
							});
						document.getElementById('divsku').className= 'form-group'
						document.getElementById('txtproductdescription').value = '".$txtproductdescription."'
						document.getElementById('txtstockonhand').value = '".$uStockOnHand."'
						$('#txtquantity').focus();
			  </script>";
		
		exit();
	}else if($q=="addsku"){
		$txtsku = $_GET["txtsku"];
		$txtquantity = $_GET["txtquantity"];
		
		@$result=mssql_query("SELECT * FROM tblproduct where uSKU = '$txtsku'");
		$row=mssql_num_rows($result);
		
			if ($row==0){
				echo "<script>errorMessage()</script>";
				exit();
			}
			
		$row=mssql_fetch_array($result);
		$txtproductdescription = $row['uDescription'];
		$uupc = $row['uUPC'];
		$usku = $row['uSku'];
		$uStockOnHand = $row['uStockOnHand'] + $txtquantity;
		
		@$result=mssql_query("select * from tblstockadjustment");
		$row=mssql_num_rows($result);
		$row = $row + 1;
		
		@$result=mssql_query("insert into tblstockadjustment values('$row',
															'$usku',
															'$uupc',
															'$txtproductdescription',
															'$txtquantity',
															'$employeename',
															'$date'
															)");
					
		@$result=mssql_query("update tblproduct set ustockonhand = '$uStockOnHand' where uSKU = '$txtsku' ");
		@$result=mssql_query("update tblparam set uStockAdjustment = '$row'");
		
		echo "<script>loadPannel('success')</script>";
		exit();
		
		
		
	}else if($q=="addupc"){
		$txtsku = $_GET["txtsku"];
		$txtquantity = $_GET["txtquantity"];
		
		@$result=mssql_query("SELECT * FROM tblproduct where uupc = '$txtsku'");
		$row=mssql_num_rows($result);
		
			if ($row==0){
				echo "<script>errorMessage()</script>";
				exit();
			}
			
		$row=mssql_fetch_array($result);
		$txtproductdescription = $row['uDescription'];
		$uupc = $row['uUPC'];
		$usku = $row['uSku'];
		$uStockOnHand = $row['uStockOnHand'] + $txtquantity;
		
		@$result=mssql_query("select * from tblstockadjustment");
		$row=mssql_num_rows($result);
		$row = $row + 1;
		
		@$result=mssql_query("insert into tblstockadjustment values('$row',
															'$usku',
															'$uupc',
															'$txtproductdescription',
															'$txtquantity',
															'$employeename',
															'$date'
															)");
					
		@$result=mssql_query("update tblproduct set ustockonhand = '$uStockOnHand' where uupc = '$txtsku' ");
		@$result=mssql_query("update tblparam set uStockAdjustment = '$row'");
		
		echo "<script>loadPannel('success')</script>";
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
				<li class="active"><a href="StockAdjusment.php" >Main</a> / New Adjustment</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header">New Adjustment</h1>
			</div>
		</div><!--/.row-->
				
			<form action="" method="get">
                <div id="Data" style="width:100%;"></div>
            </form>
        
        
		<div class="row">
			<div class="col-lg-12">
				<div class="panel panel-default">
                    
                    
                    		<div id="panelSuccess" class="alert bg-success" role="alert">
								<svg class="glyph stroked checkmark"><use xlink:href="#stroked-checkmark"></use></svg> Adjustment saved successfully <a href="#" onClick="closePanel('success')" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
                
                       		<div id="panelError" class="alert bg-danger" role="alert">
								<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error: Please fill out all the required fields. <a onClick="closePanel('error')" href="#" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
							
                            
					<div class="panel-body">
						<div class="col-md-6">
							<form role="form" method="post" autocomplete ="off">
								<div class="form-group" id="divsku">
									<label>Enter SKU/BARCODE (press enter)</label>
									<input onKeyPress="logIn(event)" type="text" class="form-control" id="txtsku" name="txtsku" required autofocus>
								</div>
																
								<div class="form-group" id="divproductdescription">
									<label>Product Description</label>
									<input disabled type="text" class="form-control" name="txtproductdescription" id="txtproductdescription">
								</div>
 
								<div class="form-group" id="divstockonhand">
									<label>Stock On Hand</label>
									<input disabled type="text" class="form-control" name="txtstockonhand" id="txtstockonhand">
								</div>
								
								<div class="form-group" id="divquantity">
									<label>Quantity</label>
									<input onKeyUp="validateItemAdd('priceperuom')" type="text" class="form-control" name="txtquantity" id="txtquantity" required>
								</div>

								<div class="form-group">
									<button onClick="checkFields()" type="button" name="btn_save" class="btn btn-primary" >Save Item</button>
									<button type="reset" class="btn btn-primary">Clear Fields</button>
                                    
                                    <button type="button" onclick="document.location.href='StockAdjusment.php'" class="btn btn-primary">Back To Main</button>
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
<input onkeyup="executeData()" id="sku11" name="sku11" class='textFormat' type='text' size = "8"/>

<script type="text/javascript" charset="utf-8">
	function executeData(str){
		$.ajax({
					url: "StockAdjusment1.php",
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
		
		
		var checknow = "true";
		var txtsku = $("#txtsku").val();
		var txtproductdescription = $("#txtproductdescription").val();
		var txtquantity = $("#txtquantity").val();
		
			if (txtsku==""){
					document.getElementById("divsku").className= "form-group has-error"
					document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please enter SKU/BARCODE"
					$("#txtsku").focus()
					$("#panelSuccess").css({ 				
								'display': "none"
													
							});
					$(panelError).fadeIn(300);
					$("#txtsku").focus();
					return;
			}else{
				if(isNaN(document.getElementById('txtsku').value)){
					document.getElementById("divsku").className= "form-group has-error"
					document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: SKU\BARCODE must be a number"
					$("#txtsku").focus()
					$("#panelSuccess").css({ 				
								'display': "none"
													
							});
					$(panelError).fadeIn(300);
					$("#txtsku").focus();
					return;
				}else{
					if(txtproductdescription==""){
						document.getElementById("divsku").className= "form-group has-error"
						document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please enter an item to adjust"
						$("#txtsku").focus()
						$("#panelSuccess").css({ 				
									'display': "none"
														
								});
						$(panelError).fadeIn(300);
						$("#txtsku").focus();
						return;
					}else{
						if (txtquantity==""){
								document.getElementById("divquantity").className= "form-group has-error"
								document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please enter quantity"
								$("#txtquantity").focus()
								$("#panelSuccess").css({ 				
											'display': "none"
																
										});
								$(panelError).fadeIn(300);
								$("#txtquantity").focus();
								return;
						}else{
							if(isNaN(document.getElementById('txtquantity').value)){
								document.getElementById("divquantity").className= "form-group has-error"
								document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Quantity must be a number"
								$("#txtquantity").focus()
								$("#panelSuccess").css({ 				
											'display': "none"
																
										});
								$(panelError).fadeIn(300);
								$("#txtquantity").focus();
								return;
							}else{
								if (txtsku.length < 13){
									executeData("addsku&txtsku=" + txtsku + "&txtquantity=" + txtquantity)
								}else{
									executeData("addupc&txtsku=" + txtsku+ "&txtquantity=" + txtquantity)
								}
							}
						}
					}
				}
			}
		
		

		
	}
	
	function loadPannel(ss){
		if (ss == "true"){
			$(panelError).fadeIn(300);
		}else{
			$(panelSuccess).fadeIn(300);
			document.getElementById("txtsku").value = ""
			document.getElementById("txtquantity").value = ""
			document.getElementById("txtproductdescription").value = ""
			document.getElementById("txtstockonhand").value = ""
			$("#txtsku").focus();
			
			$("#panelError").css({ 				
							'display': "none"
												
						});
			document.getElementById("divsku").className= "form-group"
			document.getElementById("divquantity").className= "form-group"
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
	
	function errorMessage(){

				document.getElementById("divsku").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item not found";
				$("#txtsku").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
		
	}
	
	function logIn(evt){
		var txtsku = $("#txtsku").val();
		kyCde = evt.keyCode|evt.which;
	
	if(kyCde == 13){
			if (txtsku==""){
				document.getElementById("divsku").className= "form-group has-error"
					document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please enter SKU/BARCODE"
					$("#txtsku").focus()
					$("#panelSuccess").css({ 				
								'display': "none"
													
							});
					$(panelError).fadeIn(300);
					$("#txtsku").focus();
					return;
			}else{
				if(isNaN(document.getElementById('txtsku').value)){
					document.getElementById("divsku").className= "form-group has-error"
					document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: SKU\BARCODE must be a number"
					$("#txtsku").focus()
					$("#panelSuccess").css({ 				
								'display': "none"
													
							});
					$(panelError).fadeIn(300);
					$("#txtsku").focus();
					return;
				}else{
					if (txtsku.length < 13){
						executeData("verifysku&txtsku=" + txtsku)
					}else{
						executeData("verifyupc&txtsku=" + txtsku)
					}
				}
			}
		}
	}

</script>