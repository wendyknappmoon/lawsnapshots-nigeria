<x-web-layout>
    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    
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
      background-color: rgb(184, 6, 6);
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
}        /* Table Container */
        #subscription-history-content {
            width: 100%;
        }

        /* Table Styling */
        .table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            font-size: 14px;
        }

        /* Table Header Styling */
        .table th {
            padding: 12px;
            text-align: left;
            background-color: #004c6d;
            color: white;
        }

        /* Table Body Styling */
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        /* Hover Effect for Table Rows */
        .table-striped tbody tr:hover {
            background-color: #f9f9f9;
        }

        /* Box Shadow for Table */
        .table-striped tbody tr {
            border-bottom: 1px solid #eee;
        }

        /* Table Row Styling */
        .table td {
            font-size: 14px;
        }

        /* Subscription History Box Styling */
        #subscription-history-content .shadow-lg {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        #subscription-history-content .p-6 {
            padding: 1.5rem;
        }

        /* Center Text Styling */
        #subscription-history-content h3 {
            text-align: center;
            color: #333;
            font-weight: bold;
        }

        /* Responsive Styles */
        @media (max-width: 1024px) {
            #subscription-history-content {
                width: 100%;
                margin-top: 20px;
            }
            .col-span-4 {
                display: block;
            }
        }
    </style>

    <section class="container mt-16 lg:my-6">
        <!-- Pagination -->
        <div class="dark:text-white bg-neutral-100 dark:bg-neutral-800 flex items-center p-2 gap-3">
            <ul class="flex gap-1 items-center">
                <li>
                    <a class="text-neutral-600 dark:text-white capitalize transition_3 whitespace-nowrap"
                        href="{{ __url('/') }}">{{ localize('home') }}</a>
                </li>
                <svg width="12" height="14" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11 1L1 15" stroke="oklch(70.8% 0 0)" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>

                <li>
                    <a class="text-brand-primary capitalize transition_3 line-clamp-1"
                        href="{{ __url('account/settings') }}">{{ localize('account_settings') }}</a>
                </li>
            </ul>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 my-4 lg:my-10  2xl:gap-16 space-y-4 lg:space-y-0 lg:gap-4">
            <!-- Left Section (Tabs) -->
            {{-- <div class="lg:space-y-1 flex items-center gap-2 lg:block overflow-x-auto pb-2 lg:pb-0">
                <button type="button" data-tab="update_profile" class="tab_item profile_tab profile_tab_active">
                    {{ localize('update_profile') }}
                </button>
                <button type="button" data-tab="delete_account" class="tab_item profile_tab">
                    {{ localize('delete_account') }}
                </button>
                <button type="button" data-tab="my_subscription" class="tab_item profile_tab">
                    {{ localize('My Subscription') }}
                </button>
                <button type="button" data-tab="subscription_plan" class="tab_item profile_tab">
                    {{ localize('Subscription Plan') }}
                </button>
            </div> --}}

            @php
            // Check if the user has a subscription
            $hasSubscription = $user->subscriptions()->exists(); // adjust according to your relation
        @endphp

        <!-- Left Section (Tabs) -->
        <div class="lg:space-y-1 flex items-center gap-2 lg:block overflow-x-auto pb-2 lg:pb-0">
            <button type="button" data-tab="update_profile" 
                class="tab_item profile_tab {{ $hasSubscription ? 'profile_tab_active' : '' }}">
                {{ localize('update_profile') }}
            </button>
            <button type="button" data-tab="delete_account" 
                class="tab_item profile_tab">
                {{ localize('delete_account') }}
            </button>
            <button type="button" data-tab="my_subscription" 
                class="tab_item profile_tab">
                {{ localize('My Subscription') }}
            </button>
            <button type="button" data-tab="subscription_plan" 
                class="tab_item profile_tab {{ !$hasSubscription ? 'profile_tab_active' : '' }}">
                {{ localize('Subscription Plan') }}
            </button>
        </div>


            <!-- Right Tab Content -->
            <div class="col-span-4" style='flex-direction: column;'>
                @if ($errors->any())
                    <div class="mb-4 p-4 rounded-lg bg-red-100 border border-red-400 text-red-700">
                        <strong class="font-bold">{{ localize('Whoops! Something went wrong.') }}</strong>
                        <ul class="mt-2 list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if (session('success'))
                    <div class="mb-4 p-4 rounded-lg bg-green-100 border border-green-400 text-green-700">
                        <strong class="font-bold">{{ localize('success') }}!</strong>
                        <p class="mt-1 text-sm">{{ session('success') }}</p>
                    </div>
                @endif

                <!-- Update Profile -->
                @include('themes.classic.components.home.setting.update-profile')

                <!-- Delete Account -->
                @include('themes.classic.components.home.setting.delete-account')

                <!-- Subscription Plan (Static Content) -->
                <div id="subscription_plan-content" class="hidden">
                    <div class="text-center mb-4">
                        <div class="btn-group mb-4">
                            <button class="btn btn-success">Annual Subscription</button>
                            <button class="btn btn-danger">Bi-Annual Subscription</button>
                            <button class="btn btn-secondary">Quarterly Subscription</button>
                        </div>
                        <h3 class="fw-bold mt-3">Annual Plans</h3>
                    </div>
                            <div class="row text-center">
                            {{-- @foreach ($subscription as $plan)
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
                    </div>
                   
                </div>

                <!-- Subscription History -->
                <div id="my_subscription-content" class="hidden lg:w-1/3 lg:mt-0">
                    <div class="shadow-lg rounded-lg p-6 bg-white">
                        <h3 class="fw-bold mb-4 text-center text-xl">Your Subscription History</h3>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Plan</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                    <th>Amount Paid</th>
                                </tr>
                            </thead>
                            <tbody>
                                    @foreach ($user_subscription as $history)
                                <tr>
                                    <td>{{$history->plan->title}}</td>
                                 <td>{{ \Carbon\Carbon::parse($history->starts_at)->format('j F Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($history->ends_at)->format('j F Y') }}</td>

                                    <td>{{$history->stripe_payment_status}}</td>
                                    <td>{{$history->amount_paid}}</td>
                                </tr>
                                @endforeach
                     
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- @push('custom-js')
        <script>
           document.addEventListener('DOMContentLoaded', function() {
    // Hide all tab content initially
    const allTabContents = document.querySelectorAll('[id$="-content"]');
    allTabContents.forEach(content => content.classList.add('hidden'));

    // Add event listeners to each tab item
    document.querySelectorAll('.tab_item').forEach(tab => {
        tab.addEventListener('click', function () {
            const targetTab = this.getAttribute('data-tab');
            
            // Hide all content sections first
            allTabContents.forEach(content => content.classList.add('hidden'));

            // Check if the target content exists and then show it
            const targetContent = document.getElementById(targetTab + '-content');
                if (targetContent) {
                    targetContent.classList.remove('hidden'); // Show the content div
                } else {
                        console.error(`Content with ID ${targetTab}-content not found`);
                    }
                });
            });
        });
        </script>
    @endpush --}}
    @push('custom-js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hide all tab content initially
    const allTabContents = document.querySelectorAll('[id$="-content"]');
    allTabContents.forEach(content => content.classList.add('hidden'));

    // Add event listeners to each tab item
    document.querySelectorAll('.tab_item').forEach(tab => {
        tab.addEventListener('click', function () {
            const targetTab = this.getAttribute('data-tab');

            // Hide all content sections first
            allTabContents.forEach(content => content.classList.add('hidden'));

            // Show the clicked tab's content
            const targetContent = document.getElementById(targetTab + '-content');
            if (targetContent) {
                targetContent.classList.remove('hidden');
            } else {
                console.error(`Content with ID ${targetTab}-content not found`);
            }
        });
    });

    // ✅ Default tab logic from Blade
    @if(!$user->subscriptionPlan) 
        const defaultTab = document.querySelector('[data-tab="subscription_plan"]');
    @else
        const defaultTab = document.querySelector('[data-tab="profile"]');
    @endif

    if (defaultTab) {
        defaultTab.click(); // Trigger the click so content is shown
    }
});
</script>

@endpush

</x-web-layout>
