<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	
	
	$bdate = $_SESSION['bdate'];
	$txtdatecreate = date_create($bdate);
	$txtcashier = $_SESSION['txtcashier'];
	
	@$result=mssql_query("SELECT * FROM tbluser where  uName ='$txtcashier'");
	$row=mssql_fetch_array($result);
	$txtcashier1 = $row["uEmployeeID"];

if ($q <> ""){
	if($q=="delete"){
		
		$ctrlNo = $_GET["ctrlNo"];
		@$result=mssql_query("delete from tblCategory where uCategoryCode = '$ctrlNo'");
		echo"<script>document.location.href='CategoryMaintenance.php'</script>";
		$q = "";
		exit();
	}else if ($q=="edit"){
		$uCode = $_GET["uCode"];
		$_SESSION['itemno'] = $uCode;
		
		echo"<script>document.location.href='CategoryEdit.php'</script>";
		exit();
	}
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="../media/lumino/css/bootstrap.min.css" rel="stylesheet">
<link href="../media/lumino/css/datepicker3.css" rel="stylesheet">
<link href="../media/lumino/css/bootstrap-table.css" rel="stylesheet">
<link href="../media/lumino/css/styles.css" rel="stylesheet">
<link href="../media/lumino/css/modern.css" rel="stylesheet">
<script src="../media/js/compat.js"></script>

<!--Icons-->


<!--[if lt IE 9]>
<script src="js/html5shiv.js"></script>
<script src="js/respond.min.js"></script>
<![endif]-->

</head>

<script src="../media/lumino/js/lumino.glyphs.js"></script>
	<script src="../media/lumino/js/jquery-1.11.1.min.js"></script>
    <script src="../media/lumino/js/bootstrap-table.js"></script>
	<script src="../media/lumino/js/bootstrap.min.js"></script>
	<script src="../media/lumino/js/chart.min.js"></script>
	<script src="../media/lumino/js/chart-data.js"></script>
	<script src="../media/lumino/js/easypiechart.js"></script>
	<script src="../media/lumino/js/easypiechart-data.js"></script>
	<script src="../media/lumino/js/bootstrap-datepicker.js"></script>
	
<body>
    
    <form action="" method="get">
                <div id="Data" style="width:100%;"></div>
            </form>
    
    <div class='col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main'>			
		<div class='row'>
			<ol class='breadcrumb'>
				<li><a href='#'><svg class='glyph stroked home'><use xlink:href='#stroked-home'></use></svg></a></li>
				<li class='active'><a href="CashierSales.php" >Main</a> / Cashier Sales</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Cashier Sales</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
					<div class='panel-heading'>Cashier Sales Table</div>
                    
					<div class='panel-body'>
					<div class="form-group">
						<button onClick="exportToExcel('table-style')" type="button" name="btn_save" class="btn btn-primary" >Export to excel</button>
					</div>
                    	<table data-toggle="table" id="table-style" data-row-style="rowStyle">
						    <thead>
						    <tr>
						        <th data-field="SKU" >Date</th>
						        <th data-field="Barcode" data-align="center" >Cashier Name</th>
						        <th data-field="Total" data-align="right" >Total Sales</th>
								<th data-field="Basket" data-align="center" >Transaction Count</th>
								<th data-field="Gross" data-align="right" >Gross Profit</th>
						    </tr>
						    </thead>
                            
                            <?php
							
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
							
								@$result=mssql_query("SELECT sum(convert(float, uTotalSales)) as uTotalSales  FROM tblsales where  uDate ='$bdate' and uCashierName = '$txtcashier'");
								$row=mssql_num_rows($result);
								if ($row==0){
														
								}else{
									$row=mssql_fetch_array($result);
									if ($row['uTotalSales']==""){
										$uTotalSales = "0.00";
									}else{
										$uTotalSales = $row['uTotalSales'];
									}
								}
								
							@$result=mssql_query("SELECT sum(convert(float, uTotalGross)) as uTotalGross  FROM tblItem_Sales where  uDate ='$bdate' and uEmployeeID = '$txtcashier1'");
								$row=mssql_num_rows($result);
								if ($row==0){
									$uTotalGross = "0.00";					
								}else{
									$row=mssql_fetch_array($result);
									if ($row['uTotalGross']==""){
										$uTotalGross = "0.00";	
									}else{
										$uTotalGross = number_format($row['uTotalGross'],2);
									}
									
								}
								
							@$result=mssql_query("SELECT * FROM tblSales where  uDate ='$bdate' and uCashierName = '$txtcashier'");
								$row=mssql_num_rows($result);
								if ($row==0){
									$totalTrx = 0;					
								}else{
									$totalTrx = $row;
									$totalAverageSales = number_format(($uTotalSales / $totalTrx),2);
								}
								
								
								
								
								$totalTrx = number_format($totalTrx);
								$uTotalSales = number_format($uTotalSales,2);
							
								@$result=mssql_query("SELECT sum(convert(float, uTotalSales)) as uTotalSales  FROM tblsales where  uDate ='$bdate' and uCashierName = '$txtcashier'");
							
							
							$row=mssql_num_rows($result);
							
							if ($row==0){
									
								?>
								<tr>
									<td><?php echo date_format($txtdatecreate,'d/m/Y'); ?></td>
                                    <td>0</td>
                                    <td>0.00</td>
									<td>0.00</td>
									<td>0.00</td>
							   </tr>
                               
							<?php	
							
							}else{
							?>
								<tr>
									<td><?php echo date_format($txtdatecreate,'d/m/Y'); ?></td>
                                    <td><?php echo $txtcashier; ?></td>
                                    <td><?php echo $uTotalSales; ?></td>
									<td><?php echo $totalTrx; ?></td>
									<td><?php echo $uTotalGross; ?></td>
							   </tr>
							<?php
							}
							?>
						</table>

					</div>
					</div>
				</div>
            </div>
		</div><!--/.row-->	
		
	</div><!--/.main-->
    
</body>

</html>

<script type="text/javascript" charset="utf-8">
			function exportToExcel(tableId){
				let tableData = document.getElementById(tableId).outerHTML;
				tableData = tableData.replace(/<A[^>]*>|<\/A>/g, ""); //remove if u want links in your table
				tableData = tableData.replace(/<input[^>]*>|<\/input>/gi, ""); //remove input params
				//tableData = tableData + '<br /><br />Code witten By sudhir K gupta.<br />My Blog - https://comedymood.com'

				let a = document.createElement('a');
				a.href = `data:application/vnd.ms-excel, ${encodeURIComponent(tableData)}`
				a.download = 'CashierSales.xls'
				a.click()
			}

			function executeData(str){
				$.ajax({
							url: "CashierSales.php",
							type: "GET",
							data: 'action='+str,
								beforeSend: function() {
					
								},
								success: function(Data){
								
									$("#Data").html(Data);
									
								
							}				
						});	
							
			}
			function loadSupplier(){
				
				var bdate = $('#calendar').val()
				var txtcashier = $('#txtcashier').val()
				if (bdate == ""){
					document.getElementById("divbdate").className= "form-group has-error"
					document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please select business date"
					$(panelError).fadeIn(300);
					$("#bdate").focus()
					return;
				}else if (txtcashier == ""){
					document.getElementById("divcashier").className= "form-group has-error"
					document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please select cashier"
					$(panelError).fadeIn(300);
					$("#txtcashier").focus()
					return;
				}else{
							executeData("createreport&bdate="+bdate+"&txtcashier="+txtcashier)
					
				}
			}
			
			function errorMessage(){

				document.getElementById("divsku").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item not found";
				$("#txtsku").focus();
				$(panelError).fadeIn(300);
		
			}
			
		$('#calendar').datepicker({
		});

		!function ($) {
		    $(document).on("click","ul.nav li.parent > a > span.icon", function(){          
		        $(this).find('em:first').toggleClass("glyphicon-minus");      
		    }); 
		    $(".sidebar span.icon").find('em:first').addClass("glyphicon-plus");
		}(window.jQuery);

		$(window).on('resize', function () {
		  if ($(window).width() > 768) $('#sidebar-collapse').collapse('show')
		})
		$(window).on('resize', function () {
		  if ($(window).width() <= 767) $('#sidebar-collapse').collapse('hide')
		})
	
</script>

