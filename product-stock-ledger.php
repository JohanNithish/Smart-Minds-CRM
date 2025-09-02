<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$Usertype=$_SESSION['USERTYPE'];


if($Sub=='Search')
{
if($warehouse_name!=''){
	 $subqry .=" and stock.user_type='1' and stock.from_id='$warehouse_name' ";
}
if($type!='' && $type!='Both'){
	$subqry .=" and stock.type='$type' ";
}

if($category_name!=''){
	 $subqry .=" and stock.category_name ='$category_name'";
}

if($product_name!=''){
	 $product_ids = implode(", ", $product_name);
	 $subqry .=" and stock.product_id IN ($product_ids)";
}

if($fromDate !='' && $endDate !='')
{
$subqry2 .=" and (date(stock.created_datetime) BETWEEN '".$fromDate."' and '".$endDate."')";
$closequery2 ="and (date(stock.created_datetime) < '".$fromDate."')";
}
}
if($subqry2 ==''){
$subqry2 .= ' and date(stock.created_datetime) between (CURDATE() - INTERVAL 1 WEEK ) and CURDATE()';
$fromDate=date("Y-m-d", strtotime("-1 WEEK", strtotime($currentDate)));
$endDate=$currentDate;
}
if($warehouse_name==''){
	$subqry .=" and stock.user_type='$Usertype' and stock.from_id='".$_SESSION['UID']."' ";
}


?>

              

    <!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h5 class="mb-0 text-dark">Product-wise Stock Ledger</h5>
<?if($Usertype==0){?>
<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<a href="add-stock-in.php" class="btn btn-primary">Add Stock</a>
<!-- Modal -->
</div>
</div><?}?>
</div>
<hr/>

<form action="#" method="post" class="row g-3 mb-3" enctype="multipart/form-data">
	<? if($_SESSION['USERTYPE']==0){?>
<div class="col-md-4" >
<label for="inputLastName" class="form-label mt-20">Select Warehouse</label>
<select class="single-select" name="warehouse_name">
<option value="">Admin</option>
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
</div><?}?>

<div class="col-md-4 mt-20">
<label class="form-label">Select Category</label>

<select class="single-select" name="category_name" onchange="getproduct(this.value);" id="category_name" >
<option  value="">Select Category</option>
<? 
$sql_category=mysqli_query($conn,"select * from stock group by category_name ORDER BY category_name asc"); 
while($row_category=mysqli_fetch_array($sql_category))
{
?>
<option value="<?=$row_category['category_name']?>" <? if($row_category['category_name'] == $category_name ) { ?>selected
<? } ?> ><?=$row_category['category_name'];?></option>
<?
}
?>
</select>
</div>
<div class="col-md-4 mt-20">
<label class="form-label">Select Product</label>
<div id="product">
<select class="multiple-select" multiple="multiple" name="product_name[]" id="product_name" >
<? 
if($category_name!=''){
$sql_product=mysqli_query($conn,"select * from stock where category_name='$category_name' group by product_name ORDER BY product_name asc"); 
if(mysqli_num_rows($sql_product)){
while($row_product=mysqli_fetch_array($sql_product))
{
?>
<option value="<?=$row_product['product_id'];?>"  <?  if ($product_name!='' && is_array($product_name)) {  foreach ($product_name as $selected_product) {
                        if ($row_product['product_id'] == $selected_product) {echo 'selected';}} }  ?>  ><?=$row_product['product_name'];?></option>
<?
}  } } 
?>
</select>
</div>
</div>


<div class="col-md-2 mt-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate;?>" name="fromDate">
</div>
<div class="col-md-2 mt-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate;?>" name="endDate">
</div>

<div class="col-md-3">
<label for="inputAddress" class="form-label width-100" >Stock Type</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="inlineRadio3" value="Both" <? if($type =='Both' || $type=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio3">Both</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="inlineRadio1" value="IN" <? if($type =='IN') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">IN</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="inlineRadio2" value="OUT" <? if($type =='OUT') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio2">Out</label>
</div>


</div>
<div class="col-md-4 d-flex gap-2 align-self-end">
<input type="submit" class="btn btn-primary px-4" name="Sub" value="Search">
<a href="product-stock-ledger.php" class="btn btn-danger px-2">Clear all</a>
</div>
</form>

<h6 class="mb-0 mt-5 text-uppercase">Product-wise Stock Ledger</h6>
<hr>
<?


$select_stock=mysqli_query($conn,"SELECT CASE WHEN stock.type = 'IN' THEN order_stock.ref_num WHEN stock.type = 'OUT' THEN order_confirmation.invoice_num END AS reference_number, stock.* FROM stock LEFT JOIN order_confirmation ON order_confirmation.id = stock.transfer_id LEFT JOIN order_stock ON order_stock.id = stock.transfer_id WHERE 1=1 $subqry $subqry2 order by stock.product_name asc, id asc"); 

// echo "SELECT CASE WHEN stock.type = 'IN' THEN order_stock.ref_num WHEN stock.type = 'OUT' THEN order_confirmation.invoice_num END AS reference_number, stock.* FROM stock LEFT JOIN order_confirmation ON order_confirmation.id = stock.transfer_id LEFT JOIN order_stock ON order_stock.id = stock.transfer_id WHERE 1=1 $subqry $subqry2 order by stock.product_name asc, id asc";
// echo  "select * from stock stock where 1=1 $subqry $subqry2 order by stock.product_name asc, id asc";

// echo "select s.*, oc.invoice_num from stock s inner join order_confirmation oc on s.transfer_id = oc.id where 1=1 $subqry $subqry2 order by s.product_name asc, s.id asc";
if(mysqli_num_rows($select_stock)>>0 ){ 
?>

<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered stock-table bg-white" style="width:100%">
<thead>
<tr style="">
   <th class="d-none">SNO</th>
<th>Date</th>
<th>Opening Stock</th>
<th>Stock-IN</th>
<th>Stock-OUT</th>
<th>IN Stock (Balance)</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
$TotalIN = 0; 
$TotalOUT = 0;
$first_count=0;
$Closing_stock="";
$Product="";
while($row_stock=mysqli_fetch_array($select_stock))
{ 

$Product=$product_name;
$product_name=$row_stock['product_name'];
$category_name=$row_stock['category_name'];
if($Product!= $product_name && $SNo>>0){
	?>
	
<tr >
<td class="d-none"><?echo $SNo=$SNo+1; ?></td>
<td colspan="5" class="bg-light-success"></td>
<td class="d-none"></td>
<td class="d-none"></td>
<td class="d-none"></td><td class="d-none"></td>
</tr>
<? if($Closing_stock !=0){ ?>
<tr >
<td class="d-none"><?echo $SNo=$SNo+1; ?></td>
<td class="text-right" colspan="2"><b>Closing Stock</b></td>
<td class="d-none"></td>
<td ><b><?=$Closing_stock;?> + </b></td>
<td></td>
<td></td>

</tr><? }  ?>

<tr >
<td class="d-none"><?echo $SNo=$SNo+1; ?></td>
<td class="text-right" colspan="2"><b>Total</b></td>
<td class="d-none"></td>
<td><b><?=$TotalIN; ?> <? if($Closing_stock !='0'){ ?> = <?=$TotalIN + $Closing_stock; } $Closing_stock=""; $first_count=0; $TotalIN=0; ?></b></td>
<td><b><?=$TotalDebit; $TotalDebit=0; ?></b></td>
<td><b><?=$BalStock; ?></b></td>
</tr>


<? } if($Product!= $product_name ){ ?>

<tr class="trclose stock-ledger" >
<td class="d-none"><?echo $SNo=$SNo+1; ?></td>
<td class="d-none"></td>
<td colspan="5" class="text-center fw-700"><?=$product_name; ?> - <small class="second-title"><?=$category_name; ?></small></td>
<td class="d-none"></td>
<td class="d-none"></td><td class="d-none"></td> 
</tr>
<? } 

$Created_date=$created_datetime;
$product_id=$row_stock['product_id'];
$stockId=$row_stock['id'];
$noof_stock=$row_stock['stock'];
$is_sales=$row_stock['is_sales'];
$is_return=$row_stock['is_return'];
$BalStock=$row_stock['balance_stock'];
$reference_number=$row_stock['reference_number'];
$Type=$row_stock['type'];
$to_id=$row_stock['to_id'];
if($Type == 'IN'){
$credit=$noof_stock;
$TotalIN  = $TotalIN + $credit;
$Debit='';
$Credit = $credit;
}else{
$debit=$noof_stock;
$TotalDebit  = $TotalDebit + $debit;
$Credit='';
$Debit = $debit;
}
if($is_sales==0 && $Type == 'IN' && $Usertype==0){
$select_vendor=mysqli_query($conn,"select company_name from vendor where id='$to_id' order by id asc"); 
$row_vendor=mysqli_fetch_array($select_vendor);
$company_name=$row_vendor['company_name'];
if($is_return == 0){
//$out_type=" <span class=\"text-danger\">(Vend.: ".$company_name.")</span><br><b>Invoice No.: ".$reference_number."</b>";
$out_type=" <span class=\"text-danger\">(Vend.: ".$company_name.")</span>";
}else{
$out_type=" <span class=\"text-danger\">(Return)</span></b>";
}


}elseif($is_sales==0 && $Type == 'OUT' && $Usertype==0){
$select_ware=mysqli_query($conn,"select warehouse_name from warehouse where id='$to_id' order by id asc"); 
$row_ware=mysqli_fetch_array($select_ware);
$warehouse_name=$row_ware['warehouse_name'];
$out_type=" <span class=\"text-danger\">(Ware.: ".$warehouse_name.")</span>";
}elseif($is_sales==0 && $Type == 'IN' && $Usertype==1){
$out_type=" <span class=\"text-danger\">(By Admin)</span>";
}
else{
$select_cust=mysqli_query($conn,"select customer_name from customer where id='$to_id' order by id asc"); 
$row_cust=mysqli_fetch_array($select_cust);
$customer_name=$row_cust['customer_name'];
$out_type=" <span class=\"text-danger\">(Cust.: ".$customer_name.")</span><br><b>Invoice No : ".$reference_number."</b>";
}

$created_datetime=$row_stock['created_datetime'];


if((date('Y-m-d', strtotime($Created_date)) != date('Y-m-d', strtotime($created_datetime))) || $Product!= $product_name )
{
$Close_values=mysqli_query($conn,"SELECT balance_stock as totalClosing FROM stock  where 1=1  and (product_id = '".$product_id."') and (date(created_datetime) < '".date('Y-m-d', strtotime($created_datetime))."') $subqry  order by created_datetime desc limit 1");
if(mysqli_num_rows($Close_values) >> 0){
$Row_close = mysqli_fetch_array($Close_values);
$TotalClose = $Row_close['totalClosing'];
}
else{
$TotalClose=0;
}
}else{
	$TotalClose="";
}
$first_count= 1 + $first_count;
if($first_count==1 ){
	$Closing_stock=$TotalClose;
}
?>

<tr >
   <td class="d-none"><?echo $SNo=$SNo+1; ?></td>
<td><?=date('d-m-y', strtotime($created_datetime))?> - <?=date('l', strtotime($created_datetime)).$out_type;?> </td>
<td><?=$TotalClose; ?></td>
<td><?=$Credit; ?></td>
<td><?=$Debit; ?></td>
<td><?=$BalStock; ?></td>
</tr>
<? } ?>

<tr >
<td class="d-none"><?echo $SNo=$SNo+1; ?></td>
<td colspan="5" class="bg-light-success"></td>
<td class="d-none"></td>
<td class="d-none"></td>
<td class="d-none"></td><td class="d-none"></td>
</tr>
<? if($Closing_stock !=0){ ?>
<tr >
<td class="d-none"><?echo $SNo=$SNo+1; ?></td>
<td class="text-right" colspan="2"><b>Closing Stock</b></td>
<td class="d-none"></td>
<td ><b><?=$Closing_stock;?> + </b></td>
<td></td>
<td></td>

</tr><? }  ?>


<tr >
<td class="d-none"><?echo $SNo=$SNo+1; ?></td>
<td class="text-right" colspan="2"><b>Total</b></td>
<td class="d-none"></td>
<td><b><?=$TotalIN; ?> <? if($Closing_stock !='0'){ ?> = <?=$TotalIN + $Closing_stock; }?></b></td>
<td><b><?=$TotalDebit; ?></b></td>
<td><b><?=$BalStock; ?></b></td>
</tr>

</tbody>

</table>
</div>
<?
}else{echo "No Records Found";}?>
<script>
function getproduct(val,row_id){
$.ajax({
url: "fetch-stock-multi-product.php", 
type: "POST",
data: "category_name="+val,
success: function(result){
$("#product").html(result);
}});
}
</script>

<?php
}
include 'template.php';
?>