<?
ob_start();
ob_clean();
session_start();
if($_SESSION['UID']=='' ) header('Location:index.php');
include 'dilg/cnt/join.php';
date_default_timezone_set("Asia/Kolkata");
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('d-m-Y');
extract($_REQUEST);

$ID = $_GET['id'];
$order_id = $ID;

$sel_rows=mysqli_query($conn,"select * from quotation where id='$ID' ");
$rows_R = mysqli_fetch_object($sel_rows);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$PRODUCT_amount=$product_amount;

$GST_amount=$gst_amount/2;
if($GST_amount==0){
  $GST_amount="Rs. 0";
}
else{
$GST_amount="Rs. ".$GST_amount;
}

$Tot_GST_amount="Rs. ".$gst_amount;

$total_package_amount="Rs. ".$total_package_amount;
$Total_order_amount=$total_order_amount;
$select_customer=mysqli_query($conn,"select * from customer where id='$customer_id'");
$row_customer=mysqli_fetch_array($select_customer);
$customer_type=$row_customer['customer_type'];
$customer_name=addslashes($row_customer['customer_name']);
$gst=$row_customer['gst'];
$address=addslashes($row_customer['address']);
$mobile=$row_customer['mobile'];
$email=$row_customer['email'];
$pin_code=$row_customer['pin_code'];
$state=$row_customer['state'];
if($pin_code!=''){
  $Pin_code=" - ".$pin_code;
}
if($state=='Tamil Nadu'){
  $GST_Type="SGST";
}else{
  $GST_Type="IGST";
}
if($gst !=''){
$GST = '<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;GST : '.$gst;
}

require_once('tcpdf/tcpdf.php'); 

class MYPDF extends TCPDF { 
public function Header() {
}

public function Footer() {
// Position at 25 mm from bottom
$this->SetY(-15);
// Set font
$this->SetFont('helvetica', 'I', 8);

$this->Cell(0, 0, '9/11,Kovai Thirunagar, Civil Aerodrome Post, Coimbatore, Tamil Nadu - 641014.', 0, 0, 'C');


$this->Ln();
$this->Cell(0,0,'Phone:+91 9965633799, +91 8220999739  Email: sibscbe@gmail.com, smartmindcbe@gmail.com', 0, false, 'C', 0, '', 0, false, 'T', 'M');

// Page number
$this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
}


}
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);

$pdf->SetTitle('Smartmind Industrial Products');

$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

$pdf->SetMargins(PDF_MARGIN_LEFT-9, PDF_MARGIN_TOP-23, PDF_MARGIN_RIGHT-9);

$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

$pdf->SetFont('helvetica', '', 15); 

$pdf->AddPage();


$htmlData   .=  '<style>
.fw-500{
  font-weight: bold;
}
.tr-head {
background-color:#fff;
color:#000;

}
.head{
background-color:#066f37;
color:#fff;
}
.tb-row{
padding:30px;
margin-bottom:20px;
}
.adds-titl{
line-height: 10px !important;
font-size: 12px;
color:#000;

}
th, td {
  padding: 15px;
  border: 0.5px solid #000;
  font-size:8px;
}
.no-bdr td, .no-bdr tr .no-bdr th{
  border: none;
  padding: 0px;
}
.li-line li{
  line-height:1.3;
}
</style>';

if($OrderDate >= $Dates){
$product_amount = $product_amount + $discount_amount;
}
else{
$product_amount = $product_amount;
}

 $htmlData   .=  '<table style="padding:5px 5px;"><tr style="vertical-align: middle;"><td style="width:30%;text-align:center;" ><br><br><br><br><img src="assets/images/Our/logo.png" class="logo-icon width-100 pad-10" alt="logo icon" width="180px"></td><td width="70%" style="border:1px solid #000;"><p class="adds-titl" style="text-align:left;font-size:11px;line-height:15px;font-weight:normal;">&nbsp;&nbsp;<b>Smartmind Industrial Products, </b><br>&nbsp;&nbsp;9/11,Kovai Thirunagar, Civil Aerodrome Post,
 <br>&nbsp;&nbsp;Coimbatore, Tamil Nadu - 641014.<br>&nbsp;&nbsp;Phone: +91 9965633799, +91 8220999739<br>&nbsp;&nbsp;E-mail: sibscbe@gmail.com, smartmindcbe@gmail.com<br>&nbsp;&nbsp;GSTIN/UIN: 33ALGPP3463M1ZS </p></td></tr></table>';


 $htmlData   .=  '<table style="padding:5px 5px;"><tr style="background-color:#066f37;color:#fff"><td style="width:100%;" ><h1 style="text-align:center;font-size:14px;color:#fff;">QUOTATION DETAILS</h1></td></tr><tr><td style="width:50%;" ><p class="adds-titl" style="line-height:1.3;font-size:11px;" ><b>SQ No: SQ'.$ID.'</b><br><b>No of Items: '.$products_count.'</b><br><b>Reference Number: '.$ref_num.'</b></p></td><td style="width:50%;" ><p style="font-size:11px;line-height:1.4;" ><b>SQ Date: '.date('d-m-Y', strtotime($created_datetime)).' </b><br><b>Total Amount: Rs. '.$total_order_amount.' </b></p></td></tr>
                <tr><td style="width:100%;" ><p class="adds-titl" style="line-height:1.3;font-size:11px;" ><b>To,</b><br> <span>&nbsp;&nbsp;&nbsp;&nbsp;'.$customer_name.',<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.wordwrap($address, 50, "<br />&nbsp;&nbsp;&nbsp;&nbsp;\n").',<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$state.$Pin_code.'.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Phone: '.$mobile.'<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Email: '.$email.$GST.'</span></p></td></tr></table>';


$htmlData   .=  '<table style="padding:4px;"><tr class="tr-head" class="head"> 

</tr></table><br><table cellpadding="3px" style="border-collapse: collapse;
width: 100%;border: 0px solid #ddd;padding:10px 7px;text-align:center;">

<tr class="tr-head" style="background-color:#066f37;color:#fff">
<th style="width:4.5%; font-weight: 600;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;">#</th>  

<th style="width:20%; font-weight: 600;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;">Product Name </th> 
<th style="width:8.4%; font-weight: 600;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;">HSN/SAC</th>   
<th style="width:7.9%; font-weight: 600;text-align:center;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;">Qty</th> 

<th style="width:10%; font-weight: 600;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;">Rate</th>
<th style="width:10%; font-weight: 600;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;">Discount</th>
<th style="width:10%;text-align:center; font-weight: 600;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;">Taxable </th>   
<th style="width:7%; font-weight: 600;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">GST%</th>  
<th style="width:9.5%;text-align:center; font-weight: 600;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;">GST </th> 
<th style="width:12.7%;text-align:center; font-weight: 600;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;">Total </th> 

</tr>'; 
$SNo=0;
$sel_product=mysqli_query($conn,"select * from quotation_product where quotation_id='$ID' ");
while($row_product=mysqli_fetch_array($sel_product))
{
  $SNo=$SNo+1;
  $product_name = $row_product['product_name'];
  $brand_name = $row_product['brand'];
  $rate = $row_product['rate'];
$discount = $row_product['discount'];
$discount_amount = $row_product['discount_amount'];
    
  $variant=$row_product['variant'];
  $quantity = $row_product['quantity'];
  $product_amount = $row_product['product_amount'];
  $sel_hsn=mysqli_query($conn,"select * from product where product_name='$product_name' ");
$row_hsn=mysqli_fetch_array($sel_hsn);
if($brand_name ==''){
$brand_name = $row_hsn['brand'];
}
if($row_hsn['hsn_code']!=""){
  $hsn_code=$row_hsn['hsn_code'];
}else{
  $hsn_code="-";
}
  $gst = $row_product['gst'];
  $gst_amount = $row_product['gst_amount'];
  $total_amount = $row_product['total_amount'];
if($row_product['remarks']){
  $remarks = "<br>Remarks:   ".$row_product['remarks'];
}else{
  $remarks = "";
}
  if($estimated_delivery!=""){
    $estimated_delivery_date='<tr nobr="true"><hr><td style="width:100%;"><b style="line-height:1.5;text-align:left;font-size:10px;">Estimated Delivery: </b><span style="font-size:10px;margin:0;">&nbsp;&nbsp;&nbsp;'.date('d-m-Y', strtotime($estimated_delivery)).'</span></td></tr>';
  }else{
$estimated_delivery_date=" ";
  }

  if($gst=="0"){$Gst="--";} else{$Gst=$gst."%";}
  if($gst=="0"){$Gst_amount="--";} else{$Gst_amount="Rs.".round($gst_amount,1);}

if($discount >> 0){
$Discount = $discount.'%';
}else{
$Discount='-';
}


$htmlData .= '<tr class="tr-head" style="color:#000">
<td style="text-align:center;width:4.5%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$SNo.'</td> 
<td style="text-align:left;width:20%; padding: 0px;font-size:10px;border: 1px solid #000;line-height:2;"><b>'.$product_name.'</b><br><b>Brand : </b> '.$brand_name.'<span style="line-height:1.5;">'.$remarks.'</span></td>
<td style="text-align:center;width:8.4%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$hsn_code.'</td>    
<td style="text-align:center;width:7.9%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$quantity.'  '.$variant.'</td> 

<td style="text-align:center;width:10%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">Rs.'.$rate.'</td> 
<td style="text-align:center;width:10%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$Discount.'</td> 
<td style="text-align:center;width:10%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">Rs.'.round($product_amount,1).'</td> 
<td style="text-align:center;width:7%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$Gst.'</td> 
<td style="text-align:center;width:9.5%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$Gst_amount.'</td>
<td style="text-align:center;width:12.7%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">Rs.'.round($total_amount,1).'</td></tr>';
}

 
if($state=='Tamil Nadu'){
$htmlData .= '</table><table cellpadding="6px" style="padding:10px;"><tr><td class="tb-row" style="width:61%; font-weight: normal;font-size:12px;border: 1px solid #000;border-bottom: 1px solid #000;font-size:12px;text-align:center;"><table style="padding:7px;"><tr class="tr-head" style="background-color:#ffff92;color:#000"><th style="text-align:center; font-weight: 600;font-size:12px;border: 1px solid #000;border-bottom: 1px solid #000;"><b>GST Details</b></th></tr><tr class="tr-head" style="background-color:#fff;color:#000">
<th style="text-align:center;width:16%; font-weight: 600;font-size:9px;border: 1px solid #000;border-bottom: 1px solid #000;"><b>CGST %</b></th> 
<th style="text-align:center;width:17%; font-weight: 600;font-size:9px;border: 1px solid #000;border-bottom: 1px solid #000;"><b>CGST</b></th>
<th style="text-align:center;width:12.5%; font-weight: 600;font-size:9px;border: 1px solid #000;border-bottom: 1px solid #000;"><b>SGST %</b></th>
<th style="text-align:center;width:17%; font-weight: 600;font-size:9px;border: 1px solid #000;border-bottom: 1px solid #000;"><b>SGST</b></th>
<th style="text-align:center;width:21%; font-weight: 600;font-size:9px;border: 1px solid #000;border-bottom: 1px solid #000;"><b>Gross<br>Bill Value</b></th>
<th style="text-align:center;width:16.5%; font-weight: 600;font-size:9px;border: 1px solid #000;border-bottom: 1px solid #000;"><b>Total <br>GST</b></th>

</tr>';
}else{
  $htmlData .= '</table><table cellpadding="6px" style="padding:10px;"><tr><td class="tb-row" style="width:61%; font-weight: normal;font-size:12px;border: 1px solid #000;border-bottom: 1px solid #000;font-size:12px;text-align:center;"><table style="padding:7px;"><tr class="tr-head" style="background-color:#ffff92;color:#000"><th style="text-align:center; font-weight: 600;font-size:12px;border: 1px solid #000;border-bottom: 1px solid #000;"><b>GST Details</b></th></tr><tr class="tr-head" style="background-color:#fff;color:#000">
<th style="text-align:center;width:25%; font-weight: 600;font-size:9px;border: 1px solid #000;border-bottom: 1px solid #000;"><b>IGST %</b></th>
<th style="text-align:center;width:25%; font-weight: 600;font-size:9px;border: 1px solid #000;border-bottom: 1px solid #000;"><b>IGST</b></th>

<th style="text-align:center;width:25%; font-weight: 600;font-size:9px;border: 1px solid #000;border-bottom: 1px solid #000;"><b>Gross<br>Bill Value</b></th>
<th style="text-align:center;width:25%; font-weight: 600;font-size:9px;border: 1px solid #000;border-bottom: 1px solid #000;"><b>Total <br>GST</b></th>

</tr>';
}

$sel_gstTax=mysqli_query($conn,"SELECT *,COALESCE(SUM(gst_amount),0) as totalgst, COALESCE(SUM(product_amount),0) as tproductamt FROM quotation_product where quotation_id='$ID' GROUP BY gst ");


while($rows_tax=mysqli_fetch_array($sel_gstTax))
{
$cgst = round($rows_tax['totalgst']/2,2);
$cross_amt = $product_amount - $gst_amount;
$TGT = round($rows_tax['totalgst'],2);
if($gst_type == 0){
  $withouGstAmount = $rows_tax['tproductamt']; 
}else{
  $withouGstAmount = $rows_tax['tproductamt'] - $TGT; 
}

if($state=='Tamil Nadu'){
  $gstPercnt=$rows_tax['gst']/2;

$htmlData .= '<tr class="tr-head" style="color:#000">
<td style="text-align:center;width:16%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$gstPercnt.'%</td> 
<td style="text-align:center;width:17%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$cgst.'</td> 
<td style="text-align:center;width:12.5%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$gstPercnt.'%</td> 
<td style="text-align:center;width:17%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$cgst.'</td> 
<td style="text-align:center;width:21%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$withouGstAmount.'</td> 
<td style="text-align:center;width:16.5%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$TGT.'</td></tr>';
}else{
  $gstPercnt=$rows_tax['gst'];
$igst = round($rows_tax['totalgst'],2);
  $htmlData .= '<tr class="tr-head" style="color:#000">
<td style="text-align:center;width:25%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$gstPercnt.'%</td> 
<td style="text-align:center;width:25%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$igst.'</td> 
<td style="text-align:center;width:25%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$withouGstAmount.'</td> 
<td style="text-align:center;width:25%;font-size:10px;border: 1px solid #000;border-bottom: 1px solid #000;">'.$TGT.'</td></tr>';
}


}


$htmlData .= '</table></td><td class="tb-row" style="width:39%; font-weight: normal;background-color:#fff;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;font-size:11px;text-align:right;"><table cellpadding="7px" style="padding:8px;"><tr><td class="tb-row" style="width:60%; font-weight: normal;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;padding:15px;background-color:#ffff92;"><b>Taxable Amount</b></td>  

<td class="tb-row" style="width:40%; font-weight: normal;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;padding:15px;background-color:#ffff92;">Rs. '.$PRODUCT_amount.'</td></tr>';


if($state=='Tamil Nadu'){
$htmlData .= '<tr ><td class="tb-row" style="width:60%; font-weight: normal;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;font-size:11px;text-align:right;"><b>CGST</b></td>  

<td class="tb-row" style="width:40%; font-weight: normal;font-size:11px ;border: 1px solid #000;border-bottom: 1px solid #000;padding:15px;">'.$GST_amount.'</td></tr>';

$htmlData .= '<tr ><td class="tb-row" style="width:60%; font-weight: normal;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;font-size:11px;text-align:right;"><b>SGST</b></td>  

<td class="tb-row" style="width:40%; font-weight: normal;font-size:11px ;border: 1px solid #000;border-bottom: 1px solid #000;padding:15px;">'.$GST_amount.'</td></tr>';
}else{
  $htmlData .= '<tr ><td class="tb-row" style="width:60%; font-weight: normal;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;font-size:11px;text-align:right;"><b>IGST</b></td>  

<td class="tb-row" style="width:40%; font-weight: normal;font-size:11px ;border: 1px solid #000;border-bottom: 1px solid #000;padding:15px;">'.$Tot_GST_amount.'</td></tr>';
}
$htmlData .= '<tr ><td class="tb-row" style="width:60%; font-weight: normal;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;font-size:11px;text-align:right;"><b>Total GST</b></td>  

<td class="tb-row" style="width:40%; font-weight: normal;font-size:11px ;border: 1px solid #000;border-bottom: 1px solid #000;padding:15px;">'.$Tot_GST_amount.'</td></tr>';


$htmlData .= '<tr ><td class="tb-row" style="width:60%; font-weight: normal;font-size:11px;border: 1px solid #000;border-bottom: 1px solid #000;font-size:11px;background-color:#ffff92;text-align:right;"><b>Grand Total</b></td>  

<td class="tb-row" style="width:40%; font-weight: normal;font-size:11px ;border: 1px solid #000;border-bottom: 1px solid #000;background-color:#ffff92;padding:15px;">Rs. '.$Total_order_amount.'</td></tr></table>';

$htmlData .= '</td></tr></table>';

if($terms_condition!=''){
$htmlData   .=  '<table cellpadding="0px" style="border-spacing: 6px 5px;padding:5px 5px;border: 1px solid #000;border-bottom: 0px solid #000;">
<tr class="no-bdr" nobr="true"><td style="width:100%;font-size:12px;font" ><b>Terms & Conditions:</b></td></tr>
                 <tr class="no-bdr" nobr="true" style="padding:0px 5px;"><td style="width:100%;font-size:11px;" >'.$terms_condition.'
                </td></tr></table>';
}

$htmlData   .=  '<table class="no-bdr" cellpadding="5px" style="padding:15px;line-height:0;background-color:#e8e8e8;border: 2px solid #000;">
                 <tr nobr="true"><td style="width:73%;line-height:0; border-width:0px; margin:0px;"><b class="adds-titl" style="line-height:0.5;"><br>Bank Details:</b></td>
                 <td style="width:27%;line-height:0; border-width:0px;text-align:center;margin:0px;"><p class="adds-titl" style="line-height:0.5;font-size:9px;"><br>For Smart Minds</p></td></tr>
<tr nobr="true">
<td class="adds-titl" style="width:12%;line-height:1.3;font-size:11px;" >
Bank Name:<br>ACC Name:<br>ACC Number:<br>Branch:<br>IFSC:
</td>
<td class="adds-titl" style="width:61%;line-height:1.3;font-size:11px;" >
<b>HDFC Bank Ltd<br>Smartmind Industrial Products<br>50200018791438<br>Kalapatti <br>HDFC0001068 </b>
</td>

<td class="adds-titl" style="width:27%;line-height:1.3;font-size:10px;text-align:center;" >
<p style="font-size:11px"><br><br></p><br>
Authorised Signatory
</td>
</tr>
</table>';

$htmlData   .=  '</body></html>';

$pdf->writeHTML($htmlData, true, false, true, false, '');

$pdf->lastPage();
if ($pdf->GetY() < PDF_MARGIN_BOTTOM) {
    $pdf->deletePage($pdf->getPage());
}
$pdf_file_name = "<?=$customer_name;?><?=$ID;?>.pdf";


$pdf->Output($pdf_file_name, 'I');