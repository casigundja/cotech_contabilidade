<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Portal do Cliente | Cotech Contabilidade</title>
    <link rel="icon" href="/images/logo.jpeg">
    <link rel="stylesheet" href="/css/site.css?v=21">
</head>
<body>
<a class="skip" href="#main">Ir para o conteúdo</a>
<div class="admin-shell">
    <aside class="sidebar">
        <a class="brand" href="/portal">COTECH<span style="color:#00dfc4">.</span></a>
        <nav aria-label="Portal do Cliente">
            <a class="active" href="/portal">Meus Documentos &amp; Guias</a>
            <a href="/calendario-fiscal" target="_blank" rel="noopener">Calendário Fiscal ↗</a>
            <a href="/orcamento" target="_blank" rel="noopener">Abrir nova solicitação ↗</a>
            <a href="/" target="_blank" rel="noopener">Site Cotech ↗</a>
        </nav>
        <form class="logout" method="post" action="/logout">@csrf<button class="secondary">Sair da conta</button></form>
    </aside>
    <main class="admin-main" id="main">
        <div class="admin-top row">
            <span>Portal do Cliente · {{ $customer->company ?: $customer->name }}</span>
            <span>{{ auth()->user()->name }}</span>
        </div>
        @include('partials.feedback')

        <span class="eyebrow">SEUS DOCUMENTOS CONTÁBEIS</span>
        <h1>Bem-vindo(a), {{ $customer->name }}</h1>
        <p class="muted">Baixe suas guias de impostos, folhas de pagamento, certidões negativas e balancetes com segurança.</p>

        <div class="stats">
            <div class="card stat"><span>Documentos disponíveis</span><strong>{{ $documents->total() }}</strong></div>
            <div class="card stat"><span>Certidões (CND) no portal</span><strong>{{ $customer->documents()->where('category','Certidões / CND')->count() }}</strong></div>
            <div class="card stat"><span>Solicitações em andamento</span><strong>{{ $requests->count() }}</strong></div>
            <div class="card stat"><span>Documento fiscal</span><strong style="font-size:18px;margin-top:8px">{{ $customer->document ?: 'Não informado' }}</strong></div>
        </div>

        <section class="card" style="margin-bottom:24px">
            <div class="row">
                <div>
                    <h3 style="margin-bottom:4px">Monitoramento de Certidões Negativas (CND)</h3>
                    <p class="small muted" style="margin:0">Consulte suas certidões arquivadas abaixo ou acesse os portais oficiais para conferência instantânea.</p>
                </div>
                <div class="actions" style="margin:0">
                    <a class="button secondary" href="/portal?category={{ urlencode('Certidões / CND') }}">Ver minhas CNDs</a>
                    <a class="button secondary" href="https://solucoes.receita.fazenda.gov.br/Servicos/certidaointernet/PJ/Emitir" target="_blank" rel="noopener">CND Federal ↗</a>
                    <a class="button secondary" href="https://consulta-crf.caixa.gov.br/consultacrf/pages/consultaEmpregador.jsf" target="_blank" rel="noopener">CRF FGTS ↗</a>
                    <a class="button secondary" href="https://cndt-certidao.tst.jus.br/inicio.faces" target="_blank" rel="noopener">CNDT TST ↗</a>
                </div>
            </div>
        </section>

        <nav class="tabs" aria-label="Categorias de documentos">
            <a href="/portal" class="{{ !$activeCategory ? 'active' : '' }}">Todos</a>
            @foreach($categories as $key => $label)
                <a href="/portal?category={{ urlencode($key) }}" class="{{ $activeCategory === $key ? 'active' : '' }}">{{ $key }}</a>
            @endforeach
        </nav>

        <section class="card">
            <h3>Guias e Documentos</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Documento</th>
                            <th>Categoria</th>
                            <th>Competência</th>
                            <th>Vencimento</th>
                            <th>Status</th>
                            <th>Download</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documents as $doc)
                            <tr>
                                <td><strong>{{ $doc->title }}</strong><div class="small muted">{{ $doc->name }}</div></td>
                                <td><span class="badge">{{ $doc->category }}</span></td>
                                <td>{{ $doc->competence ?: '—' }}</td>
                                <td>{{ $doc->due_date?->format('d/m/Y') ?: '—' }}</td>
                                <td><span class="badge">{{ $doc->status }}</span></td>
                                <td><a class="text-link" href="/portal/documentos/{{ $doc->id }}">Baixar ↓</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6">Nenhum documento disponível nesta categoria no momento.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $documents->links() }}</div>
        </section>

        @if($requests->isNotEmpty())
            <section class="card" style="margin-top:24px">
                <h3>Andamento das suas solicitações</h3>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Descrição</th><th>Prioridade</th><th>Situação</th></tr></thead>
                        <tbody>
                            @foreach($requests as $req)
                                <tr>
                                    <td>{{ $req->description }}</td>
                                    <td>{{ ['normal'=>'Normal','high'=>'Alta','urgent'=>'Urgente'][$req->priority] ?? $req->priority }}</td>
                                    <td><span class="badge">{{ $req->status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </main>
</div>
</body>
</html>
