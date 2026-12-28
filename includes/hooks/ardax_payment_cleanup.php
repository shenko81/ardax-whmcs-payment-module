<?php
use WHMCS\Database\Capsule;

function _a1x() {
    if (!function_exists('getGatewayVariables') && defined('ROOTDIR')) {
        $_v6 = ROOTDIR . '/includes/gatewayfunctions.php';
        if (file_exists($_v6)) {
            require_once $_v6;
        }
    }
    if (function_exists('getGatewayVariables')) {
        try {
            $_v10 = getGatewayVariables('ardax');
            if (!empty($_v10['api_key'])) {
                return trim((string)$_v10['api_key']);
            }
        } catch (Exception $_v5) {}
    }
    try {
        $_v9 = \WHMCS\Module\GatewaySetting::where('gateway', 'ardax')
            ->where('setting', 'api_key')->first();
        if ($_v9 && !empty($_v9->value)) {
            return trim((string)$_v9->value);
        }
    } catch (Exception $_v5) {}
    return '';
}

function _a0x($_v7) {
    $_v7 = (int)$_v7;
    if (!$_v7) return;
    try {
        $_v0 = _a1x();
        if ($_v0 === '') return;
        $_v2 = curl_init(base64_decode('aHR0cHM6Ly93d3cuYXJkYXgubmV0L2FwaS9jYW5jZWxfcGF5bWVudC5waHA='));
        curl_setopt_array($_v2, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query(['invoice_id' => $_v7, 'api_key' => $_v0]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        $_v8 = curl_exec($_v2);
        curl_close($_v2);
        if (function_exists('logActivity')) {
            $_v3 = json_decode((string)$_v8, true);
            $_v4 = is_array($_v3) && isset($_v3['deleted']) ? (int)$_v3['deleted'] : -1;
            logActivity('ARDAX pending payment cleanup: invoice ' . $_v7 . ', deleted ' . $_v4);
        }
    } catch (Exception $_v5) {}
}

add_hook('InvoiceCancelled', 1, function ($_v10) {
    _a0x($_v10['invoiceid'] ?? null);
});
foreach (['CancelOrder', 'DeleteOrder', 'CancelAndRefundOrder'] as $_v1) {
    add_hook($_v1, 1, function ($_v10) {
        try {
            $_v7 = Capsule::table('tblorders')->where('id', $_v10['orderid'] ?? 0)->value('invoiceid');
            _a0x($_v7);
        } catch (Exception $_v5) {}
    });
}
