<?php
	if(!isset($_SESSION)) { session_start(); }
	include("../dbconfig/config.php");

	$q = isset($_GET["action"]) ? $_GET["action"] : "";
	$date = date("Y-m-d");
	$monthStart = date("Y-m-01");

	if ($q == "createreport"){
		foreach (array('fromdate','todate','item','category','supplier','laneno','cashier','view') as $k) {
			$_SESSION['ish_'.$k] = isset($_GET['txt'.$k]) ? trim($_GET['txt'.$k]) : '';
		}
		echo"<script>document.location.href='ItemSalesHistory2.php'</script>";
		exit();
	}

	function ish_options($sql, $col) {
		@$r = mssql_query($sql);
		if (!$r) return;
		while ($row = mssql_fetch_array($r)) {
			$v = htmlspecialchars(trim($row[$col]));
			if ($v !== '') echo "<option value=\"$v\">$v</option>";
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
<link href="../media/lumino/css/styles.css" rel="stylesheet">
<link href="../media/lumino/css/modern.css" rel="stylesheet">
<script src="../media/js/compat.js"></script>
</head>

	<script src="../media/lumino/js/lumino.glyphs.js"></script>
	<script src="../media/lumino/js/jquery-1.11.1.min.js"></script>
	<script src="../media/lumino/js/bootstrap.min.js"></script>

<body>

    <form action="" method="get">
		<div id="Data" style="width:100%;"></div>
	</form>

    <div class='col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main'>
		<div class='row'>
			<ol class='breadcrumb'>
				<li><a href='#'><svg class='glyph stroked home'><use xlink:href='#stroked-home'></use></svg></a></li>
				<li class='active'> Main</li>
			</ol>
		</div><!--/.row-->

		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Item Sales History</h1>
			</div>
		</div><!--/.row-->

		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
					<div class='panel-body'>
						<div id="panelError" class="alert bg-danger" role="alert" style="display:none;"></div>
						<div class="panel-body">
							<div class="col-md-6">
								<div class="form-group" id="divfrom">
									<label>From Date</label>
									<input class="form-control" type="date" id="txtfromdate" value="<?php echo $monthStart; ?>">
								</div>
								<div class="form-group" id="divto">
									<label>To Date</label>
									<input class="form-control" type="date" id="txttodate" value="<?php echo $date; ?>">
								</div>
								<div class="form-group">
									<label>Item <small>(optional: SKU, barcode or part of the description)</small></label>
									<input class="form-control" type="text" id="txtitem" placeholder="All items">
								</div>
								<div class="form-group">
									<label>View</label>
									<select class="form-control" id="txtview">
										<option value="detail">Detail (every sale line)</option>
										<option value="item">Summary by item</option>
										<option value="day">Summary by day</option>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Category <small>(optional)</small></label>
									<select class="form-control" id="txtcategory">
										<option value="">All categories</option>
										<?php ish_options("SELECT uCategoryName FROM tblCategory ORDER BY uCategoryName", 'uCategoryName'); ?>
									</select>
								</div>
								<div class="form-group">
									<label>Supplier <small>(optional)</small></label>
									<select class="form-control" id="txtsupplier">
										<option value="">All suppliers</option>
										<?php ish_options("SELECT uSupName FROM tblSupplier ORDER BY uSupName", 'uSupName'); ?>
									</select>
								</div>
								<div class="form-group">
									<label>POS No <small>(optional)</small></label>
									<input class="form-control" type="text" id="txtlaneno" placeholder="All terminals">
								</div>
								<div class="form-group">
									<label>Cashier <small>(optional)</small></label>
									<select class="form-control" id="txtcashier">
										<option value="">All cashiers</option>
										<?php ish_options("SELECT uName FROM tbluser ORDER BY uName", 'uName'); ?>
									</select>
								</div>
							</div>
							<div class="col-md-12">
								<button onClick="createReport()" type="button" class="btn btn-primary">Create Report</button>
							</div>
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
			url: "ItemSalesHistory.php",
			type: "GET",
			data: 'action='+str,
			success: function(Data){ $("#Data").html(Data); }
		});
	}

	function createReport(){
		var from = $('#txtfromdate').val(), to = $('#txttodate').val();
		$('#divfrom, #divto').removeClass('has-error');
		if (from == "" || to == "" || new Date(to) < new Date(from)){
			$('#divfrom, #divto').addClass('has-error');
			$('#panelError').html("<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Invalid business date range").fadeIn(300);
			return;
		}
		var p = "createreport";
		$.each(['fromdate','todate','item','category','supplier','laneno','cashier','view'], function(i, k){
			p += "&txt" + k + "=" + encodeURIComponent($('#txt' + k).val());
		});
		executeData(p);
	}

	// Same fix as the other report pages: stops the date text being cut off
	$('#txtfromdate').height('30');
	$('#txttodate').height('30');
</script>
