const cacheName = "notive-cache-v1";

self.addEventListener("install", function(event) {
    event.waitUntil(
        caches.open(cacheName).then(function(cache) {
    return cache.addAll([
        "/",
        "/offline.html",
        "/manifest.json",
        "/favicon.ico",

        "/build/assets/app.css",
        "/build/assets/app2.js",
        "/build/assets/fonts.css",

        "/build/assets/YekanBakhFaNum-Regular.woff2",
        "/build/assets/YekanBakhFaNum-Regular.woff",
    ]);
        })
    );
});

self.addEventListener('activate', function(event) {
    console.log("Service Worker activate succesfull");
});

self.addEventListener("fetch", function (event) {
    console.log("fetch function run succesfully !")
    event.respondWith(
        caches.match(event.request).then(function (response) {
            if (response) {
                return response;
            }

            return fetch(event.request).catch(function () {
                return caches.match("/offline.html");
            });
        })
    );
});








