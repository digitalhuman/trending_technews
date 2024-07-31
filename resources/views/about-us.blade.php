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
        <section>
            <h2 class="h2">Trending Tech Nieuws: De Bron voor de nieuwste technologische ontwikkelingen</h2>
            <p>
                Sinds januari heeft Trending Tech Nieuws een indrukwekkende groei doorgemaakt, met inmiddels meer dan 5.000 artikelen per maand. Deze dynamische bron van informatie verzamelt het laatste nieuws, trends en updates over technologie, technische innovaties en cybersecurity vanuit de meest betrouwbare bronnen op het internet.
            </p>
            <p>
                Inmiddel zijn er 65.000 paginas door Google geindexeerd en worden er ruim 5000 artiekelen per maand gepubliseerd.
            </p>
            <h2 class="h2">Centrale bron voor nieuws over tech- en cybersecurity</h2>
            <p>
                Trending Tech Nieuws is jouw centrale bestemming voor actueel technologisch nieuws en inzichten. Met een zorgvuldig samengestelde selectie van artikelen houdt de site je op de hoogte van alle belangrijke ontwikkelingen in de tech-wereld, van baanbrekende innovaties tot praktische adviezen. Dankzij hun uitgebreide netwerk van bronnen, biedt Trending Tech Nieuws diepgaande analyses en relevante inzichten die je helpen navigeren door de snel veranderende tech-sector.
            </p>
            <h2 class="h2">Allesomvattende dekking</h2>
            <p>Het platform besteedt aandacht aan diverse onderwerpen, waaronder:</p>
            <ul>
                <li><b>Cybersecurity:</b> De nieuwste dreigingen en hoe bedrijven en individuen zichzelf kunnen beschermen.</li>
                <li><b>Technologie-updates:</b> De meest recente productlanceringen, updates en trends.</li>
                <li><b>Technologische ontwikkelingen:</b> Innovaties in software, hardware, AI en meer.</li>
            </ul>
            <h2 class="h2">Parter worden</h2>
            <p>Ben jij ook autheur of journalist en wil partner worden danwel samen werken? Dat kan!, ons platform heeft een API waar jij jouw artiekelen naar toe kunt posten.</p>
            <p>Ons systeem pakt deze artiekelen direct op en worden daarna automatisch gepubliceerd.</p>
        </section>
        <p>
            Trending Tech nieuws is een uitgave van <a href="//www.thecodingcompany.nl" target="_blank" title="The Coding Company BV">The Coding Company</a>. The Coding Company is een software bedrijf gespecialiseerd in het ontwikkelen van maatwerk applicaties en process automatisering. Het bedrijf bestaat bijna 20 jaar en heeft veel kennis en ervaring op het gebied van informatie- en applicatie beveiliging en privacy.
        </p>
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