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
$DATE = date('Y-m-d');
$TIME = date('H:i:s');
$Usertype=$_SESSION['USERTYPE'];
if($Usertype!=0){
  $customerqury =" and created_by = '".$_SESSION['UID']."' ";
}
if($Submit=='Create Quotation')
{
$terms_condition=addslashes($terms_condition);
$select_customer=mysqli_query($conn,"select * from customer where id='$customer' "); 
$Row_customer=mysqli_fetch_array($select_customer);
$customer_name = $Row_customer['customer_name'];
$mobile = $Row_customer['mobile'];
$products_count=count($product_name);
$status='Pending';
$insert_product=mysqli_query($conn,"insert into quotation set customer_id = '$customer', customer_name = '$customer_name', terms_condition='$terms_condition', ref_num = '$ref_num',  mobile='$mobile', products_count='$products_count', status='Pending', user_type='".$_SESSION['USERTYPE']."', created_by=".$_SESSION['UID']."");

$quotation_id = $conn->insert_id;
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
$product_amount=round(($rate[$i]*$quantity[$i]),2);
$Gst_amount=round(($product_amount*($gst[$i]/100)),2);
$gst_amount= round(($gst_amount + $Gst_amount),2);
$total_discount_amount= round(($total_discount_amount + $DiscountAmount),2);
$total_product_amount= round(($total_product_amount + $product_amount),2);

$total_order_amount = round(($total_order_amount+ $total_amount[$i]),2);

$select_product=mysqli_query($conn,"select * from product where id  ='$product_name[$i]' "); 
$row_product=mysqli_fetch_array($select_product);
$Product_name=$row_product['product_name'];
$Category_name=$row_product['category_name'];
$Brand_name=$row_product['brand'];
$variant=$row_product['variant'];


$Remarks=addslashes($remarks[$i]);
$rs_InsValues=mysqli_query($conn,"insert into quotation_product set quotation_id='$quotation_id', variant='$variant', brand ='$Brand_name',  category_name ='$Category_name', product_name='$Product_name', rate='$rate[$i]', quantity = '$quantity[$i]', product_amount = '$product_amount', gst = '$gst[$i]', gst_amount = '$Gst_amount', total_amount = '$total_amount[$i]', discount = '$discount[$i]', discount_amount = '$DiscountAmount', remarks='$Remarks', created_datetime = '$currentTime', created_by=".$_SESSION['UID']."");

}
}
$update_total=mysqli_query($conn,"update quotation set product_amount='$total_product_amount', gst_amount='$gst_amount', discount_amount='$total_discount_amount', total_order_amount='$total_order_amount', created_datetime = '$currentTime' where id='$quotation_id'");
if($update_total && $rs_InsValues)
{
$msg = 'Quotation Added Successfully';
header('Location:list-quotation.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';     
}
}

if($Submit=='Update Quotation')
{
$select_customer=mysqli_query($conn,"select * from customer where id='$customer' "); 
$Row_customer=mysqli_fetch_array($select_customer);
$customer_name = $Row_customer['customer_name'];
$mobile = $Row_customer['mobile'];
$products_count=count($product_name);
$terms_condition=addslashes($terms_condition);
$update_product=mysqli_query($conn,"update quotation set customer_id = '$customer', customer_name = '$customer_name', mobile='$mobile', terms_condition='$terms_condition', ref_num = '$ref_num',  products_count='$products_count', status='Pending', modified_by=".$_SESSION['UID']." where id='$ID' ");

$quotation_ProductDelete = mysqli_query($conn,"delete from quotation_product where quotation_id ='$ID' ");

$tot_count = 0;
$gst_amount = 0;
$total_gst_amount = 0;
$total_discount_amount = 0;
$total_package_amount=0;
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
$rs_InsValues=mysqli_query($conn,"insert into quotation_product set quotation_id='$ID', product_name='$Product_name', variant='$variant', rate='$rate[$i]', brand ='$Brand_name',  category_name ='$Category_name', quantity = '$quantity[$i]', product_amount = '$product_amount', discount = '$discount[$i]', discount_amount = '$DiscountAmount', gst = '$gst[$i]', remarks='$Remarks', gst_amount = '$Gst_amount', total_amount = '$total_amount[$i]', created_datetime = '$currentTime', created_by=".$_SESSION['UID']."");
}
}

$update_total=mysqli_query($conn,"update quotation set product_amount='$total_product_amount', gst_amount='$gst_amount', discount_amount='$total_discount_amount',  total_order_amount='$total_order_amount', modified_datetime = '$currentTime' where id='$ID' ");

if($update_total && $rs_InsValues)
{
$msg = 'Quotation Updated Successfully';
header('Location:list-quotation.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to updated try once again!!!';    
}
}

$sel_values=mysqli_query($conn,"select * from quotation where id = '$ID'"); 
$row_values=mysqli_fetch_array($sel_values);
$customer_id=$row_values['customer_id'];
$ref_num=$row_values['ref_num'];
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
<h5 class="text-uppercase mb-0"><?if($CountQtn>>0){ echo"Update";}else{echo "Add";}?> Quotation</span></h5>
<?if($CountQtn>>0){?> <a href="list-quotation.php" class="btn btn-danger">Back</a><?}?> 
</div>
<hr>
<div class="card-title row align-items-center">

<div class="col-xl-6" >
<label for="inputLastName" class="form-label mt-20">Select Customer</label>
<select class="single-select1" data-placeholder="Choose anything"  name="customer" multiple="multiple" id="customer_id" required>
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
<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Reference Number</label>
<input type="text" class="form-control p-qnt" id="ref_num" name="ref_num" placeholder="Reference Number" value="<?=$ref_num;?>" required="">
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
<input type="number" class="form-control p-qnt" id="quantity1" min="1" onchange="getTotal(1)" name="quantity[]" placeholder="Qty" required>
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
<!-- <div class="w-20">
<label for="inputLastName" class="form-label mt-20 mb-0">Select Category</label>

</div> -->
<div class="w-20">
<label for="inputLastName" class="form-label mt-20 mb-0">Select Product</label>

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

<div class="w-20">
<label for="inputLastName" class="form-label mt-20 mb-0">Remarks</label>
</div>


<div class="w-12">
<label for="inputLastName" class="form-label mt-20 mb-0">Total</label>

</div>

<div class="w-5 text-end">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>

<? 
$SNo = 0;
$sel_product=mysqli_query($conn,"select * from quotation_product where quotation_id = '$ID'"); 
while($row_product=mysqli_fetch_array($sel_product))
{ 
$SNo = $SNo + 1; 
$variant=$row_product['variant'];  
$product_name=$row_product['product_name'];
$BBrand_name=$row_product['brand'];
$rate=$row_product['rate'];
$quantity=$row_product['quantity'];
$gst=$row_product['gst'];
$discount=$row_product['discount'];
$total_amount=$row_product['total_amount'];
$remarks=$row_product['remarks'];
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
<option value="<?=$row_category['brand_name']?>" <? if($row_category['brand_name'] == $BBrand_name) { ?>selected<? } ?> ><?=$row_category['brand_name'];?></option>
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
<input type="number" class="form-control p-qnt" id="quantity<?=$SNo?>" onchange="getTotal(<?=$SNo?>);" name="quantity[]" placeholder="Qty" min="1" value="<?=$quantity;?>" required>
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
<input type="submit" name="Submit" class="btn btn-primary px-3" value="<? if($CountQtn >> 0) {   echo  "Update Quotation"; } else echo "Create Quotation";?>" >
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


function getvariant(val,row_id){
if(val!=''){
$.ajax({
url: "fetch-variant.php", 
type: "POST",
data: { product: val },
dataType: 'json',
success: function(result){
$('#variant_val'+row_id).html(result[1]);
$('#tot_stock'+row_id).html("Avl.: "+result[0]);
}});
}else{
	$('#tot_stock'+row_id+', #variant_val'+row_id).html("");
}
// $.ajax({
// url: "fetch-variant.php", 
// type: "POST",
// data: "product="+val,
// success: function(result){
// $("#variant"+row_id).html(result);
// }});
}


function getproduct(val,row_id){
$.ajax({
url: "fetch-brand-product.php", 
type: "POST",
data: "brand_name="+val+"&act=product_list&row_id="+row_id,
success: function(result){
$("#product"+row_id).html(result);
}});
}


function getTotal(row_id){
rate=$("#rate"+row_id).val();
Discount=$("#discount"+row_id).val();
quantity=$("#quantity"+row_id).val();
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