@extends('layouts.app')

@section('content')
    @php
        $products = [
            [
                'name' => 'iPhone 15 Pro Max',
                'brand' => 'apple',
                'brand_name' => 'Apple',
                'price' => 1319,
                'original_price' => 1499,
                'image' => 'ipone.webp',
                'image_alt' => 'Blue iPhone shown from the back',
                'color' => 'lavender',
                'tone' => 'gray',
                'badge' => 'Bestseller',
            ],
            [
                'name' => 'iPhone 15 Pro',
                'brand' => 'apple',
                'brand_name' => 'Apple',
                'price' => 1089,
                'image' => 'ipone.webp',
                'image_alt' => 'Blue iPhone shown from the back',
                'color' => 'silver',
                'tone' => 'black',
            ],
            [
                'name' => 'Galaxy S24 Ultra',
                'brand' => 'samsung',
                'brand_name' => 'Samsung',
                'price' => 1259,
                'image' => 'andriod.webp',
                'image_alt' => 'Mint Samsung Galaxy phone, front and back',
                'color' => 'mint',
                'tone' => 'gray',
                'badge' => 'New arrival',
            ],
            [
                'name' => 'iPhone 14 Pro Max',
                'brand' => 'apple',
                'brand_name' => 'Apple',
                'price' => 1283,
                'image' => 'ipone.webp',
                'image_alt' => 'Blue iPhone shown from the back',
                'color' => 'sand',
                'tone' => 'gold',
            ],
            [
                'name' => 'Galaxy S24+',
                'brand' => 'samsung',
                'brand_name' => 'Samsung',
                'price' => 1055,
                'image' => 'andriod.webp',
                'image_alt' => 'Mint Samsung Galaxy phone, front and back',
                'color' => 'rose',
                'tone' => 'pink',
            ],
            [
                'name' => 'Pixel 9 Pro',
                'brand' => 'google',
                'brand_name' => 'Google',
                'price' => 999,
                'image' => 'andriod.webp',
                'image_alt' => 'Mint Android smartphone, front and back',
                'color' => 'blue',
                'tone' => 'black',
            ],
            [
                'name' => 'Reno 12 Pro',
                'brand' => 'oppo',
                'brand_name' => 'Oppo',
                'price' => 749,
                'image' => 'andriod.webp',
                'image_alt' => 'Mint Android smartphone, front and back',
                'color' => 'lilac',
                'tone' => 'pink',
            ],
            [
                'name' => 'Galaxy S23 Ultra',
                'brand' => 'samsung',
                'brand_name' => 'Samsung',
                'price' => 1004,
                'image' => 'andriod.webp',
                'image_alt' => 'Mint Samsung Galaxy phone, front and back',
                'color' => 'graphite',
                'tone' => 'black',
            ],
            [
                'name' => 'OnePlus 12',
                'brand' => 'oneplus',
                'brand_name' => 'OnePlus',
                'price' => 899,
                'image' => 'andriod.webp',
                'image_alt' => 'Mint Android smartphone, front and back',
                'color' => 'peach',
                'tone' => 'gold',
            ],
            [
                'name' => 'Nokia X30',
                'brand' => 'nokia',
                'brand_name' => 'Nokia',
                'price' => 549,
                'image' => 'andriod.webp',
                'image_alt' => 'Mint Android smartphone, front and back',
                'color' => 'stone',
                'tone' => 'white',
            ],
        ];
    @endphp

    <div class="store-catalog" id="storeCatalog">
        <header class="store-catalog-heading">
            <div>
                <span class="store-catalog-eyebrow"><span aria-hidden="true"></span> Find your next favourite</span>
                <h1>Phones</h1>
                <p>Smart picks, lovely prices. Find the phone that feels just right for you.</p>
            </div>
            <span class="store-catalog-heading-note"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Free delivery over €100</span>
        </header>

        <section class="store-brand-section" aria-label="Shop by brand">
            <div class="store-brand-rail">
                <button class="store-brand-card is-active" type="button" data-store-brand="all" aria-pressed="true">
                    <span class="store-brand-logo store-brand-logo-all"><i class="fa-solid fa-mobile-screen-button" aria-hidden="true"></i></span>
                    <span>All phones</span>
                </button>
                <button class="store-brand-card" type="button" data-store-brand="apple" aria-pressed="false">
                    <span class="store-brand-logo store-brand-logo-apple"><i class="fa-brands fa-apple" aria-hidden="true"></i></span>
                    <span>Apple</span>
                </button>
                <button class="store-brand-card" type="button" data-store-brand="samsung" aria-pressed="false">
                    <span class="store-brand-logo store-brand-logo-samsung">SAMSUNG</span>
                    <span>Samsung</span>
                </button>
                <button class="store-brand-card" type="button" data-store-brand="google" aria-pressed="false">
                    <span class="store-brand-logo store-brand-logo-google">G</span>
                    <span>Google</span>
                </button>
                <button class="store-brand-card" type="button" data-store-brand="oppo" aria-pressed="false">
                    <span class="store-brand-logo store-brand-logo-oppo">oppo</span>
                    <span>Oppo</span>
                </button>
                <button class="store-brand-card" type="button" data-store-brand="oneplus" aria-pressed="false">
                    <span class="store-brand-logo store-brand-logo-oneplus">1+</span>
                    <span>OnePlus</span>
                </button>
                <button class="store-brand-card" type="button" data-store-brand="nokia" aria-pressed="false">
                    <span class="store-brand-logo store-brand-logo-nokia">NOKIA</span>
                    <span>Nokia</span>
                </button>
            </div>
            <span class="store-brand-hint"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i> Swipe to explore brands</span>
        </section>

        <section class="store-product-section" id="storeProducts" aria-labelledby="storeProductsTitle">
            <div class="store-products-toolbar">
                <div>
                    <h2 class="visually-hidden" id="storeProductsTitle">Available phones</h2>
                    <p class="store-result-count"><strong data-store-result-count>{{ count($products) }}</strong> lovely finds</p>
                </div>
                <label class="store-sort-control">
                    <span>Sort by</span>
                    <select aria-label="Sort products" data-store-sort>
                        <option value="featured">Most relevant</option>
                        <option value="price-low">Price: low to high</option>
                        <option value="price-high">Price: high to low</option>
                        <option value="name">Name: A to Z</option>
                    </select>
                </label>
            </div>

            <div class="store-product-grid" data-store-product-grid>
                @foreach ($products as $product)
                    <article class="store-product-card" data-store-product
                        data-product-id="{{ \Illuminate\Support\Str::slug($product['name']) }}"
                        data-brand="{{ $product['brand'] }}" data-tone="{{ $product['tone'] }}"
                        data-price="{{ $product['price'] }}" data-name="{{ $product['name'] }}">
                        <div class="store-product-image store-product-image-{{ $product['color'] }}">
                            @if (isset($product['badge']))
                                <span class="store-product-badge">{{ $product['badge'] }}</span>
                            @endif
                            <button class="store-product-favorite" type="button" aria-label="Add {{ $product['name'] }} to favourites"
                                aria-pressed="false" data-store-favorite>
                                <i class="fa-regular fa-heart" aria-hidden="true"></i>
                            </button>
                            <img src="{{ asset('assets/images/' . $product['image']) }}" alt="{{ $product['image_alt'] }}"
                                loading="lazy">
                            <span class="store-product-image-caption">{{ $product['brand_name'] }}</span>
                        </div>

                        <div class="store-product-details">
                            <p class="store-product-brand">{{ $product['brand_name'] }}</p>
                            <h3>{{ $product['name'] }}</h3>
                            <div class="store-product-rating" aria-label="Rated 4.8 out of 5">
                                <span aria-hidden="true">★★★★★</span>
                                <span>4.8 <span class="store-product-review-count">(128)</span></span>
                            </div>
                            <div class="store-product-purchase">
                                <div>
                                    @if (isset($product['original_price']))
                                        <span class="store-product-old-price">€{{ number_format($product['original_price'], 2) }}</span>
                                    @endif
                                    <p class="store-product-price">€{{ number_format($product['price'], 2) }}</p>
                                    <span class="store-product-stock"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> In stock</span>
                                </div>
                                <button class="store-product-add" type="button" aria-label="Add {{ $product['name'] }} to cart"
                                    data-store-add>
                                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                    <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <p class="store-empty-state" data-store-empty hidden>No phones match that brand just yet. Try another brand.</p>
        </section>

        <div class="store-catalog-note">
            <i class="fa-solid fa-heart" aria-hidden="true"></i>
            <span>A little help choosing? <a href="{{ route('contact.page') }}">Talk to our friendly team</a></span>
        </div>
    </div>
@endsection