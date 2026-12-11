/* lianalanga.lv — interaktīvie efekti
   1 fona burtu lauks · 2 vārds no daļiņām (+ lietotāja vārds, lejupielāde, ?vards= saite)
   3 kursora gaisma · 4 magnētiskās pogas, slīpums, prožektors · 5 virsrakstu atšifrēšana
   6 skaitītāji, progress · 7 video · 8 spēle “Runā latviski!” */

const VIDEOS = [
  { id: "IhUmh_cnf6o", title: "“Latvijai jābūt latviskai”. Rīgas domes sēde, 25.11.2026" },
  { id: "3puEof_E7HY", title: "“Publiskajā telpā — tikai latviešu valoda”. Replika Rīgas domē" },
  { id: "I8fNrfTlUH8", title: "Debašu runa Rīgas domē, 08.07.2026" },
  { id: "T9M_BxzsvMk", title: "“Notikumu kaleidoskopā”. Radio Marija Latvija" },
  { id: "b2wqN8yQL90", title: "Paneļdiskusija “Kas ir cieņa pret valsts valodu?”" },
  { id: "QV0aZw7TW74", title: "Saruna ar Edvardu Ratnieku" },
];

const QUIZ = [
  { w: "Okei", a: "Labi", x: ["Okejs", "Oukei", "Normuļ"] },
  { w: "Sorry", a: "Atvainojiet", x: ["Sorrī", "Izviņi", "Pardon"] },
  { w: "Deadline", a: "Termiņš", x: ["Dedlains", "Galalīnija", "Beiglaiks"] },
  { w: "Feedback", a: "Atgriezeniskā saite", x: ["Fīdbeks", "Atbarojums", "Barība atpakaļ"] },
  { w: "Davai!", a: "Aiziet!", x: ["Dovai!", "Davaj!", "Nu, davai!"] },
  { w: "Šopings", a: "Iepirkšanās", x: ["Šopošana", "Pirkings", "Šopinga gājiens"] },
  { w: "Noutbuks", a: "Klēpjdators", x: ["Laptopis", "Lepis", "Nouts"] },
  { w: "Brauzeris", a: "Pārlūkprogramma", x: ["Brauzers", "Pārlaidējs", "Skatītājs"] },
  { w: "Meilis", a: "E-pasts", x: ["Imeils", "Meils", "Pastiņš"] },
  { w: "Vīkends", a: "Nedēļas nogale", x: ["Nedēļgals", "Vīkendiņš", "Brīvdeņi"] },
];

const LV = "aābcčdeēfgģhiījkķlļmnņoprsštuūvzžAĀBCČDEĒFGĢHIĪJKĶLĻMNŅOPRSŠTUŪVZŽ";
const LV_MARKED = "āčēģīķļņšūž";
const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
const fine = matchMedia("(hover: hover) and (pointer: fine)").matches;
const DPR = Math.min(window.devicePixelRatio || 1, 1.5);
const rand = (a, b) => a + Math.random() * (b - a);
const pick = (s) => s[(Math.random() * s.length) | 0];

/* ---------- theme (light / dark) ---------- */
const FG = { rgb: "246,238,238" };
const readTheme = () => {
  FG.rgb = getComputedStyle(document.documentElement).getPropertyValue("--fg-rgb").trim() || "246,238,238";
  FG.light = document.documentElement.dataset.theme === "light";
};
readTheme();
(() => {
  const btn = document.getElementById("theme-toggle"), meta = document.querySelector('meta[name="theme-color"]');
  const sync = () => {
    const light = document.documentElement.dataset.theme === "light";
    btn.setAttribute("aria-pressed", String(light));
    btn.setAttribute("aria-label", light ? "Ieslēgt tumšo režīmu" : "Ieslēgt gaišo režīmu");
    meta.setAttribute("content", light ? "#fbf8f8" : "#0d0507");
    readTheme();
  };
  sync();
  btn.addEventListener("click", () => {
    const next = document.documentElement.dataset.theme === "light" ? "dark" : "light";
    document.documentElement.dataset.theme = next;
    try { localStorage.setItem("theme", next); } catch (_) {}
    sync();
    window.dispatchEvent(new Event("themechange"));
  });
})();

/* ---------- pointer ---------- */
const P = { x: innerWidth / 2, y: innerHeight * 0.4, sx: innerWidth / 2, sy: innerHeight * 0.4, active: false };
addEventListener("pointermove", (e) => { P.x = e.clientX; P.y = e.clientY; P.active = true; }, { passive: true });
document.addEventListener("pointerleave", () => { P.active = false; });

/* ---------- 1 · background letter field ---------- */
(() => {
  const c = document.getElementById("bg");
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
  resize(); addEventListener("resize", resize);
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
      p.ox += (tx - p.ox) * 0.07; p.oy += (ty - p.oy) * 0.07;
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
      const near = P.active ? Math.max(0, 1 - Math.hypot(p.x - mx, p.y - my) / 260) : 0;
      ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.r * (1 - near));
      const al = Math.min(1, p.a * (FG.light ? 1.3 : 1) + near * .8);
      ctx.fillStyle = near > .6 ? `rgba(${FG.light ? "168,50,60" : "230,80,92"},${al})` : `rgba(${FG.rgb},${al})`;
      ctx.font = `italic ${p.s + near * 16}px "Cormorant Garamond", serif`;
      ctx.textAlign = "center"; ctx.textBaseline = "middle"; ctx.fillText(p.ch, 0, 0); ctx.restore();
    }
  };
  let raf;
  const loop = () => { draw(); raf = requestAnimationFrame(loop); };
  if (reduce) { draw(); addEventListener("resize", draw); addEventListener("themechange", draw); } else loop();
  document.addEventListener("visibilitychange", () => { if (document.hidden) cancelAnimationFrame(raf); else if (!reduce) loop(); });
})();

/* Wrap text for drawing: keep the visitor's own line breaks, wrap long lines by words (~16 chars), max 5 lines. */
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

/* ---------- 2 · particle name in the hero ---------- */
const hero = (() => {
  const sec = document.querySelector(".hero");
  const c = document.getElementById("hero-canvas");
  const space = document.querySelector(".hero-space");
  if (!c || !space) return {};
  const ctx = c.getContext("2d");
  let W, H, parts = [], word = "Liāna\nLanga", box;

  const sample = (text, bw, bh, step, indent = false) => {
    const off = document.createElement("canvas"); off.width = bw; off.height = bh;
    const o = off.getContext("2d");
    const lines = text.split("\n");
    let size = bh / lines.length * 0.98;
    const font = (s) => `italic 500 ${s}px "Cormorant Garamond", serif`;
    o.font = font(size);
    const widest = Math.max(...lines.map((l) => o.measureText(l).width));
    if (widest > bw * 0.98) size *= (bw * 0.98) / widest;
    o.font = font(size); o.fillStyle = "#fff"; o.textBaseline = "alphabetic";
    const lh = size * 0.9;
    const total = lh * lines.length;
    lines.forEach((l, i) => o.fillText(l, indent && i === 1 ? size * 0.42 : 0, (bh - total) / 2 + lh * (i + 0.82)));
    const d = o.getImageData(0, 0, bw, bh).data, pts = [];
    for (let y = 0; y < bh; y += step) for (let x = 0; x < bw; x += step) if (d[(y * bw + x) * 4 + 3] > 140) pts.push([x, y]);
    return pts;
  };

  const build = () => {
    const r = sec.getBoundingClientRect(), s = space.getBoundingClientRect();
    W = r.width; H = r.height;
    c.width = W * DPR; c.height = H * DPR; ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
    const isName = word === "Liāna\nLanga";
    const bw = Math.round(Math.min(s.width * (isName ? 1.05 : 1), W - 40)), bh = Math.round(s.height);
    box = { x: s.left - r.left, y: s.top - r.top };
    const step = W < 700 ? 3 : 4;
    const pts = sample(isName ? word : layoutText(word), bw, bh, step, isName);
    const old = parts;
    parts = pts.map(([x, y], i) => {
      const prev = old[i];
      return {
        tx: box.x + x, ty: box.y + y,
        x: prev ? prev.x : rand(0, W), y: prev ? prev.y : rand(0, H),
        vx: 0, vy: 0, red: Math.random() < .16, sz: Math.random() < .1 ? 2.6 : 1.9,
      };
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
      p.vx = (p.vx + fx) * 0.78; p.vy = (p.vy + fy) * 0.78;
      p.x += p.vx; p.y += p.vy;
      const speed = Math.min(1, Math.hypot(p.vx, p.vy) / 6);
      ctx.fillStyle = p.red || speed > .35 ? `rgba(${FG.light ? "168,50,60" : "212,65,78"},.9)` : `rgba(${FG.light ? "22,22,22" : "255,255,255"},${.92 - speed * .3})`;
      ctx.fillRect(p.x, p.y, p.sz, p.sz);
    }
  };

  let raf, visible = true;
  const loop = () => { if (visible) tick(); raf = requestAnimationFrame(loop); };
  new IntersectionObserver(([e]) => { visible = e.isIntersecting; }).observe(sec);

  const start = () => {
    build();
    if (reduce) { parts.forEach((p) => { p.x = p.tx; p.y = p.ty; }); tick(); } else loop();
  };
  (document.fonts ? document.fonts.load('italic 500 100px "Cormorant Garamond"').catch(() => {}) : Promise.resolve()).then(start);
  let rt; addEventListener("resize", () => { clearTimeout(rt); rt = setTimeout(() => { build(); if (reduce) tick(); }, 150); });

  addEventListener("themechange", () => { if (reduce) tick(); });
  const setWord = (w) => { word = w; build(); if (reduce) { parts.forEach((p) => { p.x = p.tx; p.y = p.ty; }); tick(); } };
  return { setWord, sample, get word() { return word; } };
})();

/* Word form · share link · PNG download */
(() => {
  const form = document.getElementById("word-form"), input = document.getElementById("word"), save = document.getElementById("word-save");
  if (!form) return;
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
  const params = new URLSearchParams(location.search);
  const initial = clean(params.get("vards") || "");
  if (initial) { input.value = initial; grow(); setTimeout(() => hero.setWord(initial), 900); }

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const w = clean(input.value);
    if (!w) { input.focus(); return; }
    hero.setWord(w);
    const u = new URL(location.href); u.searchParams.set("vards", w); history.replaceState(null, "", u);
  });

  save.addEventListener("click", () => {
    const w = clean(input.value) || "Liāna Langa";
    const S = 1080, cv = document.createElement("canvas"); cv.width = S; cv.height = S;
    const g = cv.getContext("2d");
    const grd = g.createRadialGradient(S * .7, S * .25, 0, S * .7, S * .25, S * .9);
    grd.addColorStop(0, "#3a0f15"); grd.addColorStop(1, "#0d0507");
    g.fillStyle = grd; g.fillRect(0, 0, S, S);
    const text = layoutText(w), n = text.split("\n").length;
    const bh = Math.min(760, 200 * n + 40);
    const pts = hero.sample(text, 920, bh, 6);
    const oy = Math.round((S - bh) / 2) - 10;
    pts.forEach(([x, y]) => { g.fillStyle = Math.random() < .16 ? "#d4414e" : "#ffffff"; g.fillRect(80 + x, oy + y, 3.4, 3.4); });
    g.fillStyle = "#9e3039"; g.fillRect(0, S - 70, S, 28); g.fillRect(0, S - 28, S, 28);
    g.fillStyle = "#fff"; g.fillRect(0, S - 42, S, 14);
    g.font = '500 30px "JetBrains Mono", monospace'; g.fillStyle = "rgba(255,255,255,.75)";
    g.fillText("MANS LATVIEŠU VĀRDS", 80, 130);
    g.font = 'italic 500 40px "Cormorant Garamond", serif'; g.fillStyle = "#fff";
    g.fillText("lianalanga.lv · Runā latviski!", 80, S - 110);
    cv.toBlob((b) => {
      const a = document.createElement("a"); a.href = URL.createObjectURL(b);
      a.download = "vards-" + w.toLowerCase().replace(/\s+/g, "-").slice(0, 40) + ".png"; a.click();
      setTimeout(() => URL.revokeObjectURL(a.href), 2000);
    }, "image/png");
  });
})();

/* ---------- 3 · cursor glow + ring ---------- */
(() => {
  const glow = document.querySelector(".glow"), ring = document.querySelector(".cursor");
  let cx = P.x, cy = P.y;
  const loop = () => {
    P.sx += (P.x - P.sx) * 0.12; P.sy += (P.y - P.sy) * 0.12;
    cx += (P.x - cx) * 0.35; cy += (P.y - cy) * 0.35;
    if (fine && !reduce) {
      glow.style.setProperty("--gx", P.sx + "px"); glow.style.setProperty("--gy", P.sy + "px");
      ring.style.setProperty("--cx", cx + "px"); ring.style.setProperty("--cy", cy + "px");
    }
    requestAnimationFrame(loop);
  };
  loop();
  if (fine) {
    document.addEventListener("pointerover", (e) => ring.classList.toggle("is-hover", !!e.target.closest("a, button, input, .vcard, .book")));
    document.addEventListener("pointerdown", () => ring.style.setProperty("--cs", ".8"));
    document.addEventListener("pointerup", () => ring.style.setProperty("--cs", "1"));
  }
})();

/* ---------- 4 · magnetic buttons, tilt, spotlight ---------- */
if (fine && !reduce) {
  document.querySelectorAll("[data-magnet]").forEach((el) => {
    el.addEventListener("pointermove", (e) => {
      const r = el.getBoundingClientRect();
      const x = (e.clientX - r.left - r.width / 2) * 0.25, y = (e.clientY - r.top - r.height / 2) * 0.35;
      el.style.transform = `translate(${x}px, ${y}px)`;
    });
    el.addEventListener("pointerleave", () => { el.style.transform = ""; });
  });
  document.querySelectorAll("[data-tilt]").forEach((el) => {
    const target = el.querySelector(".cover, .portrait-frame") || el;
    el.addEventListener("pointermove", (e) => {
      const r = el.getBoundingClientRect(), px = (e.clientX - r.left) / r.width - .5, py = (e.clientY - r.top) / r.height - .5;
      target.style.transform = `rotateY(${px * 14}deg) rotateX(${-py * 12}deg) translateZ(0)`;
      target.style.setProperty("--shine", `${(px + .5) * 240 - 120}%`);
    });
    el.addEventListener("pointerleave", () => { target.style.transform = ""; target.style.setProperty("--shine", "-120%"); });
  });
}
document.addEventListener("pointermove", (e) => {
  const s = e.target.closest && e.target.closest(".spot");
  if (!s) return;
  const r = s.getBoundingClientRect();
  s.style.setProperty("--mx", e.clientX - r.left + "px"); s.style.setProperty("--my", e.clientY - r.top + "px");
}, { passive: true });

/* ---------- 5 · headings decode once in view ---------- */
(() => {
  const els = document.querySelectorAll("[data-scramble]");
  if (reduce || !("IntersectionObserver" in window)) return;
  const run = (el) => {
    const final = el.textContent; el.setAttribute("aria-label", final);
    const chars = [...final]; let frame = 0; const total = 26;
    const step = () => {
      frame++;
      el.innerHTML = chars.map((ch, i) => {
        if (ch === " ") return " ";
        const reveal = (i / chars.length) * total * .75;
        if (frame >= reveal + 6) return ch;
        return frame >= reveal ? `<span class="s">${pick(LV_MARKED)}</span>` : ch === ch.toUpperCase() ? ch : pick(LV);
      }).join("");
      if (frame < total + 8) requestAnimationFrame(step); else el.textContent = final;
    };
    step();
  };
  const io = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { run(e.target); io.unobserve(e.target); } }), { threshold: .6 });
  els.forEach((el) => io.observe(el));
})();

/* ---------- 6 · counters, progress, header, menu ---------- */
document.querySelectorAll("[data-count]").forEach((el) => {
  if (reduce) return;
  const end = +el.dataset.count, suf = el.dataset.suffix || "", from = end > 1000 ? end - 40 : 0, t0 = performance.now() + 900;
  const step = (t) => {
    const k = Math.min(1, Math.max(0, (t - t0) / 1400)), e = 1 - Math.pow(1 - k, 3);
    el.textContent = Math.round(from + (end - from) * e) + suf;
    if (k < 1) requestAnimationFrame(step);
  };
  el.textContent = from + suf; requestAnimationFrame(step);
});

const header = document.querySelector(".site-header"), bar = document.querySelector(".progress");
const onScroll = () => {
  header.classList.toggle("scrolled", scrollY > 8);
  bar.style.setProperty("--p", scrollY / Math.max(1, document.documentElement.scrollHeight - innerHeight));
};
onScroll(); addEventListener("scroll", onScroll, { passive: true });

const toggle = document.querySelector(".nav-toggle"), nav = document.getElementById("nav");
const setMenu = (open) => {
  toggle.setAttribute("aria-expanded", String(open));
  toggle.setAttribute("aria-label", open ? "Aizvērt izvēlni" : "Atvērt izvēlni");
  nav.classList.toggle("open", open); document.body.style.overflow = open ? "hidden" : "";
};
toggle.addEventListener("click", () => setMenu(toggle.getAttribute("aria-expanded") !== "true"));
nav.querySelectorAll("a").forEach((a) => a.addEventListener("click", () => setMenu(false)));
addEventListener("keydown", (e) => { if (e.key === "Escape") setMenu(false); });

const portrait = document.querySelector(".portrait"), pimg = portrait && portrait.querySelector("img");
if (pimg) { const fail = () => portrait.classList.add("no-photo"); if (pimg.complete && pimg.naturalWidth === 0) fail(); pimg.addEventListener("error", fail); }

/* ---------- 7 · video ---------- */
(() => {
  const grid = document.getElementById("video-grid");
  VIDEOS.forEach(({ id, title }) => {
    const btn = document.createElement("button");
    btn.type = "button"; btn.className = "vcard"; btn.setAttribute("aria-label", "Atskaņot video: " + title);
    const thumb = document.createElement("span"); thumb.className = "vthumb";
    const im = document.createElement("img"); im.src = `https://i.ytimg.com/vi/${encodeURIComponent(id)}/hqdefault.jpg`; im.alt = ""; im.loading = "lazy"; im.width = 480; im.height = 270;
    const play = document.createElement("span"); play.className = "vplay";
    thumb.append(im, play);
    const t = document.createElement("span"); t.className = "vtitle"; t.textContent = title;
    btn.append(thumb, t);
    btn.addEventListener("click", () => {
      const f = document.createElement("iframe");
      f.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(id)}?autoplay=1&rel=0`;
      f.title = title; f.allow = "autoplay; encrypted-media; picture-in-picture; fullscreen"; f.allowFullscreen = true;
      thumb.replaceChildren(f);
    }, { once: true });
    grid.appendChild(btn);
  });
})();

/* ---------- 8 · quiz “Runā latviski!” ---------- */
(() => {
  const $ = (id) => document.getElementById(id);
  const word = $("q-word"), opts = $("q-options"), step = $("q-step"), score = $("q-score"), end = $("q-end"), result = $("q-result");
  if (!word) return;
  let order, i, pts;
  const shuffle = (a) => a.map((v) => [Math.random(), v]).sort((x, y) => x[0] - y[0]).map((v) => v[1]);
  const show = () => {
    const q = order[i];
    step.textContent = `${i + 1} / ${order.length}`; score.textContent = `${pts} punkti`;
    word.textContent = q.w; opts.replaceChildren();
    shuffle([q.a, ...q.x]).forEach((o) => {
      const b = document.createElement("button"); b.type = "button"; b.textContent = o;
      b.addEventListener("click", () => {
        opts.querySelectorAll("button").forEach((x) => { x.disabled = true; if (x.textContent === q.a) x.classList.add("ok"); });
        if (o === q.a) pts++; else b.classList.add("no");
        score.textContent = `${pts} punkti`;
        setTimeout(() => { i++; i < order.length ? show() : finish(); }, 900);
      });
      opts.appendChild(b);
    });
  };
  const finish = () => {
    word.textContent = `${pts} / ${order.length}`; opts.replaceChildren();
    step.textContent = "Rezultāts";
    result.textContent = pts === order.length ? "Izcili! Tava latviešu valoda ir tīra kā dzintars."
      : pts >= 7 ? "Ļoti labi! Vēl daži vārdi, un būsi valodas sargs."
      : pts >= 4 ? "Labs sākums. Runā latviski katru dienu!"
      : "Katrs vārds ir solis. Mēģini vēlreiz!";
    end.hidden = false;
  };
  const start = () => { order = shuffle(QUIZ); i = 0; pts = 0; end.hidden = true; show(); };
  $("q-again").addEventListener("click", start);
  $("q-share").addEventListener("click", async () => {
    const text = `Es ieguvu ${pts}/${order.length} spēlē “Runā latviski!”. Pamēģini arī tu:`;
    const url = location.origin + location.pathname + "#spele";
    try {
      if (navigator.share) await navigator.share({ title: "Runā latviski!", text, url });
      else { await navigator.clipboard.writeText(`${text} ${url}`); $("q-share").textContent = "Saite nokopēta"; }
    } catch (_) {}
  });
  start();
})();

{ const y = document.getElementById("year"), now = new Date().getFullYear(), from = +y.dataset.from || now;
  y.textContent = from < now ? `${from}–${now}` : String(now); }
