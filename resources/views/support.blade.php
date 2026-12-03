@extends('layouts.marketing')

@section('title', __('support.page_title'))

@section('content')

{{-- Hero --}}
<section class="page-hero support-hero" style="background-image: url('{{ asset('assets/images/Support/hero.png') }}');">
    <div class="site-container narrow">

        <span class="eyebrow light">
            {{ __('support.hero.eyebrow') }}
        </span>

        <h1>
            {{ __('support.hero.title_line_1') }}<br>
            {{ __('support.hero.title_line_2') }}
        </h1>

        <p>
            {{ __('support.hero.description') }}
        </p>

    </div>
</section>


{{-- Support Introduction --}}
<section class="section support-introduction">

    <div class="site-container support-introduction-grid">

        <div class="support-introduction-content">
            <span class="eyebrow">{{ __('support.introduction.eyebrow') }}</span>
            <h2>{{ __('support.introduction.title') }}</h2>
            <p>{{ __('support.introduction.paragraph') }}</p>
            <p>{{ __('support.introduction.list_intro') }}</p>
            <ul class="support-introduction-list">
                @foreach (range(1, 6) as $item)
                    <li>{{ __('support.introduction.items.' . $item) }}</li>
                @endforeach
            </ul>
        </div>
        <div class="support-introduction-image">
            <img src="{{ asset('assets/images/Support/side.png') }}" alt="{{ __('support.introduction.image_alt') }}">
        </div>

    </div>

</section>


{{-- Support Options --}}
<section class="section">

    <div class="site-container support-grid">

        @foreach (['technical', 'partnership', 'funding'] as $type)

            <article>

                <span aria-hidden="true">
                    {{ __('support.options.' . $type . '.icon') }}
                </span>

                <h2>
                    {{ __('support.options.' . $type . '.title') }}
                </h2>

                <p>
                    {{ __('support.options.' . $type . '.description') }}
                </p>

                <a
                    class="text-link"
                    href="{{ route('contact') }}"
                >
                    {{ __('support.options.' . $type . '.link') }}
                </a>

            </article>

        @endforeach

    </div>

</section>

@endsection
