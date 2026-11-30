<?php
// Anonymer Zähler: wie oft wurde eine Tour geplant. Es werden keine personenbezogenen Daten gespeichert.
date_default_timezone_set('Europe/Berlin');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$f = __DIR__ . '/zaehler.json';
$d = ['routes' => 0, 'heute' => 0, 'tag' => date('Y-m-d')];
$fh = @fopen($f, 'c+');
if (!$fh) { echo json_encode(['routes' => 0, 'heute' => 0]); exit; }
flock($fh, LOCK_EX);
$raw = stream_get_contents($fh);
if ($raw) { $j = json_decode($raw, true); if (is_array($j)) $d = array_merge($d, $j); }
if ($d['tag'] !== date('Y-m-d')) { $d['tag'] = date('Y-m-d'); $d['heute'] = 0; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'thekenschaaf') {
  $d['routes'] = (int)$d['routes'] + 1;
  $d['heute'] = (int)$d['heute'] + 1;
  ftruncate($fh, 0); rewind($fh); fwrite($fh, json_encode($d)); fflush($fh);
}
flock($fh, LOCK_UN); fclose($fh);
echo json_encode(['routes' => (int)$d['routes'], 'heute' => (int)$d['heute']]);
