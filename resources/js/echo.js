/**
 * Huzur Vakti - Şablon Veri Enjeksiyonu
 * Sunucu tarafı verilerinin istemci tarafına aktarılması
 */

window.HUZUR = {
  // Uygulama temel URL'i
  baseUrl: window.location.origin || 'http://localhost:3000',

  // CSRF token (Laravel oturum koruması için)
  csrfToken: document.querySelector('meta[name="csrf-token"]')?.content || '',

  // Mevcut kullanıcı bilgileri (oturum açmışsa)
  user: window.__USER__ || null,

  // Namaz vakitleri verisi
  prayerTimes: window.__PRAYER_TIMES__ || {},

  // Uygulama ayarları
  settings: window.__SETTINGS__ || {
    theme: 'light',
    notifications: true,
    language: 'tr',
    calculationMethod: 13, // Diyanet İşleri Başkanlığı
    latitude: null,
    longitude: null
  },

  // Yardımcı fonksiyonlar
  helpers: {
    // Tarih formatla
    formatDate(date, format = 'DD MMMM YYYY') {
      const d = new Date(date);
      const options = {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      };
      return d.toLocaleDateString('tr-TR', options);
    },

    // Saat formatla
    formatTime(time) {
      if (!time) return '--:--';
      return time.substring(0, 5);
    },

    // Konum izni kontrolü
    async checkLocationPermission() {
      if (!navigator.geolocation) return false;
      try {
        const permission = await navigator.permissions.query({ name: 'geolocation' });
        return permission.state === 'granted';
      } catch {
        return false;
      }
    },

    // Local storage güvenli okuma
    getStorage(key, defaultValue = null) {
      try {
        const item = localStorage.getItem(`huzur_${key}`);
        return item ? JSON.parse(item) : defaultValue;
      } catch {
        return defaultValue;
      }
    },

    // Local storage güvenli yazma
    setStorage(key, value) {
      try {
        localStorage.setItem(`huzur_${key}`, JSON.stringify(value));
      } catch (error) {
        console.warn('Depolama hatası:', error);
      }
    }
  }
};

// Geliştirme modu bilgisi
if (window.location.hostname === 'localhost') {
  window.HUZUR.debug = true;
  console.log('🔧 Huzur Vakti - Geliştirme Modu');
}

// Global erişim için
window.huzur = window.HUZUR;
