<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
date_default_timezone_set('Asia/Kolkata');
if($_SESSION['USERTYPE']!=0){header('location:home.php');}
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$Usertype=$_SESSION['USERTYPE'];

if($fromDate =='' && $endDate ==''){
$fromDate=date("Y-m-01");
$endDate=date('Y-m-t');
}

$select_data_analysist=mysqli_query($conn,"SELECT oc.customer_name, oc.mobile, SUM(oc.total_order_amount) AS TotalSales, SUM(oc.gst_amount) AS TotalGST, SUM(oc.product_amount) AS TotalProductamount, SUM(op.quantity) AS TotalQuantity FROM order_confirmation oc LEFT JOIN ordered_products op ON oc.id = op.invoice_id WHERE 1 and oc.is_deleted=0 and oc.is_pending=0 and (date(oc.created_datetime) BETWEEN '".$fromDate."' and '".$endDate."') GROUP BY oc.mobile ORDER BY TotalQuantity DESC");

$num_rows=mysqli_num_rows($select_data_analysist);

?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h5 class="mb-0 text-dark">Top Sales Customers</h5>
</div>
<hr>

<form action="<?=$_SERVER['PHP_SELF'];?>" method="post">
<div class="row">
<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate; ?>" name="fromDate">
</div>
<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate; ?>" name="endDate">
</div>
<div class="col-md-4 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">
<a href="top-sold-customer.php" class="btn btn-danger">Clear all</a>
</div>
</div> 
</form>

<?  
if($num_rows>>0){ 
?>
<!-- <div class="pb-3 d-flex gap-4"><h5>Total: <small class="text-danger ">₹ <? if($Total_Amount>>0){echo round($Total_Amount, 2);}?></small></h5> <h5>No of Invoice: <small class="text-danger "><?=$num_rows;?></small></h5></div> -->
<div class="card srch-top">
<div class="card-body">
<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th class="d-none">SNo</th>
<th>Customer Details</th>
<th>Total Quantity</th>
<th>Product Amount</th>
<th>GST</th>
<th>Total Amount</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_data_analysist=mysqli_fetch_array($select_data_analysist))
{ 
$SNo = $SNo + 1; 
$id=$row_data_analysist['id'];
$Name=$row_data_analysist['customer_name'];
$Mobile=$row_data_analysist['mobile'];
$TotalSales =$row_data_analysist['TotalSales'];
$TotalGST =$row_data_analysist['TotalGST'];
$TotalQty =$row_data_analysist['TotalQuantity'];
$TotalProductamount=$row_data_analysist['TotalProductamount'];

?>
<tr>
<td class="d-none"><?=$SNo; ?></td>
<td><?=$Name;?><br><?=$Mobile; ?></td>
<td><?=$TotalQty; ?></td>
<td>₹<?=$TotalProductamount;?></td>
<td>₹<?=$TotalGST; ?></td>
<td>₹<?=$TotalSales; ?></td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? } else{ echo "No Records Found";  } ?>

<!-- <div class="row">
<div class="col-xl-9 mx-auto">
<div class="card">

<div class="card">
<div class="card-body">

<h2 class="text-center">Top 50 Products Sales Chart</h2>
<div class="card shadow">
<div class="card-body">
<div id="productChart"></div>
</div>
</div>

</div>
</div>
</div>
</div>
</div> -->
<!-- 
<script src="assets/js/jquery.min.js"></script>

<script src="assets/plugins/highcharts/js/highcharts.js"></script>
<script src="assets/plugins/highcharts/js/highcharts-more.js"></script>
<script src="assets/plugins/highcharts/js/variable-pie.js"></script>
<script src="assets/plugins/highcharts/js/solid-gauge.js"></script>
<script src="assets/plugins/highcharts/js/highcharts-3d.js"></script>
<script src="assets/plugins/highcharts/js/cylinder.js"></script>
<script src="assets/plugins/highcharts/js/funnel3d.js"></script>
<script src="assets/plugins/highcharts/js/exporting.js"></script>
<script src="assets/plugins/highcharts/js/export-data.js"></script>
<script src="assets/plugins/highcharts/js/accessibility.js"></script>

<script src="assets/js/app.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
Highcharts.chart('productChart', {
chart: {
type: 'column'
},
title: {
text: 'Top 50 Products Sales',
align: 'center'
},
xAxis: {
categories: Array.from({length: 50}, (_, i) => `Product ${i + 1}`),
title: {
text: 'Products'
},
labels: {
rotation: -45
}
},
yAxis: {
min: 0,
title: {
text: 'Sales Count'
}
},
tooltip: {
pointFormat: 'Sales: <b>{point.y}</b>'
},
series: [{
name: 'Sales',
data: Array.from({length: 50}, () => (10)), // Random sales data
colorByPoint: true
}]
});
});
</script> -->

<?php
}
include 'template.php';
?>