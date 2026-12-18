@extends('layouts.public')
@section('title', 'MEI e Simples Nacional | Cotech Contabilidade')
@section('description', 'Assessoria completa para MEI e Simples Nacional: abertura, regularização de DAS, DASN-SIMEI, controle do teto de R$ 81 mil (regra dos 20%) e migração segura para Microempresa (ME).')

@section('content')
<div class="cbr-page">
    <!-- BREADCRUMB -->
    <div class="cbr-breadcrumb-bar">
        <div class="container">
            <nav class="cbr-breadcrumb" aria-label="Navegação estrutural">
                <a href="/servicos">Serviços</a>
                <span class="sep">></span>
                <span class="current">MEI e Simples Nacional</span>
            </nav>
        </div>
    </div>

    <!-- HERO SECTION & DIAGNÓSTICO MEI -->
    <div class="cbr-hero-section">
        <div class="cbr-hero-container">
            <h1 class="cbr-main-title">MEI e Simples Nacional<span class="dot-cyan">.</span></h1>
            <p class="cbr-lead-p">Atendimento sob medida para o Microempreendedor Individual: abertura correta, regularização de pendências, entrega da DASN-SIMEI, parcelamento de débitos e transição planejada para Microempresa (ME).</p>
            <p class="cbr-lead-p">Simule abaixo sua guia DAS-MEI e verifique se seu faturamento está próximo do limite anual de R$ 81.000,00.</p>
        </div>

        <div class="cbr-calc-wrapper">
            <div class="cbr-consultant-col">
                <div class="cbr-consultant-frame">
                    <div class="cbr-avatar-bg-circle" aria-hidden="true"></div>
                    <div class="cbr-avatar-mask">
                        <img src="/images/cotech-socios.png" alt="Francisco Calombe - Sócio da Cotech Contabilidade" width="320" height="320">
                    </div>
                    <div class="cbr-consultant-badges">
                        <div class="cbr-badge-pill-name">Francisco Calombe</div>
                        <div class="cbr-badge-pill-role">
                            <span class="role-title">Sócio · Cotech Contabilidade</span>
                            <span class="role-crc">Especialista em MEI &amp; ME</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cbr-form-col">
                <div class="cbr-form-group">
                    <label for="mei-ativ" class="cbr-form-label">Qual é a atividade do seu MEI?</label>
                    <select id="mei-ativ" class="cbr-select">
                        <option value="servicos" selected>Prestação de Serviços (INSS + ISS)</option>
                        <option value="comercio">Comércio ou Indústria (INSS + ICMS)</option>
                        <option value="misto">Comércio e Serviços (INSS + ICMS + ISS)</option>
                    </select>
                </div>

                <div class="cbr-form-group">
                    <label for="mei-fat" class="cbr-form-label">
                        Qual seu faturamento mensal médio?
                        <span class="info-tip" title="O teto atual do MEI é R$ 81.000/ano (média de R$ 6.750/mês)">ⓘ</span>
                    </label>
                    <input type="text" id="mei-fat" class="cbr-input" value="R$ 5.500,00" placeholder="R$ 0,00">
                </div>

                <div class="cbr-form-group">
                    <label for="mei-demanda" class="cbr-form-label">Qual suporte você precisa agora?</label>
                    <select id="mei-demanda" class="cbr-select">
                        <option value="mensal" selected>Assessoria mensal, emissão de DAS e NF</option>
                        <option value="dasn">Entrega da Declaração Anual (DASN-SIMEI)</option>
                        <option value="parcelamento">Regularização e parcelamento de DAS em atraso</option>
                        <option value="desenquadramento">Migração / Desenquadramento de MEI para ME</option>
                    </select>
                </div>

                <button type="button" id="mei-btn" class="cbr-btn-cyan cbr-btn-full">Verificar situação do meu MEI</button>

                <div id="mei-result" class="cbr-results-card">
                    <div class="cbr-results-header">
                        <h4>Diagnóstico do seu MEI</h4>
                        <small id="mei-res-sub">Baseado no limite anual de R$ 81.000,00</small>
                    </div>
                    <div class="cbr-res-list">
                        <div class="cbr-res-item">
                            <span>Guia DAS-MEI mensal estimada:</span>
                            <strong id="mei-res-das">R$ 80,90</strong>
                        </div>
                        <div class="cbr-res-item">
                            <span>Projeção de faturamento anual:</span>
                            <strong id="mei-res-anual">R$ 66.000,00</strong>
                        </div>
                        <div class="cbr-res-item highlight-total">
                            <span>Situação frente ao teto MEI:</span>
                            <strong id="mei-res-status">Dentro do limite anual</strong>
                        </div>
                    </div>
                    <div class="cbr-res-saving">
                        <span>Recomendação Cotech:</span>
                        <strong id="mei-res-rec">Mantenha DASN-SIMEI e notas fiscais em dia</strong>
                    </div>
                    <a id="mei-cta" href="/orcamento?servico=servicos-para-mei" class="cbr-btn-cyan cbr-btn-full">Falar com Especialista MEI da Cotech ↗</a>
                </div>
            </div>
        </div>

        <div class="cbr-disclaimer-wrapper">
            <p class="cbr-disclaimer-text">
                Os valores da guia DAS-MEI acompanham 5% do salário mínimo vigente mais ICMS/ISS fixo. Veja nossa <a href="/pagina/privacidade">Política de Privacidade</a> e <a href="#servicos-mei-lista">tudo que fazemos pelo seu MEI</a>.
            </p>
            <span class="cbr-disclaimer-date">Atualizado para 2026</span>
        </div>
    </div>

    <!-- SECTION: O QUE FAZEMOS PELO MEI -->
    <section class="cbr-section-why" id="servicos-mei-lista">
        <div class="container">
            <h2 class="cbr-section-title">Soluções completas para o Microempreendedor Individual</h2>
            <div class="cbr-cards-grid">
                <div class="cbr-card">
                    <div class="cbr-card-icon">🚀</div>
                    <h3>Abertura e Alteração</h3>
                    <p>Formalização correta com escolha dos CNAEs permitidos, liberação de emissão de NFS-e no padrão nacional e atualização de endereço/atividades.</p>
                </div>
                <div class="cbr-card">
                    <div class="cbr-card-icon">📅</div>
                    <h3>DASN-SIMEI e Guias</h3>
                    <p>Entrega pontual da Declaração Anual do MEI, controle de faturamento mensal e acompanhamento de obrigações para evitar bloqueio do CNPJ.</p>
                </div>
                <div class="cbr-card">
                    <div class="cbr-card-icon">💳</div>
                    <h3>Parcelamento de Débitos</h3>
                    <p>Levantamento de guias em atraso, negociação na Receita Federal e PGFN (Dívida Ativa) para recuperar sua Certidão Negativa e manter benefícios do INSS.</p>
                </div>
                <div class="cbr-card">
                    <div class="cbr-card-icon">📈</div>
                    <h3>Migração MEI → ME</h3>
                    <p>Cresceu além de R$ 81 mil/ano ou precisa contratar equipe? Conduzimos o desenquadramento planejado para Microempresa sem multas retroativas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: PASSO A PASSO -->
    <section class="cbr-section-steps">
        <div class="container">
            <h2 class="cbr-section-title">Cuide do seu MEI com a Cotech<span class="dot-cyan">.</span></h2>
            <div class="cbr-steps-wrapper">
                <div class="cbr-steps-line" aria-hidden="true"></div>
                <div class="cbr-step-item">
                    <div class="cbr-step-number">1</div>
                    <h4>Diagnóstico Gratuito</h4>
                    <p>Verificamos pendências no Simples Nacional, limite de faturamento e situação cadastral do seu CNPJ.</p>
                </div>
                <div class="cbr-step-item">
                    <div class="cbr-step-number">2</div>
                    <h4>Regularização Rápida</h4>
                    <p>Emitimos guias, parcelamos débitos ou entregamos declarações atrasadas com total transparência.</p>
                </div>
                <div class="cbr-step-item">
                    <div class="cbr-step-number">3</div>
                    <h4>Crescimento Seguro</h4>
                    <p>Quando chegar a hora de virar ME, fazemos toda a transição contábil mantendo seu negócio em conformidade.</p>
                </div>
            </div>
            <div>
                <a href="/orcamento?servico=servicos-para-mei" class="cbr-btn-cyan">Solicitar atendimento MEI agora ↗</a>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selAtiv = document.getElementById('mei-ativ');
    const inFat = document.getElementById('mei-fat');
    const selDem = document.getElementById('mei-demanda');
    const btn = document.getElementById('mei-btn');
    const resultCard = document.getElementById('mei-result');

    function parseMoney(v) { return (parseFloat(String(v || '').replace(/[^\d]/g, '')) || 0) / 100; }
    function fmt(v) { return v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }); }
    inFat?.addEventListener('input', e => {
        e.target.value = fmt((parseFloat(e.target.value.replace(/\D/g, '') || '0')) / 100);
    });

    btn?.addEventListener('click', function() {
        const fat = parseMoney(inFat.value) || 5500;
        const anual = fat * 12;
        const dasMap = { servicos: 80.90, comercio: 76.90, misto: 81.90 };
        const das = dasMap[selAtiv.value] || 80.90;

        let status = 'Dentro do limite anual (R$ 81.000)';
        let rec = 'Mantenha suas guias DAS e DASN-SIMEI em dia.';
        if (anual > 97200) {
            status = 'Excesso acima de 20% (> R$ 97.200) — Desenquadramento retroativo';
            rec = 'Pela LC 123/2006, exceder 20% obriga migração retroativa a janeiro do ano corrente no Simples Nacional. Fale urgente com a Cotech.';
        } else if (anual > 81000) {
            status = 'Excesso até 20% (R$ 81 mil a R$ 97,2 mil) — Migração para ME';
            rec = 'Recolha o DAS complementar sobre o excesso e planeje o desenquadramento para ME a partir de 1º de janeiro do próximo ano.';
        } else if (anual >= 65000) {
            status = 'Atenção: acima de 80% do limite MEI';
            rec = 'Planeje sua transição para Microempresa (ME) no Simples Nacional antes de ultrapassar R$ 81 mil.';
        }

        document.getElementById('mei-res-das').textContent = fmt(das);
        document.getElementById('mei-res-anual').textContent = fmt(anual);
        document.getElementById('mei-res-status').textContent = status;
        document.getElementById('mei-res-rec').textContent = rec;
        document.getElementById('mei-cta').href = `/orcamento?servico=servicos-para-mei&faturamento=${encodeURIComponent(fat)}`;

        resultCard.classList.add('show');
        resultCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
});
</script>
@endsection
