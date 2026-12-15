<?php
/**
 * Conteúdo editável da interface.
 * Conteúdo final da interface: ações, equipe e dados do campus.
 */

if (!defined('PRUMO_ENDERECO')) define('PRUMO_ENDERECO', 'Av. Salgado Filho, 3501 — Vila Rio de Janeiro — Guarulhos/SP — CEP 07115-000');
if (!defined('PRUMO_TELEFONE')) define('PRUMO_TELEFONE', '(11) 2304-4250');
if (!defined('PRUMO_MAPS_URL')) define('PRUMO_MAPS_URL', 'https://www.google.com/maps/search/?api=1&query=' . urlencode('IFSP Campus Guarulhos Av. Salgado Filho 3501 Guarulhos'));
if (!defined('PRUMO_IFSP_URL')) define('PRUMO_IFSP_URL', 'https://gru.ifsp.edu.br/');

$acoes = [
    [
        'id'          => 'consultoria',
        'titulo'      => 'Consultoria',
        'resumo'      => 'Diagnóstico financeiro e orientação estratégica para organizar o negócio.',
        'imagem'      => 'img/acao-consultoria.svg',
        'ajuda'       => 'Leitura das receitas, custos e do caixa, com apoio na priorização de decisões e na construção de um plano de ação simples.',
        'entregas'    => ['Diagnóstico financeiro', 'Plano de ação priorizado', 'Acompanhamento das decisões'],
    ],
    [
        'id'          => 'capacitacao',
        'titulo'      => 'Capacitação',
        'resumo'      => 'Oficinas e materiais que tornam a gestão financeira acessível na prática.',
        'imagem'      => 'img/acao-capacitacao.svg',
        'ajuda'       => 'Formação em linguagem simples para que a equipe do negócio registre, interprete e use suas próprias informações financeiras.',
        'entregas'    => ['Oficinas temáticas', 'Modelos de planilhas', 'Material de apoio'],
    ],
    [
        'id'          => 'prestacao-servico',
        'titulo'      => 'Prestação de Serviço',
        'resumo'      => 'Execução de serviços técnicos de gestão e controle sob demanda.',
        'imagem'      => 'img/acao-prestacao-servico.svg',
        'ajuda'       => 'Apoio operacional em atividades como organização de registros, consolidação de informações e montagem de rotinas de controle.',
        'entregas'    => ['Organização de registros', 'Rotinas de controle', 'Relatórios de acompanhamento'],
    ],
    [
        'id'          => 'projetos-engenharia',
        'titulo'      => 'Projetos de Engenharia',
        'resumo'      => 'Soluções de engenharia aplicadas à gestão e ao crescimento do negócio.',
        'imagem'      => 'img/acao-projetos-engenharia.svg',
        'ajuda'       => 'Desenvolvimento de projetos que conectam processo, dados e tecnologia às necessidades reais dos pequenos negócios e parceiros.',
        'entregas'    => ['Leitura de processos', 'Protótipos e soluções', 'Documentação técnica'],
    ],
];

$equipe = [
    [
        'slug' => 'joao-pedro', 'nome' => 'João Pedro Denardi Arce', 'perfil' => 'Líder da equipe', 'cargo' => 'Gestor de Projetos e Articulação Institucional',
        'destaque' => true, 'foto' => 'img/persona-joao.jpg',
        'resumo' => 'Sou estudante do IFSP Campus Guarulhos com interesse em gestão estratégica, liderança de equipes e desenvolvimento de projetos de impacto local. No projeto da startup, atuo na coordenação geral das atividades, no alinhamento entre os integrantes e na interlocução direta com a instituição e os pequenos empreendedores atendidos.',
        'formacao' => 'Graduando no Instituto Federal de São Paulo (IFSP) — Campus Guarulhos.',
        'habilidades' => explode('|', 'Liderança de equipes, gestão ágil (Scrum) e planejamento estratégico.|Comunicação institucional e relacionamento com clientes e demandantes.|Diagnóstico organizacional e estruturação de planos de ação.|Análise de viabilidade e acompanhamento de metas e entregas.'),
        'responsabilidades' => explode('|', 'Coordenar a atuação da startup, distribuir demandas e acompanhar o cronograma das entregas.|Representar a Prumo na relação com o IFSP Campus Guarulhos e com os parceiros externos.|Validar os diagnósticos e planos de orientação financeira antes da entrega final.|Conduzir reuniões de alinhamento e garantir a qualidade das ações de extensão.'),
        'ferramentas' => explode('|', 'Trello / Notion (quadros Kanban)|Office / Google Workspace|Scrum|Canvas de modelagem de negócios'),
        'objetivo' => 'Garantir que a Prumo atue com organização, excelência e proximidade, conectando o conhecimento acadêmico às necessidades reais dos pequenos negócios da região.',
    ],
    [
        'slug' => 'bruno-pessoa', 'nome' => 'Bruno de Almeida Pessoa', 'perfil' => 'Suplente', 'cargo' => 'Administrador e Modelador de Banco de Dados',
        'destaque' => true, 'foto' => 'img/persona-bruno.jpg',
        'resumo' => 'Sou estudante de Análise e Desenvolvimento de Sistemas (ADS) no IFSP Campus Guarulhos com foco em modelagem, estruturação e gerenciamento de bancos de dados relacionais. No projeto da startup, atuo garantindo a integridade, organização e segurança das informações coletadas, estruturando os bancos de dados que sustentam o portal, os registros dos atendimentos e os diagnósticos financeiros dos empreendedores.',
        'formacao' => 'Tecnologia em Análise e Desenvolvimento de Sistemas (em andamento) — IFSP Campus Guarulhos.',
        'habilidades' => explode('|', 'Modelagem de dados (conceitual, lógica e física — MER/DER).|Criação e administração de bancos de dados relacionais (MySQL / MariaDB).|Escrita e otimização de consultas SQL, triggers e procedimentos armazenados.|Organização, normalização e integridade de registros financeiros e cadastrais.'),
        'responsabilidades' => explode('|', 'Projetar, criar e manter o banco de dados oficial da Prumo, incluindo o armazenamento dos contatos do "Fale Conosco" e registros das ações.|Garantir a padronização, segurança e confiabilidade dos dados coletados nos atendimentos.|Estruturar consultas e relatórios de dados que servem de base para as orientações financeiras da equipe.|Atuar como suplente na coordenação das entregas, apoiando o líder na organização das demandas e na validação técnica.'),
        'ferramentas' => explode('|', 'MySQL e MariaDB|phpMyAdmin e MySQL Workbench|SQL|brModelo / Draw.io|Git/GitHub'),
        'objetivo' => 'Garantir que toda a base de informações da Prumo esteja bem estruturada, segura e organizada, permitindo que os dados dos empreendedores e dos atendimentos sejam armazenados e consultados com precisão e agilidade.',
    ],
    [
        'slug' => 'vitoria-antonio', 'nome' => 'Vitoria Rocha Antônio', 'perfil' => 'Desenvolvedora Full Stack', 'cargo' => 'Desenvolvedora Full Stack',
        'destaque' => false, 'foto' => 'img/persona-vitoria.svg',
        'resumo' => 'Sou estudante de Análise e Desenvolvimento de Sistemas no IFSP e tenho interesse em desenvolvimento de software e criação de soluções tecnológicas. Possuo maior afinidade com o desenvolvimento Front-end, especialmente na construção de interfaces e elementos visuais, mas também busco aprimorar meus conhecimentos em Back-end, bancos de dados e segurança da informação. Na Prumo, pretendo contribuir para o desenvolvimento de um sistema que facilite a gestão financeira de pequenos negócios, tornando o acompanhamento das informações mais organizado, acessível e eficiente.',
        'formacao' => 'Tecnologia em Análise e Desenvolvimento de Sistemas (em andamento) — IFSP Campus Guarulhos.',
        'habilidades' => explode('|', 'Desenvolvimento de interfaces com HTML, CSS e JavaScript.|Lógica de programação com C.|Noções de banco de dados e SQL com MySQL.|Versionamento de código com Git e GitHub.|Organização e acompanhamento de processos.|Pesquisa independente e resolução de problemas.'),
        'responsabilidades' => explode('|', 'Contribuir para o desenvolvimento das interfaces e funcionalidades do sistema da Prumo.|Realizar testes e identificar possíveis falhas na aplicação.|Colaborar com o planejamento e acompanhamento das etapas de desenvolvimento.|Contribuir para a segurança e confiabilidade das informações financeiras armazenadas.|Pesquisar e propor soluções tecnológicas que facilitem a utilização do sistema pelos pequenos empreendedores.'),
        'ferramentas' => explode('|', 'HTML, CSS e JavaScript|Linguagem C|MySQL|Git e GitHub|Figma|OpenCode e DeepSeek'),
        'objetivo' => 'Contribuir para a criação de uma ferramenta funcional, segura e acessível, que auxilie pequenos empreendedores na organização e gestão financeira de seus negócios, promovendo o uso da tecnologia como instrumento de desenvolvimento econômico e social.',
    ],
    [
        'slug' => 'isabelly-costa', 'nome' => 'Isabelly Cambaia Rodrigues Costa', 'perfil' => 'Capacitação e atendimento', 'cargo' => 'Especialista em Capacitação, Conteúdo e Atendimento ao Empreendedor',
        'destaque' => false, 'foto' => 'img/persona-isabelly.svg',
        'resumo' => 'Sou estudante do IFSP Campus Guarulhos com grande interesse em comunicação e desenvolvimento de pequenos negócios. No projeto da startup, atuo no planejamento das oficinas de capacitação, na elaboração de conteúdos práticos e no acolhimento inicial dos demandantes.',
        'formacao' => 'Graduanda no Instituto Federal de São Paulo (IFSP) — Campus Guarulhos.',
        'habilidades' => explode('|', 'Estruturação de trilhas de aprendizagem, workshops e oficinas práticas.|Redação clara e adaptação de linguagem técnica para o dia a dia do comerciante.|Levantamento de requisitos e escuta ativa das dores dos empreendedores.|Organização de documentação e registros das ações de extensão.'),
        'responsabilidades' => explode('|', 'Elaborar o roteiro e os conteúdos das oficinas de capacitação em gestão financeira básica.|Realizar o primeiro contato e o mapeamento das necessidades dos pequenos negócios interessados.|Documentar os estudos de caso, relatórios de impacto e resultados das consultorias.|Apoiar a comunicação institucional e a divulgação das ações da Prumo.'),
        'ferramentas' => explode('|', 'Google Workspace / Microsoft Office|Ferramentas de pesquisa e coleta de feedback|Plataformas de apresentação e ensino colaborativo'),
        'objetivo' => 'Capacitar os empreendedores locais com autonomia e clareza, traduzindo conceitos financeiros em hábitos práticos que fortaleçam a saúde dos seus negócios.',
    ],
    [
        'slug' => 'dennis-bezerra', 'nome' => 'Dennis Regis Bezerra', 'perfil' => 'Processos, dados e engenharia', 'cargo' => 'Analista de Processos, Dados e Engenharia de Soluções',
        'destaque' => false, 'foto' => 'img/persona-dennis.jpg',
        'resumo' => 'Sou estudante do IFSP Campus Guarulhos com interesse em análise de processos, modelagem de sistemas e otimização operacional. No projeto da startup, atuo no mapeamento das rotinas financeiras dos clientes, na estruturação de regras de negócio e no desenvolvimento de soluções técnicas para controle e automação.',
        'formacao' => 'Graduando no Instituto Federal de São Paulo (IFSP) — Campus Guarulhos.',
        'habilidades' => explode('|', 'Mapeamento e otimização de processos administrativos e financeiros.|Análise de requisitos, lógica de programação e regras de negócio.|Estruturação de indicadores de desempenho (KPIs) e controle de fluxo de caixa.|Apoio nos testes e validação de sistemas e fluxos operacionais.'),
        'responsabilidades' => explode('|', 'Mapear os processos financeiros atuais dos demandantes para identificar gargalos e desperdícios.|Estruturar os modelos de diagnóstico utilizados nas ações de consultoria e prestação de serviço.|Colaborar no desenvolvimento técnico, testes e validação das funcionalidades do portal.|Apoiar a elaboração de projetos de engenharia voltados à organização e escalabilidade dos negócios.'),
        'ferramentas' => explode('|', 'BPMN / Draw.io|Planilhas financeiras avançadas e modelagem de indicadores|SQL, PHP e C'),
        'objetivo' => 'Estruturar processos eficientes e confiáveis para que os pequenos empreendedores tenham controle total sobre suas operações e consigam crescer de forma sustentável.',
    ],
];

/**
 * Renderiza os cards de ações. $variante = 'completo' | 'compacto'.
 */
function renderizar_acoes(array $acoes, string $variante = 'completo'): void
{
    $classe = $variante === 'compacto' ? 'acao-card acao-card--compacto' : 'acao-card';
    echo '<ul class="acoes-grade" data-variante="' . htmlspecialchars($variante, ENT_QUOTES, 'UTF-8') . '">';
    foreach ($acoes as $acao) {
        echo '<li class="' . $classe . '">';
        echo '<a class="acao-card__link" href="quem-somos.php#' . htmlspecialchars($acao['id'], ENT_QUOTES, 'UTF-8') . '">';
        echo '<span class="acao-card__imagem"><img src="' . htmlspecialchars($acao['imagem'], ENT_QUOTES, 'UTF-8') . '" alt="Ilustração da ação ' . htmlspecialchars($acao['titulo'], ENT_QUOTES, 'UTF-8') . '" loading="lazy" width="320" height="220"></span>';
        echo '<span class="acao-card__corpo">';
        echo '<span class="acao-card__titulo">' . htmlspecialchars($acao['titulo'], ENT_QUOTES, 'UTF-8') . '</span>';
        echo '<span class="acao-card__texto">' . htmlspecialchars($acao['resumo'], ENT_QUOTES, 'UTF-8') . '</span>';
        echo '<span class="acao-card__acao" aria-hidden="true">Como ajuda <span>→</span></span>';
        echo '</span></a></li>';
    }
    echo '</ul>';
}

function foto_equipe(): void
{
    echo '<figure class="equipe-foto reveal"><img src="img/equipe-grupo.jpg" alt="Integrantes da equipe Prumo reunidos em frente a um mural" loading="lazy" width="1600" height="1200"><figcaption>Integrantes da equipe Prumo</figcaption></figure>';
}
