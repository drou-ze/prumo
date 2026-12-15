<?php
$tituloPagina = $tituloPagina ?? 'Prumo — Consultoria e Gestão Financeira';
$descricaoPagina = $descricaoPagina ?? 'Startup de extensão do IFSP Campus Guarulhos: clareza financeira e direção para crescer.';
$paginaAtiva = $paginaAtiva ?? '';
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= htmlspecialchars($descricaoPagina, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="theme-color" content="#050505">
  <title><?= htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="icon" href="img/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <script>document.documentElement.classList.add('js');</script>
</head>
<body>
  <!--
  THESIS: Interface escura e editorial — clareza para decidir, direção para crescer. Tipografia Manrope/DM Sans, azul #0788ff e ciano #07bcff conduzem a leitura; o conteúdo institucional do IFSP permanece intacto.
  OWN-WORLD: Fundo #050505 com brilho azul radial, linhas #ffffff1f, texto #f7f9fc e secundário #9ca5b2; botão em gradiente ciano→azul, órbitas circulares no hero e cartões com bordas finas.
  STORY: O visitante entende a proposta, reconhece a origem IFSP, compara as quatro ações, conhece a equipe e encontra os canais de contato.
  FIRST VIEWPORT: Eyebrow "Consultoria e gestão financeira", título em duas linhas com a segunda em azul, CTA "Conheça nosso trabalho" e link "Descubra a Prumo"; ao lado, o emblema circular com órbitas.
  FORM: Tradução do protótipo Figma Make para o portal PHP, preservando as cinco dobras e o formulário demonstrativo.
  FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance.
  -->
  <a class="pular-link" href="#conteudo">Pular para o conteúdo</a>

  <header class="cabecalho">
    <div class="cabecalho__interno">
      <a class="marca" href="index.php" aria-label="Prumo — página inicial">
        <img class="marca__logo" src="img/prumo.logo.jpeg" alt="Logo da Prumo" width="72" height="72">
        <span class="marca__texto">
          <strong>PRUMO</strong>
          <small>Clareza financeira. Direção para crescer.</small>
        </span>
      </a>

      <button class="menu-botao" type="button" aria-expanded="false" aria-controls="navegacao" aria-label="Abrir menu de navegação">
        <span></span><span></span><span></span>
      </button>

      <nav class="navegacao" id="navegacao" aria-label="Navegação principal">
        <ul>
          <li><a href="index.php" <?= $paginaAtiva === 'inicio' ? 'aria-current="page"' : '' ?>>Início</a></li>
          <li><a href="quem-somos.php" <?= $paginaAtiva === 'quem-somos' ? 'aria-current="page"' : '' ?>>Quem somos</a></li>
          <li><a href="personas.php" <?= $paginaAtiva === 'personas' ? 'aria-current="page"' : '' ?>>Personas</a></li>
          <li><a class="nav-contato" href="contato.php" <?= $paginaAtiva === 'contato' ? 'aria-current="page"' : '' ?>>Contatos</a></li>
        </ul>
      </nav>
    </div>
    <div class="cabecalho__linha" aria-hidden="true"></div>
  </header>

  <main id="conteudo" tabindex="-1">
