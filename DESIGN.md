# Design — Prumo (direção Figma Make)

## Direção

A interface do portal segue o protótipo publicado no Figma Make: fundo preto, tipografia editorial e azul como único acento forte. A leitura é conduzida por rótulos curtos em caixa alta, títulos grandes em Manrope e texto corrido em DM Sans. O conteúdo institucional das cinco dobras permanece; apenas a linguagem visual mudou.

Contrato: `includes/header.php`, comentário de abertura do `<body>`.

## Referência preservada

`index.html`, `package.json`, `vite.config.js` e `figma/` permanecem integralmente como registro do scaffold original. O CSS abaixo é uma tradução dos tokens e componentes da prévia pública do Figma para o portal PHP.

## Paleta

| Papel | Hex | Uso |
| --- | --- | --- |
| Ink | `#050505` | Fundo das páginas. |
| Azul | `#0788ff` | Títulos em destaque, links, rótulos e botões. |
| Ciano | `#07bcff` | Início do gradiente dos botões e detalhes. |
| Soft white | `#f7f9fc` | Texto principal. |
| Muted | `#9ca5b2` | Texto secundário e rótulos. |
| Line | `#ffffff1f` | Bordas e separadores. |

O fundo recebe um brilho radial `radial-gradient(circle at 82% 16%, #008bff1c, transparent 26rem)`. Não há sombras coloridas além do brilho dos botões primários.

## Tipografia

- Display: **Manrope** (500–800), tracking negativo, sem caixa alta nos títulos.
- Texto: **DM Sans** (400–600), medida máxima de 70ch.
- Fallback: Segoe UI / Arial. Fontes carregadas do Google Fonts com `preconnect`.

## Componentes

- **Eyebrow:** barra gradiente ciano→azul seguida de rótulo em caixa alta.
- **Hero:** título em duas linhas, com a segunda em azul; CTA em gradiente e link de texto sublinhado.
- **Emblema circular:** logo dentro de círculo com duas órbitas e rótulo flutuante.
- **Rótulos de seção:** pequenos, azuis, com espaçamento amplo.
- **Cards de ações:** mesma estrutura nas quatro páginas — ilustração escura, título Manrope, resumo e link "Como ajuda". A variante compacta repete os mesmos dados.
- **Cards de persona:** líder e suplente com retrato placeholder, nome, perfil e link para `personas.php#slug`; os demais integrantes aparecem apenas pelo nome em lista simples.
- **Linha do tempo:** lista numerada em azul, separada por linhas finas.
- **Formulário:** campos escuros com borda fina, foco azul e mensagens de erro por campo.
- **Rodapé:** bloco de CTA com moldura azul, nota em pílula e grade institucional abaixo.

## Movimento

Uma única entrada de painéis com `IntersectionObserver`, curva `cubic-bezier(.16, 1, .3, 1)`. Sem JavaScript, todo o conteúdo permanece visível. `prefers-reduced-motion` desliga transições e rolagem suave.

## Responsividade

- Acima de 1180px: quatro ações por linha e dois cards de destaque da equipe.
- 1180–900px: ações em duas colunas; equipe mantém dois cards.
- Abaixo de 900px: menu em botão, dobras em coluna única, emblema centralizado.
- Abaixo de 620px: cards em coluna única, tipografia e espaçamento reduzidos.

## Estado dos assets

- `img/prumo.logo.jpeg`: asset preexistente fornecido pelo usuário.
- `img/equipe-ifsp.svg`, `img/acao-*.svg`, `img/persona-*.svg`, `img/mapa-ifsp.svg`, `img/favicon.svg`: ilustrações vetoriais autoradas neste projeto, recoloridas para a paleta Figma e marcadas como placeholder onde simulam fotos.

## Julgamento das alternativas

A direção do Figma venceu porque o pedido explícito foi preservar a interface e o design do protótipo. A linguagem anterior de azulejo foi descartada por entrar em conflito com a identidade escura já aprovada no Figma Make. Nenhum conteúdo institucional foi inventado para preencher a mudança visual.

## Pendências de conteúdo

Substituir ilustrações placeholder por fotos reais e preencher a formação dos integrantes. O formulário opera apenas como demonstração visual, sem envio ou armazenamento. Nenhuma pendência é resolvida com conteúdo inventado.
