<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	
	
	$bdate = $_SESSION['bdate'];
	$bdatecreate = date_create($bdate);
	

if ($q <> ""){
	if($q=="genReport"){
		$ttime = $_GET["ttime"];
		$_SESSION['bdate'] = $bdate;
		$_SESSION['ttime'] = $ttime;
		
				echo"<script>window.open('../modules/ConsolidateSalesReportGen.php')</script>";
		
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
				<li class='active'><a href="ConsolidatedSales.php" >Main</a> / Consolidated Sales</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Consolidated Sales</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
            
				<div class='panel panel-default'>
                        
					<div class='panel-heading'>Consolidated Sales Table</div>
                    	
					<div class='panel-body'>
                    	<div class="form-group">
                            <button type="button" name="btn_save" class="btn btn-primary" onclick="genRep()">Print Report</button>
							<button onClick="exportToExcel('table-style')" type="button" name="btn_save" class="btn btn-primary" >Export to excel</button>
						</div><strong></strong>
                    	<table data-toggle="table" id="table-style" data-row-style="rowStyle">
						    <thead>
						    <tr>
						        <th data-field="SKU" >Date</th>
						        <th data-field="Total" data-align="center" >POS No</th>
								<th data-field="Basket" data-align="center" >Transaction Count</th>
								<th data-field="Gross" data-align="right" >Total Sale Amount</th>
                                <th data-field="Profit" data-align="right" >Total Gross Profit</th>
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
								$totaltrxyeah = 0;
								$totalsalesyeah = 0;
								$totalgrossyeah = 0;
							
								@$result=mssql_query("SELECT distinct(uLaneNo) FROM tblsales where  uDate ='$bdate' order by uLaneNo asc");
								$row=mssql_num_rows($result);
								
								if ($row==0){
														
								}else{
									while($row=mssql_fetch_array($result)){
										$uLaneNo = $row['uLaneNo'];
										@$result1=mssql_query("SELECT * FROM tblsales where  uDate ='$bdate' and uLaneNo = '$uLaneNo'");
										$row1=mssql_num_rows($result1);
										$totalTrx = $row1;
										
										@$result2=mssql_query("SELECT sum(convert(float, uTotalSales)) as uTotalSales FROM tblsales where  uDate ='$bdate' and uLaneNo = '$uLaneNo'");
										$row2=mssql_fetch_array($result2);
										$uTotalSales = $row2['uTotalSales'];
										
										@$result3=mssql_query("SELECT sum(convert(float, uTotalGross)) as uTotalGross  FROM tblItem_Sales where  uDate ='$bdate' and uLaneNo = '$uLaneNo'");
										$row3=mssql_num_rows($result3);
										if ($row3==0){
											$uTotalGross = "0.00";					
										}else{
											$row3=mssql_fetch_array($result3);
											if ($row3['uTotalGross']==""){
												$uTotalGross = "0.00";	
											}else{
												$uTotalGross = $row3['uTotalGross'];
											}
											
										}
										
										$totalsalesyeah = $totalsalesyeah + $uTotalSales;
										$totalgrossyeah = $totalgrossyeah + $uTotalGross;
										$totaltrxyeah = $totaltrxyeah + $totalTrx;
										
										?>
										<tr>
                                        	<td><?php echo date_format($bdatecreate,'d/m/Y'); ?></td>
											<td><?php echo $uLaneNo; ?></td>
											<td><?php echo $totalTrx; ?></td>
											<td><?php echo number_format($uTotalSales,2); ?></td>
											<td><?php echo number_format($uTotalGross,2); ?></td>
									   </tr>
										<?php	
									}
									
									?>
                                    	<tr>
                                        	<td rowspan="5"> </td>
									   </tr>
                                       
                                       <tr>
                                        	<td>Total for all </td>
											<td> </td>
											<td><?php echo $totaltrxyeah; ?> </td>
											<td><?php echo number_format($totalsalesyeah,2); ?></td>
											<td><?php echo number_format($totalgrossyeah,2); ?></td>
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
				tableData = 'Consolidated Sales<br /><br />' + tableData 
				tableData = tableData.replace(/<A[^>]*>|<\/A>/g, ""); //remove if u want links in your table
				tableData = tableData.replace(/<input[^>]*>|<\/input>/gi, ""); //remove input params
				

				let a = document.createElement('a');
				a.href = `data:application/vnd.ms-excel, ${encodeURIComponent(tableData)}`
				a.download = 'ConsolidatedSales.xls'
				a.click()
			}
			function executeData(str){
				$.ajax({
							url: "ConsolidatedSales2.php",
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

