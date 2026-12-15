  </main>

  <footer class="rodape">
    <div class="rodape__cta">
      <div>
        <p class="section-label">Em construção</p>
        <h2>Seu próximo passo começa com clareza.</h2>
      </div>
      <p class="rodape__nota">Novos conteúdos em breve.</p>
    </div>
    <hr class="rodape__separador">
    <div class="rodape__grid">
      <div class="rodape__bloco">
        <img class="rodape__logo" src="img/prumo.logo.jpeg" alt="Logo da Prumo" width="64" height="64" loading="lazy">
        <p><strong>PRUMO</strong><br>Clareza financeira. Direção para crescer.</p>
      </div>
      <div class="rodape__bloco">
        <h2>Onde estamos</h2>
        <p><?= htmlspecialchars(PRUMO_ENDERECO, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Telefone: <a href="tel:+551123044250"><?= htmlspecialchars(PRUMO_TELEFONE, ENT_QUOTES, 'UTF-8') ?></a></p>
      </div>
      <div class="rodape__bloco">
        <h2>Navegação</h2>
        <ul class="rodape__links">
          <li><a href="index.php">Início</a></li>
          <li><a href="quem-somos.php">Quem somos</a></li>
          <li><a href="personas.php">Personas</a></li>
          <li><a href="contato.php">Fale conosco</a></li>
        </ul>
      </div>
      <div class="rodape__bloco">
        <h2>Origem</h2>
        <p>Startup integrada ao projeto de curricularização de extensão do IFSP Campus Guarulhos.</p>
        <a href="<?= htmlspecialchars(PRUMO_IFSP_URL, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Site do campus ↗</a>
      </div>
    </div>
    <div class="rodape__base">
      <p>© <?= date('Y') ?> Prumo — Consultoria e Gestão Financeira.</p>
      <p>Endereço institucional conforme <a href="https://gru.ifsp.edu.br/localiza%C3%A7%C3%A3o.html" target="_blank" rel="noopener noreferrer">IFSP Campus Guarulhos</a>.</p>
    </div>
  </footer>

  <script src="js/main.js" defer></script>
</body>
</html>
