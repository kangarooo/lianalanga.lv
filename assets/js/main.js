/* lianalanga.lv — video saraksts (YouTube ID un virsraksts).
   Kanāls: https://www.youtube.com/@Liana_Langa */
const VIDEOS = [
  { id: "IhUmh_cnf6o", title: "“Latvijai jābūt latviskai”. Rīgas domes sēde, 25.11.2026" },
  { id: "3puEof_E7HY", title: "“Publiskajā telpā — tikai latviešu valoda”. Replika Rīgas domē" },
  { id: "I8fNrfTlUH8", title: "Debašu runa Rīgas domē, 08.07.2026" },
  { id: "T9M_BxzsvMk", title: "“Notikumu kaleidoskopā”. Radio Marija Latvija" },
  { id: "b2wqN8yQL90", title: "Paneļdiskusija “Kas ir cieņa pret valsts valodu?”" },
  { id: "QV0aZw7TW74", title: "Saruna ar Edvardu Ratnieku" },
];

/* ---------- Header ---------- */
const header = document.querySelector(".site-header");
const onScroll = () => header.classList.toggle("scrolled", window.scrollY > 8);
onScroll();
window.addEventListener("scroll", onScroll, { passive: true });

const toggle = document.querySelector(".nav-toggle");
const nav = document.getElementById("nav");
const setMenu = (open) => {
  toggle.setAttribute("aria-expanded", String(open));
  toggle.setAttribute("aria-label", open ? "Aizvērt izvēlni" : "Atvērt izvēlni");
  nav.classList.toggle("open", open);
  document.body.style.overflow = open ? "hidden" : "";
};
toggle.addEventListener("click", () => setMenu(toggle.getAttribute("aria-expanded") !== "true"));
nav.querySelectorAll("a").forEach((a) => a.addEventListener("click", () => setMenu(false)));
document.addEventListener("keydown", (e) => { if (e.key === "Escape") setMenu(false); });

/* ---------- Portrait: flag monogram until assets/img/portrets.jpg exists ---------- */
const portrait = document.querySelector(".portrait");
const img = portrait && portrait.querySelector("img");
if (img) {
  const fail = () => portrait.classList.add("no-photo");
  if (img.complete && img.naturalWidth === 0) fail();
  img.addEventListener("error", fail);
}

/* ---------- Video: YouTube loads only on click ---------- */
const grid = document.getElementById("video-grid");
VIDEOS.forEach(({ id, title }) => {
  const btn = document.createElement("button");
  btn.type = "button";
  btn.className = "vcard";
  btn.setAttribute("aria-label", "Atskaņot video: " + title);
  const thumb = document.createElement("span");
  thumb.className = "vthumb";
  const im = document.createElement("img");
  im.src = "https://i.ytimg.com/vi/" + encodeURIComponent(id) + "/hqdefault.jpg";
  im.alt = "";
  im.loading = "lazy";
  im.width = 480; im.height = 270;
  const play = document.createElement("span");
  play.className = "vplay";
  thumb.append(im, play);
  const t = document.createElement("span");
  t.className = "vtitle";
  t.textContent = title;
  btn.append(thumb, t);
  btn.addEventListener("click", () => {
    const f = document.createElement("iframe");
    f.src = "https://www.youtube-nocookie.com/embed/" + encodeURIComponent(id) + "?autoplay=1&rel=0";
    f.title = title;
    f.allow = "autoplay; encrypted-media; picture-in-picture; fullscreen";
    f.allowFullscreen = true;
    thumb.replaceChildren(f);
  }, { once: true });
  grid.appendChild(btn);
});

document.getElementById("year").textContent = new Date().getFullYear();
