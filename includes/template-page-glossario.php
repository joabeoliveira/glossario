<?php
/*Template Name: Template Glossário*/
// Obter o nome do tema ativo
$theme = wp_get_theme();
$theme_name = $theme->get('Name');

if ($theme_name === 'VDB Athena') {
    // Carregamento específico para o tema VDB Athena
    get_header();
    ?>
    <div id="primary" class="enwp-content-area">
        <main id="main" class="enwp-site-main">
            <div class="enwp-template">
                <?php
                echo do_shortcode('[ninja-glossario]'); // Chama o shortcode do glossário
                ?>
            </div>
        </main>
    </div>
    <?php
    get_footer();
} else {
    // Carregamento genérico para outros temas
    echo do_shortcode('[ninja-glossario]'); // Chama o shortcode do glossário para outros temas
}