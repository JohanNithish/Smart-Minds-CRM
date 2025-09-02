<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
if($_SESSION['USERTYPE']!=0){header('location:home.php');}
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$Usertype=$_SESSION['USERTYPE'];

?>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h5 class="mb-0 text-dark">Export Report</h5>
</div>

<hr>
<form action="export-tally.php" method="post">
<div class="d-flex gap-2">

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Select Invoice </label>
<select class="multiple-select" name="InvoiceNum">
<option value="">All Invoices</option>
<? 
$sql_invoice=mysqli_query($conn,"select * from  order_confirmation ORDER BY invoice_num asc"); 
while($row_invoice=mysqli_fetch_array($sql_invoice))
{
?>
<option value="<?=$row_invoice['id']?>" <? if($row_invoice['id'] == $InvoiceNum) { ?>selected<? } ?> ><?=$row_invoice['invoice_num'];?> </option>
<?
}
?>
</select>
</div>

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Select Warehouse</label>
<select class="multiple-select" name="warehouse_name">
<option value="">All Warehouse</option>
<option value="Admin" <? if($warehouse_name  == 'Admin '){ echo "selected"; }?>>Admin</option>
<? 
$sql_warehouse=mysqli_query($conn,"select * from  warehouse ORDER BY warehouse_name asc"); 
while($row_warehouse=mysqli_fetch_array($sql_warehouse))
{
?>
<option value="<?=$row_warehouse['id']?>" <? if($row_warehouse['id'] == $warehouse_name) { ?>selected<? } ?> ><?=$row_warehouse['warehouse_name'];?> (<?=$row_warehouse['incharge_name'];?>)</option>
<?
}
?>
</select>
</div>

<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate; ?>"  name="fromDate">
</div>

<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate; ?>"  name="endDate">
</div>

<div class="col-md-1 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Download Excel">
</div>

</div> 
</form>

<?php
}
include 'template.php';
?>