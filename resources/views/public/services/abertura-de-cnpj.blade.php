@extends('layouts.public')
@section('title', 'Abertura de CNPJ com Suporte Especializado | Cotech Contabilidade')
@section('description', 'Abra seu CNPJ com agilidade, enquadramento tributário econômico (SLU, LTDA ou EI) e suporte completo dos contadores da Cotech até a emissão da primeira nota fiscal.')

@section('content')
<div class="cpj-page">
    <!-- BREADCRUMB -->
    <div class="cpj-breadcrumb-bar">
        <div class="container">
            <nav class="cbr-breadcrumb" aria-label="Navegação estrutural">
                <a href="/servicos">Serviços</a>
                <span class="sep">></span>
                <span class="current">Abertura de CNPJ</span>
            </nav>
        </div>
    </div>

    <!-- 01. HERO SECTION -->
    <div class="cpj-hero-section">
        <div class="container">
            <div class="cpj-hero-card">
                <div class="cpj-hero-content">
                    <h1>Abertura de CNPJ rápida e sem burocracia<span class="dot-cyan">.</span></h1>
                    <p>Tenha o seu CNPJ ativo com agilidade e total conformidade. Analisamos detalhadamente a sua atividade (CNAE) para enquadrar sua empresa no modelo societário mais vantajoso (SLU, LTDA ou Empresário Individual) e na menor carga tributária legal (Simples Nacional, Lucro Presumido ou Lucro Real), acompanhando tudo até a emissão da sua primeira nota fiscal.</p>
                </div>
                <div class="cpj-hero-image">
                    <img src="/images/guia-abrir-cnpj.jpg" alt="Abertura de CNPJ com a Cotech Contabilidade" width="320" height="240">
                </div>
            </div>

            <!-- FORM CARD: SIMULADOR DE ENQUADRAMENTO DE CNPJ -->
            <div class="cpj-form-card">
                <div class="cpj-form-title">Descubra o melhor formato de CNPJ e regime tributário para o seu negócio:</div>

                <div class="cpj-form-grid-3">
                    <div class="cpj-field">
                        <label for="scnpj-fat">Faturamento mensal previsto:</label>
                        <input type="text" id="scnpj-fat" class="cpj-input" value="R$ 12.000,00" placeholder="R$ 0,00">
                    </div>
                    <div class="cpj-field">
                        <label for="scnpj-ativ">Área de atuação principal:</label>
                        <select id="scnpj-ativ" class="cpj-input">
                            <option value="ti" selected>Tecnologia, TI e Software</option>
                            <option value="saude">Saúde, Medicina e Psicologia</option>
                            <option value="consultoria">Consultoria, Gestão e Marketing</option>
                            <option value="engenharia">Engenharia e Arquitetura</option>
                            <option value="comercio">Comércio e E-commerce</option>
                            <option value="servicos">Serviços Gerais / Treinamentos</option>
                        </select>
                    </div>
                    <div class="cpj-field">
                        <label for="scnpj-socios">Quantidade de sócios:</label>
                        <select id="scnpj-socios" class="cpj-input">
                            <option value="1" selected>Somente eu (Individual / SLU)</option>
                            <option value="2+">2 ou mais sócios (LTDA)</option>
                        </select>
                    </div>
                </div>

                <div class="cpj-form-grid-2">
                    <div class="cpj-field">
                        <label for="scnpj-equipe">Pretende contratar funcionários?</label>
                        <select id="scnpj-equipe" class="cpj-input">
                            <option value="nao" selected>Não, somente pró-labore dos sócios</option>
                            <option value="sim">Sim, terei funcionários CLT</option>
                        </select>
                    </div>
                    <div class="cpj-field">
                        <label for="scnpj-endereco">Endereço da empresa:</label>
                        <select id="scnpj-endereco" class="cpj-input">
                            <option value="residencial" selected>Residencial / Home Office</option>
                            <option value="comercial">Sala ou ponto comercial</option>
                            <option value="virtual">Escritório virtual / Coworking</option>
                        </select>
                    </div>
                </div>

                <div class="cpj-form-footer">
                    <p class="cpj-form-note">
                        Diagnóstico atualizado para 2026.<br>
                        As recomendações são estimativas iniciais conforme a legislação vigente. Veja nossa <a href="/pagina/privacidade">Política de Privacidade</a> e <a href="#como-abrir-cnpj">como funciona a abertura</a>.
                    </p>
                    <button type="button" id="scnpj-btn" class="cpj-btn-result">VER ENQUADRAMENTO IDEAL</button>
                </div>

                <!-- DYNAMIC RESULTS PANEL -->
                <div id="scnpj-results" class="cpj-results-card">
                    <div class="cpj-results-head">
                        <div>
                            <h3>Recomendação de Abertura de CNPJ</h3>
                            <small class="muted">Estrutura societária e tributária mais econômica para o seu perfil</small>
                        </div>
                    </div>

                    <div class="cpj-sugestao-banner">
                        <div>
                            <span>Natureza jurídica e regime recomendados:</span>
                            <p id="scnpj-res-desc" style="margin: 4px 0 0; font-size: 13px; color: #cbd5e1;">Proteção patrimonial sem exigir sócio e menor imposto no Simples Nacional.</p>
                        </div>
                        <strong id="scnpj-res-modelo">SLU · Simples Nacional</strong>
                    </div>

                    <div class="cpj-compare-grid">
                        <div class="cpj-box">
                            <span class="cpj-box-tag tag-clt">Atuando como Pessoa Física</span>
                            <div class="cpj-big-num" id="scnpj-pf-imposto">R$ 2.404,00</div>
                            <small class="muted">Imposto estimado por mês no IRPF (até 27,5%)</small>
                            <ul class="cpj-row-list">
                                <li><span>Faturamento Mensal:</span> <strong id="scnpj-pf-fat">R$ 12.000,00</strong></li>
                                <li><span>Alíquota efetiva PF + INSS:</span> <span class="text-danger">Até 27,5% + INSS</span></li>
                                <li><span>Emissão de Nota Fiscal PJ:</span> <span class="text-danger">Não permitida</span></li>
                            </ul>
                        </div>

                        <div class="cpj-box highlight">
                            <span class="cpj-box-tag tag-pj">Abrindo CNPJ com a Cotech</span>
                            <div class="cpj-big-num text-green" id="scnpj-pj-imposto">R$ 720,00</div>
                            <small class="muted">Imposto mensal estimado no enquadramento ideal</small>
                            <ul class="cpj-row-list">
                                <li><span>Regime / Anexo:</span> <strong id="scnpj-pj-regime">Simples Nacional (6%)</strong></li>
                                <li><span>Honorários de Abertura:</span> <strong class="text-green">Acompanhamento completo</strong></li>
                                <li style="border-top: 1px dashed #a7f3d0; padding-top: 8px; font-weight: 700; color: #065f46;">
                                    <span>Economia Tributária Estimada:</span>
                                    <strong id="scnpj-economia" style="color: #059669;">+ R$ 1.684,00 /mês</strong>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div style="text-align: center; margin-top: 20px;">
                        <a id="scnpj-cta" href="/orcamento?servico=abertura-de-cnpj" class="cbr-btn-cyan">Abrir meu CNPJ com a Cotech ↗</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 02. SECTION: COMO FUNCIONA -->
    <section class="cpj-section-howto" id="como-abrir-cnpj">
        <div class="container">
            <div class="cpj-howto-grid">
                <div class="cpj-howto-content">
                    <h2>Como funciona a abertura do seu CNPJ<span class="dot-cyan">.</span></h2>
                    <p>Nosso processo elimina idas a cartórios, Junta Comercial e prefeitura. Você acompanha cada etapa online com um contador especialista:</p>
                    <ol class="cpj-steps-ol">
                        <li><strong>Definição de CNAEs e Natureza Jurídica:</strong> escolhemos os códigos corretos para enquadrar sua empresa na menor alíquota (incluindo planejamento de Fator R).</li>
                        <li><strong>Consulta de Viabilidade e Contrato Social:</strong> validamos nome e endereço e redigimos o Contrato Social com cláusulas de proteção patrimonial.</li>
                        <li><strong>Registro na Junta Comercial e Receita Federal:</strong> protocolamos tudo digitalmente até a emissão do Cartão CNPJ e NIRE.</li>
                        <li><strong>Inscrição Municipal e Certificado Digital:</strong> orientamos a emissão do e-CNPJ A1 e liberamos o cadastro na prefeitura.</li>
                        <li><strong>Emissão da Primeira Nota Fiscal:</strong> configuramos o emissor e acompanhamos a emissão da sua primeira NFS-e ou NF-e.</li>
                    </ol>
                </div>
                <div class="cpj-howto-visual">
                    <img src="/images/cotech-abrir-empresa.jpg" alt="Empreendedor abrindo CNPJ com suporte da Cotech" width="360" height="360" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <!-- 03. SECTION: COMPARATIVO DE MODELOS SOCIETÁRIOS -->
    <section class="cpj-section-cards">
        <div class="container">
            <div class="cpj-cards-compare-grid">
                <div class="cpj-compare-card card-pj">
                    <span class="cpj-badge-pill pill-pj">SLU / LTDA (ME ou EPP)</span>
                    <p>Modelos societários ideais para prestadores de serviços, profissionais liberais e empresas em crescimento:</p>
                    <ul class="cpj-bullet-list">
                        <li><span class="chk">✓</span> <span><strong>Separação Patrimonial:</strong> seus bens pessoais ficam protegidos das obrigações da empresa.</span></li>
                        <li><span class="chk">✓</span> <span><strong>Sem sócio obrigatório (SLU):</strong> você pode abrir uma Ltda sozinho e sem capital social mínimo exigido.</span></li>
                        <li><span class="chk">✓</span> <span><strong>Faturamento até R$ 4,8 milhões/ano:</strong> no Simples Nacional, com alíquotas a partir de 6% (serviços) ou 4% (comércio).</span></li>
                        <li><span class="chk">✓</span> <span><strong>Distribuição de lucros isenta:</strong> com contabilidade regular assinada pela Cotech.</span></li>
                    </ul>
                </div>

                <div class="cpj-compare-card card-clt">
                    <span class="cpj-badge-pill pill-clt">MEI / Empresário Individual</span>
                    <p>Opções voltadas para negócios iniciantes ou atividades permitidas na tabela simplificada:</p>
                    <ul class="cpj-bullet-list">
                        <li><span class="chk">✓</span> <span><strong>Limite anual do MEI:</strong> faturamento até R$ 81.000/ano com guia fixa mensal (DAS-MEI).</span></li>
                        <li><span class="chk">✓</span> <span><strong>Restrição de atividades:</strong> profissões intelectuais regulamentadas (TI, saúde, engenharia, consultoria) não podem ser MEI.</span></li>
                        <li><span class="chk">✓</span> <span><strong>Migração planejada:</strong> quando seu negócio crescer, fazemos o desenquadramento de MEI para ME sem perda de histórico.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 04. SECTION: ABAS INFORMATIVAS -->
    <section class="cpj-section-tabs">
        <div class="container">
            <h2 class="cbr-section-title">Tudo sobre a abertura de CNPJ<span class="dot-cyan">.</span></h2>
            <div class="cpj-tabs-nav" role="tablist">
                <button type="button" role="tab" aria-selected="true" class="cpj-tab-btn active" data-tab="tab-cnpj-docs">📄 Documentos</button>
                <button type="button" role="tab" aria-selected="false" class="cpj-tab-btn" data-tab="tab-cnpj-cnae">📋 Escolha de CNAE</button>
                <button type="button" role="tab" aria-selected="false" class="cpj-tab-btn" data-tab="tab-cnpj-impostos">⚖️ Regimes Tributários</button>
                <button type="button" role="tab" aria-selected="false" class="cpj-tab-btn" data-tab="tab-cnpj-nf">🏷️ Nota Fiscal</button>
            </div>

            <div id="tab-cnpj-docs" class="cpj-tab-content-box active">
                <h3>Documentos necessários para abrir seu CNPJ</h3>
                <div class="cpj-tab-two-cols">
                    <div>
                        <span class="cpj-badge-pill pill-pj">Dados dos Sócios</span>
                        <ul class="cpj-bullet-list">
                            <li><span class="chk">✓</span> <span>RG/CNH e CPF digitalizados e conta Gov.br nível prata ou ouro.</span></li>
                            <li><span class="chk">✓</span> <span>Comprovante de residência atualizado e certidão de casamento (se aplicável).</span></li>
                        </ul>
                    </div>
                    <div>
                        <span class="cpj-badge-pill pill-clt">Dados do Endereço</span>
                        <ul class="cpj-bullet-list">
                            <li><span class="chk">✓</span> <span>Capa do IPTU ou número de inscrição imobiliária do endereço da sede.</span></li>
                            <li><span class="chk">✓</span> <span>Se atuar em home office ou escritório virtual, validamos a viabilidade municipal para você.</span></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id="tab-cnpj-cnae" class="cpj-tab-content-box">
                <h3>Por que a escolha do CNAE define quanto imposto você paga?</h3>
                <p>Cada código CNAE determina o Anexo do Simples Nacional (I ao V), a exigência de alvarás especiais e a possibilidade de aplicar o Fator R (reduzindo a alíquota de 15,5% para 6%). Você pode pesquisar seu código agora mesmo no nosso <a class="text-link" href="/consulta-cnae">Consultor de CNAE ↗</a>.</p>
            </div>

            <div id="tab-cnpj-impostos" class="cpj-tab-content-box">
                <h3>Simples Nacional, Lucro Presumido ou Lucro Real?</h3>
                <p>Antes de protocolar sua abertura, simulamos os cenários tributários considerando faturamento, folha e margem de lucro para escolher o regime mais econômico logo no primeiro mês.</p>
            </div>

            <div id="tab-cnpj-nf" class="cpj-tab-content-box">
                <h3>Liberação para emissão de Notas Fiscais</h3>
                <p>Assim que o CNPJ sai, nossa equipe auxilia na emissão do Certificado Digital e-CNPJ A1, habilitação na prefeitura (NFS-e) ou SEFAZ (NF-e) e orienta a emissão da primeira nota sem erros de retenção.</p>
            </div>

            <div class="cpj-bottom-banners">
                <div class="cpj-banner-card">
                    <span>Quer estimar as taxas da Junta Comercial da sua cidade?</span>
                    <a href="/calculadora-de-custo-para-tirar-cnpj" class="cpj-banner-btn btn-outline">SIMULAR TAXAS</a>
                </div>
                <div class="cpj-banner-card">
                    <span>Pronto para abrir seu CNPJ com suporte completo?</span>
                    <a href="/orcamento?servico=abertura-de-cnpj" class="cpj-banner-btn btn-cyan">FALAR COM ESPECIALISTA</a>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inFat = document.getElementById('scnpj-fat');
    const selAtiv = document.getElementById('scnpj-ativ');
    const selSocios = document.getElementById('scnpj-socios');
    const btn = document.getElementById('scnpj-btn');
    const results = document.getElementById('scnpj-results');

    function parseMoney(val) {
        const clean = String(val || '').replace(/[^\d]/g, '');
        return (parseFloat(clean) || 0) / 100;
    }
    function fmt(val) { return val.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }); }
    inFat?.addEventListener('input', function(e) {
        const num = (parseFloat(e.target.value.replace(/\D/g, '') || '0')) / 100;
        e.target.value = fmt(num);
    });

    btn?.addEventListener('click', function() {
        const fat = parseMoney(inFat.value) || 12000;
        const ativ = selAtiv.value;
        const socios = selSocios.value;
        const isIntelectual = ['ti', 'saude', 'consultoria', 'engenharia'].includes(ativ);
        const podeMei = !isIntelectual && socios === '1' && fat <= 6750;
        const modelo = podeMei ? 'MEI (Microempreendedor Individual)' : (socios === '1' ? 'SLU · Simples Nacional' : 'LTDA · Simples Nacional');
        const aliqPj = podeMei ? 0.015 : (ativ === 'comercio' ? 0.04 : 0.06);
        const impostoPj = podeMei ? 80.90 : fat * aliqPj;
        const impostoPf = Math.max(0, (fat * 0.275 - 896) + Math.min(fat * 0.11, 897.32));
        const economia = Math.max(0, impostoPf - impostoPj);

        document.getElementById('scnpj-res-modelo').textContent = modelo;
        document.getElementById('scnpj-res-desc').textContent = podeMei
            ? 'Seu faturamento e atividade permitem iniciar como MEI com guia mensal fixa reduzida.'
            : (isIntelectual ? 'Atividade intelectual: enquadramento com estratégia de Fator R para alíquota a partir de 6%.' : 'Proteção patrimonial e tributação simplificada unificada no DAS.');
        document.getElementById('scnpj-pf-fat').textContent = fmt(fat);
        document.getElementById('scnpj-pf-imposto').textContent = fmt(impostoPf);
        document.getElementById('scnpj-pj-imposto').textContent = fmt(impostoPj);
        document.getElementById('scnpj-pj-regime').textContent = podeMei ? 'DAS-MEI Fixo' : `Simples Nacional (${(aliqPj * 100).toFixed(0)}%)`;
        document.getElementById('scnpj-economia').textContent = '+ ' + fmt(economia) + ' /mês';
        document.getElementById('scnpj-cta').href = `/orcamento?servico=abertura-de-cnpj&faturamento=${encodeURIComponent(fat)}`;

        results.classList.add('show');
        results.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });

    const tabBtns = document.querySelectorAll('.cpj-tab-btn');
    const tabContents = document.querySelectorAll('.cpj-tab-content-box');
    tabBtns.forEach(b => b.addEventListener('click', function() {
        tabBtns.forEach(x => { x.classList.remove('active'); x.setAttribute('aria-selected', 'false'); });
        tabContents.forEach(x => x.classList.remove('active'));
        this.classList.add('active');
        this.setAttribute('aria-selected', 'true');
        document.getElementById(this.dataset.tab)?.classList.add('active');
    }));
});
</script>
@endsection
