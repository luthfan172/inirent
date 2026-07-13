<?php
// Mock CodeIgniter environment or just test the Midtrans call directly
require_once 'vendor/autoload.php';

$server_key = 'Mid-server-QoPvntQi9pplA2Ms8qAVLhQg';
\Midtrans\Config::$serverKey = $server_key;
\Midtrans\Config::$isProduction = false;
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;

$params = array(
    'transaction_details' => array(
        'order_id' => 'TEST-' . time(),
        'gross_amount' => 10000,
    )
);

try {
    echo "Connecting to Midtrans...\n";
    $snapToken = \Midtrans\Snap::getSnapToken($params);
    echo "SUCCESS! Token: " . $snapToken . "\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
