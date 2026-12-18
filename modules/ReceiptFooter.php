<?php
	if(!isset($_SESSION)) { session_start(); }
	include("../dbconfig/config.php");
	$uCode = $_SESSION['itemno'];
	
	$q = $_GET["action"];
	

if ($q <> ""){
	if ($q=="LoadItem"){
		@$result=mssql_query("SELECT * FROM tblReceiptFooter order by uSeq asc");
		if ($result==0){
		}else{
			
			while($row=mssql_fetch_array($result)){
				$uSeq = $row['uSeq'];
				$uTotalLines = $row['uTotalLines'];
				$uPosition = $row['uPosition'];
				$uDesc = $row['uDesc'];
				
				if ($uSeq <= $uTotalLines){
					echo "<script>document.getElementById('txttext".$uSeq."').value = '".$uDesc."'</script>";
					echo "<script>document.getElementById('txtposition".$uSeq."').value = '".$uPosition."'</script>";
				}else{
					echo "<script>document.getElementById('txttext".$uSeq."').disabled = 'disabled'</script>";
					echo "<script>document.getElementById('txtposition".$uSeq."').disabled = 'disabled'</script>";
				}
				
			}
			echo "<script>document.getElementById('txtlines').value = '".$uTotalLines."'</script>";
			exit();
		}
	}else if($q=="LoadLines"){
		$txtlines = $_GET["txtlines"];
		$i = 1;
		while($i<=15){
			if ($i <= $txtlines){
				echo "<script>document.getElementById('txttext".$i."').disabled = ''</script>";
				echo "<script>document.getElementById('txtposition".$i."').disabled = ''</script>";
			}else{
				echo "<script>document.getElementById('txttext".$i."').disabled = 'disabled'</script>";
				echo "<script>document.getElementById('txtposition".$i."').disabled = 'disabled'</script>";
				echo "<script>document.getElementById('txttext".$i."').value = ''</script>";
				echo "<script>document.getElementById('txtposition".$i."').value = ''</script>";
			}
			$i= $i + 1;
		}
		
		
		exit();
	}else if($q=="Update"){
		$txtlines = $_GET["txtlines"];
		$txtposition1 = $_GET["txtposition1"];
		$txtposition2 = $_GET["txtposition2"];
		$txtposition3 = $_GET["txtposition3"];
		$txtposition4 = $_GET["txtposition4"];
		$txtposition5 = $_GET["txtposition5"];
		$txtposition6 = $_GET["txtposition6"];
		$txtposition7 = $_GET["txtposition7"];
		$txtposition8 = $_GET["txtposition8"];
		$txtposition9 = $_GET["txtposition9"];
		$txtposition10 = $_GET["txtposition10"];
		$txtposition11 = $_GET["txtposition11"];
		$txtposition12 = $_GET["txtposition12"];
		$txtposition13 = $_GET["txtposition13"];
		$txtposition14 = $_GET["txtposition14"];
		$txtposition15 = $_GET["txtposition15"];
		$txttext1 = $_GET["txttext1"];
		$txttext2 = $_GET["txttext2"];
		$txttext3 = $_GET["txttext3"];
		$txttext4 = $_GET["txttext4"];
		$txttext5 = $_GET["txttext5"];
		$txttext6 = $_GET["txttext6"];
		$txttext7 = $_GET["txttext7"];
		$txttext8 = $_GET["txttext8"];
		$txttext9 = $_GET["txttext9"];
		$txttext10 = $_GET["txttext10"];
		$txttext11 = $_GET["txttext11"];
		$txttext12 = $_GET["txttext12"];
		$txttext13 = $_GET["txttext13"];
		$txttext14 = $_GET["txttext14"];
		$txttext15 = $_GET["txttext15"];
		
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition1', uDesc = '$txttext1', uTotalLines = '$txtlines' where uSeq = '1'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition2', uDesc = '$txttext2', uTotalLines = '$txtlines' where uSeq = '2'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition3', uDesc = '$txttext3', uTotalLines = '$txtlines' where uSeq = '3'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition4', uDesc = '$txttext4', uTotalLines = '$txtlines' where uSeq = '4'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition5', uDesc = '$txttext5', uTotalLines = '$txtlines' where uSeq = '5'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition6', uDesc = '$txttext6', uTotalLines = '$txtlines' where uSeq = '6'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition7', uDesc = '$txttext7', uTotalLines = '$txtlines' where uSeq = '7'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition8', uDesc = '$txttext8', uTotalLines = '$txtlines' where uSeq = '8'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition9', uDesc = '$txttext9', uTotalLines = '$txtlines' where uSeq = '9'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition10', uDesc = '$txttext10', uTotalLines = '$txtlines' where uSeq = '10'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition11', uDesc = '$txttext11', uTotalLines = '$txtlines' where uSeq = '11'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition12', uDesc = '$txttext12', uTotalLines = '$txtlines' where uSeq = '12'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition13', uDesc = '$txttext13', uTotalLines = '$txtlines' where uSeq = '13'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition14', uDesc = '$txttext14', uTotalLines = '$txtlines' where uSeq = '14'");
@$result=mssql_query("update tblReceiptFooter set uPosition = '$txtposition15', uDesc = '$txttext15', uTotalLines = '$txtlines' where uSeq = '15'");

		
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
    
    
<body onLoad="executeData('LoadItem')">


    
    <form action="" method="get">
                <div id="Data" style="width:100%;"></div>
            </form>
    
    <div class='col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main'>			
		<div class='row'>
			<ol class='breadcrumb'>
				<li><a href='#'><svg class='glyph stroked home'><use xlink:href='#stroked-home'></use></svg></a></li>
				<li class='active'>Main</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Receipt Footer</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
                <div id="panelSuccess" class="alert bg-success" role="alert">
								<svg class="glyph stroked checkmark"><use xlink:href="#stroked-checkmark"></use></svg> Receipt Footer saved successfully <a href="#" onClick="closePanel('success')" class="pull-right"></a>
							</div>
                	<div class='panel-body'>
                    			<div class="panel-body">
                                    <div class="col-md-6">
                                            <div class="form-group" id="divposition">
                                                <label>Number Of Lines</label>
                                                    <select class="form-control" name="txtlines" id="txtlines" onChange="loadLines()" required>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                        <option value="6">6</option>
                                                        <option value="7">7</option>
                                                        <option value="8">8</option>
                                                        <option value="9">9</option>
                                                        <option value="10">10</option>
                                                        <option value="11">11</option>
                                                        <option value="12">12</option>
                                                        <option value="13">13</option>
                                                        <option value="14">14</option>
                                                        <option value="15">15</option>
                                                    </select>
                                                   
                                                
                                            </div>
                                            <div class="form-group">
									<button onClick="updateReceipt()" type="button" name="btn_save" class="btn btn-primary" >Save Receipt Footer</button>
                                    <button onClick="document.location.href='ReceiptFooter.php'" type="button" name="btn_save" class="btn btn-primary" >Refresh</button>
									
								</div>
                                
                                     </div>
                                </div>
						<table data-toggle='table'>
						    <thead>
						    <tr>
						        	<th data-field='Lines' data-align="right" >Sequence</th>
                                    <th data-field='Position' >Position</th>
                                    <th data-field='Text' >Text (Maximum of 31 characters)</th>
						    </tr>
						    </thead>
                                  

								<tr>
									<td name="txtseq1" id="txtseq1" ><label><h5>1</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition1" id="txtposition1">
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext1" name="txttext1"></td>
							   </tr>
                               <tr>
									<td name="txtseq2" id="txtseq2"><label><h5>2</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition2" id="txtposition2">
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext2" name="txttext2"></td>
							   </tr>
                               <tr>
									<td name="txtseq3" id="txtseq3" ><label><h5>3</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition3" id="txtposition3">
                                        	<option value=""></option>
                                           	<option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext3" name="txttext3"></td>
							   </tr>
                               <tr>
									<td name="txtseq4" id="txtseq4" ><label><h5>4</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition4" id="txtposition4">
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext4" name="txttext4"></td>
							   </tr>
                               <tr>
									<td name="txtseq5" id="txtseq5" ><label><h5>5</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition5" id="txtposition5">
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext5" name="txttext5"></td>
							   </tr>
                               <tr>
									<td name="txtseq6" id="txtseq6" ><label><h5>6</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition6" id="txtposition6">
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext6" name="txttext6"></td>
							   </tr>
                               <tr>
									<td name="txtseq7" id="txtseq7" ><label><h5>7</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition7" id="txtposition7">
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext7" name="txttext7"></td>
							   </tr>
                               <tr>
									<td name="txtseq8" id="txtseq8" ><label><h5>8</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition8" id="txtposition8">
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext8" name="txttext8"></td>
							   </tr>
                               <tr>
									<td name="txtseq9" id="txtseq9" ><label><h5>9</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition9" id="txtposition9">
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext9" name="txttext9"></td>
							   </tr>
                               <tr>
									<td name="txtseq10" id="txtseq10" ><label><h5>10</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition10" id="txtposition10">
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext10" name="txttext10"></td>
							   </tr>
                               <tr>
									<td name="txtseq10" id="txtseq11" ><label><h5>11</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition11" id="txtposition11">
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext11" name="txttext11"></td>
							   </tr>
                               <tr>
									<td name="txtseq10" id="txtseq12" ><label><h5>12</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition12" id="txtposition12">
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext12" name="txttext12"></td>
							   </tr>
                               <tr>
									<td name="txtseq10" id="txtseq13" ><label><h5>13</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition13" id="txtposition13">
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext13" name="txttext13"></td>
							   </tr>
                               <tr>
									<td name="txtseq14" id="txtseq14" ><label><h5>14</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition14" id="txtposition14">
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext14" name="txttext14"></td>
							   </tr>
                               <tr>
									<td name="txtseq15" id="txtseq15" ><label><h5>15</h5></label></td>
                                    <td>
                                    	<select class="form-control" name="txtposition15" id="txtposition15" >
                                        	<option value=""></option>
                                            <option value="CENTER">CENTER</option>
                                            <option value="LEFT">LEFT</option>
                                            <option value="RIGHT">RIGHT</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" id="txttext15" name="txttext15"></td>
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


										
												

<script type="text/javascript" charset="utf-8">
			function executeData(str){
				$.ajax({
							url: "ReceiptFooter.php",
							type: "GET",
							data: 'action='+str,
								beforeSend: function() {
					
								},
								success: function(Data){
								
									$("#Data").html(Data);
									
								
							}				
						});	
							
			}
			
			function loadLines(){
				var txtlines = $("#txtlines").val();
				executeData("LoadLines&txtlines="+txtlines);
			}
			
			function updateReceipt(){
				var txtlines = $("#txtlines").val();
				var txtposition1 = $("#txtposition1").val();
				var txtposition2 = $("#txtposition2").val();
				var txtposition3 = $("#txtposition3").val();
				var txtposition4 = $("#txtposition4").val();
				var txtposition5 = $("#txtposition5").val();
				var txtposition6 = $("#txtposition6").val();
				var txtposition7 = $("#txtposition7").val();
				var txtposition8 = $("#txtposition8").val();
				var txtposition9 = $("#txtposition9").val();
				var txtposition10 = $("#txtposition10").val();
				var txtposition11 = $("#txtposition11").val();
				var txtposition12 = $("#txtposition12").val();
				var txtposition13 = $("#txtposition13").val();
				var txtposition14 = $("#txtposition14").val();
				var txtposition15 = $("#txtposition15").val();
				var txttext1 = $("#txttext1").val();
				var txttext2 = $("#txttext2").val();
				var txttext3 = $("#txttext3").val();
				var txttext4 = $("#txttext4").val();
				var txttext5 = $("#txttext5").val();
				var txttext6 = $("#txttext6").val();
				var txttext7 = $("#txttext7").val();
				var txttext8 = $("#txttext8").val();
				var txttext9 = $("#txttext9").val();
				var txttext10 = $("#txttext10").val();
				var txttext11 = $("#txttext11").val();
				var txttext12 = $("#txttext12").val();
				var txttext13 = $("#txttext13").val();
				var txttext14 = $("#txttext14").val();
				var txttext15 = $("#txttext15").val();
				
				executeData("Update&txtlines="+txtlines
									+"&txtposition1="+txtposition1
									+"&txtposition2="+txtposition2
									+"&txtposition3="+txtposition3
									+"&txtposition4="+txtposition4
									+"&txtposition5="+txtposition5
									+"&txtposition6="+txtposition6
									+"&txtposition7="+txtposition7
									+"&txtposition8="+txtposition8
									+"&txtposition9="+txtposition9
									+"&txtposition10="+txtposition10
									+"&txtposition11="+txtposition11
									+"&txtposition12="+txtposition12
									+"&txtposition13="+txtposition13
									+"&txtposition14="+txtposition14
									+"&txtposition15="+txtposition15
									+"&txttext1="+txttext1
									+"&txttext2="+txttext2
									+"&txttext3="+txttext3
									+"&txttext4="+txttext4
									+"&txttext5="+txttext5
									+"&txttext6="+txttext6
									+"&txttext7="+txttext7
									+"&txttext8="+txttext8
									+"&txttext9="+txttext9
									+"&txttext10="+txttext10
									+"&txttext11="+txttext11
									+"&txttext12="+txttext12
									+"&txttext13="+txttext13
									+"&txttext14="+txttext14
									+"&txttext15="+txttext15
									);
				$(panelSuccess).fadeIn(300);
			}
	
</script>

