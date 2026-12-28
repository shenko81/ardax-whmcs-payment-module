# ARDAX WHMCS Payment Module

Official ARDAX payment gateway module for WHMCS. Accept payments with **ARDAX Crypto** on your WHMCS invoices — live ARDAX pricing, automatic invoice closing after payment, and a payment box that automatically matches your WHMCS theme.

- **Version:** 1.0
- **Compatibility:** WHMCS 8.1 – 9.1
- **Network:** BNB Smart Chain (BSC / BEP-20), 18 decimals
- **ARDAX contract:** `0xA14D4F7bE814E1F267d3e8AB6190d357FeEEcBEb`
- **Module page & updates:** https://www.ardax.net/whmcs/

## Download

- Ready-to-install package: [`ardax-whmcs-module-v1.0.zip`](ardax-whmcs-module-v1.0.zip) (also available from https://www.ardax.net/whmcs/)
- SHA-256 of the v1.0 package: `85be2ececfac998681e92fc02acab1a849dcb6c2d329e9c81a64e5423da1f9fb`

## What this module does

- Calculates the exact ARDAX amount from the live ARDAX price at invoice time.
- Shows a theme-compatible payment box at checkout and on the invoice page.
- Includes copy buttons for the amount, payment address and ARDAX contract.
- Includes an "Add ARDAX to Wallet" button for MetaMask and Trust Wallet.
- Detects the BSC payment automatically and marks the WHMCS invoice as paid.
- When an order or invoice is cancelled or deleted in WHMCS, the pending ARDAX payment record is removed automatically as well.
- Your API key stays server-side and is never shown to your customers.
- The module version is visible in the WHMCS admin panel.

## Requirements

- WHMCS 8.1 – 9.1
- A free ARDAX API key (see step 3 below)
- Your system wallet address (BSC / BEP-20) that will receive payments

## Installation

1. Download and extract `ardax-whmcs-module-v1.0.zip`.
2. Upload **both** folders from the ZIP into your WHMCS installation folder, keeping the folder structure:
   - `modules` (files go to `modules/gateways/`)
   - `includes` (the cleanup hook goes to `includes/hooks/`)

   If you upload only `modules`, payments still work, but cancelled orders will leave pending payment records behind.
3. Create your free API key: open https://www.ardax.net/whmcs/ and click **Create Free API Key**, or go directly to https://www.ardax.net/api_manage.php
4. In WHMCS admin, go to **System Settings → Payment Gateways** and activate **ARDAX Token Gateway**.
5. Enter your API key and your system wallet address, then save. A correct API key shows a green "verified" indicator; a wrong API key shows a red warning.
6. Done. Your customers can now pay their invoices with ARDAX Crypto.

See [`INSTALL.txt`](INSTALL.txt) for the full installation guide included in the package.

## How customers pay

1. The customer chooses ARDAX at checkout or on the invoice page.
2. The module shows the exact ARDAX amount and the payment address.
3. The customer sends the exact amount from any BSC wallet where the ARDAX contract is added (MetaMask, Trust Wallet, or any other wallet).
4. When the payment arrives, the invoice is marked as paid automatically and the service activates as usual. No manual checking is needed.

## Updating

Upload the new `modules` and `includes` folders over the old ones. Your settings and API key are preserved; you do not need to deactivate the module. The new version number appears in the admin panel under "Module Version".

## Support

- Telegram: https://t.me/ardaxchat
- Module page and updates: https://www.ardax.net/whmcs/

> Note: Cryptocurrency payments involve risk. Please make sure you understand how ARDAX Crypto payments work before accepting them.
