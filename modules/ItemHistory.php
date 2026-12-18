<?php
	if(!isset($_SESSION)) { session_start(); }
	include("../dbconfig/config.php");

$q = $_GET["action"];
	$gmt = time() + (8 * 60 * 60);
			$date = date("m/d/Y");

if ($q <> ""){
	// Date filters (optional) apply to every search type
	$_SESSION['ih_fromdate'] = isset($_GET["txtfromdate"]) ? $_GET["txtfromdate"] : '';
	$_SESSION['ih_todate']   = isset($_GET["txttodate"])   ? $_GET["txttodate"]   : '';

	if($q=="createreportall"){
		// No SKU/barcode: all items within the date range
		$_SESSION['itemno'] = '';
		echo"<script>document.location.href='ItemHistory2.php'</script>";
		exit();
	}else if($q=="createreportsku"){
		$txtsku = $_GET["txtsku"];
		@$result=mssql_query("SELECT * FROM tblproduct where uSKU = '$txtsku'");
		$row=mssql_num_rows($result);
		
			if ($row==0){
				echo "<script>errorMessage()</script>";
				exit();
			}
		
		$txtsku = $_GET["txtsku"];
		$_SESSION['itemno'] = $txtsku;
		echo"<script>document.location.href='ItemHistory2.php'</script>";
		exit();
	}else if($q=="createreportupc"){
		$txtsku = $_GET["txtsku"];
		@$result=mssql_query("SELECT * FROM tblproduct where uupc = '$txtsku'");
		$row=mssql_num_rows($result);
		
			if ($row==0){
				echo "<script>errorMessage()</script>";
				exit();
			}
		$row=mssql_fetch_array($result);
		$uSKU = $row['uSku'];
		$_SESSION['itemno'] = $uSKU;
		echo"<script>document.location.href='ItemHistory2.php'</script>";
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
				<h1 class='page-header'>Item History</h1>
                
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
                            				<div class="form-group" id="divsku">
                                                	<label>Enter SKU/BARCODE <small>(leave blank for all items)</small></label>
                                                    <input placeholder="SKU/BARCODE" class="form-control" type="text" id="txtsku" name="txtsku" autofocus >
                                            </div>
                                            <div class="form-group" id="divdate">
                                                	<label>From Date <small>(optional)</small></label>
                                                    <input class="form-control" type="date" id="txtfromdate" name="txtfromdate" >
                                            </div>
                                            <div class="form-group" id="divdate2">
                                                	<label>To Date <small>(optional)</small></label>
                                                    <input class="form-control" type="date" id="txttodate" name="txttodate" >
                                            </div>
                                                            
                                            <div class="form-group">
												<button onClick="loadSupplier()" type="button" name="btn_save" class="btn btn-primary" >View History</button>
          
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
							url: "ItemHistory.php",
							type: "GET",
							data: 'action='+str,
								beforeSend: function() {
					
								},
								success: function(Data){
								
									$("#Data").html(Data);
									
								
							}				
						});	
							
			}
			function showError(divId, msg){
				document.getElementById(divId).className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: " + msg
				$(panelError).fadeIn(300);
			}

			function loadSupplier(){

				var txtsku = $.trim($('#txtsku').val())
				var txtfromdate = $('#txtfromdate').val()
				var txttodate = $('#txttodate').val()
				var dates = "&txtfromdate=" + encodeURIComponent(txtfromdate) + "&txttodate=" + encodeURIComponent(txttodate)

				document.getElementById("divsku").className= "form-group"
				document.getElementById("divdate").className= "form-group"
				document.getElementById("divdate2").className= "form-group"

				if (txtfromdate != "" && txttodate != "" && new Date(txttodate) < new Date(txtfromdate)){
					showError("divdate2", "To Date must be on or after From Date")
					return;
				}

					if (txtsku == ""){
						if (txtfromdate == "" && txttodate == ""){
							showError("divsku", "Please enter a SKU/BARCODE or a date range")
							$("#txtsku").focus()
							return;
						}
						executeData("createreportall" + dates)
						return;
					}else{
						if(isNaN(document.getElementById('txtsku').value)){
							document.getElementById("divsku").className= "form-group has-error"
							document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: SKU/Barcode must be a number"
							$("#txtsku").focus()
							$("#panelSuccess").css({ 				
										'display': "none"
															
									});
							$(panelError).fadeIn(300);
							return;
						}else{
						
							if (txtsku.length < 13){
								executeData("createreportsku&txtsku="+txtsku+dates)
							}else{
								executeData("createreportupc&txtsku="+txtsku+dates)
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
			
		$('#calendar').datepicker({
		});

		// Same fix as the other report pages: stops the date text being cut off
		$('#txtfromdate').height('30');
		$('#txttodate').height('30');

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


