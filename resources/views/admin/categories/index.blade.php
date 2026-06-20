@extends('layouts.admin')
@section('page-title', 'Manage Categories')
@section('content')

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<div class="row g-4">

  {{-- ADD CATEGORY FORM --}}
  <div class="col-md-4">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-dark text-white"><strong>➕ Add New Category</strong></div>
      <div class="card-body">
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="mb-3">
            <label class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Women Clothes" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Category Image</label>
            <input type="file" name="image" class="form-control" accept="image/*"
                   onchange="previewImg(this, 'addPreview')">
            <small class="text-muted">JPG, PNG, WEBP — recommended 600×400px</small>
            <img id="addPreview" src="#" class="mt-2 rounded d-none border w-100"
                 style="max-height:120px; object-fit:cover;">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>

          <button type="submit" class="btn btn-dark w-100">Add Category</button>
        </form>
      </div>
    </div>
  </div>

  {{-- CATEGORIES TABLE --}}
  <div class="col-md-8">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-dark text-white">
        <strong>All Categories ({{ $categories->count() }})</strong>
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
          <thead class="table-secondary">
            <tr>
              <th>ID</th>
              <th>Image</th>
              <th>Name</th>
              <th>Slug</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($categories as $cat)
            <tr>
              <td>{{ $cat->id }}</td>
              <td>
                @if($cat->image)
                  <img src="{{ asset($cat->image) }}" alt="{{ $cat->name }}"
                       style="width:55px; height:40px; object-fit:cover; border-radius:6px; border:1px solid #ddd;">
                @else
                  <div style="width:55px; height:40px; background:#f0f0f0; border-radius:6px;
                              display:flex; align-items:center; justify-content:center; font-size:18px;">
                    🖼️
                  </div>
                @endif
              </td>
              <td class="fw-semibold">{{ $cat->name }}</td>
              <td><small class="text-muted">{{ $cat->slug }}</small></td>
              <td>
                <span class="badge bg-{{ $cat->is_active ? 'success' : 'secondary' }}">
                  {{ $cat->is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td>
                <button type="button" class="btn btn-sm btn-outline-primary me-1"
                  onclick="openEdit({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ $cat->is_active ? 'active' : 'inactive' }}', '{{ $cat->image ? asset($cat->image) : '' }}')">
                  ✏️ Edit
                </button>
                <form action="{{ route('admin.categories.delete', $cat->id) }}" method="POST" class="d-inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger"
                          onclick="return confirm('Delete {{ $cat->name }}?')">🗑️</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title">✏️ Edit Category</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="editForm" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
            <input type="text" name="name" id="editName" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Category Image</label>
            <div id="currentImgWrap" class="mb-2 d-none">
              <small class="text-muted d-block mb-1">Current Image:</small>
              <img id="currentImg" src="" alt="Current"
                   style="height:80px; object-fit:cover; border-radius:6px; border:1px solid #ddd;">
            </div>
            <input type="file" name="image" class="form-control" accept="image/*"
                   onchange="previewImg(this, 'editPreview')">
            <small class="text-muted">Upload new image to replace current one</small>
            <img id="editPreview" src="#" class="mt-2 rounded d-none border w-100"
                 style="max-height:120px; object-fit:cover;">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" id="editStatus" class="form-select">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-dark">💾 Update Category</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
function previewImg(input, previewId) {
  const preview = document.getElementById(previewId);
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      preview.src = e.target.result;
      preview.classList.remove('d-none');
    };
    reader.readAsDataURL(input.files[0]);
  }
}

function openEdit(id, name, status, imageUrl) {
  document.getElementById('editForm').action = '/admin/categories/' + id;
  document.getElementById('editName').value  = name;
  document.getElementById('editStatus').value = status;

  const wrap = document.getElementById('currentImgWrap');
  const img  = document.getElementById('currentImg');
  if (imageUrl) {
    img.src = imageUrl;
    wrap.classList.remove('d-none');
  } else {
    wrap.classList.add('d-none');
  }

  // Reset new preview
  const editPreview = document.getElementById('editPreview');
  editPreview.src = '#';
  editPreview.classList.add('d-none');

  new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endpush