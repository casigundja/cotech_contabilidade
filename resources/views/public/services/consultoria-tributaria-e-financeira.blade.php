@extends('layouts.public')
@section('title', 'Consultoria Tributária e Financeira Estratégica | Cotech Contabilidade')
@section('description', 'Planejamento tributário para redução legal de impostos, recuperação de créditos, estruturação de fluxo de caixa e relatórios gerenciais para o crescimento da sua empresa.')

@section('content')
<div class="cfr-page">
    <!-- BREADCRUMB -->
    <div class="cbr-breadcrumb-bar">
        <div class="container">
            <nav class="cbr-breadcrumb" aria-label="Navegação estrutural">
                <a href="/servicos">Serviços</a>
                <span class="sep">></span>
                <span class="current">Consultoria Tributária e Financeira</span>
            </nav>
        </div>
    </div>

    <!-- 01. HERO & FORM -->
    <div class="cfr-hero-section">
        <div class="cfr-hero-container">
            <h1 class="cfr-main-title">Consultoria Tributária e Financeira</h1>
            <p class="cfr-lead-p">Transforme seus números em decisões estratégicas. Identificamos oportunidades reais de economia fiscal dentro da lei, recuperação de créditos e organização financeira para ampliar sua rentabilidade.</p>
            <p class="cfr-sublead">Faça um diagnóstico rápido de potencial de economia tributária abaixo:</p>
        </div>

        <!-- FORM CARD -->
        <div class="cfr-card">
            <div class="cfr-group">
                <label class="cfr-label">Qual o regime tributário atual da sua empresa?</label>
                <div class="cfr-radio-group">
                    <label class="cfr-radio-label"><input type="radio" name="ctf_regime" value="simples" checked> Simples Nacional</label>
                    <label class="cfr-radio-label"><input type="radio" name="ctf_regime" value="presumido"> Lucro Presumido</label>
                    <label class="cfr-radio-label"><input type="radio" name="ctf_regime" value="real"> Lucro Real</label>
                </div>
            </div>

            <div class="cfr-group">
                <label for="ctf-segmento" class="cfr-label">Qual o segmento principal da empresa?*</label>
                <select id="ctf-segmento" class="cfr-select">
                    <option value="servicos" selected>Prestação de Serviços (TI, Saúde, Engenharia, Consultoria)</option>
                    <option value="comercio">Comércio Varejista / Atacadista / E-commerce</option>
                    <option value="industria">Indústria e Manufatura</option>
                    <option value="misto">Comércio + Serviços</option>
                </select>
            </div>

            <div class="cfr-group">
                <label for="ctf-faturamento" class="cfr-label">
                    Faturamento bruto mensal médio:*
                    <span class="tip" title="Média mensal de receita bruta da empresa">ⓘ</span>
                </label>
                <input type="text" id="ctf-faturamento" class="cfr-input" value="R$ 45.000,00" placeholder="R$ 0,00">
            </div>

            <div class="cfr-group">
                <label class="cfr-label">Sua empresa já fez revisão tributária nos últimos 12 meses?</label>
                <div class="cfr-radio-group">
                    <label class="cfr-radio-label"><input type="radio" name="ctf_revisao" value="nao" checked> Não</label>
                    <label class="cfr-radio-label"><input type="radio" name="ctf_revisao" value="sim"> Sim</label>
                </div>
            </div>

            <div class="cfr-group">
                <label class="cfr-label">Deseja incluir reestruturação de fluxo de caixa e DRE gerencial?</label>
                <div class="cfr-radio-group">
                    <label class="cfr-radio-label"><input type="radio" name="ctf_fin" value="sim" checked> Sim, preciso de visão financeira</label>
                    <label class="cfr-radio-label"><input type="radio" name="ctf_fin" value="nao"> Foco apenas tributário</label>
                </div>
            </div>

            <div class="cfr-legal-note">
                <p style="margin: 0 0 10px;">Diagnóstico atualizado conforme legislação fiscal de 2026 e regras da Reforma Tributária.</p>
                <p style="margin: 0;">Os percentuais de economia são estimativas iniciais. O estudo definitivo é feito com base nos seus balancetes, notas fiscais e apurações reais. Consulte nossa <a href="/pagina/privacidade">Política de Privacidade</a>.</p>
            </div>

            <button type="button" id="ctf-btn" class="cfr-btn-calc">SIMULAR POTENCIAL DE ECONOMIA</button>

            <!-- DYNAMIC RESULT BOX -->
            <div id="ctf-result" class="cfr-result-box">
                <div id="ctf-badge" class="cfr-res-badge anexo-3">Alto Potencial de Otimização Fiscal</div>
                <div id="ctf-score" class="cfr-res-score">18% a 32%</div>
                <p id="ctf-desc" class="cfr-res-desc">Empresas sem revisão tributária recente costumam pagar tributos a maior por enquadramento subótimo, Fator R não aproveitado ou segregação incorreta de receitas.</p>
                <div style="background: #f8fafc; border-radius: 6px; padding: 12px 14px; margin-bottom: 16px; font-size: 13.5px; color: #002b49;">
                    <span>Economia estimada em planejamento tributário:</span>
                    <strong id="ctf-saving" style="color: #059669; display: block; font-size: 17px; margin-top: 4px;">R$ 2.160,00 /mês (R$ 25.920,00 /ano)</strong>
                </div>
                <a id="ctf-cta" href="/orcamento?servico=consultoria-tributaria-e-financeira" class="cfr-res-cta">Solicitar Diagnóstico Tributário Completo ↗</a>
            </div>
        </div>
    </div>

    <!-- 02. TWO-TONE BANNER SECTION -->
    <section class="cfr-section-banner" id="metodologia">
        <div class="cfr-banner-decor-circle" aria-hidden="true"></div>
        <div class="cfr-banner-grid">
            <div class="cfr-banner-left">
                <span class="cfr-banner-eyebrow">ELISÃO FISCAL &amp; GESTÃO</span>
                <h2>Redução legal de impostos combinada com clareza financeira</h2>
            </div>
            <div class="cfr-banner-right-box">
                <p>Planejamento tributário não é "jeitinho": é <strong>elisão fiscal 100% legal</strong>, usando incentivos, regimes corretos, segregação de produtos monofásicos/ST e Fator R para proteger o caixa da sua empresa.</p>
                <p>Na frente financeira, organizamos seu DRE gerencial, precificação de serviços/produtos e indicadores de margem para que você cresça com previsibilidade.</p>
            </div>
        </div>
    </section>

    <!-- 03. DETAILED CONTENT -->
    <div class="cfr-section-content">
        <div class="cfr-content-block">
            <h2>O que entregamos na Consultoria Tributária</h2>
            <ul>
                <li><strong>Estudo Comparativo de Regimes:</strong> simulação detalhada entre Simples Nacional (Anexos I a V), Lucro Presumido e Lucro Real, já projetando impactos da Reforma Tributária (IBS/CBS).</li>
                <li><strong>Revisão e Recuperação de Créditos:</strong> análise de PIS/COFINS monofásico, ICMS-ST e retenções indevidas dos últimos 5 anos com pedido administrativo de restituição ou compensação.</li>
                <li><strong>Estratégia de Pró-labore e Fator R:</strong> ajuste legal da folha para migrar serviços intelectuais do Anexo V (15,5%) para o Anexo III (6%).</li>
                <li><strong>Prevenção de Riscos e Passivos:</strong> revisão de cruzamentos fiscais no e-CAC para evitar autuações e malha fina PJ.</li>
            </ul>
        </div>

        <div class="cfr-content-block">
            <h2>O que entregamos na Consultoria Financeira</h2>
            <div class="cfr-formula-box">
                Resultado Líquido Real = Receita Operacional − Tributos Otimizados − Custos Variáveis − Despesas Fixas
            </div>
            <div class="cfr-example-card">
                <h3 style="margin-top: 0;">Exemplo prático de impacto no caixa:</h3>
                <p>Uma empresa de serviços faturando <strong>R$ 50.000,00/mês</strong> no Anexo V (15,5%) paga cerca de <strong>R$ 7.750,00/mês</strong> em DAS. Com reestruturação de Fator R e planejamento de pró-labore conduzido pela Cotech, a carga efetiva cai para cerca de <strong>6% a 8%</strong>, preservando mais de <strong>R$ 40.000,00 por ano</strong> no caixa da empresa.</p>
            </div>
            <ul>
                <li><strong>Fluxo de Caixa Projetado:</strong> previsibilidade de entradas, saídas e capital de giro.</li>
                <li><strong>DRE Gerencial e Ponto de Equilíbrio:</strong> saiba exatamente qual serviço ou produto dá mais lucro.</li>
                <li><strong>Precificação Estratégica:</strong> formação de preço considerando carga tributária, margem e custos fixos.</li>
            </ul>
        </div>

        <div style="background: #002b49; color: #ffffff; border-radius: 12px; padding: 36px 32px; text-align: center; margin-top: 30px;">
            <h3 style="color: #ffffff; font-size: 24px; margin: 0 0 10px;">Quer descobrir quanto sua empresa pode economizar em impostos?</h3>
            <p style="color: #cbd5e1; font-size: 15px; margin: 0 0 24px; max-width: 600px; margin-left: auto; margin-right: auto;">Agende uma conversa com nossos consultores tributários e financeiros e receba um plano sob medida para sua realidade.</p>
            <a href="/orcamento?servico=consultoria-tributaria-e-financeira" class="cbr-btn-cyan">Falar com nossos Consultores ↗</a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inFat = document.getElementById('ctf-faturamento');
    const selSeg = document.getElementById('ctf-segmento');
    const btn = document.getElementById('ctf-btn');
    const resultBox = document.getElementById('ctf-result');

    function parseMoney(val) { return (parseFloat(String(val || '').replace(/[^\d]/g, '')) || 0) / 100; }
    function fmt(val) { return val.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }); }
    inFat?.addEventListener('input', function(e) {
        e.target.value = fmt((parseFloat(e.target.value.replace(/\D/g, '') || '0')) / 100);
    });

    btn?.addEventListener('click', function() {
        const fat = parseMoney(inFat.value) || 45000;
        const regime = document.querySelector('input[name="ctf_regime"]:checked')?.value || 'simples';
        const semRevisao = document.querySelector('input[name="ctf_revisao"]:checked')?.value === 'nao';
        const taxaEcon = semRevisao ? (regime === 'simples' ? 0.048 : 0.035) : 0.02;
        const econMensal = fat * taxaEcon;

        document.getElementById('ctf-badge').textContent = semRevisao ? 'Alto Potencial de Economia Fiscal' : 'Oportunidade de Otimização Contínua';
        document.getElementById('ctf-score').textContent = (taxaEcon * 100).toFixed(1).replace('.', ',') + '% do faturamento';
        document.getElementById('ctf-desc').innerHTML = `Para uma empresa do setor de <strong>${selSeg.options[selSeg.selectedIndex].text}</strong> no regime <strong>${regime.toUpperCase()}</strong>, uma revisão estruturada de alíquotas, créditos e fluxo financeiro gera ganho direto de caixa.`;
        document.getElementById('ctf-saving').textContent = `${fmt(econMensal)} /mês (${fmt(econMensal * 12)} /ano)`;
        document.getElementById('ctf-cta').href = `/orcamento?servico=consultoria-tributaria-e-financeira&faturamento=${encodeURIComponent(fat)}&regime=${encodeURIComponent(regime)}`;

        resultBox.classList.add('show');
        resultBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
});
</script>
@endsection
