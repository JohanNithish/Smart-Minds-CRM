<?
$Pagename=basename($_SERVER['PHP_SELF']); 
?>
<div class="sidebar-wrapper" data-simplebar="true">
<div class="sidebar-header">
<div style="width: 100%;text-align: center;">
<a href="home.php" class="logo-title text-dark fs-3"><img src="assets/images/Our/logo.png" class="logo-icon width-100 pad-10" alt="logo icon" width="180px"></a>
</div>

<div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
</div>
</div>

<ul class="metismenu" id="menu">
<li class="<? if($Pagename=='home.php') { ?>mm-active<? } ?>">
<a href="home.php">
<div class="parent-icon"><i class='bx bx-home-circle'></i>
</div>
<div class="menu-title">Dashboard</div>
</a>
</li>

<?if($_SESSION['USERTYPE']==0){?>
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="bx bx-repeat"></i>
</div>
<div class="menu-title">Manage Master</div>
</a>
<ul>

<li class="<? if($Pagename=='manage-vendor.php') { ?>mm-active<? } ?>"> <a href="manage-vendor.php"><i class="bx bx-right-arrow-alt"></i>Manage Vendor</a>
</li>
<li class="<? if($Pagename=='manage-category.php') { ?>mm-active<? } ?>"> <a href="manage-category.php"><i class="bx bx-right-arrow-alt"></i>Manage Category</a>
</li>
<li class="<? if($Pagename=='manage-brand.php') { ?>mm-active<? } ?>"> <a href="manage-brand.php"><i class="bx bx-right-arrow-alt"></i>Manage Brand</a>
</li>
<li class="<? if($Pagename=='manage-product.php') { ?>mm-active<? } ?>"> <a href="manage-product.php"><i class="bx bx-right-arrow-alt"></i>Manage Product</a>
</li>
<li class="<? if($Pagename=='manage-warehouse.php') { ?>mm-active<? } ?>"> <a href="manage-warehouse.php"><i class="bx bx-right-arrow-alt"></i>Manage Warehouse</a></li>
<li class="<? if($Pagename=='manage-customer.php') { ?>mm-active<? } ?>"> <a href="manage-customer.php"><i class="bx bx-right-arrow-alt"></i>Manage Customer</a></li>

</ul>
</li>
<?}?>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-revenue"></i>
</div>
<div class="menu-title">Manage Purchase</div>
</a>
<ul>
<li class="<? if($Pagename=='add-purchase.php') { ?>mm-active<? } ?>"> <a href="add-purchase.php"><i class="bx bx-right-arrow-alt"></i>Add Purchase</a>
</li>
<li class="<? if($Pagename=='list-purchase.php' || $Pagename=='view-purchase.php') { ?>mm-active<? } ?>"> <a href="list-purchase.php"><i class="bx bx-right-arrow-alt"></i>List Purchase</a>
</li>
<li class="<? if($Pagename=='pending-purchase.php') { ?>mm-active<? } ?>"> <a href="pending-purchase.php"><i class="bx bx-right-arrow-alt"></i>Pending Bills</a>
</li>
<li class="<? if($Pagename=='pay-purchase.php') { ?>mm-active<? } ?>"> <a href="pay-purchase.php"><i class="bx bx-right-arrow-alt"></i>Pay Now</a>
</li>
</ul>
</li>
<li class="<? if($Pagename=='vendor-ledger.php') { ?>mm-active<? } ?>">
<a href="vendor-ledger.php">
<div class="parent-icon"><i class="lni lni-user"></i>
</div>
<div class="menu-title">Vendor Ledger</div>
</a>
</li>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="bx bx-coin-stack"></i>
</div>
<div class="menu-title">Manage Stock</div>
</a>
<ul>
<!-- <li class="<? if($Pagename=='stock-in.php' || $Pagename=='add-stock-in.php') { ?>mm-active<? } ?>"> <a href="stock-in.php"><i class="bx bx-right-arrow-alt"></i>Stock-In</a>
</li> -->
<?if($_SESSION['USERTYPE']==0){?>
<li class="<? if($Pagename=='transfer-stock.php' || $Pagename=='list-transfer-stock.php') { ?>mm-active<? } ?>"> <a href="list-transfer-stock.php"><i class="bx bx-right-arrow-alt"></i>Stock Transfer</a>
</li>
<?}?>
<!-- <li class="<? if($Pagename=='stock-ledger.php') { ?>mm-active<? } ?>"> <a href="stock-ledger.php"><i class="bx bx-right-arrow-alt"></i>Stock Ledger</a>
</li> -->
<li class="<? if($Pagename=='product-stock-ledger.php') { ?>mm-active<? } ?>"> <a href="product-stock-ledger.php"><i class="bx bx-right-arrow-alt"></i>Product-wise Stock Ledger</a>
</li>
<li class="<? if($Pagename=='stock-report.php') { ?>mm-active<? } ?>"> <a href="stock-report.php"><i class="bx bx-right-arrow-alt"></i>On-Stock Report</a>
</li>
</ul>
</li>
<?if($_SESSION['USERTYPE']==0){?>
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="bx bx-customize"></i>
</div>
<div class="menu-title">Manage Quotation</div>
</a>
<ul>
<li class="<? if($Pagename=='add-quotation.php' ) { ?>mm-active<? } ?>"> <a href="add-quotation.php"><i class="bx bx-right-arrow-alt"></i>Add Quotation</a>
</li>
<li class="<? if($Pagename=='list-quotation.php' || $Pagename=='view-quotation.php') { ?>mm-active<? } ?>"> <a href="list-quotation.php"><i class="bx bx-right-arrow-alt"></i>List Quotation</a>
</li>

</ul>
</li>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-revenue"></i>
</div>
<div class="menu-title">Manage Invoice</div>
</a>
<ul>
<li class="<? if($Pagename=='add-invoice.php' || $Pagename=='return-invoice.php') { ?>mm-active<? } ?>"> <a href="add-invoice.php"><i class="bx bx-right-arrow-alt"></i>Add Invoice</a>
</li>
<li class="<? if($Pagename=='list-invoice.php' || $Pagename=='view-invoice.php') { ?>mm-active<? } ?>"> <a href="list-invoice.php"><i class="bx bx-right-arrow-alt"></i>List Invoice</a>
</li>
<li class="<? if($Pagename=='pending-bill.php') { ?>mm-active<? } ?>"> <a href="pending-bill.php"><i class="bx bx-right-arrow-alt"></i>Pending Bills</a>
</li>
<li class="<? if($Pagename=='add-amount.php') { ?>mm-active<? } ?>"> <a href="add-amount.php"><i class="bx bx-right-arrow-alt"></i>Pay Now</a>
</li>
<li class="<? if($Pagename=='pending-invoice.php') { ?>mm-active<? } ?>"> <a href="pending-invoice.php"><i class="bx bx-right-arrow-alt"></i>Pending Invoices</a>
</li>
</ul>
</li>

<li class="<? if($Pagename=='customer-ledger.php') { ?>mm-active<? } ?>">
<a href="customer-ledger.php">
<div class="parent-icon"><i class="lni lni-user"></i>
</div>
<div class="menu-title">Customer Ledger</div>
</a>
</li>


<?}?>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="bx bx-bar-chart"></i>
</div>
<div class="menu-title"> Data Analytics</div>
</a>
<ul>
<li class="<? if($Pagename=='sale-product-chart.php' ) { ?>mm-active<? } ?>"> <a href="sale-product-chart.php"><i class="bx bx-right-arrow-alt"></i>Top Sale Products</a>
</li>

<li class="<? if($Pagename=='top-sale-customer.php' ) { ?>mm-active<? } ?>"> <a href="top-sale-customer.php"><i class="bx bx-right-arrow-alt"></i>Top Sale Customers</a>
</li>
<li class="<? if($Pagename=='top-sold-product.php' ) { ?>mm-active<? } ?>"> <a href="top-sold-product.php"><i class="bx bx-right-arrow-alt"></i>Top Quantity Sold Products</a>
</li>
<li class="<? if($Pagename=='top-sold-customer.php' ) { ?>mm-active<? } ?>"> <a href="top-sold-customer.php"><i class="bx bx-right-arrow-alt"></i>Top Quantity Sold Customers</a>
</li>
<li class="<? if($Pagename=='customer-credit.php' ) { ?>mm-active<? } ?>"> <a href="customer-credit.php"><i class="bx bx-right-arrow-alt"></i>Customer Credit Period</a>
</li>
</ul>
</li>


<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-graph"></i>
</div>
<div class="menu-title">Reports</div>
</a>
<ul>
	
<li class="<? if($Pagename=='stock-warning-report.php') { ?>mm-active<? } ?>"> <a href="stock-warning-report.php"><i class="bx bx-right-arrow-alt"></i>Stock Warning Report</a>
</li>
<?if($_SESSION['USERTYPE']==0){?>
<li class="<? if($Pagename=='warehouse-stock-warning-report.php') { ?>mm-active<? } ?>"> <a href="warehouse-stock-warning-report.php"><i class="bx bx-right-arrow-alt"></i>Warehouse Stock Warning Report</a>
</li>
<li class="<? if($Pagename=='warehouse-report.php') { ?>mm-active<? } ?>"> <a href="warehouse-report.php"><i class="bx bx-right-arrow-alt"></i>Warehouse Stock Report</a>
</li>

<li class="<? if($Pagename=='quotation-report.php') { ?>mm-active<? } ?>"> <a href="quotation-report.php"><i class="bx bx-right-arrow-alt"></i>Quotation Report</a>
</li>
<li class="<? if($Pagename=='invoice-report.php') { ?>mm-active<? } ?>"> <a href="invoice-report.php"><i class="bx bx-right-arrow-alt"></i>Invoice Report</a>
</li>

<li class="<? if($Pagename=='shortage-report.php') { ?>mm-active<? } ?>"> <a href="shortage-report.php"><i class="bx bx-right-arrow-alt"></i>Shortage Report</a>
</li>


<?}?>
</ul>
</li>

<li class="<? if($Pagename=='tally-report.php') { ?>mm-active<? } ?>">
<a href="tally-report.php">
<div class="parent-icon"><i class="lni lni-download"></i>
</div>
<div class="menu-title">Export Tally Report</div>
</a>
</li>

<li>
<a href="change-password.php">
<div class="parent-icon"><i class="lni lni-keyword-research"></i>
</div>
<div class="menu-title">Change Password</div>
</a>
</li>


<li>
<a href="logout.php">
<div class="parent-icon"><i class="fadeIn animated bx bx-log-out"></i>
</div>
<div class="menu-title">Logout</div>
</a>
</li>
</ul>
</div>