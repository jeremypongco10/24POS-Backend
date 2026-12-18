<?php
	if(!isset($_SESSION)) { session_start(); }
	include("../dbconfig/config.php");
	$uCode = $_SESSION['itemno123'];
	
	$q = $_GET["action"];
	$gmt = time() + (8 * 60 * 60);
	$date = date("d/m/Y");
	//$date = date("m/d/Y");

if ($q <> ""){
	if($q=="delete"){
		
		$ctrlNo = $_GET["ctrlNo"];
		$ttime =  $_GET["ttime"];
		
		@$result=mssql_query("SELECT * FROM tblproduct where uCode = '$ctrlNo'");
		$row=mssql_fetch_array($result);
		$txtsku = $row['uSku'];
		$txtbarcode = $row['uUPC'];
		$txtproductdescription = $row['uDescription'];
		$txtposprice = $row['uPOSPrice'];
		@$result=mssql_query("select * from tblItemHistory");
		$row=mssql_num_rows($result) + 1;													
		@$result=mssql_query("insert into tblItemHistory values('$row',
															'$txtsku',
															'$txtbarcode',
															'$txtproductdescription',
															'Delete Item',
															'$txtposprice',
															'$txtposprice',
															'$date',
															'$ttime')");
		
		@$result=mssql_query("delete from tblProduct where uCode = '$ctrlNo'");
		
		echo "<script> document.location.href='ItemMaintenancekapalit.php' </script>";
		
		$q = "";
		exit();
	}else if ($q=="SaveItem"){
		
		$txtsku = $_GET["txtsku"];
		$txtbarcode = $_GET["txtbarcode"];
		$txtproductdescription = strtoupper($_GET["txtproductdescription"]);
		$txtsupplier = $_GET["txtsupplier"];
		$txtcategory = $_GET["txtcategory"];
		$txtbrand = $_GET["txtbrand"];
		$txtuom = $_GET["txtuom"];
		$txtqtyperuom = $_GET["txtqtyperuom"];
		$txtpriceperuom = $_GET["txtpriceperuom"];
		$txtposprice = $_GET["txtposprice"];
		$txtunderstock = $_GET["txtunderstock"];
		$txtposdescription = $_GET["txtposdescription"];
		$txtvatable = $_GET["txtvatable"];
		$txtpriceperpiece =  $_GET["txtpriceperpiece"];
		$txtcode = $_GET["txtcode"];
		$ttime =  $_GET["ttime"];
		$txtbinlocation =  $_GET["txtbinlocation"];
		
		
		@$result=mssql_query("SELECT * FROM tblproduct where uSKU = '$txtsku' and uCode != '$txtcode'");
		$row=mssql_num_rows($result);
		
			if ($row<>0){

				echo "<script>errorMessage('sku')</script>";
				exit();
			}
			
		@$result=mssql_query("SELECT * FROM tblproduct where uUPC = '$txtbarcode' and uCode != '$txtcode'");
		$row=mssql_num_rows($result);
		
			if ($row<>0){

				echo "<script>errorMessage('upc')</script>";
				exit();
			}else{
		@$result=mssql_query("SELECT * FROM tblproduct where uCode = '$txtcode'");
		$row=mssql_fetch_array($result);
		$txtoldprice = $row['uPOSPrice'];
		
		@$result=mssql_query("update tblproduct set uSku = '$txtsku',
													uDescription = '$txtproductdescription',
													uUPC = '$txtbarcode',
													uSupplier = '$txtsupplier',
													uCategory = '$txtcategory',
													uBrand = '$txtbrand',
													uUOM =	'$txtuom',
													uQtyPerUOM ='$txtqtyperuom',
													uPricePerUOM ='$txtpriceperuom',
													uPOSPrice='$txtposprice',
													uCriticalLevel='$txtunderstock',
													uPriceperpiece='$txtpriceperpiece',
													uPOSDescription='$txtposdescription',
													uVat='$txtvatable',
													uCode = '$txtsku',
													uBinLocation = '$txtbinlocation'
													where uCode = '$txtcode'");
													
		@$result=mssql_query("select * from tblItemHistory");
		$row=mssql_num_rows($result) + 1;													
		@$result=mssql_query("insert into tblItemHistory values('$row',
															'$txtsku',
															'$txtbarcode',
															'$txtproductdescription',
															'Update Item',
															'$txtoldprice',
															'$txtposprice',
															'$date',
															'$ttime')");
															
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
				<li class="active"><a href="ItemMaintenancekapalit.php" >Main</a> / <a href="ItemMaintenanceview.php" >Item View</a>  / Item Edit</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header">Item Maintenance</h1>
			</div>
		</div><!--/.row-->
				
			<form action="" method="get">
                <div id="Data" style="width:100%;"></div>
            </form>
        
        
		<div class="row">
			<div class="col-lg-12">
				<div class="panel panel-default">
					<div class="panel-heading">Edit Item Record</div>
                    
                    
                    		<div id="panelSuccess" class="alert bg-success" role="alert">
								<svg class="glyph stroked checkmark"><use xlink:href="#stroked-checkmark"></use></svg> Item saved successfully <a href="#" onClick="closePanel('success')" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
                
                       		<div id="panelError" class="alert bg-danger" role="alert">
								<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error: Please fill out all the required fields. <a onClick="closePanel('error')" href="#" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
							
                            
					<div class="panel-body">
						<div class="col-md-6">
							<form role="form" method="post" autocomplete ="off">
								<div class="form-group" id="divsku">
									<label>SKU</label>
									<input onKeyUp="validateItemAdd('sku')" type="text" class="form-control" id="txtsku" name="txtsku" required autofocus>
								</div>
								
								<div class="form-group" id="divupc">
									<label>Barcode</label>
									<input onKeyUp="validateItemAdd('upc')" type="text" class="form-control" name="txtbarcode" id="txtbarcode" required>
								</div>
																
								<div class="form-group" id="divproductdescription">
									<label>Product Description</label>
									<input type="text" class="form-control" name="txtproductdescription" id="txtproductdescription" required>
								</div>
								
								<div class="form-group" id="divsupplier">
									<label>Supplier</label>
									<select class="form-control" name="txtsupplier" id="txtsupplier" required>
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
                                
                                <div class="form-group" id="divcategory">
									<label>Category</label>
									<select class="form-control" name="txtcategory" id="txtcategory" required>
                                    	<option value=""></option>
                                    	<?php 
											@$result=mssql_query("SELECT uCategoryName FROM tblCategory order by uCategoryName asc");
											
											if ($result==0){
												
											}else{
												while($row=mssql_fetch_array($result))
												{
										 			 $uCategoryName = $row['uCategoryName'];
													 ?>;
                                                     
													 <option value="<?php echo $uCategoryName; ?>"><?php echo $uCategoryName; ?></option>
                                                     <?php
												}
											}
										  
												?>
										
									</select>
								</div>
                                
                                <div class="form-group" id="divbrand">
									<label>Brand</label>
									<select class="form-control" name="txtbrand" id="txtbrand" required>
                                    	<option value=""></option>
                                    	<?php 
											@$result=mssql_query("SELECT uBrandName FROM tblBrand order by uBrandName asc");
											
											if ($result==0){
												
											}else{
												while($row=mssql_fetch_array($result))
												{
										 			 $uBrandName = $row['uBrandName'];
													 ?>;
                                                     
													 <option value="<?php echo $uBrandName; ?>"><?php echo $uBrandName; ?></option>
                                                     <?php
												}
											}
										  
												?>
										
									</select>
								</div>
                                
                                <div class="form-group" id="divuom">
									<label>UOM</label>
									<select class="form-control" name="txtuom" id="txtuom" required>
                                    	<option value=""></option>
                                    	<?php 
											@$result=mssql_query("SELECT uUOMName FROM tbluom order by uUOMName asc");
											
											if ($result==0){
												
											}else{
												while($row=mssql_fetch_array($result))
												{
										 			 $uUOMName = $row['uUOMName'];
													 ?>;
                                                     
													 <option value="<?php echo $uUOMName; ?>"><?php echo $uUOMName; ?></option>
                                                     <?php
												}
											}
										  
												?>
										
									</select>
								</div>
								
								<div class="form-group" id="divqtyperuom">
									<label>Quantity Per UOM</label>
									<input onKeyUp="validateItemAdd('qtyperuom')" type="text" class="form-control" name="txtqtyperuom" id="txtqtyperuom" required>
								</div>
								
								<div class="form-group" id="divpriceperuom">
									<label>Cost Price Per UOM</label>
									<input onKeyUp="validateItemAdd('priceperuom')" type="text" class="form-control" name="txtpriceperuom" id="txtpriceperuom" required>
								</div>
                                
                                <div class="form-group">
									<label>Cost Price Per Piece</label>
									<input disabled = "disabled" type="text" class="form-control" id="txtpriceperpiece" name="txtpriceperpiece">
								</div>
                                
                                <div class="form-group" id="divposprice">
									<label>SRP/POS Price</label>
									<input onKeyUp="validateItemAdd('posprice')" type="text" class="form-control" name="txtposprice" id="txtposprice" required>
								</div>
                                
                                <div class="form-group"  id="divunderstock">
									<label>Under Stock Level Per Piece</label>
									<input onKeyUp="validateItemAdd('understock')" type="text" class="form-control" name="txtunderstock"  id="txtunderstock"required>
								</div>
                                
                                <div class="form-group" id="divposdescription">
									<label>POS Description</label>
									<input type="text" class="form-control" name="txtposdescription" id="txtposdescription" required>
								</div>

								<div class="form-group" id="divbinlocation">
									<label>BIN Location</label>
									<select class="form-control" name="txtbinlocation" id="txtbinlocation" required>
                                    	<option value=""></option>
                                    	<?php 
											@$result=mssql_query("SELECT uBinLocationName FROM tblBinLocation order by uBinLocationName asc");
											
											if ($result==0){
												
											}else{
												while($row=mssql_fetch_array($result))
												{
										 			 $uBinLocationName = $row['uBinLocationName'];
													 ?>;
                                                     
													 <option value="<?php echo $uBinLocationName; ?>"><?php echo $uBinLocationName; ?></option>
                                                     <?php
												}
											}
										  
												?>
										
									</select>
								</div>
                                
                                <div class="form-group" >
                                	<label>Vatable</label>
                                    <select class="form-control"  id="txtvatable" name="txtvatable" required>
										<option value="Yes">Yes</option>
										<option value="No">No</option>
									</select>
                                </div>
								
								
								<div class="form-group">
									<button onClick="checkFields()" type="button" name="btn_save" class="btn btn-primary" >Save Item</button>
									<button type="button" onclick="document.location.href='ItemMaintenancekapalit.php'" class="btn btn-primary">Back To Main</button>
									<button type='button' onclick="deletePOS('<?php echo $uCode; ?>')" class='btn btn-danger btn-sm'>Delete Item</button>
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
		
		@$result=mssql_query("SELECT * FROM tblProduct where uUPC = '$uCode'");
		if ($result==0){
		}else{
			$row=mssql_fetch_array($result);
			
			$txtsku = $row['uSku'];
			$txtbarcode = $row['uUPC'];
			$txtproductdescription = $row['uDescription'];
			$txtsupplier = $row['uSupplier'];
			$txtcategory = $row['uCategory'];
			$txtbrand = $row['uBrand'];
			$txtuom = $row['uUOM'];
			$txtqtyperuom = $row['uQtyPerUOM'];
			$txtpriceperuom = $row['uPricePerUOM'];
			$txtposprice = $row['uPOSPrice'];
			$txtunderstock = $row['uCriticalLevel'];
			$txtposdescription = $row['uPOSDescription'];
			$txtvatable = $row['uVat'];
			$txtpriceperpiece = $row['uPriceperpiece'];
			$txtcode = $row['uCode'];
			$txtbinlocation = $row['uBinLocation'];
	
		echo "<script>
			document.getElementById('txtsku').value = '".$txtsku."'
			document.getElementById('txtbarcode').value = '".$txtbarcode."'
			document.getElementById('txtproductdescription').value = '".$txtproductdescription."'
			document.getElementById('txtsupplier').value = '".$txtsupplier."'
			document.getElementById('txtcategory').value = '".$txtcategory."'
			document.getElementById('txtbrand').value = '".$txtbrand."'
			document.getElementById('txtuom').value = '".$txtuom."'
			document.getElementById('txtqtyperuom').value = '".$txtqtyperuom."'
			document.getElementById('txtpriceperuom').value = '".$txtpriceperuom."'
			document.getElementById('txtposprice').value = '".$txtposprice."'
			document.getElementById('txtunderstock').value = '".$txtunderstock."'
			document.getElementById('txtposdescription').value = '".$txtposdescription."'
			document.getElementById('txtvatable').value = '".$txtvatable."'
			document.getElementById('txtpriceperpiece').value = '".$txtpriceperpiece."'
			document.getElementById('txtcode').value = '".$txtcode."'
			document.getElementById('txtbinlocation').value = '".$txtbinlocation."'
			</script>";
		}
	}
?>

<input onkeyup="executeData()" id="sku11" name="sku11" class='textFormat' type='text' size = "8"/>

<script type="text/javascript" charset="utf-8">
	function executeData(str){
		$.ajax({
					url: "ItemEdit.php",
					type: "GET",
					data: 'action='+str,
						beforeSend: function() {
			
						},
						success: function(Data){
						
							$("#Data").html(Data);
							
						
					}				
				});	
					
	}		
	
	function validateItemAdd(str){
		
		var txtsku = $("#txtsku").val();
		var txtbarcode = $("#txtbarcode").val();
		var txtproductdescription = $("#txtproductdescription").val();
		var txtsupplier = $("#txtsupplier").val();
		var txtcategory = $("#txtcategory").val();
		var txtbrand = $("#txtbrand").val();
		var txtuom = $("#txtuom").val();
		var txtqtyperuom = $("#txtqtyperuom").val();
		var txtpriceperuom = $("#txtpriceperuom").val();
		var txtposprice = $("#txtposprice").val();
		var txtunderstock = $("#txtunderstock").val();
		
	
		if (str=='sku'){
			if(isNaN(document.getElementById('txtsku').value)){
					document.getElementById("divsku").className= "form-group has-error"
					$("#txtsku").focus();
					return;
				}else{
					document.getElementById("divsku").className= "form-group"
					$("#txtsku").focus();
					return;
				}
		}
		
		if (str=='upc'){
			
			if(isNaN(document.getElementById('txtbarcode').value)){
					document.getElementById("divupc").className= "form-group has-error"
					$("#txtbarcode").focus();
					return;
				}else{
					
						document.getElementById("divupc").className= "form-group"
						$("#txtbarcode").focus();
						return;
					
				}
		}	
		
		if (str=='qtyperuom'){
			if(isNaN(document.getElementById('txtqtyperuom').value)){
					document.getElementById("divqtyperuom").className= "form-group has-error"
					$("#txtqtyperuom").focus();
					return;
				}else{
					
						document.getElementById("divqtyperuom").className= "form-group"
						//$("#txtqtyperuom").focus();
						
						if (txtpriceperuom == ""){
						}else{
							
							document.getElementById("txtpriceperpiece").value=  txtpriceperuom / txtqtyperuom
						}
						
					
				}
		}
		
		if (str=='priceperuom'){
			
			if(isNaN(document.getElementById('txtpriceperuom').value)){
					document.getElementById("divpriceperuom").className= "form-group has-error"
					$("#txtpriceperuom").focus();
					return;
				}else{
					
						document.getElementById("divpriceperuom").className= "form-group"
						//$("#txtpriceperuom").focus();
						if (txtqtyperuom == ""){
							
						}else{
							
							document.getElementById("txtpriceperpiece").value =  txtpriceperuom /txtqtyperuom
						}
						
					
				}
		}
		
		if (str=='posprice'){
			
			if(isNaN(document.getElementById('txtposprice').value)){
					document.getElementById("divposprice").className= "form-group has-error"
					$("#txtposprice").focus();
					return;
				}else{
					
						document.getElementById("divposprice").className= "form-group"
						$("#txtposprice").focus();
						return;
					
				}
		}
		
		if (str=='understock'){
			
			if(isNaN(document.getElementById('txtunderstock').value)){
					document.getElementById("divunderstock").className= "form-group has-error"
					$("#txtunderstock").focus();
					return;
				}else{
					
						document.getElementById("divunderstock").className= "form-group"
						$("#txtunderstock").focus();
						return;
					
				}
		}
		
		
	}
	
	function checkFields(){
		
		
		var checknow = "true";
		var txtsku = $("#txtsku").val();
		var txtbarcode = $("#txtbarcode").val();
		var txtproductdescription = $("#txtproductdescription").val();
		var txtsupplier = $("#txtsupplier").val();
		var txtcategory = $("#txtcategory").val();
		var txtbrand = $("#txtbrand").val();
		var txtuom = $("#txtuom").val();
		var txtqtyperuom = $("#txtqtyperuom").val();
		var txtpriceperuom = $("#txtpriceperuom").val();
		var txtposprice = $("#txtposprice").val();
		var txtunderstock = $("#txtunderstock").val();
		var txtposdescription = $("#txtposdescription").val();
		var txtvatable = $("#txtvatable").val();
		var txtpriceperpiece =  $("#txtpriceperpiece").val();
		var txtcode = $("#txtcode").val();
		var txtbinlocation = $("#txtbinlocation").val();
		
		
		if (txtsku == ""){
			document.getElementById("divsku").className= "form-group has-error"
			checknow = "false"
		}else{
			
			if(isNaN(document.getElementById('txtsku').value)){
				document.getElementById("divsku").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: SKU must be a number"
				$("#txtsku").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
				return;
			}else{
				document.getElementById("divsku").className= "form-group"
			}
			
		}
		
		if (txtbarcode == ""){
			document.getElementById("divupc").className= "form-group has-error"
			checknow = "false";
		}else{
			if(isNaN(document.getElementById('txtbarcode').value)){
				document.getElementById("divupc").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Barcode must be a number"
				$("#txtsku").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
				return;
			}else{
				document.getElementById("divupc").className= "form-group"
			}
			
		}
		
		if (txtproductdescription == ""){
			document.getElementById("divproductdescription").className= "form-group has-error"
			checknow = "false";
		}else{
			document.getElementById("divproductdescription").className= "form-group"
		}
		
		if (txtsupplier == ""){
			document.getElementById("divsupplier").className= "form-group has-error"
			checknow = "false";
		}else{
			document.getElementById("divsupplier").className= "form-group"
		}
		
		if (txtcategory == ""){
			document.getElementById("divcategory").className= "form-group has-error"
			checknow = "false";
		}else{
			document.getElementById("divcategory").className= "form-group"
		}
		
		if (txtbrand == ""){
			document.getElementById("divbrand").className= "form-group has-error"
			checknow = "false";
		}else{
			document.getElementById("divbrand").className= "form-group"
		}
		
		if (txtuom  == ""){
			document.getElementById("divuom").className= "form-group has-error"
			checknow = "false";
		}else{
			document.getElementById("divuom").className= "form-group"
		}
		
		if (txtqtyperuom == ""){
			document.getElementById("divqtyperuom").className= "form-group has-error"
			checknow = "false";
		}else{
			if(isNaN(document.getElementById('txtqtyperuom').value)){
				document.getElementById("divqtyperuom").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Quantity per UOM must be a number"
				$("#txtsku").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
				return;
			}else{
				document.getElementById("divqtyperuom").className= "form-group"
				
			}
		}
		
		if (txtpriceperuom == ""){
			document.getElementById("divpriceperuom").className= "form-group has-error"
			checknow = "false";
		}else{
			if(isNaN(document.getElementById('txtpriceperuom').value)){
				document.getElementById("divpriceperuom").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Price per UOM must be an amount"
				$("#txtsku").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
				return;
			}else{
				document.getElementById("divpriceperuom").className= "form-group"
				
			}
		}
		
		if (txtposprice == ""){
			document.getElementById("divposprice").className= "form-group has-error"
			checknow = "false";
		}else{
			if(isNaN(document.getElementById('txtposprice').value)){
				document.getElementById("divposprice").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: POS Price must be an amount"
				$("#txtsku").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
				return;;
			}else{
				
				document.getElementById("divposprice").className= "form-group"
			}
		}
		
		if (txtposdescription == ""){
			document.getElementById("divposdescription").className= "form-group has-error"
			checknow = "false";
		}else{
			document.getElementById("divposdescription").className= "form-group"
		}
		
		if (txtunderstock == ""){
			document.getElementById("divunderstock").className= "form-group has-error"
			checknow = "false";
		}else{
			if(isNaN(document.getElementById('txtunderstock').value)){
				document.getElementById("divunderstock").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Understock must be a number"
				$("#txtsku").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
				return;;
			}else{
				document.getElementById("divunderstock").className= "form-group"
			}
		}
		
		
		if (checknow == "false"){
			document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please fill out all the required fields"
			$("#panelSuccess").css({ 				
							'display': "none"
												
						});
			$(panelError).fadeIn(300);
			$("#txtsku").focus()
			
		}else{
			
			if (txtbarcode.length != 13){
				document.getElementById("divupc").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Barcode is consist of 13 numbers"
				$("#txtbarcode").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
			}else if (txtqtyperuom<=0){
				document.getElementById("divqtyperuom").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Quantity per UOM must not equal to 0"
				$("#txtsku").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
			}else if (txtpriceperuom<=0){
				document.getElementById("divpriceperuom").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Price per UOM must not equal to 0"
				$("#txtsku").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
			}else{
				
				var d = new Date();
				var ttime = d.toLocaleTimeString();
			
			executeData("SaveItem&txtsku="+txtsku+"&txtbarcode="+txtbarcode+"&txtproductdescription="+txtproductdescription+"&txtsupplier="+txtsupplier+"&txtcategory="+txtcategory+"&txtbrand="+txtbrand+"&txtuom="+txtuom+"&txtqtyperuom="+txtqtyperuom+"&txtpriceperuom="+txtpriceperuom+"&txtposprice="+txtposprice+"&txtunderstock="+txtunderstock+"&txtposdescription="+txtposdescription+"&txtvatable="+txtvatable+"&txtpriceperpiece="+txtpriceperpiece+"&txtcode="+txtcode+"&ttime="+ttime+"&txtbinlocation="+txtbinlocation);
			
			
			
			}
		
		}
		
	}
	
	function loadPannel(ss){
		if (ss == "true"){
			$(panelError).fadeIn(300);
		}else{
					var r=confirm("Update successfully! Do you want to go back to the previous filtered item?")
					if (r==true)
					{
						document.location.href='ItemMaintenanceView.php'
					}
					else
					{
						document.location.href='ItemMaintenancekapalit.php'
					}
					
				
			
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
		if (str=='sku'){
				document.getElementById("divupc").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: SKU already exist";
				$("#txtsku").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
		}else if (str=='upc'){
			document.getElementById("divupc").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: BARCODE already exist";
				$("#txtbarcode").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
		}
	}
	
	function deletePOS(sss)
			{
				var txtcode = $("#txtcode").val();
				var isDeleteUser = confirm("Do you want to delete this record?");
				if (isDeleteUser)
				{
					
					var d = new Date();
					var ttime = d.toLocaleTimeString();
					
					executeData("delete&ctrlNo="+txtcode+"&ttime="+ttime)
					
				}
			}

</script>