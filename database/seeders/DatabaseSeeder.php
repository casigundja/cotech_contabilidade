<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\LeadStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach ([['Novo',10,'#4263eb',null],['Em contato',20,'#0c8599',null],['Proposta enviada',30,'#e67700',null],['Ganho',90,'#2b8a3e','won'],['Perdido',100,'#c92a2a','lost']] as [$name,$sort,$color,$outcome]) {
            LeadStatus::firstOrCreate(['name'=>$name],compact('sort','color','outcome'));
        }
        foreach ([
            'name'=>'Cotech',
            'hero_title'=>'O próximo passo do seu negócio começa aqui.',
            'hero_text'=>'Transformamos números em direção. Contabilidade e consultoria próximas de você, com foco no que o seu negócio precisa para avançar.',
            'footer'=>'Conhecimento, proximidade e soluções para transformar o futuro do seu negócio.',
        ] as $key=>$value) DB::table('settings')->insertOrIgnore(compact('key','value'));
        $items = [
            ['service','Contabilidade Empresarial','contabilidade-empresarial','Organização contábil completa para entender os números e apoiar as decisões da sua empresa.','Acompanhamos a organização das informações contábeis do seu negócio, ajudando você a compreender resultados e manter uma visão clara da operação. Converse com a equipe para definirmos o escopo adequado à sua empresa.','/images/cotech-abrir-empresa.jpg'],
            ['service','Abertura e Regularização de Empresas','abertura-e-regularizacao-de-empresas','Abertura ágil de empresas, regularização cadastral, emissão de alvarás e alterações contratuais sem burocracia.','Cuidamos de todas as etapas burocráticas para formalizar ou regularizar o seu negócio junto aos órgãos públicos (Receita Federal, Junta Comercial, Prefeitura e órgãos de classe). Realizamos desde a consulta de viabilidade de endereço e nome empresarial até a obtenção de alvarás, licenças e regularização de pendências cadastrais ou fiscais. Conte com a orientação da Cotech para iniciar suas atividades com segurança jurídica e no melhor regime tributário.','/images/cotech-abrir-empresa.jpg'],
            ['service','Fiscal e Tributário','fiscal-e-tributario','Apuração rigorosa de tributos federais, estaduais e municipais, obrigações SPED e conformidade fiscal preventiva.','Cuidamos da apuração mensal de impostos, conferência de notas fiscais (NCM, CFOP, CST), entrega de declarações SPED/e-CAC e prevenção de autuações fiscais.','/images/planejamento.jpeg'],
            ['service','Folha de Pagamento e Departamento Pessoal','departamento-pessoal-rh','Gestão completa de folha de pagamento, admissões, rescisões, eSocial e cumprimento rigoroso das rotinas trabalhistas.','Tenha tranquilidade na gestão da sua equipe. Cuidamos de todo o processamento de folha de pagamento, cálculo de férias, 13º salário, rescisões, benefícios e pró-labore dos sócios. Mantemos sua empresa em total conformidade com o eSocial, FGTS Digital e a legislação trabalhista vigente, evitando passivos e garantindo uma relação saudável com seus colaboradores.','/images/contadores.jpeg'],
            ['service','Imposto de Renda Pessoa Física e Jurídica','servicos-para-pessoa-fisica','Declaração de Imposto de Renda (IRPF e IRPJ), regularização de CPF, ganho de capital e Carnê-Leão para autônomos.','Suporte especializado para cuidar do seu patrimônio pessoal e empresarial. Elaboramos e transmitimos sua Declaração de IRPF e apurações de IRPJ com foco na dedução correta e prevenção de malha fina.','/images/contabilidade.jpeg'],
            ['service','Planejamento Tributário','planejamento-tributario','Elisão fiscal 100% legal, comparativo entre regimes, Fator R, recuperação de créditos e Reforma Tributária.','Analisamos o faturamento, a folha e a estrutura operacional da sua empresa para escolher o regime mais econômico (Simples Nacional, Lucro Presumido ou Lucro Real) e reduzir legalmente a carga de impostos.','/images/planejamento.jpeg'],
            ['service','Consultoria Financeira e Empresarial','consultoria-tributaria-e-financeira','Gestão financeira, fluxo de caixa, DRE gerencial, precificação e consultoria estratégica para o seu crescimento.','Transforme seus números em decisões estratégicas. Apoiamos a estruturação de fluxo de caixa, precificação de serviços e produtos, indicadores gerenciais e plano de ação para potencializar a rentabilidade do seu negócio.','/images/planejamento.jpeg'],
            ['service','MEI e Simples Nacional','servicos-para-mei','Abertura, regularização do DASN-SIMEI, parcelamento de débitos, gestão do Simples Nacional e migração de MEI para ME.','Atendimento sob medida para o Microempreendedor Individual (MEI) e empresas do Simples Nacional. Apoiamos abertura, emissão de guias DAS, declaração anual, parcelamento de pendências e transição planejada de MEI para Microempresa (ME).','/images/guia-abrir-cnpj.jpg'],
            ['service','Abertura de CNPJ','abertura-de-cnpj','Abra seu CNPJ com rapidez, suporte contábil completo e escolha do enquadramento tributário mais econômico.','Tenha o seu CNPJ ativo com agilidade e total conformidade. Analisamos detalhadamente a sua atividade (CNAE) para enquadrar sua empresa no modelo societário mais vantajoso (SLU, LTDA ou Empresário Individual) e na melhor tributação (Simples Nacional, Lucro Presumido ou Lucro Real). Nossa equipe acompanha todo o processo até a liberação para emissão de notas fiscais.','/images/guia-abrir-cnpj.jpg'],
            ['team','Fernando Kiosa','fernando-kiosa','CEO','','/images/fernando.png'],
            ['team','Francisco Calombe','francisco-calombe','Sócio','','/images/francisco.jpg'],
            ['faq','Como solicitar uma proposta?','como-solicitar-proposta','','Preencha o formulário com seus dados e uma breve descrição do que precisa. Nossa equipe analisará a solicitação e entrará em contato pelo canal escolhido.',null],
            ['faq','Posso enviar documentos para avaliação?','enviar-documentos','','Sim. O formulário aceita até cinco arquivos de imagem ou PDF, com tamanho máximo de 5 MB por arquivo. Envie somente documentos necessários à sua solicitação.',null],
            ['faq','Ainda não sei qual serviço preciso. Como começar?','como-comecar','','Selecione “Preciso de orientação” no formulário e conte um pouco sobre seu negócio. A primeira conversa nos ajuda a entender como podemos apoiar você.',null],
            ['post','Mais clareza para as decisões do seu negócio','clareza-nas-decisoes','Organizar informações é o primeiro passo para planejar com confiança.','Uma visão organizada das receitas, despesas e compromissos ajuda a compreender o momento do negócio. Reserve uma rotina para revisar as informações, acompanhar o que mudou e registrar as principais decisões. A equipe da Cotech pode ajudar você a organizar esse processo de acordo com a realidade da sua empresa.','/images/contabilidade.jpeg'],
            ['post','Planejar é preparar o próximo passo','preparar-o-proximo-passo','Metas claras ajudam a transformar intenções em ações acompanháveis.','Comece identificando as prioridades do seu negócio. Para cada objetivo, registre as ações necessárias, os responsáveis e uma data de acompanhamento. Revise o plano regularmente e ajuste o caminho conforme aprende com a operação.','/images/planejamento.jpeg'],
            ['post','Uma parceria que começa pela escuta','parceria-pela-escuta','Entender o contexto faz parte de construir uma boa solução.','Antes de definir um plano de trabalho, é preciso conhecer a empresa, as pessoas e os desafios que elas enfrentam. Na Cotech, a conversa inicial é um espaço para apresentar necessidades, esclarecer expectativas e construir uma proposta adequada.','/images/contadores.jpeg'],
            ['page','Privacidade e uso de dados','privacidade','Como tratamos as informações enviadas pelo site conforme a LGPD (Lei 13.709/2018).',"Usamos os dados enviados no formulário para analisar e atender sua solicitação, entrar em contato e acompanhar o relacionamento comercial.\n\nPodemos receber nome, telefone, e-mail, dados da empresa, cidade, mensagem e os anexos que você decidir enviar. Também registramos a origem da visita e o consentimento associado à solicitação.\n\nOs anexos ficam em armazenamento privado, acessíveis somente à equipe autorizada. O site utiliza cookies estritamente necessários ao funcionamento das sessões, formulários e segurança (proteção CSRF).\n\nDireitos do Titular (LGPD, art. 18): para solicitar confirmação de tratamento, acesso, correção, portabilidade ou eliminação dos seus dados pessoais, entre em contato pelo formulário do site (/orcamento) indicando 'Solicitação LGPD' na mensagem. Não envie documentos ou dados sensíveis desnecessários ao atendimento.",null],
            ['page','Termos de Uso e Responsabilidade Técnica','termos-de-uso','Condições de uso da plataforma, simuladores contábeis e limites de responsabilidade conforme normas do CFC.',"1. Caráter informativo dos simuladores: todas as calculadoras, simuladores tributários, consultores de CNAE e diagnósticos exibidos neste site têm finalidade estritamente informativa e educativa. Os valores apresentados são estimativas baseadas na legislação vigente e não substituem a análise individualizada nem o parecer formal de um contador habilitado.\n\n2. Relação profissional e contrato: a navegação no site ou o envio de solicitação de proposta não constitui vínculo de responsabilidade técnica contábil. A assunção de responsabilidade técnica perante o CRC, Receita Federal, Estados e Municípios ocorre exclusivamente após a assinatura do Contrato de Prestação de Serviços Contábeis (conforme Resolução CFC).\n\n3. Ética profissional: a Cotech Contabilidade atua em estrita observância à NBC PG 01 (Código de Ética Profissional do Contador), prezando pelo sigilo, transparência e conformidade legal.\n\n4. Proteção de dados: o tratamento de dados pessoais segue a Lei Geral de Proteção de Dados (Lei nº 13.709/2018), conforme detalhado na nossa Política de Privacidade.",null],
        ];
        foreach ($items as $sort=>[$type,$title,$slug,$summary,$body,$image]) {
            Content::firstOrCreate(['slug'=>$slug],compact('type','title','summary','body','image','sort')+['active'=>true,'published_at'=>now()]);
        }
        Cache::forget('company');
    }
}
