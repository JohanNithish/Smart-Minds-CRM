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
if($act=='delete' && $ID>0) 
{
$invoice_DeleteValues = mysqli_query($conn,"delete from order_confirmation where id ='$ID' ");
$invoice_ProductDelete = mysqli_query($conn,"delete from order_products where invoice_id ='$ID' ");
if($invoice_DeleteValues && $invoice_ProductDelete)
{
$alert_msg = 'Invoice Details Successfully';
header('Location:list-invoice.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:list-invoice.php?alert_msg='.$alert_msg);
}
}
if($_SESSION['USERTYPE']!=0){
$subquery .=" and created_by='".$_SESSION['UID']."' and user_type='".$_SESSION['USERTYPE']."' ";
}
if($fromDate !='' && $endDate !='')
{
$subquery .=" and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."') order by id desc ";
}
else{
$fromDate=date("Y-m-d", strtotime("-1 Month", strtotime($currentDate)));
$endDate= $currentDate;
$subquery .=" and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."') order by id desc ";
}
$select_invoice=mysqli_query($conn,"select * from order_confirmation where 1=1 and is_deleted=0 and is_pending=0 $subquery "); 
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h6 class="mb-0 text-uppercase">List Invoice</h6>

<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<a href="add-invoice.php" class="btn btn-primary">Add Invoice</a>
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

<form action="list-invoice.php" class="" method="post">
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
if(mysqli_num_rows($select_invoice)>>0){ 
?>
<div class="card srch-top ">
<div class="card-body">
<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>Created & <br>Invoice Details</th>
<th>Customer <br>Details</th>
<th>No. of <br>Item</th>
<th>Taxable</th>
<th>GST <br>Amount</th>
<th>Net <br>Amount</th>
<th>Paid <br>Amount</th>
<th>Balance <br>Amount</th>
<th>Converted<br>Time Period</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_invoice=mysqli_fetch_array($select_invoice))
{ 
$SNo = $SNo + 1; 
$id=$row_invoice['id'];
$quotation_id=$row_invoice['quotation_id'];
$customer_name=$row_invoice['customer_name'];
$company_name=$row_invoice['company_name'];
$mobile=$row_invoice['mobile'];
$invoice_num=$row_invoice['invoice_num'];
$customer_type=$row_invoice['customer_type'];
$products_count=$row_invoice['products_count'];
$brand_name=$row_invoice['brand_name'];
$product_amount=$row_invoice['product_amount'];
$gst_amount=$row_invoice['gst_amount'];
$total_order_amount=$row_invoice['total_order_amount'];
$balance_amount=$row_invoice['balance_amount'];
$created_datetime=$row_invoice['created_datetime'];
$created_by=$row_invoice['created_by'];
$status=$row_invoice['status'];
$user_type=$row_invoice['user_type'];
if($quotation_id!=0){
$select_timePeriod=mysqli_query($conn,"select created_datetime from quotation where id='$quotation_id' ");
$row_timePeriod=mysqli_fetch_array($select_timePeriod);
$quotation_createdDate=$row_timePeriod['created_datetime'];
$date1 = new DateTime(explode(" ", $quotation_createdDate)[0]);
$date2 = new DateTime(explode(" ", $created_datetime)[0]);
$interval = $date1->diff($date2);
$Converted_days = $interval->days;
if($Converted_days==0){
   $Sales_conv='<b>Same Day</b>';
}elseif($Converted_days==1){
   $Sales_conv='<b>'.$Converted_days.' Day</b>';
}else{
   $Sales_conv='<b>'.$Converted_days.' Days</b>';
}
$Sales_conv.="<br>".date("d-m-Y", strtotime($quotation_createdDate))." to<br>".date("d-m-Y", strtotime($created_datetime));
}else{
	$Sales_conv="<b>Direct Invoice</b><br>".date("d-m-Y", strtotime($created_datetime));
}
if($user_type!=0){ 
$Warehouse_name ="<br> <b>".$row_invoice['warehouse_name']."</b>";
}else{
$Warehouse_name ="<br> <b>Admin</b>";	
} 
if($status=='Pending'){
$Status = "<label class='btn btn-danger'>Pending</label>";
}else{
$Status = "<label class='btn btn-success'>Paid</label>";
}
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=$invoice_num; ?><br><?=date("d-m-Y", strtotime($created_datetime));?></td>
<td><?=$customer_name; ?><br><?=$mobile; ?></td>
<td><?=$products_count;?> <?if($products_count>>'1')echo "Items"; else echo "Item"; ?></td>
<td>₹<?=$product_amount;?></td>
<td>₹<?if($gst_amount!='')echo $gst_amount; else echo "0"; ?></td>
<td>₹<?=$total_order_amount; ?></td>
<td>₹<?=$total_order_amount - $balance_amount; ?></td>
<td>₹<?=$balance_amount; ?></td>
<td><?=$Sales_conv; ?></td>
<td><?=$Status; ?></td>
<td>
<div class=" order-actions">
	<div class="d-flex">
		<a href="return-invoice.php?id=<?=$id; ?>" tooltip="View" class="btn btn-add btn-sm"><i class="bx bx-undo"></i></a>
<a href="view-invoice.php?id=<?=$id; ?>" tooltip="View" class="btn btn-add btn-sm"><i class="lni lni-eye"></i></a>
<a href="export-invoice.php?id=<?=$id; ?>" tooltip="Print" target="_blank" class="btn btn-add btn-sm ms-2"><i class="bx bxs-printer"></i></a>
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