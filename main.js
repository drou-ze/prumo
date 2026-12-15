(function () {
  'use strict';

  /* Navegação móvel */
  const botaoMenu = document.querySelector('.menu-botao');
  const navegacao = document.getElementById('navegacao');

  if (botaoMenu && navegacao) {
    botaoMenu.addEventListener('click', function () {
      const aberto = botaoMenu.getAttribute('aria-expanded') === 'true';
      botaoMenu.setAttribute('aria-expanded', String(!aberto));
      botaoMenu.setAttribute('aria-label', aberto ? 'Abrir menu de navegação' : 'Fechar menu de navegação');
      navegacao.classList.toggle('is-aberto', !aberto);
    });

    navegacao.addEventListener('click', function (evento) {
      if (evento.target.closest('a')) {
        botaoMenu.setAttribute('aria-expanded', 'false');
        navegacao.classList.remove('is-aberto');
      }
    });
  }

  /* Entrada dos painéis — o conteúdo já nasce visível sem JavaScript. */
  const revelaveis = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revelaveis.length) {
    const observador = new IntersectionObserver(function (entradas) {
      entradas.forEach(function (entrada) {
        if (entrada.isIntersecting) {
          entrada.target.classList.add('is-visible');
          observador.unobserve(entrada.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    revelaveis.forEach(function (elemento) { observador.observe(elemento); });
  } else {
    revelaveis.forEach(function (elemento) { elemento.classList.add('is-visible'); });
  }

  /* Validação do formulário de contato (somente no navegador; esta versão não envia mensagens). */
  const formulario = document.getElementById('formulario-contato');
  if (formulario) {
    const campoEmail = formulario.querySelector('#email');
    const campoMensagem = formulario.querySelector('#mensagem');
    const contador = formulario.querySelector('#contador-mensagem');
    const reEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    function mensagemDoCampo(campo, texto) {
      const erro = campo.closest('.campo').querySelector('.campo__erro');
      if (erro) erro.textContent = texto || '';
      campo.closest('.campo').classList.toggle('campo--invalido', Boolean(texto));
      campo.setAttribute('aria-invalid', texto ? 'true' : 'false');
      return !texto;
    }

    if (contador && campoMensagem) {
      const atualizar = function () {
        contador.textContent = campoMensagem.value.length + ' / 2000 caracteres';
      };
      campoMensagem.addEventListener('input', atualizar);
      atualizar();
    }

    Object.keys({ nome: 1, assunto: 1 }).forEach(function (id) {
      const campo = formulario.querySelector('#' + id);
      if (campo) campo.addEventListener('blur', function () {
        mensagemDoCampo(campo, campo.value.trim().length < 3 ? 'Informe ao menos 3 caracteres.' : '');
      });
    });

    if (campoEmail) campoEmail.addEventListener('blur', function () {
      mensagemDoCampo(campoEmail, reEmail.test(campoEmail.value.trim()) ? '' : 'Informe um e-mail válido.');
    });

    if (campoMensagem) campoMensagem.addEventListener('blur', function () {
      mensagemDoCampo(campoMensagem, campoMensagem.value.trim().length < 10 ? 'Descreva sua solicitação com pelo menos 10 caracteres.' : '');
    });

    formulario.addEventListener('submit', function (evento) {
      evento.preventDefault();
      let valido = true;
      const nome = formulario.querySelector('#nome');
      const assunto = formulario.querySelector('#assunto');

      if (nome) valido = mensagemDoCampo(nome, nome.value.trim().length < 3 ? 'Informe ao menos 3 caracteres.' : '') && valido;
      if (campoEmail) valido = mensagemDoCampo(campoEmail, reEmail.test(campoEmail.value.trim()) ? '' : 'Informe um e-mail válido.') && valido;
      if (assunto) valido = mensagemDoCampo(assunto, assunto.value.trim().length < 3 ? 'Informe ao menos 3 caracteres.' : '') && valido;
      if (campoMensagem) valido = mensagemDoCampo(campoMensagem, campoMensagem.value.trim().length < 10 ? 'Descreva sua solicitação com pelo menos 10 caracteres.' : '') && valido;

      if (!valido) {
        const primeiroInvalido = formulario.querySelector('.campo--invalido input, .campo--invalido textarea');
        if (primeiroInvalido) primeiroInvalido.focus();
        return;
      }

      const status = document.getElementById('status-demo');
      if (status) {
        status.textContent = 'Prévia preenchida. Esta versão da interface não envia mensagens.';
        status.hidden = false;
      }
    });
  }

  /* Copiar endereço institucional. */
  const botaoCopiar = document.querySelector('#copiar-endereco');
  if (botaoCopiar && navigator.clipboard) {
    botaoCopiar.addEventListener('click', async function () {
      const endereco = botaoCopiar.getAttribute('data-endereco') || '';
      try {
        await navigator.clipboard.writeText(endereco);
        const original = botaoCopiar.textContent;
        botaoCopiar.textContent = 'Endereço copiado';
        window.setTimeout(function () { botaoCopiar.textContent = original; }, 2200);
      } catch (erro) {
        botaoCopiar.textContent = 'Selecione e copie o endereço';
      }
    });
  }
})();
