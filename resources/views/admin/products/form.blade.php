@extends('layouts.admin')

@php
    $editing = $product->exists;
    $selectedTags = collect(old('tags', $product->tags ?? []))->all();
@endphp

@section('title', $editing ? __('admin.products.edit_title', ['name' => $product->name]) : __('admin.products.create_title'))

@section('content')
    <div class="admin-container">
        <div class="admin-page-head">
            <div>
                <h1>{{ $editing ? __('admin.products.edit_title', ['name' => $product->name]) : __('admin.products.create_title') }}</h1>
                <p>{{ $editing ? $product->slug : __('admin.dashboard.subtitle') }}</p>
            </div>
            <a class="admin-button admin-button-ghost" href="{{ route('admin.products.index') }}">
                ← {{ __('admin.products.back') }}
            </a>
        </div>

        @if ($errors->any())
            <div class="admin-flash" style="border-color: #f0c4bd; background: #fdf1ef; color: #b03a2e; margin-bottom: 1.2rem;" role="alert">
                <ul style="margin: 0; padding-inline-start: 1.1rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="admin-form" method="POST"
              action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div class="admin-card admin-panel">
                <h2>{{ __('admin.products.name') }}</h2>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="name">{{ __('admin.products.name') }}</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required>
                        @error('name') <p class="admin-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="admin-field">
                        <label for="slug">{{ __('admin.products.slug') }}</label>
                        <input id="slug" type="text" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="shelly-1pm-gen4">
                        @error('slug') <p class="admin-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="admin-field">
                        <label for="category">{{ __('admin.products.category') }}</label>
                        <select id="category" name="category" required>
                            @foreach ($categories as $key => $category)
                                <option value="{{ $key }}" @selected(old('category', $product->category) === $key)>
                                    {{ __('site.products.categories.'.$key) }}
                                </option>
                            @endforeach
                        </select>
                        @error('category') <p class="admin-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="admin-field">
                        <label for="sku">{{ __('admin.products.sku') }}</label>
                        <input id="sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}">
                        @error('sku') <p class="admin-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="admin-field">
                        <label for="price">{{ __('admin.products.price') }}</label>
                        <input id="price" type="number" name="price" min="0" step="1" value="{{ old('price', $product->price) }}" required>
                        @error('price') <p class="admin-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="admin-field">
                        <label for="sort_order">{{ __('admin.products.sort_order') }}</label>
                        <input id="sort_order" type="number" name="sort_order" min="0" step="1" value="{{ old('sort_order', $product->sort_order) }}">
                        @error('sort_order') <p class="admin-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="admin-tags" style="margin-top: .6rem;">
                    <label class="admin-check">
                        <input type="checkbox" name="featured" value="1" @checked(old('featured', $product->featured))>
                        {{ __('admin.products.featured') }}
                    </label>
                    <input type="hidden" name="available" value="0">
                    <label class="admin-check">
                        <input type="checkbox" name="available" value="1" @checked(old('available', $product->available ?? true))>
                        {{ __('admin.products.in_stock') }}
                    </label>
                    <label class="admin-check">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
                        {{ __('admin.products.active') }}
                    </label>
                </div>
            </div>

            <div class="admin-card admin-panel">
                <div class="admin-panel-head">
                    <h2>{{ __('admin.products.tags') }}</h2>
                </div>
                <div class="admin-tags">
                    @foreach ($tags as $tag)
                        <label class="admin-check">
                            <input type="checkbox" name="tags[]" value="{{ $tag }}" @checked(in_array($tag, $selectedTags, true))>
                            {{ __('site.products.tags.'.$tag) }}
                        </label>
                    @endforeach
                </div>
                @error('tags') <p class="admin-error">{{ $message }}</p> @enderror
            </div>

            <div class="admin-card admin-panel">
                <div class="admin-panel-head">
                    <h2>{{ __('admin.products.image') }}</h2>
                    <p class="admin-hint">{{ __('admin.products.image_hint') }}</p>
                </div>

                @if ($editing && $product->imageUrl())
                    <div class="admin-image-preview">
                        <img src="{{ $product->imageUrl() }}" alt="{{ __('admin.products.image_alt') }}" width="120" height="120">
                        <label class="admin-check">
                            <input type="checkbox" name="remove_image" value="1">
                            {{ __('admin.products.remove_image') }}
                        </label>
                    </div>
                @endif

                <div class="admin-field">
                    <input id="image" type="file" name="image" accept="image/png,image/jpeg,image/webp,image/avif">
                    @error('image') <p class="admin-error">{{ $message }}</p> @enderror
                </div>

                <div class="admin-panel-head" style="margin-top: 1.4rem;">
                    <h2>{{ __('admin.products.gallery') }}</h2>
                    <p class="admin-hint">{{ __('admin.products.gallery_hint') }}</p>
                </div>

                @if ($editing && $product->galleryUrls() !== [])
                    <div class="admin-gallery-preview">
                        @foreach ($product->galleryUrls() as $image)
                            <img src="{{ $image }}" alt="" width="78" height="78" loading="lazy">
                        @endforeach
                    </div>
                    <label class="admin-check" style="margin-bottom: .9rem;">
                        <input type="checkbox" name="remove_gallery" value="1">
                        {{ __('admin.products.remove_gallery') }}
                    </label>
                @endif

                <div class="admin-field">
                    <input id="gallery" type="file" name="gallery[]" accept="image/png,image/jpeg,image/webp,image/avif" multiple>
                    @error('gallery.*') <p class="admin-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="admin-card admin-panel">
                <div class="admin-panel-head">
                    <h2>{{ __('admin.products.translations') }}</h2>
                    <p class="admin-hint">{{ __('admin.products.translation_hint') }}</p>
                </div>

                @foreach ($locales as $code => $info)
                    @php
                        $translation = $product->translations->firstWhere('locale', $code);
                    @endphp
                    <details class="admin-locale" @if ($code === default_locale()) open @endif>
                        <summary>
                            {{ $info['label'] }}
                            <span class="admin-locale-badge">{{ $info['short'] }}</span>
                        </summary>

                        <div class="admin-field">
                            <label for="tagline-{{ $code }}">{{ __('admin.products.tagline') }}</label>
                            <input id="tagline-{{ $code }}" type="text" name="translations[{{ $code }}][tagline]"
                                   value="{{ old('translations.'.$code.'.tagline', $translation?->tagline) }}">
                            @error('translations.'.$code.'.tagline') <p class="admin-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="admin-field">
                            <label for="description-{{ $code }}">{{ __('admin.products.description') }}</label>
                            <textarea id="description-{{ $code }}" name="translations[{{ $code }}][description]" rows="6">{{ old('translations.'.$code.'.description', $translation?->description) }}</textarea>
                            @error('translations.'.$code.'.description') <p class="admin-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="admin-form-grid">
                            <div class="admin-field">
                                <label for="meta-title-{{ $code }}">{{ __('admin.products.meta_title') }}</label>
                                <input id="meta-title-{{ $code }}" type="text" name="translations[{{ $code }}][meta_title]"
                                       value="{{ old('translations.'.$code.'.meta_title', $translation?->meta_title) }}">
                                @error('translations.'.$code.'.meta_title') <p class="admin-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="admin-field">
                                <label for="meta-description-{{ $code }}">{{ __('admin.products.meta_description') }}</label>
                                <input id="meta-description-{{ $code }}" type="text" name="translations[{{ $code }}][meta_description]"
                                       value="{{ old('translations.'.$code.'.meta_description', $translation?->meta_description) }}">
                                @error('translations.'.$code.'.meta_description') <p class="admin-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </details>
                @endforeach
            </div>

            <div class="admin-card admin-form-actions">
                <button class="admin-button admin-button-primary" type="submit">{{ __('admin.products.save') }}</button>
                <a class="admin-button admin-button-ghost" href="{{ route('admin.products.index') }}">{{ __('admin.products.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
