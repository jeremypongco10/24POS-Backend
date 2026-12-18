<?php
	if(!isset($_SESSION)) { session_start(); }
	include("../dbconfig/config.php");
	include("ItemSalesHistoryData.php");

	$q = isset($_GET["action"]) ? $_GET["action"] : "";
	if ($q == "genReport"){
		$_SESSION['ttime'] = $_GET["ttime"];
		echo"<script>window.open('../modules/ItemSalesHistoryGen.php')</script>";
		exit();
	}

	$f    = ish_filters();
	$data = ish_load($f);
	$tot  = $data['totals'];
	$view = $f['ish_view'];

	function h($s) { return htmlspecialchars((string)$s); }
	function dmy($d) { return date('d/m/Y', strtotime($d)); }
	function cnt($n) { return $n === null ? '' : number_format($n); }

	// Excel cell formats used by Export to Excel (ignored by the browser)
	$XT = ' style="mso-number-format:\'\\@\'"';
	$XM = ' style="mso-number-format:\'#,##0.00;(#,##0.00)\'"';
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="../media/lumino/css/bootstrap.min.css" rel="stylesheet">
<link href="../media/lumino/css/styles.css" rel="stylesheet">
<link href="../media/lumino/css/modern.css" rel="stylesheet">
<script src="../media/js/compat.js"></script>

<style>
	#table-ish { width:100%; border-collapse:collapse; font-size:12px; }
	#table-ish th, #table-ish td { padding:4px 6px; border-bottom:1px solid #eee; }
	#table-ish thead th { background:#2563eb; color:#fff; border:1px solid #2a93e3; white-space:nowrap; }
	#table-ish tbody tr:nth-child(even) td { background:#fafafa; }
	#table-ish .grand td { background:#fff3cd; font-weight:bold; border-top:2px solid #333; }
	#table-ish .r { text-align:right; }
	#table-ish .c { text-align:center; }
	.muted { color:#888; font-style:italic; }
	.summary-box { display:inline-block; margin:0 22px 10px 0; }
	.summary-box span { display:block; font-size:11px; color:#777; text-transform:uppercase; }
	.summary-box b { font-size:18px; }
</style>
</head>

<body>
    <script src="../media/lumino/js/lumino.glyphs.js"></script>
	<script src="../media/lumino/js/jquery-1.11.1.min.js"></script>
	<script src="../media/lumino/js/bootstrap.min.js"></script>

    <form action="" method="get">
		<div id="Data" style="width:100%;"></div>
	</form>

    <div class='col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main'>
		<div class='row'>
			<ol class='breadcrumb'>
				<li><a href='#'><svg class='glyph stroked home'><use xlink:href='#stroked-home'></use></svg></a></li>
				<li class='active'><a href="ItemSalesHistory.php">Main</a> / Item Sales History</li>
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
					<div class='panel-heading'><?php echo h(ish_view_name($view)); ?></div>
					<div class='panel-body'>
						<div class="form-group">
							<button type="button" class="btn btn-primary" onclick="genRep()">Print Report</button>
							<button type="button" class="btn btn-primary" onclick="exportToExcel('table-ish')">Export to Excel</button>
							<a href="ItemSalesHistory.php" class="btn btn-default">Change Filters</a>
						</div>

						<div><h4 id="filterlabel" style="line-height:1.5;"><?php echo h(ish_filter_text($f)); ?></h4></div>

						<?php if ($data['error'] != '') { ?>
							<div class="alert bg-danger" role="alert"><?php echo h($data['error']); ?></div>
						<?php } ?>
						<?php foreach ($data['notes'] as $n) { ?>
							<div class="alert bg-warning" role="alert"><?php echo h($n); ?></div>
						<?php } ?>

						<div>
							<?php if ($tot['trx'] !== null) { ?><div class="summary-box"><span>Transactions</span><b><?php echo number_format($tot['trx']); ?></b></div><?php } ?>
							<div class="summary-box"><span>Different Items</span><b><?php echo number_format(count($data['items'])); ?></b></div>
							<div class="summary-box"><span>Qty Sold</span><b><?php echo tdr_qty($tot['qty']); ?></b></div>
							<div class="summary-box"><span>Gross</span><b><?php echo tdr_money($tot['gross']); ?></b></div>
							<div class="summary-box"><span>Discounts</span><b><?php echo tdr_money($tot['disc']); ?></b></div>
							<div class="summary-box"><span>Net Amount</span><b><?php echo tdr_money($tot['amount']); ?></b></div>
						</div>

						<div style="overflow-x:auto;">
						<table id="table-ish">
						<?php if ($view == 'detail') { ?>
							<thead><tr>
								<th>Date</th><th>POS No</th><th>Trans No</th><th>Cashier</th><th>SKU</th><th>Barcode</th>
								<th>Description</th><th>Category</th><th class="r">Qty</th><th class="r">Unit Price</th>
								<th class="r">Gross</th><th class="r">Discount</th><th class="r">Amount</th>
							</tr></thead>
							<tbody>
							<?php foreach ($data['lines'] as $l) { ?>
								<tr>
									<td><?php echo dmy($l['date']); ?></td>
									<td class="c"<?php echo $XT; ?>><?php echo h($l['lane']); ?></td>
									<td class="c"<?php echo $XT; ?>><?php echo h($l['trans']); ?></td>
									<td><?php echo h($l['cashier']); ?></td>
									<td<?php echo $XT; ?>><?php echo h($l['sku']); ?></td>
									<td<?php echo $XT; ?>><?php echo h($l['barcode']); ?></td>
									<td><?php echo h($l['desc']); ?></td>
									<td><?php echo h($l['category']); ?></td>
									<td class="r"><?php echo tdr_qty($l['qty']); ?></td>
									<td class="r"<?php echo $XM; ?>><?php echo tdr_money($l['price']); ?></td>
									<td class="r"<?php echo $XM; ?>><?php echo tdr_money($l['gross']); ?></td>
									<td class="r"<?php echo $XM; ?>><?php echo $l['disc'] != 0 ? '(' . tdr_money($l['disc']) . ')' : ''; ?></td>
									<td class="r"<?php echo $XM; ?>><?php echo tdr_money($l['amount']); ?></td>
								</tr>
							<?php } ?>
							<?php $span = 8; ?>

						<?php } else if ($view == 'item') { ?>
							<thead><tr>
								<th>#</th><th>SKU</th><th>Barcode</th><th>Description</th><th>Category</th>
								<th class="r">Transactions</th><th class="r">Qty Sold</th>
								<th class="r">Gross</th><th class="r">Discount</th><th class="r">Amount</th>
							</tr></thead>
							<tbody>
							<?php $i = 0; foreach ($data['items'] as $it) { $i++; ?>
								<tr>
									<td><?php echo $i; ?></td>
									<td<?php echo $XT; ?>><?php echo h($it['sku']); ?></td>
									<td<?php echo $XT; ?>><?php echo h($it['barcode']); ?></td>
									<td><?php echo h($it['desc']); ?></td>
									<td><?php echo h($it['category']); ?></td>
									<td class="r"><?php echo cnt($it['trx']); ?></td>
									<td class="r"><?php echo tdr_qty($it['qty']); ?></td>
									<td class="r"<?php echo $XM; ?>><?php echo tdr_money($it['gross']); ?></td>
									<td class="r"<?php echo $XM; ?>><?php echo $it['disc'] != 0 ? '(' . tdr_money($it['disc']) . ')' : ''; ?></td>
									<td class="r"<?php echo $XM; ?>><?php echo tdr_money($it['amount']); ?></td>
								</tr>
							<?php } ?>
							<?php $span = 5; ?>

						<?php } else { ?>
							<thead><tr>
								<th>Date</th><th class="r">Different Items</th><th class="r">Transactions</th><th class="r">Qty Sold</th>
								<th class="r">Gross</th><th class="r">Discount</th><th class="r">Amount</th>
							</tr></thead>
							<tbody>
							<?php foreach ($data['days'] as $d) { ?>
								<tr>
									<td><?php echo dmy($d['date']); ?></td>
									<td class="r"><?php echo number_format($d['skus']); ?></td>
									<td class="r"><?php echo cnt($d['trx']); ?></td>
									<td class="r"><?php echo tdr_qty($d['qty']); ?></td>
									<td class="r"<?php echo $XM; ?>><?php echo tdr_money($d['gross']); ?></td>
									<td class="r"<?php echo $XM; ?>><?php echo $d['disc'] != 0 ? '(' . tdr_money($d['disc']) . ')' : ''; ?></td>
									<td class="r"<?php echo $XM; ?>><?php echo tdr_money($d['amount']); ?></td>
								</tr>
							<?php } ?>
							<?php $span = 3; ?>
						<?php } ?>

						<?php if ($tot['lines'] == 0) { ?>
								<tr><td colspan="13" class="c muted">No item sales found for the selected filters.</td></tr>
						<?php } else { ?>
								<tr class="grand">
									<td colspan="<?php echo $view == 'day' ? 1 : ($view == 'item' ? 5 : 8); ?>">TOTAL</td>
									<?php if ($view == 'item') { ?><td class="r"><?php echo cnt($tot['trx']); ?></td><?php } ?>
									<?php if ($view == 'day') { ?><td class="r"><?php echo number_format(count($data['items'])); ?></td><td class="r"><?php echo cnt($tot['trx']); ?></td><?php } ?>
									<td class="r"><?php echo tdr_qty($tot['qty']); ?></td>
									<?php if ($view == 'detail') { ?><td></td><?php } ?>
									<td class="r"<?php echo $XM; ?>><?php echo tdr_money($tot['gross']); ?></td>
									<td class="r"<?php echo $XM; ?>>(<?php echo tdr_money($tot['disc']); ?>)</td>
									<td class="r"<?php echo $XM; ?>><?php echo tdr_money($tot['amount']); ?></td>
								</tr>
						<?php } ?>
							</tbody>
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
		var label = document.getElementById('filterlabel').innerText;
		var tableData = document.getElementById(tableId).outerHTML;
		tableData = 'Item Sales History<br />' + label + '<br /><br />' + tableData;
		var a = document.createElement('a');
		a.href = 'data:application/vnd.ms-excel,' + encodeURIComponent(tableData);
		a.download = 'ItemSalesHistory.xls';
		a.click();
	}

	function executeData(str){
		$.ajax({
			url: "ItemSalesHistory2.php",
			type: "GET",
			data: 'action='+str,
			success: function(Data){ $("#Data").html(Data); }
		});
	}

	function genRep(){
		var ttime = new Date().toLocaleTimeString();
		executeData("genReport&ttime=" + encodeURIComponent(ttime));
	}
</script>
