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
			
					echo"<script>window.open('../modules/StoreSalesReportGen.php')</script>";
			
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
				<li class='active'><a href="StoreSales.php" >Main</a> / Store Sales</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Store Sales</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
					<div class='panel-heading'>Store Sales Table</div>
					<div class='panel-body'>
					<div class="form-group">
						<button type="button" name="btn_save" class="btn btn-primary" onclick="genRep()">Print Report</button>
						<button onClick="exportToExcel('table-style')" type="button" name="btn_save" class="btn btn-primary" >Export to excel</button>
					</div>
					<div><h4 id="datelabel"><b>Date From:</b> <?php echo date_format($txtfromdatecreate,'d/m/Y'); ?> <b>Date To:</b> <?php echo date_format($txttodatecreate,'d/m/Y'); ?></h4></div>
						<table id='table-style' data-toggle='table' data-show-refresh='true' data-show-toggle='true' data-show-columns='true' data-search='true' data-select-item-name='toolbar1' data-pagination='true' data-sort-name='name' data-sort-order='desc'>
						    <thead>
						    <tr>
								<th data-field="SKU" >Date</th>
						        <th data-field="Barcode" data-align="center" >Transaction Count</th>
						        <th data-field="Total" data-align="right" >Total Sales</th>
								<th data-field="Basket" data-align="right" >Avg Customer Purchased</th>
								<th data-field="Gross" data-align="right" >Gross Profit</th>
						    </tr>
						    </thead>
								
							<?php
							@$result=mssql_query("SELECT uDate,COUNT(sa.uDate) as trxcount, sum(convert(float, uTotalSales)) as totalsales, 
							sum(convert(float, uTotalSales)) / COUNT(sa.uDate) as totalbasketsize,
							(SELECT sum(convert(float, uTotalGross)) as uTotalGross  FROM tblItem_Sales where uDate = sa.uDate ) as uTotalGross
							 FROM tblsales sa where CAST(uDate AS date) between '$txtfromdate' and '$txttodate'
						   group by uDate order by uDate asc");
							$row=mssql_num_rows($result);
							if ($row==0){
								
							}else{
								while($row=mssql_fetch_array($result))
								{
									 	  $uDate = date_create($row['uDate']);
										  $uDateCreate = date_format($uDate,'d/m/Y');
										  $trxcount = $row['trxcount'];
										  $totalsales = number_format(($row['totalsales']),2);
										  $totalbasketsize = number_format(($row['totalbasketsize']),2);
										  $uTotalGross = number_format(($row['uTotalGross']),2);
	
										  $bg = ($bg=='#f5f5f5' ? '#eeeeee' : '#f5f5f5');
											
								?>
							
								<tr>
								<td><?php echo $uDateCreate; ?></td>
									<td><?php echo $trxcount; ?></td>
									<td><?php echo $totalsales; ?></td>
                                    <td><?php echo $totalbasketsize; ?></td>
                                    <td><?php echo $uTotalGross; ?></td>
							   </tr>
								<?php
								
								}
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
				a.download = 'StoreSales.xls'
				a.click()
			}

			function executeData(str){
				$.ajax({
							url: "StoreSales2.php",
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

