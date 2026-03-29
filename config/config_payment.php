<?php
require_once "vendor/autoload.php";
use Omnipay\Omnipay;

define('CLIENT_ID', 'AQV8tp-xvBSW0tyzQjqS-vjfbllgHVeoKCYEg3_T9s_unx35znyon4Kl19jmfGpTr90wasYmp_F0kBHi');
define('CLIENT_SECRET', 'EJQoEv-Mvu_Ae5WtNbpI4a_M-ZuutwrMPZQVFTKNnVkmTXLwX71rMCXdgAP-uBhRWwRrre3I4SPJZkHF');

define('PAYPAL_RETURN_URL', BASE_URL. 'paypal_success.php');
define('PAYPAL_CANCEL_URL', BASE_URL. 'paypal_cancel.php');
define('PAYPAL_CURRENCY', 'USD'); // set your currency here

$gateway = Omnipay :: create('PayPal_Rest');
$gateway->setClientId(CLIENT_ID);
$gateway->setSecret(CLIENT_SECRET);
$gateway->setTestMode(true); //set it to 'false' when go live