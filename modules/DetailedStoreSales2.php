<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	
	
	$txtfromdate = $_SESSION['txtfromdate'];
	$txttodate = $_SESSION['txttodate'];
	$txtfromdatecreate = date_create($txtfromdate);
	$txttodatecreate = date_create($txttodate);
	

	if ($q <> ""){
		if($q=="genReport"){
			$ttime = $_GET["ttime"];
			$_SESSION['txtfromdate'] = $txtfromdate;
			$_SESSION['txttodate'] = $txttodate;
			$_SESSION['ttime'] = $ttime;
			
					echo"<script>window.open('../modules/DetailedSalesReportGen.php')</script>";
			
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
				<li class='active'><a href="StoreSales.php" >Main</a> / Detailed Store Sales</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Detailed Store Sales</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
					<div class='panel-heading'>Detailed Store Sales Table</div>
					<div class='panel-body'>
					<div class="form-group">
						<button type="button" name="btn_save" class="btn btn-primary" onclick="genRep()">Print Report</button>
						<button onClick="exportToExcel('table-style')" type="button" name="btn_save" class="btn btn-primary" >Export to excel</button>
					</div>
					<div><h4 id="datelabel"><b>Date From:</b> <?php echo date_format($txtfromdatecreate,'d/m/Y'); ?> <b>Date To:</b> <?php echo date_format($txttodatecreate,'d/m/Y'); ?></h4></div>
						<table data-toggle="table" id="table-style" data-row-style="rowStyle">
						    <thead>
						    <tr>
								<th data-field="SKU" >Date</th>
						        <th data-field="Barcode" data-align="center" >POS No</th>
						        <th data-field="Total" data-align="center" >Trans No</th>
								<th data-field="Basket" data-align="center" >Cashier Name</th>
								<th data-field="Gross1" data-align="right" >Sub Total</th>
								<th data-field="Gross2" data-align="right" >GST Amount</th>
								<th data-field="Gross3" data-align="right" >Discount</th>
								<th data-field="Gross4" data-align="right" >Total Amount</th>
						    </tr>
						    </thead>
								
							<?php
							@$result=mssql_query("SELECT * FROM tblsales sa where CAST(uDate AS date) between '$txtfromdate' and '$txttodate' order by uDate, uSeq asc");
							$row=mssql_num_rows($result);
							if ($row==0){
								
							}else{
								while($row=mssql_fetch_array($result))
								{
									 	  $uDate = date_create($row['uDate']);
										  $uDateCreate = date_format($uDate,'d/m/Y');
										  $uLaneNo = $row['uLaneNo'];
										  $uTransactionNo = $row['uTransactionNo'];
										  $uCashierName = $row['uCashierName'];
										  $uSubtotal = number_format(($row['uSubtotal']),2);
										  $uTaxAmount = number_format(($row['uTaxAmount']),2);
										  $uDiscount = "(" . number_format(($row['uDiscount']),2) . ")";
										  $uTotalSales = number_format(($row['uTotalSales']),2);
	
										  $bg = ($bg=='#f5f5f5' ? '#eeeeee' : '#f5f5f5');
											
								?>
							
								<tr>
								<td><?php echo $uDateCreate; ?></td>
									<td><?php echo $uLaneNo; ?></td>
									<td><?php echo $uTransactionNo; ?></td>
                                    <td><?php echo $uCashierName; ?></td>
                                    <td><?php echo $uSubtotal; ?></td>
									<td><?php echo $uTaxAmount; ?></td>
									<td><?php echo $uDiscount; ?></td>
									<td><?php echo $uTotalSales; ?></td>
							   </tr>
								<?php
								
								}

								@$resultTot=mssql_query("SELECT  SUM(convert(float,uSubTotal)) as uSubTotal, SUM(convert(float,uTaxAmount)) as uTaxAmount, SUM(convert(float,uDiscount)) as uDiscount, SUM(convert(float,uTotalSales)) as uTotalSales FROM tblsales sa where CAST(uDate AS date) between '$txtfromdate' and '$txttodate'");
									$rowTot=mssql_fetch_array($resultTot);

										$uSubtotal1 = number_format(($rowTot['uSubTotal']),2);
										$uTaxAmount1 = number_format(($rowTot['uTaxAmount']),2);
										$uDiscount1 = "(" . number_format(($rowTot['uDiscount']),2) . ")";
										$uTotalSales1 = number_format(($rowTot['uTotalSales']),2);
								?>
							
								<tr>
									<td></td>
									<td></td>
									<td></td>
                                    <td>TOTAL</td>
                                    <td><?php echo $uSubtotal1; ?></td>
									<td><?php echo $uTaxAmount1; ?></td>
									<td><?php echo $uDiscount1; ?></td>
									<td><?php echo $uTotalSales1; ?></td>
							   </tr>
								<?php
							}
							?>		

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
				let datelabel = document.getElementById('datelabel').innerText;
				let tableData = document.getElementById(tableId).outerHTML;  
				tableData = 'Store Sales<br />' + datelabel+'<br /><br />' + tableData 
				tableData = tableData.replace(/<A[^>]*>|<\/A>/g, ""); //remove if u want links in your table
				tableData = tableData.replace(/<input[^>]*>|<\/input>/gi, ""); //remove input params
				

				let a = document.createElement('a');
				a.href = `data:application/vnd.ms-excel, ${encodeURIComponent(tableData)}`
				a.download = 'DetailedStoreSales.xls'
				a.click()
			}

			function executeData(str){
				$.ajax({
							url: "DetailedStoreSales2.php",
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

