@extends('_layouts.master')

@section('body')
    @include('_partials.navigation')

    @php
        $leadImage = $page->metaImage ?? ($page->image ? $page->image : $page->randomBackground());
        $recipe = recipe_card_content($__env->yieldContent('content'), $leadImage);
        $ingredients = recipe_figures($recipe['ingredients']);
        $steps = recipe_method_steps($recipe['method']);
        $servingsLabel = $page->formatServings();
        $prepTimeLabel = $page->formatPrepTime();
        $leadWebpSrcset = responsive_image_srcset($leadImage);
        $leadDimensions = local_image_dimensions($leadImage);
        $relatedPosts = related_recipes($page, ($page->locale ?? 'bn') === 'en' ? $posts_en : $posts, 3);
    @endphp

    <script type="application/ld+json">{!! recipe_json_ld($page, $recipe, $leadImage) !!}</script>

    <article class="recipe-detail">
        <main id="main-content" class="container recipe-detail-main">
            <nav class="recipe-breadcrumb" aria-label="{{ $page->t('common.breadcrumb') }}">
                <a href="{{ $page->homeUrl() }}">← {{ $page->t('common.all_recipes') }}</a>
            </nav>

            <div class="recipe-card-sheet">
                <header class="recipe-card-header">
                    <div class="recipe-card-heading">
                        <h1 class="recipe-card-title">{{ $page->title }}</h1>

                        <div class="recipe-card-lead">
                            @if ($recipe['intro'])
                                {!! $recipe['intro'] !!}
                            @elseif ($page->subtitle ?? null)
                                <p>{{ $page->subtitle }}</p>
                            @endif
                        </div>

                        @include('_partials.category_tags', ['wrapperClass' => 'recipe-card-header-tags'])
                    </div>

                    <ul class="recipe-facts recipe-facts--stacked">
                        @if ($servingsLabel)
                            <li>
                                @include('_components.icon', ['name' => 'users', 'class' => 'recipe-fact-icon'])
                                {{ $servingsLabel }}
                            </li>
                        @endif

                        @if ($prepTimeLabel)
                            <li>
                                @include('_components.icon', ['name' => 'clock', 'class' => 'recipe-fact-icon'])
                                {{ $prepTimeLabel }}
                            </li>
                        @endif

                        <li>
                            @include('_components.icon', ['name' => 'calendar', 'class' => 'recipe-fact-icon'])
                            {{ $page->formatDate($page->date) }}
                        </li>
                    </ul>
                </header>

                <figure class="recipe-card-photo">
                    <picture>
                        @if ($leadWebpSrcset)
                            <source
                                srcset="{{ $leadWebpSrcset }}"
                                sizes="(min-width: 1200px) 1110px, calc(100vw - 30px)"
                                type="image/webp"
                            >
                        @endif
                        <img
                            src="{{ $leadImage }}"
                            alt="{{ $page->title }}"
                            @if ($leadDimensions)
                                width="{{ $leadDimensions['width'] }}"
                                height="{{ $leadDimensions['height'] }}"
                            @endif
                            fetchpriority="high"
                            decoding="async"
                        >
                    </picture>
                </figure>

                @if ($ingredients || $steps)
                    <div class="recipe-card-columns">
                        @if ($ingredients)
                            <section class="recipe-card-ingredients" aria-labelledby="recipe-ingredients-heading">
                                <h2 id="recipe-ingredients-heading" class="recipe-card-label">{{ $recipe['ingredientsTitle'] }}</h2>
                                {!! $ingredients !!}
                            </section>
                        @endif

                        @if ($steps)
                            <section class="recipe-card-method" aria-labelledby="recipe-method-heading">
                                <h2 id="recipe-method-heading" class="recipe-card-label">{{ $recipe['methodTitle'] }}</h2>
                                {!! $steps !!}
                            </section>
                        @endif
                    </div>
                @else
                    <div class="recipe-card-body">
                        @yield('content')
                    </div>
                @endif

                @if ($recipe['extra'])
                    <div class="recipe-card-body">
                        {!! recipe_figures($recipe['extra']) !!}
                    </div>
                @endif

                <div class="recipe-card-footer">
                    @include('_partials.share')
                    @include('_partials.post_pagination')
                </div>
            </div>

            @if ($relatedPosts)
                <section class="related-recipes" aria-labelledby="related-recipes-heading">
                    <h2 id="related-recipes-heading" class="related-recipes-title">{{ $page->t('recipe.related') }}</h2>
                    <div class="recipe-grid recipe-grid--related">
                        @foreach ($relatedPosts as $relatedPost)
                            @include('_partials.recipe_card', ['post' => $relatedPost])
                        @endforeach
                    </div>
                </section>
            @endif
        </main>
    </article>

    @include('_partials.footer')
@endsection
