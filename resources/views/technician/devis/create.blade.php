@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">{{ __('Submit a Quote') }}</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>{{ __('Validation Error') }}</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('technician.devis.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="job_request_id" class="form-label">{{ __('Select Job Request') }}</label>
                            <select class="form-control @error('job_request_id') is-invalid @enderror" id="job_request_id" name="job_request_id" required onchange="updateJobDetails()">
                                <option value="">{{ __('Choose a job request') }}</option>
                                @foreach($jobRequests as $job)
                                    <option value="{{ $job->id }}" data-budget-min="{{ $job->budget_min }}" data-budget-max="{{ $job->budget_max }}" data-urgency="{{ $job->urgency }}">
                                        {{ $job->title }} - ${{ number_format($job->budget_min, 2) }}-${{ number_format($job->budget_max, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('job_request_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="alert alert-info" id="jobDetails" style="display: none;">
                            <strong>{{ __('Budget Range') }}:</strong> <span id="budgetRange"></span><br>
                            <strong>{{ __('Urgency') }}:</strong> <span id="urgencyLevel"></span>
                        </div>

                        <div class="mb-3">
                            <label for="scope_of_work" class="form-label">{{ __('Scope of Work') }}</label>
                            <textarea class="form-control @error('scope_of_work') is-invalid @enderror" id="scope_of_work" name="scope_of_work" rows="4" required>{{ old('scope_of_work') }}</textarea>
                            <small class="text-muted">{{ __('Describe what you will do for this job') }}</small>
                            @error('scope_of_work') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="estimated_duration_hours" class="form-label">{{ __('Estimated Duration (hours)') }}</label>
                            <input type="number" class="form-control @error('estimated_duration_hours') is-invalid @enderror" id="estimated_duration_hours" name="estimated_duration_hours" value="{{ old('estimated_duration_hours') }}" step="0.5" required>
                            @error('estimated_duration_hours') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="special_conditions" class="form-label">{{ __('Special Conditions (if any)') }}</label>
                            <textarea class="form-control @error('special_conditions') is-invalid @enderror" id="special_conditions" name="special_conditions" rows="2">{{ old('special_conditions') }}</textarea>
                            <small class="text-muted">{{ __('e.g., equipment rental needed, special materials required') }}</small>
                            @error('special_conditions') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="card mb-3 bg-light">
                            <div class="card-header">
                                <h6 class="mb-0">{{ __('Cost Breakdown') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="labor_cost" class="form-label">{{ __('Labor Cost ($)') }}</label>
                                    <input type="number" class="form-control" id="labor_cost" value="0" step="0.01" onchange="calculateTotal()">
                                </div>

                                <div class="mb-3">
                                    <label for="materials_cost" class="form-label">{{ __('Materials Cost ($)') }}</label>
                                    <input type="number" class="form-control" id="materials_cost" value="0" step="0.01" onchange="calculateTotal()">
                                </div>

                                <div class="mb-3">
                                    <label for="other_cost" class="form-label">{{ __('Other Costs ($)') }}</label>
                                    <input type="number" class="form-control" id="other_cost" value="0" step="0.01" onchange="calculateTotal()">
                                </div>

                                <input type="hidden" id="cost_breakdown" name="cost_breakdown">

                                <div class="alert alert-primary">
                                    <strong>{{ __('Total Amount') }}:</strong> $<span id="totalAmount">0.00</span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="total_amount" class="form-label">{{ __('Total Quote Amount ($)') }}</label>
                            <input type="number" class="form-control @error('total_amount') is-invalid @enderror" id="total_amount" name="total_amount" value="{{ old('total_amount') }}" step="0.01" required readonly>
                            @error('total_amount') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">{{ __('Additional Notes') }}</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                            @error('notes') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">{{ __('Submit Quote') }}</button>
                            <a href="{{ route('technician.dashboard') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateJobDetails() {
    const select = document.getElementById('job_request_id');
    const option = select.options[select.selectedIndex];
    
    if (option.value) {
        const budgetMin = option.dataset.budgetMin;
        const budgetMax = option.dataset.budgetMax;
        const urgency = option.dataset.urgency;
        
        document.getElementById('budgetRange').textContent = `$${parseFloat(budgetMin).toFixed(2)} - $${parseFloat(budgetMax).toFixed(2)}`;
        document.getElementById('urgencyLevel').textContent = urgency.charAt(0).toUpperCase() + urgency.slice(1);
        document.getElementById('jobDetails').style.display = 'block';
    } else {
        document.getElementById('jobDetails').style.display = 'none';
    }
}

function calculateTotal() {
    const labor = parseFloat(document.getElementById('labor_cost').value) || 0;
    const materials = parseFloat(document.getElementById('materials_cost').value) || 0;
    const other = parseFloat(document.getElementById('other_cost').value) || 0;
    
    const total = labor + materials + other;
    
    document.getElementById('totalAmount').textContent = total.toFixed(2);
    document.getElementById('total_amount').value = total.toFixed(2);
    
    // Update hidden cost breakdown JSON
    const breakdown = {
        labor: labor,
        materials: materials,
        other: other
    };
    document.getElementById('cost_breakdown').value = JSON.stringify(breakdown);
}
</script>
@endsection
