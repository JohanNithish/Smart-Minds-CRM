<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$Usertype=$_SESSION['USERTYPE'];
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');
$PendingDate = date('Y-m-d', strtotime('-60 days'));

if($Usertype!=0){
	$subqry=" and user_type=$Usertype and created_by='".$_SESSION['UID']."'";
}

$total_pending_amount=mysqli_query($conn,"SELECT COUNT(id) AS PendingInvoice, COALESCE(SUM(balance_amount),0) AS PendingAmount FROM order_confirmation where 1=1 and status='Pending' and date(created_datetime) < '$PendingDate'  and is_pending=0"); 

$row_pendingamount=mysqli_fetch_array($total_pending_amount);

$pending_quotation=mysqli_query($conn,"SELECT COUNT(total_order_amount) AS pending_count, COALESCE(SUM(total_order_amount),0) AS pending_tot_amound FROM quotation WHERE status='Pending' $subqry "); 
$row_pending=mysqli_fetch_array($pending_quotation);

$total_sales=mysqli_query($conn,"SELECT COUNT(total_order_amount) AS tot_sales, COALESCE(SUM(total_order_amount),0) AS sales_amount FROM order_confirmation where 1=1  and is_pending=0 $subqry" ); 
$row_sales=mysqli_fetch_array($total_sales);

$total_Dispatch=mysqli_query($conn,"SELECT COUNT(total_order_amount) AS tot_sales FROM order_confirmation where 1=1  and is_pending=0 $subqry"); 

?>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">

<div class="col">
<div class="card radius-10 bg-danger ">
<div class="card-body"><a href="pending-bill.php?status=Pending">
<div class="d-flex justify-space-between align-items-center">
<div>
<h6 class="mb-0 text-white dashboard-h">Pending Payments </h6>
<div class="d-flex gap-2 align-items-center">
<h4 class="my-1 text-white dashboard-num"><?=$row_pendingamount['PendingInvoice'];?> |</h4>
<h5 class="text-white text-end m-0 dashboard-num fs-6">₹<?=round($row_pendingamount['PendingAmount'],1);?></h5>
</div>

</div>
<div class="widgets-icons bg-white"><i class="fadeIn animated text-dark bx bx-wallet"></i>
</div>
</div></a>
</div>
</div>
</div>

<div class="col">
<div class="card radius-10 bg-success Shipped">
<div class="card-body"><a href="list-quotation.php?status=Pending">
<div class="d-flex justify-space-between align-items-center">
<div>
<h6 class="mb-0 text-white dashboard-h">Pending Quotation </h6>
<div class="d-flex gap-2 align-items-center">
<h4 class="my-1 text-white dashboard-num"><?=$row_pending['pending_count'];?> |</h4>
<h5 class="text-white text-end m-0 dashboard-num fs-6">₹<?=round($row_pending['pending_tot_amound'],1);?></h5>
</div>

</div>
<div class="widgets-icons bg-white"><i class="fadeIn animated text-dark bx bx-wallet"></i>
</div>
</div></a>
</div>
</div>
</div>

</div>
<?  $select_product=mysqli_query($conn,"select s.*, p.stock_warning, p.category_name from stock s inner join product p on s.product_id = p.id inner join (select MAX(id) as max_id from stock where user_type = '$Usertype' and from_id = '".$_SESSION['UID']."' GROUP BY product_id) latest_stock ON s.id = latest_stock.max_id where s.balance_stock <= p.stock_warning ORDER BY s.product_name ASC"); 

if(mysqli_num_rows($select_product)>>0){ 
?>
<div class="page-breadcrumb d-none d-sm-flex justify-content-center align-items-center mb-3 mt-4">
<h5 class="mb-0 text-dark">Stock Warning</h5>

</div>
<hr/>

<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th class="d-none">SNo</th>
<th>Category Name</th>
<th>Product Name</th>
<th>Stock Warning</th>
<th>Current Stock</th>
<? if($Usertype==0){ ?><th>Action</th><? } ?>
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
$balance_stock=$row_product['balance_stock'];
$created_datetime=$row_product['created_datetime'];  
$stock_warning=$row_product['stock_warning'];
$category_name=$row_product['category_name'];
if($stock_warning==''){
	$stock_warning=0;
}
?>
<tr>
<td class="d-none"><?=$SNo; ?></td>
<td><?=$category_name; ?></td>
<td><?=$product_name; ?></td>
<td><?=$stock_warning; ?></td>
<td><b class="text-danger"><?=$balance_stock; ?></b></td>
<? if($Usertype==0){ ?><td>
<a href="add-stock-in.php" class="btn btn-success rounded-pill">Add Stock</a>
</td><? } ?>
</tr>
<?  } ?>
</tbody>
</table>
</div>
</div>
</div>
<? } ?>
<?php
}
include 'template.php';

?>