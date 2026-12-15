<?php
require_once __DIR__ . '/includes/dados.php';
$tituloPagina = 'Prumo — Consultoria e Gestão Financeira';
$descricaoPagina = 'Startup de extensão do IFSP Campus Guarulhos: consultoria, capacitação, prestação de serviços e projetos de engenharia para pequenos negócios.';
$paginaAtiva = 'inicio';
require_once __DIR__ . '/includes/header.php';
?>

  <section class="hero" id="inicio" aria-labelledby="titulo-principal">
    <img class="hero__foto" src="img/equipe-ifsp.svg" alt="" aria-hidden="true" width="1600" height="900" fetchpriority="high">
    <div class="hero__interno">
      <div class="hero__cartouche">
        <p class="eyebrow"><span aria-hidden="true"></span>Consultoria e gestão financeira</p>
        <h1 id="titulo-principal">Clareza para decidir. <strong>Direção para crescer.</strong></h1>
        <p class="hero__texto">Fortalecemos pequenos negócios com conhecimento financeiro, planejamento e acompanhamento próximo.</p>
        <div class="hero__acoes">
          <a class="botao botao--primario" href="#acoes">Conheça nosso trabalho <span aria-hidden="true">↗</span></a>
          <a class="botao botao--texto" href="quem-somos.php">Descubra a Prumo</a>
        </div>
      </div>
      <div class="hero__lateral">
        <div class="hero__visual" aria-hidden="true">
          <div class="orbit orbit--um"></div>
          <div class="orbit orbit--dois"></div>
          <div class="hero__emblema"><img src="img/prumo.logo.jpeg" alt="" width="380" height="380"></div>
          <span class="hero__rotulo">Estratégia financeira</span>
        </div>
        <aside class="hero__endereco" aria-labelledby="endereco-titulo">
          <h2 id="endereco-titulo">IFSP Campus Guarulhos</h2>
          <p><?= htmlspecialchars(PRUMO_ENDERECO, ENT_QUOTES, 'UTF-8') ?></p>
          <a href="#localizacao">Ver localização →</a>
        </aside>
      </div>
    </div>
  </section>

  <section class="secao" id="missao" aria-labelledby="titulo-missao">
    <header class="secao__cabecalho">
      <p class="section-label">Um novo olhar para o seu negócio</p>
      <h2 id="titulo-missao">Finanças não precisam ser um obstáculo.</h2>
      <p>Missão, visão e valores: o que nos move, para onde vamos e como escolhemos atuar.</p>
    </header>

    <div class="mvv-grade">
      <article class="painel reveal">
        <h3>Missão</h3>
        <p>Democratizar o acesso à consultoria financeira de qualidade, auxiliando pequenas empresas na organização de seus recursos, na tomada de decisões estratégicas e na construção de uma trajetória de crescimento sustentável.</p>
      </article>
      <article class="painel reveal">
        <h3>Visão</h3>
        <p>Ser referência em consultoria financeira para pequenas empresas, contribuindo para o fortalecimento do empreendedorismo local e para o desenvolvimento econômico das comunidades em que atuamos.</p>
      </article>
      <article class="painel painel--cobalt reveal">
        <h3>Propósito</h3>
        <p>Fortalecer pequenos negócios por meio de consultoria financeira e gerenciamento de carteiras, ajudando empreendedores a organizar suas finanças, tomar decisões melhores e construir empresas sustentáveis.</p>
      </article>
    </div>

    <h3 class="valores-titulo" id="titulo-valores">Valores</h3>
    <ul class="valores-grade" aria-labelledby="titulo-valores">
      <li class="valor reveal"><h3>Compromisso com o empreendedor</h3><p>Compreender a realidade de cada negócio e oferecer soluções adequadas às suas necessidades.</p></li>
      <li class="valor reveal"><h3>Transparência</h3><p>Construir relações de confiança por meio de orientações claras, honestidade e responsabilidade.</p></li>
      <li class="valor reveal"><h3>Responsabilidade financeira</h3><p>Promover decisões conscientes, planejamento e uso eficiente dos recursos.</p></li>
      <li class="valor reveal"><h3>Desenvolvimento local</h3><p>Contribuir para o fortalecimento de pequenos negócios, a geração de empregos e a circulação de renda na economia regional.</p></li>
      <li class="valor reveal"><h3>Acessibilidade</h3><p>Tornar o conhecimento e as ferramentas de gestão financeira acessíveis a empresas de diferentes portes.</p></li>
      <li class="valor reveal"><h3>Excelência técnica</h3><p>Fundamentar recomendações em dados, análises consistentes e boas práticas de gestão.</p></li>
      <li class="valor reveal"><h3>Crescimento sustentável</h3><p>Priorizar a saúde financeira e a continuidade dos negócios no longo prazo.</p></li>
    </ul>
  </section>

  <section class="secao secao--cobalt" id="acoes" aria-labelledby="titulo-acoes">
    <div class="secao__cabecalho">
      <p class="section-label">Como atuamos — do entendimento à ação</p>
      <h2 id="titulo-acoes">O que a Prumo oferece</h2>
      <p>Quatro ações de extensão que podem ser combinadas conforme a necessidade de cada demandante.</p>
    </div>
    <?php renderizar_acoes($acoes, 'completo'); ?>
  </section>

  <section class="secao" id="equipe" aria-labelledby="titulo-equipe">
    <header class="secao__cabecalho">
      <p class="section-label">As pessoas por trás da direção</p>
      <h2 id="titulo-equipe">Quem faz a Prumo acontecer</h2>
      <p>Cinco pessoas do IFSP Campus Guarulhos, do planejamento ao desenvolvimento.</p>
    </header>
    <?php foto_equipe(); ?>
    <div class="equipe-grade">
      <?php foreach ($equipe as $pessoa): ?>
        <article class="persona-card reveal">
          <a href="personas.php#<?= htmlspecialchars($pessoa['slug'], ENT_QUOTES, 'UTF-8') ?>">
            <img src="<?= htmlspecialchars($pessoa['foto'], ENT_QUOTES, 'UTF-8') ?>" alt="Retrato de <?= htmlspecialchars($pessoa['nome'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" width="600" height="720">
            <span class="persona-card__corpo">
              <span class="persona-card__nome"><?= htmlspecialchars($pessoa['nome'], ENT_QUOTES, 'UTF-8') ?></span>
              <span class="persona-card__perfil"><?= htmlspecialchars($pessoa['perfil'], ENT_QUOTES, 'UTF-8') ?></span>
              <span class="persona-card__ver">Ver perfil →</span>
            </span>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="secao" id="localizacao" aria-labelledby="titulo-localizacao">
    <header class="secao__cabecalho">
      <p class="section-label">Nosso ponto de partida</p>
      <h2 id="titulo-localizacao">Onde estamos</h2>
      <p>A Prumo atua a partir do IFSP Campus Guarulhos.</p>
    </header>
    <div class="localizacao-grade">
      <div class="mapa-moldura reveal">
        <img src="img/mapa-ifsp.svg" alt="Mapa ilustrativo com a localização do IFSP Campus Guarulhos na Avenida Salgado Filho" loading="lazy" width="800" height="480">
      </div>
      <div class="localizacao-info reveal">
        <h3>IFSP Campus Guarulhos</h3>
        <address><?= htmlspecialchars(PRUMO_ENDERECO, ENT_QUOTES, 'UTF-8') ?></address>
        <p>Telefone institucional: <?= htmlspecialchars(PRUMO_TELEFONE, ENT_QUOTES, 'UTF-8') ?></p>
        <div class="hero__acoes">
          <a class="botao botao--cobalt" href="<?= htmlspecialchars(PRUMO_MAPS_URL, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Abrir no mapa</a>
          <button class="botao botao--outline-cobalt" type="button" id="copiar-endereco" data-endereco="<?= htmlspecialchars(PRUMO_ENDERECO, ENT_QUOTES, 'UTF-8') ?>">Copiar endereço</button>
        </div>
        <p><small>Endereço conferido no <a href="https://gru.ifsp.edu.br/localiza%C3%A7%C3%A3o.html" target="_blank" rel="noopener noreferrer">site oficial do campus</a>.</small></p>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
