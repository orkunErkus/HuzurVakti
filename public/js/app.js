/**
 * Huzur Vakti - Ana JavaScript Dosyası
 * Alpine.js bileşenleri ve PWA fonksiyonları
 */

// Global tema başlatma - her sayfa yüklendiğinde hemen çalışır
(function initTheme() {
    const savedTheme = localStorage.getItem('theme_mode') || 'system';
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const isDark = savedTheme === 'dark' || (savedTheme === 'system' && prefersDark);
    document.documentElement.classList.toggle('dark', isDark);
})();

// Sayfa yüklendiğinde de çalıştır (SPA navigasyonları için)
document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('theme_mode') || 'system';
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const isDark = savedTheme === 'dark' || (savedTheme === 'system' && prefersDark);
    document.documentElement.classList.toggle('dark', isDark);
});

// Sistem teması değişikliğini dinle
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
    const savedTheme = localStorage.getItem('theme_mode') || 'system';
    if (savedTheme === 'system') {
        document.documentElement.classList.toggle('dark', e.matches);
    }
});

// Service Worker kaydı
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('/sw.js?v=4')
      .then((reg) => console.log('SW kayıtlı:', reg.scope))
      .catch((err) => console.error('SW kayıt hatası:', err));
  });
}



// Zıtlama bildirimi izni isteme
function requestNotificationPermission() {
  if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission();
  }
}

// Zıtlama aboneliği
async function subscribeToPush() {
  if (!('serviceWorker' in navigator) || !('PushManager' in window)) return;

  try {
    const reg = await navigator.serviceWorker.ready;
    const subscription = await reg.pushManager.subscribe({
      userVisibleOnly: true,
      applicationServerKey: 'YOUR_VAPID_PUBLIC_KEY'
    });
    console.log('Push aboneliği başarılı:', subscription);
    return subscription;
  } catch (error) {
    console.error('Push abonelik hatası:', error);
  }
}

// Konum tabanlı namaz vakitleri
async function getPrayerTimesByLocation() {
  return new Promise((resolve, reject) => {
    if (!navigator.geolocation) {
      reject(new Error('Konum_servisi_desteklenmiyor'));
      return;
    }

    navigator.geolocation.getCurrentPosition(
      async (position) => {
        const { latitude, longitude } = position.coords;
        try {
          const response = await fetch(
            `https://api.aladhan.com/v1/timings/${Date.now()}?latitude=${latitude}&longitude=${longitude}&method=13`
          );
          const data = await response.json();
          resolve(data.data);
        } catch (error) {
          reject(error);
        }
      },
      (error) => reject(error),
      { enableHighAccuracy: true, timeout: 10000 }
    );
  });
}

// Local storage yardımcı fonksiyonları
const Storage = {
  get(key, defaultValue = null) {
    try {
      const item = localStorage.getItem(key);
      return item ? JSON.parse(item) : defaultValue;
    } catch {
      return defaultValue;
    }
  },

  set(key, value) {
    try {
      localStorage.setItem(key, JSON.stringify(value));
    } catch (error) {
      console.error('Depolama hatası:', error);
    }
  },

  remove(key) {
    localStorage.removeItem(key);
  }
};

// Alpine.js bileşenleri
document.addEventListener('alpine:init', () => {

  // Sayım zamanlayıcı bileşeni
  Alpine.data('countdownTimer', () => ({
    nextPrayer: null,
    nextPrayerName: '',
    timeRemaining: { hours: 0, minutes: 0, seconds: 0 },
    intervalId: null,

    init() {
      this.updateCountdown();
      this.intervalId = setInterval(() => this.updateCountdown(), 1000);
      this.$watch('prayerTimes', () => this.updateCountdown());
    },

    updateCountdown() {
      if (!this.prayerTimes || Object.keys(this.prayerTimes).length === 0) {
        this.setFallbackCountdown();
        return;
      }

      const now = new Date();
      const prayers = [
        { name: 'İmsak', time: this.prayerTimes.Fajr },
        { name: 'Güneş', time: this.prayerTimes.Sunrise },
        { name: 'Öğle', time: this.prayerTimes.Dhuhr },
        { name: 'İkindi', time: this.prayerTimes.Asr },
        { name: 'Akşam', time: this.prayerTimes.Maghrib },
        { name: 'Yatsı', time: this.prayerTimes.Isha }
      ];

      for (const prayer of prayers) {
        if (!prayer.time) continue;
        const [hours, minutes] = prayer.time.split(':').map(Number);
        const prayerDate = new Date(now);
        prayerDate.setHours(hours, minutes, 0, 0);

        if (prayerDate > now) {
          this.nextPrayer = prayerDate;
          this.nextPrayerName = prayer.name;
          const diff = prayerDate - now;
          this.timeRemaining = {
            hours: Math.floor(diff / 3600000),
            minutes: Math.floor((diff % 3600000) / 60000),
            seconds: Math.floor((diff % 60000) / 1000)
          };
          return;
        }
      }

      // Tüm vakitler geçtiyse yarınki imsak
      const tomorrow = new Date(now);
      tomorrow.setDate(tomorrow.getDate() + 1);
      tomorrow.setHours(5, 30, 0, 0);
      this.nextPrayer = tomorrow;
      this.nextPrayerName = 'İmsak';
      const diff = tomorrow - now;
      this.timeRemaining = {
        hours: Math.floor(diff / 3600000),
        minutes: Math.floor((diff % 3600000) / 60000),
        seconds: Math.floor((diff % 60000) / 1000)
      };
    },

    setFallbackCountdown() {
      const now = new Date();
      const fallbackPrayers = [
        { name: 'İmsak', hour: 5, minute: 30 },
        { name: 'Güneş', hour: 7, minute: 0 },
        { name: 'Öğle', hour: 12, minute: 30 },
        { name: 'İkindi', hour: 16, minute: 0 },
        { name: 'Akşam', hour: 19, minute: 0 },
        { name: 'Yatsı', hour: 21, minute: 0 }
      ];

      for (const prayer of fallbackPrayers) {
        const prayerDate = new Date(now);
        prayerDate.setHours(prayer.hour, prayer.minute, 0, 0);
        if (prayerDate > now) {
          this.nextPrayer = prayerDate;
          this.nextPrayerName = prayer.name;
          const diff = prayerDate - now;
          this.timeRemaining = {
            hours: Math.floor(diff / 3600000),
            minutes: Math.floor((diff % 3600000) / 60000),
            seconds: Math.floor((diff % 60000) / 1000)
          };
          return;
        }
      }
    },

    destroy() {
      if (this.intervalId) clearInterval(this.intervalId);
    }
  }));

  // Tesbih sayacı bileşeni
  Alpine.data('tasbihCounter', () => ({
    count: 0,
    totalCount: 0,
    target: 33,
    lastSaved: 0,

    init() {
      this.count = Storage.get('tasbih_count', 0);
      this.totalCount = Storage.get('tasbih_total', 0);
    },

    increment() {
      this.count++;
      this.totalCount++;
      this.saveToStorage();
    },

    reset() {
      this.count = 0;
      this.saveToStorage();
    },

    saveToStorage() {
      Storage.set('tasbih_count', this.count);
      Storage.set('tasbih_total', this.totalCount);
      this.lastSaved = Date.now();
    },

    setTarget(newTarget) {
      this.target = parseInt(newTarget) || 33;
    },

    get progress() {
      return Math.min((this.count / this.target) * 100, 100);
    }
  }));

  // Tema değiştirme bileşeni - 3 mod: light, dark, system
  Alpine.data('themeToggle', () => ({
    mode: 'system',

    init() {
      this.mode = localStorage.getItem('theme_mode') || 'system';
      this.applyTheme();
      window.themeToggle = this;
    },

    toggle() {
      const modes = ['light', 'dark', 'system'];
      const currentIndex = modes.indexOf(this.mode);
      this.mode = modes[(currentIndex + 1) % modes.length];
      localStorage.setItem('theme_mode', this.mode);
      this.applyTheme();
    },

    setMode(newMode) {
      this.mode = newMode;
      localStorage.setItem('theme_mode', this.mode);
      this.applyTheme();
    },

    applyTheme() {
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      const isDark = this.mode === 'dark' || (this.mode === 'system' && prefersDark);
      document.documentElement.classList.toggle('dark', isDark);
    },

    get isDark() {
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      return this.mode === 'dark' || (this.mode === 'system' && prefersDark);
    }
  }));

  // Mobil menü bileşeni
  Alpine.data('mobileMenu', () => ({
    isOpen: false,

    toggle() {
      this.isOpen = !this.isOpen;
    },

    close() {
      this.isOpen = false;
    }
  }));

  // Arama işlevselliği bileşeni
  Alpine.data('searchComponent', () => ({
    query: '',
    results: [],
    isOpen: false,

    init() {
      this.$watch('query', (value) => {
        if (value.length >= 2) {
          this.performSearch(value);
        } else {
          this.results = [];
          this.isOpen = false;
        }
      });
    },

    async performSearch(query) {
      try {
        const response = await fetch(`/api/search?q=${encodeURIComponent(query)}`);
        const data = await response.json();
        this.results = data.results || [];
        this.isOpen = this.results.length > 0;
      } catch (error) {
        console.error('Arama hatası:', error);
        this.results = [];
      }
    },

    close() {
      this.isOpen = false;
      this.query = '';
    }
  }));

  // Bildirim izni bileşeni
  Alpine.data('notificationManager', () => ({
    permission: 'default',
    isSubscribed: false,

    init() {
      if ('Notification' in window) {
        this.permission = Notification.permission;
      }
    },

    async requestPermission() {
      if (!('Notification' in window)) {
        alert('Bildirimler bu tarayıcıda desteklenmiyor.');
        return;
      }

      const result = await Notification.requestPermission();
      this.permission = result;

      if (result === 'granted') {
        await subscribeToPush();
        this.isSubscribed = true;
      }
    }
  }));

});

// =============================================
// Namaz Vakti Bildirim Sistemi
// =============================================
(function initPrayerNotifications() {
  if (!('Notification' in window) || Notification.permission !== 'granted') return;
  if (!('serviceWorker' in navigator)) return;

  const STORAGE_KEY = 'huzur_prayer_notified';
  const CHECK_INTERVAL = 30000; // 30 saniyede bir kontrol
  const COUNTDOWN_TAG = 'prayer-countdown';
  const COUNTDOWN_THRESHOLD = 3600; // 1 saat (saniye)
  const KERAHAT_THRESHOLD = 2700; // 45 dakika (saniye)

  // Kerahat vakitlerini hesapla
  function getKerahatTimes(todayData) {
    const kerahatList = [];

    // 1. İşrak kerahatı - Güneş doğuşundan itibaren ~45 dk
    if (todayData.sun) {
      const [h, m] = todayData.sun.split(':').map(Number);
      const sunriseMin = h * 60 + m;
      kerahatList.push({
        key: 'kerahat_sunrise',
        name: 'İşrak Kerahatı',
        startMinutes: sunriseMin,
        duration: 45
      });
    }

    // 2. İstiva kerahatı - Öğleden ~15 dk önce (güneş tam tepede)
    if (todayData.dhuhr) {
      const [h, m] = todayData.dhuhr.split(':').map(Number);
      const dhuhrMin = h * 60 + m;
      kerahatList.push({
        key: 'kerahat_istiva',
        name: 'İstiva Kerahatı',
        startMinutes: dhuhrMin - 15,
        duration: 15
      });
    }

    // 3. Akşam kerahatı - Güneş batışından ~20 dk önce
    if (todayData.maghrib) {
      const [h, m] = todayData.maghrib.split(':').map(Number);
      const maghribMin = h * 60 + m;
      kerahatList.push({
        key: 'kerahat_sunset',
        name: 'Akşam Kerahatı',
        startMinutes: maghribMin - 20,
        duration: 20
      });
    }

    return kerahatList;
  }

  function getNotifiedPrayers() {
    try {
      return JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
    } catch { return {}; }
  }

  function markNotified(prayerKey) {
    const today = new Date().toDateString();
    const data = getNotifiedPrayers();
    if (!data[today]) data[today] = {};
    data[today][prayerKey] = true;
    localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
  }

  function wasNotifiedToday(prayerKey) {
    const today = new Date().toDateString();
    const data = getNotifiedPrayers();
    return data[today] && data[today][prayerKey] === true;
  }

  async function fetchTodayPrayerTimes(settings) {
    try {
      let locationId = null;

      // Önce localStorage'dan konumu dene
      const saved = localStorage.getItem('huzur_location');
      if (saved) {
        const loc = JSON.parse(saved);
        if (loc.id) locationId = loc.id;
      }

      // localStorage'da yoksa kullanıcı ayarlarından konumu al
      if (!locationId && settings && settings.city && settings.district) {
        try {
          const searchRes = await fetch('/api/v1/diyanet/search?q=' + encodeURIComponent(settings.city + ' ' + settings.district));
          const searchJson = await searchRes.json();
          if (searchJson.data && searchJson.data.length > 0) {
            locationId = searchJson.data[0].id;
          }
        } catch (e) {}
      }

      if (!locationId) return null;

      const res = await fetch('/api/v1/diyanet/prayertimes?location_id=' + locationId);
      const json = await res.json();
      if (!json.data) return null;

      const now = new Date();
      const todayStr = now.getFullYear() + '-' +
        String(now.getMonth() + 1).padStart(2, '0') + '-' +
        String(now.getDate()).padStart(2, '0');

      return json.data.find(d => d.date && d.date.substring(0, 10) === todayStr);
    } catch {
      return null;
    }
  }

  async function fetchUserSettings() {
    try {
      const res = await fetch('/api/v1/profile');
      const json = await res.json();
      if (json.success && json.data && json.data.settings) {
        return json.data.settings;
      }
      return null;
    } catch {
      return null;
    }
  }

  // SW geri sayımını başlat/durdur
  let activeCountdownPrayer = null;

  function sendStartCountdown(targetTimestamp, prayerName) {
    if (navigator.serviceWorker.controller) {
      navigator.serviceWorker.controller.postMessage({
        type: 'START_COUNTDOWN',
        targetTime: targetTimestamp,
        prayerName: prayerName,
        icon: '/images/icons/icon-192x192.png',
        badge: '/images/icons/icon-72x72.png',
        url: '/',
        tag: 'prayer-countdown-live'
      });
    }
  }

  function sendStopCountdown() {
    if (navigator.serviceWorker.controller) {
      navigator.serviceWorker.controller.postMessage({
        type: 'STOP_COUNTDOWN'
      });
    }
    closeNotification('prayer-countdown-live');
  }

  // Geri sayım bildirimini güncelle (namaz + kerahat)
  async function updateCountdownNotification(todayData) {
    const prayers = [
      { key: 'fajr', name: 'İmsak' },
      { key: 'dhuhr', name: 'Öğle' },
      { key: 'asr', name: 'İkindi' },
      { key: 'maghrib', name: 'Akşam' },
      { key: 'isha', name: 'Yatsı' }
    ];

    const now = new Date();
    const nowMinutes = now.getHours() * 60 + now.getMinutes();
    const nowSeconds = nowMinutes * 60 + now.getSeconds();

    // En yakın vakti bul (namaz + kerahat)
    let nextEvent = null;
    let nextTimeSeconds = 0;
    let nextTimeDate = null;
    let nextThreshold = COUNTDOWN_THRESHOLD;

    // Namaz vakitlerini kontrol et
    for (const prayer of prayers) {
      if (!todayData[prayer.key]) continue;
      const [h, m] = todayData[prayer.key].split(':').map(Number);
      const prayerSeconds = h * 3600 + m * 60;

      if (prayerSeconds > nowSeconds) {
        nextEvent = { key: prayer.key, name: prayer.name };
        nextTimeSeconds = prayerSeconds;
        nextTimeDate = new Date(now);
        nextTimeDate.setHours(h, m, 0, 0);
        nextThreshold = COUNTDOWN_THRESHOLD;
        break;
      }
    }

    // Kerahat vakitlerini kontrol et (en yakın kerahatı bul)
    const kerahatList = getKerahatTimes(todayData);
    for (const kerahat of kerahatList) {
      const kerahatSeconds = kerahat.startMinutes * 60;

      if (kerahatSeconds > nowSeconds) {
        // Kerahat namazdan önce mi geliyor? Önce ise kerahatı göster
        if (!nextEvent || kerahatSeconds < nextTimeSeconds) {
          nextEvent = { key: kerahat.key, name: kerahat.name };
          nextTimeSeconds = kerahatSeconds;
          nextTimeDate = new Date(now);
          nextTimeDate.setHours(0, kerahat.startMinutes, 0, 0);
          nextThreshold = KERAHAT_THRESHOLD;
        }
      }
    }

    if (!nextEvent || !nextTimeDate) {
      if (activeCountdownPrayer) {
        activeCountdownPrayer = null;
        sendStopCountdown();
      }
      return;
    }

    const remainingSeconds = nextTimeSeconds - nowSeconds;

    if (remainingSeconds > nextThreshold || remainingSeconds <= 0) {
      if (activeCountdownPrayer) {
        activeCountdownPrayer = null;
        sendStopCountdown();
      }
      return;
    }

    const eventKey = nextEvent.key;
    if (activeCountdownPrayer && activeCountdownPrayer !== eventKey) {
      sendStopCountdown();
    }

    if (activeCountdownPrayer !== eventKey) {
      activeCountdownPrayer = eventKey;
      sendStartCountdown(nextTimeDate.getTime(), nextEvent.name);
    }
  }

  // Bildirimi kapat
  function closeNotification(tag) {
    if (navigator.serviceWorker.controller) {
      navigator.serviceWorker.controller.postMessage({
        type: 'CLOSE_NOTIFICATION',
        tag: tag
      });
    } else {
      navigator.serviceWorker.ready.then(reg => {
        reg.getNotifications({ tag: tag }).then(notifications => {
          notifications.forEach(n => n.close());
        });
      });
    }
  }

  async function checkPrayerTimes() {
    const settings = await fetchUserSettings();
    if (!settings) return;

    const todayData = await fetchTodayPrayerTimes(settings);
    if (!todayData) return;

    const reminderMinutes = settings.reminder_minutes ?? 10;
    const vibration = settings.vibration ?? 1;
    const adhanSound = settings.adhan_sound || 'classic';

    const prayers = [
      { key: 'fajr', dbField: 'notification_fajr', name: 'İmsak' },
      { key: 'dhuhr', dbField: 'notification_dhuhr', name: 'Öğle' },
      { key: 'asr', dbField: 'notification_asr', name: 'İkindi' },
      { key: 'maghrib', dbField: 'notification_maghrib', name: 'Akşam' },
      { key: 'isha', dbField: 'notification_isha', name: 'Yatsı' }
    ];

    const now = new Date();
    const nowMinutes = now.getHours() * 60 + now.getMinutes();

    for (const prayer of prayers) {
      if (!todayData[prayer.key]) continue;

      // Kullanıcının bu vakit için bildirimi açık mı?
      if (!settings[prayer.dbField]) continue;

      const [h, m] = todayData[prayer.key].split(':').map(Number);
      const prayerMinutes = h * 60 + m;

      // Hatırlatma zamanı: reminderMinutes dakika önce veya tam vaktinde (reminderMinutes=0)
      let triggerMinutes;
      if (reminderMinutes > 0) {
        triggerMinutes = prayerMinutes - reminderMinutes;
      } else {
        triggerMinutes = prayerMinutes;
      }

      // Daha önce bildirim gönderildi mi?
      if (wasNotifiedToday(prayer.key + '_' + reminderMinutes)) continue;

      // Zaman kontrolü: trigger zamanına ulaştık mı (30 saniye tolerans)
      if (nowMinutes >= triggerMinutes && nowMinutes < prayerMinutes) {
        // Bildirim gönder
        markNotified(prayer.key + '_' + reminderMinutes);

        const title = 'Namaz Vakti Yaklaştı';
        const body = prayer.name + ' vakti ' +
          (reminderMinutes > 0 ? reminderMinutes + ' dakika sonra' : 'girdi');

        if (navigator.serviceWorker.controller) {
          navigator.serviceWorker.controller.postMessage({
            type: 'SHOW_NOTIFICATION',
            title: title,
            body: body,
            icon: '/images/icons/icon-192x192.png',
            badge: '/images/icons/icon-72x72.png',
            vibrate: vibration ? [200, 100, 200] : [],
            sound: adhanSound,
            tag: 'prayer-' + prayer.key
          });
        } else {
          // Fallback: directly show notification via SW registration
          try {
            const reg = await navigator.serviceWorker.ready;
            reg.showNotification(title, {
              body: body,
              icon: '/images/icons/icon-192x192.png',
              badge: '/images/icons/icon-72x72.png',
              vibrate: vibration ? [200, 100, 200] : [],
              tag: 'prayer-' + prayer.key,
              requireInteraction: true
            });
          } catch (e) {
            console.error('Bildirim gösterilemedi:', e);
          }
        }
      }
    }

    // Geri sayım bildirimini güncelle (sadece ayar açık ise)
    if (settings.notification_countdown) {
      await updateCountdownNotification(todayData);
    } else {
      // Ayar kapalıysa varsa kapat
      if (activeCountdownPrayer) {
        activeCountdownPrayer = null;
        sendStopCountdown();
      }
    }
  }

  // Sayfa yüklendiğinde eski geri sayım bildirimlerini temizle
  setTimeout(() => {
    if (activeCountdownPrayer) {
      activeCountdownPrayer = null;
      sendStopCountdown();
    }
  }, 1000);

  // Sayfa yüklendiğinde hemen bir kere kontrol et, sonra periyodik olarak
  setTimeout(checkPrayerTimes, 5000);
  setInterval(checkPrayerTimes, CHECK_INTERVAL);
})();

// =============================================
// Cuma Namazı Sessize Alma Sistemi
// =============================================
(function initFridayMute() {
  if (!('Notification' in window) || Notification.permission !== 'granted') return;
  if (!('serviceWorker' in navigator)) return;

  const STORAGE_KEY = 'huzur_friday_mute_state';
  const CHECK_INTERVAL = 30000;
  const MUTE_TAG = 'friday-mute';

  function closeMuteNotification(tag) {
    if (navigator.serviceWorker.controller) {
      navigator.serviceWorker.controller.postMessage({
        type: 'CLOSE_NOTIFICATION',
        tag: tag
      });
    } else {
      navigator.serviceWorker.ready.then(reg => {
        reg.getNotifications({ tag: tag }).then(notifications => {
          notifications.forEach(n => n.close());
        });
      });
    }
  }

  function getState(key) {
    try {
      const data = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
      return key ? data[key] : data;
    } catch { return null; }
  }

  function setState(key, value) {
    try {
      const data = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
      data[key] = value;
      localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
    } catch {}
  }

  function clearState() {
    localStorage.removeItem(STORAGE_KEY);
  }

  async function checkFridayMute() {
    const settings = await fetchUserSettings();
    if (!settings) return;

    // Kullanıcı bu özelliği aktif etmemişse
    if (!settings.friday_mute_enabled) {
      closeMuteNotification(MUTE_TAG);
      return;
    }

    // Bugün Cuma mı? (5 = Cuma, JS'de Sunday=0)
    const now = new Date();
    if (now.getDay() !== 5) {
      closeMuteNotification(MUTE_TAG);
      return;
    }

    const todayData = await fetchTodayPrayerTimes(settings);
    if (!todayData || !todayData.dhuhr) return;

    // Cuma namazı öğle vaktinde kılınır
    const [h, m] = todayData.dhuhr.split(':').map(Number);
    const prayerMinutes = h * 60 + m;
    const nowMinutes = now.getHours() * 60 + now.getMinutes();

    const muteBefore = 10; // 10 dakika önce sessize al
    const muteDuration = 45; // 45 dakika sessiz kal

    const muteStart = prayerMinutes - muteBefore;
    const muteEnd = muteStart + muteDuration;

    // Sessiz mod başlangıcı
    if (nowMinutes >= muteStart && nowMinutes < prayerMinutes) {
      if (!getState('isMuted')) {
        setState('isMuted', true);
        setState('mutedAt', nowMinutes);

        if (navigator.serviceWorker.controller) {
          navigator.serviceWorker.controller.postMessage({
            type: 'SET_SILENT_MODE',
            active: true,
            tag: MUTE_TAG,
            title: 'Cuma Namazı',
            body: 'Telefon sessiz moda alındı. Cuma namazı süresince (45 dk) sessiz kalacak.'
          });
        }
      }
      return;
    }

    // Cuma namazı vakti ve sonrası (sessiz kalma süresi)
    if (nowMinutes >= prayerMinutes && nowMinutes < muteEnd) {
      if (!getState('isMuted')) {
        setState('isMuted', true);
        setState('mutedAt', nowMinutes);

        if (navigator.serviceWorker.controller) {
          navigator.serviceWorker.controller.postMessage({
            type: 'SET_SILENT_MODE',
            active: true,
            tag: MUTE_TAG,
            title: 'Cuma Namazı',
            body: 'Telefon sessiz moda alındı. Hutbe ve namaz süresince sessiz kalacak.'
          });
        }
      }
      return;
    }

    // Sessiz mod bitti
    if (getState('isMuted') && nowMinutes >= muteEnd) {
      setState('isMuted', false);
      closeMuteNotification(MUTE_TAG);

      if (navigator.serviceWorker.controller) {
        navigator.serviceWorker.controller.postMessage({
          type: 'SET_SILENT_MODE',
          active: false,
          tag: MUTE_TAG,
          title: 'Cuma Namazı Bitti',
          body: 'Sessiz mod kaldırıldı. Normal ses seviyesine dönüldü.'
        });
      }
    }
  }

  // Hemen kontrol et, sonra periyodik olarak
  setTimeout(checkFridayMute, 5000);
  setInterval(checkFridayMute, CHECK_INTERVAL);
})();
