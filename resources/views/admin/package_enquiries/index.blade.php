@extends('admin.layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <div class="fw-bold fs-3">Package Enquiries</div>
        <div class="text-muted small">Frontend package detail enquiries saved in database.</div>
    </div>
    <a class="btn btn-outline-dark" href="{{ route('admin.packages.index') }}">
        <i class="bi bi-arrow-left me-1"></i> Back to Packages
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success rounded-4">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Traveller</th>
                    <th>Package</th>
                    <th>Travel Date</th>
                    <th>Travellers</th>
                    <th>Phone</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $enquiry)
                    <tr>
                        <td>{{ $enquiry->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $enquiry->full_name }}</div>
                            <div class="small text-muted">{{ $enquiry->email }}</div>
                            <div class="small text-muted">{{ $enquiry->message }}</div>
                        </td>
                        <td>{{ $enquiry->package->title ?? '-' }}</td>
                        <td>{{ optional($enquiry->travel_date)->format('d M Y') }}</td>
                        <td>{{ $enquiry->traveller_count }}</td>
                        <td>{{ trim(($enquiry->country_code ?? '').' '.$enquiry->phone) }}</td>
                        <td>{{ $enquiry->created_at?->format('d M Y, h:i A') }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.package-enquiries.destroy', $enquiry->id) }}" onsubmit="return confirm('Delete this enquiry?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">No enquiries received yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($items, 'links'))
    <div class="mt-4">{{ $items->links() }}</div>
@endif
@endsection