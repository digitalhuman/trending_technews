<html>
<head>
    <title>{{$article->title}}</title>
</head>
<article>
    <header>
        <h1>{{$article->title}}</h1>
    </header>
    <body>
        <p>
            {{$article->description}}
        </p>
    </body>
    <footer>
        {{ join(",", $article->keywords) }}
    </footer>
</article>
</html>
