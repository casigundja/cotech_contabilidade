@extends('layouts.public')
@section('title', 'Fiscal e Tributário | Cotech Contabilidade')
@section('description', 'Gestão fiscal e tributária completa: apuração de tributos federais, estaduais e municipais, SPED, notas fiscais, revisão de NCM/CFOP e prevenção de autuações.')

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
                <p>Cuidamos da apuração exata dos tributos federais, estaduais e municipais, revisão de notas fiscais (NCM, CFOP, CST), obrigações SPED e preparação para a Reforma Tributária (IBS e CBS).</p>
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
@endsection
