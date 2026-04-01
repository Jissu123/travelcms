@php $isEdit = isset($item); @endphp
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<link href="https://unpkg.com/cropperjs/dist/cropper.min.css" rel="stylesheet"/>
<script src="https://unpkg.com/cropperjs"></script>
<div class="card border-0 shadow-sm rounded-4">
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-4">
        <label class="form-label">Label *</label>
        <input class="form-control" name="label" value="{{ old('label', $item->label ?? '') }}" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Icon Class</label>
        <input class="form-control" name="icon_class" value="{{ old('icon_class', $item->icon_class ?? 'bi-circle') }}" placeholder="bi-house">
      </div>

      <div class="col-md-4">
        <label class="form-label">Link Type *</label>
        @php $linkType = old('link_type', $item->link_type ?? 'route'); @endphp
        <select class="form-select" name="link_type" id="linkTypeSelect" required>
          <option value="route" @selected($linkType === 'route')>Route</option>
          <option value="url" @selected($linkType === 'url')>External URL</option>
          <option value="page" @selected($linkType === 'page')>Page Create</option>
        </select>
      </div>

      <div class="col-md-4 route-fields">
        <label class="form-label">Route Name</label>
        <input class="form-control" name="route_name" value="{{ old('route_name', $item->route_name ?? '') }}" placeholder="home, packages.index">
      </div>

      <div class="col-md-4 url-fields">
        <label class="form-label">External URL</label>
        <input class="form-control" name="url" value="{{ old('url', $item->url ?? '') }}" placeholder="https://example.com">
      </div>

      <div class="col-md-4 page-fields">
        <label class="form-label">Page Title</label>
        <input class="form-control" name="page_title" value="{{ old('page_title', $item->page_title ?? '') }}" placeholder="About Us">
      </div>

      <div class="col-md-4 page-fields">
        <label class="form-label">Page Slug</label>
        <input class="form-control" name="page_slug" value="{{ old('page_slug', $item->page_slug ?? '') }}" placeholder="about-us">
      </div>

      <div class="col-md-4">
        <label class="form-label">Badge Text</label>
        <input class="form-control" name="badge_text" value="{{ old('badge_text', $item->badge_text ?? '') }}" placeholder="NEW">
      </div>

      <div class="col-md-2">
        <label class="form-label">Badge Color</label>
        @php $v = old('badge_variant', $item->badge_variant ?? 'success'); @endphp
        <select class="form-select" name="badge_variant">
          @foreach(['success','warning','info','primary','danger','secondary','dark'] as $x)
            <option value="{{ $x }}" @selected($v == $x)>{{ $x }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-2">
        <label class="form-label">Sort Order</label>
        <input type="number" class="form-control" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
      </div>

      <div class="col-md-2 d-flex align-items-end">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))>
          <label class="form-check-label">Active</label>
        </div>
      </div>

      <div class="col-md-2 d-flex align-items-end">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="open_new_tab" value="1" @checked(old('open_new_tab', $item->open_new_tab ?? false))>
          <label class="form-check-label">New Tab</label>
        </div>
      </div>

      <div class="col-md-2 d-flex align-items-end">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="show_in_header" value="1" @checked(old('show_in_header', $item->show_in_header ?? true))>
          <label class="form-check-label">Show in Header</label>
        </div>
      </div>

      <div class="col-md-2 d-flex align-items-end">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="show_in_footer" id="showInFooter" value="1" @checked(old('show_in_footer', $item->show_in_footer ?? false))>
          <label class="form-check-label">Show in Footer</label>
        </div>
      </div>

      <div class="col-md-4 footer-group-wrap">
        <label class="form-label">Footer Group</label>
        @php $fg = old('footer_group', $item->footer_group ?? 'explore'); @endphp
        <select class="form-select" name="footer_group">
          <option value="">Select Group</option>
          <option value="explore" @selected($fg === 'explore')>Explore</option>
          <option value="destinations" @selected($fg === 'destinations')>Destinations</option>
          <option value="legal" @selected($fg === 'legal')>Legal</option>
        </select>
      </div>

      <div class="col-12 page-fields">
        <label class="form-label">Page Content</label>
        <textarea id="editor" class="form-control" name="page_content" rows="8">
            {{ old('page_content', $item->page_content ?? '') }}
        </textarea>
    </div>

    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
      <a class="btn btn-outline-secondary" href="{{ route('admin.nav-items.index') }}">Back</a>
      <button class="btn btn-primary">Save</button>
    </div>
  </div>
</div>
<!-- MEDIA MODAL -->
<div class="modal fade" id="mediaModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5>Media Library</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <input type="file" id="mediaUpload" class="form-control mb-3">

        <div id="mediaGrid" class="row g-2"></div>

      </div>

    </div>
  </div>
</div>

<script>
ClassicEditor
.create(document.querySelector('#editor'), {

    ckfinder: {
        uploadUrl: "{{ route('upload.image') }}?_token={{ csrf_token() }}"
    },

    toolbar: [
        'heading',
        '|',
        'bold', 'italic', 'underline',
        'fontColor', 'fontBackgroundColor',
        '|',
        'bulletedList', 'numberedList',
        '|',
        'link', 'insertTable', 'imageUpload',
        '|',
        'undo', 'redo'
    ]
})
.catch(error => {
    console.error(error);
});
</script>

@push('scripts')

<script>
(function () {
    const typeSelect = document.getElementById('linkTypeSelect');
    const footerSwitch = document.getElementById('showInFooter');

    function toggleBlocks() {
        const type = typeSelect ? typeSelect.value : 'route';

        document.querySelectorAll('.route-fields').forEach(el => {
            el.style.display = type === 'route' ? '' : 'none';
        });

        document.querySelectorAll('.url-fields').forEach(el => {
            el.style.display = type === 'url' ? '' : 'none';
        });

        document.querySelectorAll('.page-fields').forEach(el => {
            el.style.display = type === 'page' ? '' : 'none';
        });

        document.querySelectorAll('.footer-group-wrap').forEach(el => {
            el.style.display = footerSwitch && footerSwitch.checked ? '' : 'none';
        });
    }

    if (typeSelect) typeSelect.addEventListener('change', toggleBlocks);
    if (footerSwitch) footerSwitch.addEventListener('change', toggleBlocks);

    toggleBlocks();
})();
</script>
@endpush