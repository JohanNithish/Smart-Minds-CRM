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
if($Usertype!=0){
$customerqury =" and created_by = '".$_SESSION['UID']."' ";
}

if($act=="quotation"){
$table_1="quotation";
$table_2="quotation_product where quotation_id = ".$ID."";
$subqry= " , quotation_id='".$ID."' , quotation_ref_num='".$quotation_ref_num."'";
}
else{
$table_1="order_confirmation";
$table_2="ordered_products where invoice_id = ".$ID."";
}

if($Submit=='Create Invoice')
{
$terms_condition=addslashes($terms_condition);
$select_warehouse = mysqli_query($conn, "select warehouse_name from warehouse where id = '$warehouse_name'");
$row_warehouse = mysqli_fetch_array($select_warehouse);
$warehouse = $row_warehouse['warehouse_name']; 
$select_customer = mysqli_query($conn, "select customer_name, mobile from customer where id = '$customer'");
$Row_customer=mysqli_fetch_array($select_customer);
$customer_name = $Row_customer['customer_name'];
$mobile = $Row_customer['mobile'];

if($warehouse_name=="Admin"){
$user_type= "0";
$Warehouse_id="1001";
$Warehouse_name="Admin";
}else{
$user_type= "1";
$Warehouse_id=$warehouse_name;
$Warehouse_name=$warehouse;
}
$products_count=count($product_name);
$status='Pending';

$insert_product=mysqli_query($conn,"insert into order_confirmation set customer_id = '$customer', customer_name = '$customer_name', terms_condition='$terms_condition', ref_num = '$ref_num',  mobile='$mobile', products_count='$products_count', user_type='$user_type', warehouse_id='$Warehouse_id', warehouse_name='$Warehouse_name', invoice_num='$invoice_num', ref_date='$ref_date', delivery_note='$delivery_note', payment_terms='$payment_terms', other_references='$other_references', is_pending='$is_pending', buyer_order_no='$buyer_order_no', dispatch_doc='$dispatch_doc', delivery_note_date='$delivery_note_date', dispatched_through='$dispatched_through', destination='$destination', delivery_terms='$delivery_terms', status='Pending', created_by=".$_SESSION['UID']." $subqry");
$invoice_id = $conn->insert_id;
$tot_count = 0;
$gst_amount = 0;
$total_gst_amount = 0;
$total_discount_amount = 0;
for($i=0; $i<=$products_count; $i++)
{
if($product_name[$i] !='')
{ 
$tot_count = $tot_count +1;
$product_amount=round(($rate[$i]*$quantity[$i]),2);
if($discount[$i] >> 0){
$DiscountAmount = ($product_amount/100) * $discount[$i];
$product_amount = round($product_amount - $DiscountAmount,2);
}else{
$DiscountAmount=0;
}
$Gst_amount=round(($product_amount*($gst[$i]/100)),2);
$gst_amount= round(($gst_amount + $Gst_amount),2);
$total_discount_amount= round(($total_discount_amount + $DiscountAmount),2);
$total_product_amount= round(($total_product_amount + $product_amount),2);

$total_order_amount = round(($total_order_amount+ $total_amount[$i]),2);

$select_product=mysqli_query($conn,"select * from product where id  ='$product_name[$i]' "); 
$row_product=mysqli_fetch_array($select_product);
$Product_name=$row_product['product_name'];
$variant=$row_product['variant'];
$Category_name=$row_product['category_name'];
$Brand_name=$row_product['brand'];
$Remarks=addslashes($remarks[$i]);

$rs_InsValues=mysqli_query($conn,"insert into ordered_products set invoice_id='$invoice_id', category_name ='$Category_name', brand ='$Brand_name', variant='$variant', product_name='$Product_name', rate='$rate[$i]', quantity = '$quantity[$i]', product_amount = '$product_amount', gst = '$gst[$i]', gst_amount = '$Gst_amount', discount = '$discount[$i]', discount_amount = '$DiscountAmount', total_amount = '$total_amount[$i]', remarks='$Remarks', created_datetime = '$currentTime', created_by=".$_SESSION['UID']."");

$sel_stock=mysqli_query($conn,"select balance_stock from stock where product_id='$product_name[$i]' and user_type='$user_type' and from_id='$Warehouse_id' order by id desc limit 1"); 
$row_stock=mysqli_fetch_array($sel_stock);
$balance_stock=$row_stock['balance_stock'];
$BalanceStock = $balance_stock-$quantity[$i];

 $insert_stock_out=mysqli_query($conn,"INSERT INTO stock set transfer_id='$invoice_id', from_id='$Warehouse_id', to_id='$customer', category_name='$Category_name', product_id='$product_name[$i]', product_name='$Product_name', type='OUT', user_type='$user_type', is_sales='1', stock='$quantity[$i]', balance_stock='$BalanceStock', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'  ");
}
}

if($transport_charges!=""){
$gst_transport = round(($transport_charges * $transport_gst) / 100,2);
$total_transport = $transport_charges + $gst_transport;
}else{
 $total_transport=0; 
}
$total_order_amount=$total_transport+$total_order_amount;
$update_total=mysqli_query($conn,"update order_confirmation set product_amount='$total_product_amount', gst_amount='$gst_amount', discount_amount='$total_discount_amount',  transport_charges='$transport_charges', transport_gst='$transport_gst', total_transport='$total_transport', total_order_amount='$total_order_amount', balance_amount='$total_order_amount',  created_datetime = '$currentTime' where id='$invoice_id'");

if($is_pending == 0){
$sel_payment=mysqli_query($conn,"select balance from order_payment where customer_id='$customer' order by id desc limit 1"); 
$row_payment=mysqli_fetch_array($sel_payment);
$BalanceAmount=$row_payment['balance'];
if($BalanceAmount == ''){
$BalanceAmount = 0;
}else{
$BalanceAmount = $BalanceAmount;
}
$BalanceAmount = $total_order_amount+$BalanceAmount;

 $insert_payment=mysqli_query($conn,"insert into order_payment set order_id='$invoice_id',payment_name='',payment_date='$currentDate', type='OUT', customer_id = '$customer', customer_name = '$customer_name', total_amount='$total_order_amount',paid_amount='$total_order_amount',balance='$BalanceAmount',remarks='',created_by = '".$_SESSION['UID']."', created_datetime = '$currentTime' ");
}

if($act=="quotation"){
$update_quotation=mysqli_query($conn,"update quotation set status='Approved', modified_datetime = '$currentTime' where id='$ID'"); 
}

if($update_total && $rs_InsValues)
{
$msg = 'Invoice Added Successfully';
header('Location:list-invoice.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';     
}
}

$sel_values=mysqli_query($conn,"select * from $table_1 where id = '$ID'"); 
$row_values=mysqli_fetch_array($sel_values);
$customer_id=$row_values['customer_id'];
if($act=="quotation"){
$quotation_ref_num=$row_values['ref_num'];
}else{
$ref_num=$row_values['ref_num'];
}
$mobile=$row_values['mobile'];
$CountQtn = mysqli_num_rows($sel_values); 
$terms_condition=$row_values['terms_condition'];
$company_address=$row_values['company_address'];


$sql_product = mysqli_query($conn, "SELECT * FROM product WHERE status='1' ORDER BY product_name ASC");
$product_options = '';
while ($row_product = mysqli_fetch_array($sql_product)) {
    $product_options .= '<option value="'.$row_product['id'].'">'.$row_product['product_name'].'</option>';
}

?>
<body >
<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row form-label">
    <template id="product-options">
    <?= $product_options ?>
</template>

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
<h5 class="text-uppercase mb-0">Add Invoice</h5>
<?if($CountQtn>>0){?> <a href="list-quotation.php" class="btn btn-danger">Back</a><?}?> 
</div>
<hr>
<div class="card-title row g-3 ">
<div class="col-xl-4" >
<label for="inputLastName" class="form-label mt-20">Select Warehouse</label>
<select class="multiple-select" name="warehouse_name" onchange="getavailable(this.value);" id="warehouse_name" required>
<option value="">Select Warehouse</option>
<option value="Admin">Admin</option>
<? 
$sql_warehouse=mysqli_query($conn,"select * from  warehouse ORDER BY warehouse_name asc"); 
while($row_warehouse=mysqli_fetch_array($sql_warehouse))
{
?>
<option value="<?=$row_warehouse['id']?>" <? if($row_warehouse['id'] == $warehouse_name) { ?>selected<? } ?> ><?=$row_warehouse['warehouse_name'];?> (<?=$row_warehouse['incharge_name'];?>)</option>
<?
}
?>
</select>
</div>
<div class="col-xl-6" >
<label for="inputLastName" class="form-label mt-20">Select Customer</label>
<select class="single-select1" multiple="multiple" data-placeholder="Choose anything"  name="customer" id="customer_id" required>
  <option value="">Select Customer</option>
<? 
$sql_customer=mysqli_query($conn,"select * from  customer where status='1' $customerqury ORDER BY customer_name asc"); 
while($row_customer=mysqli_fetch_array($sql_customer))
{
?>
<option value="<?=$row_customer['id']?>" <? if($row_customer['id'] == $customer_id) { ?>selected<? } ?> ><?if($row_customer['company_name']!='')echo $row_customer['company_name'].' / ';?><?=$row_customer['customer_name'];?> (<?=$row_customer['mobile'];?>)</option>
<?
}
?>
</select>
</div>
<?if($act=="quotation"){?>
<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Quotation Reference Number</label>
<input type="text" class="form-control p-qnt" id="quotation_ref_num" name="quotation_ref_num" placeholder="Quotation Reference Number" value="<?=$quotation_ref_num;?>" >
</div>
<?}?>
<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Invoice No.</label>
<input type="text" class="form-control p-qnt" id="invoice_num" name="invoice_num" placeholder="Invoice No." value="<?=$invoice_num;?>" required="">
</div>
<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Reference Number</label>
<input type="text" class="form-control p-qnt" id="ref_num" name="ref_num" placeholder="Reference Number" value="<?=$ref_num;?>" required="">
</div>
<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Reference Date</label>
<input type="date" class="form-control p-qnt" id="ref_date" name="ref_date" placeholder="Reference Date" value="<?=$ref_date;?>" required="">
</div>
<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Delivery Note</label>
<input type="text" class="form-control p-qnt" id="delivery_note" name="delivery_note" placeholder="Delivery Note" value="<?=$delivery_note;?>" required>
</div>
<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Mode/Terms of Payment</label>
<input type="text" class="form-control p-qnt" id="payment_terms" name="payment_terms" placeholder="Mode/Terms of Payment" value="<?=$payment_terms;?>">
</div>
<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Other References</label>
<input type="text" class="form-control p-qnt" id="other_references" name="other_references" placeholder="Other References" value="<?=$other_references;?>">
</div>

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Buyer’s Order No.</label>
<input type="text" class="form-control p-qnt" id="buyer_order_no" name="buyer_order_no" placeholder="Buyer’s Order No." value="<?=$buyer_order_no;?>">
</div>

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Dispatch Doc No.</label>
<input type="text" class="form-control p-qnt" id="dispatch_doc" name="dispatch_doc" placeholder="Dispatch Doc" value="<?=$dispatch_doc;?>">
</div>

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Delivery Note Date</label>
<input type="date" class="form-control p-qnt" id="delivery_note_date" name="delivery_note_date" placeholder="Delivery Note Date" value="<?=$delivery_note_date;?>">
</div>

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Dispatched Through</label>
<input type="text" class="form-control p-qnt" id="dispatched_through" name="dispatched_through" placeholder="Dispatched Through" value="<?=$dispatched_through;?>">
</div>

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Destination</label>
<input type="text" class="form-control p-qnt" id="destination" name="destination" placeholder="Destination" value="<?=$destination;?>">
</div>

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Terms of Delivery</label>
<textarea type="text" class="form-control p-qnt" id="delivery_terms" name="delivery_terms" placeholder="Terms of Delivery"><?=$delivery_terms;?></textarea>
</div>
<div class="col-lg-3">
<label for="inputAddress" class="form-label">Voucher Charges</label>
<input type="number" class="form-control" name="transport_charges" value="<?=$transport_charges;?>" >
</div>
<div class="col-lg-2">
<label for="inputAddress" class="form-label">Voucher GST (%)</label>
<select class="form-select p-qnt" name="transport_gst" id="transport_gst" >
<option value="0"  <? if($transport_gst == "0") { ?>selected<? } ?>>0%</option>
<option value="5" <? if($transport_gst == "5") { ?>selected<? } ?>>5%</option>
<option value="12" <? if($transport_gst == "12") { ?>selected<? } ?>>12%</option>
<option value="18" <? if($transport_gst == "18" || $transport_gst == "" ) { ?>selected<? } ?>>18%</option>
<option value="28" <? if($transport_gst == "28") { ?>selected<? } ?>>28%</option>
</select>
</div>

<div class="col-lg-3">
<label for="inputAddress" class="form-label">Is Pending?</label>
<input type="checkbox" class="form-check" name="is_pending" value="1" >
</div>



</div>
<div id="productSection" class=" mt-4 mb-3 " >
<div class="bg-3f663a text-center rounded-1">
<h5 class="text-white py-1">Add Product</h5>
</div>
<div class="px-2" id="Regular" >
<div id="frm_scents">
<? if($CountQtn =='0') { ?>
<div class="row g-2 mt-1 mb-2">
<div class="w-17">
<label for="inputLastName" class="form-label mt-20 mb-0">Select Brand</label>

</div>
<div class="w-17">
<label for="inputLastName" class="form-label mt-20 mb-0">Select Product</label>

</div>
<div class="w-10">
<label for="inputLastName" class="form-label mt-20 mb-0">Rate</label>
</div>
<div class="w-10">
<label for="inputLastName" class="form-label mt-20 mb-0">Qty.</label>
</div>
<div class="w-10">
<label for="inputLastName" class="form-label mt-20 mb-0">Discount</label>
</div>
<div class="w-10">
<label for="inputLastName" class="form-label mt-20 mb-0">GST (%)</label>
</div>

<div class="w-11">
<label for="inputLastName" class="form-label mt-20 mb-0">Remarks</label>
</div>

<div class="w-10">
<label for="inputLastName" class="form-label mt-20 mb-0">Total</label>
</div>

<div class="w-5 text-end">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>

<div class="row my-1" id="p_scents">


<div class="w-17">
<select class="multiple-select" name="brand_name[]" id="brand_name1" onchange="getproduct(this.value, '1')" required>
<option value="">Select Brand</option>
<? 
$sql_category=mysqli_query($conn,"select * from  brand where status='1' ORDER BY brand_name asc"); 
while($row_category=mysqli_fetch_array($sql_category))
{
?>
<option value="<?=$row_category['brand_name']?>" <? if($row_category['brand_name'] == $BBrand_name) { ?>selected<? } ?> ><?=$row_category['brand_name'];?></option>
<?
}
?>
</select>
</div>

<div class="w-17" id="product1">
<select class="multiple-select" name="product_name[]" id="product_name1" onchange="getvariant(this.value, '1')" required>
<option value="">Select Product</option>
<?$sql_product=mysqli_query($conn,"select * from  product where status='1' ORDER BY product_name asc");  
while($row_product=mysqli_fetch_array($sql_product))
{
?>
<option value="<?=$row_product['id']?>" <? if($row_product['product_name'] == $product_name ) { ?>selected
<? } ?> ><?=$row_product['product_name'];?></option>
<?
}?>

</select>
</div>
<div class="w-10">
<input type="number" class="form-control p-qnt" id="rate1" name="rate[]" step="any" onchange="getTotal(1)" placeholder="Rate" required >
</div>
<div class="w-10">
<div class="d-flex gap-2 align-items-center">
<input type="number" class="form-control p-qnt" id="quantity1" min="1" onchange="getTotal(1);" name="quantity[]" placeholder="Qty" required>
<small class="text-danger variant-wid" id="variant_val1"></small>
</div>
<small class="text-danger ps-1 fw-bold" id="tot_stock1"></small>

</div>
<div class="w-10">
<div class="input-group">
    <input type="number" class="form-control p-qnt" id="discount1" name="discount[]" step="any" onchange="getTotal(1)" value="0" placeholder="%" required>
    <div class="input-group-append">
        <span class="input-group-text">%</span>
    </div>
</div>
</div>
<div class="w-10">
<select class="form-select p-qnt" onchange="getTotal(1)" name="gst[]" id="gst1">
<option value="0">0%</option>
<option value="5">5%</option>
<option value="12">12%</option>
<option value="18" selected>18%</option>
<option value="28">28%</option>
</select>
</div>
<div class="w-11">
<textarea class="form-control" rows="1" id="remarks1" name="remarks[]" placeholder="Remarks"></textarea>
</div>
<div class="w-10">
<label class="ItemTotal fw-6" id="tot1">₹0.00</label>
<input type="hidden" id="tot_val1" name="total_amount[]">
</div>
<div class="w-5 text-end">
<a type="button" id="addScnt" tooltip="Add Product" class="pe-1"  style="width: auto;" ><img src="assets/images/Our/plus2.png" width="27px;"> </a>

</div>
</div>
<? } else { ?>
<div class="row g-2 mt-1 mb-2">
<div class="w-17">
<label for="inputLastName" class="form-label mt-20 mb-0">Select Brand</label>
</div>
<div class="w-17">
<label for="inputLastName" class="form-label mt-20 mb-0">Select Product</label>
</div>
<div class="w-10">
<label for="inputLastName" class="form-label mt-20 mb-0">Rate</label>
</div>
<div class="w-10">
<label for="inputLastName" class="form-label mt-20 mb-0">Qty.</label>
</div>
<div class="w-10">
<label for="inputLastName" class="form-label mt-20 mb-0">Discount</label>

</div>
<div class="w-10">
<label for="inputLastName" class="form-label mt-20 mb-0">GST (%)</label>
</div>

<div class="w-11">
<label for="inputLastName" class="form-label mt-20 mb-0">Remarks</label>
</div>


<div class="w-10">
<label for="inputLastName" class="form-label mt-20 mb-0">Total</label>

</div>

<div class="w-5 text-end">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>

<? 
$SNo = 0;
$sel_product=mysqli_query($conn,"select * from $table_2 "); 
while($row_product=mysqli_fetch_array($sel_product))
{ 
$SNo = $SNo + 1; 
$variant=$row_product['variant'];  
$product_name=$row_product['product_name'];
$brand_name=$row_product['brand'];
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

<div class="w-17">
<select class="multiple-select" name="brand_name[]" id="brand_name<?=$SNo?>" onchange="getproduct(this.value, '<?=$SNo?>')" required>
<option value="">Select Brand</option>
<? 
$sql_category=mysqli_query($conn,"select * from  brand where status='1' ORDER BY brand_name asc"); 
while($row_category=mysqli_fetch_array($sql_category))
{
?>
<option value="<?=$row_category['brand_name']?>" <? if($row_category['brand_name'] == $brand_name) { ?>selected<? } ?> ><?=$row_category['brand_name'];?></option>
<?
}
?>
</select>
</div>

<div class="w-17" id="product<?=$SNo?>">
<select class="multiple-select" name="product_name[]" id="product_name<?=$SNo?>" onchange="getvariant(this.value, '<?=$SNo?>')" required>
<option value="">Select Product</option>
<?$sql_product=mysqli_query($conn,"select * from  product where status='1' ORDER BY product_name asc");  
while($row_product=mysqli_fetch_array($sql_product))
{
?>
<option value="<?=$row_product['id']?>" <? if($row_product['product_name'] == $product_name ) { ?>selected
<? } ?> ><?=$row_product['product_name'];?></option>
<?
}?>
</select>
</div>
<div class="w-10">
<input type="number" class="form-control p-qnt" id="rate<?=$SNo?>" name="rate[]" step="any" onchange="getTotal(<?=$SNo?>);" placeholder="Rate" value="<?=$rate;?>" required >
<input type="hidden" id="rateChange<?=$SNo?>" value="1">
</div>
<div class="w-10">
<div class="d-flex gap-2 align-items-center">
<? $sel_stock=mysqli_query($conn,"select balance_stock from stock where product_name='$product_name' and user_type='$Usertype' and from_id='".$_SESSION['UID']."' order by id desc limit 1"); 
$row_stock=mysqli_fetch_array($sel_stock);
$total_stock=$row_stock['balance_stock'];
if($total_stock==""){
  $total_stock=0;
}
// if($quantity>=$total_stock){
//   $quantity=$total_stock;
// }
?>

<input type="number" class="form-control p-qnt" id="quantity<?=$SNo?>" onchange="getTotal(<?=$SNo?>);" name="quantity[]" placeholder="Qty" min="1" value="<?=$quantity;?>" max="<?=$total_stock;?>" required>
<small class="text-danger variant-wid" id="variant_val<?=$SNo?>"><?=$variant;?></small>
</div>
<small class="text-danger ps-1 fw-bold" id="tot_stock<?=$SNo?>">Avl.: <?=$total_stock;?></small>
</div>

<div class="w-10">
<div class="input-group">
    <input type="number" class="form-control p-qnt" id="discount<?=$SNo?>" name="discount[]" step="any" onchange="getTotal(<?=$SNo?>)" value="<?=$discount; ?>" placeholder="%" required>
    <div class="input-group-append">
        <span class="input-group-text">%</span>
    </div>
</div>
</div>

<div class="w-10">
<select class="form-select p-qnt" onchange="getTotal(<?=$SNo?>);" name="gst[]" id="gst<?=$SNo?>">
<option value="0" <? if($gst == "0") { ?>selected<? } ?>>0%</option>
<option value="5" <? if($gst == "5") { ?>selected<? } ?>>5%</option>
<option value="12" <? if($gst == "12") { ?>selected<? } ?>>12%</option>
<option value="18" <? if($gst == "18") { ?>selected<? } ?>>18%</option>
<option value="28" <? if($gst == "28") { ?>selected<? } ?>>28%</option>
</select>
<input type="hidden" id="gstChange<?=$SNo?>" value="1">
</div>
<div class="w-11">
<textarea class="form-control" rows="1" id="remarks<?=$SNo?>" name="remarks[]" placeholder="Remarks"><?=$remarks;?></textarea>
</div>
<div class="w-10">
<label class="ItemTotal fw-6" id="tot<?=$SNo?>">₹<?=$total_amount;?></label>
<input type="hidden" id="tot_val<?=$SNo?>" name="total_amount[]" value="<?=$total_amount;?>">
</div>
<? if($SNo == 1){ ?>
<div class="w-5 text-end">
<a type="button" id="addScnt" class="pe-1" tooltip="Add Product" style="width: auto;" ><img src="assets/images/Our/plus2.png" width="27px;"> </a></div>
<?} else { ?>
<div class="w-5 text-end" id="remScnt" onclick="removeCont(this);"><a type="button" tooltip="Remove Product"  style="width: auto" class="pe-1"><img src="assets/images/Our/minus.png" width="27px;"></a></div>
<? } ?>

</div>
<? } ?>
<? } ?>
</div>
<hr>


<div class="col-md-12 row g-3">
<div class="col-lg-6">
	<label for="inputAddress" class="form-label">Terms & Conditions</label>
	<textarea id="editor" name="terms_condition"><?if($terms_condition==''){?><?}else{echo stripslashes($terms_condition);}?></textarea>
</div>
</div>
</div>
<div class="col-12 mt-3" >
<input type="submit" name="Submit" class="btn btn-primary px-3" value="Create Invoice" >
</div> 
<!-- <? if($CountQtn >> 0) { ?>
<div class="col-12 mt-3"  id="preview-btn"> 
<a href="preview-quotation.php?id=<?=$ID; ?>" class="btn btn-warning px-3 ">Preview Quotation</a></div>
<? } ?> -->
</div>
</div> </div></div></div></div></div>
</form>
</div></div>
<script src="assets/js/addmore.js"></script>
<script>
let i = $("[id^=product_name]").length + 1;

$(function () {
    const scntDiv = $("#frm_scents");

    $("#addScnt").click(function () {
        const optionsHtml = document.getElementById('product-options').innerHTML;

        const rowHtml = `
        <div class="row my-1 slide_show" id="row${i}" style="display:none">
            <div class="w-17">
                <select class="multiple-select" name="brand_name[]" id="brand_name${i}" onchange="getproduct(this.value, ${i})" required>
                    <option value="">Select Brand</option>
                    <?php 
                    $sql_category = mysqli_query($conn,"SELECT * FROM brand WHERE status=1 ORDER BY brand_name ASC");
                    while($row_category = mysqli_fetch_array($sql_category)){ ?>
                        <option value="<?=$row_category["brand_name"]?>"><?=$row_category['brand_name'];?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="w-17" id="product${i}">
                <select class="multiple-select form-control" name="product_name[]" id="product_name${i}" onchange="getvariant(this.value, '${i}')" required>
                    <option value="">Select Product</option>
                    ${optionsHtml}
                </select>
            </div>

            <div class="w-10">
                <input type="number" class="form-control p-qnt" id="rate${i}" name="rate[]" step="any" onchange="getTotal(${i})" placeholder="Rate" required>
            </div>

            <div class="w-10">
                <div class="d-flex gap-2 align-items-center">
                    <input type="number" class="form-control p-qnt" id="quantity${i}" min="1" onchange="getTotal(${i})" name="quantity[]" placeholder="Qty" required>
                    <small class="text-danger variant-wid" id="variant_val${i}"></small>
                </div>
                <small class="text-danger ps-1 fw-bold" id="tot_stock${i}"></small>
            </div>

            <div class="w-10">
                <div class="input-group">
                    <input type="number" class="form-control p-qnt" id="discount${i}" name="discount[]" step="any" onchange="getTotal(${i})" value="0" placeholder="%" required>
                    <div class="input-group-append"><span class="input-group-text">%</span></div>
                </div>
            </div>

            <div class="w-10">
                <select class="form-select p-qnt" onchange="getTotal(${i})" name="gst[]" id="gst${i}">
                    <option value="0">0%</option>
                    <option value="5">5%</option>
                    <option value="12">12%</option>
                    <option value="18" selected>18%</option>
                    <option value="28">28%</option>
                </select>
            </div>

            <div class="w-11">
                <textarea class="form-control" rows="1" id="remarks${i}" name="remarks[]" placeholder="Remarks"></textarea>
            </div>

            <div class="w-10">
                <label class="ItemTotal fw-6" id="tot${i}">₹0.00</label>
                <input type="hidden" id="tot_val${i}" name="total_amount[]">
            </div>

            <div class="w-5 text-end">
                <a type="button" tooltip="Remove Product" style="width: auto;" class="pe-1" onclick="removeCont('row${i}')">
                    <img src="assets/images/Our/minus.png" width="27px;">
                </a>
            </div>
        </div>`;

        const $newRow = $(rowHtml).appendTo(scntDiv);
        $newRow.find('.multiple-select').select2({
            theme: 'bootstrap4',
            width: '100%',
           
            allowClear: true
        });

        $newRow.slideDown(300);
        i++;
        return false;
    });
});

function removeCont(rowId) {
    $("#" + rowId).slideUp(200, function () {
        $(this).remove();
    });
}
</script>  
<script>

function getproduct(val,row_id){

$.ajax({
url: "fetch-brand-product.php", 
type: "POST",
data: "brand_name="+val+"&act=product_list&row_id="+row_id,
success: function(result){
$("#product"+row_id).html(result);
}});
}

// function getproduct(val,row_id){
// $.ajax({
// url: "fetch-product.php", 
// type: "POST",
// data: "category_name="+val+"&act=product_list&row_id="+row_id,
// success: function(result){
// $("#product"+row_id).html(result);
// $("#tot_stock"+row_id+', #variant_val'+row_id).html("");
// $("#quantity"+row_id).removeAttr("max");
// }});
// }
function getavailable(warehouse_id) {
if(warehouse_id==""){
warehouse_id="Admin";
}
tot_product=$("select[name='product_name[]']").length;
var products = []; 
$("select[name='product_name[]']").each(function () {
var product_id = $(this).val();
var product_index = $(this).attr("id").replace("product_name", "");
if (product_id) {
products.push({ id: product_id, index: product_index });
}else{
$("#tot_stock"+product_index).text("");
$("#quantity"+product_index).removeAttr("max");
}
});
if (warehouse_id && products.length > 0) {
$.ajax({
url: 'fetch-invoice-available.php', 
type: 'POST',
data: { warehouse_id: warehouse_id, products: JSON.stringify(products) },
dataType: 'json',
success: function (result) {
if (result.success) {
result.stock_data.forEach(function (item) {
$("#tot_stock"+item.index).text("Avl.: "+item.total_stock);
$("#quantity"+item.index).attr({
    "max": item.total_stock});
});
}
},
});
}
}


function getvariant(val,row_id){
if(val!=''){
warehouse=$("#warehouse_name").val();
$.ajax({
url: "fetch-variant.php", 
type: "POST",
data: { product: val, warehouse: warehouse },
dataType: 'json',
success: function(result){
$('#variant_val'+row_id).html(result[1]);
$('#tot_stock'+row_id).html("Avl.: "+result[0]);
$("#quantity"+row_id).attr("max", result[0]);}});
}else{
	$("#quantity"+row_id).removeAttr("max");
	$('#tot_stock'+row_id+', #variant_val'+row_id).html("");
}
}

function getTotal(row_id){
MaxStock =$('#quantity'+row_id).attr("max"); 	
quantity=$("#quantity"+row_id).val();
if(parseInt(MaxStock) <= parseInt(quantity)){
$('#quantity'+row_id).val(parseInt(MaxStock)); 
quantity=MaxStock;
}
else{
quantity=quantity;
}
rate=$("#rate"+row_id).val();
Discount=$("#discount"+row_id).val();

gst=$("#gst"+row_id).val();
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
<script src="assets/plugins/ckeditor/ckeditor.js"></script>
<script>
// window.addEventListener("load", function () {
// if (window.location.hash === "#preview-btn") {
// window.scrollTo({
// top: document.body.scrollHeight,
// behavior: "smooth"
// });
// }
// });
CKEDITOR.replace( 'editor');
minHeight: '800px'
</script>
<?php

}

include 'template.php';

?>