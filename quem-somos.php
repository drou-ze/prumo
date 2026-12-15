<?php
require_once __DIR__ . '/includes/dados.php';
$tituloPagina = 'Quem somos — Prumo';
$descricaoPagina = 'A história da Prumo, startup de curricularização de extensão do IFSP Campus Guarulhos, e as ações que apoiam pequenos negócios.';
$paginaAtiva = 'quem-somos';
require_once __DIR__ . '/includes/header.php';
?>

  <section class="secao" aria-labelledby="titulo-historia">
    <header class="secao__cabecalho">
      <p class="section-label">Sobre a Prumo</p>
      <h2 id="titulo-historia">Quem somos</h2>
      <p>Uma startup que nasce da extensão para ficar próxima de quem empreende.</p>
    </header>

    <div class="historia">
      <div class="historia__texto reveal">
        <p>A Prumo nasceu da inquietação de que conhecimento financeiro de qualidade deveria estar ao alcance de qualquer pequeno negócio. Muitos empreendedores decidem todos os dias sem acesso a profissionais especializados ou a ferramentas simples de planejamento e controle — e essa distância custa continuidade, empregos e renda na comunidade.</p>
        <p>A startup faz parte do projeto de curricularização de extensão do IFSP Campus Guarulhos. Isso significa que o que aqui é produzido não fica restrito à sala de aula: os conhecimentos de gestão, finanças e engenharia são levados à comunidade por meio de ações reais, e os desafios enfrentados pelos empreendedores voltam para o ensino como aprendizado.</p>
        <p>O nome traduz a intenção: prumo é o que alinha, o que indica a direção e o que sustenta a estrutura. É isso que buscamos oferecer — clareza financeira e direção para crescer, com respeito ao tempo e à realidade de cada negócio.</p>
        <p>Atuamos com escuta antes de proposta, dados antes de promessa e acompanhamento antes de conclusão. O resultado desejado é simples de dizer e difícil de alcançar: negócios mais organizados, decisões mais conscientes e um empreendedorismo local mais forte.</p>
      </div>
      <ol class="linha-tempo reveal" aria-label="Marcos da atuação da Prumo">
        <li><strong>Escuta</strong><span>Conhecer a realidade do negócio e do empreendedor antes de orientar.</span></li>
        <li><strong>Diagnóstico</strong><span>Organizar receitas, custos, despesas e formas de controle.</span></li>
        <li><strong>Plano de ação</strong><span>Definir metas realistas, responsáveis e prazos.</span></li>
        <li><strong>Acompanhamento</strong><span>Revisar resultados e ajustar decisões ao longo do tempo.</span></li>
        <li><strong>Sistematização</strong><span>Devolver aprendizados à comunidade e à instituição.</span></li>
      </ol>
    </div>
  </section>

  <section class="secao" aria-labelledby="titulo-acoes-detalhe">
    <header class="secao__cabecalho">
      <p class="section-label">Como atuamos</p>
      <h2 id="titulo-acoes-detalhe">Do entendimento à ação.</h2>
      <p>Como cada ação ajuda: escolha uma das quatro opções abaixo. Os cards da página inicial apontam para estas explicações.</p>
    </header>

    <?php foreach ($acoes as $acao): ?>
      <article class="acao-detalhe reveal" id="<?= htmlspecialchars($acao['id'], ENT_QUOTES, 'UTF-8') ?>" aria-labelledby="detalhe-<?= htmlspecialchars($acao['id'], ENT_QUOTES, 'UTF-8') ?>">
        <div class="acao-detalhe__grid">
          <figure class="acao-detalhe__figura">
            <img src="<?= htmlspecialchars($acao['imagem'], ENT_QUOTES, 'UTF-8') ?>" alt="Ilustração da ação <?= htmlspecialchars($acao['titulo'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" width="320" height="220">
          </figure>
          <div>
            <h3 id="detalhe-<?= htmlspecialchars($acao['id'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($acao['titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars($acao['resumo'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Como ajuda o demandante:</strong> <?= htmlspecialchars($acao['ajuda'], ENT_QUOTES, 'UTF-8') ?></p>
            <ul class="acao-detalhe__lista">
              <?php foreach ($acao['entregas'] as $entrega): ?>
                <li><?= htmlspecialchars($entrega, ENT_QUOTES, 'UTF-8') ?></li>
              <?php endforeach; ?>
            </ul>
            <p><a class="botao botao--cobalt acao-detalhe__cta" href="contato.php?assunto=<?= urlencode('Interesse em ' . $acao['titulo']) ?>">Solicitar esta ação</a></p>
          </div>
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
