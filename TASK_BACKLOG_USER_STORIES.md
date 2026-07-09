# Huzur Vakti v1.0 - Proje Görev Listeleri, Kullanıcı Hikayeleri ve Kabul Test Senaryoları

## İçindekiler
1. [Dashboard](#1-dashboard)
2. [Namaz Vakitleri](#2-namaz-vakitleri)
3. [Kur'an-ı Kerim](#3-kuran-ı-kerim)
4. [Hadis](#4-hadis)
5. [Dualar](#5-dualar)
6. [Esmaül Hüsna](#6-esmaül-hüsna)
7. [Dijital Tesbih](#7-dijital-tesbih)
8. [Hatim Takibi](#8-hatim-takibi)
9. [Profil](#9-profil)
10. [Kimlik Doğrulama](#10-kimlik-doğrulama)
11. [Yönetim Paneli](#11-yönetim-paneli)
12. [Bildirim Sistemi](#12-bildirim-sistemi)
13. [PWA & Çevrimdışı](#13-pwa-çevrimdışı)
14. [Arama](#14-arama)
15. [Kıble](#15-kıble)

---

## 1. Dashboard

### 1.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| DASH-US-001 | Bir Müslüman kullanıcı olarak, uygulamayı açtığımda güncel namaz vakitlerini ve bir sonraki namaza kalan süreyi görmem ki namaz hazırlıklarımı zamanında yapabileyim | Yüksek |
| DASH-US-002 | Bir Müslüman kullanıcı olarak, dashboard'da günlük hadis ve dua görmem ki günlük manevi beslenmemi sağlayabileyim | Orta |
| DASH-US-003 | Bir Müslüman kullanıcı olarak, hava durumu bilgisini dashboard'da görmem ki namaz hazırlıklarımı planlayabileyim | Düşük |
| DASH-US-004 | Bir Müslüman kullanıcı olarak, son okuduğum sureye ve sayfaya hızlıca erişmem ki kaldığım yerden devam edebileyim | Yüksek |
| DASH-US-005 | Bir Müslüman kullanıcı olarak, kişiselleştirilmiş dashboard düzenini belirleyebilmem ki en çok kullandığım bölümlere kolayca erişebileyim | Orta |
| DASH-US-006 | Bir Müslüman kullanıcı olarak, hatim takip durumunu dashboard'da özet olarak görebilmem ki hedefime olan ilerlememi takip edebileyim | Orta |
| DASH-US-007 | Bir Müslüman kullanıcı olarak, bildirim tercihlerimi dashboard'dan yönetebilmem ki istenmeyen bildirimleri engelleyebileyim | Düşük |
| DASH-US-008 | Bir Müslüman kullanıcı olarak, dashboard'da Quick Action butonları görmem ki sık kullandığım özelliklere hızla erişebileyim | Yüksek |

### 1.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| DASH-T-001 | Dashboard ana şablonu ve layout tasarımı | Yüksek | 8 | Yok |
| DASH-T-002 | Namaz vakitleri widget modülü geliştirme | Yüksek | 12 | DASH-T-001 |
| DASH-T-003 | Bir sonraki namaza geri sayım sayacı | Yüksek | 6 | DASH-T-002 |
| DASH-T-004 | Hava durumu API entegrasyonu | Düşük | 8 | DASH-T-001 |
| DASH-T-005 | Günlük Hadis widget modülü | Orta | 6 | DASH-T-001 |
| DASH-T-006 | Günlük Dua widget modülü | Orta | 6 | DASH-T-001 |
| DASH-T-007 | Son Okunan Sure widget modülü | Yüksek | 8 | DASH-T-001 |
| DASH-T-008 | Hatim Özet widget modülü | Orta | 8 | DASH-T-001 |
| DASH-T-009 | Kişiselleştirme ayarları paneli | Orta | 10 | DASH-T-001 |
| DASH-T-010 | Quick Action butonları modülü | Yüksek | 6 | DASH-T-001 |
| DASH-T-011 | Dashboard responsive tasarım optimizasyonu | Yüksek | 8 | DASH-T-001, DASH-T-002 |
| DASH-T-012 | Dashboard veri önbellek stratejisi | Orta | 6 | DASH-T-001 |
| DASH-T-013 | Dashboard performans testleri | Yüksek | 6 | Tüm DASH görevleri |
| DASH-T-014 | Dashboard erişilebilirlik optimizasyonu | Orta | 6 | DASH-T-011 |
| DASH-T-015 | Dashboard analitik entegrasyonu | Düşük | 4 | DASH-T-001 |

### 1.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| DASH-AT-001 | Namaz vakitleri doğru gösteriliyor | Kullanıcı giriş yapmış, konum izni verilmiş | Dashboard'u aç | Güncel tarihe ait 6 namaz vakti doğru formatta gösterilir |
| DASH-AT-002 | Bir sonraki namaza geri sayım çalışıyor | Kullanıcı giriş yapmış | Dashboard'u aç | Geri sayım sayacı aktif olur, süre saniye bazında doğru azalır |
| DASH-AT-003 | Geçmiş namaz vakitleri gösterilmiyor | Kullanıcı giriş yapmış | Dashboard'u aç | Sadece güncel tarihe ait vakitler gösterilir, geçmiş vakitler gizlenir |
| DASH-AT-004 | Widget'lar kişiselleştirilebiliyor | Kullanıcı giriş yapmış | Ayarlar panelinden widget sırasını değiştir | Yeni sıralama kaydedilir, sayfa yenilendiğinde yeni sıra korunur |
| DASH-AT-005 | Quick Action butonları çalışıyor | Kullanıcı giriş yapmış | Quick Action butonuna tıkla | İlgili bölüme hızlıca yönlendirilir |
| DASH-AT-006 | Son okunan sure widget'ı çalışıyor | Kullanıcı daha önce Kur'an okumuş | Dashboard'u aç | Son okunan sure ve sayfa numarası gösterilir, "Devam Et" butonu aktif |
| DASH-AT-007 | Hava durumu bilgisi gösteriliyor | Kullanıcı konum izni vermiş | Dashboard'u aç | Güncel sıcaklık ve hava durumu ikonu gösterilir |
| DASH-AT-008 | Dashboard offline modda çalışıyor | Kullanıcı internet bağlantısı kesilmiş | Dashboard'u aç | Önbelleğe alınmış veriler gösterilir, offline göstergesi görünür |
| DASH-AT-009 | Dashboard 3 saniyeden kısa sürede yükleniyor | Kullanıcı 3G bağlantı hızında | Dashboard'u aç | Sayfa 3 saniye içinde tamamen yüklenir |
| DASH-AT-010 | Dashboard mobil cihazlarda doğru görüntüleniyor | Kullanıcı mobil cihaz kullanıyor | Dashboard'u aç | Responsive tasarım uygulanır, tüm widget'lar mobilde okunabilir |

---

## 2. Namaz Vakitleri

### 2.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| PT-US-001 | Bir Müslüman kullanıcı olarak, bulunduğum konuma göre namaz vakitlerini görmem ki ibadetlerimi zamanında yapabileyim | Yüksek |
| PT-US-002 | Bir Müslüman kullanıcı olarak, farklı şehirlerin namaz vakitlerini karşılaştırmam ki seyahat planlarımı ibadetlerime göre yapabileyim | Orta |
| PT-US-003 | Bir Müslüman kullanıcı olarak, namaz vakitlerini takvime ekleyebilmem ki namazlarımı planlayabileyim | Yüksek |
| PT-US-004 | Bir Müslüman kullanıcı olarak, namaz vakti yaklaştığında bildirim almam ki namaz hazırlıklarına başlayabileyim | Yüksek |
| PT-US-005 | Bir Müslüman kullanıcı olarak, namaz vakti hesaplama metodunu seçebilmem ki tercih ettiğim fetvaya göre hareket edebileyim | Orta |
| PT-US-006 | Bir Müslüman kullanıcı olarak, kendi konumumu manuel olarak ayarlayabilmem ki GPS olmayan cihazlarda da doğru vakitleri görebileyim | Yüksek |
| PT-US-007 | Bir Müslüman kullanıcı olarak, namaz vakitlerini paylaşabilmem ki ailemle ve arkadaşlarımla bilgi paylaşabileyim | Düşük |
| PT-US-008 | Bir Müslüman kullanıcı olarak, namaz vakitleri geçmişini görebilmem ki kendi namaz takibimi yapabileyim | Orta |

### 2.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| PT-T-001 | Namaz vakitleri veritabanı şeması oluşturma | Yüksek | 4 | Yok |
| PT-T-002 | API endpoint'leri geliştirme (tüm şehirler için) | Yüksek | 16 | PT-T-001 |
| PT-T-003 | Konum tabanlı namaz vakitleri servisi | Yüksek | 12 | PT-T-002 |
| PT-T-004 | Manuel konum girişi modülü | Yüksek | 8 | PT-T-003 |
| PT-T-005 | Takvim görünümü bileşeni | Yüksek | 12 | PT-T-002 |
| PT-T-006 | Liste görünümü bileşeni | Yüksek | 8 | PT-T-002 |
| PT-T-007 | Namaz vakitleri hesaplama motoru (Diyanet, MWL, ISNA vb.) | Orta | 20 | PT-T-001 |
| PT-T-008 | Takvime ekleme fonksiyonu (.ics dosyası) | Yüksek | 8 | PT-T-002 |
| PT-T-009 | Bildirim entegrasyonu | Yüksek | 8 | PT-T-002 |
| PT-T-010 | Karşılaştırma modülü | Orta | 10 | PT-T-002 |
| PT-T-011 | Paylaşım fonksiyonu | Düşük | 4 | PT-T-002 |
| PT-T-012 | Namaz takibi istatistikleri | Orta | 10 | PT-T-002 |
| PT-T-013 | Cache stratejisi ve offline desteği | Yüksek | 8 | PT-T-002 |
| PT-T-014 | Responsive tasarım optimizasyonu | Yüksek | 8 | PT-T-005, PT-T-006 |
| PT-T-015 | Performans ve yük testleri | Yüksek | 6 | Tüm PT görevleri |

### 2.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| PT-AT-001 | Konum izni ile namaz vakitleri gösteriliyor | Kullanıcı konum izni vermiş | Sayfayı aç | Doğru konuma ait güncel namaz vakitleri listelenir |
| PT-AT-002 | Manuel konum girişi çalışıyor | Kullanıcı konum izni vermemiş | Şehir adı gir ve ara | Seçilen şehre ait namaz vakitleri gösterilir |
| PT-AT-003 | Takvim görünümü doğru çalışıyor | Kullanıcı giriş yapmış | Takvim görünümüne geç | Aylık namaz vakitleri takvim formatında gösterilir |
| PT-AT-004 | Takvime ekleme çalışıyor | Kullanıcı giriş yapmış | Takvime ekle butonuna tıkla | .ics dosyası indirilir, takvime eklenebilir |
| PT-AT-005 | Namaz vakti bildirimi gönderiliyor | Bildirim tercihi aktif | Namaz vaktinden 15 dakika önce | Bildirim alınır, doğru vakit adı gösterilir |
| PT-AT-006 | Karşılaştırma modülü çalışıyor | Kullanıcı giriş yapmış | Farklı şehirleri seç | Seçilen şehirlerin namaz vakitleri yan yana gösterilir |
| PT-AT-007 | Offline modda namaz vakitleri gösteriliyor | Önceki veriler önbelleğe alınmış | İnternet bağlantısını kes | Önbelleğe alınmış namaz vakitleri gösterilir |
| PT-AT-008 | Namaz vakitleri 1000'den fazla şehir için çalışıyor | Veritabanı dolu | Şehir arama | Tüm şehirler listelenir, arama performansı 200ms altında |
| PT-AT-009 | Gün batımı namaz vakti doğru hesaplanıyor | Kullanıcı konum vermiş | İmsak ve akşam vakitlerini kontrol et | Vakitler güneş konumuna göre doğru hesaplanır |
| PT-AT-010 | Takvim görüntüleme hatası almıyor | Kullanıcı giriş yapmış | Aylık takvimi tara | Tüm aylar hatasız görüntülenir |

---

## 3. Kur'an-ı Kerim

### 3.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| QR-US-001 | Bir Müslüman kullanıcı olarak, Kur'an-ı Kerim'i dijital ortamda okumam ki her an ve her yerde ibadetimi yapabileyim | Yüksek |
| QR-US-002 | Bir Müslüman kullanıcı olarak, farklı meal seçeneklerini görmem ki meal karşılaştırması yapabileyim | Yüksek |
| QR-US-003 | Bir Müslüman kullanıcı olarak, okuduğum sureyi ve ayeti işaretleyebilmem ki kaldığım yerden devam edebileyim | Yüksek |
| QR-US-004 | Bir Müslüman kullanıcı olarak, sure arama yapabilmem ki aradığım sureyi hızla bulabileyim | Yüksek |
| QR-US-005 | Bir Müslüman kullanıcı olarak, ayet mealini ve Arapça metni yan yana görebilmem ki hem meal hem Arapça okuyabileyim | Yüksek |
| QR-US-006 | Bir Müslüman kullanıcı olarak, okuma geçmişimi görebilmem ki okuma alışkanlığımı takip edebileyim | Orta |
| QR-US-007 | Bir Müslüman kullanıcı olarak, sureleri kategorilere göre filtreleyebilmem ki Mekki-Medeni ayetleri ayırt edebileyim | Orta |
| QR-US-008 | Bir Müslüman kullanıcı olarak, okuduğum ayetleri sık kullanılanlara ekleyebilmem ki önemli bulduğum ayetlere kolayca erişebileyim | Orta |
| QR-US-009 | Bir Müslüman kullanıcı olarak, sesli Kur'an dinleyebilmem ki yolculukta veya göz yorgunluğunda Kur'an dinleyebileyim | Yüksek |
| QR-US-010 | Bir Müslüman kullanıcı olarak, okuma modunu özelleştirebilmem (font boyutu, tema, satır aralığı) ki okumayı konforlu hale getirebileyim | Orta |

### 3.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| QR-T-001 | Kur'an veritabanı şeması (sureler, ayetler, mealler) | Yüksek | 6 | Yok |
| QR-T-002 | Kur'an metni API endpoint'leri | Yüksek | 16 | QR-T-001 |
| QR-T-003 | Sure listesi görünümü | Yüksek | 10 | QR-T-002 |
| QR-T-004 | Ayet görüntüleme bileşeni (Arapça + meal) | Yüksek | 16 | QR-T-002 |
| QR-T-005 | Sayfa bazlı görüntüleme modu | Yüksek | 14 | QR-T-004 |
| QR-T-006 | Sure arama ve filtreleme modülü | Yüksek | 10 | QR-T-002 |
| QR-T-007 | Okuma işaretleme sistemi (bookmark) | Yüksek | 10 | QR-T-004 |
| QR-T-008 | Okuma geçmişi takibi | Orta | 8 | QR-T-004 |
| QR-T-009 | Kategori filtreleme (Mekki-Medeni, Cüz vb.) | Orta | 8 | QR-T-002 |
| QR-T-010 | Sesli okuma entegrasyonu | Yüksek | 16 | QR-T-004 |
| QR-T-011 | Okuma modu özelleştirme paneli | Orta | 12 | QR-T-004 |
| QR-T-012 | Sık kullanılanlar listesi | Orta | 8 | QR-T-004 |
| QR-T-013 | Sayfa arası geçiş animasyonu | Düşük | 6 | QR-T-004 |
| QR-T-014 | Offline okuma desteği | Yüksek | 10 | QR-T-002 |
| QR-T-015 | Performans optimizasyonu (büyük metin yükleme) | Yüksek | 8 | QR-T-004 |

### 3.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| QR-AT-001 | Sure listesi doğru yükleniyor | Uygulama açık | Kur'an bölümüne git | 114 sure sıra numarasına göre listelenir |
| QR-AT-002 | Arapça metin doğru gösteriliyor | Sure seçilerek | Bir sure seç | Arapça metin doğru Unicode ile gösterilir, harfler birleşik |
| QR-AT-003 | Meal doğru gösteriliyor | Sure seçilerek | Bir sure seç | Seçilen meal ile ayetler gösterilir, meal değişikliği uygulanır |
| QR-AT-004 | Bookmark ekleme çalışıyor | Kullanıcı giriş yapmış | Bir ayeti işaretle | Ayet sık kullanılanlara eklenir, listelenir |
| QR-AT-005 | Arama fonksiyonu çalışıyor | Kur'an bölümü açık | Sure adı veya numarası gir | Doğru sure(ler) bulunur, süre 200ms altında |
| QR-AT-006 | Sesli okuma çalışıyor | Hoparlör aktif | Sesli oku butonuna tıkla | Doğru tilavet sesi çalınır, durdurulabilir |
| QR-AT-007 | Sayfa geçişleri sorunsuz | Kur'an açık | İleri/geri butonuna tıkla | Animasyonlu geçiş yapılır, içerik doğru yüklenir |
| QR-AT-008 | Offline modda okuma yapılabiliyor | Önceki sayfalar önbelleğe alınmış | İnterneti kes, Kur'an aç | Önbelleğe alınmış sureler gösterilir |
| QR-AT-009 | Font boyutu değiştirme çalışıyor | Kur'an açık | Font boyutu ayarla | Metin boyutu değişir, tercih kaydedilir |
| QR-AT-010 | 114 sure eksiksiz yükleniyor | Veritabanı dolu | Tüm sureleri tara | 114 sure hatasız yüklenir, toplam ayet sayısı doğru |

---

## 4. Hadis

### 4.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| HD-US-001 | Bir Müslüman kullanıcı olarak, günlük hadisler görebilmem ki sünnet hakkında bilgilenmemi sağlayabileyim | Yüksek |
| HD-US-002 | Bir Müslüman kullanıcı olarak, hadisleri kategorilere göre filtreleyebilmem ki ilgilendiğim konuda hadis bulabileyim | Yüksek |
| HD-US-003 | Bir Müslüman kullanıcı olarak, hadisleri sık kullanılanlara ekleyebilmem ki önemli bulduğum hadislere kolayca erişebileyim | Yüksek |
| HD-US-004 | Bir Müslüman kullanıcı olarak, hadisleri paylaşabilmem ki ailemle ve arkadaşlarımla paylaşabileyim | Orta |
| HD-US-005 | Bir Müslüman kullanıcı olarak, günlük hadis bildirimi almam ki her gün yeni bir hadis öğrenebileyim | Yüksek |
| HD-US-006 | Bir Müslüman kullanıcı olarak, hadislerin kaynak bilgilerini görebilmem ki güvenilirliğini doğrulayabileyim | Yüksek |
| HD-US-007 | Bir Müslüman kullanıcı olarak, hadis araması yapabilmem ki belirli konularda hadis bulabileyim | Yüksek |
| HD-US-008 | Bir Müslüman kullanıcı olarak, hadisleri Arapça ve Türkçe olarak görebilmem ki orijinal metni de okuyabileyim | Orta |

### 4.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| HD-T-001 | Hadis veritabanı şeması (hadis metinleri, kaynaklar, kategoriler) | Yüksek | 6 | Yok |
| HD-T-002 | Hadis API endpoint'leri | Yüksek | 14 | HD-T-001 |
| HD-T-003 | Günlük hadis modülü | Yüksek | 8 | HD-T-002 |
| HD-T-004 | Kategori bazlı görüntüleme | Yüksek | 10 | HD-T-002 |
| HD-T-005 | Hadis arama modülü | Yüksek | 10 | HD-T-002 |
| HD-T-006 | Sık kullanılanlar sistemi | Yüksek | 8 | HD-T-002 |
| HD-T-007 | Paylaşım fonksiyonu | Orta | 6 | HD-T-002 |
| HD-T-008 | Günlük hadis bildirimi | Yüksek | 6 | HD-T-003 |
| HD-T-009 | Dual dil (Arapça-Türkçe) görünüm | Orta | 8 | HD-T-002 |
| HD-T-010 | Hadis detay sayfası | Yüksek | 10 | HD-T-002 |
| HD-T-011 | Offline hadis verisi | Orta | 6 | HD-T-002 |
| HD-T-012 | Hadis istatistikleri | Düşük | 6 | HD-T-002 |

### 4.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| HD-AT-001 | Günlük hadis gösteriliyor | Uygulama açık | Hadis bölümüne git | Güncel tarihe ait hadis gösterilir |
| HD-AT-002 | Kategori filtresi çalışıyor | Hadis bölümü açık | Bir kategori seç | Seçilen kategorideki hadisler listelenir |
| HD-AT-003 | Hadis araması çalışıyor | Hadis bölümü açık | Arama terimi gir | İlgili hadis(ler) bulunur |
| HD-AT-004 | Sık kullanılanlara ekleme çalışıyor | Kullanıcı giriş yapmış | Yıldız ikonuna tıkla | Hadis sık kullanılanlara eklenir, listede görünür |
| HD-AT-005 | Hadis paylaşımı çalışıyor | Hadis bölümünde | Paylaş butonuna tıkla | Paylaş menüsü açılır, doğru hadis metni paylaşılır |
| HD-AT-006 | Günlük bildirim gönderiliyor | Bildirim tercihi aktif | Her sabah belirli saatte | Günlük hadis bildirimi alınır |
| HD-AT-007 | Hadis detay bilgileri doğru | Hadis bölümü açık | Bir hadisi tıkla | Hadis ravisi, kaynağı, derecesi doğru gösterilir |
| HD-AT-008 | Dual dil görünümü çalışıyor | Hadis bölümü açık | Dil seçeneğini değiştir | Hem Arapça hem Türkçe metin gösterilir |
| HD-AT-009 | Hadisler offline görüntülenebiliyor | Önceki hadisler önbelleğe alınmış | İnterneti kes | Önbelleğe alınmış hadisler gösterilir |
| HD-AT-010 | Arama performansı iyi | 1000+ hadis verisi | Arama yap | Sonuçlar 300ms altında döner |

---

## 5. Dualar

### 5.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| DA-US-001 | Bir Müslüman kullanıcı olarak, farklı kategorilerde dualar görebilmem ki ihtiyaçlarıma uygun dua bulabileyim | Yüksek |
| DA-US-002 | Bir Müslüman kullanıcı olarak, duaları Arapça ve Türkçe görebilmem ki hem dua metnini hem de anlamını okuyabileyim | Yüksek |
| DA-US-003 | Bir Müslüman kullanıcı olarak, duaları sesli dinleyebilmem ki telaffuzumu geliştirebileyim | Yüksek |
| DA-US-004 | Bir Müslüman kullanıcı olarak, duaları sık kullanılanlara ekleyebilmem ki sıklıkla kullandığım dualara kolayca erişebileyim | Yüksek |
| DA-US-005 | Bir Müslüman kullanıcı olarak, dua araması yapabilmem ki belirli duaları hızla bulabileyim | Yüksek |
| DA-US-006 | Bir Müslüman kullanıcı olarak, dua kategorilerini filtreleyebilmem ki ilgilendiğim konuda dua bulabileyim | Orta |
| DA-US-007 | Bir Müslüman kullanıcı olarak, duaları paylaşabilmem ki sevdiklerimle paylaşabileyim | Orta |
| DA-US-008 | Bir Müslüman kullanıcı olarak, dua okuma geçmişimi görebilmem ki okuma alışkanlığımı takip edebileyim | Düşük |

### 5.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| DA-T-001 | Dualar veritabanı şeması | Yüksek | 6 | Yok |
| DA-T-002 | Dualar API endpoint'leri | Yüksek | 12 | DA-T-001 |
| DA-T-003 | Kategori bazlı görüntüleme | Yüksek | 10 | DA-T-002 |
| DA-T-004 | Dua detay sayfası (Arapça + Türkçe) | Yüksek | 12 | DA-T-002 |
| DA-T-005 | Sesli okuma modülü | Yüksek | 12 | DA-T-004 |
| DA-T-006 | Arama modülü | Yüksek | 8 | DA-T-002 |
| DA-T-007 | Sık kullanılanlar sistemi | Yüksek | 8 | DA-T-002 |
| DA-T-008 | Paylaşım fonksiyonu | Orta | 6 | DA-T-002 |
| DA-T-009 | Kategori filtreleme | Orta | 8 | DA-T-002 |
| DA-T-010 | Okuma geçmişi | Düşük | 6 | DA-T-002 |
| DA-T-011 | Offline dua verisi | Orta | 6 | DA-T-002 |

### 5.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| DA-AT-001 | Kategoriler doğru gösteriliyor | Uygulama açık | Dualar bölümüne git | Tüm dua kategorileri listelenir |
| DA-AT-002 | Dua detay sayfası çalışıyor | Kategori seçilmiş | Bir dua seç | Arapça ve Türkçe dua metni gösterilir |
| DA-AT-003 | Sesli okuma çalışıyor | Hoparlör aktif | Sesli oku butonuna tıkla | Dua sesli okunur, durdurulabilir |
| DA-AT-004 | Arama çalışıyor | Dualar bölümü açık | Arama terimi gir | İlgili dua(lar) bulunur |
| DA-AT-005 | Sık kullanılanlara ekleme çalışıyor | Kullanıcı giriş yapmış | Yıldız ikonuna tıkla | Dua sık kullanılanlara eklenir |
| DA-AT-006 | Paylaşım çalışıyor | Dua detayında | Paylaş butonuna tıkla | Paylaş menüsü açılır, doğru dua metni paylaşılır |
| DA-AT-007 | Kategori filtresi çalışıyor | Dualar bölümü açık | Kategori filtresini değiştir | Doğru dualar listelenir |
| DA-AT-008 | Dualar offline görüntülenebiliyor | Önceki dualar önbelleğe alınmış | İnterneti kes | Önbelleğe alınmış dualar gösterilir |
| DA-AT-009 | Arama performansı iyi | 500+ dua verisi | Arama yap | Sonuçlar 200ms altında döner |
| DA-AT-010 | Tüm kategoriler eksiksiz | Veritabanı dolu | Tüm kategorileri tara | Eksiksiz kategori listesi gösterilir |

---

## 6. Esmaül Hüsna

### 6.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| EH-US-001 | Bir Müslüman kullanıcı olarak, 99 Ism-i Azam'ı görebilmem ki Allah'ın isimlerini öğrenebileyim | Yüksek |
| EH-US-002 | Bir Müslüman kullanıcı olarak, her ismin anlamını ve açıklamasını görebilmem ki isimlerin manasını kavrayabileyim | Yüksek |
| EH-US-003 | Bir Müslüman kullanıcı olarak, isimleri sesli dinleyebilmem ki doğru telaffuzu öğrenebileyim | Yüksek |
| EH-US-004 | Bir Müslüman kullanıcı olarak, isimleri tekrar edebilmem (zikir) ki manevi bağımı güçlendirebileyim | Yüksek |
| EH-US-005 | Bir Müslüman kullanıcı olarak, isimleri sık kullanılanlara ekleyebilmem ki özel ilgilendiğim isimlere kolayca erişebileyim | Orta |
| EH-US-006 | Bir Müslüman kullanıcı olarak, isimleri paylaşabilmem ki sevdiklerimle paylaşabileyim | Düşük |
| EH-US-007 | Bir Müslüman kullanıcı olarak, isimleri görsel olarak güzel bir şekilde görebilmem ki estetik bir deneyim yaşayabileyim | Orta |
| EH-US-008 | Bir Müslüman kullanıcı olarak, isimlerin Arapça, okunuşu ve anlamını tek ekranda görebilmem ki kapsamlı bilgi alabileyim | Yüksek |

### 6.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| EH-T-001 | Esmaül Hüsna veritabanı şeması | Yüksek | 4 | Yok |
| EH-T-002 | Esmaül Hüsna API endpoint'leri | Yüksek | 8 | EH-T-001 |
| EH-T-003 | Grid görünümü bileşeni (99 isim) | Yüksek | 12 | EH-T-002 |
| EH-T-004 | Detay sayfası (anlam, açıklama) | Yüksek | 10 | EH-T-002 |
| EH-T-005 | Sesli okuma modülü | Yüksek | 10 | EH-T-004 |
| EH-T-006 | Zikir/sayacı modülü | Yüksek | 14 | EH-T-004 |
| EH-T-007 | Sık kullanılanlar sistemi | Orta | 6 | EH-T-002 |
| EH-T-008 | Paylaşım fonksiyonu | Düşük | 4 | EH-T-002 |
| EH-T-009 | Görsel tasarım optimizasyonu | Orta | 8 | EH-T-003 |
| EH-T-010 | Arama ve filtreleme | Orta | 6 | EH-T-002 |
| EH-T-011 | Offline veri desteği | Orta | 4 | EH-T-002 |

### 6.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| EH-AT-001 | 99 isim eksiksiz gösteriliyor | Uygulama açık | Esmaül Hüsna bölümüne git | 99 isim eksiksiz ve sıralı gösterilir |
| EH-AT-002 | İsim detayları doğru | Bir isim seçilmiş | İsim detayına git | Arapça, okunuşu, anlamı ve açıklaması doğru gösterilir |
| EH-AT-003 | Sesli okuma çalışıyor | Hoparlör aktif | Sesli oku butonuna tıkla | İsim doğru telaffuz ile sesli okunur |
| EH-AT-004 | Zikir sayacı çalışıyor | İsim detayında | Zikir butonuna tıkla | Sayaç artar, sesli geri bildirim verilir |
| EH-AT-005 | Zikir hedefi belirlenebiliyor | Zikir modunda | Hedef sayısı gir | Belirlenen hedefe ulaşıldığında bildirim alınır |
| EH-AT-006 | Sık kullanılanlara ekleme çalışıyor | Kullanıcı giriş yapmış | Yıldız ikonuna tıkla | İsim sık kullanılanlara eklenir |
| EH-AT-007 | Arama çalışıyor | Esmaül Hüsna açık | İsim adı veya anlamı gir | İlgili isim(ler) bulunur |
| EH-AT-008 | Grid görünümü responsive | Mobil cihaz | Esmaül Hüsna'yı aç | Izgara düzeni mobilde okunabilir |
| EH-AT-009 | Offline görüntüleme çalışıyor | Önceki veriler önbelleğe alınmış | İnterneti kes | Önbelleğe alınmış isimler gösterilir |
| EH-AT-010 | Paylaşım çalışıyor | İsim detayında | Paylaş butonuna tıkla | Doğru isim bilgisi paylaşılır |

---

## 7. Dijital Tesbih

### 7.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| DT-US-001 | Bir Müslüman kullanıcı olarak, dijital tesbih ile zikir yapabilmem ki her an zikrimi yapabileyim | Yüksek |
| DT-US-002 | Bir Müslüman kullanıcı olarak, tane sayısını takip edebilmem ki hedefime ulaşıp ulaşmadığımı görebileyim | Yüksek |
| DT-US-003 | Bir Müslüman kullanıcı olarak, farklı zikir türlerini seçebilmem ki farklı zikirleri yapabileyim | Yüksek |
| DT-US-004 | Bir Müslüman kullanıcı olarak, zikir geçmişimi görebilmem ki zikir alışkanlığımı takip edebileyim | Orta |
| DT-US-005 | Bir Müslüman kullanıcı olarak, zikir hedefi belirleyebilmem ki düzenli zikir yapabileyim | Yüksek |
| DT-US-006 | Bir Müslüman kullanıcı olarak, titreşim ve ses geri bildirimi alabilmem ki zikir sırasında ekrana bakmam gerekmeyeyim | Yüksek |
| DT-US-007 | Bir Müslüman kullanıcı olarak, zikir istatistiklerimi görebilmem ki ilerlememi takip edebileyim | Orta |
| DT-US-008 | Bir Müslüman kullanıcı olarak, zikir oturumlarını kaydedebilmem ki geçmişteki zikirlerimi görebileyim | Orta |

### 7.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| DT-T-001 | Dijital tesbih veritabanı şeması (zikir türleri, oturumlar) | Yüksek | 4 | Yok |
| DT-T-002 | Tesbih API endpoint'leri | Yüksek | 8 | DT-T-001 |
| DT-T-003 | Ana tesbih ekranı (büyük buton, sayaç) | Yüksek | 10 | DT-T-002 |
| DT-T-004 | Zikir türü seçici modülü | Yüksek | 8 | DT-T-002 |
| DT-T-005 | Hedef belirleme modülü | Yüksek | 6 | DT-T-002 |
| DT-T-006 | Titreşim geri bildirimi | Yüksek | 6 | DT-T-003 |
| DT-T-007 | Ses geri bildirimi | Yüksek | 6 | DT-T-003 |
| DT-T-008 | Zikir geçmişi modülü | Orta | 8 | DT-T-002 |
| DT-T-009 | Zikir istatistikleri modülü | Orta | 10 | DT-T-002 |
| DT-T-010 | Zikir oturumu kaydetme | Orta | 6 | DT-T-002 |
| DT-T-011 | Otomatik sayaç modu | Düşük | 8 | DT-T-003 |
| DT-T-012 | Zikir hatırlatıcı | Orta | 6 | DT-T-002 |

### 7.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| DT-AT-001 | Sayaç doğru çalışıyor | Dijital tesbih açık | Ekrana dokun | Sayaç 1 artar, ekranda gösterilir |
| DT-AT-002 | Zikir türü seçimi çalışıyor | Tesbih ekranında | Zikir türünü değiştir | Seçilen zikir türü gösterilir |
| DT-AT-003 | Hedef belirleme çalışıyor | Tesbih ekranında | Hedef sayısı gir | Hedef gösterilir, ilerleme takip edilir |
| DT-AT-004 | Titreşim geri bildirimi çalışıyor | Cihaz titreşim destekli | Tane ekle | Her 10 veya 33/99'te titreşim verilir |
| DT-AT-005 | Ses geri bildirimi çalışıyor | Ses açılmış | Tane ekle | Zikir türüne uygun ses çalınır |
| DT-AT-006 | Geçmiş kaydediliyor | Zikir yapılmış | Zikir geçmişine git | Tamamlanan zikir oturumları listelenir |
| DT-AT-007 | İstatistikler doğru | Zikir yapılmış | İstatistiklere git | Toplam zikir, süre, ortalama gibi veriler doğru |
| DT-AT-008 | Zikir hedefine ulaşıldığında bildirim | Hedef belirlenmiş | Hedefe ulaş | Bildirim alınır, kutlama mesajı gösterilir |
| DT-AT-009 | Tesbih ekranı kilitlenmiyor | Zikir sırasında | Ekran kilitleme süresini bekle | Ekran kilitlenmez, zikir devam eder |
| DT-AT-010 | Zikir hatırlatıcı çalışıyor | Hatırlatıcı ayarlanmış | Belirlenen saatte | Zikir hatırlatıcı bildirimi alınır |

---

## 8. Hatim Takibi

### 8.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| KT-US-001 | Bir Müslüman kullanıcı olarak, Kur'an-ı Kerim okuma hedefimi belirleyebilmem ki düzenli okuma yapabileyim | Yüksek |
| KT-US-002 | Bir Müslüman kullanıcı olarak, okuma ilerlememi görebilmem ki hedefime olan uzaklığı görebileyim | Yüksek |
| KT-US-003 | Bir Müslüman kullanıcı olarak, günlük okuma hedefi belirleyebilmem ki günlük rutin oluşturabileyim | Yüksek |
| KT-US-004 | Bir Müslüman kullanıcı olarak, okuma geçmişimi görebilmem ki okuma alışkanlığımı takip edebileyim | Yüksek |
| KT-US-005 | Bir Müslüman kullanıcı olarak, tamamlanan hatimlerimi görebilmem ki manevi motivasyon kazanabileyim | Yüksek |
| KT-US-006 | Bir Müslüman kullanıcı olarak, ailemle veya arkadaşlarımla hatim takibi paylaşabilmem ki birlikte okuma yapabileyim | Orta |
| KT-US-007 | Bir Müslüman kullanıcı olarak, hatim tamamlama bildirimi almam ki hedefime ulaştığımda haberdar olayım | Yüksek |
| KT-US-008 | Bir Müslüman kullanıcı olarak, okuma istatistiklerimi görebilmem ki okuma alışkanlığımı analiz edebileyim | Orta |

### 8.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| KT-T-001 | Hatim takibi veritabanı şeması | Yüksek | 6 | Yok |
| KT-T-002 | Hatim API endpoint'leri | Yüksek | 12 | KT-T-001 |
| KT-T-003 | Hedef belirleme modülü | Yüksek | 8 | KT-T-002 |
| KT-T-004 | İlerleme takip sistemi | Yüksek | 12 | KT-T-002 |
| KT-T-005 | Günlük hedef modülü | Yüksek | 10 | KT-T-002 |
| KT-T-006 | Okuma geçmişi modülü | Yüksek | 8 | KT-T-002 |
| KT-T-007 | Tamamlanan hatimler listesi | Yüksek | 8 | KT-T-002 |
| KT-T-008 | Paylaşım fonksiyonu | Orta | 8 | KT-T-002 |
| KT-T-009 | Tamamlama bildirimi | Yüksek | 6 | KT-T-002 |
| KT-T-010 | İstatistikler modülü | Orta | 10 | KT-T-002 |
| KT-T-011 | Grafik ve görselleştirme | Orta | 10 | KT-T-010 |
| KT-T-012 | Offline takip desteği | Orta | 6 | KT-T-002 |

### 8.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| KT-AT-001 | Hedef belirleme çalışıyor | Kullanıcı giriş yapmış | Hatim Takibi'ne git, hedef belirle | Hedef kaydedilir, ilerleme çubuğu gösterilir |
| KT-AT-002 | İlerleme doğru hesaplanıyor | Hedef belirlenmiş | Okuma yap, ilerlemeyi kontrol et | Okunan cüz/sure sayısına göre ilerleme yüzdesi artar |
| KT-AT-003 | Günlük hedef çalışıyor | Günlük hedef belirlenmiş | Günlük okuma yap | Günlük ilerleme gösterilir, hedefe ulaşıldığında bildirim |
| KT-AT-004 | Okuma geçmişi kaydediliyor | Okuma yapılmış | Okuma geçmişine git | Tüm okuma oturumları tarih ve süresiyle listelenir |
| KT-AT-005 | Tamamlanan hatimler gösteriliyor | En az 1 hatim tamamlanmış | Tamamlanan hatimlere git | Tamamlanan hatimler tarih ve detaylarıyla listelenir |
| KT-AT-006 | Tamamlama bildirimi gönderiliyor | Hatim hedefine yaklaşılmış | Son cüzü oku | Hatim tamamlama bildirimi alınır, tebrik mesajı gösterilir |
| KT-AT-007 | İstatistikler doğru | Okuma verisi var | İstatistiklere git | Toplam okuma, süre, ortalama gibi veriler doğru |
| KT-AT-008 | Paylaşım çalışıyor | Hatim tamamlanmış | Paylaş butonuna tıkla | Hatim tamamlama bilgisi paylaşılır |
| KT-AT-009 | Offline takip çalışıyor | İnternet kesilmiş | Okuma yap, ilerlemeyi kontrol et | Offline okuma kaydedilir, online olunca senkronize edilir |
| KT-AT-010 | Grafik gösterimi doğru | Yeterli veri var | Grafikleri görüntüle | Aylık/haftalık okuma grafikleri doğru gösterilir |

---

## 9. Profil

### 9.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| PF-US-001 | Bir Müslüman kullanıcı olarak, profil bilgilerimi görebilmem ve düzenleyebilmem ki güncel bilgilerimle hareket edebileyim | Yüksek |
| PF-US-002 | Bir Müslüman kullanıcı olarak, profil fotoğrafı yükleyebilmem ki kişisel bir deneyim yaşayabileyim | Orta |
| PF-US-003 | Bir Müslüman kullanıcı olarak, bildirim tercihlerimi yönetebilmem ki sadece istediğim bildirimleri alabileyim | Yüksek |
| PF-US-004 | Bir Müslüman kullanıcı olarak, gizlilik ayarlarımı yönetebilmem ki kişisel bilgilerimi koruyabileyim | Yüksek |
| PF-US-005 | Bir Müslüman kullanıcı olarak, dil tercihimi değiştirebilmem ki uygulamayı kendi dilimde kullanabileyim | Yüksek |
| PF-US-006 | Bir Müslüman kullanıcı olarak, tema tercihimi belirleyebilmem (açık/karanlık) ki görsel konforumu sağlayabileyim | Yüksek |
| PF-US-007 | Bir Müslüman kullanıcı olarak, konum tercihlerimi yönetebilmem ki namaz vakitlerimi doğru alabileyim | Yüksek |
| PF-US-008 | Bir Müslüman kullanıcı olarak, hesabımı silebilmem ki gizliliğimi koruyabileyim | Yüksek |
| PF-US-009 | Bir Müslüman kullanıcı olarak, şifremi değiştirebilmem ki hesabımı güvende tutabileyim | Yüksek |
| PF-US-010 | Bir Müslüman kullanıcı olarak, uygulama kullanım istatistiklerimi görebilmem ki alışkanlıklarımı analiz edebileyim | Düşük |

### 9.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| PF-T-001 | Profil API endpoint'leri | Yüksek | 8 | Yok |
| PF-T-002 | Profil görüntüleme sayfası | Yüksek | 8 | PF-T-001 |
| PF-T-003 | Profil düzenleme formu | Yüksek | 10 | PF-T-001 |
| PF-T-004 | Profil fotoğrafı yükleme | Orta | 8 | PF-T-001 |
| PF-T-005 | Bildirim tercihleri yönetimi | Yüksek | 8 | PF-T-001 |
| PF-T-006 | Gizlilik ayarları | Yüksek | 8 | PF-T-001 |
| PF-T-007 | Dil tercihi yönetimi | Yüksek | 6 | PF-T-001 |
| PF-T-008 | Tema tercihi yönetimi | Yüksek | 6 | PF-T-001 |
| PF-T-009 | Konum tercihleri | Yüksek | 6 | PF-T-001 |
| PF-T-010 | Hesap silme | Yüksek | 8 | PF-T-001 |
| PF-T-011 | Şifre değiştirme | Yüksek | 6 | PF-T-001 |
| PF-T-012 | Kullanım istatistikleri | Düşük | 6 | PF-T-001 |
| PF-T-013 | Çıkış yapma | Yüksek | 2 | Yok |
| PF-T-014 | Profil responsive tasarım | Yüksek | 6 | PF-T-002 |

### 9.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| PF-AT-001 | Profil bilgileri gösteriliyor | Kullanıcı giriş yapmış | Profile git | Kullanıcı adı, e-posta, konum gibi bilgiler doğru gösterilir |
| PF-AT-002 | Profil düzenleme çalışıyor | Kullanıcı giriş yapmış | Profili düzenle, bilgileri değiştir | Değişiklikler kaydedilir, profil sayfasında güncellenir |
| PF-AT-003 | Profil fotoğrafı yükleme çalışıyor | Kullanıcı giriş yapmış | Fotoğraf yükle, kaydet | Fotoğraf yüklenir, profil sayfasında gösterilir |
| PF-AT-004 | Bildirim tercihleri çalışıyor | Kullanıcı giriş yapmış | Tercihleri değiştir, kaydet | Seçilen tercihler kaydedilir, bildirimler tercihlere göre gelir |
| PF-AT-005 | Gizlilik ayarları çalışıyor | Kullanıcı giriş yapmış | Gizlilik ayarlarını değiştir | Ayarlar kaydedilir, profil görünürlüğü değişir |
| PF-AT-006 | Dil değişikliği çalışıyor | Kullanıcı giriş yapmış | Dili değiştir | Uygulama dil olarak güncellenir |
| PF-AT-007 | Tema değişikliği çalışıyor | Kullanıcı giriş yapmış | Temayı değiştir (açık/karanlık) | Tema anında değişir, tercih kaydedilir |
| PF-AT-008 | Hesap silme çalışıyor | Kullanıcı giriş yapmış | Hesabı sil, onayla | Hesap silinir, çıkış yapılır, veriler temizlenir |
| PF-AT-009 | Şifre değiştirme çalışıyor | Kullanıcı giriş yapmış | Şifre değiştir, yeni şifreyi gir | Şifre güncellenir, yeni şifre ile giriş yapılabilir |
| PF-AT-010 | Çıkış yapma çalışıyor | Kullanıcı giriş yapmış | Çıkış yap butonuna tıkla | Oturum kapanır, giriş sayfasına yönlendirilir |

---

## 10. Kimlik Doğrulama

### 10.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| AUTH-US-001 | Bir Müslüman kullanıcı olarak, e-posta ve şifre ile giriş yapabilmem ki kişisel verilerime erişebileyim | Yüksek |
| AUTH-US-002 | Bir Müslüman kullanıcı olarak, yeni hesap oluşturabilmem ki uygulamayı kullanmaya başlayabileyim | Yüksek |
| AUTH-US-003 | Bir Müslüman kullanıcı olarak, şifremi unutursam sıfırlayabilmem ki hesabıma tekrar erişebileyim | Yüksek |
| AUTH-US-004 | Bir Müslüman kullanıcı olarak, sosyal medya hesaplarımla giriş yapabilmem ki hızlıca giriş yapabileyim | Orta |
| AUTH-US-005 | Bir Müslüman kullanıcı olarak, oturumumun açık kalmasını sağlayabilmem ki her seferinde giriş yapmak zorunda kalmayayım | Yüksek |
| AUTH-US-006 | Bir Müslüman kullanıcı olarak, iki faktörlü kimlik doğrulama kullanabilmem ki hesabım güvende olabilsin | Orta |
| AUTH-US-007 | Bir Müslüman kullanıcı olarak, giriş denemelerimi görebilmem ki şüpheli aktiviteleri tespit edebileyim | Düşük |
| AUTH-US-008 | Bir Müslüman kullanıcı olarak, tüm cihazlardan çıkış yapabilmem ki güvenliğimi sağlayabileyim | Yüksek |

### 10.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| AUTH-T-001 | Kimlik doğrulama veritabanı şeması (kullanıcılar, oturumlar) | Yüksek | 6 | Yok |
| AUTH-T-002 | Kayıt API endpoint'i | Yüksek | 10 | AUTH-T-001 |
| AUTH-T-003 | Giriş API endpoint'i | Yüksek | 10 | AUTH-T-001 |
| AUTH-T-004 | Şifre sıfırlama API endpoint'i | Yüksek | 8 | AUTH-T-001 |
| AUTH-T-005 | Kayıt formu (frontend) | Yüksek | 10 | AUTH-T-002 |
| AUTH-T-006 | Giriş formu (frontend) | Yüksek | 10 | AUTH-T-003 |
| AUTH-T-007 | Şifre sıfırlama formu | Yüksek | 8 | AUTH-T-004 |
| AUTH-T-008 | JWT/Oturum yönetimi | Yüksek | 12 | AUTH-T-003 |
| AUTH-T-009 | Sosyal medya kimlik doğrulama (Google, Facebook) | Orta | 16 | AUTH-T-001 |
| AUTH-T-010 | İki faktörlü kimlik doğrulama | Orta | 14 | AUTH-T-003 |
| AUTH-T-011 | E-posta doğrulama | Yüksek | 8 | AUTH-T-002 |
| AUTH-T-012 | Brute force koruması | Yüksek | 6 | AUTH-T-003 |
| AUTH-T-013 | Tüm cihazlardan çıkış | Yüksek | 6 | AUTH-T-008 |
| AUTH-T-014 | Otomatik giriş | Yüksek | 6 | AUTH-T-008 |

### 10.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| AUTH-AT-001 | Kayıt işlemi çalışıyor | E-posta ve şifre girilmiş | Kayıt ol butonuna tıkla | Hesap oluşturulur, e-posta doğrulama gönderilir |
| AUTH-AT-002 | E-posta doğrulaması çalışıyor | Kayıt yapılmış | Doğrulama e-postasındaki linke tıkla | Hesap doğrulanır, giriş yapılabilir |
| AUTH-AT-003 | Giriş işlemi çalışıyor | Geçerli e-posta ve şifre | Giriş yap butonuna tıkla | Oturum açılır, ana sayfaya yönlendirilir |
| AUTH-AT-004 | Yanlış şifre ile giriş reddediliyor | Yanlış şifre | Giriş yap butonuna tıkla | Hata mesajı gösterilir, giriş reddedilir |
| AUTH-AT-005 | Şifre sıfırlama çalışıyor | E-posta adresi girilmiş | Şifremi unuttum, sıfırla | Sıfırlama e-postası gönderilir, yeni şifre belirlenebilir |
| AUTH-AT-006 | Sosyal medya girişi çalışıyor | Google hesabı seçilmiş | Google ile giriş yap | Hızlıca giriş yapılır, hesap oluşturulur |
| AUTH-AT-007 | Oturum açık kalıyor | "Beni hatırla" seçili | Oturumu kapat, tekrar aç | Oturum açık kalır, tekrar giriş gerekmez |
| AUTH-AT-008 | Brute force koruması aktif | 5 başarısız deneme | 6. deneme | Hesap geçici olarak kilitlenir, hata mesajı |
| AUTH-AT-009 | Şifre gereksinimleri uygulanıyor | Zayıf şifre girilmiş | Kayıt ol | Hata: "Şifre en az 8 karakter, büyük harf, rakam içermeli" |
| AUTH-AT-010 | Tüm cihazlardan çıkış çalışıyor | Kullanıcı giriş yapmış | Tüm cihazlardan çık | Tüm oturumlar kapatılır, diğer cihazlarda çıkış yapılır |

---

## 11. Yönetim Paneli

### 11.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| ADMIN-US-001 | Bir yönetici olarak, tüm kullanıcıları görebilmem ve yönetebilmem ki kullanıcıları kontrol edebileyim | Yüksek |
| ADMIN-US-002 | Bir yönetici olarak, kullanıcı hesaplarını aktif/pasif yapabilmem ki istenmeyen hesapları devre dışı bırakabileyim | Yüksek |
| ADMIN-US-003 | Bir yönetici olarak, Kur'an, Hadis, Dua içeriklerini yönetebilmem (ekleme, düzenleme, silme) ki içerik kalitesini sağlayabileyim | Yüksek |
| ADMIN-US-004 | Bir yönetici olarak, sistem istatistiklerini görebilmem ki uygulama performansını analiz edebileyim | Yüksek |
| ADMIN-US-005 | Bir yönetici olarak, bildirimleri toplu olarak gönderebilmem ki tüm kullanıcılara duyuru yapabileyim | Yüksek |
| ADMIN-US-006 | Bir yönetici olarak, hata kayıtlarını görebilmem ki sorunları tespit edebileyim | Orta |
| ADMIN-US-007 | Bir yönetici olarak, yedekleme yapabilmem ki veri kaybını önleyebileyim | Yüksek |
| ADMIN-US-008 | Bir yönetici olarak, rol tabanlı erişim kontrolü uygulayabilmem ki yetkisiz erişimi engelleyebileyim | Yüksek |
| ADMIN-US-009 | Bir yönetici olarak, API kullanımını izleyebilmem ki sistem performansını takip edebileyim | Orta |
| ADMIN-US-010 | Bir yönetici olarak, kullanıcı geri bildirimlerini görebilmem ki iyileştirmeler yapabileyim | Orta |

### 11.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| ADMIN-T-001 | Yönetim paneli veritabanı şeması (roller, loglar) | Yüksek | 6 | Yok |
| ADMIN-T-002 | Yönetim paneli API endpoint'leri | Yüksek | 16 | ADMIN-T-001 |
| ADMIN-T-003 | Kullanıcı yönetimi modülü (liste, arama, filtreleme) | Yüksek | 16 | ADMIN-T-002 |
| ADMIN-T-004 | Kullanıcı detay/düzenleme sayfası | Yüksek | 12 | ADMIN-T-003 |
| ADMIN-T-005 | İçerik yönetimi (Kur'an meal/tefsir, Hadis, Dua) | Yüksek | 20 | ADMIN-T-002 |
| ADMIN-T-006 | Dashboard istatistikleri | Yüksek | 12 | ADMIN-T-002 |
| ADMIN-T-007 | Toplu bildirim gönderme | Yüksek | 10 | ADMIN-T-002 |
| ADMIN-T-008 | Hata kayıt görüntüleme | Orta | 10 | ADMIN-T-002 |
| ADMIN-T-009 | Yedekleme sistemi | Yüksek | 12 | ADMIN-T-002 |
| ADMIN-T-010 | Rol yönetimi | Yüksek | 10 | ADMIN-T-001 |
| ADMIN-T-011 | API izleme | Orta | 8 | ADMIN-T-002 |
| ADMIN-T-012 | Kullanıcı geri bildirim yönetimi | Orta | 8 | ADMIN-T-002 |
| ADMIN-T-013 | Audit log (denetim kaydı) | Yüksek | 8 | ADMIN-T-002 |
| ADMIN-T-014 | Admin paneli güvenlik optimizasyonu | Yüksek | 8 | ADMIN-T-002 |
| ADMIN-T-015 | Admin paneli responsive tasarım | Yüksek | 8 | ADMIN-T-003 |

### 11.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| ADMIN-AT-001 | Kullanıcı listesi doğru yükleniyor | Admin giriş yapmış | Kullanıcı yönetimi bölümüne git | Tüm kullanıcılar listelenir, sayfalama çalışır |
| ADMIN-AT-002 | Kullanıcı araması çalışıyor | Admin giriş yapmış | Kullanıcı adı veya e-posta ile ara | İlgili kullanıcı(lar) bulunur |
| ADMIN-AT-003 | Kullanıcı aktif/pasif yapma çalışıyor | Admin giriş yapmış | Kullanıcı durumunu değiştir | Kullanıcı durumu güncellenir, değişiklik kaydedilir |
| ADMIN-AT-004 | İçerik ekleme çalışıyor | Admin giriş yapmış | Yeni içerik ekle formunu doldur | İçerik eklenir, listede görünür |
| ADMIN-AT-005 | İçerik düzenleme çalışıyor | Mevcut içerik var | İçeriği düzenle | Değişiklikler kaydedilir, içerik güncellenir |
| ADMIN-AT-006 | İçerik silme çalışıyor | Mevcut içerik var | İçeriği sil, onayla | İçerik silinir/pasifleştirilir, listeden kaldırılır |
| ADMIN-AT-007 | İstatistikler doğru gösteriliyor | Admin giriş yapmış | Dashboard istatistiklerine git | Kullanıcı sayısı, aktif kullanım gibi veriler doğru |
| ADMIN-AT-008 | Toplu bildirim gönderme çalışıyor | Admin giriş yapmış | Bildirim oluştur, gönder | Seçilen kullanıcılara bildirim gönderilir |
| ADMIN-AT-009 | Yedekleme alınıyor | Admin giriş yapmış | Yedekleme butonuna tıkla | Veritabanı yedeklenir, dosya indirilir |
| ADMIN-AT-010 | Yetkisiz erişim engelleniyor | Normal kullanıcı giriş yapmış | Admin paneline gitmeye çalış | Erişim reddedilir, hata sayfası gösterilir |

---

## 12. Bildirim Sistemi

### 12.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| NOT-US-001 | Bir Müslüman kullanıcı olarak, namaz vakti bildirimi almam ki namaz hazırlıklarına zamanında başlayabileyim | Yüksek |
| NOT-US-002 | Bir Müslüman kullanıcı olarak, günlük hadis/dua bildirimi almam ki her gün yeni bir şey öğrenebileyim | Yüksek |
| NOT-US-003 | Bir Müslüman kullanıcı olarak, bildirim tercihlerimi yönetebilmem ki sadece istediğim bildirimleri alabileyim | Yüksek |
| NOT-US-004 | Bir Müslüman kullanıcı olarak, bildirim geçmişimi görebilmem ki kaçırılan bildirimleri kontrol edebileyim | Orta |
| NOT-US-005 | Bir Müslüman kullanıcı olarak, zikir hatırlatıcı bildirimi almam ki düzenli zikir yapabileyim | Yüksek |
| NOT-US-006 | Bir Müslüman kullanıcı olarak, hatim hatırlatıcı bildirimi almam ki okuma hedefime ulaşabileyim | Orta |
| NOT-US-007 | Bir Müslüman kullanıcı olarak, bildirim sesi ve titreşimini özelleştirebilmem ki tercihlerime uygun bildirim alabileyim | Düşük |
| NOT-US-008 | Bir Müslüman kullanıcı olarak, bildirimleri erteleyebilmem veya sessize alabilmem ki odaklanmam gerektiğinde rahatsız edilmem | Yüksek |

### 12.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| NOT-T-001 | Bildirim sistemi veritabanı şeması | Yüksek | 6 | Yok |
| NOT-T-002 | Bildirim API endpoint'leri | Yüksek | 10 | NOT-T-001 |
| NOT-T-003 | Push notification entegrasyonu (FCM/APNs) | Yüksek | 16 | NOT-T-002 |
| NOT-T-004 | Namaz vakitleri bildirim motoru | Yüksek | 12 | NOT-T-003 |
| NOT-T-005 | Günlük bildirimler (hadis, dua) | Yüksek | 10 | NOT-T-003 |
| NOT-T-006 | Hatırlatıcı sistemi | Yüksek | 10 | NOT-T-003 |
| NOT-T-007 | Bildirim tercihleri yönetimi | Yüksek | 8 | NOT-T-002 |
| NOT-T-008 | Bildirim geçmişi | Orta | 8 | NOT-T-002 |
| NOT-T-009 | Erteleme/sessize alma | Yüksek | 6 | NOT-T-003 |
| NOT-T-010 | Bildirim sesi ve titreşim özelleştirme | Düşük | 4 | NOT-T-003 |
| NOT-T-011 | Toplu bildirim gönderme | Yüksek | 8 | NOT-T-003 |
| NOT-T-012 | Bildirim analitik | Düşük | 6 | NOT-T-002 |

### 12.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| NOT-AT-001 | Namaz vakti bildirimi gönderiliyor | Bildirim izni verilmiş, namaz tercihi aktif | Namaz vaktinden 15 dk önce | Bildirim alınır, doğru vakit adı gösterilir |
| NOT-AT-002 | Günlük bildirim gönderiliyor | Bildirim izni verilmiş, günlük bildirim aktif | Belirlenen saatte | Günlük hadis/dua bildirimi alınır |
| NOT-AT-003 | Bildirim tercihleri kaydediliyor | Kullanıcı giriş yapmış | Tercihleri değiştir, kaydet | Değişiklikler kaydedilir, bildirimler tercihlere göre gelir |
| NOT-AT-004 | Bildirim geçmişi gösteriliyor | Kullanıcı bildirim almış | Bildirim geçmişine git | Tüm bildirimler tarih ve içeriğiyle listelenir |
| NOT-AT-005 | Bildirim erteleme çalışıyor | Bildirim alınmış | Bildirimi ertele | Belirlenen süre sonra tekrar bildirim alınır |
| NOT-AT-006 | Sessize alma çalışıyor | Kullanıcı giriş yapmış | Sessiz modu aktifleştir | Bildirimler sessiz gelir, görsel olarak görünür |
| NOT-AT-007 | Zikir hatırlatıcı çalışıyor | Hatırlatıcı ayarlanmış | Belirlenen saatte | Zikir hatırlatıcı bildirimi alınır |
| NOT-AT-008 | Bildirim sesi değişiyor | Kullanıcı tercih etmiş | Bildirim tercihlerinden sesi değiştir | Seçilen ses ile bildirim gelir |
| NOT-AT-009 | Bildirim izni reddedildiğinde uyarı | Bildirim izni reddedilmiş | Uygulamayı aç | Bildirim izni hatırlatması gösterilir |
| NOT-AT-010 | Toplu bildirim gönderimi çalışıyor | Admin giriş yapmış | Toplu bildirim gönder | Seçilen kullanıcılara bildirim gönderilir |

---

## 13. PWA & Çevrimdışı

### 13.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| PWA-US-001 | Bir Müslüman kullanıcı olarak, uygulamamı ana ekrana ekleyebilmem ki tarayıcı açmadan erişebileyim | Yüksek |
| PWA-US-002 | Bir Müslüman kullanıcı olarak, internet bağlantım olmadan da uygulamayı kullanabilmem ki her yerde ibadetimi yapabileyim | Yüksek |
| PWA-US-003 | Bir Müslüman kullanıcı olarak, uygulamanın hızlı yüklenmesini sağlamam ki beklemek zorunda kalmayayım | Yüksek |
| PWA-US-004 | Bir Müslüman kullanıcı olarak, çevrimdışı verilerin otomatik olarak senkronize olmasını sağlamam ki güncel bilgilere erişebileyim | Yüksek |
| PWA-US-005 | Bir Müslüman kullanıcı olarak, uygulamanın mobilde native uygulama gibi çalışmasını sağlamam ki iyi bir deneyim yaşayabileyim | Yüksek |
| PWA-US-006 | Bir Müslüman kullanıcı olarak, uygulamanın güncellenmesini bildirim olarak almam ki yeni özelliklerden haberdar olabileyim | Orta |
| PWA-US-007 | Bir Müslüman kullanıcı olarak, uygulamanın farklı cihazlarda çalışmasını sağlamam ki her cihazda kullanabileyim | Yüksek |
| PWA-US-008 | Bir Müslüman kullanıcı olarak, uygulamanın veri tasarruflu çalışmasını sağlamam ki kota dostu olabilsin | Orta |

### 13.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| PWA-T-001 | Service Worker yapılandırması | Yüksek | 10 | Yok |
| PWA-T-002 | Web App Manifest oluşturma | Yüksek | 6 | Yok |
| PWA-T-003 | Cache stratejisi (Cache First, Network First) | Yüksek | 12 | PWA-T-001 |
| PWA-T-004 | Ana ekrana ekleme (A2HS) | Yüksek | 6 | PWA-T-002 |
| PWA-T-005 | Offline sayfa tasarımı | Yüksek | 6 | PWA-T-001 |
| PWA-T-006 | Background Sync entegrasyonu | Yüksek | 12 | PWA-T-001 |
| PWA-T-007 | Veri senkronizasyon motoru | Yüksek | 14 | PWA-T-006 |
| PWA-T-008 | Push notification entegrasyonu | Yüksek | 10 | PWA-T-001 |
| PWA-T-009 | Uygulama güncelleme mekanizması | Orta | 8 | PWA-T-001 |
| PWA-T-010 | Performans optimizasyonu | Yüksek | 10 | PWA-T-003 |
| PWA-T-011 | Cross-browser uyumluluk | Yüksek | 8 | PWA-T-001 |
| PWA-T-012 | Veri sıkıştırma | Orta | 6 | PWA-T-003 |
| PWA-T-013 | Lazy loading implementasyonu | Yüksek | 8 | Yok |
| PWA-T-014 | Cache temizleme mekanizması | Orta | 6 | PWA-T-003 |
| PWA-T-015 | PWA Lighthouse skoru optimizasyonu | Yüksek | 10 | Tüm PWA görevleri |

### 13.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| PWA-AT-001 | Service Worker doğru kaydediliyor | Uygulama açık | Developer tools'u kontrol et | Service Worker aktif ve running durumda |
| PWA-AT-002 | Ana ekrana ekleme çalışıyor | Mobil cihaz | "Ana Ekrana Ekle" butonuna tıkla | Uygulama ana ekrana eklenir, ikonu görünür |
| PWA-AT-003 | Offline modda çalışıyor | İnternet kesilmiş | Uygulamayı aç | Offline sayfası gösterilir, önbelleğe alınmış içerik erişilebilir |
| PWA-AT-004 | Cache stratejisi doğru çalışıyor | Uygulama açık | Sayfaları ziyaret et, interneti kes | Önbelleğe alınmış sayfalar hızlı yüklenir |
| PWA-AT-005 | Background sync çalışıyor | Çevrimdışı veri girilmiş | İnternet bağlantısı geri gel | Veriler otomatik olarak sunucuya gönderilir |
| PWA-AT-006 | Push notification alınıyor | Bildirim izni verilmiş | Push notification gönder | Bildirim alınır, tıklandığında uygulama açılır |
| PWA-AT-007 | Uygulama güncellemesi bildirimi | Yeni versiyon mevcut | Uygulamayı aç | Güncelleme bildirimi alınır, güncelleme yapılabilir |
| PWA-AT-008 | Farklı tarayıcılarda çalışıyor | Chrome, Firefox, Safari | Uygulamayı her tarayıcıda aç | Uygulama tüm tarayıcılarda düzgün çalışır |
| PWA-AT-009 | Lighthouse PWA skoru 90+ | Uygulama açık | Lighthouse PWA testi çalıştır | Skor 90 veya üzeri |
| PWA-AT-010 | İlk yükleme hızı 3 saniye altında | 3G bağlantı hızında | Uygulamayı aç | Ana sayfa 3 saniye içinde yüklenir |

---

## 14. Arama

### 14.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| SR-US-001 | Bir Müslüman kullanıcı olarak, tüm içeriklerde (Kur'an, Hadis, Dua, Esma) arama yapabilmem ki aradığım bilgiyi hızla bulabileyim | Yüksek |
| SR-US-002 | Bir Müslüman kullanıcı olarak, Arapça ve Türkçe arama yapabilmem ki her iki dilde de arama yapabileyim | Yüksek |
| SR-US-003 | Bir Müslüman kullanıcı olarak, filtreleme seçeneklerini kullanabilmem ki arama sonuçlarımı daraltabileyim | Yüksek |
| SR-US-004 | Bir Müslüman kullanıcı olarak, son aramalarımı görebilmem ki tekrar arama yapabileyim | Orta |
| SR-US-005 | Bir Müslüman kullanıcı olarak, arama önerileri görebilmem ki yazarken öneriler alabileyim | Orta |
| SR-US-006 | Bir Müslüman kullanıcı olarak, arama sonuçlarını sıralayabilmem (alfabetik, tarih, ilgili) ki sonuçları düzenleyebileyim | Orta |
| SR-US-007 | Bir Müslüman kullanıcı olarak, arama sonuçlarını paylaşabilmem ki bulduğum bilgiyi paylaşabileyim | Düşük |
| SR-US-008 | Bir Müslüman kullanıcı olarak, gelişmiş arama yapabilmem ki karmaşık sorgularla arama yapabileyim | Düşük |

### 14.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| SR-T-001 | Arama endeksi oluşturma (tam metin arama) | Yüksek | 16 | Yok |
| SR-T-002 | Arama API endpoint'leri | Yüksek | 10 | SR-T-001 |
| SR-T-003 | Arama motoru (otomatik öneriler) | Yüksek | 14 | SR-T-002 |
| SR-T-004 | Arama sonuçları görünümü | Yüksek | 10 | SR-T-002 |
| SR-T-005 | Filtreleme modülü | Yüksek | 10 | SR-T-004 |
| SR-T-006 | Sıralama seçenekleri | Orta | 6 | SR-T-004 |
| SR-T-007 | Son aramalar modülü | Orta | 6 | SR-T-002 |
| SR-T-008 | Arama önerileri | Orta | 8 | SR-T-003 |
| SR-T-009 | Arapça karakter desteği | Yüksek | 8 | SR-T-001 |
| SR-T-010 | Arama performans optimizasyonu | Yüksek | 8 | SR-T-003 |
| SR-T-011 | Arama sonuçları paylaşım | Düşük | 4 | SR-T-004 |
| SR-T-012 | Gelişmiş arama | Düşük | 10 | SR-T-003 |

### 14.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| SR-AT-001 | Temel arama çalışıyor | Uygulama açık | Arama kutusuna kelime gir | İlgili sonuçlar listelenir |
| SR-AT-002 | Türkçe arama çalışıyor | Uygulama açık | Türkçe kelime ile ara | Doğru sonuçlar bulunur |
| SR-AT-003 | Arapça arama çalışıyor | Uygulama açık | Arapça kelime ile ara | Doğru sonuçlar bulunur, harfler doğru eşleştirilir |
| SR-AT-004 | Filtreleme çalışıyor | Arama yapılmış | Kategori filtresini seç | Sadece seçilen kategorideki sonuçlar gösterilir |
| SR-AT-005 | Sıralama çalışıyor | Arama sonuçları var | Sıralama seçeneğini değiştir | Sonuçlar seçilen sıraya göre düzenlenir |
| SR-AT-006 | Son aramalar kaydediliyor | Arama yapılmış | Son aramaları görüntüle | Tüm önceki aramalar listelenir |
| SR-AT-007 | Arama önerileri çalışıyor | Arama kutusu aktif | Kelime yazmaya başla | Yazdıkça öneriler gösterilir |
| SR-AT-008 | Boş arama hata vermiyor | Uygulama açık | Arama kutusunu boş bırak, ara | Uygun mesaj gösterilir veya tüm içerikler listelenir |
| SR-AT-009 | Arama performansı iyi | 10000+ kayıt | Arama yap | Sonuçlar 300ms altında döner |
| SR-AT-010 | Arama sonuçları highlight çalışıyor | Arama yapılmış | Sonuçları incele | Aranan kelime sonuçlarda vurgulanmış |

---

## 15. Kıble

### 15.1 Kullanıcı Hikayeleri

| ID | Kullanıcı Hikayesi | Öncelik |
|----|-------------------|---------|
| QB-US-001 | Bir Müslüman kullanıcı olarak, bulunduğum konumdan Kıble yönünü görebilmem ki namazımı doğru yönde kılabilirim | Yüksek |
| QB-US-002 | Bir Müslüman kullanıcı olarak, pusula ile Kıble yönünü bulabilmem ki her yerde Kıble'yi tespit edebileyim | Yüksek |
| QB-US-003 | Bir Müslüman kullanıcı olarak, Kıble açısını (derece) görebilmem ki hassas yön tespiti yapabileyim | Yüksek |
| QB-US-004 | Bir Müslüman kullanıcı olarak, Kıble yönünü harita üzerinde görebilmem ki görsel olarak anlayabileyim | Orta |
| QB-US-005 | Bir Müslüman kullanıcı olarak, Kıble yönünü paylaşabilmem ki başkalarına gösterebileyim | Düşük |
| QB-US-006 | Bir Müslüman kullanıcı olarak, Kıble yönünü manuel olarak da belirleyebilmem ki GPS olmayan cihazlarda da kullanabileyim | Orta |
| QB-US-007 | Bir Müslüman kullanıcı olarak, Kıble yönünün gün doğumu/gün batımı ile ilişkisini görebilmem ki referans alabileyim | Düşük |
| QB-US-008 | Bir Müslüman kullanıcı olarak, Kıble yönünü AR (Artırılmış Gerçeklik) ile görebilmem ki daha interaktif bir deneyim yaşayabileyim | Düşük |

### 15.2 Görev Listesi (Task Backlog)

| Görev ID | Görev Açıklaması | Öncelik | Tahmini Süre (saat) | Bağımlılıklar |
|----------|------------------|---------|---------------------|---------------|
| QB-T-001 | Kıble hesaplama motoru (konum → açı) | Yüksek | 10 | Yok |
| QB-T-002 | Pusula entegrasyonu | Yüksek | 12 | QB-T-001 |
| QB-T-003 | Kıble yön göstergesi (UI) | Yüksek | 10 | QB-T-002 |
| QB-T-004 | Harita görünümü | Orta | 12 | QB-T-001 |
| QB-T-005 | Paylaşım fonksiyonu | Düşük | 4 | QB-T-001 |
| QB-T-006 | Manuel konum girişi | Orta | 6 | QB-T-001 |
| QB-T-007 | Gün doğum/batımı referansı | Düşük | 6 | QB-T-001 |
| QB-T-008 | AR Kıble yönü | Düşük | 20 | QB-T-001 |
| QB-T-009 | Pusula kalibrasyon yardımı | Orta | 6 | QB-T-002 |
| QB-T-010 | Kıble yönü animasyonu | Düşük | 6 | QB-T-003 |
| QB-T-011 | Offline Kıble hesaplama | Orta | 4 | QB-T-001 |
| QB-T-012 | Kıble yönü hafızası | Düşük | 4 | QB-T-001 |

### 15.3 Kabul Test Senaryoları

| Test ID | Senaryo | Ön Koşul | İşlem | Beklenen Sonuç |
|---------|---------|----------|-------|----------------|
| QB-AT-001 | Kıble yönü doğru hesaplanıyor | Konum bilgisi mevcut | Kıble bölümünü aç | Doğru açı ve yön gösterilir |
| QB-AT-002 | Pusula doğru çalışıyor | Cihaz pusula destekli | Kıble bölümünü aç | Pusula Kıble yönüne döner |
| QB-AT-003 | Açı doğru gösteriliyor | Konum bilgisi mevcut | Kıble bölümünü aç | Derece cinsinden doğru açı gösterilir |
| QB-AT-004 | Harita görünümü çalışıyor | Konum izni verilmiş | Harita görünümüne geç | Kıble yönü harita üzerinde gösterilir |
| QB-AT-005 | Manuel konum girişi çalışıyor | Konum otomatik algılanamamış | Manuel konum gir | Seçilen konum için Kıble yönü hesaplanır |
| QB-AT-006 | Pusula kalibrasyonu çalışıyor | Pusula hassas değil | Kalibrasyon başlat | Pusula kalibre edilir, daha hassas sonuç verir |
| QB-AT-007 | Kıble yönü animasyonlu gösteriliyor | Kıble açık | Kıble yönüne dön | Animasyonlu gösterge Kıble yönüne döner |
| QB-AT-008 | Offline Kıble çalışıyor | Önceki konum verisi önbelleğe alınmış | İnterneti kes, Kıble aç | Önbelleğe alınmış konum ile Kıble yönü hesaplanır |
| QB-AT-009 | Farklı konumlarda doğru çalışıyor | Farklı şehirlerde test | Konum değiştir, Kıble hesapla | Her konum için doğru açı hesaplanır |
| QB-AT-010 | Kıble yönü paylaşımı çalışıyor | Kıble açık | Paylaş butonuna tıkla | Kıble yönü bilgisi paylaşılır |

---

## Genel Notlar

### Bağımlılık Haritası (Kritik Yollar)

```
Kimlik Doğrulama → Profil → Tüm Kullanıcı Özellikleri
Veritabanı Tasarımı → Tüm API'ler → Tüm UI Bileşenleri
PWA Altyapısı → Tüm Offline Özellikler
Bildirim Sistemi → Namaz Vakitleri, Hadis, Dua Bildirimleri
```

### Öncelik Sıralaması

1. **Hafta 1-2:** Kimlik Doğrulama, Veritabanı Tasarımı, Dashboard Altyapısı
2. **Hafta 3-4:** Namaz Vakitleri, Kur'an-ı Kerim, PWA Altyapısı
3. **Hafta 5-6:** Hadis, Dualar, Esmaül Hüsna, Bildirim Sistemi
4. **Hafta 7-8:** Dijital Tesbih, Hatim Takibi, Kıble
5. **Hafta 9-10:** Arama, Profil, Yönetim Paneli
6. **Hafta 11-12:** Test, Optimizasyon, Yayın Hazırlığı

### Toplam Tahmini Süre

| Modül | Tahmini Süre (saat) |
|-------|---------------------|
| Dashboard | 94 |
| Namaz Vakitleri | 122 |
| Kur'an-ı Kerim | 142 |
| Hadis | 90 |
| Dualar | 90 |
| Esmaül Hüsna | 78 |
| Dijital Tesbih | 88 |
| Hatim Takibi | 100 |
| Profil | 92 |
| Kimlik Doğrulama | 126 |
| Yönetim Paneli | 148 |
| Bildirim Sistemi | 100 |
| PWA & Çevrimdışı | 112 |
| Arama | 96 |
| Kıble | 86 |
| **TOPLAM** | **1,564** |

---

Bu belge, Huzur Vakti v1.0 projesinin tüm modülleri için kapsamlı bir görev listesi, kullanıcı hikayeleri ve kabul test senaryoları içermektedir. Her modül detaylı olarak incelenmiş ve üretim kalitesinde bir uygulama için gerekli tüm gereksinimler karşılanmıştır.
