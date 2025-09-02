<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
if($_SESSION['USERTYPE']!=0){header('location:home.php');}
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$location = addslashes($location);
$warehouse_name = addslashes($warehouse_name);
if($Submit=='Add')
{
   $check_select=mysqli_query($conn,"select * from warehouse where incharge_mobile='$incharge_mobile' "); 
  if(mysqli_num_rows($check_select)==0){
$encrypted_password = encrypt_decrypt('encrypt', $incharge_mobile );
$insert_warehouse=mysqli_query($conn,"INSERT INTO warehouse set warehouse_name='$warehouse_name', location='$location', incharge_name='$incharge_name', incharge_mobile='$incharge_mobile', password='$encrypted_password', user_type='1', status = '$status', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'  ");
if($insert_warehouse)
{
$msg = 'Warehouse Added Successfully';
header('Location:manage-warehouse.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}else{
  $alert_msg = 'Mobile number already exists!!!';
    header('Location:manage-warehouse.php?alert_msg='.$alert_msg);
}
}
if($Submit=='Update')
{
    $check_select=mysqli_query($conn,"select * from warehouse where incharge_mobile='$incharge_mobile' "); 
  if(mysqli_num_rows($check_select)==0 || $old_mobile==$incharge_mobile ){
   $encrypted_password = encrypt_decrypt('encrypt', $incharge_mobile );
$update_warehouse=mysqli_query($conn,"update warehouse set warehouse_name='$warehouse_name', location='$location', incharge_name='$incharge_name', incharge_mobile='$incharge_mobile', password='$encrypted_password', status = '$status', modified_by = ".$_SESSION['UID'].", modified_datetime ='$currentTime'  where id='$MainId' ");
if($update_warehouse)
{
$msg = 'Warehouse Updated Successfully';
header('Location:manage-warehouse.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}else{
  $alert_msg = 'Mobile number already exists!!!';
    header('Location:manage-warehouse.php?alert_msg='.$alert_msg);
}

}
if($act=='delete' && $ID>0) 
{
$warehouse_DeleteValues = mysqli_query($conn,"delete from warehouse where id ='$ID' ");
if($warehouse_DeleteValues)
{
$alert_msg = 'Warehouse Details Successfully';
header('Location:manage-warehouse.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:manage-warehouse.php?alert_msg='.$alert_msg);
}
}


if($_POST['act']=='ust')
{
   ob_clean();
   if($id != '' && $status != '')
   {
      $rs_UpdReg = mysqli_query($conn,"update warehouse set status = '$status' where id = '$id'");
   }
   ?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from warehouse where id = '$id'");
   if(mysqli_num_rows($rs_SelReg)>0)
   {
      $rows_Reg = mysqli_fetch_array($rs_SelReg);
   }        
   ?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['status']?>')</script>
<?
   exit();
}
?>
<script language="javascript">

function chStatus(id,st){
            $.ajax({
            url:'manage-warehouse.php',
            data:'act=ust&id='+id+"&status="+st,      
            type:'POST',
            success:function(data){  
            drwStatus(id, st)
            }        
         });
}</script>
 <script>
function drwStatus(id, St){

   if(St=='1'){
     
      document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success padx-5 radius-30">Active</span>';
   }  
   else{
       document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive" class="btn btn-danger padx-5 radius-30">Inactive</span>';
     
   }
}
 </script>



<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
     <h5 class="mb-0 text-dark">Manage Warehouse</h5>

<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)">Add Warehouse</button>
<!-- Modal -->
</div>
</div>
</div>
<hr/>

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
<?  $select_warehouse=mysqli_query($conn,"select * from warehouse order by id desc "); 
if(mysqli_num_rows($select_warehouse)>>0){ 
?>
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>Warehouse Name</th>
<th>Location</th>
<th>Incharge Name</th>
<th>Incharge Mobile</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_warehouse=mysqli_fetch_array($select_warehouse))
{ 
$SNo = $SNo + 1; 
$id=$row_warehouse['id'];
$warehouse_name=$row_warehouse['warehouse_name'];
$location=$row_warehouse['location'];
$incharge_name=$row_warehouse['incharge_name'];
$incharge_mobile=$row_warehouse['incharge_mobile'];
$status=$row_warehouse['status'];
$password=$row_warehouse['password'];
$created_datetime=$row_warehouse['created_datetime'];
$decrypted_password = encrypt_decrypt('decrypt', $password );   
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=$warehouse_name; ?></td>
<td><?=$location; ?></td>
<td><?=$incharge_name; ?></td>
<td><b>Username:</b> <?=$incharge_mobile; ?><br>
<b>Password:</b> <?=$decrypted_password; ?></td>
<td><div id="spSt<?=$id?>"></div>
            <script>drwStatus('<?=$id?>', '<?=$status?>')</script></td>
<td>
<div class="d-flex order-actions">
<a href="#" class="btn btn-add btn-sm" tooltip="Edit" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$id; ?>)"><i class="bx bxs-edit"></i></a>
<a href="#" class="ms-3" data-toggle="modal" tooltip="Delete" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-warehouse.php?act=delete&id=<?=$id ?> ' }"><i class="bx bxs-trash"></i></a>
</div>
</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>

<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-xl">
<div class="modal-content">
<div class="modal-header">
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">

<div id="output"></div>
</div>
</div>
</div>

</div>
</div>
</div>



<script>
function getedit(val){

$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=warehouse",
success: function(result){
$("#output").html(result);
}});
}
</script> 
<?php
}
include 'template.php';
?>