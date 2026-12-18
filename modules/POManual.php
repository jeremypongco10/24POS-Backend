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
			$uQtyPerUOM = $row['uQtyPerUOM'];
			$uPricePerUOM = $row['uPricePerUOM'];
			
				@$result1=mssql_query("SELECT * FROM tblTempPO where uSku = '$uSKU'");
				$row2=mssql_num_rows($result1);
			
				if ($row2!=0){
					echo "<script>errorMessage1()</script>";
					exit();
				}

			echo "<script> document.getElementById('txtsku').value = '".$uSKU."' </script>";
			echo "<script> document.getElementById('txtdescription').value = '".$uDescription."' </script>";
			echo "<script> document.getElementById('txtqtyperuom').value = '".$uQtyPerUOM."' </script>";
			echo "<script> document.getElementById('txtpriceperuom').value = '".$uPricePerUOM."' </script>";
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
			$uQtyPerUOM = $row['uQtyPerUOM'];
			$uPricePerUOM = $row['uPricePerUOM'];
			
				@$result1=mssql_query("SELECT * FROM tblTempPO where uSku = '$uSKU'");
				$row2=mssql_num_rows($result1);
			
				if ($row2!=0){
					echo "<script>errorMessage1()</script>";
					exit();
				}
				
			echo "<script> document.getElementById('txtsku').value = '".$uSKU."' </script>";
			echo "<script> document.getElementById('txtdescription').value = '".$uDescription."' </script>";
			echo "<script> document.getElementById('txtqtyperuom').value = '".$uQtyPerUOM."' </script>";
			echo "<script> document.getElementById('txtpriceperuom').value = '".$uPricePerUOM."' </script>";
			echo "<script> $('#txtquantity').focus(); </script>";
			exit();
		}else if($q=="addItemtoTable"){
		
			
			$txtsku = $_GET["txtsku"];
			$txtquantity = $_GET["txtquantity"];
			$txtsup = $_GET["txtsup"];
			
			
			@$result=mssql_query("SELECT * FROM tblproduct where uSku = '$txtsku'");
			$row=mssql_fetch_array($result);
			$uSKU = $row['uSku'];
			$uDescription = $row['uDescription'];
			$uUPC = $row['uUPC'];
			$uQtyPerUOM = $row['uQtyPerUOM'];
			$uPricePerUOM = $row['uPricePerUOM'];
			
			
			$totalAmount = $txtquantity * $uPricePerUOM;
			
				@$result1=mssql_query("SELECT * FROM tblTempPO");
				$row2=mssql_num_rows($result1);
				$uSeq = $row2 + 1;
			
			@$result=mssql_query("insert into tblTempPO values('$uSeq','$uSKU','$uUPC','$uQtyPerUOM','$uPricePerUOM','$txtquantity','$totalAmount','$uDescription')");
			$_SESSION['itemno'] = $txtsup;
			echo"<script>document.location.href='POManual.php'</script>";
			
			exit();	
		}else if($q=="CancelPO"){
			@$result=mssql_query("delete tblTempPO");
			echo"<script>document.location.href='POMaintenance.php'</script>";
			exit();
		}else if($q=="deleteItem"){
			$uSKU = $_GET["uSKU"];
			@$result=mssql_query("delete tblTempPO where uSku = '$uSKU'");
			echo"<script>document.location.href='POManual.php'</script>";
			exit();
		}else if($q=="savePO"){
			$ttime = $_GET["ttime"];
			$txtsup = $_GET["txtsup"];
			@$result=mssql_query("SELECT * FROM tblTempPO");
			$row=mssql_num_rows($result);
			if ($row==0){
			}else{
					@$resultparam=mssql_query("select * from tblparam");
					$rowparam=mssql_fetch_array($resultparam);
					$rowparam = $rowparam['POCode'] + 1;
					$pinakatotalamount = 0;
					$pinakatotalquantity = 0;
					$pp = 0;
				while($row=mssql_fetch_array($result))
				{
					$uSeq = $row['uSeq'];
					$uSKU = $row['uSku'];
					$uPricePerUOM = $row['uPriceperUOM'];
					$uQtyOrder = $row['uQtyOder'];
					$uTotalAmount = $row['uTotalAmount'];

					@$in=mssql_query("insert into tblPurchaseItem values('$uSeq','POCode-$rowparam','$uSKU','$uPricePerUOM','$uQtyOrder','$uTotalAmount')");
					
					
					$pinakatotalamount = $pinakatotalamount + $uTotalAmount;
					$pinakatotalquantity = $pinakatotalquantity  + $uQtyOrder;

				}
				@$resultparam=mssql_query("update tblparam set POCode = '$rowparam'");
				@$result=mssql_query("delete tblTempPO");
				$gmt = time() + (8 * 60 * 60);
				$date = date("m/d/Y");
				
				@$in=mssql_query("insert into tblPurchaseOrder values('$rowparam','POCode-$rowparam','$txtsup','$pinakatotalquantity','$pinakatotalamount','No','$date','$ttime','$employeename')");
				@$in=mssql_query("insert into tblReceiveOrder values('','POCode-$rowparam','$txtsup','$pinakatotalquantity','$pinakatotalamount','$date','$ttime','','','$employeename','','No','$rowparam','')");
				$_SESSION['purchaseorderno'] = "POCode-".$rowparam;
				echo "<script>callFormRecept()</script>";
				
					//$txtsku = $_GET["txtsku"];
					
			}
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
				<li class='active'><a href="POMaintenance.php" >Main</a> / Add PO</li>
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
                			<div id="panelSuccess" class="alert bg-success" role="alert">
								<svg class="glyph stroked checkmark"><use xlink:href="#stroked-checkmark"></use></svg> Item saved successfully <a href="#" onClick="closePanel('success')" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
                
                       		<div id="panelError" class="alert bg-danger" role="alert">
								<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error: Please fill out all the required fields. <a onClick="closePanel('error')" href="#" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
  					<div class='panel-heading'>Manual Purchase Order</div>
                    
                        <div class='panel-body'>
                                        <table  border="0" width="100%">
                                            
                                            <tr height="20px">
                                                <td align="left">Supplier Name:
                                                    <select name="txtsup"  id="txtsup" class="form-control"   >
                                                                        <option value=""></option>
                                    
                                                                        <?php
                                    
                                    
                                                                                @$result=mssql_query("SELECT * FROM tblSupplier order by uSupName asc");
                                                                    
                                                                                //record count
                                                                                    $count=mssql_num_rows($result);
                                                                                    if ($count==0){
                                                                                    
                                                                                    }else{
                                                                                    while($row=mssql_fetch_array($result))
                                                                                    {
                                                                                              $uDescription = $row['uSupName'];
                                                                        ?>
                                                                                   <option><?php echo $uDescription;?></option>
                                                       
                                                                                   <?php
                                                                                    }
                                                                                    }
                                                                                    
                                                                                    ?>
                                    
                                                                    </select>
                                                
                                                </td>
                                                
                                            </tr>
                                            <tr height="10">
                                                <td></td>
                                            </tr>
                                            
                                            <tr height="10px" >
                                                <td colspan="6">
                                                
                                               
                                                
                                                    <table border="0" width="100%" height="100%" id="borderhyeah">
                                                    
                                                    	<tr height="10">
                                                            <td colspan="10"></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="2%"><font size="2"/>&nbsp;SKU/UPC:</td>
                                                            <td align="left" width="13%"><input autofocus="" id="txtsku" name="txtsku" class="form-control" type='text' size = "8"  onchange="validateInput()" /></td>
                                                            <td width="4%"><font size="2"/>&nbsp;Description:</td>
                                                            <td align="left" width="25%"><input disabled="disabled" id="txtdescription" name="txtdescription" class='form-control' type='text' size = "5" /></td>
                                                            <td width="3%"><font size="2"/>&nbsp;Qty/UOM:</td>
                                                            <td align="left" width="6%"><input align="middle" disabled="disabled" id="txtqtyperuom" name="txtqtyperuom" class='form-control' type='text'  value="0" size = "10" /></td>
                                                            <td width="3%"><font size="2"/>&nbsp;Price/UOM:</td>
                                                            <td align="left" width="6%"><input disabled="disabled" id="txtpriceperuom" name="txtpriceperuom" class='form-control' type='text' value="0.00" size = "10" /></td>
                                                            <td width="10%"><font size="2"/>&nbsp;Qty Ordr(per UOM)</td>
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
                                                                    <th data-field='TotalA' data-sortable='true' data-align='right' >Price/UOM</th>
                                                                    <th data-field='Received' data-sortable='true' data-align='center' >Qty Order</th>
                                                                    <th data-field='ss' data-sortable='true' data-align='right' >Total Amount</th>
                                                                    <th data-field='action' data-align='center' >Action</th>
                                                            </tr>
                                                        </thead>
                                                        
                                                        <?php
															//include("../dbconfig/config.php");
														@$result=mssql_query("SELECT * FROM tblTempPO order by uSeq desc");
														$row=mssql_num_rows($result);
														if ($row==0){
															
														}else{
															while($row=mssql_fetch_array($result))
															{
																	  $uSku = $row['uSku'];
																	  $uUPC = $row['uUPC'];
																	  $uDescription = $row['uDescription'];
																	  $uQtyperUOM = $row['uQtyperUOM'];
																	  $uPriceperUOM = $row['uPriceperUOM'];
																	  $uQtyOrder = $row['uQtyOder'];
																	  $uTotalAmount = $row['uTotalAmount'];
								
																	  $bg = ($bg=='#f5f5f5' ? '#eeeeee' : '#f5f5f5');
																		
															?>
														
															<tr>
																<td><?php echo $uSku; ?></td>
																<td><?php echo $uUPC; ?></td>
																<td><?php echo $uDescription; ?></td>
																<td><?php echo number_format($uPriceperUOM,2); ?></td>
																<td><?php echo $uQtyOrder; ?></td>
                                                                <td><?php echo number_format($uTotalAmount,2); ?></td>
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
                                            <tr>
                                            	
                                            	<td></td>         
                                                <td align="right">
                                                	<button  type='submit' class='btn btn-primary' onclick="showSkus()">Save Purchase Order</button> &nbsp;&nbsp;<button  type='submit' class='btn btn-danger btn-sm' onclick="executeData('CancelPO')">Cancel Purchase Order</button>		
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
	echo "<script> document.getElementById('txtsup').value = '".$uCode."'</script>";
	$_SESSION['itemno'] = "";
?>

<script type="text/javascript">
	function executeData(str){
		 
				$.ajax({
					url: "POManual.php",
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
	var txtsup = $("#txtsup").val();			
	var txtsku = $("#txtsku").val();
		
		if (txtsup ==""){
			document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please select supplier"
			$(panelError).fadeIn(300);
			$("#txtsup").focus();
			return;
		}
	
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

function errorMessage(){

				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item not found";
				$("#txtsku").focus();
				$(panelError).fadeIn(300);
		
			}
function errorMessage1(){

				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item already exist";
				$("#txtsku").focus();
				$(panelError).fadeIn(300);
		
			}

function validateQuantity(){
	$("#panelError").css({ 				
							'display': "none"
												
						});
						
	var txtquantity = $("#txtquantity").val();
	var txtsup = $("#txtsup").val();
	var txtdescription = $("#txtdescription").val();
	var txtqtyperuom = $("#txtqtyperuom").val();
	var txtpriceperuom = $("#txtpriceperuom").val();
	var txtsku = $("#txtsku").val();
	var txtquantity = $("#txtquantity").val();
	
	if (txtdescription==""){
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item Description is empty"
		$(panelError).fadeIn(300);
		$("#txtsku").focus();
		return;
	}
	
	if (txtqtyperuom==""){
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item quantity per uom is empty"
		$(panelError).fadeIn(300);
		$("#txtsku").focus();
		return;
	}
	
	if (txtpriceperuom==""){
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item price per uom is empty"
		$(panelError).fadeIn(300);
		$("#txtsku").focus();
		return;
	}
	
	if (txtquantity=="") {
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Enter quantity to be order"
		$(panelError).fadeIn(300);
		$("#txtquantity").focus();
		return;
	}else if(txtquantity<=0){
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Quantity must not less than or equal to zero!"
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
	
			
			
		executeData("addItemtoTable&txtsku="+txtsku+"&txtquantity="+txtquantity+"&txtsup="+txtsup)
	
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