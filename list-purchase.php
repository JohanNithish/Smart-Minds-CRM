<?php
function main() { 
extract($_REQUEST);
session_start();
include 'dilg/cnt/join.php';
include 'global-functions.php';
if($_SESSION['USERTYPE']!=0){header('location:home.php');}
$ID=$_GET['id'];
$Status=$_GET['status'];
if($Status!=""){
	$subquery=" and status='$Status' ";
}
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date("Y-m-d");

if($fromDate !='' && $endDate !='')
{
$subquery .=" and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."') order by id desc ";
}
else{
$fromDate=date("Y-m-d", strtotime("-1 Month", strtotime($currentDate)));
$endDate= $currentDate;
$subquery .=" and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."') order by id desc ";
}
$select_purchase=mysqli_query($conn,"select * from purchase where 1=1  $subquery "); 
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h6 class="mb-0 text-uppercase">List Purchase</h6>

<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<a href="add-purchase.php" class="btn btn-primary">Add Purchase</a>
<!-- Modal -->
</div>
</div>
</div>
<hr/>

<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>

<form action="#" class="" method="post">
<div class="d-flex gap-2">
<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate; ?>" id="fromDate" name="fromDate" required>

</div>
<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate; ?>" id="endDate"  name="endDate" required>

</div>

<div class="col-md-3 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">

</div>
</div> 
</form>
<?  
if(mysqli_num_rows($select_purchase)>>0){ 
?>
<div class="card srch-top ">
<div class="card-body">
<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>Date</th>
<th>Invoice <br>No</th>
<th>Vendor <br>Details</th>
<th>No. of <br>Item</th>
<th>Taxable</th>
<th>GST <br>Amount</th>
<th>Net <br>Amount</th>
<th>Paid <br>Amount</th>
<th>Balance <br>Amount</th>

<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_purchase=mysqli_fetch_array($select_purchase))
{ 
$SNo = $SNo + 1; 
$id=$row_purchase['id'];
$company_name=$row_purchase['company_name'];
$mobile=$row_purchase['mobile'];
$products_count=$row_purchase['products_count'];
$product_amount=$row_purchase['product_amount'];
$gst_amount=$row_purchase['gst_amount'];
$total_order_amount=$row_purchase['total_order_amount'];
$balance_amount=$row_purchase['balance_amount'];
$created_datetime=$row_purchase['created_datetime'];
$status=$row_purchase['status'];
$invoice_num=$row_purchase['invoice_num'];

if($status=='Pending'){
$Status = "<label class='btn btn-danger'>Pending</label>";
}else{
$Status = "<label class='btn btn-success'>Paid</label>";
}
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=date("d-m-Y", strtotime($created_datetime));?></td>
<td><?=$invoice_num;?></td>
<td><?=$company_name; ?><br><?=$mobile; ?></td>
<td><?=$products_count;?> <?if($products_count>>'1')echo "Items"; else echo "Item"; ?></td>
<td>₹<?=$product_amount;?></td>
<td>₹<?if($gst_amount!='')echo $gst_amount; else echo "0"; ?></td>
<td>₹<?=$total_order_amount; ?></td>
<td>₹<?=$total_order_amount - $balance_amount; ?></td>
<td>₹<?=$balance_amount; ?></td>
<td><?=$Status; ?></td>
<td>
<div class=" order-actions">
<div class="d-flex">
<!-- 	<a href="return-invoice.php?id=<?=$id; ?>" tooltip="View" class="btn btn-add btn-sm"><i class="bx bx-undo"></i></a> -->
<a href="view-purchase.php?id=<?=$id; ?>" tooltip="View" class="btn btn-add btn-sm"><i class="lni lni-eye"></i></a>
<!-- <a href="export-invoice.php?id=<?=$id; ?>" tooltip="Print" target="_blank" class="btn btn-add btn-sm ms-2"><i class="bx bxs-printer"></i></a> -->
</div>
</div>
</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>




<?php
}
include 'template.php';
?>