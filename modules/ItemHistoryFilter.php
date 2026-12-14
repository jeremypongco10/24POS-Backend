<?php
/*
 * Shared filter helpers for the Item History report
 * (ItemHistory2.php screen and ItemHistoryGen.php PDF).
 * Session keys: itemno (SKU, optional), ih_fromdate / ih_todate (Y-m-d, optional).
 */

function ih_valid_date($d) {
	return preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$d) === 1;
}

// Builds the WHERE clause for tblItemHistory from the session filters.
function ih_where() {
	$sku  = isset($_SESSION['itemno'])      ? trim($_SESSION['itemno'])      : '';
	$from = isset($_SESSION['ih_fromdate']) ? trim($_SESSION['ih_fromdate']) : '';
	$to   = isset($_SESSION['ih_todate'])   ? trim($_SESSION['ih_todate'])   : '';

	$w = array();
	if ($sku !== '') $w[] = "uSKU = '" . str_replace("'", "''", $sku) . "'";
	if (ih_valid_date($from)) $w[] = "CAST(uDate AS date) >= '$from'";
	if (ih_valid_date($to))   $w[] = "CAST(uDate AS date) <= '$to'";

	return count($w) ? implode(' AND ', $w) : '1=1';
}

// Human-readable description of the active filters.
function ih_filter_text() {
	$sku  = isset($_SESSION['itemno'])      ? trim($_SESSION['itemno'])      : '';
	$from = isset($_SESSION['ih_fromdate']) ? trim($_SESSION['ih_fromdate']) : '';
	$to   = isset($_SESSION['ih_todate'])   ? trim($_SESSION['ih_todate'])   : '';

	$parts = array();
	$parts[] = 'SKU: ' . ($sku !== '' ? $sku : 'All items');
	if (ih_valid_date($from) && ih_valid_date($to)) {
		$parts[] = 'Date: ' . date('d/m/Y', strtotime($from)) . ' - ' . date('d/m/Y', strtotime($to));
	} else if (ih_valid_date($from)) {
		$parts[] = 'Date: from ' . date('d/m/Y', strtotime($from));
	} else if (ih_valid_date($to)) {
		$parts[] = 'Date: up to ' . date('d/m/Y', strtotime($to));
	} else {
		$parts[] = 'Date: All dates';
	}
	return implode('    ', $parts);
}

// Formats a date from the database as d/m/Y, whether it comes back as a
// DateTime object or as text such as 'Jun 11 2025 12:00:00:000AM' or '2025-06-11'.
function ih_fmt_date($d) {
	if ($d instanceof DateTime) return $d->format('d/m/Y');
	$s = trim((string)$d);
	if ($s === '') return '';
	$s = preg_replace('/:(\d{3})\s*([AP]M)$/i', ' $2', $s); // drop SQL Server milliseconds
	$t = strtotime($s);
	return $t ? date('d/m/Y', $t) : $s;
}

function ih_fmt_time($t) {
	if ($t instanceof DateTime) return $t->format('H:i');
	return substr(trim((string)$t), 0, 5);
}
?>
