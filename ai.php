<?php
require __DIR__ . '/config.php';
exigirLogin();

header('Content-Type: application/json; charset=utf-8');

function responder($d) { echo json_encode($d, JSON_UNESCAPED_UNICODE); exit; }

if (!OPENAI_API_KEY) {
    responder(['ok' => false, 'erro' => 'Chave da OpenAI não configurada. Edite config.php e adicione sua OPENAI_API_KEY (pegue em https://platform.openai.com/api-keys).']);
}

function chamarOpenAI($systemPrompt, $userPrompt, $jsonMode = false) {
    $body = [
        'model' => OPENAI_MODEL,
        'messages' => [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt]
        ],
        'temperature' => 0.8
    ];
    if ($jsonMode) $body['response_format'] = ['type' => 'json_object'];

    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($body),
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . OPENAI_API_KEY,
            'Content-Type: application/json'
        ],
        CURLOPT_TIMEOUT => 60
    ]);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err) return ['erro' => 'Erro de conexão: ' . $err];
    $data = json_decode($resp, true);
    if ($code !== 200) {
        $msg = $data['error']['message'] ?? ('HTTP ' . $code);
        return ['erro' => 'Erro OpenAI: ' . $msg];
    }
    return ['conteudo' => $data['choices'][0]['message']['content'] ?? ''];
}

$acao = $_GET['acao'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?: [];

switch ($acao) {

    case 'magic':
        $brief = trim($input['brief'] ?? '');
        if (!$brief) responder(['ok' => false, 'erro' => 'Descreva a oferta.']);

        $sys = "Você é um copywriter brasileiro especialista em páginas de vendas que convertem. Responda APENAS com JSON válido no formato exato:
{
  \"titulo\": \"título chamativo de no máximo 90 caracteres\",
  \"subtitulo\": \"subtítulo de uma linha que reforça a promessa\",
  \"texto\": \"3 parágrafos persuasivos separados por \\\\n\\\\n\",
  \"cta\": \"texto curto do botão em CAIXA ALTA\",
  \"vp_produto\": \"nome do produto\",
  \"vp_problemas\": \"4 problemas que o cliente enfrenta, um por linha (sem números)\",
  \"vp_beneficios\": \"6 benefícios em formato lista, um por linha\",
  \"vp_stats\": \"3 estatísticas no formato: número | descrição, uma por linha\",
  \"vp_depoimentos\": \"3 depoimentos no formato: Nome | texto curto, um por linha\",
  \"vp_faq\": \"4 perguntas e respostas no formato: pergunta | resposta, uma por linha\"
}
Importante: use linguagem natural, evite palavras médicas ou promessas absolutas, escreva em português brasileiro.";

        $r = chamarOpenAI($sys, $brief, true);
        if (isset($r['erro'])) responder(['ok' => false, 'erro' => $r['erro']]);

        $json = json_decode($r['conteudo'], true);
        if (!$json) responder(['ok' => false, 'erro' => 'IA retornou resposta inválida. Tente de novo.']);
        responder(['ok' => true, 'dados' => $json]);
        break;

    case 'reescrever':
        $texto = trim($input['texto'] ?? '');
        $tipo = $input['tipo'] ?? 'geral';
        if (!$texto) responder(['ok' => false, 'erro' => 'Forneça um texto.']);

        $instrucoes = [
            'titulo' => 'Reescreva como um título de alta conversão, máximo 90 caracteres, sem clichês. Apenas o título.',
            'subtitulo' => 'Reescreva como subtítulo curto que complementa o título. Apenas o subtítulo.',
            'texto' => 'Reescreva como copy persuasiva em 3 parágrafos, sem promessas absolutas. Apenas o texto.',
            'cta' => 'Reescreva como botão de ação em CAIXA ALTA, máximo 5 palavras. Apenas o texto.',
            'geral' => 'Reescreva de forma mais persuasiva e clara. Apenas o resultado.'
        ];
        $sys = "Você é um copywriter brasileiro. " . ($instrucoes[$tipo] ?? $instrucoes['geral']) . " Não use markdown, não explique, apenas devolva o texto final.";

        $r = chamarOpenAI($sys, $texto);
        if (isset($r['erro'])) responder(['ok' => false, 'erro' => $r['erro']]);
        responder(['ok' => true, 'texto' => trim($r['conteudo'])]);
        break;

    case 'validar':
        $html = $input['html'] ?? '';
        $titulo = $input['titulo'] ?? '';
        if (!$html) responder(['ok' => false, 'erro' => 'HTML vazio']);

        $sys = "Você é um auditor de páginas de venda que entende as políticas do Google Ads e Meta Ads. Analise a página e responda APENAS com JSON no formato:
{
  \"score\": número de 0 a 100 representando a chance de aprovação em ads,
  \"resumo\": \"resumo em uma frase\",
  \"problemas\": [\"lista\", \"de\", \"problemas encontrados\"],
  \"sugestoes\": [\"sugestões práticas de correção\"]
}
Cheque: promessas absolutas, termos médicos sem disclaimer, urgência exagerada, falta de política de privacidade, falta de contato, alegações sobre dinheiro fácil, etc.";

        $r = chamarOpenAI($sys, "Título: $titulo\n\nHTML:\n" . substr(strip_tags($html), 0, 4000), true);
        if (isset($r['erro'])) responder(['ok' => false, 'erro' => $r['erro']]);
        $json = json_decode($r['conteudo'], true);
        if (!$json) responder(['ok' => false, 'erro' => 'IA retornou resposta inválida.']);
        responder(['ok' => true, 'auditoria' => $json]);
        break;

    case 'validar_dominio':
        $url = trim($input['url'] ?? '');
        if (!filter_var($url, FILTER_VALIDATE_URL)) responder(['ok' => false, 'erro' => 'URL inválida.']);

        $parsed = parse_url($url);
        $host = $parsed['host'] ?? '';
        $checks = [];

        // 1. DNS
        $dns = @dns_get_record($host, DNS_A);
        $checks[] = [
            'item' => 'DNS resolve',
            'ok' => !empty($dns),
            'detalhe' => $dns ? 'IP: ' . ($dns[0]['ip'] ?? '?') : 'Domínio não resolve'
        ];

        // 2. SSL / HTTPS
        $ehHttps = ($parsed['scheme'] ?? '') === 'https';
        $checks[] = [
            'item' => 'HTTPS (SSL)',
            'ok' => $ehHttps,
            'detalhe' => $ehHttps ? 'OK' : 'Use https:// (obrigatório para Google Ads)'
        ];

        // 3. Página responde?
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_NOBODY => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (validator)'
        ]);
        $resp = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $tempo = curl_getinfo($ch, CURLINFO_TOTAL_TIME);
        curl_close($ch);

        $checks[] = [
            'item' => 'Página responde',
            'ok' => $code >= 200 && $code < 400,
            'detalhe' => 'HTTP ' . $code
        ];

        $checks[] = [
            'item' => 'Tempo de carregamento',
            'ok' => $tempo < 3,
            'detalhe' => round($tempo, 2) . 's' . ($tempo > 3 ? ' (lento — ideal abaixo de 3s)' : '')
        ];

        // 4. Análise do HTML retornado
        if ($resp) {
            $temViewport = stripos($resp, 'viewport') !== false;
            $temTitle = preg_match('/<title>(.+?)<\/title>/i', $resp, $m);
            $temDesc = stripos($resp, 'name="description"') !== false;
            $temOG = stripos($resp, 'og:title') !== false;
            $imgsSemAlt = preg_match_all('/<img(?![^>]*\balt=)/i', $resp);

            $checks[] = ['item' => 'Meta viewport (mobile)', 'ok' => $temViewport, 'detalhe' => $temViewport ? 'OK' : 'Falta — site não otimizado para mobile'];
            $checks[] = ['item' => 'Tag <title>', 'ok' => $temTitle, 'detalhe' => $temTitle ? trim($m[1]) : 'Faltando'];
            $checks[] = ['item' => 'Meta description', 'ok' => $temDesc, 'detalhe' => $temDesc ? 'OK' : 'Adicione para SEO'];
            $checks[] = ['item' => 'Open Graph (compartilhamento)', 'ok' => $temOG, 'detalhe' => $temOG ? 'OK' : 'Adicione og:title, og:image'];
            $checks[] = ['item' => 'Imagens com alt', 'ok' => $imgsSemAlt === 0, 'detalhe' => $imgsSemAlt > 0 ? "$imgsSemAlt imagens sem alt" : 'OK'];

            $temPriv = stripos($resp, 'privacidade') !== false || stripos($resp, 'privacy') !== false;
            $temTermos = stripos($resp, 'termos') !== false || stripos($resp, 'terms') !== false;
            $temContato = stripos($resp, 'contato') !== false || stripos($resp, 'contact') !== false || preg_match('/[a-z0-9._-]+@[a-z0-9.-]+\.[a-z]{2,}/i', $resp);

            $checks[] = ['item' => 'Link para Política de Privacidade', 'ok' => $temPriv, 'detalhe' => $temPriv ? 'OK' : 'OBRIGATÓRIO para Google Ads'];
            $checks[] = ['item' => 'Link para Termos de Uso', 'ok' => $temTermos, 'detalhe' => $temTermos ? 'OK' : 'Recomendado'];
            $checks[] = ['item' => 'Informação de contato', 'ok' => (bool)$temContato, 'detalhe' => $temContato ? 'OK' : 'Adicione e-mail ou contato'];
        }

        $okCount = count(array_filter($checks, fn($c) => $c['ok']));
        $score = round(($okCount / count($checks)) * 100);

        responder(['ok' => true, 'score' => $score, 'checks' => $checks]);
        break;

    default:
        responder(['ok' => false, 'erro' => 'Ação desconhecida']);
}
