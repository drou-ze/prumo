<?php
require_once __DIR__ . '/includes/dados.php';
$tituloPagina = 'Personas — Prumo';
$descricaoPagina = 'Conheça as pessoas que integram a equipe da startup Prumo do IFSP Campus Guarulhos.';
$paginaAtiva = 'personas';
require_once __DIR__ . '/includes/header.php';
?>

  <section class="secao" aria-labelledby="titulo-personas">
    <header class="secao__cabecalho">
      <p class="section-label">Nossa equipe</p>
      <h2 id="titulo-personas">Personas</h2>
      <p>Cinco integrantes do IFSP Campus Guarulhos, cada um com um papel claro na Prumo.</p>
    </header>

    <?php foto_equipe(); ?>

    <?php foreach ($equipe as $pessoa): $h = fn($t) => htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); ?>
      <article class="persona-detalhe reveal" id="<?= $h($pessoa['slug']) ?>" aria-labelledby="nome-<?= $h($pessoa['slug']) ?>">
        <figure class="persona-detalhe__foto">
          <img src="<?= $h($pessoa['foto']) ?>" alt="Retrato de <?= $h($pessoa['nome']) ?>" loading="lazy" width="600" height="720">
        </figure>
        <div>
          <span class="persona-detalhe__perfil"><?= $h($pessoa['perfil']) ?></span>
          <h3 id="nome-<?= $h($pessoa['slug']) ?>"><?= $h($pessoa['nome']) ?></h3>
          <p class="persona-detalhe__cargo"><?= $h($pessoa['cargo']) ?></p>
          <p><?= $h($pessoa['resumo']) ?></p>
          <dl>
            <dt>Formação</dt><dd><?= $h($pessoa['formacao']) ?></dd>
            <dt>Habilidades</dt><dd><ul class="lista-simples"><?php foreach ($pessoa['habilidades'] as $i): ?><li><?= $h($i) ?></li><?php endforeach; ?></ul></dd>
            <dt>Atuação na Prumo</dt><dd><ul class="lista-simples"><?php foreach ($pessoa['responsabilidades'] as $i): ?><li><?= $h($i) ?></li><?php endforeach; ?></ul></dd>
            <dt>Ferramentas</dt><dd><ul class="chips"><?php foreach ($pessoa['ferramentas'] as $i): ?><li><?= $h($i) ?></li><?php endforeach; ?></ul></dd>
            <dt>Objetivo</dt><dd><?= $h($pessoa['objetivo']) ?></dd>
          </dl>
          <p><a class="botao botao--cobalt persona-detalhe__cta" href="contato.php?assunto=<?= urlencode('Contato com ' . $pessoa['nome']) ?>">Enviar mensagem</a></p>
        </div>
      </article>
    <?php endforeach; ?>
  </section>

  <section class="faixa-acoes" aria-labelledby="titulo-faixa-acoes">
    <div class="faixa-acoes__interno">
      <h2 id="titulo-faixa-acoes">As quatro ações da Prumo</h2>
      <?php renderizar_acoes($acoes, 'compacto'); ?>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
