<?php
	session_start();
	include("../dbconfig/config.php");
	include("ItemHistoryFilter.php");
	$q = isset($_GET["action"]) ? $_GET["action"] : "";
	
	
	$txtsku = $_SESSION['itemno'];
	

if ($q <> ""){
	if($q=="genReport"){
		$ttime = $_GET["ttime"];
		$_SESSION['txtsku'] = $_SESSION['itemno'];;
		$_SESSION['ttime'] = $ttime;
		
				echo"<script>window.open('../modules/ItemHistoryGen.php')</script>";
		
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
	
<body>


    <script src="../media/lumino/js/lumino.glyphs.js"></script>
	<script src="../media/lumino/js/jquery-1.11.1.min.js"></script>
	<script src="../media/lumino/js/bootstrap.min.js"></script>
	<script src="../media/lumino/js/chart.min.js"></script>
	<script src="../media/lumino/js/chart-data.js"></script>
	<script src="../media/lumino/js/easypiechart.js"></script>
	<script src="../media/lumino/js/easypiechart-data.js"></script>
	<script src="../media/lumino/js/bootstrap-datepicker.js"></script>
	<script src="../media/lumino/js/bootstrap-table.js"></script>
    <script src="../media/js/numeral.js"></script>
    
    <form action="" method="get">
                <div id="Data" style="width:100%;"></div>
            </form>
    
    <div class='col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main'>			
		<div class='row'>
			<ol class='breadcrumb'>
				<li><a href='#'><svg class='glyph stroked home'><use xlink:href='#stroked-home'></use></svg></a></li>
				<li class='active'><a href="ItemHistory.php" >Main</a> / Item History</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Item History</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
            
				<div class='panel panel-default'>
                        
					<div class='panel-heading'>Item History Table</div>
                    	
					<div class='panel-body'>
                    	<div class="form-group">
                            <button type="button" name="btn_save" class="btn btn-primary" onclick="genRep()">Print Report</button>
							<button onClick="exportToExcel('table-style')" type="button" name="btn_save" class="btn btn-primary" >Export to excel</button>
						</div>
						<div><h4 id="filterlabel"><?php echo htmlspecialchars(ih_filter_text()); ?></h4></div>
                    	<table data-toggle="table" id="table-style" data-row-style="rowStyle">
						    <thead>
						    <tr>
						        <th data-field="SKU" >Date/Time</th>
						        <th data-field="Total" data-align="center" >SKU</th>
								<th data-field="Basket" data-align="center" >UPC</th>
								<th data-field="Gross" data-align="right" >Item Description</th>
                                <th data-field="Profit" data-align="right" >Remarks</th>
                                <th data-field="Profit1" data-align="right" >Price From</th>
                                <th data-field="Profit2" data-align="right" >Price To</th>
						    </tr>
                            
						    </thead>
                            
                            <?php
							
								
							
								$where = ih_where();
								@$result=mssql_query("SELECT * FROM tblItemHistory where $where order by uSeq desc");
								$row = $result ? mssql_num_rows($result) : 0;

								if ($row==0){
									// bootstrap-table shows its own "No matching records found" row
								}else{
									while($row=mssql_fetch_array($result)){
										$uSKU = $row['uSKU'];
										$uUPC = $row['uUPC'];
										$uDescription = $row['uDescription'];
										$uRemarks = $row['uRemarks'];
										$uPriceFrom = $row['uPriceFrom'];
										$uPriceTo = $row['uPriceTo'];
										$uDate = $row['uDate'];
										$uTime = $row['uTime'];
										?>
										<tr>
                                        	<td><?php echo ih_fmt_date($uDate)."   ".ih_fmt_time($uTime); ?></td>
											<td><?php echo htmlspecialchars($uSKU); ?></td>
											<td><?php echo htmlspecialchars($uUPC); ?></td>
                                            <td><?php echo htmlspecialchars($uDescription); ?></td>
                                            <td><?php echo htmlspecialchars($uRemarks); ?></td>
											<td><?php echo number_format((float)$uPriceFrom,2); ?></td>
											<td><?php echo number_format((float)$uPriceTo,2); ?></td>
									   </tr>
										<?php
									}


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
				
				let filterlabel = document.getElementById('filterlabel').innerText;

				// Excel cell formats: SKU & UPC as text (keeps leading zeros, no 1.1E+12),
				// prices with 2 decimals. Applied to a copy so the screen is unchanged.
				let copy = document.getElementById(tableId).cloneNode(true);
				for (let r = 0; r < copy.rows.length; r++) {
					let cells = copy.rows[r].cells;
					if (cells.length != 7 || cells[0].tagName != 'TD') continue;
					cells[1].setAttribute('style', "mso-number-format:'\\@'");
					cells[2].setAttribute('style', "mso-number-format:'\\@'");
					cells[5].setAttribute('style', "mso-number-format:'#,##0.00'");
					cells[6].setAttribute('style', "mso-number-format:'#,##0.00'");
				}
				let tableData = copy.outerHTML;
				tableData = 'Item History<br />' + filterlabel + '<br /><br />' + tableData
				tableData = tableData.replace(/<A[^>]*>|<\/A>/g, ""); //remove if u want links in your table
				tableData = tableData.replace(/<input[^>]*>|<\/input>/gi, ""); //remove input params
				

				let a = document.createElement('a');
				a.href = `data:application/vnd.ms-excel, ${encodeURIComponent(tableData)}`
				a.download = 'ItemHistory.xls'
				a.click()
			}
			function executeData(str){
				$.ajax({
							url: "ItemHistory2.php",
							type: "GET",
							data: 'action='+str,
								beforeSend: function() {
					
								},
								success: function(Data){
								
									$("#Data").html(Data);
									
								
							}				
						});	
							
			}		
			function deletePOS(sss)
			{
				
				var isDeleteUser = confirm("Do you want to delete this record?");
				if (isDeleteUser)
				{
					executeData("delete&ctrlNo="+sss)
					
				}
			}
	
	
			function genRep(){
				var d = new Date();
				var ttime = d.toLocaleTimeString();
			executeData("genReport&ttime="+ttime);
		}
	
</script>

