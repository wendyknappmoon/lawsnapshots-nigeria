<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pricing & Plans</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fff4ed;
      font-family: 'Segoe UI', sans-serif;
    }
    .plan-card {
      border-radius: 8px;
      color: white;
      padding: 30px 20px;
      margin-bottom: 30px;
    }
    .plan-premium {
      background-color: #004c6d;
    }
    .plan-standard {
      background-color: #c81e4d;
    }
    .plan-epaper {
      background-color: #017c61;
    }
    .plan-card h2 {
      font-weight: 700;
      font-size: 26px;
    }
    .plan-card h3 {
      font-size: 32px;
      font-weight: 700;
    }
    .plan-card p {
      font-size: 14px;
      margin-bottom: 8px;
    }
    .subscribe-btn {
      background-color: transparent;
      border: 1px solid white;
      color: white;
      padding: 8px 16px;
      margin-top: 15px;
      border-radius: 4px;
      transition: all 0.3s;
    }
    .subscribe-btn:hover {
      background-color: white;
      color: inherit;
    }
    .btn-group .btn {
      font-weight: 600;
    }

    .plan-style-0 {
    background-color: #004c6d; /* dark blue */
    color: white;
}
.plan-style-1 {
    background-color: #c81e4d; /* red/pink */
    color: white;
}
.plan-style-2 {
    background-color: #017c61; /* teal */
    color: white;
}
.plan-style-3 {
    background-color: #f39c12; /* orange */
    color: white;
}
.plan-style-4 {
    background-color: #2c3e50; /* navy */
    color: white;
}

/* Add more if needed */

  </style>
</head>
<body>
@if(request()->has('just_logged_in'))
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Scroll to subscription section automatically
        const subSection = document.querySelector('#subscriptionSection');
        if (subSection) {
            subSection.scrollIntoView({ behavior: 'smooth' });
        }
    });
</script>
@endif
  <div class="container py-5">
      {{-- Header Buttons --}}
        <div class="d-flex justify-content-between mb-4">
            <a href="{{ url('/') }}" class="btn btn-outline-secondary">Return to HomePage</a>
            <a href="{{ url('/contact') }}" class="btn btn-outline-secondary">Contact us</a>
        </div>
    <div class="text-center mb-4">
      <small class="text-muted">Professional Subscriptions</small>
      <h1 class="fw-bold">Pricing & Plans</h1>
      <p class="mb-4">A flexible pricing model that adapts to your organisation’s needs.</p>
      <div class="btn-group mb-4">
        <button class="btn btn-success">Annual Subscription</button>
        <button class="btn btn-danger">Bi-Annual Subscription</button>
        <button class="btn btn-secondary">Quarterly Subscription</button>
      </div>
      <h3 class="fw-bold mt-3">Annual Plans</h3>
    </div>

    <div class="row text-center">
      {{-- <!-- Premium -->
      @foreach ($subscription as $plan)
        <div class="col-md-4">
          <div class="plan-card plan-style-{{ $loop->index }}">
            <h2>{{ $plan->title }}</h2>
            <h3>₦ {{ $plan->price }}</h3>
            <p>then ₦ {{ $plan->price }} every year, Cancel anytime.</p>
            <hr style="border-color: rgba(255,255,255,0.2);">
            <p>{!! \Illuminate\Support\Str::limit($plan->description, 200, '...') !!}</p>
            <form method="POST" action="{{ route('stripe.checkout') }}">
            @csrf
            <input type="hidden" name="amount" value="{{ $plan->price }}">
            <input type="hidden" name="plan_name" value="{{ $plan->title }}">
            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
            <button type="submit" class="subscribe-btn">Subscribe Now</button>
        </form>

          </div>
        </div>
   
  @endforeach --}}
  {{-- @foreach ($subscription as $plan)
    <div class="col-md-4">
        <div class="plan-card plan-style-{{ $loop->index }}">
            <h2>{{ $plan->title }}</h2>

            {{-- Show "Free" for free plan, price for paid --}}
            {{-- <h3>
                @if($plan->plan_type === 'free')
                    Free
                @else
                    ₦ {{ number_format($plan->price, 2) }}
                @endif
            </h3>

            <p>
                @if($plan->plan_type === 'free')
                    Enjoy all free features, Cancel anytime.
                @else
                    Then ₦ {{ number_format($plan->price, 2) }} every year, Cancel anytime.
                @endif
            </p>

            <hr style="border-color: rgba(255,255,255,0.2);">

            <p>{!! \Illuminate\Support\Str::limit($plan->description, 200, '...') !!}</p>

            {{-- ✅ Auth check: if user not logged in, open login modal instead of submitting form --}}
            {{-- @if(Auth::guard('webuser')->check()) --}}
                
                {{-- Free plan → direct subscribe (no Stripe) --}}
                {{-- @if($plan->plan_type === 'free') --}}
                    {{-- <form method="POST" action="{{ route('subscriptions.subscribe', $plan->id) }}"> --}}
                        {{-- @csrf --}}
                        {{-- <button type="submit" class="subscribe-btn">Subscribe Free</button> --}}
                    {{-- </form> --}}
                {{-- @else --}}
                    {{-- Paid plan → Stripe checkout --}}
                    {{-- <form method="POST" action="{{ route('stripe.checkout') }}"> --}}
                        {{-- @csrf --}}
                        {{-- <input type="hidden" name="amount" value="{{ $plan->price }}"> --}}
                        {{-- <input type="hidden" name="plan_name" value="{{ $plan->title }}"> --}}
                        {{-- <input type="hidden" name="plan_id" value="{{ $plan->id }}"> --}}
                        {{-- <button type="submit" class="subscribe-btn">Subscribe Now</button> --}}
                    {{-- </form> --}}
                {{-- @endif --}}

            {{-- @else --}}
                {{-- If user is not logged in → open login modal (not redirect to admin login) --}}
                {{-- <button type="button" class="subscribe-btn" onclick="openLoginModal()">
                    {{ $plan->plan_type === 'free' ? 'Subscribe Free' : 'Subscribe Now' }}
                </button> --}}
            {{-- @endif --}}

        {{-- </div> --}}
    {{-- </div>  --}}
{{-- @endforeach --}} 
<div id="subscriptionSection" class="row text-center">
    @foreach ($subscription as $plan)
        <div class="col-md-4">
            <div class="plan-card plan-style-{{ $loop->index }}">
                <h2>{{ $plan->title }}</h2>

                <h3>
                    @if($plan->plan_type === 'free') Free
                    @else ₦ {{ number_format((float) $plan->price, 2) }}
                    @endif
                </h3>

                <p>
                    @if($plan->plan_type === 'free')
                        Enjoy all free features, Cancel anytime.
                    @else
                        Then ₦ {{ number_format((float) $plan->price, 2) }} every year, Cancel anytime.
                    @endif
                </p>

                <hr style="border-color: rgba(255,255,255,0.2);">
                <p>{!! \Illuminate\Support\Str::limit($plan->description, 200, '...') !!}</p>

                @if(Auth::guard('webuser')->check())
                    @if($plan->plan_type === 'free')
                        <form method="POST" action="{{ route('subscriptions.subscribe', $plan->id) }}">
                            @csrf
                            <button type="submit" class="subscribe-btn">Subscribe Free</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('stripe.checkout') }}">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <button type="submit" class="subscribe-btn">Subscribe Now</button>
                        </form>
                    @endif
                @else
                    <button type="button" class="subscribe-btn" onclick="openLoginModal()">
                        {{ $plan->plan_type === 'free' ? 'Subscribe Free' : 'Subscribe Now' }}
                    </button>
                @endif
            </div>
        </div>
    @endforeach
</div>






      <!-- Standard -->
      {{-- <div class="col-md-4">
        <div class="plan-card plan-standard">
          <h2>Standard</h2>
          <h3>₦ 37500</h3>
          <p>then ₦ 37500 every year Cancel anytime</p>
          <hr style="border-color: rgba(255,255,255,0.2);">
          <p>Everything in ePaper</p>
          <p>Access to premium content</p>
          <p>Access to selected businessday events</p>
          <p>Premium customized newsletters</p>
          <button class="subscribe-btn">Subscribe Now</button>
        </div>
      </div>

      <!-- ePaper -->
      <div class="col-md-4">
        <div class="plan-card plan-epaper">
          <h2>ePaper</h2>
          <h3>₦ 25000</h3>
          <p>then ₦ 25000 every year Cancel anytime</p>
          <hr style="border-color: rgba(255,255,255,0.2);">
          <p>eCopy</p>
          <p>Access to premium content</p>
          <p>Market open and close subscriber-only newsletters</p>
          <p>Morning Rundown and Market close</p>
          <button class="subscribe-btn">Subscribe Now</button>
        </div>
      </div> --}}
    </div>



  </div>
{{-- Footer --}}
    <footer class="text-center py-4 mt-5 bg-dark text-white">
        &copy; {{ date('Y') }} - Businessday Media Limited. All Rights Reserved.
    </footer>

     {{-- @include('themes.news.components.common.login') --}}

    <script>
    function openLoginModal() {
        const modal = document.getElementById('loginModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const closeModal = document.getElementById('closeModal');
        if (closeModal) {
            closeModal.addEventListener('click', function () {
                const modal = document.getElementById('loginModal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
            });
        }
    });
</script>




</body>
</body>
</html>


