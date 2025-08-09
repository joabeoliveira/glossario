<?php
get_header();

$letra = get_query_var('term'); // Obtém a letra da URL
$glossario_cor_fundo = get_option('glossario_cor_fundo');
if($glossario_cor_fundo == ""){
    $glossario_cor_fundo = "#7666ff";
}

$args = array(
    'post_type'      => 'glossario',
    'posts_per_page' => -1, // Alterado para exibir 10 posts por grid
    'tax_query'      => array(
        array(
            'taxonomy' => 'alfabeto',
            'field'    => 'slug',
            'terms'    => $letra,
        ),
    ),
);

$query = new WP_Query($args);

if ($query->have_posts()) {

?>
<section class="enwp-banner-header mb-5 glossario_page archive-glossario" style="background-color: <?php echo $glossario_cor_fundo; ?>;">
    <div class="enwp-container-banner">
        <div class="enwp-row-banner">
            <div class="col-lg-12 text-center">
                <h1 class="enwp-titulo text-white mb-4"><?php printf(__('Termos com a Letra (%s)', 'glossario-ninja'), $letra); ?></h1>
                <p class="text-white enwp-descricao mb-4"><?php _e('Faça uma nova Busca', 'glossario-ninja'); ?></p>
                <form class="text-center">
                    <div class="form-group">
                        <input type="text" class="form-control enwp-search-glossario" name="enwp-search-glossario" placeholder="<?php _e('Pesquisar', 'glossario-ninja'); ?>">
                        <div id="search-results"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

    <?php
    echo '<div class="enwp-container-m container m">';
    echo '<div class="enwp-row row">';
    $count = 0;
    while ($query->have_posts()) {
        $query->the_post();

        // Abre um novo grid a cada 10 posts
        if ($count % 10 === 0) {
            echo '<div class="enwp-equal-height col-md-4">';
            echo '<div class="enwp-card-mb-3 card mb-3" id="' . $letra . '">';
            echo '<div class="enwp-card-body card-body">';
            echo '<ul class="list-group list-group-flush enwp-list-grid">';
        }

        echo '<li class="enwp-lista-titulo"><a href="' . get_the_permalink() . '" class="text-dark text-decoration-none">' . get_the_title() . '</a></li>';
//retirei list-group-item
        $count++;

        // Fecha o grid e inicia um novo a cada 10 posts
        if ($count % 10 === 0) {
            echo '</ul>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
    }

    // Fecha o grid se não houver mais posts
    if ($count % 10 !== 0) {
        echo '</ul>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    // Exibe o botão "Ver todos" se houver mais de 10 posts
}

echo "</div>";
echo "</div>";

get_footer();