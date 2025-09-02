<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$Status=$_GET['status'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$PendingDate = date('Y-m-d', strtotime('-60 days'));

if($Status!=""){
$pendingpayment_qry=" and date(created_datetime) < '$PendingDate' ";
}

if($from_date!='' && $end_date!=''){
$subqry=" and (date(created_datetime) between '".$from_date."' and '".$end_date."')";
}

if($Submit=='Update')
{
$select_order_close=mysqli_query($conn,"select * from order_confirmation where id='$MenuId'  "); 
$row_R=mysqli_fetch_array($select_order_close);
foreach($row_R as $K1=>$V1) $$K1 = $V1;

$TotalBalanceAmount = $balance_amount-$close_amount;
$StatusQry='';
if($TotalBalanceAmount <= 0){
$StatusQry = ' ,status="Paid"';
}

 $insert_payment=mysqli_query($conn,"insert into order_payment set order_id='$MenuId',is_return='0',payment_date='$currentDate', type='IN', customer_id = '$customer_id', customer_name = '$customer_name', total_amount='',paid_amount='$close_amount',balance='$TotalBalanceAmount',is_shortage=1,remarks='',created_by = '".$_SESSION['UID']."', created_datetime = '$currentTime' ");
$update_order=mysqli_query($conn,"update order_confirmation set balance_amount='$TotalBalanceAmount' $StatusQry where id='$MenuId'"); 
if($update_order)
{
$msg = 'Bill Closed Successfully';
header('Location:pending-bill.php?msg='.$msg);
}

}

$select_bills_pending = mysqli_query($conn, "select COALESCE(sum(balance_amount),0) as TotalBalanceAmount, count(*) as TotalPendingBills from order_confirmation where is_deleted=0 and is_pending=0 $subqry $pendingpayment_qry and balance_amount>0");

$row_bills_pending=mysqli_fetch_array($select_bills_pending);
$TotalBalanceAmount=round($row_bills_pending['TotalBalanceAmount']);
$TotalPendingBills=$row_bills_pending['TotalPendingBills'];
?>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
  <h5 class="mb-0 text-dark">Pending Bills</h5>
</div>
<hr/>
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<form action="" method="POST">
<div class="row g-3">
<div class="col-md-3">
<label for="inputFirstName" class="form-label">From</label>
<input type="date" name="from_date" class="form-control" value="<?=$from_date;?>" required>
</div>

<div class="col-md-3">
<label for="inputFirstName" class="form-label">To</label>
<input type="date" name="end_date" class="form-control" value="<?=$end_date;?>" required>
</div>

<div class="col-md-4 mt-3 align-self-end">
<input type="submit" name="Submit" class="btn btn-primary px-3" value="Search">
</div>
</div>
</form>
<div class="row">
  <div class="col-md-3 mt-4">
<h6>Total No.of Bills: <b><?=$TotalPendingBills;?></b></h6>
</div>
<div class="col-md-4 mt-4">
<h6>Total Pending Amount: <b>Rs.<?=$TotalBalanceAmount?></b></h6>
</div>

</div>
</div>
</div>
<? $select_order=mysqli_query($conn,"select * from order_confirmation where balance_amount>0 and is_deleted=0 and is_pending=0 $pendingpayment_qry $subqry order by id desc ");
if(mysqli_num_rows($select_order)>>0){  
?>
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
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th class="d-none">SNo</th>
<th>Date</th>
<th>Customer Details</th>
<th>Total Amount</th>
<th>Paid Amount</th>
<th>Pending Amount</th>
<th>Close Bill</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_order=mysqli_fetch_array($select_order))
{ 
$SNo = $SNo + 1; 
$id=$row_order['id'];
$total_amount=$row_order['total_order_amount'];
$balance_amount=$row_order['balance_amount'];
$customer_name=$row_order['customer_name'];
$customer_mobile=$row_order['mobile'];
$customer_detail=$customer_name.' <br> '.$customer_mobile;
$Invoice_date=date("d-m-Y", strtotime($row_order['created_datetime']));
$days_difference = (strtotime($currentDate) - strtotime($Invoice_date)) / (60 * 60 * 24);
?>
<tr>
<td class="d-none"><?=$SNo; ?></td>
<td><?=$Invoice_date; ?><span class="different-daylabel <? if($days_difference >= 60){ echo "bg-red"; } else{ echo "bg-payment-warning"; } ?>"><?=$days_difference; ?></span></td>
<td><?=$customer_detail; ?></td>
<td>Rs.<?=$total_amount; ?></td>
<td>Rs.<?=$total_amount-$balance_amount; ?></td>
<td>Rs.<?=$balance_amount; ?></td>
<td><button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$id; ?>)">Close Bill</button></td>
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
<h5 class="mb-0 text-primary color-0d6f00">Close Bill</h5>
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
data: "id="+val+"&act=closebill",
success: function(result){
$("#output").html(result);
}});
}
</script>


<?php
}
include 'template.php';
?>