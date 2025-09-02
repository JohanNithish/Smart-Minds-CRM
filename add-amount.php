<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$DATE = date('Y-m-d');

if($CustomerName !=''){
$select_item=mysqli_query($conn,"select * from customer where mobile='$CustomerName'  "); 
$row_R=mysqli_fetch_array($select_item);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
$CustomerIds = $row_R['id'];
$CustomerNames = $row_R['customer_name'];
}

$sel_orderpayemnt = mysqli_query($conn,"
SELECT
  SUM(CASE WHEN Type = 'IN' THEN paid_amount ELSE 0 END) AS TotalIN,
  SUM(CASE WHEN Type = 'OUT' THEN paid_amount ELSE 0 END) AS TotalOut
FROM order_payment where customer_id='$CustomerIds'");
$rowCustomerAmount = mysqli_fetch_array($sel_orderpayemnt);
$InAmount = $rowCustomerAmount['TotalIN'];
$OutAmount = $rowCustomerAmount['TotalOut'];
$BalanceAmount = $OutAmount - $InAmount;

if($Submit=='Pay Bill')
{
 $insert_payment=mysqli_query($conn,"insert into order_payment set order_id='0',is_return='0',payment_date='$paid_date', type='IN', customer_id = '$CustomerIds', customer_name = '$CustomerNames', total_amount='',paid_amount='$PaidAmount',balance='$BalanceAmount',remarks='',created_by = '".$_SESSION['UID']."', created_datetime = '$currentTime' ");
 $LastPayment_id = $conn->insert_id;

if($insert_payment){
$InvoiceCount=count($InvoiceAmount);
for($i=0; $i<=$InvoiceCount; $i++)
{
if($InvoiceAmount[$i] !='')
{
$INvoiceAmounts = $InvoiceAmount[$i];
$insert_payment2=mysqli_query($conn,"insert into invoice_payment set order_id='$OrderIDS[$i]',payment_id='$LastPayment_id',amount='$INvoiceAmounts', created_datetime = '$currentTime' ");
$SelBalAmount =mysqli_query($conn,"select balance_amount from order_confirmation where id = '$OrderIDS[$i]'"); 
$row_balance = mysqli_fetch_array($SelBalAmount);
$OrderBalanceAmount = $row_balance['balance_amount'] - $INvoiceAmounts;
if($OrderBalanceAmount <=0){
$OrderBalanceAmount=0;
$Statusqry = ", status='Paid'";
}
$update_order=mysqli_query($conn,"update order_confirmation set balance_amount='$OrderBalanceAmount' $Statusqry where id='$OrderIDS[$i]'"); 
if($update_order){
$msg = 'Amount Added Successfully';
header('Location:add-amount.php?msg='.$msg);
}
}
}
}
}
?>
<body>

<div class="row form-label">
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Successfully</h6>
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
<h6 class="mb-0 text-white">Error</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
</div>
<div class="row justify-content-center">
<div class="col-xl-12">
<div class="card bg-theme border-top border-0 border-4 border-primary wow fadeInUp">
<div class="card-body p-5">
<div class="d-flex justify-space-between align-items-center">
<h5 class="text-uppercase mb-0"><span></span></h5>
<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<!-- <a href="pending-bill.php" class="btn btn-danger" >Back</a>
 -->
</div>
</div>
</div>

<form action="#" method="post" class="row g-3 mb-3" enctype="multipart/form-data">
<div class="col-md-4 mt-20">
<label class="form-label">Select Customer</label>
<div id="product">
<select class="single-select" name="CustomerName" id="CustomerName" required>
<option  value="">Select</option>
<? 
$sql_customer=mysqli_query($conn,"select * from customer where 1=1 and status=1 ORDER BY customer_name asc"); 
while($row_customer=mysqli_fetch_array($sql_customer))
{
?>
<option value="<?=$row_customer['mobile']?>" <? if($row_customer['mobile'] == $CustomerName ) { ?>selected
<? } ?> ><?=$row_customer['customer_name'];?> - <?=$row_customer['mobile'];?></option>
<?
} 
?>
</select>
</div>
</div>

<div class="col-md-4 d-flex gap-2 align-self-end">
<input type="submit" class="btn btn-primary px-4" name="Sub" value="Search">
<a href="add-amount.php" class="btn btn-danger px-2">Clear all</a>
</div>
</form>
<hr>
<? if($CustomerName !='' && $BalanceAmount >> 0){?>
<form action="#" method="post" enctype="multipart/form-data" name="Form2">
<div class="card-title row align-items-center">
  <div class="col-xl-12 col-12" >
<h6 for="inputLastName" class="form-label mt-20">Customer Name : <?=$customer_name; ?> | Mobile :  <?=$mobile; ?>  </h6>
<h5 class=" mt-3">Balance Amount : <span class="color-red">Rs. <?=$BalanceAmount; ?></span></h5>
</div>
<hr>
 <div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Paid Date</label>
<input type="date" class="form-control p-qnt" id="paid_date" name="paid_date" placeholder="Date" value="<?=$currentDate;?>" required="">
</div>

 <div class="col-lg-3">
<label for="inputAddress" class="form-label">Amount</label>
<input type="number" class="form-control" name="PaidAmount" id="PaidAmount" onkeyup="getpaid();" value=""  max="<?=$BalanceAmount;?>" required="">
<input type="hidden" class="form-control" name="CustomerIds" value="<?=$CustomerIds; ?>" id="CustomerIds" required="">

<input type="hidden" class="form-control" name="CustomerNames" value="<?=$CustomerNames; ?>" id="CustomerNames" required="">

</div>

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Remarks</label>
<input type="text" class="form-control p-qnt" id="remarks" name="remarks" placeholder="Remarks" value="" required>
</div>


</div>
<div id="productSection" class=" mt-4 mb-3 " >
<div class="bg-3f663a text-center rounded-1">
<h5 class="text-white py-1">Invoice Details</h5>
</div>
<div class="px-2" id="Regular" >
<div id="frm_scents">

<div class="row g-2 mt-1 mb-2">

<div class="w-20">
<label for="inputLastName" class="form-label mt-20 mb-0 fw-semibold">Invoice No</label>

</div>
<div class="w-17">
<label for="inputLastName" class="form-label mt-20 mb-0 fw-semibold">Date</label>

</div>

<div class="w-15">
<label for="inputLastName" class="form-label mt-20 mb-0 fw-semibold">Total</label>

</div>
<div class="w-20">
<label for="inputLastName" class="form-label mt-20 mb-0 fw-semibold">Balance</label>
</div>
<div class="w-20">
<label for="inputLastName" class="form-label mt-20 mb-0 fw-semibold">Amount</label>
</div>
</div>
<hr/>

<div id="payment">

<? $select_invoice=mysqli_query($conn,"select * from order_confirmation where mobile='$CustomerName' and is_pending=0");
$SNo=0;

while ($row_invoice=mysqli_fetch_array($select_invoice)) {
$SNo = $SNo+1;
$InvocieNum=$row_invoice['invoice_num'];
$OrderIDS=$row_invoice['id'];
$created_datetime=$row_invoice['created_datetime'];
$total_order_amount=$row_invoice['total_order_amount'];
$balance_amount=$row_invoice['balance_amount'];



?>
<div class="row PayentDetails mb-3">
  <div class="w-20 align-self-center">  <label class="ItemTotal fw-6 " id=""><?=$InvocieNum; ?></label> 


</div>
<div class="w-17">   <label class="ItemTotal fw-6 " id=""><?=date('d-m-Y',strtotime($created_datetime)); ?></label></div>
<div class="w-15"> 
<label class="ItemTotal fw-6 " id="">₹ <?=$total_order_amount; ?></label>
</div>  

<div class="w-20">
<label class="ItemTotal fw-6 " id="">₹ <?=$balance_amount; ?></label>
</div> 

<div class="w-20" id="addScnt">
<? if($balance_amount >0){?>
	   <input type="hidden" class="form-control p-qnt" id="OrderIDS" name="OrderIDS[]" value="<?=$OrderIDS; ?>">
<input type="number" class="form-control p-qnt" id="InvoiceAmount" name="InvoiceAmount[]" onkeyup="getpaid();"  max="<?=$balance_amount;?>"  value=""><? }else{ echo "<span class='color-red'>Paid</span>"; } ?>
</div>
</div>

<? } ?>



</div>

</div>
<hr>

<div class="col-md-12">
<div class="col-6 " >
<input type="submit" name="Submit" class="btn btn-primary px-3" value="Pay Bill" id="PayBills" disabled>
</div>
</div>
</div>


</div>

</div> 
</div>
</div>
</div>

</form>
<? } ?>
<script>
function getpaid(){
var PaidAmount = $("#PaidAmount").val();
let total = 0;
$('input[name="InvoiceAmount[]"]').each(function() {
let value = parseFloat($(this).val()) || 0; 
total += value;
});
if((PaidAmount > 0) && (PaidAmount == total)){
$("#PayBills").removeAttr("disabled");
}else{
$("#PayBills").attr("disabled",true);
}
}
</script>  
<?
}
include 'template.php';

?>