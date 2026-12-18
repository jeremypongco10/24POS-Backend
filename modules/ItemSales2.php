<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	
	
	$bdate = $_SESSION['bdate'];
	$txtdatecreate = date_create($bdate);
	$txtsku = $_SESSION['txtsku'];
	$typeof = $_SESSION['typeof'];
	

if ($q <> ""){
	if($q=="delete"){
		
		$ctrlNo = $_GET["ctrlNo"];
		@$result=mssql_query("delete from tblCategory where uCategoryCode = '$ctrlNo'");
		echo"<script>document.location.href='CategoryMaintenance.php'</script>";
		$q = "";
		exit();
	}else if ($q=="edit"){
		$uCode = $_GET["uCode"];
		$_SESSION['itemno'] = $uCode;
		
		echo"<script>document.location.href='CategoryEdit.php'</script>";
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
				<li class='active'><a href="ItemSales.php" >Main</a> / Item Sales</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Item Sales</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
					<div class='panel-heading'>Item Sales Table</div>
                    
					<div class='panel-body'>
					<div class="form-group">
						<button onClick="exportToExcel('table-style')" type="button" name="btn_save" class="btn btn-primary" >Export to excel</button>
					</div>
                    	<table data-toggle="table" id="table-style" data-row-style="rowStyle">
						    <thead>
						    <tr>
						        <th data-field="SKU" >SKU</th>
						        <th data-field="Barcode" >Barcode</th>
						        <th data-field="Item" data-align="center">Item Description</th>
                                <th data-field="Quantity" data-align="center" >Quantity Sold</th>
                                 <th data-field="Total" data-align="right">Total Amount</th>
						    </tr>
						    </thead>
                            
                            <?php
							if ($typeof == "upc"){
								@$result=mssql_query("SELECT sum(convert(float, utotalamount)) as utotalamount, sum(convert(float, uquantity)) as uquantity, uproductdesc, usku, ubarcode  FROM tblItem_Sales where uBarcode = '$txtsku' and uDate ='$bdate' and uDeleted = 'Yes' group by uproductdesc, usku, ubarcode");
							}else if($typeof == "sku"){
								@$result=mssql_query("SELECT sum(convert(float, utotalamount)) as utotalamount, sum(convert(float, uquantity)) as uquantity, uproductdesc, usku, ubarcode  FROM tblItem_Sales where uSKU = '$txtsku' and  uDate ='$bdate' and uDeleted = 'Yes' group by uproductdesc, usku, ubarcode");
							}
							
							$row=mssql_num_rows($result);
							
							if ($row==0){
								if ($typeof == "upc"){
									@$result=mssql_query("SELECT * FROM tblProduct where uUPC = '$txtsku'");
								}else if($typeof == "sku"){
									@$result=mssql_query("SELECT * FROM tblProduct where uSKU = '$txtsku'");
								}
								
								$row=mssql_fetch_array($result);
								$txtproductdescription = $row['uDescription'];
								$uupc = $row['uUPC'];
								$usku = $row['uSku'];
								?>
								<tr>
									<td><?php echo $usku; ?></td>
                                    <td><?php echo $uupc; ?></td>
                                    <td><?php echo $txtproductdescription; ?></td>
                                    <td>0</td>
                                    <td>0.00</td>
							   </tr>
                               
							<?php	
							
							}else{
								$row=mssql_fetch_array($result);
								$uquantity = $row['uquantity'];
								$utotalamount = $row['utotalamount'];
								$ubarcode = $row['ubarcode'];
								$usku = $row['usku'];
								$uproductdesc = $row['uproductdesc'];
							?>
								<tr>
									<td><?php echo $usku; ?></td>
                                    <td><?php echo $ubarcode; ?></td>
                                    <td><?php echo $uproductdesc; ?></td>
                                    <td><?php echo $uquantity; ?></td>
                                    <td><?php echo number_format($utotalamount,2); ?></td>
							   </tr>
							<?php
							}
							?>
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
			function exportToExcel(tableId){
				let tableData = document.getElementById(tableId).outerHTML;
				tableData = tableData.replace(/<A[^>]*>|<\/A>/g, ""); //remove if u want links in your table
				tableData = tableData.replace(/<input[^>]*>|<\/input>/gi, ""); //remove input params
				//tableData = tableData + '<br /><br />Code witten By sudhir K gupta.<br />My Blog - https://comedymood.com'

				let a = document.createElement('a');
				a.href = `data:application/vnd.ms-excel, ${encodeURIComponent(tableData)}`
				a.download = 'ItemSales.xls'
				a.click()
			}
			function executeData(str){
				$.ajax({
							url: "CategoryMaintenance.php",
							type: "GET",
							data: 'action='+str,
								beforeSend: function() {
					
								},
								success: function(Data){
								
									$("#Data").html(Data);
									
								
							}				
						});	
							
			}		
			function deletePOS(sss)
			{
				
				var isDeleteUser = confirm("Do you want to delete this record?");
				if (isDeleteUser)
				{
					executeData("delete&ctrlNo="+sss)
					
				}
			}
	
	
</script>

