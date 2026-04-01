@extends('admin.layouts.app')
@section('content')

<div class="container py-4">
    <h3>Home Page Sections</h3>

    <div class="card mt-3">
        <div class="card-body">
            @foreach($sections as $section)
                <div class="mb-3">
                    <strong>{{ $section->key }}</strong> - {{ $section->title }}
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="fw-bold fs-4 mb-2">Homepage Content Manager</div>
<div class="text-muted mb-3">Section visibility + headings (kicker/title/subtitle)</div>

<form method="POST" action="{{ route('admin.settings.home.update') }}">
  @csrf

  <div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Key</th>
            <th>Kicker</th>
            <th>Title</th>
            <th>Subtitle</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($sections as $s)
            <tr>
              <td class="text-muted">{{ $s->key }}</td>
              <td><input class="form-control" name="sections[{{ $s->id }}][kicker]" value="{{ $s->kicker }}"></td>
              <td><input class="form-control" name="sections[{{ $s->id }}][title]" value="{{ $s->title }}"></td>
              <td><input class="form-control" name="sections[{{ $s->id }}][subtitle]" value="{{ $s->subtitle }}"></td>
              <td style="width:140px;">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="sections[{{ $s->id }}][is_active]" @checked($s->is_active)>
                  <label class="form-check-label">{{ $s->is_active ? 'ON' : 'OFF' }}</label>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3 d-grid d-md-flex justify-content-md-end">
    <button class="btn btn-primary btn-lg">Save</button>
  </div>
</form>

@endsection
