@php($company = \App\Support\Company::all())
<!doctype html>
<html lang="pt">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#162238">
<title>@yield('title', 'Cotech — O futuro em suas mãos')</title>
<meta name="description" content="@yield('description', 'Contabilidade, consultoria e soluções para o crescimento do seu negócio. Conheça a Cotech e solicite uma proposta.')">
<link rel="icon" type="image/svg+xml" href="/favicon.svg?v=21"><link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=21"><link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=21"><link rel="shortcut icon" href="/favicon.ico?v=21"><link rel="stylesheet" href="/css/site.css?v=21"><link rel="stylesheet" href="/css/public.css?v=21"><script src="/js/site.js?v=21" defer></script>
</head>
<body class="public-site">
<a class="skip" href="#main">Ir para o conteúdo</a><div class="scroll-progress" aria-hidden="true"></div>
<div class="topbar"><div class="container"><span><i class="tiny-dot"></i> O futuro em suas mãos.</span><span>{{ $company['hours'] ?? 'Conhecimento. Proximidade. Novas possibilidades.' }}</span><span><a href="/portal" style="margin-right:16px">Portal do Cliente</a><a href="/login">Área da equipe ↗</a></span></div></div>
<header class="header"><div class="container header-inner"><a class="brand" href="/" aria-label="Cotech, início"><img src="/images/logo.jpeg" alt="Logotipo Cotech" width="42" height="42"><span class="brand-text"><span class="brand-name">Cotech<span class="cyan-dot">.</span></span><small>O FUTURO EM SUAS MÃOS</small></span></a><button type="button" class="mobile-toggle" data-menu aria-controls="main-nav" aria-expanded="false">Menu <span aria-hidden="true">☰</span></button><nav id="main-nav" aria-label="Principal"><div class="nav-center-links"><a class="{{ request()->is('/') ? 'current' : '' }}" href="/">Home</a><a href="/#facilidade">Planos</a><div class="nav-item-dropdown"><a class="dropdown-trigger {{ request()->is('calculador*') || request()->is('servicos*') || request()->is('consulta-cnae') || request()->is('calendario-fiscal') || request()->is('trocar-de-contador') ? 'current' : '' }}" href="/servicos" aria-haspopup="true" aria-expanded="false">Conteúdos <span class="nav-caret"></span></a><div class="header-mega-menu wide-menu"><div class="mega-menu-inner"><div class="mega-group"><span class="mega-group-title">Serviços</span><a href="/servicos/abertura-e-regularizacao-de-empresas">Abertura e regularização de empresas</a><a href="/servicos/abertura-de-cnpj">Abertura de CNPJ</a><a href="/servicos/consultoria-tributaria-e-financeira">Consultoria tributária e financeira</a><a href="/servicos/departamento-pessoal-rh">Departamento pessoal / RH</a><a href="/servicos/servicos-para-pessoa-fisica">Serviços para pessoa física</a><a href="/servicos/servicos-para-mei">Serviços para MEI</a><a href="/trocar-de-contador">Trocar de contador</a></div><div class="mega-group"><span class="mega-group-title">Calculadoras &amp; Ferramentas</span><a href="/calculadora-de-custo-para-tirar-cnpj">Calculadora de Custo para abrir CNPJ</a><a href="/calculadora-clt-pj">Calculadora PJ x CLT</a><a href="/calculadora-fator-r">Calculadora de Fator R</a><a href="/calculadora-rpa-autonomo">Calculadora de RPA online</a><a href="/calculadora-reforma-tributaria">Calculadora de Reforma Tributária</a><a href="/consulta-cnae">Consultor de CNAE e Enquadramento</a><a href="/calendario-fiscal">Calendário de Obrigações Fiscais</a></div></div></div></div><a href="/trocar-de-contador" class="{{ request()->is('trocar-de-contador') ? 'current' : '' }}">Trocar de contador</a><a href="/#faq">Dúvidas?</a></div><div class="nav-right-actions"><a class="header-btn-cyan" href="/calculadora-de-custo-para-tirar-cnpj">Abra sua empresa</a></div></nav></div></header>
<main id="main">@if(session('success') || (isset($errors) && $errors->any()))<div class="container">@include('partials.feedback')</div>@endif @yield('content')</main>
<footer class="cotech-footer">
    <div class="container">
        <!-- Top Columns -->
        <div class="cotech-footer-grid">
            <!-- Brand & Social Column -->
            <div class="cotech-footer-brand-col">
                <div class="cotech-brand-hero">
                    <div class="brand-text-block">
                        <span class="cotech-wordmark">Cotech<span class="cyan-dot">.</span></span>
                        <span class="cotech-since">DESDE 2012</span>
                    </div>
                    <p class="cotech-brand-slogan">
                        <span class="cyan-word">Simplificando</span> a vida de<br>
                        quem empreende no<br>
                        <span class="cyan-word">Brasil e potencializando</span><br>
                        histórias de sucesso.
                    </p>
                </div>

                <div class="footer-col1-divider" aria-hidden="true"></div>

                <div class="footer-simple-links">
                    <a href="{{ \App\Support\Company::whatsapp() ?: '/orcamento' }}" target="_blank" rel="noopener">Fale Conosco</a>
                    <a href="/portal">Portal do Cliente</a>
                    <a href="/orcamento">Solicitar Proposta</a>
                </div>
            </div>

            <!-- Column 2: A EMPRESA -->
            <div class="cotech-footer-nav-col">
                <h3 class="footer-col-title">A EMPRESA</h3>
                <ul class="footer-links-list">
                    <li><a href="/#sobre">Sobre nós</a></li>
                    <li><a href="/servicos">Contador Online</a></li>
                    <li><a href="/#sobre">Depoimentos de clientes</a></li>
                    <li><a href="/orcamento">Trabalhe na Cotech</a></li>
                    <li><a href="/#sobre">Imprensa</a></li>
                    <li><a href="/sitemap.xml">Mapa do site</a></li>
                    <li><a href="/orcamento">Seja nosso parceiro</a></li>
                </ul>
            </div>

            <!-- Column 3: CONTABILIDADE -->
            <div class="cotech-footer-nav-col">
                <h3 class="footer-col-title">CONTABILIDADE</h3>
                <ul class="footer-links-list">
                    <li><a href="/calculadora-de-custo-para-tirar-cnpj">Abrir empresa online</a></li>
                    <li><a href="/trocar-de-contador">Trocar de contador</a></li>
                    <li><a href="/servicos">Como funciona?</a></li>
                    <li><a href="/orcamento">Quanto custa?</a></li>
                    <li><a href="/consulta-cnae">Consultor de CNAE</a></li>
                    <li><a href="/calendario-fiscal">Calendário Fiscal</a></li>
                    <li><a href="/servicos#faq">Cotech Responde</a></li>
                </ul>
            </div>

            <!-- Column 4: SEGURANÇA -->
            <div class="cotech-footer-nav-col">
                <h3 class="footer-col-title">SEGURANÇA</h3>
                <ul class="footer-links-list">
                    <li><a href="#crc">Registro no CRC</a></li>
                    <li><a href="/pagina/privacidade">Política de privacidade</a></li>
                    <li><a href="/servicos#faq">Perguntas frequentes</a></li>
                    <li><a href="/pagina/privacidade">DPN-Certificado Digital</a></li>
                </ul>

                <div class="footer-seals-column">
                    <div class="ra1000-seal" style="border-color:rgba(255,255,255,.18)">
                        <div class="ra1000-text-block">
                            <span class="ra1000-cert">CONFORMIDADE</span>
                            <strong class="ra1000-badge">LGPD</strong>
                            <span class="ra1000-reclame">Sigilo &amp; Proteção de Dados</span>
                        </div>
                    </div>
                    <div class="ra1000-seal" style="border-color:rgba(255,255,255,.18)">
                        <div class="ra1000-text-block">
                            <span class="ra1000-cert">ATENDIMENTO</span>
                            <strong class="ra1000-badge">100% Digital</strong>
                            <span class="ra1000-reclame">Contabilidade Consultiva</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-h-divider" aria-hidden="true"></div>

        <!-- Bottom Institutional Data -->
        <div class="cotech-footer-info">
            <p class="footer-summary-text">
                A Cotech é um escritório de contabilidade digital que oferece praticidade, transparência e economia para empreendedores. Unimos a proximidade dos nossos especialistas à tecnologia para simplificar a rotina contábil de micro e pequenas empresas.
            </p>

            <h4 class="footer-company-name">Cotech Escritório de Contabilidade</h4>

            <div class="footer-addresses-grid">
                <div class="footer-address-block">
                    <strong>SÃO PAULO:</strong>
                    <span>Atendimento corporativo e digital em todo o estado de São Paulo e território nacional.</span>
                </div>
                <div class="footer-address-block">
                    <strong>CAMPINAS & INTERIOR:</strong>
                    <span>{{ $company['phone'] ?? '(19) 98153-0690' }} | {{ $company['email'] ?? 'comercial@cotechcontabilidade.com.br' }}</span>
                </div>
            </div>

            <div class="footer-crc-info" id="crc">
                <span>- Conselho Regional de Contabilidade: CRC Ativo & Regularizado</span>
                <span>- Responsável Técnico: Contabilidade habilitada conforme normas do CFC / CRC</span>
            </div>
        </div>
    </div>
</footer>
@unless(request()->is('orcamento', 'login', 'forgot-password', 'reset-password*'))
@php($floatHref = \App\Support\Company::whatsapp() ?: '/orcamento')
<a class="contact-float" href="{{ $floatHref }}" @if(str_starts_with($floatHref, 'http')) target="_blank" rel="noopener" @endif aria-label="Fale com a Cotech"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 9 9 0 0 1-4-.9L3 21l1.9-5.5a9 9 0 0 1-.9-4A8.5 8.5 0 0 1 12.5 3H13a8.5 8.5 0 0 1 8 8v.5Z"/><path d="M8 11h9M8 14h6"/></svg><span>Vamos conversar?</span></a>
@endunless
</body></html>
