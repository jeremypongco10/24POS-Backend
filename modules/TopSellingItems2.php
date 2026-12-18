<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	
	
	$datefrom = $_SESSION["datefrom"];
	$dateto = $_SESSION["dateto"];
	$txttop = $_SESSION["txttop"];

	$datefrom = $_SESSION['datefrom'];
	$dateto = $_SESSION['dateto'];
	$txtfromdatecreate = date_create($datefrom);
	$txttodatecreate = date_create($dateto);

if ($q <> ""){
	if($q=="genReport"){
		$ttime = $_GET["ttime"];
		$_SESSION['datefrom'] = $datefrom;
		$_SESSION['dateto'] = $dateto;
		$_SESSION['txttop'] = $txttop;
		$_SESSION['ttime'] = $ttime;
		
				echo"<script>window.open('../modules/TopSellingItemsReportGen.php')</script>";
		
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
				<li class='active'><a href="TerminalStatisticalReport.php" >Main</a> / Terminal Statistical</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Top Selling Items</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
            
				<div class='panel panel-default'>
                        
					<div class='panel-heading'>Date Range: <?php echo date_format($txtfromdatecreate,'d/m/Y')." - ".date_format($txttodatecreate,'d/m/Y'); ?></div>
                    	
					<div class='panel-body'>
                    	<div class="form-group">
                            <button type="button" name="btn_save" class="btn btn-primary" onclick="genRep()">Print Report</button>
							<button onClick="exportToExcel('table-style')" type="button" name="btn_save" class="btn btn-primary" >Export to excel</button>
						</div><strong></strong>
                    	<table data-toggle="table" id="table-style" data-row-style="rowStyle">
						    <thead>
						    <tr>
						        <th data-field="Total" >SKU</th>
								<th data-field="Basket">UPC</th>
								<th data-field="Gross" data-align="center" >Item Description</th>
                                <th data-field="Supplier" data-align="center" >Supplier</th>
                                <th data-field="Category" data-align="center" >Quantity Sold</th>
                                <th data-field="Brand" data-align="center" >Stock On Hand</th>
						    </tr>
						    </thead>
                            
                            <?php
							
								
								
								if ($txttop == "All"){
									@$result=mssql_query("SELECT uSKU, sum(convert(float, uQuantity)) as uQuantity FROM tblItem_Sales where uDate >= '$datefrom' and uDate <= '$dateto' group by uSKU order by uQuantity desc");
								}else{
									@$result=mssql_query("SELECT top ".$txttop." uSKU, sum(convert(float, uQuantity)) as uQuantity FROM tblItem_Sales where uDate >= '$datefrom' and uDate <= '$dateto' group by uSKU order by uQuantity desc");
								}
								$row=mssql_num_rows($result);
								if ($row==0){
								}else{
									while($row=mssql_fetch_array($result)){
										$uSKU = $row['uSKU'];
										$uQuantity = $row['uQuantity'];
										
										@$result1=mssql_query("SELECT * FROM tblProduct where uSku = '$uSKU'");
										if ($result1==0){
										}else{
											$row1=mssql_fetch_array($result1);
											$txtbarcode = $row1['uUPC'];
											$txtproductdescription = $row1['uDescription'];
											$txtsupplier = $row1['uSupplier'];
											$txtstockonhand = $row1['uStockOnHand'];
										}
										?>
											<tr>
                                                <td><?php echo $uSKU; ?></td>
                                                <td><?php echo $txtbarcode; ?></td>
                                                <td><?php echo $txtproductdescription; ?></td>
                                                <td><?php echo $txtsupplier; ?></td>
                                                <td><?php echo $uQuantity; ?></td>
                                                <td><?php echo $txtstockonhand; ?></td>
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
				

				let a = document.createElement('a');
				a.href = `data:application/vnd.ms-excel, ${encodeURIComponent(tableData)}`
				a.download = 'TopSellingItem.xls'
				a.click()
			}
			function executeData(str){
				$.ajax({
							url: "TopSellingItems2.php",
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
	
	
			function genRep(){
				var d = new Date();
				var ttime = d.toLocaleTimeString();
			executeData("genReport&ttime="+ttime);
		}
	
</script>

