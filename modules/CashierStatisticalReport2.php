<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	
	
	$bdate = $_SESSION['bdate'];
	$bdatecreate = date_create($bdate);
	$txtcashier = $_SESSION['txtcashier'];
	

if ($q <> ""){
	if($q=="genReport"){
		$ttime = $_GET["ttime"];
		$_SESSION['bdate'] = $bdate;
		$_SESSION['txtcashier'] = $txtcashier;
		$_SESSION['ttime'] = $ttime;
		
				echo"<script>window.open('../modules/CashierStatisticalReportGen.php')</script>";
		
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
				<li class='active'><a href="CashierStatisticalReport.php" >Main</a> / Cashier Statistical</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Cashier Statistical Report</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
            
				<div class='panel panel-default'>
                        
					<div class='panel-heading'>Cashier Name: <?php echo $txtcashier; ?> </div>
                    	
					<div class='panel-body'>
                    	<div class="form-group">
                            <button type="button" name="btn_save" class="btn btn-primary" onclick="genRep()">Print Report</button>
							<button onClick="exportToExcel('table-style')" type="button" name="btn_save" class="btn btn-primary" >Export to excel</button>
						</div><strong></strong>
                    	<table data-toggle="table" id="table-style" data-row-style="rowStyle">
						    <thead>
						    <tr>
						        <th data-field="SKU" >Date</th>
						        <th data-field="Total" data-align="center" >Item Void Count</th>
								<th data-field="Basket" data-align="right" >Item Void Amount</th>
                                <th data-field="aa" data-align="center" >Pos Void Count</th>
                                <th data-field="dd" data-align="right" >Pos Void Amount</th>
								<th data-field="Gross" data-align="center" >Cancel Trx Count</th>
                                <th data-field="First" data-align="right" >Cancel Trx Amount</th>
						    </tr>
						    </thead>
                            
                            <?php
							
								$totalItemVoidCount = 0;
								$totalItemVoidAmount = 0;	
								$totalCancelTrxCount = 0;
								$totalCancelTrxAmount = 0;
								$totalPosVoidCount = 0;
								$totalPosVoidAmount = 0;
								
							
								@$result1=mssql_query("SELECT * FROM tbluser where uPosition = 'Cashier' and uName = '$txtcashier' order by uName asc");
                                if ($result1==0){
                                }else{
                                     
																
										$row1=mssql_fetch_array($result1);
										$cashiername = $row1['uName'];
										$uempno = $row1['uEmployeeID'];
										@$result=mssql_query("SELECT sum(convert(float, uQuantity)) as uQuantity, sum(convert(float, uAmount)) as uAmount FROM tblposvoid where  uDate ='$bdate' and uEmployeeID = '$uempno'");
										$row=mssql_num_rows($result);
										if ($row==0){
											$totalItemVoidCount = 0;
											$totalItemVoidAmount = 0;
										}else{
											$row=mssql_fetch_array($result);
											if ($row['uQuantity']== ""){
												$totalItemVoidCount = 0;
												$totalItemVoidAmount = 0;
											}else{
												$totalItemVoidCount = $row['uQuantity'];
												$totalItemVoidAmount = $row['uAmount'];
											}
											
										}
										
										@$result=mssql_query("SELECT * FROM tblvoidtrx where  uDate ='$bdate' and uEmployeeNo = '$uempno'");
										$row=mssql_num_rows($result);
										if ($row==0){
											$totalCancelTrxCount = 0;
											$totalCancelTrxAmount = 0;
										}else{
											$totalCancelTrxCount = $row;
											@$result=mssql_query("SELECT  sum(convert(float, uTotalSales)) as uTotalSales FROM tblvoidtrx where  uDate ='$bdate' and uEmployeeNo = '$uempno'");
											$row=mssql_fetch_array($result);
											
											$totalCancelTrxAmount = $row['uTotalSales'];
										}
										
										@$result=mssql_query("SELECT distinct uTransNo FROM tblcanceltransaction where  uDate ='$bdate' and uEmployeeID = '$uempno'");
										$row=mssql_num_rows($result);
										if ($row==0){
											$totalPosVoidCount = 0;
											$totalPosVoidAmount = 0;
										}else{
											$totalPosVoidCount = $row;
											@$result=mssql_query("SELECT  sum(convert(float, uTotalAmount)) as uTotalSales FROM tblcanceltransaction where  uDate ='$bdate' and uEmployeeID = '$uempno'");
											$row=mssql_fetch_array($result);
											
											$totalPosVoidAmount = $row['uTotalSales'];
										}
										
										
										if ($totalItemVoidCount == 0 && $totalCancelTrxCount == 0 && $totalPosVoidCount == 0){
										}else{
											?>
                                            <tr>
                                                <td><?php echo date_format($bdatecreate,'d/m/Y'); ?></td>
                                                <td><?php echo $totalItemVoidCount; ?></td>
                                                <td><?php echo number_format($totalItemVoidAmount,2); ?></td>
                                                <td><?php echo $totalPosVoidCount; ?></td>
                                                <td><?php echo number_format($totalPosVoidAmount,2); ?></td>
                                                <td><?php echo $totalCancelTrxCount; ?></td>
                                                <td><?php echo number_format($totalCancelTrxAmount,2); ?></td>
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
				tableData = 'Consolidated Sales<br /><br />' + tableData 
				tableData = tableData.replace(/<A[^>]*>|<\/A>/g, ""); //remove if u want links in your table
				tableData = tableData.replace(/<input[^>]*>|<\/input>/gi, ""); //remove input params
				

				let a = document.createElement('a');
				a.href = `data:application/vnd.ms-excel, ${encodeURIComponent(tableData)}`
				a.download = 'CashierStatisticalReport.xls'
				a.click()
			}
			function executeData(str){
				$.ajax({
							url: "CashierStatisticalReport2.php",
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

