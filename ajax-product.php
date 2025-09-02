<?
extract($_REQUEST);
session_start();
include 'dilg/cnt/join.php';
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');
$category_name = $_POST['category_name'];
$Usertype=$_SESSION['USERTYPE'];
 
$select_product=mysqli_query($conn,"select s.*, p.category_name from stock s inner join product p on s.product_id = p.id inner join (select MAX(id) as max_id from stock where user_type = '$Usertype' and from_id = '".$_SESSION['UID']."' GROUP BY product_id) latest_stock ON s.id = latest_stock.max_id ORDER BY s.product_name ASC" );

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
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th width="55%">Product Name</th>
<th width="12.5%">Total<br>Stock</th>
<th width="20%">Stock</th>
<th width="12.5%">Balance<br>Stock</th>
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
$product_id=$row_product['product_id'];
$status=$row_product['status'];
$category_name=$row_product['category_name'];
$created_datetime=$row_product['created_datetime'];
$balance_stock=$row_product['balance_stock'];
//if($balance_stock>>0){
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><div id="show_product<?=$SNo;?>"><?= wordwrap($product_name, 20, "<br />\n"); ?> <small class="text-danger fw-bold">(<?=$category_name; ?>)</small></div>
<input type="hidden" name="product_id[]" value="<?=$product_id; ?>">
<input type="hidden" name="product_name[]" value="<?=$product_name; ?>">
<input type="hidden" name="category_name[]" value="<?=$category_name; ?>">
</td>
<td><?=$balance_stock; ?></td>
<td><input type="number" name="stock[]" id="stock<?=$SNo;?>" onchange="getbalance('<?=$SNo;?>','<?=$balance_stock; ?>',this.value);" class="form-control w-75 px-1" value="<?=$stock;?>" min="1" max="<?=$balance_stock; ?>" <? if($balance_stock==0){echo "readonly";} ?> placeholder="Stock"></td>
<td id="balance_stock<?=$SNo;?>"><?=$balance_stock; ?></td>

</tr>
<? } //} ?>
</tbody>
</table>
</div>
</div>
</div></div>
<div class="col-12 mt-2">
<button type="button" onclick="getpreview();" class="btn btn-warning px-5">Preview</button>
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
<? } else { echo "Please add stock";  }

?>