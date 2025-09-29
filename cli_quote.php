<?php
require __DIR__ . '/bootstrap.php';

use App\DhlXml;

$dhl = new DhlXml();

$resp = $dhl->quote([
  'fromZip'  => '050000',
  'fromCity' => 'Almaty',
  'toZip'    => '050000',
  'toCity'   => 'Almaty',
  'date'     => date('Y-m-d', strtotime('+1 day')),
  'weight'   => 1.0
]);

echo $resp->asXML(), PHP_EOL;
