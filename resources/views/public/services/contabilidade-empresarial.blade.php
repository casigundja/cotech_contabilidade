@extends('layouts.public')
@section('title', 'Contabilidade Empresarial | Cotech Contabilidade')
@section('description', 'Contabilidade empresarial completa e consultiva: escrituração contábil, balancetes, DRE, obrigações acessórias e suporte estratégico para decisões seguras.')

@section('content')
<div class="cpj-page">
    <div class="cpj-breadcrumb-bar">
        <div class="container">
            <nav class="cbr-breadcrumb" aria-label="Navegação estrutural">
                <a href="/servicos">Serviços</a>
                <span class="sep">></span>
                <span class="current">Contabilidade Empresarial</span>
            </nav>
        </div>
    </div>

    <div class="cpj-hero-section">
        <div class="container">
            <div class="cpj-hero-card">
                <div class="cpj-hero-content">
                    <h1>Contabilidade Empresarial completa e próxima do seu negócio<span class="dot-cyan">.</span></h1>
                    <p>Organização contábil estratégica para você entender os números reais da sua empresa, manter total conformidade legal e tomar decisões de crescimento com clareza e segurança.</p>
                </div>
                <div class="cpj-hero-image">
                    <img src="/images/cotech-abrir-empresa.jpg" alt="Contador especialista em Contabilidade Empresarial Cotech" width="320" height="240">
                </div>
            </div>

            <div class="cpj-form-card">
                <div class="cpj-form-title">Simule o escopo ideal de Contabilidade Empresarial para sua empresa:</div>
                <div class="cpj-form-grid-3">
                    <div class="cpj-field">
                        <label for="ce-regime">Regime tributário:</label>
                        <select id="ce-regime" class="cpj-input">
                            <option value="Simples Nacional" selected>Simples Nacional</option>
                            <option value="Lucro Presumido">Lucro Presumido</option>
                            <option value="Lucro Real">Lucro Real</option>
                        </select>
                    </div>
                    <div class="cpj-field">
                        <label for="ce-fat">Faturamento mensal médio:</label>
                        <input type="text" id="ce-fat" class="cpj-input" value="R$ 35.000,00" placeholder="R$ 0,00">
                    </div>
                    <div class="cpj-field">
                        <label for="ce-func">Quantidade de colaboradores:</label>
                        <select id="ce-func" class="cpj-input">
                            <option value="0" selected>Somente sócios (sem CLT)</option>
                            <option value="1-5">1 a 5 colaboradores</option>
                            <option value="6-20">6 a 20 colaboradores</option>
                            <option value="20+">Mais de 20 colaboradores</option>
                        </select>
                    </div>
                </div>

                <div class="cpj-form-footer">
                    <p class="cpj-form-note">Escopo sob medida para empresas de serviços, comércio e indústria. Consulte nossa <a href="/pagina/privacidade">Política de Privacidade</a>.</p>
                    <button type="button" id="ce-btn" class="cpj-btn-result">VER ESCOPO RECOMENDADO</button>
                </div>

                <div id="ce-results" class="cpj-results-card">
                    <div class="cpj-sugestao-banner">
                        <div>
                            <span>Plano operacional recomendado pela Cotech:</span>
                            <p id="ce-res-desc" style="margin: 4px 0 0; font-size: 13px; color: #cbd5e1;">Escrituração mensal, balancete, DRE, obrigações fiscais e Portal do Cliente.</p>
                        </div>
                        <strong id="ce-res-plano">Contabilidade Consultiva</strong>
                    </div>
                    <div style="text-align: center; margin-top: 20px;">
                        <a id="ce-cta" href="/orcamento?servico=contabilidade-empresarial" class="cbr-btn-cyan">Solicitar Proposta de Contabilidade Empresarial ↗</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="cpj-section-cards">
        <div class="container">
            <div class="cpj-cards-compare-grid">
                <div class="cpj-compare-card card-pj">
                    <span class="cpj-badge-pill pill-pj">Rotina Contábil &amp; Demonstrações</span>
                    <ul class="cpj-bullet-list">
                        <li><span class="chk">✓</span> <span><strong>Escrituração Contábil Completa:</strong> conciliação bancária, balancetes mensais e Balanço Patrimonial anual.</span></li>
                        <li><span class="chk">✓</span> <span><strong>DRE Gerencial:</strong> visão clara de receitas, custos, despesas e margem de lucro real.</span></li>
                        <li><span class="chk">✓</span> <span><strong>Distribuição de Lucros Isenta:</strong> respaldo contábil formal para retirada segura pelos sócios.</span></li>
                    </ul>
                </div>
                <div class="cpj-compare-card card-clt">
                    <span class="cpj-badge-pill pill-clt">Conformidade &amp; Atendimento</span>
                    <ul class="cpj-bullet-list">
                        <li><span class="chk">✓</span> <span><strong>Obrigações Acessórias em Dia:</strong> ECD, ECF, DEFIS e manutenção de Certidões Negativas (CND).</span></li>
                        <li><span class="chk">✓</span> <span><strong>Portal do Cliente Cotech:</strong> guias, relatórios e documentos centralizados com segurança.</span></li>
                        <li><span class="chk">✓</span> <span><strong>Atendimento Consultivo:</strong> especialistas acessíveis para apoiar cada decisão do seu negócio.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inFat = document.getElementById('ce-fat');
    const selReg = document.getElementById('ce-regime');
    const btn = document.getElementById('ce-btn');
    const res = document.getElementById('ce-results');
    function fmt(v) { return v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }); }
    inFat?.addEventListener('input', e => { e.target.value = fmt((parseFloat(e.target.value.replace(/\D/g, '') || '0')) / 100); });
    btn?.addEventListener('click', function() {
        const reg = selReg.value;
        const obrigMap = {
            'Simples Nacional': 'Obrigações legais: PGDAS-D mensal, DEFIS anual, escrituração contábil regular (Balanço + DRE) para respaldar distribuição de lucros.',
            'Lucro Presumido': 'Obrigações legais: EFD-Contribuições, EFD-Reinf, DCTFWeb, ECD e ECF anuais, além de balancetes e DRE trimestrais/mensais.',
            'Lucro Real': 'Obrigações legais: Balancetes mensais obrigatórios, LALUR/LACS, SPED Contábil e Fiscal completo e auditoria preventiva.'
        };
        document.getElementById('ce-res-plano').textContent = reg === 'Lucro Real' ? 'Contabilidade Corporativa (Lucro Real)' : `Contabilidade Consultiva (${reg})`;
        document.getElementById('ce-res-desc').textContent = obrigMap[reg] || '';
        document.getElementById('ce-cta').href = `/orcamento?servico=contabilidade-empresarial&regime=${encodeURIComponent(reg)}`;
        res.classList.add('show');
        res.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
});
</script>
@endsection
