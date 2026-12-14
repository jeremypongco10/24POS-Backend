<?php
if(!isset($_SESSION)){ session_start(); }

require('../fpdf/fpdf.php');
include("../dbconfig/config.php");
include("TransactionDetailData.php");

class PDF extends FPDF
{
	var $colw = array(22, 28, 60, 12, 17, 17, 17, 17); // = 190mm
	var $headers = array('SKU', 'BARCODE', 'DESCRIPTION', 'QTY', 'PRICE', 'GROSS', 'DISC', 'AMOUNT');

	function Footer()
	{
		$this->SetY(-15);
		$this->SetFont('Arial','I',8);
		$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
	}

	function ColumnHeader()
	{
		$this->SetFont('Arial','B',8);
		$this->SetFillColor(220,220,220);
		for ($i = 0; $i < count($this->headers); $i++) {
			$align = $i >= 3 ? 'R' : 'L';
			$this->Cell($this->colw[$i], 5, $this->headers[$i], 1, 0, $align, true);
		}
		$this->Ln();
	}

	// Start a new page (with column header) if $h mm won't fit.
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
		while ($text !== '' && $this->GetStringWidth($text.'...') > $width - 2) {
			$text = substr($text, 0, -1);
		}
		return $text.'...';
	}

	function Report()
	{
		$fromdate = $_SESSION['tdr_fromdate'];
		$todate   = $_SESSION['tdr_todate'];
		$laneno   = $_SESSION['tdr_laneno'];
		$transno  = $_SESSION['tdr_transno'];
		$cashier  = $_SESSION['tdr_cashier'];
		$ttime    = isset($_SESSION['ttime']) ? $_SESSION['ttime'] : '';
		$employeename = isset($_SESSION['employeename']) ? $_SESSION['employeename'] : '';

		$data = tdr_load($fromdate, $todate, $laneno, $transno, $cashier);
		$tot  = $data['totals'];
		$w    = $this->colw;

		// ---- Store header
		@$result = mssql_query("SELECT * FROM tblStoreCredentials");
		$row = $result ? mssql_fetch_array($result) : array();
		$this->SetFont('Arial','B',15);
		$this->Cell(0,6,isset($row['StoreName']) ? $row['StoreName'] : '',0,1,'C');
		$this->SetFont('Arial','',10);
		$this->Cell(0,5,isset($row['StoreAddress']) ? $row['StoreAddress'] : '',0,1,'C');
		$this->Cell(0,5,'(Tel/Cell No: '.(isset($row['StoreTelNo']) ? $row['StoreTelNo'] : '').')',0,1,'C');
		$this->Ln(4);
		$this->SetFont('Arial','B',16);
		$this->Cell(0,7,'SALES TRANSACTION DETAIL REPORT',0,1,'C');
		$this->Ln(2);

		// ---- Report info
		$filters = 'All';
		$parts = array();
		if ($laneno  !== '') $parts[] = 'POS No '.$laneno;
		if ($transno !== '') $parts[] = 'Trans No '.$transno;
		if ($cashier !== '') $parts[] = 'Cashier '.$cashier;
		if (count($parts)) $filters = implode(', ', $parts);

		$this->SetFont('Arial','B',8);  $this->Cell(25,4,'BUSINESS DATE:',0,0,'L');
		$this->SetFont('Arial','',8);   $this->Cell(95,4,date('d/m/Y', strtotime($fromdate)).' - '.date('d/m/Y', strtotime($todate)),0,0,'L');
		$this->SetFont('Arial','B',8);  $this->Cell(22,4,'PRINT DATE:',0,0,'L');
		$this->SetFont('Arial','',8);   $this->Cell(0,4,date('d/m/Y'),0,1,'L');
		$this->SetFont('Arial','B',8);  $this->Cell(25,4,'FILTER:',0,0,'L');
		$this->SetFont('Arial','',8);   $this->Cell(95,4,$this->Fit($filters,95),0,0,'L');
		$this->SetFont('Arial','B',8);  $this->Cell(22,4,'PRINT TIME:',0,0,'L');
		$this->SetFont('Arial','',8);   $this->Cell(0,4,$ttime,0,1,'L');
		$this->Ln(4);

		if ($data['error'] != '') {
			$this->SetFont('Arial','B',9);
			$this->SetTextColor(200,0,0);
			$this->MultiCell(0,5,$data['error']);
			$this->SetTextColor(0,0,0);
			$this->Ln(2);
		}

		$this->ColumnHeader();

		if ($tot['trx'] == 0) {
			$this->SetFont('Arial','I',8);
			$this->Cell(array_sum($w),6,'No transactions found for the selected filters.',0,1,'C');
		}

		foreach ($data['transactions'] as $t) {
			// keep the transaction heading with at least its first line
			$this->EnsureSpace(16);

			$this->SetFont('Arial','B',8);
			$this->SetFillColor(235,240,245);
			$head = date('d/m/Y', strtotime($t['date'])).($t['time'] != '' ? ' '.$t['time'] : '')
				.'   POS No: '.$t['lane'].'   Trans No: '.$t['trans'].'   Cashier: '.$t['cashier'];
			$this->Cell(array_sum($w),5,$this->Fit($head, array_sum($w)),'T',1,'L',true);

			$this->SetFont('Arial','',8);
			if (count($t['items']) == 0) {
				$this->SetFont('Arial','I',8);
				$this->Cell(array_sum($w),5,'No line items found for this transaction.',0,1,'L');
				$this->SetFont('Arial','',8);
			}
			foreach ($t['items'] as $it) {
				$this->EnsureSpace(5);
				$this->Cell($w[0],5,$this->Fit($it['sku'],$w[0]),0,0,'L');
				$this->Cell($w[1],5,$this->Fit($it['barcode'],$w[1]),0,0,'L');
				$this->Cell($w[2],5,$this->Fit($it['desc'],$w[2]),0,0,'L');
				$this->Cell($w[3],5,tdr_qty($it['qty']),0,0,'R');
				$this->Cell($w[4],5,tdr_money($it['price']),0,0,'R');
				$this->Cell($w[5],5,tdr_money($it['gross']),0,0,'R');
				$this->Cell($w[6],5,$it['itemdisc'] != 0 ? '('.tdr_money($it['itemdisc']).')' : '',0,0,'R');
				$this->Cell($w[7],5,tdr_money($it['amount']),0,1,'R');
			}

			$this->EnsureSpace(5);
			$this->SetFont('Arial','',8);
			$foot = 'Sub Total: '.tdr_money($t['subtotal'])
				.'    GST: '.tdr_money($t['tax'])
				.'    Discount: ('.tdr_money($t['discount']).')';
			$this->Cell(array_sum($w) - 34,5,$foot,0,0,'R');
			$this->SetFont('Arial','B',8);
			$this->Cell(34,5,'Total: '.tdr_money($t['total']),0,1,'R');
			$this->Ln(1);
		}

		// ---- Grand totals
		if ($tot['trx'] > 0) {
			$this->EnsureSpace(30);
			$this->Ln(2);
			$this->Cell(array_sum($w),0,'','T',1);
			$this->Ln(1);
			$this->SetFont('Arial','B',9);
			$this->Cell(0,5,'SUMMARY',0,1,'L');
			$this->SetFont('Arial','',9);
			$lines = array(
				'No. of Transactions' => number_format($tot['trx']),
				'Total Items Sold'    => tdr_qty($tot['qty']),
				'Gross Sales (items)' => tdr_money($tot['gross']),
				'Item Discounts'      => '('.tdr_money($tot['itemdisc']).')',
				'Sub Total'           => tdr_money($tot['subtotal']),
				'GST Amount'          => tdr_money($tot['tax']),
				'Transaction Discount'=> '('.tdr_money($tot['discount']).')',
			);
			foreach ($lines as $label => $val) {
				$this->Cell(50,5,$label,0,0,'L');
				$this->Cell(35,5,$val,0,1,'R');
			}
			$this->SetFont('Arial','B',10);
			$this->Cell(50,6,'TOTAL SALES',0,0,'L');
			$this->Cell(35,6,tdr_money($tot['total']),'T',1,'R');
		}

		$this->Ln(6);
		$this->SetFont('Arial','B',10);
		$this->Cell(30,5,'PREPARED BY:',0,0,'L');
		$this->SetFont('Arial','',10);
		$this->Cell(60,5,$employeename,0,1,'L');

		$this->Ln(5);
		$this->SetFont('Arial','',8);
		$this->Cell(0,5,'******End of Report Nothing Follows******',0,1,'C');
	}
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->SetAutoPageBreak(true, 20);
$pdf->AddPage();
$pdf->Report();
$pdf->Output();
?>
