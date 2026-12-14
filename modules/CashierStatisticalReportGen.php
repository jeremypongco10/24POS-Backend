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
	 $txtcashier = $_SESSION['txtcashier'];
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
    $this->Cell(30,5,'CASHIER STATISTICAL REPORT',0,0,'C');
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
	$this->SetFont('Arial','B',7);
	$header = array('Cashier Name', 'ITEM VOID COUNT', 'ITEM VOID AMOUNT', 'POS VOID COUNT', 'POS VOID AMOUNT', 'CANCEL TRX COUNT', 'CANCEL TRX AMOUNT');
	$w = array(25, 25, 28, 28, 28, 28, 28);
	
    //for($i=0;$i<count($header);$i++)
    //    $this->Cell($w[$i],7,$header[$i],1,0,'C');
	
	
	
	
	
		
								$totalItemVoidCount = 0;
								$totalItemVoidAmount = 0;	
								$totalCancelTrxCount = 0;
								$totalCancelTrxAmount = 0;
								$totalPosVoidCount = 0;
								$totalPosVoidAmount = 0;
								
								$this->Ln(10);
								$this->SetFont('Arial','B',7);
								$header = array('Cashier Name', 'ITEM VOID COUNT', 'ITEM VOID AMOUNT', 'POS VOID COUNT', 'POS VOID AMOUNT', 'CANCEL TRX COUNT', 'CANCEL TRX AMOUNT');
								$w = array(25, 25, 28, 28, 28, 28, 28);
								
								for($i=0;$i<count($header);$i++)
								 $this->Cell($w[$i],7,$header[$i],1,0,'C');
								 $this->Ln();
								
								@$result1=mssql_query("SELECT * FROM tbluser where uPosition = 'Cashier' and uName = '$txtcashier' order by uName asc");
                                if ($result1==0){
                                }else{
									
									$cccttt = 6;
									
										if ($cccttt==43){
											$this->Cell(array_sum($w),0,'','T');
											$cccttt=0;
											
										}
										
										if($cccttt==0){
											$this->Ln(10);
											$this->SetFont('Arial','B',7);
											$header = array('Cashier Name', 'ITEM VOID COUNT', 'ITEM VOID AMOUNT', 'POS VOID COUNT', 'POS VOID AMOUNT', 'CANCEL TRX COUNT', 'CANCEL TRX AMOUNT');
											$w = array(25, 25, 28, 28, 28, 28, 28);
											
											for($i=0;$i<count($header);$i++)
											 $this->Cell($w[$i],7,$header[$i],1,0,'C');
											 $this->Ln();
											 
										}else{
											
										}
										
										$row1=mssql_fetch_array($result1);
										$cashiername = $row1['uName'];
										$uempno = $row1['uEmployeeID'];
										
										$uLaneNo = $i;
										@$result=mssql_query("SELECT sum(convert(float, uQuantity)) as uQuantity, sum(convert(float, uAmount)) as uAmount FROM tblposvoid where  uDate ='$bdate'  and uEmployeeID = '$uempno'");
										$row=mssql_num_rows($result);
										if ($row==0){
											$totalItemVoidCount = 0;
											$totalItemVoidAmount = 0;
										}else{
											$row=mssql_fetch_array($result);
											if ($row['uQuantity']== ""){
												$totalItemVoidCount = 0;
												$totalItemVoidAmount = 0;
											}else{
												$totalItemVoidCount = $row['uQuantity'];
												$totalItemVoidAmount = $row['uAmount'];
											}
											
										}
										
										@$result=mssql_query("SELECT * FROM tblvoidtrx where  uDate ='$bdate' and uEmployeeNo = '$uempno'");
										$row=mssql_num_rows($result);
										if ($row==0){
											$totalCancelTrxCount = 0;
											$totalCancelTrxAmount = 0;
										}else{
											$totalCancelTrxCount = $row;
											@$result=mssql_query("SELECT  sum(convert(float, uTotalSales)) as uTotalSales FROM tblvoidtrx where  uDate ='$bdate' and uEmployeeNo = '$uempno'");
											$row=mssql_fetch_array($result);
											
											$totalCancelTrxAmount = $row['uTotalSales'];
										}
										
										@$result=mssql_query("SELECT distinct uTransNo FROM tblcanceltransaction where  uDate ='$bdate' and uEmployeeID = '$uempno'");
										$row=mssql_num_rows($result);
										if ($row==0){
											$totalPosVoidCount = 0;
											$totalPosVoidAmount = 0;
										}else{
											$totalPosVoidCount = $row;
											@$result=mssql_query("SELECT  sum(convert(float, uTotalAmount)) as uTotalSales FROM tblcanceltransaction where  uDate ='$bdate' and uEmployeeID = '$uempno'");
											$row=mssql_fetch_array($result);
											
											$totalPosVoidAmount = $row['uTotalSales'];
										}
										
										
										if ($totalItemVoidCount == 0 && $totalCancelTrxCount == 0 && $totalPosVoidCount == 0){
										}else{
											
											$this->SetFont('Arial','',8);
											$this->Cell($w[0],6,$cashiername,'',0,'C');
											$this->Cell($w[1],6,$totalItemVoidCount,'',0,'C');
											$this->Cell($w[2],6,number_format($totalItemVoidAmount,2),'',0,'C');
											$this->Cell($w[3],6,$totalPosVoidCount,'',0,'C');
											$this->Cell($w[4],6,number_format($totalPosVoidAmount,2),'',0,'C');
											$this->Cell($w[5],6,$totalCancelTrxCount,'',0,'C');
											$this->Cell($w[6],6,number_format($totalCancelTrxAmount,2),'',0,'C');
											
											$this->Ln();
											$cccttt = $cccttt + 1;
											
                                         }
								}
									
									
							
								
								
	
	
	 // Closing line
    $this->Cell(array_sum($w),0,'','T');
	
	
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