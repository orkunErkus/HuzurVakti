/**
 * Huzur Vakti - Service Worker
 * PWA desteği için offline önbellek ve bildirim yönetimi
 */

const CACHE_NAME = 'huzur-vakti-v4';

// Önbelleğe alınacak temel varlıklar
const ASSETS_TO_CACHE = [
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

// Client'dan gelen mesajları dinle
self.addEventListener('message', (event) => {
  const data = event.data || {};

  if (data.type === 'SHOW_NOTIFICATION') {
    const notificationOptions = {
      body: data.body || 'Namaz vakti yaklaştı.',
      icon: data.icon || '/images/icons/icon-192x192.png',
      badge: data.badge || '/images/icons/icon-72x72.png',
      vibrate: data.vibrate || [200, 100, 200],
      tag: data.tag || 'prayer-notification',
      data: data.url || '/',
      requireInteraction: true,
      actions: [
        { action: 'open', title: 'Aç' },
        { action: 'dismiss', title: 'Kapat' }
      ]
    };

    self.registration.showNotification(data.title || 'Huzur Vakti', notificationOptions);
  }

  // Geri sayım bildirimi (namaz vaktine 1 saatten az kaldığında)
  if (data.type === 'COUNTDOWN_NOTIFICATION') {
    self.registration.showNotification(data.title || 'Huzur Vakti', {
      body: data.body || '',
      icon: data.icon || '/images/icons/icon-192x192.png',
      badge: data.badge || '/images/icons/icon-72x72.png',
      tag: data.tag || 'prayer-countdown',
      data: data.url || '/',
      requireInteraction: true,
      silent: true,
      vibrate: []
    });
  }

  // SW tarafından yönetilen geri sayım - her saniye güncellenir
  if (data.type === 'START_COUNTDOWN') {
    stopCountdownTimer();
    const targetTime = data.targetTime;
    const prayerName = data.prayerName || 'Namaz';

    if (!targetTime) return;

    countdownInterval = setInterval(() => {
      const now = Date.now();
      const remaining = targetTime - now;

      if (remaining <= 0) {
        stopCountdownTimer();
        self.registration.getNotifications({ tag: 'prayer-countdown-live' }).then(n => n.forEach(x => x.close()));
        return;
      }

      const hours = Math.floor(remaining / 3600000);
      const mins = Math.floor((remaining % 3600000) / 60000);
      const secs = Math.floor((remaining % 60000) / 1000);

      let body;
      if (hours > 0) {
        body = `${String(hours).padStart(2, '0')}:${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
      } else {
        body = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
      }

      self.registration.showNotification(`${prayerName} Vaktine Kalan Süre`, {
        body: body,
        icon: data.icon || '/images/icons/icon-192x192.png',
        badge: data.badge || '/images/icons/icon-72x72.png',
        tag: 'prayer-countdown-live',
        data: data.url || '/',
        requireInteraction: true,
        silent: true,
        vibrate: []
      });
    }, 1000);
  }

  // SW geri sayımını durdur
  if (data.type === 'STOP_COUNTDOWN') {
    stopCountdownTimer();
    self.registration.getNotifications({ tag: 'prayer-countdown-live' }).then(n => n.forEach(x => x.close()));
  }

  // Cuma namazı sessize alma
  if (data.type === 'SET_SILENT_MODE') {
    if (data.active) {
      // Sessiz mod bildirimi - yüksek öncelikli, kullanıcı etkileşimi gerektirir
      self.registration.showNotification(data.title || 'Cuma Namazı', {
        body: data.body || 'Telefon sessiz moda alındı.',
        icon: '/images/icons/icon-192x192.png',
        badge: '/images/icons/icon-72x72.png',
        tag: data.tag || 'friday-mute',
        vibrate: [200, 100, 200],
        requireInteraction: true,
        silent: false,
        actions: [
          { action: 'open', title: 'Aç' },
          { action: 'dismiss', title: 'Tamam' }
        ]
      });
    } else {
      // Sessiz mod bitti bildirimi
      self.registration.showNotification(data.title || 'Cuma Namazı Bitti', {
        body: data.body || 'Sessiz mod kaldırıldı.',
        icon: '/images/icons/icon-192x192.png',
        badge: '/images/icons/icon-72x72.png',
        tag: data.tag || 'friday-mute',
        vibrate: [200, 100, 200],
        requireInteraction: false,
        silent: false,
        actions: [
          { action: 'open', title: 'Aç' },
          { action: 'dismiss', title: 'Kapat' }
        ]
      });
    }
  }

  // Guncelleme icin eski SW'yi atla
  if (data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }

  // Bildirimi kapat (geri sayım bittiğinde veya 1 saatten fazla kaldığında)
  if (data.type === 'CLOSE_NOTIFICATION') {
    self.registration.getNotifications({ tag: data.tag }).then(notifications => {
      notifications.forEach(n => n.close());
    });
  }
});

// SW geri sayım zamanlayıcısı
let countdownInterval = null;

function stopCountdownTimer() {
  if (countdownInterval) {
    clearInterval(countdownInterval);
    countdownInterval = null;
  }
}

// Push bildirimi işleyicisi (sunucu tarafından)
self.addEventListener('push', (event) => {
  let data = {
    title: 'Huzur Vakti',
    body: 'Namaz vakti yaklaştı.',
    icon: '/images/icons/icon-192x192.png',
    badge: '/images/icons/icon-72x72.png'
  };

  try {
    if (event.data) {
      const parsed = event.data.json();
      data = { ...data, ...parsed };
    }
  } catch (e) {
    // JSON parse hatası, varsayılan kullan
  }

  event.waitUntil(
    self.registration.showNotification(data.title, {
      body: data.body,
      icon: data.icon,
      badge: data.badge,
      vibrate: data.vibrate || [200, 100, 200],
      data: data.url || '/',
      tag: data.tag || 'push-notification',
      requireInteraction: true,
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
