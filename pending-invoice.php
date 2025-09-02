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

if($Submit=='Update')
{
$select_order_close=mysqli_query($conn,"select * from order_confirmation where id='$MenuId'  "); 
$row_R=mysqli_fetch_array($select_order_close);
foreach($row_R as $K1=>$V1) $$K1 = $V1;

$update_order=mysqli_query($conn,"update order_confirmation set is_pending='0', created_datetime='$invoice_date', pending_date='$created_datetime', invoice_num='$invoice_num' where id='$MenuId'"); 

 $insert_payment=mysqli_query($conn,"insert into order_payment set order_id='$MenuId',is_return='0',payment_date='$invoice_date', type='OUT', customer_id = '$customer_id', customer_name = '$customer_name', total_amount='$total_order_amount',paid_amount='$total_order_amount',balance='$total_order_amount',is_shortage=0,remarks='',created_by = '".$_SESSION['UID']."', created_datetime = '$currentTime' ");

if($update_order)
{
$msg = 'Bill Closed Successfully';
header('Location:pending-bill.php?msg='.$msg);
}

}

$select_invoice=mysqli_query($conn,"select * from order_confirmation where 1=1 and is_deleted=0 and is_pending=1 $subquery "); 
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h6 class="mb-0 text-uppercase">Pending Invoice</h6>

<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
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
<th>Created <br>Details</th>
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

?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=date("d-m-Y", strtotime($created_datetime));?></td>
<td><?=$customer_name; ?><br><?=$mobile; ?></td>
<td><?=$products_count;?> <?if($products_count>>'1')echo "Items"; else echo "Item"; ?></td>
<td>₹<?=$product_amount;?></td>
<td>₹<?if($gst_amount!='')echo $gst_amount; else echo "0"; ?></td>
<td>₹<?=$total_order_amount; ?></td>
<td>₹<?=$total_order_amount - $balance_amount; ?></td>
<td>₹<?=$balance_amount; ?></td>
<td><?=$Sales_conv; ?></td>
<td><button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$id; ?>)">Move to Invoice</button></td>
<td>
<div class=" order-actions">
	<div class="d-flex">
		
<a href="view-invoice.php?id=<?=$id; ?>" tooltip="View" class="btn btn-add btn-sm"><i class="lni lni-eye"></i></a>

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


<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-l">
<div class="modal-content">
<div class="modal-header">
<!-- <h5 class="modal-title">Add Menu</h5> -->
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-0d6f00"></i>
</div>
<h5 class="mb-0 text-primary color-0d6f00">Move to Invoice</h5>
</div>
<hr>

<div id="output"></div>
</div>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
<!-- <button type="button" class="btn btn-primary">Save changes</button> -->
</div>
</div>
</div>
</div>


<script>
function getedit(val){

$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=move_invoice",
success: function(result){
$("#output").html(result);
}});
}
</script>

<?php
}
include 'template.php';
?>