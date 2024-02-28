<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0">
    <channel>
        <title>Het laatste Tech nieuws</title>
        <link>https://www.trendingtech.news</link>
        <description>Het laatste nieuws over technologie, internet, hacking, cybersecurity, data lekken en privacy als eerste online!</description>
        <language>nl-nl</language>

        @foreach ($items as $item)
            <item>
                <title>{{ $item->title }}</title>
                <link isPermaLink="true">{{ $item->url }}</link>
                <description>{{ Str::limit($item->description, 100) }}</description>
                <pubDate>{{ $item->published_at->toRssString() }}</pubDate>
                <author><![CDATA[
                    <a href="mailto:victor@thecodingcompany.nl">V.A. (Victor) Angelier BSCyS</a>
                ]]></author>
                <guid isPermaLink="false">{{$item->signature}}</guid>
                @foreach($item->keywords as $keyword)
                    <category>{{$keyword}}</category>
                @endforeach
            </item>
        @endforeach
    </channel>
</rss>
