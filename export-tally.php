<?php  
include 'dilg/cnt/join.php';
extract($_REQUEST);
if($Submit=='Download Excel')
{
$fromDate = $_POST['fromDate'];
$endDate = $_POST['endDate'];
$warehouse_name = $_POST['warehouse_name'];
$InvoiceNum = $_POST['InvoiceNum'];

if($warehouse_name !=''){
if($warehouse_name == 'Admin'){
$subqry = " and warehouse_id='1001' and warehouse_name='Admin'";
}else{
$subqry = " and warehouse_id='$warehouse_name'";
}
}

if($InvoiceNum !=''){
$Invoicesubqry = " and oc.id='$InvoiceNum'";
}
if($fromDate !='' && $endDate !='')
{
$subquery2 .=" and (date(oc.created_datetime) BETWEEN '".$fromDate."' and '".$endDate."')";
}
}

$select_sales=mysqli_query($conn,"SELECT op.*,  oc.id, oc.created_datetime, oc.invoice_num, oc.customer_name,  op.invoice_id, op2.hsn_code FROM ordered_products op INNER JOIN order_confirmation oc ON op.invoice_id = oc.id INNER JOIN product op2 ON op.product_name = op2.product_name WHERE oc.is_pending = '0' and oc.is_deleted = '0'  $subqry $subquery2 $Invoicesubqry ORDER BY oc.created_datetime asc");

$file=$heading0.$form_type.date('d-m-Y').".xls";
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment;filename=".$file );
header('Pragma: no-cache');
header('Expires: 0');

?>
<table>
<tr style="font-weight: 800;background-color:#90BBED;border:1px solid #000;">
<td>InvNo</td>
<td>Inv_Dt</td>
<td>Pty_Name</td>
<td>Vch_Type</td>
<td>GSTIN</td>
<td>StateOfSupply</td>
<td>Product_Name</td>
<td>HSNCode</td>
<td>Qty</td>
<td>UOM</td>
<td>TaxPer</td>
<td>TaxableAmt</td>
<td>IGSTAmt</td>
<td>SGSTAmt</td>
<td>CGSTAmt</td>
<td>Cess</td>
<td>Round Off</td>
<td>Net_Amt</td>
<td>Narration</td>
<td>Sales Ledger</td>
<td>Other Ledger</td>
<td>other amt</td>
<td>DISCOUNT1</td>
<td>Add Discount</td>
</tr>
<?   
$SNo = 0;
while($row_sale=mysqli_fetch_array($select_sales))
{ 
$SNo = $SNo + 1; 
$order_id=$row_sale['id'];
$ShopCode=$row_sale['branch'];
$invoice_id=$row_sale['invoice_id'];
$InvoiceDate=$row_sale['InvoiceDate'];
$customer_name=$row_sale['customer_name'];
$product_name=$row_sale['product_name'];
$hsn_code=$row_sale['hsn_code'];
$quantity=$row_sale['quantity'];
$variant=$row_sale['variant'];
$invoice_num=$row_sale['invoice_num'];
$gst=$row_sale['gst'];
$rate=$row_sale['rate'];
$created_datetime=$row_sale['created_datetime'];
$discount=$row_sale['discount'];
$ProductAmount = $rate * $quantity;
$GSTAmount = ($ProductAmount/100) * $gst;
$NetAmount = $ProductAmount+$GSTAmount;
if($discount > 0){
$DiscountAmount = ($ProductAmount/100) * $discount;
$NetAmount = $NetAmount-$DiscountAmount;
}
?>
<tr style="border:1px solid #ddd;">
<td><?=$invoice_num; ?></td>
<td><?=date('d-m-y',strtotime($created_datetime)); ?></td>
<td><?=$customer_name; ?> </td>
<td>Sales Inventory</td>
<td></td>
<td>Tamil Nadu</td>
<td><?=$product_name; ?></td>
<td><?=$hsn_code; ?></td>
<td><?=$quantity; ?></td>
<td><?=$variant; ?></td>
<td><?=$GSTAmount; ?></td>
<td><?=$ProductAmount; ?></td>
<td></td>
<td><?=$GSTAmount/2; ?></td>
<td><?=$GSTAmount/2; ?></td>
<td></td>
<td></td>
<td><?=$NetAmount; ?></td>
<td></td>
<td>GST SALES <?=$gst; ?>%</td>
<td></td>
<td></td>
<td><?=$DiscountAmount; ?></td>
<td></td>
</tr>
<? } ?>
</table>
