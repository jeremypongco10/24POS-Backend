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
		$_SESSION['purchaseorderno'] = $uCode;
		echo "<script>callFormRecept()</script>";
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
				<h1 class='page-header'>Purchase Order</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
                <button id='buttonAdd' type='submit' class='btn btn-primary' onclick="document.location.href='POAdd.php'">Purchase Order By Supplier</button>
					 <button id='buttonAdd' type='submit' class='btn btn-primary' onclick="document.location.href='POManual.php'">Manual Purchase Order</button>
                    <div class='panel-heading'>Purchase Order Table</div>
                    
					<div class='panel-body'>
                    
						<table data-toggle='table' data-show-refresh='true' data-show-toggle='true' data-show-columns='true' data-search='true' data-select-item-name='toolbar1' data-pagination='true' data-sort-name='name' data-sort-order='desc'>
						    <thead>
						    <tr>
						        	<th data-field='Purchase' data-sortable='true' >Purchase Code</th>
                                    <th data-field='Daa' data-sortable='true' >Date/Time</th>
                                    <th data-field='Supplier' data-sortable='true' >Supplier</th>
                                    <th data-field='Quantity' data-sortable='true' data-align="right" >Qty Order</th>
                                    <th data-field='TotalA' data-sortable='true' data-align="right" >Total Amount</th>
                                    <th data-field='Received' data-sortable='true' data-align="center" >Received Order</th>
                                    <th data-field='action' data-align="center" >Action</th>
						    </tr>
						    </thead>
								
								<?php
								//include("../dbconfig/config.php");
							@$result=mssql_query("SELECT * FROM tblPurchaseOrder order by uSeq desc");
							$row=mssql_num_rows($result);
							if ($row==0){
								
							}else{
								while($row=mssql_fetch_array($result))
								{
										  $uPOCode = $row['uPOCode'];
										  $uSupplierName = $row['uSupplierName'];
										  $uQuantityOrdered = $row['uQuantityOrdered'];
										  $uTotalAmount = $row['TotalAmount'];
										  $uPurchase = $row['uPurchase'];
										  $uTime = $row['uTime'];
										  $uDate = $row['uDate'];
	
										  $bg = ($bg=='#f5f5f5' ? '#eeeeee' : '#f5f5f5');
											
								?>
							
								<tr>
									<td><?php echo $uPOCode; ?></td>
                                    <td><?php echo $uDate." ".$uTime; ?></td>
                                    <td><?php echo $uSupplierName; ?></td>
                                    <td><?php echo $uQuantityOrdered; ?></td>
                                    <td><?php echo number_format($uTotalAmount,2); ?></td>
                                    <td><?php echo $uPurchase; ?></td>
                                    <td>
                                    	<?php 
											if ($uPurchase=="No"){
												?>
												<button id='buttodnAdd' type='submit' onclick=executeData('PrintData&uCode=<?php echo $uPOCode;?>') class='btn btn-primary btn-sm' > Print PO</label></button>
                                        		<button id='budttonAdd' type='submit' onclick=deletePOS("<?php echo $uPOCode; ?>") class='btn btn-danger btn-sm'>Delete PO</button>
											<?php
                                            }else{
												?>
												<button id='buttodnAdd' type='submit' onclick=executeData('PrintData&uCode=<?php echo $uPOCode;?>') class='btn btn-primary btn-sm' > Print PO</label></button>
											<?php
                                            }
										?>
                                        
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
							url: "POMaintenance.php",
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

