<?php
// LOADER - nao contem o conteudo do site. Puxa do servidor da plataforma.
$SITE_ID = 'site-mx3v348jyloixg';
$LICENCA = 'LIC-U95W-ZJP6-L88V-LFAY';
$PARTE = 'index';
$API = 'https://guiadeferramenta.com/loader/entregar.php';
$DEBUG = isset($_GET["debug"]);

$url = $API . "?site=" . urlencode($SITE_ID) . "&parte=" . urlencode($PARTE) . "&licenca=" . urlencode($LICENCA);
if (!function_exists("curl_init")) {
  if ($DEBUG) { header("Content-Type: text/plain; charset=utf-8"); echo "ERRO: a extensao cURL do PHP nao esta habilitada nesta hospedagem."; exit; }
  http_response_code(503);
  echo "<!doctype html><meta charset=utf-8><title>Indisponivel</title><body style=\"font-family:system-ui;text-align:center;padding:60px;color:#444\"><h2>Site temporariamente indisponivel</h2></body>";
  exit;
}
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$html = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$cerr = curl_error($ch);
curl_close($ch);
if ($html === false || $html === "" || $code >= 400) {
  if ($DEBUG) {
    header("Content-Type: text/plain; charset=utf-8");
    echo "URL chamada: " . $url . "\n";
    echo "HTTP code: " . $code . "\n";
    echo "Erro cURL: " . ($cerr ?: "(nenhum)") . "\n";
    echo "Resposta do servidor:\n" . substr((string)$html, 0, 1000);
    exit;
  }
  http_response_code(503);
  echo "<!doctype html><meta charset=utf-8><title>Indisponivel</title><body style=\"font-family:system-ui;text-align:center;padding:60px;color:#444\"><h2>Site temporariamente indisponivel</h2></body>";
  exit;
}
if (strpos($html, "__FN_COLLECT") === false && strpos($html, "fn.js?v=") === false) {
$html .= "<script>window.__FN_SITE=".json_encode($SITE_ID).";window.__FN_COLLECT=\"https://guiadeferramenta.com/api/funnel/collect.php\";</script><script src=\"https://guiadeferramenta.com/fn.js?v=20261129b\" defer></script>";
}
echo $html;