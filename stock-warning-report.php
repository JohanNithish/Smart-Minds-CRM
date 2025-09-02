<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Usertype=$_SESSION['USERTYPE'];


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
<?  $select_product=mysqli_query($conn,"select s.*, p.stock_warning, p.category_name from stock s inner join product p on s.product_id = p.id inner join (select MAX(id) as max_id from stock where user_type = '$Usertype' and from_id = '".$_SESSION['UID']."' $subquery GROUP BY product_id) latest_stock ON s.id = latest_stock.max_id where s.balance_stock <= p.stock_warning ORDER BY s.product_name ASC"); 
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