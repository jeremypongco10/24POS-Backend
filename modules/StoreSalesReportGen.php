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
    $this->Cell(30,5,'STORE SALES',0,0,'C');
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
	$header = array('DATE', 'TRANSACTION COUNT', 'TOTAL SALES', 'BASKET SIZE', 'GROSS PROFIT');
	$w = array(25, 30, 40, 55, 40);

								@$result=mssql_query("SELECT uDate,COUNT(sa.uDate) as trxcount, sum(convert(float, uTotalSales)) as totalsales, 
							sum(convert(float, uTotalSales)) / COUNT(sa.uDate) as totalbasketsize,
							(SELECT sum(convert(float, uTotalGross)) as uTotalGross  FROM tblItem_Sales where uDate = sa.uDate ) as uTotalGross
							 FROM tblsales sa where CAST(uDate AS date) between '$txtfromdate' and '$txttodate'
						   group by uDate order by uDate asc");
								$row=mssql_num_rows($result);
								
								$this->Ln(10);
								$this->SetFont('Arial','B',9);
								$header = array('DATE', 'TRANSACTION COUNT', 'TOTAL SALES', 'AVG CUSTOMER PURCHASED', 'GROSS PROFIT');
								$w = array(15, 45, 40, 55, 40);
								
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
											$header = array('DATE', 'TRANSACTION COUNT', 'TOTAL SALES', 'AVG CUSTOMER PURCHASED', 'GROSS PROFIT');
											$w = array(15, 45, 40, 55, 40);
											
											for($i=0;$i<count($header);$i++)
											 $this->Cell($w[$i],4,$header[$i],1,0,'C');
											 $this->Ln();
											 
										}else{
											
										}

										  $uDate = date_create($row['uDate']);
										  $uDateCreate = date_format($uDate,'d/m/Y');
										  $trxcount = $row['trxcount'];
										  $totalsales = number_format(($row['totalsales']),2);
										  $totalbasketsize = number_format(($row['totalbasketsize']),2);
										  $uTotalGross = number_format(($row['uTotalGross']),2);
										
										$this->SetFont('Arial','',8);
										$this->Cell($w[0],6,$uDateCreate,'',0,'C');
										$this->Cell($w[1],6,$trxcount,'',0,'C');
										$this->Cell($w[2],6,number_format($totalsales,2),'',0,'R');
										$this->Cell($w[3],6,$totalbasketsize,'',0,'C');
										$this->Cell($w[4],6,number_format($uTotalGross,2),'',0,'R');
										
										$this->Ln();
										$cccttt = $cccttt + 1;
										
										
										
									}
									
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