<?php
if(!isset($_SESSION)){ session_start(); }

require('../fpdf/fpdf.php');
include("../dbconfig/config.php");
include("ItemSalesHistoryData.php");

function ish_pdf_disc($n) { return $n != 0 ? '('.tdr_money($n).')' : ''; }
function ish_pdf_cnt($n)  { return $n === null ? '' : number_format($n); }

class PDF extends FPDF
{
	// NOTE: don't name these $w - FPDF uses $w for the page width.
	var $cols = array();   // array(array(title, width, align), ...)

	function Footer()
	{
		$this->SetY(-12);
		$this->SetFont('Arial','I',8);
		$this->Cell(0,8,'Page '.$this->PageNo().'/{nb}',0,0,'C');
	}

	function ColumnHeader()
	{
		$this->SetFont('Arial','B',8);
		$this->SetFillColor(220,220,220);
		foreach ($this->cols as $c) $this->Cell($c[1], 6, $c[0], 1, 0, $c[2] == 'R' ? 'R' : 'C', true);
		$this->Ln();
	}

	function EnsureSpace($h)
	{
		if ($this->GetY() + $h > $this->PageBreakTrigger) {
			$this->AddPage();
			$this->ColumnHeader();
		}
	}

	function Fit($text, $width)
	{
		$text = (string)$text;
		if ($this->GetStringWidth($text) <= $width - 2) return $text;
		while ($text !== '' && $this->GetStringWidth($text.'...') > $width - 2) $text = substr($text, 0, -1);
		return $text.'...';
	}

	function Row($values, $bold = false, $fill = false)
	{
		$this->EnsureSpace(5);
		$this->SetFont('Arial', $bold ? 'B' : '', 8);
		if ($fill) $this->SetFillColor(255,243,205);
		foreach ($this->cols as $i => $c) {
			$this->Cell($c[1], 5, $this->Fit(isset($values[$i]) ? $values[$i] : '', $c[1]), $bold ? 'T' : 0, 0, $c[2], $fill);
		}
		$this->Ln();
	}

	function Report()
	{
		$f    = ish_filters();
		$data = ish_load($f);
		$tot  = $data['totals'];
		$view = $f['ish_view'];
		$ttime = isset($_SESSION['ttime']) ? $_SESSION['ttime'] : '';
		$employeename = isset($_SESSION['employeename']) ? $_SESSION['employeename'] : '';
		// named functions (not closures) so this also runs on older PHP 5
		$m = 'tdr_money';
		$disc = 'ish_pdf_disc';
		$cnt  = 'ish_pdf_cnt';

		// ---- Store header
		@$result = mssql_query("SELECT * FROM tblStoreCredentials");
		$row = $result ? mssql_fetch_array($result) : array();
		$this->SetFont('Arial','B',15);
		$this->Cell(0,6,isset($row['StoreName']) ? $row['StoreName'] : '',0,1,'C');
		$this->SetFont('Arial','',10);
		$this->Cell(0,5,isset($row['StoreAddress']) ? $row['StoreAddress'] : '',0,1,'C');
		$this->Cell(0,5,'(Tel/Cell No: '.(isset($row['StoreTelNo']) ? $row['StoreTelNo'] : '').')',0,1,'C');
		$this->Ln(3);
		$this->SetFont('Arial','B',16);
		$this->Cell(0,7,'ITEM SALES HISTORY',0,1,'C');
		$this->Ln(2);

		$this->SetFont('Arial','B',8);  $this->Cell(16,4,'FILTER:',0,0,'L');
		$this->SetFont('Arial','',8);   $this->Cell(200,4,$this->Fit(ish_filter_text($f),200),0,0,'L');
		$this->SetFont('Arial','B',8);  $this->Cell(22,4,'PRINT DATE:',0,0,'L');
		$this->SetFont('Arial','',8);   $this->Cell(0,4,date('d/m/Y'),0,1,'L');
		$this->Cell(216);
		$this->SetFont('Arial','B',8);  $this->Cell(22,4,'PRINT TIME:',0,0,'L');
		$this->SetFont('Arial','',8);   $this->Cell(0,4,$ttime,0,1,'L');
		$this->Ln(2);

		foreach (array_merge($data['error'] != '' ? array($data['error']) : array(), $data['notes']) as $msg) {
			$this->SetFont('Arial','B',8); $this->SetTextColor(200,0,0);
			$this->MultiCell(0,4,$msg);
			$this->SetTextColor(0,0,0);
		}
		$this->Ln(2);

		// ---- Columns + rows per view (landscape: 277mm usable)
		$rows = array();
		if ($view == 'detail') {
			$this->cols = array(array('DATE',18,'C'), array('POS',10,'C'), array('TRANS',14,'C'), array('CASHIER',28,'L'),
				array('SKU',16,'L'), array('BARCODE',26,'L'), array('DESCRIPTION',55,'L'), array('CATEGORY',26,'L'),
				array('QTY',12,'R'), array('PRICE',17,'R'), array('GROSS',18,'R'), array('DISC',17,'R'), array('AMOUNT',20,'R'));
			foreach ($data['lines'] as $l) {
				$rows[] = array(date('d/m/Y', strtotime($l['date'])), $l['lane'], $l['trans'], $l['cashier'], $l['sku'], $l['barcode'],
					$l['desc'], $l['category'], tdr_qty($l['qty']), $m($l['price']), $m($l['gross']), $disc($l['disc']), $m($l['amount']));
			}
			$total = array('TOTAL','','','','','','','', tdr_qty($tot['qty']), '', $m($tot['gross']), '('.$m($tot['disc']).')', $m($tot['amount']));
		} else if ($view == 'item') {
			$this->cols = array(array('#',10,'C'), array('SKU',18,'L'), array('BARCODE',28,'L'), array('DESCRIPTION',80,'L'),
				array('CATEGORY',35,'L'), array('TRANSACTIONS',20,'R'), array('QTY SOLD',20,'R'),
				array('GROSS',22,'R'), array('DISC',22,'R'), array('AMOUNT',22,'R'));
			$i = 0;
			foreach ($data['items'] as $it) {
				$i++;
				$rows[] = array($i, $it['sku'], $it['barcode'], $it['desc'], $it['category'], $cnt($it['trx']),
					tdr_qty($it['qty']), $m($it['gross']), $disc($it['disc']), $m($it['amount']));
			}
			$total = array('','TOTAL','','','', $cnt($tot['trx']), tdr_qty($tot['qty']), $m($tot['gross']), '('.$m($tot['disc']).')', $m($tot['amount']));
		} else {
			$this->cols = array(array('DATE',40,'C'), array('DIFFERENT ITEMS',35,'R'), array('TRANSACTIONS',35,'R'),
				array('QTY SOLD',35,'R'), array('GROSS',44,'R'), array('DISCOUNT',44,'R'), array('AMOUNT',44,'R'));
			foreach ($data['days'] as $d) {
				$rows[] = array(date('d/m/Y', strtotime($d['date'])), number_format($d['skus']), $cnt($d['trx']),
					tdr_qty($d['qty']), $m($d['gross']), $disc($d['disc']), $m($d['amount']));
			}
			$total = array('TOTAL', number_format(count($data['items'])), $cnt($tot['trx']), tdr_qty($tot['qty']),
				$m($tot['gross']), '('.$m($tot['disc']).')', $m($tot['amount']));
		}

		$this->ColumnHeader();
		if (count($rows) == 0) {
			$this->SetFont('Arial','I',8);
			$this->Cell(0,6,'No item sales found for the selected filters.',0,1,'C');
		} else {
			foreach ($rows as $r) $this->Row($r);
			$this->Row($total, true, true);
		}

		$this->Ln(6);
		$this->EnsureSpace(20);
		$this->SetFont('Arial','B',10);
		$this->Cell(30,5,'PREPARED BY:',0,0,'L');
		$this->SetFont('Arial','',10);
		$this->Cell(60,5,$employeename,0,1,'L');
		$this->Ln(4);
		$this->SetFont('Arial','',8);
		$this->Cell(0,5,'******End of Report Nothing Follows******',0,1,'C');
	}
}

$pdf = new PDF('L', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->SetAutoPageBreak(true, 15);
$pdf->AddPage();
$pdf->Report();
$pdf->Output();
?>
