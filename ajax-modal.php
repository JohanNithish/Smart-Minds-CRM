<?
extract($_REQUEST);
session_start();
include 'dilg/cnt/join.php';
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');
$ID = $_POST['id'];
$Usertype=$_SESSION['USERTYPE'];

if($_POST['act']=='vendor') 
{ 
if($ID !='0') {
$select_qry=mysqli_query($conn,"select * from vendor where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-0055ff"></i>
</div>
<h5 class="mb-0 text-primary color-0055ff"><? if($ID =='0'){echo "Add";}else{echo "Update";}?> Vendor</h5>
</div>
<hr>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-4">
<label for="inputFirstName" class="form-label">Company Name</label>
<input type="text" name="company_name" id="company_name" class="form-control" value="<?=$company_name;?>" placeholder="Company Name">
<input type="hidden" name="MainId" value="<?=$ID;?>">
</div>
<div class="col-md-4">
<label for="inputFirstName" class="form-label">Contact Person Name</label>
<input type="text" name="contact_person_name" id="contact_person_name" class="form-control" value="<?=$contact_person_name;?>" placeholder="Contact Person Name" required>
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Mobile</label>
<input type="text" name="mobile" id="mobile" aria-required="true" pattern="[0-9]{10}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" min="10" class="form-control" value="<?=$mobile;?>" placeholder="Mobile" required >
<input type="hidden" name="old_mobile" value="<?=$mobile;?>">
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Email</label>
<input type="email" name="email" id="email" class="form-control" value="<?=$email;?>" placeholder="Email" required>
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">GST</label>
<input type="text" name="gst" id="gst" class="form-control" value="<?=$gst;?>" placeholder="GST">
</div>
<div class="col-md-4">
<label for="inputFirstName" class="form-label">Address</label>
<textarea class="form-control" id="exampleFormControlTextarea1" name="address" placeholder="Address.."><?=$address;?></textarea>
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">State</label>
<select class="form-select" name="state" required>
<option value="">Select State</option>
<? 
$sql=mysqli_query($conn,"select * from  state ORDER BY state asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['state']?>" <? if($row['state'] == $state ) { ?>selected
<? }elseif($state=='' && $row['state']=='Tamil Nadu' && $ID=='0') {
echo "selected";} ?> ><?=$row['state'];?></option>
<?
}
?>
</select>
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Pin Code</label>
<input type="text" name="pin_code" id="pin_code"  aria-required="true" pattern="[0-9]{6}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="6" min="6" class="form-control" value="<?=$pin_code;?>" placeholder="Pin Code" required>
</div>

<div class="col-md-4">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio2">Inactive</label>
</div>
</div>

<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? }

if($_POST['act']=='category') 
{ 
if($ID !='0') {
$select_qry=mysqli_query($conn,"select * from category where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-0055ff"></i>
</div>
<h5 class="mb-0 text-primary color-0055ff"><? if($ID =='0'){echo "Add";}else{echo "Update";}?> Category</h5>
</div>
<hr>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-12">
<label for="inputFirstName" class="form-label">Category Name</label>
<input type="text" name="category_name" id="category_name" class="form-control" value="<?=$category_name;?>" placeholder="Category Name" required>
<input type="hidden" name="old_category" value="<?=$category_name;?>">
<input type="hidden" name="MainId" value="<?=$ID;?>">
</div>
<div class="col-md-12">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio2">Inactive</label>
</div>
</div>

<div class="col-6">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? }

if($_POST['act']=='product') 
{ 
if($ID !='0') {
$select_qry=mysqli_query($conn,"select * from product where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-0055ff"></i>
</div>
<h5 class="mb-0 text-primary color-0055ff"><? if($ID =='0'){echo "Add";}else{echo "Update";}?> Product</h5>
</div>
<hr>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-4">
<label for="inputFirstName" class="form-label">Category Name</label>
<select class="form-select" name="category_name" required>
<option value="">Select Category</option>
<? 
$sql=mysqli_query($conn,"select * from  category where status='1' ORDER BY category_name asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['category_name']?>" <? if($row['category_name'] == $category_name ) { ?>selected
<? } ?> ><?=$row['category_name'];?></option>
<?
}
?>
</select>
<input type="hidden" name="MainId" value="<?=$ID;?>">
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Brand</label>
<select class="form-select" name="brand" required>
<option value="">Select Brand</option>
<? 
$sql=mysqli_query($conn,"select * from  brand where status='1' ORDER BY brand_name asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['brand_name']?>" <? if($row['brand_name'] == $brand ) { ?>selected
<? } ?> ><?=$row['brand_name'];?></option>
<?
}
?>
</select>
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Product Name</label>
<input type="text" name="product_name" id="product_name" class="form-control" value="<?=$product_name;?>" placeholder="Product Name" required>
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Select Variant</label>
<select class="form-select" name="variant" required>
<option value="">Select Variant</option>
<option value="Pack" <? if($variant == "Pack" ) { ?>selected<? } ?>>Pack</option>
<option value="Nos" <? if($variant == "Nos" ) { ?>selected<? } ?>>Nos</option>
<option value="Box" <? if($variant == "Box" ) { ?>selected<? } ?>>Box</option>
<option value="Bag" <? if($variant == "Bag" ) { ?>selected<? } ?>>Bag</option>
<option value="Piece" <? if($variant == "Piece" ) { ?>selected<? } ?>>Piece</option>
<option value="Grams" <? if($variant == "Grams" ) { ?>selected<? } ?>>Grams</option>
<option value="Kg" <? if($variant == "Kg" ) { ?>selected<? } ?>>Kg</option>
<option value="Meter" <? if($variant == "Meter" ) { ?>selected<? } ?>>Meter</option>
<option value="Cm" <? if($variant == "Cm" ) { ?>selected<? } ?>>Cm</option>
<option value="Mm" <? if($variant == "Mm" ) { ?>selected<? } ?>>Mm</option>
<option value="Inch" <? if($variant == "Inch" ) { ?>selected<? } ?>>Inch</option>
<option value="Feet" <? if($variant == "Feet" ) { ?>selected<? } ?>>Feet</option>
<option value="Liters" <? if($variant == "Liters" ) { ?>selected<? } ?>>Liters</option>
<option value="Ml" <? if($variant == "Ml" ) { ?>selected<? } ?>>Ml</option>
<option value="Watts" <? if($variant == "Watts" ) { ?>selected<? } ?>>Watts</option>
<option value="Volts" <? if($variant == "Volts" ) { ?>selected<? } ?>>Volts</option>
</select>
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Stock Warning</label>
<input type="number" name="stock_warning" id="stock_warning" class="form-control" value="<?=$stock_warning;?>" placeholder="Stock Warning" required>
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">HSN/SAC</label>
<input type="text" name="hsn_code" id="hsn_code" class="form-control" value="<?=$hsn_code;?>" placeholder="HSN/SAC" required>
</div>

<div class="col-md-8">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio2">Inactive</label>
</div>

</div>

<div class="col-6">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>


</form>

<? }
if($_POST['act']=='warehouse') 
{ 
if($ID !='0') {
$select_qry=mysqli_query($conn,"select * from warehouse where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-0055ff"></i>
</div>
<h5 class="mb-0 text-primary color-0055ff"><? if($ID =='0'){echo "Add";}else{echo "Update";}?> Warehouse</h5>
</div>
<hr>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Warehouse Name</label>
<input type="text" name="warehouse_name" id="warehouse_name" class="form-control" value="<?=$warehouse_name;?>" placeholder="Warehouse Name" required>
<input type="hidden" name="MainId" value="<?=$ID;?>">
<input type="hidden" name="old_mobile" value="<?=$incharge_mobile;?>">
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Warehouse Location</label>
<input type="text" name="location" id="location" class="form-control" value="<?=$location;?>" placeholder="Warehouse Location" required>
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Incharge Name</label>
<input type="text" name="incharge_name" id="incharge_name" class="form-control" value="<?=$incharge_name;?>" placeholder="Incharge Name" required>
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Incharge Mobile No.</label>
<input type="text" name="incharge_mobile" id="incharge_mobile" class="form-control" pattern="[0-9]{10}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" min="10" value="<?=$incharge_mobile;?>" placeholder="Incharge Mobile No." required>
</div>

<div class="col-md-8">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio2">Inactive</label>
</div>

</div>

<div class="col-6">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>


</form>

<? }
if($_POST['act']=='customer') 
{ 
if($ID !='0') {
$select_qry=mysqli_query($conn,"select * from customer where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-0055ff"></i>
</div>
<h5 class="mb-0 text-primary color-0055ff"><? if($ID =='0'){echo "Add";}else{echo "Update";}?> Customer</h5>
</div>
<hr>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">


<div class="col-md-4">
<label for="inputFirstName" class="form-label">Customer Name</label>
<input type="text" name="customer_name" id="customer_name" class="form-control" value="<?=$customer_name;?>" placeholder="Customer Name" required>
<input type="hidden" name="MainId" value="<?=$ID;?>">
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Mobile</label>
<input type="text" name="mobile" id="mobile" aria-required="true" pattern="[0-9]{10}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" min="10" class="form-control" value="<?=$mobile;?>" placeholder="Mobile" required >
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Email</label>
<input type="email" name="email" id="email" class="form-control" value="<?=$email;?>" placeholder="Email" required>
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">GST</label>
<input type="text" name="gst" id="gst" class="form-control" value="<?=$gst;?>" placeholder="GST">
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Address</label>
<textarea class="form-control" id="exampleFormControlTextarea1" name="address" placeholder="Address.."><?=$address;?></textarea>
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">State</label>
<select class="form-select" name="state" required>
<option value="">Select State</option>
<? 
$sql=mysqli_query($conn,"select * from  state ORDER BY state asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['state']?>" <? if($row['state'] == $state ) { ?>selected
<? }elseif($state=='' && $row['state']=='Tamil Nadu' && $ID=='0') {
echo "selected";} ?> ><?=$row['state'];?></option>
<?
}
?>
</select>
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Pin Code</label>
<input type="text" name="pin_code" id="pin_code"  aria-required="true" pattern="[0-9]{6}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="6" min="6" class="form-control" value="<?=$pin_code;?>" placeholder="Pin Code" required>
</div>

<div class="col-md-4">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio2">Inactive</label>
</div>

</div>

<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>


</form>

<? }
if($_POST['act']=='stock') 
{ 
$sql_product=mysqli_query($conn,"select * from  product where category_name='".$_POST['category_name']."' ORDER BY product_name asc");  
?>
<?if(mysqli_num_rows($sql_product) !='0'){?>

<option value="">Select Product</option>
<?
while($row_product=mysqli_fetch_array($sql_product))
{
?>
<option value="<?=$row_product['id']?>" <? if($row_product['id'] == $product_id ) { ?>selected
<? } ?> ><?=$row_product['product_name'];?></option>
<?
} }else{
	?>
		<option value=''>No Products Found</option>
<? } } 
if($_POST['act']=='list_stock') 
{

$select_stock_details=mysqli_query($conn,"select * from order_stock where id='$ID' "); 
$row_stock_details=mysqli_fetch_array($select_stock_details);
$select_stock=mysqli_query($conn,"select * from stock where transfer_id='$ID' and is_sales='0' and type='IN' order by id desc "); 
if($_SESSION['USERTYPE'] == 0){	?>
<div class="row">
	<div class="col-6">
		<p>Vendor Name: <b><?=$row_stock_details['warehouse_name'];?></b></p>
	</div>
	<div class="col-6 text-end">
		<p>Vendor Invoice Number: <b><?=$row_stock_details['ref_num'];?></b></p>
	</div>
	</div><?}?>
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example1" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none" >SNo</th>
<th>Product Name</th>
<th>Total Stock</th>
<th>Balance Stock</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_stock=mysqli_fetch_array($select_stock))
{ 
$SNo = $SNo + 1; 
$id=$row_stock['id'];
$product_name=$row_stock['product_name'];
$stock=$row_stock['stock'];
$balance_stock=$row_stock['balance_stock'];
$status=$row_stock['status'];
$created_datetime=$row_stock['created_datetime'];   
?>
<tr>

<td class="d-none" ><?=$SNo; ?></td>
<td><?=$product_name; ?></td>
<td><?=$stock; ?></td>
<td><?=$balance_stock; ?></td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<script >
	$(document).ready(function() {
$('#example1').DataTable({
lengthChange: false,
paging: true,
pageLength: 10,

    });	


} );
</script>

<? } ?>
<?
if($_POST['act']=='brand') 
{ 

if($_POST['act']=='brand') 
{ 
if($ID !='0') {
$select_brand=mysqli_query($conn,"select * from  brand where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_brand);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">

<div class="col-md-12">
<label for="inputMenu" class="form-label">Brand Name</label>
<input type="text" class="form-control" id="brand_name" name="brand_name" value="<?=$brand_name; ?>" placeholder="Menu" required>
</div>

<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>


<div class="col-12">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>
</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Inactive</label>
</div>
</div>
<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } if($_POST['act']=='closebill') 
{ 

if($ID !='0') {
$select_order=mysqli_query($conn,"select * from  order_confirmation where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_order);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-12">
<h6 for="inputMenu" class="form-label">Invoice No: <?=$invoice_num; ?></h6>
</div>
<div class="col-md-12">
<label for="inputMenu" class="form-label">Enter Amount</label>
<input type="number" class="form-control" id="close_amount" name="close_amount" value="<?=$balance_amount; ?>" placeholder="Menu" step="0.01" max="<?=$balance_amount;?>" required>
</div>

<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>

<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } if($_POST['act']=='purchase_closebill') 
{ 

if($ID !='0') {
$select_order=mysqli_query($conn,"select * from  purchase where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_order);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-12">
<h6 for="inputMenu" class="form-label">Invoice No: <?=$invoice_num; ?></h6>
</div>
<div class="col-md-12">
<label for="inputMenu" class="form-label">Enter Amount</label>
<input type="number" class="form-control" id="close_amount" name="close_amount" value="<?=$balance_amount; ?>" placeholder="Menu" step="0.01" max="<?=$balance_amount;?>" required>
</div>

<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>

<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } if($_POST['act']=='move_invoice') 
{ 

if($ID !='0') {
$select_order=mysqli_query($conn,"select * from  order_confirmation where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_order);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-12">
<h6 for="inputMenu" class="form-label">Total Amount: ₹<?=$total_order_amount; ?></h6>
</div>
<div class="col-md-12">
<label for="inputMenu" class="form-label">Invoice Date</label>
<input type="date" class="form-control" id="invoice_date" name="invoice_date" value="<?=$currentDate; ?>" required>


</div>

<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
<div class="col-xl-12" >
<label for="inputLastName" class="form-label mt-20">Invoice No.</label>
<input type="text" class="form-control p-qnt" id="invoice_num" name="invoice_num" placeholder="Invoice No." value="<?=$invoice_num;?>" required="">
</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } ?>