@extends('admin.layouts.app')

@section('content')

<div class="container py-4">
    <h3>Offers</h3>

    <a href="{{ route('admin.offers.create') }}" class="btn btn-primary mb-3">
        + Add Offer
    </a>

    <table class="table table-bordered">
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        @foreach($offers as $o)
        <tr>
            <td><img src="{{ asset('storage/'.$o->image) }}" width="80"></td>
            <td>{{ $o->title }}</td>
            <td>{{ $o->start_date }} → {{ $o->end_date }}</td>
            <td>
                {!! $o->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Off</span>' !!}
            </td>
            <td>
                <a href="{{ route('admin.offers.edit',$o->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('admin.offers.destroy',$o->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>
</div>

@endsection