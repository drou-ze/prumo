<?php
require_once __DIR__ . '/includes/dados.php';
$tituloPagina = 'Contatos e fale conosco — Prumo';
$descricaoPagina = 'Envie uma mensagem para a equipe da Prumo e solicite consultoria, capacitação, prestação de serviços ou projetos de engenharia.';
$paginaAtiva = 'contato';
require_once __DIR__ . '/includes/header.php';

$assuntoInicial = isset($_GET['assunto']) && is_string($_GET['assunto']) ? $_GET['assunto'] : '';
?>

  <section class="secao" aria-labelledby="titulo-contato">
    <header class="secao__cabecalho">
      <p class="section-label">Vamos conversar</p>
      <h2 id="titulo-contato">Contatos e fale conosco</h2>
      <p>Preencha os campos para conhecer a interface do formulário. O envio ainda não está ativado nesta versão.</p>
    </header>

    <div class="contato-grade">
      <div>
        <p class="aviso-placeholder" role="note">Formulário em modo demonstração: as mensagens não são enviadas nem armazenadas.</p>
        <div class="alerta alerta--info" id="status-demo" role="status" hidden></div>

        <form class="formulario" id="formulario-contato" action="#" novalidate>
          <div class="campo">
            <label for="nome">Nome</label>
            <input id="nome" name="nome" type="text" autocomplete="name" maxlength="120" required>
            <span class="campo__erro" aria-live="polite"></span>
          </div>

          <div class="campo">
            <label for="email">E-mail da pessoa</label>
            <input id="email" name="email" type="email" autocomplete="email" maxlength="190" required>
            <span class="campo__erro" aria-live="polite"></span>
          </div>

          <div class="campo">
            <label for="assunto">Assunto</label>
            <input id="assunto" name="assunto" type="text" maxlength="180" required value="<?= htmlspecialchars($assuntoInicial, ENT_QUOTES, 'UTF-8') ?>">
            <span class="campo__erro" aria-live="polite"></span>
          </div>

          <div class="campo">
            <label for="mensagem">Conteúdo</label>
            <textarea id="mensagem" name="conteudo" maxlength="2000" required placeholder="Descreva sua solicitação, o tipo de negócio e o que você espera alcançar."></textarea>
            <span class="campo__dica" id="contador-mensagem">0 / 2000 caracteres</span>
            <span class="campo__erro" aria-live="polite"></span>
          </div>

          <button class="botao botao--cobalt" type="submit">Enviar mensagem</button>
        </form>
      </div>

      <aside class="contato-lateral" aria-label="Informações de contato">
        <div class="painel reveal">
          <h3>Presencial</h3>
          <p>IFSP Campus Guarulhos<br><?= htmlspecialchars(PRUMO_ENDERECO, ENT_QUOTES, 'UTF-8') ?></p>
          <p>Telefone: <?= htmlspecialchars(PRUMO_TELEFONE, ENT_QUOTES, 'UTF-8') ?></p>
          <a class="botao botao--cobalt" href="<?= htmlspecialchars(PRUMO_MAPS_URL, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Abrir no mapa</a>
        </div>
        <div class="painel painel--cobalt reveal">
          <h3>Sobre este formulário</h3>
          <p>Nesta versão da interface, os campos são validados no navegador. Quando o envio for ativado, a mensagem poderá ser registrada e encaminhada à equipe, indicando a ação de extensão mais adequada.</p>
        </div>
      </aside>
    </div>
  </section>

  <section class="faixa-acoes" aria-labelledby="titulo-faixa-acoes">
    <div class="faixa-acoes__interno">
      <h2 id="titulo-faixa-acoes">As quatro ações da Prumo</h2>
      <?php renderizar_acoes($acoes, 'compacto'); ?>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
