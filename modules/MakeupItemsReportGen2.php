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
	 $bcode = $_SESSION['bcode'];
	 $ttime = $_SESSION['ttime'];
	 $uDat1e = $_SESSION['uDate'];
	 $employeename = $_SESSION['employeename'];
	 $gmt = time() + (8 * 60 * 60);
	$date = date("m/d/Y");
	//$newbookingno = 'TempNo-327';
	
	if($bcode==''){
			$_SESSION['bcode']='';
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
    $this->Cell(30,5,'BUNDLING ITEMS',0,0,'C');
    $this->Ln(5);
	$this->SetFont('Arial','B',8);
	$this->Cell(25,5,'BUNDLING CODE:',0,0,'L');
	$this->SetFont('Arial','',8);
	$this->Cell(42,5,$bcode,0,0,'L');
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
	$this->Cell(25,5,$uDat1e,0,0,'L');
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
	
	
	@$result=mssql_query("SELECT * FROM tblbundle where uBundlingCode = '$bcode'");
							$row=mssql_num_rows($result);
							if ($row==0){
								
							}else{
								$row=mssql_fetch_array($result);
								
										  $uUPC = $row['uUPC'];
										  $uSKU = $row['uSKU'];
										  $uDescription = $row['uDescription'];
										  $uQty = $row['uQty'];
										  $uPrice = $row['uPrice'];
										  $uTime = $row['uTime'];
										  $uDate = $row['uDate'];
							}
							
	$this->Ln(5);
	$this->SetFont('Arial','B',10);
	$this->Cell(40,5,'NEW SKU:',0,0,'L');
	$this->SetFont('Arial','',10);
	$this->Cell(25,5,$uSKU,0,1,'L');
	
	$this->Ln(1);
	$this->SetFont('Arial','B',10);
	$this->Cell(40,5,'NEW UPC:',0,0,'L');
	$this->SetFont('Arial','',10);
	$this->Cell(25,5,$uUPC,0,1,'L');
	
	$this->Ln(1);
	$this->SetFont('Arial','B',10);
	$this->Cell(40,5,'NEW DESCRIPTION:',0,0,'L');
	$this->SetFont('Arial','',10);
	$this->Cell(25,5,$uDescription,0,1,'L');
	
	$this->Ln(1);
	$this->SetFont('Arial','B',10);
	$this->Cell(40,5,'BUNDLED QUANTITY:',0,0,'L');
	$this->SetFont('Arial','',10);
	$this->Cell(25,5,$uQty,0,1,'L');
	
	$this->Ln(1);
	$this->SetFont('Arial','B',10);
	$this->Cell(40,5,'POS AMOUNT:',0,0,'L');
	$this->SetFont('Arial','',10);
	$this->Cell(25,5,number_format($uPrice,2),0,1,'L');
	
	
	
	//$this->Ln(10);
	$this->SetFont('Arial','B',9);
	$header = array('SKU', 'UPC', 'ITEM DESCRIPTION', 'QUANTITY');
	$w = array(40, 50, 50, 50);
	
    //for($i=0;$i<count($header);$i++)
    //    $this->Cell($w[$i],7,$header[$i],1,0,'C');
	

							
								@$result=mssql_query("SELECT * FROM tblBundleItems where uBundlingCode = '$bcode' order by uSeq asc");
								$row=mssql_num_rows($result);
								
								$this->Ln(5);
								$this->SetFont('Arial','B',9);
								$header = array('SKU', 'UPC', 'ITEM DESCRIPTION', 'QUANTITY');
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
											$header = array('SKU', 'UPC', 'ITEM DESCRIPTION', 'QUANTITY');
											$w = array(40, 50, 50, 50);
											
											for($i=0;$i<count($header);$i++)
											 $this->Cell($w[$i],7,$header[$i],1,0,'C');
											 $this->Ln();
											 
										}else{
											
										}
										
										$uSKU = $row['uSKU'];
										$uUPC = $row['uUPC'];
										$uDescription = $row['uDescription'];
										$uQty = $row['uQty'];
										
										$this->SetFont('Arial','',8);
										$this->Cell($w[0],6,$uSKU,'',0,'C');
										$this->Cell($w[1],6,$uUPC,'',0,'C');
										$this->Cell($w[2],6,$uDescription,'',0,'C');
										$this->Cell($w[3],6,$uQty,'',0,'C');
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

	
	
	$this->Ln(10);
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