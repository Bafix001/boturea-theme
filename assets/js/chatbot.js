/* Assistant Boturea — petit bot de conversation SANS service tiers ni coût
   d'usage : il déroule des réponses écrites à l'avance (données dans
   window.boturea_bot, fournies par functions.php dans la langue de la page)
   et renvoie vers WhatsApp pour tout ce qui sort de son cadre.

   Structure d'un nœud : { text: "...", options: [ { label, go | url | wa } ] }
     go  : ouvre un autre nœud
     url : lien vers une page du site
     wa  : ouvre WhatsApp avec ce message pré-rempli */
(function () {
  'use strict';

  var D = window.boturea_bot;
  if (!D || !D.nodes) return;

  var launcher, panel, log, optsBox, closeBtn;
  var isOpen = false;
  var started = false;
  var timer = null;

  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text != null) n.textContent = text;
    return n;
  }

  function waUrl(msg) {
    return D.wa + '?text=' + encodeURIComponent(msg || D.t.waDefault);
  }

  function scrollDown() {
    log.scrollTop = log.scrollHeight;
  }

  function addBubble(text, who) {
    var b = el('div', 'bbot-msg bbot-msg--' + who);
    // Retours à la ligne conservés, texte toujours injecté en texte brut.
    String(text).split('\n').forEach(function (line, i) {
      if (i) b.appendChild(document.createElement('br'));
      b.appendChild(document.createTextNode(line));
    });
    log.appendChild(b);
    scrollDown();
    return b;
  }

  function clearOptions() {
    while (optsBox.firstChild) optsBox.removeChild(optsBox.firstChild);
  }

  function optionButton(opt) {
    var isLink = !!(opt.url || opt.wa);
    var a = el(isLink ? 'a' : 'button', 'bbot-opt' + (opt.wa ? ' is-wa' : ''), opt.label);
    if (!isLink) a.type = 'button';
    if (opt.url) {
      a.href = opt.url;
    } else if (opt.wa) {
      a.href = waUrl(opt.wa === true ? '' : opt.wa);
      a.target = '_blank';
      a.rel = 'noopener noreferrer';
    }
    a.addEventListener('click', function () {
      if (opt.go) {
        addBubble(opt.label, 'user');
        show(opt.go);
      } else {
        addBubble(opt.label, 'user');
      }
    });
    return a;
  }

  function show(id) {
    var node = D.nodes[id];
    if (!node) return;
    clearOptions();
    var typing = addBubble('…', 'bot');
    typing.classList.add('is-typing');
    clearTimeout(timer);
    timer = setTimeout(function () {
      if (typing.parentNode) typing.parentNode.removeChild(typing);
      addBubble(node.text, 'bot');
      var opts = (node.options || []).slice();
      if (id !== 'menu') {
        opts.push({ label: D.t.menu, go: 'menu' });
        opts.push({ label: D.t.human, wa: D.t.waHuman });
      }
      opts.forEach(function (o) { optsBox.appendChild(optionButton(o)); });
      scrollDown();
    }, 320);
  }

  function open() {
    if (isOpen) return;
    isOpen = true;
    panel.hidden = false;
    // Deux étapes pour que la transition CSS se joue.
    requestAnimationFrame(function () { panel.classList.add('is-open'); });
    launcher.setAttribute('aria-expanded', 'true');
    launcher.classList.add('is-open');
    if (!started) { started = true; show('menu'); }
    closeBtn.focus();
  }

  function close() {
    if (!isOpen) return;
    isOpen = false;
    panel.classList.remove('is-open');
    launcher.setAttribute('aria-expanded', 'false');
    launcher.classList.remove('is-open');
    setTimeout(function () { if (!isOpen) panel.hidden = true; }, 220);
    launcher.focus();
  }

  function build() {
    launcher = el('button', 'bbot-launcher');
    launcher.type = 'button';
    launcher.setAttribute('aria-label', D.t.open);
    launcher.setAttribute('aria-expanded', 'false');
    launcher.setAttribute('aria-controls', 'bbot-panel');
    launcher.innerHTML =
      '<svg class="bbot-ico bbot-ico--chat" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H8l-5 4V6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>' +
      '<svg class="bbot-ico bbot-ico--close" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';

    panel = el('section', 'bbot-panel');
    panel.id = 'bbot-panel';
    panel.hidden = true;
    panel.setAttribute('role', 'dialog');
    panel.setAttribute('aria-label', D.t.title);

    var head = el('header', 'bbot-head');
    var titles = el('div', 'bbot-head__titles');
    titles.appendChild(el('strong', 'bbot-head__title', D.t.title));
    titles.appendChild(el('span', 'bbot-head__sub', D.t.subtitle));
    closeBtn = el('button', 'bbot-close');
    closeBtn.type = 'button';
    closeBtn.setAttribute('aria-label', D.t.close);
    closeBtn.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';
    head.appendChild(titles);
    head.appendChild(closeBtn);

    log = el('div', 'bbot-log');
    log.setAttribute('aria-live', 'polite');
    optsBox = el('div', 'bbot-options');

    panel.appendChild(head);
    panel.appendChild(log);
    panel.appendChild(optsBox);

    document.body.appendChild(launcher);
    document.body.appendChild(panel);

    launcher.addEventListener('click', function () { isOpen ? close() : open(); });
    closeBtn.addEventListener('click', close);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && isOpen) close();
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', build);
  else build();
})();
