<!DOCTYPE html>
<html lang="<?php echo e(getLang()); ?>">
<head>
    <script>
    (function(){var t=localStorage.getItem('theme_mode')||'system';var d=window.matchMedia('(prefers-color-scheme:dark)').matches;if(t==='dark'||(t==='system'&&d)){document.documentElement.classList.add('dark');}})();
    (function(){var s=localStorage.getItem('font_size');if(s){document.documentElement.style.fontSize=s+'px';}})();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#0F7A5C">
    <meta name="description" content="Huzur Vakti - Namaz vakitleri, Kur'an-ı Kerim, dualar ve daha fazlası">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <?php if (isset($title)): ?>
        <title><?php echo e($title); ?> | Huzur Vakti</title>
    <?php else: ?>
        <title>Huzur Vakti</title>
    <?php endif; ?>

    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/x-icon" href="/favicon.ico?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/icons/favicon-32x32.png?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/icons/favicon-32x32.png?v=2">
    <link rel="apple-touch-icon" sizes="192x192" href="/images/icons/icon-192x192.png?v=2">
    <link rel="apple-touch-icon" sizes="512x512" href="/images/icons/icon-512x512.png?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&family=Noto+Naskh+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/css/app.css?v=4">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#0F7A5C',
                        'primary-light': '#14a37f',
                        'primary-dark': '#0b5e47',
                        secondary: '#C9A227',
                        'secondary-light': '#d4b54a',
                        'secondary-dark': '#a88620',
                        background: '#F7F8FA',
                        surface: '#FFFFFF',
                    },
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                        inter: ['Inter', 'sans-serif'],
                        arabic: ['Noto Naskh Arabic', 'serif'],
                    },
                }
            }
        }
    </script>

    <style>[x-cloak] { display: none !important; }</style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-background font-inter text-gray-800 antialiased dark:bg-gray-950 dark:text-gray-100">

    <div id="app" class="min-h-screen pb-24">
        <?php echo $content; ?>
    </div>

    <?php require __DIR__ . '/../partials/bottom-nav.php'; ?>

    <script>
    // Mobil Kaydirma (Swipe) Navigasyonu
    (function(){
      var NAV=[
        {url:'/',label:'Ana Sayfa'},
        {url:'/namaz',label:'Namaz'},
        {url:'/kuran',label:"Kur'an"},
        {url:'/ara',label:'Ara'},
        {url:'/profil',label:'Profil'}
      ];
      var sx=0,sy=0,st=0,track=false,fb=null;
      function idx(){
        var p=(window.location.pathname.replace(/\/$/,'')||'/');
        for(var i=0;i<NAV.length;i++)if(p===NAV[i].url||p.indexOf(NAV[i].url+'/')===0)return i;
        return -1;
      }
      document.addEventListener('touchstart',function(e){
        track=true;var t=e.touches[0];if(!t)return;sx=t.clientX;sy=t.clientY;st=Date.now();
      },{passive:true});
      document.addEventListener('touchend',function(e){
        if(!track)return;track=false;var t=e.changedTouches[0];if(!t)return;
        if(Date.now()-st>700)return;
        var dx=t.clientX-sx,dy=Math.abs(t.clientY-sy),ax=Math.abs(dx);
        if(ax<50||dy>ax*2)return;
        if(sx<=25&&dx>0){window.history.back();return;}
        var i=idx();
        if(dx>0&&i>0)window.location.href=NAV[i-1].url;
        else if(dx<0&&i>=0&&i<NAV.length-1)window.location.href=NAV[i+1].url;
      },{passive:true});
    })();
    </script>

    <script src="/js/app.js?v=6"></script>
    <script>
    // PWA Yükleme / Güncelleme
    (function(){
      var installPrompt = null;
      var swReg = null;
      var btn = document.createElement('div');
      btn.style.cssText = 'position:fixed;bottom:90px;right:16px;z-index:9999;display:none;background:#0F7A5C;color:#fff;border:none;border-radius:50px;padding:12px 20px;font:600 14px Inter,sans-serif;cursor:pointer;box-shadow:0 4px 16px rgba(15,122,92,0.4);transition:transform 0.2s';
      btn.onmouseenter = function(){btn.style.transform='scale(1.05)'};
      btn.onmouseleave = function(){btn.style.transform='scale(1)'};
      btn.onclick = function(){
        if (btn._mode === 'install' && installPrompt) {
          installPrompt.prompt();
          installPrompt.userChoice.then(function(){ installPrompt = null; btn.style.display='none'; });
        } else if (btn._mode === 'update' && swReg && swReg.waiting) {
          swReg.waiting.postMessage({type:'SKIP_WAITING'});
          btn.textContent = 'Güncelleniyor...';
        }
      };
      document.body.appendChild(btn);

      // beforeinstallprompt - yukle butonu
      window.addEventListener('beforeinstallprompt', function(e){
        e.preventDefault();
        installPrompt = e;
        btn.textContent = '\u2B07 Uygulamay\u0131 Y\u00FCkle';
        btn._mode = 'install';
        btn.style.display = 'flex';
      });

      // SW kaydi
      if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js').then(function(reg){
          swReg = reg;
          // Yeni SW aktif olunca sayfayi yenile
          navigator.serviceWorker.addEventListener('controllerchange', function(){
            window.location.reload();
          });
          // Guncelleme var mi?
          reg.addEventListener('updatefound', function(){
            var newSW = reg.installing;
            newSW.addEventListener('statechange', function(){
              if (newSW.state === 'installed' && navigator.serviceWorker.controller) {
                btn.textContent = '\u21BB G\u00FCncelle';
                btn._mode = 'update';
                btn.style.display = 'flex';
              }
            });
          });
        });
      }

      // Kullanici zaten yuklemisse yukle butonunu gizle
      if (window.matchMedia('(display-mode: standalone)').matches) {
        btn.style.display = 'none';
      }
    })();
    </script>
</body>
</html>
