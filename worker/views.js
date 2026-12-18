import homeTemplate from "./home-template.js";
import servicesTemplate from "./services-template.js";
export const esc = (value) =>
    String(value ?? "").replace(
        /[&<>"']/g,
        (ch) =>
            ({
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#39;",
            })[ch],
    );
export const types = {
    service: "Serviços",
    category: "Categorias de serviços",
    post: "Artigos",
    post_category: "Categorias do blog",
    tag: "Tags",
    page: "Páginas",
    banner: "Banners",
    testimonial: "Depoimentos",
    team: "Equipe",
    certification: "Certificações",
    faq: "Perguntas frequentes",
    location: "Regiões atendidas",
};
export const roles = {
    admin: "Administrador",
    attendant: "Atendimento",
    editor: "Editor",
};
export const priorities = { normal: "Normal", high: "Alta", urgent: "Urgente" };
export const stamp = (value) =>
    value ? new Date(value).toLocaleString("pt-BR", { timeZone: "UTC" }) : "—";
export const csrf = (c) =>
    `<input type="hidden" name="_token" value="${esc(c.get("session")?.csrf)}">`;
export const input = (name, label, value = "", type = "text", extra = "") =>
    `<div class="field"><label for="${esc(name)}">${esc(label)}</label><input id="${esc(name)}" name="${esc(name)}" type="${type}" value="${esc(value)}" ${extra}></div>`;
export const textarea = (name, label, value = "", extra = "") =>
    `<div class="field full"><label for="${esc(name)}">${esc(label)}</label><textarea id="${esc(name)}" name="${esc(name)}" ${extra}>${esc(value)}</textarea></div>`;
export const select = (name, label, options, value = "", extra = "") =>
    `<div class="field"><label for="${esc(name)}">${esc(label)}</label><select id="${esc(name)}" name="${esc(name)}" ${extra}>${Object.entries(
        options,
    )
        .map(
            ([id, text]) =>
                `<option value="${esc(id)}" ${String(id) === String(value) ? "selected" : ""}>${esc(text)}</option>`,
        )
        .join("")}</select></div>`;
export const form = (c, action, body, method = "POST", extra = "") =>
    `<form method="post" action="${esc(action)}" ${extra}>${csrf(c)}${method !== "POST" ? `<input type="hidden" name="_method" value="${method}">` : ""}${body}</form>`;
export const table = (headers, rows) =>
    `<div class="table-wrap"><table><thead><tr>${headers.map((x) => `<th>${esc(x)}</th>`).join("")}</tr></thead><tbody>${rows.length ? rows.map((row) => `<tr>${row.map((cell) => `<td>${cell}</td>`).join("")}</tr>`).join("") : `<tr><td colspan="${headers.length}">Nenhum registro encontrado.</td></tr>`}</tbody></table></div>`;
export const options = (rows) =>
    Object.fromEntries(rows.map((row) => [row.id, row.name || row.title]));
export const wa = (company) => {
    const number = (company.whatsapp || "5519981530690").replace(/\D/g, "");
    return number
        ? `https://wa.me/${number}?text=${encodeURIComponent("Olá, gostaria de saber mais sobre os serviços da Cotech.")}`
        : "/orcamento";
};
export function layout(
    c,
    title,
    content,
    admin = false,
    description = "Contabilidade, consultoria e soluções para o crescimento do seu negócio.",
) {
    const company = c.get("company") || {},
        user = c.get("user"),
        path = c.req.path;
    const notices = {
        saved: "Alterações salvas.",
        sent: "Solicitação recebida! Nossa equipe entrará em contato.",
        created: "Registro criado.",
        deleted: "Registro excluído.",
        converted: "Cliente e solicitação vinculados.",
        reset: "Senha atualizada. Entre com sua nova senha.",
        requested:
            "Se o e-mail estiver cadastrado, você receberá as instruções de recuperação.",
    };
    const notice = notices[c.req.query("ok")];
    const head = `<!doctype html><html lang="pt"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#162238"><title>${esc(title)} | Cotech</title><meta name="description" content="${esc(description)}">${admin || /login|password/.test(path) ? '<meta name="robots" content="noindex,nofollow">' : ""}<link rel="icon" type="image/svg+xml" href="/favicon.svg?v=27"><link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=27"><link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=27"><link rel="shortcut icon" href="/favicon.ico?v=27"><link rel="stylesheet" href="/css/site.css?v=27">${admin ? "" : '<link rel="stylesheet" href="/css/public.css?v=27">'}<script src="/js/site.js?v=27" defer></script></head>`;
    const feedback = notice
        ? `<div class="card" role="status">${esc(notice)}</div>`
        : "";
    if (admin) {
        const links = [];
        if (["admin", "attendant"].includes(user.role))
            links.push(
                ["/admin", "Visão geral"],
                ["/admin/leads", "Leads"],
                ["/admin/kanban", "Funil comercial"],
                ["/admin/clientes", "Clientes"],
                ["/admin/solicitacoes", "Solicitações"],
            );
        if (["admin", "editor"].includes(user.role))
            links.push(["/admin/conteudos", "Conteúdos"]);
        if (user.role === "admin")
            links.push(["/admin/configuracoes", "Configurações"]);
        return (
            head +
            `<body><a class="skip" href="#main">Ir para o conteúdo</a><div class="admin-shell"><aside class="sidebar"><a class="brand" href="/admin">COTECH.</a><nav aria-label="Painel">${links.map(([url, label]) => `<a href="${url}" class="${path === url || (url !== "/admin" && path.startsWith(url + "/")) ? "active" : ""}">${label}</a>`).join("")}<a href="/" target="_blank" rel="noopener">Ver site ↗</a></nav>${form(c, "/logout", '<button class="secondary">Sair da conta</button>', "POST", 'class="logout"')}</aside><main class="admin-main" id="main"><div class="admin-top row"><span>Área de gestão / ${esc(title)}</span><span>${esc(user.name)} · ${roles[user.role]}</span></div>${feedback}${content}</main></div></body></html>`
        );
    }
    return (
        head +
        `<body class="public-site"><a class="skip" href="#main">Ir para o conteúdo</a><div class="scroll-progress" aria-hidden="true"></div><div class="topbar"><div class="container"><span><i class="tiny-dot"></i> O futuro em suas mãos.</span><span>${esc(company.hours || "Conhecimento. Proximidade. Novas possibilidades.")}</span><a href="/login">Área da equipe ↗</a></div></div><header class="header"><div class="container header-inner"><a class="brand" href="/" aria-label="Cotech, início"><img src="/images/logo.jpeg" alt="Logotipo Cotech" width="42" height="42"><span class="brand-text"><span class="brand-name">Cotech<span class="cyan-dot">.</span></span><small>O FUTURO EM SUAS MÃOS</small></span></a><button type="button" class="mobile-toggle" data-menu aria-controls="main-nav" aria-expanded="false">Menu <span aria-hidden="true">☰</span></button><nav id="main-nav" aria-label="Principal"><div class="nav-center-links"><a class="${path === "/" ? "current" : ""}" href="/">Home</a><a href="/#facilidade">Planos</a><div class="nav-item-dropdown"><a class="dropdown-trigger ${path.startsWith("/calculador") || path.startsWith("/servicos") || ["/consulta-cnae", "/calendario-fiscal", "/trocar-de-contador"].includes(path) ? "current" : ""}" href="/servicos" aria-haspopup="true" aria-expanded="false">Conteúdos <span class="nav-caret"></span></a><div class="header-mega-menu"><div class="mega-menu-inner"><div class="mega-group"><span class="mega-group-title">Serviços</span><a href="/servicos/contabilidade-empresarial">Contabilidade Empresarial</a><a href="/servicos/abertura-e-regularizacao-de-empresas">Abertura e Regularização de Empresas</a><a href="/servicos/fiscal-e-tributario">Fiscal e Tributário</a><a href="/servicos/departamento-pessoal-rh">Folha de Pagamento e Departamento Pessoal</a><a href="/servicos/servicos-para-pessoa-fisica">Imposto de Renda Pessoa Física e Jurídica</a><a href="/servicos/planejamento-tributario">Planejamento Tributário</a><a href="/servicos/consultoria-tributaria-e-financeira">Consultoria Financeira e Empresarial</a><a href="/servicos/servicos-para-mei">MEI e Simples Nacional</a></div></div></div></div><a href="/trocar-de-contador" class="${path === "/trocar-de-contador" ? "current" : ""}">Trocar de contador</a><a href="/#faq">Dúvidas?</a></div><div class="nav-right-actions"><a class="header-btn-cyan" href="/calculadora-de-custo-para-tirar-cnpj">Abra sua empresa</a></div></nav></div></header><main id="main">${feedback ? `<div class="container">${feedback}</div>` : ""}${content}</main><footer class="cotech-pro-footer"><div class="container"><div class="cotech-pro-footer-grid"><div><a href="/" class="cotech-pro-brand" aria-label="Cotech, início"><img src="/images/logo.jpeg" alt="Logotipo Cotech" width="42" height="42"><span class="cotech-pro-wordmark">Cotech<span class="cyan-dot">.</span></span></a><p class="cotech-pro-tagline">${esc(company.footer || "Conhecimento, proximidade e soluções contábeis digitais para transformar o futuro do seu negócio.")}</p><a class="cotech-pro-cta" href="${esc(wa(company))}" target="_blank" rel="noopener">Falar com um contador ↗</a></div><div><h3 class="cotech-pro-col-title">A Empresa</h3><ul class="cotech-pro-links"><li><a href="/">Início</a></li><li><a href="/#sobre">Sobre a Cotech</a></li><li><a href="/servicos">Como funciona</a></li><li><a href="/trocar-de-contador">Trocar de contador</a></li><li><a href="/blog">Blog Contábil</a></li><li><a href="/orcamento">Solicitar proposta</a></li><li><a href="/login">Área da equipe</a></li></ul></div><div><h3 class="cotech-pro-col-title">Serviços</h3><ul class="cotech-pro-links"><li><a href="/servicos/contabilidade-empresarial">Contabilidade Empresarial</a></li><li><a href="/servicos/abertura-e-regularizacao-de-empresas">Abertura e Regularização</a></li><li><a href="/servicos/fiscal-e-tributario">Fiscal e Tributário</a></li><li><a href="/servicos/departamento-pessoal-rh">Folha e Departamento Pessoal</a></li><li><a href="/servicos/servicos-para-pessoa-fisica">IRPF e IRPJ</a></li><li><a href="/servicos/planejamento-tributario">Planejamento Tributário</a></li><li><a href="/servicos/consultoria-tributaria-e-financeira">Consultoria Financeira</a></li><li><a href="/servicos/servicos-para-mei">MEI e Simples Nacional</a></li></ul></div><div><h3 class="cotech-pro-col-title">Atendimento &amp; Registro</h3><div class="cotech-pro-contact-list"><div class="cotech-pro-contact-item"><strong>Telefone / WhatsApp</strong><span>${esc(company.phone || "(19) 98153-0690")}</span></div><div class="cotech-pro-contact-item"><strong>Sede — Hortolândia / SP</strong><span>${esc(company.address || "Rua Nelson Pereira Bueno, 405 — Vila São Francisco, Hortolândia/SP · CEP 13184-235")}</span></div><div class="cotech-pro-contact-item" id="crc"><strong>Conformidade Contábil</strong><span>CRC Ativo &amp; Regularizado · NBC PG 01 (CFC)</span></div></div></div></div><div class="cotech-pro-divider" aria-hidden="true"></div><div class="cotech-pro-legal"><span>© ${new Date().getUTCFullYear()} COTECH - CONTABILIDADE E TECNOLOGIA LTDA · CNPJ 49.550.773/0001-30</span><div class="cotech-pro-legal-links"><a href="/pagina/privacidade">Privacidade (LGPD)</a><a href="/pagina/termos-de-uso">Termos de uso</a><a href="#main">Topo ↑</a></div></div></div></footer>${["/orcamento", "/login", "/forgot-password"].includes(path) || path.startsWith("/reset-password/") ? "" : `<a class="contact-float" href="${esc(wa(company))}" ${wa(company).startsWith("http") ? 'target="_blank" rel="noopener"' : ""}>Vamos conversar?</a>`}</body></html>`
    );
}

export function authLoginPage(c, error = "") {
    const company = c.get("company") || {};
    const head = `<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#162238"><meta name="robots" content="noindex,nofollow"><title>Acesso da equipe | Cotech</title><link rel="icon" href="/images/logo.jpeg"><link rel="stylesheet" href="/css/site.css?v=21"><link rel="stylesheet" href="/css/auth.css"></head>`;
    const message = error
        ? `<div class="auth-message auth-message-error" role="alert">${esc(error)}</div>`
        : "";
    const token = esc(c.get("session")?.csrf || "");
    return (
        head +
        `<body class="auth-page"><main class="auth-layout"><section class="auth-brand-panel" aria-labelledby="brand-title"><a class="auth-brand" href="/" aria-label="Cotech, página inicial"><img src="/images/logo.jpeg" alt="" width="54" height="54"><span>COTECH<small>O FUTURO EM SUAS MÃOS</small></span></a><div class="auth-brand-copy"><span class="auth-kicker"><i aria-hidden="true"></i> CONTABILIDADE E CONSULTORIA</span><h1 id="brand-title">Mais clareza para cuidar do que você está construindo.</h1><p>Conte com a Cotech para simplificar a rotina contábil e apoiar as próximas decisões do seu negócio.</p><div class="auth-highlights" aria-label="Soluções Cotech"><div><span class="highlight-icon" aria-hidden="true">01</span><span><strong>Contabilidade próxima</strong><small>Suporte para a rotina da sua empresa.</small></span></div><div><span class="highlight-icon" aria-hidden="true">02</span><span><strong>Decisões com confiança</strong><small>Orientação tributária e financeira.</small></span></div><div><span class="highlight-icon" aria-hidden="true">03</span><span><strong>Seu negócio em movimento</strong><small>Mais tempo para focar no crescimento.</small></span></div></div></div><div class="auth-brand-footer"><span>Conhecimento. Proximidade. Novas possibilidades.</span><a href="/">Conheça a Cotech <span aria-hidden="true">↗</span></a></div><div class="auth-orb auth-orb-one" aria-hidden="true"></div><div class="auth-orb auth-orb-two" aria-hidden="true"></div></section><section class="auth-form-panel" aria-labelledby="login-title"><div class="auth-form-top"><span>ÁREA DA EQUIPE</span><a href="/">Voltar ao site <span aria-hidden="true">↗</span></a></div><div class="auth-form-wrap"><div class="auth-mobile-brand"><img src="/images/logo.jpeg" alt="" width="46" height="46"><strong>COTECH</strong></div><div class="auth-heading-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM5 21a7 7 0 0 1 14 0" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></div><span class="auth-form-eyebrow">BEM-VINDO DE VOLTA</span><h2 id="login-title">Acesse sua conta</h2><p class="auth-form-intro">Entre com seus dados para continuar no painel da Cotech.</p>${message}<form method="post" action="/login" class="auth-login-form"><input type="hidden" name="_token" value="${token}"><div class="auth-field"><label for="email">E-mail</label><div class="auth-input-wrap"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg><input type="email" id="email" name="email" placeholder="nome@empresa.com.br" autocomplete="username" required autofocus></div></div><div class="auth-field"><div class="auth-label-row"><label for="password">Senha</label><a href="/forgot-password">Esqueceu a senha?</a></div><div class="auth-input-wrap"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M8 10V7a4 4 0 1 1 8 0v3M12 14v3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg><input type="password" id="password" name="password" placeholder="Digite sua senha" autocomplete="current-password" required></div></div><button class="auth-submit" type="submit">Entrar no painel <span aria-hidden="true">→</span></button></form><div class="auth-secure-note"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> Acesso seguro e exclusivo para a equipe Cotech</div></div><footer class="auth-form-footer"><span>© ${new Date().getUTCFullYear()} Cotech Contabilidade</span><a href="${esc(wa(company))}" target="_blank" rel="noopener">Precisa de ajuda?</a></footer></section></main></body></html>`
    );
}
export const serviceCards = (items) =>
    items
        .map(
            (s, i) =>
                `<a class="solution-card" href="/servicos/${esc(s.slug)}" data-reveal><div class="solution-top"><span class="solution-icon">${["▥", "↗", "◎"][i % 3]}</span><span class="solution-number">${String(i + 1).padStart(2, "0")}</span></div><h3>${esc(s.title)}</h3><p>${esc(s.summary)}</p><div class="solution-link">Descubra as possibilidades <span>↗</span></div></a>`,
        )
        .join("");
export const formatDateDots = (value) => {
    if (!value) return "21.10.2026";
    const d = new Date(value);
    if (isNaN(d.getTime())) return "21.10.2026";
    const day = String(d.getUTCDate()).padStart(2, "0");
    const month = String(d.getUTCMonth() + 1).padStart(2, "0");
    const year = d.getUTCFullYear();
    return `${day}.${month}.${year}`;
};

const featuredInsightSlugs = [
    "abertura-de-empresa",
    "simples-nacional",
    "comparativo-clt-pj",
];

const fallbackInsights = [
    {
        slug: "abertura-de-empresa",
        title: "Abertura de Empresa: Guia Completo Passo a Passo para Tirar seu CNPJ",
        summary:
            "Descubra como abrir sua empresa sem burocracia: documentação necessária, escolha do CNAE, registro na junta comercial e tudo para formalizar seu negócio.",
        category: "Abertura de Empresa",
        published_at: "2026-10-21T10:00:00Z",
    },
    {
        slug: "simples-nacional",
        title: "Simples Nacional: O que é, Alíquotas, Anexos e Como Economizar",
        summary:
            "Entenda tudo sobre o regime tributário mais vantajoso do Brasil: limites de faturamento, cálculo do DAS e regras para reduzir seus impostos dentro da lei.",
        category: "Simples Nacional",
        published_at: "2026-10-21T10:00:00Z",
    },
    {
        slug: "comparativo-clt-pj",
        title: "Comparativo CLT x PJ: Vantagens, Direitos e Cálculos no Bolso",
        summary:
            "Qual regime compensa mais para a sua carreira? Veja a matemática detalhada entre salário com carteira assinada e faturamento PJ.",
        category: "Carreira PJ",
        published_at: "2026-10-21T10:00:00Z",
    },
];

export const postCards = (items) => {
    const list = (items || []).length ? items : fallbackInsights;
    return list
        .map(
            (p, i) =>
                `<article class="insight-card" data-reveal><a class="insight-cover cover-${i % 3}" href="/blog/${esc(p.slug)}" tabindex="-1" aria-hidden="true"><span class="cover-pill">COTECH / EM PERSPECTIVA</span><div class="editorial-shape shape-${i % 3}"></div><b class="cover-number">${String(i + 1).padStart(2, "0")}</b><span class="cover-arrow">↗</span></a><div class="insight-meta"><span class="insight-tag">${esc((p.category || "Negócios & Estratégia").toUpperCase())}</span><span class="insight-date">${esc(formatDateDots(p.published_at || p.created_at))}</span></div><h3><a href="/blog/${esc(p.slug)}">${esc(p.title)}</a></h3><p>${esc(p.summary)}</p><a class="text-link" href="/blog/${esc(p.slug)}">Ler conteúdo ↗</a></article>`,
        )
        .join("");
};
export function home(c, items) {
    const company = c.get("company");
    const by = (type) => items.filter((x) => x.type === type);
    const defaultHeroTitle = "O próximo passo do seu negócio começa aqui.";
    const customTitle = company.hero_title && company.hero_title !== defaultHeroTitle
        ? esc(company.hero_title)
        : "O futuro do<br>seu negócio<br><em>começa agora.</em>";
    const slots = {
        HERO_TITLE: customTitle,
        HERO_TEXT: esc(
            company.hero_text ||
                "Transformamos números em direção. Contabilidade e consultoria próximas de você, com foco no que o seu negócio precisa para avançar.",
        ),
        SERVICES: serviceCards(by("service")),
        POSTS: postCards(
            by("post")
                .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
                .slice(0, 3),
        ),
        TEAM: by("team")
            .map(
                (p) =>
                    `<article class="person-card" data-reveal><div class="person-photo">${p.image ? `<img src="${esc(p.image)}" alt="${esc(p.title)}" loading="lazy" width="600" height="550">` : ""}<span class="person-mark">↗</span></div><div class="person-info"><h3>${esc(p.title)}</h3><span>${esc(p.summary)}</span></div></article>`,
            )
            .join(""),
        FAQ: by("faq")
            .map(
                (f, i) =>
                    `<details name="cotech-faq"><summary><span class="faq-number">${i + 1}</span>${esc(f.title)}<span class="faq-toggle">+</span></summary><p>${esc(f.body)}</p></details>`,
            )
            .join(""),
        EXTRA: items
            .filter(
                (x) =>
                    ["banner", "certification"].includes(x.type) ||
                    (x.type === "testimonial" && x.authorized),
            )
            .map(
                (x) =>
                    `<section class="section"><div class="container card">${x.image ? `<img src="${esc(x.image)}" alt="${esc(x.title)}" style="max-width:100%">` : ""}<h2>${esc(x.title)}</h2><p>${esc(x.summary)}</p><p class="prose">${esc(x.body)}</p></div></section>`,
            )
            .join(""),
    };
    return layout(
        c,
        "O futuro em suas mãos",
        homeTemplate.replace(/@@([A-Z_]+)@@/g, (_, key) => slots[key] || ""),
    );
}
export function servicesPage(c) {
    return layout(
        c,
        "Como funciona a Cotech Contabilidade",
        servicesTemplate,
    );
}
export const pageHead = (title, subtitle = "") =>
    `<div class="page-head"><div class="container"><span class="eyebrow">COTECH</span><h1>${esc(title)}</h1><p class="muted">${esc(subtitle)}</p></div></div>`;
export function quote(c, services) {
    let selectedService = c.req.query("service") || "";
    if (!selectedService && c.req.query("servico")) {
        const aliasMap = {
            "abrir-cnpj": "abertura-de-cnpj",
            "fator-r": "consultoria-tributaria-e-financeira",
            "transicao-pj": "abertura-de-cnpj",
            "reforma-tributaria": "consultoria-tributaria-e-financeira",
        };
        const targetSlug = aliasMap[c.req.query("servico")] || c.req.query("servico");
        const found = services.find((s) => s.slug === targetSlug);
        if (found) selectedService = String(found.id);
    }
    const prefill = [];
    if (c.req.query("faturamento")) prefill.push(`Faturamento mensal: R$ ${c.req.query("faturamento")}`);
    if (c.req.query("fator")) prefill.push(`Fator R simulado: ${c.req.query("fator")}%`);
    if (c.req.query("salario")) prefill.push(`Salário CLT: R$ ${c.req.query("salario")}`);
    if (c.req.query("pj_sugerido")) prefill.push(`Faturamento PJ sugerido: R$ ${c.req.query("pj_sugerido")}`);
    if (c.req.query("regime")) prefill.push(`Regime atual: ${c.req.query("regime")}`);
    const prefillMessage = prefill.length
        ? `Olá! Fiz uma simulação nas calculadoras da Cotech (${prefill.join(" | ")}) e gostaria de uma proposta personalizada.`
        : "";
    return layout(
        c,
        "Solicitar proposta",
        pageHead(
            "Seu próximo passo começa aqui.",
            "Conte o que precisa e nossa equipe entrará em contato.",
        ) +
        `<section class="section"><div class="container split">${form(c, "/orcamento", `<div class="form-grid">${input("name", "Nome completo *", "", "text", 'required maxlength="150"')}${input("phone", "Telefone / WhatsApp *", "", "tel", 'required minlength="8" maxlength="30" data-mask="phone"')}${input("email", "E-mail", "", "email", 'maxlength="190"')}${input("document", "CPF ou CNPJ (preenche empresa automaticamente)", "", "text", 'maxlength="30" data-mask="cpfcnpj" data-cnpj-lookup')}${input("company", "Empresa / Razão Social")}${input("city", "Cidade")}${select("service_id", "Serviço de interesse", { "": "Preciso de orientação", ...options(services) }, selectedService)}${select("tax_regime", "Regime tributário atual", { "": "Selecione (opcional)", "Ainda não tenho CNPJ": "Ainda não tenho CNPJ", MEI: "MEI", "Simples Nacional": "Simples Nacional", "Lucro Presumido": "Lucro Presumido", "Lucro Real": "Lucro Real", "Pessoa Física / Autônomo": "Pessoa Física / Autônomo" })}${select("revenue_range", "Faturamento mensal estimado", { "": "Selecione (opcional)", "Até R$ 6.750 (MEI)": "Até R$ 6.750 (MEI)", "De R$ 6.750 a R$ 15.000": "De R$ 6.750 a R$ 15.000", "De R$ 15.000 a R$ 50.000": "De R$ 15.000 a R$ 50.000", "De R$ 50.000 a R$ 150.000": "De R$ 50.000 a R$ 150.000", "Acima de R$ 150.000": "Acima de R$ 150.000" })}${select("employees_count", "Nº de funcionários / sócios", { "": "Selecione (opcional)", "Somente sócio (sem funcionários)": "Somente sócio (sem funcionários)", "1 a 5 colaboradores": "1 a 5 colaboradores", "6 a 20 colaboradores": "6 a 20 colaboradores", "Mais de 20 colaboradores": "Mais de 20 colaboradores" })}${select("priority", "Prioridade", priorities, "normal")}${select("contact_preference", "Prefiro contato por", { whatsapp: "WhatsApp", email: "E-mail", phone: "Telefone" }, "whatsapp")}${textarea("message", "Como podemos ajudar? *", prefillMessage, 'required minlength="10" maxlength="5000"')}${input("attachments", "Anexos (até 5 arquivos de 5 MB · JPG, PNG, WebP ou PDF)", "", "file", 'multiple accept=".jpg,.jpeg,.png,.webp,.pdf"')}<div class="honeypot" aria-hidden="true">${input("website", "Website", "", "text", 'tabindex="-1" autocomplete="off"')}</div><label class="check full"><input type="checkbox" name="consent" value="1" required><span>Autorizo o uso dos dados para atendimento desta solicitação conforme a <a href="/pagina/privacidade" target="_blank" rel="noopener">política de privacidade</a>.</span></label></div><button>Enviar solicitação ↗</button>`, "POST", 'class="card" enctype="multipart/form-data"')}<aside class="card"><span class="eyebrow">Conte com a gente</span><h3>O que acontece depois?</h3><p>Recebemos sua solicitação, analisamos suas necessidades e entramos em contato pelo canal escolhido.</p><p class="small">Os campos com * são obrigatórios. Se escolher contato por e-mail, informe seu endereço.</p><p class="small muted">Ao informar seu CNPJ, buscamos automaticamente a razão social e a cidade para agilizar seu preenchimento.</p></aside></div></section>`,
    );
}
export const leadTable = (leads) =>
    table(
        ["Contato", "Empresa", "Etapa", "Prioridade", "Recebido em"],
        leads.map((l) => [
            `<a class="text-link" href="/admin/leads/${l.id}">${esc(l.name)}</a><div>${esc(l.email || l.phone)}</div>`,
            esc(l.company),
            esc(l.stage_name),
            esc(priorities[l.priority]),
            esc(stamp(l.created_at)),
        ]),
    );
export function contentForm(c, item = {}) {
    return layout(
        c,
        "Editar conteúdo",
        `<a href="/admin/conteudos?type=${esc(item.type || "service")}">← Voltar</a><h1>${item.id ? "Editar" : "Adicionar"} conteúdo</h1>${form(c, "/admin/conteudos" + (item.id ? "/" + item.id : ""), `<div class="form-grid">${select("type", "Tipo", types, item.type || "service")}${input("sort", "Ordem", item.sort || 0, "number", 'min="0" max="9999" required')}${input("title", "Título", item.title, "text", 'required maxlength="190"')}${input("slug", "Endereço", item.slug, "text", 'required pattern="[a-z0-9]+(-[a-z0-9]+)*" maxlength="190"')}${input("category", "Categoria", item.category)}${input("seo_title", "Título para buscadores", item.seo_title)}${textarea("summary", "Resumo", item.summary, 'maxlength="1000"')}${textarea("body", "Conteúdo (texto simples)", item.body, 'rows="12" maxlength="50000"')}${textarea("meta_description", "Descrição para buscadores", item.meta_description, 'maxlength="320"')}${input("published_at", "Publicar a partir de (UTC)", item.published_at ? new Date(item.published_at).toISOString().slice(0, 16) : "", "datetime-local")}${input("ends_at", "Encerrar em (UTC)", item.ends_at ? new Date(item.ends_at).toISOString().slice(0, 16) : "", "datetime-local")}${input("image", "Imagem (até 5 MB)", "", "file", 'accept=".jpg,.jpeg,.png,.webp"')}${item.image ? `<img src="${esc(item.image)}" width="140" alt="Imagem atual">` : ""}<label class="check"><input type="checkbox" name="active" value="1" ${item.active ? "checked" : ""}>Publicar conteúdo</label><label class="check"><input type="checkbox" name="authorized" value="1" ${item.authorized ? "checked" : ""}>Tenho autorização para publicar o depoimento</label></div><button>Salvar conteúdo</button>`, item.id ? "PUT" : "POST", 'class="card" enctype="multipart/form-data"')}`,
        true,
    );
}
