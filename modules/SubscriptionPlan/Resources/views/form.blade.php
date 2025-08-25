<div class="row ps-4 pe-4">
    <div class="col-md-12 mt-3">
        <div class="row">

            {{-- Plan Title --}}
            <div class="col-md-6">
                <div class="form-group">
                    <label for="title" class="col-form-label fw-semibold">
                        {{ localize('plan_title') }} <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="title" id="title" class="form-control" required
                        value="{{ old('title', $plan->title ?? '') }}">
                </div>
            </div>

            {{-- Price --}}
            <div class="col-md-6">
                <div class="form-group">
                    <label for="price" class="col-form-label fw-semibold">
                        {{ localize('price_usd') }} <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="price" id="price" class="form-control" required
                        value="{{ old('price', $plan->price ?? '') }}">
                </div>
            </div>

            {{-- Duration --}}
            <div class="col-md-6 mt-3">
                <div class="form-group">
                    <label for="plan_type" class="col-form-label fw-semibold">
                        {{ localize('Plan Type') }} <span class="text-danger">*</span>
                    </label>
                    <select name="plan_type" id="plan_type" class="form-control" required>
                        @php $selectedDuration = old('plan_type', $plan->plan_type ?? ''); @endphp
                        <option value="free" {{ $selectedPlan_type == 'free' ? 'selected' : '' }}>{{ localize('Free') }}</option>
                        <option value="paid" {{ $selectedPlan_type == 'paid' ? 'selected' : '' }}>{{ localize('Paid') }}</option>
                        
                    </select>
                </div>
            </div>

            <div class="col-md-6 mt-3">
                <div class="form-group">
                    <label for="duration" class="col-form-label fw-semibold">
                        {{ localize('duration') }} <span class="text-danger">*</span>
                    </label>
                    <select name="duration" id="duration" class="form-control" required>
                        @php $selectedDuration = old('duration', $plan->duration_days ?? ''); @endphp
                        <option value="annual" {{ $selectedDuration == 'weekly' ? 'selected' : '' }}>{{ localize('Anually') }}</option>
                        <option value="bi-annual" {{ $selectedDuration == 'monthly' ? 'selected' : '' }}>{{ localize('Bi-annual') }}</option>
                        <option value="quaterly" {{ $selectedDuration == 'yearly' ? 'selected' : '' }}>{{ localize('Quaterly') }}</option>
                    </select>
                </div>
            </div>


            {{-- Digest Frequency --}}
            <div class="col-md-6 mt-3">
                <div class="form-group">
                    <label for="digest_frequency" class="col-form-label fw-semibold">
                        {{ localize('digest_frequency') }}
                    </label>
                    <select name="digest_frequency" id="digest_frequency" class="form-control">
                        @php $selectedFreq = old('digest_frequency', $plan->frequency ?? ''); @endphp
                        <option value="daily" {{ $selectedFreq == 'daily' ? 'selected' : '' }}>{{ localize('Daily') }}</option>
                        <option value="weekly" {{ $selectedFreq == 'weekly' ? 'selected' : '' }}>{{ localize('Weekly') }}</option>
                        <option value="monthly" {{ $selectedFreq == 'monthly' ? 'selected' : '' }}>{{ localize('Monthly') }}</option>
                    </select>
                </div>
            </div>

            

            {{-- Max News Per Digest --}}
            <div class="col-md-6 mt-3">
                <div class="form-group">
                    <label for="max_news_per_digest" class="col-form-label fw-semibold">
                        {{ localize('max_news_per_digest') }}
                    </label>
                    <input type="number" name="max_news_per_digest" id="max_news_per_digest" class="form-control"
                        value="{{ old('max_news_per_digest', $plan->number_of_news ?? '') }}">
                </div>
            </div>

            {{-- Allow Social Sharing --}}
            {{-- <div class="col-md-6 mt-5">
                <label class="fw-bold">{{ localize('allow_social_sharing') }}</label><br>
                @php $socialSharing = old('allow_social_sharing', $plan->allow_social_sharing ?? 1); @endphp
                <div class="form-check form-check-inline">
                    <input type="radio" name="allow_social_sharing" value="1" class="form-check-input"
                        {{ $socialSharing == 1 ? 'checked' : '' }}>
                    <label class="form-check-label">{{ localize('yes') }}</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" name="allow_social_sharing" value="0" class="form-check-input"
                        {{ $socialSharing == 0 ? 'checked' : '' }}>
                    <label class="form-check-label">{{ localize('no') }}</label>
                </div>
            </div> --}}

            {{-- Enable Auto Renewal --}}
            {{-- <div class="col-md-6 mt-3">
                <label class="fw-bold">{{ localize('enable_auto_renewal') }}</label><br>
                @php $autoRenewal = old('auto_renewal', $plan->auto_renewal ?? 0); @endphp
                <div class="form-check form-check-inline">
                    <input type="radio" name="auto_renewal" value="1" class="form-check-input"
                        {{ $autoRenewal == 1 ? 'checked' : '' }}>
                    <label class="form-check-label">{{ localize('yes') }}</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" name="auto_renewal" value="0" class="form-check-input"
                        {{ $autoRenewal == 0 ? 'checked' : '' }}>
                    <label class="form-check-label">{{ localize('no') }}</label>
                </div>
            </div> --}}
            <div class="col-md-12 mt-3">
            <div class="row form-group">
                <div class="col-sm-12 col-md-12 col-xl-12">

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label for="desciption" class="col-form-label fw-semibold m-0">
                            {{ localize_uc('Description') }} <span class="text-danger">*</span>
                        </label>
                    </div>

                    <textarea name="description" id="description" class="form-control"
                        placeholder="{{ localize_uc('enter_description') }}"
                        rows="10" cols="80" required>{{ old('description', $plan->description ?? null) }}</textarea>

                    <div class="invalid-feedback error text-danger m-2">
                        @error('description')
                        {{ $message }}
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        </div>
    </div>
</div>
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        CKEDITOR.replace('description', {
            filebrowserUploadUrl: '/your/upload/route',
            filebrowserUploadMethod: 'form',
        });
    });
</script>

<script>
    const typeSelect = document.getElementById('plan_type');
    const priceInput = document.getElementById('price');

    function handlePlanType() {
        if (typeSelect.value === 'free') {
            priceInput.value = "0.00";
            priceInput.readOnly = true; // lock field
        } else {
            priceInput.readOnly = false;
            priceInput.value = ""; // clear so admin can enter
        }
    }

    typeSelect.addEventListener('change', handlePlanType);
    // Run on page load too
    handlePlanType();
</script>



