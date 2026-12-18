@extends('layouts.public')
@section('title', 'Trocar de Contador Sem Burocracia | Cotech Contabilidade')
@section('description', 'Migre sua contabilidade para a Cotech sem dor de cabeça. Cuidamos da transferência de documentos, balancete, eSocial e procuração e-CAC com atendimento consultivo.')
@section('content')
<div class="page-head">
    <div class="container">
        <span class="eyebrow">MIGRAÇÃO SEGURA DE CONTABILIDADE</span>
        <h1>Troque de contador sem burocracia e sem interromper sua empresa.</h1>
        <p class="muted">Nossa equipe assume a transição completa junto ao escritório anterior — do balancete ao eSocial — com total transparência e sigilo.</p>
        <div class="actions">
            <a class="button" href="/orcamento?servico=contabilidade-empresarial">Quero migrar minha empresa ↗</a>
            <a class="button secondary" href="#checklist-troca">Ver checklist de documentos ↓</a>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">COMO FUNCIONA A TRANSIÇÃO</span>
                <h2>4 passos simples para mudar para a Cotech</h2>
            </div>
        </div>
        <div class="grid two">
            <article class="card">
                <span class="number">01</span>
                <h3>Diagnóstico tributário inicial</h3>
                <p>Revisamos seu CNPJ, regime atual (MEI, Simples, Presumido ou Real) e identificamos se há impostos pagos a maior ou pendências fiscais.</p>
            </article>
            <article class="card">
                <span class="number">02</span>
                <h3>Comunicação e distrato</h3>
                <p>Orientamos o aviso formal ao contador anterior e enviamos a lista exata de documentos técnicos que ele deve entregar por obrigação legal.</p>
            </article>
            <article class="card">
                <span class="number">03</span>
                <h3>Conferência de balancete e eSocial</h3>
                <p>Validamos balancete de transferência, contratos, folha de pagamento, FGTS Digital, certidões e procuração digital no e-CAC.</p>
            </article>
            <article class="card">
                <span class="number">04</span>
                <h3>Operação ativa no Portal Cotech</h3>
                <p>Sua empresa passa a contar com calendário de guias organizado, Portal do Cliente para download de documentos e contador dedicado.</p>
            </article>
        </div>
    </div>
</section>

<section class="section soft" id="checklist-troca">
    <div class="container split">
        <div class="card">
            <span class="eyebrow">CHECKLIST INTERATIVO</span>
            <h2>Documentos para troca de contador</h2>
            <p class="muted">Marque o que você já tem em mãos. O que faltar, nossa equipe solicita diretamente ao escritório anterior.</p>
            <div class="stack" id="switch-checklist" style="margin-top:20px">
                <label class="check"><input type="checkbox" class="sw-item"><span><strong>Contrato Social / Requerimento de Empresário</strong> e última alteração consolidada</span></label>
                <label class="check"><input type="checkbox" class="sw-item"><span><strong>Certificado Digital e-CNPJ (A1)</strong> ativo ou senha do Gov.br para procuração e-CAC</span></label>
                <label class="check"><input type="checkbox" class="sw-item"><span><strong>Balancete de transferência e razão contábil</strong> do exercício atual</span></label>
                <label class="check"><input type="checkbox" class="sw-item"><span><strong>Recibos de entrega das declarações</strong> (PGDAS-D, DEFIS, ECD/ECF ou DCTFWeb)</span></label>
                <label class="check"><input type="checkbox" class="sw-item"><span><strong>Folha de pagamento e eventos do eSocial</strong> (caso tenha funcionários ou pró-labore)</span></label>
                <label class="check"><input type="checkbox" class="sw-item"><span><strong>Acesso à Prefeitura</strong> (usuário/senha de emissão de NFS-e) e Inscrição Estadual (se comércio)</span></label>
            </div>
            <p class="small muted" id="sw-progress" style="margin-top:18px" aria-live="polite">0 de 6 itens marcados — mesmo sem todos os documentos, você já pode iniciar a migração.</p>
        </div>
        <aside class="card">
            <span class="eyebrow">DÚVIDAS COMUNS</span>
            <h3>Posso trocar de contador em qualquer mês?</h3>
            <p><strong>Sim.</strong> Você não precisa esperar a virada do ano. A transferência pode ser feita em qualquer mês sem multas fiscais, respeitando apenas o aviso prévio do contrato com seu escritório atual.</p>
            <h3 style="margin-top:22px">Vou perder notas fiscais ou histórico?</h3>
            <p>Não. O contador anterior é obrigado pelo Código de Ética do CFC a devolver toda a escrituração, livros e arquivos digitais da sua empresa.</p>
            <div class="actions">
                <a class="button" href="/orcamento?servico=contabilidade-empresarial">Solicitar migração assistida ↗</a>
            </div>
        </aside>
    </div>
</section>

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
