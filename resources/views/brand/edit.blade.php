@extends('layouts.app')

@section('content')
    <main class="buc-brand-edit-page">
        <div class="buc-brand-edit-page__shell">
            <nav class="buc-brand-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home.page') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('brand.index') }}">Brands</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Edit</span>
            </nav>

            <section class="buc-brand-edit-layout">
                <aside class="buc-brand-edit-preview">
                    <span class="buc-brand-edit-preview__eyebrow">Currently editing</span>
                    <h1>{{ $brand->name }}</h1>
                    <p>Keep this brand consistent throughout the BUC catalogue.</p>
                    <div class="buc-brand-edit-preview__image">
                        @if ($brand->logo)
                            <img src="{{ asset('uploads/brand/' . $brand->logo) }}" alt="{{ $brand->name }}">
                        @else
                            <span aria-hidden="true">{{ strtoupper(substr($brand->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    <a href="{{ route('brand.index') }}" class="buc-brand-edit-preview__back">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        Back to brands
                    </a>
                </aside>

                <div class="buc-brand-edit-form-panel">
                    <span class="buc-brand-heading__eyebrow">Brand management</span>
                    <h2>Edit brand</h2>
                    <p class="buc-brand-edit-form-panel__intro">Update the brand name or replace its logo.</p>

                    <form action="{{ route('brand.update', $brand->id) }}" method="POST"
                        enctype="multipart/form-data" class="buc-brand-edit-form">
                        @csrf
                        @method('PATCH')

                        <div class="buc-brand-field">
                            <label for="bucBrandEditName">Brand name</label>
                            <input type="text" id="bucBrandEditName" name="name"
                                value="{{ old('name', $brand->name) }}" required autofocus>
                            @error('name')
                                <small class="buc-brand-field__error">{{ $message }}</small>
                            @else
                                <small class="buc-brand-field__hint">Use the official brand name.</small>
                            @enderror
                        </div>

                        <div class="buc-brand-field">
                            <label for="bucBrandEditLogo">Replace logo</label>
                            <input type="file" id="bucBrandEditLogo" name="logo" accept="image/*">
                            @error('logo')
                                <small class="buc-brand-field__error">{{ $message }}</small>
                            @else
                                <small class="buc-brand-field__hint">JPEG, PNG, JPG or WEBP. Maximum 1 MB.</small>
                            @enderror
                        </div>

                        <div class="buc-brand-edit-actions">
                            <a href="{{ route('brand.index') }}" class="buc-brand-secondary-button">Cancel</a>
                            <button type="submit" class="buc-brand-primary-button">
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
