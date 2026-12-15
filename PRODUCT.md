# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

HTML semântico, CSS, JavaScript e PHP — definidos pelo solicitante. Sem framework. Escopo atual: somente interface, sem banco de dados nem envio de mensagens.

## Users

- **Empreendedores de pequenos negócios da região de Guarulhos:** precisam entender o que a Prumo oferece e como solicitar apoio.
- **Demandantes institucionais e comunidade acadêmica do IFSP Campus Guarulhos:** precisam conhecer a startup, suas ações e a equipe.
- **Equipe da Prumo:** precisa de uma interface de contato coerente com o restante do portal; o recebimento de mensagens ficará para uma etapa futura.

## Product Purpose

Portal institucional da startup Prumo: apresentar a identidade, as ações de extensão, a equipe e os canais de contato. Sucesso = o visitante entende em poucos segundos o que a Prumo faz, encontra a ação que procura e visualiza a interface de contato. Nesta etapa, o objetivo é a apresentação — não o registro de solicitações.

## Positioning

A Prumo aproxima a consultoria financeira da realidade das pequenas empresas, combinando gestão financeira, engenharia e curricularização da extensão do IFSP Campus Guarulhos. O diferencial é ser uma startup de extensão acessível, técnica e próxima — não uma consultoria distante.

## Operating Context

- Quatro páginas: início, "Quem somos", "Personas" e "Contatos e fale conosco".
- A página inicial tem cinco dobras obrigatórias: foto da equipe no IFSP, missão/visão/valores, cards das quatro ações, cards da equipe e localização.
- Os mesmos cards das quatro ações — Consultoria, Capacitação, Prestação de Serviço e Projetos de Engenharia — aparecem em todas as páginas e linkam para as explicações em "Quem somos".
- Formulário de contato com Nome, E-mail da pessoa, Assunto e Conteúdo, em modo demonstração: valida no navegador e não envia nem armazena mensagens.
- Endereço institucional: IFSP Campus Guarulhos.

## Capabilities and Constraints

- Layout livre, mas responsivo e com HTML semântico.
- PHP disponível para reutilização de cabeçalho, rodapé e conteúdo; nenhum serviço de banco ou e-mail é necessário nesta etapa.
- **Open decision:** nomes da equipe foram confirmados. João Pedro Denardi Arce aparece como Líder e Bruno de Almeida Pessoa como Suplente, ambos em destaque; Isabelly Cambaia Rodrigues Costa, Vitoria Rocha Antônio e Dennis Regis Bezerra aparecem apenas pelo nome. Fotos e formação/perfis detalhados (atividade 1.3.1) seguem como placeholders editáveis.
- **Open decision:** foto real da equipe no IFSP não foi fornecida. A primeira dobra usa um placeholder identificado.
- **Escopo atual:** envio de mensagens, banco e e-mail do ScrumMaster ficam para uma etapa futura; a interface já está preparada para receber essa integração.
- Nenhum conteúdo comercial, preço, métrica ou depoimento foi fornecido; não devem ser inventados como fatos.

## Brand Commitments

- Nome: **Prumo — Consultoria e Gestão Financeira**.
- Assinatura: **Clareza financeira. Direção para crescer.**
- Missão, visão, valores e posicionamento devem usar a redação aprovada em `docs/01-identidade/`.
- Logo disponível em `img/prumo.logo.jpeg`.
- Identificação institucional obrigatória: IFSP Campus Guarulhos e projeto de curricularização de extensão.

## Evidence on Hand

- Documentação-base em `docs/` (identidade, justificativa, objetivos, metodologia, público-alvo, metas, cronograma, recursos, avaliação).
- Logo em `img/prumo.logo.jpeg`.
- Textos institucionais prontos para reuso integral.
- Ausências a não fabricar: fotos reais, formação/perfis detalhados da equipe e dados de contato do IFSP além do endereço já conferido.

## Product Principles

1. **Clareza antes de ornamentação:** informação legível e acionável em primeiro lugar.
2. **Acessibilidade como função:** linguagem simples, contraste, responsividade e navegação por teclado.
3. **Extensão com propósito:** cada ação mostrada precisa explicar como ajuda o demandante.
4. **Honestidade de material:** placeholders são identificados como tal, nunca apresentados como pessoas ou fotos reais.
5. **Um único ponto de edição:** dados de equipe e configurações ficam centralizados para substituição rápida.

## Accessibility & Inclusion

Requisitos explícitos: design responsivo, semântica HTML e uso de HTML/CSS/JS. O portal deve funcionar em desktop e celular, com foco visível, alternativas textuais para imagens e formulário utilizável por teclado.
