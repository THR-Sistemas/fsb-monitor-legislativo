<?php
use fs\Log;
use MongoDB\Client;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

function autoload($classe)
{
    if (strpos($classe, 'modelo') !== false ||
        strpos($classe, 'app') !== false ||
        strpos($classe, 'tpl') !== false ||
        strpos($classe, 'cli') !== false && strpos($classe, 'client') === false
    ) {
        $arquivo = RAIZ . str_replace(['\\'], DIRECTORY_SEPARATOR, $classe) . '.php';
    } else {
        $arquivo = RAIZ . str_replace(['\\'], DIRECTORY_SEPARATOR, 'core/' . $classe) . '.php';
    }
    if (file_exists($arquivo)) {
        include $arquivo;
        return;
    }
    $arquivo = RAIZ . "/../lib/" . str_replace('\\', DIRECTORY_SEPARATOR, $classe) . ".php";
    if (file_exists($arquivo)) {
        include $arquivo;
    }
}

function autoload_api($classe)
{
    $arquivo = str_replace('\\', '/', RAIZ . 'api/' . $classe . '.php');
    if (file_exists($arquivo)) {
        include $arquivo;
    }
}

function autoload_lib($classe)
{
    $file = str_replace('\\', '/', RAIZ . '../lib/' . $classe . '.php');
    if (file_exists($file)) {
        include_once $fileFunctions = RAIZ . '../lib/MongoDB/functions.php';
        include $file;
    }
}

/**
 * @param $configuracao string
 * @return array
 * @throws Exception
 */
function conf(string $configuracao)
{
    $arquivo = RAIZ . 'conf/' . $configuracao . '.php';
    if (!file_exists($arquivo)) {
        throw new \Exception('Configuração ' . $configuracao . ' inexistente.');
    }
    return include($arquivo);
}

function deltaT()
{
    return microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'];
}

/**
 *
 * @param string $data_source
 * @return \mysqli
 * @throws \Exception
 */
function c($data_source = null): mysqli
{
    return bd\My::con($data_source);
}

/**
 * @param null $dataSource
 * @return mysqli
 * @throws \Exception
 */
function con($dataSource = null)
{
    return \bd\My::con($dataSource);
}

/**
 * Checa se uma string está contida em outra.
 * @param type $isso
 * @param type $nisso
 * @return boolean
 */
function contem($isso, $nisso)
{
    return (strpos($nisso, $isso) !== false);
}

function jsonpar($str_obj)
{
    return json_decode($str_obj, true);
}

function jsonstr($obj, $pretty = false)
{
    if ($pretty) {
        return json_encode($obj, JSON_PRETTY_PRINT);
    }
    return json_encode($obj);
}

/**
 * @return void
 */
function regeraId(): void
{
    if (!isset($_SESSION['iniciada'])) {
        session_regenerate_id(true);
        $_SESSION['iniciada'] = true;
    }
}

function to_session($vetor, $nome)
{
    if (isset($vetor)) {
        foreach ($vetor as $chave => $valor) {
            $_SESSION[$nome][$chave] = $valor;
        }
    }
    return $_SESSION[$nome];
}

function from_session($nome)
{
    if (isset($_GET['p'])) {
        return $_SESSION[$nome];
    } else {
        unset($_SESSION[$nome]);
        return [];
    }
}

function dia_semana($strdata)
{
    if ($strdata) {
        $d = date_create_from_format('d/m/Y', $strdata);
        switch (date_format($d, 'w')) {
            case 0:
                return 'dom';
            case 1:
                return 'seg';
            case 2:
                return 'ter';
            case 3:
                return 'qua';
            case 4:
                return 'qui';
            case 5:
                return 'sex';
            case 6:
                return 'sáb';
            default:
                return null;
        }
    }
    return null;
}

/* * Converte um número real em formato de moeda brasileira.<br>
 * Sensacional, não é mesmo?
 *
 * @param double $numero Número real
 * @return string Moeda brasileira
 */

function moeda($numero)
{
    if ($numero !== null) {
        return number_format($numero, 2, ',', '.');
    }
}

/* * Converte uma string no formato #.###,## em número real.
 *
 * @param string $str_valor
 * @return double
 */

function real($str_valor)
{
    $float = str_replace(['.', ','], ['', '.'], $str_valor);
    return floatval($float);
}

function hasha256($dado)
{
    return hash('sha256', $dado);
}

/**
 * @param int $caracteres
 * @return string
 * @throws Exception
 */
function token(int $caracteres = 64): string
{
    return bin2hex(random_bytes(intval($caracteres / 2)));
}

/**
 * @param int $n
 * @return string
 * @throws Exception
 */
function myHash(int $n = 11): string
{
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789-_';
    $s = '';
    for ($i = 0; $i < $n; $i++) {
        $s .= $chars[random_int(0, 63)];
    }
    return $s;
}

function e(?string $txt): string
{
    if ($txt === null) {
        return '';
    }
    return htmlentities($txt, ENT_QUOTES, 'UTF-8');
}

function hs(string $txt): string
{
    return htmlspecialchars($txt, ENT_COMPAT);
}

/* * Permite a escrita de strings Javascript diretamente em trechos de código Javascript.<br>
 * Exemplo: var qry = JSON.parse("<?= ejs(json_encode($qry)) ?>");
 *
 * @param string $str_js String a ser escapada.
 * @return string String escapada
 */

function ejs($str_js)
{
    return str_replace(["\n", '"'], ['\n', '\"'], $str_js);
}

function d($array)
{
    if (php_sapi_name() === 'cli') {
        print_r($array);
        echo PHP_EOL;
    } else {
        echo '<br><pre class="printr">';
        print_r($array);
        echo '</pre>';
    }
}

function dd($dados)
{
    d($dados);
    exit;
}

function vd($array)
{
    if (php_sapi_name() === 'cli') {
        var_dump($array);
        echo PHP_EOL;
    } else {
        echo '<br><pre class="printr">';
        var_dump($array);
        echo '</pre>';
    }
}

function vdd($dados): never
{
    vd($dados);
    exit;
}

function cacheia($dias)
{
    header('Expires: ' . gmdate('D, d M Y H:i:s \G\M\T', time() + $dias * 86400));
    header('Cache-Control: max-age=' . $dias * 86400);
    header('Pragma: ');
}

function gzip()
{
    if (isset($_SERVER['HTTP_ACCEPT_ENCODING'])) {
        ob_start('ob_gzhandler');
    }
}

function ajax($tipo = 'html', $diasCache = 0)
{
    if ($diasCache) {
        cacheia($diasCache);
    } else {
        header('Cache-Control: no-cache, must-revalidate');
    }
    $tipo = strtolower($tipo);
    switch ($tipo) {
        case 'html':
            $GLOBALS['AJAX'] = 'html';
            header('Content-type: text/html; charset=utf-8');
            break;
        case 'json':
            $GLOBALS['AJAX'] = 'json';
            header('Content-type: application/json; charset=utf-8');
            break;
        case 'xml':
            $GLOBALS['AJAX'] = 'xml';
            header('Content-type: text/xml; charset=utf-8');
            echo '<?xml version="1.0" encoding="utf-8"?>';
            break;
        case 'text':
            $GLOBALS['AJAX'] = 'text';
            header('Content-type: text/plain; charset=utf-8');
            $GLOBALS['COMPRESSAO'] = false;
            break;
    }
    gzip();
}

function trim_all($string)
{
    return trim(preg_replace('/\s+/', ' ', $string));
}

/** Abreviatura de header('Location: url');
 * Assegura que nenhum script adicional seja executado após o redirecionamento.
 *
 * @param string $url
 */
function location($url)
{
    header('Location: ' . $url);
    exit;
}

/**
 *
 * @return string retorna o dia de hoje no formato dd/mm/yyyy.
 */
function hoje()
{
    return date('d/m/Y');
}

function load_json_file($file)
{
    if (file_exists($file)) {
        return jsonpar(file_get_contents($file));
    }
    throw new Exception('Erro ao carregar arquivo JSON.');
}

/**
 * Converte uma string em maiúsculas.
 * @param string $string String.
 * @return string String em maiúsculas.
 */
function upper($string)
{
    return mb_strtoupper($string);
}

/**
 * Converte uma string em minúsculas.
 * @param string $string String.
 * @return string String em minúsculas.
 */
function lower($string)
{
    return mb_strtolower($string);
}

function printJson($ret)
{
    header('Content-type: application/json; charset=utf-8');
    echo json_encode($ret, JSON_PRETTY_PRINT);
}

function cifra($texto, $password)
{
    return openssl_encrypt($texto, 'AES256', $password, 0, "gaidoluisfernand");
}

function decifra($texto, $password)
{
    return openssl_decrypt($texto, 'AES256', $password, 0, 'gaidoluisfernand');
}

function assina($string, $chave)
{
    return base64_encode(hash_hmac("sha512", $string, $chave));
}

function verifica_assinatura($string, $assinatura, $chave)
{
    return hash_equals(hash_hmac("sha512", $string, $chave), base64_decode($assinatura));
}

function envia_email($para, $assunto, $mensagem_html, $mensagem_txt = null, $unsubscribe = null, $de = null)
{
    if (!$de) {
        $emails = conf('email');
        $de = $emails[SERVIDOR];
    }
    if (SERVIDOR == 'localhost') {
        return;
    }
    $to = [];
    $to_headers = [];
    if (is_array($para)) {
        foreach ($para as $valor) {
            $to_headers[] = $valor;
            $partes = explode(' ', $valor);
            $to[] = str_replace(['<', '>'], '', $partes[count($partes) - 1]);
        }
    } else {
        $to_headers[] = $para;
        $partes = explode(' ', $para);
        $to[] = str_replace(['<', '>'], '', $partes[count($partes) - 1]);
    }
    $headers = [];
    $headers[] = "MIME-Version: 1.1";
    $headers[] = "From: " . $de;
    $headers[] = "Return-Path: " . $de;
    $headers[] = "Reply-To: " . $de;
    $headers[] = "Subject: " . $assunto;
    $headers[] = "X-Mailer: PHP/" . phpversion();
    $headers[] = "To: " . implode(', ', $to_headers);
    if ($unsubscribe) {
        $headers[] = "List-Unsubscribe: " . $unsubscribe;
    }
    if ($mensagem_txt) {
        $boundary = $boundary = strtoupper(token(16));
        $headers[] = "Content-type: multipart/alternative;boundary=" . $boundary;
        $mensagem = "This is multipart message using MIME\n" .
            '--' . $boundary . "\n" .
            "Content-type: text/plain;charset=UTF-8\n\n" .
            $mensagem_txt . "\n\n" .
            "--" . $boundary . "\n" .
            "Content-type: text/html;charset=UTF-8\n\n" .
            $mensagem_html . "\n\n" .
            "--" . $boundary . "--";
    } else {
        $headers[] = "Content-type: text/html; charset=utf-8";
        $mensagem = $mensagem_html;
    }
    return mail(implode(', ', $to), $assunto, $mensagem, implode("\r\n", $headers));
}

function email($para, $assunto, $mensagem)
{
    $conf = conf('email')[SERVIDOR];
    $mail = new PHPMailer\PHPMailer\PHPMailer();
    $mail->CharSet = 'UTF-8';
    $mail->IsSMTP(true);
    $mail->Host = "smtp.gmail.com";
    $mail->Port = 465;
    $mail->SMTPAuth = true;
    $mail->SMTPSecure = 'ssl';
    $mail->Username = $conf['email'];
    $mail->Password = $conf['senha'];
    $mail->From = $conf['email'];
    $mail->FromName = $conf['nome'];
    $mail->AddAddress($para);
    $mail->IsHTML(true);
    $mail->Subject = $assunto;
    $mail->Body = $mensagem;
    $mail->Send();
}

/**
 * @param $origem
 * @param $lado
 * @param $destino
 * @return int Tamanho do arquivo gerado em bytes.
 * @throws Exception
 */
function miniatura($origem, $lado, $destino): int
{
    $lado = round($lado);
    $type = @exif_imagetype($origem);
    switch ($type) {
        case IMAGETYPE_GIF:
            $extensao = 'gif';
            $im = @imagecreatefromgif($origem);
            break;
        case IMAGETYPE_PNG:
            $extensao = 'png';
            $im = @imagecreatefrompng($origem);
            imagealphablending($im, false);
            imagesavealpha($im, true);
            break;
        case IMAGETYPE_JPEG:
            $extensao = pathinfo($origem, PATHINFO_EXTENSION);
            $im = @imagecreatefromjpeg($origem);
            break;
        case IMAGETYPE_BMP:
            $extensao = 'bmp';
            $im = @imagecreatefrombmp($origem);
            break;
        case IMAGETYPE_WEBP:
            $extensao = 'webp';
            $im = @imagecreatefromwebp($origem);
            break;
        default:
            throw new Exception('miniatura: formato de imagem inválido');
    }
    if (!$im) {
        throw new Exception('erro ao criar miniatura de imagem');
    }
    if (!str_contains($destino, '.')) {
        $destino .= '.' . $extensao;
    }
    $exif = @exif_read_data($origem);
    $orientation = $exif['Orientation'] ?? null;
    $computed = $exif['COMPUTED'] ?? null;
    if ($orientation && $computed) {
        switch ($orientation) {
            case 8:
                $im = imagerotate($im, 90, 0);
                $larguraOriginal = $computed['Height'];
                $alturaOriginal = $computed['Width'];
                break;
            case 3:
                $im = imagerotate($im, 180, 0);
                $larguraOriginal = $computed['Width'];
                $alturaOriginal = $computed['Height'];
                break;
            case 6:
                $im = imagerotate($im, -90, 0);
                $larguraOriginal = $computed['Height'];
                $alturaOriginal = $computed['Width'];
                break;
            default:
                $larguraOriginal = $computed['Width'];
                $alturaOriginal = $computed['Height'];
        }
    } else {
        list($larguraOriginal, $alturaOriginal) = getimagesize($origem);
    }
    $tranparencia = function ($im2, $lado, $altura) {
        imagealphablending($im2, false);
        imagesavealpha($im2, true);
        $transparent = imagecolorallocatealpha($im2, 255, 255, 255, 127);
        imagefilledrectangle($im2, 0, 0, $lado, $altura, $transparent);
    };
    if ($larguraOriginal > $alturaOriginal) {
        $largura = $lado;
        $taxa = $larguraOriginal / $lado;
        $altura = round($alturaOriginal / $taxa);
        $im2 = imagecreatetruecolor($largura, $altura);
        if ($type == IMAGETYPE_PNG) {
            $tranparencia($im2, $lado, $altura);
        }
        imagecopyresampled($im2, $im, 0, 0, 0, 0, $lado, $altura, $larguraOriginal, $alturaOriginal);
    } else {
        $altura = $lado;
        $taxa = $alturaOriginal / $lado;
        $largura = round($larguraOriginal / $taxa);
        $im2 = imagecreatetruecolor(round($largura), round($altura));
        if ($type == IMAGETYPE_PNG) {
            $tranparencia($im2, $lado, $altura);
        }
        imagecopyresampled($im2, $im, 0, 0, 0, 0, $largura, $lado, $larguraOriginal, $alturaOriginal);
    }
    if ($largura > $larguraOriginal || $altura > $alturaOriginal) {
        $im2 = $im;
    }
    switch ($extensao) {
        case 'jpg':
        case 'jpeg':
            imagejpeg($im2, $destino, 82);
            break;
        case 'gif':
            imagegif($im2, $destino);
            break;
        case 'png':
            imagepng($im2, $destino, 5);
            break;
        case 'bmp':
            imagebmp($im2, $destino);
            break;
        case 'webp':
            imagewebp($im2, $destino);
            break;
    }
    return filesize($destino);
}

function cors()
{
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Key, Cache-Control");
}

function inclui_conteudo($arquivo)
{
    ob_start();
    include $arquivo;
    return ob_get_clean();
}

function cli()
{
    if (php_sapi_name() != 'cli') {
        throw new \Exception('Somente CLI.');
    }
}

/**
 *
 * @return RecursiveDirectoryIterator[]
 */
function listaArquivosRecursivamente($diretorio)
{
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($diretorio));
    foreach ($it as $k => $v) {
        if ($v->getFilename()[0] !== '.') {
            yield $v;
        }
    }
}

function lock()
{
    static $x = null;
    $x = fopen("lock.txt", "w");
    if (!flock($x, LOCK_EX | LOCK_NB)) {
        exit;
    }
}

function cache($arquivo, $callback)
{
    if (file_exists($arquivo) && time() - filemtime($arquivo) < 10) {
        include $arquivo;
    } else {
        ob_start();
        $callback();
        $cache = ob_get_clean();
        file_put_contents($arquivo, $cache);
        echo $cache;
    }
}

function zip($pasta, $arquivo)
{
    $base = basename($pasta);
    $zip = new ZipArchive();
    $zip->open($arquivo, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    $zip->addEmptyDir($base);
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($pasta),
        RecursiveIteratorIterator::LEAVES_ONLY
    );
    foreach ($files as $name => $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $relativePath = substr($filePath, strlen($pasta) + 1);
            $zip->addFile($filePath, $base . '/' . $relativePath);
        }
    }
}

function date_request()
{
    return date('Y-m-d H:i:s', $_SERVER['REQUEST_TIME']);
}

function logaCli($mensagem)
{
    echo date('H:i:s') . ': ' . $mensagem . PHP_EOL;
}

function requestBody()
{
    return file_get_contents('php://input');
}

/**
 * @param string|null $dataSource
 * @return MongoDB\Client
 * @throws Exception
 */
function mongo(?string $dataSource = null): MongoDB\Client
{
    /**
     * @var Client
     */
    global $mongoClient;
    if (!$mongoClient) {
        $uri = conf('mongodb')[$dataSource ?: SERVIDOR] ?? null;
        if (!$uri) {
            throw new Exception('configuracao MongoDB nao definida');
        }
        $mongoClient = new MongoDB\Client($uri);
    }
    return $mongoClient;
}

function fim()
{
    try {
        $user = null;
        $usuario = Aut::usuario();
        $conta = null;
        if ($usuario) {
            $conta = $usuario->getConta();
            $user = [
                'codigo' => $usuario->getCodigo(),
                'nome' => $usuario->getNome(),
                'login' => $usuario->getUsuario(),
                'cod_personificador' => Aut::$codPersonificador,
            ];
        }
        loga([
            'app' => Sistema::$app,
            'usuario' => $user,
            'cod_conta' => Aut::$codConta ?? null,
            'conta' => $conta,
            'remote_addr' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'request_method' => $_SERVER['REQUEST_METHOD'],
            'request_scheme' => $_SERVER['REQUEST_SCHEME'],
            'host' => $_SERVER['HTTP_HOST'],
            'script_name' => $_SERVER['SCRIPT_NAME'],
            'query_string' => $_SERVER['QUERY_STRING'],
            'script_filename' => $_SERVER['SCRIPT_FILENAME'],
            'session_id' => session_id(),
            'data_hora' => now()->format(DateTimeInterface::RFC3339),
            'tempo' => deltaT(),
            'memoria' => memory_get_usage(),
        ], 'access');
    } catch (Throwable $e) {
        error_log($e);
    }
}

/**
 * @throws Exception
 */
function fimCli()
{
    try {
        loga([
            'app' => Sistema::$app,
            'host' => SERVIDOR,
            'script_filename' => $_SERVER['SCRIPT_FILENAME'],
            'data_hora' => now()->format(DateTimeInterface::RFC3339),
            'tempo' => deltaT(),
            'memoria' => memory_get_usage(),
        ], 'access');
    } catch (Throwable $e) {
        error_log($e);
    }
}

/**
 * @param string $usuario
 * @param string $para
 * @param string $assunto
 * @param string $corpo
 * @param bool $lento
 * @param string|null $de
 * @param string|null $senha
 * @return void
 * @throws Exception
 */
function gmail(
    string $usuario,
    string $para,
    string $assunto,
    string $corpo,
    bool $lento,
    ?string $de = null,
    ?string $senha = null
) {
    $conf = conf('email')[SERVIDOR] ?? null;
    if (!$conf) {
        throw new Exception('Gmail: configuração inválida para servidor ' . SERVIDOR . '.');
    }
    $de = $de ?? $conf['de'] ?? '';
    $senha = $senha ?? $conf['de_senha'] ?? '';
    $body = json_encode([
        'app' => Sistema::$app,
        'usuario' => $usuario,
        'para' => $para,
        'assunto' => $assunto,
        'corpo' => $corpo,
        'de' => $de,
        'senha' => $senha,
        'lento' => $lento,
    ]);

    $ch = curl_init();
    if ($conf['proxy']) {
        curl_setopt($ch, CURLOPT_PROXY, 'proxycorsp');
        curl_setopt($ch, CURLOPT_PROXYPORT, 8060);
    }
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_URL, 'https://gmail.gaido.dev/envia');
    curl_setopt($ch, CURLOPT_USERAGENT, "cURL");
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer 3f3f380dc57a',
        'Content-Type: application/json',
        'Content-Length: ' . strlen($body),
    ]);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    $ret = curl_exec($ch);
    if ($ret != "enviado\n") {
        throw new Exception('Erro ao enviar Gmail.' . $ret);
    }
}

function outlook(string $para, string $assunto, string $corpo, ?string $de = null, ?string $senha = null)
{
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'outlook.office365.com';
    $mail->SMTPAuth = true;
    $mail->Username = $de;
    $mail->Password = $senha;
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->setFrom($de);
    $mail->addAddress($para);
    $mail->isHTML(true);
    $mail->Subject = $assunto;
    $mail->Body = $corpo;
    $mail->send();
}

if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool
    {
        return '' === $needle || false !== strpos($haystack, $needle);
    }
}

/**
 * @return DateTime
 * @throws Exception
 */
function now(): DateTime
{
    return new DateTime('now', new DateTimeZone('America/Sao_Paulo'));
}

/**
 * Volta uma página no histórico
 */
function back()
{
    header("location:javascript://history.go(-1)");
    exit;
}


/**
 * @return string
 * @throws Exception
 */
function dirFiles(): string
{
    $dir = conf('files')[SERVIDOR]['dir'] ?? null;
    if (!$dir) {
        throw new Exception("dirFiles: conf não encontrada para " . SERVIDOR);
    }
    return $dir;
}

/**
 * @return string
 * @throws Exception
 */
function dirFilesApp(): string
{
    return dirFiles() . '/' . Sistema::$app;
}

/**
 * @return string
 * @throws Exception
 */
function domFiles(): string
{
    $dom = conf('files')[SERVIDOR]['dom'] ?? null;
    if (!$dom) {
        throw new Exception("dirFiles: conf não encontrada para " . SERVIDOR);
    }
    return $dom;
}

/**
 * @return string
 * @throws Exception
 */
function domFilesApp(): string
{
    return domFiles() . '/' . Sistema::$app;
}

function headerExcel(string $filename): void
{
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
}

function loadExcel()
{
    include_once RAIZ . '../lib/vendor/autoload.php';
}

function excelFromArray(array $array, string $fileName, bool $onthefly = true): void
{
    loadExcel();
    $spreadsheet = new Spreadsheet();
    $spreadsheet->setActiveSheetIndex(0)->fromArray(
        $array,
        null,
        'A1'
    );
    $sheet = $spreadsheet->getActiveSheet();
    foreach ($sheet->getColumnIterator() as $column) {
        $sheet->getColumnDimension($column->getColumnIndex())->setAutoSize(true);
    }
    $writerType = 'Xls';
    if (str_contains($fileName, 'xlsx')) {
        $writerType = 'Xlsx';
    }
    $writer = IOFactory::createWriter($spreadsheet, $writerType);
    if ($onthefly) {
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $writer->save('php://output');
        return;
    }
    $writer->save($fileName);
}

/**
 * @param string|null $text
 * @param string $divider
 * @return string|null
 */
function slug(?string $text, string $divider = '-'): ?string
{
    if ($text === null) {
        return null;
    }
    $text = preg_replace('~[^\pL\d]+~u', $divider, $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, $divider);
    $text = preg_replace('~-+~', $divider, $text);
    $text = strtolower($text);
    if (empty($text)) {
        return 'n-a';
    }
    return $text;
}

/**
 * @param array $jsonLine
 * @param string $prefix
 * @return void
 * @throws Exception
 */
function loga(array $jsonLine, string $prefix = ''): void
{
    global $_log;
    if (!$_log || ($_log->prefix ?? null) != $prefix) {
        $_log = new Log($prefix);
    }
    $_log->write($jsonLine);
}

/**
 * @param string $database
 * @param string $colletion
 * @param array $data
 * @return void
 * @throws Exception
 */
function logaMongo(string $database, string $colletion, array $data)
{
    $c = mongo();
    $c->selectCollection($database, $colletion)->insertOne($data);
}
