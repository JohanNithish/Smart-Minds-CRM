<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Usertype=$_SESSION['USERTYPE'];


if($Sub=='Search')
{
if($CustomerName !=''){
$subqry .= " and (customer_id = '".$CustomerName."')";
}
if($fromDate !='' && $endDate !='')
{
$subqry2 .=" and (date(payment_date) BETWEEN '".$fromDate."' and '".$endDate."')";
$subqrypayment .=" and (date(payment_date) BETWEEN '".$fromDate."' and '".$endDate."')";

$closequery2 ="and (date(payment_date) < '".$fromDate."')";
$closequerypayment ="and (date(payment_date) < '".$fromDate."')";
}
}

if($closequery2 !='')
{
$Close_values = mysqli_query($conn,"
SELECT
  SUM(CASE WHEN Type = 'IN' THEN paid_amount ELSE 0 END) AS TotalIN,
  SUM(CASE WHEN Type = 'OUT' THEN paid_amount ELSE 0 END) AS TotalOut
FROM order_payment where 1=1 $subqry $closequerypayment");

if(mysqli_num_rows($Close_values) >> 0){
$rowCustomerAmount = mysqli_fetch_array($Close_values);
$TotalInAmount = $rowCustomerAmount['TotalIN'];
$TotalOutAmount = $rowCustomerAmount['TotalOut'];
$TotalClose = $TotalOutAmount - $TotalInAmount;
}
}
if($TotalClose == ''){
$TotalClose=0;
}
?>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h5 class="mb-0 text-dark">Customer Ledger</h5>
</div>
<hr/>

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
<option value="<?=$row_customer['id']?>" <? if($row_customer['id'] == $CustomerName ) { ?>selected
<? } ?> ><?=$row_customer['customer_name'];?> - <?=$row_customer['mobile'];?></option>
<?
} 
?>
</select>
</div>
</div>
<div class="col-md-2 mt-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate;?>" name="fromDate">
</div>
<div class="col-md-2 mt-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate;?>" name="endDate">
</div>
<div class="col-md-4 d-flex gap-2 align-self-end">
<input type="submit" class="btn btn-primary px-4" name="Sub" value="Search">
<a href="customer-ledger.php" class="btn btn-danger px-2">Clear all</a>
</div>
</form>

<h6 class="mb-0 mt-5 text-uppercase">Customer Ledger</h6>
<hr>
<?
if($subqry !=''){
$select_customer_ledger=mysqli_query($conn,"SELECT * from order_payment WHERE 1 $subqry $subqrypayment ORDER BY payment_date, id"); 

$sql_customer_details=mysqli_query($conn,"select * from customer where status=1 and id='$CustomerName' "); 
$row_customer_details=mysqli_fetch_array($sql_customer_details);
global $customer_name;
global $address;
global $state;
global $pin_code;
global $mobile;
global $email;
global $gst;

$customer_name=$row_customer_details['customer_name'];
$address=$row_customer_details['address'];
$state=$row_customer_details['state'];
$pin_code=$row_customer_details['pin_code'];
$mobile=$row_customer_details['mobile'];
$email=$row_customer_details['email'];
$gst=$row_customer_details['gst'];
if($gst!=''){
	$GST="<br>Gst: ".$gst;
}

if(mysqli_num_rows($select_customer_ledger)>>0 ){ 
?>
<div class="table-responsive">

	<div>
		<h6 class="text-dark text-uppercase">Customer Details</h6>
<p ><?=$customer_name.',<br>'.wordwrap($address, 50, '<br>').',<br>'.$state.' - '.$pin_code.'.<br>Mobile: '.$mobile.'<br>Email: '.$email.$GST;?></p>
		</div>
<table id="example2" class="table table-striped table-bordered stock-table bg-white w-100">
<thead class="w-100">
	
<tr>
<th>Date</th>
<th>IN ( Paid )</th>
<th>OUT ( Sale )</th>
<th>Balance</th>
</tr>
</thead>
<tbody>

<tr class="trclose stock-ledger" >
<td class="points fw-700">Opening Amount</td>
<td class="text-center fw-700"></td>
<td class="text-center fw-700"></td>
<td class="fw-700"><?=$TotalClose; ?></td>
</tr>
<?   
$SNo = 0;
$TotalIN = 0; 
$TotalOUT = 0;
$BalanceAmount = $TotalClose;
while($row_stock=mysqli_fetch_array($select_customer_ledger))
{ 
$SNo = $SNo + 1; 
$product_id=$row_stock['product_id'];
$stockId=$row_stock['order_id'];
$Type=$row_stock['type'];
$PaidAmount=$row_stock['paid_amount'];
$is_return=$row_stock['is_return'];
$is_shortage=$row_stock['is_shortage'];
global $transaction_date;
$transaction_date=$row_stock['payment_date'];

if($Type == 'IN'){
$credit=$PaidAmount;
$TotalIN  = $TotalIN + $credit;
$Debit='';
$Credit = '₹ '.$credit;
$BalanceAmount = round($BalanceAmount - $credit,2);
$Details='';
if($is_return == 1){
$Details='<span class="color-red">( Product Return )</span>';
}
if($is_shortage == 1){
$Details='<span class="color-red">( Close Bill )</span>';
}
$InvoiceNum='';
}else{
$debit=$PaidAmount;
$TotalDebit  = $TotalDebit + $debit;
$Credit='';
$Debit = '₹ '.$debit;
$sel_orderconfirm = mysqli_query($conn,"select * from order_confirmation where id='$stockId'");
$row_orderconfirm = mysqli_fetch_array($sel_orderconfirm);
$InvoiceNum = $row_orderconfirm['invoice_num'];
$Details = '<a href="export-invoice.php?id='.$stockId.'" tooltip="Print" target="_blank" class="btn btn-add btn-sm ms-2"><i class="lni lni-eye"></i></a>';

$BalanceAmount =  round($BalanceAmount + $debit,2);
}

if($InvoiceNum !=''){
$InvoiceNum = ' ( Invoice No: '.$InvoiceNum.' ) ';
}else{
$InvoiceNum='';
}

if($SNo==1){
	global $starting_date;
	$starting_date=$transaction_date;
}
?>
<tr>
<td><?=date('d-m-y', strtotime($transaction_date))?> - <?=date('l', strtotime($transaction_date)); ?> <?=$InvoiceNum; ?> <?=$Details; ?></td>
<td><?=$Credit; ?></td>
<td><?=$Debit; ?></td>
<td>₹ <?=$BalanceAmount; ?></td>
</tr>

<? } ?>




<tr><td class="d-none"></td>
<td colspan="4" class="bg-light-success text-center"><b>Total</b></td>
<td class="d-none"></td>
<td class="d-none"></td>
</tr>
<tr class="d-none"><td class="d-none"></td>
<td colspan="4" class="bg-light-success text-center"></td>
<td class="d-none"></td>
<td class="d-none"></td>
</tr>
<tr>
<td class="text-right"></td>
<td><b> ₹ <? if($TotalIN!=''){echo $TotalIN;}else{echo $TotalIN="0";} ?> </b></td>
<td><b> ₹ <? if($TotalDebit!=''){echo $TotalDebit;}else{echo $TotalDebit="0";} ?></b></td>
<td><b> ₹ <? if($BalanceAmount!=''){echo $BalanceAmount;}else{echo $BalanceAmount="0";} ?></b></td>
</tr>

<tr>
<td colspan="4" class="bg-light-success"></td>
<td class="d-none"></td>
<td class="d-none"></td>
<td class="d-none"></td>
</tr>

<tr>
<td class="d-none"></td>
<td class="d-none"></td>
<td colspan="3" class="fw-bold text-end">
Total Paid Amount: 
</td>
<td colspan="1" class="fw-bold">
₹ <?=$TotalIN; ?>
</td>

</tr>


<tr>
<td class="d-none"></td>
<td class="d-none"></td>
<td colspan="3" class="fw-bold text-end">
Total Sales Amount: 
</td>
<td colspan="1" class="fw-bold">
₹ <?=$TotalDebit; ?>
</td>

</tr>



<tr>
<td class="d-none"></td>
<td class="d-none"></td>
<td colspan="3" class="fw-bold text-end">
Opening Amount:
</td>
<td colspan="1" class="fw-bold">
₹ <? if($TotalClose!=''){echo $TotalClose;}else{echo "0";} ?>
</td>

</tr>

<tr>
<td class="d-none"></td>
<td class="d-none"></td>
<td colspan="3" class="fw-bold text-end">
Closing Amount: 
</td>
<td colspan="1" class="fw-bold">

₹ <? $closingAmount=$TotalClose+$TotalDebit-$TotalIN; if($closingAmount!=''){echo $closingAmount;}else{echo "0";} ?>
</td>

</tr>



<!-- <tr class="d-none">
<td class="d-none"><?echo $SNo=$SNo+1; ?></td>
<td></td>
<td><b>Total Paid Amount</b></td>
<td><b>Total Sale Amount</b></td>
<td><b>Toal Balance Amount</b></td>
</tr> -->
</tbody>
</table>
</div>
<? } 
}elseif($product_name==''){echo "Select Customer";}else{echo "No Records Found";}?>
<script>
function getproduct(val,row_id){
$.ajax({
url: "fetch-stock-product.php", 
type: "POST",
data: "category_name="+val,
success: function(result){
$("#product").html(result);
}});
}
</script>


<? $customer_namess='ASDFGH';?>
<?php
}
include 'template.php';
?>