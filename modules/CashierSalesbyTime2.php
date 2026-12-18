<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	
	
	$bdate = $_SESSION['bdate'];
	$txtdatecreate = date_create($bdate);
	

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
				<li class='active'><a href="CashierSalesbyTime.php" >Main</a> / Cashier Productivity Sales</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Cashier Productivity Sales</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
					<div class='panel-heading'>Cashier Sales Table</div>
                    
					<div class='panel-body'>
					<div class="form-group">
						<button onClick="exportToExcel('table-style')" type="button" name="btn_save" class="btn btn-primary" >Export to excel</button>
					</div>
                    	<table data-toggle="table" id="table-style" data-row-style="rowStyle">
						    <thead>
						    <tr>
						        <th data-field="SKU" >Date</th>
						        <th data-field="Barcode" data-align="center" >Cashier Name</th>
                                <th data-field="timefrom" data-align="center" >Time From</th>
                                <th data-field="timeto" data-align="center" >Time To</th>
						        <th data-field="Total" data-align="right" >Total Sales</th>
								<th data-field="Basket" data-align="center" >Transaction Count</th>
						    </tr>
						    </thead>
                            
                            <?php
							
								$totalItems = 0;
								$totalStocksOnHand = 0;	
								$totalCriticalStocks = 0;
								$totalUnderStocks = 0;
								$uTotalSales = "0.00";
								$uTotalGross = "0.00";
								$totalTrx = 0;
								$uTotalDiscount = 0;
								$totalItemVoid = "0";
								$totalItemVoidAmount = "0";
								$totalAverageSales = "0.00";
							
								@$result=mssql_query("SELECT * FROM tblsales where  uDate ='$bdate' order by uSeq asc");
								$row=mssql_num_rows($result);
								if ($row==0){
														
								}else{
									$xctr = 0;
									$totalTrx = 1;
									$pinakaTotal = 0;
									$ctrrow = $row;
									$ctryeah = 1;
									while($row=mssql_fetch_array($result))
											{
												 
												if ($xctr == 0){
													$uCashierName2 = $row['uCashierName'];
													$xctr = 1;
													$uTime1 = $row['uTime'];
													$pinakaTotal = 0;
													$totalTrx = 0;
												}
												
												
												if ($row['uCashierName'] == $uCashierName2){
													$uTotalSales = $row['uTotalSales'];
													$pinakaTotal = $uTotalSales + $pinakaTotal;
													$uTime2 = $row['uTime'];
													$totalTrx = $totalTrx + 1;
												}else{
													?>
                                                        <tr>
                                                            <td><?php echo date_format($txtdatecreate,'d/m/Y'); ?></td>
                                                            <td><?php echo $uCashierName2; ?></td>
                                                            <td><?php echo $uTime1; ?></td>
                                                            <td><?php echo $uTime2; ?></td>
                                                            <td><?php echo number_format($pinakaTotal,2); ?></td>
                                                            <td><?php echo $totalTrx; ?></td>
                                                       </tr>
                                                    <?php
													$uTime1 = $row['uTime'];
													$pinakaTotal = $row['uTotalSales'];
													$uCashierName2 = $row['uCashierName'];
													$uTime2 = $row['uTime'];
													$totalTrx = 1;
													
												}
												
												if ($ctryeah == $ctrrow){
													?>
                                                        <tr>
                                                            <td><?php echo date_format($txtdatecreate,'d/m/Y'); ?></td>
                                                            <td><?php echo $uCashierName2; ?></td>
                                                            <td><?php echo $uTime1; ?></td>
                                                            <td><?php echo $uTime2; ?></td>
                                                            <td><?php echo number_format($pinakaTotal,2); ?></td>
                                                            <td><?php echo $totalTrx; ?></td>
                                                       </tr>
                                                    <?php
												}
										 		
												
												$ctryeah = $ctryeah + 1;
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
				a.download = 'CashierProductivitySales.xls'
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

