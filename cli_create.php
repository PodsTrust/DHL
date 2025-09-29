// cli_create.php
<?php
require __DIR__.'/vendor/autoload.php';
if (class_exists(\Dotenv\Dotenv::class)) { \Dotenv\Dotenv::createImmutable(__DIR__)->load(); }

use App\DhlXml;

$o = [
  'date' => date('Y-m-d'),
  'orderRef' => 'TEST-'.time(),
  'product' => ['code' => getenv('DHL_PRODUCT_CODE') ?: 'N'],
  'from' => [
    'company'=>'Test Shipper','name'=>'Tester',
    'address1'=>'Auezov St 1','city'=>'Almaty','zip'=>'050000','country'=>'KZ','phone'=>'+77010000000'
  ],
  'to' => [
    'company'=>'Test Receiver','name'=>'Receiver',
    'address1'=>'Abai Ave 10','city'=>'Almaty','zip'=>'050000','country'=>'KZ','phone'=>'+77010000001'
  ],
  'package' => ['w'=>0.5,'l'=>10,'h'=>10,'d'=>10],
  'contents' => getenv('DHL_CONTENTS') ?: 'DOCUMENTS',
];

$svc = new DhlXml();

try {
  $r = $svc->createShipment($o);
  echo "AWB: {$r['awb']}\n";
  file_put_contents('label.pdf', base64_decode($r['labelBase64'] ?? ''));
  echo "Label saved: label.pdf\n";
} catch (\Throwable $e) {
  fwrite(STDERR, "ERR: ".$e->getMessage()."\n");
}
