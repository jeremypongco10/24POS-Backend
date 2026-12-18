<?php
	if(!isset($_SESSION)) { session_start(); }
	include("../dbconfig/config.php");

$q = $_GET["action"];
	$gmt = time() + (8 * 60 * 60);
			$date = date("Y-m-d");

if ($q <> ""){
	if($q=="createreport"){
		$datefrom = $_GET["datefrom"];
		$dateto = $_GET["dateto"];
		$txttop = $_GET["txttop"];
		
		$_SESSION['datefrom'] = $datefrom;
		$_SESSION['dateto'] = $dateto;
		$_SESSION['txttop'] = $txttop;
		echo"<script>document.location.href='TopSellingItems2.php'</script>";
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
				<h1 class='page-header'>Top Selling Items Report</h1>
                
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
                            				<div class="form-group" id="divdatefrom">
                                                	<label>Select Business Date From</label>
                                                    <input placeholder="Select Date" class="form-control" type="date" id="datefrom" name="datefrom" value="<?php echo $date; ?>"  required >                                    
                                            </div>
                                            
                                            <div class="form-group" id="divdateto">
                                                	<label>Select Business Date To</label>
                                                    <input placeholder="Select Date" class="form-control" type="date" id="dateto" name="dateto" value="<?php echo $date; ?>"  required >                                    
                                            </div>
                                                      
                                            <div class="form-group" id="divtop">
                                                <label>Select Top:</label>
                                                <select class="form-control" name="txttop" id="txttop" required>
                                                    <option value=""></option>
                                                    <option value="All">All</option>
                                                    <option value="10">10</option>
                                                    <option value="25">25</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                </select>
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
							url: "TopSellingItems.php",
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
				
				var datefrom = $('#datefrom').val()
				var dateto = $('#dateto').val()
				var txttop = $('#txttop').val()
				if (datefrom == ""){
					document.getElementById("divdatefrom").className= "form-group has-error"
					document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please select business date from"
					$(panelError).fadeIn(300);
					$("#datefrom").focus()
					return;
				}else{
					if (dateto == ""){
						document.getElementById("divdateto").className= "form-group has-error"
						document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please select business date to"
						$(panelError).fadeIn(300);
						$("#dateto").focus()
						return;
					}else{
						if (dateto < datefrom){
							document.getElementById("divdatefrom").className= "form-group has-error"
							document.getElementById("divdateto").className= "form-group has-error"
							document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Invalid date"
							$(panelError).fadeIn(300);
							$("#dateto").focus()
							return;
						}else{
							if (txttop == ""){
								document.getElementById("divtop").className= "form-group has-error"
								document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Select Top Items"
								$(panelError).fadeIn(300);
								$("#txttop").focus()
								return;
							}else{
								executeData("createreport&datefrom="+datefrom+"&dateto="+dateto+"&txttop="+txttop)
							}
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
			
			$('#datefrom').height('30');
			$('#dateto').height('30');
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
		
		$('#calendar1').datepicker({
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


