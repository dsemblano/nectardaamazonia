@extends('layouts.app')

@section('content')

    <div class="container-conteudo mt-8">
        <div class="inline-flex items-center gap-1.5 text-sm">
            <div class="inline-flex items-center gap-1.5 text-sm">
                <svg class="w-4 h-4 text-amber-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 10c-2.5 0-4 1.8-4 4.2 0 2.6 1.8 4.8 4 4.8s4-2.2 4-4.8c0-2.4-1.5-4.2-4-4.2Z" />
                    <path d="M8.5 13.5h7" />
                    <path d="M8.8 16.5h6.4" />
                    <path d="M9.5 10.5C7 8.5 4.5 9.2 4.5 11.2c0 1.6 1.7 2.6 3.7 2.1" />
                    <path d="M14.5 10.5c2.5-2 5-1.3 5 .7 0 1.6-1.7 2.6-3.7 2.1" />
                    <path d="M10.5 10.2 9 7.5" />
                    <path d="M13.5 10.2 15 7.5" />
                </svg>
                {!! do_shortcode('[tsf_breadcrumb sep="⬢"]') !!}
            </div>
        </div>

        <header class="mb-10">
            <h1 class="text-4xl font-bold">
                Vídeos da Néctar da Amazônia | Entrevistas, Notícias e Meliponicultura
            </h1>

            <p class="mt-3 max-w-2xl text-lg text-gray-600">
                Explore o acervo de vídeos da Néctar da Amazônia: entrevistas, reportagens e registros sobre abelhas sem
                ferrão, meliponicultura e bioeconomia na Amazônia.
            </p>
        </header>

        @if (have_posts())
            <section class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">

                @while (have_posts())
                    @php(the_post())

                    @php($video_id = get_the_ID())
                    @php($thumbnail = get_post_meta($video_id, '_vwp_thumbnail_url', true))
                    @php($description = get_post_meta($video_id, '_vwp_description', true))

                    @if (!$thumbnail)
                        @php($thumbnail = get_the_post_thumbnail_url($video_id, 'large'))
                    @endif

                    @if (!$description)
                        @php($description = get_the_excerpt())
                    @endif

                    <article class="bg-white p-7 rounded-3xl shadow-lg mb-4">

                        <a href="{{ get_permalink() }}" class="block aspect-video overflow-hidden">

                            @if ($thumbnail)
                                <img src="{{ esc_url($thumbnail) }}" alt="{{ esc_attr(get_the_title()) }}"
                                    class="w-full h-full object-cover transition-transform duration-300 hover:scale-105 rounded-xl hover:rounded-xl"
                                    loading="lazy">
                            @else
                                <div class="flex aspect-video items-center justify-center bg-gray-100">
                                    <span class="text-gray-500">
                                        Vídeo
                                    </span>
                                </div>
                            @endif

                        </a>

                        <div class="p-6">

                            <p class="mb-2 text-sm text-gray-500">
                                {{ get_the_date() }}
                            </p>

                            <h2 class="text-xl font-semibold leading-tight">
                                <a href="{{ get_permalink() }}" class="hover:underline">
                                    {{ get_the_title() }}
                                </a>
                            </h2>

                            @if ($description)
                                <p class="mt-3 text-gray-600">
                                    {{ wp_trim_words(wp_strip_all_tags($description), 25, '…') }}
                                </p>
                            @endif

                            <a href="{{ get_permalink() }}" class="mt-5 inline-flex items-center font-semibold">
                                Assistir vídeo
                                <span class="ml-2" aria-hidden="true">→</span>
                            </a>

                        </div>

                    </article>
                @endwhile

    </div>

    <div class="mt-12">
        {!! paginate_links([
            'type' => 'list',
            'prev_text' => '← Anterior',
            'next_text' => 'Próxima →',
        ]) !!}
    </div>
@else
    <p>Nenhum vídeo encontrado.</p>
    @endif

    </div>

@endsection
