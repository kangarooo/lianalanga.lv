/* ==========================================================
   lianalanga.lv — iestatījumi
   Aizpildiet šīs vērtības; viss pārējais lapā pielāgojas.
   ========================================================== */
const CONFIG = {
  // Kontaktu e-pasts, piem. "liana@lianalanga.lv". Tukšs = rāda vietturi.
  email: "",

  // YouTube kanāla saite, piem. "https://www.youtube.com/@lianalanga"
  youtubeChannel: "",

  // Video saraksts: YouTube ID (daļa pēc "watch?v=") un virsraksts.
  // Piem. { id: "dQw4w9WgXcQ", title: "Par latviešu valodu Rīgā" }
  videos: [],

  // Sociālie tīkli — tukšos nerāda.
  social: {
    "Facebook": "",
    "X": "",
    "Instagram": "",
    "YouTube": "",
  },
};

/* ---------- Header: scroll state + mobile menu ---------- */
const header = document.querySelector(".site-header");
const toggle = document.querySelector(".nav-toggle");
const nav = document.getElementById("nav");

const onScroll = () => header.classList.toggle("scrolled", window.scrollY > 8);
onScroll();
window.addEventListener("scroll", onScroll, { passive: true });

toggle.addEventListener("click", () => {
  const open = toggle.getAttribute("aria-expanded") === "true";
  toggle.setAttribute("aria-expanded", String(!open));
  nav.classList.toggle("open", !open);
});
nav.querySelectorAll("a").forEach((a) =>
  a.addEventListener("click", () => {
    toggle.setAttribute("aria-expanded", "false");
    nav.classList.remove("open");
  })
);

/* ---------- Portrait fallback (until assets/img/portrets.jpg exists) ---------- */
const portrait = document.querySelector(".portrait");
const portraitImg = portrait && portrait.querySelector("img");
if (portraitImg) {
  const fail = () => portrait.classList.add("no-photo");
  if (portraitImg.complete && portraitImg.naturalWidth === 0) fail();
  portraitImg.addEventListener("error", fail);
}

/* ---------- Contact + social ---------- */
const mail = document.getElementById("contact-mail");
if (CONFIG.email) {
  mail.href = "mailto:" + CONFIG.email;
  mail.textContent = CONFIG.email;
} else {
  mail.classList.add("is-empty");
  mail.removeAttribute("href");
}

const social = document.getElementById("social");
Object.entries(CONFIG.social)
  .filter(([, url]) => url)
  .forEach(([name, url]) => {
    const li = document.createElement("li");
    const a = document.createElement("a");
    a.href = url;
    a.target = "_blank";
    a.rel = "noopener";
    a.textContent = name;
    li.appendChild(a);
    social.appendChild(li);
  });

/* ---------- Video: lightweight YouTube embeds ---------- */
const grid = document.getElementById("video-grid");
const channelBtn = document.getElementById("yt-channel");

if (CONFIG.youtubeChannel) channelBtn.href = CONFIG.youtubeChannel;
else channelBtn.hidden = true;

if (CONFIG.videos.length) {
  CONFIG.videos.slice(0, 6).forEach(({ id, title }) => {
    const btn = document.createElement("button");
    btn.className = "vcard reveal";
    btn.type = "button";
    btn.setAttribute("aria-label", "Atskaņot: " + title);
    btn.innerHTML =
      '<span class="vthumb" style="background-image:url(https://i.ytimg.com/vi/' +
      encodeURIComponent(id) + '/hqdefault.jpg)"></span><span class="vtitle"></span>';
    btn.querySelector(".vtitle").textContent = title;
    btn.addEventListener("click", () => {
      const thumb = btn.querySelector(".vthumb");
      if (thumb.querySelector("iframe")) return;
      const f = document.createElement("iframe");
      f.src = "https://www.youtube-nocookie.com/embed/" + encodeURIComponent(id) + "?autoplay=1&rel=0";
      f.title = title;
      f.allow = "autoplay; encrypted-media; picture-in-picture; fullscreen";
      f.allowFullscreen = true;
      thumb.appendChild(f);
    }, { once: true });
    grid.appendChild(btn);
  });
} else {
  for (let i = 0; i < 3; i++) {
    const d = document.createElement("div");
    d.className = "vplaceholder reveal";
    d.textContent = "Video drīzumā";
    grid.appendChild(d);
  }
}

/* ---------- Reveal on scroll ---------- */
document
  .querySelectorAll(".section-head, .about-body, .book, .translations, .work, .civic-body, .contact-body")
  .forEach((el) => el.classList.add("reveal"));

if ("IntersectionObserver" in window) {
  const io = new IntersectionObserver(
    (entries) =>
      entries.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add("in");
          io.unobserve(e.target);
        }
      }),
    { rootMargin: "0px 0px -8% 0px" }
  );
  document.querySelectorAll(".reveal").forEach((el) => io.observe(el));
} else {
  document.querySelectorAll(".reveal").forEach((el) => el.classList.add("in"));
}

document.getElementById("year").textContent = new Date().getFullYear();
