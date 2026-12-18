<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Help Center</title>

<link href="../media/lumino/css/bootstrap.min.css" rel="stylesheet">
<link href="../media/lumino/css/styles.css" rel="stylesheet">
<link href="../media/lumino/css/modern.css" rel="stylesheet">
<script src="../media/js/compat.js"></script>

<style>
	.help-wrap { display:flex; align-items:flex-start; gap:20px; }
	.help-toc { flex:0 0 230px; position:sticky; top:10px; max-height:calc(100vh - 20px); overflow:auto;
		background:#fff; border:1px solid #e3e3e3; border-radius:4px; padding:12px 14px; font-size:13px; }
	.help-toc h5 { margin:12px 0 4px; font-weight:bold; text-transform:uppercase; font-size:11px; color:#888; }
	.help-toc h5:first-child { margin-top:0; }
	.help-toc a { display:block; padding:2px 0; color:#2563eb; }
	.help-toc a.hidden-topic { display:none; }
	.help-body { flex:1 1 auto; min-width:0; }
	.help-search { margin-bottom:16px; }
	.help-search input { height:40px; font-size:15px; }
	.help-section > h2 { font-size:22px; margin:26px 0 10px; padding-bottom:6px; border-bottom:2px solid #2563eb; }
	.help-topic { background:#fff; border:1px solid #e3e3e3; border-radius:4px; padding:14px 18px; margin-bottom:12px; }
	.help-topic h3 { font-size:17px; margin:0 0 4px; font-weight:bold; }
	.help-topic .path { font-size:12px; color:#888; margin-bottom:8px; }
	.help-topic p, .help-topic li { font-size:14px; line-height:1.55; }
	.help-topic ol, .help-topic ul { padding-left:20px; margin-bottom:8px; }
	.help-topic .note { background:#fff8e1; border-left:4px solid #ffb300; padding:8px 12px; margin:8px 0 0; font-size:13px; }
	.help-topic .tip { background:#e8f5ff; border-left:4px solid #2563eb; padding:8px 12px; margin:8px 0 0; font-size:13px; }
	.help-topic table { width:100%; font-size:13px; margin:6px 0; }
	.help-topic table td, .help-topic table th { border:1px solid #e3e3e3; padding:5px 8px; vertical-align:top; }
	.help-topic table th { background:#f5f5f5; }
	.btn-name { background:#2563eb; color:#fff; padding:1px 6px; border-radius:3px; font-size:12px; white-space:nowrap; }
	.field { font-weight:bold; }
	mark { background:#ffeb3b; padding:0; }
	#noresults { display:none; padding:20px; text-align:center; color:#888; }
	@media (max-width: 900px) { .help-wrap { display:block; } .help-toc { position:static; max-height:none; margin-bottom:16px; } }
	@media print { .help-toc, .help-search { display:none; } .help-topic { break-inside:avoid; } }
</style>
</head>

<body>
	<script src="../media/lumino/js/lumino.glyphs.js"></script>
	<script src="../media/lumino/js/jquery-1.11.1.min.js"></script>

<div class='col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main'>
	<div class='row'>
		<ol class='breadcrumb'>
			<li><a href='#'><svg class='glyph stroked home'><use xlink:href='#stroked-home'></use></svg></a></li>
			<li class='active'>Help Center</li>
		</ol>
	</div>

	<div class='row'>
		<div class='col-lg-12'>
			<h1 class='page-header'>Help Center</h1>
		</div>
	</div>

	<div class="help-wrap">
		<!-- Contents -->
		<nav class="help-toc" id="toc">
			<h5>Getting started</h5>
			<a href="#t-login">Logging in &amp; out</a>
			<a href="#t-menu">Finding your way around</a>
			<a href="#t-dashboard">Dashboard</a>
			<a href="#t-setup">First-time setup checklist</a>
			<h5>File Maintenance</h5>
			<a href="#t-item">Items</a>
			<a href="#t-lists">Category, UOM, Brand, Bin Location</a>
			<a href="#t-supplier">Suppliers</a>
			<a href="#t-employee">Employees</a>
			<h5>Transaction</h5>
			<a href="#t-po">Purchase Orders</a>
			<a href="#t-receive">Receiving Orders</a>
			<a href="#t-adjust">Stock Adjustment</a>
			<a href="#t-promo">Discounts &amp; Promos</a>
			<a href="#t-bundle">Bundling Items</a>
			<a href="#t-price">Price Change</a>
			<h5>Inquiry</h5>
			<a href="#t-inq-sales">Cashier &amp; Item Sales</a>
			<a href="#t-inq-items">Product List, Price &amp; Stocks</a>
			<a href="#t-inq-trx">Transaction Search</a>
			<a href="#t-inq-stock">Active Promo, Critical &amp; Under Stock</a>
			<h5>Reports</h5>
			<a href="#t-rep-how">How reports work</a>
			<a href="#t-rep-sales">Sales reports</a>
			<a href="#t-rep-detail">Sales Transaction Detail</a>
			<a href="#t-rep-stats">Statistical reports</a>
			<a href="#t-rep-history">Item History</a>
			<a href="#t-rep-itemsales">Item Sales History</a>
			<a href="#t-rep-top">Top Selling Items</a>
			<h5>Settings</h5>
			<a href="#t-store">Store Credentials</a>
			<a href="#t-receipt">Receipt Header &amp; Footer</a>
			<h5>Help</h5>
			<a href="#t-trouble">Troubleshooting</a>
			<a href="#t-errors">Error messages</a>
			<a href="#t-glossary">Glossary</a>
		</nav>

		<div class="help-body">
			<div class="help-search">
				<input type="text" id="helpsearch" class="form-control" placeholder="Search help, e.g. &quot;promo&quot;, &quot;stock&quot;, &quot;already exist&quot;..." autocomplete="off">
			</div>
			<div id="noresults">No help topics match your search.</div>

			<!-- ===================== GETTING STARTED ===================== -->
			<div class="help-section">
				<h2>Getting started</h2>

				<div class="help-topic" id="t-login">
					<h3>Logging in &amp; out</h3>
					<ol>
						<li>Enter your <span class="field">Employee ID</span> and your <span class="field">PIN</span>, then press <b>Enter</b> or click <b>Log in</b>.</li>
						<li>Your name appears at the top right ("Hi <i>name</i>!") once you're in.</li>
						<li>To log out, click your name at the top right and choose <span class="btn-name">Logout</span>.</li>
					</ol>
					<p>Employee IDs and PINs are set up in <b>File Maintenance → Employee</b>. If you forget your PIN, ask a manager to look it up or change it there.</p>
				</div>

				<div class="help-topic" id="t-menu">
					<h3>Finding your way around</h3>
					<p>The menu on the left is grouped into:</p>
					<table>
						<tr><th>Menu</th><th>What it's for</th></tr>
						<tr><td>Dashboard</td><td>Today's figures at a glance. Opening it also brings stock and promos up to date.</td></tr>
						<tr><td>File Maintenance</td><td>Master lists: items, categories, UOM, suppliers, brands, bin locations, employees.</td></tr>
						<tr><td>Transaction</td><td>Things that change stock or prices: purchase orders, receiving, stock adjustments, promos, bundles, price changes.</td></tr>
						<tr><td>Inquiry</td><td>Quick look-ups on screen: sales, prices, stock levels, receipts.</td></tr>
						<tr><td>Reports</td><td>Sales and item reports you can print (PDF) or export to Excel.</td></tr>
						<tr><td>Settings</td><td>Store details and the text printed at the top and bottom of receipts.</td></tr>
					</table>
					<p>Click a group to open it, then click a screen. Most screens have a <b>Main</b> link in the grey bar at the top to go back.</p>
				</div>

				<div class="help-topic" id="t-dashboard">
					<h3>Dashboard</h3>
					<div class="path">Menu → Dashboard</div>
					<p>Shows: Total Items, Stocks On Hand, Critical Stocks, Under Stocks, and today's Sales, Transaction Count, Average Customer Purchase, Gross Profit, Discount and Voided Items.</p>
					<div class="note"><b>Important:</b> every time the Dashboard is opened it
						<ul>
							<li>takes items sold at the registers out of <b>Stock On Hand</b>,</li>
							<li>puts voided items back into stock, and</li>
							<li>ends any promo whose end date has passed and puts the items back to their old price.</li>
						</ul>
						If stock figures or promo prices look out of date, open the Dashboard first.</div>
				</div>

				<div class="help-topic" id="t-setup">
					<h3>First-time setup checklist</h3>
					<p>When setting up a new store, do these in order. Each step uses the lists created before it.</p>
					<ol>
						<li><b>Settings → Store Credentials</b>: store name, address and phone (printed on reports).</li>
						<li><b>Settings → Receipt Header / Footer</b>: the text on customer receipts.</li>
						<li><b>File Maintenance → Category, UOM, Brand, Bin Location</b>.</li>
						<li><b>File Maintenance → Supplier</b>.</li>
						<li><b>File Maintenance → Employee</b>: one per cashier/manager.</li>
						<li><b>File Maintenance → Item</b>: add your products.</li>
						<li><b>Transaction → Stock Adjustment</b> (or receive a purchase order) to load opening stock.</li>
					</ol>
				</div>
			</div>

			<!-- ===================== FILE MAINTENANCE ===================== -->
			<div class="help-section">
				<h2>File Maintenance</h2>

				<div class="help-topic" id="t-item">
					<h3>Items</h3>
					<div class="path">File Maintenance → Item</div>
					<p><b>Find an item:</b> type a SKU, barcode or part of the description in <span class="field">Enter SKU/BARCODE/DESCRIPTION</span>, choose how many results to show in <span class="field">Select Top</span>, and click <span class="btn-name">Create Report</span>. Use <span class="btn-name">Edit Item</span> on a result to change it.</p>
					<p><b>Add an item:</b> click <span class="btn-name">New Item</span> and fill in:</p>
					<table>
						<tr><th>Field</th><th>Notes</th></tr>
						<tr><td>SKU</td><td>Your item code, numbers only, up to 6 digits. <span class="btn-name">Generate SKU</span> picks the next free one.</td></tr>
						<tr><td>Barcode</td><td>Exactly 13 digits. <span class="btn-name">Generate Barcode</span> makes one for items without a printed barcode.</td></tr>
						<tr><td>Product Description</td><td>Full name of the item, used in the back office and reports.</td></tr>
						<tr><td>POS Description</td><td>Short name shown at the register and on receipts. Max 20 characters including spaces.</td></tr>
						<tr><td>Supplier, Category, Brand, UOM, BIN Location</td><td>Pick from the lists set up in File Maintenance.</td></tr>
						<tr><td>Quantity Per UOM</td><td>How many pieces are in one UOM, e.g. 24 for a carton of 24. Can't be 0.</td></tr>
						<tr><td>Cost Price Per UOM / Per Piece</td><td>What you pay the supplier for one UOM / one piece.</td></tr>
						<tr><td>SRP/POS Price</td><td>The selling price charged at the register.</td></tr>
						<tr><td>Under Stock Level Per Piece</td><td>Minimum stock you want to keep. When stock falls to this level or below, the item shows in <b>Critical Stock</b>.</td></tr>
						<tr><td>Vatable</td><td>Whether GST applies to this item.</td></tr>
					</table>
					<p>Click <span class="btn-name">Save Item</span>. <span class="btn-name">Clear Fields</span> empties the form; <span class="btn-name">Back To Main</span> returns to the list.</p>
					<div class="tip">Adding or editing an item is recorded in <b>Reports → Item History</b>, so you can see what changed and when. New items start with a stock of 0. Load stock with a <a href="#t-adjust">Stock Adjustment</a> or by <a href="#t-receive">receiving</a> a purchase order.</div>
					<div class="note">Deleting an item can't be undone. If the item has sales history, consider leaving it in place instead.</div>
				</div>

				<div class="help-topic" id="t-lists">
					<h3>Category, UOM, Brand and Bin Location</h3>
					<div class="path">File Maintenance → Category / UOM / Brand / Bin Location</div>
					<p>These four lists work the same way:</p>
					<ul>
						<li><span class="btn-name">New …</span>: type the name and click <span class="btn-name">Save …</span>.</li>
						<li><span class="btn-name">Edit …</span>: change the name and save.</li>
						<li><span class="btn-name">Delete …</span>: asks "Do you want to delete this record?" first.</li>
					</ul>
					<p>Names must be unique. You'll see "<i>… name already exist</i>" if it's already on the list.</p>
					<table>
						<tr><td><b>Category</b></td><td>Product groups, e.g. Drinks, Snacks. Used by <i>Inquiry → Product List By Category</i>.</td></tr>
						<tr><td><b>UOM</b></td><td>Unit of measure you buy in, e.g. Piece, Box, Carton.</td></tr>
						<tr><td><b>Brand</b></td><td>Product brand names.</td></tr>
						<tr><td><b>Bin Location</b></td><td>Where the item is kept in the store or stockroom, e.g. Aisle 3, Shelf B.</td></tr>
					</table>
				</div>

				<div class="help-topic" id="t-supplier">
					<h3>Suppliers</h3>
					<div class="path">File Maintenance → Supplier</div>
					<p>Click <span class="btn-name">New Supplier</span> and enter the <span class="field">Supplier Name</span>, <span class="field">Address</span>, <span class="field">Contact Person</span> and <span class="field">Contact No</span>, then <span class="btn-name">Save Supplier</span>. Supplier names must be unique.</p>
					<p>Items are linked to a supplier, which is how <b>Purchase Order By Supplier</b> knows which items to list.</p>
				</div>

				<div class="help-topic" id="t-employee">
					<h3>Employees</h3>
					<div class="path">File Maintenance → Employee</div>
					<p>Click <span class="btn-name">New Employee</span> and enter:</p>
					<ul>
						<li><span class="field">Employee ID</span>: numbers only, must be unique. This is the login ID.</li>
						<li><span class="field">Full Name</span>: shown on reports and receipts as the cashier name.</li>
						<li><span class="field">Position</span>.</li>
						<li><span class="field">Pin No</span>: numbers only. This is the login password.</li>
					</ul>
					<p>To reset a PIN or update details, use <span class="btn-name">Edit Employee</span>.</p>
				</div>
			</div>

			<!-- ===================== TRANSACTION ===================== -->
			<div class="help-section">
				<h2>Transaction</h2>

				<div class="help-topic" id="t-po">
					<h3>Purchase Orders</h3>
					<div class="path">Transaction → Purchase Order</div>
					<p>The list shows each PO with its Purchase Code, supplier, quantity, total and whether it has been received. There are two ways to create one:</p>
					<p><b>A. Purchase Order By Supplier</b> lists all of a supplier's items:</p>
					<ol>
						<li>Click <span class="btn-name">Purchase Order By Supplier</span>.</li>
						<li>Choose the supplier and click <span class="btn-name">Load Supplier Item</span>.</li>
						<li>Enter <span class="field">Quantity Ordered (per UOM)</span> for each item you want.</li>
						<li>Click <span class="btn-name">Save Purchase Order</span>.</li>
					</ol>
					<p><b>B. Manual Purchase Order</b> lets you add items one by one:</p>
					<ol>
						<li>Click <span class="btn-name">Manual Purchase Order</span> and choose the supplier.</li>
						<li>Enter each item's SKU or barcode and the quantity to order. The price per UOM comes from the item.</li>
						<li>Remove a line with <span class="btn-name">Delete Item</span> if needed.</li>
						<li>Click <span class="btn-name">Save Purchase Order</span>.</li>
					</ol>
					<p>Use <span class="btn-name">Print PO</span> to print it for the supplier. A PO doesn't change stock. Stock only goes up when the order is <a href="#t-receive">received</a>.</p>
				</div>

				<div class="help-topic" id="t-receive">
					<h3>Receiving Orders</h3>
					<div class="path">Transaction → Receive Order</div>
					<p>When a delivery arrives:</p>
					<ol>
						<li>Find the purchase order in the list and click <span class="btn-name">Receive Purchase Order</span>.</li>
						<li>Enter the <span class="field">Supplier Invoice Details</span> (e.g. invoice number) and click <span class="btn-name">Load Supplier Item</span>.</li>
						<li>For each item, enter what actually arrived. The screen shows the ordered quantity per UOM and the received quantity in pieces.</li>
						<li>Click <span class="btn-name">Save Receive Order</span>.</li>
					</ol>
					<p>Saving <b>adds the received pieces to Stock On Hand</b> and records any difference from the order. Use <span class="btn-name">Re-Print</span> to print the receiving record again.</p>
					<div class="note">Check quantities before saving. Received stock is added straight away. To correct a mistake afterwards, use <a href="#t-adjust">Stock Adjustment</a>.</div>
				</div>

				<div class="help-topic" id="t-adjust">
					<h3>Stock Adjustment</h3>
					<div class="path">Transaction → Stock Adjustment</div>
					<p>Use this for stock counts, damaged or expired goods, or opening stock.</p>
					<ol>
						<li>Click <span class="btn-name">New Adjustment</span>.</li>
						<li>Type the SKU or barcode and press <b>Enter</b>. The description and current <span class="field">Stock On Hand</span> appear.</li>
						<li>In <span class="field">Quantity</span>, enter the amount to <b>add</b>. Enter a <b>negative</b> number to take stock away, e.g. <code>-3</code> for 3 damaged items.</li>
						<li>Click <span class="btn-name">Save Item</span>.</li>
					</ol>
					<div class="tip">The quantity is added to what's already there. It doesn't replace it. If the system says 10 and you counted 7, enter <code>-3</code>.</div>
					<p>Every adjustment is listed with who made it and when.</p>
				</div>

				<div class="help-topic" id="t-promo">
					<h3>Discounts &amp; Promos</h3>
					<div class="path">Transaction → Item Discount/Promo</div>
					<ol>
						<li>Click <span class="btn-name">New Promo Item</span>.</li>
						<li>Enter a <span class="field">Promo Description</span>, <span class="field">Promo Start Date</span> and <span class="field">Promo End Date</span>.</li>
						<li>Add each item by SKU/barcode and enter its <b>New Price</b>. The old price is shown for reference.</li>
						<li>Click <span class="btn-name">Save Promo Item</span>.</li>
					</ol>
					<ul>
						<li>An item can only be in one active promo at a time ("<i>Item has an existing promo</i>").</li>
						<li><span class="btn-name">Disable Promo</span> ends a promo early and puts its items back to their old prices.</li>
						<li>Promos past their end date are ended automatically the next time someone opens the <a href="#t-dashboard">Dashboard</a>.</li>
					</ul>
					<p>See what's currently running in <b>Inquiry → Active Promo</b>.</p>
				</div>

				<div class="help-topic" id="t-bundle">
					<h3>Bundling Items</h3>
					<div class="path">Transaction → Bundling Items</div>
					<p>Make a new sellable item out of existing items, e.g. a gift pack made of 3 separate products.</p>
					<ol>
						<li>Click <span class="btn-name">New Bundling Items</span>.</li>
						<li>Give the bundle its own <span class="field">SKU</span> and <span class="field">Barcode/UPC</span> (or use <span class="btn-name">Generate SKU</span> / <span class="btn-name">Generate Barcode</span>), a <span class="field">Product Description</span>, <span class="field">POS Description</span> and <span class="field">POS Price</span>.</li>
						<li>Enter the <span class="field">Bundled Quantity</span>, the number of bundles you're making.</li>
						<li>Add each component item by SKU/barcode with the quantity used ("Qty to be less").</li>
						<li>Click <span class="btn-name">Save Bundled Item</span>, or <span class="btn-name">Cancel Bundling</span> to discard.</li>
					</ol>
					<p>Saving takes the listed component quantities out of stock. Use <span class="btn-name">Re-Print</span> on the list to print a bundle record again.</p>
				</div>

				<div class="help-topic" id="t-price">
					<h3>Price Change</h3>
					<div class="path">Transaction → Price Change</div>
					<ol>
						<li>Type the SKU or barcode and press <b>Enter</b>. The description and <span class="field">Existing POS Price</span> appear.</li>
						<li>Enter the <span class="field">New POS Price</span> and click <span class="btn-name">Save Item</span>.</li>
					</ol>
					<p>The new price is saved straight away and recorded in <a href="#t-rep-history">Item History</a>. For a temporary price, use a <a href="#t-promo">Promo</a> instead, so the old price comes back automatically.</p>
				</div>
			</div>

			<!-- ===================== INQUIRY ===================== -->
			<div class="help-section">
				<h2>Inquiry</h2>
				<p>Inquiries show results on screen. Most have an <span class="btn-name">Export to excel</span> button.</p>

				<div class="help-topic" id="t-inq-sales">
					<h3>Cashier Sales, Cashier Prod Sales, Item Sales</h3>
					<table>
						<tr><th>Screen</th><th>You choose</th><th>You get</th></tr>
						<tr><td>Cashier Sales</td><td>Business date, cashier</td><td>Total sales, transaction count and gross profit for that cashier.</td></tr>
						<tr><td>Cashier Prod Sales</td><td>Business date</td><td>Each cashier's sales and transaction count by time period, to see who's busiest when.</td></tr>
						<tr><td>Item Sales</td><td>Business date, SKU or barcode</td><td>Quantity sold and total amount for that item on that day.</td></tr>
					</table>
				</div>

				<div class="help-topic" id="t-inq-items">
					<h3>Product List By Category, Price Inquiry, Stocks Inquiry</h3>
					<table>
						<tr><td><b>Product List By Category</b></td><td>Choose a category to list its items with stock on hand, POS price and bin location.</td></tr>
						<tr><td><b>Price Inquiry</b></td><td>Type a SKU or barcode and press <b>Enter</b> to see the current POS price.</td></tr>
						<tr><td><b>Stocks Inquiry</b></td><td>Search by SKU, barcode or description to see stock on hand, price, category, brand and bin location.</td></tr>
					</table>
					<div class="tip">If stock looks wrong, open the <a href="#t-dashboard">Dashboard</a> first. That's when recent sales are taken out of stock.</div>
				</div>

				<div class="help-topic" id="t-inq-trx">
					<h3>Transaction Search</h3>
					<div class="path">Inquiry → Transaction Search</div>
					<ol>
						<li>Pick the business date and click <span class="btn-name">Create Report</span>.</li>
						<li>All transactions for that day are listed with time, POS No, transaction no, cashier and total.</li>
						<li>Click a transaction number to see that receipt.</li>
					</ol>
					<p>To see the items in many transactions at once, use <a href="#t-rep-detail">Sales Transaction Detail</a>.</p>
				</div>

				<div class="help-topic" id="t-inq-stock">
					<h3>Active Promo, Critical Stock, Under Stock</h3>
					<table>
						<tr><td><b>Active Promo</b></td><td>Promos currently running, with their start and end dates.</td></tr>
						<tr><td><b>Criticalstock Item</b></td><td>Items whose stock is <b>at or below</b> their <i>Under Stock Level</i> (set on the item). Use this to decide what to reorder.</td></tr>
						<tr><td><b>Understock Item</b></td><td>Items with <b>zero or negative</b> stock. These are out of stock, or sold more than the system thought you had, which usually means a delivery wasn't received or a count is needed.</td></tr>
					</table>
				</div>
			</div>

			<!-- ===================== REPORTS ===================== -->
			<div class="help-section">
				<h2>Reports</h2>

				<div class="help-topic" id="t-rep-how">
					<h3>How reports work</h3>
					<ol>
						<li>Pick the dates (and any other filters) and click <span class="btn-name">Create Report</span>.</li>
						<li>The report shows on screen.</li>
						<li><span class="btn-name">Print Report</span> opens a PDF in a new window, ready to print or save.</li>
						<li><span class="btn-name">Export to excel</span> downloads the table as an Excel file.</li>
					</ol>
					<div class="note">If your browser blocks the PDF from opening, a <b>Your report is ready</b> box appears in the bottom-right corner: click <b>Open report</b>. To skip that step, allow pop-ups for this site.<br>
						When opening an exported file, Excel may warn that the file format and extension don't match. This is expected. Click <b>Yes</b>.</div>
					<p>"Business date" means the trading day the sale belongs to.</p>
				</div>

				<div class="help-topic" id="t-rep-sales">
					<h3>Sales reports</h3>
					<table>
						<tr><th>Report</th><th>Filters</th><th>Shows</th></tr>
						<tr><td>Store Sales</td><td>From / To date</td><td>One line per day: transaction count, total sales, average customer purchase, gross profit.</td></tr>
						<tr><td>Detailed Store Sales</td><td>From / To date</td><td>One line per transaction: date, POS No, trans no, cashier, subtotal, GST, discount, total. Totals at the bottom.</td></tr>
						<tr><td>Terminal Sales</td><td>From / To date</td><td>Per register (POS No) and cashier: net sales, first and last transaction numbers and times.</td></tr>
						<tr><td>Consolidated Sales</td><td>Business date</td><td>Per register: transaction count, total sales and gross profit for the day.</td></tr>
					</table>
				</div>

				<div class="help-topic" id="t-rep-detail">
					<h3>Sales Transaction Detail</h3>
					<div class="path">Reports → Sales Transaction Detail</div>
					<p>Every transaction <b>with its items</b>: what was sold, how many, at what price, and any discounts.</p>
					<ul>
						<li><b>Filters:</b> From / To date (required), plus optional <span class="field">POS No</span>, <span class="field">Transaction No</span> and <span class="field">Cashier</span>.</li>
						<li><b>Each transaction:</b> date and time, POS No, transaction no and cashier, then each item's SKU, barcode, description, qty, unit price, gross, item discount and amount, then the subtotal, GST, discount and total.</li>
						<li><b>Summary:</b> number of transactions, items sold, discounts, GST and total sales, at the top and at the end.</li>
					</ul>
					<div class="tip">To check a customer's complaint about one sale, enter the date, POS No and Transaction No from their receipt.</div>
				</div>

				<div class="help-topic" id="t-rep-stats">
					<h3>Cashier Statistical &amp; Terminal Statistical</h3>
					<p>Counts and amounts of <b>item voids</b>, <b>POS voids</b> and <b>cancelled transactions</b> for a business date, either per cashier or per register. Use them to spot unusual void activity.</p>
				</div>

				<div class="help-topic" id="t-rep-history">
					<h3>Item History</h3>
					<div class="path">Reports → Item History Report</div>
					<p>A log of changes to items: new items, edits and price changes, with the old and new price.</p>
					<ul>
						<li><b>One item:</b> enter its SKU or barcode.</li>
						<li><b>One item in a period:</b> enter the SKU/barcode and a From and/or To date.</li>
						<li><b>All items in a period:</b> leave SKU/barcode blank and enter dates.</li>
					</ul>
					<p>You need a SKU/barcode or at least one date.</p>
				</div>

				<div class="help-topic" id="t-rep-itemsales">
					<h3>Item Sales History</h3>
					<div class="path">Reports → Item Sales History</div>
					<p>What was sold, when, where and by whom, for one item or many.</p>
					<p><b>Filters:</b> From / To date (required, defaults to this month), plus any of:</p>
					<ul>
						<li><span class="field">Item</span>: a SKU or barcode for one item, or a word from the description (e.g. <i>milk</i>) for all matching items.</li>
						<li><span class="field">Category</span>, <span class="field">Supplier</span>, <span class="field">POS No</span>, <span class="field">Cashier</span>.</li>
					</ul>
					<p><b>Views:</b></p>
					<table>
						<tr><td><b>Detail</b></td><td>Every sale line: date, POS No, transaction no, cashier, item, category, qty, unit price, gross, discount, amount.</td></tr>
						<tr><td><b>Summary by item</b></td><td>One line per item with total qty, sales and the number of transactions it was in. Best sellers are listed first.</td></tr>
						<tr><td><b>Summary by day</b></td><td>One line per day: different items sold, transactions, qty and sales.</td></tr>
					</table>
					<div class="tip">Examples: "How many of SKU 1001 did we sell last month?" Enter the SKU and use <i>Summary by item</i>. "What did Kate sell on Saturday?" Choose the cashier and the date, and use <i>Detail</i>.</div>
				</div>

				<div class="help-topic" id="t-rep-top">
					<h3>Top Selling Items</h3>
					<p>Choose a date range and how many items to show (<span class="field">Select Top</span>). Shows the best sellers by quantity, with supplier and current stock on hand, which is handy for reordering.</p>
				</div>
			</div>

			<!-- ===================== SETTINGS ===================== -->
			<div class="help-section">
				<h2>Settings</h2>

				<div class="help-topic" id="t-store">
					<h3>Store Credentials</h3>
					<div class="path">Settings → Store Credentials</div>
					<p>Enter the <span class="field">Store Name</span> (max 20 characters including spaces), <span class="field">Store Address</span> and <span class="field">Tel/Cel No</span>, then <span class="btn-name">Save Store Credentials</span>. These appear at the top of printed reports.</p>
				</div>

				<div class="help-topic" id="t-receipt">
					<h3>Receipt Header &amp; Footer</h3>
					<div class="path">Settings → Receipt Header / Receipt Footer</div>
					<ol>
						<li>Choose the <span class="field">Number Of Lines</span> (1–15).</li>
						<li>For each line, set its position and type the text. Max 31 characters per line, the width of the receipt paper.</li>
						<li>Click <span class="btn-name">Save Receipt Header</span> / <span class="btn-name">Save Receipt Footer</span>.</li>
					</ol>
					<p>The header prints above the items (e.g. store name, ABN, address); the footer prints at the bottom (e.g. "Thank you", returns policy). <span class="btn-name">Refresh</span> reloads what's saved.</p>
				</div>
			</div>

			<!-- ===================== HELP ===================== -->
			<div class="help-section">
				<h2>Troubleshooting</h2>

				<div class="help-topic" id="t-trouble">
					<h3>Common problems</h3>
					<table>
						<tr><th>Problem</th><th>What to do</th></tr>
						<tr><td>Stock on hand doesn't include today's sales</td><td>Open the <a href="#t-dashboard">Dashboard</a>. It applies recent sales and voids to stock.</td></tr>
						<tr><td>A promo price is still showing after the promo ended</td><td>Open the Dashboard. Expired promos are ended there. To end one early, use <b>Disable Promo</b>.</td></tr>
						<tr><td>Stock is wrong after a delivery</td><td>Check the order was received in <b>Receive Order</b>. Fix any difference with <b>Stock Adjustment</b>.</td></tr>
						<tr><td>Print Report shows "Your report is ready" instead of the PDF</td><td>Your browser blocked the pop-up. Click <b>Open report</b>, or allow pop-ups for this site so PDFs open straight away.</td></tr>
						<tr><td>Excel warns about the file format</td><td>Expected. Click <b>Yes</b> to open it.</td></tr>
						<tr><td>An item isn't found by its code</td><td>Codes with fewer than 13 digits are looked up as a <b>SKU</b>; 13 digits are looked up as a <b>barcode</b>. Check you've used the right one, and that the item exists in <b>File Maintenance → Item</b>.</td></tr>
						<tr><td>Can't log in</td><td>Check the Employee ID and PIN (numbers only). A manager can check or reset them in <b>File Maintenance → Employee</b>.</td></tr>
					</table>
				</div>

				<div class="help-topic" id="t-errors">
					<h3>Error messages</h3>
					<table>
						<tr><th>Message</th><th>Meaning</th></tr>
						<tr><td>Please fill out all the required fields.</td><td>A required box is empty. It's highlighted in red.</td></tr>
						<tr><td>… name already exist / SKU already exist / BARCODE already exist</td><td>That name or code is already used. Use a different one, or edit the existing record.</td></tr>
						<tr><td>Item not found</td><td>No item has that SKU/barcode. See "An item isn't found" above.</td></tr>
						<tr><td>… must be a number / must be an amount</td><td>Only digits (and a decimal point for amounts) are allowed in that box.</td></tr>
						<tr><td>Barcode is consist of 13 numbers</td><td>Barcodes must be exactly 13 digits.</td></tr>
						<tr><td>Quantity / Price per UOM must not equal to 0</td><td>Enter a value greater than zero.</td></tr>
						<tr><td>Invalid business date range / Invalid date</td><td>The "To" date is before the "From" date, or a date is missing.</td></tr>
						<tr><td>Item has an existing promo</td><td>That item is already in an active promo. Disable that promo first.</td></tr>
						<tr><td>Promo is already expired. Please check the dates</td><td>The end date is in the past.</td></tr>
						<tr><td>There is nothing to purchase / ITEMS in table is empty</td><td>Add at least one item with a quantity before saving.</td></tr>
						<tr><td>Please enter supplier invoice details</td><td>Enter the supplier's invoice number before loading items to receive.</td></tr>
					</table>
				</div>

				<div class="help-topic" id="t-glossary">
					<h3>Glossary</h3>
					<table>
						<tr><td><b>SKU</b></td><td>Your store's item code (up to 6 digits).</td></tr>
						<tr><td><b>Barcode / UPC</b></td><td>The 13-digit code scanned at the register.</td></tr>
						<tr><td><b>UOM</b></td><td>Unit of measure you buy in (e.g. carton). <i>Quantity per UOM</i> is pieces per unit.</td></tr>
						<tr><td><b>POS</b> / <b>POS No</b></td><td>Point of sale, a register. POS No is the register number.</td></tr>
						<tr><td><b>Trans No / Trx No</b></td><td>Transaction number printed on the receipt.</td></tr>
						<tr><td><b>Business date</b></td><td>The trading day a sale belongs to.</td></tr>
						<tr><td><b>Stock On Hand</b></td><td>How many pieces the system thinks you have.</td></tr>
						<tr><td><b>Critical stock</b></td><td>At or below the item's Under Stock Level; time to reorder.</td></tr>
						<tr><td><b>Under stock</b></td><td>Zero or negative stock.</td></tr>
						<tr><td><b>Bin location</b></td><td>Where an item is kept in the store.</td></tr>
						<tr><td><b>PO</b></td><td>Purchase order, an order sent to a supplier.</td></tr>
						<tr><td><b>GST</b></td><td>Goods and Services Tax, charged on <i>Vatable</i> items.</td></tr>
						<tr><td><b>Gross profit</b></td><td>Sales minus the cost of the items sold.</td></tr>
						<tr><td><b>Item void / POS void / Cancelled transaction</b></td><td>An item removed from a sale / a void at the register / a whole sale cancelled.</td></tr>
						<tr><td><b>Bundle</b></td><td>A sellable item made from several other items.</td></tr>
					</table>
				</div>
			</div>

		</div><!-- /.help-body -->
	</div><!-- /.help-wrap -->
</div><!--/.main-->

<script type="text/javascript">
	// --- Search: show only matching topics, highlight matches
	(function(){
		var $topics = $('.help-topic');
		$topics.each(function(){ $(this).data('orig', $(this).html()); });

		function escapeRe(s){ return s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'); }

		function highlight(el, re){
			// highlight in text nodes only, so links and markup stay intact
			var walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT, null, false), nodes = [], n;
			while ((n = walker.nextNode())) nodes.push(n);
			nodes.forEach(function(node){
				if (!re.test(node.nodeValue)) return;
				re.lastIndex = 0;
				var span = document.createElement('span');
				span.innerHTML = node.nodeValue.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
					.replace(re, function(m){ return '<mark>' + m + '</mark>'; });
				node.parentNode.replaceChild(span, node);
			});
		}

		var timer;
		$('#helpsearch').on('input keyup', function(){
			clearTimeout(timer);
			var q = $.trim($(this).val());
			timer = setTimeout(function(){
				var words = q.toLowerCase().split(/\s+/).filter(function(w){ return w.length > 0; });
				var shown = 0;
				$topics.each(function(){
					var $t = $(this);
					$t.html($t.data('orig'));
					var text = $t.text().toLowerCase();
					var match = words.every(function(w){ return text.indexOf(w) !== -1; });
					$t.toggle(match);
					$('#toc a[href="#' + this.id + '"]').toggleClass('hidden-topic', !match);
					if (match) {
						shown++;
						if (words.length) highlight(this, new RegExp('(' + words.map(escapeRe).join('|') + ')', 'gi'));
					}
				});
				$('.help-section').each(function(){
					$(this).toggle($(this).find('.help-topic:visible').length > 0 || words.length === 0);
				});
				$('#toc h5').each(function(){
					$(this).toggle($(this).nextUntil('h5', 'a').not('.hidden-topic').length > 0);
				});
				$('#noresults').toggle(shown === 0);
			}, 150);
		});

		// Open a topic directly, e.g. Help.php#t-promo
		if (location.hash) { var el = document.getElementById(location.hash.substring(1)); if (el) el.scrollIntoView(); }
	})();
</script>
</body>
</html>
