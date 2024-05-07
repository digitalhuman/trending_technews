@extends("themes/general-theme")
@section("page-title", "Over ons | Trending tech nieuws")
<body>
@component("components/navbar")
@endcomponent
<article class="container-fluid">
    <header class="page-header">
        <h1 class="h1">Over ons</h1>
    </header>
    <main class="media-body">
        <p>
            Trending Tech nieuws is een uitgave van <a href="//www.thecodingcompany.nl" target="_blank" title="The Coding Company BV">The Coding Company</a>. The Coding Company is een software bedrijf gespecialiseerd in het ontwikkelen van maatwerk applicaties en process automatisering. Het bedrijf bestaat bijna 20 jaar en heeft veel kennis en ervaring op het gebied van informatie- en applicatie beveiliging en privacy.
        </p>
        <p>Het doel van dit platform is het meest actuele nieuws publiceren over informatie technologie, informatiebeveiliging, hacking, vulnerabilities, data lekken en cyber criminaliteit.</p>
        <p>
            <b>The Coding Company B.V.</b><br/>
            Pieterstraat 6<br/>
            Den Haag - The Netherlands<br/>
            T: +31 55 302 0010
        </p>
        <br/>
        <hr/>
        <div class="row-fluid">
            <h2 class="h2">Het laatste tech nieuws</h2>
            @component("components/nieuws-article-list", ["articles" => $articles])
            @endcomponent
        </div>
    </main>
    @include("partitials/page-footer")
</article>
</body>
</html>