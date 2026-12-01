<?php
// ============================================================
// TikTok Events API (Server-Side) - Multi-Pixel
// Envia eventos de conversao para 1 ou mais Pixels do TikTok
// cadastrados em tiktok_pixels.json (gerenciado pelo painel
// credenciais.php).
// ============================================================

function tiktok_pixels_load() {
    $f = __DIR__ . '/tiktok_pixels.json';
    if (!file_exists($f)) return array();
    $j = json_decode(file_get_contents($f), true);
    return is_array($j) ? $j : array();
}

function tiktok_pixels_save($list) {
    return @file_put_contents(__DIR__ . '/tiktok_pixels.json', json_encode($list, JSON_PRETTY_PRINT));
}

// Monta a URL de origem do evento (event_source_url / context.page.url).
// E essa URL que o TikTok usa para ATRIBUIR a conversao a um site.
function tiktok_real_source_url() {
    // PRIORIDADE 1: Landing Page Original (Presell/White) definida ao vivo em
    // credenciais.php (presell_ativo.json). Assim a venda feita no checkout.php
    // deste site e reportada como conversao do site da presell/white.
    $pf = __DIR__ . '/presell_ativo.json';
    if (file_exists($pf)) { $pj = json_decode(file_get_contents($pf), true); if (is_array($pj) && !empty($pj['presellUrl'])) return $pj['presellUrl']; }
    $custom_url = '';
    if (!empty($custom_url)) return $custom_url;
    if (!empty($_SERVER['HTTP_REFERER'])) return $_SERVER['HTTP_REFERER'];
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $scheme . '://' . (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '') . (isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '');
}

// Envia um evento para um unico Pixel/Access Token.
function tiktok_send_event($pixelId, $accessToken, $eventName, $customer, $props, $eventId = null) {
    if (!$pixelId || !$accessToken) return array('success' => false, 'error' => 'pixel_id ou access_token ausente');
    $email = strtolower(trim(isset($customer['email']) ? $customer['email'] : ''));
    $phone = preg_replace('/\D/', '', isset($customer['phone']) ? $customer['phone'] : '');
    $ttclid = isset($customer['ttclid']) ? $customer['ttclid'] : '';
    $ttp = isset($customer['ttp']) ? $customer['ttp'] : '';
    $sourceUrl = tiktok_real_source_url();
    $ttData = array(
        'pixel_code' => $pixelId,
        'event' => $eventName ? $eventName : 'CompletePayment',
        'event_id' => $eventId ? $eventId : uniqid('tt_'),
        'timestamp' => date('c'),
        'context' => array(
            'page' => array('url' => $sourceUrl),
            'user' => array(
                'email' => $email !== '' ? hash('sha256', $email) : '',
                'phone' => $phone !== '' ? hash('sha256', $phone) : '',
                'client_ip' => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '',
                'user_agent' => isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '',
            ),
        ),
        'properties' => array(
            'value' => (float)(isset($props['value']) ? $props['value'] : 0),
            'currency' => isset($props['currency']) ? $props['currency'] : 'BRL',
            'contents' => array(array(
                'content_id' => isset($props['content_id']) ? $props['content_id'] : 'sku_1',
                'content_type' => 'product',
                'quantity' => (int)(isset($props['quantity']) ? $props['quantity'] : 1),
            )),
        ),
    );
    if ($ttclid !== '') $ttData['context']['user']['ttclid'] = $ttclid;
    if ($ttp !== '') $ttData['context']['user']['ttp'] = $ttp;
    $ch = curl_init('https://business-api.tiktok.com/open_api/v1.3/pixel/track/');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($ttData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Access-Token: ' . $accessToken, 'Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 4);
    $resp = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    return array('success' => !$err, 'response' => $resp, 'error' => $err ? $err : null, 'pixel_id' => $pixelId, 'event_source_url' => $sourceUrl);
}

// Envia o evento para todos os pixels cadastrados (ou apenas os informados em $onlyIds).
function tiktok_send_to_all($eventName, $customer, $props, $onlyIds = null) {
    $pixels = tiktok_pixels_load();
    $results = array();
    foreach ($pixels as $p) {
        if ($onlyIds && !in_array($p['pixel_id'], $onlyIds)) continue;
        $results[] = tiktok_send_event($p['pixel_id'], $p['access_token'], $eventName, $customer, $props);
    }
    return $results;
}

// So processa a requisicao HTTP quando este arquivo e acessado diretamente
if (basename($_SERVER['SCRIPT_FILENAME']) === basename(__FILE__) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $raw = file_get_contents('php://input');
    $input = json_decode($raw, true);
    if (!is_array($input)) $input = $_POST;
    $eventName = isset($input['event']) ? $input['event'] : 'CompletePayment';
    $customer = isset($input['customer']) ? $input['customer'] : array();
    $props = isset($input['properties']) ? $input['properties'] : $input;
    $onlyIds = (isset($input['pixel_ids']) && is_array($input['pixel_ids'])) ? $input['pixel_ids'] : null;
    $results = tiktok_send_to_all($eventName, $customer, $props, $onlyIds);
    echo json_encode(array('success' => true, 'results' => $results));
    exit;
}
