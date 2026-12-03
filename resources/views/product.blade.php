@extends('layouts.marketing')

@section('title', __('products.page_title'))

@section('content')

{{-- Hero --}}
<section class="page-hero products-hero"
    style="--products-hero-image: url('{{ asset('assets/images/product/product_bg.jpeg') }}');">
    <div class="site-container">

        <span class="eyebrow">
            {{ __('products.hero.eyebrow') }}
        </span>

        <h1>
            {{ __('products.hero.title') }}
        </h1>

        <p>
            {{ __('products.hero.description') }}
        </p>

    </div>

</section>


{{-- Market and product overview --}}
<section class="section product-overview-section">
    <div class="site-container product-overview">
        <div class="product-overview-copy">
            <span class="eyebrow green">{{ __('products.market.eyebrow') }}</span>
            <h2>{{ __('products.market.title') }}</h2>
            <p>{{ __('products.market.description') }}</p>
        </div>
        <div
            class="product-overview-image"
            role="img"
            aria-label="{{ __('products.market.image_alt') }}"
            style="--product-cement-image: url('{{ asset('assets/images/product/rawasi.jpeg') }}');"
        ></div>
    </div>
</section>

{{-- Products --}}
<section class="section">

    <div class="site-container">

        <div class="section-heading">

            <span class="eyebrow green">
                {{ __('products.list.eyebrow') }}
            </span>

            <h2>
                {{ __('products.list.title') }}
            </h2>

        </div>


        <div class="product-grid">

            @foreach (['50', '25', '10', '5'] as $size)

                <article class="product-card">

                    <img
                        class="product-image"
                        src="{{ asset('assets/images/product/product_' . $size . 'k.' . ($size === '5' ? 'jpeg' : 'jpg')) }}"
                        alt="{{ $size }} {{ __('products.kg') }}"
                    >

                    <h3>
                        {{ __('products.items.' . $size . '.title') }}
                    </h3>

                    <p>
                        {{ __('products.items.' . $size . '.description') }}
                    </p>

                    <a href="{{ route('contact') }}">
                        {{ __('products.request_info') }}
                    </a>

                </article>

            @endforeach

        </div>




    </div>

</section>


{{-- How to Use --}}
<section class="section muted">

    <div class="site-container">

        <div class="section-heading">

            <h2>
                {{ __('products.usage.title') }}
            </h2>

        </div>


        <div class="steps">

            @foreach (['01', '02', '03', '04'] as $step)

                <article>

                    <b>
                        {{ $step }}
                    </b>

                    <h3>
                        {{ __('products.usage.steps.' . $step . '.title') }}
                    </h3>

                    <p>
                        {{ __('products.usage.steps.' . $step . '.description') }}
                    </p>

                </article>

            @endforeach

        </div>


        <p class="safety-note">
            {{ __('products.usage.safety_note') }}
        </p>

    </div>

</section>

@endsection
