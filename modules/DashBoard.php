<?php
	session_start();
	
	
	include("../dbconfig/config.php");
	
	$url1 = $_SERVER['REQUEST_URI'];
	header("Refresh: 5; URL=$url1");
	
	$gmt = time() + (8 * 60 * 60);
			$date = date("Y-m-d");
			//$date = date("m/d/Y");
			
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
			

		$qtynaileless = 0;
        $skunaileless = "";
        $qtyngproduct = 0;
			
			
		//update stockonhand	
		@$result=mssql_query("select * from tblitem_Sales where uLessOnHand = 'No'");
		$row=mssql_num_rows($result);
			if ($row==0){
								
			}else{
				while($row=mssql_fetch_array($result))
				{
				  $qtynaileless = $row['uQuantity'];
				  $skunaileless = $row['uSKU'];		

				  @$result1=mssql_query("select *  from tblProduct where usku = '$skunaileless'");	
				  $row1=mssql_fetch_array($result1);
				  $qtyngproduct = $row1['uStockOnHand'];

				  $qtynaileless = $qtyngproduct - $qtynaileless;

				  @$result1=mssql_query("update tblProduct set ustockonhand = '$qtynaileless' where usku = '$skunaileless'");	
				  @$result1=mssql_query("update tblitem_Sales set uLessOnHand = 'Yes' where uSKU = '$skunaileless'");	
				  
				}
			}
			
		@$result=mssql_query("select * from tblVoidTrxItem where uLessOnHand = 'No'");
		$row=mssql_num_rows($result);
			if ($row==0){
								
			}else{
				while($row=mssql_fetch_array($result))
				{
				  $qtynaileless = $row['uQuantity'];
				  $skunaileless = $row['uSKU'];		

				  @$result1=mssql_query("select *  from tblProduct where usku = '$skunaileless'");	
				  $row1=mssql_fetch_array($result1);
				  $qtyngproduct = $row1['uStockOnHand'];

				  $qtynaileless = $qtyngproduct + $qtynaileless;

				  @$result1=mssql_query("update tblProduct set ustockonhand = '$qtynaileless' where usku = '$skunaileless'");	
				  @$result1=mssql_query("update tblVoidTrxItem set uLessOnHand = 'Yes' where uSKU = '$skunaileless'");	
				  
				}
			}
			
	
	@$result=mssql_query("SELECT * FROM tblProduct");
		$row=mssql_num_rows($result);
		$totalItems = number_format($row);
	
	@$result=mssql_query("SELECT sum(convert(float, uStockOnHand)) as total FROM tblProduct");
		$row=mssql_num_rows($result);
		if ($row==0){
			$totalStocksOnHand = 0;					
		}else{
			$row=mssql_fetch_array($result);
			if ($row['total']== ""){
				$totalStocksOnHand = 0;	
			}else{
				$totalStocksOnHand = number_format($row['total']);
			}
			
		}
		
	@$result=mssql_query("SELECT * FROM tblProduct where (convert(float, uStockOnHand)) <= (convert(float, uCriticalLevel))");
		$row=mssql_num_rows($result);
		if ($row==0){
			$totalCriticalStocks = 0;					
		}else{
			$totalCriticalStocks = number_format($row);
		}
	
	@$result=mssql_query("SELECT * FROM tblProduct where (convert(float, uStockOnHand)) <= 0");
		$row=mssql_num_rows($result);
		if ($row==0){
			$totalUnderStocks = 0;					
		}else{
			$totalUnderStocks = number_format($row);
		}
		
	@$result=mssql_query("SELECT sum(convert(float, uTotalSales)) as uTotalSales  FROM tblsales where  uDate ='$date'");
		$row=mssql_num_rows($result);
		if ($row==0){
			$uTotalSales = 0;				
		}else{
			$row=mssql_fetch_array($result);
			if ($row['uTotalSales']==""){
				$uTotalSales = "0.00";
			}else{
				$uTotalSales = $row['uTotalSales'];
			}
		}
		
	@$result=mssql_query("SELECT sum(convert(float, uTotalGross)) as uTotalGross  FROM tblItem_Sales where  uDate ='$date'");
		$row=mssql_num_rows($result);
		if ($row==0){
			$uTotalGross = "0.00";					
		}else{
			$row=mssql_fetch_array($result);
			if ($row['uTotalGross']==""){
				$uTotalGross = "0.00";	
			}else{
				$uTotalGross = number_format($row['uTotalGross'],2);
			}
			
		}
		
	@$result=mssql_query("SELECT * FROM tblSales where  uDate ='$date'");
		$row=mssql_num_rows($result);
		if ($row==0){
			$totalTrx = 0;					
		}else{
			$totalTrx = $row;
			$totalAverageSales = number_format(($uTotalSales / $totalTrx),2);
		}
		
		
		
		
		$totalTrx = number_format($totalTrx);
		$uTotalSales = number_format($uTotalSales,2);
		
	@$result=mssql_query("SELECT sum(convert(float, uItemDiscountTotal)) as uItemDiscountTotal  FROM tblItem_Sales where uDate = '$date'");
		$row=mssql_num_rows($result);
		if ($row==0){
			$uTotalItemDiscount = 0;		
			@$result=mssql_query("SELECT sum(convert(float, uDiscount)) as uDiscount  FROM tblSales where  uDate = '$date'");	
			$row=mssql_num_rows($result);
			if ($row==0){
				$uTotalDiscount = 0;
			}else{
				$row=mssql_fetch_array($result);
				$uTotalDiscount = $row['uDiscount'];
			}
			
			$uTotalDiscount =  $uTotalDiscount + $uTotalItemDiscount;
			$uTotalDiscount = number_format($uTotalDiscount,2);
		}else{
			$row=mssql_fetch_array($result);
			$uTotalItemDiscount = $row['uItemDiscountTotal'];
			@$result=mssql_query("SELECT sum(convert(float, uDiscount)) as uDiscount  FROM tblSales where  uDate ='$date'");	
			$row=mssql_num_rows($result);
			if ($row==0){
				$uTotalDiscount = 0;
			}else{
				$row=mssql_fetch_array($result);
				$uTotalDiscount = $row['uDiscount'];
			}
			$uTotalDiscount =  $uTotalDiscount + $uTotalItemDiscount;
			$uTotalDiscount = number_format($uTotalDiscount,2);
		}
		
		
		@$result=mssql_query("SELECT sum(convert(float, uQuantity)) as uQuantity, sum(convert(float, uAmount)) as uAmount   FROM tblPosVoid where  uDate ='$date'");
		$row=mssql_num_rows($result);
		if ($row==0){
			$totalItemVoid = "0";
			$totalItemVoidAmount = "0";					
		}else{
			$row=mssql_fetch_array($result);
			if ($row['uQuantity']==""){
				$totalItemVoid = "0";
				$totalItemVoidAmount = "0";	
			}else{
				$totalItemVoid = number_format($row['uQuantity']);
				$totalItemVoidAmount = number_format($row['uAmount'],2);
			}
				
		}
		
		
		
		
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
				<h1 class='page-header'>Dashboard</h1>
			</div>
		</div><!--/.row-->
		
		<div class="row">
			<div class="col-xs-12 col-md-6 col-lg-3">
				<div class="panel panel-blue panel-widget ">
					<div class="row no-padding">
						<div class="col-sm-3 col-lg-5 widget-left">
							<svg class="glyph stroked bag"><use xlink:href="#stroked-bag"></use></svg>
						</div>
						<div class="col-sm-9 col-lg-7 widget-right">
							<div class="large"><?php echo $totalItems; ?></div>
							<div class="text-muted">Total Items</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xs-12 col-md-6 col-lg-3">
				<div class="panel panel-orange panel-widget">
					<div class="row no-padding">
						<div class="col-sm-3 col-lg-5 widget-left">
							<svg class="glyph stroked home"><use xlink:href="#stroked-home"/></svg>
						</div>
						<div class="col-sm-9 col-lg-7 widget-right">
							<div class="large"><?php echo $totalStocksOnHand; ?></div>
							<div class="text-muted">StocksOnHand</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xs-12 col-md-6 col-lg-3">
				<div class="panel panel-teal panel-widget">
					<div class="row no-padding">
						<div class="col-sm-3 col-lg-5 widget-left">
							<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"/></svg>
						</div>
						<div class="col-sm-9 col-lg-7 widget-right">
							<div class="large"><?php echo $totalCriticalStocks; ?></div>
							<div class="text-muted">Critical Stocks</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xs-12 col-md-6 col-lg-3">
				<div class="panel panel-red panel-widget">
					<div class="row no-padding">
						<div class="col-sm-3 col-lg-5 widget-left">
							<svg class="glyph stroked trash"><use xlink:href="#stroked-trash"/></svg>
						</div>
						<div class="col-sm-9 col-lg-7 widget-right">
							<div class="large"><?php echo $totalUnderStocks; ?></div>
							<div class="text-muted">Under Stocks</div>
						</div>
					</div>
				</div>
			</div>
		</div><!--/.row-->
		
        	<div class="col-md-4">
				<div class="panel panel-primary">
					<div class="panel-heading">
						Today Sales
					</div>
					<div class="panel-body">
						<div class="large" align="center"><?php echo $uTotalSales; ?></div>
					</div>
				</div>
			</div>
            <div class="col-md-4">
				<div class="panel panel-success">
					<div class="panel-heading">
						Today Transaction Count
					</div>
					<div class="panel-body">
						<div class="large" align="center"><?php echo $totalTrx; ?></div>
					</div>
				</div>
			</div>
            <div class="col-md-4">
				<div class="panel panel-default">
					<div class="panel-heading">
						Today Avg Customer Purchased
					</div>
					<div class="panel-body">
						<div class="large" align="center"><?php echo $totalAverageSales; ?></div>
					</div>
				</div>
			</div>
            <div class="col-md-4">
				<div class="panel panel-info">
					<div class="panel-heading">
						Today Gross Profit
					</div>
					<div class="panel-body">
						<div class="large" align="center"><?php echo $uTotalGross; ?></div>
					</div>
				</div>
			</div>
            
           <div class="col-md-4">
				<div class="panel panel-warning">
					<div class="panel-heading">
						Today Discount
					</div>
					<div class="panel-body">
						<div class="large" align="center">-<?php echo $uTotalDiscount; ?></div>
					</div>
				</div>
			</div>
            
            <div class="col-md-4">
				<div class="panel panel-danger">
					<div class="panel-heading">
						Today Voided Item (qty@ <?php echo $totalItemVoid; ?>)
					</div>
					<div class="panel-body">
						<div class="large" align="center"><?php echo $totalItemVoidAmount; ?></div>
                    </div>
				</div>
			</div>
		
	</div><!--/.main-->
    
</body>

</html>

<script type="text/javascript" charset="utf-8">
			function executeData(str){
				$.ajax({
							url: "BrandMaintenance.php",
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

