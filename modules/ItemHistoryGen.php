<?php
if(!isset($_SESSION)){ session_start(); }

require('../fpdf/fpdf.php');
include("../dbconfig/config.php");
include("ItemHistoryFilter.php");

class PDF extends FPDF
{
	// NOTE: don't name this $w - FPDF uses $w for the page width.
	var $colw = array(26, 20, 28, 48, 30, 19, 19); // = 190mm
	var $headers = array('DATE/TIME', 'SKU', 'UPC', 'DESCRIPTION', 'REMARKS', 'PRICE FROM', 'PRICE TO');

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
			$this->Cell($this->colw[$i], 6, $this->headers[$i], 1, 0, 'C', true);
		}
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
		while ($text !== '' && $this->GetStringWidth($text.'...') > $width - 2) {
			$text = substr($text, 0, -1);
		}
		return $text.'...';
	}

	function ImprovedTable()
	{
		$ttime = isset($_SESSION['ttime']) ? $_SESSION['ttime'] : '';
		$employeename = isset($_SESSION['employeename']) ? $_SESSION['employeename'] : '';
		$sku = isset($_SESSION['itemno']) ? trim($_SESSION['itemno']) : '';
		$w = $this->colw;

		// Item description for the header when a single SKU is selected
		$uDescription = 'All items';
		if ($sku !== '') {
			@$result = mssql_query("SELECT TOP 1 uDescription FROM tblItemHistory WHERE uSKU = '".str_replace("'", "''", $sku)."' ORDER BY uSeq DESC");
			$row = $result ? mssql_fetch_array($result) : false;
			$uDescription = $row ? $row['uDescription'] : '';
		}

		@$result = mssql_query("SELECT * FROM tblStoreCredentials");
		$row = $result ? mssql_fetch_array($result) : array();

		$this->SetFont('Arial','B',15);
		$this->Cell(0,6,isset($row['StoreName']) ? $row['StoreName'] : '',0,1,'C');
		$this->SetFont('Arial','',10);
		$this->Cell(0,5,isset($row['StoreAddress']) ? $row['StoreAddress'] : '',0,1,'C');
		$this->Cell(0,5,'(Tel/Cell No: '.(isset($row['StoreTelNo']) ? $row['StoreTelNo'] : '').')',0,1,'C');
		$this->Ln(4);
		$this->SetFont('Arial','B',18);
		$this->Cell(0,7,'ITEM HISTORY',0,1,'C');
		$this->Ln(2);

		$this->SetFont('Arial','B',8);  $this->Cell(23,4,'FILTER:',0,0,'L');
		$this->SetFont('Arial','',8);   $this->Cell(100,4,$this->Fit(ih_filter_text(),100),0,0,'L');
		$this->SetFont('Arial','B',8);  $this->Cell(22,4,'PRINT DATE:',0,0,'L');
		$this->SetFont('Arial','',8);   $this->Cell(0,4,date('d/m/Y'),0,1,'L');
		$this->SetFont('Arial','B',8);  $this->Cell(23,4,'DESCRIPTION:',0,0,'L');
		$this->SetFont('Arial','',8);   $this->Cell(100,4,$this->Fit($uDescription,100),0,0,'L');
		$this->SetFont('Arial','B',8);  $this->Cell(22,4,'PRINT TIME:',0,0,'L');
		$this->SetFont('Arial','',8);   $this->Cell(0,4,$ttime,0,1,'L');
		$this->Ln(4);

		$this->ColumnHeader();

		$where = ih_where();
		@$result = mssql_query("SELECT * FROM tblItemHistory WHERE $where ORDER BY uSeq DESC");
		$count = 0;
		if ($result) {
			$this->SetFont('Arial','',8);
			while ($row = mssql_fetch_array($result)) {
				$this->EnsureSpace(6);
				$this->SetFont('Arial','',8);
				$this->Cell($w[0],6,ih_fmt_date($row['uDate']).'  '.ih_fmt_time($row['uTime']),0,0,'C');
				$this->Cell($w[1],6,$this->Fit($row['uSKU'],$w[1]),0,0,'C');
				$this->Cell($w[2],6,$this->Fit($row['uUPC'],$w[2]),0,0,'C');
				$this->Cell($w[3],6,$this->Fit($row['uDescription'],$w[3]),0,0,'L');
				$this->Cell($w[4],6,$this->Fit($row['uRemarks'],$w[4]),0,0,'L');
				$this->Cell($w[5],6,number_format((float)$row['uPriceFrom'],2),0,0,'R');
				$this->Cell($w[6],6,number_format((float)$row['uPriceTo'],2),0,1,'R');
				$count++;
			}
		}
		if ($count == 0) {
			$this->SetFont('Arial','I',8);
			$this->Cell(array_sum($w),6,'No item history found for the selected filters.',0,1,'C');
		}

		$this->Cell(array_sum($w),0,'','T',1);

		$this->Ln(5);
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
$pdf->ImprovedTable();
$pdf->Output();
?>
