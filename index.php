<?php
require __DIR__ . '/config.php';
exigirLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars(NOME_PAINEL) ?></title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #0f172a; color: #e2e8f0; min-height: 100vh; }
  header { background: linear-gradient(135deg, #6366f1, #8b5cf6); padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 14px rgba(0,0,0,.3); position: sticky; top: 0; z-index: 100; }
  header h1 { font-size: 18px; color: #fff; font-weight: 700; }
  header .actions { display: flex; gap: 8px; align-items: center; }
  header a, header button { background: rgba(255,255,255,.18); color: #fff; padding: 6px 12px; border-radius: 20px; font-size: 13px; text-decoration: none; border: none; cursor: pointer; }
  header a:hover, header button:hover { background: rgba(255,255,255,.28); }
  .tabs { display: flex; gap: 0; background: #1e293b; border-bottom: 1px solid #334155; padding: 0 20px; }
  .tab { padding: 14px 22px; cursor: pointer; color: #94a3b8; font-size: 14px; font-weight: 500; border-bottom: 3px solid transparent; }
  .tab.active { color: #fff; border-bottom-color: #8b5cf6; }
  .tab:hover { color: #e2e8f0; }
  .panel { display: none; }
  .panel.active { display: block; }
  .layout { display: grid; grid-template-columns: 420px 1fr; height: calc(100vh - 110px); }
  .editor { background: #1e293b; padding: 20px; overflow-y: auto; border-right: 1px solid #334155; }
  .preview-wrap { background: #0f172a; padding: 18px; overflow: hidden; display: flex; flex-direction: column; }
  .preview-bar { display: flex; gap: 8px; margin-bottom: 12px; align-items: center; flex-wrap: wrap; }
  .preview-bar input[type="text"] { flex: 1; min-width: 160px; background: #1e293b; border: 1px solid #334155; color: #e2e8f0; padding: 8px 12px; border-radius: 6px; font-size: 13px; }
  .preview-bar button { background: #334155; color: #e2e8f0; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 500; }
  .preview-bar button:hover { background: #475569; }
  .preview-bar .primary { background: #10b981; color: #fff; }
  .preview-bar .primary:hover { background: #059669; }
  iframe { flex: 1; width: 100%; border: none; border-radius: 8px; background: #fff; box-shadow: 0 8px 24px rgba(0,0,0,.4); }
  .section { margin-bottom: 22px; }
  .section h2 { font-size: 12px; text-transform: uppercase; letter-spacing: .8px; color: #94a3b8; margin-bottom: 10px; font-weight: 600; }
  label { display: block; font-size: 13px; color: #cbd5e1; margin-bottom: 6px; font-weight: 500; }
  input[type="text"], input[type="url"], input[type="color"], textarea, select {
    width: 100%; padding: 10px 12px; background: #0f172a; border: 1px solid #334155; border-radius: 6px;
    color: #e2e8f0; font-size: 14px; font-family: inherit; margin-bottom: 12px;
  }
  input:focus, textarea:focus, select:focus { outline: none; border-color: #6366f1; }
  input[type="color"] { height: 42px; cursor: pointer; padding: 4px; }
  textarea { resize: vertical; min-height: 80px; }
  .templates { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
  .tpl { padding: 12px; background: #0f172a; border: 2px solid #334155; border-radius: 8px; cursor: pointer; text-align: center; font-size: 12px; }
  .tpl:hover { border-color: #6366f1; }
  .tpl.active { border-color: #10b981; background: #0c4a3e; }
  .tpl-name { font-weight: 600; color: #fff; margin-bottom: 2px; }
  .tpl-desc { color: #94a3b8; font-size: 11px; }
  .row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .helper { font-size: 11px; color: #64748b; margin-top: -8px; margin-bottom: 12px; }
  .toast { position: fixed; bottom: 22px; right: 22px; background: #10b981; color: #fff; padding: 14px 22px; border-radius: 8px; box-shadow: 0 8px 24px rgba(0,0,0,.4); font-size: 14px; z-index: 1000; opacity: 0; transform: translateY(20px); transition: all .25s; }
  .toast.show { opacity: 1; transform: translateY(0); }
  .toast.erro { background: #ef4444; }
  /* Lista de páginas */
  .lista { padding: 28px 32px; }
  .lista h2 { font-size: 22px; color: #fff; margin-bottom: 6px; }
  .lista .sub { color: #94a3b8; margin-bottom: 22px; font-size: 14px; }
  .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 14px; }
  .pagina-card { background: #1e293b; border: 1px solid #334155; border-radius: 10px; padding: 16px; }
  .pagina-card h3 { font-size: 16px; color: #fff; margin-bottom: 4px; word-break: break-word; }
  .pagina-card .meta { font-size: 12px; color: #94a3b8; margin-bottom: 10px; }
  .pagina-card .url { font-size: 12px; color: #818cf8; word-break: break-all; margin-bottom: 12px; background: #0f172a; padding: 6px 8px; border-radius: 4px; }
  .pagina-card .btns { display: flex; gap: 6px; flex-wrap: wrap; }
  .pagina-card .btns button, .pagina-card .btns a { background: #334155; color: #e2e8f0; border: none; padding: 6px 10px; border-radius: 5px; font-size: 12px; cursor: pointer; text-decoration: none; }
  .pagina-card .btns .danger { background: #7f1d1d; }
  .pagina-card .btns .danger:hover { background: #991b1b; }
  .pagina-card .btns button:hover, .pagina-card .btns a:hover { background: #475569; }
  .pagina-card .badge { display: inline-block; background: #6366f1; color: #fff; padding: 2px 8px; border-radius: 10px; font-size: 11px; margin-left: 6px; text-transform: uppercase; letter-spacing: .5px; }
  .vazio { text-align: center; padding: 60px 20px; color: #64748b; }
  .vazio h3 { color: #94a3b8; margin-bottom: 8px; }
  /* Ferramentas */
  .ferramentas-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(330px, 1fr)); gap: 16px; }
  .ferr-card { background: #1e293b; border: 1px solid #334155; border-radius: 12px; padding: 20px; }
  .ferr-card h3 { color: #fff; font-size: 17px; margin-bottom: 6px; }
  .ferr-desc { color: #94a3b8; font-size: 13px; margin-bottom: 14px; line-height: 1.5; }
  .ferr-card label { font-size: 12px; }
  .ferr-card input, .ferr-card textarea, .ferr-card select { margin-bottom: 10px; font-size: 13px; padding: 8px 10px; }
  .ferr-card button { background: #334155; color: #e2e8f0; border: none; padding: 9px 14px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 500; width: 100%; }
  .ferr-card button.primary { background: #6366f1; color: #fff; }
  .ferr-card button.primary:hover { background: #4f46e5; }
  .cp-flag { background: #7f1d1d; color: #fff; padding: 8px 12px; border-radius: 6px; margin-bottom: 6px; font-size: 13px; }
  .cp-ok { background: #064e3b; color: #fff; padding: 12px; border-radius: 6px; font-size: 13px; text-align: center; }
  @media (max-width: 900px) {
    .layout { grid-template-columns: 1fr; height: auto; }
    .editor { border-right: none; }
    iframe { min-height: 520px; }
  }
</style>
</head>
<body>

<header>
  <h1><?= htmlspecialchars(NOME_PAINEL) ?></h1>
  <div class="actions">
    <span style="color:rgba(255,255,255,.7);font-size:12px;">v1.0</span>
    <a href="logout.php">Sair</a>
  </div>
</header>

<div class="tabs">
  <div class="tab active" data-panel="criar">✏️ Criar / Editar</div>
  <div class="tab" data-panel="lista">📁 Minhas Páginas</div>
  <div class="tab" data-panel="ferramentas">🧰 Ferramentas</div>
</div>

<!-- PAINEL: CRIAR/EDITAR -->
<div class="panel active" id="painel-criar">
  <div class="layout">
    <div class="editor">

      <div class="section" style="background:linear-gradient(135deg,#6366f1,#8b5cf6);padding:18px;border-radius:10px;">
        <h2 style="color:#fff;">✨ Criar com IA (1 frase → página pronta)</h2>
        <div style="color:rgba(255,255,255,.85);font-size:13px;margin-bottom:10px;">Descreve sua oferta numa frase e a IA preenche tudo: título, copy, depoimentos, FAQ, benefícios.</div>
        <textarea id="ai_brief" placeholder="Ex: curso de emagrecimento em 30 dias para mulheres acima de 40 anos, com receitas e treinos em casa" style="background:rgba(0,0,0,.25);border-color:rgba(255,255,255,.2);color:#fff;"></textarea>
        <button onclick="iaMagic()" style="width:100%;background:#fff;color:#6366f1;border:none;padding:12px;border-radius:8px;font-weight:700;cursor:pointer;font-size:14px;">🪄 Gerar página com IA</button>
      </div>

      <div class="section">
        <h2>1. Modelo</h2>
        <div class="templates" id="templates">
          <div class="tpl active" data-tpl="vendaspro"><div class="tpl-name">⭐ Vendas Pro</div><div class="tpl-desc">Página completa de vendas</div></div>
          <div class="tpl" data-tpl="presell"><div class="tpl-name">Presell</div><div class="tpl-desc">Pré-venda direta</div></div>
          <div class="tpl" data-tpl="vsl"><div class="tpl-name">VSL</div><div class="tpl-desc">Vídeo + CTA</div></div>
          <div class="tpl" data-tpl="quiz"><div class="tpl-name">Quiz</div><div class="tpl-desc">Pergunta inicial</div></div>
          <div class="tpl" data-tpl="advertorial"><div class="tpl-name">Advertorial</div><div class="tpl-desc">Estilo notícia</div></div>
          <div class="tpl" data-tpl="review"><div class="tpl-name">Review</div><div class="tpl-desc">Análise de produto</div></div>
          <div class="tpl" data-tpl="ghost"><div class="tpl-name">👻 Ghost</div><div class="tpl-desc">Redireciona em X segundos</div></div>
          <div class="tpl" data-tpl="cookie"><div class="tpl-name">🍪 Cookie Redirect</div><div class="tpl-desc">Cria cookie + redireciona</div></div>
        </div>
      </div>

      <div class="section">
        <h2>2. Conteúdo</h2>
        <label>Título principal</label>
        <input type="text" id="titulo" value="Descubra o método que está mudando vidas">

        <label>Subtítulo</label>
        <input type="text" id="subtitulo" value="Veja como milhares de pessoas estão conseguindo resultados reais em apenas alguns dias">

        <label>URL da imagem</label>
        <input type="url" id="imagem" value="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=800">
        <div class="helper">Use Unsplash, Pexels, ou hospede sua imagem.</div>

        <label>Texto da página</label>
        <textarea id="texto">Se você está cansado de tentar de tudo e não ver resultado, este pode ser o conteúdo mais importante que você vai ler hoje.

Milhares de pessoas já transformaram suas rotinas usando este método simples e comprovado. Não importa sua idade ou experiência — funciona para quem realmente quer mudar.

Clique no botão abaixo e descubra agora como começar.</textarea>

        <label>Texto do botão (CTA)</label>
        <input type="text" id="cta" value="QUERO SABER MAIS AGORA">

        <label>Link de destino (URL)</label>
        <input type="url" id="link" value="https://exemplo.com/oferta">
      </div>

      <!-- Campos específicos do Vendas Pro -->
      <div class="section" id="vendaspro-extras">
        <h2>🔥 Detalhes da Oferta (Vendas Pro)</h2>

        <label>Nome do produto</label>
        <input type="text" id="vp_produto" value="Super Método 5.0">

        <div class="row">
          <div>
            <label>Preço atual (R$)</label>
            <input type="text" id="vp_preco" value="197,00">
          </div>
          <div>
            <label>Preço antigo (riscado)</label>
            <input type="text" id="vp_precoAntigo" value="497,00">
          </div>
        </div>

        <label>Parcelamento</label>
        <input type="text" id="vp_parcelamento" value="ou 12x de R$ 19,90 sem juros">

        <label>Dias de garantia</label>
        <input type="text" id="vp_garantia" value="7">

        <label>Benefícios (um por linha — vão virar a lista de "o que você recebe")</label>
        <textarea id="vp_beneficios">Acesso vitalício ao método completo
Bônus #1: Modelos prontos para usar
Bônus #2: Comunidade exclusiva no grupo
Bônus #3: Suporte direto pelo WhatsApp
Atualizações gratuitas para sempre
Certificado de conclusão</textarea>

        <label>Problemas que seu cliente enfrenta (um por linha)</label>
        <textarea id="vp_problemas">Tenta de tudo e não vê resultado
Está cansado de promessas vazias
Não sabe por onde começar
Tem medo de investir e se arrepender</textarea>

        <label>Estatísticas (3 itens — número | descrição, um por linha)</label>
        <textarea id="vp_stats">+100.000 | Alunos transformados
+15.000 | Avaliações 5 estrelas
98% | Taxa de satisfação</textarea>

        <label>Depoimentos (3 itens — nome | texto, um por linha)</label>
        <textarea id="vp_depoimentos">Maria S. | Mudou minha vida! Recomendo de olhos fechados, vale cada centavo.
João P. | Em 30 dias já comecei a ver resultado. Não acreditei quando vi.
Ana R. | Era exatamente o que eu precisava. Suporte excelente e conteúdo completo.</textarea>

        <label>FAQ (pergunta | resposta, um por linha)</label>
        <textarea id="vp_faq">Funciona para iniciantes? | Sim! O método foi pensado para qualquer pessoa, mesmo sem experiência prévia.
Quanto tempo leva para ver resultado? | Os primeiros resultados costumam aparecer entre 7 e 30 dias.
Como recebo o acesso? | Imediatamente após a confirmação do pagamento, por e-mail.
E se eu não gostar? | Você tem garantia incondicional. É só pedir e devolvemos seu dinheiro.</textarea>
      </div>

      <div class="section">
        <h2>3. Estilo</h2>
        <div class="row">
          <div>
            <label>Cor principal</label>
            <input type="color" id="corPrincipal" value="#16a34a">
          </div>
          <div>
            <label>Cor do botão</label>
            <input type="color" id="corBotao" value="#f97316">
          </div>
        </div>
        <label>Fonte</label>
        <select id="fonte">
          <option value="system-ui, -apple-system, sans-serif">Padrão do sistema</option>
          <option value="'Inter', sans-serif">Inter</option>
          <option value="'Roboto', sans-serif">Roboto</option>
          <option value="'Poppins', sans-serif">Poppins</option>
          <option value="Georgia, serif">Georgia (serifa)</option>
        </select>
      </div>

      <div class="section">
        <h2>4. Pixel / Rastreamento (opcional)</h2>
        <label>Facebook Pixel</label>
        <input type="text" id="fbpixel" placeholder="Ex: 1234567890123456">
        <label>Google Analytics</label>
        <input type="text" id="ga" placeholder="Ex: G-XXXXXXXXXX">
      </div>
    </div>

    <div class="preview-wrap">
      <div class="preview-bar">
        <input type="text" id="slug" placeholder="nome-da-pagina (ex: oferta-emagrecimento)">
        <button class="primary" onclick="salvarPagina()">💾 Salvar no Meu Site</button>
        <button onclick="baixar()">Baixar HTML</button>
        <button onclick="abrirNovaAba()">Abrir</button>
        <button onclick="novoPagina()">Novo</button>
      </div>
      <iframe id="preview"></iframe>
    </div>
  </div>
</div>

<!-- PAINEL: LISTA DE PÁGINAS -->
<div class="panel" id="painel-lista">
  <div class="lista">
    <h2>Minhas Páginas Salvas</h2>
    <div class="sub">Todas as páginas que você criou ficam aqui. Cada uma tem URL própria no seu domínio.</div>
    <div id="grid-paginas" class="grid"></div>
  </div>
</div>

<!-- PAINEL: FERRAMENTAS -->
<div class="panel" id="painel-ferramentas">
  <div class="lista">
    <h2>Ferramentas Extras</h2>
    <div class="sub">Geradores e utilitários pra montar suas campanhas completas.</div>

    <div class="ferramentas-grid">

      <!-- POLÍTICA DE PRIVACIDADE -->
      <div class="ferr-card">
        <h3>📜 Política de Privacidade</h3>
        <p class="ferr-desc">Gera uma política de privacidade pronta pra LGPD/GDPR. Obrigatória pra rodar tráfego no Google e Facebook.</p>
        <label>Nome da sua empresa/site</label>
        <input type="text" id="pp_empresa" value="Minha Empresa">
        <label>E-mail de contato</label>
        <input type="email" id="pp_email" value="contato@meusite.com">
        <label>URL do seu site</label>
        <input type="url" id="pp_site" value="https://meusite.com">
        <button class="primary" onclick="gerarPrivacidade()">Gerar e salvar página</button>
      </div>

      <!-- TERMOS DE USO -->
      <div class="ferr-card">
        <h3>📋 Termos de Uso</h3>
        <p class="ferr-desc">Termos de uso prontos pra adicionar ao rodapé do seu site/oferta.</p>
        <label>Nome da empresa</label>
        <input type="text" id="tu_empresa" value="Minha Empresa">
        <label>E-mail de contato</label>
        <input type="email" id="tu_email" value="contato@meusite.com">
        <label>URL do site</label>
        <input type="url" id="tu_site" value="https://meusite.com">
        <button class="primary" onclick="gerarTermos()">Gerar e salvar página</button>
      </div>

      <!-- BOTÃO WHATSAPP -->
      <div class="ferr-card">
        <h3>💬 Botão WhatsApp Flutuante</h3>
        <p class="ferr-desc">Gera o código pra colocar um botão de WhatsApp flutuante em qualquer página HTML.</p>
        <label>Número (com DDI e DDD, sem espaço)</label>
        <input type="text" id="wp_numero" value="5511999999999">
        <label>Mensagem inicial</label>
        <input type="text" id="wp_msg" value="Olá! Tenho interesse na oferta.">
        <button class="primary" onclick="gerarBotaoWhatsApp()">Mostrar código</button>
        <textarea id="wp_resultado" placeholder="O código aparece aqui..." readonly style="margin-top:12px;min-height:120px;font-family:monospace;font-size:12px;"></textarea>
      </div>

      <!-- VERIFICADOR DE COMPLIANCE -->
      <div class="ferr-card">
        <h3>🛡️ Verificador de Compliance</h3>
        <p class="ferr-desc">Cola o texto da sua página e descobre palavras que costumam dar reprovação no Google Ads / Facebook Ads.</p>
        <textarea id="cp_texto" placeholder="Cole aqui o texto da página..." style="min-height:140px;"></textarea>
        <button class="primary" onclick="verificarCompliance()">Verificar</button>
        <div id="cp_resultado" style="margin-top:12px;"></div>
      </div>

      <!-- GERADOR DE PIXEL -->
      <div class="ferr-card">
        <h3>📊 Código Pixel + GA</h3>
        <p class="ferr-desc">Gera o código pronto pra colar no &lt;head&gt; de qualquer página externa.</p>
        <label>Facebook Pixel ID</label>
        <input type="text" id="px_fb" placeholder="123456789012345">
        <label>Google Analytics ID</label>
        <input type="text" id="px_ga" placeholder="G-XXXXXXXXXX">
        <button class="primary" onclick="gerarCodigoPixel()">Gerar código</button>
        <textarea id="px_resultado" readonly style="margin-top:12px;min-height:140px;font-family:monospace;font-size:12px;"></textarea>
      </div>

      <!-- VALIDADOR DE PÁGINA (IA) -->
      <div class="ferr-card" style="grid-column:span 2;background:linear-gradient(135deg,#1e293b,#312e81);border-color:#6366f1;">
        <h3>🤖 Auditoria de Página com IA</h3>
        <p class="ferr-desc">Cola a URL da sua página (ou usa a aberta no editor) e a IA analisa o que pode causar reprovação no Google Ads e dá sugestões de correção.</p>
        <button class="primary" onclick="iaAuditarAtual()">Analisar página aberta no editor</button>
        <div id="auditoria_resultado" style="margin-top:14px;"></div>
      </div>

      <!-- VALIDADOR DE DOMÍNIO -->
      <div class="ferr-card" style="grid-column:span 2;">
        <h3>🌐 Validador de Domínio / URL</h3>
        <p class="ferr-desc">Verifica SSL, DNS, velocidade, mobile, meta tags, política de privacidade — tudo que o Google checa antes de aprovar uma campanha.</p>
        <label>URL completa (com https://)</label>
        <input type="url" id="vd_url" placeholder="https://meudominio.com/pagina">
        <button class="primary" onclick="validarDominio()">Validar agora</button>
        <div id="vd_resultado" style="margin-top:14px;"></div>
      </div>

      <!-- ENCURTADOR / LINK DE AFILIADO -->
      <div class="ferr-card">
        <h3>🔗 Link Cloaker</h3>
        <p class="ferr-desc">Cria uma página de redirecionamento no seu domínio que esconde o link de afiliado.</p>
        <label>Slug (URL curta)</label>
        <input type="text" id="ck_slug" placeholder="oferta1" value="link1">
        <label>Link de destino (afiliado)</label>
        <input type="url" id="ck_destino" placeholder="https://hotmart.com/...">
        <label>
          <input type="checkbox" id="ck_cookie" checked> Salvar cookie (para atribuição)
        </label>
        <button class="primary" onclick="gerarCloaker()" style="margin-top:10px;">Criar página de redirect</button>
      </div>

    </div>
  </div>
</div>

<div id="toast" class="toast"></div>

<script>
const URL_BASE = <?= json_encode(urlBase()) ?>;
let modeloAtual = 'presell';
let slugEditando = null;

// === Tabs ===
document.querySelectorAll('.tab').forEach(t => {
  t.addEventListener('click', () => {
    document.querySelectorAll('.tab').forEach(x => x.classList.remove('active'));
    document.querySelectorAll('.panel').forEach(x => x.classList.remove('active'));
    t.classList.add('active');
    document.getElementById('painel-' + t.dataset.panel).classList.add('active');
    if (t.dataset.panel === 'lista') carregarLista();
  });
});

// === Modelos ===
document.querySelectorAll('.tpl').forEach(el => {
  el.addEventListener('click', () => {
    document.querySelectorAll('.tpl').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    modeloAtual = el.dataset.tpl;
    ajustarCamposVisiveis();
    atualizar();
  });
});

document.querySelectorAll('#painel-criar input, #painel-criar textarea, #painel-criar select').forEach(el => {
  if (el.id !== 'slug') el.addEventListener('input', atualizar);
});

// === Toast ===
function toast(msg, erro = false) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.className = 'toast show' + (erro ? ' erro' : '');
  clearTimeout(window._toastTimer);
  window._toastTimer = setTimeout(() => t.classList.remove('show'), 3000);
}

// === Geração de HTML ===
function escapeHtml(s) {
  return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

function dadosAtuais() {
  return {
    modelo: modeloAtual,
    titulo: document.getElementById('titulo').value,
    subtitulo: document.getElementById('subtitulo').value,
    imagem: document.getElementById('imagem').value,
    texto: document.getElementById('texto').value,
    cta: document.getElementById('cta').value,
    link: document.getElementById('link').value,
    corPrincipal: document.getElementById('corPrincipal').value,
    corBotao: document.getElementById('corBotao').value,
    fonte: document.getElementById('fonte').value,
    fbpixel: document.getElementById('fbpixel').value.trim(),
    ga: document.getElementById('ga').value.trim(),
    vp_produto: document.getElementById('vp_produto').value,
    vp_preco: document.getElementById('vp_preco').value,
    vp_precoAntigo: document.getElementById('vp_precoAntigo').value,
    vp_parcelamento: document.getElementById('vp_parcelamento').value,
    vp_garantia: document.getElementById('vp_garantia').value,
    vp_beneficios: document.getElementById('vp_beneficios').value,
    vp_problemas: document.getElementById('vp_problemas').value,
    vp_stats: document.getElementById('vp_stats').value,
    vp_depoimentos: document.getElementById('vp_depoimentos').value,
    vp_faq: document.getElementById('vp_faq').value
  };
}

function preencherCampos(d) {
  document.getElementById('titulo').value = d.titulo || '';
  document.getElementById('subtitulo').value = d.subtitulo || '';
  document.getElementById('imagem').value = d.imagem || '';
  document.getElementById('texto').value = d.texto || '';
  document.getElementById('cta').value = d.cta || '';
  document.getElementById('link').value = d.link || '';
  document.getElementById('corPrincipal').value = d.corPrincipal || '#16a34a';
  document.getElementById('corBotao').value = d.corBotao || '#f97316';
  document.getElementById('fonte').value = d.fonte || 'system-ui, -apple-system, sans-serif';
  document.getElementById('fbpixel').value = d.fbpixel || '';
  document.getElementById('ga').value = d.ga || '';
  document.getElementById('vp_produto').value = d.vp_produto || '';
  document.getElementById('vp_preco').value = d.vp_preco || '';
  document.getElementById('vp_precoAntigo').value = d.vp_precoAntigo || '';
  document.getElementById('vp_parcelamento').value = d.vp_parcelamento || '';
  document.getElementById('vp_garantia').value = d.vp_garantia || '7';
  document.getElementById('vp_beneficios').value = d.vp_beneficios || '';
  document.getElementById('vp_problemas').value = d.vp_problemas || '';
  document.getElementById('vp_stats').value = d.vp_stats || '';
  document.getElementById('vp_depoimentos').value = d.vp_depoimentos || '';
  document.getElementById('vp_faq').value = d.vp_faq || '';
  modeloAtual = d.modelo || 'vendaspro';
  document.querySelectorAll('.tpl').forEach(t => t.classList.toggle('active', t.dataset.tpl === modeloAtual));
  ajustarCamposVisiveis();
  atualizar();
}

function ajustarCamposVisiveis() {
  document.getElementById('vendaspro-extras').style.display = (modeloAtual === 'vendaspro') ? '' : 'none';
}

function trackingScripts(d) {
  let out = '';
  if (d.fbpixel) {
    out += `\n<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','${d.fbpixel}');fbq('track','PageView');<\/script>`;
  }
  if (d.ga) {
    out += `\n<script async src="https://www.googletagmanager.com/gtag/js?id=${d.ga}"><\/script>\n<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','${d.ga}');<\/script>`;
  }
  return out;
}

function gerarPresell(d) {
  const ps = d.texto.split('\n').filter(p => p.trim()).map(p => `<p>${escapeHtml(p)}</p>`).join('\n');
  return `<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>${escapeHtml(d.titulo)}</title>${trackingScripts(d)}
<style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:${d.fonte};background:#f8fafc;color:#1f2937;line-height:1.6}.container{max-width:720px;margin:0 auto;background:#fff;min-height:100vh}.header{background:${d.corPrincipal};color:#fff;padding:24px 20px;text-align:center}.header h1{font-size:26px;font-weight:800;line-height:1.3;margin-bottom:8px}.header p{font-size:16px;opacity:.95}.hero-img{width:100%;height:auto;display:block}.content{padding:28px 22px}.content p{margin-bottom:16px;font-size:17px;color:#374151}.cta-wrap{text-align:center;margin:32px 0 20px}.cta{display:inline-block;background:${d.corBotao};color:#fff;text-decoration:none;padding:18px 36px;font-size:18px;font-weight:700;border-radius:8px;text-transform:uppercase;letter-spacing:.5px;box-shadow:0 6px 18px rgba(0,0,0,.15)}.footer{text-align:center;padding:20px;font-size:12px;color:#9ca3af;border-top:1px solid #e5e7eb}@media(max-width:600px){.header h1{font-size:22px}.content p{font-size:16px}.cta{padding:16px 26px;font-size:16px}}</style>
</head><body><div class="container"><div class="header"><h1>${escapeHtml(d.titulo)}</h1><p>${escapeHtml(d.subtitulo)}</p></div>${d.imagem ? `<img class="hero-img" src="${escapeHtml(d.imagem)}" alt="">` : ''}<div class="content">${ps}<div class="cta-wrap"><a href="${escapeHtml(d.link)}" class="cta">${escapeHtml(d.cta)}</a></div></div><div class="footer">© ${new Date().getFullYear()} — Todos os direitos reservados</div></div></body></html>`;
}

function gerarVSL(d) {
  const ps = d.texto.split('\n').filter(p => p.trim()).map(p => `<p>${escapeHtml(p)}</p>`).join('\n');
  return `<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>${escapeHtml(d.titulo)}</title>${trackingScripts(d)}
<style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:${d.fonte};background:#0a0a0a;color:#f1f5f9;line-height:1.6}.container{max-width:780px;margin:0 auto;padding:30px 20px;text-align:center}h1{font-size:30px;font-weight:800;margin-bottom:14px;line-height:1.25}.sub{font-size:18px;color:#cbd5e1;margin-bottom:28px}.video-box{background:#1e293b;border-radius:12px;overflow:hidden;margin-bottom:28px;aspect-ratio:16/9;display:flex;align-items:center;justify-content:center}.video-box img{width:100%;height:100%;object-fit:cover}.content{text-align:left;background:#1e293b;padding:24px;border-radius:12px;margin-bottom:28px}.content p{margin-bottom:14px;color:#e2e8f0;font-size:16px}.cta{display:inline-block;background:${d.corBotao};color:#fff;text-decoration:none;padding:20px 44px;font-size:19px;font-weight:800;border-radius:50px;text-transform:uppercase;letter-spacing:.5px;animation:pulse 2s infinite}@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.04)}}.footer{margin-top:40px;font-size:12px;color:#64748b}@media(max-width:600px){h1{font-size:24px}.cta{padding:16px 28px;font-size:16px}}</style>
</head><body><div class="container"><h1 style="color:${d.corPrincipal};">${escapeHtml(d.titulo)}</h1><div class="sub">${escapeHtml(d.subtitulo)}</div><div class="video-box">${d.imagem ? `<img src="${escapeHtml(d.imagem)}" alt="">` : '<span style="color:#64748b;">Adicione o link do vídeo</span>'}</div><div class="content">${ps}</div><a href="${escapeHtml(d.link)}" class="cta">${escapeHtml(d.cta)}</a><div class="footer">© ${new Date().getFullYear()}</div></div></body></html>`;
}

function gerarQuiz(d) {
  return `<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>${escapeHtml(d.titulo)}</title>${trackingScripts(d)}
<style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:${d.fonte};background:linear-gradient(135deg,${d.corPrincipal},#1e293b);color:#fff;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}.card{background:#fff;color:#1f2937;max-width:520px;width:100%;padding:36px 28px;border-radius:16px;text-align:center;box-shadow:0 20px 50px rgba(0,0,0,.3)}.icon{width:80px;height:80px;border-radius:50%;object-fit:cover;margin:0 auto 18px;display:block}h1{font-size:24px;font-weight:800;margin-bottom:12px;color:#111827;line-height:1.3}.sub{color:#6b7280;margin-bottom:26px;font-size:15px}.options{display:flex;flex-direction:column;gap:10px}.opt{background:#f3f4f6;border:2px solid transparent;padding:16px;border-radius:10px;cursor:pointer;font-size:16px;font-weight:600;color:#374151;text-decoration:none;display:block;transition:all .15s}.opt:hover{border-color:${d.corBotao};background:#fff;transform:translateX(4px)}.footer{margin-top:22px;font-size:11px;color:#9ca3af}</style>
</head><body><div class="card">${d.imagem ? `<img class="icon" src="${escapeHtml(d.imagem)}" alt="">` : ''}<h1>${escapeHtml(d.titulo)}</h1><div class="sub">${escapeHtml(d.subtitulo)}</div><div class="options"><a href="${escapeHtml(d.link)}" class="opt">✅ Sim, quero saber</a><a href="${escapeHtml(d.link)}" class="opt">🤔 Talvez, me mostra</a><a href="${escapeHtml(d.link)}" class="opt">🔥 ${escapeHtml(d.cta)}</a></div><div class="footer">© ${new Date().getFullYear()}</div></div></body></html>`;
}

function gerarAdvertorial(d) {
  const ps = d.texto.split('\n').filter(p => p.trim()).map(p => `<p>${escapeHtml(p)}</p>`).join('\n');
  return `<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>${escapeHtml(d.titulo)}</title>${trackingScripts(d)}
<style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:${d.fonte};background:#fff;color:#222;line-height:1.7}.topbar{background:${d.corPrincipal};color:#fff;padding:10px 20px;font-size:13px;font-weight:700;letter-spacing:1px;text-transform:uppercase}.container{max-width:700px;margin:0 auto;padding:30px 22px}.meta{font-size:13px;color:#888;margin-bottom:10px}h1{font-size:32px;font-weight:800;color:#111;margin-bottom:14px;line-height:1.25}.sub{font-size:19px;color:#444;margin-bottom:22px;font-style:italic}.hero-img{width:100%;border-radius:6px;margin-bottom:8px}.caption{font-size:12px;color:#999;margin-bottom:22px}.content p{font-size:18px;margin-bottom:16px;color:#333}.cta-wrap{text-align:center;margin:36px 0;padding:24px;background:#fff8e1;border-left:4px solid ${d.corBotao};border-radius:4px}.cta{display:inline-block;background:${d.corBotao};color:#fff;text-decoration:none;padding:16px 32px;font-size:17px;font-weight:700;border-radius:4px;margin-top:10px}.footer{border-top:1px solid #eee;padding:18px 22px;text-align:center;font-size:12px;color:#999;max-width:700px;margin:0 auto}</style>
</head><body><div class="topbar">📰 NOTÍCIA EM DESTAQUE</div><div class="container"><div class="meta">Publicado em ${new Date().toLocaleDateString('pt-BR')} • Atualizado agora</div><h1>${escapeHtml(d.titulo)}</h1><div class="sub">${escapeHtml(d.subtitulo)}</div>${d.imagem ? `<img class="hero-img" src="${escapeHtml(d.imagem)}" alt=""><div class="caption">Foto: divulgação</div>` : ''}<div class="content">${ps}<div class="cta-wrap"><strong style="display:block;margin-bottom:6px;">Saiba mais clicando abaixo:</strong><a href="${escapeHtml(d.link)}" class="cta">${escapeHtml(d.cta)}</a></div></div></div><div class="footer">© ${new Date().getFullYear()} — Conteúdo informativo</div></body></html>`;
}

function gerarVendasPro(d) {
  const parseLinhas = (txt) => txt.split('\n').map(l => l.trim()).filter(Boolean);
  const splitPipe = (l, n=2) => l.split('|').map(s => s.trim()).concat(Array(n).fill('')).slice(0, n);

  const problemas = parseLinhas(d.vp_problemas || '');
  const beneficios = parseLinhas(d.vp_beneficios || '');
  const stats = parseLinhas(d.vp_stats || '').map(l => splitPipe(l, 2));
  const depoimentos = parseLinhas(d.vp_depoimentos || '').map(l => splitPipe(l, 2));
  const faq = parseLinhas(d.vp_faq || '').map(l => splitPipe(l, 2));

  const cor1 = d.corPrincipal;
  const cor2 = d.corBotao;

  const problemasHtml = problemas.map(p => `<li>❌ ${escapeHtml(p)}</li>`).join('');
  const beneficiosHtml = beneficios.map(b => `<li>✅ ${escapeHtml(b)}</li>`).join('');
  const statsHtml = stats.map(([n,t]) => `<div class="stat"><div class="stat-n">${escapeHtml(n)}</div><div class="stat-t">${escapeHtml(t)}</div></div>`).join('');
  const depoimentosHtml = depoimentos.map(([nome, txt]) => `
    <div class="dep">
      <div class="stars">★★★★★</div>
      <p>"${escapeHtml(txt)}"</p>
      <div class="dep-nome">— ${escapeHtml(nome)}</div>
    </div>`).join('');
  const faqHtml = faq.map(([q, a], i) => `
    <details class="faq-item"${i === 0 ? ' open' : ''}>
      <summary>${escapeHtml(q)}</summary>
      <div class="faq-resp">${escapeHtml(a)}</div>
    </details>`).join('');

  const heroImg = d.imagem ? `<img class="hero-img" src="${escapeHtml(d.imagem)}" alt="${escapeHtml(d.vp_produto)}">` : '';

  return `<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>${escapeHtml(d.titulo)}</title>${trackingScripts(d)}
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:${d.fonte};background:#0a1628;color:#e6edf5;line-height:1.6;-webkit-font-smoothing:antialiased}
img{max-width:100%;display:block}
a{color:inherit;text-decoration:none}
.wrap{max-width:1100px;margin:0 auto;padding:0 20px}
.btn-cta{display:inline-block;background:${cor2};color:#fff;font-weight:800;text-transform:uppercase;letter-spacing:.5px;padding:18px 32px;border-radius:8px;font-size:17px;box-shadow:0 8px 24px rgba(0,0,0,.35);transition:transform .15s;animation:pulse 2.4s infinite}
.btn-cta:hover{transform:translateY(-2px)}
@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.03)}}
.section{padding:60px 0}
.titulo-sec{font-size:32px;font-weight:800;text-align:center;margin-bottom:14px;color:#fff;line-height:1.2}
.titulo-sec span{color:${cor1}}
.sub-sec{text-align:center;color:#94a3b8;font-size:17px;margin-bottom:40px;max-width:720px;margin-left:auto;margin-right:auto}
/* HERO */
.hero{background:linear-gradient(180deg,#0a1628 0%,#0f1e36 100%);padding:50px 0 60px;text-align:center;border-bottom:1px solid #1f2d44}
.hero-badge{display:inline-block;background:rgba(255,255,255,.08);color:${cor1};padding:6px 16px;border-radius:30px;font-size:13px;font-weight:600;margin-bottom:20px;border:1px solid rgba(255,255,255,.1)}
.hero h1{font-size:42px;font-weight:900;line-height:1.15;color:#fff;margin-bottom:18px;max-width:880px;margin-left:auto;margin-right:auto}
.hero h1 .destaque{color:${cor1}}
.hero .sub{font-size:19px;color:#cbd5e1;margin-bottom:32px;max-width:720px;margin-left:auto;margin-right:auto}
.hero-img{margin:0 auto 32px;max-height:340px;border-radius:14px;box-shadow:0 20px 50px rgba(0,0,0,.4)}
.hero-stats{display:flex;justify-content:center;gap:30px;flex-wrap:wrap;margin-top:30px;padding-top:24px;border-top:1px solid rgba(255,255,255,.08)}
.stat{text-align:center}
.stat-n{font-size:28px;font-weight:800;color:${cor1};margin-bottom:4px}
.stat-t{font-size:13px;color:#94a3b8}
/* PROBLEMAS */
.problemas{background:#0c1b2e}
.problemas-list{max-width:680px;margin:0 auto;list-style:none}
.problemas-list li{background:#13243d;padding:16px 20px;border-radius:8px;margin-bottom:10px;font-size:16px;color:#e2e8f0;border-left:4px solid #ef4444}
/* SOLUCAO */
.solucao{background:#0a1628}
.solucao-card{background:linear-gradient(135deg,${cor1}15,${cor1}05);border:1px solid ${cor1}40;border-radius:14px;padding:34px 28px;max-width:760px;margin:0 auto;text-align:center}
.solucao-card p{font-size:17px;color:#e2e8f0;margin-bottom:14px}
/* BENEFICIOS */
.beneficios{background:#0c1b2e}
.beneficios-list{max-width:680px;margin:0 auto;list-style:none}
.beneficios-list li{background:#13243d;padding:14px 20px;border-radius:8px;margin-bottom:8px;font-size:16px;color:#e2e8f0;border-left:4px solid ${cor1}}
/* DEPOIMENTOS */
.depoimentos{background:#0a1628}
.dep-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;max-width:980px;margin:0 auto}
.dep{background:#13243d;padding:24px;border-radius:12px;border:1px solid #1f2d44}
.dep .stars{color:#fbbf24;font-size:18px;margin-bottom:10px}
.dep p{color:#cbd5e1;font-size:15px;margin-bottom:14px;font-style:italic}
.dep-nome{font-weight:700;color:#fff;font-size:14px}
/* OFERTA */
.oferta{background:linear-gradient(135deg,#0f1e36,#0a1628);text-align:center}
.oferta-card{background:#13243d;border:2px solid ${cor1};border-radius:18px;padding:40px 28px;max-width:520px;margin:0 auto;position:relative;box-shadow:0 20px 50px rgba(0,0,0,.4)}
.oferta-tag{position:absolute;top:-14px;left:50%;transform:translateX(-50%);background:${cor2};color:#fff;padding:6px 18px;border-radius:20px;font-size:12px;font-weight:800;letter-spacing:1px}
.oferta-nome{font-size:22px;font-weight:800;color:#fff;margin-bottom:6px;margin-top:4px}
.oferta-preco-antigo{color:#94a3b8;text-decoration:line-through;font-size:18px;margin:14px 0 4px}
.oferta-preco{font-size:48px;font-weight:900;color:${cor1};line-height:1}
.oferta-preco small{font-size:22px;vertical-align:top;margin-right:4px}
.oferta-parc{color:#cbd5e1;font-size:15px;margin:8px 0 22px}
.oferta-list{text-align:left;list-style:none;margin:24px 0 28px}
.oferta-list li{padding:8px 0;color:#e2e8f0;font-size:15px;border-bottom:1px dashed #1f2d44}
.oferta-list li:last-child{border-bottom:none}
/* GARANTIA */
.garantia{background:#0c1b2e;text-align:center}
.garantia-box{max-width:680px;margin:0 auto;background:#13243d;border:2px dashed ${cor1};border-radius:14px;padding:28px;display:flex;align-items:center;gap:24px;text-align:left}
.garantia-selo{flex-shrink:0;width:90px;height:90px;border-radius:50%;background:${cor1};color:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;font-weight:900}
.garantia-selo .n{font-size:30px;line-height:1}
.garantia-selo .d{font-size:11px;text-transform:uppercase;letter-spacing:1px}
.garantia-box h3{color:#fff;font-size:20px;margin-bottom:6px}
.garantia-box p{color:#cbd5e1;font-size:15px}
/* FAQ */
.faq{background:#0a1628}
.faq-list{max-width:760px;margin:0 auto}
.faq-item{background:#13243d;border-radius:10px;margin-bottom:10px;padding:0;overflow:hidden;border:1px solid #1f2d44}
.faq-item summary{padding:18px 22px;cursor:pointer;font-weight:600;color:#fff;font-size:16px;list-style:none;position:relative;padding-right:50px}
.faq-item summary::-webkit-details-marker{display:none}
.faq-item summary::after{content:"+";position:absolute;right:22px;top:50%;transform:translateY(-50%);font-size:22px;color:${cor1};font-weight:300}
.faq-item[open] summary::after{content:"−"}
.faq-resp{padding:0 22px 18px;color:#cbd5e1;font-size:15px;line-height:1.7}
/* CTA FINAL */
.cta-final{background:linear-gradient(135deg,${cor1},${cor1}cc);text-align:center;padding:70px 20px}
.cta-final h2{font-size:32px;font-weight:900;color:#fff;margin-bottom:14px;max-width:720px;margin-left:auto;margin-right:auto;line-height:1.2}
.cta-final p{color:rgba(255,255,255,.95);font-size:17px;margin-bottom:28px;max-width:600px;margin-left:auto;margin-right:auto}
.cta-final .btn-cta{background:#fff;color:${cor1};font-size:19px;padding:20px 40px}
/* FOOTER */
footer{background:#06101e;padding:30px 20px;text-align:center;color:#64748b;font-size:13px;border-top:1px solid #1f2d44}
/* MOBILE */
@media(max-width:700px){
  .hero h1{font-size:30px}
  .hero .sub{font-size:16px}
  .titulo-sec{font-size:24px}
  .oferta-preco{font-size:38px}
  .garantia-box{flex-direction:column;text-align:center}
  .btn-cta{padding:16px 24px;font-size:15px}
  .section{padding:40px 0}
}
</style>
</head>
<body>

<!-- HERO -->
<section class="hero">
  <div class="wrap">
    <div class="hero-badge">🚀 ${escapeHtml(d.vp_produto)}</div>
    <h1>${escapeHtml(d.titulo)}</h1>
    <p class="sub">${escapeHtml(d.subtitulo)}</p>
    ${heroImg}
    <a href="${escapeHtml(d.link)}" class="btn-cta">${escapeHtml(d.cta)}</a>
    ${stats.length ? `<div class="hero-stats">${statsHtml}</div>` : ''}
  </div>
</section>

${problemas.length ? `
<!-- PROBLEMAS -->
<section class="section problemas">
  <div class="wrap">
    <h2 class="titulo-sec">Você se identifica com <span>algum desses problemas?</span></h2>
    <p class="sub-sec">Se respondeu "sim" para qualquer um deles, este conteúdo foi feito pra você.</p>
    <ul class="problemas-list">${problemasHtml}</ul>
  </div>
</section>` : ''}

<!-- SOLUCAO -->
<section class="section solucao">
  <div class="wrap">
    <h2 class="titulo-sec">A <span>solução definitiva</span> está aqui</h2>
    <div class="solucao-card">
      ${d.texto.split('\n').filter(p => p.trim()).map(p => `<p>${escapeHtml(p)}</p>`).join('')}
      <div style="margin-top:24px;"><a href="${escapeHtml(d.link)}" class="btn-cta">${escapeHtml(d.cta)}</a></div>
    </div>
  </div>
</section>

${beneficios.length ? `
<!-- BENEFICIOS -->
<section class="section beneficios">
  <div class="wrap">
    <h2 class="titulo-sec">Veja <span>tudo o que você recebe</span></h2>
    <p class="sub-sec">Tudo isso por um único valor, com acesso imediato.</p>
    <ul class="beneficios-list">${beneficiosHtml}</ul>
  </div>
</section>` : ''}

${depoimentos.length ? `
<!-- DEPOIMENTOS -->
<section class="section depoimentos">
  <div class="wrap">
    <h2 class="titulo-sec">O que dizem <span>quem já comprou</span></h2>
    <div class="dep-grid">${depoimentosHtml}</div>
  </div>
</section>` : ''}

<!-- OFERTA -->
<section class="section oferta" id="comprar">
  <div class="wrap">
    <h2 class="titulo-sec">Garanta agora com <span>desconto especial</span></h2>
    <p class="sub-sec">Esta oferta pode acabar a qualquer momento. Aproveite enquanto está no ar.</p>
    <div class="oferta-card">
      <div class="oferta-tag">⭐ MELHOR OFERTA</div>
      <div class="oferta-nome">${escapeHtml(d.vp_produto)}</div>
      ${d.vp_precoAntigo ? `<div class="oferta-preco-antigo">De R$ ${escapeHtml(d.vp_precoAntigo)}</div>` : ''}
      <div class="oferta-preco"><small>por R$</small>${escapeHtml(d.vp_preco)}</div>
      ${d.vp_parcelamento ? `<div class="oferta-parc">${escapeHtml(d.vp_parcelamento)}</div>` : ''}
      ${beneficios.length ? `<ul class="oferta-list">${beneficios.slice(0,6).map(b => `<li>✓ ${escapeHtml(b)}</li>`).join('')}</ul>` : ''}
      <a href="${escapeHtml(d.link)}" class="btn-cta">${escapeHtml(d.cta)}</a>
    </div>
  </div>
</section>

${d.vp_garantia ? `
<!-- GARANTIA -->
<section class="section garantia">
  <div class="wrap">
    <div class="garantia-box">
      <div class="garantia-selo"><div class="n">${escapeHtml(d.vp_garantia)}</div><div class="d">DIAS</div></div>
      <div>
        <h3>Garantia incondicional de ${escapeHtml(d.vp_garantia)} dias</h3>
        <p>Se em até ${escapeHtml(d.vp_garantia)} dias você não estiver 100% satisfeito, devolvemos cada centavo. Sem perguntas, sem burocracia.</p>
      </div>
    </div>
  </div>
</section>` : ''}

${faq.length ? `
<!-- FAQ -->
<section class="section faq">
  <div class="wrap">
    <h2 class="titulo-sec">Perguntas <span>frequentes</span></h2>
    <div class="faq-list">${faqHtml}</div>
  </div>
</section>` : ''}

<!-- CTA FINAL -->
<section class="cta-final">
  <h2>Não deixe pra depois.<br>Comece sua transformação <u>agora</u>.</h2>
  <p>Clique no botão abaixo e tenha acesso imediato.</p>
  <a href="${escapeHtml(d.link)}" class="btn-cta">${escapeHtml(d.cta)}</a>
</section>

<footer>© ${new Date().getFullYear()} ${escapeHtml(d.vp_produto)} — Todos os direitos reservados</footer>

</body></html>`;
}

function gerarReview(d) {
  const ps = d.texto.split('\n').filter(p => p.trim()).map(p => `<p>${escapeHtml(p)}</p>`).join('\n');
  return `<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Review: ${escapeHtml(d.titulo)}</title>${trackingScripts(d)}
<style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:${d.fonte};background:#f3f4f6;color:#1f2937;line-height:1.7}.container{max-width:760px;margin:0 auto;background:#fff;min-height:100vh}.topbar{background:${d.corPrincipal};color:#fff;padding:10px 22px;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase}.head{padding:30px 22px 20px}.cat{color:${d.corPrincipal};font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px}h1{font-size:30px;font-weight:800;line-height:1.25;color:#111;margin-bottom:10px}.sub{font-size:17px;color:#444;margin-bottom:14px}.autor{font-size:13px;color:#888;border-top:1px solid #eee;border-bottom:1px solid #eee;padding:10px 0;margin-bottom:18px}.hero-img{width:100%;display:block}.score-box{background:#fef3c7;border-left:4px solid #f59e0b;padding:16px 18px;margin:22px 22px;border-radius:6px}.score-box .label{font-size:12px;text-transform:uppercase;font-weight:700;color:#92400e;margin-bottom:6px}.score-box .stars{font-size:22px;color:#f59e0b;letter-spacing:2px}.score-box .nota{font-size:14px;color:#78350f;margin-top:4px}.body{padding:0 22px}.body p{font-size:17px;margin-bottom:16px;color:#333}.pros-contras{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin:24px 0}.box{padding:16px;border-radius:8px;font-size:14px}.pros{background:#dcfce7;border:1px solid #86efac}.contras{background:#fee2e2;border:1px solid #fca5a5}.box h4{margin-bottom:8px;font-size:14px;text-transform:uppercase}.box ul{padding-left:18px}.cta-wrap{text-align:center;margin:30px 0;padding:24px;background:#f9fafb;border-radius:8px;border:1px dashed ${d.corBotao}}.cta{display:inline-block;background:${d.corBotao};color:#fff;text-decoration:none;padding:16px 32px;font-size:17px;font-weight:700;border-radius:6px}.footer{padding:20px 22px;font-size:12px;color:#999;text-align:center;border-top:1px solid #eee}@media(max-width:600px){.pros-contras{grid-template-columns:1fr}h1{font-size:24px}}</style>
</head><body><div class="container"><div class="topbar">⭐ REVIEW IMPARCIAL</div><div class="head"><div class="cat">Análise Completa</div><h1>${escapeHtml(d.titulo)}</h1><div class="sub">${escapeHtml(d.subtitulo)}</div><div class="autor">Por nossa equipe — ${new Date().toLocaleDateString('pt-BR')}</div></div>${d.imagem ? `<img class="hero-img" src="${escapeHtml(d.imagem)}" alt="">` : ''}<div class="score-box"><div class="label">Nossa avaliação</div><div class="stars">★★★★★</div><div class="nota">9.5 / 10 — Altamente recomendado</div></div><div class="body">${ps}<div class="pros-contras"><div class="box pros"><h4>✅ Prós</h4><ul><li>Fácil de usar</li><li>Resultado rápido</li><li>Suporte excelente</li><li>Custo-benefício</li></ul></div><div class="box contras"><h4>⚠️ Pontos de atenção</h4><ul><li>Exige dedicação</li><li>Não é solução mágica</li></ul></div></div><div class="cta-wrap"><strong style="display:block;margin-bottom:10px;color:#374151;">Acesse com desconto pelo link oficial:</strong><a href="${escapeHtml(d.link)}" class="cta">${escapeHtml(d.cta)}</a></div></div><div class="footer">© ${new Date().getFullYear()} — Este é um conteúdo opinativo. Podemos receber comissão por compras realizadas via nossos links.</div></div></body></html>`;
}

function gerarGhost(d) {
  const seg = 3;
  return `<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>${escapeHtml(d.titulo)}</title>${trackingScripts(d)}
<meta http-equiv="refresh" content="${seg};url=${escapeHtml(d.link)}">
<style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:${d.fonte};background:#fff;color:#333;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;text-align:center}.box{max-width:480px}.spinner{width:60px;height:60px;border:4px solid #e5e7eb;border-top-color:${d.corPrincipal};border-radius:50%;margin:0 auto 24px;animation:spin 1s linear infinite}@keyframes spin{to{transform:rotate(360deg)}}h1{font-size:24px;color:#111;margin-bottom:10px}p{color:#666;font-size:15px}.link{margin-top:18px;font-size:13px;color:#888}.link a{color:${d.corPrincipal}}</style>
</head><body><div class="box"><div class="spinner"></div><h1>${escapeHtml(d.titulo)}</h1><p>${escapeHtml(d.subtitulo || 'Aguarde, você será redirecionado em instantes...')}</p><div class="link">Não foi redirecionado? <a href="${escapeHtml(d.link)}">Clique aqui</a></div></div><script>setTimeout(function(){window.location.href='${d.link.replace(/'/g, "\\'")}';},${seg*1000});<\/script></body></html>`;
}

function gerarCookie(d) {
  return `<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>${escapeHtml(d.titulo)}</title>${trackingScripts(d)}
<style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:${d.fonte};background:linear-gradient(135deg,${d.corPrincipal},#0f172a);color:#fff;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}.card{background:rgba(255,255,255,.08);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.15);padding:36px 30px;border-radius:16px;max-width:460px;text-align:center}h1{font-size:26px;margin-bottom:12px;font-weight:800}p{color:rgba(255,255,255,.85);margin-bottom:24px;font-size:16px}.btn{display:inline-block;background:${d.corBotao};color:#fff;text-decoration:none;padding:16px 32px;font-size:16px;font-weight:700;border-radius:8px;text-transform:uppercase;letter-spacing:.5px}</style>
</head><body><div class="card"><h1>${escapeHtml(d.titulo)}</h1><p>${escapeHtml(d.subtitulo)}</p><a href="${escapeHtml(d.link)}" class="btn" onclick="setCookie()">${escapeHtml(d.cta)}</a></div><script>function setCookie(){var d=new Date();d.setTime(d.getTime()+(7*24*60*60*1000));document.cookie="visitou=1; expires="+d.toUTCString()+"; path=/";}<\/script></body></html>`;
}

function gerarHTML() {
  const d = dadosAtuais();
  switch (d.modelo) {
    case 'vendaspro': return gerarVendasPro(d);
    case 'vsl': return gerarVSL(d);
    case 'quiz': return gerarQuiz(d);
    case 'advertorial': return gerarAdvertorial(d);
    case 'review': return gerarReview(d);
    case 'ghost': return gerarGhost(d);
    case 'cookie': return gerarCookie(d);
    default: return gerarPresell(d);
  }
}

function atualizar() {
  document.getElementById('preview').srcdoc = gerarHTML();
}

// === Ações ===
async function salvarPagina() {
  const slug = document.getElementById('slug').value.trim() || dadosAtuais().titulo;
  if (!slug) return toast('Dê um nome à página', true);

  const resp = await fetch('api.php?acao=salvar', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
      slug: slugEditando || slug,
      html: gerarHTML(),
      dados: dadosAtuais(),
      modelo: modeloAtual
    })
  });
  const r = await resp.json();
  if (r.ok) {
    toast('Página salva! URL: ' + r.url);
    slugEditando = r.slug;
    document.getElementById('slug').value = r.slug;
  } else {
    toast(r.erro || 'Erro ao salvar', true);
  }
}

function baixar() {
  const html = gerarHTML();
  const slug = (document.getElementById('slug').value.trim() || 'pagina').replace(/[^a-z0-9-]/gi, '-');
  const blob = new Blob([html], { type: 'text/html' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url; a.download = slug + '.html'; a.click();
  URL.revokeObjectURL(url);
}

function abrirNovaAba() {
  const blob = new Blob([gerarHTML()], { type: 'text/html' });
  window.open(URL.createObjectURL(blob), '_blank');
}

function novoPagina() {
  if (!confirm('Limpar editor e começar uma nova página?')) return;
  slugEditando = null;
  document.getElementById('slug').value = '';
  preencherCampos({
    titulo: '', subtitulo: '', imagem: '', texto: '', cta: 'CLIQUE AQUI', link: '',
    corPrincipal: '#16a34a', corBotao: '#f97316',
    fonte: 'system-ui, -apple-system, sans-serif',
    modelo: 'presell', fbpixel: '', ga: ''
  });
}

// === Lista ===
async function carregarLista() {
  const grid = document.getElementById('grid-paginas');
  grid.innerHTML = '<div class="vazio">Carregando...</div>';
  const r = await (await fetch('api.php?acao=listar')).json();
  if (!r.ok || !r.paginas.length) {
    grid.innerHTML = '<div class="vazio"><h3>Nenhuma página ainda</h3><p>Vá em "Criar / Editar" e crie sua primeira página.</p></div>';
    return;
  }
  grid.innerHTML = r.paginas.map(p => `
    <div class="pagina-card">
      <h3>${escapeHtml(p.titulo)} <span class="badge">${escapeHtml(p.modelo)}</span></h3>
      <div class="meta">Atualizado: ${new Date(p.atualizado).toLocaleString('pt-BR')}</div>
      <div class="url">${escapeHtml(p.url)}</div>
      <div class="btns">
        <a href="${escapeHtml(p.url)}" target="_blank">👁️ Ver</a>
        <button onclick="editar('${p.slug}')">✏️ Editar</button>
        <button onclick="copiarUrl('${escapeHtml(p.url)}')">🔗 Copiar URL</button>
        <button onclick="duplicar('${p.slug}')">📋 Duplicar</button>
        <button class="danger" onclick="apagar('${p.slug}')">🗑️ Apagar</button>
      </div>
    </div>`).join('');
}

async function editar(slug) {
  const r = await (await fetch('api.php?acao=carregar&slug=' + encodeURIComponent(slug))).json();
  if (!r.ok) return toast(r.erro || 'Erro', true);
  slugEditando = r.slug;
  preencherCampos(r.meta.dados);
  document.getElementById('slug').value = r.slug;
  document.querySelector('.tab[data-panel="criar"]').click();
  toast('Editando: ' + slug);
}

async function apagar(slug) {
  if (!confirm('Apagar a página "' + slug + '"? Não dá para desfazer.')) return;
  const fd = new FormData(); fd.append('slug', slug);
  const r = await (await fetch('api.php?acao=apagar', { method: 'POST', body: fd })).json();
  if (r.ok) { toast('Página apagada'); carregarLista(); }
  else toast(r.erro || 'Erro', true);
}

async function duplicar(slug) {
  const fd = new FormData(); fd.append('slug', slug);
  const r = await (await fetch('api.php?acao=duplicar', { method: 'POST', body: fd })).json();
  if (r.ok) { toast('Duplicada como: ' + r.slug); carregarLista(); }
  else toast(r.erro || 'Erro', true);
}

function copiarUrl(url) {
  navigator.clipboard.writeText(url).then(() => toast('URL copiada!')).catch(() => toast('Não consegui copiar', true));
}

// ============================
// FERRAMENTAS EXTRAS
// ============================

async function salvarHtmlBruto(slug, html, titulo, modelo) {
  const resp = await fetch('api.php?acao=salvar', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({ slug, html, dados: { titulo, modelo }, modelo })
  });
  return await resp.json();
}

async function gerarPrivacidade() {
  const empresa = document.getElementById('pp_empresa').value.trim() || 'Nossa Empresa';
  const email = document.getElementById('pp_email').value.trim() || 'contato@exemplo.com';
  const site = document.getElementById('pp_site').value.trim() || 'https://exemplo.com';
  const data = new Date().toLocaleDateString('pt-BR');

  const html = `<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Política de Privacidade — ${escapeHtml(empresa)}</title>
<style>body{font-family:system-ui,sans-serif;max-width:780px;margin:0 auto;padding:30px 22px;color:#333;line-height:1.7;background:#fff}h1{color:#111;font-size:28px;margin-bottom:20px}h2{color:#111;margin:24px 0 10px;font-size:18px}p,li{margin-bottom:10px;font-size:15px}a{color:#2563eb}</style>
</head><body>
<h1>Política de Privacidade</h1>
<p><strong>Última atualização:</strong> ${data}</p>
<p>A <strong>${escapeHtml(empresa)}</strong> ("nós") respeita sua privacidade e está comprometida em proteger seus dados pessoais. Esta Política explica como coletamos, usamos e protegemos suas informações ao acessar <a href="${escapeHtml(site)}">${escapeHtml(site)}</a>.</p>

<h2>1. Dados que coletamos</h2>
<ul><li>Informações fornecidas voluntariamente (nome, e-mail, telefone) ao preencher formulários.</li><li>Dados de navegação coletados automaticamente (endereço IP, tipo de navegador, páginas visitadas, tempo de permanência).</li><li>Cookies e tecnologias similares para fins de análise e remarketing.</li></ul>

<h2>2. Como usamos seus dados</h2>
<ul><li>Para oferecer e melhorar nossos produtos e serviços.</li><li>Para enviar comunicações de marketing (quando autorizado).</li><li>Para análise estatística e otimização do site.</li><li>Para cumprir obrigações legais.</li></ul>

<h2>3. Compartilhamento</h2>
<p>Não vendemos seus dados. Compartilhamos apenas com provedores de serviços (Google Analytics, Meta/Facebook, plataformas de e-mail) estritamente necessários para a operação do site, e com autoridades quando exigido por lei.</p>

<h2>4. Cookies</h2>
<p>Utilizamos cookies para personalizar a experiência e analisar tráfego. Você pode desativá-los nas configurações do seu navegador.</p>

<h2>5. Seus direitos (LGPD)</h2>
<p>Você tem o direito de acessar, corrigir, excluir, portar ou solicitar a anonimização dos seus dados. Para exercer seus direitos, envie um e-mail para <a href="mailto:${escapeHtml(email)}">${escapeHtml(email)}</a>.</p>

<h2>6. Segurança</h2>
<p>Adotamos medidas técnicas e administrativas razoáveis para proteger seus dados contra acesso não autorizado.</p>

<h2>7. Alterações</h2>
<p>Esta Política pode ser atualizada a qualquer momento. A data da última atualização aparece no topo desta página.</p>

<h2>8. Contato</h2>
<p>Dúvidas? Fale conosco em <a href="mailto:${escapeHtml(email)}">${escapeHtml(email)}</a>.</p>

<p style="margin-top:40px;font-size:13px;color:#888;text-align:center;border-top:1px solid #eee;padding-top:18px;">© ${new Date().getFullYear()} ${escapeHtml(empresa)}</p>
</body></html>`;

  const r = await salvarHtmlBruto('politica-de-privacidade', html, 'Política de Privacidade', 'privacidade');
  if (r.ok) toast('Política salva! URL: ' + r.url);
  else toast(r.erro || 'Erro', true);
}

async function gerarTermos() {
  const empresa = document.getElementById('tu_empresa').value.trim() || 'Nossa Empresa';
  const email = document.getElementById('tu_email').value.trim() || 'contato@exemplo.com';
  const site = document.getElementById('tu_site').value.trim() || 'https://exemplo.com';
  const data = new Date().toLocaleDateString('pt-BR');

  const html = `<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Termos de Uso — ${escapeHtml(empresa)}</title>
<style>body{font-family:system-ui,sans-serif;max-width:780px;margin:0 auto;padding:30px 22px;color:#333;line-height:1.7;background:#fff}h1{color:#111;font-size:28px;margin-bottom:20px}h2{color:#111;margin:24px 0 10px;font-size:18px}p,li{margin-bottom:10px;font-size:15px}a{color:#2563eb}</style>
</head><body>
<h1>Termos de Uso</h1>
<p><strong>Última atualização:</strong> ${data}</p>
<p>Ao acessar <a href="${escapeHtml(site)}">${escapeHtml(site)}</a>, você concorda com estes Termos. Se não concordar, não utilize o site.</p>

<h2>1. Objeto</h2>
<p>O site é mantido pela <strong>${escapeHtml(empresa)}</strong> e oferece informações, produtos e/ou serviços conforme descrito nas páginas.</p>

<h2>2. Uso permitido</h2>
<ul><li>Você se compromete a utilizar o site de forma lícita e respeitosa.</li><li>É proibido tentar acessar áreas restritas, replicar o conteúdo sem autorização ou interferir no funcionamento do site.</li></ul>

<h2>3. Propriedade intelectual</h2>
<p>Todo o conteúdo (textos, imagens, vídeos, logotipos) é protegido por direitos autorais e pertence à ${escapeHtml(empresa)} ou aos seus licenciantes.</p>

<h2>4. Responsabilidades</h2>
<p>O conteúdo é informativo. Os resultados podem variar de pessoa para pessoa. Não garantimos resultados específicos. Não nos responsabilizamos por decisões tomadas com base no conteúdo.</p>

<h2>5. Links externos</h2>
<p>O site pode conter links para sites de terceiros. Não nos responsabilizamos pelo conteúdo ou políticas desses sites.</p>

<h2>6. Compras e reembolso</h2>
<p>Compras realizadas através deste site seguem as políticas da plataforma de pagamento utilizada (ex: Hotmart, Kiwify, Eduzz). Reembolsos seguem as regras de garantia descritas em cada oferta.</p>

<h2>7. Modificações</h2>
<p>Reservamo-nos o direito de alterar estes Termos a qualquer momento. As alterações entram em vigor após publicação nesta página.</p>

<h2>8. Lei aplicável</h2>
<p>Estes Termos são regidos pelas leis da República Federativa do Brasil.</p>

<h2>9. Contato</h2>
<p>Em caso de dúvidas: <a href="mailto:${escapeHtml(email)}">${escapeHtml(email)}</a>.</p>

<p style="margin-top:40px;font-size:13px;color:#888;text-align:center;border-top:1px solid #eee;padding-top:18px;">© ${new Date().getFullYear()} ${escapeHtml(empresa)}</p>
</body></html>`;

  const r = await salvarHtmlBruto('termos-de-uso', html, 'Termos de Uso', 'termos');
  if (r.ok) toast('Termos salvos! URL: ' + r.url);
  else toast(r.erro || 'Erro', true);
}

function gerarBotaoWhatsApp() {
  const num = document.getElementById('wp_numero').value.trim().replace(/\D/g, '');
  const msg = document.getElementById('wp_msg').value.trim();
  const codigo = `<!-- Botão flutuante WhatsApp -->
<a href="https://wa.me/${num}?text=${encodeURIComponent(msg)}" target="_blank"
   style="position:fixed;bottom:20px;right:20px;background:#25d366;color:#fff;width:60px;height:60px;border-radius:50%;display:flex;align-items:center;justify-content:center;text-decoration:none;box-shadow:0 4px 12px rgba(0,0,0,.25);font-size:30px;z-index:9999;">
  <svg viewBox="0 0 32 32" width="32" height="32" fill="#fff"><path d="M16 .4C7.4.4.4 7.4.4 16c0 2.8.8 5.5 2.1 7.9L.4 31.6l7.9-2.1c2.3 1.3 5 2 7.7 2 8.6 0 15.6-7 15.6-15.6S24.6.4 16 .4zm0 28.4c-2.5 0-4.9-.7-7-1.9l-.5-.3-4.7 1.2 1.3-4.6-.3-.5c-1.4-2.2-2.1-4.8-2.1-7.4 0-7.3 6-13.3 13.3-13.3s13.3 6 13.3 13.3-6 13.3-13.3 13.3zm7.5-9.8c-.4-.2-2.4-1.2-2.8-1.3-.4-.1-.6-.2-.9.2-.3.4-1 1.3-1.2 1.5-.2.3-.4.3-.8.1-.4-.2-1.7-.6-3.2-2-1.2-1.1-2-2.4-2.2-2.8-.2-.4 0-.6.2-.8.2-.2.4-.4.6-.7.2-.2.3-.4.4-.6.1-.3 0-.5 0-.7-.1-.2-.9-2.1-1.2-2.9-.3-.7-.6-.6-.9-.6h-.7c-.2 0-.6.1-1 .4-.4.4-1.3 1.3-1.3 3.1 0 1.8 1.3 3.6 1.5 3.9.2.3 2.6 4 6.4 5.6.9.4 1.6.6 2.1.8.9.3 1.7.2 2.3.1.7-.1 2.2-.9 2.5-1.7.3-.9.3-1.6.2-1.8-.1-.1-.4-.2-.8-.4z"/></svg>
</a>`;
  document.getElementById('wp_resultado').value = codigo;
  toast('Código gerado! Cole no HTML da sua página.');
}

const PALAVRAS_RUINS = [
  'cura', 'curar', 'milagre', 'milagroso', 'garantido', '100% garantido',
  'enriquecer', 'ficar rico', 'dinheiro fácil', 'sem esforço',
  'perde peso rápido', 'emagrece em', 'queima gordura',
  'imperdível', 'última chance', 'só hoje', 'urgente',
  'melhor do mundo', 'único', 'comprovado cientificamente',
  'sem efeitos colaterais', 'aprovado pelo médico',
  'remédio', 'tratamento', 'doença', 'sintoma'
];

function verificarCompliance() {
  const txt = document.getElementById('cp_texto').value.toLowerCase();
  const res = document.getElementById('cp_resultado');
  if (!txt.trim()) { res.innerHTML = '<div class="cp-flag">Cole um texto pra analisar.</div>'; return; }
  const encontradas = PALAVRAS_RUINS.filter(p => txt.includes(p.toLowerCase()));
  if (encontradas.length === 0) {
    res.innerHTML = '<div class="cp-ok">✅ Nenhuma palavra de risco encontrada. Texto provavelmente está OK para Google/Meta Ads.</div>';
  } else {
    res.innerHTML = '<div style="color:#fca5a5;font-size:13px;margin-bottom:10px;">⚠️ Palavras de risco detectadas (podem causar reprovação no Google Ads / Facebook Ads):</div>' +
      encontradas.map(p => `<div class="cp-flag">• ${escapeHtml(p)}</div>`).join('') +
      '<div style="color:#94a3b8;font-size:12px;margin-top:10px;">Dica: reescreva sem promessas absolutas, sem termos médicos e sem urgência exagerada.</div>';
  }
}

function gerarCodigoPixel() {
  const fb = document.getElementById('px_fb').value.trim();
  const ga = document.getElementById('px_ga').value.trim();
  let out = '';
  if (fb) {
    out += `<!-- Meta Pixel -->\n<script>\n!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');\nfbq('init', '${fb}');\nfbq('track', 'PageView');\n<\/script>\n<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=${fb}&ev=PageView&noscript=1"/></noscript>\n\n`;
  }
  if (ga) {
    out += `<!-- Google Analytics -->\n<script async src="https://www.googletagmanager.com/gtag/js?id=${ga}"><\/script>\n<script>\nwindow.dataLayer = window.dataLayer || [];\nfunction gtag(){dataLayer.push(arguments);}\ngtag('js', new Date());\ngtag('config', '${ga}');\n<\/script>`;
  }
  document.getElementById('px_resultado').value = out || 'Preencha pelo menos um dos campos.';
  if (out) toast('Código gerado! Cole no <head> da sua página.');
}

async function gerarCloaker() {
  const slug = document.getElementById('ck_slug').value.trim();
  const destino = document.getElementById('ck_destino').value.trim();
  const useCookie = document.getElementById('ck_cookie').checked;
  if (!slug || !destino) return toast('Preencha slug e destino', true);

  const cookieJs = useCookie ? `var d=new Date();d.setTime(d.getTime()+(30*24*60*60*1000));document.cookie="aff=${slug};expires="+d.toUTCString()+";path=/";` : '';

  const html = `<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Redirecionando...</title>
<meta http-equiv="refresh" content="0;url=${escapeHtml(destino)}">
<style>body{font-family:system-ui;background:#0f172a;color:#fff;min-height:100vh;display:flex;align-items:center;justify-content:center;text-align:center}</style>
</head><body><div><p>Redirecionando, aguarde...</p></div>
<script>${cookieJs}window.location.href='${destino.replace(/'/g,"\\'")}';<\/script>
</body></html>`;

  const r = await salvarHtmlBruto(slug, html, 'Redirect: ' + slug, 'cloaker');
  if (r.ok) toast('Link cloaker criado: ' + r.url);
  else toast(r.erro || 'Erro', true);
}

// ============================
// INTELIGÊNCIA ARTIFICIAL
// ============================

async function chamarIA(acao, payload) {
  const resp = await fetch('ai.php?acao=' + acao, {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(payload)
  });
  return await resp.json();
}

async function iaMagic() {
  const brief = document.getElementById('ai_brief').value.trim();
  if (!brief) return toast('Descreve sua oferta primeiro', true);
  toast('Gerando com IA... aguarda alguns segundos');
  const r = await chamarIA('magic', { brief });
  if (!r.ok) return toast(r.erro || 'Erro', true);

  const d = r.dados;
  if (d.titulo) document.getElementById('titulo').value = d.titulo;
  if (d.subtitulo) document.getElementById('subtitulo').value = d.subtitulo;
  if (d.texto) document.getElementById('texto').value = d.texto;
  if (d.cta) document.getElementById('cta').value = d.cta;
  if (d.vp_produto) document.getElementById('vp_produto').value = d.vp_produto;
  if (d.vp_problemas) document.getElementById('vp_problemas').value = d.vp_problemas;
  if (d.vp_beneficios) document.getElementById('vp_beneficios').value = d.vp_beneficios;
  if (d.vp_stats) document.getElementById('vp_stats').value = d.vp_stats;
  if (d.vp_depoimentos) document.getElementById('vp_depoimentos').value = d.vp_depoimentos;
  if (d.vp_faq) document.getElementById('vp_faq').value = d.vp_faq;

  atualizar();
  toast('✨ Página criada pela IA! Revise e personalize.');
}

async function iaAuditarAtual() {
  const html = gerarHTML();
  const titulo = document.getElementById('titulo').value;
  document.getElementById('auditoria_resultado').innerHTML = '<div style="color:#94a3b8;">Analisando com IA... aguarde.</div>';
  const r = await chamarIA('validar', { html, titulo });
  const box = document.getElementById('auditoria_resultado');
  if (!r.ok) { box.innerHTML = `<div class="cp-flag">${escapeHtml(r.erro || 'Erro')}</div>`; return; }
  const a = r.auditoria;
  const corScore = a.score >= 80 ? '#10b981' : a.score >= 50 ? '#f59e0b' : '#ef4444';
  box.innerHTML = `
    <div style="text-align:center;margin-bottom:14px;">
      <div style="font-size:42px;font-weight:900;color:${corScore};">${a.score}/100</div>
      <div style="color:#cbd5e1;font-size:14px;">${escapeHtml(a.resumo || '')}</div>
    </div>
    ${(a.problemas || []).length ? `
      <div style="color:#fca5a5;font-size:13px;font-weight:700;margin:14px 0 6px;">⚠️ Problemas:</div>
      ${a.problemas.map(p => `<div class="cp-flag">• ${escapeHtml(p)}</div>`).join('')}
    ` : ''}
    ${(a.sugestoes || []).length ? `
      <div style="color:#86efac;font-size:13px;font-weight:700;margin:14px 0 6px;">💡 Sugestões:</div>
      ${a.sugestoes.map(s => `<div style="background:#064e3b;color:#d1fae5;padding:8px 12px;border-radius:6px;margin-bottom:6px;font-size:13px;">• ${escapeHtml(s)}</div>`).join('')}
    ` : ''}
  `;
}

async function validarDominio() {
  const url = document.getElementById('vd_url').value.trim();
  if (!url) return toast('Cole uma URL', true);
  const box = document.getElementById('vd_resultado');
  box.innerHTML = '<div style="color:#94a3b8;">Validando... aguarde.</div>';
  const r = await chamarIA('validar_dominio', { url });
  if (!r.ok) { box.innerHTML = `<div class="cp-flag">${escapeHtml(r.erro)}</div>`; return; }
  const corScore = r.score >= 80 ? '#10b981' : r.score >= 50 ? '#f59e0b' : '#ef4444';
  box.innerHTML = `
    <div style="text-align:center;margin-bottom:14px;">
      <div style="font-size:42px;font-weight:900;color:${corScore};">${r.score}/100</div>
      <div style="color:#cbd5e1;font-size:13px;">Pontuação de aprovação</div>
    </div>
    ${r.checks.map(c => `
      <div style="display:flex;justify-content:space-between;padding:10px 14px;background:${c.ok ? '#064e3b' : '#7f1d1d'};border-radius:6px;margin-bottom:6px;font-size:13px;">
        <span style="color:#fff;">${c.ok ? '✅' : '❌'} ${escapeHtml(c.item)}</span>
        <span style="color:#cbd5e1;font-size:12px;">${escapeHtml(c.detalhe)}</span>
      </div>
    `).join('')}
  `;
}

ajustarCamposVisiveis();
atualizar();
</script>
</body>
</html>
