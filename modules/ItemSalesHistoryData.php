<?php
/*
 * Shared data loader for the Item Sales History report.
 * Used by ItemSalesHistory2.php (screen) and ItemSalesHistoryGen.php (PDF).
 *
 * Sale lines come from tblItem_Sales, with category/supplier from tblProduct
 * and the cashier name from tbluser.
 */
include_once("TransactionDetailData.php"); // tdr_detect_trans_col(), tdr_money(), tdr_qty(), tdr_valid_date()

function ish_sql($s) { return str_replace("'", "''", (string)$s); }

function ish_filters() {
	$keys = array('ish_fromdate','ish_todate','ish_item','ish_category','ish_supplier','ish_laneno','ish_cashier','ish_view');
	$f = array();
	foreach ($keys as $k) $f[$k] = isset($_SESSION[$k]) ? trim($_SESSION[$k]) : '';
	if (!in_array($f['ish_view'], array('detail','item','day'))) $f['ish_view'] = 'detail';
	return $f;
}

function ish_view_name($v) {
	$names = array('detail' => 'Detail (every sale line)', 'item' => 'Summary by item', 'day' => 'Summary by day');
	return isset($names[$v]) ? $names[$v] : $v;
}

function ish_filter_text($f) {
	$p = array();
	$p[] = 'Date: ' . date('d/m/Y', strtotime($f['ish_fromdate'])) . ' - ' . date('d/m/Y', strtotime($f['ish_todate']));
	if ($f['ish_item']     !== '') $p[] = 'Item: ' . $f['ish_item'];
	if ($f['ish_category'] !== '') $p[] = 'Category: ' . $f['ish_category'];
	if ($f['ish_supplier'] !== '') $p[] = 'Supplier: ' . $f['ish_supplier'];
	if ($f['ish_laneno']   !== '') $p[] = 'POS No: ' . $f['ish_laneno'];
	if ($f['ish_cashier']  !== '') $p[] = 'Cashier: ' . $f['ish_cashier'];
	$p[] = 'View: ' . ish_view_name($f['ish_view']);
	return implode('    ', $p);
}

/**
 * Returns array(
 *   'lines'  => sale lines (detail),
 *   'items'  => totals per item (sorted by qty desc),
 *   'days'   => totals per day (sorted by date),
 *   'totals' => grand totals,
 *   'notes'  => list of warnings, 'error' => message or ''
 * )
 */
function ish_load($f) {
	$out = array('lines' => array(), 'items' => array(), 'days' => array(), 'notes' => array(), 'error' => '',
		'totals' => array('lines' => 0, 'qty' => 0, 'gross' => 0, 'disc' => 0, 'amount' => 0, 'trx' => 0));

	if (!tdr_valid_date($f['ish_fromdate']) || !tdr_valid_date($f['ish_todate'])) {
		$out['error'] = 'Invalid business date range.';
		return $out;
	}

	list($transCol, $cols) = tdr_detect_trans_col();

	// ---- WHERE on tblItem_Sales (alias i)
	$w = array("CAST(i.uDate AS date) BETWEEN '{$f['ish_fromdate']}' AND '{$f['ish_todate']}'");
	if ($f['ish_item'] !== '') {
		$it = ish_sql($f['ish_item']);
		if (ctype_digit($f['ish_item'])) {
			$w[] = "(i.uSKU = '$it' OR i.uBarcode = '$it')";
		} else {
			$w[] = "i.uProductDesc LIKE '%" . str_replace(array('[','%','_'), array('[[]','[%]','[_]'), $it) . "%'";
		}
	}
	if ($f['ish_laneno'] !== '') $w[] = "i.uLaneNo = '" . ish_sql($f['ish_laneno']) . "'";

	$joinWhere = $w;
	if ($f['ish_category'] !== '') $joinWhere[] = "p.uCategory = '" . ish_sql($f['ish_category']) . "'";
	if ($f['ish_supplier'] !== '') $joinWhere[] = "p.uSupplier = '" . ish_sql($f['ish_supplier']) . "'";
	if ($f['ish_cashier']  !== '') $joinWhere[] = "u.uName = '" . ish_sql($f['ish_cashier']) . "'";

	$order = "i.uDate, i.uLaneNo" . ($transCol !== '' ? ", i.[$transCol]" : "") . ", i.uSKU";

	$sql = "SELECT i.*, p.uCategory AS ish_category, p.uSupplier AS ish_supplier, u.uName AS ish_cashier
		FROM tblItem_Sales i
		LEFT JOIN tblProduct p ON CAST(p.uSku AS varchar(50)) = CAST(i.uSKU AS varchar(50))
		LEFT JOIN tbluser u ON CAST(u.uEmployeeID AS varchar(50)) = CAST(i.uEmployeeID AS varchar(50))
		WHERE " . implode(' AND ', $joinWhere) . " ORDER BY $order";

	@$result = mssql_query($sql);
	if (!$result) {
		// Fall back to sale lines only (no category/supplier/cashier details)
		if ($f['ish_category'] !== '' || $f['ish_supplier'] !== '' || $f['ish_cashier'] !== '') {
			$out['error'] = 'Unable to filter by category, supplier or cashier on this database. Clear those filters and try again.';
			return $out;
		}
		$out['notes'][] = 'Category, supplier and cashier names could not be looked up, so those columns are blank.';
		@$result = mssql_query("SELECT i.* FROM tblItem_Sales i WHERE " . implode(' AND ', $w) . " ORDER BY $order");
		if (!$result) {
			$out['error'] = 'Unable to read item sales.';
			return $out;
		}
	}

	$trxSeen = array();
	while ($row = mssql_fetch_array($result)) {
		$qty   = (float)$row['uQuantity'];
		$gross = (float)$row['uTotalGross'];
		$disc  = (float)$row['uItemDiscountTotal'];
		$amt   = (float)$row['uTotalAmount'];
		$day   = date('Y-m-d', strtotime(preg_replace('/:(\d{3})\s*([AP]M)$/i', ' $2', (string)$row['uDate'])));
		$trans = ($transCol !== '' && isset($row[$transCol])) ? trim($row[$transCol]) : '';
		$lane  = trim($row['uLaneNo']);

		$line = array(
			'date' => $day, 'lane' => $lane, 'trans' => $trans,
			'cashier'  => isset($row['ish_cashier'])  ? $row['ish_cashier']  : '',
			'sku'      => trim($row['uSKU']), 'barcode' => trim($row['uBarcode']), 'desc' => $row['uProductDesc'],
			'category' => isset($row['ish_category']) ? $row['ish_category'] : '',
			'supplier' => isset($row['ish_supplier']) ? $row['ish_supplier'] : '',
			'qty' => $qty, 'price' => $qty != 0 ? $gross / $qty : 0, 'gross' => $gross, 'disc' => $disc, 'amount' => $amt
		);
		$out['lines'][] = $line;

		// per item
		$k = $line['sku'];
		if (!isset($out['items'][$k])) {
			$out['items'][$k] = array('sku' => $line['sku'], 'barcode' => $line['barcode'], 'desc' => $line['desc'],
				'category' => $line['category'], 'qty' => 0, 'gross' => 0, 'disc' => 0, 'amount' => 0, 'trx' => array());
		}
		$out['items'][$k]['qty'] += $qty;  $out['items'][$k]['gross'] += $gross;
		$out['items'][$k]['disc'] += $disc; $out['items'][$k]['amount'] += $amt;
		$trxKey = $day . '|' . $lane . '|' . $trans;
		if ($trans !== '') $out['items'][$k]['trx'][$trxKey] = 1;

		// per day
		if (!isset($out['days'][$day])) {
			$out['days'][$day] = array('date' => $day, 'qty' => 0, 'gross' => 0, 'disc' => 0, 'amount' => 0, 'skus' => array(), 'trx' => array());
		}
		$out['days'][$day]['qty'] += $qty;  $out['days'][$day]['gross'] += $gross;
		$out['days'][$day]['disc'] += $disc; $out['days'][$day]['amount'] += $amt;
		$out['days'][$day]['skus'][$k] = 1;
		if ($trans !== '') $out['days'][$day]['trx'][$trxKey] = 1;

		// totals
		$out['totals']['lines']++;
		$out['totals']['qty'] += $qty; $out['totals']['gross'] += $gross;
		$out['totals']['disc'] += $disc; $out['totals']['amount'] += $amt;
		if ($trans !== '') $trxSeen[$trxKey] = 1;
	}
	$out['totals']['trx'] = $transCol !== '' ? count($trxSeen) : null;

	// finalise summaries
	foreach ($out['items'] as $k => $it) $out['items'][$k]['trx'] = $transCol !== '' ? count($it['trx']) : null;
	foreach ($out['days'] as $k => $d) {
		$out['days'][$k]['trx']  = $transCol !== '' ? count($d['trx']) : null;
		$out['days'][$k]['skus'] = count($d['skus']);
	}
	uasort($out['items'], 'ish_cmp_items');
	ksort($out['days']);
	$out['items'] = array_values($out['items']);
	$out['days']  = array_values($out['days']);

	if ($transCol === '') $out['notes'][] = 'Transaction numbers could not be found in tblItem_Sales, so the Trans No and transaction counts are blank.';

	return $out;
}

function ish_cmp_items($a, $b) {
	if ($a['qty'] == $b['qty']) return $b['amount'] > $a['amount'] ? 1 : ($b['amount'] < $a['amount'] ? -1 : 0);
	return $b['qty'] > $a['qty'] ? 1 : -1;
}
?>
