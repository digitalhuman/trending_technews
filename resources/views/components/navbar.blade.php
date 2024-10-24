<nav class="navbar navbar-default">
    <div class="container-fluid">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed"
                    data-toggle="collapse"
                    data-target="#tm-navbar-collapse"
                    aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="/">
                <img src="/logo.webp" height="50" width="50" style="height: 50px;" alt="Tech Nieuws" />
            </a>
            <p class="navbar-text" style="color: black;">Tech Nieuws</p>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse" id="tm-navbar-collapse">
            <ul class="nav navbar-nav">
                <?php
                $path = request()->path();
                if (stristr($path, "cybersecurity/nieuws")) {
                    $cybersecurity = "active";
                }
                if (stristr($path, "mobiel/nieuws")) {
                    $mobiel = "active";
                }
                if (stristr($path, "technologie/nieuws")) {
                    $technologie = "active";
                }
                if (stristr($path, "innovatie/nieuws")) {
                    $innovatie = "active";
                }
                if (stristr($path, "games/nieuws")) {
                    $games = "active";
                }
                if (stristr($path, "most-read-news")) {
                    $mostRead = "active";
                }

                ?>
                <li class="{{$cybersecurity ?? ""}}">
                    <a href="/cybersecurity/nieuws">Cybersecurity nieuws</a>
                </li>
                <li class="{{$mobiel ?? ""}}">
                    <a href="/mobiel/nieuws">Mobiel nieuws</a>
                </li>
                <li class="{{$technologie ?? ""}}">
                    <a href="/technologie/nieuws">Technologisch nieuws</a>
                </li>
                <li class="{{$innovatie ?? ""}}">
                    <a href="/innovatie/nieuws">Innovatie nieuws</a>
                </li>
                <li class="{{$games ?? ""}}">
                    <a href="/games/nieuws">Game nieuws</a>
                </li>
                <li class="{{$mostRead ?? ""}}">
                    <a href="/most-read-news">Meest gelezen</a>
                </li>
                <li><a href="/trending-news" style="color: black;">Actueel nieuws <span class="sr-only">(current)</span></a></li>
            </ul>
            <ul class="nav navbar-nav navbar-right">
                <li><a href="/privacy">Privacy</a></li>
                <li><a href="/terms">Voorwaarden</a></li>
                <li><a href="/about">Over ons</a></li>
                <li><a href="/contact">Contact</a></li>
            </ul>
        </div><!-- /.navbar-collapse -->
    </div><!-- /.container-fluid -->
</nav>