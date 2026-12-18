@extends('layouts.public')
@section('title', 'Calendário de Obrigações Fiscais e Contábeis | Cotech Contabilidade')
@section('description', 'Acompanhe os prazos mensais e anuais de DAS, FGTS Digital, eSocial, DCTFWeb, DARF, IRPF e DASN-SIMEI para manter sua empresa em dia com o Fisco.')
@section('content')
<div class="page-head">
    <div class="container">
        <span class="eyebrow">AGENDA TRIBUTÁRIA</span>
        <h1>Calendário de Obrigações Fiscais e Contábeis</h1>
        <p class="muted">Filtre pelo regime da sua empresa e acompanhe os principais vencimentos mensais e anuais para evitar juros, multas e bloqueio de CND.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="tabs" id="cal-filters" role="tablist" aria-label="Filtrar por regime">
            <button type="button" class="button" data-regime="all">Todos os regimes</button>
            <button type="button" class="button secondary" data-regime="MEI">MEI</button>
            <button type="button" class="button secondary" data-regime="Simples Nacional">Simples Nacional</button>
            <button type="button" class="button secondary" data-regime="Lucro Presumido">Lucro Presumido / Real</button>
            <button type="button" class="button secondary" data-regime="DP">Folha / DP</button>
            <button type="button" class="button secondary" data-regime="Anual">Obrigações Anuais</button>
        </div>

        <div class="grid" id="cal-grid"></div>

        <div class="cta" style="margin-top:36px">
            <div>
                <h2>Quer receber suas guias organizadas antes do vencimento?</h2>
                <p>Clientes Cotech acessam todas as guias, folhas e certidões em um só lugar no Portal do Cliente, com acompanhamento mensal da nossa equipe.</p>
            </div>
            <a class="button" href="/orcamento?servico=contabilidade-empresarial">Falar com a Cotech ↗</a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const items = [
        { day: 'Dia 07 / 20', title: 'FGTS Digital (GFD)', regime: 'DP', desc: 'Recolhimento mensal do FGTS sobre folha de pagamento (vencimento dia 20 no FGTS Digital).' },
        { day: 'Dia 15', title: 'eSocial & EFD-Reinf', regime: 'DP', desc: 'Fechamento da folha de pagamento, pró-labore dos sócios e retenções de serviços tomados.' },
        { day: 'Dia 20', title: 'DAS — Simples Nacional', regime: 'Simples Nacional', desc: 'Guia unificada de tributos federais, estaduais e municipais do Simples Nacional.' },
        { day: 'Dia 20', title: 'DAS-MEI', regime: 'MEI', desc: 'Guia mensal fixa do Microempreendedor Individual (INSS + ICMS/ISS).' },
        { day: 'Dia 20', title: 'DCTFWeb / DARF Previdenciário (INSS)', regime: 'DP', desc: 'Pagamento do INSS sobre folha de pagamento e pró-labore via DARF numerado.' },
        { day: 'Dia 20', title: 'IRRF sobre Folha e Pró-labore', regime: 'DP', desc: 'Recolhimento do Imposto de Renda Retido na Fonte sobre remunerações.' },
        { day: 'Dia 25', title: 'PIS e COFINS', regime: 'Lucro Presumido', desc: 'Apuração mensal de PIS e COFINS para empresas do Lucro Presumido e Lucro Real.' },
        { day: 'Último dia útil', title: 'IRPJ e CSLL (Trimestral / Mensal)', regime: 'Lucro Presumido', desc: 'Recolhimento de IRPJ e CSLL conforme apuração trimestral ou estimativa mensal.' },
        { day: 'Até 31/Março', title: 'DEFIS — Declaração Anual do Simples', regime: 'Anual', desc: 'Declaração de Informações Socioeconômicas e Fiscais obrigatória para empresas do Simples Nacional.' },
        { day: 'Até 31/Maio', title: 'DASN-SIMEI (Declaração Anual MEI)', regime: 'Anual', desc: 'Informe do faturamento bruto anual do MEI referente ao ano-calendário anterior.' },
        { day: 'Até 31/Maio', title: 'DIRPF — Imposto de Renda Pessoa Física', regime: 'Anual', desc: 'Declaração anual de rendimentos, bens, pró-labore e lucros distribuídos dos sócios.' },
        { day: 'Até 30/Junho', title: 'ECD (Escrituração Contábil Digital)', regime: 'Anual', desc: 'Entrega digital dos livros contábeis (Diário e Razão) no SPED para empresas obrigadas.' }
    ];

    const grid = document.getElementById('cal-grid');
    const btns = [...document.querySelectorAll('#cal-filters button')];

    function render(regime) {
        const list = regime === 'all' ? items : items.filter(i => i.regime === regime);
        grid.innerHTML = list.map(i => `
            <article class="card">
                <div class="row" style="margin-bottom:12px">
                    <span class="badge">${i.regime}</span>
                    <strong style="color:var(--accent)">${i.day}</strong>
                </div>
                <h3>${i.title}</h3>
                <p style="margin-bottom:0">${i.desc}</p>
            </article>
        `).join('');
    }

    btns.forEach(btn => {
        btn.addEventListener('click', () => {
            btns.forEach(b => b.classList.add('secondary'));
            btn.classList.remove('secondary');
            render(btn.dataset.regime);
        });
    });

    render('all');
});
</script>
@endsection
