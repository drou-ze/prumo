# Prumo — Consultoria e Gestão Financeira

> **Clareza financeira. Direção para crescer.**

A **Prumo** é uma startup de extensão do IFSP Campus Guarulhos voltada a fortalecer pequenos negócios por meio de consultoria financeira, capacitação, prestação de serviços e projetos de engenharia.

![Logo da Prumo](img/prumo.logo.jpeg)

---

## Portal

| Arquivo | Finalidade |
| --- | --- |
| `index.php` | Página inicial com as cinco dobras: equipe no IFSP, missão/visão/valores, ações, equipe e localização. |
| `quem-somos.php` | História da startup, curricularização de extensão e detalhamento das quatro ações. |
| `personas.php` | Líder e suplente com perfis; demais integrantes apenas com o nome. |
| `contato.php` | Formulário de contato (Nome, E-mail da pessoa, Assunto e Conteúdo) em modo demonstração. |

> Esta é uma versão **somente de interface**: não há banco de dados, envio de e-mail nem armazenamento de mensagens. O formulário valida os campos no navegador e exibe um aviso de demonstração.

> O visual segue o protótipo do Figma Make — fundo preto, azul/ciano e tipografia Manrope/DM Sans. Veja `DESIGN.md`.

### Estrutura de apoio

```
PRUMO/
├── css/style.css          # sistema visual Figma: preto, azul/ciano e tipografia Manrope/DM Sans
├── js/main.js             # menu responsivo, revelação de painéis e validação do formulário
├── img/                   # logo e ilustrações (placeholders identificados)
├── includes/
│   ├── header.php         # cabeçalho, navegação e contrato de direção visual
│   ├── footer.php         # rodapé institucional
│   └── dados.php          # ações, equipe e dados do campus — edite aqui
├── docs/                  # documentação-base do projeto de extensão
├── PRODUCT.md             # contexto do produto
└── DESIGN.md              # decisões visuais do portal
```

> `index.html`, `package.json`, `vite.config.js` e `figma/` são o scaffold e as configurações do protótipo original (Figma Make/Vite). Foram **preservados integralmente**, sem alterações, como registro da interface e do design do Figma. Eles não participam da interface PHP descrita acima.

### Visualizar a interface

As páginas usam PHP apenas para reutilizar cabeçalho, rodapé e conteúdo. Para vê-las, abra o projeto em um servidor local com PHP (por exemplo, `php -S localhost:8000` na raiz) e acesse `index.php`. Não é necessário configurar banco de dados.

Para uma prévia rápida sem PHP, abra **`PREVIA.html`**: arquivo único com as quatro páginas, estilos e imagens embutidos. Basta abrir em qualquer navegador; as abas no topo trocam entre Início, Quem somos, Personas e Contato.

### Antes de publicar no servidor

- [x] Quatro páginas PHP com cabeçalho e rodapé reutilizáveis.
- [x] Nomes confirmados, com líder e suplente em destaque.
- [x] Mesmos cards das quatro ações em todas as páginas, linkados a `quem-somos.php`.
- [x] Formulário demonstrativo, sem envio, banco ou armazenamento.
- [x] Layout responsivo, sem overflow e sem erros de console nas prévias.
- [x] Fotos e perfis completos de João Pedro, Bruno e Dennis; Isabelly e Vitoria com monograma até enviarem foto.
- [ ] Informar o e-mail institucional e ativar o envio do formulário.

> No servidor, publique o conteúdo da pasta na raiz pública e acesse `index.php`. Não crie banco de dados nem configure e-mail para esta versão.

### Substituir placeholders

| Placeholder | Onde trocar |
| --- | --- |
| Foto da equipe no campus | `img/equipe-ifsp.svg` → substitua por `equipe-ifsp.jpg` e atualize `index.php`. |
| Fotos do líder e do suplente | `img/persona-1.svg` e `img/persona-5.svg`; os demais arquivos `persona-*.svg` ficam reservados. |
| Formação e perfis profissionais | `includes/dados.php` (campos `formacao` e `responsabilidade`). |
| Endereço, telefone e links do campus | `includes/dados.php` (constantes no início do arquivo). |

Nomes confirmados já aplicados: João Pedro Denardi Arce (Líder), Bruno de Almeida Pessoa (Suplente), Isabelly Cambaia Rodrigues Costa, Vitoria Rocha Antônio e Dennis Regis Bezerra. A ordem e o destaque são controlados pelo campo `destaque` em `includes/dados.php`.

---

## Documentação do projeto de extensão

| Área | Documento | Conteúdo |
| --- | --- | --- |
| Identidade | [`docs/01-identidade/proposito-missao-visao.md`](docs/01-identidade/proposito-missao-visao.md) | Propósito, missão e visão. |
| Identidade | [`docs/01-identidade/valores.md`](docs/01-identidade/valores.md) | Os sete valores da startup. |
| Identidade | [`docs/01-identidade/posicionamento-da-marca.md`](docs/01-identidade/posicionamento-da-marca.md) | Assinatura, manifesto, diferencial e impacto social. |
| Projeto | [`docs/02-projeto-de-extensao/justificativa.md`](docs/02-projeto-de-extensao/justificativa.md) | Problema e relevância. |
| Projeto | [`docs/02-projeto-de-extensao/objetivos.md`](docs/02-projeto-de-extensao/objetivos.md) | Objetivo geral e específicos. |
| Projeto | [`docs/02-projeto-de-extensao/publico-alvo.md`](docs/02-projeto-de-extensao/publico-alvo.md) | Público direto, indireto e critérios de atendimento. |
| Projeto | [`docs/02-projeto-de-extensao/metodologia.md`](docs/02-projeto-de-extensao/metodologia.md) | Etapas de trabalho e entregas. |
| Projeto | [`docs/02-projeto-de-extensao/metas-e-resultados.md`](docs/02-projeto-de-extensao/metas-e-resultados.md) | Metas, indicadores e resultados. |
| Projeto | [`docs/02-projeto-de-extensao/cronograma.md`](docs/02-projeto-de-extensao/cronograma.md) | Planejamento temporal. |
| Projeto | [`docs/02-projeto-de-extensao/recursos-e-orcamento.md`](docs/02-projeto-de-extensao/recursos-e-orcamento.md) | Recursos e orçamento. |
| Projeto | [`docs/02-projeto-de-extensao/avaliacao-e-indicadores.md`](docs/02-projeto-de-extensao/avaliacao-e-indicadores.md) | Avaliação e indicadores. |
| Gestão | [`docs/03-gestao/ficha-de-identificacao.md`](docs/03-gestao/ficha-de-identificacao.md) | Dados institucionais e administrativos. |
| Gestão | [`docs/03-gestao/proximos-passos.md`](docs/03-gestao/proximos-passos.md) | Checklist de pendências. |

## Convenções

- `[preencher]` e `PLACEHOLDER` indicam informação que ainda precisa ser fornecida.
- Os textos de missão, visão, valores e posicionamento foram mantidos fiéis ao material original.
- O endereço exibido foi conferido na [página oficial do IFSP Campus Guarulhos](https://gru.ifsp.edu.br/localiza%C3%A7%C3%A3o.html).
