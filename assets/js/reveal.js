/* Liāna Langa — preloader and letter roll-in. Shared by the static site and the WordPress theme.

   Preloader (#ll-preloader):
     data-mode="dots"  — the name drawn in dots (default); text from data-text
     data-mode="image" — the <img> inside .pl-img is shown instead
   When it leaves, the dots fly on into the hero name, and window gets the event "ll:ready".

   Letter roll: all text starts hidden. When a section comes into view, its headings roll in first
   (random Latvian letters in carmine that settle into the real text); after them the rest of the text,
   one line at a time in reading order, as it scrolls into view. Counters ([data-count]) get the event "ll:show".
   Off for prefers-reduced-motion and in the Elementor editor. Opt out per element: data-no-roll. */
(() => {
  "use strict";
  const root = document.documentElement;
  const LV = "aābcčdeēfgģhiījkķlļmnņoprsštuūvzž", MARK = "āčēģīķļņšūž";
  const pick = (s) => s[(Math.random() * s.length) | 0];
  const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
  const editor = /[?&]elementor-preview=/.test(location.search) || (document.body && document.body.classList.contains("elementor-editor-active"));
  const rollOn = root.classList.contains("ll-roll") && !reduce && !editor;
  const domReady = (fn) => (document.readyState === "loading" ? document.addEventListener("DOMContentLoaded", fn, { once: true }) : fn());

  /* ---------- gate: nothing rolls in before the preloader has left ---------- */
  let gateOpen = false, domDone = false;
  const waiting = [];
  const whenOpen = (fn) => (gateOpen ? fn() : waiting.push(fn));
  const openGate = (detail = {}) => {
    if (gateOpen) return;
    gateOpen = true;
    root.classList.remove("ll-loading");
    window.__llReady = detail;
    dispatchEvent(new CustomEvent("ll:ready", { detail }));
    waiting.splice(0).forEach((f) => f());
  };

  /* ---------- letter roll ---------- */
  const SKIP = "script,style,noscript,textarea,select,option,svg,canvas,iframe,template,[data-count],[data-no-roll],.sr-only,.screen-reader-text,.skip,#ll-preloader,#wpadminbar";
  const GROUP = "section,article,aside,.site-header,.site-footer,.e-con,.elementor-section,.elementor-location-header,.elementor-location-footer";
  const HEADS = "h1,h2,h3";
  const active = [], queue = [];
  let frame = 0, running = false;

  const rollChar = (c) => {
    if (/\s/.test(c)) return c;
    const up = c !== c.toLowerCase();
    const r = Math.random() < 0.55 ? pick(MARK) : pick(LV);
    return up ? r.toUpperCase() : r;
  };
  const step = (it) => {
    if (!it.wrap.isConnected) { it.done(); return true; }
    it.pos += it.speed;
    const n = it.chars.length, p = Math.floor(it.pos), r0 = Math.max(0, Math.min(n, p - it.win)), r1 = Math.min(n, p);
    it.a.nodeValue = it.chars.slice(0, r0).join("");
    it.s.firstChild.nodeValue = it.chars.slice(r0, r1).map(rollChar).join("");
    it.h.firstChild.nodeValue = it.chars.slice(r1).join("");
    if (r0 >= n) { it.wrap.replaceWith(document.createTextNode(it.text)); it.done(); return true; }
    return false;
  };
  /* One line at a time, in reading order: the next text starts only when the current one is done.
     Each text sweeps in line by line (about a quarter of a second per line); a long queue speeds up. */
  /* real line count of a text run: its line boxes on screen */
  const rowsOf = (it) => {
    const tops = new Set();
    for (const r of it.wrap.getClientRects()) if (r.width > 1) tops.add(Math.round(r.top / 4));
    return Math.max(1, tops.size);
  };
  const begin = (it) => {
    const lines = rowsOf(it), perLine = it.head ? 15 : 11;   /* frames per line: about a fifth of a second */
    it.pos = 0; it.win = it.head ? 6 : 5;
    it.speed = Math.max((it.chars.length + it.win) / (lines * perLine), it.head ? .8 : 1.2);
    active.push(it);
  };
  /* texts that are not on screen (scrolled past) appear at once, so the visible ones never wait */
  const offscreen = (it) => {
    if (!it.wrap.isConnected) return true;
    const r = it.wrap.getBoundingClientRect();
    return r.bottom < 0 || r.top > innerHeight;
  };
  const instant = (it) => { if (it.wrap.isConnected) it.wrap.replaceWith(document.createTextNode(it.text)); it.done(); };
  const blockOf = (el) => {   /* nearest box that is not plain inline text (a paragraph, a link button, a list item) */
    for (let e = el; e && e !== document.body; e = e.parentElement) if (getComputedStyle(e).display !== "inline") return e;
    return document.body;
  };
  /* short one-line labels side by side (menu links, buttons, facts) share a row; anything longer goes alone */
  const short = (it) => it.chars.length <= 40 && rowsOf(it) === 1;
  const next = () => {
    while (queue.length && offscreen(queue[0])) instant(queue.shift());
    if (!queue.length) return;
    const first = queue.shift();
    begin(first);
    if (!short(first)) return;
    const top = first.wrap.getBoundingClientRect().top, used = new Set([blockOf(first.el)]);
    while (queue.length && !offscreen(queue[0]) && short(queue[0]) && Math.abs(queue[0].wrap.getBoundingClientRect().top - top) < 10) {
      const b = blockOf(queue[0].el);
      if (used.has(b) || [...used].some((u) => u.contains(b) || b.contains(u))) break;
      used.add(b); begin(queue.shift());
    }
  };
  const loop = () => {
    frame++;
    if (!active.length) next();
    for (let i = active.length - 1; i >= 0; i--) {
      if (offscreen(active[i])) { instant(active[i]); active.splice(i, 1); continue; }
      if (step(active[i])) active.splice(i, 1);
    }
    if (!active.length) next();
    if (active.length || queue.length) requestAnimationFrame(loop); else running = false;
  };
  const kick = () => { if (!running) { running = true; requestAnimationFrame(loop); } };

  let seq = 0;
  /* keep the waiting texts in reading order, whatever order they came into view in */
  const enqueue = (items) => { queue.push(...items); queue.sort((x, y) => x.idx - y.idx); };
  const setupRoll = () => {
    const groups = new Map();
    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
      acceptNode(n) {
        const p = n.parentElement;
        if (!n.nodeValue.trim() || !p || p.closest(SKIP) || p.closest(".ll-r")) return NodeFilter.FILTER_REJECT;
        return NodeFilter.FILTER_ACCEPT;
      },
    });
    const nodes = [];
    while (walker.nextNode()) nodes.push(walker.currentNode);
    const groupOf = (el) => {
      let g = null;
      for (let e = el; e && e !== document.body; e = e.parentElement) if (e.matches(GROUP)) g = e;
      g = g || el.closest("main") || document.body;
      if (!groups.has(g)) groups.set(g, { el: g, heads: [], rest: [], fades: [] });
      return groups.get(g);
    };
    for (const n of nodes) {
      const p = n.parentElement, g = groupOf(p), cs = getComputedStyle(p);
      if (cs.backgroundClip === "text" || cs.webkitBackgroundClip === "text") {   /* gradient text: fade, not roll */
        if (!p.classList.contains("ll-fade")) { p.classList.add("ll-fade"); g.fades.push(p); }
        continue;
      }
      const wrap = document.createElement("span"), a = document.createTextNode(""), s = document.createElement("span"), h = document.createElement("span");
      wrap.className = "ll-r"; s.className = "s"; s.setAttribute("aria-hidden", "true"); h.className = "h";
      s.appendChild(document.createTextNode("")); h.appendChild(document.createTextNode(n.nodeValue));
      wrap.append(a, s, h);
      const it = { idx: seq++, wrap, a, s, h, text: n.nodeValue, chars: [...n.nodeValue], el: p, head: !!p.closest(HEADS), done: () => {} };
      n.replaceWith(wrap);
      (it.head ? g.heads : g.rest).push(it);
    }

    /* the rest of a group: each block starts when it is on screen */
    const byEl = new Map();
    const blockIO = new IntersectionObserver((es) => {
      es.forEach((e) => {
        if (!e.isIntersecting) return;
        blockIO.unobserve(e.target);
        enqueue(byEl.get(e.target) || []); byEl.delete(e.target);
      });
      kick();
    }, { rootMargin: "0px 0px -4% 0px" });
    const startRest = (g) => g.rest.forEach((it) => {
      if (!byEl.has(it.el)) { byEl.set(it.el, []); blockIO.observe(it.el); }
      byEl.get(it.el).push(it);
    });

    const activate = (g) => {
      g.el.classList.remove("ll-wait");
      g.fades.forEach((f) => f.classList.add("is-in"));
      g.el.querySelectorAll("[data-count]").forEach((c) => c.dispatchEvent(new Event("ll:show")));
      if (g.el.matches && g.el.matches("[data-count]")) g.el.dispatchEvent(new Event("ll:show"));
      if (!g.heads.length) { startRest(g); return; }
      let left = g.heads.length;
      g.heads.forEach((it) => { it.done = () => { if (--left === 0) startRest(g); }; });
      enqueue(g.heads);
      kick();
    };
    const groupIO = new IntersectionObserver((es) => es.forEach((e) => {
      if (!e.isIntersecting) return;
      groupIO.unobserve(e.target);
      const g = groups.get(e.target);
      whenOpen(() => activate(g));
    }), { rootMargin: "0px 0px -8% 0px" });
    groups.forEach((g) => { g.el.classList.add("ll-wait"); groupIO.observe(g.el); });
  };

  /* ---------- preloader ---------- */
  const runPreloader = () => {
    const pl = document.getElementById("ll-preloader");
    const waitDom = () => (domDone ? openGate() : setTimeout(waitDom, 30));
    if (!pl || reduce || editor || !root.classList.contains("ll-loading")) {
      if (pl) pl.remove();
      root.classList.remove("ll-loading");
      domReady(() => setTimeout(waitDom, 0));
      return;
    }
    const bar = pl.querySelector(".pl-bar i");
    const mode = pl.dataset.mode === "image" && pl.querySelector("img") ? "image" : "dots";
    let seen = false;
    try { seen = sessionStorage.getItem("ll-seen") === "1"; sessionStorage.setItem("ll-seen", "1"); } catch (_) {}
    const t0 = performance.now(), minT = seen ? 900 : 1800, maxT = 6000;
    let loaded = document.readyState === "complete";
    addEventListener("load", () => { loaded = true; }, { once: true });

    let dots = [], cv, cx, W = 0, H = 0, bt = t0, white = "255,255,255", red = "212,65,78";
    const DPR = Math.min(window.devicePixelRatio || 1, 2);
    const build = () => {
      W = innerWidth; H = innerHeight;
      cv.width = W * DPR; cv.height = H * DPR; cx.setTransform(DPR, 0, 0, DPR, 0, 0);
      const light = root.dataset.theme === "light";
      white = light ? "20,8,11" : "255,255,255"; red = light ? "150,36,46" : "212,65,78";
      const text = (pl.dataset.text || "Liāna Langa").trim();
      const sp = text.indexOf(" ");
      const lines = W < 640 && sp > 0 ? [text.slice(0, sp), text.slice(sp + 1)] : [text];
      const off = document.createElement("canvas"); off.width = W; off.height = H;
      const o = off.getContext("2d");
      const font = (s) => `italic 500 ${s}px "Cormorant Garamond", Georgia, serif`;
      o.font = font(100);
      const wid = Math.max(...lines.map((l) => o.measureText(l).width)) || 1;
      const size = Math.min((W * 0.82 / wid) * 100, H * (lines.length > 1 ? 0.22 : 0.3));
      o.font = font(size); o.fillStyle = "#fff"; o.textAlign = "center"; o.textBaseline = "middle";
      const lh = size * 0.95;
      lines.forEach((l, i) => o.fillText(l, W / 2, H / 2 - H * 0.03 - (lh * (lines.length - 1)) / 2 + lh * i));
      const d = o.getImageData(0, 0, W, H).data;
      let st = W < 700 ? 3 : 4, pts;
      for (;;) {
        pts = [];
        for (let y = 0; y < H; y += st) for (let x = 0; x < W; x += st) if (d[(y * W + x) * 4 + 3] > 140) pts.push([x, y]);
        if (pts.length <= 7000) break;
        st++;
      }
      const old = dots;
      dots = pts.map(([x, y], i) => {
        const q = old[i], ang = Math.random() * Math.PI * 2, r = Math.max(W, H) * (0.3 + Math.random() * 0.5);
        return {
          tx: x, ty: y, sx: q ? q.x : W / 2 + Math.cos(ang) * r, sy: q ? q.y : H / 2 + Math.sin(ang) * r, x: 0, y: 0,
          d: old.length ? 0 : (x / W) * 450 + Math.random() * 280, red: Math.random() < 0.16, z: Math.random() < 0.1 ? 2.6 : 2, ph: Math.random() * 6.3,
        };
      });
      bt = performance.now();
    };
    if (mode === "dots") {
      cv = pl.querySelector("canvas") || pl.insertBefore(document.createElement("canvas"), pl.firstChild);
      cx = cv.getContext("2d");
      const fonts = document.fonts ? document.fonts.load('italic 500 100px "Cormorant Garamond"').catch(() => {}) : Promise.resolve();
      Promise.race([fonts, new Promise((r) => setTimeout(r, 700))]).then(build);
      let rt; addEventListener("resize", () => { if (gateOpen) return; clearTimeout(rt); rt = setTimeout(build, 120); });
    } else pl.classList.add("is-image");

    let prog = 0, raf;
    const draw = (t) => {
      cx.clearRect(0, 0, W, H);
      for (const pass of [0, 1]) {
        cx.fillStyle = `rgba(${pass ? red : white},.92)`;
        for (const p of dots) {
          if (pass === 0) {
            const k = Math.min(1, Math.max(0, (t - bt - p.d) / 1000)), e = 1 - Math.pow(1 - k, 3);
            p.k = k;
            p.x = p.sx + (p.tx - p.sx) * e + (k >= 1 ? Math.sin(t / 650 + p.ph) * 0.7 : 0);
            p.y = p.sy + (p.ty - p.sy) * e + (k >= 1 ? Math.cos(t / 800 + p.ph) * 0.5 : 0);
          }
          if ((p.red || p.k < 0.8) === !!pass) cx.fillRect(p.x, p.y, p.z, p.z);
        }
      }
    };
    const exit = () => {
      if (bar) bar.style.transform = "scaleX(1)";
      pl.classList.add("is-out");
      openGate({ pts: dots.map((p) => [p.x, p.y]) });
      setTimeout(() => { cancelAnimationFrame(raf); pl.remove(); }, 900);
    };
    const tick = (t) => {
      const el = t - t0, ready = loaded && domDone;
      const target = ready ? 1 : Math.min(0.88, el / (minT * 1.6));
      prog += (target - prog) * (ready ? 0.14 : 0.05);
      if (bar) bar.style.transform = `scaleX(${prog.toFixed(4)})`;
      if (dots.length) draw(t);
      const settled = mode === "image" || (dots.length && t - bt > 1950);
      if ((el >= minT && ready && prog > 0.97 && settled) || (el > maxT && domDone)) { exit(); return; }
      raf = requestAnimationFrame(tick);
    };
    raf = requestAnimationFrame(tick);
  };

  /* ---------- boot ---------- */
  runPreloader();
  domReady(() => setTimeout(() => {
    try { if (rollOn) setupRoll(); } catch (e) { document.querySelectorAll(".ll-wait").forEach((g) => g.classList.remove("ll-wait")); }
    root.classList.remove("ll-pre");
    if (!rollOn) {
      root.classList.remove("ll-roll");
      document.querySelectorAll("[data-count]").forEach((c) => c.dispatchEvent(new Event("ll:show")));
    }
    domDone = true;
  }, 0));
})();
