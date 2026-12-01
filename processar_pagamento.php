<?php
// ============================================================================
// DADOS DO CLIENTE: o checkout envia exatamente o que o cliente digitou.
// Nada e gerado nem substituido aqui. Se algum dado estiver invalido, a venda e
// recusada com uma mensagem clara para o cliente corrigir.
// ============================================================================
if (!function_exists('cli_validar')) {
    function cli_ascii($s) {
        $s = (string)$s;
        if (function_exists('mb_check_encoding') && !mb_check_encoding($s, 'UTF-8')) { $s = mb_convert_encoding($s, 'UTF-8', 'ISO-8859-1'); }
        $map = array('á'=>'a','à'=>'a','ã'=>'a','â'=>'a','ä'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','í'=>'i','ì'=>'i','î'=>'i','ï'=>'i','ó'=>'o','ò'=>'o','õ'=>'o','ô'=>'o','ö'=>'o','ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c','ñ'=>'n','Á'=>'A','À'=>'A','Ã'=>'A','Â'=>'A','Ä'=>'A','É'=>'E','È'=>'E','Ê'=>'E','Ë'=>'E','Í'=>'I','Ì'=>'I','Î'=>'I','Ï'=>'I','Ó'=>'O','Ò'=>'O','Õ'=>'O','Ô'=>'O','Ö'=>'O','Ú'=>'U','Ù'=>'U','Û'=>'U','Ü'=>'U','Ç'=>'C','Ñ'=>'N');
        return preg_replace('/[^\x20-\x7E]/', '', strtr($s, $map));
    }
    function cli_cpf_valido($d) {
        if (!preg_match('/^\d{11}$/', $d) || preg_match('/^(\d)\1{10}$/', $d)) return false;
        for ($t = 9; $t < 11; $t++) {
            $s = 0; for ($i = 0; $i < $t; $i++) $s += (int)$d[$i] * ($t + 1 - $i);
            $r = ($s * 10) % 11; if ($r === 10) $r = 0;
            if ($r !== (int)$d[$t]) return false;
        }
        return true;
    }
    // Valida e normaliza os dados do cliente. Retorna '' se estiver tudo certo ou a mensagem do problema.
    function cli_validar(&$in) {
        if (!is_array($in)) return 'Sem dados';
        $c = (isset($in['customer']) && is_array($in['customer'])) ? $in['customer'] : array();
        $nome = trim(preg_replace('/\s+/', ' ', cli_ascii(isset($c['name']) ? $c['name'] : '')));
        $nome = trim(substr($nome, 0, 60));
        if (strlen($nome) < 5 || strpos($nome, ' ') === false || preg_match('/[^A-Za-z \'.-]/', $nome)) return 'Informe seu nome completo (nome e sobrenome).';
        $email = strtolower(trim(isset($c['email']) ? (string)$c['email'] : ''));
        if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) return 'Informe um e-mail valido.';
        $tel = ltrim(preg_replace('/\D/', '', isset($c['phone']) ? (string)$c['phone'] : ''), '0');
        if (strlen($tel) > 11 && substr($tel, 0, 2) === '55') $tel = substr($tel, 2);
        if ((strlen($tel) !== 10 && strlen($tel) !== 11) || (int)substr($tel, 0, 2) < 11 || (strlen($tel) === 11 && $tel[2] !== '9') || preg_match('/^(\d)\1+$/', $tel)) return 'Informe um telefone valido com DDD.';
        $cpfBruto = isset($in['cpf']) ? $in['cpf'] : (isset($c['cpf']) ? $c['cpf'] : (isset($c['document']) && is_string($c['document']) ? $c['document'] : ''));
        $cpf = preg_replace('/\D/', '', (string)$cpfBruto);
        if (!cli_cpf_valido($cpf)) return 'CPF invalido. Confira os numeros digitados.';
        $c['name'] = $nome; $c['email'] = $email; $c['phone'] = $tel;
        if (isset($c['cpf'])) $c['cpf'] = $cpf;
        if (isset($c['document']) && is_string($c['document'])) $c['document'] = $cpf;
        $in['customer'] = $c; $in['cpf'] = $cpf;
        if (isset($in['amount']) && is_string($in['amount'])) $in['amount'] = (float)str_replace(',', '.', $in['amount']);
        return '';
    }
}
error_reporting(0);
ini_set('display_errors', 0);
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
ob_start();

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$apiToken = ''; // O token FastSoft é o segredo
$publicKey = 'x'; // Usado como placeholder para Basic Auth x:token

if (empty($apiToken)) { 
    ob_end_clean(); 
    echo json_encode(['success'=>false, 'message'=>'Erro: API Token FastSoft não configurado.']); 
    exit; 
}


$input = json_decode(file_get_contents('php://input'), true);
if (!$input) { ob_end_clean(); echo json_encode(['success'=>false, 'message'=>'Sem dados']); exit; }

// ============================================================================
// Confere os dados digitados pelo cliente (nome, e-mail, telefone e CPF). Nada e
// gerado nem trocado: se algo estiver invalido, recusa e avisa o cliente.
// ============================================================================
$cliErro = cli_validar($input);
if ($cliErro !== '') { if (ob_get_level() > 0) ob_end_clean(); echo json_encode(array('success' => false, 'message' => $cliErro)); exit; }

$amount = (int)round(($input['amount'] ?? 0) * 100);

// Dados do cliente: exatamente os digitados no checkout (ja validados acima)
$cpf = $input['cpf'];
$name = $input['customer']['name'];
$email = $input['customer']['email'];
$phone = $input['customer']['phone'];

$clickId = $input['click_id'] ?? '';

// FastSoft utiliza o valor em centavos
$payload = [
    'amount' => $amount, 
    'paymentMethod' => 'pix',
    'customer' => [
        'name' => $name, 
        'email' => $email, 
        'phone' => $phone, 
        'document' => ['type' => 'cpf', 'number' => $cpf]
    ],
    // Adicione o click_id para rastreamento, se o FastSoft suportar metadados
    'metadata' => ['checkout_source' => 'loja_editor', 'click_id' => $clickId] 
];

$url = 'https://api.fastsoftbrasil.com/v1/transactions';
// Cria o header Basic Auth com "x:TOKEN" e codifica em base64
$auth = base64_encode("{$publicKey}:{$apiToken}"); 

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json', 
    'Authorization: Basic ' . $auth // <-- Uso do Basic Auth
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$result = curl_exec($ch);
curl_close($ch);

$res = json_decode($result, true);
// O código PIX (chave copia e cola) e a imagem devem vir da resposta da API
$pixCode = $res['pix']['qrcode_emv'] ?? null; 

ob_end_clean();

if ($pixCode) {
    // URL do QR Code, se não vier, geramos uma padrão
    $qrImage = $res['pix']['qrcode_url'] ?? 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($pixCode);
    
        // TIKTOK EVENTS API (multi-pixel)
        if (isset($pixCode) && file_exists(__DIR__ . '/enviar_evento_tiktok.php')) {
            require_once __DIR__ . '/enviar_evento_tiktok.php';
            // ttclid/ttp: identificadores de clique do TikTok, propagados pelo frontend
            // quando o clique no anuncio ocorreu em outro dominio (Presell/Advertorial)
            // e o usuario foi redirecionado até este checkout. Usados apenas para
            // recuperar a atribuicao da campanha em context.user. O event_source_url
            // e calculado no arquivo enviar_evento_tiktok.php: usa a Landing Page
            // Original (Presell/White) de presell_ativo.json quando definida, senao
            // cai para a URL real deste checkout. Nunca aceita valor vindo do cliente.
            $ttclidIn = isset($input['ttclid']) ? $input['ttclid'] : '';
            $ttpIn = isset($input['ttp']) ? $input['ttp'] : '';
            tiktok_send_to_all('CompletePayment', ['email' => $email, 'phone' => $phone, 'ttclid' => $ttclidIn, 'ttp' => $ttpIn], ['value' => $amount / 100, 'currency' => 'BRL', 'content_id' => 'sku_1', 'quantity' => 1]);
        }
    
 echo json_encode(['success'=>true, 'pix_code'=>$pixCode, 'qr_image'=>$qrImage]);
} else {
    echo json_encode(['success'=>false, 'message'=>'Erro FastSoft', 'api_response'=>$res]);
}
?>