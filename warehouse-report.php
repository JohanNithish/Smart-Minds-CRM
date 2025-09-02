<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
if($_SESSION['USERTYPE']!=0){header('location:home.php');}
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Usertype=$_SESSION['USERTYPE'];

if($warehouse_name!=''){
	$subquery .="  and from_id='$warehouse_name'";
	if($fromDate !='')
{
$subquery .=" and date(created_datetime) <='".$fromDate."' ";
}
}

?>


<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h5 class="mb-0 text-dark">Warehouse Stock Report</h5>
<div class="ms-auto">
</div>
</div>
<hr/>
<?  $select_product=mysqli_query($conn,"select s.*, p.stock_warning, p.category_name from stock s inner join product p on s.product_id = p.id inner join (select MAX(id) as max_id from stock where user_type = '1' $subquery GROUP BY product_id) latest_stock ON s.id = latest_stock.max_id ORDER BY s.product_name ASC"); 
?>
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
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
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<form action="<?=$_SERVER['PHP_SELF'];?>" method="post">
<div class="d-flex gap-2">


<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Select Warehouse</label>
<select class="multiple-select" name="warehouse_name">
<option value="">Select Warehouse</option>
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

<div class="col-md-2 mb-20">
<label class="form-label">Select Date</label>
<input type="date" class="result form-control" value="<?=$fromDate; ?>"  name="fromDate">

</div>

<div class="col-md-1 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">

</div>
</div> 
</form>
<? if(mysqli_num_rows($select_product)>>0 && $subquery!=''){ ?>
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>Category Name</th>
<th>Product Name</th>
<th>Total Stock</th>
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
$variant=$row_product['variant'];
$stock_warning=$row_product['stock_warning'];
$status=$row_product['status'];
$created_datetime=$row_product['created_datetime']; 
$total_stock=$row_product['balance_stock'];
if($total_stock==""){
	$total_stock="0";
}
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=$category_name; ?></td>
<td><?=$product_name; ?></td>
<td class="<?if($stock_warning>=$total_stock){echo "text-danger fw-bold";}?>" ><?=$total_stock; ?></td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? }elseif($subquery=='') { echo "Select warehouse and date";  }  else { echo "No Records Found";  } ?>

<?php
}
include 'template.php';
?>