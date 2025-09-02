<?
extract($_REQUEST);
session_start();
include 'dilg/cnt/join.php';
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');
$ID = $_POST['id'];
$Usertype=$_SESSION['USERTYPE'];

 
$sql_product=mysqli_query($conn,"select * from  product where status='1' and category_name='".$_POST['category_name']."' ORDER BY product_name asc");  
?>
<select class="multiple-select" name="product_name[]" id="product_name<?=$_POST['row_id'];?>" onchange="getvariant(this.value, '<?=$_POST['row_id'];?>')" required>
<?if(mysqli_num_rows($sql_product) !='0'){?>

<option value="">Select Product</option>
<?
while($row_product=mysqli_fetch_array($sql_product))
{
?>
<option value="<?=$row_product['id']?>" <? if($row_product['product_name'] == $product_name ) { ?>selected
<? } ?> ><?=$row_product['product_name'];?></option>
<?
} }else{
	?>
		<option value=''>No Product Found</option>
<? } ?></select><script>$('.multiple-select').select2({
    theme: 'bootstrap4',
    width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    placeholder: $(this).data('placeholder'),
	// maximumSelectionLength: 1,
    allowClear: Boolean($(this).data('allow-clear')),
});</script> 