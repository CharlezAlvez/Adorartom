<?php
error_reporting(0);

$acao = isset($_REQUEST['acao']) ? $_REQUEST['acao'] : '';

// =========================================================================
// PROXY DE IMAGEM (Permite extrair cores da logo da igreja sem erro de CORS)
// =========================================================================
if ($acao === 'proxy_imagem') {
    $url = isset($_GET['url']) ? trim($_GET['url']) : '';
    if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('/^https?:\/\//i', $url)) {
        http_response_code(400);
        exit('URL invalida');
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 12,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
    ]);
    $dados = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);

    if ($httpCode !== 200 || empty($dados)) {
        http_response_code(404);
        exit('Imagem nao encontrada');
    }

    if (empty($contentType) || strpos($contentType, 'image/') !== 0) {
        $contentType = 'image/png';
    }

    header('Content-Type: ' . $contentType);
    header('Access-Control-Allow-Origin: *');
    header('Cache-Control: public, max-age=86400');
    echo $dados;
    exit;
}

header('Content-Type: application/json; charset=utf-8');

function requisicaoHttp($url) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_ENCODING       => '',
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36',
        CURLOPT_HTTPHEADER     => [
            'Accept-Language: pt-BR,pt;q=0.9,en-US;q=0.8',
            'Accept: text/html,application/xhtml+xml,application/json;q=0.9,*/*;q=0.8',
            'Cache-Control: no-cache'
        ]
    ]);
    $resp = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $erroCurl = curl_error($ch);
    curl_close($ch);
    return ['code' => $httpCode, 'body' => $resp, 'erro' => $erroCurl];
}

function limparTermoBusca($termo) {
    $limpo = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $termo);
    $limpo = preg_replace('/\s+/', ' ', $limpo);
    return trim($limpo);
}

function transporCifra($texto, $tomOrigem, $tomDestino) {
    if (empty($tomOrigem) || empty($tomDestino)) return $texto;

    $notas = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];
    $mapaBemois = ['Db'=>'C#', 'Eb'=>'D#', 'Gb'=>'F#', 'Ab'=>'G#', 'Bb'=>'A#'];

    $origem = str_replace('m', '', trim($tomOrigem));
    $destino = str_replace('m', '', trim($tomDestino));

    $origem = isset($mapaBemois[$origem]) ? $mapaBemois[$origem] : $origem;
    $destino = isset($mapaBemois[$destino]) ? $mapaBemois[$destino] : $destino;

    $idxOrigem = array_search($origem, $notas);
    $idxDestino = array_search($destino, $notas);

    if ($idxOrigem === false || $idxDestino === false) return $texto;
    $semitons = ($idxDestino - $idxOrigem + 12) % 12;
    if ($semitons === 0) return $texto;

    return preg_replace_callback('/\b([A-G][#b]?)(m|maj7|m7|7|sus4|dim|aug|9|add9|4|6|11|13|7M|7\+|°)?(\/[A-G][#b]?)?\b/', function($matches) use ($notas, $mapaBemois, $semitons) {
        $raiz = isset($mapaBemois[$matches[1]]) ? $mapaBemois[$matches[1]] : $matches[1];
        $idx = array_search($raiz, $notas);
        if ($idx === false) return $matches[0];

        $novaRaiz = $notas[($idx + $semitons) % 12];
        $sufixo = isset($matches[2]) ? $matches[2] : '';
        $baixo = '';

        if (!empty($matches[3])) {
            $notaBaixo = substr($matches[3], 1);
            $notaBaixo = isset($mapaBemois[$notaBaixo]) ? $mapaBemois[$notaBaixo] : $notaBaixo;
            $idxBaixo = array_search($notaBaixo, $notas);
            if ($idxBaixo !== false) {
                $baixo = '/' . $notas[($idxBaixo + $semitons) % 12];
            }
        }
        return $novaRaiz . $sufixo . $baixo;
    }, $texto);
}

// =========================================================================
// 1. BUSCAR MUSICAS (Cifra Club + Fallback Bananas Cifras)
// =========================================================================
if ($acao === 'buscar_musicas') {
    $termoBruto = isset($_GET['q']) ? trim($_GET['q']) : '';
    $termo = limparTermoBusca($termoBruto);

    if ($termo === '') {
        echo json_encode(['ok' => false, 'erro' => 'Informe o nome da música ou um trecho da letra.']);
        exit;
    }

    $resultados = [];

    $urlCC = 'https://solr.sscdn.co/cc/h2/?q=' . urlencode($termo);
    $respCC = requisicaoHttp($urlCC);

    if ($respCC['code'] === 200 && !empty($respCC['body'])) {
        $body = trim($respCC['body']);
        if (strpos($body, '(') !== false && substr($body, -1) === ')') {
            $body = preg_replace('/^[^(]*\((.*)\)$/s', '$1', $body);
        }
        $data = json_decode($body, true);

        if (!empty($data['response']['docs'])) {
            foreach ($data['response']['docs'] as $doc) {
                if (!empty($doc['dns']) && !empty($doc['url'])) {
                    $resultados[] = [
                        'titulo'  => isset($doc['txt']) ? $doc['txt'] : 'Sem título',
                        'artista' => isset($doc['art']) ? $doc['art'] : '',
                        'fonte'   => 'Cifra Club',
                        'url'     => 'https://www.cifraclub.com.br/' . $doc['dns'] . '/' . $doc['url'] . '/'
                    ];
                }
                if (count($resultados) >= 6) break;
            }
        }
    }

    if (count($resultados) === 0) {
        $urlBananas = 'https://www.bananacifras.com/busca?q=' . urlencode($termo);
        $respB = requisicaoHttp($urlBananas);

        if ($respB['code'] === 200 && !empty($respB['body'])) {
            if (preg_match_all('/<a[^>]+href="(https?:\/\/www\.bananacifras\.com\/cifra\/[^"]+)"[^>]*>(.*?)<\/a>/is', $respB['body'], $matches, PREG_SET_ORDER)) {
                $vistos = [];
                foreach ($matches as $m) {
                    $link = $m[1];
                    $textoLink = trim(preg_replace('/\s+/', ' ', strip_tags($m[2])));
                    if ($textoLink === '' || isset($vistos[$link])) continue;
                    $vistos[$link] = true;

                    $resultados[] = [
                        'titulo'  => html_entity_decode($textoLink, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                        'artista' => 'Bananas Cifras',
                        'fonte'   => 'Bananas Cifras',
                        'url'     => $link
                    ];
                    if (count($resultados) >= 6) break;
                }
            }
        }
    }

    echo json_encode([
        'ok'         => true,
        'termo'      => $termo,
        'resultados' => $resultados
    ]);
    exit;
}

// =========================================================================
// 2. CARREGAR E TRANSPOR CIFRA PARA DENTRO DO SISTEMA
// =========================================================================
if ($acao === 'carregar_cifra') {
    $url = isset($_GET['url']) ? trim($_GET['url']) : '';
    $tomAlvo = isset($_GET['tom']) ? trim($_GET['tom']) : '';

    $isCC = (strpos($url, 'https://www.cifraclub.com.br/') === 0);
    $isBananas = (strpos($url, 'https://www.bananacifras.com/') === 0);

    if (!$isCC && !$isBananas) {
        echo json_encode(['ok' => false, 'erro' => 'Fonte não suportada.']);
        exit;
    }

    $resp = requisicaoHttp($url);
    if ($resp['code'] !== 200 || empty($resp['body'])) {
        echo json_encode([
            'ok'   => false,
            'erro' => 'Não foi possível baixar esta cifra agora (HTTP ' . $resp['code'] . '). Tente outro resultado da lista.'
        ]);
        exit;
    }

    $html = $resp['body'];
    $cifraTexto = '';
    $tomOriginal = '';

    if ($isCC) {
        if (preg_match('/id="cifra_tom"[^>]*>.*?<a[^>]*>([A-G][#b]?m?)<\/a>/is', $html, $mTom)) {
            $tomOriginal = trim($mTom[1]);
        }
        if (preg_match('/<pre[^>]*>(.*?)<\/pre>/is', $html, $mPre)) {
            $cifraTexto = strip_tags($mPre[1]);
            $cifraTexto = html_entity_decode($cifraTexto, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
    }

    if ($isBananas) {
        if (preg_match('/Tom:\s*<[^>]*>([A-G][#b]?m?)<\/[^>]*>/is', $html, $mTom)) {
            $tomOriginal = trim($mTom[1]);
        }
        if (preg_match('/<pre[^>]*>(.*?)<\/pre>/is', $html, $mPre)) {
            $cifraTexto = strip_tags($mPre[1]);
            $cifraTexto = html_entity_decode($cifraTexto, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
    }

    if (empty(trim($cifraTexto))) {
        echo json_encode([
            'ok'   => false,
            'erro' => 'Não foi possível extrair o texto da cifra desta música. Tente outra versão.'
        ]);
        exit;
    }

    $tomFinal = !empty($tomAlvo) ? $tomAlvo : $tomOriginal;
    $cifraTransposta = (!empty($tomAlvo) && !empty($tomOriginal))
        ? transporCifra($cifraTexto, $tomOriginal, $tomAlvo)
        : $cifraTexto;

    echo json_encode([
        'ok'           => true,
        'tom_original' => $tomOriginal ?: '--',
        'tom_atual'    => $tomFinal ?: ($tomOriginal ?: '--'),
        'cifra'        => trim($cifraTransposta)
    ]);
    exit;
}

echo json_encode(['ok' => false, 'erro' => 'Ação inválida.']);
