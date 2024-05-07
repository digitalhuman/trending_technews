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
            <h2 class="h2">Trending Tech Nieuws: De Bron voor de Nieuwste Technologische Ontwikkelingen</h2>
            <p>
                Sinds januari heeft Trending Tech Nieuws een indrukwekkende groei doorgemaakt, met inmiddels meer dan 3.000 artikelen per maand. Deze dynamische bron van informatie verzamelt het laatste nieuws, trends en updates over technologie, technische innovaties en cybersecurity vanuit de meest betrouwbare bronnen op het internet.
            </p>
            <h2 class="h2">Technologisch Nieuws op Eén Centrale Plek</h2>
            <p>
                Trending Tech Nieuws is jouw centrale bestemming voor actueel technologisch nieuws en inzichten. Met een zorgvuldig samengestelde selectie van artikelen houdt de site je op de hoogte van alle belangrijke ontwikkelingen in de tech-wereld, van baanbrekende innovaties tot praktische adviezen. Dankzij hun uitgebreide netwerk van bronnen, biedt Trending Tech Nieuws diepgaande analyses en relevante inzichten die je helpen navigeren door de snel veranderende tech-sector.
            </p>
            <h2 class="h2">Allesomvattende Dekking</h2>
            <p>Het platform besteedt aandacht aan diverse onderwerpen, waaronder:</p>
            <ul>
                <li><b>Cybersecurity:</b> De nieuwste dreigingen en hoe bedrijven en individuen zichzelf kunnen beschermen.</li>
                <li><b>Technologie-Updates:</b> De meest recente productlanceringen, updates en trends.</li>
                <li><b>Technologische Ontwikkelingen:</b> Innovaties in software, hardware, AI en meer.</li>
            </ul>
            <h2 class="h2">Blijf Op de Hoogte met de WPA-App</h2>
            <p>Wil je nog sneller op de hoogte blijven van de laatste technologische ontwikkelingen? Installeer dan de Progressive Web App (WPA) van Trending Tech Nieuws. Met deze app kun je altijd en overal de laatste artikelen lezen, notificaties ontvangen en direct toegang krijgen tot het meest relevante tech-nieuws van vandaag.</p>
            <p>Met Trending Tech Nieuws ben je verzekerd van het laatste nieuws op een betrouwbare en overzichtelijke manier. Ontdek zelf hoe dit platform technologie toegankelijk maakt voor iedereen, of je nu een professional bent of gewoon nieuwsgierig naar de nieuwste trends!</p>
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