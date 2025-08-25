<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Law Snapshots</title>
  {{-- <link rel="shortcut icon" href="{{ asset('favicon.jpeg') }}" type="image/x-icon"> --}}
  <link rel="icon" type="image/svg+xml" href="{{ app_setting()->favicon }}" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #fff;
    }

    .container {
      max-width: 900px;
      margin: 0 auto;
    }

    .header {
      background: #111;
      color: #fff;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      margin-top:5px;
    }

    .header img {
      height: 45px;
    }

    .nav a {
      color: #fff;
      text-decoration: none;
      margin-left: 15px;
      font-size: 14px;
    }

    .content {
      padding: 20px 30px;
    }

    .section {
      margin-top: 30px;
    }

    .section-title {
      background: #fff8dc;
      padding: 10px 15px;
      font-weight: bold;
      border-left: 5px solid #f0ad4e;
      margin-bottom: 10px;
    }

    .news-item {
      border-bottom: 1px solid #ddd;
      padding: 10px 0;
    }

    .news-title {
      font-weight: bold;
      margin: 0 0 5px;
    }

    .news-source {
      font-size: 14px;
      color: #666;
    }

    .footer {
  background-color: #f5f5f5;
  padding: 30px 15px;
  text-align: center;
  margin-top: 40px;
  font-size: 14px;
  color: #333;
}

.footer-content {
  max-width: 900px;
  margin: 0 auto;
}

.footer-links a {
  color: #000;
  text-decoration: none;
  margin: 0 5px;
}

.footer-links a:hover {
  text-decoration: underline;
}

.footer p {
  margin: 8px 0;
}


    @media (max-width: 768px) {
      .header {
        flex-direction: column;
        align-items: flex-start;
        padding: 15px;
      }

      .content {
        padding: 15px;
      }

      .nav {
        margin-top: 10px;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="header">
    <img src="{{ asset('LawSnapshots Logo.png') }}" alt="Law Snapshots">
    <div class="nav">
      <a href="#">About</a>
      <a href="#">Login</a>
      <a href="#">Sign Up</a>
      <a href="#">Subscribe</a>
      <a href="#">Search</a>
    </div>
  </div>

  <div class="content">
    <div class="section">
      @foreach($groupedNews as $categoryName => $items)
        <h2 class="section-title">{{ $categoryName }}</h2>
        @forelse ($items as $news)
          <div style="margin-bottom: 15px;">
            <strong>{{ $news['title'] }}</strong><br>
            <small>{{ $news['pubDate'] }} | Source: {{ $news['source'] }}</small><br>
            <a href="{{ $news['link'] }}" target="_blank">Read more</a>
          </div>
        @empty
          <p>No news found in this category.</p>
        @endforelse
        <hr>
      @endforeach
    </div>
  </div>
</div>
<footer class="footer">
  <div class="footer-content">
<img src="{{ asset('LawSnapshots Logo.png') }}" alt="Law Snapshots" style="height: 50px;">
    <p><em>[Lawsnapshot.com]</em> ETIFAX LIMITED</p>

    <div class="footer-links">
      <a href="#">About</a> |
      <a href="#">Contact</a> |
      <a href="#">Disclaimer</a> |
      <a href="#">Privacy Policy</a> |
      <a href="#">Terms</a> |
      <a href="#">Login</a> |
      <a href="#">Sign Up</a> |
      <a href="#">Subscribe</a> |
        <a href="#">Search</a>
      <br>
    
    </div>

    <p class="copyright">© 2025</p>
  </div>
</footer>


</body>
</html>
