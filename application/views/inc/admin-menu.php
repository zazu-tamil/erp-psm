<?php
// Define master menu pages
$g_master = ['company-list', 'vendor-opening-balance-list', 'customer-opening-balance-list', 'category-list', 'brand-list', 'items-list', 'uom-list', 'gst-list', 'user-list', 'vendor-list', 'customer-list', 'customer-contact-list', 'vendor-contact-list', 'currency-list', 'account-head-list', 'country-list', 'addt-charges-type-list', 'sub-account-head-list', 'voucher-type-list', 'opening-balance-list', 'settings', 'company-bank-list', 'cash-category-list'];

// Get current page
$current_page = $this->uri->segment(1, 0);

// echo "<br> dsfsdfsdf" . $current_page; // removed debug output
?>

<!-- Dashboard -->
<li class="header">Dashboard & Help</li>
<li class="<?= ($current_page === 'dash') ? 'active' : '' ?>">
    <a href="<?= site_url('dash') ?>">
        <i class="fa fa-dashboard"></i>
        <span>Dashboard</span>
    </a>
</li>
<!-- <li class="<?= ($current_page === 'user-guide') ? 'active' : '' ?>">
    <a href="<?= site_url('user-guide') ?>" target="_blank">
        <i class="fa fa-book text-aqua"></i>
        <span>User Guide (PDF)</span>
    </a>
</li> -->
<!-- Tender Main Menu -->
<li class="header">TENDER</li>
<!-- Tender Enquiry -->
<li
    class="treeview <?= in_array($current_page, ['add-tender-enquiry', 'tender-enquiry-list', 'tender-enquiry-edit']) ? 'active' : '' ?>">
    <a href="#">
        <i class="fa fa-file-text-o"></i> Tender Enquiry
        <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
    </a>

    <ul class="treeview-menu">
        <li class="<?= ($current_page === 'add-tender-enquiry') ? 'active' : '' ?>">
            <a href="<?= site_url('add-tender-enquiry') ?>">
                <i class="fa fa-plus-circle"></i> Add Tender Enquiry
            </a>
        </li>

        <li class="<?= ($current_page === 'tender-enquiry-list') ? 'active' : '' ?>">
            <a href="<?= site_url('tender-enquiry-list') ?>">
                <i class="fa fa-list"></i> Tender Enquiry List
            </a>
        </li>
    </ul>
</li>

<li class="treeview 
    <?= in_array($current_page, [
        'tender-quotation-add',
        'tender-quotation-list',
        'tender-quotation-edit',
        'customer-tender-po-add',
        'customer-tender-po-list',
        'customer-tender-po-edit',
        'tender-invoice-add',
        'tender-invoice-list',
        'tender-po-invoice-edit',
        'tender-dc-add',
        'tender-dc-list',
        'tender-dc-edit',
        'customer-adv-payment',
        'customer-adv-receipt',
        'customer-invoice-receipt'
    ]) ? 'active' : '' ?>">

    <a href="#">
        <i class="fa fa-folder-open"></i>
        <span>Tender</span>
        <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
    </a>

    <ul class="treeview-menu">

        <!-- Tender Quotation -->
        <li
            class="treeview <?= in_array($current_page, ['tender-quotation-add', 'tender-quotation-list', 'tender-quotation-edit']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-file-text"></i> Tender Quotation
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>

            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'tender-quotation-add') ? 'active' : '' ?>">
                    <a href="<?= site_url('tender-quotation-add') ?>">
                        <i class="fa fa-plus-circle"></i> Add Tender Quotation
                    </a>
                </li>

                <li class="<?= ($current_page === 'tender-quotation-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('tender-quotation-list') ?>">
                        <i class="fa fa-list-ul"></i> Tender Quotation List
                    </a>
                </li>
            </ul>
        </li>

        <!-- Customer Tender PO -->
        <li
            class="treeview <?= in_array($current_page, ['customer-tender-po-add', 'customer-tender-po-list', 'customer-tender-po-edit']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-briefcase"></i> Tender PO
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>

            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'customer-tender-po-add') ? 'active' : '' ?>">
                    <a href="<?= site_url('customer-tender-po-add') ?>">
                        <i class="fa fa-plus-square"></i> Tender PO
                    </a>
                </li>

                <li class="<?= ($current_page === 'customer-tender-po-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('customer-tender-po-list') ?>">
                        <i class="fa fa-list"></i> Tender PO List
                    </a>
                </li>
            </ul>
        </li>
        <li
            class="treeview <?= in_array($current_page, ['tender-dc-add', 'tender-dc-list', 'tender-dc-edit']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-briefcase"></i> Tender DN
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>

            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'tender-dc-add') ? 'active' : '' ?>">
                    <a href="<?= site_url('tender-dc-add') ?>">
                        <i class="fa fa-plus-square"></i> Add Tender DN
                    </a>
                </li>

                <li class="<?= ($current_page === 'tender-dc-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('tender-dc-list') ?>">
                        <i class="fa fa-list"></i> Tender DN List
                    </a>
                </li>
            </ul>
        </li>
        <li
            class="treeview <?= in_array($current_page, ['tender-invoice-add', 'tender-invoice-list', 'tender-po-invoice-edit']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-briefcase"></i> Tender Invoice
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>

            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'tender-invoice-add') ? 'active' : '' ?>">
                    <a href="<?= site_url('tender-invoice-add') ?>">
                        <i class="fa fa-plus-square"></i> Tender Invoice
                    </a>
                </li>

                <li class="<?= ($current_page === 'tender-invoice-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('tender-invoice-list') ?>">
                        <i class="fa fa-list"></i> Tender Invoice List
                    </a>
                </li>
            </ul>
        </li>
        <li class="<?= ($current_page === 'customer-invoice-receipt') ? 'active' : '' ?>">
            <a href="<?= site_url('customer-invoice-receipt') ?>">
                <i class="fa fa-list"></i> Tender Receipt List
            </a>
        </li>
        <li class="<?= in_array($current_page, ['customer-adv-payment', 'customer-adv-receipt']) ? 'active' : '' ?>">
            <a href="<?= site_url('customer-adv-payment') ?>">
                <i class="fa fa-list"></i> Customer Advance Payment
            </a>
        </li>


    </ul>
</li>
<!-- <li class="<?= ($current_page === 'tender-enquiry-timeline') ? 'active' : '' ?>">
    <a href="<?= site_url('tender-enquiry-timeline') ?>">
        <i class="fa fa-clock-o"></i>
        <span>Tender Timeline</span>
    </a> 
</li>
  -->

<li class="header">In Stock Items</li>

<li class="treeview <?= in_array($current_page, ['in-stock-item-list', 'in-stock-item-report', 'item-inward-outward-report']) ? 'active' : '' ?>">
    <a href="#">
        <i class="fa fa-file-text"></i>
        <span>In Stock Items</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>

    <ul class="treeview-menu">

        <li class="<?= ($current_page === 'in-stock-item-list') ? 'active' : '' ?>">
            <a href="<?= site_url('in-stock-item-list') ?>">
                <i class="fa fa-plus-circle"></i> In Stock Item List
            </a>
        </li>

        <li class="<?= ($current_page === 'in-stock-item-report') ? 'active' : '' ?>">
            <a href="<?= site_url('in-stock-item-report') ?>">
                <i class="fa fa-list"></i> In Stock Item Report
            </a>
        </li>

        <li class="<?= ($current_page === 'item-inward-outward-report') ? 'active' : '' ?>">
            <a href="<?= site_url('item-inward-outward-report') ?>">
                <i class="fa fa-exchange"></i> Item Inward &amp; Outward Report
            </a>
        </li>

    </ul>
</li>


<?php
$vendor_m_grp = [
    'vendor-rate-enquiry',
    'vendor-rate-enquiry-list',
    'vendor-rate-enquiry-edit',
    'vendor-quotation-add',
    'vendor-quotation-list',
    'vendor-quotation-edit',
    'vendor-po-add',
    'vendor-po-list',
    'vendor-po-view',
    'vendor-po-edit',
    'vendor-pur-inward-add',
    'vendor-pur-inward-list',
    'vendor-pur-inward-edit',
    'vendor-purchase-bill-add',
    'vendor-purchase-bill-list',
    'vendor-purchase-bill-edit',
    'vendor-purchase-bill-multiple-customer-add',
    'vendor-purchase-bill-multiple-customer-list',
    'vendor-purchase-bill-multiple-customer-edit',
    'local-purchase-bill-list',
    'delivery-partner-bill-list',
    'customs-bill-list',
    'vendor-payment-list',
    'vendor-adv-payment'
];
?>

<!-- Vendor -->
<li class="header">SUPPLIER</li>

<li class="treeview 
    <?= in_array($current_page, $vendor_m_grp) ? 'active' : '' ?>">

    <a href="#">
        <i class="fa fa-industry"></i>
        <span>Supplier</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>

    <ul class="treeview-menu">

        <!-- Vendor Enquiry -->
        <li
            class="treeview <?= in_array($current_page, ['vendor-rate-enquiry', 'vendor-rate-enquiry-list', 'vendor-rate-enquiry-edit']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-envelope"></i> Supplier Enquiry
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>
            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'vendor-rate-enquiry') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-rate-enquiry') ?>"><i class="fa fa-plus-square"></i> Add Supplier
                        Enquiry
                        Enquiry</a>
                </li>
                <li class="<?= ($current_page === 'vendor-rate-enquiry-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-rate-enquiry-list') ?>"><i class="fa fa-list"></i> Supplier Enquiry
                        List</a>
                </li>
            </ul>
        </li>

        <!-- Vendor Quotation -->
        <li
            class="treeview <?= in_array($current_page, ['vendor-quotation-add', 'vendor-quotation-list', 'vendor-quotation-edit']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-file-text-o"></i> Supplier Quotation
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>
            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'vendor-quotation-add') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-quotation-add') ?>"><i class="fa fa-plus-square"></i> Add Supplier
                        Quotation</a>
                </li>
                <li class="<?= ($current_page === 'vendor-quotation-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-quotation-list') ?>"><i class="fa fa-list"></i> Supplier Quotation
                        List</a>
                </li>
            </ul>
        </li>

        <!-- Vendor PO -->
        <li
            class="treeview <?= in_array($current_page, ['vendor-po-add', 'vendor-po-list', 'vendor-po-view', 'vendor-po-edit']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-files-o"></i> Supplier PO
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>
            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'vendor-po-add') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-po-add') ?>"><i class="fa fa-plus-square"></i> Add Supplier PO</a>
                </li>
                <li class="<?= ($current_page === 'vendor-po-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-po-list') ?>"><i class="fa fa-list"></i> Supplier PO List</a>
                </li>
            </ul>
        </li>
        <!-- Vendor PO -->
        <li
            class="treeview <?= in_array($current_page, ['vendor-pur-inward-add', 'vendor-pur-inward-list', 'vendor-pur-inward-edit']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-files-o"></i> Supplier Inward
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>
            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'vendor-pur-inward-add') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-pur-inward-add') ?>"><i class="fa fa-plus-square"></i> Add Supplier
                        Inward</a>
                </li>
                <li class="<?= ($current_page === 'vendor-pur-inward-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-pur-inward-list') ?>"><i class="fa fa-list"></i> Supplier Inward
                        List</a>
                </li>
            </ul>
        </li>

        <li
            class="treeview <?= in_array($current_page, ['vendor-purchase-bill-add', 'vendor-purchase-bill-list', 'vendor-purchase-bill-edit', 'vendor-purchase-bill-multiple-customer-add', 'vendor-purchase-bill-multiple-customer-list', 'vendor-purchase-bill-multiple-customer-edit', 'local-purchase-bill-list', 'delivery-partner-bill-list', 'customs-bill-list']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-files-o"></i> Supplier Invoice/Bill
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>
            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'vendor-purchase-bill-add') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-purchase-bill-add') ?>"><i class="fa fa-plus-square"></i> Add Supplier
                        Bill Entry</a>
                </li>
                <li class="<?= ($current_page === 'vendor-purchase-bill-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-purchase-bill-list') ?>"><i class="fa fa-list"></i> Supplier Bill
                        List</a>
                </li>
                <li class="<?= ($current_page === 'vendor-purchase-bill-multiple-customer-add') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-purchase-bill-multiple-customer-add') ?>"><i class="fa fa-plus-square"></i> Add Multi Customer Bill Entry</a>
                </li>
                <li class="<?= ($current_page === 'vendor-purchase-bill-multiple-customer-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-purchase-bill-multiple-customer-list') ?>"><i class="fa fa-list"></i> Multi Customer Bill List</a>
                </li>

                <li class="<?= ($current_page === 'local-purchase-bill-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('local-purchase-bill-list') ?>"><i class="fa fa-list"></i> Local Supplier Bill
                        List</a>
                </li>
                <li class="<?= ($current_page === 'delivery-partner-bill-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('delivery-partner-bill-list') ?>"><i class="fa fa-list"></i> Delivery Partner
                        Bill
                        List</a>
                </li>
                <li class="<?= ($current_page === 'customs-bill-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('customs-bill-list') ?>"><i class="fa fa-list"></i> Customs Bill List</a>
                </li>
            </ul>
        </li>
        <li class="<?= ($current_page === 'vendor-adv-payment') ? 'active' : '' ?>">
            <a href="<?= site_url('vendor-adv-payment') ?>">
                <i class="fa fa-list"></i> Supplier Advance Payment
            </a>
        </li>
        <li class="<?= ($current_page === 'vendor-payment-list') ? 'active' : '' ?>">
            <a href="<?= site_url('vendor-payment-list') ?>">
                <i class="fa fa-list"></i> Supplier Payment List
            </a>
        </li>

    </ul>
</li>

<!-- Report -->
<?php
$tender_report_grp = [
    'tender-enquiry-timeline',
    'tender-enquiry-summary-report',
    'item-rate-report',
    'item-inward-outward-report',
    'customer-invoice-report',
    'customer-invoice-pending-report',
    'customer-pending-invoice-report',
    'customer-statement-report',
    'customer-balance-report',
    'invoice-report',
    'tender-progress-report'
];

$supplier_report_grp = [
    'vendor-invoice-pending-report',
    'vendor-pending-invoice-report',
    'vendor-invoice-without-inward-report',
    'supplier-invoice-report',
    'dp-custom-invoice-report',
    'vendor-statement-report',
    'vendor-balance-report',
    'supplier-summary-report'
];

$report_m_grp = array_merge(
    $tender_report_grp,
    $supplier_report_grp,
    [
        'sales-purchase-report',
        'sales-nbr-report',
        'purchase-nbr-report',
        'pl-report',
        'account-trial-balance',
        'vat-statement-report'
    ]
);
?>
<li class="header">REPORTS</li>

<li class="treeview 
    <?= in_array($current_page, $report_m_grp) ? 'active' : '' ?>">

    <a href="#">
        <i class="fa fa-area-chart"></i>
        <span>Reports</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>

    <ul class="treeview-menu">
        <!-- Tender Report -->
        <li
            class="treeview <?= in_array($current_page, $tender_report_grp) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-file-text-o"></i> Tender Report
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>
            <ul class="treeview-menu">

                <li class="<?= ($current_page === 'tender-enquiry-timeline') ? 'active' : '' ?>">
                    <a href="<?= site_url('tender-enquiry-timeline') ?>">
                        <i class="fa fa-list"></i> Tender Timeline Report
                    </a>
                </li>

                <li class="<?= ($current_page === 'tender-enquiry-summary-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('tender-enquiry-summary-report') ?>">
                        <i class="fa fa-list"></i> Tender Info Report
                    </a>
                </li>

                <li class="<?= ($current_page === 'item-rate-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('item-rate-report') ?>">
                        <i class="fa fa-file-text-o"></i> Item Rate Report
                    </a>
                </li>

                <li class="<?= ($current_page === 'item-inward-outward-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('item-inward-outward-report') ?>">
                        <i class="fa fa-exchange"></i> Item Inward &amp; Outward Report
                    </a>
                </li>

                <li class="<?= ($current_page === 'customer-invoice-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('customer-invoice-report') ?>">
                        <i class="fa fa-file-text-o"></i> Customer Invoice Report
                    </a>
                </li>

                <li class="<?= in_array($current_page, ['customer-invoice-pending-report', 'customer-pending-invoice-report']) ? 'active' : '' ?>">
                    <a href="<?= site_url('customer-pending-invoice-report') ?>">
                        <i class="fa fa-file-text"></i> Customer Pending Report
                    </a>
                </li>

                <li class="<?= ($current_page === 'customer-statement-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('customer-statement-report') ?>">
                        <i class="fa fa-file-text"></i> Customer Statement Report
                    </a>
                </li>

                <li class="<?= ($current_page === 'customer-balance-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('customer-balance-report') ?>">
                        <i class="fa fa-balance-scale"></i> Customer Balance Report
                    </a>
                </li>

                <li class="<?= ($current_page === 'invoice-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('invoice-report') ?>">
                        <i class="fa fa-file-text"></i> Invoice Summary Report
                    </a>
                </li>

                <li class="<?= ($current_page === 'tender-progress-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('tender-progress-report') ?>">
                        <i class="fa fa-line-chart"></i> Tender Progress Report
                    </a>
                </li>

            </ul>
        </li>

        <!-- Supplier Report -->
        <li
            class="treeview <?= in_array($current_page, $supplier_report_grp) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-industry"></i> Supplier Report
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>
            <ul class="treeview-menu">

                <li class="<?= in_array($current_page, ['vendor-invoice-pending-report', 'vendor-pending-invoice-report']) ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-pending-invoice-report') ?>">
                        <i class="fa fa-file-text"></i> Vendor Pending Report
                    </a>
                </li>

                <li class="<?= ($current_page === 'vendor-invoice-without-inward-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-invoice-without-inward-report') ?>">
                        <i class="fa fa-file-text"></i> Invoice Without Inward
                    </a>
                </li>

                <li class="<?= ($current_page === 'supplier-invoice-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('supplier-invoice-report') ?>">
                        <i class="fa fa-files-o"></i> Supplier Invoice Report
                    </a>
                </li>

                <li class="<?= ($current_page === 'dp-custom-invoice-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('dp-custom-invoice-report') ?>">
                        <i class="fa fa-files-o"></i> DP & Custom Invoice Report
                    </a>
                </li>

                <li class="<?= ($current_page === 'vendor-statement-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-statement-report') ?>">
                        <i class="fa fa-file-text"></i> Vendor Statement Report
                    </a>
                </li>

                <li class="<?= ($current_page === 'vendor-balance-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-balance-report') ?>">
                        <i class="fa fa-balance-scale"></i> Vendor Balance Report
                    </a>
                </li>

                <li class="<?= ($current_page === 'supplier-summary-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('supplier-summary-report') ?>">
                        <i class="fa fa-file-text"></i> PO Summary Report
                    </a>
                </li>

            </ul>
        </li>
        <li
            class="treeview <?= in_array($current_page, ['sales-purchase-report', 'sales-nbr-report', 'purchase-nbr-report']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-envelope"></i> NBR Report
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>
            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'sales-purchase-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('sales-purchase-report') ?>"><i class="fa fa-list"></i> VAT Return Form
                        Summary</a>
                </li>
                <li class="<?= ($current_page === 'sales-nbr-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('sales-nbr-report') ?>"><i class="fa fa-list"></i> Sales NBR Report</a>
                </li>
                <li class="<?= ($current_page === 'purchase-nbr-report') ? 'active' : '' ?>">
                    <a href="<?= site_url('purchase-nbr-report') ?>"><i class="fa fa-list"></i> Purchase NBR Report</a>
                </li>
            </ul>
        </li>
        <li class="<?= ($this->uri->segment(1) == 'pl-report') ? 'active' : '' ?>">
            <a href="<?= site_url('pl-report') ?>">
                <i class="fa fa-line-chart"></i> Profit &amp; Loss
            </a>
        </li>

        <li class="<?= ($this->uri->segment(1) == 'account-trial-balance') ? 'active' : '' ?>">
            <a href="<?= site_url('account-trial-balance') ?>">
                <i class="fa fa-balance-scale"></i> Account Trial Balance
            </a>
        </li>
    </ul>
</li>



<li class="header">Acounts Book Info</li>

<li
    class="treeview <?= in_array($current_page, ['petty-cash', 'inward-list', 'outward-list', 'cash-in-out-statement', 'petty-cash-statement', 'credit-debit-note-list', 'credit-debit-note-add', 'credit-debit-note-edit']) ? 'active' : '' ?>">
    <a href="#">
        <i class="fa fa-file-text"></i>
        <span>Accounts Book Info</span>
        <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
    </a>
    <ul class="treeview-menu">

        <li class="<?= ($current_page === 'inward-list') ? 'active' : '' ?>">
            <a href="<?= site_url('inward-list') ?>">
                <i class="fa fa-plus-circle"></i> Inward Entery
            </a>
        </li>

        <li class="<?= ($current_page === 'outward-list') ? 'active' : '' ?>">
            <a href="<?= site_url('outward-list') ?>">
                <i class="fa fa-list-ul"></i> Outward Entery
            </a>
        </li>

        <li class="<?= ($current_page === 'contra-entry') ? 'active' : '' ?>">
            <a href="<?= site_url('contra-entry') ?>">
                <i class="fa fa-exchange"></i> Contra Entry
            </a>
        </li>
        <!-- 
        <li class="<?= ($current_page === 'petty-cash') ? 'active' : '' ?>">
            <a href="<?= site_url('petty-cash') ?>">
                <i class="fa fa-money"></i> Petty Cash
            </a>
        </li> -->

        <li class="<?= ($current_page === 'cash-in-out-statement') ? 'active' : '' ?>">
            <a href="<?= site_url('cash-in-out-statement') ?>">
                <i class="fa fa-university"></i> Bank Statement
            </a>
        </li>

        <li class="<?= ($current_page === 'petty-cash-statement') ? 'active' : '' ?>">
            <a href="<?= site_url('petty-cash-statement') ?>">
                <i class="fa fa-file-text-o"></i> Cash Statement
            </a>
        </li>

        <li
            class="treeview <?= in_array($current_page, ['credit-debit-note-list', 'credit-debit-note-add', 'credit-debit-note-edit']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-file-text-o"></i> Credit/Debit Note
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>

            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'credit-debit-note-add') ? 'active' : '' ?>">
                    <a href="<?= site_url('credit-debit-note-add') ?>">
                        <i class="fa fa-plus-circle"></i> Add Credit/Debit Note
                    </a>
                </li>

                <li class="<?= ($current_page === 'credit-debit-note-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('credit-debit-note-list') ?>">
                        <i class="fa fa-list-ul"></i> Credit/Debit Note List
                    </a>
                </li>
            </ul>
        </li>

    </ul>
</li>
<?php /*
<li class="header">AUDIT</li>

<li class="treeview <?= in_array($this->uri->segment(1), [
'account-group-list',
'ledger-accounts-list',
'vouchers-list',
'voucher-entries-list',
'trial-balance-list',
'profit-loss-report'
]) ? 'active' : '' ?>">


<a href="#">
<i class="fa fa-database"></i>
<span>AUDIT</span>
<span class="pull-right-container">
<i class="fa fa-angle-left pull-right"></i>
</span>
</a>

<ul class="treeview-menu">

<!-- Account Groups -->
<li class="<?= ($this->uri->segment(1) == 'account-group-list') ? 'active' : '' ?>">
<a href="<?= site_url('account-group-list') ?>">
<i class="fa fa-sitemap"></i> Account Groups
</a>
</li>

<!-- Ledger Accounts -->
<li class="<?= ($this->uri->segment(1) == 'ledger-accounts-list') ? 'active' : '' ?>">
<a href="<?= site_url('ledger-accounts-list') ?>">
<i class="fa fa-book"></i> Ledger Accounts
</a>
</li>

<!-- Vouchers -->
<li class="<?= ($this->uri->segment(1) == 'vouchers-list') ? 'active' : '' ?>">
<a href="<?= site_url('vouchers-list') ?>">
<i class="fa fa-file-text"></i> Vouchers
</a>
</li>

<!-- Voucher Entries -->
<li class="<?= ($this->uri->segment(1) == 'voucher-entries-list') ? 'active' : '' ?>">
<a href="<?= site_url('voucher-entries-list') ?>">
<i class="fa fa-pencil-square-o"></i> Voucher Entries
</a>
</li>

<!-- Trial Balance -->
<li class="<?= ($this->uri->segment(1) == 'trial-balance-list') ? 'active' : '' ?>">
<a href="<?= site_url('trial-balance-list') ?>">
<i class="fa fa-balance-scale"></i> Trial Balance
</a>
</li>

<!-- Profit & Loss -->
<li class="<?= ($this->uri->segment(1) == 'profit-loss-report') ? 'active' : '' ?>">
<a href="<?= site_url('profit-loss-report') ?>">
<i class="fa fa-line-chart"></i> Profit &amp; Loss
</a>
</li>

</ul>
</li>


<li class="header">Reports</li>
<li
class="treeview <?= in_array($this->uri->segment(1), ['cash-ledger', 'cash-in-statement', 'cash-out-statement', 'inward-summary', 'outward-summary', 'na-cash-in-statement', 'na-cash-out-statement']) ? 'active' : '' ?>">
<a href="#">
<i class="fa fa-file-text"></i>
<span>Reports</span>
<span class="pull-right-container">
<i class="fa fa-angle-left pull-right"></i>
</span>
</a>

<ul class="treeview-menu">

<li class="<?= ($this->uri->segment(1) == 'cash-ledger') ? 'active' : '' ?>">
<a href="<?= site_url('cash-ledger') ?>">
<i class="fa fa-book"></i> Ledger Reports
</a>
</li>
<li class="<?= ($this->uri->segment(1) == 'cash-in-statement') ? 'active' : '' ?>">
<a href="<?= site_url('cash-in-statement') ?>">
<i class="fa fa-arrow-circle-down"></i> Inward Statement
</a>
</li>

<li class="<?= ($this->uri->segment(1) == 'cash-out-statement') ? 'active' : '' ?>">
<a href="<?= site_url('cash-out-statement') ?>">
<i class="fa fa-arrow-circle-up"></i> Outward Statement
</a>
</li>

<li class="<?= ($this->uri->segment(1) == 'inward-summary') ? 'active' : '' ?>">
<a href="<?= site_url('inward-summary') ?>">
<i class="fa fa-file-text-o"></i> Inward Summary
</a>
</li>

<li class="<?= ($this->uri->segment(1) == 'outward-summary') ? 'active' : '' ?>">
<a href="<?= site_url('outward-summary') ?>">
<i class="fa fa-file-text-o"></i> Outward Summary
</a>
</li>

<li class="text-fuchsia">Non-Accountable</li>

<li class="<?= ($this->uri->segment(1) == 'na-cash-in-statement') ? 'active' : '' ?>">
<a href="<?= site_url('na-cash-in-statement') ?>">
<i class="fa fa-file-text-o"></i> NA-Inward Statement
</a>
</li>

<li class="<?= ($this->uri->segment(1) == 'na-cash-out-statement') ? 'active' : '' ?>">
<a href="<?= site_url('na-cash-out-statement') ?>">
<i class="fa fa-file-text-o"></i> NA-Outward Statement
</a>
</li>

</ul>
</li>
*/ ?>
<!-- Master Section -->
<li class="header">Master</li>

<li class="treeview <?= in_array($current_page, $g_master) ? 'active' : '' ?>">
    <a href="#">
        <i class="fa fa-cubes"></i>
        <span>Master</span>
        <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
    </a>

    <ul class="treeview-menu">

        <!-- General -->
        <li
            class="treeview <?= in_array($current_page, ['category-list', 'brand-list', 'items-list', 'uom-list', 'gst-list', 'currency-list', 'settings', 'country-list', 'addt-charges-type-list']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-cog"></i> General
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>

            <ul class="treeview-menu">
                <!-- <li class="<?= ($current_page === 'category-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('category-list') ?>"><i class="fa fa-folder-open"></i> Category List</a>
                </li>

                <li class="<?= ($current_page === 'brand-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('brand-list') ?>"><i class="fa fa-industry"></i> Brand List</a>
                </li> -->

                <!-- <li class="<?= ($current_page === 'items-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('items-list') ?>"><i class="fa fa-cubes"></i> Items List</a>
                </li>

                <li class="<?= ($current_page === 'uom-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('uom-list') ?>"><i class="fa fa-balance-scale"></i> UOM List</a>
                </li>

                <li class="<?= ($current_page === 'gst-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('gst-list') ?>"><i class="fa fa-percent"></i> VAT List</a>
                </li> -->
                <!-- <li class="<?= ($this->uri->segment(1) == 'vat-filing-head-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('vat-filing-head-list') ?>">
                        <i class="fa fa-file-text-o"></i> VAT Filing Head List
                    </a>
                </li> -->
                <li class="<?= ($current_page === 'currency-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('currency-list') ?>"><i class="fa fa-money"></i> Currency List</a>
                </li>
                <li class="<?= ($current_page === 'settings') ? 'active' : '' ?>">
                    <a href="<?= site_url('settings') ?>"><i class="fa fa-cogs"></i> Settings</a>
                </li>
                <li class="<?= ($this->uri->segment(1) == 'country-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('country-list') ?>">
                        <i class="fa fa-globe"></i> Country List
                    </a>
                </li>
                <li class="<?= ($this->uri->segment(1) == 'addt-charges-type-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('addt-charges-type-list') ?>">
                        <i class="fa fa-tag"></i> Addt Charges Type List
                    </a>
                </li>


            </ul>
        </li>

        <!-- Company Info -->
        <li
            class="treeview <?= in_array($current_page, ['company-list', 'user-list', 'company-bank-list', 'cash-category-list']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-building"></i> Company Info
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>

            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'company-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('company-list') ?>"><i class="fa fa-address-book"></i> Company Details</a>
                </li>
                <li class="<?= ($current_page === 'company-bank-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('company-bank-list') ?>"><i class="fa fa-bank"></i>Bank Details</a>
                </li>
                <li class="<?= ($current_page === 'cash-category-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('cash-category-list') ?>">
                        <i class="fa fa-tags"></i> Cash Category
                    </a>
                </li>

                <li class="<?= ($current_page === 'user-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('user-list') ?>"><i class="fa fa-user"></i> User List</a>
                </li>
            </ul>
        </li>

        <!-- Customer Info -->
        <li
            class="treeview <?= in_array($current_page, ['customer-list', 'customer-contact-list', 'customer-opening-balance-list']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-address-book"></i> Customer Info
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>

            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'customer-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('customer-list') ?>"><i class="fa fa-users"></i> Customer List</a>
                </li>

                <li class="<?= ($current_page === 'customer-contact-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('customer-contact-list') ?>"><i class="fa fa-building"></i> Customer Contact
                        Info</a>
                </li>

                <li class="<?= ($current_page === 'customer-opening-balance-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('customer-opening-balance-list') ?>"><i class="fa fa-balance-scale"></i>
                        Customer
                        Opening Balance</a>
                </li>
            </ul>
        </li>

        <!-- Vendor Info -->
        <li
            class="treeview <?= in_array($current_page, ['vendor-list', 'vendor-contact-list', 'vendor-opening-balance-list']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-address-card"></i> Vendor Info
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>
            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'vendor-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-list') ?>"><i class="fa fa-users"></i> Vendor List</a>
                </li>

                <li class="<?= ($current_page === 'vendor-contact-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-contact-list') ?>"><i class="fa fa-building"></i> Vendor Contact
                        Info</a>
                </li>

                <!-- vendor-opening-balance-list -->

                <li class="<?= ($current_page === 'vendor-opening-balance-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('vendor-opening-balance-list') ?>"><i class="fa fa-balance-scale"></i> Vendor
                        Opening Balance</a>
                </li>

            </ul>
        </li>

        <li
            class="treeview <?= in_array($current_page, ['account-head-list', 'sub-account-head-list', 'voucher-type-list', 'opening-balance-list']) ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-money"></i> Accounts
                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
            </a>

            <ul class="treeview-menu">
                <li class="<?= ($current_page === 'account-head-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('account-head-list') ?>"><i class="fa fa-university"></i> Account Head</a>
                </li>

                <li class="<?= ($current_page === 'sub-account-head-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('sub-account-head-list') ?>"><i class="fa fa-bank"></i> Sub-Account Head</a>
                </li>
                <!-- 
                <li class=" //<?= ($current_page === 'account-head-for-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('account-head-for-list') ?>"><i class="fa fa-inbox"></i> A/c In From / Out
                        For</a>
                </li> -->
                <!-- 
                <li class="<?= ($current_page === 'voucher-type-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('voucher-type-list') ?>"><i class="fa fa-file-text"></i> Voucher Type</a>
                </li> -->

                <li class="<?= ($current_page === 'opening-balance-list') ? 'active' : '' ?>">
                    <a href="<?= site_url('opening-balance-list') ?>"><i class="fa fa-balance-scale"></i> Opening
                        Balance</a>
                </li>
            </ul>
        </li>
    </ul>
</li>