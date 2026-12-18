@extends('layouts.public')
@section('title', 'Trocar de Contador Sem Burocracia | Cotech Contabilidade')
@section('description', 'Migre sua contabilidade para a Cotech sem dor de cabeça. Cuidamos da transferência de documentos, balancete, eSocial e procuração e-CAC com atendimento consultivo.')

@section('content')
<div class="crt-page">
    <!-- BREADCRUMB -->
    <div class="cbr-breadcrumb-bar">
        <div class="container">
            <nav class="cbr-breadcrumb" aria-label="Navegação estrutural">
                <a href="/servicos">Serviços</a>
                <span class="sep">></span>
                <span class="current">Trocar de Contador</span>
            </nav>
        </div>
    </div>

    <!-- 01. HERO BANNER -->
    <section class="crt-hero-banner-section">
        <div class="crt-hero-banner">
            <div class="crt-hero-content">
                <h1>Troque de contador sem burocracia e sem parar sua empresa<span class="dot-cyan">.</span></h1>
                <p>Nossa equipe conduz toda a transição junto ao escritório anterior — balancete, declarações, folha de pagamento, eSocial e procuração e-CAC — com sigilo e agilidade.</p>
            </div>
            <div class="crt-hero-img-wrap">
                <img src="/images/fernando.png" alt="Fernando Kiosa - CEO da Cotech Contabilidade" class="crt-hero-img" width="380" height="270">
                <div class="crt-hero-badge">
                    <strong>Fernando Kiosa</strong>
                    <span>CEO · Cotech Contabilidade</span>
                    <small>Migração Contábil Assistida</small>
                </div>
            </div>
        </div>
    </section>

    <!-- 02. CHECKLIST INTERATIVO DE MIGRAÇÃO -->
    <section class="crt-form-section" id="checklist-troca">
        <div class="container">
            <h2 class="crt-form-title">Checklist interativo para migrar sua empresa<span class="dot-cyan">.</span></h2>
            <p class="muted" style="margin-bottom:24px">Marque os documentos que você já possui. Tudo o que faltar, nossa equipe solicita formalmente ao contador anterior.</p>

            <div class="crt-form-grid">
                <div class="stack">
                    <label class="check"><input type="checkbox" class="sw-item"><span><strong>Contrato Social / Requerimento de Empresário</strong> e última alteração consolidada</span></label>
                    <label class="check"><input type="checkbox" class="sw-item"><span><strong>Certificado Digital e-CNPJ (A1)</strong> ativo ou senha Gov.br para procuração e-CAC</span></label>
                    <label class="check"><input type="checkbox" class="sw-item"><span><strong>Balancete de transferência e razão contábil</strong> do exercício atual</span></label>
                </div>
                <div class="stack">
                    <label class="check"><input type="checkbox" class="sw-item"><span><strong>Recibos de entrega das declarações</strong> (PGDAS-D, DEFIS, ECD/ECF ou DCTFWeb)</span></label>
                    <label class="check"><input type="checkbox" class="sw-item"><span><strong>Folha de pagamento e eventos do eSocial</strong> (se houver funcionários ou pró-labore)</span></label>
                    <label class="check"><input type="checkbox" class="sw-item"><span><strong>Acesso à Prefeitura (NFS-e)</strong> e Inscrição Estadual (quando comércio)</span></label>
                </div>
            </div>

            <div style="background: #e0f2fe; border-radius: 8px; padding: 14px 18px; margin: 22px 0; font-size: 14px; color: #0369a1;" id="sw-progress" aria-live="polite">
                0 de 6 itens marcados — mesmo sem todos os documentos em mãos, você já pode iniciar a migração com a Cotech.
            </div>

            <div>
                <a href="/orcamento?servico=contabilidade-empresarial" class="crt-btn-simular" style="display:inline-block;text-decoration:none">Iniciar migração assistida agora ↗</a>
            </div>
        </div>
    </section>

    <!-- 03. PASSOS NUMERADOS -->
    <section class="rpa-steps-section">
        <div class="container">
            <h2 class="rpa-steps-title">Como funciona a troca de contador em 3 etapas<span class="dot-cyan">.</span></h2>
            <p class="rpa-steps-sub">Você pode migrar em qualquer mês do ano, sem multas fiscais e sem perder seu histórico contábil.</p>
            <div class="rpa-steps-grid">
                <div class="rpa-step-item">
                    <div class="rpa-step-circle">1</div>
                    <h3 class="rpa-step-heading">Diagnóstico e Distrato</h3>
                    <p class="rpa-step-desc">Revisamos seu regime tributário atual e orientamos a comunicação formal ao escritório anterior.</p>
                </div>
                <div class="rpa-step-item">
                    <div class="rpa-step-circle">2</div>
                    <h3 class="rpa-step-heading">Recebimento Técnico</h3>
                    <p class="rpa-step-desc">Conferimos balancete, declarações, folha no eSocial, certidões e procuração digital no e-CAC.</p>
                </div>
                <div class="rpa-step-item">
                    <div class="rpa-step-circle">3</div>
                    <h3 class="rpa-step-heading">Operação no Portal Cotech</h3>
                    <p class="rpa-step-desc">Sua empresa passa a operar com guias antecipadas no Portal do Cliente e atendimento próximo.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 04. SUPORTE CONSULTIVO -->
    <section class="crt-support-section">
        <div class="container">
            <div class="crt-support-grid">
                <div class="crt-support-content">
                    <h2>Por que empresas escolhem migrar para a Cotech<span class="dot-cyan">.</span></h2>
                    <ul class="crt-support-checklist">
                        <li><span class="chk">✓</span> <span>Atendimento ágil e humano com especialistas dedicados ao seu CNPJ</span></li>
                        <li><span class="chk">✓</span> <span>Revisão tributária na entrada para garantir que você não pague impostos a maior</span></li>
                        <li><span class="chk">✓</span> <span>Portal do Cliente organizado com guias, folhas, CNDs e balancetes</span></li>
                        <li><span class="chk">✓</span> <span>Transição acompanhada sem interromper a emissão das suas notas fiscais</span></li>
                    </ul>
                    <a href="/orcamento?servico=contabilidade-empresarial" class="crt-support-btn">Falar com um especialista Cotech</a>
                </div>
                <div class="crt-support-img-wrap">
                    <img src="/images/francisco.jpg" alt="Francisco Calombe - Sócio Cotech Contabilidade" class="crt-support-img" width="460" height="340">
                    <div class="crt-support-badge">
                        <strong>Francisco Calombe</strong>
                        <span>Sócio · Cotech Contabilidade</span>
                        <small>Atendimento Contábil Consultivo</small>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const items = [...document.querySelectorAll('.sw-item')];
    const progress = document.getElementById('sw-progress');
    function update() {
        const done = items.filter(i => i.checked).length;
        if (progress) {
            progress.textContent = done === items.length
                ? `${done} de ${items.length} itens prontos! Sua empresa já pode concluir a migração com agilidade.`
                : `${done} de ${items.length} itens marcados — mesmo sem todos os documentos, nossa equipe cuida do restante.`;
        }
    }
    items.forEach(i => i.addEventListener('change', update));
});
</script>
@endsection
