<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	

if ($q <> ""){
	if($q=="delete"){
		
		$ctrlNo = $_GET["ctrlNo"];
		@$result=mssql_query("delete from tblPurchaseItem where uPOCode = '$ctrlNo'");
		@$result=mssql_query("delete from tblPurchaseOrder where uPOCode = '$ctrlNo'");
		@$result=mssql_query("delete from tblReceiveOrder where uPOCode = '$ctrlNo'");
		echo"<script>document.location.href='POMaintenance.php'</script>";
		$q = "";
		exit();
	}else if ($q=="PrintData"){
		$uCode = $_GET["uCode"];
		$uTime = $_GET["uTime"];
		$uDate = $_GET["uDate"];
		$_SESSION['bcode'] = $uCode;
		$_SESSION['ttime'] = $uTime;
		$_SESSION['uDate'] = $uDate;
		echo"<script>window.open('../modules/MakeupItemsReportGen2.php')</script>";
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
				<li class='active'>Main</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Bundling Items</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
                	<button id='buttonAdd' type='submit' class='btn btn-primary' onclick="document.location.href='MakeupItems.php'">New Bundling Items</button>
				  <div class='panel-heading'>Bundling Items Table</div>
                    
					<div class='panel-body'>
                    
						<table data-toggle='table' data-show-refresh='true' data-show-toggle='true' data-show-columns='true' data-search='true' data-select-item-name='toolbar1' data-pagination='true' data-sort-name='name' data-sort-order='desc'>
						    <thead>
						    <tr>
						        	<th data-field='Purchase' data-sortable='true' >Bundling Code</th>
                                    <th data-field='Daa' data-sortable='true' >Date/Time</th>
                                    <th data-field='Supplier' data-sortable='true' >SKU</th>
                                    <th data-field='SKU' data-sortable='true' >UPC</th>
                                    <th data-field='Item' data-sortable='true' >Item Description</th>
                                    <th data-field='Quantity' data-sortable='true' data-align="center" >Bundled Qty</th>
                                    <th data-field='TotalA' data-sortable='true' data-align="right" >POS Price</th>
                                    <th data-field='action' data-align="center" >Action</th>
						    </tr>
						    </thead>
								
								<?php
								//include("../dbconfig/config.php");
							@$result=mssql_query("SELECT * FROM tblbundle order by uSeq desc");
							$row=mssql_num_rows($result);
							if ($row==0){
								
							}else{
								while($row=mssql_fetch_array($result))
								{
										  $uBundlingCode = $row['uBundlingCode'];
										  $uUPC = $row['uUPC'];
										  $uSKU = $row['uSKU'];
										  $uDescription = $row['uDescription'];
										  $uQty = $row['uQty'];
										  $uPrice = $row['uPrice'];
										  $uTime = $row['uTime'];
										  $uDate = $row['uDate'];
	
										  $bg = ($bg=='#f5f5f5' ? '#eeeeee' : '#f5f5f5');
											
								?>
							
								<tr>
									<td><?php echo $uBundlingCode; ?></td>
                                    <td><?php echo $uDate." ".$uTime; ?></td>
                                    <td><?php echo $uSKU; ?></td>
                                    <td><?php echo $uUPC; ?></td>
                                    <td><?php echo $uDescription; ?></td>
                                    <td><?php echo $uQty; ?></td>
                                    <td><?php echo number_format($uPrice,2); ?></td>
                                    <td>
                                    	<button id='buttodnAdd' type='submit' onclick=executeData('PrintData&uCode=<?php echo $uBundlingCode;?>&uTime=<?php echo $uTime;?>&uDate=<?php echo $uDate;?>') class='btn btn-primary btn-sm' > Re-Print</label></button>                                       												
									</td>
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
			function executeData(str){
				$.ajax({
							url: "MakeupItemMaintenance.php",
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
			
			function callFormRecept()
			{
				
				//document.location.href='./modmod/printreceipt.php'
				window.open('../modules/POreportgen.php');
				//window.location='index.php';
				//newGenerateForm()
				//executeData("newGenerateForm")
			}
			
			
	
	
</script>

