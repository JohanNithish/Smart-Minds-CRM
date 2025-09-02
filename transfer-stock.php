<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
if($_SESSION['USERTYPE']!=0){header('location:home.php');}
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Usertype=$_SESSION['USERTYPE'];
if($Submit=='Add')
{

if (!empty($stock)) {
$sel_warehouse_name=mysqli_query($conn,"select * from warehouse where id='$warehouse_id' "); 
$row_warehouse_name=mysqli_fetch_array($sel_warehouse_name);
$warehouse_name=$row_warehouse_name['warehouse_name'];
$stock_count=count($stock);
$num_products=count(array_filter($stock));
if($stock_count!=0){

$insert_transfer_stock=mysqli_query($conn,"INSERT INTO order_stock set user_type='$Usertype', warehouse_name='$warehouse_name', type='OUT', num_products='$num_products', from_id='".$_SESSION['UID']."', to_id='$warehouse_id', ref_num='$delivery_challan', other_details='$other_details', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'  ");
$transfer_id = $conn->insert_id;

foreach ($stock as $i => $value)
{
if($value !="")
{ 

$sel_stock=mysqli_query($conn,"select balance_stock from stock where product_id='$product_id[$i]' and user_type='$Usertype' and from_id='".$_SESSION['UID']."' order by id desc limit 1"); 

$row_stock=mysqli_fetch_array($sel_stock);
$balance_stock=$row_stock['balance_stock'];
$BalanceStock = $balance_stock-$stock[$i];

$insert_stock_out=mysqli_query($conn,"INSERT INTO stock set transfer_id='$transfer_id', from_id='".$_SESSION['UID']."', to_id='$warehouse_id', product_id='$product_id[$i]', product_name='$product_name[$i]', type='OUT', user_type='$Usertype', category_name='$category_name[$i]', stock='$stock[$i]', balance_stock='$BalanceStock', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'  ");


$sel_stock_warehouse=mysqli_query($conn,"select balance_stock from stock where product_id='$product_id[$i]' and user_type='1' and from_id='$warehouse_id' order by id desc limit 1"); 

$row_stock_warehouse=mysqli_fetch_array($sel_stock_warehouse);
$balance_stock_2=$row_stock_warehouse['balance_stock'];
$BalanceStock_2 = $balance_stock_2+$stock[$i];

$insert_stock_in=mysqli_query($conn,"INSERT INTO stock set transfer_id='$transfer_id', from_id='$warehouse_id', to_id='".$_SESSION['UID']."', product_id='$product_id[$i]', product_name='$product_name[$i]', type='IN', user_type='1', stock='$stock[$i]', category_name='$category_name[$i]', balance_stock='$BalanceStock_2', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'  ");
}

}
}

if($insert_stock_out && $insert_stock_in)
{
$msg = 'Stock Transfered Successfully';

echo "<script>
 window.location.href = 'list-transfer-stock.php?msg=".$msg."';
window.open('export-stock.php?id=".$transfer_id."', '_blank');
</script>";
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
<form action="#" method="post" enctype="multipart/form-data" id="formData" name="form1">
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


<div class="row justify-content-center" id="form-design">
<div class="col-xl-12">
<div class="card bg-theme border-top border-0 border-4 border-primary wow fadeInUp">
<div class="card-body p-5">
  <div class="d-flex justify-space-between align-items-center">
  <h5 class="text-uppercase mb-0">Stock Transfer</h5>
 <?if($CountQtn>>0){?> <a href="<?=$_SERVER['HTTP_REFERER'];?>" class="btn btn-danger">Back</a><?}?> 
  </div>
<hr>
<div class="card-title row g-3">
<div class="col-md-3">
<label for="inputFirstName" class="form-label">Select Warehouse</label>
<select class="single-select" name="warehouse_id" id="warehouse_id" required>
<option value="">Select Warehouse</option>
<? 
$sql_warehouse=mysqli_query($conn,"select * from  warehouse where status='1' ORDER BY warehouse_name asc"); 
while($row_warehouse=mysqli_fetch_array($sql_warehouse))
{
?>
<option value="<?=$row_warehouse['id']?>" <? if($row_warehouse['id'] == $to_id ) { ?>selected
<? } ?> ><?=$row_warehouse['warehouse_name'];?></option>
<?
}
?>
</select>
</div>
<div class="col-md-3">
<label for="inputFirstName" class="form-label">Delivery Challan Number</label>
<input type="text" class="form-control" id="delivery_challan" name="delivery_challan" placeholder="Delivery Challan Number">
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
<th width="74%">Product<br>Name</th>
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
</div></div></div>

<div id="preview-design" class="preview-design">
</div>


</div>
</form>


<script>
function getbalance(id,total,val){
if(val==0 || val==""){$("#stock"+id).val(""); val=0;}
else if (parseFloat(val) > parseFloat(total)) {
$("#stock"+id).val(total);
val=total;
}
balance_stock=parseFloat(total)-parseFloat(val);
$("#balance_stock"+id).html(balance_stock);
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

function getproduct(val){
$.ajax({
url: "ajax-product.php", 
type: "POST",
success: function(result){
$("#result").html(result);
}});
}

function backbtn (val){
$("#preview-design").hide();
$("#form-design").show();
}

function getpreview() {
$('#example').DataTable().search('').draw();
warehouse=$("#warehouse_id").val();
delivery_challan=$("#delivery_challan").val();
if(warehouse=='' || delivery_challan==''){
alert("Please select a warehouse and enter delivery challan number.");
return false;
}
let hasValue = $("input[name='stock[]']").toArray().some(input => $.trim($(input).val()) !== "");
if (hasValue) {
var formData = $("#formData").serialize();
$.ajax({
type: "POST",
url: "ajax-preview-stock.php", 
data: formData,
success: function (result) {
$("#preview-design").html(result);
$("#preview-design").show();
$("#form-design").hide();
}
});
}else{ 
alert("Please enter at least one stock before preview.");
}
}
    

</script> 
</body>
<?php
}
include 'template.php';
?>