<script type="application/javascript">
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/pwa/sw.js').then(registration => {

            }, err => {
                console.log('Serviceworker registration failed: ', err);
            });
        });
    }
</script>