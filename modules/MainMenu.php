<?php
	session_start();
	$q = $_GET["action"];
	$employeeid = $_SESSION['employeeid'];
	$employeename = $_SESSION['employeename'];
if($employeeid==''){
	$_SESSION['employeeid']='';
	echo"<script>document.location.href='login.php'</script>";
}else{
	

}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>POS SYSTEM</title>

<link href="../media/lumino/css/bootstrap.min.css" rel="stylesheet">
<link href="../media/lumino/css/datepicker3.css" rel="stylesheet">
<link href="../media/lumino/css/styles.css" rel="stylesheet">
<link href="../media/lumino/css/modern.css" rel="stylesheet">
<script src="../media/js/compat.js"></script>

<!--Icons-->
<script src="../media/lumino/js/lumino.glyphs.js"></script>

<!--[if lt IE 9]>
<script src="js/html5shiv.js"></script>
<script src="js/respond.min.js"></script>
<![endif]-->

</head>

<body>
	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
		<div class="container-fluid">
			<div class="navbar-header">
				<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#sidebar-collapse">
					<span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
				<a class="navbar-brand" href="#"><b class="brand-mark">E</b><span>Execute</span> POS System</a>
				<ul class="user-menu">
					<li class="dropdown pull-right">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown"><svg class="glyph stroked male-user"><use xlink:href="#stroked-male-user"></use></svg><?php echo "Hi ".$employeename."!"; ?><span class="caret"></span></a>
						<ul class="dropdown-menu" role="menu">
							<li><a href="#" onClick="document.location.href = 'login.php'"><svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg> Logout</a></li>
						</ul>
					</li>
				</ul>
				<button type="button" class="theme-toggle" data-theme-toggle title="Switch to dark mode" aria-label="Switch to dark mode">
					<svg class="i-moon" viewBox="0 0 24 24"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
					<svg class="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
				</button>
			</div>

		</div><!-- /.container-fluid -->
	</nav>
		
	<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
		
        
            
			
					<div class="panel-heading">
						<label>Menu</label>
					</div>
			
		
		<ul class="nav menu">
			<li class="active"><a href="#" onclick = "document.getElementById('bodyFrame').src = 'DashBoard.php'"><svg class="glyph stroked dashboard-dial"><use xlink:href="#stroked-dashboard-dial"></use></svg> Dashboard</a></li>
			<li class="parent ">
				<a href="#">
					<span data-toggle="collapse" href="#sub-item-1"><svg class="glyph stroked chevron-down"><use xlink:href="#stroked-chevron-down"></use></svg> File Maintenance</span>
				</a>
				<ul class="children collapse" id="sub-item-1">
					<li>
						<a  href="#"  onclick = "document.getElementById('bodyFrame').src = 'ItemMaintenancekapalit.php'">
							<svg class="glyph stroked pencil"><use xlink:href="#stroked-pencil"/></svg> Item
						</a>
					</li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'CategoryMaintenance.php'">
							<svg class="glyph stroked app window with content"><use xlink:href="#stroked-app-window-with-content"/></svg> Category
						</a>
					</li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'UOMMaintenance.php'">
							<svg class="glyph stroked paper coffee cup"><use xlink:href="#stroked-paper-coffee-cup"/></svg> UOM
						</a>
					</li>
                    <li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'SupplierMaintenance.php'">
							<svg class="glyph stroked home"><use xlink:href="#stroked-home"/></svg> Supplier
						</a>
					</li>
                    <li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'BrandMaintenance.php'">
							<svg class="glyph stroked bag"><use xlink:href="#stroked-bag"/></svg> Brand
						</a>
					</li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'BinLocationMaintenance.php'">
							<svg class="glyph stroked tag"><use xlink:href="#stroked-tag"/></svg> Bin Location
						</a>
					</li>
                    <li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'EmployeeMaintenance.php'">
							<svg class="glyph stroked male user "><use xlink:href="#stroked-male-user"/></svg> Employee
						</a>
					</li>
				</ul>
			</li>
            <li class="parent ">
				<a href="#">
					<span data-toggle="collapse" href="#sub-item-2"><svg class="glyph stroked chevron-down"><use xlink:href="#stroked-chevron-down"></use></svg> Transaction</span>
				</a>
				<ul class="children collapse" id="sub-item-2">
					<li>
						<a href="#" onclick = "document.getElementById('bodyFrame').src = 'POMaintenance.php'">
							<svg class="glyph stroked clipboard with paper"><use xlink:href="#stroked-clipboard-with-paper"/></svg> Purchase Order
						</a>
					</li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'ReceiveMaintenance.php'">
							<svg class="glyph stroked download"><use xlink:href="#stroked-download"/></svg> Receive Order
						</a>
					</li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'StockAdjusment.php'">
							<svg class="glyph stroked bag"><use xlink:href="#stroked-bag"></use></svg> Stock Adjustment
						</a>
					</li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'PromoItemsMaintenance.php'">
							<svg class="glyph stroked hourglass"><use xlink:href="#stroked-hourglass"/></svg> Item Discount/Promo
						</a>
					</li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'MakeupItemMaintenance.php'">
							<svg class="glyph stroked chain"><use xlink:href="#stroked-chain"/></svg> Bundling Items
						</a>
					</li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'PriceChange.php'">
							<svg class="glyph stroked tag"><use xlink:href="#stroked-tag"/></svg> Price Change
						</a>
					</li>
				</ul>
			</li>
            
            <li class="parent ">
				<a href="#">
					<span data-toggle="collapse" href="#sub-item-3"><svg class="glyph stroked chevron-down"><use xlink:href="#stroked-chevron-down"></use></svg> Inquiry</span>
				</a>
				<ul class="children collapse" id="sub-item-3">
					<li>
                        <a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'CashierSales.php'">
                            <svg class="glyph stroked female user"><use xlink:href="#stroked-female-user"/></svg> Cashier Sales
                        </a>
                    </li>
					<li>
                        <a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'CashierSalesbyTime.php'">
                            <svg class="glyph stroked clock"><use xlink:href="#stroked-clock"/></svg> Cashier Prod Sales
                        </a>
                    </li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'ItemSales.php'">
                             <svg class="glyph stroked usb flash drive"><use xlink:href="#stroked-usb-flash-drive"/></svg> Item Sales
                        </a>
                    </li>
					<li>
						<a  href="#"  onclick = "document.getElementById('bodyFrame').src = 'ItemCategoryInquiry.php'">
							<svg class="glyph stroked pencil"><use xlink:href="#stroked-pencil"/></svg> Product List By Category
						</a>
					</li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'PriceInquiry.php'">
                             <svg class="glyph stroked tag"><use xlink:href="#stroked-tag"/></svg> Price Inquiry
                        </a>
                    </li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'ReceiptView.php'">
                             <svg class="glyph stroked clipboard with paper"><use xlink:href="#stroked-clipboard-with-paper"/></svg> Transaction Search
                        </a>
                    </li>
                    <li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'ItemStocksInquiryKapalit.php'">
                             <svg class="glyph stroked desktop computer and mobile"><use xlink:href="#stroked-desktop-computer-and-mobile"/></svg> Stocks Inquiry
                        </a>
                    </li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'ActivePromoItems.php'">
                             <svg class="glyph stroked clock"><use xlink:href="#stroked-clock"/></svg> Active Promo
                        </a>
                    </li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'CriticalStockInquiry.php'">
                             <svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"/></svg> Criticalstock Item
                        </a>
                    </li>
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'UnderStockInquiry.php'">
                             <svg class="glyph stroked trash"><use xlink:href="#stroked-trash"/></svg> Understock Item
                        </a>
                    </li>
				</ul>
			</li>
            
            <li class="parent ">
				<a href="#">
					<span data-toggle="collapse" href="#sub-item-4"><svg class="glyph stroked chevron-down"><use xlink:href="#stroked-chevron-down"></use></svg> Reports</span>
				</a>
				<ul class="children collapse" id="sub-item-4">
							<li>
                                <a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'StoreSales.php'">
                                    <svg class="glyph stroked blank document "><use xlink:href="#stroked-blank-document"/></svg> Store Sales
                                </a>
                            </li>
							<li>
                                <a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'DetailedStoreSales.php'">
									<svg class="glyph stroked tag"><use xlink:href="#stroked-tag"/></svg> Detailed Store Sales
                                </a>
                            </li>
							<li>
                                <a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'TransactionDetailReport.php'">
									<svg class="glyph stroked clipboard with paper"><use xlink:href="#stroked-clipboard-with-paper"/></svg> Sales Transaction Detail
                                </a>
                            </li>
                            <li>
                                <a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'TerminalSales.php'">
                                    <svg class="glyph stroked notepad "><use xlink:href="#stroked-notepad"/></svg> Terminal Sales
                                </a>
                            </li>
							
							<li>
                                <a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'ConsolidatedSales.php'">
                                    <svg class="glyph stroked internal hard drive"><use xlink:href="#stroked-internal-hard-drive"/></svg> Consolidated Sales
                                </a>
                            </li>
							
							<li>
                                <a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'CashierStatisticalReport.php'">
                                    <svg class="glyph stroked female user"><use xlink:href="#stroked-female-user"/></svg> Cashier Statistical
                                </a>
                            </li>
							
							<li>
                                <a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'TerminalStatisticalReport.php'">
                                    <svg class="glyph stroked desktop computer and mobile"><use xlink:href="#stroked-desktop-computer-and-mobile"/></svg> Terminal Statistical
                                </a>
                            </li>
							
							<li>
                                <a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'ItemHistory.php'">
                                    <svg class="glyph stroked pencil"><use xlink:href="#stroked-pencil"/></svg> Item History Report
                                </a>
                            </li>
							<li>
                                <a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'ItemSalesHistory.php'">
                                    <svg class="glyph stroked line-graph"><use xlink:href="#stroked-line-graph"/></svg> Item Sales History
                                </a>
                            </li>
							
							<li>
                                <a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'TopSellingItems.php'">
                                   <svg class="glyph stroked arrow up"><use xlink:href="#stroked-arrow-up"/></svg> Top Selling Items
                                </a>
                            </li>
							
                        
                        
					
				</ul>
			</li>
            <li class="parent ">
				<a href="#">
					<span data-toggle="collapse" href="#sub-item-5"><svg class="glyph stroked chevron-down"><use xlink:href="#stroked-chevron-down"></use></svg> Settings</span>
				</a>
				<ul class="children collapse" id="sub-item-5">
                	
					<li>
						<a class="" href="#" onclick = "document.getElementById('bodyFrame').src = 'StoreCredentials.php'">
							<svg class="glyph stroked paper coffee cup"><use xlink:href="#stroked-paper-coffee-cup"/></svg> Store Credentials
						</a>
					</li>
					<li>
						<a href="#" onclick = "document.getElementById('bodyFrame').src = 'ReceiptHeader.php'">
							<svg class="glyph stroked blank document"><use xlink:href="#stroked-blank-document"/></svg> Receipt Header
						</a>
					</li>
					<li>
						<a href="#" onclick = "document.getElementById('bodyFrame').src = 'ReceiptFooter.php'">
							<svg class="glyph stroked blank document"><use xlink:href="#stroked-blank-document"/></svg> Receipt Footer
						</a>
					</li>

				</ul>
			</li>
			<li><a href="#" onclick = "document.getElementById('bodyFrame').src = 'Help.php'"><svg class="glyph stroked flag"><use xlink:href="#stroked-flag"></use></svg> Help</a></li>
            
			
		</ul>

	</div><!--/.sidebar-->
		
	<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">		
    	<iframe id="bodyFrame" frameborder="0" src = 'DashBoard.php'></iframe>
    </div>
   
	
		
		

	<script src="../media/lumino/js/jquery-1.11.1.min.js"></script>
	<script src="../media/lumino/js/bootstrap.min.js"></script>
	<script src="../media/lumino/js/chart.min.js"></script>
	<script src="../media/lumino/js/chart-data.js"></script>
	<script src="../media/lumino/js/easypiechart.js"></script>
	<script src="../media/lumino/js/easypiechart-data.js"></script>
	<script src="../media/lumino/js/bootstrap-datepicker.js"></script>
	<script>
		$('#calendar').datepicker({
		});

		!function ($) {
		    $(document).on("click","ul.nav li.parent > a > span.icon", function(){          
		        $(this).find('em:first').toggleClass("glyphicon-minus");      
		    }); 
		    $(".sidebar span.icon").find('em:first').addClass("glyphicon-plus");
		}(window.jQuery);

		$(window).on('resize', function () {
		  if ($(window).width() > 768) $('#sidebar-collapse').collapse('show')
		})
		$(window).on('resize', function () {
		  if ($(window).width() <= 767) $('#sidebar-collapse').collapse('hide')
		})

		// Highlight the page that is open, and turn the section chevrons.
		$('#sidebar-collapse').on('click', 'a[onclick*="bodyFrame"]', function () {
			$('#sidebar-collapse li.current').removeClass('current');
			$(this).closest('li').addClass('current');
			if ($(window).width() <= 767) $('#sidebar-collapse').collapse('hide');
		});
		$('#sidebar-collapse ul.children')
			.on('show.bs.collapse', function () { $(this).closest('li.parent').addClass('is-open'); })
			.on('hide.bs.collapse', function () { $(this).closest('li.parent').removeClass('is-open'); });
		$('#sidebar-collapse > ul.nav > li.active').addClass('current');
	</script>
</body>

</html>

<script>
	function menuAnimation(str){
		if (str=='filemaintenance'){
			
			document.getElementById('bodyFrame').src = 'ItemMaintenance.php'
			
		}
	}
	
</script>