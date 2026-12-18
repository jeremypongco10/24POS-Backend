<?php if(!isset($_SESSION)) { session_start(); }

	include("../dbconfig/config.php");
	$uCode = $_SESSION['itemno'];
	
	$gmt = time() + (8 * 60 * 60);
	$date = date("m/d/Y");
	$q = $_GET["action"];
	
	$employeeid = $_SESSION['employeeid'];
	$employeename = $_SESSION['employeename'];
if($employeeid==''){
	$_SESSION['employeeid']='';
	echo"<script>document.location.href='login.php'</script>";
}else{
}
	
	if ($q <> ""){
		if($q=="createreportsku"){
			$txtsku = $_GET["txtsku"];
			@$result=mssql_query("SELECT * FROM tblproduct where uSKU = '$txtsku'");
			$row=mssql_num_rows($result);
			
				if ($row==0){
					echo "<script>errorMessage()</script>";
					exit();
				}
			
			$row=mssql_fetch_array($result);
			$uSKU = $row['uSku'];
			$uDescription = $row['uDescription'];
			$uUPC = $row['uUPC'];
			$uStockOnHand = $row['uStockOnHand'];
			
				@$result1=mssql_query("SELECT * FROM tblBundleItems where uBundlingCode = '' and uSku = '$uSKU'");
				$row2=mssql_num_rows($result1);
			
				if ($row2!=0){
					echo "<script>errorMessage123()</script>";
					exit();
				}

			echo "<script> document.getElementById('txtsku').value = '".$uSKU."' </script>";
			echo "<script> document.getElementById('txtdescription').value = '".$uDescription."' </script>";
			echo "<script> document.getElementById('txtonhand').value = '".$uStockOnHand."' </script>";
			echo "<script> $('#txtquantity').focus(); </script>";
			exit();
		}else if($q=="createreportupc"){
			$txtsku = $_GET["txtsku"];
			@$result=mssql_query("SELECT * FROM tblproduct where uupc = '$txtsku'");
			$row=mssql_num_rows($result);
			
				if ($row==0){
					echo "<script>errorMessage()</script>";
					exit();
				}
				
			$row=mssql_fetch_array($result);
			$uSKU = $row['uSku'];
			$uDescription = $row['uDescription'];
			$uUPC = $row['uUPC'];
			$uStockOnHand = $row['uStockOnHand'];
			
				@$result1=mssql_query("SELECT * FROM tblBundleItems where uBundlingCode = '' and uUPC = '$txtsku'");
				$row2=mssql_num_rows($result1);
			
				if ($row2!=0){
					echo "<script>errorMessage123()</script>";
					exit();
				}
				
			echo "<script> document.getElementById('txtsku').value = '".$uSKU."' </script>";
			echo "<script> document.getElementById('txtdescription').value = '".$uDescription."' </script>";
			echo "<script> document.getElementById('txtonhand').value = '".$uStockOnHand."' </script>";
			echo "<script> $('#txtquantity').focus(); </script>";
			exit();
		}else if($q=="addItemtoTable"){
		
			
			$txtsku = $_GET["txtsku"];
			$txtquantity = $_GET["txtquantity"];
			
			
			@$result=mssql_query("SELECT * FROM tblproduct where uSku = '$txtsku'");
			$row=mssql_fetch_array($result);
			$uSKU = $row['uSku'];
			$uDescription = $row['uDescription'];
			$uUPC = $row['uUPC'];
			$uStockOnHand = $row['uQtyPerUOM'];
			
			
			
				@$result1=mssql_query("SELECT * FROM tblBundleItems");
				$row2=mssql_num_rows($result1);
				$uSeq = $row2 + 1;
			
			@$result=mssql_query("insert into tblBundleItems values('','$uSKU','$uUPC','$uDescription','$txtquantity','$uSeq','')");
			echo"<script>document.location.href='MakeupItems.php'</script>";
			
			exit();	
		}else if($q=="CancelBundle"){
			@$result=mssql_query("delete tblBundleItems where uBundlingCode = ''");
			echo"<script>document.location.href='MakeupItemMaintenance.php'</script>";
			exit();
		}else if($q=="deleteItem"){
			$uSKU = $_GET["uSKU"];
			@$result=mssql_query("delete tblbundleItems where uSku = '$uSKU' and uBundlingCode = ''");
			echo"<script>document.location.href='MakeupItems.php'</script>";
			exit();
		}else if($q=="AddItem"){
						
			$txtsku = $_GET["txtsku1"];
			$txtbarcode = $_GET["txtupc1"];
			$txtproductdescription = strtoupper($_GET["txtdescription1"]);
			$txtonhand = $_GET["txtquantity1"];
			$txtposdescription = strtoupper($_GET["txtpos1"]);
			$txtposprice = $_GET["txtprice1"];
			$ttime =  $_GET["ttime"];
			
			@$result=mssql_query("SELECT * FROM tblBundleItems where uBundlingCode = '' order by uSeq asc");
			$row=mssql_num_rows($result);
				if ($row==0){
					echo "<script>errorMessage1('bb')</script>";
					exit();
				}
			
			@$result=mssql_query("SELECT * FROM tblproduct where uSKU = '$txtsku'");
			$row=mssql_num_rows($result);
			
				if ($row<>0){
	
					echo "<script>errorMessage1('sku')</script>";
					exit();
				}
				
			@$result=mssql_query("SELECT * FROM tblproduct where uUPC = '$txtbarcode'");
			$row=mssql_num_rows($result);
			
				if ($row<>0){
	
					echo "<script>errorMessage1('upc')</script>";
					exit();
				}else{
									
			@$result=mssql_query("select * from tblparam");
			$row=mssql_fetch_array($result);
			$row123 = $row['uBundlincCode'] + 1;
			
			@$result=mssql_query("insert into tblproduct values('$txtsku',
																'$txtproductdescription',
																'$txtbarcode',
																'N/A',
																'N/A',
																'N/A',
																'PK2',
																'1',
																'1',
																'$txtposprice',
																'$txtonhand',
																'$txtonhand',
																'$txtposprice',
																'$txtposdescription',
																'Yes',
																'$txtsku',
																 '')");
																
			@$result=mssql_query("select * from tblItemHistory");
			$row=mssql_num_rows($result) + 1;													
			@$result=mssql_query("insert into tblItemHistory values('$row',
																'$txtsku',
																'$txtbarcode',
																'$txtproductdescription',
																'Add New Bunling Item',
																'0.00',
																'$txtposprice',
																'$date',
																'$ttime')");
																
		@$result=mssql_query("select * from tblBundle");
		$row=mssql_num_rows($result) + 1;			
													
		@$result=mssql_query("insert into tblBundle values('BundlingCode-$row123',
																'$txtbarcode',
																'$txtsku',
																'$txtproductdescription',
																'$txtonhand',
																'$txtposprice',
																'$date',
																'$ttime',
																'$row')");
					
					
					
					
					
					
					
		$qtynaileless = 0;
        $skunaileless = "";
        $qtyngproduct = 0;
			
			
			
		@$result=mssql_query("SELECT * FROM tblBundleItems where uBundlingCode = ''");
		$row=mssql_num_rows($result);
			if ($row==0){
								
			}else{
				while($row=mssql_fetch_array($result))
				{
				  $qtynaileless = $row['uQty'];
				  $skunaileless = $row['uSKU'];		

				  @$result1=mssql_query("select *  from tblProduct where usku = '$skunaileless'");	
				  $row1=mssql_fetch_array($result1);
				  $qtyngproduct = $row1['uStockOnHand'];

				  $qtynaileless = $qtyngproduct - $qtynaileless;

				  @$result1=mssql_query("update tblProduct set ustockonhand = '$qtynaileless' where usku = '$skunaileless'");	
				  
				}
			}
			
			
			
					@$result=mssql_query("update tblparam set uBundlincCode = '$row123'");
				
			
					@$result=mssql_query("update tblBundleItems set uBundlingCode = 'BundlingCode-$row123' where uBundlingCode = ''");
					
					$_SESSION['bcode'] = 'BundlingCode-'.$row123;
					$_SESSION['ttime'] = $ttime;
		
				echo"<script>window.open('../modules/MakeupItemsReportGen.php')</script>";
					
					echo"<script>document.location.href='MakeupItemMaintenance.php'</script>";
					exit();		
				}
		}else if($q=="randomsku"){
			
			
			for ($xx = 0; $xx < 1; $x){
				$num = '';
				for ($i = 0; $i < 6; $i++){
					$num .= rand(1,9);
				}
				
				@$result=mssql_query("SELECT * FROM tblproduct where usku = '$num'");
				$row=mssql_num_rows($result);
				if ($row == 0 ){
					$xx = 3;
				}else{				}
			}
			
			
			
			echo "<script> document.getElementById('txtsku1').value = '".$num."' </script>";
			exit();
		}else if($q=="randomupc"){
			
			
			for ($xx = 0; $xx < 1; $x){
				$num = '';
				for ($i = 0; $i < 13; $i++){
					$num .= rand(0,9);
				}
				
				@$result=mssql_query("SELECT * FROM tblproduct where uupc = '$num'");
				$row=mssql_num_rows($result);
				if ($row == 0 ){
					$xx = 3;
				}else{				
				}
			}
			
			
			
			echo "<script> document.getElementById('txtupc1').value = '".$num."' </script>";
			exit();
		}
	}
	


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	
<title>POS System</title>
</head>
		<link href="../media/lumino/css/bootstrap.min.css" rel="stylesheet">
        <link href="../media/lumino/css/datepicker3.css" rel="stylesheet">
        <link href="../media/lumino/css/bootstrap-table.css" rel="stylesheet">
        <link href="../media/lumino/css/styles.css" rel="stylesheet">
<link href="../media/lumino/css/modern.css" rel="stylesheet">
<script src="../media/js/compat.js"></script>
		<script src="../media/lumino/js/lumino.glyphs.js"></script>
		<script src="../media/lumino/js/jquery-1.11.1.min.js"></script>
        <script src="../media/lumino/js/bootstrap.min.js"></script>
        <script src="../media/lumino/js/chart.min.js"></script>
        <script src="../media/lumino/js/chart-data.js"></script>
        <script src="../media/lumino/js/easypiechart.js"></script>
        <script src="../media/lumino/js/easypiechart-data.js"></script>
        <script src="../media/lumino/js/bootstrap-datepicker.js"></script>
        <script src="../media/lumino/js/bootstrap-table.js"></script>
        <script src="../media/js/numeral.js"></script>
        
<body onload="getpopupAdd()">
		

		<form action="" method="get">
            <div id="Data" style="width:100%;"></div>
            <span id='#yeah1-box' class='yeah1-window'></span>
        </form>
        
        
        
        <div class='col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main'>			
		<div class='row'>
			<ol class='breadcrumb'>
				<li><a href='#'><svg class='glyph stroked home'><use xlink:href='#stroked-home'></use></svg></a></li>
				<li class='active'><a href="MakeupItemMaintenance.php" >Main</a> / Bundling Items</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Bundling Items</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
            				
				<div class='panel panel-default'>
                			<div id="panelSuccess" class="alert bg-success" role="alert">
								<svg class="glyph stroked checkmark"><use xlink:href="#stroked-checkmark"></use></svg> Item saved successfully <a href="#" onClick="closePanel('success')" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
                
                       		<div id="panelError" class="alert bg-danger" role="alert">
								<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error: Please fill out all the required fields. <a onClick="closePanel('error')" href="#" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
  					
                    
                        <div class='panel-body'>
                                    		
                                        <table  border="0" width="100%">
                                            
                                            
                                            
                                            
                                            <tr height="10px" >
                                                <td colspan="6">
                                                
                                               
                                                
                                                    <table border="0" width="100%" height="100%" id="borderhyeah">
                                                    
                                                    	<tr height="10">
                                                            <td colspan="10"></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="2%"><font size="2"/>&nbsp;SKU/UPC:</td>
                                                            <td align="left" width="13%"><input autofocus="" id="txtsku" name="txtsku" class="form-control" type='text' size = "8"  onchange="validateInput()" autofocus /></td>
                                                            <td width="4%"><font size="2"/>&nbsp;Description:</td>
                                                            <td align="left" width="25%"><input disabled="disabled" id="txtdescription" name="txtdescription" class='form-control' type='text' size = "5" /></td>
                                                            <td width="3%"><font size="2"/>&nbsp;StockOnHand:</td>
                                                            <td align="left" width="6%"><input align="middle" disabled="disabled" id="txtonhand" name="txtonhand" class='form-control' type='text'  value="0" size = "10" /></td>
                                                             <td width="7%"><font size="2"/>&nbsp;Qty to be less</td>
                                                            <td align="left" width="6%"><input align="middle" onchange="validateQuantity()" onkeyup="validateFields('quantity')" id="txtquantity" name="txtquantity" class='form-control' type='text' size = "5" /></td>
                                                         </tr>
                                                         <tr height="10" >
                                                            <td colspan="10"></td>
                                                        </tr>
                                                        
                                    
                                                    </table>
                                                    
                                                      <table data-toggle='table'    data-sort-name='name' data-sort-order='desc'>
                                                        <thead>
                                                            <tr>
                                                                    <th data-field='Purchase' data-sortable='true' >SKU</th>
                                                                    <th data-field='Daa' data-sortable='true' >UPC</th>
                                                                    <th data-field='Supplier' data-sortable='true' >Description</th>
                                                                    <th data-field='TotalA' data-sortable='true' data-align='center' >Qty to be less</th>
                                                                    <th data-field='action' data-align='center' >Action</th>
                                                            </tr>
                                                        </thead>
                                                        
                                                        <?php
															//include("../dbconfig/config.php");
														@$result=mssql_query("SELECT * FROM tblBundleItems where uBundlingCode = '' order by uSeq asc");
														$row=mssql_num_rows($result);
														if ($row==0){
														}else{
															while($row=mssql_fetch_array($result))
															{
																	  $uSku = $row['uSKU'];
																	  $uUPC = $row['uUPC'];
																	  $uDescription = $row['uDescription'];
																	  $uQty = $row['uQty'];
								
																	  $bg = ($bg=='#f5f5f5' ? '#eeeeee' : '#f5f5f5');
																	  
																	  
																		
															?>
														
															<tr>
																<td><?php echo $uSku; ?></td>
																<td><?php echo $uUPC; ?></td>
																<td><?php echo $uDescription; ?></td>
																<td><?php echo $uQty; ?></td>
																<td>
																	<button id='budttonAdd' type='submit' class='btn btn-danger btn-sm' onclick="executeData('deleteItem&uSKU=<?php echo $uSku; ?>')">Delete Item</button>
																</td>
														   </tr>
															<?php
															
															}
														}
														?>						
													</table>
                                                    
							
																		
                                                </td>
                                                
                                            </tr>
                                            <tr height="10" >
                                            	<td>
                                                </td>
                                            </tr>
                                            <tr height="10">
                                                <td width="500px">
                                                	<div class="form-group" id="divsku1">
                                                        <label>SKU</label>
                                                        <input onKeyUp="validateItemAdd('sku')" type="text" class="form-control" id="txtsku1" name="txtsku1" required >
                                                   		
                                                    </div>
													
                                                </td>
                                                <td width="500px">
                                                		<p></p>
                                                         &nbsp;&nbsp;<button  type='submit' class='btn btn-primary' onclick="executeData('randomsku')">Generate SKU</button>
                                                   		
                                                </td>
                                            </tr>
                                            
											<tr height="10" >
                                            	<td>
                                                </td>
                                            </tr>
                                            <tr height="10">
                                                <td width="500px">
                                                	<div class="form-group" id="divupc1">
                                                        <label>Barcode/UPC</label>
                                                        <input onKeyUp="validateItemAdd('sku')" type="text" class="form-control" id="txtupc1" name="txtupc1" required >
                                                   		
                                                    </div>
													
                                                </td>
                                                <td width="500px">
                                                	<p></p>
                                                         &nbsp;&nbsp;<button type='submit' class='btn btn-primary' onclick="executeData('randomupc')">Generate Barcode</button>
                                                </td>
                                            </tr>
											
											<tr height="10" >
                                            	<td>
                                                </td>
                                            </tr>
                                                                                        
                                            <tr height="10">
                                                <td width="500px">
                                                	<div class="form-group" id="divdescription1">
                                                        <label>Product Description</label>
                                                        <input type="text" class="form-control" name="txtdescription1" id="txtdescription1" required>
                                                    </div>
                                                </td>
                                                <td width="500px">
                                                	
                                                </td>
                                            </tr>
                                            
                                            <tr height="10">
                                                <td width="500px">
                                                	<div class="form-group" id="divquantity1">
                                                        <label>Bundled Quantity</label>
                                                        <input type="text" class="form-control" name="txtquantity1" id="txtquantity1" required>
                                                    </div>
                                                </td>
                                                <td></td>
                                            </tr>
                                            
                                            <tr height="10">
                                                <td width="500px">
                                                	<div class="form-group" id="divpos1">
                                                        <label>POS Description</label>
                                                        <input type="text" class="form-control" name="txtpos1" id="txtpos1" required>
                                                    </div>
                                                </td>
                                                <td></td>
                                            </tr>
                                            
                                            <tr height="10">
                                                <td width="500px">
                                                	<div class="form-group" id="divprice1">
                                                        <label>POS Price</label>
                                                        <input type="text" class="form-control" name="txtprice1" id="txtprice1" required>
                                                    </div>
                                                </td>
                                                <td></td>
                                            </tr>
                                            
                                            <tr height="10">
                                                <td >
                                                	 <button type='submit' class='btn btn-primary' onclick="checkFields()">Save Bundled Item</button>&nbsp;&nbsp;&nbsp; <button type='submit' class='btn btn-danger btn-sm' onclick="executeData('CancelBundle')">Cancel Bundling</button>
                                                </td>
                                                <td >
                                                	 
                                                </td>
                                            </tr>
                                           
                                            
                                      </table>
                                      
                                         
                            
                        </div>
					</div>
				</div>
            </div>
		</div><!--/.row-->	
		
	</div><!--/.main-->
        
        
       								  
   
    
</body>
</html>


	   <?php
			@$result=mssql_query("SELECT * FROM tblBundleItems where uBundlingCode = '' order by uSeq asc");
			$row=mssql_num_rows($result);
			if ($row==0){
				echo "<script>document.getElementById('txtupc1').disabled = 'disabled'</script>";
				echo "<script>document.getElementById('txtsku1').disabled = 'disabled'</script>";
				echo "<script>document.getElementById('txtdescription1').disabled = 'disabled'</script>";
				echo "<script>document.getElementById('txtquantity1').disabled = 'disabled'</script>";
				echo "<script>document.getElementById('txtprice1').disabled = 'disabled'</script>";
				echo "<script>document.getElementById('txtpos1').disabled = 'disabled'</script>";
			}
		?>



<script type="text/javascript">
	function executeData(str){
		 
				$.ajax({
					url: "MakeUpItems.php",
					type: "GET",
					data: 'action='+str,
						beforeSend: function() {
			
						},
						success: function(Data){
						
							$("#Data").html(Data);
							$('#datatables').dataTable({
                    "sPaginationType":"full_numbers",
                    "aaSorting":[[2, "desc"]],
                    "bJQueryUI":true
					});
						
					}				
				});	
			}	
		
function validateInput(){
				
				$("#panelError").css({ 				
							'display': "none"
												
						});			
	var txtsku = $("#txtsku").val();
		
	
		if (txtsku==""){
			document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Enter SKU/UPC"
			$(panelError).fadeIn(300);
			$("#txtsku").focus();
			return;
		}else{
			if(isNaN(document.getElementById('txtsku').value))
            { 
                	document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Error: SKU/UPC must be a number"
					$(panelError).fadeIn(300);
					$("#txtsku").focus();
					return;
             }
				
				if (txtsku.length < 13){
					executeData("createreportsku&txtsku="+txtsku)
				}else{
					executeData("createreportupc&txtsku="+txtsku)
				}
	
		}
		
}

function checkFields(){
		

		var txtsku1 = $("#txtsku1").val();
		var txtupc1 = $("#txtupc1").val();
		var txtdescription1 = $("#txtdescription1").val();
		var txtquantity1 = $("#txtquantity1").val();
		var txtprice1 = $("#txtprice1").val();
		var txtpos1 = $("#txtpos1").val();
		var checknow = "true";
		
		if (txtsku1 == ""){
			document.getElementById("divsku1").className= "form-group has-error"
			checknow = "false"
		}else{
			
			if(isNaN(document.getElementById('txtsku1').value)){
				document.getElementById("divsku1").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: SKU must be a number"
				$("#txtsku1").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
				return;
			}else{
				document.getElementById("divsku1").className= "form-group"
			}
			
		}
		
		if (txtupc1 == ""){
			document.getElementById("divupc1").className= "form-group has-error"
			checknow = "false";
		}else{
			if(isNaN(document.getElementById('txtupc1').value)){
				document.getElementById("divupc1").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Barcode/UPC must be a number"
				$("#txtsku1").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
				return;
			}else{
				document.getElementById("divupc1").className= "form-group"
			}
			
		}
		
		if (txtdescription1 == ""){
			document.getElementById("divdescription1").className= "form-group has-error"
			checknow = "false";
		}else{
			document.getElementById("divdescription1").className= "form-group"
		}
		
		if (txtquantity1 == ""){
			document.getElementById("divquantity1").className= "form-group has-error"
			checknow = "false";
		}else{
			if(isNaN(document.getElementById('txtquantity1').value)){
				document.getElementById("divquantity1").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Bundled quantity must be a number"
				$("#txtsku1").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
				return;
			}else{
				document.getElementById("divquantity1").className= "form-group"
				
			}
		}
		
		if (txtpos1 == ""){
			document.getElementById("divpos1").className= "form-group has-error"
			checknow = "false";
		}else{
			document.getElementById("divpos1").className= "form-group"
		}
			
		if (txtprice1 == ""){
			document.getElementById("divprice1").className= "form-group has-error"
			checknow = "false";
		}else{
			if(isNaN(document.getElementById('txtprice1').value)){
				document.getElementById("divprice1").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: POS Price must be an amount"
				$("#txtsku1").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
				return;
			}else{
				
				document.getElementById("divprice1").className= "form-group"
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
			
			if (txtupc1.length != 13){
				document.getElementById("divupc1").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Barcode is consist of 13 numbers"
				$("#txtsku1").focus()
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				$(panelError).fadeIn(300);
			
			}else{
				var d = new Date();
				var ttime = d.toLocaleTimeString();
			
			executeData("AddItem&txtsku1="+txtsku1+"&txtupc1="+txtupc1+"&txtdescription1="+txtdescription1+"&txtquantity1="+txtquantity1+"&txtprice1="+txtprice1+"&txtpos1="+txtpos1+"&ttime="+ttime);
			
			}
		
		}
		
	}

function errorMessage(){

				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item not found";
				$("#txtsku").focus();
				$(panelError).fadeIn(300);
		
			}
function errorMessage123(){

				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item already exist";
				$("#txtsku").focus();
				$(panelError).fadeIn(300);
		
			}

function validateQuantity(){
	$("#panelError").css({ 				
							'display': "none"
												
						});
						
	var txtquantity = $("#txtquantity").val();
	var txtdescription = $("#txtdescription").val();
	var txtonhand = $("#txtonhand").val();
	var txtsku = $("#txtsku").val();
	
	
	if (txtdescription==""){
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item Description is empty"
		$(panelError).fadeIn(300);
		$("#txtsku").focus();
		return;
	}
	
	if (txtonhand==""){
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item on hand is empty"
		$(panelError).fadeIn(300);
		$("#txtsku").focus();
		return;
	}
	
	
	if (txtquantity=="") {
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Enter quantity to be less"
		$(panelError).fadeIn(300);
		$("#txtquantity").focus();
		return;
	}else if(txtquantity <= 0){
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Quantity must not less than or equal to 0!"
		$(panelError).fadeIn(300);
		$("#txtquantity").focus();
		return;
	}	
	
			if(isNaN(document.getElementById('txtquantity').value))
            { 
                	document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Error: Quantity must be a number"
					$(panelError).fadeIn(300);
					$("#txtquantity").focus();
					return;
             }
			 
	executeData("addItemtoTable&txtsku="+txtsku+"&txtquantity="+txtquantity)
	
}


function showSkus(){
	var d = new Date();
	var ttime = d.toLocaleTimeString();
	var txtsup = $("#txtsup").val();	
		
		if (txtsup ==""){
			document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please select supplier"
			$(panelError).fadeIn(300);
			$("#txtsup").focus();
			return;
		}
	executeData("savePO&ttime="+ttime+"&txtsup="+txtsup);
}

function errorMessage1(str){
		if (str=='sku'){
				document.getElementById("divsku1").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: SKU already exist";
				$("#txtsku1").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
		}else if (str=='upc'){
			document.getElementById("divupc1").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: BARCODE already exist";
				$("#txtupc1").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
		}else if (str=='bb'){
			///document.getElementById("divupc1").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: ITEMS in table is empty";
				$("#txtsku1").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
		}
	}
	
	function loadPannel(){
		
			$(panelSuccess).fadeIn(300);
			document.getElementById("txtsku").value = ""
			document.getElementById("txtbarcode").value = ""
			document.getElementById("txtproductdescription").value = ""
			document.getElementById("txtsupplier").value = ""
			document.getElementById("txtcategory").value = ""
			document.getElementById("txtbrand").value = ""
			document.getElementById("txtuom").value = ""
			document.getElementById("txtqtyperuom").value = ""
			document.getElementById("txtpriceperuom").value = ""
			document.getElementById("txtposprice").value = ""
			document.getElementById("txtunderstock").value = ""
			document.getElementById("txtposdescription").value = ""
			document.getElementById("txtvatable").value = "Yes"
			document.getElementById("txtpriceperpiece").value = ""
			$("#txtsku1").focus();
			
			$("#panelError").css({ 				
							'display': "none"
												
						});
			
	}

function callFormRecept()
			{
				//document.location.href='./modmod/printreceipt.php'
				window.open('../modules/POreportgen.php');
				document.location.href='POMaintenance.php'
				//window.location='index.php';
				//newGenerateForm()
				//executeData("newGenerateForm")
			}
	

</script>