<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	
	
	$bdate = $_SESSION['bdate'];
	$bdatecreate = date_create($bdate);
	

if ($q <> ""){
	if($q=="genReport"){
		$ttime = $_GET["ttime"];
		$trxno = $_GET["trxno"];
		$ulane = $_GET["ulane"];
		$_SESSION['bdate'] = $bdate;
		$_SESSION['ttime'] = $ttime;
		$_SESSION['trxno'] = $trxno;
		$_SESSION['ulane'] = $ulane;
		
				echo"<script>document.location.href='ReceiptView3.php'</script>";
		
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
				<li class='active'><a href="ReceiptView.php" >Main</a> / Transaction Search</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Transaction Search</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
            
				<div class='panel panel-default'>
                        
					<div class='panel-heading'>Business Date: <?php echo date_format($bdatecreate,'d/m/Y'); ?></div>
                    	
					<div class='panel-body'>
                    	
                    	<table data-toggle="table" id="table-style" data-row-style="rowStyle">
						    <thead>
						    <tr>
						        <th data-field="SKU" >Date</th>
						        <th data-field="Total" data-align="center" >Time</th>
								<th data-field="Basket" data-align="center" >POS No</th>
								<th data-field="Gross" data-align="center" >Trx No</th>
                                <th data-field="Profit" data-align="right" >Cashier Name</th>
                                <th data-field="sdf" data-align="right" >Total</th>
                                
						    </tr>
						    </thead>
                            
                            <?php
							
								@$result=mssql_query("SELECT * FROM tblsales where  uDate ='$bdate' order by uSeq asc");
								$row=mssql_num_rows($result);
								
								if ($row==0){
														
								}else{
									while($row=mssql_fetch_array($result)){
										$uLaneNo = $row['uLaneNo'];
										$uDate = $row['uDate'];
										$uTime = $row['uTime'];
										$uTransactionNo = $row['uTransactionNo'];
										$uCashierName = $row['uCashierName'];
										$uTotalSales = number_format($row['uTotalSales'],2);	
										?>
										<tr>
                                        	<td><?php echo date_format($bdatecreate,'d/m/Y'); ?></td>
											<td><?php echo $uTime; ?></td>
											<td><?php echo $uLaneNo; ?></td>
											<td><a href="#" onClick="genRep('<?php echo $uTransactionNo; ?>','<?php echo $uLaneNo; ?>')" ><?php echo $uTransactionNo; ?></a></td>
											<td><?php echo $uCashierName; ?></td>
                                            <td><?php echo $uTotalSales; ?></td>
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
							url: "ReceiptView2.php",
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
	
	
			function genRep(trxno, ulane){
				var d = new Date();
				var ttime = d.toLocaleTimeString();
				

			executeData("genReport&ttime="+ttime+"&trxno="+trxno+"&ulane="+ulane);
		}
	
</script>

