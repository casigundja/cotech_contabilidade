@extends('layouts.public')
@section('title', 'Fiscal e Tributário | Cotech Contabilidade')
@section('description', 'Gestão fiscal e tributária completa: apuração de tributos federais, estaduais e municipais, SPED, revisão de NCM/CFOP, DCTFWeb e conformidade preventiva no e-CAC.')

@section('content')
<div class="crt-page">
    <div class="cbr-breadcrumb-bar">
        <div class="container">
            <nav class="cbr-breadcrumb" aria-label="Navegação estrutural">
                <a href="/servicos">Serviços</a>
                <span class="sep">></span>
                <span class="current">Fiscal e Tributário</span>
            </nav>
        </div>
    </div>

    <section class="crt-hero-banner-section">
        <div class="crt-hero-banner">
            <div class="crt-hero-content">
                <h1>Gestão Fiscal e Tributária com rigor e previsibilidade<span class="dot-cyan">.</span></h1>
                <p>Apuração exata de tributos federais, estaduais e municipais, entrega rigorosa do SPED, auditoria de notas fiscais (NCM, CFOP, CST) e preparação contínua para a Reforma Tributária (IBS e CBS).</p>
            </div>
            <div class="crt-hero-img-wrap">
                <img src="/images/fernando.png" alt="Fernando Kiosa - CEO Cotech Contabilidade" class="crt-hero-img" width="380" height="270">
                <div class="crt-hero-badge">
                    <strong>Fernando Kiosa</strong>
                    <span>CEO · Cotech Contabilidade</span>
                    <small>Especialista Fiscal &amp; Tributário</small>
                </div>
            </div>
        </div>
    </section>

    <section class="crt-form-section" id="diagnostico-fiscal">
        <div class="container">
            <h2 class="crt-form-title">Mapeie as obrigações fiscais obrigatórias da sua empresa<span class="dot-cyan">.</span></h2>
            <div class="crt-form-grid">
                <div>
                    <div class="crt-group">
                        <label for="ft-regime" class="crt-label">Regime tributário da empresa:</label>
                        <select id="ft-regime" class="crt-select">
                            <option value="simples" selected>Simples Nacional</option>
                            <option value="presumido">Lucro Presumido</option>
                            <option value="real">Lucro Real</option>
                        </select>
                    </div>
                    <div class="crt-group">
                        <label for="ft-op" class="crt-label">Tipo de operação principal:</label>
                        <select id="ft-op" class="crt-select">
                            <option value="servicos" selected>Prestação de Serviços (NFS-e / ISS)</option>
                            <option value="comercio">Comércio Varejista / Atacadista (NF-e / NFC-e / ICMS)</option>
                            <option value="industria">Indústria (ICMS + IPI)</option>
                            <option value="misto">Comércio + Serviços</option>
                        </select>
                    </div>
                </div>
                <div>
                    <div class="crt-group">
                        <label class="crt-label">Realiza vendas ou prestação de serviços para outros estados?</label>
                        <div class="crt-radios">
                            <label class="crt-radio-label"><input type="radio" name="ft_inter" value="sim"> Sim</label>
                            <label class="crt-radio-label"><input type="radio" name="ft_inter" value="nao" checked> Não</label>
                        </div>
                    </div>
                    <div class="crt-group">
                        <label class="crt-label">Possui retenções na fonte (INSS, IRRF, CSRF) em notas?</label>
                        <div class="crt-radios">
                            <label class="crt-radio-label"><input type="radio" name="ft_ret" value="sim" checked> Sim</label>
                            <label class="crt-radio-label"><input type="radio" name="ft_ret" value="nao"> Não</label>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <button type="button" id="ft-btn" class="crt-btn-simular">Gerar Mapa de Obrigações Fiscais</button>
            </div>
            <p class="crt-legal-note">Diagnóstico informativo baseado na legislação tributária vigente (2026). Consulte nossos <a href="/pagina/termos-de-uso">Termos de Uso</a> e <a href="/pagina/privacidade">Política de Privacidade</a>.</p>

            <div id="ft-results" class="crt-results-card">
                <div class="crt-results-head">
                    <div>
                        <h3>Mapa de Conformidade Fiscal e Obrigações Acessórias</h3>
                        <small style="color: #64748b;" id="ft-res-sub">Simples Nacional · Prestação de Serviços</small>
                    </div>
                </div>
                <div class="crt-results-grid">
                    <div class="crt-res-box">
                        <div class="crt-res-title">Declarações e Guias Obrigatórias:</div>
                        <ul class="crt-res-list" id="ft-res-obrig"></ul>
                    </div>
                    <div class="crt-res-box highlight">
                        <div class="crt-res-title">Pontos Críticos de Auditoria Cotech:</div>
                        <ul class="crt-res-list" id="ft-res-riscos"></ul>
                    </div>
                </div>
                <div style="text-align: center;">
                    <a id="ft-cta" href="/orcamento?servico=fiscal-e-tributario" class="cbr-btn-cyan">Solicitar Auditoria Fiscal com a Cotech ↗</a>
                </div>
            </div>
        </div>
    </section>

    <section class="crt-support-section">
        <div class="container">
            <div class="crt-support-grid">
                <div class="crt-support-content">
                    <h2>O que entregamos na rotina Fiscal e Tributária<span class="dot-cyan">.</span></h2>
                    <ul class="crt-support-checklist">
                        <li><span class="chk">✓</span> <span>Apuração mensal de DAS, PIS, COFINS, ISS, ICMS, IRPJ e CSLL com guias antecipadas</span></li>
                        <li><span class="chk">✓</span> <span>Entrega rigorosa de SPED Fiscal, EFD-Contribuições, EFD-Reinf, DCTFWeb e PGDAS-D</span></li>
                        <li><span class="chk">✓</span> <span>Auditoria de cadastro fiscal (NCM, CEST, CFOP, retenções na fonte) para evitar multas</span></li>
                        <li><span class="chk">✓</span> <span>Monitoramento contínuo de caixa postal do e-CAC e Certidões Negativas (CND)</span></li>
                    </ul>
                    <a href="/orcamento?servico=fiscal-e-tributario" class="crt-support-btn">Solicitar proposta Fiscal e Tributária</a>
                </div>
                <div class="crt-support-img-wrap">
                    <img src="/images/francisco.jpg" alt="Francisco Calombe - Sócio Cotech Contabilidade" class="crt-support-img" width="460" height="340">
                    <div class="crt-support-badge">
                        <strong>Francisco Calombe</strong>
                        <span>Sócio · Cotech Contabilidade</span>
                        <small>Conformidade Fiscal Preventiva</small>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selReg = document.getElementById('ft-regime');
    const selOp = document.getElementById('ft-op');
    const btn = document.getElementById('ft-btn');
    const results = document.getElementById('ft-results');

    btn?.addEventListener('click', function() {
        const reg = selReg.value;
        const op = selOp.value;
        const inter = document.querySelector('input[name="ft_inter"]:checked')?.value === 'sim';
        const ret = document.querySelector('input[name="ft_ret"]:checked')?.value === 'sim';

        const obrig = [];
        const riscos = [];

        if (reg === 'simples') {
            obrig.push('<li><span>PGDAS-D (mensal até dia 20):</span> <strong>Obrigatório</strong></li>');
            obrig.push('<li><span>DEFIS (declaração anual):</span> <strong>Obrigatório</strong></li>');
            if (op === 'comercio' || op === 'misto' || op === 'industria') obrig.push('<li><span>DeSTDA (ICMS-ST / DIFAL):</span> <strong>Obrigatório</strong></li>');
            riscos.push('<li><span>Segregação de Monofásicos / ST:</span> <strong>Evita bitributação no DAS</strong></li>');
            riscos.push('<li><span>Limite RBT12 e Sublimite ICMS/ISS:</span> <strong>Monitoramento mensal</strong></li>');
        } else {
            obrig.push('<li><span>EFD-Contribuições (PIS/COFINS):</span> <strong>Obrigatório</strong></li>');
            obrig.push('<li><span>ECD + ECF (SPED Contábil/Fiscal):</span> <strong>Obrigatório</strong></li>');
            if (op !== 'servicos') obrig.push('<li><span>EFD-ICMS/IPI (SPED Fiscal):</span> <strong>Obrigatório</strong></li>');
            riscos.push('<li><span>Cruzamento NF-e × SPED × DCTFWeb:</span> <strong>Prevenção de malha fiscal</strong></li>');
            riscos.push('<li><span>Créditos de PIS/COFINS e ICMS:</span> <strong>Auditoria de NCM/CFOP</strong></li>');
        }
        if (ret) obrig.push('<li><span>EFD-Reinf + DCTFWeb (Retenções):</span> <strong>Mensal (dia 15/20)</strong></li>');
        if (inter) riscos.push('<li><span>DIFAL / Substituição Tributária:</span> <strong>Validação por UF destino</strong></li>');
        riscos.push('<li><span>Transição Reforma Tributária (IBS/CBS):</span> <strong>Adequação de notas 2026</strong></li>');

        document.getElementById('ft-res-sub').textContent = `${selReg.options[selReg.selectedIndex].text} · ${selOp.options[selOp.selectedIndex].text}`;
        document.getElementById('ft-res-obrig').innerHTML = obrig.join('');
        document.getElementById('ft-res-riscos').innerHTML = riscos.join('');
        document.getElementById('ft-cta').href = `/orcamento?servico=fiscal-e-tributario&regime=${encodeURIComponent(reg)}`;

        results.classList.add('show');
        results.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
});
</script>
@endsection
