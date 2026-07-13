/**
 * Huzur Vakti - Service Worker
 * PWA desteği için offline önbellek ve bildirim yönetimi
 */

const CACHE_NAME = 'huzur-vakti-v2';

// Önbelleğe alınacak temel varlıklar
const ASSETS_TO_CACHE = [
  '/',
  '/css/app.css',
  '/js/app.js',
  '/manifest.json'
];

// Kurulum olayı - temel varlıkları önbelleğe al
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then((cache) => {
        console.log('[SW] Varlıklar önbelleğe alınıyor');
        return Promise.allSettled(
          ASSETS_TO_CACHE.map((url) =>
            cache.add(url).catch((err) => {
              console.warn('[SW] Önbellek alınamadı:', url, err);
            })
          )
        );
      })
      .then(() => self.skipWaiting())
  );
});

// Aktivasyon olayı - eski önbellekleri temizle
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cacheName) => {
          if (cacheName !== CACHE_NAME) {
            console.log('[SW] Eski önbellek siliniyor:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    }).then(() => self.clients.claim())
  );
});

// Getirme olayı - ağ öncelikli strateji ile önbellek yedekleme
self.addEventListener('fetch', (event) => {
  // Sadece GET isteklerini işle
  if (event.request.method !== 'GET') return;

  event.respondWith(
    fetch(event.request)
      .then((response) => {
        // Başarılı yanıtıyı önbelleğe al
        if (response && response.status === 200) {
          const responseClone = response.clone();
          caches.open(CACHE_NAME).then((cache) => {
            cache.put(event.request, responseClone);
          });
        }
        return response;
      })
      .catch(() => {
        // Ağ hatası durumunda önbellekten dön
        return caches.match(event.request).then((cachedResponse) => {
          if (cachedResponse) return cachedResponse;

          // Sayfa isteği ise ana sayfayı döndür
          if (event.request.headers.get('accept')?.includes('text/html')) {
            return caches.match('/');
          }
        });
      })
  );
});

// Arka plan senkronizasyon desteği
self.addEventListener('sync', (event) => {
  if (event.tag === 'sync-prayer-times') {
    event.waitUntil(syncPrayerTimes());
  }
});

async function syncPrayerTimes() {
  try {
    const cache = await caches.open(CACHE_NAME);
    const keys = await cache.keys();
    console.log('[SW] Arka plan senkronizasyonu tamamlandı');
  } catch (error) {
    console.error('[SW] Senkronizasyon hatası:', error);
  }
}

// Zıtlama bildirimi işleyicisi
self.addEventListener('push', (event) => {
  const data = event.data?.json() || {
    title: 'Huzur Vakti',
    body: 'Namaz vakti yaklaştı.',
    icon: '/images/icons/icon-192x192.png',
    badge: '/images/icons/icon-72x72.png'
  };

  event.waitUntil(
    self.registration.showNotification(data.title, {
      body: data.body,
      icon: data.icon,
      badge: data.badge,
      vibrate: [200, 100, 200],
      data: data.url || '/',
      actions: [
        { action: 'open', title: 'Aç' },
        { action: 'dismiss', title: 'Kapat' }
      ]
    })
  );
});

// Bildirim tıklama işleyicisi
self.addEventListener('notificationclick', (event) => {
  event.notification.close();

  if (event.action === 'dismiss') return;

  event.waitUntil(
    clients.matchAll({ type: 'window', includeUncontrolled: true })
      .then((clientList) => {
        for (const client of clientList) {
          if (client.url.includes('/') && 'focus' in client) {
            return client.focus();
          }
        }
        return clients.openWindow(event.notification.data || '/');
      })
  );
});
