<?php

if (!defined("WHMCS")) { die("This file cannot be accessed directly"); }

function ardax_MetaData() {
    return array(
        'DisplayName' => 'ARDAX Token Payment',
        'APIVersion' => '1.0'
    );
}

function ardax_config() {
    return array(
        'FriendlyName' => array('Type' => 'System', 'Value' => 'ARDAX Token Gateway'),
        'api_key' => array('FriendlyName' => 'System API Key', 'Type' => 'password', 'Size' => '50', 'Description' => 'Enter your ARDAX API key. No key yet? Create one at <a href="' . base64_decode('aHR0cHM6Ly93d3cuYXJkYXgubmV0L2FwaV9tYW5hZ2UucGhw') . '" target="_blank">Create API Key</a>'),
        'system_wallet' => array('FriendlyName' => 'System Wallet Address', 'Type' => 'text', 'Size' => '50'),
        'module_version' => array('FriendlyName' => 'Module Version', 'Type' => 'System', 'Value' => 'v1.0 (WHMCS 8.1 - 9.1 uyumlu) - Guncellemeler: ardax.net/whmcs'),
    );
}

function _g1x($_v0) {
    $_v20 = trim((string)$_v0);
    if ($_v20 === '' || preg_match('/^[\*\•]+$/u', $_v20)) {
        return false;
    }

    $_v28 = base64_decode('aHR0cHM6Ly93d3cuYXJkYXgubmV0L2FwaS92YWxpZGF0ZS5waHA=');
    $_v3 = curl_init($_v28);
    curl_setopt($_v3, CURLOPT_POST, 1);
    curl_setopt($_v3, CURLOPT_POSTFIELDS, "api_key=" . urlencode($_v20));
    curl_setopt($_v3, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($_v3, CURLOPT_TIMEOUT, 8);
    curl_setopt($_v3, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($_v3, CURLOPT_SSL_VERIFYHOST, 2);
    $_v25 = curl_exec($_v3);
    $_v5 = curl_error($_v3);
    curl_close($_v3);

    if ($_v5 || !$_v25) {
        return false;
    }

    $_v4 = preg_replace('/^\xEF\xBB\xBF/', '', trim((string)$_v25));
    $_v26 = json_decode($_v4, true);

    return (is_array($_v26) && ($_v26['status'] ?? '') === 'success');
}

function _g0x() {
    if (!function_exists('getGatewayVariables') && defined('ROOTDIR')) {
        $_v10 = ROOTDIR . '/includes/gatewayfunctions.php';
        if (file_exists($_v10)) {
            require_once $_v10;
        }
    }

    if (function_exists('getGatewayVariables')) {
        try {
            $_v30 = getGatewayVariables('ardax');
            if (!empty($_v30['api_key'])) {
                return trim((string)$_v30['api_key']);
            }
        } catch (\Exception $_v8) {
        }
    }

    return '';
}

function ardax_link($_v21) {
    if (!_g1x($_v21['api_key'] ?? '')) {
        return '<div style="color:red; font-weight:bold; padding:20px; border:1px solid red; text-align:center;">ERROR: Invalid ARDAX API key. Please check your admin gateway configuration.</div>';
    }

    $_v16 = floatval($_v21['amount']);
    $_v6 = strtoupper($_v21['currency']);
    $_v31 = trim($_v21['system_wallet']);
    $_v17 = intval($_v21['invoiceid']);
    $_v1 = $_v21['api_key'];
    $_v2 = rtrim($_v21['systemurl'], '/') . '/modules/gateways/callback/ardax.php';
    $_v27 = 0;
    $_v3 = curl_init(base64_decode('aHR0cHM6Ly93d3cuYXJkYXgubmV0L2FwaS9wcmljZS5waHA='));
    curl_setopt_array($_v3, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8, CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2]);
    $_v24 = curl_exec($_v3); curl_close($_v3);
    $_v23 = json_decode((string)$_v24, true);
    if (is_array($_v23)) $_v27 = (float)($_v23['price_usd'] ?? 0);
    if ($_v27 <= 0) {
        return '<div style="color:red; font-weight:bold; padding:20px; border:1px solid red; text-align:center;">ARDAX price is temporarily unavailable. Please try again in a minute.</div>';
    }

    $_v29 = $_v16;
    if ($_v6 === 'EUR') $_v29 = $_v16 * 1.085;
    elseif ($_v6 === 'BGN') $_v29 = $_v16 * 0.555;
    elseif ($_v6 === 'TRY') $_v29 = $_v16 * 0.031;

    $_v9 = number_format($_v29 / $_v27, 18, '.', '');
    $_v3 = curl_init(base64_decode('aHR0cHM6Ly93d3cuYXJkYXgubmV0L2FwaS9hZGRfcGF5bWVudC5waHA='));
    curl_setopt_array($_v3, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'invoice_id' => $_v17,
            'wallet_address' => strtolower($_v31),
            'amount' => $_v9,
            'api_key' => $_v1,
            'callback_url' => $_v2,
        ]),
        CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8,
        CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2,
    ]);
    curl_exec($_v3); curl_close($_v3);

    return '
    <div class="panel panel-default" style="max-width:460px;margin:auto;border-radius:14px;overflow:hidden;text-align:center;font-family:inherit;">
        <div class="panel-body" style="padding:24px 20px;">
            <img src="' . base64_decode('aHR0cHM6Ly93d3cuYXJkYXgubmV0L2xvZ28vYXJkYXhfbG9nby5wbmc=') . '" alt="ARDAX" style="max-width:100px;height:auto;margin-bottom:8px;">
            <h4 style="margin:0;font-weight:700;">ARDAX Payment Gateway</h4>
            <span class="label label-success" style="display:inline-block;margin:10px 0 4px;">● BSC (BEP-20) • 18 DECIMALS</span>
            <p class="text-muted" style="margin:8px 0;font-size:13px;">Invoice Amount: <strong>' . number_format($_v16, 2, '.', ',') . ' ' . $_v6 . '</strong></p>
            <hr>
            <p class="text-muted" style="margin:0 0 4px;font-size:12px;text-transform:uppercase;letter-spacing:.6px;">Amount to Pay</p>
            <p style="font-size:16px;font-weight:700;margin:0 0 10px;word-break:break-all;font-family:monospace;">' . $_v9 . ' ARDAX</p>
            <input type="text" id="rawArdaxAmount" value="' . $_v9 . '" readonly style="position:absolute;left:-9999px;">
            <button type="button" onclick="copyAmount()" class="btn btn-warning btn-sm">Copy Amount</button>
            <p class="text-muted" style="margin:16px 0 6px;font-size:12px;">Send the exact amount to this address:</p>
            <input type="text" value="' . htmlspecialchars($_v31, ENT_QUOTES) . '" id="walletAddr" readonly class="form-control" style="text-align:center;font-family:monospace;font-size:12.5px;">
            <div style="margin-top:12px;">
                <button type="button" onclick="copyWallet()" class="btn btn-default btn-sm">Copy Address</button>
            </div>
            <script>
            function copyWallet(){var c=document.getElementById("walletAddr");c.select();c.setSelectionRange(0,99999);document.execCommand("copy");alert("Wallet address successfully copied to clipboard!");}
            function copyAmount(){var c=document.getElementById("rawArdaxAmount");c.select();c.setSelectionRange(0,99999);document.execCommand("copy");alert("18-decimal pure amount copied successfully!");}
            </script>
            <hr>
            <p class="text-muted" style="font-size:12px;margin:0 0 6px;">ARDAX Contract (BSC / BEP-20):</p>
            <input type="text" value="0xA14D4F7bE814E1F267d3e8AB6190d357FeEEcBEb" id="ardaxContract" readonly class="form-control" style="text-align:center;font-family:monospace;font-size:12px;">
            <div style="margin-top:12px;">
                <button type="button" onclick="copyContract()" class="btn btn-default btn-sm">Copy Contract</button>
                <button type="button" onclick="addArdaxToWallet()" class="btn btn-warning btn-sm">Add ARDAX to Wallet</button>
            </div>
            <script>
            function copyContract(){var c=document.getElementById("ardaxContract");c.select();c.setSelectionRange(0,99999);document.execCommand("copy");alert("ARDAX contract copied!");}
            async function addArdaxToWallet(){
                var contract="0xA14D4F7bE814E1F267d3e8AB6190d357FeEEcBEb";
                var provider=null;
                if(window.ethereum){
                    if(window.ethereum.providers){provider=window.ethereum.providers.find(function(p){return p.isMetaMask;})||window.ethereum.providers[0];}
                    else{provider=window.ethereum;}
                }
                if(!provider && window.trustwallet){provider=window.trustwallet;}
                if(provider && provider.request){
                    try{
                        await provider.request({method:"wallet_switchEthereumChain",params:[{chainId:"0x38"}]});
                        await provider.request({method:"wallet_watchAsset",params:{type:"ERC20",options:{address:contract,symbol:"ARDAX",decimals:18,image:atob("aHR0cHM6Ly93d3cuYXJkYXgubmV0L2xvZ28vYXJkYXhfbG9nby5wbmc=")}}});
                        alert("ARDAX added to your wallet!");
                        return;
                    }catch(e){}
                }
                if(/Android|iPhone|iPad/i.test(navigator.userAgent)){
                    window.location.href=atob("aHR0cHM6Ly9saW5rLnRydXN0d2FsbGV0LmNvbS9hZGRfYXNzZXQ/YXNzZXQ9YzIwMDAwNzE0X3Q=")+contract;
                }else{
                    copyContract();
                    alert("No wallet extension found. The ARDAX contract was copied - add it manually in your wallet (BSC network, 18 decimals).");
                }
            }
            </script>
            <p class="text-muted" style="font-size:11px;margin-top:16px;line-height:1.5;">Payment is detected automatically and your invoice is marked paid. Support: t.me/ardaxchat</p>
        </div>
    </div>';
}
if (defined("WHMCS") && isset($_SERVER['SCRIPT_NAME']) && strpos($_SERVER['SCRIPT_NAME'], 'configgateways.php') !== false) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $_v22 = '';
        if (isset($_POST['field']['api_key'])) {
            $_v22 = trim((string)$_POST['field']['api_key']);
        } elseif (isset($_POST['api_key'])) {
            $_v22 = trim((string)$_POST['api_key']);
        }

        $_v18 = ($_v22 === '' || preg_match('/^[\*\•]+$/u', $_v22));

        if (isset($_POST['ardax_ajax_check']) && $_POST['ardax_ajax_check'] === '1') {
            while (ob_get_level() > 0) {
                @ob_end_clean();
            }
            header('Content-Type: application/json; charset=utf-8');
            $_v20 = !$_v18 ? $_v22 : _g0x();
            $_v19 = _g1x($_v20);
            $_SESSION['ardax_last_key_valid'] = $_v19 ? 1 : 0;
            echo json_encode([
                'valid' => $_v19,
                'message' => $_v19 ? 'ARDAX API key verified' : 'ARDAX API key invalid'
            ]);
            exit;
        }

        if (!$_v18) {
            $_SESSION['ardax_last_key_valid'] = _g1x($_v22) ? 1 : 0;
        }
    }

    add_hook('AdminAreaFooterOutput', 1, function($_v30) {
        if (isset($_SESSION['ardax_last_key_valid'])) {
            $_v15 = ((int)$_SESSION['ardax_last_key_valid'] === 1);
            unset($_SESSION['ardax_last_key_valid']);
        } else {
            $_v7 = _g0x();
            $_v15 = _g1x($_v7);
        }

        $_v14 = $_v15 ? 'ARDAX API key verified' : 'ARDAX API key invalid';
        $_v11 = $_v15 ? 'rgba(14, 203, 129, 0.15)' : 'rgba(246, 70, 93, 0.15)';
        $_v13 = $_v15 ? '#0ecb81' : '#f6465d';
        $_v12 = $_v15 ? '1px solid rgba(14, 203, 129, 0.5)' : '1px solid rgba(246, 70, 93, 0.5)';

        return <<<HTML
<script>
(function() {
    function initArdaxKeyChecker() {
        var keyInput = document.querySelector('input[name="field[api_key]"]');
        if (!keyInput) {
            var inputs = document.querySelectorAll('input[type="password"], input[type="text"]');
            for (var i = 0; i < inputs.length; i++) {
                var nm = inputs[i].getAttribute('name') || '';
                if (nm.indexOf('api_key') !== -1) {
                    keyInput = inputs[i];
                    break;
                }
            }
        }
        if (!keyInput || document.getElementById('ardaxKeyStatusBox')) return;

        var statusBox = document.createElement('div');
        statusBox.id = 'ardaxKeyStatusBox';
        statusBox.style.marginTop = '8px';
        statusBox.style.padding = '7px 12px';
        statusBox.style.borderRadius = '6px';
        statusBox.style.fontSize = '12.5px';
        statusBox.style.fontWeight = '700';
        statusBox.style.display = 'block';
        statusBox.textContent = '{$_v14}';
        statusBox.style.background = '{$_v11}';
        statusBox.style.color = '{$_v13}';
        statusBox.style.border = '{$_v12}';

        var checkBtn = document.createElement('button');
        checkBtn.type = 'button';
        checkBtn.textContent = 'Verify API Key';
        checkBtn.className = 'btn btn-xs btn-default';
        checkBtn.style.marginTop = '6px';
        checkBtn.style.fontWeight = '600';

        keyInput.parentNode.appendChild(checkBtn);
        keyInput.parentNode.appendChild(statusBox);

        function renderStatus(isValid, text) {
            statusBox.style.display = 'block';
            statusBox.textContent = text;
            if (isValid) {
                statusBox.style.background = 'rgba(14, 203, 129, 0.15)';
                statusBox.style.color = '#0ecb81';
                statusBox.style.border = '1px solid rgba(14, 203, 129, 0.5)';
            } else {
                statusBox.style.background = 'rgba(246, 70, 93, 0.15)';
                statusBox.style.color = '#f6465d';
                statusBox.style.border = '1px solid rgba(246, 70, 93, 0.5)';
            }
        }

        function verifyKey() {
            var val = (keyInput.value || '').trim();
            checkBtn.disabled = true;
            var origText = checkBtn.textContent;
            checkBtn.textContent = 'Checking...';

            var formData = new URLSearchParams();
            formData.append('ardax_ajax_check', '1');
            formData.append('api_key', val);

            fetch(window.location.href, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                var ok = !!(data && data.valid);
                renderStatus(ok, ok ? 'ARDAX API key verified' : 'ARDAX API key invalid');
            })
            .catch(function() {
                renderStatus(false, 'ARDAX API key invalid');
            })
            .finally(function() {
                checkBtn.disabled = false;
                checkBtn.textContent = origText;
            });
        }

        checkBtn.addEventListener('click', verifyKey);
        keyInput.addEventListener('change', verifyKey);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initArdaxKeyChecker);
    } else {
        initArdaxKeyChecker();
    }
})();
</script>
HTML;
    });
}
?>