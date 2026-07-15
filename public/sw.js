// sw.js
self.addEventListener('push', function (event) {
    const data = event.data.json();
    const options = {
        body: data.body,
        icon: '/assets/images/logo/Icono-Up.png',
        badge: '/assets/images/logo/Icono-Up.png',
        vibrate: [100, 50, 100],
        data: { url: 'https://www.upbeyond.com.co/login' }
    };
    event.waitUntil(
        self.registration.showNotification(data.title, options)
    );
});

// Abrir página al hacer clic en la notificación
self.addEventListener('notificationclick', function(event) {
    event.notification.close();
    event.waitUntil(
        clients.openWindow(event.notification.data.url)
    );
});