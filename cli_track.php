<?php
declare(strict_types=1);

use App\DhlXml;
use App\StatusMap;
use App\RetailCrmClient;

require __DIR__ . '/vendor/autoload.php';
if (class_exists(\Dotenv\Dotenv::class)) {
    \Dotenv\Dotenv::createImmutable(__DIR__)->safeLoad();
}
function println(string $s): void { fwrite(STDOUT, $s.PHP_EOL); }

$crm = new RetailCrmClient();
$logger = class_exists('Logger') ? new \Logger(__DIR__.'/storage/logs/track.log') : null;
$orders = $crm->findOrdersWithAwb(50);

if (empty($orders)) {
    println('OK (no orders to track)');
    exit(0);
}

$dhl = new DhlXml();

foreach ($orders as $o) {
    $orderId = (int)($o['id'] ?? 0);
    $awb     = (string)($o['customFields']['awb'] ?? '');
    if ($orderId <= 0 || $awb === '') continue;

    try {
        $trk = null;
        $delays = [1,2,4];
        foreach ($delays as $i => $dly) {
            try {
                $trk = $dhl->trackAwb($awb);
                break;
            } catch (Throwable $e) {
                $msg = $e->getMessage();
                if (strpos($msg,' 5') !== false || stripos($msg,'network') !== false) {
                    $jitter = $dly * (0.8 + (mt_rand(0,200)/1000));
                    sleep((int)ceil($jitter));
                    if ($i === array_key_last($delays)) { throw $e; }
                    continue;
                }
                throw $e;
            }
        }
        $events = $trk['events'] ?? $trk['shipments'][0]['events'] ?? [];
        $last = end($events);
        if (!$last) continue;

        $code = (string)($last['statusCode'] ?? $last['code'] ?? '');
        $desc = (string)($last['description'] ?? $last['status'] ?? '');
        $crmStatus = StatusMap::crm($code, $desc);

        $crm->setOrderStatus($orderId, $crmStatus);

        // SMS WITH_COURIER first time (task 8)
        if ((getenv('ENABLE_SMS') ?: '0') === '1' && (strtoupper($code) === 'WC' || strtoupper($code) === 'WITH_COURIER')) {
            $stateDir = __DIR__ . '/storage/state';
            if (!is_dir($stateDir)) { @mkdir($stateDir, 0775, true); }
            $flagFile = $stateDir . '/' . $awb . '.json';
            $already = is_file($flagFile) ? json_decode((string)@file_get_contents($flagFile), true) : null;
            $sent = is_array($already) ? (bool)($already['sms_with_courier'] ?? false) : false;
            if (!$sent) {
                try {
                    $order = $crm->getOrder($orderId);
                    $phone = (string)($order['customer']['phones'][0]['number'] ?? ($order['phone'] ?? ''));
                    if ($phone !== '' && method_exists($crm, 'sendSms')) {
                        $crm->sendSms($phone, 'Ваш заказ передан курьеру DHL. Трек: '.$awb);
                        @file_put_contents($flagFile, json_encode(['sms_with_courier'=>true,'ts'=>time()]));
                        println('Order '.$orderId.': '.$awb.' => SMS WC sent to '.$phone);
                    }
                } catch (Throwable $e) {
                    if ($logger) { $logger->error('sms_send_error', ['orderId'=>$orderId,'awb'=>$awb,'err'=>$e->getMessage()]); }
                    println('Order '.$orderId.': '.$awb.' => SMS ERR '.$e->getMessage());
                }
            }
        }
        if ($logger) { $logger->info('track_status', ['orderId'=>$orderId,'awb'=>$awb,'status'=>$crmStatus]); }
        println("Order {$orderId}: {$awb} => {$crmStatus}");
    } catch (Throwable $e) {
        if ($logger) { $logger->error('track_error', ['orderId'=>$orderId,'awb'=>$awb,'err'=>$e->getMessage()]); }
        println("Order {$orderId}: {$awb} => ERR ".$e->getMessage());
    }
}
println('OK');
