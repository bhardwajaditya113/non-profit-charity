@extends('admin.layouts.app')

@section('main_content')
<div class="main-content">
    <section class="section">
        <div class="section-header justify-content-between">
            <h1>Fundraiser Categories</h1>
            <div class="ml-auto">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addCategoryModal">
                    <i class="fas fa-plus"></i> Add Category
                </button>
            </div>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Icon</th>
                                            <th>Name</th>
                                            <th>Slug</th>
                                            <th>Description</th>
                                            <th>Fundraisers</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($categories as $category)
                                        <tr>
                                            <td>{{ $category->id }}</td>
                                            <td><i class="fas {{ $category->icon }} fa-2x"></i></td>
                                            <td><strong>{{ $category->name }}</strong></td>
                                            <td><code>{{ $category->slug }}</code></td>
                                            <td>{{ Str::limit($category->description, 60) }}</td>
                                            <td>{{ $category->fundraisers_count ?? 0 }}</td>
                                            <td>
                                                @if($category->is_active)
                                                <span class="badge badge-success">Active</span>
                                                @else
                                                <span class="badge badge-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="text-nowrap">
                                                <button type="button" class="btn btn-primary btn-sm" 
                                                        data-toggle="modal" 
                                                        data-target="#editCategoryModal{{ $category->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="{{ route('admin.fundraiser.category.toggle', $category->id) }}" 
                                                   class="btn btn-warning btn-sm" 
                                                   title="Toggle Status">
                                                    <i class="fas fa-toggle-{{ $category->is_active ? 'on' : 'off' }}"></i>
                                                </a>
                                                <a href="{{ route('admin.fundraiser.category.delete', $category->id) }}" 
                                                   class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Delete this category? All fundraisers will be uncategorized.');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>

                                        <!-- Edit Category Modal -->
                                        <div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1" role="dialog">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Category</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <form method="POST" action="{{ route('admin.fundraiser.category.update', $category->id) }}">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label>Name *</label>
                                                                <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Slug *</label>
                                                                <input type="text" name="slug" class="form-control" value="{{ $category->slug }}" required>
                                                                <small class="form-text text-muted">URL-friendly name (e.g., medical-emergency)</small>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Description</label>
                                                                <textarea name="description" class="form-control" rows="3">{{ $category->description }}</textarea>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Icon (Font Awesome)</label>
                                                                <input type="text" name="icon" class="form-control" value="{{ $category->icon }}" placeholder="fa-heart">
                                                                <small class="form-text text-muted">
                                                                    Browse icons: <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a>
                                                                </small>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Status</label>
                                                                <select name="is_active" class="form-control">
                                                                    <option value="1" {{ $category->is_active ? 'selected' : '' }}>Active</option>
                                                                    <option value="0" {{ !$category->is_active ? 'selected' : '' }}>Inactive</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Update Category</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        @empty
                                        <tr>
                                            <td colspan="8" class="text-center">No categories found</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.fundraiser.category.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Slug *</label>
                        <input type="text" name="slug" class="form-control" required>
                        <small class="form-text text-muted">URL-friendly name (e.g., medical-emergency)</small>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Icon (Font Awesome)</label>
                        <input type="text" name="icon" class="form-control" placeholder="fa-heart">
                        <small class="form-text text-muted">
                            Browse icons: <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a>
                        </small>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="is_active" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
