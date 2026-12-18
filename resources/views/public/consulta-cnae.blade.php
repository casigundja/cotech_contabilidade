@extends('layouts.public')
@section('title', 'Consultor de CNAE e Enquadramento Tributário | Cotech Contabilidade')
@section('description', 'Pesquise seu CNAE e descubra se sua atividade permite MEI, qual o Anexo do Simples Nacional, alíquota inicial e se está sujeita ao Fator R.')
@section('content')
<div class="page-head">
    <div class="container">
        <span class="eyebrow">FERRAMENTA TRIBUTÁRIA GRATUITA</span>
        <h1>Consultor de CNAE e Enquadramento no Simples Nacional</h1>
        <p class="muted">Pesquise pelo código CNAE ou pela sua profissão/atividade para verificar permissão ao MEI, anexo tributário, alíquota inicial e aplicação do Fator R.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="card" style="margin-bottom:28px">
            <div class="filters">
                <div class="field" style="flex:2">
                    <label for="cnae-search">Buscar atividade ou código CNAE</label>
                    <input type="search" id="cnae-search" placeholder="Ex.: desenvolvimento, médico, consultoria, marketing, 6201-5/01, comércio...">
                </div>
                <div class="field">
                    <label for="cnae-cat">Área</label>
                    <select id="cnae-cat">
                        <option value="">Todas as áreas</option>
                        <option value="TI">Tecnologia &amp; TI</option>
                        <option value="Saúde">Saúde</option>
                        <option value="Consultoria">Consultoria &amp; Gestão</option>
                        <option value="Engenharia">Engenharia &amp; Arquitetura</option>
                        <option value="Marketing">Marketing &amp; Design</option>
                        <option value="Comércio">Comércio &amp; E-commerce</option>
                        <option value="Serviços">Serviços Gerais &amp; Educação</option>
                    </select>
                </div>
                <div class="field">
                    <label for="cnae-mei">Filtro MEI</label>
                    <select id="cnae-mei">
                        <option value="">Todos</option>
                        <option value="sim">Permite MEI</option>
                        <option value="nao">Não permite MEI</option>
                    </select>
                </div>
            </div>
            <p class="small muted" id="cnae-count" style="margin:12px 0 0" aria-live="polite"></p>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>CNAE</th>
                        <th>Atividade</th>
                        <th>Permite MEI?</th>
                        <th>Anexo Simples</th>
                        <th>Fator R</th>
                        <th>Alíquota inicial</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody id="cnae-tbody"></tbody>
            </table>
        </div>

        <div class="cta" style="margin-top:32px">
            <div>
                <h2>Não encontrou seu CNAE ou tem várias atividades?</h2>
                <p>Nossos contadores montam a combinação ideal de CNAE principal e secundários para você pagar o menor imposto dentro da lei.</p>
            </div>
            <a class="button" href="/orcamento?servico=abertura-de-cnpj">Consultar contador especialista ↗</a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const cnaes = [
        { code: '6201-5/01', name: 'Desenvolvimento de programas de computador sob encomenda', cat: 'TI', mei: false, anexo: 'Anexo V (ou III via Fator R)', fatorR: true, aliq: '6% (Fator R) ou 15,5%' },
        { code: '6202-3/00', name: 'Desenvolvimento e licenciamento de programas customizáveis', cat: 'TI', mei: false, anexo: 'Anexo V (ou III via Fator R)', fatorR: true, aliq: '6% (Fator R) ou 15,5%' },
        { code: '6204-0/00', name: 'Consultoria em tecnologia da informação', cat: 'TI', mei: false, anexo: 'Anexo V (ou III via Fator R)', fatorR: true, aliq: '6% (Fator R) ou 15,5%' },
        { code: '6209-1/00', name: 'Suporte técnico, manutenção e outros serviços em TI', cat: 'TI', mei: false, anexo: 'Anexo III', fatorR: false, aliq: '6%' },
        { code: '8630-5/03', name: 'Atividade médica ambulatorial restrita a consultas', cat: 'Saúde', mei: false, anexo: 'Anexo V (ou III via Fator R)', fatorR: true, aliq: '6% (Fator R) ou 15,5%' },
        { code: '8630-5/04', name: 'Atividade odontológica (dentistas)', cat: 'Saúde', mei: false, anexo: 'Anexo V (ou III via Fator R)', fatorR: true, aliq: '6% (Fator R) ou 15,5%' },
        { code: '8650-0/03', name: 'Atividades de psicologia e psicanálise', cat: 'Saúde', mei: false, anexo: 'Anexo V (ou III via Fator R)', fatorR: true, aliq: '6% (Fator R) ou 15,5%' },
        { code: '8650-0/04', name: 'Atividades de fisioterapia', cat: 'Saúde', mei: false, anexo: 'Anexo III', fatorR: false, aliq: '6%' },
        { code: '7020-4/00', name: 'Atividades de consultoria em gestão empresarial', cat: 'Consultoria', mei: false, anexo: 'Anexo V (ou III via Fator R)', fatorR: true, aliq: '6% (Fator R) ou 15,5%' },
        { code: '6911-7/01', name: 'Serviços advocatícios', cat: 'Consultoria', mei: false, anexo: 'Anexo IV', fatorR: false, aliq: '4,5% (+ CPP)' },
        { code: '7112-0/00', name: 'Serviços de engenharia', cat: 'Engenharia', mei: false, anexo: 'Anexo V (ou III via Fator R)', fatorR: true, aliq: '6% (Fator R) ou 15,5%' },
        { code: '7111-1/00', name: 'Serviços de arquitetura e urbanismo', cat: 'Engenharia', mei: false, anexo: 'Anexo V (ou III via Fator R)', fatorR: true, aliq: '6% (Fator R) ou 15,5%' },
        { code: '7319-0/02', name: 'Promoção de vendas e marketing promocional', cat: 'Marketing', mei: true, anexo: 'Anexo III', fatorR: false, aliq: '6% (ou DAS fixo MEI)' },
        { code: '7311-4/00', name: 'Agências de publicidade e marketing digital', cat: 'Marketing', mei: false, anexo: 'Anexo V (ou III via Fator R)', fatorR: true, aliq: '6% (Fator R) ou 15,5%' },
        { code: '7410-2/99', name: 'Atividades de design não especificadas (UI/UX, gráfico)', cat: 'Marketing', mei: false, anexo: 'Anexo V (ou III via Fator R)', fatorR: true, aliq: '6% (Fator R) ou 15,5%' },
        { code: '4781-4/00', name: 'Comércio varejista de artigos do vestuário e acessórios', cat: 'Comércio', mei: true, anexo: 'Anexo I', fatorR: false, aliq: '4% (ou DAS fixo MEI)' },
        { code: '4751-2/01', name: 'Comércio varejista de equipamentos e suprimentos de informática', cat: 'Comércio', mei: true, anexo: 'Anexo I', fatorR: false, aliq: '4% (ou DAS fixo MEI)' },
        { code: '8599-6/04', name: 'Treinamento em desenvolvimento profissional e gerencial', cat: 'Serviços', mei: true, anexo: 'Anexo III', fatorR: false, aliq: '6% (ou DAS fixo MEI)' },
        { code: '8219-9/99', name: 'Preparação de documentos e apoio administrativo', cat: 'Serviços', mei: true, anexo: 'Anexo III', fatorR: false, aliq: '6% (ou DAS fixo MEI)' },
        { code: '7490-1/04', name: 'Atividades de intermediação e agenciamento de serviços', cat: 'Serviços', mei: false, anexo: 'Anexo V (ou III via Fator R)', fatorR: true, aliq: '6% (Fator R) ou 15,5%' }
    ];

    const search = document.getElementById('cnae-search');
    const cat = document.getElementById('cnae-cat');
    const mei = document.getElementById('cnae-mei');
    const tbody = document.getElementById('cnae-tbody');
    const count = document.getElementById('cnae-count');

    function render() {
        const q = (search.value || '').toLowerCase().trim();
        const c = cat.value;
        const m = mei.value;
        const filtered = cnaes.filter(item => {
            const matchQ = !q || item.code.toLowerCase().includes(q) || item.name.toLowerCase().includes(q) || item.cat.toLowerCase().includes(q);
            const matchC = !c || item.cat === c;
            const matchM = !m || (m === 'sim' ? item.mei : !item.mei);
            return matchQ && matchC && matchM;
        });
        count.textContent = `${filtered.length} atividade(s) encontrada(s). Valores referenciais da 1ª faixa do Simples Nacional.`;
        tbody.innerHTML = filtered.length ? filtered.map(item => `
            <tr>
                <td><strong>${item.code}</strong></td>
                <td>${item.name}<div class="small muted">${item.cat}</div></td>
                <td><span class="badge">${item.mei ? 'Sim (MEI)' : 'Não'}</span></td>
                <td>${item.anexo}</td>
                <td>${item.fatorR ? '<a class="text-link" href="/calculadora-fator-r">Sim · Simular ↗</a>' : 'Não exige'}</td>
                <td><strong>${item.aliq}</strong></td>
                <td><a class="text-link" href="/orcamento?servico=abertura-de-cnpj">Abrir CNPJ ↗</a></td>
            </tr>
        `).join('') : '<tr><td colspan="7">Nenhuma atividade encontrada para este filtro. Fale com nossa equipe para enquadramento personalizado.</td></tr>';
    }

    [search, cat, mei].forEach(el => el.addEventListener('input', render));
    render();
});
</script>
@endsection
