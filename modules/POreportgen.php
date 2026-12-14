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
	$purchaseorderno = $_SESSION['purchaseorderno'];
	//$newbookingno = 'TempNo-327';
	
	if($purchaseorderno==''){
			$_SESSION['purchaseorderno']='';
			exit();
		}else{
		
		}
		
	@$result=mssql_query("select * from tblPurchaseOrder where uPOCode = '$purchaseorderno'");
	$row=mssql_fetch_array($result);
	$uSupplierName = $row['uSupplierName'];	
	$uQuantityOrdered = $row['uQuantityOrdered'];
	$uTotamAmount1 = number_format($row['TotalAmount'],2);
	$uDate = $row['uDate'];
	$uTime = $row['uTime'];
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
    $this->Cell(30,5,'PURCHASE ORDER',0,0,'C');
    $this->Ln(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(25,5,'PURCHASE NO:',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(42,5,$purchaseorderno,0,0,'L');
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
	$this->Cell(25,5,$uDate,0,0,'L');
	$this->Ln(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(30,5,'SUPPLIER NAME:',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(37,5,$uSupplierName,0,0,'L');
	$this->Cell(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(30,5,'',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(35,5,'',0,0,'L');
	$this->Cell(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(13,5,'TIME:',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(30,5,$uTime,0,0,'L');

	
	//$this->Ln(10);
	$this->SetFont('Arial','B',9);
	$header = array('SKU', 'DESCRIPTION', 'QTY', 'UNIT PRICE', 'DISCOUNT', 'FINAL PRICE', 'TOTAL');
	$w = array(25, 58, 10, 25, 25, 25, 25);
	
    //for($i=0;$i<count($header);$i++)
    //    $this->Cell($w[$i],7,$header[$i],1,0,'C');
	
	
	
	@$result=mssql_query("select tblPurchaseItem.uSeq, tblPurchaseItem.uPOCode, tblPurchaseItem.uProductCode, tblPurchaseItem.uSRP, tblPurchaseItem.uQuantityOrdered, tblPurchaseItem.uTotalAmount, tblProduct.uSku, tblProduct.uDescription, tblProduct.uUPC from tblPurchaseItem inner join tblProduct on tblPurchaseItem.uProductCode=tblProduct.uSku where tblPurchaseItem.uPOCode = '$purchaseorderno' order by tblPurchaseItem.uSeq asc ");
	
		
			$this->Ln(10);
			$this->SetFont('Arial','B',9);
			$header = array('SKU', 'BARCODE', 'DESCRIPTION', 'SRP PER UOM', 'QTY ORDER', 'TOTAL AMOUNT');
			$w = array(20, 30, 58, 25, 25, 30);
			
			for($i=0;$i<count($header);$i++)
       		 $this->Cell($w[$i],7,$header[$i],1,0,'C');
			 $this->Ln();
			 
	$cccttt = 6;
	while($row=mssql_fetch_array($result))
	{
		
		$uUPC = $row['uUPC'];
		$uSku = $row['uSku'];
		$uDescription = $row['uDescription'];
		$uQuantityOrdered = $row['uQuantityOrdered'];
		$uSRP = $row['uSRP'];
		$uTotalAmount = $row['uTotalAmount'];
		if ($cccttt==43){
			$this->Cell(array_sum($w),0,'','T');
			$cccttt=0;
			
		}
		
		if($cccttt==0){
			$this->Ln(10);
			$this->SetFont('Arial','B',9);
			$header = array('SKU', 'BARCODE', 'DESCRIPTION', 'SRP PER UOM', 'QTY ORDER', 'TOTAL AMOUNT');
			$w = array(20, 30, 58, 25, 25, 30);
			
			for($i=0;$i<count($header);$i++)
       		 $this->Cell($w[$i],7,$header[$i],1,0,'C');
			 $this->Ln();
			 
		}else{
			
		}
			$this->SetFont('Arial','',8);
			$this->Cell($w[0],6,$uSku,'',0,'C');
			$this->Cell($w[1],6,$uUPC,'',0,'C');
			$this->Cell($w[2],6,$uDescription,'',0,'C');
			$this->Cell($w[3],6,number_format($uSRP,2),'',0,'R');
			$this->Cell($w[4],6,$uQuantityOrdered,'',0,'C');
			$this->Cell($w[5],6,number_format($uTotalAmount,2),'',0,'R');
			
			$this->Ln();
		$cccttt = $cccttt + 1;
    }
	
	 // Closing line
    $this->Cell(array_sum($w),0,'','T');
	
	$this->Ln(5);
	$this->SetFont('Arial','B',10);
	$this->Cell(40,5,'TOTAL AMOUNT:',0,0,'L');
	$this->SetFont('Arial','',10);
	$this->Cell(25,5,$uTotamAmount1,0,1,'R');
	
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