<?php
	if(!isset($_SESSION)) { session_start(); }
	include("../dbconfig/config.php");

	$q = isset($_GET["action"]) ? $_GET["action"] : "";
	$date = date("Y-m-d");

	if ($q <> ""){
		if($q=="createreport"){
			$_SESSION['tdr_fromdate'] = $_GET["txtfromdate"];
			$_SESSION['tdr_todate']   = $_GET["txttodate"];
			$_SESSION['tdr_laneno']   = isset($_GET["txtlaneno"]) ? trim($_GET["txtlaneno"]) : "";
			$_SESSION['tdr_transno']  = isset($_GET["txttransno"]) ? trim($_GET["txttransno"]) : "";
			$_SESSION['tdr_cashier']  = isset($_GET["txtcashier"]) ? trim($_GET["txtcashier"]) : "";
			echo"<script>document.location.href='TransactionDetailReport2.php'</script>";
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
</head>

	<script src="../media/lumino/js/lumino.glyphs.js"></script>
	<script src="../media/lumino/js/jquery-1.11.1.min.js"></script>
	<script src="../media/lumino/js/bootstrap.min.js"></script>

<body>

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
				<h1 class='page-header'>Sales Transaction Detail Report</h1>
			</div>
		</div><!--/.row-->

		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
					<div class='panel-body'>
						<div id="panelError" class="alert bg-danger" role="alert" style="display:none;">
							<svg class="glyph stroked cancel"><use xlink:href="#stroked-cancel"></use></svg>Error
						</div>
						<div class="panel-body">
							<div class="col-md-6">
								<div class="form-group" id="divbdate">
									<label>From Date</label>
									<input class="form-control" type="date" id="txtfromdate" name="txtfromdate" value="<?php echo $date; ?>" required>
								</div>
								<div class="form-group" id="divbdate2">
									<label>To Date</label>
									<input class="form-control" type="date" id="txttodate" name="txttodate" value="<?php echo $date; ?>" required>
								</div>
								<div class="form-group">
									<label>POS No <small>(optional)</small></label>
									<input class="form-control" type="text" id="txtlaneno" name="txtlaneno" placeholder="All terminals">
								</div>
								<div class="form-group">
									<label>Transaction No <small>(optional)</small></label>
									<input class="form-control" type="text" id="txttransno" name="txttransno" placeholder="All transactions">
								</div>
								<div class="form-group">
									<label>Cashier <small>(optional)</small></label>
									<select class="form-control" id="txtcashier" name="txtcashier">
										<option value="">All cashiers</option>
										<?php
										@$resultC = mssql_query("SELECT DISTINCT uCashierName FROM tblsales WHERE uCashierName IS NOT NULL AND uCashierName <> '' ORDER BY uCashierName");
										if ($resultC) {
											while($rowC = mssql_fetch_array($resultC)) {
												$c = htmlspecialchars($rowC['uCashierName']);
												echo "<option value=\"$c\">$c</option>";
											}
										}
										?>
									</select>
								</div>
								<div class="form-group">
									<button onClick="createReport()" type="button" class="btn btn-primary">Create Report</button>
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
			url: "TransactionDetailReport.php",
			type: "GET",
			data: 'action='+str,
			success: function(Data){ $("#Data").html(Data); }
		});
	}

	function showError(msg){
		document.getElementById("divbdate").className = "form-group has-error";
		document.getElementById("divbdate2").className = "form-group has-error";
		document.getElementById("panelError").innerHTML = "<svg class='glyph stroked cancel'><use xlink:href='#stroked-cancel'></use></svg>Error: " + msg;
		$("#panelError").fadeIn(300);
	}

	function createReport(){
		var txtfromdate = $('#txtfromdate').val();
		var txttodate = $('#txttodate').val();
		if (txtfromdate == "" || txttodate == "" || new Date(txttodate) < new Date(txtfromdate)){
			showError("Invalid business date range");
			return;
		}
		executeData("createreport"
			+ "&txtfromdate=" + encodeURIComponent(txtfromdate)
			+ "&txttodate=" + encodeURIComponent(txttodate)
			+ "&txtlaneno=" + encodeURIComponent($('#txtlaneno').val())
			+ "&txttransno=" + encodeURIComponent($('#txttransno').val())
			+ "&txtcashier=" + encodeURIComponent($('#txtcashier').val()));
	}

	$('#txtfromdate').height('30');
	$('#txttodate').height('30');
</script>
