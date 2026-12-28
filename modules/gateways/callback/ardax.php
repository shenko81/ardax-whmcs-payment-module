<?php
require_once __DIR__ . '/../../../init.php';
require_once __DIR__ . '/../../../includes/gatewayfunctions.php';
require_once __DIR__ . '/../../../includes/invoicefunctions.php';
use WHMCS\Database\Capsule;

$_v3 = "ardax";
$_v4 = getGatewayVariables($_v3);
if (!$_v4['type']) {
    die("Module Not Activated");
}
$_v6 = intval($_POST['invoice_id']);
$_v9 = $_POST['trans_id'] ?? '';
$_v8 = $_POST['amount'] ?? '';
$_v7 = $_POST['status'] ?? '';
$_v1 = $_POST['api_key'] ?? '';
if (empty($_v4['api_key']) || !hash_equals((string)$_v4['api_key'], (string)$_v1)) {
    die("Unauthorized Access");
}
$_v6 = checkCbInvoiceID($_v6, $_v4['name']);
checkCbTransID($_v9);

if ($_v7 == "success") {
    $_v5 = Capsule::table('tblinvoices')->where('id', $_v6)->first();
    
    if (!$_v5) {
        die("Invoice Not Found");
    }
    $_v0 = $_v5->total;
    addInvoicePayment(
        $_v6,
        $_v9,
        $_v0,
        0,
        $_v3
    );
    try {
        Capsule::table('tblaccounts')->where('transid', $_v9)->update([
            'description' => "Paid via ARDAX Gateway - Token Amount: " . $_v8 . " ARDAX"
        ]);
    } catch (\Exception $_v2) {
    }
    
    logTransaction($_v4['name'], $_POST, "Successful");
    echo "success";
} else {
    logTransaction($_v4['name'], $_POST, "Unsuccessful");
    echo "declined";
}
?>