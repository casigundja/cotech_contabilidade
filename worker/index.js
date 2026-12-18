import { Hono } from "hono";
import { getCookie, setCookie } from "hono/cookie";
import postgres from "postgres";
import { Buffer } from "node:buffer";
import {
    HttpError,
    fail,
    random,
    digest,
    passwordHash,
    passwordMatches,
    authorize,
    rateLimit,
    text,
    choice,
    integer,
    email,
    date,
    checkFile,
} from "./security.js";
import {
    esc,
    layout,
    home,
    servicesPage,
    quote,
    pageHead,
    serviceCards,
    postCards,
    input,
    textarea,
    select,
    form,
    table,
    options,
    types,
    roles,
    priorities,
    stamp,
    leadTable,
    contentForm,
    authLoginPage,
} from "./views.js";
import {
    abrirCnpjTemplate,
    cltPjTemplate,
    fatorRTemplate,
    rpaTemplate,
    reformaTemplate,
    coursesTemplate,
    switchAccountantTemplate,
    cnaeLookupTemplate,
    taxCalendarTemplate,
    svcAberturaRegularizacaoTemplate,
    svcAberturaCnpjTemplate,
    svcConsultoriaTributariaTemplate,
    svcDepartamentoPessoalTemplate,
    svcPessoaFisicaTemplate,
    svcMeiTemplate,
    svcContabilidadeEmpresarialTemplate,
    svcFiscalTributarioTemplate,
    svcPlanejamentoTributarioTemplate,
} from "./calculator-templates.js";

const app = new Hono();
const db = (c) => c.get("sql");
const body = (c) => c.get("body");
const id = (c) => integer({ id: c.req.param("id") }, "id");
const published = (sql) =>
    sql`active=true AND (published_at IS NULL OR published_at<=now()) AND (ends_at IS NULL OR ends_at>now())`;
const audit = (sql, c, action, entity, entityId = null) =>
    sql`INSERT INTO cotech.audit_logs (user_id,action,entity,entity_id,created_at,updated_at) VALUES (${c.get("user")?.id || null},${action},${entity},${entityId},now(),now())`;
const redirect = (c, path, ok = "saved") =>
    c.redirect(path + (path.includes("?") ? "&" : "?") + "ok=" + ok, 303);
const requireRow = (row) => {
    if (!row) fail(404, "Registro não encontrado.");
    return row;
};
const page = (c) =>
    Math.max(1, Math.min(100000, Math.floor(Number(c.req.query("page"))) || 1));
const pager = (c, count, size = 25) => {
    const p = page(c),
        url = new URL(c.req.url);
    return `<div class="pagination">${p > 1 ? (url.searchParams.set("page", p - 1), `<a href="${esc(url.pathname + url.search)}">← Anterior</a>`) : ""} <span>Página ${p}</span> ${count === size ? (url.searchParams.set("page", p + 1), `<a href="${esc(url.pathname + url.search)}">Próxima →</a>`) : ""}</div>`;
};
const cookieOptions = (c) => ({
    httpOnly: true,
    secure: new URL(c.req.url).protocol === "https:",
    sameSite: "Lax",
    path: "/",
    maxAge: 7200,
});
async function newSession(c, userId = null, data = {}) {
    const token = random(),
        session = {
            id: await digest(token),
            csrf: random(),
            user_id: userId,
            data,
        };
    await db(
        c,
    )`INSERT INTO cotech.worker_sessions (id,user_id,csrf,data,expires_at) VALUES (${session.id},${userId},${session.csrf},${db(c).json(data)},now()+interval '2 hours')`;
    setCookie(c, "cotech_session", token, cookieOptions(c));
    c.set("session", session);
    return session;
}
async function mail(sql, to, subject, message) {
    if (to)
        await sql`INSERT INTO cotech.worker_mail(recipient,subject,body) VALUES (${to},${subject},${message})`;
}
app.use("*", async (c, next) => {
    c.header("X-Content-Type-Options", "nosniff");
    c.header("X-Frame-Options", "SAMEORIGIN");
    c.header("Referrer-Policy", "strict-origin-when-cross-origin");
    c.header("Permissions-Policy", "camera=(), microphone=(), geolocation=()");
    c.header("Cache-Control", "no-store");
    if (/^\/(css|js|images)\//.test(c.req.path))
        return c.env.ASSETS.fetch(c.req.raw);
    const sql = postgres(c.env.HYPERDRIVE.connectionString, {
        max: 5,
        prepare: false,
        fetch_types: false,
        connect_timeout: 10,
        idle_timeout: 5,
        max_lifetime: 60,
    });
    c.set("sql", sql);
    try {
        let session;
        const cookie = getCookie(c, "cotech_session");
        if (cookie && /^[a-f0-9]{64}$/.test(cookie)) {
            [session] =
                await sql`SELECT s.*,u.name,u.email,u.role FROM cotech.worker_sessions s LEFT JOIN cotech.users u ON u.id=s.user_id WHERE s.id=${await digest(cookie)} AND s.expires_at>now()`;
            if (session?.user_id)
                c.set("user", {
                    id: session.user_id,
                    name: session.name,
                    email: session.email,
                    role: session.role,
                });
        }
        c.set("session", session);
        c.set(
            "company",
            Object.fromEntries(
                (await sql`SELECT key,value FROM cotech.settings`).map((s) => [
                    s.key,
                    s.value,
                ]),
            ),
        );
        if (c.req.path.startsWith("/admin") && !c.get("user"))
            return c.redirect("/login");
        const hasAttribution = ["utm_source", "utm_medium", "utm_campaign", "utm_content", "utm_term"].some(key => c.req.query(key));
        if (
            (["GET", "HEAD"].includes(c.req.method) &&
                ["/login", "/orcamento", "/forgot-password"].includes(
                    c.req.path,
                )) ||
            (c.req.method === "GET" &&
                (c.req.path.startsWith("/reset-password/") || hasAttribution))
        ) {
            if (!session) session = await newSession(c);
            if (c.req.path === "/orcamento" || hasAttribution) {
                const attribution = { ...session.data };
                for (const key of [
                    "utm_source",
                    "utm_medium",
                    "utm_campaign",
                    "utm_content",
                    "utm_term",
                ]) {
                    const value = c.req.query(key);
                    if (value) attribution[key] = value.slice(0, 200);
                }
                if (!attribution.landing_page)
                    attribution.landing_page = new URL(c.req.url).pathname;
                if (
                    JSON.stringify(attribution) !== JSON.stringify(session.data)
                ) {
                    await sql`UPDATE cotech.worker_sessions SET data=${sql.json(attribution)} WHERE id=${session.id}`;
                    session.data = attribution;
                }
            }
        }
        if (!["GET", "HEAD"].includes(c.req.method)) {
            if (!/^(multipart\/form-data|application\/x-www-form-urlencoded)(;|$)/i.test(c.req.header("content-type") || "")) fail(415, "Formato de formulário inválido.");
            const origin = c.req.header("origin");
            if (origin !== new URL(c.req.url).origin)
                fail(403, "Origem da solicitação inválida.");
            if (!session) fail(419, "Sua sessão expirou. Recarregue a página.");
            if (Number(c.req.header("content-length") || 0) > 27 * 1024 * 1024)
                fail(413, "Os anexos excedem o limite permitido.");
            const reader = c.req.raw.body?.getReader();
            let total = 0;
            const chunks = [];
            if (reader)
                while (true) {
                    const { done, value } = await reader.read();
                    if (done) break;
                    total += value.length;
                    if (total > 27 * 1024 * 1024) {
                        await reader.cancel();
                        fail(413, "Os anexos excedem o limite permitido.");
                    }
                    chunks.push(value);
                }
            const fd = await new Response(new Blob(chunks), {
                headers: { "Content-Type": c.req.header("content-type") || "" },
            }).formData();
            if (fd.get("_token") !== session.csrf)
                fail(419, "Sua sessão expirou. Recarregue a página.");
            c.set("form", fd);
            c.set("body", Object.fromEntries(fd));
            c.set("method", fd.get("_method") || c.req.method);
        }
        await next();
    } finally {
        c.executionCtx.waitUntil(sql.end({ timeout: 5 }));
    }
});
app.onError((error, c) => {
    const status =
        error instanceof HttpError
            ? error.status
            : error.code === "23505"
              ? 422
              : 500;
    const message =
        status === 500
            ? "Não foi possível concluir a solicitação. Tente novamente."
            : error.code === "23505"
              ? "Este registro já existe. Confira os dados."
              : error.message;
    if (status === 500)
        console.error("Request failed", {
            path: c.req.path,
            code: error.code || error.name,
        });
    return c.html(
        layout(
            c,
            "Não foi possível continuar",
            pageHead(message) +
                `<section class="section"><div class="container"><a class="button" href="${c.get("user") ? "/admin" : "/"}">Voltar ao início</a></div></section>`,
        ),
        status,
    );
});
app.get("/", async (c) =>
    c.html(
        home(
            c,
            await db(
                c,
            )`SELECT * FROM cotech.contents WHERE ${published(db(c))} ORDER BY sort,id`,
        ),
    ),
);
app.get("/servicos", async (c) => {
    return c.html(servicesPage(c));
});
app.get("/blog", async (c) => {
    const sql = db(c),
        dbItems =
            await sql`SELECT * FROM cotech.contents WHERE type='post' AND ${published(sql)} ORDER BY sort,id LIMIT 12 OFFSET ${(page(c) - 1) * 12}`;
    const existingSlugs = new Set(dbItems.map((x) => x.slug));
    const items = page(c) === 1
        ? [...Object.values(FALLBACK_POSTS).filter((p) => !existingSlugs.has(p.slug)), ...dbItems]
        : dbItems;
    return c.html(
        layout(
            c,
            "Conteúdos",
            pageHead("Ideias que abrem caminhos.") +
                `<section class="section"><div class="container"><div class="insight-grid">${items.length ? postCards(items) : "<p>Nenhum conteúdo publicado.</p>"}</div>${pager(c, items.length, 12)}</div></section>`,
        ),
    );
});
const FALLBACK_SERVICES = {
    "abertura-e-regularizacao-de-empresas": {
        id: 18,
        title: "Abertura e regularização de empresas",
        summary: "Abertura ágil de empresas, regularização cadastral, emissão de alvarás e alterações contratuais sem burocracia.",
        body: "Cuidamos de todas as etapas burocráticas para formalizar ou regularizar o seu negócio junto aos órgãos públicos (Receita Federal, Junta Comercial, Prefeitura e órgãos de classe). Realizamos desde a consulta de viabilidade de endereço e nome empresarial até a obtenção de alvarás, licenças e regularização de pendências cadastrais ou fiscais. Conte com a orientação da Cotech para iniciar suas atividades com segurança jurídica e no melhor regime tributário.",
        image: "/images/cotech-abrir-empresa.jpg",
        seo_title: "Abertura e Regularização de Empresas | Cotech Contabilidade",
        meta_description: "Abra ou regularize sua empresa sem burocracia com a Cotech Contabilidade. Cuidamos do CNPJ, alvarás, licenças e enquadramento tributário ideal."
    },
    "abertura-de-cnpj": {
        id: 19,
        title: "Abertura de CNPJ",
        summary: "Abra seu CNPJ com rapidez, suporte contábil completo e escolha do enquadramento tributário mais econômico.",
        body: "Tenha o seu CNPJ ativo com agilidade e total conformidade. Analisamos detalhadamente a sua atividade (CNAE) para enquadrar sua empresa no modelo societário mais vantajoso (SLU, LTDA ou Empresário Individual) e na melhor tributação (Simples Nacional, Lucro Presumido ou Lucro Real). Nossa equipe acompanha todo o processo até a liberação para emissão de notas fiscais.",
        image: "/images/guia-abrir-cnpj.jpg",
        seo_title: "Abertura de CNPJ com Suporte Especializado | Cotech",
        meta_description: "Abra seu CNPJ com agilidade, enquadramento correto e suporte dos contadores especialistas da Cotech. Simule custos e inicie agora."
    },
    "consultoria-tributaria-e-financeira": {
        id: 20,
        title: "Consultoria tributária e financeira",
        summary: "Planejamento tributário estratégico, redução legal de impostos, fluxo de caixa e gestão financeira para o seu crescimento.",
        body: "Transforme seus números em decisões estratégicas. Nossa consultoria tributária analisa as particularidades do seu faturamento para identificar oportunidades de economia fiscal dentro da lei, recuperação de créditos e prevenção de riscos. Na gestão financeira, apoiamos a estruturação de fluxo de caixa, precificação de serviços e produtos e relatórios gerenciais para potencializar a rentabilidade do seu negócio.",
        image: "/images/planejamento.jpeg",
        seo_title: "Consultoria Tributária e Financeira Estratégica | Cotech",
        meta_description: "Planejamento tributário para redução legal de impostos e consultoria financeira de alta performance para empresas em crescimento."
    },
    "departamento-pessoal-rh": {
        id: 21,
        title: "Departamento pessoal / RH",
        summary: "Gestão completa de folha de pagamento, admissões, rescisões, eSocial e cumprimento rigoroso das rotinas trabalhistas.",
        body: "Tenha tranquilidade na gestão da sua equipe. Cuidamos de todo o processamento de folha de pagamento, cálculo de férias, 13º salário, rescisões, benefícios e pró-labore dos sócios. Mantemos sua empresa em total conformidade com o eSocial, FGTS Digital e a legislação trabalhista vigente, evitando passivos e garantindo uma relação saudável com seus colaboradores.",
        image: "/images/contadores.jpeg",
        seo_title: "Departamento Pessoal e RH para Empresas | Cotech",
        meta_description: "Gestão completa de folha de pagamento, rotinas trabalhistas, eSocial e admissões com pontualidade e segurança jurídica."
    },
    "servicos-para-pessoa-fisica": {
        id: 22,
        title: "Serviços para pessoa física",
        summary: "Declaração de Imposto de Renda (IRPF), regularização de CPF, apuração de ganho de capital e assessoria para profissionais autônomos.",
        body: "Suporte especializado para cuidar do seu patrimônio pessoal. Elaboramos e transmitimos a sua Declaração de Ajuste Anual do IRPF com foco na dedução correta e na prevenção de malha fina. Atendemos também autônomos e profissionais liberais com a emissão do Carnê-Leão, cálculo do recolhimento mensal obrigatório e planejamento para transição de PF para PJ quando mais vantajoso.",
        image: "/images/contabilidade.jpeg",
        seo_title: "Serviços Contábeis para Pessoa Física e Autônomos | Cotech",
        meta_description: "Imposto de renda IRPF, Carnê-Leão, regularização de CPF e consultoria financeira pessoal com a Cotech Contabilidade."
    },
    "servicos-para-mei": {
        id: 23,
        title: "MEI e Simples Nacional",
        summary: "Abertura, regularização do DASN-SIMEI, parcelamento de débitos, gestão do Simples Nacional e migração de MEI para ME.",
        body: "Atendimento sob medida para o Microempreendedor Individual (MEI) e empresas do Simples Nacional.",
        image: "/images/guia-abrir-cnpj.jpg",
        seo_title: "MEI e Simples Nacional | Cotech Contabilidade",
        meta_description: "Assessoria completa para MEI e Simples Nacional: regularização, DASN-SIMEI e desenquadramento para ME."
    },
    "contabilidade-empresarial": {
        id: 24,
        title: "Contabilidade Empresarial",
        summary: "Escrituração contábil, balancetes, DRE gerencial e conformidade legal completa.",
        body: "Contabilidade empresarial consultiva para apoiar as decisões do seu negócio.",
        image: "/images/cotech-abrir-empresa.jpg",
        seo_title: "Contabilidade Empresarial | Cotech Contabilidade",
        meta_description: "Contabilidade empresarial completa e consultiva para micro, pequenas e médias empresas."
    },
    "fiscal-e-tributario": {
        id: 25,
        title: "Fiscal e Tributário",
        summary: "Apuração de tributos federais, estaduais e municipais, SPED e conformidade fiscal.",
        body: "Gestão fiscal e tributária com rigor e previsibilidade.",
        image: "/images/planejamento.jpeg",
        seo_title: "Fiscal e Tributário | Cotech Contabilidade",
        meta_description: "Gestão fiscal e tributária completa, apuração de impostos, SPED e monitoramento e-CAC."
    },
    "planejamento-tributario": {
        id: 26,
        title: "Planejamento Tributário",
        summary: "Elisão fiscal legal, comparativo de regimes, Fator R e recuperação de créditos.",
        body: "Redução legal de impostos com planejamento tributário estratégico.",
        image: "/images/planejamento.jpeg",
        seo_title: "Planejamento Tributário | Cotech Contabilidade",
        meta_description: "Planejamento tributário estratégico para reduzir legalmente a carga de impostos da sua empresa."
    }
};

app.get("/servicos/servicos-para-meia", (c) =>
    c.redirect("/servicos/servicos-para-mei", 301),
);

const FALLBACK_POSTS = {
    "fator-r-na-pratica-simples-nacional": {
        id: 101,
        slug: "fator-r-na-pratica-simples-nacional",
        title: "Fator R na prática: como reduzir o Simples Nacional de 15,5% para 6%",
        category: "Planejamento Tributário",
        summary: "Entenda a regra dos 28% de folha de pagamento no Simples Nacional e como a elisão fiscal legal reduz a carga tributária de prestadores de serviços.",
        body: "O Fator R é um cálculo mensal baseado nos últimos 12 meses (RBT12) que divide o total de gastos com folha de pagamento (salários, pró-labore, INSS patronal e FGTS) pela receita bruta acumulada.\n\nQuando o resultado é igual ou superior a 28%, atividades intelectuais como TI, engenharia, arquitetura, saúde, psicologia e consultoria deixam o Anexo V (alíquota inicial de 15,5%) e passam a ser tributadas pelo Anexo III (alíquota inicial de 6%).\n\nPara aplicar o Fator R com segurança, é fundamental acompanhar o acumulado mensal junto ao contador, ajustar o pró-labore dentro da legislação previdenciária e manter o eSocial e o PGDAS-D rigorosamente em dia.",
        image: "/images/planejamento.jpeg",
        published_at: "2026-12-18T10:00:00Z",
        seo_title: "Fator R na Prática: Simples Nacional de 15,5% para 6% | Cotech",
        meta_description: "Entenda a regra dos 28% do Fator R no Simples Nacional e como reduzir impostos legalmente."
    },
    "reforma-tributaria-ibs-cbs-servicos": {
        id: 102,
        slug: "reforma-tributaria-ibs-cbs-servicos",
        title: "Reforma Tributária (IBS e CBS): o que muda para prestadores de serviços",
        category: "Reforma Tributária",
        summary: "Veja como funciona o IVA Dual da EC 132/2023, o período de transição 2026–2033 e os redutores de 30% e 60% para profissões regulamentadas.",
        body: "A Emenda Constitucional nº 132/2023 substitui cinco tributos (PIS, COFINS, IPI, ICMS e ISS) pelo IVA Dual, composto pela CBS (federal) e pelo IBS (estadual e municipal).\n\nPara prestadores de serviços no Simples Nacional, o regime continua existindo, mas surge a possibilidade estratégica de recolher IBS e CBS por fora para transferir crédito tributário integral aos clientes PJ (B2B).\n\nAlém disso, profissões regulamentadas (como engenharia, advocacia e arquitetura) contam com redutor de 30% na alíquota, e serviços de saúde com redutor de 60%, enquanto exportações de serviços possuem imunidade (alíquota zero). Organize suas notas e despesas desde já com a Cotech.",
        image: "/images/cotech-abrir-empresa.jpg",
        published_at: "2026-12-18T09:00:00Z",
        seo_title: "Reforma Tributária (IBS e CBS) para Serviços | Cotech",
        meta_description: "Entenda o IVA Dual, a transição 2026–2033 e os redutores para prestadores de serviços."
    },
    "desenquadramento-mei-para-me-regra-20": {
        id: 103,
        slug: "desenquadramento-mei-para-me-regra-20",
        title: "Desenquadramento MEI para ME: entenda a regra dos 20% e evite multas",
        category: "MEI e Simples Nacional",
        summary: "Saiba exatamente o que acontece quando o MEI ultrapassa R$ 81.000 no ano e como fazer a migração planejada para Microempresa no Simples Nacional.",
        body: "Pela Lei Complementar nº 123/2006 (art. 18-A), o limite anual de faturamento do MEI é de R$ 81.000,00 (proporcional no ano de abertura).\n\nSe o excesso for de até 20% (entre R$ 81.000,01 e R$ 97.200,00), o empreendedor recolhe um DAS complementar sobre o valor excedente e passa para Microempresa (ME) em 1º de janeiro do ano seguinte.\n\nPorém, se o faturamento ultrapassar 20% (acima de R$ 97.200,00), o desenquadramento retroage a janeiro do próprio ano, exigindo recálculo de todos os meses no Simples Nacional com juros e multa. O acompanhamento mensal evita esse passivo.",
        image: "/images/guia-abrir-cnpj.jpg",
        published_at: "2026-12-18T08:00:00Z",
        seo_title: "Desenquadramento MEI para ME: Regra dos 20% | Cotech",
        meta_description: "Entenda o limite de R$ 81 mil do MEI, a regra dos 20% da LC 123/2006 e como migrar para ME sem multas."
    },
    "malha-fina-irpf-como-evitar-regularizar": {
        id: 104,
        slug: "malha-fina-irpf-como-evitar-regularizar",
        title: "Malha fina no IRPF: 7 erros comuns e como regularizar com segurança",
        category: "Imposto de Renda",
        summary: "Conheça as divergências que mais retêm declarações de Imposto de Renda na Receita Federal e saiba como retificar pendências no e-CAC.",
        body: "A malha fina ocorre quando os dados declarados no IRPF divergem das informações enviadas por empresas, bancos, planos de saúde e cartórios à Receita Federal.\n\nOs 7 erros mais frequentes são: 1) omitir rendimentos de dependentes ou de segundo emprego; 2) lançar despesas médicas sem recibo válido; 3) esquecer rendimentos de aluguéis ou Carnê-Leão; 4) erro na apuração de ganho de capital ou bolsa de valores; 5) informar pró-labore e distribuição de lucros sem respaldo contábil; 6) confundir PGBL com VGBL; 7) não acompanhar o extrato no e-CAC.\n\nCaso sua declaração fique retida, nossa equipe analisa a pendência, providencia a retificação correta ou organiza os documentos comprobatórios para liberação rápida.",
        image: "/images/contabilidade.jpeg",
        published_at: "2026-12-18T07:00:00Z",
        seo_title: "Malha Fina no IRPF: 7 Erros Comuns e Como Regularizar | Cotech",
        meta_description: "Veja os 7 erros que levam à malha fina do Imposto de Renda e como regularizar no e-CAC."
    }
};

const FALLBACK_PAGES = {
    "termos-de-uso": {
        id: 99,
        title: "Termos de Uso e Responsabilidade Técnica",
        summary: "Condições de uso da plataforma, simuladores contábeis e limites de responsabilidade conforme normas do CFC.",
        body: "1. Caráter informativo dos simuladores: todas as calculadoras, simuladores tributários, consultores de CNAE e diagnósticos exibidos neste site têm finalidade estritamente informativa e educativa. Os valores apresentados são estimativas baseadas na legislação vigente e não substituem a análise individualizada nem o parecer formal de um contador habilitado.\n\n2. Relação profissional e contrato: a navegação no site ou o envio de solicitação de proposta não constitui vínculo de responsabilidade técnica contábil. A assunção de responsabilidade técnica perante o CRC, Receita Federal, Estados e Municípios ocorre exclusivamente após a assinatura do Contrato de Prestação de Serviços Contábeis (conforme Resolução CFC).\n\n3. Ética profissional: a Cotech Contabilidade atua em estrita observância à NBC PG 01 (Código de Ética Profissional do Contador), prezando pelo sigilo, transparência e conformidade legal.\n\n4. Proteção de dados: o tratamento de dados pessoais segue a Lei Geral de Proteção de Dados (Lei nº 13.709/2018), conforme detalhado na nossa Política de Privacidade.",
        seo_title: "Termos de Uso e Responsabilidade Técnica | Cotech Contabilidade",
        meta_description: "Termos de uso, caráter informativo dos simuladores contábeis e conformidade com NBC PG 01 (CFC) e LGPD."
    }
};

const SERVICE_RICH_TEMPLATES = {
    "contabilidade-empresarial": svcContabilidadeEmpresarialTemplate,
    "abertura-e-regularizacao-de-empresas": svcAberturaRegularizacaoTemplate,
    "fiscal-e-tributario": svcFiscalTributarioTemplate,
    "departamento-pessoal-rh": svcDepartamentoPessoalTemplate,
    "servicos-para-pessoa-fisica": svcPessoaFisicaTemplate,
    "planejamento-tributario": svcPlanejamentoTributarioTemplate,
    "consultoria-tributaria-e-financeira": svcConsultoriaTributariaTemplate,
    "servicos-para-mei": svcMeiTemplate,
    "abertura-de-cnpj": svcAberturaCnpjTemplate,
};

for (const [path, type] of [
    ["/servicos/:slug", "service"],
    ["/blog/:slug", "post"],
    ["/pagina/:slug", "page"],
])
    app.get(path, async (c) => {
        const sql = db(c);
        const slug = c.req.param("slug");
        let item = null;
        let isFallback = false;
        try {
            const rows = await sql`SELECT * FROM cotech.contents WHERE type=${type} AND slug=${slug} AND ${published(sql)}`;
            item = rows[0] || null;
        } catch (_) {}
        if (!item && type === "service" && FALLBACK_SERVICES[slug]) {
            item = FALLBACK_SERVICES[slug];
            isFallback = true;
        }
        if (!item && type === "page" && FALLBACK_PAGES[slug]) {
            item = FALLBACK_PAGES[slug];
            isFallback = true;
        }
        if (!item && type === "post" && FALLBACK_POSTS[slug]) {
            item = FALLBACK_POSTS[slug];
            isFallback = true;
        }
        requireRow(item);
        if (type === "service" && SERVICE_RICH_TEMPLATES[slug]) {
            return c.html(
                layout(
                    c,
                    item.seo_title || item.title,
                    SERVICE_RICH_TEMPLATES[slug](c),
                    false,
                    item.meta_description || item.summary,
                ),
            );
        }
        const quoteHref = isFallback
            ? `/orcamento?servico=${encodeURIComponent(slug)}`
            : `/orcamento?service=${item.id}`;
        return c.html(
            layout(
                c,
                item.seo_title || item.title,
                pageHead(item.title, item.summary) +
                    `<section class="section"><div class="container detail-layout"><article>${item.image ? `<img class="detail-image" src="${esc(item.image)}" alt="${esc(item.title)}">` : ""}<div class="prose">${esc(item.body)}</div>${type === "service" ? `<div class="actions"><a class="button" href="${quoteHref}">Quero uma proposta ↗</a></div>` : ""}</article><aside class="detail-aside"><h3>Seu negócio merece uma boa conversa.</h3><a href="/orcamento">Fale com nossa equipe ↗</a></aside></div></section>`,
                false,
                item.meta_description || item.summary,
            ),
        );
    });
app.get("/calculadoras", (c) =>
    c.redirect("/calculadora-de-custo-para-tirar-cnpj", 301),
);
app.get("/calculadora-de-custo-para-tirar-cnpj", (c) =>
    c.html(
        layout(
            c,
            "Calculadora de Custo para Abrir CNPJ 2026: Simule Taxas e Economia | Cotech",
            abrirCnpjTemplate(c),
            false,
            "Simule grátis as taxas da Junta Comercial, alvará, certificado digital e veja quanto custa abrir seu CNPJ em 2026. Abra sua empresa com honorários grátis na Cotech.",
        ),
    ),
);
app.get("/calculadora-clt-pj", (c) =>
    c.html(
        layout(
            c,
            "Calculadora CLT x PJ: Compare Salário Líquido e Vantagens | Cotech",
            cltPjTemplate(c),
            false,
            "Simule grátis a comparação entre salário CLT e contrato PJ. Descubra quanto faturar como CNPJ para ganhar mais, considerando impostos, benefícios, 13º e férias.",
        ),
    ),
);
app.get("/calculadora-fator-r", (c) =>
    c.html(
        layout(
            c,
            "Calculadora de Fator R Simples Nacional: Anexo III ou V | Cotech",
            fatorRTemplate(c),
            false,
            "Calcule o Fator R da sua empresa em segundos e saiba se sua atividade pagará 6% ou 15,5% de alíquota no Simples Nacional.",
        ),
    ),
);
app.get("/calculadora-rpa-autonomo", (c) =>
    c.html(
        layout(
            c,
            "Calculadora de RPA Online: Recibo de Pagamento a Autônomo | Cotech",
            rpaTemplate(c),
            false,
            "Simule o valor líquido do RPA com retenção de INSS, IRRF e ISS. Veja quando vale a pena abrir CNPJ para pagar menos impostos.",
        ),
    ),
);
app.get("/calculadora-reforma-tributaria", (c) =>
    c.html(
        layout(
            c,
            "Calculadora da Reforma Tributária: Impactos no seu Negócio | Cotech",
            reformaTemplate(c),
            false,
            "Simule os impactos da Reforma Tributária (IBS e CBS) no seu faturamento, crédito tributário e precificação de serviços.",
        ),
    ),
);
app.get("/cursos", (c) =>
    c.html(
        layout(
            c,
            "Cotech Mais | Cursos e Capacitação para Profissionais PJ e Empresas",
            coursesTemplate(c),
            false,
            "Aprenda a gerenciar as finanças da sua empresa, emitir notas fiscais, calcular impostos e precificar seus serviços com as trilhas práticas da Cotech Mais.",
        ),
    ),
);
app.get("/trocar-de-contador", (c) =>
    c.html(
        layout(
            c,
            "Trocar de Contador Sem Burocracia | Cotech Contabilidade",
            switchAccountantTemplate(c),
            false,
            "Migre sua contabilidade para a Cotech sem dor de cabeça. Cuidamos da transferência de documentos, balancete, eSocial e procuração e-CAC.",
        ),
    ),
);
app.get("/consulta-cnae", (c) =>
    c.html(
        layout(
            c,
            "Consultor de CNAE e Enquadramento Tributário | Cotech Contabilidade",
            cnaeLookupTemplate(c),
            false,
            "Pesquise seu CNAE e descubra se sua atividade permite MEI, qual o Anexo do Simples Nacional, alíquota inicial e se está sujeita ao Fator R.",
        ),
    ),
);
app.get("/calendario-fiscal", (c) =>
    c.html(
        layout(
            c,
            "Calendário de Obrigações Fiscais e Contábeis | Cotech Contabilidade",
            taxCalendarTemplate(c),
            false,
            "Acompanhe os prazos mensais e anuais de DAS, FGTS Digital, eSocial, DCTFWeb, DARF, IRPF e DASN-SIMEI.",
        ),
    ),
);
app.get("/sitemap.xml", async (c) => {
    const sql = db(c),
        rows =
            await sql`SELECT type,slug FROM cotech.contents WHERE type IN ('service','post','page') AND ${published(sql)}`;
    const paths = [
        "/",
        "/servicos",
        "/blog",
        "/orcamento",
        "/calculadora-de-custo-para-tirar-cnpj",
        "/calculadora-clt-pj",
        "/calculadora-fator-r",
        "/calculadora-rpa-autonomo",
        "/calculadora-reforma-tributaria",
        "/cursos",
        "/trocar-de-contador",
        "/consulta-cnae",
        "/calendario-fiscal",
        "/pagina/termos-de-uso",
        ...Object.keys(FALLBACK_POSTS).map((slug) => "/blog/" + slug),
        ...rows.map(
            (x) =>
                ({ service: "/servicos/", post: "/blog/", page: "/pagina/" })[
                    x.type
                ] + x.slug,
        ),
    ];
    c.header("Content-Type", "application/xml");
    return c.body(
        `<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">${paths.map((path) => `<url><loc>${esc(new URL(path, c.req.url).href)}</loc></url>`).join("")}</urlset>`,
    );
});
app.get("/robots.txt", (c) =>
    c.text(
        `User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /login\nSitemap: ${new URL("/sitemap.xml", c.req.url).href}\n`,
    ),
);
app.get("/orcamento", async (c) => {
    const sql = db(c);
    return c.html(
        quote(
            c,
            await sql`SELECT id,title,slug FROM cotech.contents WHERE type='service' AND ${published(sql)} ORDER BY sort,id`,
        ),
    );
});
app.post("/orcamento", async (c) => {
    const sql = db(c),
        data = body(c);
    await rateLimit(sql, "quote:" + (c.req.header("cf-connecting-ip") || c.req.header("x-forwarded-for") || "local"));
    const lead = {
        name: text(data, "name", { required: true, max: 150 }),
        phone: text(data, "phone", { required: true, min: 8, max: 30 }),
        email: email(data),
        company: text(data, "company"),
        document: text(data, "document", { max: 30 }),
        city: text(data, "city", { max: 150 }),
        message: text(data, "message", { required: true, min: 10, max: 5000 }),
        priority: choice(data, "priority", Object.keys(priorities), "normal"),
        contact_preference: choice(
            data,
            "contact_preference",
            ["whatsapp", "email", "phone"],
            "whatsapp",
        ),
        service_id: integer(data, "service_id", { optional: true }),
    };
    if (
        data.consent !== "1" ||
        text(data, "website") ||
        (lead.contact_preference === "email" && !lead.email)
    )
        fail(
            422,
            "Confirme o consentimento, o e-mail e os campos obrigatórios.",
        );
    if (
        lead.service_id &&
        !(
            await sql`SELECT id FROM cotech.contents WHERE id=${lead.service_id} AND type='service' AND ${published(sql)}`
        ).length
    )
        fail(422, "O serviço selecionado não está disponível.");
    const attachments = [
        ...c.get("form").getAll("attachments"),
        ...c.get("form").getAll("attachments[]"),
    ].filter((x) => typeof x !== "string" && x.size);
    if (attachments.length > 5) fail(422, "Envie no máximo cinco arquivos.");
    const files = [];
    for (const file of attachments) files.push(await checkFile(file));
    const qualification = {
        ...(text(data, "tax_regime", { max: 80 }) ? { tax_regime: text(data, "tax_regime", { max: 80 }) } : {}),
        ...(text(data, "revenue_range", { max: 80 }) ? { revenue_range: text(data, "revenue_range", { max: 80 }) } : {}),
        ...(text(data, "employees_count", { max: 80 }) ? { employees_count: text(data, "employees_count", { max: 80 }) } : {}),
    };
    const attribution = {
        ...c.get("session").data,
        ...qualification,
        conversion_page: (c.req.header("referer") || "").slice(0, 1000),
    };
    await sql.begin(async (tx) => {
        const [stage] =
            await tx`SELECT id FROM cotech.lead_statuses ORDER BY sort,id LIMIT 1`;
        const [saved] =
            await tx`INSERT INTO cotech.leads ${tx({ ...lead, status_id: stage.id, consent_version: "2026-09-v1", consented_at: new Date(), attribution: tx.json(attribution), source: attribution.utm_source || "site", created_at: new Date(), updated_at: new Date() })} RETURNING id`;
        for (const entry of files) {
            const fileId = crypto.randomUUID();
            const [media] =
                await tx`INSERT INTO cotech.media(lead_id,path,name,mime,created_at,updated_at) VALUES (${saved.id},${fileId},${entry.name},${entry.mime},now(),now()) RETURNING id`;
            await tx`INSERT INTO cotech.worker_files(id,media_id,name,mime,data) VALUES (${fileId},${media.id},${entry.name},${entry.mime},${Buffer.from(await entry.file.arrayBuffer())})`;
        }
        await tx`INSERT INTO cotech.lead_interactions(lead_id,message,created_at,updated_at) VALUES (${saved.id},'Solicitação recebida pelo site.',now(),now())`;
        await audit(tx, c, "created", "lead", saved.id);
        await mail(
            tx,
            c.get("company").email,
            "Novo orçamento Cotech #" + saved.id,
            "Uma nova solicitação está disponível no painel: " +
                new URL("/admin/leads/" + saved.id, c.req.url).href,
        );
        if (lead.email) {
            await mail(
                tx,
                lead.email,
                "Cotech · Solicitação recebida #" + saved.id,
                `Olá, ${lead.name}. Recebemos sua solicitação #${saved.id}. Nossa equipe entrará em contato em breve.`,
            );
        }
    });
    return redirect(c, "/orcamento", "sent");
});
app.get("/login", (c) =>
    c.get("user")
        ? c.redirect("/admin")
        : c.html(authLoginPage(c)),
);
app.post("/login", async (c) => {
    const sql = db(c),
        data = body(c),
        address = email(data, "email", true),
        password = text(data, "password", { required: true, max: 1000 });
    await rateLimit(sql, "login-ip:" + c.req.header("cf-connecting-ip"));
    await rateLimit(sql, "login-email:" + address);
    const [user] =
        await sql`SELECT * FROM cotech.users WHERE lower(email)=${address}`;
    const valid = await passwordMatches(
        password,
        user?.password ||
            "pbkdf2$100000$" + "0".repeat(64) + "$" + "0".repeat(64),
    );
    if (!valid)
        return c.html(authLoginPage(c, "E-mail ou senha incorretos."), 422);
    await sql`DELETE FROM cotech.worker_sessions WHERE id=${c.get("session").id}`;
    await newSession(c, user.id);
    c.set("user", user);
    await audit(sql, c, "login", "user", user.id);
    return c.redirect("/admin", 303);
});
app.post("/logout", async (c) => {
    const sql = db(c);
    if (c.get("user")) await audit(sql, c, "logout", "user", c.get("user").id);
    await sql`DELETE FROM cotech.worker_sessions WHERE id=${c.get("session").id}`;
    setCookie(c, "cotech_session", "", { ...cookieOptions(c), maxAge: 0 });
    return c.redirect("/", 303);
});
app.get("/forgot-password", (c) =>
    c.html(
        layout(
            c,
            "Recuperar senha",
            pageHead("Recuperar acesso") +
                `<section class="section"><div class="container" style="max-width:560px">${form(c, "/forgot-password", `${input("email", "E-mail", "", "email", "required")}<button>Enviar instruções</button>`, "POST", 'class="card"')}</div></section>`,
        ),
    ),
);
app.post("/forgot-password", async (c) => {
    const sql = db(c);
    await rateLimit(sql, "reset:" + c.req.header("cf-connecting-ip"), 3);
    if (!c.env.MAILER)
        fail(
            503,
            "A recuperação por e-mail ainda não está configurada. Entre em contato com o administrador.",
        );
    const address = email(body(c), "email", true),
        [user] =
            await sql`SELECT id FROM cotech.users WHERE lower(email)=${address}`;
    if (user) {
        const token = random();
        await sql.begin(async (tx) => {
            await tx`DELETE FROM cotech.worker_reset_tokens WHERE user_id=${user.id}`;
            await tx`INSERT INTO cotech.worker_reset_tokens(token,user_id,expires_at) VALUES (${await digest(token)},${user.id},now()+interval '1 hour')`;
            await mail(
                tx,
                address,
                "Recuperar acesso Cotech",
                new URL("/reset-password/" + token, c.req.url).href,
            );
        });
    }
    return redirect(c, "/forgot-password", "requested");
});
app.get("/reset-password/:token", (c) =>
    c.html(
        layout(
            c,
            "Nova senha",
            pageHead("Definir nova senha") +
                `<section class="section"><div class="container" style="max-width:560px">${form(c, "/reset-password", `<input type="hidden" name="token" value="${esc(c.req.param("token"))}">${input("password", "Nova senha", "", "password", 'required minlength="12" autocomplete="new-password"')}${input("password_confirmation", "Confirme a senha", "", "password", 'required minlength="12"')}<button>Atualizar senha</button>`, "POST", 'class="card"')}</div></section>`,
        ),
    ),
);
app.post("/reset-password", async (c) => {
    const sql = db(c),
        data = body(c);
    await rateLimit(sql, "reset-submit:" + c.req.header("cf-connecting-ip"));
    const password = text(data, "password", {
        required: true,
        min: 12,
        max: 1000,
    });
    if (password !== data.password_confirmation)
        fail(422, "As senhas não coincidem.");
    const token = await digest(
        text(data, "token", { required: true, max: 100 }),
    );
    await sql.begin(async (tx) => {
        const [row] =
            await tx`DELETE FROM cotech.worker_reset_tokens WHERE token=${token} AND expires_at>now() RETURNING user_id`;
        if (!row) fail(422, "Link inválido ou expirado.");
        await tx`UPDATE cotech.users SET password=${await passwordHash(password)},updated_at=now() WHERE id=${row.user_id}`;
        await tx`DELETE FROM cotech.worker_sessions WHERE user_id=${row.user_id}`;
    });
    return redirect(c, "/login", "reset");
});
app.get("/admin", async (c) => {
    if (c.get("user").role === "editor") return c.redirect("/admin/conteudos");
    authorize(c, "commercial");
    const sql = db(c);
    const from =
            c.req.query("from") ||
            new Date(Date.now() - 29 * 86400000).toISOString().slice(0, 10),
        to = c.req.query("to") || new Date().toISOString().slice(0, 10);
    if (
        !/^\d{4}-\d\d-\d\d$/.test(from) ||
        !/^\d{4}-\d\d-\d\d$/.test(to) ||
        !Number.isFinite(Date.parse(from)) ||
        !Number.isFinite(Date.parse(to)) ||
        from > to
    )
        fail(422, "Período inválido.");
    const [stats] =
        await sql`SELECT count(*)::int total,count(*) FILTER(WHERE s.outcome='won')::int won,count(*) FILTER(WHERE s.outcome='lost')::int lost FROM cotech.leads l JOIN cotech.lead_statuses s ON s.id=l.status_id WHERE l.created_at>=${from}::date AND l.created_at<${to}::date+interval '1 day'`;
    const [customers] =
        await sql`SELECT count(*)::int count FROM cotech.customers`;
    const stages =
        await sql`SELECT s.name,count(l.id)::int count FROM cotech.lead_statuses s LEFT JOIN cotech.leads l ON l.status_id=s.id AND l.created_at>=${from}::date AND l.created_at<${to}::date+interval '1 day' GROUP BY s.id ORDER BY s.sort`;
    const sources =
        await sql`SELECT source,count(*)::int count FROM cotech.leads WHERE created_at>=${from}::date AND created_at<${to}::date+interval '1 day' GROUP BY source`;
    const recent =
        await sql`SELECT l.*,s.name stage_name FROM cotech.leads l JOIN cotech.lead_statuses s ON s.id=l.status_id WHERE l.created_at>=${from}::date AND l.created_at<${to}::date+interval '1 day' ORDER BY l.created_at DESC LIMIT 8`;
    return c.html(
        layout(
            c,
            "Visão geral",
            `<h1>Visão geral</h1><form class="filters">${input("from", "De", from, "date")}${input("to", "Até", to, "date")}<button>Aplicar período</button></form><div class="stats">${[
                [stats.total, "Leads no período"],
                [stats.won, "Negócios ganhos"],
                [stats.lost, "Negócios perdidos"],
                [customers.count, "Clientes cadastrados"],
            ]
                .map(
                    ([value, label]) =>
                        `<div class="card stat"><span>${label}</span><strong>${value}</strong></div>`,
                )
                .join(
                    "",
                )}</div><div class="grid two"><section class="card"><h3>Funil comercial</h3>${table(
                ["Etapa", "Leads"],
                stages.map((s) => [esc(s.name), s.count]),
            )}</section><section class="card"><h3>Origem dos contatos</h3>${table(
                ["Origem", "Leads"],
                sources.map((s) => [esc(s.source), s.count]),
            )}<p class="small muted">Conversão no período: ${stats.total ? ((stats.won / stats.total) * 100).toFixed(1) : "0"}%</p></section></div><h2>Solicitações recentes</h2>${leadTable(recent)}`,
            true,
        ),
    );
});
app.get("/admin/leads", async (c) => {
    authorize(c, "commercial");
    const sql = db(c),
        q = (c.req.query("q") || "").slice(0, 190),
        status = c.req.query("status")
            ? integer({ status: c.req.query("status") }, "status")
            : null;
    const rows =
        await sql`SELECT l.*,s.name stage_name FROM cotech.leads l JOIN cotech.lead_statuses s ON s.id=l.status_id WHERE (${q}='' OR l.name ILIKE ${"%" + q + "%"} OR l.company ILIKE ${"%" + q + "%"} OR l.email ILIKE ${"%" + q + "%"} OR l.phone ILIKE ${"%" + q + "%"}) AND (${status}::bigint IS NULL OR l.status_id=${status}) ORDER BY l.created_at DESC LIMIT 25 OFFSET ${(page(c) - 1) * 25}`;
    const stages = await sql`SELECT * FROM cotech.lead_statuses ORDER BY sort`;
    return c.html(
        layout(
            c,
            "Leads",
            `<div class="row"><h1>Leads</h1><a href="/admin/kanban">Ver funil comercial ↗</a></div><form class="filters">${input("q", "Buscar nome ou empresa", q)}${select("status", "Etapa", { "": "Todas", ...options(stages) }, status)}<button>Filtrar</button></form>${leadTable(rows)}${pager(c, rows.length)}`,
            true,
        ),
    );
});
app.get("/admin/kanban", async (c) => {
    authorize(c, "commercial");
    const sql = db(c),
        stages = await sql`SELECT * FROM cotech.lead_statuses ORDER BY sort`,
        leads =
            await sql`SELECT * FROM cotech.leads ORDER BY created_at DESC LIMIT 500`;
    return c.html(
        layout(
            c,
            "Funil comercial",
            `<div class="row"><h1>Funil comercial</h1><a class="text-link" href="/admin/leads">Ver em lista ↗</a></div><p class="muted">Até 500 contatos recentes. Altere a etapa diretamente no cartão ou abra o lead para ver o histórico.</p><div class="kanban">${stages
                .map((s) => {
                    const colLeads = leads.filter((l) => l.status_id === s.id);
                    return `<section class="column"><div class="row"><h3>${esc(s.name)}</h3><span class="badge">${colLeads.length}</span></div>${colLeads
                        .map(
                            (l) =>
                                `<article class="card"><a class="text-link" href="/admin/leads/${l.id}"><strong>${esc(l.name)}</strong></a><p>${esc(l.company || l.phone)}</p>${form(c, `/admin/leads/${l.id}`, `${select("status_id", "Mover para", options(stages), l.status_id)}<input type="hidden" name="priority" value="${esc(l.priority || "normal")}"><input type="hidden" name="assigned_to" value="${esc(l.assigned_to || "")}"><button style="margin-top:8px;padding:7px 12px;font-size:12px">Salvar etapa</button>`, "PATCH")}</article>`,
                        )
                        .join("") || '<p class="small muted">Nenhum contato nesta etapa.</p>'}</section>`;
                })
                .join("")}</div>`,
            true,
        ),
    );
});
app.get("/admin/leads/:id", async (c) => {
    authorize(c, "commercial");
    const sql = db(c),
        [lead] =
            await sql`SELECT l.*,s.name stage_name,ct.title service_title FROM cotech.leads l JOIN cotech.lead_statuses s ON s.id=l.status_id LEFT JOIN cotech.contents ct ON ct.id=l.service_id WHERE l.id=${id(c)}`;
    requireRow(lead);
    const stages = await sql`SELECT * FROM cotech.lead_statuses ORDER BY sort`,
        users =
            await sql`SELECT id,name FROM cotech.users WHERE role IN ('admin','attendant')`,
        media =
            await sql`SELECT id,name FROM cotech.media WHERE lead_id=${lead.id}`,
        notes =
            await sql`SELECT i.*,u.name user_name FROM cotech.lead_interactions i LEFT JOIN cotech.users u ON u.id=i.user_id WHERE lead_id=${lead.id} ORDER BY i.created_at DESC`;
    const attr = typeof lead.attribution === "string" ? (() => { try { return JSON.parse(lead.attribution); } catch { return {}; } })() : (lead.attribution || {});
    const triageRows = [
        ["Regime tributário", attr.tax_regime],
        ["Faturamento estimado", attr.revenue_range],
        ["Equipe / colaboradores", attr.employees_count],
    ].filter(([, v]) => v);
    const triageHtml = triageRows.length
        ? `<h3>Perfil Contábil (Triagem)</h3>${table(["Campo", "Informação"], triageRows.map(([k, v]) => [esc(k), esc(v)]))}`
        : "";
    return c.html(
        layout(
            c,
            "Detalhes do lead",
            `<a href="/admin/leads">← Todos os leads</a><h1>${esc(lead.name)}</h1><div class="split"><div class="stack"><section class="card"><h3>${esc(lead.service_title || "Orientação geral")}</h3><p class="prose">${esc(lead.message)}</p>${table(
                ["Campo", "Informação"],
                [
                    ["phone", "Telefone"],
                    ["email", "E-mail"],
                    ["company", "Empresa"],
                    ["document", "Documento"],
                    ["city", "Cidade"],
                    ["contact_preference", "Canal preferido"],
                    ["source", "Origem"],
                ].map(([k, label]) => [esc(label), esc(lead[k] || "Não informado")]),
            )}${triageHtml}<h3>Anexos</h3>${media.map((m) => `<p><a href="/admin/media/${m.id}">↓ ${esc(m.name)}</a></p>`).join("")}<p>Consentimento registrado em ${esc(stamp(lead.consented_at))}.</p></section><section class="card"><h3>Histórico de atendimento</h3>${form(c, `/admin/leads/${lead.id}/interactions`, textarea("message", "Nova anotação", "", 'required maxlength="5000"') + "<button>Registrar interação</button>")}${notes.map((n) => `<div class="timeline"><span>${esc(n.user_name || "Sistema")} · ${esc(stamp(n.created_at))}</span><p>${esc(n.message)}</p></div>`).join("")}</section></div><aside class="stack">${form(c, `/admin/leads/${lead.id}`, `<h3>Acompanhamento</h3>${select("status_id", "Etapa", options(stages), lead.status_id)}${select("priority", "Prioridade", priorities, lead.priority)}${select("assigned_to", "Responsável", { "": "Não atribuído", ...options(users) }, lead.assigned_to)}<button>Salvar alterações</button>`, "PATCH", 'class="card"')}<section class="card">${lead.customer_id ? `<h3>Cliente vinculado</h3><p><a class="text-link" href="/admin/solicitacoes">Ver solicitações ↗</a></p><p><a class="text-link" href="/admin/clientes/${lead.customer_id}/contrato" target="_blank" rel="noopener">Gerar Contrato (PDF) ↗</a></p>` : form(c, `/admin/leads/${lead.id}/convert`, "<h3>Pronto para avançar?</h3><button>Converter em cliente</button>")}</section>${c.get("user").role === "admin" ? form(c, `/admin/leads/${lead.id}`, '<button class="danger">Excluir lead</button>', "DELETE", 'data-confirm="Excluir definitivamente este lead, seu histórico e seus anexos?"') : ""}</aside></div>`,
            true,
        ),
    );
});
app.post("/admin/leads/:id", async (c) => {
    const sql = db(c),
        leadId = id(c);
    if (c.get("method") === "DELETE") {
        authorize(c, "administration");
        await sql.begin(async (tx) => {
            const rows =
                await tx`DELETE FROM cotech.leads WHERE id=${leadId} RETURNING id`;
            requireRow(rows[0]);
            await audit(tx, c, "deleted", "lead", leadId);
        });
        return redirect(c, "/admin/leads", "deleted");
    }
    authorize(c, "commercial");
    const data = body(c),
        status = integer(data, "status_id"),
        assigned = integer(data, "assigned_to", { optional: true }),
        priority = choice(data, "priority", Object.keys(priorities));
    if (
        !(await sql`SELECT id FROM cotech.lead_statuses WHERE id=${status}`)
            .length
    )
        fail(422, "Etapa inválida.");
    if (
        assigned &&
        !(
            await sql`SELECT id FROM cotech.users WHERE id=${assigned} AND role IN ('admin','attendant')`
        ).length
    )
        fail(422, "Responsável inválido.");
    await sql.begin(async (tx) => {
        const [lead] =
            await tx`UPDATE cotech.leads SET status_id=${status},assigned_to=${assigned},priority=${priority},last_interaction_at=now(),updated_at=now() WHERE id=${leadId} RETURNING id`;
        requireRow(lead);
        await tx`INSERT INTO cotech.lead_interactions(lead_id,user_id,message,created_at,updated_at) VALUES (${leadId},${c.get("user").id},'Etapa, responsável ou prioridade atualizados.',now(),now())`;
        await audit(tx, c, "updated", "lead", leadId);
    });
    return redirect(c, "/admin/leads/" + leadId);
});
app.post("/admin/leads/:id/interactions", async (c) => {
    authorize(c, "commercial");
    const sql = db(c),
        leadId = id(c),
        message = text(body(c), "message", { required: true, max: 5000 });
    requireRow((await sql`SELECT id FROM cotech.leads WHERE id=${leadId}`)[0]);
    await sql.begin(async (tx) => {
        await tx`INSERT INTO cotech.lead_interactions(lead_id,user_id,message,created_at,updated_at) VALUES (${leadId},${c.get("user").id},${message},now(),now())`;
        await tx`UPDATE cotech.leads SET last_interaction_at=now(),updated_at=now() WHERE id=${leadId}`;
        await audit(tx, c, "interaction", "lead", leadId);
    });
    return redirect(c, "/admin/leads/" + leadId);
});
app.post("/admin/leads/:id/convert", async (c) => {
    authorize(c, "commercial");
    const sql = db(c),
        leadId = id(c),
        customerId = integer(body(c), "customer_id", { optional: true });
    await sql.begin(async (tx) => {
        const [lead] =
            await tx`SELECT * FROM cotech.leads WHERE id=${leadId} FOR UPDATE`;
        requireRow(lead);
        if (lead.customer_id) return;
        let customer;
        if (customerId) {
            [customer] =
                await tx`SELECT id FROM cotech.customers WHERE id=${customerId}`;
            requireRow(customer);
        } else {
            [customer] = lead.email
                ? await tx`SELECT id FROM cotech.customers WHERE email=${lead.email} LIMIT 1`
                : await tx`SELECT id FROM cotech.customers WHERE phone=${lead.phone} LIMIT 1`;
            if (!customer)
                [customer] =
                    await tx`INSERT INTO cotech.customers ${tx({ name: lead.name, phone: lead.phone, email: lead.email, company: lead.company, document: lead.document, city: lead.city, created_at: new Date(), updated_at: new Date() })} RETURNING id`;
        }
        const [won] =
            await tx`SELECT id FROM cotech.lead_statuses WHERE outcome='won' ORDER BY sort LIMIT 1`;
        await tx`UPDATE cotech.leads SET customer_id=${customer.id},status_id=${won.id},updated_at=now() WHERE id=${leadId}`;
        await tx`INSERT INTO cotech.service_requests(lead_id,customer_id,service_id,description,priority,created_at,updated_at) VALUES (${leadId},${customer.id},${lead.service_id},${lead.message},${lead.priority},now(),now())`;
        await tx`INSERT INTO cotech.lead_interactions(lead_id,user_id,message,created_at,updated_at) VALUES (${leadId},${c.get("user").id},'Convertido em cliente. Solicitação de serviço criada.',now(),now())`;
        await audit(tx, c, "converted", "lead", leadId);
    });
    return redirect(c, "/admin/leads/" + leadId, "converted");
});
app.get("/admin/media/:id", async (c) => {
    authorize(c, "commercial");
    const [file] = await db(
        c,
    )`SELECT f.* FROM cotech.worker_files f JOIN cotech.media m ON m.id=f.media_id WHERE m.id=${id(c)}`;
    requireRow(file);
    return new Response(file.data, {
        headers: {
            "Content-Type": file.mime,
            "Content-Disposition": `attachment; filename*=UTF-8''${encodeURIComponent(file.name)}`,
            "Cache-Control": "private, no-store",
            "X-Content-Type-Options": "nosniff",
        },
    });
});
app.get("/storage/content/:file", async (c) => {
    const uuid = c.req.param("file");
    if (!/^[a-f\d-]{36}$/.test(uuid)) fail(404, "Imagem não encontrada.");
    const sql = db(c),
        canPreviewDraft = ["admin", "editor"].includes(c.get("user")?.role),
        [file] = canPreviewDraft
            ? await sql`SELECT f.mime,f.data FROM cotech.worker_files f WHERE f.id=${uuid}::uuid AND f.content_id IS NOT NULL`
            : await sql`SELECT f.mime,f.data FROM cotech.worker_files f WHERE f.id=${uuid}::uuid AND EXISTS (SELECT 1 FROM cotech.contents WHERE id=f.content_id AND ${published(sql)})`;
    requireRow(file);
    return new Response(file.data, {
        headers: {
            "Content-Type": file.mime,
            "Cache-Control": canPreviewDraft ? "private, no-store" : "public, max-age=60",
            "X-Content-Type-Options": "nosniff",
        },
    });
});
app.get("/admin/clientes", async (c) => {
    authorize(c, "commercial");
    const sql = db(c),
        q = (c.req.query("q") || "").slice(0, 190),
        rows =
            await sql`SELECT * FROM cotech.customers WHERE ${q}='' OR name ILIKE ${"%" + q + "%"} OR company ILIKE ${"%" + q + "%"} OR email ILIKE ${"%" + q + "%"} OR phone ILIKE ${"%" + q + "%"} ORDER BY created_at DESC LIMIT 25 OFFSET ${(page(c) - 1) * 25}`;
    return c.html(
        layout(
            c,
            "Clientes",
            `<h1>Clientes</h1><form class="filters">${input("q", "Buscar cliente", q)}<button>Buscar</button></form>${table(
                ["Nome", "Telefone", "E-mail", "Empresa", "Ações & CNDs"],
                rows.map((r) => [
                    esc(r.name),
                    esc(r.phone),
                    esc(r.email),
                    esc(r.company),
                    `<div><a class="text-link" href="/admin/clientes/${r.id}/contrato" target="_blank" rel="noopener">Contrato (PDF) ↗</a></div><div class="small" style="margin-top:4px">CNDs: <a href="https://solucoes.receita.fazenda.gov.br/Servicos/certidaointernet/PJ/Emitir" target="_blank" rel="noopener">Receita ↗</a> · <a href="https://consulta-crf.caixa.gov.br/consultacrf/pages/consultaEmpregador.jsf" target="_blank" rel="noopener">FGTS ↗</a> · <a href="https://cndt-certidao.tst.jus.br/inicio.faces" target="_blank" rel="noopener">TST ↗</a></div>`,
                ]),
            )}${pager(c, rows.length)}<details class="card"><summary>Cadastrar cliente</summary>${form(c, "/admin/clientes", `<div class="form-grid">${input("name", "Nome", "", "text", 'required maxlength="150"')}${input("phone", "Telefone", "", "tel", 'required maxlength="30"')}${input("email", "E-mail", "", "email")}${input("company", "Empresa")}${input("document", "Documento")}${input("city", "Cidade")}${select("type", "Tipo", { individual: "Pessoa física", company: "Empresa" })}${textarea("address", "Endereço")}${textarea("notes", "Observações")}</div><button>Cadastrar cliente</button>`)}</details>`,
            true,
        ),
    );
});
app.get("/admin/clientes/:id/contrato", async (c) => {
    authorize(c, "commercial");
    const sql = db(c),
        [customer] = await sql`SELECT * FROM cotech.customers WHERE id=${id(c)}`;
    requireRow(customer);
    await audit(sql, c, "viewed_contract", "customer", customer.id);
    return c.html(
        `<!doctype html><html lang="pt"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Contrato Contábil — ${esc(customer.company || customer.name)}</title><style>body{font:14px/1.7 system-ui,sans-serif;color:#0f172a;max-width:820px;margin:32px auto;padding:0 24px 60px}.toolbar{display:flex;justify-content:space-between;padding:14px 18px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;margin-bottom:28px}.toolbar button,.toolbar a{padding:9px 16px;border-radius:8px;font-weight:600;font-size:13px;text-decoration:none;cursor:pointer}.btn-p{background:#162238;color:#fff;border:0}.btn-b{background:#fff;color:#162238;border:1px solid #cbd5e1}h1{font-size:20px;text-align:center;text-transform:uppercase;border-bottom:2px solid #162238;padding-bottom:12px}h2{font-size:14px;text-transform:uppercase;margin:22px 0 8px;color:#162238}p{text-align:justify}.sig{display:grid;grid-template-columns:1fr 1fr;gap:40px;margin-top:56px;text-align:center}.sig div{border-top:1px solid #334155;padding-top:8px;font-size:12.5px}@media print{.toolbar{display:none}}</style></head><body><div class="toolbar"><a class="btn-b" href="/admin/clientes">← Voltar</a><button class="btn-p" onclick="window.print()">Imprimir / Salvar PDF</button></div><h1>Contrato de Prestação de Serviços Contábeis</h1><p><strong>CONTRATADA:</strong> <strong>COTECH - CONTABILIDADE E TECNOLOGIA LTDA</strong> (COTECHDIGITAL ASSESSORIA CONTÁBIL), CNPJ <strong>49.550.773/0001-30</strong>, Rua Nelson Pereira Bueno, 405, Vila São Francisco, Hortolândia/SP, CEP 13184-235.</p><p><strong>CONTRATANTE:</strong> <strong>${esc(customer.company || customer.name)}</strong>, representada por <strong>${esc(customer.name)}</strong>, CPF/CNPJ <strong>${esc(customer.document || "____________________")}</strong>, telefone ${esc(customer.phone)}, e-mail ${esc(customer.email || "____________________")}.</p><h2>Cláusula 1ª — Objeto</h2><p>Prestação de serviços de contabilidade empresarial, escrituração fiscal e tributária, obrigações acessórias e rotinas acordadas em proposta, em conformidade com as normas do CFC e NBC PG 01.</p><h2>Cláusula 2ª — Proteção de Dados (LGPD)</h2><p>Tratamento de dados em conformidade com a Lei 13.709/2018. Canal DPO: privacidade@cotechcontabilidade.com.br.</p><h2>Cláusula 3ª — Foro</h2><p>Fica eleito o Foro da Comarca de Hortolândia/SP.</p><div class="sig"><div><strong>COTECH - CONTABILIDADE E TECNOLOGIA LTDA</strong><br>CNPJ 49.550.773/0001-30</div><div><strong>${esc(customer.company || customer.name)}</strong><br>CONTRATANTE</div></div></body></html>`
    );
});
app.post("/admin/clientes", async (c) => {
    authorize(c, "commercial");
    const sql = db(c),
        data = body(c),
        customer = {
            name: text(data, "name", { required: true, max: 150 }),
            phone: text(data, "phone", { required: true, max: 30 }),
            email: email(data),
            company: text(data, "company"),
            document: text(data, "document", { max: 30 }),
            city: text(data, "city", { max: 150 }),
            type: choice(data, "type", ["individual", "company"], "individual"),
            address: text(data, "address", { max: 1000 }),
            notes: text(data, "notes", { max: 5000 }),
            created_at: new Date(),
            updated_at: new Date(),
        };
    await sql.begin(async (tx) => {
        const [row] =
            await tx`INSERT INTO cotech.customers ${tx(customer)} RETURNING id`;
        await audit(tx, c, "created", "customer", row.id);
    });
    return redirect(c, "/admin/clientes", "created");
});
app.get("/admin/solicitacoes", async (c) => {
    authorize(c, "commercial");
    const rows = await db(
        c,
    )`SELECT r.*,cu.name FROM cotech.service_requests r JOIN cotech.customers cu ON cu.id=r.customer_id ORDER BY r.created_at DESC LIMIT 25 OFFSET ${(page(c) - 1) * 25}`;
    return c.html(
        layout(
            c,
            "Solicitações",
            `<h1>Solicitações</h1>${table(
                ["Cliente", "Descrição", "Prioridade", "Andamento"],
                rows.map((r) => [
                    esc(r.name),
                    esc(r.description),
                    esc(priorities[r.priority]),
                    form(
                        c,
                        "/admin/solicitacoes/" + r.id,
                        select(
                            "status",
                            "Situação",
                            Object.fromEntries(
                                [
                                    "Aberta",
                                    "Em atendimento",
                                    "Concluída",
                                    "Cancelada",
                                ].map((s) => [s, s]),
                            ),
                            r.status,
                        ) + "<button>Salvar</button>",
                        "PATCH",
                    ),
                ]),
            )}${pager(c, rows.length)}`,
            true,
        ),
    );
});
app.post("/admin/solicitacoes/:id", async (c) => {
    authorize(c, "commercial");
    const sql = db(c),
        status = choice(body(c), "status", [
            "Aberta",
            "Em atendimento",
            "Concluída",
            "Cancelada",
        ]);
    await sql.begin(async (tx) => {
        requireRow(
            (
                await tx`UPDATE cotech.service_requests SET status=${status},updated_at=now() WHERE id=${id(c)} RETURNING id`
            )[0],
        );
        await audit(tx, c, "updated", "service_request", id(c));
    });
    return redirect(c, "/admin/solicitacoes");
});
app.get("/admin/conteudos", async (c) => {
    authorize(c, "content");
    const type = c.req.query("type") || "service";
    if (!types[type]) fail(404, "Tipo inválido.");
    const rows = await db(
        c,
    )`SELECT * FROM cotech.contents WHERE type=${type} ORDER BY sort,created_at DESC LIMIT 25 OFFSET ${(page(c) - 1) * 25}`;
    return c.html(
        layout(
            c,
            "Conteúdos",
            `<h1>Conteúdos</h1><div class="tabs">${Object.entries(types)
                .map(
                    ([key, label]) =>
                        `<a href="/admin/conteudos?type=${key}" class="${type === key ? "active" : ""}"${type === key ? ' aria-current="page"' : ""}>${label}</a>`,
                )
                .join(
                    "",
                )}</div><div class="actions" style="margin:0 0 18px"><a class="button" href="/admin/conteudos/novo?type=${type}">Adicionar conteúdo</a>${c.get("user").role === "admin" ? form(c, "/admin/conteudos/sincronizar", '<button class="secondary">Sincronizar 8 serviços oficiais, páginas legais e blog</button>', "POST", 'data-confirm="Sincronizar os 8 serviços oficiais da Cotech, Termos de Uso e 4 artigos de SEO no banco de dados?"') : ""}</div>${table(
                ["Título", "Estado", "Ações"],
                rows.map((r) => [
                    esc(r.title),
                    r.active ? "Publicado / agendado" : "Rascunho",
                    `<a href="/admin/conteudos/${r.id}/editar">Editar</a> ${form(c, "/admin/conteudos/" + r.id, '<button class="danger">Excluir</button>', "DELETE", 'data-confirm="Excluir este conteúdo?"')} `,
                ]),
            )}${pager(c, rows.length)}`,
            true,
        ),
    );
});
app.get("/admin/conteudos/novo", (c) => {
    authorize(c, "content");
    const type = c.req.query("type") || "service";
    if (!types[type]) fail(404, "Tipo inválido.");
    return c.html(contentForm(c, { type }));
});
app.get("/admin/conteudos/:id/editar", async (c) => {
    authorize(c, "content");
    return c.html(
        contentForm(
            c,
            requireRow(
                (
                    await db(c)`SELECT * FROM cotech.contents WHERE id=${id(c)}`
                )[0],
            ),
        ),
    );
});
async function saveContent(c) {
    authorize(c, "content");
    const sql = db(c),
        itemId = c.req.param("id") ? id(c) : null;
    if (c.get("method") === "DELETE") {
        await sql.begin(async (tx) => {
            requireRow(
                (
                    await tx`DELETE FROM cotech.contents WHERE id=${itemId} RETURNING id`
                )[0],
            );
            await audit(tx, c, "deleted", "content", itemId);
        });
        return redirect(c, "/admin/conteudos", "deleted");
    }
    const data = body(c),
        item = {
            type: choice(data, "type", Object.keys(types)),
            title: text(data, "title", { required: true, max: 190 }),
            slug: text(data, "slug", { required: true, max: 190 }),
            sort: integer(data, "sort", { min: 0, max: 9999 }),
            category: text(data, "category", { max: 100 }),
            summary: text(data, "summary", { max: 1000 }),
            body: text(data, "body", { max: 50000 }),
            seo_title: text(data, "seo_title"),
            meta_description: text(data, "meta_description", { max: 320 }),
            active: data.active === "1",
            authorized: data.authorized === "1",
            published_at: date(data, "published_at"),
            ends_at: date(data, "ends_at"),
            updated_at: new Date(),
        };
    if (!/^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(item.slug))
        fail(422, "Endereço inválido.");
    if (item.ends_at && item.published_at && item.ends_at <= item.published_at)
        fail(422, "A data de encerramento deve ser posterior à publicação.");
    if (item.type === "testimonial" && item.active && !item.authorized)
        fail(422, "Confirme a autorização para publicar o depoimento.");
    const image = await checkFile(c.get("form").get("image"), true);
    await sql.begin(async (tx) => {
        let saved;
        if (itemId) {
            [saved] =
                await tx`UPDATE cotech.contents SET ${tx(item)} WHERE id=${itemId} RETURNING id`;
            requireRow(saved);
        } else
            [saved] =
                await tx`INSERT INTO cotech.contents ${tx({ ...item, created_at: new Date() })} RETURNING id`;
        if (image) {
            const uuid = crypto.randomUUID();
            await tx`DELETE FROM cotech.worker_files WHERE content_id=${saved.id}`;
            await tx`INSERT INTO cotech.worker_files(id,content_id,name,mime,data) VALUES (${uuid},${saved.id},${image.name},${image.mime},${Buffer.from(await image.file.arrayBuffer())})`;
            await tx`UPDATE cotech.contents SET image=${"/storage/content/" + uuid} WHERE id=${saved.id}`;
        }
        await audit(tx, c, "saved", "content", saved.id);
    });
    return redirect(c, "/admin/conteudos?type=" + item.type);
}
app.post("/admin/conteudos/sincronizar", async (c) => {
    authorize(c, "administration");
    const sql = db(c);
    const officialServices = [
        ["contabilidade-empresarial", "Contabilidade Empresarial", "Organização contábil completa para entender os números e apoiar as decisões da sua empresa.", "Escrituração contábil, balancetes, DRE gerencial e conformidade legal completa.", "/images/cotech-abrir-empresa.jpg", 10],
        ["abertura-e-regularizacao-de-empresas", "Abertura e Regularização de Empresas", "Abertura ágil de empresas, regularização cadastral, emissão de alvarás e alterações contratuais sem burocracia.", "Legalização completa na Receita Federal, Junta Comercial e Prefeitura.", "/images/cotech-abrir-empresa.jpg", 20],
        ["fiscal-e-tributario", "Fiscal e Tributário", "Apuração rigorosa de tributos federais, estaduais e municipais, obrigações SPED e conformidade fiscal preventiva.", "Gestão fiscal e tributária com auditoria de notas, SPED e monitoramento no e-CAC.", "/images/planejamento.jpeg", 30],
        ["departamento-pessoal-rh", "Folha de Pagamento e Departamento Pessoal", "Gestão completa de folha de pagamento, admissões, rescisões, eSocial e FGTS Digital.", "Folha de pagamento, pró-labore, férias, 13º salário, rescisões e eventos de SST no eSocial.", "/images/contadores.jpeg", 40],
        ["servicos-para-pessoa-fisica", "Imposto de Renda Pessoa Física e Jurídica", "Declaração de IRPF, apuração de IRPJ/CSLL, Carnê-Leão, ganho de capital e prevenção de malha fina.", "Atendimento completo em Imposto de Renda Pessoa Física e Jurídica com segurança fiscal.", "/images/contabilidade.jpeg", 50],
        ["planejamento-tributario", "Planejamento Tributário", "Elisão fiscal 100% legal, comparativo entre regimes, Fator R, recuperação de créditos e Reforma Tributária.", "Estudo comparativo entre Simples Nacional, Lucro Presumido e Lucro Real.", "/images/planejamento.jpeg", 60],
        ["consultoria-tributaria-e-financeira", "Consultoria Financeira e Empresarial", "Gestão financeira, fluxo de caixa, DRE gerencial, precificação e consultoria estratégica.", "Consultoria financeira e empresarial para aumentar rentabilidade e previsibilidade.", "/images/planejamento.jpeg", 70],
        ["servicos-para-mei", "MEI e Simples Nacional", "Abertura, DASN-SIMEI, parcelamento de débitos, gestão do Simples Nacional e migração de MEI para ME.", "Assessoria sob medida para MEI e empresas optantes pelo Simples Nacional.", "/images/guia-abrir-cnpj.jpg", 80],
    ];
    await sql.begin(async (tx) => {
        for (const [slug, title, summary, bodyText, image, sort] of officialServices) {
            await tx`INSERT INTO cotech.contents (type,title,slug,summary,body,image,active,published_at,sort,created_at,updated_at) VALUES ('service',${title},${slug},${summary},${bodyText},${image},true,now(),${sort},now(),now()) ON CONFLICT (slug) DO UPDATE SET title=excluded.title,summary=excluded.summary,body=excluded.body,image=excluded.image,active=true,sort=excluded.sort,updated_at=now()`;
        }
        await tx`UPDATE cotech.contents SET active=false,updated_at=now() WHERE type='service' AND slug IN ('planejamento-e-gestao','consultoria-empresarial')`;
        for (const [slug, p] of Object.entries(FALLBACK_PAGES)) {
            await tx`INSERT INTO cotech.contents (type,title,slug,summary,body,seo_title,meta_description,active,published_at,sort,created_at,updated_at) VALUES ('page',${p.title},${slug},${p.summary},${p.body},${p.seo_title},${p.meta_description},true,now(),90,now(),now()) ON CONFLICT (slug) DO UPDATE SET title=excluded.title,summary=excluded.summary,body=excluded.body,active=true,updated_at=now()`;
        }
        for (const [slug, post] of Object.entries(FALLBACK_POSTS)) {
            await tx`INSERT INTO cotech.contents (type,title,slug,category,summary,body,image,seo_title,meta_description,active,published_at,sort,created_at,updated_at) VALUES ('post',${post.title},${slug},${post.category},${post.summary},${post.body},${post.image},${post.seo_title},${post.meta_description},true,now(),10,now(),now()) ON CONFLICT (slug) DO UPDATE SET title=excluded.title,category=excluded.category,summary=excluded.summary,body=excluded.body,image=excluded.image,active=true,updated_at=now()`;
        }
        await audit(tx, c, "synced_catalog", "content");
    });
    return redirect(c, "/admin/conteudos?type=service", "saved");
});
app.post("/admin/conteudos", saveContent);
app.post("/admin/conteudos/:id", saveContent);
const settingsFields = {
    name: "Nome da empresa",
    email: "E-mail de atendimento",
    whatsapp: "WhatsApp com código do país",
    phone: "Telefone",
    address: "Endereço",
    hours: "Horário de atendimento",
    hero_title: "Título principal do site",
    hero_text: "Texto principal do site",
    footer: "Texto do rodapé",
};
app.get("/admin/configuracoes", async (c) => {
    authorize(c, "administration");
    const sql = db(c),
        users =
            await sql`SELECT id,name,email,role FROM cotech.users ORDER BY id`,
        stages = await sql`SELECT * FROM cotech.lead_statuses ORDER BY sort`,
        logs =
            await sql`SELECT * FROM cotech.audit_logs ORDER BY created_at DESC LIMIT 30`,
        [pending] =
            await sql`SELECT count(*)::int total FROM cotech.worker_mail WHERE sent_at IS NULL`;
    return c.html(
        layout(
            c,
            "Configurações",
            `<h1>Configurações</h1><div class="stack">${form(
                c,
                "/admin/configuracoes",
                '<h3>Empresa e site</h3><div class="form-grid">' +
                    Object.entries(settingsFields)
                        .map(([key, label]) =>
                            input(
                                key,
                                label,
                                c.get("company")[key],
                                key === "email" ? "email" : "text",
                                ["name", "hero_title", "hero_text"].includes(
                                    key,
                                )
                                    ? "required"
                                    : "",
                            ),
                        )
                        .join("") +
                    "</div><button>Salvar configurações</button>",
                "POST",
                'class="card"',
            )}<section class="card"><h3>Equipe e permissões</h3>${table(
                ["Nome", "E-mail", "Perfil", "Acesso"],
                users.map((u) => [
                    esc(u.name),
                    esc(u.email),
                    roles[u.role],
                    form(
                        c,
                        "/admin/usuarios/" + u.id + "/senha",
                        input(
                            "password",
                            "Nova senha",
                            "",
                            "password",
                            'required minlength="12" autocomplete="new-password"',
                        ) + "<button>Redefinir senha</button>",
                    ),
                ]),
            )}<details><summary>Adicionar usuário</summary>${form(c, "/admin/usuarios", `<div class="form-grid">${input("name", "Nome", "", "text", "required")}${input("email", "E-mail", "", "email", "required")}${input("password", "Senha inicial", "", "password", 'required minlength="12" autocomplete="new-password"')}${select("role", "Perfil", roles, "attendant")}</div><button>Criar usuário</button>`)}</details></section><section class="card"><h3>Etapas do funil</h3>${stages.map((s) => `<span class="badge">${s.sort} · ${esc(s.name)}</span>`).join(" ")}${form(c, "/admin/etapas", input("name", "Nova etapa", "", "text", 'required maxlength="60"') + input("sort", "Ordem", 25, "number", 'min="0" max="100" required') + input("color", "Cor", "#6366f1", "color") + "<button>Adicionar etapa</button>")}</section><section class="card"><h3>Notificações por e-mail</h3><p>${c.env.MAILER ? "Envio configurado." : "Envio ainda não configurado. Os orçamentos ficam disponíveis no painel."}</p><p>${pending.total} notificações aguardando envio.</p></section><section class="card"><h3>Atividade recente</h3>${table(
                ["Data", "Ação", "Registro", "Usuário"],
                logs.map((l) => [
                    esc(stamp(l.created_at)),
                    esc(l.action),
                    esc(l.entity) + " #" + esc(l.entity_id),
                    esc(l.user_id || "Visitante"),
                ]),
            )}</section></div>`,
            true,
        ),
    );
});
app.post("/admin/configuracoes", async (c) => {
    authorize(c, "administration");
    const data = body(c),
        settings = {};
    for (const key of Object.keys(settingsFields))
        settings[key] =
            key === "email"
                ? email(data)
                : text(data, key, {
                      required: ["name", "hero_title", "hero_text"].includes(
                          key,
                      ),
                      max:
                          {
                              name: 100,
                              whatsapp: 25,
                              phone: 30,
                              hours: 200,
                              hero_title: 150,
                          }[key] || 500,
                  });
    if (settings.whatsapp && !/^[0-9+ ()-]{8,25}$/.test(settings.whatsapp))
        fail(422, "WhatsApp inválido.");
    await db(c).begin(async (tx) => {
        for (const [key, value] of Object.entries(settings))
            await tx`INSERT INTO cotech.settings(key,value) VALUES (${key},${value}) ON CONFLICT(key) DO UPDATE SET value=excluded.value`;
        await audit(tx, c, "updated", "settings");
    });
    return redirect(c, "/admin/configuracoes");
});
app.post("/admin/usuarios", async (c) => {
    authorize(c, "administration");
    const sql = db(c),
        data = body(c),
        user = {
            name: text(data, "name", { required: true, max: 150 }),
            email: email(data, "email", true),
            password: await passwordHash(
                text(data, "password", { required: true, min: 12, max: 1000 }),
            ),
            role: choice(data, "role", Object.keys(roles)),
            created_at: new Date(),
            updated_at: new Date(),
        };
    await sql.begin(async (tx) => {
        const [row] =
            await tx`INSERT INTO cotech.users ${tx(user)} RETURNING id`;
        await audit(tx, c, "created", "user", row.id);
    });
    return redirect(c, "/admin/configuracoes", "created");
});
app.post("/admin/usuarios/:id/senha", async (c) => {
    authorize(c, "administration");
    const sql = db(c),
        hash = await passwordHash(
            text(body(c), "password", { required: true, min: 12, max: 1000 }),
        );
    await sql.begin(async (tx) => {
        requireRow(
            (
                await tx`UPDATE cotech.users SET password=${hash},updated_at=now() WHERE id=${id(c)} RETURNING id`
            )[0],
        );
        await tx`DELETE FROM cotech.worker_sessions WHERE user_id=${id(c)}`;
        await audit(tx, c, "password_reset", "user", id(c));
    });
    return redirect(c, "/admin/configuracoes");
});
app.post("/admin/etapas", async (c) => {
    authorize(c, "administration");
    const sql = db(c),
        data = body(c),
        name = text(data, "name", { required: true, max: 60 }),
        sort = integer(data, "sort", { min: 0, max: 100 }),
        color = text(data, "color", { required: true, max: 7 });
    if (!/^#[0-9a-fA-F]{6}$/.test(color)) fail(422, "Cor inválida.");
    await sql.begin(async (tx) => {
        const [row] =
            await tx`INSERT INTO cotech.lead_statuses(name,sort,color,created_at,updated_at) VALUES (${name},${sort},${color},now(),now()) RETURNING id`;
        await audit(tx, c, "created", "stage", row.id);
    });
    return redirect(c, "/admin/configuracoes", "created");
});
app.notFound((c) =>
    c.html(
        layout(
            c,
            "Página não encontrada",
            pageHead("Esta página não foi encontrada.") +
                '<section class="section"><div class="container"><a class="button" href="/">Voltar ao início</a></div></section>',
        ),
        404,
    ),
);
export default {
    fetch: app.fetch,
    async scheduled(event, env, ctx) {
        const sql = postgres(env.HYPERDRIVE.connectionString, {
            max: 1,
            prepare: false,
            fetch_types: false,
        });
        try {
            await sql`DELETE FROM cotech.worker_sessions WHERE expires_at<now()`;
            await sql`DELETE FROM cotech.worker_limits WHERE expires_at<now()`;
            await sql`DELETE FROM cotech.worker_reset_tokens WHERE expires_at<now()`;
            if (env.MAILER) {
                const pending =
                    await sql`SELECT * FROM cotech.worker_mail WHERE sent_at IS NULL AND attempts<5 ORDER BY id LIMIT 20`;
                for (const row of pending) {
                    await sql`UPDATE cotech.worker_mail SET attempts=attempts+1 WHERE id=${row.id}`;
                    try {
                        await env.MAILER.send({
                            from: env.MAIL_FROM,
                            to: row.recipient,
                            subject: row.subject,
                            text: row.body,
                        });
                        await sql`UPDATE cotech.worker_mail SET sent_at=now() WHERE id=${row.id}`;
                    } catch {
                        console.error("Mail delivery failed", { id: row.id });
                    }
                }
            }
        } finally {
            await sql.end({ timeout: 5 });
        }
    },
};
