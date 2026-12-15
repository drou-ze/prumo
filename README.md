# Prumo — Consultoria e Gestão Financeira

Portal institucional da Prumo, startup de extensão do IFSP Campus Guarulhos.

> Clareza financeira. Direção para crescer.

## Sobre o projeto

O site apresenta a Prumo, suas quatro frentes de atuação, a equipe e os canais de contato. Esta versão é demonstrativa: o formulário valida os campos no navegador, mas **não envia, armazena nem transmite mensagens**. Não utiliza banco de dados nem requer configuração de e-mail.

## Estrutura

```text
.
├── index.php
├── quem-somos.php
├── personas.php
├── contato.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── dados.php
├── css/style.css
├── js/main.js
└── img/
```

## Requisitos

- PHP 8.0 ou superior (sem extensões adicionais específicas para este projeto).
- Servidor web configurado para executar PHP, como Apache ou Nginx com PHP-FPM.

## Executar localmente

Com PHP instalado, execute na raiz do repositório:

```bash
php -S localhost:8000
```

Acesse <http://localhost:8000>.

## Publicar no GitHub

1. Crie um repositório no GitHub.
2. Envie o conteúdo desta pasta para a raiz do repositório (incluindo os arquivos ocultos, como `.gitignore` e `.htaccess`).
3. Faça o commit e o push.

**Importante:** GitHub armazena o código, mas o GitHub Pages não executa PHP. Para disponibilizar o site funcionando, conecte este repositório a uma hospedagem com suporte a PHP e configure a raiz pública para apontar para a raiz do projeto. A página inicial é `index.php`.

## Publicação em hospedagem PHP

- Publique os arquivos do projeto no diretório configurado para servir o site.
- Configure o servidor para usar `index.php` como documento inicial.
- Mantenha a pasta `includes/` fora do acesso HTTP direto (o arquivo `.htaccess` incluído contém uma regra para Apache). Em Nginx, configure uma regra equivalente no servidor.
- Não crie banco de dados nem configure e-mail para esta versão demonstrativa.
- Ative HTTPS na hospedagem.

## Conteúdo da equipe

Os perfis, nomes, destaques e informações institucionais são mantidos em `includes/dados.php`. As fotografias e ilustrações utilizadas pelo site ficam em `img/`.

## Formulário

O formulário em `contato.php` é apenas uma demonstração de interface. Não informe dados reais esperando contato ou resposta: o envio não está implementado.
