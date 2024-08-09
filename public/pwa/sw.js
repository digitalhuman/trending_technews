const CACHE_NAME = 'v1_cache';
const urlsToCache = [
    '/',
    '/css/app.min.css',
    '/js/app.min.js',
    '/js/sw.js'
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                return cache.addAll(urlsToCache);
            })
    );
});
self.addEventListener('fetch', event => {
    event.respondWith(
        caches.match(event.request)
            .then(response => {
                    // Cache hit - return response
                    if (response) {
                        return response;
                    }
                    return fetch(event.request);
                }
            )
    );
});
self.addEventListener('push', event => {
    const data = event.data.json();
    console.log('Push event!', data);
    event.waitUntil(
        self.registration.showNotification(data.title, {
            body: data.body,
            icon: 'icons/full_sunny.png'
        })
    );
});