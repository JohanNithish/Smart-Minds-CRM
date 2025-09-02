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



if($Submit=='Create Purchase')
{
$other_details=addslashes($other_details);

$select_vendor = mysqli_query($conn, "select company_name, mobile from vendor where id = '$vendor'");
$Row_vendor=mysqli_fetch_array($select_vendor);
$Company_name = $Row_vendor['company_name'];
$mobile = $Row_vendor['mobile'];


$products_count=count($product_name);
$status='Pending';

$insert_product=mysqli_query($conn,"insert into purchase set vendor_id = '$vendor', company_name = '$Company_name', other_details='$other_details',  mobile='$mobile', products_count='$products_count', invoice_num='$invoice_num',  status='Pending'  $subqry");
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

$rs_InsValues=mysqli_query($conn,"insert into purchased_products set purchase_id='$invoice_id', category_name ='$Category_name',  brand ='$Brand_name',   variant='$variant', product_name='$Product_name', rate='$rate[$i]', quantity = '$quantity[$i]', product_amount = '$product_amount', gst = '$gst[$i]', gst_amount = '$Gst_amount', discount = '$discount[$i]', discount_amount = '$DiscountAmount', total_amount = '$total_amount[$i]', created_datetime = '$purchase_date'");

$sel_stock=mysqli_query($conn,"select balance_stock from stock where product_id='$product_name[$i]' and user_type='0' and from_id='1001' order by id desc limit 1"); 
$row_stock=mysqli_fetch_array($sel_stock);
$balance_stock=$row_stock['balance_stock'];
$BalanceStock = $balance_stock+$quantity[$i];

 $insert_stock_out=mysqli_query($conn,"INSERT INTO stock set transfer_id='$invoice_id', from_id='1001', to_id='$vendor', category_name='$Category_name', product_id='$product_name[$i]', product_name='$Product_name', type='IN', user_type='0', is_sales='0', stock='$quantity[$i]', balance_stock='$BalanceStock', created_by = ".$_SESSION['UID'].", created_datetime = '$purchase_date'  ");
}
}

if($transport_charges!=""){
$gst_transport = round(($transport_charges * $transport_gst) / 100,2);
$total_transport = $transport_charges + $gst_transport;
}else{
 $total_transport=0; 
}
$total_order_amount=$total_transport+$total_order_amount;
$update_total=mysqli_query($conn,"update purchase set product_amount='$total_product_amount', gst_amount='$gst_amount', discount_amount='$total_discount_amount',   total_order_amount='$total_order_amount', balance_amount='$total_order_amount',  created_datetime='$purchase_date', purchase_date = '$currentTime' where id='$invoice_id'");

 $insert_payment=mysqli_query($conn,"insert into purchase_payment set purchase_id='$invoice_id', payment_date='$currentDate', type='IN', vendor_id = '$vendor', company_name = '$Company_name', total_amount='$total_order_amount',paid_amount='$total_order_amount',balance='$BalanceAmount', created_datetime = '$purchase_date' ");


if($update_total && $rs_InsValues)
{
$msg = 'Invoice Added Successfully';
header('Location:list-purchase.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';     
}
}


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
<h5 class="text-uppercase mb-0">Add Purchase</h5>

</div>
<hr>
<div class="card-title row g-3 ">

<div class="col-xl-4" >
<label for="inputLastName" class="form-label mt-20">Select Vendor</label>
<select class="single-select1" multiple="multiple" data-placeholder="Choose anything"  name="vendor" id="customer_id" required>
  <option value="">Select Vendor</option>
<? 
$sql_vendor=mysqli_query($conn,"select * from  vendor where status='1' $customerqury ORDER BY company_name asc"); 

while($row_vendor=mysqli_fetch_array($sql_vendor))
{
?>
<option value="<?=$row_vendor['id']?>" <? if($row_vendor['id'] == $customer_id) { ?>selected<? } ?> ><?if($row_vendor['company_name']!='')echo $row_vendor['company_name'].' / ';?><?=$row_vendor['company_name'];?> (<?=$row_vendor['mobile'];?>)</option>
<?
}
?>
</select>
</div>

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Invoice No.</label>
<input type="text" class="form-control p-qnt" id="invoice_num" name="invoice_num" placeholder="" value="<?=$invoice_num;?>" required="">
</div>

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Purchase Date</label>
<input type="date" class="form-control p-qnt" id="purchase_date" name="purchase_date" placeholder="Purchase Date" value="<?=$currentDate;?>" required="">
</div>

<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Other Details</label>
<textarea type="text" class="form-control p-qnt" id="other_details" name="other_details" placeholder=""><?=$other_details;?></textarea>
</div>
<!-- <div class="col-lg-3">
<label for="inputAddress" class="form-label">Transport Charges</label>
<input type="number" class="form-control" name="transport_charges" value="<?=$transport_charges;?>" required="">
</div>
<div class="col-lg-2">
<label for="inputAddress" class="form-label">Transport GST (%)</label>
<select class="form-select p-qnt" name="transport_gst" id="transport_gst" required="">
<option value="0"  <? if($transport_gst == "0") { ?>selected<? } ?>>0%</option>
<option value="5" <? if($transport_gst == "5") { ?>selected<? } ?>>5%</option>
<option value="12" <? if($transport_gst == "12") { ?>selected<? } ?>>12%</option>
<option value="18" <? if($transport_gst == "18" || $transport_gst == "" ) { ?>selected<? } ?>>18%</option>
<option value="28" <? if($transport_gst == "28") { ?>selected<? } ?>>28%</option>
</select>
</div> -->
</div>
<div id="productSection" class=" mt-4 mb-3 " >
<div class="bg-3f663a text-center rounded-1">
<h5 class="text-white py-1">Add Product</h5>
</div>
<div class="px-2" id="Regular" >
<div id="frm_scents">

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
<option value="<?=$row_category['brand_name']?>" <? if($row_category['brand_name'] == $brand_name) { ?>selected<? } ?> ><?=$row_category['brand_name'];?></option>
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
</div>
<hr>

<!-- 
<div class="col-md-12 row g-3">
<div class="col-lg-6">
	<label for="inputAddress" class="form-label">Terms & Conditions</label>
	<textarea id="editor" name="terms_condition"><?if($terms_condition==''){?><?}else{echo stripslashes($terms_condition);}?></textarea>
</div>
</div> -->
</div>
<div class="col-12 mt-3" >
<input type="submit" name="Submit" class="btn btn-primary px-3" value="Create Purchase" >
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


function getproduct(val,row_id){
$.ajax({
url: "fetch-brand-product.php", 
type: "POST",
data: "brand_name="+val+"&act=product_list&row_id="+row_id,
success: function(result){
$("#product"+row_id).html(result);
}});
}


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

}});
}else{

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