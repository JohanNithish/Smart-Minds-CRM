<?
extract($_REQUEST);
session_start();
include 'dilg/cnt/join.php';
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');
$category_name = $_POST['category_name'];
$Usertype=$_SESSION['USERTYPE'];

// $Category= str_replace(",","', '",$category_name);
// if($category_name!='') 
// { 
$select_product=mysqli_query($conn,"select * from product where status='1' order by product_name asc ");

if(mysqli_num_rows($select_product)>>0){ 
?>
<div class="row ">
<div class="col-12">
<div class="card bx-shadow-none mb-0">
<div class="card-body srch-top-2 ps-0 py-2">
<div class="table-responsive">
<table id="example" class="table table-bordered stock-table" style="width:100%">
<thead>
<tr>
<th class="d-none">SNo</th>
<th width="68%">Product Name</th>
<th width="20%">Stock</th>
<th width="12.5%">Total Stock</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_product=mysqli_fetch_array($select_product))
{ 
$SNo = $SNo + 1; 
$id=$row_product['id'];
$product_name=$row_product['product_name'];
$category_name=$row_product['category_name'];
$status=$row_product['status'];
$created_datetime=$row_product['created_datetime'];
$sel_stock=mysqli_query($conn,"select balance_stock from stock where product_id='$id' and user_type='$Usertype' and from_id='".$_SESSION['UID']."' order by id desc limit 1"); 
$row_stock=mysqli_fetch_array($sel_stock);
$total_stock=$row_stock['balance_stock'];
if($total_stock==""){
	$total_stock=0;
}
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td ><div id="show_product<?=$id;?>"><?= wordwrap($product_name, 20, "<br />\n"); ?> <small class="text-danger fw-bold">(<?=$category_name; ?>)</small></div>
<input type="hidden" name="product_id[]" value="<?=$id; ?>">
<input type="hidden" name="product_name[]" id="product_name<?=$id;?>" value="<?=$product_name; ?>">
<input type="hidden" name="category_name[]" value="<?=$category_name; ?>">
</td>
<td><input type="number" name="stock[]" id="stock" onchange="getbalance('<?=$id;?>','<?=$total_stock; ?>',this.value);" class="form-control w-75 px-1" value="<?=$stock;?>" min="1"  placeholder="Stock"></td>
<td id="total_stock<?=$id;?>"><?=$total_stock; ?></td>

</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div></div>
<div class="col-12 mt-2">
<button type="submit" name="Submit" class="btn btn-success px-5" value="Add">Add</button>
</div>

</div>
<script type="text/javascript">
	$(document).ready(function() {
$('#example').DataTable({
lengthChange: false,
paging: false,
info: false,
pageLength: 100,
});	
} );
</script>
<? } else { echo "No Product Found";  }
//}
?>