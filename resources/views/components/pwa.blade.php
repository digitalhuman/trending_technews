<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/pwa/sw.js').then(registration => {
                console.log('Serviceworker registration successful with scope: ', registration.scope);
            }, err => {
                console.log('Serviceworker registration failed: ', err);
            });
        });
    }
</script>