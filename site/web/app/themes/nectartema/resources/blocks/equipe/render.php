
<?php

$heading_id = function_exists('wp_unique_id')
    ? wp_unique_id('equipe-title-')
    : 'equipe-title-' . uniqid();

$title   = get_field('equipe_title') ?: __('Equipe', 'nectar');
$members = get_field('equipe_membros');

if (empty($members) || ! is_array($members)) {
    if (is_admin()) {
        echo '<p>' . esc_html__(
            'Adicione membros no campo Equipe (ACF) para exibir o bloco.',
            'nectar'
        ) . '</p>';
    }

    return;
}

/*
 * Prepara os membros em uma única lista.
 * O índice é sequencial e considera apenas membros válidos.
 */
$equipe_items = [];

foreach ($members as $member) {
    $nome  = trim((string) ($member['nome'] ?? ''));
    $cargo = trim((string) ($member['cargo'] ?? ''));

    $foto_value = $member['foto'] ?? 0;

    // Suporta ACF com retorno de imagem em ID ou array.
    $foto_id = is_array($foto_value)
        ? (int) ($foto_value['ID'] ?? $foto_value['id'] ?? 0)
        : (int) $foto_value;

    // Ignora registros completamente vazios.
    if ($nome === '' && ! $foto_id) {
        continue;
    }

    $equipe_items[] = [
        'nome'    => $nome,
        'cargo'   => $cargo,
        'foto_id' => $foto_id,
        'index'   => count($equipe_items),
    ];
}

// Não exibe uma seção vazia.
if (empty($equipe_items)) {
    if (is_admin()) {
        echo '<p>' . esc_html__(
            'Adicione membros no campo Equipe (ACF) para exibir o bloco.',
            'nectar'
        ) . '</p>';
    }

    return;
}
?>

<section
    <?php echo get_block_wrapper_attributes([
        'class' => 'equipe-section container-conteudo not-prose',
    ]); ?>
    aria-labelledby="<?php echo esc_attr($heading_id); ?>">

    <h2
        id="<?php echo esc_attr($heading_id); ?>"
        class="equipe-section__title text-verde text-2xl font-bold">
        <?php echo esc_html($title); ?>
    </h2>

    <div class="colmeia-wrap">

        <?php foreach ($equipe_items as $item) : ?>

            <?php
            $index = $item['index'];

            // Alternância das colunas.
            $column_class = ($index % 2 === 0)
                ? 'hex-slot--col-left'
                : 'hex-slot--col-right';

            // Posicionamento dos textos.
            if ($index === 0) {
                $text_class = 'hex-slot--texto-topo-direita';
            } elseif ($index % 2 !== 0) {
                $text_class = 'hex-slot--texto-direita';
            } else {
                $text_class = 'hex-slot--texto-esquerda';
            }
            ?>

            <article
                class="hex-slot <?php echo esc_attr($column_class . ' ' . $text_class); ?>"
                style="--grid-row: <?php echo esc_attr((string) ($index + 1)); ?>;">

                <div class="hex-frame">
                    <div class="hex-frame__inner">

                        <?php if ($item['foto_id']) : ?>

                            <?php
                            echo wp_get_attachment_image(
                                $item['foto_id'],
                                'medium_large',
                                false,
                                [
                                    'class'    => 'hex-frame__img',
                                    'alt'      => $item['nome'],
                                    'loading'  => 'lazy',
                                    'decoding' => 'async',
                                ]
                            );
                            ?>

                        <?php endif; ?>

                    </div>
                </div>

                <div class="hex-label">

                    <?php if ($item['nome'] !== '') : ?>
                        <h3 class="membro-nome">
                            <?php echo esc_html($item['nome']); ?>
                        </h3>
                    <?php endif; ?>

                    <?php if ($item['cargo'] !== '') : ?>
                        <p class="membro-cargo">
                            <?php echo esc_html($item['cargo']); ?>
                        </p>
                    <?php endif; ?>

                </div>

            </article>

        <?php endforeach; ?>

    </div>
</section>
