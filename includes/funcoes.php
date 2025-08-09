<?php
// Função para adicionar CSS personalizado
function glossario_ninja_custom_css() {
    ?>
    <style>
        #primary {
            width: 100%!important;
        }
    </style>
    <?php
}
add_action('wp_enqueue_scripts', function() {
    if (!wp_script_is('jquery', 'enqueued')) {
        wp_enqueue_script('jquery');
    }
}, 1); // Prioridade alta para garantir que o jQuery seja enfileirado primeiro

function glossario_ninja_enqueue_plugin_scripts() {
    // Enqueue do jQuery padrão do WordPress
    wp_enqueue_script('jquery');

    // Enqueue do arquivo CSS personalizado
    wp_enqueue_style('plugin-custom-style', plugin_dir_url(__FILE__) . '../assets/css/css.css');

    // Verifica se estamos na página do glossário
    if (is_page_template('template-page-glossario.php') || is_tax('alfabeto')) {
        // Enqueue do arquivo JavaScript personalizado, garantindo que o jQuery seja uma dependência
        wp_enqueue_script('script-ninja-glossario-front', plugin_dir_url(__FILE__) . '../assets/js/js.js', array('jquery'), null, true);

        // Localização do script com o AJAX
        wp_localize_script('script-ninja-glossario-front', 'searchGlossarioAjax', array(
            'ajaxurl' => admin_url('admin-ajax.php')
        ));
    }
}
add_action('wp_enqueue_scripts', 'glossario_ninja_enqueue_plugin_scripts');

function move_bootstrap_to_body() {
    // Carrega o Bootstrap no corpo da página
    if (is_page_template('template-page-glossario.php') || is_tax('alfabeto')) {
        echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">';
        glossario_ninja_custom_css();
    }
}
add_action('wp_head', 'move_bootstrap_to_body', 1); // Prioridade maior para que seja carregado antes dos outros estilos no head

// Verificação adicional para o jQuery
add_action('wp_enqueue_scripts', function() {
    if (!wp_script_is('jquery', 'enqueued')) {
        wp_enqueue_script('jquery');
    }
});

// Scripts e estilos para o admin
function admin_css_glossario() {
    wp_enqueue_style('plugin-custom-style_admin', plugin_dir_url(__FILE__) . '../assets/css/admin.css');
    wp_enqueue_script('script-ninja-glossario_admin_js', plugin_dir_url(__FILE__) . '../assets/js/js.js', array('jquery'), null, true);

    // Localização do script com o AJAX
    wp_localize_script('script-ninja-glossario_admin_js', 'searchGlossarioAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
    ));
}
add_action('admin_enqueue_scripts', 'admin_css_glossario');

// Função para logs de debug
if (!function_exists('write_log')) {
    function write_log($log) {
        if (true === WP_DEBUG) {
            if (is_array($log) || is_object($log)) {
                error_log(print_r($log, true));
            } else {
                error_log($log);
            }
        }
    }
}

// Função de busca no glossário via AJAX
function search_glossario_callback() {
    $searchTerm = sanitize_text_field($_POST['searchTerm']);
    write_log("A BUSCA FOI POR " . $searchTerm);

    $args = array(
        'post_type' => 'glossario',
        'posts_per_page' => 5,
        's' => $searchTerm,
        'post_status' => 'publish',
    );
    $query = new WP_Query($args);

    ob_start();
    if ($query->have_posts()) {
        $results = array();
        while ($query->have_posts()) {
            $query->the_post();
            $title = get_the_title();
            $content = get_the_content();
            $title_match = stripos($title, $searchTerm) !== false;
            $content_match = stripos($content, $searchTerm) !== false;

            $results[] = array(
                'title' => $title,
                'content' => $content,
                'title_match' => $title_match,
                'content_match' => $content_match,
                'permalink' => get_the_permalink()
            );
        }

        usort($results, function($a, $b) {
            if ($a['title_match'] && !$b['title_match']) {
                return -1;
            } elseif (!$a['title_match'] && $b['title_match']) {
                return 1;
            } else {
                return 0;
            }
        });

        echo '<div class="search-results-box"><ul>';
        foreach ($results as $result) {
            echo '<li>';
            echo '<a href="' . esc_url($result['permalink']) . '" class="text-decoration-none titulo-results">' . esc_html($result['title']) . '</a>';
            echo '<p class="desc-results">' . wp_trim_words(esc_html($result['content']), 10, '...') . '</p>';
            echo '</li>';
        }
        echo '</ul></div>';
    } else {
        echo '<p style="color:#fff!important;margin:10px 0;">Nenhum resultado encontrado para <strong>[ ' . esc_html($searchTerm) . ' ]</strong></p>';
    }
    wp_reset_postdata();

    $response = ob_get_clean();
    echo $response;
    wp_die();
}
add_action('wp_ajax_enwp-search-glossario', 'search_glossario_callback');
add_action('wp_ajax_nopriv_enwp-search-glossario', 'search_glossario_callback');

function add_template_glossario($templates) {
$templates['template-page-glossario.php'] = 'Template Glossário';
return $templates;
}
add_filter('theme_page_templates', 'add_template_glossario');

function load_custom_glossario_template($template) {
if (is_page_template('template-page-glossario.php')) {

    $custom_template = plugin_dir_path(__FILE__) . 'template-page-glossario.php';
    if (file_exists($custom_template)) {
        return $custom_template;
    }
}
return $template;
}
add_filter('template_include', 'load_custom_glossario_template');

function custom_glossario_template($template) {
if (is_tax('alfabeto')) {
    $custom_template = plugin_dir_path(__FILE__) . 'tax-alfabeto.php';
    if (file_exists($custom_template)) {

        return $custom_template;
    }
}
return $template;
}
add_filter('template_include', 'custom_glossario_template');

function update_post_info( $post_id, $post, $update ) {
    $habilitar_auto_publicacao = get_option( 'habilitar_auto_publicacao' );
    //write_log("H PUBLIS");
    //write_log($habilitar_auto_publicacao);
    if($habilitar_auto_publicacao != "sim"){
        return;
    }
    //write_log("CPT");
    //write_log(get_post_type( $post_id ));
    //write_log("POST ID");
    //write_log( $post_id );
    if ( get_post_type( $post_id ) === 'glossario' ) {
    // Stop anything from happening if revision
    //get post type
       $post_type = get_post_type($post_id);
    // If this isn't a custom post, don't update it.
    // if ( "cbre_access_form" != $post_type ) return;
         //run codes based on post status
          $post_status = $post->post_status;
          write_log("Post status: " . $post_status);
          if ( $post_status == 'draft' )
          {
           $post_data = array(
                        'ID'          => $post_id,
                        'post_status' => 'publish',
                    );
            if ( ! wp_is_post_revision( $post_id ) ) {

                // unhook this function so it doesn't loop infinitely
                remove_action('save_post', 'update_post_info');

                // update the post, which calls save_post again
                wp_update_post( $post_data );

                // re-hook this function
                add_action('save_post', 'update_post_info');
            }
           }
           $glossario_tax = get_option( 'taxonomy_selecionada' );
           write_log("Letra do glossário: " . $glossario_tax);
           if ( ! empty( $glossario_tax ) ) {
            $glossario_tax = get_option( 'taxonomy_selecionada' ); // Obtém o slug da taxonomia selecionada
            $term = get_term_by( 'slug', $glossario_tax, 'alfabeto' ); // Obtém o objeto do termo com base no slug
            if ( $term ) {
                $term_id = $term->term_id; // Obtém o ID do termo

                wp_set_post_terms( $post_id, $term_id, 'alfabeto' ); // Atribui o termo ao post
            }
        }
    }
}
add_action( 'save_post', 'update_post_info', 10, 3 );

function criar_termos_alfabeto() {
    // Array com as letras do alfabeto
    $letras = range('A', 'Z');
    foreach ($letras as $letra) {
        $term_slug = strtolower($letra);
        // Verifica se o termo já existe na taxonomia "alfabeto"
        $term_exists = term_exists($term_slug, 'alfabeto');

        if (!$term_exists) {
            // Configurações do termo a ser inserido
            $term_args = array(
                'taxonomy' => 'alfabeto',
                'name'     => $letra,
                'slug'     => $term_slug,
            );
            // Insere o termo na taxonomia "alfabeto"
            wp_insert_term($term_args['name'], $term_args['taxonomy'], array(
                'slug' => $term_args['slug'],
            ));
        }
    }
}
// Resolve o Bug do Easy Table
add_filter(
'ez_toc_maybe_apply_the_content_filter',
function( $apply ) {

    // Verifica se a página atual está usando o template template-page-glossario.php
    if ( is_page_template( 'template-page-glossario.php' ) ) {
        $apply = false; // Desabilita o filtro do Easy Table
    }
    return $apply;
}
);

function remover_classe_site_content($classes) {
$classes = array_diff($classes, array('site-content'));
return $classes;
}
add_filter('body_class', 'remover_classe_site_content');

function redirect_glossario_archive() {
if (is_post_type_archive('glossario')) {
    $glossario_pages = get_pages(array(
        'meta_key' => '_wp_page_template',
        'meta_value' => 'template-page-glossario.php', // Insira o nome correto do arquivo de modelo da página de destino
    ));
    if (!empty($glossario_pages)) {
        $glossario_page = $glossario_pages[0];
        $redirect_url = get_permalink($glossario_page->ID);
        wp_redirect($redirect_url, 301);
        exit;
    }
}
}
add_action('template_redirect', 'redirect_glossario_archive');

function analise_seo_posts($post_title, $post_url) {
    $api_space_serp = get_option('api_space_serp');
    $query = $post_title;
    if (empty($api_space_serp)) {
        return "API key not set";
    }
    
    // Definições baseadas no idioma
    $idioma = get_option('idioma_serp_seo');
    switch ($idioma) {
        case 'br':
            $dominio = "google.com.br";
            $gl = "br";
            $hl = "pt-br";
            break;
        case 'eua':
            $dominio = "google.com";
            $gl = 'us';
            $hl = 'en';
            break;
        case 'pt':
            $dominio = "google.es";
            $gl = "es";
            $hl = "es";
            break;
        default:
            return "Invalid language setting";
    }
    
    // Preparação da consulta à API
    $queryArray = [
        'apiKey' => $api_space_serp,
        'q' => $query,
        'domain' => $dominio,
        'gl' => $gl,
        'hl' => $hl,
        'resultFormat' => 'json',
        'pageSize' => 100,
        'pageNumber' => 1,
        'resultBlocks' => 'organic_results'
    ];
    
    $url = "https://api.spaceserp.com/google/search/";
    $response = wp_remote_get($url, ['timeout' => 300, 'body' => $queryArray]);
    write_log("TESTE DEBUG");
    write_log($response);
    
    if (is_wp_error($response)) {
        return 'Erro: ' . $response->get_error_message();
    }
    
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    // Verifica se a URL desejada está nos resultados e retorna sua posição
    foreach ($data['organic_results'] as $result) {
        if ($result['link'] === $post_url) {
            return ['position' => $result['position'], 'title' => $result['title']];
        }
    }
    
    // Se a URL não for encontrada, retorna que não está listada
    return "URL não esta no top 100";
}

// Adicionar coluna "Posição no Google" no post type "glossario"
function adicionar_coluna_posicao_google($columns) {
    $columns['posicao_google'] = 'Posição no Google';
    return $columns;
}
add_filter('manage_glossario_posts_columns', 'adicionar_coluna_posicao_google');

// Exibir conteúdo da coluna "Posição no Google"
function exibir_conteudo_coluna_posicao_google($column, $post_id) {
    if ($column === 'posicao_google') {
        $posicao_google = get_post_meta($post_id, 'posicao_google', true);
        // Decodificar o JSON armazenado no campo de metadados 'posicao_google' em um array associativo
        $historico_posicoes = json_decode($posicao_google, true);

        if (is_array($historico_posicoes) && !empty($historico_posicoes)) {
            // Obtendo o último registro do histórico
            $ultima_posicao = end($historico_posicoes);

            $posicao = isset($ultima_posicao['posicao']) ? $ultima_posicao['posicao'] : '';
            $data_checagem = isset($ultima_posicao['data_checagem']) ? $ultima_posicao['data_checagem'] : '';

            if (empty($data_checagem)) {
                $data_checagem = "";
            } else {
                echo $posicao . ' - ' . date('d/m/Y', strtotime($data_checagem));
            }
        }
    }
}
add_action('manage_glossario_posts_custom_column', 'exibir_conteudo_coluna_posicao_google', 10, 2);

// Chame a função para executar o cron manualmente
//executar_cron_manualmente();
function adicionar_classe_pagina_glossario() {
// Verificar se é uma página
if (is_page()) {
    // Obter o ID da página atual
    $page_id = get_queried_object_id();

    // Verificar se o template da página é o desejado
    $template = get_post_meta($page_id, '_wp_page_template', true);
    if ($template === 'template-page-glossario.php') {
        // Adicionar a classe 'pagina_glossario' ao body
        add_filter('body_class', function($classes) {
            $classes[] = 'pagina_glossario';
            return $classes;
        });
    }
}
}
add_action('wp', 'adicionar_classe_pagina_glossario');

function adicionar_classes_para_tematicas($classes) {
    $themes_to_classes = array(
        'Hello Elementor' => 'hello-elementor-theme',
        'GeneratePress' => 'generatepress-theme',
        'Vlog' => 'vlog-theme',

        // Adicione outros temas e classes aqui
    );

    $theme = wp_get_theme();
    $theme_name = $theme->get('Name');

    // Verifica se o tema atual está na lista e adiciona a classe correspondente
    if (array_key_exists($theme_name, $themes_to_classes)) {
        $classes[] = $themes_to_classes[$theme_name];
    }

    return $classes;
}
add_filter('body_class', 'adicionar_classes_para_tematicas');

function glossario_ninja_salvar_seo_meta($post_id, $seo_data) {
write_log("Meta dados SEO");
write_log($seo_data);
    // Verifica se Yoast SEO está ativo
    if (defined('WPSEO_VERSION')) {
        // Atualiza os campos de meta do Yoast SEO
        update_post_meta($post_id, '_yoast_wpseo_focuskw', $seo_data['keyword_seo']);
        update_post_meta($post_id, '_yoast_wpseo_title', $seo_data['titulo_seo']);
        update_post_meta($post_id, '_yoast_wpseo_metadesc', $seo_data['description_seo']);
    }
    // Verifica se Rank Math está ativo
    elseif (defined('RANK_MATH_FILE')) {
        // Atualiza os campos de meta do Rank Math
        update_post_meta($post_id, 'rank_math_focus_keyword', $seo_data['keyword_seo']);
        update_post_meta($post_id, 'rank_math_title', $seo_data['titulo_seo']);
        update_post_meta($post_id, 'rank_math_description', $seo_data['description_seo']);
    }
    else {
        // Nenhum dos plugins está ativo
        return 'Nenhum plugin SEO compatível está ativo.';
    }
    
    return 'Dados de SEO salvos com sucesso.';
}

function capitalize_first_letter($string) {
    // Verifica se o termo tem mais de uma palavra
    $words = explode(' ', $string);
    
    // Capitaliza apenas a primeira letra da primeira palavra
    $words[0] = ucfirst($words[0]);
    
    // Reúne as palavras em uma string e retorna
    return implode(' ', $words);
}

function check_wp_cron_status() {
    if (defined('DISABLE_WP_CRON') && DISABLE_WP_CRON) {
        add_action('admin_notices', 'show_wp_cron_disabled_notice');
    }
}

function show_wp_cron_disabled_notice() {
    ?>
    <div class="notice notice-warning is-dismissible">
        <p><?php _e('O WP-Cron está desativado. Para ativar, veja <a href="https://www.youtube.com/watch?v=FmMozxkGLQ4" target="_blank">aqui como ativar o cron</a>.', 'text-domain'); ?></p>
    </div>
    <?php
}
	




?>