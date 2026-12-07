<section id="hero" class="section-home text-white relative overflow-hidden">
    <picture class="hero-bg-img" class="w-full h-full block">
        <!-- 1. Mobile devices (under 576px) -->
        <source media="(max-width: 576px)" srcset="{{ Vite::asset('resources/images/loja_compressed.avif') }}"
            type="image/avif">
        <source media="(max-width: 576px)" srcset="{{ Vite::asset('resources/images/loja_compressed.webp') }}"
            type="image/webp">

        <!-- 2. Desktop/Tablet devices -->
        <source srcset="{{ Vite::asset('resources/images/loja_compressed.avif') }}" type="image/avif">
        <source srcset="{{ Vite::asset('resources/images/loja_compressed.webp') }}" type="image/webp">

        <!-- 3. Native fallback (This is where your layout classes MUST sit) -->
        <img class="hero-bg-img" src="{{ Vite::asset('resources/images/loja_compressed.webp') }}"
            data-opt-lazy-loaded="false" fetchpriority="high" class="hero-bg-img no-lazy w-full object-cover optml-skip"
            alt="">
    </picture>
    <div class="hero-bg-overlay"></div>

    <div class="container h-dvh relative z-10">
        <div
            class="prose lg:prose-lg prose-a:no-underline prose-h1:mb-2 text-left h-dvh md:w-dvh md:h-full leading-loose flex flex-col justify-center pb-16">
            <p class="hero_eyebrow text-mel font-bold not-prose mb-2">Néctar da Amazônia</p>
            <h1 class="text-white text-4xl lg:text-6xl">O sabor da floresta em cada gota.</h1>
            <p class="hero_description text-white font-normal text-base md:text-2xl mb-4">

                Descubra os méis de abelhas nativas da Amazônia, vindos de pequenos produtores da região. Variedades com
                sabores e características próprias, que refletem a diversidade da floresta.
            </p>
            <div class="flex flex-col md:flex-row gap-4">
                <a href="/loja" class="hero-cta w-fit">Explore nosso mel 🍯</a>
                <a href="/orcamento-instalacao-de-meliponarios" class="hero-colmeia w-fit">Quero meu Meliponário
                    🏡🐝</a>
            </div>
        </div>
    </div>
</section>
