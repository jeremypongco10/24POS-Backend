<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	
	
	$txtcategory = $_SESSION['txtcategory'];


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
				<li class='active'><a href="ItemCategoryInquiry.php" >Main</a> / Product List By Category</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Product List By Category</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
					<div class='panel-heading'>Product Table</div>
                    
					<div class='panel-body'>
					<div class="form-group">
						<button onClick="exportToExcel('table-style')" type="button" name="btn_save" class="btn btn-primary" >Export to excel</button>
					</div>
                    	<table data-toggle="table" id="table-style" data-row-style="rowStyle">
						    <thead>
								<tr>	
										<th data-field='cat' data-sortable='true' >Category</th>
										<th data-field='sku' data-sortable='true' >SKU</th>
										<th data-field='barcode' data-sortable='true'>Barcode</th>
										<th data-field='description'  data-sortable='true'>Item Description</th>
										<th data-field='soh'  data-sortable='true'>Stock On Hand</th>
										<th data-field='price' data-align="right" >POS Price</th>
										<th data-field='bin' data-align="right" >Bin Location</th>
								</tr>
						    </thead>
                            
                            <?php
								//include("../dbconfig/config.php");
							@$result=mssql_query("SELECT uCategory,uSku,uDescription,uUPC,uPOSPrice,uCode,uBinLocation,uStockOnHand FROM tblproduct where uCategory = '$txtcategory'");
							$row=mssql_num_rows($result);
							if ($row==0){
								
							}else{
								while($row=mssql_fetch_array($result))
								{	
										$uCategory = $row['uCategory'];
										  $uSku = $row['uSku'];
										  $uUPC = $row['uUPC'];
										  $uDescription = $row['uDescription'];
										  $uPOSPrice = $row['uPOSPrice'];
										  $uCode = $row['uCode'];
										  $uStockOnHand = $row['uStockOnHand'];
										  $uBinLocation = $row['uBinLocation'];
										  $bg = ($bg=='#f5f5f5' ? '#eeeeee' : '#f5f5f5');
											
								?>
							
								<tr>
									<td><?php echo $uCategory; ?></td>
									<td><?php echo $uSku; ?></td>
									<td><?php echo $uUPC; ?></td>
									<td><?php echo $uDescription; ?></td>
									<td><?php echo $uStockOnHand; ?></td>
									<td><?php echo number_format($uPOSPrice,2); ?></td>
									<td><?php echo $uBinLocation; ?></td>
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
				let tableData = document.getElementById(tableId).outerHTML;
				tableData = tableData.replace(/<A[^>]*>|<\/A>/g, ""); //remove if u want links in your table
				tableData = tableData.replace(/<input[^>]*>|<\/input>/gi, ""); //remove input params
				//tableData = tableData + '<br /><br />Code witten By sudhir K gupta.<br />My Blog - https://comedymood.com'

				let a = document.createElement('a');
				a.href = `data:application/vnd.ms-excel, ${encodeURIComponent(tableData)}`
				a.download = 'ItemCategory.xls'
				a.click()
			}

			function executeData(str){
				$.ajax({
							url: "ItemCategoryInquiry.php",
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

