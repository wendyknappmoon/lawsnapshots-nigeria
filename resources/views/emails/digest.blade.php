<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your Daily Legal Digest</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f7fa;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 6px;
            max-width: 600px;
            margin: auto;
        }
        .header {
            text-align: center;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #004c6d;
        }
        .news-item {
            margin-bottom: 20px;
        }
        .news-item h3 {
            margin: 0;
            font-size: 18px;
            color: #c81e4d;
        }
        .news-item p {
            margin: 4px 0;
            color: #555;
        }
        .news-item a {
            color: #017c61;
            text-decoration: none;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #888;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Your Daily Legal Digest</h1>
            <p>Top legal news from trusted sources</p>
        </div>

        @foreach ($newsItems as $news)
            <div class="news-item">
                <h3>{{ $news['title'] }}</h3>
                <p><strong>Source:</strong> {{ $news['source'] }}</p>
                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($news['pubDate'])->format('j F Y') }}</p>
                <a href="{{ $news['link'] }}" target="_blank">Read full article</a>
            </div>
        @endforeach
   

        <div class="footer">
            © {{ date('Y') }} LawSnapshots. All rights reserved.
        </div>
    </div>
</body>
</html>
