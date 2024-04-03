<script type="application/javascript">
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/pwa/sw.js').then(registration => {

                console.log('Service worker registered.');

                subscribeUserToPush();

            }, err => {
                console.log('Serviceworker registration failed: ', err);
            });
        });
    }
</script>