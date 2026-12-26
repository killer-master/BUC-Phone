@extends('layouts.app')

@section('content')
    <main class="category-edit-preview">
        <div class="container edit-shell">
            <nav class="edit-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home.page') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="">brand</a>
                <span aria-hidden="true">/</span>
                <a href="">Categories</a>
                <span aria-hidden="true">/</span>
                <span class="current" aria-current="page">Edit</span>
            </nav>

            <section class="edit-layout">
                <aside class="edit-aside">
                    <div>
                        <span class="edit-aside-icon">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                        </span>
                        <h1>Keep your menu organized.</h1>
                        <p>Update a category name to keep your eatery menu clear and easy for guests to browse.</p>
                    </div>
                    <div class="edit-current">
                        <span class="edit-current-label">Currently editing</span>
                        <span class="edit-current-name">{{ $brand->name }}</span>
                    </div>
                    <div class="preview-image-wrapper">
                        <img src="{{ $brand->logo ? asset('uploads/brand/' . $brand->logo) : asset('images/default-brand.jpg') }}"
                            width="200" height="200" alt="{{ $brand->name }}"
                            class="rounded-4 preview-image shadow-sm">
                    </div>
                </aside>

                <div class="edit-form-panel">
                    <div class="edit-form-eyebrow">Menu management</div>
                    <h2 class="edit-form-title">Edit category</h2>
                    <p class="edit-form-copy">Make your change below. The category name will be updated across the menu.</p>

                    <form action="{{ route('brand.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="category-preview-name" class="form-label"> name</label>
                            <input type="text" id="category-preview-name" name="name"
                                value="{{ old('name', $brand->name) }}"
                                class="form-control @error('name') is-invalid @enderror" placeholder="Enter a category name"
                                required autofocus>
                            @error('name')
                                <div class="edit-error" role="alert">{{ $message }}</div>
                            @else
                                <div class="edit-field-hint">Choose a short, recognizable name customers will understand.</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="image" class="form-label premium-label">Replace Image</label>
                            <input type="file" class="form-control premium-input file-input" name="logo"
                                id="logo" aria-describedby="helpId" />

                            @error('logo')
                                <small id="helpId" class="text-danger fw-semibold"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="edit-actions">
                            <a href="{{ route('brand.index') }}" class="edit-cancel">
                                Cancel
                            </a>
                            <button type="submit" class="edit-submit">
                                <i class="fa-solid fa-check" aria-hidden="true"></i>
                                Save changes
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </main>
@endsection
