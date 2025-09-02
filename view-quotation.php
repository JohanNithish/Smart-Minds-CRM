<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
if($_SESSION['USERTYPE']!=0){header('location:home.php');}
$ID=$_GET['id'];
$Act=$_GET['act'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
?>

<style type="text/css">
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
}
</style>

<?  $select_sales=mysqli_query($conn,"select * from quotation where id='$ID'"); 
if(mysqli_num_rows($select_sales)>>0){ 
$row_sales=mysqli_fetch_array($select_sales);
foreach($row_sales as $K1=>$V1) $$K1 = $V1;
$select_customer=mysqli_query($conn,"select * from customer where id='$customer_id'");
$row_customer=mysqli_fetch_array($select_customer);
$company_name=$row_customer['company_name'];
$customer_type=$row_customer['customer_type'];
$customer_name=$row_customer['customer_name'];
$gst=$row_customer['gst'];
$address=$row_customer['address'];
$mobile=$row_customer['mobile'];
$email=$row_customer['email'];
$pan=$row_customer['pan'];
$pin_code=$row_customer['pin_code'];
$state=$row_customer['state'];
if($pin_code!=''){
  $Pin_code=" - ".$pin_code;
} 
?>
<form action="#" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this)" name="form1">
<div class="row form-label">
<div class="col-xl-6">
<div class="card border-0 border-4 ">
  <h5 class="p-2 text-center view-hdr fw-3">Customer Details</h5>
<div class="card-body p-5">
<div class="row g-3">
<?  if($customer_name!=''){?>
<div class="col-md-6 pb-2">
<h6 for="inputFirstName" class="form-label mb-0">Name </h6>
</div>

<div class="col-md-6 pb-2">
 <p for="client_name" class="client mb-0"><?=$customer_name;?></p>
</div> 
<? } if($mobile!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0"> Mobile</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=$mobile;?></p>
</div>
<? } if($email!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Email</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=$email;?> </p>
</div>
<? } if($address!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Address</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0"><?=$address.' '.$state.$Pin_code; ?></p>
</div> 
<? } ?>
</div>
</div>
</div>

  </div>

  <div class="col-xl-6">

<div class="card border-0 border-4 ">
  <h5 class="p-2 text-center view-hdr fw-3">Quotation Details</h5>
<div class="card-body p-5">
<div class="row g-3">
  <? if($status!=''){ ?>
  <div class="col-md-6 pb-2">
<h6 for="inputFirstName" class="form-label text-dark fs-6 alert-link">Status</h6>
</div>

<div class="col-md-6 pb-2">
<p for="client_name" class="mb-1 fs-6 alert-link"><?=$status;?></p>
</div>
<? } if($created_datetime!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Quotation Date</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0"><?=date("d-m-Y", strtotime($created_datetime));?></p>
</div> 
<? } if($products_count!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">No. of Items</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0"><?=$products_count;?></p>
</div> 
<? } if($products_count!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Taxable</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0">₹<?=$product_amount;?> </p>
</div> 
<? } if($state=='Tamil Nadu'){ if($gst_amount!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">CGST</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0">₹<?=$gst_amount/2;?> </p>
</div> 
<? } if($gst_amount!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">SGST</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0">₹<?=$gst_amount/2;?> </p>
</div> 
<? } }else{
  if($gst_amount!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">IGST</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0">₹<?=$gst_amount;?> </p>
</div> 
<? }
} if($total_order_amount!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Net Amount</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0">₹<?=$total_order_amount;?> </p>
</div> 
<? } if($terms_condition!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Terms & Conditions</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0"><?=$terms_condition;?> </p>
</div> 
<? } ?>


</div>
</div>
</div>

</div>


  <div class="col-xl-12">

<div class="card border-0 border-4 ">
  <h5 class="p-2 text-center view-hdr">Product Details</h5>
<div class="card-body p-5">
<div class="row g-2 mt-1 mb-3">
<div class="col-md-2 ">
<label for="inputLastName" class="form-label mt-20 mb-0">Category Name</label>

</div>
<div class="col-md-2 ">
<label for="inputLastName" class="form-label mt-20 mb-0">Product Name</label>

</div>
<div class="w-9">
<label for="inputLastName" class="form-label mt-20 mb-0">Rate</label>

</div>
<div class="w-6">
<label for="inputLastName" class="form-label mt-20 mb-0">Qty</label>
</div>
<div class="w-9">
<label for="inputLastName" class="form-label mt-20 mb-0">Discount</label>

</div>
<div class="col-md-1">
<label for="inputLastName" class="form-label mt-20 mb-0">GST (%)</label>
</div>

  <div class="col-md-1">
<label for="inputLastName" class="form-label mt-20 mb-0">GST (₹)</label>

</div>
<div class="col-md-2">
<label for="inputLastName" class="form-label mt-20 mb-0">Remarks</label>

</div>
<div class="w-9">
<label for="inputLastName" class="form-label mt-20 mb-0">Total</label>

</div>


</div>
<? 
$SNo = 0;
$sel_product=mysqli_query($conn,"select * from quotation_product where quotation_id = '$ID'"); 
while($row_product=mysqli_fetch_array($sel_product))
{ 
$SNo = $SNo + 1; 
$product_name=$row_product['product_name'];
$rate=$row_product['rate'];
$quantity=$row_product['quantity'];
$gst=$row_product['gst'];
$BrandName=$row_product['brand'];
$category_name=$row_product['category_name'];
$gst_amount=$row_product['gst_amount'];
$discount_amount=$row_product['discount_amount'];
$total_amount=$row_product['total_amount'];
$remarks=$row_product['remarks'];
$variant=$row_product['variant'];
if($discount_amount !='0'){
$discount_amount=$discount_amount;
}else{
$discount_amount='';
}
if($BrandName !=''){
$BrandName= $BrandName;
}else{
$sel_product1=mysqli_query($conn,"select * from product where product_name = '$product_name'"); 
$row_product1=mysqli_fetch_array($sel_product1);
$BrandName=$row_product1['brand'];
}

?>

<div class="row py-2 bdr-tp ">
<div class="col-md-2 col-ms-68">
<p class="my-2 lh-1_7"><span class="fw-500"><b><?=$category_name;?></b></span><br></p>
</div>
<div class="col-md-2 col-ms-68">
<p class="my-2 lh-1_7"><span class="fw-500"><b><?=$product_name;?><br>Brand: </b><?=$BrandName;?></span><br></p>
</div>
<div class="w-9 ps-1">
<p class="my-2">₹<?=$rate;?></p>
</div>
<div class="w-6 ps-1">
<p class="my-2"><?=$quantity;?>  <small><?=$variant;?></small></p>
</div>
<div class="w-9 ps-1">
<p class="my-2">₹<?=$discount_amount;?></p>
</div>
<div class="col-md-1 col-ms-22 ps-1">
<p class="my-2"><? if($gst=="0"){echo "--";} else{echo $gst."%";}?></p>
</div>
<div class="col-md-1 col-ms-68  ps-1">
<p class="my-2"><? if($gst=="0"){echo "--";} else{echo "₹".$gst_amount;}?></p>
</div>
<div class="col-md-2 ps-0">
<p class="my-2"><? if($remarks!=''){echo $remarks;}else{echo '--';}?></p>
</div>
<div class="w-9 p-0">
<p class="my-2">₹<?=$total_amount;?></p>
</div>


</div>
<? } ?>
<div class="bdr-tp"></div>
  <div class="row justify-content-end pt-2">
<div class="w-13 text-end pe-5">
<p class="my-2 fw-bold">Net Amount:</p>
</div>
<div class="w-10 p-0">
<p class="my-2 fw-bold">₹<?=$total_order_amount;?></p>
</div>   
 </div>
</div>
</div>

  </div>
  </div>


  </div> 
 
</div>
</form>

<? } else { echo "No Records Found";  } ?>



<?php
}
include 'template.php';
?>