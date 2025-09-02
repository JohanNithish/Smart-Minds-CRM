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
}
if($fromDate =='')
{
$fromDate = date('Y-m-d');
}
$subquery .=" and date(created_datetime) <='".$fromDate."' ";



?>


<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h5 class="mb-0 text-dark">Stock Warning Report</h5>
<div class="ms-auto">
</div>
</div>
<hr/>
<?  $select_product=mysqli_query($conn,"select s.*, w.warehouse_name, p.stock_warning, p.category_name from stock s inner join (select MAX(id) as max_id from stock where user_type = '1' $subquery group by product_id, from_id) latest_stock on s.id = latest_stock.max_id inner join warehouse w on s.from_id = w.id inner join product p on s.product_id = p.id where s.balance_stock <= p.stock_warning order by w.warehouse_name asc"); 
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
<option value="">All Warehouse</option>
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
<th>Warehouse Name</th>
<th>Category Name</th>
<th>Product Name</th>
<th>Stock Warning</th>
<th>Current Stock</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_product=mysqli_fetch_array($select_product))
{ 
$SNo = $SNo + 1; 
$id=$row_product['id'];
$from_id=$row_product['from_id'];
$product_name=$row_product['product_name'];
$product_id=$row_product['product_id'];
$balance_stock=$row_product['balance_stock'];
$created_datetime=$row_product['created_datetime'];  
$warehouse_name=$row_product['warehouse_name'];
$stock_warning=$row_product['stock_warning'];
$category_name=$row_product['category_name'];
if($stock_warning==''){
	$stock_warning=0;
}
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=$warehouse_name; ?></td>
<td><?=$category_name; ?></td>
<td><?=$product_name; ?></td>
<td><?=$stock_warning; ?></td>
<td><b class="text-danger"><?=$balance_stock; ?></b></td>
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