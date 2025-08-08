@extends('backend.layouts.app')

@section('title', localize_uc('add_subscription_plan'))

@push('css')
    {{-- Add custom CSS if needed --}}
@endpush

@section('content')
    @include('backend.layouts.common.message')

    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="fs-17 fw-semi-bold mb-0">{{ localize_uc('add_subscription_plan') }}</h6>
            </div>
        </div>

        <div class="card-body">
            <div class="table_customize">
                <form action="{{ route('subscription_plans.store') }}" class="needs-validation" novalidate method="POST">
                    @csrf

                    @include('setting::subscription_plan_form')

                    <div class="row ps-4 pe-4">
                        <div class="col-md-12 mt-3 text-start">
                            <button type="reset" class="btn btn-danger" title="{{ localize('reset') }}">
                                <i class="fa fa-undo-alt"></i>
                            </button>
                            <button type="submit" class="btn btn-success">
                                {{ localize('save') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    {{-- Add custom JS if needed --}}
    <script src="{{ asset('modules/Setting/js/subscription_plan.js') }}"></script>
@endpush
