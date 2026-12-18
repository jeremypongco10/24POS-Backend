<?php
	if(!isset($_SESSION)) { session_start(); }
	include("../dbconfig/config.php");
	include("TransactionDetailData.php");

	$q = isset($_GET["action"]) ? $_GET["action"] : "";

	$fromdate = $_SESSION['tdr_fromdate'];
	$todate   = $_SESSION['tdr_todate'];
	$laneno   = $_SESSION['tdr_laneno'];
	$transno  = $_SESSION['tdr_transno'];
	$cashier  = $_SESSION['tdr_cashier'];

	if ($q == "genReport"){
		$_SESSION['ttime'] = $_GET["ttime"];
		echo"<script>window.open('../modules/TransactionDetailReportGen.php')</script>";
		exit();
	}

	$data = tdr_load($fromdate, $todate, $laneno, $transno, $cashier);
	$tot  = $data['totals'];

	function h($s) { return htmlspecialchars((string)$s); }

	// Cell formats used by Export to Excel (ignored by the browser).
	// XT = text (keeps barcode leading zeros / stops 9.3E+12), XM = money with 2 decimals
	$XT = ' style="mso-number-format:\'\\@\'"';
	$XM = ' style="mso-number-format:\'#,##0.00;(#,##0.00)\'"';

	$filterText = "<b>Date From:</b> " . h(date('d/m/Y', strtotime($fromdate))) . " <b>Date To:</b> " . h(date('d/m/Y', strtotime($todate)));
	if ($laneno  !== '') $filterText .= " &nbsp; <b>POS No:</b> " . h($laneno);
	if ($transno !== '') $filterText .= " &nbsp; <b>Trans No:</b> " . h($transno);
	if ($cashier !== '') $filterText .= " &nbsp; <b>Cashier:</b> " . h($cashier);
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
	#table-detail { width:100%; border-collapse:collapse; font-size:12px; }
	#table-detail th, #table-detail td { padding:4px 6px; }
	#table-detail thead th { background:#2563eb; color:#fff; border:1px solid #2a93e3; }
	#table-detail .trx-head td { background:#e9eef3; font-weight:bold; border-top:2px solid #9aa9b8; }
	#table-detail .item td { border-bottom:1px solid #f0f0f0; }
	#table-detail .trx-foot td { background:#fafafa; border-bottom:1px solid #ccc; }
	#table-detail .grand td { background:#fff3cd; font-weight:bold; border-top:2px solid #333; }
	#table-detail .r { text-align:right; }
	#table-detail .c { text-align:center; }
	#table-detail .muted { color:#888; font-style:italic; }
	.summary-box { display:inline-block; margin:0 20px 10px 0; }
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
				<li class='active'><a href="TransactionDetailReport.php">Main</a> / Sales Transaction Detail</li>
			</ol>
		</div><!--/.row-->

		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Sales Transaction Detail Report</h1>
			</div>
		</div><!--/.row-->

		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
					<div class='panel-heading'>Transactions with Line Items</div>
					<div class='panel-body'>
						<div class="form-group">
							<button type="button" class="btn btn-primary" onclick="genRep()">Print Report</button>
							<button type="button" class="btn btn-primary" onclick="exportToExcel('table-detail')">Export to Excel</button>
						</div>

						<div><h4 id="datelabel"><?php echo $filterText; ?></h4></div>

						<?php if ($data['error'] != '') { ?>
							<div class="alert bg-danger" role="alert"><?php echo h($data['error']); ?></div>
						<?php } ?>

						<div>
							<div class="summary-box"><span>Transactions</span><b><?php echo number_format($tot['trx']); ?></b></div>
							<div class="summary-box"><span>Items Sold</span><b><?php echo tdr_qty($tot['qty']); ?></b></div>
							<div class="summary-box"><span>Discounts</span><b><?php echo tdr_money($tot['discount']); ?></b></div>
							<div class="summary-box"><span>GST</span><b><?php echo tdr_money($tot['tax']); ?></b></div>
							<div class="summary-box"><span>Total Sales</span><b><?php echo tdr_money($tot['total']); ?></b></div>
						</div>

						<table id="table-detail">
							<thead>
								<tr>
									<th>SKU</th>
									<th>Barcode</th>
									<th>Description</th>
									<th class="r">Qty</th>
									<th class="r">Unit Price</th>
									<th class="r">Gross</th>
									<th class="r">Item Disc.</th>
									<th class="r">Amount</th>
								</tr>
							</thead>
							<tbody>
							<?php if ($tot['trx'] == 0) { ?>
								<tr><td colspan="8" class="c muted">No transactions found for the selected filters.</td></tr>
							<?php } ?>

							<?php foreach ($data['transactions'] as $t) { ?>
								<tr class="trx-head">
									<td colspan="8">
										<?php echo h(date('d/m/Y', strtotime($t['date']))); ?>
										<?php echo $t['time'] != '' ? ' ' . h($t['time']) : ''; ?>
										&nbsp;|&nbsp; POS No: <?php echo h($t['lane']); ?>
										&nbsp;|&nbsp; Trans No: <?php echo h($t['trans']); ?>
										&nbsp;|&nbsp; Cashier: <?php echo h($t['cashier']); ?>
									</td>
								</tr>

								<?php if (count($t['items']) == 0) { ?>
									<tr class="item"><td colspan="8" class="muted">No line items found for this transaction.</td></tr>
								<?php } ?>

								<?php foreach ($t['items'] as $it) { ?>
									<tr class="item">
										<td<?php echo $XT; ?>><?php echo h($it['sku']); ?></td>
										<td<?php echo $XT; ?>><?php echo h($it['barcode']); ?></td>
										<td><?php echo h($it['desc']); ?></td>
										<td class="r"><?php echo tdr_qty($it['qty']); ?></td>
										<td class="r"<?php echo $XM; ?>><?php echo tdr_money($it['price']); ?></td>
										<td class="r"<?php echo $XM; ?>><?php echo tdr_money($it['gross']); ?></td>
										<td class="r"<?php echo $XM; ?>><?php echo $it['itemdisc'] != 0 ? '(' . tdr_money($it['itemdisc']) . ')' : ''; ?></td>
										<td class="r"<?php echo $XM; ?>><?php echo tdr_money($it['amount']); ?></td>
									</tr>
								<?php } ?>

								<tr class="trx-foot">
									<td colspan="4"></td>
									<td class="r" colspan="4">
										Sub Total: <?php echo tdr_money($t['subtotal']); ?>
										&nbsp;&nbsp; GST: <?php echo tdr_money($t['tax']); ?>
										&nbsp;&nbsp; Discount: (<?php echo tdr_money($t['discount']); ?>)
										&nbsp;&nbsp; <b>Total: <?php echo tdr_money($t['total']); ?></b>
									</td>
								</tr>
							<?php } ?>

							<?php if ($tot['trx'] > 0) { ?>
								<tr class="grand">
									<td colspan="3">GRAND TOTAL (<?php echo number_format($tot['trx']); ?> transactions)</td>
									<td class="r"><?php echo tdr_qty($tot['qty']); ?></td>
									<td></td>
									<td class="r"<?php echo $XM; ?>><?php echo tdr_money($tot['gross']); ?></td>
									<td class="r"<?php echo $XM; ?>>(<?php echo tdr_money($tot['itemdisc']); ?>)</td>
									<td class="r"<?php echo $XM; ?>><?php echo tdr_money($tot['amount']); ?></td>
								</tr>
								<tr class="grand">
									<td colspan="8" class="r">
										Sub Total: <?php echo tdr_money($tot['subtotal']); ?>
										&nbsp;&nbsp; GST: <?php echo tdr_money($tot['tax']); ?>
										&nbsp;&nbsp; Discount: (<?php echo tdr_money($tot['discount']); ?>)
										&nbsp;&nbsp; Total Sales: <?php echo tdr_money($tot['total']); ?>
									</td>
								</tr>
							<?php } ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div><!--/.row-->
	</div><!--/.main-->
</body>
</html>

<script type="text/javascript" charset="utf-8">
	function exportToExcel(tableId){
		var datelabel = document.getElementById('datelabel').innerText;
		var tableData = document.getElementById(tableId).outerHTML;
		tableData = 'Sales Transaction Detail Report<br />' + datelabel + '<br /><br />' + tableData;
		var a = document.createElement('a');
		a.href = 'data:application/vnd.ms-excel,' + encodeURIComponent(tableData);
		a.download = 'SalesTransactionDetail.xls';
		a.click();
	}

	function executeData(str){
		$.ajax({
			url: "TransactionDetailReport2.php",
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
