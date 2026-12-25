// Coupe de la Conjugaison — service worker (hors ligne)
const VERSION = "v6";
const CORE = `core-${VERSION}`;
const FONTS = "fonts-v1";
const LIBS = "libs-v1";
const ASSETS = [
  "./",
  "./index.html",
  "./manifest.webmanifest",
  "./firebase-config.js",
  "./icons/icon-192.png",
  "./icons/icon-512.png",
  "./icons/icon-maskable-512.png",
  "./icons/apple-touch-icon.png"
];

self.addEventListener("install", (e) => {
  e.waitUntil(caches.open(CORE).then((c) => c.addAll(ASSETS)).then(() => self.skipWaiting()));
});

self.addEventListener("activate", (e) => {
  e.waitUntil(
    caches.keys()
      .then((keys) => Promise.all(keys.filter((k) => k !== CORE && k !== FONTS && k !== LIBS).map((k) => caches.delete(k))))
      .then(() => self.clients.claim())
  );
});

self.addEventListener("fetch", (e) => {
  const req = e.request;
  if (req.method !== "GET") return;
  const url = new URL(req.url);

  // Polices Google : mises en cache au premier lancement en ligne
  if (url.hostname === "fonts.googleapis.com" || url.hostname === "fonts.gstatic.com") {
    e.respondWith(
      caches.open(FONTS).then(async (c) => {
        const hit = await c.match(req);
        const net = fetch(req).then((res) => { if (res.ok || res.type === "opaque") c.put(req, res.clone()); return res; }).catch(() => hit);
        return hit || net;
      })
    );
    return;
  }

  // Bibliothèque Firebase (versions figées) : cache d'abord
  if (url.hostname === "www.gstatic.com" && url.pathname.startsWith("/firebasejs/")) {
    e.respondWith(caches.open(LIBS).then(async (c) => {
      const hit = await c.match(req);
      if (hit) return hit;
      const res = await fetch(req);
      if (res.ok) c.put(req, res.clone());
      return res;
    }));
    return;
  }

  if (url.origin !== location.origin) return;

  // Configuration : réseau d'abord, cache si hors ligne
  if (url.pathname.endsWith("/firebase-config.js")) {
    e.respondWith(fetch(req).then((res) => {
      if (res.ok) { const copy = res.clone(); caches.open(CORE).then((c) => c.put(req, copy)); return res; }
      return caches.match(req).then((hit) => hit || res);
    }).catch(() => caches.match(req)));
    return;
  }

  // Page : réseau d'abord (pour recevoir les mises à jour), cache si hors ligne
  if (req.mode === "navigate") {
    e.respondWith(
      fetch(req)
        .then((res) => {
          // Si le site n'est plus publié (404…), on garde la version enregistrée
          // Page de connexion (redirection) : l'afficher, sans la garder comme page du jeu
          if (res.redirected) return res;
          if (!res.ok) return caches.match("./index.html").then((hit) => hit || res);
          const copy = res.clone(); caches.open(CORE).then((c) => c.put("./index.html", copy)); return res;
        })
        .catch(() => caches.match("./index.html"))
    );
    return;
  }

  // Autres fichiers : cache d'abord
  e.respondWith(caches.match(req).then((hit) => hit || fetch(req).then((res) => {
    if (res.ok) { const copy = res.clone(); caches.open(CORE).then((c) => c.put(req, copy)); }
    return res;
  })));
});
