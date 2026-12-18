<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	$uCode = $_SESSION['txtpo'];
	$uInvoice = $_SESSION['txtinvoice'];
	$txtsupplier = $_SESSION['txtsupplier'];
	$employeeid = $_SESSION['employeeid'];
	$employeename = $_SESSION['employeename'];
if($employeeid==''){
	$_SESSION['employeeid']='';
	echo"<script>document.location.href='login.php'</script>";
}else{
}
	


if ($q <> ""){
	if($q=="saveRO"){
		@$result=mssql_query("SELECT tblPurchaseItem.uSeq, tblPurchaseItem.uPOCode, tblPurchaseItem.uProductCode, tblPurchaseItem.uQuantityOrdered, tblProduct.uCode, tblProduct.uUPC, tblProduct.uSku, tblProduct.uDescription, tblProduct.uQtyPerUOM, tblProduct.uStockOnHand FROM tblPurchaseItem INNER JOIN tblProduct on tblPurchaseItem.uProductCode = tblProduct.uSku where tblPurchaseItem.uPOCode = '$uCode' order by tblPurchaseItem.uSeq asc");
		$row=mssql_num_rows($result);
		if ($row==0){
		}else{
				@$resultparam=mssql_query("select * from tblparam");
				$rowparam=mssql_fetch_array($resultparam);
				$rowparam = $rowparam['uReceiveCode'] + 1;
				$uSeq = 1;
				$ttime = $_GET["ttime"];
			while($row=mssql_fetch_array($result))
			{
				$uSku = $row['uSku'];
				$uQuantity = $_GET[$uSku];
				$uQuantityOrder = $row['uQuantityOrdered'];
				
				$uQtyOrder = $row['uQuantityOrdered'];
				$uQtyPerUOM = $row['uQtyPerUOM'];
				$uQtyPerPiece = $uQtyOrder * $uQtyPerUOM;
				$uVariance = $uQtyPerPiece - $uQuantity;
				
				$uStockOnHand = $row['uStockOnHand'];
				$uStockOnHand = $uStockOnHand + $uQuantity;
				
				
				@$in=mssql_query("insert into tblReceiveItem values('$uSeq','RCode-$rowparam','$uCode','$uSku','$uQuantityOrder','$uQuantity','$uVariance')");
				@$in=mssql_query("update tblProduct set uStockOnHand = '$uStockOnHand' where uSku = '$uSku'");
				
				$uSeq = $uSeq + 1;
			}
			
			@$resultparam=mssql_query("update tblparam set uReceiveCode = '$rowparam'");
			
			$gmt = time() + (8 * 60 * 60);
			$date = date("m/d/Y");
			
			@$in=mssql_query("update tblReceiveOrder set uReceiveCode = 'RCode-$rowparam', uReceiveTime = '$ttime', uReceiveDate = '$date', uReceivedBy = '$employeename', uInvoiceDetails = '$uInvoice', uReceive = 'Yes' where uPOCode = '$uCode' ");
			@$in=mssql_query("update tblPurchaseOrder set uPurchase = 'Yes' where uPOCode = '$uCode' ");
			//@$in=mssql_query("insert into tblReceiveOrder values('','POCode-$rowparam','$uCode','$pinakatotalquantity','$pinakatotalamount','$date','$ttime','','','$employeename','','No','$rowparam')");
			$_SESSION['receivecode'] = "RCode-".$rowparam;
			echo "<script>callFormRecept()</script>";
			
				//$txtsku = $_GET["txtsku"];
				
		}
		exit();
	}
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="../media/lumino/css/bootstrap.min.css" rel="stylesheet">
<link href="../media/lumino/css/datepicker3.css" rel="stylesheet">
<link href="../media/lumino/css/bootstrap-table.css" rel="stylesheet">
<link href="../media/lumino/css/styles.css" rel="stylesheet">
<link href="../media/lumino/css/modern.css" rel="stylesheet">
<script src="../media/js/compat.js"></script>

<!--Icons-->


<!--[if lt IE 9]>
<script src="js/html5shiv.js"></script>
<script src="js/respond.min.js"></script>
<![endif]-->

</head>
	
<body>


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
    
    <form action="" method="get">
                <div id="Data" style="width:100%;"></div>
            </form>
    
    <div class='col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main'>			
		<div class='row'>
			<ol class='breadcrumb'>
				<li><a href='#'><svg class='glyph stroked home'><use xlink:href='#stroked-home'></use></svg></a></li>
				<li class='active'><a href="ReceiveMaintenance.php" >Main</a> /<a href="Rereceive.php" > Receive</a> / Receive Order</li>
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
                			<div id="panelError" class="alert bg-danger" role="alert">
								<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error: Please fill out all the required fields. <a onClick="closePanel('error')" href="#" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
                                
                                <button id='buttonAdd' type='submit' class='btn btn-primary' onclick="showSkus()">Save Receive Order</button> &nbsp;&nbsp;
                               	<button id='buttonAdd' type='submit' class='btn btn-danger btn-sm' onclick="document.location.href='ReceiveMaintenance.php'">Cancel Receive Order</button>

                				
					
                        <h4><p><b>&nbsp;&nbsp;&nbsp;Purchase Order:   </b> <?php echo "   ".$uCode; ?></p></h4>
                        <h4><p><b>&nbsp;&nbsp;&nbsp;Supplier Name:  </b> <?php echo "   ".$txtsupplier; ?></p></h4>
                   
                    			
                        <div class='panel-body'>
                    			
						<table data-toggle='table'   data-search='true'   data-sort-name='name' data-sort-order='desc'>
						    <thead>
						    <tr>
                                    <th data-field='SKU' data-sortable='true' >SKU</th>
                                    <th data-field='Barcode' data-sortable='true' >Barcode</th>
                                    <th data-field='Item' data-sortable='true' >Item Description</th>
						        	<th data-field='Purchase' data-sortable='true' data-align="center">Qty per UOM</th>
                                    <th data-field='Quantity' data-sortable='true' data-align="center" >Qty Ord(per UOM)</th>
                                    <th data-field='Receive' data-sortable='true' data-align="center" >Rcv Qty(per UOM)</th>
                                    <th data-field='pcs' data-sortable='true' data-align="center" >Rcv Qty(per pc)</th>
						    </tr>
						    </thead>
								
								<?php
								//include("../dbconfig/config.php");
								
							@$result=mssql_query("SELECT tblPurchaseItem.uSeq, tblPurchaseItem.uPOCode, tblPurchaseItem.uProductCode, tblPurchaseItem.uQuantityOrdered, tblProduct.uCode, tblProduct.uUPC, tblProduct.uSku, tblProduct.uDescription, tblProduct.uQtyPerUOM FROM tblPurchaseItem INNER JOIN tblProduct on tblPurchaseItem.uProductCode = tblProduct.uSku where tblPurchaseItem.uPOCode = '$uCode' order by tblPurchaseItem.uSeq asc");
							$row=mssql_num_rows($result);
							$ctr = 0;
							if ($row==0){
							}else{
								echo "<script> var skus = new Array();  </script>";
								while($row=mssql_fetch_array($result))
								{
		 								  $uSku = $row['uSku'];
										  $uUPC = $row['uUPC'];
										  $uDescription = $row['uDescription'];
										  $uQtyOrder = $row['uQuantityOrdered'];
										  $uQtyPerUOM = $row['uQtyPerUOM'];
										  $uQtyPerPiece = $uQtyOrder * $uQtyPerUOM;
	
										  $bg = ($bg=='#f5f5f5' ? '#eeeeee' : '#f5f5f5');
											
								?>
								
								<tr>
									
                                    <td><?php echo $uSku; ?></td>
                                    <td><?php echo $uUPC; ?></td>
                                    <td><?php echo $uDescription; ?></td>
                                    <td><?php echo $uQtyPerUOM; ?></td>
                                    <td><?php echo $uQtyOrder; ?></td>
                                    <td><?php echo $uQtyOrder; ?></td>
                                    <td>
                                    	<div class="form-group"  id="div<?php echo $uSku; ?>">
                                        	
                                        	<input autofocus="" align="middle" type="text" class="form-control" id="<?php echo $uSku; ?>" name="<?php echo $uSku; ?>" value="<?php echo $uQtyPerPiece; ?>">
                                        </div>
                                   </td>
                                        
							   </tr>
								<?php
								
								echo "<script> skus[".$ctr."] = '".$uSku."'; </script>";
								
								$ctr = $ctr + 1;
								
								}
                            }
							?>		
                             <input type="text" class="aa" id="txtskucount" name="txtskucount" value="<?php echo $ctr; ?>">	
                             		
						</table>
                        
                        		
                        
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
							url: "Receive2.php",
							type: "GET",
							data: 'action='+str,
								beforeSend: function() {
					
								},
								success: function(Data){
								
									$("#Data").html(Data);
									
								
							}				
						});	
							
			}		
			
			function enabledisabletextbox(str)
			{
				
				var bool = document.getElementById('ss'+str).checked
				
				if (bool== true){
					document.getElementById(str).disabled = ''
					document.getElementById(str).value = ''
					$("#"+str).focus()
				}else if(bool== false){
					document.getElementById(str).disabled = 'disabled'
					document.getElementById(str).value = ''
					document.getElementById("div"+str).className= "form-group"
				}
			}
			
			function showSkus(){
				
				var txtskucount = $("#txtskucount").val();
				var intss = 0;
				var errmsg = "false";
				var boolwithtext = "true"
				var boolNum	= "true"
				var msgsent ="";
				
				$("#panelError").css({ 				
							'display': "none"
												
						});
				
				if (txtskucount == 0){
					document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: There is nothing to purchase";
					$(panelError).fadeIn(300);
				}else{
					while(intss<txtskucount){
						
						
							var skustr = $("#"+skus[intss]).val();
							
							if (skustr == ""){
								document.getElementById("div"+skus[intss]).className= "form-group has-error"
								boolwithtext = "false"
							}else{
								if(isNaN(skustr)){
									document.getElementById("div"+skus[intss]).className= "form-group has-error"
									boolNum = "false"
								}else{
									msgsent = msgsent + "&" + skus[intss] + "=" + skustr
									document.getElementById("div"+skus[intss]).className= "form-group"
								}
							}
							
						intss++;
					}
					

					if (boolwithtext == "false"){
						document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please fill out all the quantity to be received";
						$(panelError).fadeIn(300);
						return;
					}
					
					if (boolNum == "false"){
						document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Received qty must be a quantity";
						$(panelError).fadeIn(300);
						return;
					}
					
					
					var d = new Date();
					var ttime = d.toLocaleTimeString();
					
					executeData("saveRO" + msgsent+"&ttime="+ttime);
					
					
				}
				
			}
			
			function callFormRecept()
			{
				//document.location.href='./modmod/printreceipt.php'
				window.open('../modules/Receivereportgen.php');
				document.location.href='ReceiveMaintenance.php'
				//window.location='index.php';
				//newGenerateForm()
				//executeData("newGenerateForm")
			}
	
	
</script>

