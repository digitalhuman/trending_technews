<?php
use App\Models\TrendingNews;

$monthName = function(int $maand) {
    /** @var \IntlDateFormatter $dformat */
    $dformat = TrendingNews::getPresentationDateFormatter("MMMM");
    $ts = datefmt_parse($dformat, $maand);
    return date("F", $ts);
};

$months = TrendingNews::whereRaw("YEAR(published_at)=".date("Y"))
    ->selectRaw("DISTINCT MONTH(published_at) AS month")
    ->orderBy("published_at", "DESC")
    ->get()
    ->take(20);
?>
@if(count($months) > 0)
    <ul class="keywords block">
        @foreach($months as $maand)
            <li>
                    <?php
                    $url = route("nieuws-overzicht-maand-jaar", [
                        "jaar" => date("Y"),
                        "maand" => $monthName($maand->month),
                    ]);
                    ?>
                <a class="text-dark" href="{{$url}}" title="Technieuws van {{$monthName($maand->month)}}">
                    <h3 class="h3">{{$monthName($maand->month)}}</h3>
                    <span class="label label-info">Technieuws van <?=$monthName($maand->month)?></span>
                </a>
            </li>
        @endforeach
    </ul>
@endif
