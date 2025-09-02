<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
if($_SESSION['USERTYPE']!=0){header('location:home.php');}
$ID=$_GET['id'];
$act=$_GET['act'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
if($_SESSION['USERTYPE']!=0){header('location:home.php');}
$DATE = date('Y-m-d');
$TIME = date('H:i:s');
$Usertype=$_SESSION['USERTYPE'];

$sel_values=mysqli_query($conn,"select * from order_confirmation where id = '$ID'"); 
$row_R=mysqli_fetch_array($sel_values);
foreach($row_R as $K1=>$V1) $$K1 = $V1;

if($Submit=='Return Product')
{
if($warehouse_name=="Admin"){
$user_type= "0";
$Warehouse_id="1001";
$Warehouse_name="Admin";
}else{
$user_type= "1";
$Warehouse_id=$warehouse_id;
$Warehouse_name=$warehouse;
}
$OrderProductId_count=count($OrderProductId);
$TotalReturnGSTAmount = 0;
$TotalReturnDiscountAmount = 0;
$TotalReturnProductAmount = 0;
$TotalReturnOrdersAmount = 0;
$DeleteCount = 0;
for($i=0; $i<=$OrderProductId_count; $i++)
{
if($OrderProductId[$i] !='' && $return_qty[$i] !='')
{
$select_product=mysqli_query($conn,"select product.id as ProductId,product.category_name,ordered_products.* from ordered_products inner join product on product.product_name=ordered_products.product_name where ordered_products.id ='$OrderProductId[$i]'"); 
$row_product=mysqli_fetch_array($select_product);
$ProductId=$row_product['ProductId'];
$ProductNameS = $row_product['product_name'];
$Category_name=$row_product['category_name'];
$Variant=$row_product['variant'];
$ProductRate=$row_product['rate'];
$ProductQty=$row_product['quantity'];
$Productdiscount=$row_product['discount'];
$ProductAmount=$row_product['product_amount'];
$Productgst=$row_product['gst'];
$OrderQty = $ProductQty - $return_qty[$i];
$ReturnQty = $return_qty[$i];

$ProductAmountRate=round(($ProductRate*$OrderQty),2);
$ProductReturnRate2 = round(($ProductRate*$ReturnQty),2);

// $GSTAmount = ($ProductRate/100) * $Productgst;
// $DiscountAmount = ($ProductRate/100) * $Productdiscount;

if($OrderQty > 0){
if($Productdiscount >> 0){
$DiscountAmount2 = ($ProductAmountRate/100) * $Productdiscount;
$ProductAmountRate = round($ProductAmountRate - $DiscountAmount2,2);
}else{
$DiscountAmount2=0;
}

$GSTAmount2 = ($ProductAmountRate/100) * $Productgst;
$TOtalProductAmounts = $ProductAmountRate+$GSTAmount2;

$update_orderproducts=mysqli_query($conn,"update ordered_products set quantity='$OrderQty', gst_amount='$GSTAmount2', discount_amount='$DiscountAmount2', total_amount='$TOtalProductAmounts', product_amount='$ProductAmountRate', created_datetime = '$currentTime' where id='$OrderProductId[$i]'");
}else{
$DeleteCount = $DeleteCount+1;
$delete_orderproducts=mysqli_query($conn,"delete from ordered_products where id='$OrderProductId[$i]'");
}


if($Productdiscount >> 0){
$DiscountReturnAmount2 = ($ProductReturnRate2/100) * $Productdiscount;
$ProductReturnRate2 = round($ProductReturnRate2 - $DiscountReturnAmount2,2);
$TotalReturnDiscountAmount = $TotalReturnDiscountAmount+$DiscountReturnAmount2;
}else{
$DiscountReturnAmount2=0;
}

$GSTReturnAmount2 = ($ProductReturnRate2/100) * $Productgst;
$TOtalReturnProductAmounts = $ProductReturnRate2+$GSTReturnAmount2;

$TotalReturnGSTAmount = $TotalReturnGSTAmount+$GSTReturnAmount2;
$TotalReturnProductAmount = $TotalReturnProductAmount+$ProductReturnRate2;
$TotalReturnOrdersAmount = $TotalReturnOrdersAmount+$TOtalReturnProductAmounts;

$insert_orderreturn=mysqli_query($conn,"insert into return_products set invoice_id='$ID', category_name ='$Category_name', variant='$Variant', product_name='$ProductNameS', rate='$ProductRate', quantity = '$ReturnQty', product_amount = '$ProductReturnRate2', gst = '$Productgst', gst_amount = '$GSTReturnAmount2', discount = '$Productdiscount', discount_amount = '$DiscountReturnAmount2', total_amount = '$TOtalReturnProductAmounts', created_datetime = '$currentTime'");

$sel_stock=mysqli_query($conn,"select balance_stock from stock where product_id='$ProductId' and user_type='$user_type' and from_id='$warehouse_id' order by id desc limit 1"); 

$row_stock=mysqli_fetch_array($sel_stock);
$balance_stock=$row_stock['balance_stock'];
$BalanceStock = $balance_stock+$return_qty[$i];
$insert_stock_out=mysqli_query($conn,"INSERT INTO stock set transfer_id='$ID', from_id='$Warehouse_id', to_id='$customer_id', category_name='$Category_name', product_id='$ProductId', product_name='$ProductNameS', type='IN', user_type='$user_type', is_sales='0', stock='$return_qty[$i]', balance_stock='$BalanceStock', is_return='1', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'  ");

}
}
$Confirmproductamount = $product_amount-$TotalReturnProductAmount;
$ConfirmGST = $gst_amount-$TotalReturnGSTAmount;
$ConfirmtotalOrder = $total_order_amount-$TotalReturnOrdersAmount;
$ConfirmBalanceAmount = $balance_amount-$TotalReturnOrdersAmount;
if($TotalReturnDiscountAmount !=''){
$ConfirmtotalDiscount = $discount_amount-$TotalReturnDiscountAmount;
}
$sel_product_empty = mysqli_query($conn,"select * from ordered_products where invoice_id='$ID'");
if(mysqli_num_rows($sel_product_empty) == 0){
$subqry = ',is_deleted=1';
}
$update_OrderConfirmation=mysqli_query($conn,"update order_confirmation set product_amount='$Confirmproductamount', gst_amount='$ConfirmGST', discount_amount='$ConfirmtotalDiscount', total_order_amount='$ConfirmtotalOrder', balance_amount='$ConfirmBalanceAmount'  $subqry where id='$ID'");

 $insert_payment=mysqli_query($conn,"insert into order_payment set order_id='$ID',is_return='1',payment_date='$currentDate', type='IN', customer_id = '$customer_id', customer_name = '$customer_name', total_amount='$ConfirmtotalOrder',paid_amount='$TotalReturnOrdersAmount',balance='$BalanceAmount',remarks='',created_by = '".$_SESSION['UID']."', created_datetime = '$currentTime' ");
if($insert_payment){
	
$msg = 'Product Returned Successfully';
header('Location:list-invoice.php?msg='.$msg);
}

}


?>
<body >
<form action="#" method="post" enctype="multipart/form-data" name="form1">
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
<h5 class="text-uppercase mb-0">Return Product</span></h5>
 <a href="list-invoice.php" class="btn btn-danger">Back</a>
</div>
<hr>
<div class="card-title row g-3 ">

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Warehouse Name</label>
<p><?=$warehouse_name; ?></p>
</div>
<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Customer Name</label>
<p><?=$customer_name; ?></p>
</div>

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Invoice No.</label>
<p><?=$invoice_num; ?></p>
</div>

</div>
<div id="productSection" class=" mt-4 mb-3 " >
<div class="bg-3f663a text-center rounded-1">
<h5 class="text-white py-1">Return Product</h5>
</div>
<div class="px-2" id="Regular" >
<div id="frm_scents">

<div class="row g-2 mt-1 mb-2">
<div class="w-20">
<label for="inputLastName" class="form-label mt-20 mb-0">Product Name</label>
</div>
<div class="w-11">
<label for="inputLastName" class="form-label mt-20 mb-0">Rate</label>
</div>
<div class="w-11">
<label for="inputLastName" class="form-label mt-20 mb-0">Qty.</label>
</div>
<div class="w-10">
<label for="inputLastName" class="form-label mt-20 mb-0">Discount</label>

</div>
<div class="w-10">
<label for="inputLastName" class="form-label mt-20 mb-0">GST (%)</label>
</div>

<div class="w-10">
<label for="inputLastName" class="form-label mt-20 mb-0">Return Qty</label>
</div>


<div class="w-12">
<label for="inputLastName" class="form-label mt-20 mb-0">Total</label>

</div>

</div>

<? 
$SNo = 0;
$sel_product=mysqli_query($conn,"select * from ordered_products where invoice_id = '$ID'"); 
while($row_product=mysqli_fetch_array($sel_product))
{ 
$SNo = $SNo + 1; 
$OrderProductId=$row_product['id'];  
$variant=$row_product['variant'];  
$product_name=$row_product['product_name'];
$brand_name=$row_product['brand_name'];
$rate=$row_product['rate'];
$quantity=$row_product['quantity'];
$gst=$row_product['gst'];
$total_amount=$row_product['total_amount'];
$estimated_delivery=$row_product['estimated_delivery'];
$package_percent=$row_product['package_percent'];
$remarks=$row_product['remarks'];
$discount=$row_product['discount'];
?>

<div class="row my-1" id="p_scents">


<div class="w-20" id="product<?=$SNo?>">
<h6><?=$product_name; ?></h6>
<input type="hidden" name="OrderProductId[]" value="<?=$OrderProductId; ?>">
</div>
<div class="w-11">
<p>₹<span id="rate<?=$SNo?>" ><?=$rate;?></span></p>

</div>
<div class="w-11">
<div class="d-flex gap-2 align-items-center">
<p id="quantity<?=$SNo?>" class="color-red fw-600"><?=$quantity;?></p>
</div>
</div>

<div class="w-10">
<div class="input-group">
<p ><span id='discount<?=$SNo?>'><?=$discount;?></span> %</p>
</div>
</div>

<div class="w-10">
<p ><span  id='gst<?=$SNo?>'><?=$gst;?> %</p>
</div>
<div class="w-10">
<div class="input-group">
<input type="number" class="form-control p-qnt" id="return_quantity<?=$SNo?>" name="return_qty[]" step="any" onchange="getTotal(<?=$SNo?>)"  min="1"  max="<?=$quantity;?>" value="" >
</div>
</div>
<div class="w-12">
<label class="ItemTotal fw-6" id="tot<?=$SNo?>">₹<?=$total_amount;?></label>
<input type="hidden" id="tot_val<?=$SNo?>" name="total_amount[]" value="<?=$total_amount;?>">
</div>
</div>
<? } ?>

</div>
<hr>

</div>
<div class="col-12 mt-3" >
<input type="submit" name="Submit" class="btn btn-primary px-3" value="Return Product" >
</div> 

</div>
</div> </div></div></div></div></div>
</form>
</div></div>

<script>
function getTotal(row_id){
order_quantity=$("#quantity"+row_id).html();
return_quantity=$("#return_quantity"+row_id).val();
rate=$("#rate"+row_id).html();
Discount=$("#discount"+row_id).html();
quantity = parseInt(order_quantity) - parseInt(return_quantity);
gst=$("#gst"+row_id).html();
total=rate*quantity;
if(Discount > 0){
total = parseFloat(total) - (parseFloat(total)/100) * parseFloat(Discount);
}
if(gst!='0'){
tot_gst=(parseFloat(total)+((parseFloat(total)*(parseFloat(gst)/100)))).toFixed(2);
}else{
tot_gst=(total).toFixed(2);
}
$("#tot"+row_id).html('₹'+tot_gst);
$("#tot_val"+row_id).val(tot_gst);
}
</script> 

<?php

}

include 'template.php';

?>