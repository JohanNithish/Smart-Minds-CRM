<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
if($_SESSION['USERTYPE']!=0){header('location:home.php');}
$Usertype=$_SESSION['USERTYPE'];
if($Submit=='Add')
{
if (!empty($stock)) {

$sel_vendor_name=mysqli_query($conn,"select * from vendor where id='$vendor_id' "); 
$row_vendor_name=mysqli_fetch_array($sel_vendor_name);
$vendor_name=$row_vendor_name['company_name'];

$stock_count=count($stock);
$num_products=count(array_filter($stock));
$insert_transfer_stock=mysqli_query($conn,"INSERT INTO order_stock set user_type='$Usertype', warehouse_name='$vendor_name', type='IN', num_products='$num_products', from_id='".$_SESSION['UID']."', to_id='$vendor_id', ref_num='$vendor_invoice_num', other_details='$other_details', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'");

$transfer_id = $conn->insert_id;


foreach ($stock as $i => $value)
{
if($value !="")
{ 
$sel_stock=mysqli_query($conn,"select balance_stock from stock where product_id='$product_id[$i]' and user_type='$Usertype' and from_id='".$_SESSION['UID']."' order by id desc limit 1"); 
$row_stock=mysqli_fetch_array($sel_stock);
$balance_stock=$row_stock['balance_stock'];
$BalanceStock = $stock[$i]+$balance_stock;

$insert_stock=mysqli_query($conn,"INSERT INTO stock set transfer_id='$transfer_id', from_id='".$_SESSION['UID']."', to_id='$vendor_id', product_id='$product_id[$i]', category_name='$category_name[$i]', product_name='$product_name[$i]', type='IN', user_type='$Usertype', stock='$stock[$i]', balance_stock='$BalanceStock', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'  ");

}
}

if($insert_stock)
{
$msg = 'Stock Added Successfully';
header('Location:stock-in.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
else
{
$alert_msg = 'Please add at least one stock item';
}
}
?>
<body onload="getproduct();">
<form action="#" method="post" enctype="multipart/form-data" onsubmit="submitform(event);" id="formData" name="form1">
<div class="row form-label">
<? if($msg !=''){ ?>
<div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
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
<div class="row justify-content-center" id="form-design">
<div class="col-xl-12">
<div class="card bg-theme border-top border-0 border-4 border-primary wow fadeInUp">
<div class="card-body p-5">
  <div class="d-flex justify-space-between align-items-center">
  <h5 class="text-uppercase mb-0">Stock In</h5>
 <!-- <a href="stock-in.php" class="btn btn-danger">Back</a> -->
  </div>
<hr>
<div class="card-title row g-3">
<div class="col-md-3">
<label for="inputFirstName" class="form-label">Select Vendor</label>
<select class="single-select" name="vendor_id" required>
<option value="">Select Vendor</option>
<? 
$sql_vendor=mysqli_query($conn,"select * from  vendor where status='1' ORDER BY company_name asc"); 
while($row_vendor=mysqli_fetch_array($sql_vendor))
{
?>
<option value="<?=$row_vendor['id']?>" <? if($row_vendor['id'] == $vendor_id ) { ?>selected
<? } ?> ><?=$row_vendor['company_name'];?> (<?=$row_vendor['contact_person_name'];?> - <?=$row_vendor['mobile'];?>)</option>
<?
}
?>
</select>
</div>

<div class="col-md-3">
<label for="inputFirstName" class="form-label">Vendor Invoice Number</label>
<input type="text" name="vendor_invoice_num" id="vendor_invoice_num" class="form-control" value="<?=$vendor_invoice_num;?>" placeholder="Vendor Invoice Number" required>
</div>
<div class="col-md-3">
<label for="inputFirstName" class="form-label">Other Detials</label>
<textarea class="form-control" rows="2" id="other_details" name="other_details" placeholder="Other Detials"></textarea>
</div>
<div class="col-7" id="result">
	
</div>
<div class="col-5 d-none" id="stockview">
<h5 class="mt-2">Preview Stock</h5>
<div class="card-body ps-0 py-2">
<div class="table-responsive">
<table  class="table table-bordered stock-table" style="width:100%">
<thead>
<tr>
<th width="74%">Product Name</th>
<th width="26.5%">Stock</th>
</tr>
</thead>
<tbody id="stockpreview">

</tbody>
</table>
</div>
</div>
</div>

</div>

</div>
</div>
</div></div></div>
</div>
</form>
<script>

function getbalance(id, total, val) {
if(val==""){val=0};
total_stock=parseFloat(total)+parseFloat(val);
$("#total_stock"+id).html(total_stock);

let productName = $("#show_product"+id).html();
previewlen=$("#stockpreview tr").length;
Sno=parseFloat(previewlen)+parseFloat(1);
if (val > 0) {
$('#stockview').removeClass("d-none");
if ($("#row_"+id).length === 0) {
$("#stockpreview").append('<tr id="row_'+id+'"><td>'+productName+'</td><td>'+val+'</td></tr>');
}else{
$("#row_"+id).html('<td>'+productName+'</td><td>'+val+'</td>');	
}
} else {
$("#row_"+id).remove();
if($("#stockpreview tr").length == 0){
$('#stockview').addClass("d-none");
}
}
}

function submitform(event) {
$('#example').DataTable().search('').draw();
if (!$("input[name='stock[]']").filter((_, input) => $.trim($(input).val()) !== "").length) {
alert("Please enter at least one stock.");
event.preventDefault();
} else if (!confirm('Are you sure you want to add stock?')) {
event.preventDefault();
}
	

}

function getproduct(){
$.ajax({
url: "ajax-stock.php", 
type: "POST",
// data: "category_name=1",
success: function(result){
$("#result").html(result);
}});
}
</script> 
</body>
<?php
}
include 'template.php';
?>