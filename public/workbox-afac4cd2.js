/**
 * Workbox stub - placeholder for old service worker compatibility
 * The new sw.js no longer uses workbox.
 */
self.addEventListener('message', (event) => {
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }
});
