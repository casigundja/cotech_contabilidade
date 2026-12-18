@extends('layouts.public')
@section('title', 'Abertura e Regularização de Empresas | Cotech Contabilidade')
@section('description', 'Abra ou regularize sua empresa sem burocracia com a Cotech Contabilidade. Cuidamos do CNPJ, alvarás, licenças, alterações contratuais e enquadramento tributário ideal.')

@section('content')
<div class="cbr-page">
    <!-- BREADCRUMB -->
    <div class="cbr-breadcrumb-bar">
        <div class="container">
            <nav class="cbr-breadcrumb" aria-label="Navegação estrutural">
                <a href="/servicos">Serviços</a>
                <span class="sep">></span>
                <span class="current">Abertura e Regularização de Empresas</span>
            </nav>
        </div>
    </div>

    <!-- HERO SECTION & SIMULADOR DE ABERTURA/REGULARIZAÇÃO -->
    <div class="cbr-hero-section">
        <div class="cbr-hero-container">
            <h1 class="cbr-main-title">Abertura e Regularização de Empresas<span class="dot-cyan">.</span></h1>
            <p class="cbr-lead-p">Cuidamos de todas as etapas burocráticas para formalizar ou regularizar o seu negócio junto à Receita Federal, Junta Comercial, Prefeitura e órgãos de classe.</p>
            <p class="cbr-lead-p">Simule abaixo o prazo e o roteiro exato para abrir, alterar ou regularizar sua empresa com a equipe especialista da Cotech.</p>
        </div>

        <!-- TWO COLUMNS -->
        <div class="cbr-calc-wrapper">
            <!-- LEFT: CONSULTANT WITH DUAL-CIRCLE DESIGN AND PILL BADGES -->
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
                            <span class="role-crc">Legalização &amp; Regularização</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: FORM -->
            <div class="cbr-form-col">
                <div class="cbr-form-group">
                    <label for="srv-abr-tipo" class="cbr-form-label">Qual serviço societário você precisa?</label>
                    <select id="srv-abr-tipo" class="cbr-select">
                        <option value="abertura" selected>Abertura completa de empresa (novo CNPJ)</option>
                        <option value="regularizacao">Regularização de CNPJ inapto / pendências fiscais</option>
                        <option value="alteracao">Alteração contratual (endereço, sócios ou CNAE)</option>
                        <option value="alvara">Emissão de alvarás, licenças e inscrição municipal</option>
                        <option value="baixa">Encerramento / baixa regular de empresa</option>
                    </select>
                </div>

                <div class="cbr-form-group">
                    <label for="srv-abr-cidade" class="cbr-form-label">Em qual estado está (ou ficará) a empresa?</label>
                    <select id="srv-abr-cidade" class="cbr-select">
                        <option value="SP" selected>São Paulo - SP</option>
                        <option value="RJ">Rio de Janeiro - RJ</option>
                        <option value="MG">Minas Gerais - MG</option>
                        <option value="PR">Paraná - PR</option>
                        <option value="RS">Rio Grande do Sul - RS</option>
                        <option value="SC">Santa Catarina - SC</option>
                        <option value="DF">Distrito Federal - DF</option>
                        <option value="OUTRO">Outro Estado (Atendimento Nacional)</option>
                    </select>
                </div>

                <div class="cbr-form-group">
                    <label for="srv-abr-porte" class="cbr-form-label">
                        Qual é o formato societário desejado ou atual?
                        <span class="info-tip" title="Define o tipo de registro na Junta Comercial e os documentos exigidos">ⓘ</span>
                    </label>
                    <select id="srv-abr-porte" class="cbr-select">
                        <option value="SLU" selected>SLU — Sociedade Limitada Unipessoal (sem sócios)</option>
                        <option value="LTDA">LTDA — Sociedade Empresária (2 ou mais sócios)</option>
                        <option value="MEI">MEI / Desenquadramento para Microempresa</option>
                        <option value="EI">Empresário Individual (EI)</option>
                    </select>
                </div>

                <button type="button" id="srv-abr-btn" class="cbr-btn-cyan cbr-btn-full">Simular roteiro e prazo</button>

                <!-- DYNAMIC RESULTS BOX -->
                <div id="srv-abr-result" class="cbr-results-card">
                    <div class="cbr-results-header">
                        <h4>Diagnóstico de Legalização Cotech</h4>
                        <small id="srv-abr-sub">Abertura completa · São Paulo - SP</small>
                    </div>
                    <div class="cbr-res-list">
                        <div class="cbr-res-item">
                            <span>Prazo médio estimado:</span>
                            <strong id="srv-abr-prazo">3 a 7 dias úteis</strong>
                        </div>
                        <div class="cbr-res-item">
                            <span>Órgãos envolvidos:</span>
                            <strong id="srv-abr-orgaos">Junta Comercial, Receita e Prefeitura</strong>
                        </div>
                        <div class="cbr-res-item">
                            <span>Viabilidade e Contrato Social:</span>
                            <strong>Incluso no acompanhamento</strong>
                        </div>
                        <div class="cbr-res-item highlight-free">
                            <span>Atendimento consultivo Cotech:</span>
                            <strong>100% Digital e Guiado</strong>
                        </div>
                        <div class="cbr-res-item highlight-total">
                            <span>Próximo passo recomendado:</span>
                            <strong id="srv-abr-passo">Consulta de viabilidade e CNAE</strong>
                        </div>
                    </div>
                    <div class="cbr-res-saving">
                        <span>Vantagem Cotech:</span>
                        <strong>Zero filas e emissão de NF liberada mais rápido</strong>
                    </div>
                    <a id="srv-abr-cta" href="/orcamento?servico=abertura-e-regularizacao-de-empresas" class="cbr-btn-cyan cbr-btn-full">Iniciar com a Cotech agora ↗</a>
                </div>
            </div>
        </div>

        <!-- DISCLAIMER -->
        <div class="cbr-disclaimer-wrapper">
            <p class="cbr-disclaimer-text">
                Os prazos apresentados são estimativas médias que podem variar conforme a agilidade da Junta Comercial e da Prefeitura do seu município. Consulte nossa <a href="/pagina/privacidade">Política de Privacidade</a> ou <a href="#entregas-abertura">veja tudo o que está incluso</a>.
            </p>
            <span class="cbr-disclaimer-date">Atendimento em todo o Brasil · 2026</span>
        </div>
    </div>

    <!-- SECTION: O QUE CUIDAMOS PARA VOCÊ -->
    <section class="cbr-section-why" id="entregas-abertura">
        <div class="container">
            <h2 class="cbr-section-title">O que cuidamos na abertura e regularização</h2>
            <div class="cbr-cards-grid">
                <div class="cbr-card">
                    <div class="cbr-card-icon">📋</div>
                    <h3>Viabilidade e Contrato</h3>
                    <p>Pesquisa prévia de nome empresarial, validação de endereço na prefeitura, definição de CNAEs e redação completa do Contrato Social.</p>
                </div>
                <div class="cbr-card">
                    <div class="cbr-card-icon">🏛️</div>
                    <h3>Junta e Receita Federal</h3>
                    <p>Protocolo digital na Junta Comercial, geração do NIRE, emissão do cartão CNPJ e enquadramento no Simples Nacional ou Lucro Presumido.</p>
                </div>
                <div class="cbr-card">
                    <div class="cbr-card-icon">📄</div>
                    <h3>Alvarás e Licenças</h3>
                    <p>Inscrição Municipal, Inscrição Estadual (quando aplicável), liberação de alvará de funcionamento e habilitação para emitir Notas Fiscais.</p>
                </div>
                <div class="cbr-card">
                    <div class="cbr-card-icon">🛡️</div>
                    <h3>Regularização Fiscal</h3>
                    <p>Levantamento de pendências cadastrais, regularização de CNPJ inapto, entrega de declarações atrasadas e emissão de Certidões Negativas (CND).</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: PASSO A PASSO -->
    <section class="cbr-section-steps">
        <div class="container">
            <h2 class="cbr-section-title">Regularize sua empresa com a Cotech<span class="dot-cyan">.</span></h2>
            <div class="cbr-steps-wrapper">
                <div class="cbr-steps-line" aria-hidden="true"></div>
                <div class="cbr-step-item">
                    <div class="cbr-step-number">1</div>
                    <h4>Análise e Viabilidade</h4>
                    <p>Validamos sua atividade (CNAE), endereço, sócios e o melhor regime tributário para pagar menos impostos.</p>
                </div>
                <div class="cbr-step-item">
                    <div class="cbr-step-number">2</div>
                    <h4>Protocolo Integrado</h4>
                    <p>Nossa equipe cuida de toda a documentação na Junta Comercial, Receita Federal, Prefeitura e órgãos de classe.</p>
                </div>
                <div class="cbr-step-item">
                    <div class="cbr-step-number">3</div>
                    <h4>Empresa Pronta e Regular</h4>
                    <p>Você recebe seu CNPJ ativo, contrato registrado, alvarás e acesso liberado para emitir notas fiscais.</p>
                </div>
            </div>
            <div>
                <a href="/orcamento?servico=abertura-e-regularizacao-de-empresas" class="cbr-btn-cyan">Solicitar proposta personalizada ↗</a>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selTipo = document.getElementById('srv-abr-tipo');
    const selCidade = document.getElementById('srv-abr-cidade');
    const selPorte = document.getElementById('srv-abr-porte');
    const btn = document.getElementById('srv-abr-btn');
    const resultCard = document.getElementById('srv-abr-result');

    const mapTipo = {
        abertura: { label: 'Abertura completa', prazo: '3 a 7 dias úteis', orgaos: 'Junta Comercial, Receita e Prefeitura', passo: 'Consulta de viabilidade e definição de CNAE' },
        regularizacao: { label: 'Regularização fiscal/cadastral', prazo: '5 a 15 dias úteis', orgaos: 'Receita Federal, PGFN e Prefeitura', passo: 'Diagnóstico de pendências no e-CAC' },
        alteracao: { label: 'Alteração contratual', prazo: '3 a 10 dias úteis', orgaos: 'Junta Comercial e Receita Federal', passo: 'Minuta de alteração e protocolo digital' },
        alvara: { label: 'Alvarás e licenças', prazo: '5 a 12 dias úteis', orgaos: 'Prefeitura, Bombeiros e Vigilância (se aplicável)', passo: 'Conferência de grau de risco do CNAE' },
        baixa: { label: 'Baixa regular de empresa', prazo: '5 a 15 dias úteis', orgaos: 'Junta Comercial, Receita e Prefeitura', passo: 'Distrato social e encerramento fiscal' }
    };

    btn?.addEventListener('click', function() {
        const cfg = mapTipo[selTipo.value] || mapTipo.abertura;
        document.getElementById('srv-abr-sub').textContent = `${cfg.label} (${selPorte.value}) · ${selCidade.options[selCidade.selectedIndex].text}`;
        document.getElementById('srv-abr-prazo').textContent = cfg.prazo;
        document.getElementById('srv-abr-orgaos').textContent = cfg.orgaos;
        document.getElementById('srv-abr-passo').textContent = cfg.passo;
        resultCard.classList.add('show');
        resultCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
});
</script>
@endsection
