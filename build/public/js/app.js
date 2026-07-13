/**
 * Huzur Vakti - Ana JavaScript Dosyası
 * Alpine.js bileşenleri ve PWA fonksiyonları
 */

// Service Worker kaydı
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('/sw.js')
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

  // Tema değiştirme bileşeni
  Alpine.data('themeToggle', () => ({
    isDark: false,

    init() {
      this.isDark = Storage.get('theme_dark', false);
      this.applyTheme();
    },

    toggle() {
      this.isDark = !this.isDark;
      Storage.set('theme_dark', this.isDark);
      this.applyTheme();
    },

    applyTheme() {
      document.documentElement.classList.toggle('dark', this.isDark);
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
