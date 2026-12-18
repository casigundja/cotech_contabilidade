@extends('layouts.public')
@section('title', 'Planejamento Tributário | Cotech Contabilidade')
@section('description', 'Planejamento tributário estratégico e elisão fiscal 100% legal: escolha do melhor regime (Simples, Presumido ou Real), Fator R, recuperação de créditos e Reforma Tributária.')

@section('content')
<div class="cfr-page">
    <div class="cbr-breadcrumb-bar">
        <div class="container">
            <nav class="cbr-breadcrumb" aria-label="Navegação estrutural">
                <a href="/servicos">Serviços</a>
                <span class="sep">></span>
                <span class="current">Planejamento Tributário</span>
            </nav>
        </div>
    </div>

    <div class="cfr-hero-section">
        <div class="cfr-hero-container">
            <h1 class="cfr-main-title">Planejamento Tributário Estratégico</h1>
            <p class="cfr-lead-p">Reduza legalmente a carga de impostos da sua empresa através de estudos comparativos de regimes, estratégia de Fator R, recuperação de créditos e blindagem para a Reforma Tributária.</p>
        </div>

        <div class="cfr-card">
            <div class="cfr-group">
                <label for="pt-fat" class="cfr-label">Faturamento bruto mensal médio da empresa:*</label>
                <input type="text" id="pt-fat" class="cfr-input" value="R$ 60.000,00" placeholder="R$ 0,00">
            </div>
            <div class="cfr-group">
                <label for="pt-reg" class="cfr-label">Regime tributário atual:</label>
                <select id="pt-reg" class="cfr-select">
                    <option value="simples" selected>Simples Nacional</option>
                    <option value="presumido">Lucro Presumido</option>
                    <option value="real">Lucro Real</option>
                </select>
            </div>
            <button type="button" id="pt-btn" class="cfr-btn-calc">SIMULAR ECONOMIA TRIBUTÁRIA</button>

            <div id="pt-res" class="cfr-result-box">
                <div class="cfr-res-badge anexo-3">Estudo Recomendado pela Cotech</div>
                <div id="pt-val" class="cfr-res-score">R$ 32.400,00 /ano</div>
                <p id="pt-desc" class="cfr-res-desc">Potencial médio de economia anual com revisão de enquadramento, segregação de receitas e Fator R.</p>
                <a id="pt-cta" href="/orcamento?servico=planejamento-tributario" class="cfr-res-cta">Solicitar Planejamento Tributário Personalizado ↗</a>
            </div>
        </div>
    </div>

    <section class="cfr-section-banner">
        <div class="cfr-banner-decor-circle" aria-hidden="true"></div>
        <div class="cfr-banner-grid">
            <div class="cfr-banner-left">
                <span class="cfr-banner-eyebrow">ELISÃO FISCAL</span>
                <h2>Pague exatamente o imposto devido — nem um centavo a mais</h2>
            </div>
            <div class="cfr-banner-right-box">
                <p>Comparamos Simples Nacional, Lucro Presumido e Lucro Real com números reais da sua operação, avaliando incentivos setoriais, créditos de PIS/COFINS, ICMS-ST e regras de transição do IVA Dual (IBS/CBS).</p>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inFat = document.getElementById('pt-fat');
    const selReg = document.getElementById('pt-reg');
    const btn = document.getElementById('pt-btn');
    const res = document.getElementById('pt-res');
    function parseMoney(v) { return (parseFloat(String(v || '').replace(/[^\d]/g, '')) || 0) / 100; }
    function fmt(v) { return v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }); }
    inFat?.addEventListener('input', e => { e.target.value = fmt((parseFloat(e.target.value.replace(/\D/g, '') || '0')) / 100); });
    btn?.addEventListener('click', function() {
        const fat = parseMoney(inFat.value) || 60000;
        const anual = fat * 0.045 * 12;
        document.getElementById('pt-val').textContent = fmt(anual) + ' /ano';
        document.getElementById('pt-cta').href = `/orcamento?servico=planejamento-tributario&faturamento=${encodeURIComponent(fat)}&regime=${encodeURIComponent(selReg.value)}`;
        res.classList.add('show');
        res.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
});
</script>
@endsection
