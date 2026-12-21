<section class="py-16" aria-labelledby="equipe-titulo">
  <h2 id="equipe-titulo" class="text-center mb-12">{{ $titulo }}</h2>

  @if ($membros->isNotEmpty())
    <div class="equipe-colmeia">
      @foreach ($membros as $membro)
        @php($ladoClasse = $loop->even ? 'membro-direita' : 'membro-esquerda')

        <article class="membro-item {{ $ladoClasse }}">
          <div class="hex-borda">
            <div class="hex-foto">
              @if ($membro['foto_url'])
                <img
                  src="{{ $membro['foto_url'] }}"
                  alt="{{ $membro['foto_alt'] }}"   
                  loading="lazy"
                  decoding="async"
                >
              @endif
            </div>
          </div>

          <div class="membro-info">
            <h3 class="membro-nome">{{ $membro['nome'] }}</h3>
            @if (!empty($membro['cargo']))
              <p class="membro-cargo">{{ $membro['cargo'] }}</p>
            @endif
          </div>
        </article>
      @endforeach
    </div>
  @endif
</section>