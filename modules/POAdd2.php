<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	$uCode = $_SESSION['itemno'];
	
	$employeeid = $_SESSION['employeeid'];
	$employeename = $_SESSION['employeename'];
if($employeeid==''){
	$_SESSION['employeeid']='';
	echo"<script>document.location.href='login.php'</script>";
}else{
}
	

if ($q <> ""){
	if($q=="savePO"){
		@$result=mssql_query("SELECT * FROM tblProduct where uSupplier = '$uCode'");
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
				$sku[$pp] = $row['uSku'];
				
				if ($sku[$pp] == ""){
					
				}else{
					$skutext = $sku[$pp];
					$sku[$pp] = $_GET[$sku[$pp]];
					$ttime = $_GET["ttime"];
					if ($sku[$pp] != ""){
						@$resultsku=mssql_query("select * from tblProduct where uSku = '$skutext'");
						$rowsku=mssql_fetch_array($resultsku);
						$uSRP = $rowsku['uPricePerUOM'];
						$totalAmount = $uSRP * $sku[$pp];
						@$in=mssql_query("insert into tblPurchaseItem values('$pp','POCode-$rowparam','$skutext','$uSRP','$sku[$pp]','$totalAmount')");
						@$resultparam=mssql_query("update tblparam set POCode = '$rowparam'");
						$pinakatotalamount = $pinakatotalamount + $totalAmount;
						$pinakatotalquantity = $pinakatotalquantity  + $sku[$pp];
					}
				}
				
				$pp = $pp + 1;
			}
			
			$gmt = time() + (8 * 60 * 60);
			$date = date("m/d/Y");
			
			@$in=mssql_query("insert into tblPurchaseOrder values('$rowparam','POCode-$rowparam','$uCode','$pinakatotalquantity','$pinakatotalamount','No','$date','$ttime','$employeename')");
			@$in=mssql_query("insert into tblReceiveOrder values('','POCode-$rowparam','$uCode','$pinakatotalquantity','$pinakatotalamount','$date','$ttime','','','$employeename','','No','$rowparam','')");
			$_SESSION['purchaseorderno'] = "POCode-".$rowparam;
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
				<li class='active'><a href="POMaintenance.php" >Main</a> / <a href="POAdd.php" >Select Supplier</a> / Add PO</li>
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
                			<div id="panelError" class="alert bg-danger" role="alert">
								<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error: Please fill out all the required fields. <a onClick="closePanel('error')" href="#" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
                <button id='buttonAdd' type='submit' class='btn btn-primary' onclick="showSkus()">Save Purchase Order</button> &nbsp;&nbsp;
                <button id='buttonAdd' type='submit' class='btn btn-primary' onclick="document.location.href='POAdd.php'">Select Supplier</button> &nbsp;&nbsp;
                <button id='buttonAdd' type='submit' class='btn btn-danger btn-sm' onclick="document.location.href='POMaintenance.php'">Cancel Purchase Order</button>
					<div class='panel-heading'>Purchase Order Table</div>
                    
					<div class='panel-body'>
                    
					<table id='purchaseOrderTable' data-toggle='table' data-show-refresh='true' data-show-toggle='true' data-show-columns='true' data-search='true' data-select-item-name='toolbar1'  data-sort-name='name' data-sort-order='desc'>
						    <thead>
						    <tr>
								<th data-field="state" data-formatter="purchaseOrderCheckboxFormatter"></th>
						        	<th data-field='SKU' data-sortable='true' >SKU</th>
                                    <th data-field='Barcode' data-sortable='true' >Barcode</th>
                                    <th data-field='Item' data-sortable='true' >Item Description</th>
                                    <th data-field='Quantityp' data-sortable='true' data-align="right" >Quantity Per UOM</th>
                                    <th data-field='Price' data-sortable='true' data-align="right" >Price Per UOM</th>
									<th data-field='Quantity' data-sortable='true' data-formatter="purchaseOrderQuantityFormatter">Quantity Ordered(per UOM)</th>
						    </tr>
						    </thead>
								
								<?php
								//include("../dbconfig/config.php");
								
							@$result=mssql_query("SELECT * FROM tblProduct where uSupplier = '$uCode'");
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
										  $uQtyPerUOM = $row['uQtyPerUOM'];
										  $uPricePerUOM = $row['uPricePerUOM'];
	
										  $bg = ($bg=='#f5f5f5' ? '#eeeeee' : '#f5f5f5');
											
								?>
								
								<tr>
									<td><input class="checkbox po-item-checkbox" type="checkbox" data-po-sku="<?php echo $uSku; ?>" name="ss<?php echo $uSku; ?>" id="ss<?php echo $uSku; ?>" value=""></td>
									<td><?php echo $uSku; ?></td>
                                    <td><?php echo $uUPC; ?></td>
                                    <td><?php echo $uDescription; ?></td>
                                    <td><?php echo $uQtyPerUOM; ?></td>
                                    <td><?php echo $uPricePerUOM; ?></td>
                                    <td>
                                    	<div class="form-group"  id="div<?php echo $uSku; ?>">
	                                    	<input disabled type="text" class="form-control" data-po-quantity="<?php echo $uSku; ?>" id="<?php echo $uSku; ?>" name="<?php echo $uSku; ?>">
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
			var poQuantities = {};
			var poSelections = {};

			function escapePurchaseOrderValue(value){
				return $('<div>').text(value === undefined ? '' : value).html();
			}

			function getPurchaseOrderSku(row){
				return $('<div>').html(row.SKU).text();
			}

			function purchaseOrderCheckboxFormatter(value, row){
				var sku = getPurchaseOrderSku(row);
				var escapedSku = escapePurchaseOrderValue(sku);
				var checked = poSelections[sku] === true ? ' checked="checked"' : '';

				return '<input class="checkbox po-item-checkbox" type="checkbox" ' +
					'data-po-sku="' + escapedSku + '" name="ss' + escapedSku + '" ' +
					'id="ss' + escapedSku + '"' + checked + '>';
			}

			function purchaseOrderQuantityFormatter(value, row){
				var sku = getPurchaseOrderSku(row);
				var escapedSku = escapePurchaseOrderValue(sku);
				var selected = poSelections[sku] === true;
				var quantity = poQuantities[sku] !== undefined ? poQuantities[sku] : '';
				var disabled = selected ? '' : ' disabled="disabled"';

				return '<div class="form-group" id="div' + escapedSku + '">' +
					'<input type="text" class="form-control" data-po-quantity="' + escapedSku + '" ' +
					'id="' + escapedSku + '" name="' + escapedSku + '" value="' +
					escapePurchaseOrderValue(quantity) + '"' + disabled + '></div>';
			}

			function executeData(str){
				$.ajax({
							url: "POAdd2.php",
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
				var checkbox = document.getElementById('ss'+str);
				var quantityInput = document.getElementById(str);
				var bool = checkbox.checked;

				poSelections[str] = bool;
				
				if (bool== true){
					quantityInput.disabled = false;
					quantityInput.value = poQuantities[str] !== undefined ? poQuantities[str] : '';
					quantityInput.focus();
				}else if(bool== false){
					quantityInput.disabled = true;
					quantityInput.value = '';
					delete poQuantities[str];
					document.getElementById("div"+str).className= "form-group"
				}
			}
			
			function showSkus(){
				
				var txtskucount = $("#txtskucount").val();
				var intss = 0;
				var errmsg = "false";
				var boolcheckuncheck = "false"
				var boolwithtext = "true"
				var msgsent ="";
				
				if (txtskucount == 0){
					document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: There is nothing to purchase";
					$(panelError).fadeIn(300);
				}else{
					while(intss<txtskucount){
						
						var sku = skus[intss];
						var bool = poSelections[sku] === true;
						
						
						if (bool==true){
							
							var skustr = poQuantities[sku] !== undefined ? poQuantities[sku] : '';
							
							if (skustr == ""){
								var quantityGroup = document.getElementById("div"+sku);
								if (quantityGroup) quantityGroup.className= "form-group has-error"
								boolwithtext = "false"
							}else{
								msgsent = msgsent + "&" + encodeURIComponent(sku) + "=" + encodeURIComponent(skustr)
								var quantityGroup = document.getElementById("div"+sku);
								if (quantityGroup) quantityGroup.className= "form-group"
							}
							
							boolcheckuncheck = "true"
							
						}else if (bool==false){
							
							
						}
						
						intss++;
					}
					
					if (boolcheckuncheck == "false"){
						document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: There is nothing to purchase";
						$(panelError).fadeIn(300);
						return;
					}
					
					if (boolwithtext == "false"){
						document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please fill out all the quantity to be purchase";
						$(panelError).fadeIn(300);
						return;
					}
					
					var d = new Date();
					var ttime = d.toLocaleTimeString();
					
					
					executeData("savePO" + msgsent+"&ttime="+ttime);
					
					
				}
				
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
			$(document).on('input', '#purchaseOrderTable input[data-po-quantity]', function(){
				poQuantities[this.getAttribute('data-po-quantity')] = this.value;
			});

			$(document).on('change', '#purchaseOrderTable input.po-item-checkbox', function(){
				enabledisabletextbox(this.getAttribute('data-po-sku'));
			});

	
</script>

