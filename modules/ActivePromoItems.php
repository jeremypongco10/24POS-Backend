<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	
	$gmt = time() + (8 * 60 * 60);
	$date = date("m/d/Y");

							@$result123=mssql_query("SELECT * FROM tblPromo where uActive = 'Yes' and uToDate < '$date' ");
							$row123=mssql_num_rows($result123);
							if ($row123==0){
							}else{
								while($row123=mssql_fetch_array($result123))
								{
									$uPromoCode = $row123['uPromoCode'];
									@$result=mssql_query("SELECT * FROM tblPromoItem where uPromoCode = '$uPromoCode'");
									$row=mssql_num_rows($result);
									if ($row==0){
										
									}else{
										while($row=mssql_fetch_array($result))
										{
												  $uSKU = $row['uSKU'];
												  $uOLDPrice = $row['uOldPrice'];
												  @$result222=mssql_query("update tblProduct set uPOSPrice = '$uOLDPrice' where uSku = '$uSKU'");
										}
										@$result=mssql_query("update tblPromoItem set uActive = 'No' where uPromoCode = '$uPromoCode'");
										@$result=mssql_query("update tblPromo set uActive = 'No' where uPromoCode = '$uPromoCode'");
									}
								}
							}

if ($q <> ""){
	if($q=="delete"){
		
		$ctrlNo = $_GET["ctrlNo"];
		@$result=mssql_query("delete from tblPurchaseItem where uPOCode = '$ctrlNo'");
		@$result=mssql_query("delete from tblPurchaseOrder where uPOCode = '$ctrlNo'");
		@$result=mssql_query("delete from tblReceiveOrder where uPOCode = '$ctrlNo'");
		echo"<script>document.location.href='POMaintenance.php'</script>";
		$q = "";
		exit();
	}else if ($q=="DisablePromo"){
		$uCode = $_GET["uCode"];
		
							@$result=mssql_query("SELECT * FROM tblPromoItem where uPromoCode = '$uCode'");
							$row=mssql_num_rows($result);
							if ($row==0){
								
							}else{
								while($row=mssql_fetch_array($result))
								{
										  $uSKU = $row['uSKU'];
										  $uOLDPrice = $row['uOldPrice'];
										  @$result123=mssql_query("update tblProduct set uPOSPrice = '$uOLDPrice' where uSku = '$uSKU'");
								}
							}
		
		@$result=mssql_query("update tblPromoItem set uActive = 'No' where uPromoCode = '$uCode'");
		@$result=mssql_query("update tblPromo set uActive = 'No' where uPromoCode = '$uCode'");
		echo"<script>document.location.href='PromoItemsMaintenance.php'</script>";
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
				<h1 class='page-header'>Active Promo</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
                	
                    
					<div class='panel-body'>
					<div class="form-group">
						<button onClick="exportToExcel('table-style')" type="button" name="btn_save" class="btn btn-primary" >Export to excel</button>
					</div>
                    
						<table data-toggle='table' id="table-style" data-show-refresh='true' data-show-toggle='true' data-show-columns='true' data-search='true' data-select-item-name='toolbar1' data-pagination='true' data-sort-name='name' data-sort-order='desc'>
						    <thead>
						    <tr>
						        	<th data-field='Purchase' data-sortable='true' >Promo Code</th>
                                    <th data-field='Daa' data-sortable='true' >Promo Name</th>
                                    <th data-field='SKU' data-sortable='true' >Start Date</th>
                                    <th data-field='Item' data-sortable='true' >End Date</th>
                                    <th data-field='Quantity' data-sortable='true' data-align="center" >Active</th>
                                    
						    </tr>
						    </thead>
								
								<?php
								//include("../dbconfig/config.php");
							@$result=mssql_query("SELECT * FROM tblPromo where uActive = 'Yes' order by uSeq desc");
							$row=mssql_num_rows($result);
							if ($row==0){
								
							}else{
								while($row=mssql_fetch_array($result))
								{
										  $uPromoCode = $row['uPromoCode'];
										  $uPromoName = $row['uPromoName'];
										  $uNewPrice = $row['uNewPrice'];
										  $uFromDate = $row['uFromDate'];
										  $uToDate = $row['uToDate'];
										  $uActive = $row['uActive'];
	
										  $bg = ($bg=='#f5f5f5' ? '#eeeeee' : '#f5f5f5');
											
								?>
							
								<tr>
									<td><?php echo $uPromoCode; ?></td>
                                    <td><?php echo $uPromoName; ?></td>
                                    <td><?php echo $uFromDate; ?></td>
                                    <td><?php echo $uToDate; ?></td>
                                    <td><?php echo $uActive; ?></td>
                                    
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
				a.download = 'ActivePromo.xls'
				a.click()
			}
			function executeData(str){
				$.ajax({
							url: "PromoItemsMaintenance.php",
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

