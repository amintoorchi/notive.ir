if ("serviceWorker" in navigator) {
    navigator.serviceWorker.register("/sw.js")
        .then(function(registration) {
            console.log("Sw Registered Successfully");
        })
        .catch(function(error) {
            console.log(`Error : ${error}`);
        });
} else {
    console.error("service worker not supported !");
}







