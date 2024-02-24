
<div class="container-fluid" style="background-color: #f8f8f8; margin-top: 10px;">
    @component("components/tags")
    @endcomponent

    <div class="container-fluid">
        <footer class="media-bottom">
            @component("components/bottom-menu")
            @endcomponent
            <hr/>
            <div class="row mt5">
                <p class="text-center">Copyright © 2023-2024, Het laatste, actuele tech nieuws.</p>
            </div>
        </footer>
    </div>
</div>
<script async src="<?=asset("js/app.min.js")?>" defer="defer"></script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-0HDQJ977GN"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-0HDQJ977GN');
</script>