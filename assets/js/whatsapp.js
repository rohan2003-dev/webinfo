(function () {
  'use strict';
  var root = document.getElementById('wwRoot');
  if (!root) return;

  var PHONE = root.getAttribute('data-phone');
  var TOPIC = root.getAttribute('data-topic') || '';
  var launcher = document.getElementById('wwLauncher'), panel = document.getElementById('wwPanel');
  var closeBtn = document.getElementById('wwClose'), body = document.getElementById('wwBody'), foot = document.getElementById('wwFoot');
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var built = false, state = {};

  // Categories + one quick question each (edit freely)
  var CATS = [
    { label: 'School ERP', q: 'How many students does your institution have?', opts: ['Under 500', '500 - 2000', 'Above 2000'] },
    { label: 'ERP (Enterprise Resource Planning)', q: 'How many branches or locations do you have?', opts: ['Single location', '2 - 5 locations', 'More than 5'] },
    { label: 'Operation Management (OMS)', q: 'Which area needs automation?', opts: ['Orders & dispatch', 'Approvals & workflows', 'Resources & scheduling', 'Not sure yet'] },
    { label: 'E-Commerce Platform', q: 'What type of store do you need?', opts: ['B2C store', 'B2B / wholesale', 'Marketplace', 'Not sure yet'] },
    { label: 'Mobile App', q: 'Which platform do you need?', opts: ['Android', 'iOS', 'Both'] },
    { label: 'SaaS Product', q: 'What stage is your idea at?', opts: ['Just an idea', 'Prototype ready', 'Existing product'] },
    { label: 'Website Development', q: 'Is this a new website or a redesign?', opts: ['New website', 'Redesign'] },
    { label: 'Customized Software', q: 'What should the software manage?', opts: ['Operations & workflows', 'Billing & GST', 'Inventory & stock', 'Field staff & HR'] },
    { label: 'Something else', q: 'What do you need help with?', opts: null }
  ];
  var TIMES = ['As soon as possible', 'Within 1 - 3 months', 'In 3 - 6 months', 'Just exploring'];

  /* ---------- helpers ---------- */
  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text) n.textContent = text;
    return n;
  }
  function scrollDown() { body.scrollTop = body.scrollHeight; }
  function clearFoot() { foot.innerHTML = ''; }
  function waUrl(msg) { return 'https://wa.me/' + PHONE + '?text=' + encodeURIComponent(msg); }

  function bubble(text, who, extra) {
    var m = el('div', 'ww-msg ww-msg--' + who + (extra ? ' ' + extra : ''), text);
    body.appendChild(m); scrollDown();
    return m;
  }
  function botSay(text, then) {
    if (reduce) { bubble(text, 'bot'); if (then) then(); return; }
    var t = el('div', 'ww-typing'); t.innerHTML = '<i></i><i></i><i></i>';
    body.appendChild(t); scrollDown();
    setTimeout(function () { body.removeChild(t); bubble(text, 'bot'); if (then) then(); }, 450);
  }
  function chips(items) {
    var wrap = el('div', 'ww-chips');
    items.forEach(function (it) {
      var b = el('button', 'ww-chip' + (it.ghost ? ' ww-chip--ghost' : ''), it.label);
      b.type = 'button';
      b.addEventListener('click', function () {
        if (wrap.parentNode) wrap.parentNode.removeChild(wrap);   // answered: remove the options
        it.fn();
      });
      wrap.appendChild(b);
    });
    body.appendChild(wrap); scrollDown();
  }
  function textStep(placeholder, onSubmit, optional) {
    clearFoot();
    var row = el('div', 'ww-row');
    var input = el('input', 'ww-input'); input.type = 'text'; input.placeholder = placeholder; input.maxLength = 300;
    input.setAttribute('aria-label', placeholder);
    var go = el('button', 'ww-go'); go.type = 'submit'; go.setAttribute('aria-label', 'Send');
    go.innerHTML = '<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>';
    row.appendChild(input); row.appendChild(go);
    var form = el('form'); form.appendChild(row);
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var v = input.value.trim();
      if (!v && !optional) { input.focus(); return; }
      clearFoot(); onSubmit(v);
    });
    foot.appendChild(form);
    if (optional) {
      var skip = el('button', 'ww-skip', 'Skip'); skip.type = 'button';
      skip.addEventListener('click', function () { clearFoot(); onSubmit(''); });
      foot.appendChild(skip);
    }
    input.focus();
  }

  /* ---------- flow ---------- */
  function home() {
    body.innerHTML = ''; clearFoot(); state = {};
    botSay('Hi there! How can we help you today? We usually reply within a few minutes.', function () {
      chips([
        { label: 'Chat directly', fn: direct },
        { label: 'Answer a few quick questions', fn: guided }
      ]);
    });
  }

  // Path 1: direct chat with an editable default message
  function direct() {
    bubble('Chat directly', 'me');
    var def = TOPIC
      ? 'Hello Web Infotech, I would like to know more about "' + TOPIC + '".'
      : 'Hello Web Infotech, I would like to know more about your services.';
    botSay('Sure! Edit the message below if you like, then send it on WhatsApp.', function () {
      clearFoot();
      var ta = el('textarea', 'ww-text'); ta.value = def; ta.setAttribute('aria-label', 'Your message');
      var send = el('a', 'ww-send'); send.target = '_blank'; send.rel = 'noopener noreferrer';
      send.innerHTML = '<i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Send on WhatsApp';
      function sync() { send.href = waUrl(ta.value.trim() || def); }
      ta.addEventListener('input', sync); sync();
      var back = el('button', 'ww-restart', 'Start over'); back.type = 'button'; back.addEventListener('click', home);
      foot.appendChild(ta); foot.appendChild(send); foot.appendChild(back);
      ta.focus(); ta.setSelectionRange(ta.value.length, ta.value.length);
    });
  }

  // Path 2: a few questions, then send the summary
  function guided() {
    bubble('Answer a few quick questions', 'me');
    botSay('Great! What are you looking for?', function () {
      chips(CATS.map(function (c) { return { label: c.label, fn: function () { pickCat(c); } }; }));
    });
  }
  function pickCat(c) {
    state.cat = c; bubble(c.label, 'me');
    botSay(c.q, function () {
      if (c.opts) {
        chips(c.opts.map(function (o) { return { label: o, fn: function () { state.qa = o; bubble(o, 'me'); askTime(); } }; }));
      } else {
        textStep('Type here...', function (v) { state.qa = v; bubble(v, 'me'); askTime(); });
      }
    });
  }
  function askTime() {
    botSay('When would you like to get started?', function () {
      chips(TIMES.map(function (t) { return { label: t, fn: function () { state.time = t; bubble(t, 'me'); askName(); } }; }));
    });
  }
  function askName() {
    botSay('Almost done. May I have your name?', function () {
      textStep('Your name', function (v) { state.name = v; bubble(v, 'me'); askDetails(); });
    });
  }
  function askDetails() {
    botSay('Anything else we should know? (optional)', function () {
      textStep('Add more details...', function (v) {
        state.details = v;
        if (v) bubble(v, 'me');
        finish();
      }, true);
    });
  }
  function finish() {
    var lines = ['Hello Web Infotech, I am ' + state.name + '.',
                 'I am interested in: ' + state.cat.label + '.',
                 state.cat.q + ' ' + state.qa,
                 'Timeline: ' + state.time];
    if (state.details) lines.push('Details: ' + state.details);
    lines.push('', 'Sent from the Web Infotech website.');
    var msg = lines.join('\n');

    botSay('Thanks, ' + state.name + '! Here is your message:', function () {
      bubble(msg, 'bot', 'ww-msg--sum');
      clearFoot();
      var send = el('a', 'ww-send'); send.href = waUrl(msg); send.target = '_blank'; send.rel = 'noopener noreferrer';
      send.innerHTML = '<i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Send on WhatsApp';
      var again = el('button', 'ww-restart', 'Start over'); again.type = 'button'; again.addEventListener('click', home);
      foot.appendChild(send); foot.appendChild(again);
    });
  }

  /* ---------- open / close ---------- */
  function open() {
    root.classList.add('is-open');
    panel.setAttribute('aria-hidden', 'false');
    launcher.setAttribute('aria-expanded', 'true');
    if (!built) { built = true; home(); }   // build only when first opened
    setTimeout(function () { panel.focus(); }, 50);
  }
  function close() {
    root.classList.remove('is-open');
    panel.setAttribute('aria-hidden', 'true');
    launcher.setAttribute('aria-expanded', 'false');
    launcher.focus();
  }

  launcher.addEventListener('click', function () { root.classList.contains('is-open') ? close() : open(); });
  closeBtn.addEventListener('click', close);
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && root.classList.contains('is-open')) close();
  });
})();