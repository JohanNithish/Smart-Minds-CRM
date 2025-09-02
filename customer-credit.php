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

$select_data_analysist=mysqli_query($conn,"SELECT customer_name, status, mobile, COUNT(id) AS TotalOrders, sum(total_order_amount) as TotalOrderAmount, MIN(created_datetime) AS FirstOrderDate, MAX(last_paymentdate) AS LastPaymentDate, SUM(DATEDIFF(last_paymentdate, created_datetime)) AS day_difference, (SUM(DATEDIFF(last_paymentdate, created_datetime))/COUNT(id)) AS AvgDate FROM order_confirmation where is_deleted=0  and is_pending=0 and status='Paid' GROUP BY mobile having AvgDate >= 1 order by AvgDate desc");
$num_rows=mysqli_num_rows($select_data_analysist);

?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h5 class="mb-0 text-dark">Customers Credit Period</h5>
</div>
<hr>

<form action="<?=$_SERVER['PHP_SELF'];?>" method="post">
<div class="d-flex gap-2">
<div class="mb-10">
<label for="inputAddress" class="form-label width-100" >Select Period</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="credit_period" id="inlineRadio0" value="30" <? if($credit_period=='30') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio0"> <= 30 Days</label>

</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="credit_period" id="inlineRadio1" value="60" <? if($credit_period =='60' ) { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1"><= 60 Days</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="credit_period" id="inlineRadio2" value="90" <? if($credit_period =='90') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio2"><= 90 Days</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="credit_period" id="inlineRadio3" value="120" <? if($credit_period =='120') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio3"><= 120 Days</label>
</div>
</div>


<div class="col-md-1 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">

</div>
</div> 
</form>

<?  
if($credit_period !=''){
if($num_rows>>0 ){ 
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
<th>No of Invoice</th>
<th>Total Amount</th>
<th>Duration</th>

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
$TotalOrders =$row_data_analysist['TotalOrders'];
$TotalOrderAmount =$row_data_analysist['TotalOrderAmount'];
$AvgDate =$row_data_analysist['AvgDate'];

?>
<tr>
<td class="d-none"><?=$SNo; ?></td>
<td><?=$Name;?><br><?=$Mobile; ?></td>
<td><?=$TotalOrders; ?></td>
<td>₹<?=$TotalOrderAmount;?></td>

<td><?=round($AvgDate); ?> Days</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? } else{ echo "No Records Found";  } } else { echo "<h6 class='mt-3'>Select Period!!!</h6>"; }?>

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