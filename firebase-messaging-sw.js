importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-auth.js');

firebase.initializeApp({
    apiKey: "AIzaSyD3QlA5q4A24a-xc253-1QzM4JBP7qO6WU",
    authDomain: "msme-6d9de.firebaseapp.com",
    projectId: "msme-6d9de",
    storageBucket: "msme-6d9de.firebasestorage.app",
    messagingSenderId: "911862700869",
    appId: "1:911862700869:web:6e8922bc5a0da1e689bc2c",
    measurementId: ""
});

const messaging = firebase.messaging();
messaging.setBackgroundMessageHandler(function(payload) {
    return self.registration.showNotification(payload.data.title, {
        body: payload.data.body || '',
        icon: payload.data.icon || ''
    });
});