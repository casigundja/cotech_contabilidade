@extends('layouts.public')
@section('title', 'Imposto de Renda Pessoa Física e Jurídica (IRPF e IRPJ) | Cotech')
@section('description', 'Declaração de Imposto de Renda Pessoa Física (IRPF) e apuração de Imposto de Renda Pessoa Jurídica (IRPJ), Carnê-Leão, regularização de CPF, ganho de capital e malha fina.')

@section('content')
<div class="crt-page">
    <!-- BREADCRUMB -->
    <div class="cbr-breadcrumb-bar">
        <div class="container">
            <nav class="cbr-breadcrumb" aria-label="Navegação estrutural">
                <a href="/servicos">Serviços</a>
                <span class="sep">></span>
                <span class="current">Imposto de Renda Pessoa Física e Jurídica</span>
            </nav>
        </div>
    </div>

    <!-- 01. HERO BANNER -->
    <section class="crt-hero-banner-section">
        <div class="crt-hero-banner">
            <div class="crt-hero-content">
                <h1>Imposto de Renda Pessoa Física e Jurídica<span class="dot-cyan">.</span></h1>
                <p>Elaboração completa da Declaração de IRPF, apuração trimestral/mensal de IRPJ e CSLL (Lucro Presumido e Lucro Real), Carnê-Leão, ganho de capital e prevenção contra malha fina.</p>
            </div>
            <div class="crt-hero-img-wrap">
                <img src="/images/fernando.png" alt="Fernando Kiosa - CEO da Cotech Contabilidade" class="crt-hero-img" width="380" height="270">
                <div class="crt-hero-badge">
                    <strong>Fernando Kiosa</strong>
                    <span>CEO · Cotech Contabilidade</span>
                    <small>Especialista em IRPF &amp; Patrimônio</small>
                </div>
            </div>
        </div>
    </section>

    <!-- 02. FORM SECTION -->
    <section class="crt-form-section" id="simulador-pf">
        <div class="container">
            <h2 class="crt-form-title">Simule seu Imposto de Renda PF e veja se vale migrar para PJ<span class="dot-cyan">.</span></h2>

            <div class="crt-form-grid">
                <div>
                    <div class="crt-group">
                        <label for="pf-perfil" class="crt-label">Qual é a sua principal fonte de renda?</label>
                        <select id="pf-perfil" class="crt-select">
                            <option value="autonomo" selected>IRPF — Profissional autônomo / liberal (Carnê-Leão / RPA)</option>
                            <option value="clt">IRPF — Assalariado CLT / Investimentos / Aluguéis</option>
                            <option value="irpj_servicos">IRPJ — Empresa de Serviços (Lucro Presumido 32%)</option>
                            <option value="irpj_comercio">IRPJ — Empresa de Comércio (Lucro Presumido 8%)</option>
                        </select>
                    </div>

                    <div class="crt-group">
                        <label for="pf-renda" class="crt-label">Qual seu rendimento tributável mensal médio?</label>
                        <input type="text" id="pf-renda" class="crt-input" value="R$ 10.000,00" placeholder="R$ 0,00">
                    </div>

                    <div class="crt-group">
                        <label for="pf-despesas" class="crt-label">Despesas dedutíveis mensais (saúde, previdência, livro-caixa):</label>
                        <input type="text" id="pf-despesas" class="crt-input" value="R$ 1.000,00" placeholder="R$ 0,00">
                    </div>
                </div>

                <div>
                    <div class="crt-group">
                        <label for="pf-dep" class="crt-label">Número de dependentes legais no IRPF:</label>
                        <select id="pf-dep" class="crt-select">
                            <option value="0" selected>Nenhum dependente</option>
                            <option value="1">1 dependente</option>
                            <option value="2">2 dependentes</option>
                            <option value="3">3 ou mais dependentes</option>
                        </select>
                    </div>

                    <div class="crt-group">
                        <label class="crt-label">Possui rendimentos recebidos do exterior ou ganho de capital?</label>
                        <div class="crt-radios">
                            <label class="crt-radio-label"><input type="radio" name="pf_ext" value="sim"> Sim</label>
                            <label class="crt-radio-label"><input type="radio" name="pf_ext" value="nao" checked> Não</label>
                        </div>
                    </div>

                    <div class="crt-group">
                        <label class="crt-label">Precisa regularizar CPF ou declarações de anos anteriores?</label>
                        <div class="crt-radios">
                            <label class="crt-radio-label"><input type="radio" name="pf_reg" value="sim"> Sim</label>
                            <label class="crt-radio-label"><input type="radio" name="pf_reg" value="nao" checked> Não</label>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <button type="button" id="pf-btn" class="crt-btn-simular">Simular cenário Pessoa Física</button>
            </div>

            <p class="crt-legal-note">
                Estimativa baseada na tabela progressiva do IRPF vigente. Consulte nossa <a href="/pagina/privacidade">Política de Privacidade</a> e veja <a href="#detalhes-pf">todos os serviços para Pessoa Física</a>.
            </p>

            <!-- RESULTS PANEL -->
            <div id="pf-results" class="crt-results-card">
                <div class="crt-results-head">
                    <div>
                        <h3>Diagnóstico Tributário Pessoa Física</h3>
                        <small style="color: #64748b;">Comparativo de carga tributária mensal estimada</small>
                    </div>
                </div>

                <div class="crt-results-grid">
                    <div class="crt-res-box">
                        <div class="crt-res-title">Imposto Estimado na Pessoa Física (IRPF):</div>
                        <div class="crt-res-value" id="pf-res-ir">R$ 1.579,00 /mês</div>
                        <ul class="crt-res-list">
                            <li><span>Rendimento Mensal:</span> <strong id="pf-res-renda">R$ 10.000,00</strong></li>
                            <li><span>Deduções Consideradas:</span> <strong id="pf-res-ded">R$ 1.000,00</strong></li>
                            <li><span>Total Anual Estimado em IRPF:</span> <strong id="pf-res-anual">R$ 18.948,00</strong></li>
                        </ul>
                    </div>

                    <div class="crt-res-box highlight">
                        <div class="crt-res-title">Alternativa Otimizada (Acompanhamento Cotech):</div>
                        <div class="crt-res-value" style="color: #004b87;" id="pf-res-pj">R$ 600,00 /mês</div>
                        <ul class="crt-res-list">
                            <li><span>Estratégia Recomendada:</span> <strong id="pf-res-est" style="color: #059669;">Estudo de Transição PF → PJ</strong></li>
                            <li><span>Economia Potencial Anual:</span> <strong id="pf-res-econ" style="color: #059669;">R$ 11.748,00 /ano</strong></li>
                            <li><span>Proteção contra Malha Fina:</span> <strong style="color: #059669;">Revisão completa Cotech</strong></li>
                        </ul>
                    </div>
                </div>

                <div style="text-align: center;">
                    <a id="pf-cta" href="/orcamento?servico=servicos-para-pessoa-fisica" class="cbr-btn-cyan">Falar com Contador Especialista em Pessoa Física ↗</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 03. CONSULTANT SUPPORT SECTION -->
    <section class="crt-support-section">
        <div class="container">
            <div class="crt-support-grid">
                <div class="crt-support-content">
                    <h2>Declare seu IRPF e organize seu patrimônio sem medo da malha fina<span class="dot-cyan">.</span></h2>
                    <ul class="crt-support-checklist">
                        <li><span class="chk">✓</span> <span>Análise entre Declaração Completa vs Simplificada para máxima restituição ou menor imposto</span></li>
                        <li><span class="chk">✓</span> <span>Escrituração mensal de Carnê-Leão e Livro-Caixa para profissionais liberais</span></li>
                        <li><span class="chk">✓</span> <span>Apuração correta de Ganho de Capital na venda de imóveis, ações e criptoativos</span></li>
                        <li><span class="chk">✓</span> <span>Regularização de CPF pendente, declarações em atraso e atendimento a intimações</span></li>
                    </ul>
                    <a href="/orcamento?servico=servicos-para-pessoa-fisica" class="crt-support-btn">Solicitar atendimento PF agora</a>
                </div>

                <div class="crt-support-img-wrap">
                    <img src="/images/francisco.jpg" alt="Francisco Calombe - Sócio Cotech Contabilidade" class="crt-support-img" width="460" height="340">
                    <div class="crt-support-badge">
                        <strong>Francisco Calombe</strong>
                        <span>Sócio · Cotech Contabilidade</span>
                        <small>Consultoria Tributária e Fiscal</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 04. TABS SECTION -->
    <section class="crt-tabs-section" id="detalhes-pf">
        <div class="container">
            <div class="crt-tabs-header">
                <h2>Nossos serviços para Pessoa Física</h2>
                <p>Selecione cada área para entender como protegemos sua renda e regularidade junto à Receita Federal.</p>
            </div>

            <div class="crt-tabs-layout">
                <div class="crt-tabs-nav" role="tablist">
                    <button type="button" class="crt-tab-item active" data-tab="tab-pf-irpf">Declaração de IRPF</button>
                    <button type="button" class="crt-tab-item" data-tab="tab-pf-carne">Carnê-Leão &amp; Autônomos</button>
                    <button type="button" class="crt-tab-item" data-tab="tab-pf-cpf">Regularização de CPF</button>
                    <button type="button" class="crt-tab-item" data-tab="tab-pf-gcap">Ganho de Capital &amp; Investimentos</button>
                    <button type="button" class="crt-tab-item" data-tab="tab-pf-malha">Retificação &amp; Malha Fina</button>
                    <button type="button" class="crt-tab-item" data-tab="tab-pf-pj">Transição de PF para PJ</button>
                </div>

                <div>
                    <div id="tab-pf-irpf" class="crt-tab-content-pane active">
                        <h3>Declaração de Ajuste Anual (IRPF)</h3>
                        <p>Elaboramos e transmitimos sua declaração completa com cruzamento de informes de rendimentos, despesas médicas, educação, previdência privada, imóveis e evolução patrimonial, garantindo máxima segurança contra a malha fina.</p>
                        <a href="/orcamento?servico=servicos-para-pessoa-fisica" class="crt-tab-btn-calc">Fazer meu IRPF com a Cotech ↗</a>
                    </div>
                    <div id="tab-pf-carne" class="crt-tab-content-pane">
                        <h3>Carnê-Leão e Livro-Caixa Mensal</h3>
                        <p>Para médicos, psicólogos, dentistas, advogados e demais profissionais liberais que recebem de pessoas físicas ou do exterior. Fazemos o lançamento mensal das receitas e despesas dedutíveis no Carnê-Leão Web e emitimos o DARF corretamente.</p>
                        <a href="/orcamento?servico=servicos-para-pessoa-fisica" class="crt-tab-btn-calc">Organizar meu Carnê-Leão ↗</a>
                    </div>
                    <div id="tab-pf-cpf" class="crt-tab-content-pane">
                        <h3>Regularização de CPF e Declarações em Atraso</h3>
                        <p>Identificamos o motivo da pendência cadastral junto à Receita Federal, entregamos declarações omitidas de anos anteriores e acompanhamos até a volta da situação "Regular" do CPF.</p>
                        <a href="/orcamento?servico=servicos-para-pessoa-fisica" class="crt-tab-btn-calc">Regularizar meu CPF ↗</a>
                    </div>
                    <div id="tab-pf-gcap" class="crt-tab-content-pane">
                        <h3>Ganho de Capital e Renda Variável</h3>
                        <p>Cálculo correto no GCAP na venda de imóveis e bens, aplicação de fatores de redução/isenção legal e apuração de DARF mensal para operações em bolsa de valores e investimentos no exterior.</p>
                        <a href="/orcamento?servico=servicos-para-pessoa-fisica" class="crt-tab-btn-calc">Consultar especialista ↗</a>
                    </div>
                    <div id="tab-pf-malha" class="crt-tab-content-pane">
                        <h3>Prevenção e Saída da Malha Fina</h3>
                        <p>Analisamos o extrato do processamento no e-CAC, identificamos divergências com fontes pagadoras ou recibos e conduzimos a retificação ou apresentação de documentos comprobatórios.</p>
                        <a href="/orcamento?servico=servicos-para-pessoa-fisica" class="crt-tab-btn-calc">Resolver pendência fiscal ↗</a>
                    </div>
                    <div id="tab-pf-pj" class="crt-tab-content-pane">
                        <h3>Planejamento de Transição PF para PJ</h3>
                        <p>Quando seus rendimentos como autônomo ultrapassam a faixa de 15% a 27,5% no IRPF, abrir um CNPJ no Simples Nacional (a partir de 6%) pode gerar uma economia enorme. Fazemos a conta exata para você decidir com segurança.</p>
                        <a href="/calculadora-rpa-autonomo" class="crt-tab-btn-calc">Simular PF vs PJ agora ↗</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inRenda = document.getElementById('pf-renda');
    const inDesp = document.getElementById('pf-despesas');
    const selDep = document.getElementById('pf-dep');
    const btn = document.getElementById('pf-btn');
    const results = document.getElementById('pf-results');

    function parseMoney(v) { return (parseFloat(String(v || '').replace(/[^\d]/g, '')) || 0) / 100; }
    function fmt(v) { return v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }); }
    [inRenda, inDesp].forEach(el => el?.addEventListener('input', e => {
        e.target.value = fmt((parseFloat(e.target.value.replace(/\D/g, '') || '0')) / 100);
    }));

    function calcIrpf(base) {
        if (base <= 2259.20) return 0;
        if (base <= 2826.65) return base * 0.075 - 169.44;
        if (base <= 3751.05) return base * 0.15 - 381.44;
        if (base <= 4664.68) return base * 0.225 - 662.77;
        return base * 0.275 - 896.00;
    }

    btn?.addEventListener('click', function() {
        const perfil = document.getElementById('pf-perfil')?.value || 'autonomo';
        const renda = parseMoney(inRenda.value) || 10000;
        const desp = parseMoney(inDesp.value) || 0;
        const dep = (parseInt(selDep.value, 10) || 0) * 189.59;

        if (perfil.startsWith('irpj_')) {
            const presuncao = perfil === 'irpj_comercio' ? 0.08 : 0.32;
            const baseIrpj = renda * presuncao;
            const irpjBase = baseIrpj * 0.15;
            const adicional = Math.max(0, baseIrpj - 20000) * 0.10;
            const csll = (renda * (perfil === 'irpj_comercio' ? 0.12 : 0.32)) * 0.09;
            const totalIrpj = irpjBase + adicional + csll;
            document.getElementById('pf-res-renda').textContent = fmt(renda);
            document.getElementById('pf-res-ded').textContent = `Base presumida: ${fmt(baseIrpj)} (${(presuncao * 100).toFixed(0)}%)`;
            document.getElementById('pf-res-ir').textContent = fmt(totalIrpj) + ' /mês';
            document.getElementById('pf-res-anual').textContent = fmt(totalIrpj * 12);
            document.getElementById('pf-res-pj').textContent = fmt(renda * 0.06) + ' /mês (ref. Simples)';
            document.getElementById('pf-res-est').textContent = adicional > 0 ? 'Atenção: incide adicional de 10% de IRPJ (> R$ 20 mil/mês)' : 'Revisão IRPJ/CSLL + ECF';
            document.getElementById('pf-res-econ').textContent = fmt(Math.max(0, (totalIrpj - renda * 0.06) * 12)) + ' /ano';
        } else {
            const deducoes = Math.max(desp + dep, 564.80);
            const irMensal = Math.max(0, calcIrpf(Math.max(0, renda - deducoes)));
            const pjMensal = renda * 0.06;
            const econAnual = Math.max(0, (irMensal - pjMensal) * 12);
            document.getElementById('pf-res-renda').textContent = fmt(renda);
            document.getElementById('pf-res-ded').textContent = fmt(deducoes);
            document.getElementById('pf-res-ir').textContent = fmt(irMensal) + ' /mês';
            document.getElementById('pf-res-anual').textContent = fmt(irMensal * 12);
            document.getElementById('pf-res-pj').textContent = fmt(pjMensal) + ' /mês';
            document.getElementById('pf-res-est').textContent = renda >= 6000 ? 'Avaliar migração PF → PJ' : 'Otimização via Carnê-Leão / IRPF';
            document.getElementById('pf-res-econ').textContent = fmt(econAnual) + ' /ano';
        }

        results.classList.add('show');
        results.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });

    const tabBtns = document.querySelectorAll('.crt-tab-item');
    const tabPanes = document.querySelectorAll('.crt-tab-content-pane');
    tabBtns.forEach(b => b.addEventListener('click', function() {
        tabBtns.forEach(x => x.classList.remove('active'));
        tabPanes.forEach(x => x.classList.remove('active'));
        this.classList.add('active');
        document.getElementById(this.dataset.tab)?.classList.add('active');
    }));
});
</script>
@endsection
