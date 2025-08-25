{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily Digest</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
        }
        .page {
            width: 210mm;
            height: 297mm;
            margin: 0 auto;
            padding: 20mm;
            background: white;
            box-sizing: border-box;
            page-break-after: always;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .top-bar {
            background-color: #222;
            color: #fff;
            padding: 15px 20px;
            text-align: center;
        }
        .top-bar img {
            height: 30px;
            vertical-align: middle;
        }
        .top-bar nav {
            margin-top: 8px;
            font-size: 14px;
        }
        .top-bar nav a {
            color: #ccc;
            margin: 0 10px;
            text-decoration: none;
        }
        .section {
            flex-grow: 1;
            padding-top: 20px;
        }
        .section-title {
            background-color: #fff7e6;
            padding: 10px 15px;
            font-weight: bold;
            color: #333;
            border-left: 5px solid #000;
            margin-bottom: 20px;
        }
        .news-item {
            margin-bottom: 25px;
        }
        .news-item h3 {
            margin: 0 0 6px;
            font-size: 16px;
            color: #222;
        }
        .news-item p {
            margin: 3px 0;
            font-size: 13px;
            color: #555;
        }
        .footer {
            background-color: #eee;
            text-align: center;
            font-size: 12px;
            color: #555;
            padding: 15px;
        }
        .footer a {
            color: #555;
            margin: 0 5px;
            text-decoration: none;
        }
        .footer p {
            margin: 8px 0 0;
        }
    </style>
</head>
<body> --}}

{{-- @foreach ($newsItems->chunk(3) as $chunk)


<div class="page">
    <!-- Top Bar -->
    <div class="top-bar">
        <img src="{{ public_path('assets/logo.png') }}" alt="Logo">
        <nav>
            <a href="#">About</a> |
            <a href="#">Account</a> |
            <a href="#">Search</a>
        </nav>
    </div>

    <!-- News Section -->
    <div class="section">
        <div class="section-title">📰 COURT / ARBITRATION</div>
        @foreach ($chunk as $news)
            <div class="news-item">
                <h3>{{ $news['title'] }}</h3>
                <p><strong>Source:</strong> {{ $news['source'] }}</p>
                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($news['pubDate'])->format('j F Y') }}</p>
                <a href="{{ $news['link'] }}" target="_blank">Read full article</a>
            </div>
        @endforeach
    </div>

    <!-- Footer -->
    <div class="footer">
        <img src="{{ public_path('assets/logo.png') }}" alt="Logo">
        ETIFAX LIMITED<br>
        <a href="#">Contact</a> |
        <a href="#">Disclaimer</a> |
        <a href="#">Privacy Policy</a> |
        <a href="#">Unsubscribe</a>
        <p>© {{ date('Y') }}</p>
    </div>
</div>
@endforeach --}}
{{-- @foreach ($newsItems as $source => $items) --}}
    {{-- @if (count($items) > 0)  Only show if there are news items --}}
        {{-- <h2>{{ $source }}</h2>

        @foreach ($items as $news)
            <div class="news-item">
                <h3>{{ $news['title'] }}</h3>
                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($news['pubDate'])->format('j F Y') }}</p>
                <a href="{{ $news['link'] }}" target="_blank">Read full article</a>
            </div>
        @endforeach
    @endif
@endforeach



</body>
</html> --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily Digest</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
        }
        .page {
            width: 210mm;
            height: 297mm;
            margin: 10mm auto;
            background: #fff;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-sizing: border-box;
            page-break-after: always;
        }
        .top-bar {
            background-color: #222;
            color: #fff;
            text-align: center;
            padding: 10px 0;
        }
        .top-bar img {
            height: 30px;
        }
        .top-bar nav {
            margin-top: 5px;
            font-size: 12px;
        }
        .top-bar nav a {
            color: #ccc;
            text-decoration: none;
            margin: 0 5px;
        }

        .section {
            padding: 20px;
        }
        .section-title {
            background-color: #fff7e6;
            padding: 10px 15px;
            font-weight: bold;
            border-left: 5px solid #000;
            margin-bottom: 20px;
            display: inline-block;
        }
        .news-item {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            margin-bottom: 10px;
        }
        .news-item h3 {
            font-size: 14px;
            margin: 0 0 5px;
            color: #222;
        }
        .news-item p {
            margin: 3px 0;
            font-size: 12px;
            color: #555;
        }
        .news-item a {
            font-size: 12px;
            color: #0073e6;
            text-decoration: none;
        }
        .news-item a:hover {
            text-decoration: underline;
        }

        .footer {
            background-color: #f0f0f0;
            padding: 10px;
            text-align: center;
            font-size: 11px;
            color: #777;
        }
        .footer img {
            height: 20px;
            margin-bottom: 5px;
        }
        .footer a {
            color: #555;
            text-decoration: none;
            margin: 0 5px;
        }
    </style>
</head>
<body>



@foreach($categories as $category)
    @php
        $categoryName = strtolower($category->category_name);
        $matchedNews = [];

        foreach ($newsItems as $source => $items) {
            foreach ($items as $news) {
                if (!empty($news['category']) && str_contains(strtolower($news['category']), $categoryName)) {
                    $matchedNews[] = $news;
                }
            }
        }
    @endphp

    @if(count($matchedNews) > 0)
        <div class="page">
            <div class="top-bar">
                <img src="{{ public_path('assets/logo.png') }}" alt="Logo">
                <nav>
                    <a href="#">About</a> |
                    <a href="#">Account</a> |
                    <a href="#">Search</a>
                </nav>
            </div>

            <div class="section">
                <div class="section-title">{{ $category->category_name }}</div>

                @foreach ($matchedNews as $news)
                    <div class="news-item">
                        <h3>{{ $news['title'] }}</h3>
                        <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($news['pubDate'])->format('j F Y') }}</p>
                        <a href="{{ $news['link'] }}" target="_blank">Read full article</a>
                    </div>
                @endforeach
            </div>

            <div class="footer">
                <img src="{{ public_path('assets/logo.png') }}" alt="Logo"><br>
                ETIFAX LIMITED<br>
                <a href="#">Contact</a> |
                <a href="#">Disclaimer</a> |
                <a href="#">Privacy Policy</a> |
                <a href="#">Unsubscribe</a>
                <p>© {{ date('Y') }}</p>
            </div>
        </div>
    @endif
@endforeach

</body>
</html>

