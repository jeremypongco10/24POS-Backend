<?php
	if(!isset($_SESSION)) { session_start(); }
	include("../dbconfig/config.php");

$q = $_GET["action"];
	
$gmt = time() + (8 * 60 * 60);
$date = date("Y-m-d");
			
if ($q <> ""){
	if($q=="createreportsku"){
		$bdate = $_GET["bdate"];
		$txtsku = $_GET["txtsku"];
		@$result=mssql_query("SELECT * FROM tblproduct where uSKU = '$txtsku'");
		$row=mssql_num_rows($result);
		
			if ($row==0){
				echo "<script>errorMessage()</script>";
				exit();
			}
		
		$uCode = $_GET["bdate"];
		$txtsku = $_GET["txtsku"];
		$_SESSION['bdate'] = $uCode;
		$_SESSION['txtsku'] = $txtsku;
		$_SESSION['typeof'] = "sku";
		echo"<script>document.location.href='ItemSales2.php'</script>";
		exit();
	}else if($q=="createreportupc"){
		$bdate = $_GET["bdate"];
		$txtsku = $_GET["txtsku"];
		@$result=mssql_query("SELECT * FROM tblproduct where uupc = '$txtsku'");
		$row=mssql_num_rows($result);
		
			if ($row==0){
				echo "<script>errorMessage()</script>";
				exit();
			}
		
		$uCode = $_GET["bdate"];
		$txtsku = $_GET["txtsku"];
		$_SESSION['bdate'] = $uCode;
		$_SESSION['txtsku'] = $txtsku;
		$_SESSION['typeof'] = "upc";
		echo"<script>document.location.href='ItemSales2.php'</script>";
		exit();
	}
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="../media/lumino/css/bootstrap-table.css" rel="stylesheet">
<link href="../media/lumino/css/bootstrap.min.css" rel="stylesheet">
<link href="../media/lumino/css/datepicker3.css" rel="stylesheet">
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
    
    
<body >


    
    <form action="" method="get">
                <div id="Data" style="width:100%;"></div>
            </form>
    
    <div class='col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main'>			
		<div class='row'>
			<ol class='breadcrumb'>
				<li><a href='#'><svg class='glyph stroked home'><use xlink:href='#stroked-home'></use></svg></a></li>
				<li class='active'> Main</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Item Sales</h1>
                
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
                	<div class='panel-body'>
                    		<div id="panelError" class="alert bg-danger" role="alert">
								<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error: Please select business date</a>
							</div>
                    	<div class="panel-body">
                       		<div class="col-md-6">
                            				<div class="form-group" id="divbdate">
                                                	<label>Select Business Date</label>
                                                    <input placeholder="Select Date" class="form-control" type="date" id="txtdate" name="txtdate" value="<?php echo $date; ?>"  required >                                   
                                                   
                                                
                                            </div>
                                            
                                            <div class="form-group" id="divsku">
                                                	<label>Enter Item SKU/Barcode</label>
                                                    <input type="text" class="form-control" id="txtsku" name="txtsku" >
                                                   
                                                
                                            </div>
                                            
                                            <div class="form-group">
									<button onClick="loadSupplier()" type="button" name="btn_save" class="btn btn-primary" >Create Report</button>
                                    
									
								</div>
                                
                                     </div>
                                </div>
						
                                
					</div>
                    
					</div>
				</div>
            </div>
		</div><!--/.row-->	
		
	</div><!--/.main-->
   
</body>
</html>


										
												

<script type="text/javascript" charset="utf-8">
			function executeData(str){
				$.ajax({
							url: "ItemSales.php",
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
				
				var bdate = $('#txtdate').val()
				var txtsku = $('#txtsku').val()
				if (bdate == ""){
					document.getElementById("divbdate").className= "form-group has-error"
					document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please select business date"
					$(panelError).fadeIn(300);
					$("#bdate").focus()
					return;
				}else{
					if (txtsku == ""){
						document.getElementById("divsku").className= "form-group has-error"
						document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please enter SKU/BARCODE"
						$(panelError).fadeIn(300);
						$("#txtsku").focus()
						return;
					}else{
						if (txtsku.length < 13){
							executeData("createreportsku&bdate="+bdate+"&txtsku="+txtsku)
						}else{
							executeData("createreportupc&bdate="+bdate+"&txtsku="+txtsku)
						}
					}
				}
			}
			
			function errorMessage(){

				document.getElementById("divsku").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item not found";
				$("#txtsku").focus();
				$(panelError).fadeIn(300);
		
			}
			
			$('#txtdate').height('30');
		// $('#calendar').datepicker({
		// });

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


