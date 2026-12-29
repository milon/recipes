---
locale: en
alternateUrlPath: /
preloadHero: true
pagination:
    collection: posts_en
---

@extends('_layouts.page')

@section('hero')
    @include('_partials.hero', [
        'heroRotate' => true,
        'heroTitle' => $page->localizedSiteName(),
        'heroSummary' => [
            $page->localizedSiteDescription(),
            $page->t('home.summary'),
        ],
        'heroFacts' => [
            ['icon' => 'utensils', 'label' => $page->t('home.recipe_count', [
                'count' => $page->translateNumber($posts_en->count()),
            ])],
        ],
    ])
@endsection

@section('page-content-class', 'page-content--home')

@section('content-width', 'col-12')

@section('content')
    <div id="recipes" class="recipe-section-intro">
        <h2 class="recipe-section-title">{{ $page->t('home.title') }}</h2>
        <p class="recipe-section-note">{{ $page->t('home.note') }}</p>
    </div>

    @php $topCategories = top_categories($posts_en, 10); @endphp
    @if ($topCategories)
        <nav class="category-chips" aria-label="{{ $page->t('home.browse_categories') }}">
            @foreach ($topCategories as $cat)
                <a class="category-chip" href="{{ $page->getCategoryUrl($cat['name']) }}">
                    <span>{{ $cat['name'] }}</span>
                    <span class="category-chip-count">{{ $page->translateNumber($cat['count']) }}</span>
                </a>
            @endforeach
        </nav>
    @endif

    <div class="recipe-grid">
        @foreach ($pagination->items as $post)
            @include('_partials.recipe_card', ['post' => $post])
        @endforeach
    </div>

    <div class="clearfix recipe-pagination">
        @include('_partials.pagination')
    </div>
@endsection
