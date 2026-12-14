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
	 $bdate = $_SESSION['bdate'];
	 $bdatecreate = date_create($bdate);
	 $ttime = $_SESSION['ttime'];
	 $employeename = $_SESSION['employeename'];
	 $gmt = time() + (8 * 60 * 60);
	$date = date("Y-m-d");
	//$newbookingno = 'TempNo-327';
	
	if($bdate==''){
			$_SESSION['bdate']='';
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
    $this->Cell(30,5,'CONSOLIDATED SALES',0,0,'C');
    $this->Ln(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(25,5,'BUSINESS DATE:',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(42,5,date_format($bdatecreate,'d/m/Y'),0,0,'L');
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
	$header = array('POS NO', 'TRANSACTION COUNT', 'TOTAL SALE AMOUNT', 'TOTAL GROSS PROFIT');
	$w = array(40, 50, 50, 50);
	
    //for($i=0;$i<count($header);$i++)
    //    $this->Cell($w[$i],7,$header[$i],1,0,'C');
	
	
	
	
	
		
								$totalItems = 0;
								$totalStocksOnHand = 0;	
								$totalCriticalStocks = 0;
								$totalUnderStocks = 0;
								$uTotalSales = "0.00";
								$uTotalGross = "0.00";
								$totalTrx = 0;
								$uTotalDiscount = 0;
								$totalItemVoid = "0";
								$totalItemVoidAmount = "0";
								$totalAverageSales = "0.00";
								$totaltrxyeah = 0;
								$totalsalesyeah = 0;
								$totalgrossyeah = 0;
							
								@$result=mssql_query("SELECT distinct(uLaneNo) FROM tblsales where  uDate ='$bdate' order by uLaneNo asc");
								$row=mssql_num_rows($result);
								
								$this->Ln(10);
								$this->SetFont('Arial','B',9);
								$header = array('POS NO', 'TRANSACTION COUNT', 'TOTAL SALE AMOUNT', 'TOTAL GROSS PROFIT');
								$w = array(40, 50, 50, 50);
								
								for($i=0;$i<count($header);$i++)
								 $this->Cell($w[$i],7,$header[$i],1,0,'C');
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
											$header = array('POS NO', 'TRANSACTION COUNT', 'TOTAL SALE AMOUNT', 'TOTAL GROSS PROFIT');
											$w = array(40, 50, 50, 50);
											
											for($i=0;$i<count($header);$i++)
											 $this->Cell($w[$i],7,$header[$i],1,0,'C');
											 $this->Ln();
											 
										}else{
											
										}
										
										$uLaneNo = $row['uLaneNo'];
										@$result1=mssql_query("SELECT * FROM tblsales where  uDate ='$bdate' and uLaneNo = '$uLaneNo'");
										$row1=mssql_num_rows($result1);
										$totalTrx = $row1;
										
										@$result2=mssql_query("SELECT sum(convert(float, uTotalSales)) as uTotalSales FROM tblsales where  uDate ='$bdate' and uLaneNo = '$uLaneNo'");
										$row2=mssql_fetch_array($result2);
										$uTotalSales = $row2['uTotalSales'];
										
										@$result3=mssql_query("SELECT sum(convert(float, uTotalGross)) as uTotalGross  FROM tblItem_Sales where  uDate ='$bdate' and uLaneNo = '$uLaneNo'");
										$row3=mssql_num_rows($result3);
										if ($row3==0){
											$uTotalGross = "0.00";					
										}else{
											$row3=mssql_fetch_array($result3);
											if ($row3['uTotalGross']==""){
												$uTotalGross = "0.00";	
											}else{
												$uTotalGross = $row3['uTotalGross'];
											}
											
										}
										
										$totalsalesyeah = $totalsalesyeah + $uTotalSales;
										$totalgrossyeah = $totalgrossyeah + $uTotalGross;
										$totaltrxyeah = $totaltrxyeah + $totalTrx;
										
										$this->SetFont('Arial','',8);
										$this->Cell($w[0],6,$uLaneNo,'',0,'C');
										$this->Cell($w[1],6,$totalTrx,'',0,'C');
										$this->Cell($w[2],6,number_format($uTotalSales,2),'',0,'C');
										$this->Cell($w[3],6,number_format($uTotalGross,2),'',0,'C');
										$this->Ln();
										$cccttt = $cccttt + 1;
										
										
										
									}
									
								}
								
	
	
	 // Closing line
    $this->Cell(array_sum($w),0,'','T');
	
	$this->Ln(5);
	$this->SetFont('Arial','B',10);
	$this->Cell(40,5,'TOTAL TRX COUNT:',0,0,'L');
	$this->SetFont('Arial','',10);
	$this->Cell(25,5,$totaltrxyeah,0,1,'R');
	
	$this->Ln(5);
	$this->SetFont('Arial','B',10);
	$this->Cell(40,5,'TOTAL SALE AMOUNT:',0,0,'L');
	$this->SetFont('Arial','',10);
	$this->Cell(25,5,number_format($totalsalesyeah,2),0,1,'R');
	
	$this->Ln(5);
	$this->SetFont('Arial','B',10);
	$this->Cell(40,5,'TOTAL GROSS PROFIT:',0,0,'L');
	$this->SetFont('Arial','',10);
	$this->Cell(25,5,number_format($totalgrossyeah,2),0,1,'R');
	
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