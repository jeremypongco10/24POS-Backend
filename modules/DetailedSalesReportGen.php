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
	 $txtfromdate = $_SESSION['txtfromdate'];
	 $txttodate = $_SESSION['txttodate'];
	 $txtfromdatecreate = date_create($txtfromdate);
	 $txttodatecreate = date_create($txttodate);
	 $ttime = $_SESSION['ttime'];
	 $employeename = $_SESSION['employeename'];
	 $gmt = time() + (8 * 60 * 60);
	$date = date("d/m/Y");
	//$newbookingno = 'TempNo-327';
	
	if($txtfromdate==''){
			$_SESSION['txtfromdate']='';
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
    $this->Cell(30,5,'DETAILED STORE SALES',0,0,'C');
    $this->Ln(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(25,5,'BUSINESS DATE:',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(42,5,date_format($txtfromdatecreate,'d/m/Y').' - '.date_format($txttodatecreate,'d/m/Y'),0,0,'L');
	//$this->Cell(22);
	$this->Cell(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(30,5,'',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(35,5,'',0,0,'L');
	$this->Cell(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(20,5,'PRINT DATE:',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(25,5,$date,0,0,'L');
	$this->Ln(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(30,5,'',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(37,5,'',0,0,'L');
	$this->Cell(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(30,5,'',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(35,5,'',0,0,'L');
	$this->Cell(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(20,5,'PRINT TIME:',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(25,5,$ttime,0,0,'L');

	
	//$this->Ln(10);
	$this->SetFont('Arial','B',9);
	$header = array('DATE', 'POS NO', 'TRANS', 'CASHIER NAME', 'SUB TOTAL' , 'GST AMOUNT', 'DISCOUNT', 'TOTAL');
	$w = array(20, 15, 15, 40, 25, 25, 20, 20);

								@$result=mssql_query("SELECT * FROM tblsales sa where CAST(uDate AS date) between '$txtfromdate' and '$txttodate' order by uDate, uSeq asc");
								$row=mssql_num_rows($result);
								
								$this->Ln(10);
								$this->SetFont('Arial','B',9);
								$header = array('DATE', 'POS NO', 'TRANS', 'CASHIER NAME', 'SUB TOTAL' , 'GST AMOUNT', 'DISCOUNT', 'TOTAL');
								$w = array(20, 15, 15, 40, 25, 25, 20, 20);
								
								for($i=0;$i<count($header);$i++)
								 $this->Cell($w[$i],4,$header[$i],1,0,'C');
								 $this->Ln();
								
								if ($row==0){
														
								}else{
									$cccttt = 6;
									while($row=mssql_fetch_array($result)){
										if ($cccttt==43){
											$this->Cell(array_sum($w),0,'','T');
											$cccttt=0;
											
										}
										
										if($cccttt==0){
											$this->Ln(10);
											$this->SetFont('Arial','B',9);
											$header = array('DATE', 'POS NO', 'TRANS NO', 'CASHIER NAME', 'SUB TOTAL' , 'GST AMOUNT', 'DISCOUNT', 'TOTAL');
											$w = array(20, 15, 15, 40, 25, 25, 20, 20);
											
											for($i=0;$i<count($header);$i++)
											 $this->Cell($w[$i],4,$header[$i],1,0,'C');
											 $this->Ln();
											 
										}else{
											
										}

										$uDate = date_create($row['uDate']);
										$uDateCreate = date_format($uDate,'d/m/Y');
										$uLaneNo = $row['uLaneNo'];
										$uTransactionNo = $row['uTransactionNo'];
										$uCashierName = $row['uCashierName'];
										$uSubtotal = number_format(($row['uSubtotal']),2);
										$uTaxAmount = number_format(($row['uTaxAmount']),2);
										$uDiscount = "(" . number_format(($row['uDiscount']),2) . ")";
										$uTotalSales = number_format(($row['uTotalSales']),2);
										
										$this->SetFont('Arial','',8);
										$this->Cell($w[0],6,$uDateCreate,'',0,'C');
										$this->Cell($w[1],6,$uLaneNo,'',0,'C');
										$this->Cell($w[2],6,$uTransactionNo,'',0,'C');
										$this->Cell($w[3],6,$uCashierName,'',0,'C');
										$this->Cell($w[4],6,$uSubtotal,'',0,'R');
										$this->Cell($w[5],6,$uTaxAmount,'',0,'R');
										$this->Cell($w[6],6,$uDiscount,'',0,'R');
										$this->Cell($w[7],6,$uTotalSales,'',0,'R');
										
										$this->Ln();
										$cccttt = $cccttt + 1;
										
										
										
									}
									
									@$resultTot=mssql_query("SELECT  SUM(convert(float,uSubTotal)) as uSubTotal, SUM(convert(float,uTaxAmount)) as uTaxAmount, SUM(convert(float,uDiscount)) as uDiscount, SUM(convert(float,uTotalSales)) as uTotalSales FROM tblsales sa where CAST(uDate AS date) between '$txtfromdate' and '$txttodate'");
									$rowTot=mssql_fetch_array($resultTot);

										$uSubtotal1 = number_format(($rowTot['uSubTotal']),2);
										$uTaxAmount1 = number_format(($rowTot['uTaxAmount']),2);
										$uDiscount1 = "(" . number_format(($rowTot['uDiscount']),2) . ")";
										$uTotalSales1 = number_format(($rowTot['uTotalSales']),2);

										$this->SetFont('Arial','B',8);
										$this->Cell($w[0],6,'TOTAL','',0,'C');
										$this->Cell($w[1],6,'','',0,'C');
										$this->Cell($w[2],6,'','',0,'C');
										$this->Cell($w[3],6,'','',0,'C');
										$this->Cell($w[4],6,$uSubtotal1,'',0,'R');
										$this->Cell($w[5],6,$uTaxAmount1,'',0,'R');
										$this->Cell($w[6],6,$uDiscount1,'',0,'R');
										$this->Cell($w[7],6,$uTotalSales1,'',0,'R');
										
										$this->Ln();
										$cccttt = $cccttt + 1;
									
								}
								
	
	
	 // Closing line
    $this->Cell(array_sum($w),0,'','T');
	
	// $this->Ln(5);
	// $this->SetFont('Arial','B',10);
	// $this->Cell(40,5,'TOTAL SALE AMOUNT:',0,0,'L');
	// $this->SetFont('Arial','',10);
	// $this->Cell(25,5,$uTotamAmount1,0,1,'R');
	
	$this->Ln(5);
	$this->SetFont('Arial','B',10);
	$this->Cell(40,5,'PREPARED BY:',0,0,'L');
	$this->SetFont('Arial','',10);
	$this->Cell(20,5,$employeename,0,1,'R');
	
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