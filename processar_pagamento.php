<?php
if (!function_exists('chk_ascii')) {
    function chk_ascii($s) {
        $s = (string)$s;
        if (function_exists('mb_check_encoding') && !mb_check_encoding($s, 'UTF-8')) { $s = mb_convert_encoding($s, 'UTF-8', 'ISO-8859-1'); }
        $map = array('á'=>'a','à'=>'a','ã'=>'a','â'=>'a','ä'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','í'=>'i','ì'=>'i','î'=>'i','ï'=>'i','ó'=>'o','ò'=>'o','õ'=>'o','ô'=>'o','ö'=>'o','ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c','ñ'=>'n','Á'=>'A','À'=>'A','Ã'=>'A','Â'=>'A','Ä'=>'A','É'=>'E','È'=>'E','Ê'=>'E','Ë'=>'E','Í'=>'I','Ì'=>'I','Î'=>'I','Ï'=>'I','Ó'=>'O','Ò'=>'O','Õ'=>'O','Ô'=>'O','Ö'=>'O','Ú'=>'U','Ù'=>'U','Û'=>'U','Ü'=>'U','Ç'=>'C','Ñ'=>'N');
        $s = strtr($s, $map);
        if (function_exists('iconv')) { $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s); if ($t !== false) $s = $t; }
        return preg_replace('/[^\x20-\x7E]/', '', $s);
    }
}
if (!function_exists('chk_cpf_ok')) {
    function chk_cpf_ok($d) {
        if (!preg_match('/^\d{11}$/', $d) || preg_match('/^(\d)\1{10}$/', $d)) return false;
        for ($t = 9; $t < 11; $t++) { $s = 0; for ($i = 0; $i < $t; $i++) $s += (int)$d[$i] * ($t + 1 - $i); $r = ($s * 10) % 11; if ($r === 10) $r = 0; if ($r !== (int)$d[$t]) return false; }
        return true;
    }
}
if (!function_exists('chk_cpf')) {
    function chk_cpf($v) {
        $d = preg_replace('/\D/', '', (string)$v);
        if (chk_cpf_ok($d)) return $d;
        $n = array(); for ($i = 0; $i < 9; $i++) $n[] = rand(0, 9);
        for ($t = 9; $t < 11; $t++) { $s = 0; for ($j = 0; $j < $t; $j++) $s += $n[$j] * ($t + 1 - $j); $r = ($s * 10) % 11; if ($r === 10) $r = 0; $n[] = $r; }
        return implode('', $n);
    }
}
if (!function_exists('chk_name')) {
    function chk_name($v) {
        $s = chk_ascii($v);
        $s = preg_replace('/[^A-Za-z ]+/', ' ', $s);
        $s = trim(preg_replace('/\s+/', ' ', $s));
        $s = trim(substr($s, 0, 60));
        if ($s === '') return 'Cliente Convidado';
        $s = ucwords(strtolower($s));
        if (strpos($s, ' ') === false) $s .= ' Silva';
        return $s;
    }
}
if (!function_exists('chk_email')) {
    function chk_email($v, $name) {
        $e = strtolower(chk_ascii($v));
        $e = preg_replace('/\s+/', '', $e);
        $e = preg_replace('/[^a-z0-9._%+@-]/', '', $e);
        if (strlen($e) <= 80 && preg_match('/^[a-z0-9._%+-]+@[a-z0-9-]+(\.[a-z0-9-]+)+$/', $e)) return $e;
        $base = substr(preg_replace('/[^a-z]/', '', strtolower((string)$name)), 0, 12);
        if ($base === '') $base = 'cliente';
        return $base . rand(100, 99999) . '@gmail.com';
    }
}
if (!function_exists('chk_phone')) {
    function chk_phone($v) {
        $d = ltrim(preg_replace('/\D/', '', (string)$v), '0');
        if (strlen($d) > 11 && substr($d, 0, 2) === '55') $d = substr($d, 2);
        if (strlen($d) > 11) $d = substr($d, 0, 11);
        if (strlen($d) === 10 && preg_match('/[6-9]/', $d[2])) $d = substr($d, 0, 2) . '9' . substr($d, 2);
        if (strlen($d) === 11 && (int)substr($d, 0, 2) >= 11 && $d[2] === '9' && !preg_match('/^(\d)\1{10}$/', $d)) return $d;
        return '11999999999';
    }
}
if (!function_exists('chk_sanitize_input')) {
    function chk_sanitize_input($in) {
        if (!is_array($in)) return $in;
        $c = (isset($in['customer']) && is_array($in['customer'])) ? $in['customer'] : array();
        $name = chk_name(isset($c['name']) ? $c['name'] : '');
        $c['name'] = $name;
        $c['email'] = chk_email(isset($c['email']) ? $c['email'] : '', $name);
        $c['phone'] = chk_phone(isset($c['phone']) ? $c['phone'] : '');
        $cpfRaw = isset($in['cpf']) ? $in['cpf'] : (isset($c['cpf']) ? $c['cpf'] : (isset($c['document']) && is_string($c['document']) ? $c['document'] : ''));
        $cpf = chk_cpf($cpfRaw);
        $in['cpf'] = $cpf;
        if (isset($c['cpf'])) $c['cpf'] = $cpf;
        if (isset($c['document']) && is_string($c['document'])) $c['document'] = $cpf;
        $in['customer'] = $c;
        if (isset($in['amount']) && is_string($in['amount'])) $in['amount'] = (float)str_replace(',', '.', $in['amount']);
        return $in;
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

function gerarCpfValido() {
    $n = []; for ($i = 0; $i < 9; $i++) $n[$i] = rand(0, 9);
    $d1 = 0; for ($i = 0; $i < 9; $i++) $d1 += $n[$i] * (10 - $i);
    $r1 = $d1 % 11; $d1 = ($r1 < 2) ? 0 : 11 - $r1;
    $d2 = 0; for ($i = 0; $i < 9; $i++) $d2 += $n[$i] * (11 - $i);
    $d2 += $d1 * 2; $r2 = $d2 % 11; $d2 = ($r2 < 2) ? 0 : 11 - $r2;
    return implode('', $n) . $d1 . $d2;
}

$input = chk_sanitize_input(json_decode(file_get_contents('php://input'), true));
if (!$input) { ob_end_clean(); echo json_encode(['success'=>false, 'message'=>'Sem dados']); exit; }

// ============================================================================
// MOTOR DE UNICIDADE: garante que nome, CPF e email enviados ao gateway sejam
// SEMPRE diferentes a cada venda. Cada cliente compra de um dispositivo
// diferente, entao o controle so pode ser feito aqui no servidor, que ve todas
// as vendas. Usa trava de arquivo (flock) para suportar compras simultaneas.
// A cobranca de taxa (email taxa@pagamento.com) e ignorada de proposito, para
// manter a mesma pessoa da compra original.
// ============================================================================
if (!function_exists('u_gerarCpf')) {
    function u_gerarCpf() {
        $n = array(); for ($i=0;$i<9;$i++){ $n[]=rand(0,9); }
        $d1=0; for($i=0;$i<9;$i++){ $d1+=$n[$i]*(10-$i);} $r1=$d1%11; $d1=($r1<2)?0:11-$r1; $n[]=$d1;
        $d2=0; for($i=0;$i<10;$i++){ $d2+=$n[$i]*(11-$i);} $r2=$d2%11; $d2=($r2<2)?0:11-$r2; $n[]=$d2;
        return implode('', $n);
    }
}
if (!function_exists('u_normNome')) {
    function u_normNome($nome){ $s=mb_strtolower(trim($nome),'UTF-8'); $s=preg_replace('/\s+/',' ',$s); $map=array('á'=>'a','à'=>'a','ã'=>'a','â'=>'a','é'=>'e','ê'=>'e','í'=>'i','ó'=>'o','ô'=>'o','õ'=>'o','ú'=>'u','ç'=>'c'); return strtr($s,$map); }
}
if (!function_exists('u_gerarNome')) {
    function u_gerarNome(){
        $p=array('Ana','Beatriz','Bruno','Camila','Carlos','Daniel','Diego','Eduarda','Eduardo','Felipe','Fernanda','Gabriel','Gabriela','Gustavo','Helena','Henrique','Igor','Isabela','Joao','Julia','Juliana','Larissa','Leonardo','Lucas','Marcos','Mariana','Matheus','Natalia','Otavio','Patricia','Paulo','Pedro','Rafael','Renata','Rodrigo','Sabrina','Thiago','Vanessa','Vinicius','Vitor','Yasmin','Amanda','Bianca','Caio','Debora','Fabio','Leticia','Murilo','Priscila','Rogerio');
        $s=array('Silva','Souza','Oliveira','Santos','Pereira','Lima','Costa','Rodrigues','Almeida','Nascimento','Carvalho','Gomes','Martins','Rocha','Ribeiro','Alves','Barbosa','Ferreira','Araujo','Mendes','Carneiro','Cardoso','Teixeira','Cavalcanti','Dias','Freitas','Moreira','Nunes','Pinto','Ramos','Vieira','Monteiro','Batista','Barros','Fernandes','Machado','Lopes','Azevedo');
        $a=$s[rand(0,count($s)-1)]; do { $b=$s[rand(0,count($s)-1)]; } while($b===$a);
        return $p[rand(0,count($p)-1)].' '.$a.' '.$b;
    }
}
$u_name = isset($input['customer']['name']) ? trim($input['customer']['name']) : '';
$u_email = isset($input['customer']['email']) ? trim($input['customer']['email']) : '';
$u_cpf = preg_replace('/\D/','', isset($input['cpf']) ? $input['cpf'] : '');
if (mb_strtolower($u_email) !== 'taxa@pagamento.com') {
    $u_fp = fopen(__DIR__ . '/used_customers.json', 'c+');
    if ($u_fp !== false && flock($u_fp, LOCK_EX)) {
        $u_db = json_decode(stream_get_contents($u_fp), true);
        if (!is_array($u_db)) { $u_db = array(); }
        if (empty($u_db['cpfs']) || !is_array($u_db['cpfs'])) $u_db['cpfs']=array();
        if (empty($u_db['names']) || !is_array($u_db['names'])) $u_db['names']=array();
        if (empty($u_db['emails']) || !is_array($u_db['emails'])) $u_db['emails']=array();
        $u_uc=array_flip($u_db['cpfs']); $u_un=array_flip($u_db['names']); $u_ue=array_flip($u_db['emails']);
        if (strlen($u_cpf)!=11 || preg_match('/^(\d)\1{10}$/',$u_cpf) || isset($u_uc[$u_cpf])) { $t=0; do { $u_cpf=u_gerarCpf(); $t++; } while(isset($u_uc[$u_cpf]) && $t<80); }
        $u_nk=u_normNome($u_name);
        if ($u_name===''||$u_name==='Cliente'||strpos($u_name,'*')!==false||mb_strlen($u_name)<3||strpos($u_name,' ')===false||isset($u_un[$u_nk])) { $t=0; do { $u_name=u_gerarNome(); $u_nk=u_normNome($u_name); $t++; } while(isset($u_un[$u_nk]) && $t<80); }
        $u_ek=mb_strtolower($u_email);
        if ($u_email===''||$u_ek==='cliente@email.com'||strpos($u_email,'@')===false||isset($u_ue[$u_ek])) {
            $u_base=preg_replace('/[^a-z]/','',$u_nk); if($u_base==='') $u_base='cliente';
            $u_dom=array('gmail.com','hotmail.com','outlook.com','yahoo.com.br','icloud.com');
            $t=0; do { $u_email=$u_base.rand(10,99999).'@'.$u_dom[rand(0,count($u_dom)-1)]; $u_ek=mb_strtolower($u_email); $t++; } while(isset($u_ue[$u_ek]) && $t<80);
        }
        $u_db['cpfs'][]=$u_cpf; $u_db['names'][]=$u_nk; $u_db['emails'][]=$u_ek;
        if(count($u_db['cpfs'])>20000) $u_db['cpfs']=array_slice($u_db['cpfs'],-20000);
        if(count($u_db['names'])>20000) $u_db['names']=array_slice($u_db['names'],-20000);
        if(count($u_db['emails'])>20000) $u_db['emails']=array_slice($u_db['emails'],-20000);
        ftruncate($u_fp,0); rewind($u_fp); fwrite($u_fp,json_encode($u_db)); fflush($u_fp); flock($u_fp,LOCK_UN);
    }
    if ($u_fp !== false) fclose($u_fp);
    if (!isset($input['customer']) || !is_array($input['customer'])) $input['customer']=array();
    $input['customer']['name']=$u_name;
    $input['customer']['email']=$u_email;
    $input['cpf']=$u_cpf;
}

$amount = (int)round(($input['amount'] ?? 0) * 100);
$cpfInput = preg_replace('/\D/', '', $input['cpf'] ?? '');
$isValidFormat = (strlen($cpfInput) == 11 && !preg_match('/^(\d)\1{10}$/', $cpfInput));
$cpf = $isValidFormat ? $cpfInput : gerarCpfValido();

$name = $input['customer']['name'] ?? 'Cliente';
$email = $input['customer']['email'] ?? 'cliente@email.com';
$phone = preg_replace('/\D/', '', $input['customer']['phone'] ?? '') ?: '11999999999';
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