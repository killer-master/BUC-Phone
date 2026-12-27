@extends('layouts.app')

@section('content')
    <main class="buc-brand-page">
        <div class="buc-brand-page__shell">
            <nav class="buc-brand-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home.page') }}">Home</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Brands</span>
            </nav>

            <header class="buc-brand-heading">
                <div>
                    <span class="buc-brand-heading__eyebrow">BUC catalogue</span>
                    <h1>Brands</h1>
                    <p>Manage the brands customers see across the BUC store.</p>
                </div>
                <button type="button" class="buc-brand-primary-button" data-bs-toggle="modal"
                    data-bs-target="#bucBrandCreateModal">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    Add brand
                </button>
            </header>

            <section class="buc-brand-panel" aria-labelledby="buc-brand-list-title">
                <div class="buc-brand-panel__heading">
                    <div>
                        <span class="buc-brand-panel__label">Inventory</span>
                        <h2 id="buc-brand-list-title">All brands</h2>
                    </div>
                    <span class="buc-brand-count">{{ $brands->count() }} {{ Str::plural('brand', $brands->count()) }}</span>
                </div>

                @if ($brands->isNotEmpty())
                    <div class="buc-brand-table-wrap">
                        <table class="buc-brand-table">
                            <thead>
                                <tr>
                                    <th scope="col">Brand</th>
                                    <th scope="col">Created</th>
                                    <th scope="col">Last updated</th>
                                    <th scope="col" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($brands as $brand)
                                    <tr>
                                        <td class="buc-brand-name">
                                            @if ($brand->logo)
                                                <img src="{{ asset('uploads/brand/' . $brand->logo) }}" alt=""
                                                    class="buc-brand-name__logo">
                                            @else
                                                <span class="buc-brand-name__mark" aria-hidden="true">
                                                    {{ strtoupper(substr($brand->name, 0, 1)) }}
                                                </span>
                                            @endif
                                            <strong>{{ $brand->name }}</strong>
                                        </td>
                                        <td data-label="Created">{{ $brand->created_at->format('M d, Y') }}</td>
                                        <td data-label="Last updated">{{ $brand->updated_at->diffForHumans() }}</td>
                                        <td class="buc-brand-actions-cell">
                                            <div class="buc-brand-actions">
                                                <a href="{{ route('brand.edit', $brand->id) }}"
                                                    class="buc-brand-action" aria-label="Edit {{ $brand->name }}">
                                                    <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                                </a>
                                                <form action="{{ route('brand.destroy', $brand->id) }}"
                                                    method="POST" class="delete-form-category">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="buc-brand-action buc-brand-action--danger"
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
                    <div class="buc-brand-empty">
                        <span class="buc-brand-empty__icon" aria-hidden="true">
                            <i class="fa-solid fa-tags"></i>
                        </span>
                        <h3>No brands yet</h3>
                        <p>Add the first brand to start organizing the BUC catalogue.</p>
                        <button type="button" class="buc-brand-primary-button"
                            data-bs-toggle="modal" data-bs-target="#bucBrandCreateModal">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            Add first brand
                        </button>
                    </div>
                @endif
            </section>
        </div>

        <div class="modal fade buc-brand-modal" id="bucBrandCreateModal" tabindex="-1"
            aria-labelledby="bucBrandCreateTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" enctype="multipart/form-data" action="{{ route('brand.store') }}"
                    class="modal-content buc-brand-modal__content">
                    @csrf
                    <div class="modal-header buc-brand-modal__header">
                        <div>
                            <span class="buc-brand-heading__eyebrow">Catalogue setup</span>
                            <h2 class="modal-title" id="bucBrandCreateTitle">Add a brand</h2>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body buc-brand-modal__body">
                        <div class="buc-brand-field">
                            <label for="bucBrandName">Brand name</label>
                            <input type="text" name="name" id="bucBrandName" value="{{ old('name') }}"
                                placeholder="For example, Apple" required>
                            @error('name')
                                <small class="buc-brand-field__error">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="buc-brand-field">
                            <label for="bucBrandLogo">Brand logo</label>
                            <input type="file" name="logo" id="bucBrandLogo" accept="image/*" required>
                            @error('logo')
                                <small class="buc-brand-field__error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer buc-brand-modal__footer">
                        <button type="button" class="buc-brand-secondary-button" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="buc-brand-primary-button">Save brand</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection
