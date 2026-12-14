<?php
if(!isset($_SESSION)){ session_start(); } 

require('../fpdf/fpdf.php');
include("../dbconfig/config.php");



class PDF extends FPDF
{
// Page header
function Header()
{
	
	
}

// Page footer
function Footer()
{
    // Position at 1.5 cm from bottom
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
    // Page number
    $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
}

function ImprovedTable()
{
	$receivecode = $_SESSION['receivecode'];
	//$newbookingno = 'TempNo-327';
	
	if($receivecode==''){
			$_SESSION['receivecode']='';
			exit();
		}else{
		
		}
		
	@$result=mssql_query("select * from tblReceiveOrder where uReceiveCode = '$receivecode'");
	$row=mssql_fetch_array($result);
	$uPOCode = $row['uPOCode'];	
	$uReceiveDate = $row['uReceiveDate'];
	$uReceiveTime = $row['uReceiveTime'];
	$uPreparedBy = $row['uPreparedBy'];
	
	@$result=mssql_query("SELECT * FROM tblStoreCredentials");
	$row=mssql_fetch_array($result);
	$uStoreName = $row['StoreName'];
	$uStoreAddress = $row['StoreAddress'];	
	$uStoreTelNo = $row['StoreTelNo'];			
	
	
	$this->Ln(0);
    $this->SetFont('Arial','B',15);
    $this->Cell(80);
    $this->Cell(30,5,$uStoreName,0,0,'C');
    $this->Ln(4);
	$this->SetFont('Arial','',10);
    $this->Cell(80);
    $this->Cell(30,5,$uStoreAddress,0,0,'C');
	$this->Ln(4);
	$this->SetFont('Arial','',10);
    $this->Cell(80);
    $this->Cell(30,5,'(Tel/Cell No: '.$uStoreTelNo.')',0,0,'C');
	$this->Ln(10);
	$this->SetFont('Arial','B',18);
    $this->Cell(80);
    $this->Cell(30,5,'RECEIVE ORDER',0,0,'C');
    $this->Ln(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(25,5,'RECEIVE NO:',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(42,5,$receivecode,0,0,'L');
	//$this->Cell(22);
	$this->Cell(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(30,5,'',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(35,5,'',0,0,'L');
	$this->Cell(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(13,5,'DATE:',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(25,5,$uReceiveDate,0,0,'L');
	$this->Ln(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(30,5,'PURCHASE NO:',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(37,5,$uPOCode,0,0,'L');
	$this->Cell(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(30,5,'',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(35,5,'',0,0,'L');
	$this->Cell(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(13,5,'TIME:',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(30,5,$uReceiveTime,0,0,'L');

	
	//$this->Ln(10);
	$this->SetFont('Arial','B',9);
	$header = array('SKU', 'DESCRIPTION', 'QTY/UOM', 'QTY ORD', 'RCV QTY/UOM', 'RCV QTY/PC', 'VARIANCE');
	$w = array(20, 55, 20, 20, 25, 25, 20);
	
    //for($i=0;$i<count($header);$i++)
    //    $this->Cell($w[$i],7,$header[$i],1,0,'C');
	
	
	
	@$result=mssql_query("SELECT tblReceiveItem.uSeq, tblReceiveItem.uReceiveCode, tblReceiveItem.uPOCode, tblReceiveItem.uProductCode, tblReceiveItem.uQuantityOrdered, tblReceiveItem.uQuantityReceived, tblReceiveItem.uVarianceQuantity, tblProduct.uCode, tblProduct.uUPC, tblProduct.uSku, tblProduct.uDescription, tblProduct.uQtyPerUOM, tblProduct.uStockOnHand FROM tblReceiveItem INNER JOIN tblProduct on tblReceiveItem.uProductCode = tblProduct.uSku where tblReceiveItem.uReceiveCode = '$receivecode' order by tblReceiveItem.uSeq asc");
	
		
			$this->Ln(10);
			$this->SetFont('Arial','B',9);
			$header = array('SKU', 'DESCRIPTION', 'QTY/UOM', 'QTY ORD', 'RCV QTY/UOM', 'RCV QTY/PC', 'VARIANCE');
			$w = array(20, 55, 20, 20, 25, 25, 20);
			
			for($i=0;$i<count($header);$i++)
       		 $this->Cell($w[$i],7,$header[$i],1,0,'C');
			 $this->Ln();
			 
	$cccttt = 6;
	while($row=mssql_fetch_array($result))
	{

				$uSku = $row['uSku'];
				$uDescription = $row['uDescription'];
				$uQtyPerUOM = $row['uQtyPerUOM'];
				$uQuantityOrder = $row['uQuantityOrdered'];
				$uQuantityReceived = $row['uQuantityReceived'];
				$uVarianceQuantity = $row['uVarianceQuantity'];
		
		if ($cccttt==43){
			$this->Cell(array_sum($w),0,'','T');
			$cccttt=0;
			
		}
		
		if($cccttt==0){
			$this->Ln(10);
			$this->SetFont('Arial','B',9);
			$header = array('SKU', 'DESCRIPTION', 'QTY/UOM', 'QTY ORD', 'RCV QTY/UOM', 'RCV QTY/PC', 'VARIANCE');
			$w = array(20, 55, 20, 20, 25, 25, 20);
			
			for($i=0;$i<count($header);$i++)
       		 $this->Cell($w[$i],7,$header[$i],1,0,'C');
			 $this->Ln();
			 
		}else{
			
		}
			$this->SetFont('Arial','',8);
			$this->Cell($w[0],6,$uSku,'',0,'C');
			$this->Cell($w[1],6,$uDescription,'',0,'C');
			$this->Cell($w[2],6,$uQtyPerUOM,'',0,'C');
			$this->Cell($w[3],6,$uQuantityOrder,'',0,'C');
			$this->Cell($w[4],6,$uQuantityOrder,'',0,'C');
			$this->Cell($w[5],6,$uQuantityReceived,'',0,'C');
			$this->Cell($w[6],6,$uVarianceQuantity,'',0,'C');
			
			$this->Ln();
		$cccttt = $cccttt + 1;
    }
	
	 // Closing line
    $this->Cell(array_sum($w),0,'','T');
	
	$this->Ln(5);
	$this->SetFont('Arial','B',10);
	$this->Cell(40,5,'PREPARED BY:',0,0,'L');
	$this->SetFont('Arial','',10);
	$this->Cell(25,5,$uPreparedBy,0,1,'R');
	
	$this->Ln(5);
	$this->SetFont('Arial','',8);
	$this->Cell(80);
    $this->Cell(30,5,'******End of Report Nothing Follows******',0,0,'C');
	
    
}
}

$pdf = new PDF();

$pdf->AddPage();
$pdf->AliasNbPages();
$pdf->ImprovedTable();
//$pdf->AddPage();

$pdf->Output();
?>