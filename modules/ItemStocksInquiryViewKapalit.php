<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	$uCode123 = $_SESSION['itemno'];
	$txttop = $_SESSION['txttop'];

if ($q <> ""){
	if($q=="delete"){
		
		$ctrlNo = $_GET["ctrlNo"];
		@$result=mssql_query("delete from tblBrand where uBrandCode = '$ctrlNo'");
		echo"<script>document.location.href='BrandMaintenance.php'</script>";
		$q = "";
		exit();
	}else if ($q=="edit"){
		$uCode = $_GET["uCode"];
		$_SESSION['itemno123'] = $uCode;
		
		echo"<script>document.location.href='ItemEdit.php'</script>";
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
				<li class='active'><a href="ItemMaintenancekapalit.php" >Main</a> / Stocks View</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Item Stocks Inquiry</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
                
					<div class='panel-heading'>Item Table</div>
                    
					<div class='panel-body'>
                    <div class="form-group">
						<button onClick="exportToExcel('table-style')" type="button" name="btn_save" class="btn btn-primary" >Export to excel</button>
					</div>
						<table id="table-style" data-toggle='table' data-show-refresh='true' data-show-toggle='true' data-show-columns='true' data-search='true' data-select-item-name='toolbar1'  data-sort-name='name' data-sort-order='desc'>
						    <thead>
						     <tr>
						        	<th data-field='sku' data-sortable='true' >SKU</th>
                                    <th data-field='barcode' data-sortable='true'>Barcode</th>
									<th data-field='category' data-sortable='true'>Category</th>
									<th data-field='brand' data-sortable='true'>Brand</th>
                                    <th data-field='description'  data-sortable='true'>Item Description</th>
                                    <th data-field='price' data-align="right" >POS Price</th>
									<th data-field='binlocation' data-sortable='true'>Bin Location</th>
									<th data-field='stocks' data-sortable='true'>Stock On Hand</th>
						    </tr>
						    </thead>
								
								<?php
								//include("../dbconfig/config.php");
							@$result=mssql_query("SELECT top $txttop uSku,uDescription,uUPC,uPOSPrice,uCode,uBrand,uCategory,uBinlocation,uStockOnHand FROM tblproduct where uSKU like '%$uCode123%' or uUPC like '%$uCode123%' or uDescription like '%$uCode123%'");
							$row=mssql_num_rows($result);
							if ($row==0){
								
							}else{
								while($row=mssql_fetch_array($result))
								{
										  $uSku = $row['uSku'];
										  $uUPC = $row['uUPC'];
										  $uCategory = $row['uCategory'];
										  $uBrand = $row['uBrand'];
										  $uDescription = $row['uDescription'];
										  $uPOSPrice = $row['uPOSPrice'];
										  $uBinlocation = $row['uBinlocation'];
										  $uStockOnHand = $row['uStockOnHand'];
										  $uCode = $row['uCode'];
	
										  $bg = ($bg=='#f5f5f5' ? '#eeeeee' : '#f5f5f5');
											
								?>
							
								<tr>
									<td><?php echo $uSku; ?></td>
									<td><?php echo $uUPC; ?></td>
									<td><?php echo $uCategory; ?></td>
									<td><?php echo $uBrand; ?></td>
									<td><?php echo $uDescription; ?></td>
									<td><?php echo number_format($uPOSPrice,2); ?></td>
									<td><?php echo $uBinlocation; ?></td>
									<td><?php echo $uStockOnHand; ?></td>
							   </tr>
								<?php
								
								}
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
				a.download = 'CriticalStock.xls'
				a.click()
			}
			function executeData(str){
				$.ajax({
							url: "ItemMaintenanceView.php",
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

