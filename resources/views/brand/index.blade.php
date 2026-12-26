@extends('layouts.app')

@section('content')
    <main class="category-preview">
        <div class="container category-preview-shell">
            <nav class="category-preview-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home.page') }}">Home</a>
                <span aria-hidden="true">/</span>
                {{-- <a href="{{ route('eatery.index') }}">Eatery</a> --}}
                <span aria-hidden="true">/</span>
                <span class="current" aria-current="page">Categories</span>
            </nav>

            <header class="category-preview-header">
                <div>
                    <div class="category-preview-eyebrow">Menu organization</div>
                    <h1 class="category-preview-title">Eatery categories</h1>
                    <p class="category-preview-description">Organize the menu so guests can find what they’re craving.</p>
                </div>
                <button type="button" class="btn category-preview-add" data-bs-toggle="modal"
                    data-bs-target="#categoryPreviewCreateModal">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    Add category
                </button>
            </header>

            <section class="category-preview-panel" aria-labelledby="category-preview-list-title">
                <div class="category-preview-panel-heading">
                    <h2 id="category-preview-list-title">All brands</h2>
                    {{-- <span class="category-preview-count">{{ $categories->count() }} {{ Str::plural('category', $categories->count()) }}</span> --}}
                </div>

                @if ($brands->isNotEmpty())
                    <div class="category-preview-table-wrap">
                        <table class="category-preview-table">
                            <thead>
                                <tr>
                                    <th scope="col">Category</th>
                                    <th scope="col">Created</th>
                                    <th scope="col">Last updated</th>
                                    <th scope="col" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($brands as $brand)
                                    <tr>
                                        <td class="category-preview-name">
                                            <span class="category-preview-name-icon">
                                                <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                                            </span>
                                            <span>{{ $brand->name }}</span>
                                        </td>
                                        <td data-label="Created">{{ $brand->created_at->format('M d, Y') }}</td>
                                        <td data-label="Last updated">{{ $brand->updated_at->diffForHumans() }}</td>
                                        <td class="category-preview-actions-cell">
                                            <div class="category-preview-actions">
                                                <a href="{{ route('brand.edit', $brand->id) }}"
                                                    class="category-preview-icon-button"
                                                    aria-label="Edit {{ $brand->name }}">
                                                    <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                                </a>
                                                <form action="{{ route('brand.destroy', $brand->id) }}"
                                                    method="POST" class="delete-form-category">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="category-preview-icon-button danger"
                                                        aria-label="Delete {{ $brand->name }}">
                                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="category-preview-empty">
                        <span class="category-preview-empty-icon">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                        </span>
                        <h3>No categories yet</h3>
                        <p>Create your first category to start organizing the eatery menu.</p>
                        <button type="button" class="btn category-preview-add"
                            data-bs-toggle="modal" data-bs-target="#categoryPreviewCreateModal">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            Add your first category
                        </button>
                    </div>
                @endif
            </section>
        </div>

        <div class="modal fade category-preview-modal" id="categoryPreviewCreateModal" tabindex="-1"
            aria-labelledby="categoryPreviewCreateTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" enctype="multipart/form-data" action="{{ route('brand.store') }}" class="modal-content">
                    @csrf
                    <div class="modal-header border-0">
                        <div>
                            <div class="category-preview-eyebrow">Menu setup</div>
                            <h2 class="modal-title fs-5 fw-bold mt-1" id="categoryPreviewCreateTitle">Add a brand</h2>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pt-0">
                        <label for="categoryPreviewName" class="form-label fw-semibold">Brand name</label>
                        <input type="text" name="name" id="categoryPreviewName"
                            value="{{ old('name') }}" class="form-control"
                            placeholder="For example, Main dishes" required>
                        @error('name')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="modal-body pt-0">
                        <label for="categoryPreviewName" class="form-label fw-semibold">Brand logo</label>
                        <input type="file" name="logo" id="categoryPreviewName"
                            value="{{ old('logo') }}" class="form-control" required>
                        @error('logo')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn category-preview-add">Save category</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection