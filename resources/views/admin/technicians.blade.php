@extends('admin.dashboard')

@section('content')
<div class="data-table">
    <h5>Manage Technicians</h5>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Name</th><th>Email</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($technicians as $tech)
                <tr><td>{{ $tech->name }}</td><td>{{ $tech->email }}</td>
                <td>@if($tech->is_verified) <span class="status-badge status-approved">Verified</span> @else <span class="status-badge status-pending">Pending</span> @endif</td>
                <td><a href="{{ route('admin.technicians.view', $tech->id) }}" class="btn btn-sm btn-primary btn-view">View</a></td>
                </tr>@endforeach
            </tbody>
        </table>
    </div>
    {{ $technicians->links() }}
</div>
@endsection