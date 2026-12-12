/* Liāna Langa — WordPress tēmas interaktīvie efekti.
   Globāli: tēmas pārslēgs, fona burtu lauks, kursors, progress, izvēlne, magnēts/slīpums/prožektors.
   Katram logrīkam: daļiņu vārds, video, spēle, virsrakstu atšifrēšana, skaitītāji.
   Darbojas arī Elementor redaktorā (frontend/element_ready). */
(() => {
  "use strict";
  /* English version (<html lang="en…">): texts the script writes itself */
  const EN = {
    "Ieslēgt tumšo režīmu": "Switch to dark mode", "Ieslēgt gaišo režīmu": "Switch to light mode",
    "Aizvērt izvēlni": "Close menu", "Atvērt izvēlni": "Open menu",
    "MANS LATVIEŠU VĀRDS": "MY LATVIAN WORD", " · Runā latviski!": " · Runā latviski!", "Saite nokopēta": "Link copied",
  };
  const T = (s) => ((document.documentElement.lang || "").slice(0, 2) === "en" && EN[s]) || s;
  const LV = "aābcčdeēfgģhiījkķlļmnņoprsštuūvzžAĀBCČDEĒFGĢHIĪJKĶLĻMNŅOPRSŠTUŪVZŽ";
  const LV_MARKED = "āčēģīķļņšūž";
  const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
  const fine = matchMedia("(hover: hover) and (pointer: fine)").matches;
  const DPR = Math.min(window.devicePixelRatio || 1, 1.5);
  const rand = (a, b) => a + Math.random() * (b - a);
  const pick = (s) => s[(Math.random() * s.length) | 0];
  const once = (el, key) => { if (!el || el.dataset[key]) return false; el.dataset[key] = "1"; return true; };

  /* ---------- theme ---------- */
  const FG = { rgb: "246,238,238", light: false };
  const readTheme = () => {
    FG.rgb = getComputedStyle(document.documentElement).getPropertyValue("--fg-rgb").trim() || "246,238,238";
    FG.light = document.documentElement.dataset.theme === "light";
  };
  const initThemeToggle = () => {
    const btn = document.getElementById("theme-toggle"), meta = document.querySelector('meta[name="theme-color"]');
    const sync = () => {
      const light = document.documentElement.dataset.theme === "light";
      if (btn) { btn.setAttribute("aria-pressed", String(light)); btn.setAttribute("aria-label", light ? T("Ieslēgt tumšo režīmu") : T("Ieslēgt gaišo režīmu")); }
      if (meta) meta.setAttribute("content", light ? "#fbf8f8" : "#0d0507");
      readTheme();
    };
    if (!document.documentElement.dataset.theme) document.documentElement.dataset.theme = "dark";
    sync();
    if (btn) btn.addEventListener("click", () => {
      const next = document.documentElement.dataset.theme === "light" ? "dark" : "light";
      document.documentElement.dataset.theme = next;
      try { localStorage.setItem("theme", next); } catch (_) {}
      sync(); window.dispatchEvent(new Event("themechange"));
    });
  };

  /* ---------- pointer ---------- */
  const P = { x: innerWidth / 2, y: innerHeight * 0.4, sx: innerWidth / 2, sy: innerHeight * 0.4, active: false };
  addEventListener("pointermove", (e) => { P.x = e.clientX; P.y = e.clientY; P.active = true; }, { passive: true });
  document.addEventListener("pointerleave", () => { P.active = false; });

  /* ---------- background letter field ---------- */
  const initBackground = () => {
    const c = document.getElementById("bg");
    if (!c) return;
    const ctx = c.getContext("2d");
    let W, H, items = [];
    const resize = () => {
      W = innerWidth; H = innerHeight;
      c.width = W * DPR; c.height = H * DPR; ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
      const n = Math.round(Math.min(90, (W * H) / 16000));
      items = Array.from({ length: n }, () => ({
        bx: rand(0, W), by: rand(0, H), ox: 0, oy: 0, x: 0, y: 0, vx: rand(-.15, .15), vy: rand(-.12, .12),
        ch: Math.random() < .55 ? pick(LV_MARKED) : pick(LV), s: rand(12, 26), a: rand(.08, .22), r: rand(-.4, .4),
      }));
    };
    const draw = () => {
      ctx.clearRect(0, 0, W, H);
      const mx = P.sx, my = P.sy, R = 300;
      for (const p of items) {
        if (!reduce) { p.bx += p.vx; p.by += p.vy; }
        if (p.bx < -30) p.bx = W + 30; if (p.bx > W + 30) p.bx = -30;
        if (p.by < -30) p.by = H + 30; if (p.by > H + 30) p.by = -30;
        /* near the cursor: drawn towards it (stopping ~60px away), with a slight swirl; eases back when it leaves */
        let tx = 0, ty = 0;
        if (P.active && !reduce) {
          const dx = mx - p.bx, dy = my - p.by, d = Math.hypot(dx, dy);
          if (d < R && d > 0.1) {
            const k = 1 - d / R, keep = 58 + 40 * (1 - k), pull = Math.max(0, d - keep) * (0.35 + 0.55 * k), swirl = 16 * k;
            tx = (dx / d) * pull - (dy / d) * swirl; ty = (dy / d) * pull + (dx / d) * swirl;
          }
        }
        if (p.sp && performance.now() < spellUntil) { tx = p.sp.x - p.bx; ty = p.sp.y - p.by; }
        else if (p.sp) p.sp = null;
        const ease = p.sp ? 0.1 : 0.07;
        p.ox += (tx - p.ox) * ease; p.oy += (ty - p.oy) * ease;
        p.x = p.bx + p.ox; p.y = p.by + p.oy;
      }
      ctx.lineWidth = 1;
      for (let i = 0; i < items.length; i++) {
        const a = items[i];
        for (let j = i + 1; j < items.length; j++) {
          const b = items[j], d = Math.hypot(a.x - b.x, a.y - b.y);
          if (d < 120) { ctx.strokeStyle = `rgba(212,65,78,${(1 - d / 120) * .14})`; ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke(); }
        }
        if (P.active) {
          const d = Math.hypot(a.x - mx, a.y - my);
          if (d < 240) { ctx.strokeStyle = `rgba(${FG.rgb},${(1 - d / 240) * .3})`; ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(mx, my); ctx.stroke(); }
        }
      }
      for (const p of items) {
        if (p.sp) {
          const k = Math.max(0, 1 - Math.hypot(p.sp.x - p.x, p.sp.y - p.y) / 200);
          ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.r * (1 - k));
          ctx.fillStyle = `rgba(${FG.light ? "168,50,60" : "230,80,92"},${Math.max(p.a, k * .95)})`;
          ctx.font = `italic 500 ${p.s + k * (34 - p.s)}px "Cormorant Garamond", serif`;
          ctx.textAlign = "center"; ctx.textBaseline = "middle"; ctx.fillText(k > .5 ? p.sp.ch : p.ch, 0, 0); ctx.restore();
          continue;
        }
        const near = P.active ? Math.max(0, 1 - Math.hypot(p.x - mx, p.y - my) / 260) : 0;
        ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.r * (1 - near));
        const al = Math.min(1, p.a * (FG.light ? 1.3 : 1) + near * .8);
        ctx.fillStyle = near > .6 ? `rgba(${FG.light ? "168,50,60" : "230,80,92"},${al})` : `rgba(${FG.rgb},${al})`;
        ctx.font = `italic ${p.s + near * 16}px "Cormorant Garamond", serif`;
        ctx.textAlign = "center"; ctx.textBaseline = "middle"; ctx.fillText(p.ch, 0, 0); ctx.restore();
      }
    };
    resize(); addEventListener("resize", resize);
    /* the hero name field: nearest letters spell the typed word (event from extras.js) */
    let spellUntil = 0;
    addEventListener("ll:spell", (e) => {
      const { text, anchor } = e.detail || {};
      items.forEach((p) => { p.sp = null; });
      if (!text || !anchor || reduce) { spellUntil = 0; return; }
      const chars = [...text], gap = Math.min(36, (H * 0.6) / chars.length);
      const free = items.slice();
      chars.forEach((ch, i) => {
        const x = anchor.x, y = anchor.y + 30 + i * gap;
        let best = 0, bd = Infinity;
        free.forEach((p, j) => { const d = Math.hypot(p.bx + p.ox - x, p.by + p.oy - y); if (d < bd) { bd = d; best = j; } });
        const p = free.splice(best, 1)[0];
        if (p) p.sp = { x, y, ch };
      });
      spellUntil = performance.now() + 2800;
    });
    let raf;
    const loop = () => { draw(); raf = requestAnimationFrame(loop); };
    if (reduce) { draw(); addEventListener("resize", draw); addEventListener("themechange", draw); } else loop();
    document.addEventListener("visibilitychange", () => { if (document.hidden) cancelAnimationFrame(raf); else if (!reduce) loop(); });
  };

  /* ---------- cursor, glow, magnet, tilt, spotlight ---------- */
  const initPointerFx = () => {
    const glow = document.querySelector(".glow"), ring = document.querySelector(".cursor");
    let cx = P.x, cy = P.y;
    const loop = () => {
      P.sx += (P.x - P.sx) * 0.12; P.sy += (P.y - P.sy) * 0.12;
      cx += (P.x - cx) * 0.35; cy += (P.y - cy) * 0.35;
      if (fine && !reduce && glow && ring) {
        glow.style.setProperty("--gx", P.sx + "px"); glow.style.setProperty("--gy", P.sy + "px");
        ring.style.setProperty("--cx", cx + "px"); ring.style.setProperty("--cy", cy + "px");
      }
      requestAnimationFrame(loop);
    };
    loop();
    if (fine && ring) {
      document.addEventListener("pointerover", (e) => ring.classList.toggle("is-hover", !!(e.target.closest && e.target.closest("a, button, input, .vcard, .book"))));
      document.addEventListener("pointerdown", () => ring.style.setProperty("--cs", ".8"));
      document.addEventListener("pointerup", () => ring.style.setProperty("--cs", "1"));
    }
    let mEl = null, tEl = null, tTarget = null;
    document.addEventListener("pointermove", (e) => {
      const t = e.target.closest ? e.target : null;
      if (!t) return;
      const s = t.closest(".spot");
      if (s) { const r = s.getBoundingClientRect(); s.style.setProperty("--mx", e.clientX - r.left + "px"); s.style.setProperty("--my", e.clientY - r.top + "px"); }
      if (!fine || reduce) return;
      const m = t.closest("[data-magnet]");
      if (mEl && mEl !== m) mEl.style.transform = "";
      mEl = m;
      if (m) {
        const r = m.getBoundingClientRect();
        m.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * 0.25}px, ${(e.clientY - r.top - r.height / 2) * 0.35}px)`;
      }
      const tl = t.closest("[data-tilt]");
      if (tEl && tEl !== tl && tTarget) { tTarget.style.transform = ""; tTarget.style.setProperty("--shine", "-120%"); }
      tEl = tl; tTarget = tl ? tl.querySelector(".cover, .portrait-frame") || tl : null;
      if (tl) {
        const r = tl.getBoundingClientRect(), px = (e.clientX - r.left) / r.width - .5, py = (e.clientY - r.top) / r.height - .5;
        tTarget.style.transform = `rotateY(${px * 14}deg) rotateX(${-py * 12}deg) translateZ(0)`;
        tTarget.style.setProperty("--shine", `${(px + .5) * 240 - 120}%`);
      }
    }, { passive: true });
  };

  /* ---------- header, menu, progress ---------- */
  const initChrome = () => {
    const header = document.querySelector(".site-header"), bar = document.querySelector(".progress");
    const onScroll = () => {
      if (header) header.classList.toggle("scrolled", scrollY > 8);
      if (bar) bar.style.setProperty("--p", scrollY / Math.max(1, document.documentElement.scrollHeight - innerHeight));
    };
    onScroll(); addEventListener("scroll", onScroll, { passive: true });
    const toggle = document.querySelector(".nav-toggle"), nav = document.getElementById("nav");
    if (!toggle || !nav) return;
    const setMenu = (open) => {
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", open ? T("Aizvērt izvēlni") : T("Atvērt izvēlni"));
      nav.classList.toggle("open", open); document.body.style.overflow = open ? "hidden" : "";
    };
    toggle.addEventListener("click", () => setMenu(toggle.getAttribute("aria-expanded") !== "true"));
    nav.querySelectorAll("a").forEach((a) => a.addEventListener("click", () => setMenu(false)));
    addEventListener("keydown", (e) => { if (e.key === "Escape") setMenu(false); });
  };

  /* ---------- particle name (per hero) ---------- */
  /* Wrap for drawing: keep the visitor's line breaks, wrap long lines by words (~16 chars), max 5 lines. */
  const layoutText = (text, max = 16) => {
    const out = [];
    for (const line of text.split("\n")) {
      let cur = "";
      for (const w of line.split(" ")) {
        if (!cur) cur = w;
        else if ((cur + " " + w).length <= max) cur += " " + w;
        else { out.push(cur); cur = w; }
      }
      if (cur) out.push(cur);
    }
    return out.slice(0, 5).join("\n");
  };

  const sampleText = (text, bw, bh, step, indent = false) => {
    const off = document.createElement("canvas"); off.width = bw; off.height = bh;
    const o = off.getContext("2d");
    const lines = text.split("\n");
    let size = bh / lines.length * 0.98;
    const font = (s) => `italic 500 ${s}px "Cormorant Garamond", serif`;
    o.font = font(size);
    const widest = Math.max(...lines.map((l) => o.measureText(l).width));
    if (widest > bw * 0.98) size *= (bw * 0.98) / widest;
    o.font = font(size); o.fillStyle = "#fff";
    const lh = size * 0.9, total = lh * lines.length;
    lines.forEach((l, i) => o.fillText(l, indent && i === 1 ? size * 0.42 : 0, (bh - total) / 2 + lh * (i + 0.82)));
    const d = o.getImageData(0, 0, bw, bh).data, pts = [];
    for (let y = 0; y < bh; y += step) for (let x = 0; x < bw; x += step) if (d[(y * bw + x) * 4 + 3] > 140) pts.push([x, y]);
    return pts;
  };

  const initHero = (sec) => {
    if (!once(sec, "llHero")) return;
    const c = sec.querySelector(".hero-canvas"), space = sec.querySelector(".hero-space");
    if (!c || !space) return;
    const ctx = c.getContext("2d");
    const defaultWord = (sec.dataset.name || "Liāna\nLanga").replace(/\\n/g, "\n");
    let W, H, parts = [], word = defaultWord;

    const build = () => {
      const r = sec.getBoundingClientRect(), s = space.getBoundingClientRect();
      W = r.width; H = r.height;
      c.width = W * DPR; c.height = H * DPR; ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
      const bw = Math.max(50, Math.round(Math.min(s.width * (word === defaultWord ? 1.05 : 1), W - 40))), bh = Math.max(50, Math.round(s.height));
      const bx = s.left - r.left, by = s.top - r.top;
      const isName = word === defaultWord;
      const pts = sampleText(isName ? word : layoutText(word), bw, bh, W < 700 ? 3 : 4, isName);
      const old = parts;
      parts = pts.map(([x, y], i) => {
        const prev = old[i];
        return { tx: bx + x, ty: by + y, x: prev ? prev.x : rand(0, W), y: prev ? prev.y : rand(0, H), vx: 0, vy: 0, red: Math.random() < .16, sz: Math.random() < .1 ? 2.6 : 1.9 };
      });
    };
    const tick = () => {
      ctx.clearRect(0, 0, W, H);
      const r = sec.getBoundingClientRect();
      const mx = P.sx - r.left, my = P.sy - r.top, R = W < 700 ? 60 : 110;
      for (const p of parts) {
        let fx = (p.tx - p.x) * 0.06, fy = (p.ty - p.y) * 0.06;
        if (P.active) {
          const dx = p.x - mx, dy = p.y - my, d = Math.hypot(dx, dy);
          if (d < R) { const f = (1 - d / R) * 9; fx += (dx / (d || 1)) * f; fy += (dy / (d || 1)) * f; }
        }
        p.vx = (p.vx + fx) * 0.78; p.vy = (p.vy + fy) * 0.78; p.x += p.vx; p.y += p.vy;
        const speed = Math.min(1, Math.hypot(p.vx, p.vy) / 6);
        /* light mode: darker, slightly bigger dots so the name reads well on the pale ground */
        ctx.fillStyle = p.red || speed > .35 ? `rgba(${FG.light ? "150,36,46" : "212,65,78"},${FG.light ? 1 : .9})` : `rgba(${FG.light ? "20,8,11" : "255,255,255"},${(FG.light ? 1 : .92) - speed * .3})`;
        const z = FG.light ? p.sz + .7 : p.sz;
        ctx.fillRect(p.x, p.y, z, z);
      }
    };
    const settle = () => { parts.forEach((p) => { p.x = p.tx; p.y = p.ty; }); tick(); };
    /* preloader handoff: its dots fly on into the name */
    let handoff = null;
    const adopt = (pts) => {
      if (!pts || !pts.length) return;
      if (!parts.length) { handoff = pts; return; }
      const r = sec.getBoundingClientRect();
      parts.forEach((p, i) => { const q = pts[Math.floor((i * pts.length) / parts.length)]; p.x = q[0] - r.left; p.y = q[1] - r.top; p.vx = p.vy = 0; });
    };
    addEventListener("ll:ready", (e) => adopt(e.detail && e.detail.pts));
    let visible = true;
    new IntersectionObserver(([e]) => { visible = e.isIntersecting; }).observe(sec);
    const loop = () => { if (!document.contains(sec)) return; if (visible) tick(); requestAnimationFrame(loop); };
    const fonts = document.fonts ? document.fonts.load('italic 500 100px "Cormorant Garamond"').catch(() => {}) : Promise.resolve();
    fonts.then(() => { build(); if (handoff) { adopt(handoff); handoff = null; } if (reduce) settle(); else loop(); });
    let rt; addEventListener("resize", () => { clearTimeout(rt); rt = setTimeout(() => { build(); if (reduce) settle(); }, 150); });
    addEventListener("themechange", () => { if (reduce) tick(); });
    const setWord = (w) => { word = w; build(); if (reduce) settle(); };

    /* word form, share link, PNG */
    const form = sec.querySelector(".word-form");
    if (!form) return;
    const input = form.querySelector(".word-input"), save = form.querySelector(".word-save");
    const clean = (s) => s.replace(/\r/g, "").split("\n")
      .map((l) => l.replace(/[^\p{L}\p{N} \-.,!?'’"“”„]/gu, "").replace(/\s+/g, " ").trim())
      .filter(Boolean).slice(0, 4).join("\n").slice(0, 60);
    const grow = () => { input.style.height = "auto"; input.style.height = Math.max(50, input.scrollHeight + 2) + "px"; };
    input.addEventListener("input", grow);
    input.addEventListener("keydown", (e) => {
      if (e.key !== "Enter" || e.isComposing) return;
      e.preventDefault();
      if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) {
        if (input.value.split("\n").length >= 4) return;
        input.setRangeText("\n", input.selectionStart, input.selectionEnd, "end"); grow();
      } else form.requestSubmit();
    });
    const initial = clean(new URLSearchParams(location.search).get("vards") || "");
    if (initial) { input.value = initial; grow(); setTimeout(() => setWord(initial), 900); }
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const w = clean(input.value);
      if (!w) { input.focus(); return; }
      setWord(w);
      const u = new URL(location.href); u.searchParams.set("vards", w); history.replaceState(null, "", u);
    });
    save.addEventListener("click", () => {
      const w = clean(input.value) || defaultWord.replace("\n", " ");
      const S = 1080, cv = document.createElement("canvas"); cv.width = S; cv.height = S;
      const g = cv.getContext("2d");
      const grd = g.createRadialGradient(S * .7, S * .25, 0, S * .7, S * .25, S * .9);
      grd.addColorStop(0, "#3a0f15"); grd.addColorStop(1, "#0d0507"); g.fillStyle = grd; g.fillRect(0, 0, S, S);
      const text = layoutText(w), n = text.split("\n").length, bh = Math.min(760, 200 * n + 40);
      const pts = sampleText(text, 920, bh, 6), oy = Math.round((S - bh) / 2) - 10;
      pts.forEach(([x, y]) => { g.fillStyle = Math.random() < .16 ? "#d4414e" : "#ffffff"; g.fillRect(80 + x, oy + y, 3.4, 3.4); });
      g.fillStyle = "#9e3039"; g.fillRect(0, S - 70, S, 28); g.fillRect(0, S - 28, S, 28); g.fillStyle = "#fff"; g.fillRect(0, S - 42, S, 14);
      g.font = '500 30px "JetBrains Mono", monospace'; g.fillStyle = "rgba(255,255,255,.75)"; g.fillText(T("MANS LATVIEŠU VĀRDS"), 80, 130);
      g.font = 'italic 500 40px "Cormorant Garamond", serif'; g.fillStyle = "#fff"; g.fillText(location.hostname + " · Runā latviski!", 80, S - 110);
      cv.toBlob((b) => {
        const a = document.createElement("a"); a.href = URL.createObjectURL(b);
        a.download = "vards-" + w.toLowerCase().replace(/\s+/g, "-").slice(0, 40) + ".png"; a.click();
        setTimeout(() => URL.revokeObjectURL(a.href), 2000);
      }, "image/png");
    });
  };

  /* ---------- videos (links work without JS; JS embeds on click) ---------- */
  const initVideos = (grid) => {
    if (!once(grid, "llVideos")) return;
    grid.querySelectorAll(".vcard[data-id]").forEach((card) => {
      card.addEventListener("click", (e) => {
        if (e.metaKey || e.ctrlKey || e.shiftKey) return;
        e.preventDefault();
        const thumb = card.querySelector(".vthumb");
        if (thumb.querySelector("iframe")) return;
        const f = document.createElement("iframe");
        f.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(card.dataset.id)}?autoplay=1&rel=0`;
        f.title = card.querySelector(".vtitle").textContent;
        f.allow = "autoplay; encrypted-media; picture-in-picture; fullscreen"; f.allowFullscreen = true;
        thumb.replaceChildren(f);
      });
    });
  };

  /* ---------- counters (start when their section rolls in, see reveal.js) ---------- */
  const initCounters = (root) => {
    if (reduce) return;
    root.querySelectorAll("[data-count]").forEach((el) => {
      if (!once(el, "llCount")) return;
      const end = +el.dataset.count, suf = el.dataset.suffix || "", from = end > 1000 ? end - 40 : 0;
      let t0 = 0;
      const step = (t) => {
        const k = Math.min(1, Math.max(0, (t - t0) / 1400)), e = 1 - Math.pow(1 - k, 3);
        el.textContent = Math.round(from + (end - from) * e) + suf;
        if (k < 1) requestAnimationFrame(step);
      };
      const run = () => { t0 = performance.now() + 250; requestAnimationFrame(step); };
      el.textContent = from + suf;
      if (document.documentElement.classList.contains("ll-roll")) el.addEventListener("ll:show", run, { once: true }); else run();
    });
  };

  const initWithin = (root) => {
    root.querySelectorAll(".ll-hero").forEach(initHero);
    if (root.classList && root.classList.contains("ll-hero")) initHero(root);
    root.querySelectorAll(".ll-videos").forEach(initVideos);
    initCounters(root);
  };

  /* ---------- boot ---------- */
  const boot = () => {
    readTheme(); initThemeToggle(); initBackground(); initPointerFx(); initChrome();
    initWithin(document);
  };
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot); else boot();

  /* Elementor editor and frontend: re-init widgets when (re)rendered.
     Elementor announces itself with a jQuery event, so listen through jQuery as well as natively,
     and register at once if it is already running. */
  let elHooked = false;
  const hookElementor = () => {
    if (elHooked || !window.elementorFrontend || !elementorFrontend.hooks) return;
    elHooked = true;
    ["ll-hero", "ll-about", "ll-books", "ll-essays", "ll-civic", "ll-videos", "ll-contact"].forEach((w) => {
      elementorFrontend.hooks.addAction(`frontend/element_ready/${w}.default`, ($scope) => initWithin($scope[0] || $scope));
    });
  };
  window.addEventListener("elementor/frontend/init", hookElementor);
  if (window.jQuery) window.jQuery(window).on("elementor/frontend/init", hookElementor);
  hookElementor();
})();
