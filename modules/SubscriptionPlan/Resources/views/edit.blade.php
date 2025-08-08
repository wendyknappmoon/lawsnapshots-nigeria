@extends('backend.layouts.app')

@section('title', ucwords(localize('edit_subscription_plan')))

@push('css')
    <link href="{{ asset('backend/assets/plugins/Bootstrap-5-Tag-Input/tagsinput.css') }}" rel="stylesheet">
@endpush

@section('content')
    @include('backend.layouts.common.validation')
    @include('backend.layouts.common.message')

    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="fs-17 fw-semi-bold mb-0">{{ ucwords(localize('edit_subscription_plan')) }}</h6>
            </div>
        </div>

        <div class="card-body">
            <div class="table_customize">
                <form action="{{ route('subscriptionplan.update', $plan->id) }}" method="POST" enctype="multipart/form-data" id="subscriptionPlanForm">
                    @csrf
                    @method('PUT')

                    {{-- Reusable form partial --}}
                    @include('subscriptionplan::form', ['plan' => $plan])

                    <div class="col-md-12 mt-3">
                        <div class="card-footer form-footer text-start">
                            <button type="submit" class="btn btn-primary me-2">{{ localize('Update') }}</button>
                            <a href="{{ route('subscriptionplan.index') }}" class="btn btn-secondary">{{ localize('Cancel') }}</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('backend/assets/plugins/Bootstrap-5-Tag-Input/tagsinput.js') }}"></script>
@endpush
