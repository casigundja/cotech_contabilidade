@extends('layouts.public')
@section('title', 'Planejamento Tributário | Cotech Contabilidade')
@section('description', 'Compare Simples Nacional (com Fator R), Lucro Presumido e Lucro Real. Elisão fiscal 100% legal, recuperação de créditos e preparação para a Reforma Tributária.')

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
            <p class="cfr-lead-p">Compare matematicamente Simples Nacional (com Fator R), Lucro Presumido e Lucro Real para escolher o regime tributário legalmente mais econômico para sua empresa.</p>
        </div>

        <div class="cfr-card">
            <div class="cfr-group">
                <label for="pt-fat" class="cfr-label">Faturamento bruto mensal médio:*</label>
                <input type="text" id="pt-fat" class="cfr-input" value="R$ 60.000,00" placeholder="R$ 0,00">
            </div>
            <div class="cfr-group">
                <label for="pt-folha" class="cfr-label">Folha de pagamento + pró-labore mensal (para cálculo do Fator R):</label>
                <input type="text" id="pt-folha" class="cfr-input" value="R$ 18.000,00" placeholder="R$ 0,00">
            </div>
            <div class="cfr-group">
                <label for="pt-margem" class="cfr-label">Margem de lucro líquido estimada (%):</label>
                <select id="pt-margem" class="cfr-select">
                    <option value="0.10">Baixa (até 10% — favorece Lucro Real)</option>
                    <option value="0.25" selected>Média (cerca de 25%)</option>
                    <option value="0.45">Alta (acima de 40% — comum em serviços)</option>
                </select>
            </div>
            <div class="cfr-legal-note">
                <p style="margin:0">Simulação comparativa de caráter estritamente informativo conforme NBC PG 01 (CFC). O enquadramento oficial exige análise de CNAE, RBT12 e despesas dedutíveis. Consulte nossos <a href="/pagina/termos-de-uso">Termos de Uso</a>.</p>
            </div>
            <button type="button" id="pt-btn" class="cfr-btn-calc">COMPARAR OS 3 REGIMES TRIBUTÁRIOS</button>

            <div id="pt-res" class="cfr-result-box">
                <div id="pt-badge" class="cfr-res-badge anexo-3">Regime Mais Econômico Estimado</div>
                <div id="pt-val" class="cfr-res-score">Simples Nacional (Anexo III)</div>
                <p id="pt-desc" class="cfr-res-desc"></p>
                <div id="pt-breakdown" style="background:#f8fafc;border-radius:8px;padding:14px;margin-bottom:16px;font-size:13.5px;text-align:left;color:#0f172a;line-height:1.8"></div>
                <a id="pt-cta" href="/orcamento?servico=planejamento-tributario" class="cfr-res-cta">Solicitar Estudo Tributário Formal com Contador ↗</a>
            </div>
        </div>
    </div>

    <section class="cfr-section-banner">
        <div class="cfr-banner-decor-circle" aria-hidden="true"></div>
        <div class="cfr-banner-grid">
            <div class="cfr-banner-left">
                <span class="cfr-banner-eyebrow">ELISÃO FISCAL LEGAL</span>
                <h2>Pague exatamente o imposto devido — dentro da lei</h2>
            </div>
            <div class="cfr-banner-right-box">
                <p>Comparamos Simples Nacional, Lucro Presumido e Lucro Real com números reais da sua operação, avaliando Fator R, incentivos setoriais, créditos de PIS/COFINS, ICMS-ST e regras de transição da Reforma Tributária (EC 132/2023).</p>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inFat = document.getElementById('pt-fat');
    const inFolha = document.getElementById('pt-folha');
    const selMargem = document.getElementById('pt-margem');
    const btn = document.getElementById('pt-btn');
    const res = document.getElementById('pt-res');

    function parseMoney(v) { return (parseFloat(String(v || '').replace(/[^\d]/g, '')) || 0) / 100; }
    function fmt(v) { return v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }); }
    [inFat, inFolha].forEach(el => el?.addEventListener('input', e => {
        e.target.value = fmt((parseFloat(e.target.value.replace(/\D/g, '') || '0')) / 100);
    }));

    btn?.addEventListener('click', function() {
        const fat = parseMoney(inFat.value) || 60000;
        const folha = parseMoney(inFolha.value) || 0;
        const margem = parseFloat(selMargem.value) || 0.25;

        const fatorR = fat > 0 ? folha / fat : 0;
        const aliqSimples = fatorR >= 0.28 ? 0.095 : 0.165;
        const impostoSimples = fat * aliqSimples;

        // Lucro Presumido serviços: PIS/COFINS 3.65% + ISS ~3.5% + IRPJ/CSLL (presunção 32%) + adicional IRPJ > R$ 20k
        const basePres = fat * 0.32;
        const adicIrpj = Math.max(0, basePres - 20000) * 0.10;
        const impostoPresumido = fat * (0.0365 + 0.035) + (basePres * 0.24) + adicIrpj + (folha * 0.20);

        // Lucro Real simplificado: PIS/COFINS não cumulativo líquido ~5% + ISS 3.5% + IRPJ/CSLL 24% sobre lucro líquido + adicional
        const lucroRealBase = fat * margem;
        const adicReal = Math.max(0, lucroRealBase - 20000) * 0.10;
        const impostoReal = fat * 0.085 + (lucroRealBase * 0.24) + adicReal + (folha * 0.20);

        const opcoes = [
            { nome: `Simples Nacional (${fatorR >= 0.28 ? 'Anexo III via Fator R' : 'Anexo V'})`, valor: impostoSimples },
            { nome: 'Lucro Presumido', valor: impostoPresumido },
            { nome: 'Lucro Real', valor: impostoReal }
        ].sort((a, b) => a.valor - b.valor);

        const melhor = opcoes[0];
        const pior = opcoes[2];
        const econAnual = (pior.valor - melhor.valor) * 12;

        document.getElementById('pt-val').textContent = melhor.nome;
        document.getElementById('pt-desc').innerHTML = `Fator R calculado: <strong>${(fatorR * 100).toFixed(1)}%</strong>. Diferença estimada de até <strong>${fmt(econAnual)}/ano</strong> entre o regime mais vantajoso e o mais oneroso.`;
        document.getElementById('pt-breakdown').innerHTML = opcoes.map((o, idx) =>
            `<div>${idx === 0 ? '✅ ' : '• '}<strong>${o.nome}:</strong> ${fmt(o.valor)} /mês (${((o.valor / fat) * 100).toFixed(1)}% efetivo)</div>`
        ).join('');
        document.getElementById('pt-cta').href = `/orcamento?servico=planejamento-tributario&faturamento=${encodeURIComponent(fat)}&fator=${encodeURIComponent((fatorR * 100).toFixed(1))}`;

        res.classList.add('show');
        res.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
});
</script>
@endsection
