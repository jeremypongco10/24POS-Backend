<?php
/*
 * Shared data loader for the Sales Transaction Detail Report.
 * Used by TransactionDetailReport2.php (screen) and TransactionDetailReportGen.php (PDF).
 *
 * Each transaction header comes from tblsales; its line items come from tblItem_Sales,
 * matched on business date + POS (lane) no + transaction no.
 */

// Column in tblItem_Sales that holds the transaction number.
// Leave empty ('') to detect it automatically from the table's columns,
// or set it to the exact column name to force it.
$TDR_ITEM_TRANS_COL = '';

// Returns array(column name or '', list of all tblItem_Sales columns)
function tdr_detect_trans_col() {
	global $TDR_ITEM_TRANS_COL;

	$cols = array();
	@$r = mssql_query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'tblItem_Sales' ORDER BY ORDINAL_POSITION");
	if ($r) {
		while ($row = mssql_fetch_array($r)) $cols[] = $row['COLUMN_NAME'];
	}

	$lower = array();
	foreach ($cols as $c) $lower[strtolower($c)] = $c;

	if ($TDR_ITEM_TRANS_COL !== '' && isset($lower[strtolower($TDR_ITEM_TRANS_COL)])) {
		return array($lower[strtolower($TDR_ITEM_TRANS_COL)], $cols);
	}

	// Most likely names first
	$preferred = array('uTransactionNo', 'uTransNo', 'uTransactionNumber', 'uTransNumber',
		'uTrxNo', 'uTrnNo', 'uTranNo', 'uTransaction', 'uReceiptNo', 'uORNo', 'uInvoiceNo');
	foreach ($preferred as $p) {
		if (isset($lower[strtolower($p)])) return array($lower[strtolower($p)], $cols);
	}

	// Any column that looks like a transaction / receipt number
	foreach ($cols as $c) {
		if (preg_match('/trans|trx|trn|receipt|invoice/i', $c)) return array($c, $cols);
	}

	return array('', $cols);
}

function tdr_sql($s) {
	return str_replace("'", "''", (string)$s);
}

function tdr_valid_date($d) {
	return preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) === 1;
}

function tdr_key($date, $lane, $trans) {
	return date('Y-m-d', strtotime($date)) . '|' . tdr_norm($lane) . '|' . tdr_norm($trans);
}

// '0028', '28', '28.0' all become '28' so the two tables match
function tdr_norm($v) {
	$v = trim((string)$v);
	return is_numeric($v) ? (string)(0 + $v) : strtoupper($v);
}

/**
 * Returns array(
 *   'transactions' => list of header rows, each with an 'items' array,
 *   'totals'       => grand totals,
 *   'error'        => message or ''
 * )
 */
function tdr_load($fromdate, $todate, $laneno = '', $transno = '', $cashier = '') {
	$out = array('transactions' => array(), 'totals' => array(
		'trx' => 0, 'qty' => 0, 'gross' => 0, 'itemdisc' => 0, 'amount' => 0,
		'subtotal' => 0, 'tax' => 0, 'discount' => 0, 'total' => 0
	), 'error' => '');

	if (!tdr_valid_date($fromdate) || !tdr_valid_date($todate)) {
		$out['error'] = 'Invalid business date range.';
		return $out;
	}

	$where = "CAST(uDate AS date) BETWEEN '$fromdate' AND '$todate'";
	if ($laneno  !== '') $where .= " AND uLaneNo = '" . tdr_sql($laneno) . "'";
	if ($transno !== '') $where .= " AND uTransactionNo = '" . tdr_sql($transno) . "'";

	$headerWhere = $where;
	if ($cashier !== '') $headerWhere .= " AND uCashierName = '" . tdr_sql($cashier) . "'";

	// ---- Transaction headers
	$index = array();
	@$result = mssql_query("SELECT * FROM tblsales WHERE $headerWhere ORDER BY uDate, uLaneNo, uSeq ASC");
	if (!$result) {
		$out['error'] = 'Unable to read sales transactions.';
		return $out;
	}
	while ($row = mssql_fetch_array($result)) {
		$t = array(
			'date'     => $row['uDate'],
			'time'     => isset($row['uTime']) ? $row['uTime'] : '',
			'lane'     => $row['uLaneNo'],
			'trans'    => $row['uTransactionNo'],
			'cashier'  => $row['uCashierName'],
			'subtotal' => (float)$row['uSubtotal'],
			'tax'      => (float)$row['uTaxAmount'],
			'discount' => (float)$row['uDiscount'],
			'total'    => (float)$row['uTotalSales'],
			'items'    => array()
		);
		$index[tdr_key($t['date'], $t['lane'], $t['trans'])] = count($out['transactions']);
		$out['transactions'][] = $t;
	}

	if (count($out['transactions']) == 0) return $out;

	// ---- Line items: one query for the whole range, grouped in PHP
	list($transCol, $itemCols) = tdr_detect_trans_col();
	if ($transCol === '') {
		$out['error'] = "Unable to find the transaction number column in tblItem_Sales. Columns found: "
			. (count($itemCols) ? implode(', ', $itemCols) : '(none - could not read table columns)')
			. ". Set \$TDR_ITEM_TRANS_COL in TransactionDetailData.php to the right one.";
		$resultI = false;
	} else {
		$itemWhere = str_replace('uTransactionNo', "[$transCol]", $where);
		@$resultI = mssql_query("SELECT * FROM tblItem_Sales WHERE $itemWhere ORDER BY uDate, uLaneNo, [$transCol]");
		if (!$resultI) {
			$out['error'] = "Unable to read line items using column '$transCol'. Columns in tblItem_Sales: " . implode(', ', $itemCols);
		}
	}

	if ($resultI) {
		while ($row = mssql_fetch_array($resultI)) {
			$k = tdr_key($row['uDate'], $row['uLaneNo'], $row[$transCol]);
			if (!isset($index[$k])) continue; // filtered out (e.g. other cashier)

			$qty   = (float)$row['uQuantity'];
			$gross = (float)$row['uTotalGross'];
			$out['transactions'][$index[$k]]['items'][] = array(
				'sku'      => $row['uSKU'],
				'barcode'  => $row['uBarcode'],
				'desc'     => $row['uProductDesc'],
				'qty'      => $qty,
				'price'    => $qty != 0 ? $gross / $qty : 0,
				'gross'    => $gross,
				'itemdisc' => (float)$row['uItemDiscountTotal'],
				'amount'   => (float)$row['uTotalAmount']
			);
			$out['totals']['qty']      += $qty;
			$out['totals']['gross']    += $gross;
			$out['totals']['itemdisc'] += (float)$row['uItemDiscountTotal'];
			$out['totals']['amount']   += (float)$row['uTotalAmount'];
		}
	}

	foreach ($out['transactions'] as $t) {
		$out['totals']['trx']++;
		$out['totals']['subtotal'] += $t['subtotal'];
		$out['totals']['tax']      += $t['tax'];
		$out['totals']['discount'] += $t['discount'];
		$out['totals']['total']    += $t['total'];
	}

	return $out;
}

function tdr_money($n) { return number_format($n, 2); }
function tdr_qty($n)   { return (floor($n) == $n) ? number_format($n) : number_format($n, 2); }
?>
