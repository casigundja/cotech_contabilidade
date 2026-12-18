@extends('layouts.public')
@section('title', 'Folha de Pagamento e Departamento Pessoal | Cotech Contabilidade')
@section('description', 'Gestão completa de folha de pagamento, admissões, rescisões, férias, 13º salário, eSocial e FGTS Digital com pontualidade e segurança trabalhista.')

@section('content')
<div class="rpa-page">
    <!-- BREADCRUMB -->
    <div class="cbr-breadcrumb-bar">
        <div class="container">
            <nav class="cbr-breadcrumb" aria-label="Navegação estrutural">
                <a href="/servicos">Serviços</a>
                <span class="sep">></span>
                <span class="current">Folha de Pagamento e Departamento Pessoal</span>
            </nav>
        </div>
    </div>

    <!-- 01. HERO & FORM SECTION -->
    <div class="rpa-hero-section">
        <div class="container">
            <div class="rpa-header-wrap">
                <h1 class="rpa-title">Folha de Pagamento e Departamento Pessoal<span class="dot-cyan">.</span></h1>
                <p class="rpa-subtitle">Simule o custo real de folha de pagamento e encargos da sua equipe e veja como a Cotech mantém sua empresa 100% em dia com o eSocial e FGTS Digital.</p>
            </div>

            <div class="rpa-form-grid">
                <!-- CONSULTANT PROFILE -->
                <div class="rpa-consultant-col">
                    <div class="rpa-avatar-wrap">
                        <div class="rpa-avatar-circle-bg" aria-hidden="true"></div>
                        <img src="/images/fernando-kiosa.jpg" alt="Fernando Kiosa - CEO Cotech Contabilidade" class="rpa-avatar-img" width="260" height="260">
                    </div>
                    <div class="rpa-badge-tag">
                        <strong>Fernando Kiosa</strong>
                        <span>CEO · Cotech Contabilidade</span>
                        <small>Gestão Trabalhista &amp; eSocial</small>
                    </div>
                </div>

                <!-- FORM CARD -->
                <div class="rpa-form-card">
                    <div class="rpa-row-2">
                        <div>
                            <label for="dp-qtd" class="rpa-field-label">Quantidade de funcionários CLT:*</label>
                            <input type="number" id="dp-qtd" class="rpa-field-input" min="1" max="500" value="3">
                        </div>
                        <div>
                            <label for="dp-salario" class="rpa-field-label">Salário bruto médio por funcionário:*</label>
                            <input type="text" id="dp-salario" class="rpa-field-input" value="R$ 2.800,00" placeholder="R$ 0,00">
                        </div>
                    </div>

                    <div class="rpa-row-1">
                        <label for="dp-regime" class="rpa-field-label">Regime tributário da empresa:*</label>
                        <select id="dp-regime" class="rpa-field-select">
                            <option value="simples" selected>Simples Nacional (Anexos I, II, III ou V — sem CPP patronal 20%)</option>
                            <option value="simples4">Simples Nacional Anexo IV (com CPP patronal 20%)</option>
                            <option value="presumido">Lucro Presumido / Lucro Real (encargos patronais completos)</option>
                        </select>
                    </div>

                    <div class="rpa-row-2">
                        <div>
                            <label for="dp-prolabore" class="rpa-field-label">Pró-labore total dos sócios (mensal):</label>
                            <input type="text" id="dp-prolabore" class="rpa-field-input" value="R$ 3.000,00" placeholder="R$ 0,00">
                        </div>
                        <div>
                            <label for="dp-beneficios" class="rpa-field-label">Benefícios mensais (VT/VR total):</label>
                            <input type="text" id="dp-beneficios" class="rpa-field-input" value="R$ 1.200,00" placeholder="R$ 0,00">
                        </div>
                    </div>

                    <div class="rpa-legal-text">
                        <p style="margin: 0 0 6px;">Simulação trabalhista atualizada para 2026 (FGTS Digital + eSocial + provisão de férias e 13º).</p>
                        <p style="margin: 0;">Os valores são estimativas gerenciais. Confira nossa <a href="/pagina/privacidade">Política de Privacidade</a> e veja <a href="#guia-dp">tudo que está incluso na rotina de DP</a>.</p>
                    </div>

                    <div>
                        <button type="button" id="dp-btn" class="rpa-btn-calc">Calcular Custo da Folha</button>
                    </div>

                    <!-- RESULTS PANEL -->
                    <div id="dp-results" class="rpa-results-card">
                        <div class="rpa-results-head">
                            <h3>Demonstrativo de Folha de Pagamento &amp; Encargos</h3>
                            <span style="font-size: 13px; color: #64748b;">Estimativa mensal</span>
                        </div>

                        <div class="rpa-results-grid">
                            <div class="rpa-res-box">
                                <div class="rpa-res-title">Custo Mensal Total da Equipe:</div>
                                <div class="rpa-res-value" id="dp-res-total">R$ 13.562,00</div>
                                <ul class="rpa-res-list">
                                    <li><span>Salários Brutos (Equipe):</span> <strong id="dp-res-salarios">R$ 8.400,00</strong></li>
                                    <li><span>FGTS Digital (8%):</span> <strong id="dp-res-fgts">R$ 672,00</strong></li>
                                    <li><span>INSS Patronal / RAT / Terceiros:</span> <strong id="dp-res-patronal">R$ 0,00</strong></li>
                                    <li><span>Provisão Férias (+⅓) + 13º:</span> <strong id="dp-res-provisao">R$ 1.633,00</strong></li>
                                    <li><span>Pró-labore + Benefícios:</span> <strong id="dp-res-extras">R$ 4.200,00</strong></li>
                                </ul>
                            </div>

                            <div class="rpa-res-box highlight">
                                <div class="rpa-res-title">Entregas do DP Cotech todo mês:</div>
                                <div class="rpa-res-value text-green">100% em Dia</div>
                                <ul class="rpa-res-list">
                                    <li><span>Folha, Holerites e Pró-labore:</span> <strong style="color: #059669;">Incluso</strong></li>
                                    <li><span>Transmissão eSocial + DCTFWeb:</span> <strong style="color: #059669;">Incluso</strong></li>
                                    <li><span>Guias FGTS Digital (dia 20) e DARF INSS:</span> <strong style="color: #059669;">No Portal do Cliente</strong></li>
                                    <li><span>Eventos SST (S-2210 / S-2220 / S-2240):</span> <strong style="color: #059669;">Acompanhamento eSocial</strong></li>
                                    <li><span>Admissões, Férias e Rescisões:</span> <strong style="color: #059669;">Suporte completo</strong></li>
                                </ul>
                            </div>
                        </div>

                        <div style="text-align: center; margin-top: 16px;">
                            <a id="dp-cta" href="/orcamento?servico=departamento-pessoal-rh" class="cbr-btn-cyan">Solicitar Proposta de Departamento Pessoal ↗</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 02. SECTION 3-STEPS -->
    <section class="rpa-steps-section">
        <div class="container">
            <h2 class="rpa-steps-title">Como funciona nossa rotina de Departamento Pessoal<span class="dot-cyan">.</span></h2>
            <p class="rpa-steps-sub">Segurança trabalhista de ponta a ponta para evitar passivos e multas no eSocial.</p>

            <div class="rpa-steps-grid">
                <div class="rpa-step-item">
                    <div class="rpa-step-circle">1</div>
                    <h3 class="rpa-step-heading">Admissões e Cadastros</h3>
                    <p class="rpa-step-desc">Registro digital de colaboradores, envio prévio ao eSocial (S-2200), orientação de exames admissionais e contrato de trabalho.</p>
                </div>
                <div class="rpa-step-item">
                    <div class="rpa-step-circle">2</div>
                    <h3 class="rpa-step-heading">Folha, FGTS e eSocial</h3>
                    <p class="rpa-step-desc">Apuração mensal de salários, horas extras, adicionais, pró-labore, emissão de guias FGTS Digital e DARF previdenciário antes do vencimento.</p>
                </div>
                <div class="rpa-step-item">
                    <div class="rpa-step-circle">3</div>
                    <h3 class="rpa-step-heading">Férias, 13º e Rescisões</h3>
                    <p class="rpa-step-desc">Controle de períodos aquisitivos para evitar férias em dobro, cálculo exato de 13º salário e homologação segura de desligamentos.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 03. SECTION INFO + ESPECIALISTA -->
    <section class="rpa-info-section">
        <div class="container">
            <div class="rpa-info-grid">
                <div class="rpa-info-content">
                    <h2>Por que terceirizar o Departamento Pessoal com a Cotech?</h2>
                    <p>Erros em cálculos trabalhistas, atrasos no eSocial ou falta de controle de férias e exames periódicos (SST) geram multas automáticas e passivos jurídicos caros.</p>
                    <p>Na Cotech, você conta com uma equipe dedicada que acompanha convenções coletivas (sindicatos), atualizações da CLT, FGTS Digital e entrega holerites e guias organizados direto no <strong>Portal do Cliente</strong>.</p>
                </div>

                <div class="rpa-consultant-col">
                    <div class="rpa-avatar-wrap">
                        <div class="rpa-avatar-circle-bg" aria-hidden="true"></div>
                        <img src="/images/francisco.jpg" alt="Francisco Calombe - Sócio Cotech Contabilidade" class="rpa-avatar-img" width="260" height="260">
                    </div>
                    <div class="rpa-badge-tag">
                        <strong>Francisco Calombe</strong>
                        <span>Sócio · Cotech Contabilidade</span>
                        <small>Consultoria Trabalhista Preventiva</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 04. SECTION GUIA -->
    <section class="rpa-guide-section" id="guia-dp">
        <div class="container">
            <h2>Principais rotinas atendidas pelo nosso DP</h2>
            <h3 class="rpa-underline-h3">Conformidade mensal e anual sem surpresas:</h3>
            <ul>
                <li><strong>Folha de Pagamento e Pró-labore:</strong> processamento completo de holerites, recibos de pró-labore e informes de rendimentos anuais (DIRF/eSocial).</li>
                <li><strong>FGTS Digital e DCTFWeb:</strong> emissão integrada das guias com vencimento unificado até o dia 20 de cada mês.</li>
                <li><strong>Gestão de Férias e 13º Salário:</strong> alertas antecipados de vencimento de férias e provisão financeira mensal para manter o caixa saudável.</li>
                <li><strong>Afastamentos e Benefícios:</strong> gestão de atestados, licença-maternidade, auxílio-doença e eventos de SST no eSocial.</li>
            </ul>

            <div class="rpa-formula-callout">
                Provisão Mensal Recomendada = (Salário ÷ 12 para 13º) + (Salário × 1,3333 ÷ 12 para Férias) + FGTS sobre provisões
            </div>

            <div style="background: #002b49; color: #ffffff; border-radius: 12px; padding: 36px 32px; text-align: center; margin-top: 40px;">
                <h3 style="color: #ffffff; font-size: 24px; margin: 0 0 10px;">Tenha tranquilidade na gestão da sua equipe</h3>
                <p style="color: #cbd5e1; font-size: 15px; margin: 0 0 24px; max-width: 650px; margin-left: auto; margin-right: auto;">Fale com a equipe da Cotech e leve sua folha de pagamento para um departamento pessoal ágil, digital e preventivo.</p>
                <a href="/orcamento?servico=departamento-pessoal-rh" class="cbr-btn-cyan">Solicitar Proposta de DP / RH ↗</a>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inQtd = document.getElementById('dp-qtd');
    const inSal = document.getElementById('dp-salario');
    const selReg = document.getElementById('dp-regime');
    const inPro = document.getElementById('dp-prolabore');
    const inBen = document.getElementById('dp-beneficios');
    const btn = document.getElementById('dp-btn');
    const results = document.getElementById('dp-results');

    function parseMoney(v) { return (parseFloat(String(v || '').replace(/[^\d]/g, '')) || 0) / 100; }
    function fmt(v) { return v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }); }
    [inSal, inPro, inBen].forEach(el => el?.addEventListener('input', e => {
        e.target.value = fmt((parseFloat(e.target.value.replace(/\D/g, '') || '0')) / 100);
    }));

    btn?.addEventListener('click', function() {
        const qtd = Math.max(1, parseInt(inQtd.value, 10) || 1);
        const salMedio = parseMoney(inSal.value) || 2800;
        const proLabore = parseMoney(inPro.value) || 0;
        const benef = parseMoney(inBen.value) || 0;
        const reg = selReg.value;

        const folhaBruta = qtd * salMedio;
        const fgts = folhaBruta * 0.08;
        const taxaPatronal = reg === 'presumido' ? 0.278 : (reg === 'simples4' ? 0.20 : 0);
        const patronal = folhaBruta * taxaPatronal + (reg !== 'simples' ? proLabore * 0.20 : 0);
        const provisao = (folhaBruta / 12) + ((folhaBruta * 1.3333) / 12);
        const total = folhaBruta + fgts + patronal + provisao + proLabore + benef;

        document.getElementById('dp-res-salarios').textContent = fmt(folhaBruta);
        document.getElementById('dp-res-fgts').textContent = fmt(fgts);
        document.getElementById('dp-res-patronal').textContent = fmt(patronal);
        document.getElementById('dp-res-provisao').textContent = fmt(provisao);
        document.getElementById('dp-res-extras').textContent = fmt(proLabore + benef);
        document.getElementById('dp-res-total').textContent = fmt(total);

        results.classList.add('show');
        results.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
});
</script>
@endsection
