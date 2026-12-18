<?php if(!isset($_SESSION)) { session_start(); }

	include("../dbconfig/config.php");
	$uCode = $_SESSION['itemno'];
	
	$gmt = time() + (8 * 60 * 60);
	$date = date("m/d/Y");
	$q = $_GET["action"];
	
	$employeeid = $_SESSION['employeeid'];
	$employeename = $_SESSION['employeename'];
	$refresh = $_SESSION['refresh'];
if($employeeid==''){
	$_SESSION['employeeid']='';
	echo"<script>document.location.href='login.php'</script>";
}else{
}
	
	if ($q <> ""){
		if($q=="createreportsku"){
			$txtsku = $_GET["txtsku"];
			@$result=mssql_query("SELECT * FROM tblproduct where uSKU = '$txtsku'");
			$row=mssql_num_rows($result);
			
				if ($row==0){
					echo "<script>errorMessage()</script>";
					exit();
				}
				
			
			
			$row=mssql_fetch_array($result);
			$uSKU = $row['uSku'];
			$uDescription = $row['uDescription'];
			$uUPC = $row['uUPC'];
			$uPOSPrice = $row['uPOSPrice'];
			
				@$result1=mssql_query("SELECT * FROM tblPromoItem where uPromoCode = '' and uSku = '$uSKU'");
				$row2=mssql_num_rows($result1);
			
				if ($row2!=0){
					echo "<script>errorMessage123()</script>";
					exit();
				}
				
				@$result1=mssql_query("SELECT * FROM tblPromoItem where uSku = '$uSKU' and uActive = 'Yes' and uPromoCode <> ''");
				$row2=mssql_num_rows($result1);
			
				if ($row2!=0){
					echo "<script>errorMessage246()</script>";
					exit();
				}
			
			echo "<script> document.getElementById('txtsku').value = '".$uSKU."' </script>";
			echo "<script> document.getElementById('txtdescription').value = '".$uDescription."' </script>";
			echo "<script> document.getElementById('txtoldprice').value = '".number_format($uPOSPrice,2)."' </script>";
			echo "<script> $('#txtnewprice').focus(); </script>";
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
			$uDescription = $row['uDescription'];
			$uUPC = $row['uUPC'];
			$uPOSPrice = $row['uPOSPrice'];
			
				@$result1=mssql_query("SELECT * FROM tblPromoItem where uPromoCode = '' and uUPC = '$txtsku'");
				$row2=mssql_num_rows($result1);
			
				if ($row2!=0){
					echo "<script>errorMessage123()</script>";
					exit();
				}
				
				@$result1=mssql_query("SELECT * FROM tblPromoItem where uUPC = '$txtsku' and uActive = 'Yes' and uPromoCode <> ''");
				$row2=mssql_num_rows($result1);
			
				if ($row2!=0){
					echo "<script>errorMessage246()</script>";
					exit();
				}
				
			echo "<script> document.getElementById('txtsku').value = '".$uSKU."' </script>";
			echo "<script> document.getElementById('txtdescription').value = '".$uDescription."' </script>";
			echo "<script> document.getElementById('txtoldprice').value = '".number_format($uPOSPrice,2)."' </script>";
			echo "<script> $('#txtnewprice').focus(); </script>";
			exit();
		}else if($q=="addItemtoTable"){
		
			
			$txtsku = $_GET["txtsku"];
			$txtnewprice = $_GET["txtnewprice"];
			
			
			@$result=mssql_query("SELECT * FROM tblproduct where uSku = '$txtsku'");
			$row=mssql_fetch_array($result);
			$uSKU = $row['uSku'];
			$uDescription = $row['uDescription'];
			$uUPC = $row['uUPC'];
			$uPOSPrice = $row['uPOSPrice'];
			
			
			
				@$result1=mssql_query("SELECT * FROM tblPromoItem");
				$row2=mssql_num_rows($result1);
				$uSeq = $row2 + 1;
			
			@$result=mssql_query("insert into tblPromoItem values('','$uSKU','$uUPC','$uDescription','$uPOSPrice','$txtnewprice','$uSeq','Yes')");
			echo"<script>document.location.href='PromoItems.php'</script>";
			
			exit();	
		}else if($q=="CancelPromo"){
			@$result=mssql_query("delete tblPromoItem where uPromoCode = ''");
			echo"<script>document.location.href='PromoItemsMaintenance.php'</script>";
			exit();
		}else if($q=="deleteItem"){
			$uSKU = $_GET["uSKU"];
			@$result=mssql_query("delete tblPromoItem where uSku = '$uSKU' and uPromoCode = ''");
			echo"<script>document.location.href='PromoItems.php'</script>";
			exit();
		}else if($q=="AddItem"){
						
			$datefrom = $_GET["datefrom"];
			$dateto = $_GET["dateto"];
			$ttime =  $_GET["ttime"];
			$txtactive =  $_GET["txtactive"];
			$txtpromodescription = strtoupper($_GET["txtpromodescription"]);
			
			@$result=mssql_query("SELECT * FROM tblPromoItem where uPromoCode = '' order by uSeq asc");
			$row=mssql_num_rows($result);
				if ($row==0){
					echo "<script>errorMessage1111()</script>";
					exit();
				}else{
					while($row=mssql_fetch_array($result))
					{
						$uSKU = $row['uSKU'];
						$uNewPrice = $row['uNewPrice'];
						@$result222=mssql_query("update tblProduct set uPOSPrice = '$uNewPrice' where uSku = '$uSKU'");
					}
				}
				
			
			
				
			@$result=mssql_query("select * from tblparam");
			$row=mssql_fetch_array($result);
			$row = $row['uPromoCode'] + 1;
			
			@$result=mssql_query("update tblPromoItem set uPromoCode = 'PromoCode-$row', uActive = '$txtactive' where uPromoCode = ''");
			@$result=mssql_query("insert into tblPromo values('PromoCode-$row','$txtpromodescription','','','$datefrom','$dateto','$txtactive','$row')");
			@$result=mssql_query("update tblparam set uPromoCode = '$row'");
			$_SESSION['refresh'] = "PromoCode-$row";
			
			echo "<script>document.location.href='PromoItems.php'</script>";

			exit();
		}else if($q=="randomupc"){
			
			
			for ($xx = 0; $xx < 1; $x){
				$num = '';
				for ($i = 0; $i < 13; $i++){
					$num .= rand(0,9);
				}
				
				@$result=mssql_query("SELECT * FROM tblproduct where uupc = '$num'");
				$row=mssql_num_rows($result);
				if ($row == 0 ){
					$xx = 3;
				}else{				
				}
			}
			
			
			
			echo "<script> document.getElementById('txtupc1').value = '".$num."' </script>";
			exit();
		}
	}
	


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	
<title>POS System</title>
</head>
		<link href="../media/lumino/css/bootstrap.min.css" rel="stylesheet">
        <link href="../media/lumino/css/datepicker3.css" rel="stylesheet">
        <link href="../media/lumino/css/bootstrap-table.css" rel="stylesheet">
        <link href="../media/lumino/css/styles.css" rel="stylesheet">
<link href="../media/lumino/css/modern.css" rel="stylesheet">
<script src="../media/js/compat.js"></script>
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
        
<body onload="getpopupAdd()">
		

		<form action="" method="get">
            <div id="Data" style="width:100%;"></div>
            <span id='#yeah1-box' class='yeah1-window'></span>
        </form>
        
        
        
        <div class='col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main'>			
		<div class='row'>
			<ol class='breadcrumb'>
				<li><a href='#'><svg class='glyph stroked home'><use xlink:href='#stroked-home'></use></svg></a></li>
				<li class='active'><a href="PromoItemsMaintenance.php" >Main</a> / Promo Items</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Discount/Promo Items</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
            				
				<div class='panel panel-default'>
                			<div id="panelSuccess" class="alert bg-success" role="alert">
								<svg class="glyph stroked checkmark"><use xlink:href="#stroked-checkmark"></use></svg> Promo saved successfully with Promo Code <?php echo $refresh ?> </a>
							</div>
                
                       		<div id="panelError" class="alert bg-danger" role="alert">
								<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error: Please fill out all the required fields. <a onClick="closePanel('error')" href="#" class="pull-right"><span class="glyphicon glyphicon-remove"></span></a>
							</div>
  					
                    
                        <div class='panel-body'>
                                    		
                                        <table  border="0" width="100%">
                                            
                                            
                                            
                                            
                                            <tr height="10px" >
                                                <td colspan="6">
                                                
                                               
                                                
                                                    <table border="0" width="100%" height="100%" id="borderhyeah">
                                                    
                                                    	<tr height="10">
                                                            <td colspan="10"></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="2%"><font size="2"/>&nbsp;SKU/UPC:</td>
                                                            <td align="left" width="11%"><input autofocus="" id="txtsku" name="txtsku" class="form-control" type='text' size = "8"  onchange="validateInput()" autofocus /></td>
                                                            <td width="4%"><font size="2"/>&nbsp;Description:</td>
                                                            <td align="left" width="20%"><input disabled="disabled" id="txtdescription" name="txtdescription" class='form-control' type='text' size = "5" /></td>
                                                            <td width="8%"><font size="2"/>&nbsp;Existing POS Price:</td>
                                                            <td align="left" width="6%"><input align="middle" disabled="disabled" id="txtoldprice" name="txtoldprice" class='form-control' type='text'  value="0" size = "10" /></td>
                                                             <td width="7%"><font size="2"/>&nbsp;New POS Price</td>
                                                            <td align="left" width="6%"><input align="middle" onchange="validatePrice()" onkeyup="validateFields('quantity')" id="txtnewprice" name="txtnewprice" class='form-control' type='text' size = "5" /></td>
                                                         </tr>
                                                         <tr height="10" >
                                                            <td colspan="10"></td>
                                                        </tr>
                                                        
                                    
                                                    </table>
                                                    
                                                      <table data-toggle='table'    data-sort-name='name' data-sort-order='desc'>
                                                        <thead>
                                                            <tr>
                                                                    <th data-field='Purchase' data-sortable='true' >SKU</th>
                                                                    <th data-field='Daa' data-sortable='true' >UPC</th>
                                                                    <th data-field='Supplier' data-sortable='true' >Description</th>
                                                                    <th data-field='TotalA' data-sortable='true' data-align='center' >Old Price</th>
                                                                    <th data-field='TotalsdfA' data-sortable='true' data-align='center' >New Price</th>
                                                                    <th data-field='action' data-align='center' >Action</th>
                                                            </tr>
                                                        </thead>
                                                        
                                                        <?php
															//include("../dbconfig/config.php");
														@$result=mssql_query("SELECT * FROM tblPromoItem where uPromoCode = '' order by uSeq asc");
														$row=mssql_num_rows($result);
														if ($row==0){
														}else{
															while($row=mssql_fetch_array($result))
															{
																	  $uSku = $row['uSKU'];
																	  $uUPC = $row['uUPC'];
																	  $uDescription = $row['uDescription'];
																	  $uOldPrice = $row['uOldPrice'];
																	  $uNewPrice = $row['uNewPrice'];
								
																	  $bg = ($bg=='#f5f5f5' ? '#eeeeee' : '#f5f5f5');
																	  
																	  
																		
															?>
														
															<tr>
																<td><?php echo $uSku; ?></td>
																<td><?php echo $uUPC; ?></td>
																<td><?php echo $uDescription; ?></td>
																<td><?php echo $uOldPrice; ?></td>
                                                                <td><?php echo $uNewPrice; ?></td>
																<td>
																	<button id='budttonAdd' type='submit' class='btn btn-danger btn-sm' onclick="executeData('deleteItem&uSKU=<?php echo $uSku; ?>')">Delete Item</button>
																</td>
														   </tr>
															<?php
															
															}
														}
														?>						
													</table>
                                                    
							
																		
                                                </td>
                                                
                                            </tr>
                                            <tr height="10" >
                                            	<td>
                                                </td>
                                            </tr>
                                            
											
											<tr height="10" >
                                            	<td>
                                                </td>
                                            </tr>
                                                                                        
                                            <tr height="10">
                                                <td width="500px">
                                                	<div class="form-group" id="divpromodescription">
                                                        <label>Promo Description</label>
                                                        <input type="text" class="form-control" name="txtpromodescription" id="txtpromodescription" required>
                                                    </div>
                                                </td>
                                                <td width="500px">
                                                	
                                                </td>
                                            </tr>
                                            
                                            <tr height="10">
                                                <td width="500px">
                                                	<div class="form-group" id="divdatefrom">
                                                        <label>Promo Start Date</label>
                                                        <input placeholder="Select Date" class="form-control" type="text" id="calendar" name="datefrom" value="<?php echo $date; ?>"  required >                                    
                                            		</div>
                                                </td>
                                                <td width="500px">
                                                	
                                                </td>
                                            </tr>
                                            
                                            <tr height="10">
                                                <td width="500px">
                                                	 <div class="form-group" id="divdateto">
                                                            <label>Promo End Date</label>
                                                            <input placeholder="Select Date" class="form-control" type="text" id="calendar1" name="dateto" value="<?php echo $date; ?>"  required >                                    
                                                            <input   class="form-control" type="hidden" id="fff" name="fff" value="<?php echo $date; ?>"  required >                                    

                                                    </div>
                                                </td>
                                                <td width="500px">
                                                	
                                                </td>
                                            </tr>
                                            
                                            
                                            
                                            
                                           
                                            
                                            <tr height="10">
                                                <td >
                                                	 <button   type='submit' class='btn btn-primary' onclick="checkFields()">Save Promo Item</button>&nbsp;&nbsp;&nbsp; <button type='submit' class='btn btn-danger btn-sm' onclick="executeData('CancelPromo')">Cancel Promo</button>
                                                </td>
                                                <td >
                                                	 
                                                </td>
                                            </tr>
                                           
                                            
                                      </table>
                                      
                                         
                            
                        </div>
					</div>
				</div>
            </div>
		</div><!--/.row-->	
		
	</div><!--/.main-->
        
        
       								  
   
    
</body>
</html>


	   <?php
			
			
			if ($refresh == ""){
			}else{
				
				echo "<script>$(panelSuccess).fadeIn(300);</script>";
				$_SESSION['refresh'] = "";
			}
		?>




<script type="text/javascript">
	function executeData(str){
		 
				$.ajax({
					url: "PromoItems.php",
					type: "GET",
					data: 'action='+str,
						beforeSend: function() {
			
						},
						success: function(Data){
						
							$("#Data").html(Data);
							$('#datatables').dataTable({
                    "sPaginationType":"full_numbers",
                    "aaSorting":[[2, "desc"]],
                    "bJQueryUI":true
					});
						
					}				
				});	
			}	
		
function validateInput(){
			$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				
				$("#panelError").css({ 				
							'display': "none"
												
						});			
	var txtsku = $("#txtsku").val();
		
	
		if (txtsku==""){
			document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Enter SKU/UPC"
			$(panelError).fadeIn(300);
			$("#txtsku").focus();
			return;
		}else{
			if(isNaN(document.getElementById('txtsku').value))
            { 
                	document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Error: SKU/UPC must be a number"
					$(panelError).fadeIn(300);
					$("#txtsku").focus();
					return;
             }
				
				if (txtsku.length < 13){
					executeData("createreportsku&txtsku="+txtsku)
				}else{
					executeData("createreportupc&txtsku="+txtsku)
				}
	
		}
		
}

function checkFields(){
			$("#panelSuccess").css({ 				
							'display': "none"
												
						});
				var fff = $('#fff').val()
				var datefrom = $('#calendar').val()
				var dateto = $('#calendar1').val()
				var txtpromodescription = $('#txtpromodescription').val()
				var txtactive = 'Yes'
				
				document.getElementById("divpromodescription").className= "form-group"
				document.getElementById("divdateto").className= "form-group"
				document.getElementById("divdatefrom").className= "form-group"
				
				
			if (txtpromodescription == ""){
					document.getElementById("divpromodescription").className= "form-group has-error"
					document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please enter promo description"
					$(panelError).fadeIn(300);
					$("#txtpromodescription").focus()
					return;
			}else{
				document.getElementById("divpromodescription").className= "form-group"
				if (datefrom == ""){
					document.getElementById("divdatefrom").className= "form-group has-error"
					document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please select promo start date"
					$(panelError).fadeIn(300);
					$("#datefrom").focus()
					return;
				}else{
					if (dateto == ""){
						document.getElementById("divdateto").className= "form-group has-error"
						document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please select promo end date"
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
							
							
							if (dateto < fff){
								document.getElementById("divdateto").className= "form-group has-error"
								document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Promo is already expired. Please check the dates"
								$(panelError).fadeIn(300);
								$("#dateto").focus()
								return;
							}else{
								if (txtactive == ""){
									document.getElementById("divactive").className= "form-group has-error"
									document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Select Top Items"
									$(panelError).fadeIn(300);
									$("#txtactive").focus()
									return;
								}else{
									var d = new Date();
									var ttime = d.toLocaleTimeString();
									executeData("AddItem&datefrom="+datefrom+"&dateto="+dateto+"&txtactive="+txtactive+"&txtpromodescription="+txtpromodescription+"&ttime="+ttime)
									
								}
							}
						}
							
					}
					
				}
			}
			
			
			
		
	}

function errorMessage(){

				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item not found";
				$("#txtsku").focus();
				$(panelError).fadeIn(300);
		
			}
			
function errorMessage1111(){

				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please enter item";
				$("#txtsku").focus();
				$(panelError).fadeIn(300);
		
			}
			
function errorMessage123(){
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item already exist";
				$("#txtsku").focus();
				$(panelError).fadeIn(300);
		
			}
			
function errorMessage246(){

				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item has an existing promo";
				$("#txtsku").focus();
				$(panelError).fadeIn(300);
		
			}

function validatePrice(){
	$("#panelSuccess").css({ 				
							'display': "none"
												
						});
	$("#panelError").css({ 				
							'display': "none"
												
						});
						
	var txtnewprice = $("#txtnewprice").val();
	var txtdescription = $("#txtdescription").val();
	var txtoldprice = $("#txtoldprice").val();
	var txtsku = $("#txtsku").val();
	
	
	if (txtdescription==""){
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Item Description is empty"
		$(panelError).fadeIn(300);
		$("#txtsku").focus();
		return;
	}
	
	if (txtoldprice==""){
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Existing pos price is empty"
		$(panelError).fadeIn(300);
		$("#txtsku").focus();
		return;
	}
	
	
	if (txtnewprice=="") {
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: New POS Price is empty"
		$(panelError).fadeIn(300);
		$("#txtnewprice").focus();
		return;
	}else if(txtnewprice <= 0){
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: New POS Price must not less than or equal to 0!"
		$(panelError).fadeIn(300);
		$("#txtnewprice").focus();
		return;
	}	
	
			if(isNaN(document.getElementById('txtnewprice').value))
            { 
                	document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Error: New POS Price must be an amount"
					$(panelError).fadeIn(300);
					$("#txtnewprice").focus();
					return;
             }
			 
	executeData("addItemtoTable&txtsku="+txtsku+"&txtnewprice="+txtnewprice)
	
}


function showSkus(){
	var d = new Date();
	var ttime = d.toLocaleTimeString();
	var txtsup = $("#txtsup").val();	
		
		if (txtsup ==""){
			document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: Please select supplier"
			$(panelError).fadeIn(300);
			$("#txtsup").focus();
			return;
		}
	executeData("savePO&ttime="+ttime+"&txtsup="+txtsup);
}

function errorMessage1(str){
		if (str=='sku'){
				document.getElementById("divsku1").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: SKU already exist";
				$("#txtsku1").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
		}else if (str=='upc'){
			document.getElementById("divupc1").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: BARCODE already exist";
				$("#txtupc1").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
		}else if (str=='bb'){
			///document.getElementById("divupc1").className= "form-group has-error"
				document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: ITEMS in table is empty";
				$("#txtsku1").focus();
				$(panelError).fadeIn(300);
				$("#panelSuccess").css({ 				
							'display': "none"
												
						});
		}
	}
	
	function loadPannel(){
		
			$(panelSuccess).fadeIn(300);
			document.getElementById("txtsku").value = ""
			document.getElementById("txtbarcode").value = ""
			document.getElementById("txtproductdescription").value = ""
			document.getElementById("txtsupplier").value = ""
			document.getElementById("txtcategory").value = ""
			document.getElementById("txtbrand").value = ""
			document.getElementById("txtuom").value = ""
			document.getElementById("txtqtyperuom").value = ""
			document.getElementById("txtpriceperuom").value = ""
			document.getElementById("txtposprice").value = ""
			document.getElementById("txtunderstock").value = ""
			document.getElementById("txtposdescription").value = ""
			document.getElementById("txtvatable").value = "Yes"
			document.getElementById("txtpriceperpiece").value = ""
			$("#txtsku1").focus();
			
			$("#panelError").css({ 				
							'display': "none"
												
						});
			
	}

function callFormRecept()
			{
				//document.location.href='./modmod/printreceipt.php'
				window.open('../modules/POreportgen.php');
				document.location.href='POMaintenance.php'
				//window.location='index.php';
				//newGenerateForm()
				//executeData("newGenerateForm")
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
		
		$('#fff').datepicker({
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