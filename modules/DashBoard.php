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

<?php
	/* ---- Extra figures for the dashboard layout (read-only queries) ---- */
	if (!function_exists('dash_short')) {
		function dash_short($n) {
			$n = (float)$n;
			if (abs($n) >= 1000000) { return number_format($n / 1000000, 1) . 'M'; }
			if (abs($n) >= 10000) { return number_format($n / 1000, 1) . 'k'; }
			return number_format($n, 0);
		}
	}

	$dashName = isset($_SESSION['employeename']) ? $_SESSION['employeename'] : '';
	$dashHour = (int)date('G');
	if ($dashHour < 12) { $dashGreeting = 'Good morning'; }
	elseif ($dashHour < 18) { $dashGreeting = 'Good afternoon'; }
	else { $dashGreeting = 'Good evening'; }
	$dashToday = date('l, j F Y');

	// Sales for each of the last 7 days (oldest first).
	$dashDays = array();
	$dashMax = 0;
	for ($i = 6; $i >= 0; $i--) {
		$d = date('Y-m-d', strtotime('-' . $i . ' day'));
		$v = 0;
		@$r = mssql_query("SELECT sum(convert(float, uTotalSales)) as uTotalSales FROM tblsales where uDate = '$d'");
		if ($r && mssql_num_rows($r) > 0) {
			$rw = mssql_fetch_array($r);
			if ($rw['uTotalSales'] != '') { $v = (float)$rw['uTotalSales']; }
		}
		if ($v > $dashMax) { $dashMax = $v; }
		$dashDays[] = array('date' => $d, 'label' => date('D', strtotime($d)), 'day' => date('j M', strtotime($d)), 'value' => $v);
	}
	$dashWeekTotal = 0;
	foreach ($dashDays as $dd) { $dashWeekTotal += $dd['value']; }
	$dashTodayValue = $dashDays[6]['value'];
	$dashYesterday = $dashDays[5]['value'];
	if ($dashYesterday > 0) {
		$dashDelta = ($dashTodayValue - $dashYesterday) / $dashYesterday * 100;
	} else {
		$dashDelta = null;
	}

	// Top 5 items sold today, by quantity.
	$dashTop = array();
	$dashTopMax = 0;
	@$r = mssql_query("SELECT top 5 uSKU, sum(convert(float, uQuantity)) as uQuantity FROM tblItem_Sales where uDate = '$date' group by uSKU order by uQuantity desc");
	if ($r && mssql_num_rows($r) > 0) {
		while ($rw = mssql_fetch_array($r)) {
			$sku = $rw['uSKU'];
			$desc = $sku;
			@$r2 = mssql_query("SELECT * FROM tblProduct where uSku = '$sku'");
			if ($r2 && mssql_num_rows($r2) > 0) {
				$rw2 = mssql_fetch_array($r2);
				if ($rw2['uDescription'] != '') { $desc = $rw2['uDescription']; }
			}
			$q = (float)$rw['uQuantity'];
			if ($q > $dashTopMax) { $dashTopMax = $q; }
			$dashTop[] = array('sku' => $sku, 'desc' => $desc, 'qty' => $q);
		}
	}

	// Bar chart geometry (SVG drawn on the server, so nothing to load in the browser).
	$chartW = 700; $chartH = 260; $chartTop = 28; $chartBottom = 44; $chartLeft = 8;
	$plotH = $chartH - $chartTop - $chartBottom;
	$slot = ($chartW - $chartLeft * 2) / 7;
	$barW = 46;
	$scaleMax = $dashMax > 0 ? $dashMax * 1.1 : 1;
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
    
    <div class='col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main dash'>
		<div class='row'>
			<ol class='breadcrumb'>
				<li><a href='#'><svg class='glyph stroked home'><use xlink:href='#stroked-home'></use></svg></a></li>
				<li class='active'>Dashboard</li>
			</ol>
		</div><!--/.row-->

		<div class='row'>
			<div class='col-lg-12'>
				<div class='dash-head'>
					<div>
						<h1 class='page-header'><?php echo $dashGreeting; ?><?php if ($dashName != '') { echo ', <span>' . htmlspecialchars(ucwords(strtolower($dashName))) . '</span>'; } ?></h1>
						<div class='dash-sub'>Here is how the store is doing today.</div>
					</div>
					<div class='dash-meta'>
						<span class='live-pill'><i></i>Live</span>
						<span class='dash-date'><?php echo $dashToday; ?></span>
					</div>
				</div>
			</div>
		</div>

		<!-- Today -->
		<div class="row">
			<div class="col-xs-12 col-sm-6 col-lg-3">
				<div class="panel kpi-hero">
					<div class="kpi-hero-top">
						<span>Today's sales</span>
						<svg class="glyph stroked line-graph"><use xlink:href="#stroked-line-graph"/></svg>
					</div>
					<div class="kpi-hero-value"><?php echo $uTotalSales; ?></div>
					<div class="kpi-hero-foot">
						<?php if ($dashDelta === null) { ?>
							<span class="delta delta-flat">No sales yesterday</span>
						<?php } else { ?>
							<span class="delta <?php echo $dashDelta >= 0 ? 'delta-up' : 'delta-down'; ?>"><?php echo ($dashDelta >= 0 ? '&#9650; ' : '&#9660; ') . number_format(abs($dashDelta), 1); ?>%</span>
							<span class="delta-note">vs yesterday</span>
						<?php } ?>
					</div>
				</div>
			</div>
			<div class="col-xs-12 col-sm-6 col-lg-3">
				<div class="panel kpi kpi-stat kpi-green">
					<div class="kpi-head"><div class="kpi-label">Transactions</div><div class="kpi-icon"><svg class="glyph stroked clipboard with paper"><use xlink:href="#stroked-clipboard-with-paper"/></svg></div></div>
					<div class="kpi-value"><?php echo $totalTrx; ?></div>
					<div class="kpi-note">Receipts issued today</div>
				</div>
			</div>
			<div class="col-xs-12 col-sm-6 col-lg-3">
				<div class="panel kpi kpi-stat kpi-violet">
					<div class="kpi-head"><div class="kpi-label">Average per customer</div><div class="kpi-icon"><svg class="glyph stroked male-user"><use xlink:href="#stroked-male-user"/></svg></div></div>
					<div class="kpi-value"><?php echo $totalAverageSales; ?></div>
					<div class="kpi-note">Sales &divide; transactions</div>
				</div>
			</div>
			<div class="col-xs-12 col-sm-6 col-lg-3">
				<div class="panel kpi kpi-stat kpi-sky">
					<div class="kpi-head"><div class="kpi-label">Gross profit</div><div class="kpi-icon"><svg class="glyph stroked bag"><use xlink:href="#stroked-bag"/></svg></div></div>
					<div class="kpi-value"><?php echo $uTotalGross; ?></div>
					<div class="kpi-note">From items sold today</div>
				</div>
			</div>
		</div><!--/.row-->

		<!-- Chart + top items -->
		<div class="row">
			<div class="col-xs-12 col-lg-8">
				<div class="panel dash-card">
					<div class="dash-card-head">
						<div>
							<div class="dash-card-title">Sales, last 7 days</div>
							<div class="dash-card-sub">Total <?php echo number_format($dashWeekTotal, 2); ?></div>
						</div>
						<span class="dash-legend"><i></i>Today</span>
					</div>
					<div class="dash-chart">
						<svg viewBox="0 0 <?php echo $chartW; ?> <?php echo $chartH; ?>" role="img" aria-label="Sales for the last 7 days">
							<defs>
								<linearGradient id="barToday" x1="0" y1="0" x2="0" y2="1">
									<stop offset="0" stop-color="#7c3aed"/>
									<stop offset="1" stop-color="#4f46e5"/>
								</linearGradient>
							</defs>
							<?php for ($g = 0; $g <= 4; $g++) { $gy = $chartTop + $plotH - ($plotH * $g / 4); ?>
								<line x1="0" x2="<?php echo $chartW; ?>" y1="<?php echo round($gy, 1); ?>" y2="<?php echo round($gy, 1); ?>" class="grid<?php echo $g == 0 ? ' base' : ''; ?>"/>
							<?php } ?>
							<?php foreach ($dashDays as $k => $dd) {
								$h = $dd['value'] > 0 ? max(3, $plotH * $dd['value'] / $scaleMax) : 0;
								$x = $chartLeft + $slot * $k + ($slot - $barW) / 2;
								$y = $chartTop + $plotH - $h;
								$isToday = ($k == 6);
							?>
								<g class="bar<?php echo $isToday ? ' today' : ''; ?>">
									<title><?php echo $dd['day'] . ': ' . number_format($dd['value'], 2); ?></title>
									<?php if ($h > 0) { ?><rect x="<?php echo round($x, 1); ?>" y="<?php echo round($y, 1); ?>" width="<?php echo $barW; ?>" height="<?php echo round($h, 1); ?>" rx="8" <?php echo $isToday ? 'fill="url(#barToday)"' : ''; ?>/><?php } ?>
									<text x="<?php echo round($x + $barW / 2, 1); ?>" y="<?php echo round($y - 8, 1); ?>" class="val"><?php echo dash_short($dd['value']); ?></text>
									<text x="<?php echo round($x + $barW / 2, 1); ?>" y="<?php echo $chartH - 22; ?>" class="lbl"><?php echo $isToday ? 'Today' : $dd['label']; ?></text>
									<text x="<?php echo round($x + $barW / 2, 1); ?>" y="<?php echo $chartH - 6; ?>" class="lbl2"><?php echo $dd['day']; ?></text>
								</g>
							<?php } ?>
						</svg>
					</div>
				</div>
			</div>
			<div class="col-xs-12 col-lg-4">
				<div class="panel dash-card">
					<div class="dash-card-head">
						<div>
							<div class="dash-card-title">Top items today</div>
							<div class="dash-card-sub">By quantity sold</div>
						</div>
					</div>
					<?php if (count($dashTop) == 0) { ?>
						<div class="dash-empty">No items sold yet today.</div>
					<?php } else { ?>
						<ol class="top-list">
							<?php foreach ($dashTop as $n => $t) { $pct = $dashTopMax > 0 ? round($t['qty'] / $dashTopMax * 100) : 0; ?>
								<li>
									<span class="rank"><?php echo $n + 1; ?></span>
									<div class="top-main">
										<div class="top-row">
											<span class="top-name" title="<?php echo htmlspecialchars($t['desc']); ?>"><?php echo htmlspecialchars($t['desc']); ?></span>
											<span class="top-qty"><?php echo number_format($t['qty']); ?></span>
										</div>
										<div class="top-bar"><i style="width:<?php echo $pct; ?>%"></i></div>
									</div>
								</li>
							<?php } ?>
						</ol>
					<?php } ?>
				</div>
			</div>
		</div><!--/.row-->

		<!-- Stock and adjustments -->
		<div class="row">
			<div class="col-lg-12"><h2 class="section-title">Inventory &amp; adjustments</h2></div>
		</div>
		<div class="row">
			<div class="col-xs-6 col-md-4 col-lg-2">
				<div class="panel mini kpi-blue">
					<div class="kpi-icon"><svg class="glyph stroked bag"><use xlink:href="#stroked-bag"></use></svg></div>
					<div class="mini-value"><?php echo $totalItems; ?></div>
					<div class="mini-label">Total items</div>
				</div>
			</div>
			<div class="col-xs-6 col-md-4 col-lg-2">
				<div class="panel mini kpi-teal">
					<div class="kpi-icon"><svg class="glyph stroked home"><use xlink:href="#stroked-home"/></svg></div>
					<div class="mini-value"><?php echo $totalStocksOnHand; ?></div>
					<div class="mini-label">Stocks on hand</div>
				</div>
			</div>
			<div class="col-xs-6 col-md-4 col-lg-2">
				<div class="panel mini kpi-amber">
					<div class="kpi-icon"><svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"/></svg></div>
					<div class="mini-value"><?php echo $totalCriticalStocks; ?></div>
					<div class="mini-label">Critical stocks</div>
				</div>
			</div>
			<div class="col-xs-6 col-md-4 col-lg-2">
				<div class="panel mini kpi-red">
					<div class="kpi-icon"><svg class="glyph stroked trash"><use xlink:href="#stroked-trash"/></svg></div>
					<div class="mini-value"><?php echo $totalUnderStocks; ?></div>
					<div class="mini-label">Under stocks</div>
				</div>
			</div>
			<div class="col-xs-6 col-md-4 col-lg-2">
				<div class="panel mini kpi-violet">
					<div class="kpi-icon"><svg class="glyph stroked tag"><use xlink:href="#stroked-tag"/></svg></div>
					<div class="mini-value">-<?php echo $uTotalDiscount; ?></div>
					<div class="mini-label">Discount today</div>
				</div>
			</div>
			<div class="col-xs-6 col-md-4 col-lg-2">
				<div class="panel mini kpi-red">
					<div class="kpi-icon"><svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"/></svg></div>
					<div class="mini-value"><?php echo $totalItemVoidAmount; ?></div>
					<div class="mini-label">Voided today (qty <?php echo $totalItemVoid; ?>)</div>
				</div>
			</div>
		</div><!--/.row-->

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

