@extends("themes/general-theme")
@section("page-title", "Contact form | Trending tech nieuws")
<body>
@component("components/navbar")
@endcomponent
<article class="container-fluid">
    <header class="page-header">
        <h1 class="h1">Vragen of opmerkingen?</h1>
    </header>
    <main class="media-body">
        <div class="col-md-8 col-md-offset-2">
            <form method="post" action="{{route("post-contact-form")}}">
                
                @csrf
                <div class="form-group">
                    <label class="col-sm-2 control-label">Naam:</label>
                    <div class="col-sm-10 mb2">
                        <input type="text" class="form-control" name="name" placeholder="Uw naam" />
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-2 control-label">E-mail:</label>
                    <div class="col-sm-10 mb2">
                        <input type="text" class="form-control" name="email" placeholder="Uw email adres" />
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-2 control-label">Bericht:</label>
                    <div class="col-sm-10 mb2">
                        <textarea rows="4" class="form-control" name="message" placeholder="Uw bericht"></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Verzenden</button>

            </form>
        </div>
        <div class="clearfix"></div>
        <hr/>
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