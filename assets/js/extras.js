/* Liāna Langa — interactive extras. Shared by the static site and the WordPress theme.

   .ll-wotd      word of the day (data-words: JSON [["vārds","nozīme"], …])
   [data-dia]    diacritics (ā č ē …) light up and lift on hover; also blockquotes, .hero-lead, .poem-text
   .ll-quiz      “Runā latviski!” game: 30 s timed mode, streak, result image (data-quiz JSON)
   .ll-poem      fridge-poetry board: drag words onto the page, share as a link or a 1080 px image
   .ll-rail      flag line on the left that fills as you read, with a dot per section (built here)
   .book         click a book: it opens in a window (data-title, data-about, data-excerpt, data-link)
   ink           a short carmine ink trail behind the pointer on big headings
   ll:spell      typing in the hero name field makes the background letters spell it (theme.js / main.js)
   .ll-timeline  horizontal Riga City Council timeline: drag, arrows, inline videos
   .ll-audio     poem with audio: words light up as it plays (data-src)
   .essay-grid   cards without an image get as many text lines as fit the height of cards with images */
(() => {
  "use strict";
  const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
  const fine = matchMedia("(hover: hover) and (pointer: fine)").matches;
  const once = (el, k) => { if (!el || el.dataset[k]) return false; el.dataset[k] = "1"; return true; };
  const shuffle = (a) => a.map((v) => [Math.random(), v]).sort((x, y) => x[0] - y[0]).map((v) => v[1]);
  const light = () => document.documentElement.dataset.theme === "light";
  const site = () => location.hostname || "lianalanga.lv";

  const shareOrCopy = async (btn, title, text, url) => {
    try {
      if (navigator.share) { await navigator.share({ title, text, url }); return; }
      await navigator.clipboard.writeText(`${text} ${url}`);
      const old = btn.textContent; btn.textContent = "Saite nokopēta"; setTimeout(() => { btn.textContent = old; }, 1800);
    } catch (_) {}
  };
  const download = (cv, name) => cv.toBlob((b) => {
    const a = document.createElement("a"); a.href = URL.createObjectURL(b); a.download = name; a.click();
    setTimeout(() => URL.revokeObjectURL(a.href), 2000);
  }, "image/png");
  const slug = (s) => s.toLowerCase().replace(/[^\p{L}\p{N}]+/gu, "-").replace(/^-|-$/g, "").slice(0, 40) || "attels";
  /* 1080×1080 share card: dark carmine ground, flag at the bottom */
  const card = (kicker, footer) => {
    const S = 1080, cv = document.createElement("canvas"); cv.width = cv.height = S;
    const g = cv.getContext("2d");
    const grd = g.createRadialGradient(S * .7, S * .25, 0, S * .7, S * .25, S * .9);
    grd.addColorStop(0, "#3a0f15"); grd.addColorStop(1, "#0d0507"); g.fillStyle = grd; g.fillRect(0, 0, S, S);
    g.fillStyle = "#9e3039"; g.fillRect(0, S - 70, S, 28); g.fillRect(0, S - 28, S, 28); g.fillStyle = "#fff"; g.fillRect(0, S - 42, S, 14);
    g.font = '500 30px "JetBrains Mono", monospace'; g.fillStyle = "rgba(255,255,255,.75)"; g.fillText(kicker, 80, 130);
    g.font = 'italic 500 40px "Cormorant Garamond", Georgia, serif'; g.fillStyle = "#fff"; g.fillText(footer, 80, S - 110);
    return { cv, g, S };
  };

  /* ---------- word of the day ---------- */
  const WOTD = [
    ["veldze", "patīkams vēsums, atspirdzinājums"], ["atvasara", "silts, saulains laiks rudenī"],
    ["mijkrēslis", "pustumsa starp dienu un nakti"], ["vakarblāzma", "debesu sārtums pēc saulrieta"],
    ["ausma", "rīta gaisma pirms saullēkta"], ["rasa", "sīki ūdens pilieni uz zāles agrā rītā"],
    ["sarma", "ledus kristāli uz kokiem un vadiem salā"], ["dzintars", "sacietējuši senu koku sveķi, Baltijas zelts"],
    ["velēna", "zemes virskārta, ko satur zāles saknes"], ["šalkoņa", "koku vai jūras troksnis vējā"],
    ["čaukstēt", "sausi un klusi skanēt, kā lapām zem kājām"], ["pūpols", "pūkains kārkla pumpurs pavasarī"],
    ["vizbulīte", "agrs pavasara zieds mežā"], ["smilga", "gara, tieva zāle"],
    ["vārpa", "graudaugu stiebra galotne ar graudiem"], ["kamene", "liela, pūkaina bite"],
    ["dzērve", "liels gājputns ar tālu skanošu balsi"], ["pavards", "vieta mājā, kur kurina uguni"],
    ["dzija", "vērpts pavediens adīšanai"], ["klēts", "ēka graudu un mantu glabāšanai"],
    ["lāsteka", "ledus vārpsta, kas karājas pie jumta malas"], ["putenis", "sniegs, ko nes stiprs vējš"],
    ["zīle", "ozola auglis; arī neliels meža putns"], ["paegle", "kadiķis, mūžzaļš skujkoku krūms"],
  ];
  const initWotd = (el) => {
    if (!once(el, "llWotd")) return;
    let list = WOTD;
    try { const d = JSON.parse(el.dataset.words || "null"); if (Array.isArray(d) && d.length) list = d; } catch (_) {}
    const day = Math.floor((Date.now() - new Date().getTimezoneOffset() * 60000) / 864e5);
    const [w, m] = list[day % list.length];
    const wEl = el.querySelector(".wotd-w"), mEl = el.querySelector(".wotd-m"), btn = el.querySelector(".wotd-share");
    if (wEl) wEl.textContent = w;
    if (mEl) mEl.textContent = m || "";
    if (btn) btn.addEventListener("click", () => shareOrCopy(btn, "Vārds dienai", `Vārds dienai: ${w}${m ? " — " + m : ""}.`, location.origin + location.pathname));
  };

  /* ---------- diacritics light up on hover ---------- */
  const DIA = /[āčēģīķļņšūžĀČĒĢĪĶĻŅŠŪŽ]/;
  const DIA_SEL = "[data-dia], blockquote, .hero-lead, .poem-text";
  const diaWrap = (el) => {
    if (el.dataset.llDia) return true;
    if (el.querySelector(".ll-r")) return false;          /* still rolling in: try on the next hover */
    const w = document.createTreeWalker(el, NodeFilter.SHOW_TEXT), nodes = [];
    while (w.nextNode()) if (DIA.test(w.currentNode.nodeValue)) nodes.push(w.currentNode);
    nodes.forEach((n) => {
      const f = document.createDocumentFragment();
      n.nodeValue.split(/([āčēģīķļņšūžĀČĒĢĪĶĻŅŠŪŽ])/).forEach((part) => {
        if (!part) return;
        if (part.length === 1 && DIA.test(part)) { const s = document.createElement("span"); s.className = "dia"; s.textContent = part; f.appendChild(s); }
        else f.appendChild(document.createTextNode(part));
      });
      n.replaceWith(f);
    });
    el.querySelectorAll(".dia").forEach((s, i) => s.style.setProperty("--i", Math.min(i, 40)));
    el.dataset.llDia = "1";
    return true;
  };
  const initDia = () => {
    if (reduce) return;
    document.addEventListener("pointerover", (e) => {
      const el = e.target.closest && e.target.closest(DIA_SEL);
      if (el && diaWrap(el)) el.classList.add("dia-on");
    });
    document.addEventListener("pointerout", (e) => {
      const el = e.target.closest && e.target.closest(DIA_SEL);
      if (el && !(e.relatedTarget && el.contains(e.relatedTarget))) el.classList.remove("dia-on");
    });
  };

  /* ---------- quiz ---------- */
  const LEVELS = [
    [1, "Dzintara līmenis", "Izcili! Tava latviešu valoda ir tīra kā dzintars."],
    [.7, "Sudraba līmenis", "Ļoti labi! Vēl daži vārdi, un būsi valodas sargs."],
    [.4, "Bronzas līmenis", "Labs sākums. Runā latviski katru dienu!"],
    [0, "Pirmais solis", "Katrs vārds ir solis. Mēģini vēlreiz!"],
  ];
  const initQuiz = (root) => {
    if (!once(root, "llQuiz")) return;
    let QUIZ = [];
    try { QUIZ = JSON.parse(root.dataset.quiz || "[]"); } catch (_) {}
    if (!QUIZ.length) return;
    const q$ = (c) => root.querySelector(c);
    const word = q$(".q-word"), opts = q$(".q-options"), step = q$(".q-step"), score = q$(".q-score"), end = q$(".q-end"),
      result = q$(".q-result"), share = q$(".q-share"), again = q$(".q-again"), top = q$(".quiz-top");
    const mk = (tag, cls, html) => { const e = document.createElement(tag); e.className = cls; if (html) e.innerHTML = html; return e; };
    const modes = mk("div", "quiz-modes");
    const mode = mk("button", "q-mode"); mode.type = "button"; mode.setAttribute("aria-pressed", "false"); mode.textContent = "Ar laiku: 30 sekundes";
    const streakEl = mk("span", "q-streak");
    modes.append(mode, streakEl);
    const bar = mk("div", "q-time", "<i></i>");
    top.before(modes); top.after(bar);
    const save = mk("button", "btn btn-line q-save"); save.type = "button"; save.textContent = "Lejupielādēt attēlu"; save.setAttribute("data-magnet", "");
    again.before(save);

    const LIMIT = 30000;
    let order, i, pts, streak, best, timed = false, deadline = 0, raf = 0, over = false, timeUp = false;
    const level = () => LEVELS.find((l) => pts / order.length >= l[0]);
    const setStreak = () => { streakEl.textContent = streak > 1 ? `Sērija: ${streak}` : ""; streakEl.classList.toggle("hot", streak > 2); };
    const show = () => {
      const q = order[i];
      step.textContent = `${i + 1} / ${order.length}`; score.textContent = `${pts} punkti`; setStreak();
      word.textContent = q.w; opts.replaceChildren();
      shuffle([q.a, ...q.x]).forEach((o) => {
        const b = document.createElement("button"); b.type = "button"; b.textContent = o; b.dataset.v = o;
        b.addEventListener("click", () => {
          if (over) return;
          opts.querySelectorAll("button").forEach((x) => { x.disabled = true; if (x.dataset.v === q.a) x.classList.add("ok"); });
          if (o === q.a) { pts++; streak++; best = Math.max(best, streak); } else { b.classList.add("no"); streak = 0; }
          score.textContent = `${pts} punkti`; setStreak();
          setTimeout(() => { if (over) return; i++; i < order.length ? show() : finish(); }, timed ? 450 : 900);
        });
        opts.appendChild(b);
      });
    };
    const finish = (byTime = false) => {
      over = true; timeUp = byTime; cancelAnimationFrame(raf);
      const [, title, text] = level();
      word.textContent = `${pts} / ${order.length}`; opts.replaceChildren(); step.textContent = byTime ? "Laiks beidzies" : "Rezultāts";
      result.innerHTML = "";
      const t = document.createElement("strong"); t.textContent = title + ". ";
      result.append(t, document.createTextNode(text + (best > 1 ? ` Garākā sērija: ${best}.` : "")));
      end.hidden = false;
    };
    const tick = () => {
      const left = Math.max(0, deadline - performance.now());
      bar.firstChild.style.transform = `scaleX(${left / LIMIT})`;
      bar.classList.toggle("low", left < 8000);
      if (left <= 0) finish(true); else raf = requestAnimationFrame(tick);
    };
    const start = () => {
      order = shuffle(QUIZ); i = 0; pts = 0; streak = 0; best = 0; over = false; end.hidden = true;
      share.textContent = "Dalīties ar rezultātu";
      root.classList.toggle("is-timed", timed);
      cancelAnimationFrame(raf);
      if (timed) { deadline = performance.now() + LIMIT; raf = requestAnimationFrame(tick); }
      show();
    };
    mode.addEventListener("click", () => { timed = !timed; mode.setAttribute("aria-pressed", String(timed)); start(); });
    again.addEventListener("click", start);
    share.addEventListener("click", () => {
      const base = (root.dataset.share || "Es ieguvu {score}/{total} spēlē “Runā latviski!”.").replace("{score}", pts).replace("{total}", order.length);
      const sec = root.closest("section");
      shareOrCopy(share, "Runā latviski!", `${base} ${level()[1]}.`, location.origin + location.pathname + (sec && sec.id ? "#" + sec.id : ""));
    });
    save.addEventListener("click", () => {
      const { cv, g, S } = card("RUNĀ LATVISKI!", `${site()} · Runā latviski!`);
      const [, title] = level();
      g.fillStyle = "#fff"; g.font = 'italic 500 330px "Cormorant Garamond", Georgia, serif';
      g.fillText(`${pts}/${order.length}`, 70, 520);
      g.fillStyle = "#d4414e"; g.font = 'italic 500 84px "Cormorant Garamond", Georgia, serif'; g.fillText(title, 80, 660);
      g.fillStyle = "rgba(255,255,255,.8)"; g.font = '500 30px "JetBrains Mono", monospace';
      g.fillText([timed ? (timeUp ? "30 sekundēs (laiks beidzās)" : "30 sekundēs") : "", best > 1 ? `garākā sērija: ${best}` : ""].filter(Boolean).join(" · ").toUpperCase(), 80, 740);
      download(cv, `runa-latviski-${pts}-no-${order.length}.png`);
    });
    start();
  };

  /* ---------- fridge poetry ---------- */
  const POEM_WORDS = ("valoda vārds dzintars jūra zeme debesis sirds gaisma ēna nakts rīts vakars mežs upe akmens putns vējš lietus sniegs uguns " +
    "maize māja ceļš logs zvaigzne saule mēness liepa ozols rasa atmiņa klusums dziesma brīvība laiks sapnis balss māte pilsēta Rīga dzimtene " +
    "vasara ziema rudens ir būs bija dzied deg zied aug gaida sauc atceras klusē lido krīt mirdz elpo runā sargā mīl nāk " +
    "es tu mēs mans tava mūsu un bet kā kur kad vēl jau nekad vienmēr šodien klusi tālu tuvu viss balts sarkans silts jauns tikai bez ar pār zem").split(" ");
  const initPoem = (root) => {
    if (!once(root, "llPoem")) return;
    const board = root.querySelector(".poem-board"), tray = root.querySelector(".poem-tray");
    if (!board || !tray) return;
    let words = (root.dataset.words || "").split(/[,\n]/).map((s) => s.trim()).filter(Boolean);
    if (words.length < 8) words = POEM_WORDS;
    const tile = (w) => {
      const t = document.createElement("button");
      t.type = "button"; t.className = "tile"; t.textContent = w; t.dataset.word = w; t.setAttribute("data-no-roll", "");
      t.style.setProperty("--r", (Math.random() * 4 - 2).toFixed(2) + "deg");
      return t;
    };
    const fillTray = () => tray.replaceChildren(...shuffle(words).slice(0, root.clientWidth < 600 ? 20 : 30).map(tile));
    const update = () => root.classList.toggle("has-poem", !!board.querySelector(".tile"));
    const put = (t, x, y) => {   /* x, y in px from the board's corner */
      const br = board.getBoundingClientRect();
      board.appendChild(t);
      t.classList.remove("dragging"); t.style.position = ""; t.style.width = "";
      const tw = t.offsetWidth, th = t.offsetHeight;
      const px = Math.max(0, Math.min(br.width - tw, x)), py = Math.max(0, Math.min(br.height - th, y));
      t.style.left = (px / br.width * 100).toFixed(2) + "%"; t.style.top = (py / br.height * 100).toFixed(2) + "%";
      update();
    };
    const back = (t) => { t.classList.remove("dragging"); t.style.cssText = `--r:${t.style.getPropertyValue("--r")}`; tray.prepend(t); update(); };
    const next = () => {  /* the next free place, line by line */
      const br = board.getBoundingClientRect(), placed = [...board.querySelectorAll(".tile")];
      if (!placed.length) return [24, 24];
      const last = placed[placed.length - 1], lr = last.getBoundingClientRect();
      const x = lr.right - br.left + 10, y = lr.top - br.top;
      return x > br.width - 120 ? [24, y + lr.height + 14] : [x, y];
    };
    const inside = (el, e) => { const r = el.getBoundingClientRect(); return e.clientX >= r.left && e.clientX <= r.right && e.clientY >= r.top && e.clientY <= r.bottom; };
    let drag = null;
    root.addEventListener("pointerdown", (e) => {
      const t = e.target.closest(".tile");
      if (!t || e.button > 0) return;
      const r = t.getBoundingClientRect();
      drag = { t, dx: e.clientX - r.left, dy: e.clientY - r.top, sx: e.clientX, sy: e.clientY, moved: false };
      t.setPointerCapture(e.pointerId);
    });
    root.addEventListener("pointermove", (e) => {
      if (!drag) return;
      if (!drag.moved) {
        if (Math.hypot(e.clientX - drag.sx, e.clientY - drag.sy) < 5) return;
        drag.moved = true;
        const r = drag.t.getBoundingClientRect();
        drag.t.style.width = r.width + "px"; drag.t.classList.add("dragging"); drag.t.style.position = "fixed";
      }
      e.preventDefault();
      drag.t.style.left = e.clientX - drag.dx + "px"; drag.t.style.top = e.clientY - drag.dy + "px";
      board.classList.toggle("is-over", inside(board, e));
    });
    const drop = (e) => {
      if (!drag) return;
      const { t, moved } = drag; drag = null; board.classList.remove("is-over");
      if (!moved) { if (t.parentElement === board) back(t); else put(t, ...next()); return; }
      if (inside(board, e)) { const br = board.getBoundingClientRect(), tr = t.getBoundingClientRect(); put(t, tr.left - br.left, tr.top - br.top); }
      else back(t);
    };
    root.addEventListener("pointerup", drop);
    root.addEventListener("pointercancel", (e) => { if (drag) { back(drag.t); drag = null; } });
    root.addEventListener("click", (e) => {   /* keyboard: Enter / Space on a word */
      const t = e.target.closest(".tile");
      if (!t || e.detail !== 0) return;
      if (t.parentElement === board) back(t); else put(t, ...next());
    });
    const btn = (c) => root.querySelector(c);
    btn(".poem-new") && btn(".poem-new").addEventListener("click", fillTray);
    btn(".poem-clear") && btn(".poem-clear").addEventListener("click", () => { board.replaceChildren(); update(); });
    const encode = () => [...board.querySelectorAll(".tile")].map((t) => [t.dataset.word, Math.round(parseFloat(t.style.left)), Math.round(parseFloat(t.style.top))].join("*")).join("~");
    const flash = (b, txt) => { const o = b.textContent; b.textContent = txt; setTimeout(() => { b.textContent = o; }, 1800); };
    const shareBtn = btn(".poem-share"), saveBtn = btn(".poem-save");
    shareBtn && shareBtn.addEventListener("click", () => {
      if (!board.querySelector(".tile")) { flash(shareBtn, "Vispirms saliec dzejoli"); return; }
      const u = new URL(location.href); u.searchParams.set("dzejolis", encode()); u.hash = root.closest("section") ? root.closest("section").id : "";
      shareOrCopy(shareBtn, "Mans dzejolis", "Es saliku dzejoli no latviešu vārdiem. Saliec arī tu:", u.toString());
    });
    saveBtn && saveBtn.addEventListener("click", () => {
      const tiles = [...board.querySelectorAll(".tile")];
      if (!tiles.length) { flash(saveBtn, "Vispirms saliec dzejoli"); return; }
      const { cv, g, S } = card("MANS DZEJOLIS", `${site()} · Dzejolis no taviem vārdiem`);
      /* zoom to the poem itself: its words' bounding box, centred in the card */
      const rs = tiles.map((t) => t.getBoundingClientRect());
      const L = Math.min(...rs.map((r) => r.left)), T = Math.min(...rs.map((r) => r.top));
      const bw = Math.max(...rs.map((r) => r.right)) - L, bh = Math.max(...rs.map((r) => r.bottom)) - T;
      const k = Math.min(920 / bw, 700 / bh, 3.2);
      const ox = 80 + (920 - bw * k) / 2, oy = 200 + (700 - bh * k) / 2;
      const br = { left: L, top: T };
      tiles.forEach((t) => {
        const r = t.getBoundingClientRect(), x = ox + (r.left - br.left) * k, y = oy + (r.top - br.top) * k;
        const fs = parseFloat(getComputedStyle(t).fontSize) * k;
        g.save(); g.translate(x, y); g.rotate(parseFloat(t.style.getPropertyValue("--r")) * Math.PI / 180);
        g.font = `italic 500 ${fs}px "Cormorant Garamond", Georgia, serif`;
        const w = g.measureText(t.dataset.word).width + fs * .9, h = fs * 1.5;
        g.fillStyle = "rgba(0,0,0,.35)"; g.fillRect(4, 6, w, h);
        g.fillStyle = "#f6eeee"; g.fillRect(0, 0, w, h);
        g.fillStyle = "#161616"; g.textBaseline = "middle"; g.fillText(t.dataset.word, fs * .45, h / 2 + 1);
        g.restore();
      });
      download(cv, "dzejolis-" + slug(tiles.slice(0, 4).map((t) => t.dataset.word).join(" ")) + ".png");
    });
    fillTray();
    /* a shared poem: ?dzejolis=vārds*x*y~vārds*x*y */
    const shared = new URLSearchParams(location.search).get("dzejolis");
    if (shared) {
      requestAnimationFrame(() => {
        const br = board.getBoundingClientRect();
        shared.split("~").slice(0, 40).forEach((p) => {
          const [w, x, y] = p.split("*");
          if (!w || !/^[\p{L}\p{N}'’-]{1,24}$/u.test(w)) return;
          put(tile(w), (+x || 0) / 100 * br.width, (+y || 0) / 100 * br.height);
        });
      });
    }
  };

  /* ---------- flag rail ---------- */
  const initRail = () => {
    if (document.querySelector(".ll-rail")) return;
    const secs = [...document.querySelectorAll("main section[id]")].filter((s) => s.offsetHeight > 160);
    if (secs.length < 3) return;
    const nav = document.createElement("nav");
    nav.className = "ll-rail"; nav.setAttribute("aria-label", "Sadaļas lapā"); nav.setAttribute("data-no-roll", "");
    nav.innerHTML = '<span class="rail-track" aria-hidden="true"><i></i></span>';
    const items = secs.map((s, i) => {
      const k = s.querySelector(".kicker"), h = s.querySelector("h2");
      const kt = k ? k.textContent.trim() : "";
      const num = (kt.match(/^(\d+)/) || [])[1] || String(i).padStart(2, "0");
      const label = s.classList.contains("hero") ? "Sākums" : (kt.replace(/^\s*\d+\s*\/\s*/, "") || (h ? h.textContent : s.id)).trim();
      const a = document.createElement("a");
      a.href = "#" + s.id;
      a.innerHTML = "<b></b><span></span>";
      a.firstChild.textContent = s.classList.contains("hero") ? "00" : num; a.lastChild.textContent = label.slice(0, 30);
      nav.appendChild(a);
      return { s, a };
    });
    document.body.appendChild(nav);
    const fill = nav.querySelector(".rail-track i");
    let max = 1;
    const layout = () => {
      max = Math.max(1, document.documentElement.scrollHeight - innerHeight);
      items.forEach(({ s, a }) => a.style.setProperty("--y", Math.min(1, Math.max(0, (s.getBoundingClientRect().top + scrollY) / max))));
      onScroll();
    };
    const onScroll = () => {
      fill.style.transform = `scaleY(${Math.min(1, scrollY / max)})`;
      let cur = 0;
      items.forEach(({ s }, i) => { if (s.getBoundingClientRect().top < innerHeight * .4) cur = i; });
      items.forEach(({ a }, i) => { a.classList.toggle("is-current", i === cur); a.classList.toggle("is-past", i < cur); if (i === cur) a.setAttribute("aria-current", "true"); else a.removeAttribute("aria-current"); });
    };
    layout();
    addEventListener("scroll", onScroll, { passive: true });
    let rt; addEventListener("resize", () => { clearTimeout(rt); rt = setTimeout(layout, 150); });
    addEventListener("load", layout);
    setTimeout(layout, 2500);
  };

  /* ---------- books open in a window ---------- */
  let dlg = null;
  const openBook = (b) => {
    if (!dlg) {
      dlg = document.createElement("dialog");
      dlg.className = "ll-book-dialog";
      dlg.setAttribute("data-no-roll", "");
      dlg.innerHTML = '<div class="bd-inner"><div class="bd-book"><div class="cover bd-cover"><span class="cover-title"></span><span class="cover-author">Liāna Langa</span></div></div>' +
        '<div class="bd-text"><p class="bd-meta"></p><h3 class="bd-title"></h3><p class="bd-about"></p><blockquote class="bd-excerpt" data-dia></blockquote><p class="bd-links"></p></div>' +
        '<button class="bd-close" type="button" aria-label="Aizvērt">×</button></div>';
      document.body.appendChild(dlg);
      dlg.querySelector(".bd-close").addEventListener("click", () => dlg.close());
      dlg.addEventListener("click", (e) => { if (e.target === dlg) dlg.close(); });
      dlg.addEventListener("close", () => dlg.classList.remove("is-open"));
    }
    const d = b.dataset, $ = (c) => dlg.querySelector(c);
    const title = d.title || (b.querySelector(".cover-title") || {}).textContent || "";
    $(".bd-book").setAttribute("style", b.getAttribute("style") || "");
    const cov = $(".bd-cover");
    cov.classList.toggle("has-img", !!d.cover);
    cov.replaceChildren();
    if (d.cover) {
      const bg = document.createElement("span"), img = document.createElement("img");
      bg.className = "cover-bg"; bg.style.backgroundImage = `url("${d.cover.replace(/"/g, "%22")}")`;
      img.className = "cover-img"; img.src = d.cover; img.alt = `Grāmatas “${title}” vāks`;
      cov.append(bg, img);
    } else {
      const t = document.createElement("span"), au = document.createElement("span");
      t.className = "cover-title"; t.textContent = title; au.className = "cover-author"; au.textContent = "Liāna Langa";
      cov.append(t, au);
    }
    $(".bd-title").textContent = title;
    $(".bd-meta").textContent = d.meta || "";
    $(".bd-about").textContent = d.about || ""; $(".bd-about").hidden = !d.about;
    const ex = $(".bd-excerpt"); ex.textContent = d.excerpt || ""; ex.hidden = !d.excerpt; delete ex.dataset.llDia;
    const links = $(".bd-links"); links.replaceChildren();
    if (d.link) {
      const a = document.createElement("a"); a.className = "btn btn-solid btn-sm"; a.href = d.link; a.target = "_blank"; a.rel = "noopener";
      a.textContent = d.linkText || "Vairāk par grāmatu"; links.appendChild(a);
    }
    links.hidden = !d.link;
    dlg.showModal();
    requestAnimationFrame(() => requestAnimationFrame(() => dlg.classList.add("is-open")));
  };
  const initBooks = (root) => root.querySelectorAll(".book").forEach((b) => {
    if (!once(b, "llBook") || typeof HTMLDialogElement === "undefined") return;
    b.tabIndex = 0; b.setAttribute("role", "button"); b.setAttribute("aria-haspopup", "dialog");
    b.setAttribute("aria-label", (b.dataset.title || "Grāmata") + ": atvērt");
    b.addEventListener("click", () => openBook(b));
    b.addEventListener("keydown", (e) => { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); openBook(b); } });
  });

  /* ---------- ink trail on headings ---------- */
  const initInk = () => {
    if (!fine || reduce) return;
    const cv = document.createElement("canvas"); cv.className = "ll-ink"; cv.setAttribute("aria-hidden", "true");
    document.body.appendChild(cv);
    const g = cv.getContext("2d"), DPR = Math.min(window.devicePixelRatio || 1, 2);
    let W, H, pts = [], running = false;
    const resize = () => { W = innerWidth; H = innerHeight; cv.width = W * DPR; cv.height = H * DPR; g.setTransform(DPR, 0, 0, DPR, 0, 0); };
    resize(); addEventListener("resize", resize);
    const LIFE = 750;
    const draw = () => {
      const now = performance.now();
      pts = pts.filter((p) => now - p.t < LIFE);
      g.clearRect(0, 0, W, H); g.lineCap = "round"; g.lineJoin = "round";
      const rgb = light() ? "168,50,60" : "212,65,78";
      for (let i = 1; i < pts.length; i++) {
        const a = pts[i - 1], b = pts[i];
        if (b.t - a.t > 80) continue;
        const age = (now - b.t) / LIFE, speed = Math.min(1, Math.hypot(b.x - a.x, b.y - a.y) / 40);
        g.strokeStyle = `rgba(${rgb},${(1 - age) * .5})`;
        g.lineWidth = (1 - age) * (7 - speed * 4) + .6;
        g.beginPath(); g.moveTo(a.x, a.y); g.lineTo(b.x, b.y); g.stroke();
      }
      if (pts.length) requestAnimationFrame(draw); else { running = false; g.clearRect(0, 0, W, H); }
    };
    document.addEventListener("pointermove", (e) => {
      const t = e.target;
      if (!t.closest || !t.closest("main h1, main h2, .ll-ink-zone")) return;
      pts.push({ x: e.clientX, y: e.clientY, t: performance.now() });
      if (!running) { running = true; requestAnimationFrame(draw); }
    }, { passive: true });
  };

  /* ---------- background letters spell the typed word ---------- */
  const initSpell = () => {
    let to;
    document.addEventListener("input", (e) => {
      const t = e.target;
      if (!t.matches || !t.matches(".word-input, #word")) return;
      const hero = t.closest(".hero"), txt = hero && hero.querySelector(".hero-text"), por = hero && hero.querySelector(".portrait");
      let anchor = null;
      if (txt && por) {
        /* the empty column between the text and the portrait */
        const right = Math.max(...[...txt.querySelectorAll(".hero-lead, .word-form, .word-row, .wotd")].map((el) => el.getBoundingClientRect().right), 0);
        const rp = por.getBoundingClientRect(), gap = rp.left - right;
        if (right && gap > 110) anchor = { x: right + gap / 2, y: Math.max(rp.top + 10, 90) };
      }
      const text = t.value.replace(/\s+/g, "").slice(0, 12);
      clearTimeout(to);
      to = setTimeout(() => dispatchEvent(new CustomEvent("ll:spell", { detail: { text, anchor } })), 120);
    });
  };

  /* ---------- council timeline ---------- */
  const initTimeline = (root) => {
    if (!once(root, "llTl")) return;
    const track = root.querySelector(".tl-track");
    if (!track) return;
    const sec = root.closest("section") || root;
    const fill = root.querySelector(".tl-line i");
    const upd = () => {
      const m = track.scrollWidth - track.clientWidth;
      if (fill) fill.style.transform = `scaleX(${m > 0 ? Math.max(.06, track.scrollLeft / m) : 1})`;
      sec.classList.toggle("tl-start", track.scrollLeft < 4); sec.classList.toggle("tl-end", track.scrollLeft > m - 4);
    };
    track.addEventListener("scroll", upd, { passive: true }); addEventListener("resize", upd); upd();
    const stepBy = (dir) => { const it = track.querySelector(".tl-item"); track.scrollBy({ left: dir * (it ? it.offsetWidth + 24 : 320), behavior: reduce ? "auto" : "smooth" }); };
    sec.querySelectorAll(".tl-prev").forEach((b) => b.addEventListener("click", () => stepBy(-1)));
    sec.querySelectorAll(".tl-next").forEach((b) => b.addEventListener("click", () => stepBy(1)));
    let d = null, moved = false;
    track.addEventListener("pointerdown", (e) => { if (e.pointerType !== "mouse" || e.button) return; d = { x: e.clientX, s: track.scrollLeft }; moved = false; });
    addEventListener("pointermove", (e) => {
      if (!d) return;
      const dx = e.clientX - d.x;
      if (Math.abs(dx) > 4) { moved = true; track.classList.add("is-drag"); }
      if (moved) track.scrollLeft = d.s - dx;
    });
    addEventListener("pointerup", () => { d = null; track.classList.remove("is-drag"); });
    track.addEventListener("click", (e) => { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);
    track.querySelectorAll(".tl-video[data-id]").forEach((v) => v.addEventListener("click", (e) => {
      if (e.metaKey || e.ctrlKey || e.shiftKey) return;
      e.preventDefault();
      if (v.querySelector("iframe")) return;
      const f = document.createElement("iframe");
      f.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(v.dataset.id)}?autoplay=1&rel=0`;
      f.title = v.getAttribute("aria-label") || "Video"; f.allow = "autoplay; encrypted-media; picture-in-picture; fullscreen"; f.allowFullscreen = true;
      v.replaceChildren(f);
    }));
    track.addEventListener("keydown", (e) => { if (e.key === "ArrowRight") stepBy(1); if (e.key === "ArrowLeft") stepBy(-1); });
  };

  /* ---------- poem with audio ---------- */
  const initAudio = (root) => {
    if (!once(root, "llAudio")) return;
    const src = root.dataset.src, txt = root.querySelector(".poem-text"), btn = root.querySelector(".audio-play");
    if (!src || !txt || !btn) return;
    const w = document.createTreeWalker(txt, NodeFilter.SHOW_TEXT), nodes = [];
    while (w.nextNode()) nodes.push(w.currentNode);
    nodes.forEach((n) => {
      const f = document.createDocumentFragment();
      n.nodeValue.split(/(\s+)/).forEach((p) => {
        if (!p) return;
        if (/^\s+$/.test(p)) f.appendChild(document.createTextNode(p));
        else { const s = document.createElement("span"); s.className = "w"; s.textContent = p; f.appendChild(s); }
      });
      n.replaceWith(f);
    });
    const words = [...txt.querySelectorAll(".w")], cum = [];
    let tot = 0; words.forEach((s) => { tot += s.textContent.length + 1; cum.push(tot); });
    const audio = new Audio(); audio.preload = "metadata"; audio.src = src;
    const bar = root.querySelector(".audio-bar i");
    let raf = 0;
    const paint = () => {
      const f = audio.duration ? audio.currentTime / audio.duration : 0, at = f * tot;
      let idx = cum.findIndex((c) => c > at); if (idx < 0) idx = words.length;
      words.forEach((s, j) => { s.classList.toggle("on", j < idx); s.classList.toggle("now", j === idx && !audio.paused); });
      if (bar) bar.style.transform = `scaleX(${f})`;
      if (!audio.paused) raf = requestAnimationFrame(paint);
    };
    const setBtn = () => {
      const playing = !audio.paused;
      root.classList.toggle("is-playing", playing);
      btn.setAttribute("aria-pressed", String(playing)); btn.setAttribute("aria-label", playing ? "Pauze" : "Atskaņot");
    };
    btn.addEventListener("click", () => { if (audio.paused) audio.play().catch(() => {}); else audio.pause(); });
    audio.addEventListener("play", () => { setBtn(); cancelAnimationFrame(raf); paint(); });
    audio.addEventListener("pause", () => { setBtn(); paint(); });
    audio.addEventListener("ended", () => { setBtn(); paint(); });
    words.forEach((s, j) => s.addEventListener("click", () => {
      if (!audio.duration) return;
      audio.currentTime = (j ? cum[j - 1] / tot : 0) * audio.duration; if (audio.paused) audio.play().catch(() => {}); else paint();
    }));
  };

  /* ---------- news cards: text fills the height of cards with images ---------- */
  const fitExcerpts = () => document.querySelectorAll(".essay-grid").forEach((grid) => {
    const cards = [...grid.querySelectorAll(".essay")];
    const plain = cards.filter((c) => !c.classList.contains("has-img") && c.querySelector(".ex > span"));
    if (!plain.length) return;
    const imgs = cards.filter((c) => c.classList.contains("has-img"));
    grid.classList.add("ll-measure");
    plain.forEach((c) => c.style.setProperty("--ex-lines", "3"));
    const ref = imgs.length ? Math.max(...imgs.map((c) => c.offsetHeight)) : 0;
    plain.forEach((c) => {
      const ex = c.querySelector(".ex > span"), lh = parseFloat(getComputedStyle(ex).lineHeight) || 24;
      const extra = ref ? Math.floor((ref - c.offsetHeight) / lh) : 4;
      c.style.setProperty("--ex-lines", String(Math.max(3, Math.min(18, 3 + extra))));
    });
    grid.classList.remove("ll-measure");
  });
  const initExcerpts = () => {
    if (!document.querySelector(".essay-grid .ex")) return;
    fitExcerpts();
    let rt; addEventListener("resize", () => { clearTimeout(rt); rt = setTimeout(fitExcerpts, 150); });
    addEventListener("load", fitExcerpts);
    document.querySelectorAll(".essay-grid img").forEach((i) => { if (!i.complete) i.addEventListener("load", fitExcerpts, { once: true }); });
    if (document.fonts) document.fonts.ready.then(fitExcerpts);
  };

  /* ---------- boot ---------- */
  const initWithin = (root) => {
    root.querySelectorAll(".ll-wotd").forEach(initWotd);
    root.querySelectorAll(".ll-quiz").forEach(initQuiz);
    root.querySelectorAll(".ll-poem").forEach(initPoem);
    root.querySelectorAll(".ll-timeline").forEach(initTimeline);
    root.querySelectorAll(".ll-audio").forEach(initAudio);
    initBooks(root);
  };
  const boot = () => {
    initWithin(document);
    initDia(); initInk(); initSpell(); initExcerpts();
    if (!document.body.classList.contains("elementor-editor-active") && !/[?&]elementor-preview=/.test(location.search)) initRail();
  };
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot); else boot();

  let elHooked = false;
  const hookElementor = () => {
    if (elHooked || !window.elementorFrontend || !elementorFrontend.hooks) return;
    elHooked = true;
    ["ll-hero", "ll-books", "ll-essays", "ll-quiz", "ll-poem", "ll-timeline", "ll-audio"].forEach((n) => {
      elementorFrontend.hooks.addAction(`frontend/element_ready/${n}.default`, ($s) => { initWithin($s[0] || $s); fitExcerpts(); });
    });
  };
  window.addEventListener("elementor/frontend/init", hookElementor);
  if (window.jQuery) window.jQuery(window).on("elementor/frontend/init", hookElementor);
  hookElementor();
})();
