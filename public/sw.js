self.addEventListener("push", (event)=>{
    let notification = event.data.json();

    event.waitUntil(
        self.registration.showNotification(notification.title, {
            body: notification.body,
            icon: "./img/jafoson-hotel.jpg",
            data: {
                url:  notification.url
            }
        })
    )
    
});


self.addEventListener("notificationclick", (event)=>{
    event.waitUntil(
        clients.openWindow(event.notification.data.url)
    )
})