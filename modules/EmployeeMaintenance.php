<?php
	session_start();
	include("../dbconfig/config.php");
	$q = $_GET["action"];
	

if ($q <> ""){
	if($q=="delete"){
		
		$ctrlNo = $_GET["ctrlNo"];
		@$result=mssql_query("delete from tblUser where uEmployeeID = '$ctrlNo'");
		echo"<script>document.location.href='EmployeeMaintenance.php'</script>";
		$q = "";
		exit();
	}else if ($q=="edit"){
		$uCode = $_GET["uCode"];
		$_SESSION['itemno'] = $uCode;
		
		echo"<script>document.location.href='EmployeeEdit.php'</script>";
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
				<li class='active'>Main</li>
			</ol>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<h1 class='page-header'>Employee Maintenance</h1>
			</div>
		</div><!--/.row-->
		
		<div class='row'>
			<div class='col-lg-12'>
				<div class='panel panel-default'>
                <button id='buttonAdd' type='submit' class='btn btn-primary' onclick="document.location.href='EmployeeAdd.php'">New Employee</button>
					<div class='panel-heading'>Employee Table</div>
                    
					<div class='panel-body'>
                    
						<table data-toggle='table' data-show-refresh='true' data-show-toggle='true' data-show-columns='true' data-search='true' data-select-item-name='toolbar1' data-pagination='true' data-sort-name='name' data-sort-order='desc'>
						    <thead>
						    <tr>
						        	<th data-field='Employee' data-sortable='true' >Employee ID</th>
                                    <th data-field='Name' data-sortable='true' >Name</th>
                                    <th data-field='Position' data-sortable='true' >Position</th>
                                    <th data-field='action' data-align="center" >Action</th>
						    </tr>
						    </thead>
								
								<?php
								//include("../dbconfig/config.php");
							@$result=mssql_query("SELECT * FROM tblUser where uEmployeeID <> '9999'");
							$row=mssql_num_rows($result);
							if ($row==0){
								
							}else{
								while($row=mssql_fetch_array($result))
								{
										  $uName = $row['uName'];
										  $uPosition = $row['uPosition'];
										  $uCode = $row['uEmployeeID'];
	
										  $bg = ($bg=='#f5f5f5' ? '#eeeeee' : '#f5f5f5');
											
								?>
							
								<tr>
									<td><?php echo $uCode; ?></td>
                                    <td><?php echo $uName; ?></td>
                                    <td><?php echo $uPosition; ?></td>
                                    <td>
                                        <button id='buttodnAdd' type='submit' onclick=executeData('edit&uCode=<?php echo $uCode;?>') class='btn btn-primary btn-sm' > Edit Employee</label></button>
                                        <button id='budttonAdd' type='submit' onclick=deletePOS("<?php echo $uCode; ?>") class='btn btn-danger btn-sm'>Delete Employee</button>
									</td>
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
			function executeData(str){
				$.ajax({
							url: "EmployeeMaintenance.php",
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
	
	
</script>

