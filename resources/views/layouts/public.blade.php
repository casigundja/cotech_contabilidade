@php($company = \App\Support\Company::all())
<!doctype html>
<html lang="pt">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#162238">
<title>@yield('title', 'Cotech — O futuro em suas mãos')</title>
<meta name="description" content="@yield('description', 'Contabilidade, consultoria e soluções para o crescimento do seu negócio. Conheça a Cotech e solicite uma proposta.')">
<link rel="icon" type="image/svg+xml" href="/favicon.svg?v=27"><link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=27"><link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=27"><link rel="shortcut icon" href="/favicon.ico?v=27"><link rel="stylesheet" href="/css/site.css?v=27"><link rel="stylesheet" href="/css/public.css?v=27"><script src="/js/site.js?v=27" defer></script>
</head>
<body class="public-site">
<a class="skip" href="#main">Ir para o conteúdo</a><div class="scroll-progress" aria-hidden="true"></div>
<div class="topbar"><div class="container"><span><i class="tiny-dot"></i> O futuro em suas mãos.</span><span>{{ $company['hours'] ?? 'Conhecimento. Proximidade. Novas possibilidades.' }}</span><span><a href="/portal" style="margin-right:16px">Portal do Cliente</a><a href="/login">Área da equipe ↗</a></span></div></div>
<header class="header"><div class="container header-inner"><a class="brand" href="/" aria-label="Cotech, início"><img src="/images/logo.jpeg" alt="Logotipo Cotech" width="42" height="42"><span class="brand-text"><span class="brand-name">Cotech<span class="cyan-dot">.</span></span><small>O FUTURO EM SUAS MÃOS</small></span></a><button type="button" class="mobile-toggle" data-menu aria-controls="main-nav" aria-expanded="false">Menu <span aria-hidden="true">☰</span></button><nav id="main-nav" aria-label="Principal"><div class="nav-center-links"><a class="{{ request()->is('/') ? 'current' : '' }}" href="/">Home</a><a href="/#facilidade">Planos</a><div class="nav-item-dropdown"><a class="dropdown-trigger {{ request()->is('calculador*') || request()->is('servicos*') || request()->is('consulta-cnae') || request()->is('calendario-fiscal') || request()->is('trocar-de-contador') ? 'current' : '' }}" href="/servicos" aria-haspopup="true" aria-expanded="false">Conteúdos <span class="nav-caret"></span></a><div class="header-mega-menu"><div class="mega-menu-inner"><div class="mega-group"><span class="mega-group-title">Serviços</span><a href="/servicos/contabilidade-empresarial">Contabilidade Empresarial</a><a href="/servicos/abertura-e-regularizacao-de-empresas">Abertura e Regularização de Empresas</a><a href="/servicos/fiscal-e-tributario">Fiscal e Tributário</a><a href="/servicos/departamento-pessoal-rh">Folha de Pagamento e Departamento Pessoal</a><a href="/servicos/servicos-para-pessoa-fisica">Imposto de Renda Pessoa Física e Jurídica</a><a href="/servicos/planejamento-tributario">Planejamento Tributário</a><a href="/servicos/consultoria-tributaria-e-financeira">Consultoria Financeira e Empresarial</a><a href="/servicos/servicos-para-mei">MEI e Simples Nacional</a></div></div></div></div><a href="/trocar-de-contador" class="{{ request()->is('trocar-de-contador') ? 'current' : '' }}">Trocar de contador</a><a href="/#faq">Dúvidas?</a></div><div class="nav-right-actions"><a class="header-btn-cyan" href="/calculadora-de-custo-para-tirar-cnpj">Abra sua empresa</a></div></nav></div></header>
<main id="main">@if(session('success') || (isset($errors) && $errors->any()))<div class="container">@include('partials.feedback')</div>@endif @yield('content')</main>
<footer class="cotech-pro-footer">
    <div class="container">
        <div class="cotech-pro-footer-grid">
            <div>
                <a href="/" class="cotech-pro-brand" aria-label="Cotech, início">
                    <img src="/images/logo.jpeg" alt="Logotipo Cotech" width="42" height="42">
                    <span class="cotech-pro-wordmark">Cotech<span class="cyan-dot">.</span></span>
                </a>
                <p class="cotech-pro-tagline">{{ $company['footer'] ?? 'Conhecimento, proximidade e soluções contábeis digitais para transformar o futuro do seu negócio.' }}</p>
                <a class="cotech-pro-cta" href="{{ \App\Support\Company::whatsapp() ?: '/orcamento' }}" target="_blank" rel="noopener">Falar com um contador ↗</a>
            </div>
            <div>
                <h3 class="cotech-pro-col-title">A Empresa</h3>
                <ul class="cotech-pro-links">
                    <li><a href="/">Início</a></li>
                    <li><a href="/#sobre">Sobre a Cotech</a></li>
                    <li><a href="/servicos">Como funciona</a></li>
                    <li><a href="/trocar-de-contador">Trocar de contador</a></li>
                    <li><a href="/blog">Blog Contábil</a></li>
                    <li><a href="/orcamento">Solicitar proposta</a></li>
                    <li><a href="/portal">Portal do Cliente</a></li>
                    <li><a href="/login">Área da equipe</a></li>
                </ul>
            </div>
            <div>
                <h3 class="cotech-pro-col-title">Serviços</h3>
                <ul class="cotech-pro-links">
                    <li><a href="/servicos/contabilidade-empresarial">Contabilidade Empresarial</a></li>
                    <li><a href="/servicos/abertura-e-regularizacao-de-empresas">Abertura e Regularização</a></li>
                    <li><a href="/servicos/fiscal-e-tributario">Fiscal e Tributário</a></li>
                    <li><a href="/servicos/departamento-pessoal-rh">Folha e Departamento Pessoal</a></li>
                    <li><a href="/servicos/servicos-para-pessoa-fisica">IRPF e IRPJ</a></li>
                    <li><a href="/servicos/planejamento-tributario">Planejamento Tributário</a></li>
                    <li><a href="/servicos/consultoria-tributaria-e-financeira">Consultoria Financeira</a></li>
                    <li><a href="/servicos/servicos-para-mei">MEI e Simples Nacional</a></li>
                </ul>
            </div>
            <div>
                <h3 class="cotech-pro-col-title">Atendimento &amp; Registro</h3>
                <div class="cotech-pro-contact-list">
                    <div class="cotech-pro-contact-item">
                        <strong>Telefone / WhatsApp</strong>
                        <span>{{ $company['phone'] ?? '(19) 98153-0690' }}</span>
                    </div>
                    <div class="cotech-pro-contact-item">
                        <strong>Sede — Hortolândia / SP</strong>
                        <span>{{ $company['address'] ?? 'Rua Nelson Pereira Bueno, 405 — Vila São Francisco, Hortolândia/SP · CEP 13184-235' }}</span>
                    </div>
                    <div class="cotech-pro-contact-item" id="crc">
                        <strong>Conformidade Contábil</strong>
                        <span>CRC Ativo &amp; Regularizado · NBC PG 01 (CFC)</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="cotech-pro-divider" aria-hidden="true"></div>
        <div class="cotech-pro-legal">
            <span>© {{ date('Y') }} COTECH - CONTABILIDADE E TECNOLOGIA LTDA · CNPJ 49.550.773/0001-30</span>
            <div class="cotech-pro-legal-links">
                <a href="/pagina/privacidade">Privacidade (LGPD)</a>
                <a href="/pagina/termos-de-uso">Termos de uso</a>
                <a href="#main">Topo ↑</a>
            </div>
        </div>
    </div>
</footer>
@unless(request()->is('orcamento', 'login', 'forgot-password', 'reset-password*'))
@php($floatHref = \App\Support\Company::whatsapp() ?: '/orcamento')
<a class="contact-float" href="{{ $floatHref }}" @if(str_starts_with($floatHref, 'http')) target="_blank" rel="noopener" @endif aria-label="Fale com a Cotech"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 9 9 0 0 1-4-.9L3 21l1.9-5.5a9 9 0 0 1-.9-4A8.5 8.5 0 0 1 12.5 3H13a8.5 8.5 0 0 1 8 8v.5Z"/><path d="M8 11h9M8 14h6"/></svg><span>Vamos conversar?</span></a>
@endunless
</body></html>
