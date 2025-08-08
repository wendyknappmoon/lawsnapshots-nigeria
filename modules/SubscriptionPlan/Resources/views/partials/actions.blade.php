<a href="{{ route('subscriptionplan.edit', $plan->id) }}" class="btn btn-success-soft btn-sm me-1">
    <i class="fas fa-edit"></i>
</a>
<button type="button"
        class="btn btn-danger-soft btn-sm mt-sm-1 mt-lg-0 delete-confirm-data-table"
        data-route="{{ route('subscriptionplan.destroy', $plan->id) }}"
        data-csrf="{{ csrf_token() }}">
    <i class="fas fa-trash-alt"></i>
</button>


