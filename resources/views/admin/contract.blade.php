<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Contrato de Prestação de Serviços Contábeis — {{ $customer->company ?: $customer->name }}</title>
    <style>
        body { font: 14px/1.7 "Segoe UI", system-ui, sans-serif; color: #0f172a; max-width: 820px; margin: 32px auto; padding: 0 24px 60px; background: #fff; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 14px 18px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 28px; }
        .toolbar button, .toolbar a { padding: 9px 16px; border-radius: 8px; font-weight: 600; font-size: 13px; text-decoration: none; cursor: pointer; }
        .btn-primary { background: #162238; color: #fff; border: 0; }
        .btn-back { background: #fff; color: #162238; border: 1px solid #cbd5e1; }
        h1 { font-size: 20px; text-align: center; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 24px; border-bottom: 2px solid #162238; padding-bottom: 12px; }
        h2 { font-size: 14px; text-transform: uppercase; margin: 22px 0 8px; color: #162238; }
        p { margin: 0 0 12px; text-align: justify; }
        .signatures { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 56px; text-align: center; }
        .sig-line { border-top: 1px solid #334155; padding-top: 8px; font-size: 12.5px; }
        @media print { .toolbar { display: none; } body { margin: 0; padding: 0; } }
    </style>
</head>
<body>
    <div class="toolbar">
        <a class="btn-back" href="/admin/clientes">← Voltar para Clientes</a>
        <button type="button" class="btn-primary" onclick="window.print()">Imprimir / Salvar PDF para Assinatura Digital</button>
    </div>

    <h1>Contrato de Prestação de Serviços Contábeis</h1>

    <p><strong>CONTRATADA:</strong> <strong>COTECH - CONTABILIDADE E TECNOLOGIA LTDA</strong> (nome fantasia <em>COTECHDIGITAL ASSESSORIA CONTÁBIL</em>), pessoa jurídica de direito privado inscrita no CNPJ sob o nº <strong>49.550.773/0001-30</strong>, com sede na Rua Nelson Pereira Bueno, nº 405, Vila São Francisco, Hortolândia/SP, CEP 13184-235, devidamente habilitada perante o Conselho Regional de Contabilidade (CRC).</p>

    <p><strong>CONTRATANTE:</strong> <strong>{{ $customer->company ?: $customer->name }}</strong>, representada por <strong>{{ $customer->name }}</strong>, documento fiscal (CPF/CNPJ) nº <strong>{{ $customer->document ?: '____________________________' }}</strong>, com endereço em {{ $customer->address ?: '____________________________' }} — {{ $customer->city ?: '________________' }}, telefone {{ $customer->phone }}, e-mail {{ $customer->email ?: '____________________________' }}.</p>

    <h2>Cláusula 1ª — Do Objeto</h2>
    <p>O presente contrato tem por objeto a prestação de serviços profissionais de contabilidade empresarial, escrituração fiscal e tributária, apuração de tributos, elaboração de obrigações acessórias e, quando contratado, processamento de folha de pagamento e departamento pessoal, em conformidade com as Normas Brasileiras de Contabilidade e Resoluções do Conselho Federal de Contabilidade (CFC).</p>

    <h2>Cláusula 2ª — Das Obrigações da Contratada</h2>
    <p>A CONTRATADA compromete-se a executar os serviços com rigor técnico, observar a NBC PG 01 (Código de Ética Profissional do Contador), disponibilizar guias e demonstrativos no Portal do Cliente em tempo hábil e manter sigilo absoluto sobre toda documentação recebida.</p>

    <h2>Cláusula 3ª — Das Obrigações da Contratante</h2>
    <p>A CONTRATANTE obriga-se a fornecer mensalmente, até o 5º dia útil, toda documentação fiscal, financeira, extratos bancários e movimentações de pessoal de forma idônea e tempestiva, responsabilizando-se pela veracidade das informações prestadas.</p>

    <h2>Cláusula 4ª — Da Proteção de Dados (LGPD)</h2>
    <p>As partes comprometem-se a cumprir integralmente a Lei Geral de Proteção de Dados Pessoais (Lei nº 13.709/2018), tratando dados pessoais estritamente para cumprimento de obrigações legais, fiscais, trabalhistas e execução deste contrato. Canal do Encarregado (DPO): <strong>privacidade@cotechcontabilidade.com.br</strong>.</p>

    <h2>Cláusula 5ª — Dos Honorários e Vigência</h2>
    <p>Pelos serviços descritos, a CONTRATANTE pagará os honorários mensais acordados na proposta comercial vinculada a este instrumento. Este contrato vigora por prazo indeterminado, podendo ser rescindido por qualquer das partes mediante aviso prévio formal de 30 (trinta) dias.</p>

    <h2>Cláusula 6ª — Do Foro</h2>
    <p>Fica eleito o Foro da Comarca de Hortolândia/SP para dirimir quaisquer dúvidas oriundas deste contrato.</p>

    <p style="margin-top:28px;text-align:right">Hortolândia/SP, {{ now()->format('d/m/Y') }}.</p>

    <div class="signatures">
        <div class="sig-line">
            <strong>COTECH - CONTABILIDADE E TECNOLOGIA LTDA</strong><br>
            CNPJ: 49.550.773/0001-30<br>
            CONTRATADA
        </div>
        <div class="sig-line">
            <strong>{{ $customer->company ?: $customer->name }}</strong><br>
            CPF/CNPJ: {{ $customer->document ?: '____________________' }}<br>
            CONTRATANTE
        </div>
    </div>
</body>
</html>
