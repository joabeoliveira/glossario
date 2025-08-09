<?php
// Função para registrar o post type "Glossário"
function glossario_post_type(){
    $labels = array(
        'name' => __('Glossário', 'glossario-ninja'),
        'singular_name' => __('Termo', 'glossario-ninja'),
        'menu_name' => __('Glossário', 'glossario-ninja'),
        'all_items' => __('Todos os Termos', 'glossario-ninja'),
        'add_new' => __('Adicionar Novo', 'glossario-ninja'),
        'add_new_item' => __('Adicionar Novo Termo', 'glossario-ninja'),
        'edit_item' => __('Editar Termo', 'glossario-ninja'),
        'new_item' => __('Novo Termo', 'glossario-ninja'),
        'view_item' => __('Visualizar Termo', 'glossario-ninja'),
        'search_items' => __('Buscar Termos', 'glossario-ninja'),
        'not_found' => __('Nenhum termo encontrado', 'glossario-ninja'),
        'not_found_in_trash' => __('Nenhum termo encontrado na lixeira', 'glossario-ninja'),
        'featured_image' => __('Imagem Destacada', 'glossario-ninja'),
        'set_featured_image' => __('Definir Imagem Destacada', 'glossario-ninja'),
        'remove_featured_image' => __('Remover Imagem Destacada', 'glossario-ninja'),
        'use_featured_image' => __('Usar como Imagem Destacada', 'glossario-ninja'),
        'archives' => __('Arquivos de Termos', 'glossario-ninja'),
        'insert_into_item' => __('Inserir no Termo', 'glossario-ninja'),
        'uploaded_to_this_item' => __('Enviado para este Termo', 'glossario-ninja'),
        'filter_items_list' => __('Filtrar lista de termos', 'glossario-ninja'),
        'items_list_navigation' => __('Navegação da lista de termos', 'glossario-ninja'),
        'items_list' => __('Lista de Termos', 'glossario-ninja'),
        'attributes' => __('Atributos dos Termos', 'glossario-ninja'),
    );
    
    $args = array(
        'labels' => $labels,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'capability_type' => 'post',
        'hierarchical' => false,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-admin-site',
        'supports' => array('title', 'editor', 'author', 'custom-fields', 'thumbnail'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'glossario'),
        'exclude_from_search' => true,
        'author' => true,

    );

    register_post_type('glossario', $args);
}
add_action('init', 'glossario_post_type');

// Adiciona os metadados estruturados do glossário
function add_glossario_seo_metadata(){
    global $post;

    // Verifica se o objeto $post está definido e se é do tipo "Glossário"
    if (isset($post) && 'glossario' === $post->post_type) {

        $post_id = get_the_ID(); // Obtém o ID do post atual
        $author_id = get_post_field('post_author', $post_id); // Obtém o ID do autor do post
        $author_name = get_the_author_meta('display_name', $author_id); // Obtém o nome do autor
        $meta_data = array(
            '@context' => 'https://schema.org',
            '@type' => 'DefinedTerm',
            'name' => get_the_title(),
            'description' => wp_strip_all_tags(get_the_excerpt()),
            'url' => get_permalink(),
            'image' => '', // Insira a URL da imagem do glossário, se aplicável
        );

        echo '<script type="application/ld+json">' . wp_json_encode($meta_data) . '</script>';
    }
}
add_action('wp_head', 'add_glossario_seo_metadata');

// Função para registrar a taxonomia "Alfabeto" para o post type "Glossário"
function glossario_register_taxonomy_alfabeto(){
    $labels = array(
        'name' => __('Alfabeto', 'glossario-ninja'),
        'singular_name' => __('Letra', 'glossario-ninja'),
        'search_items' => __('Buscar Letras', 'glossario-ninja'),
        'popular_items' => __('Letras Populares', 'glossario-ninja'),
        'all_items' => __('Todas as Letras', 'glossario-ninja'),
        'edit_item' => __('Editar Letra', 'glossario-ninja'),
        'update_item' => __('Atualizar Letra', 'glossario-ninja'),
        'add_new_item' => __('Adicionar Nova Letra', 'glossario-ninja'),
        'new_item_name' => __('Novo Nome de Letra', 'glossario-ninja'),
        'separate_items_with_commas' => __('Separar as Letras com vírgulas', 'glossario-ninja'),
        'add_or_remove_items' => __('Adicionar ou Remover Letras', 'glossario-ninja'),
        'choose_from_most_used' => __('Escolher entre as Letras mais usadas', 'glossario-ninja'),
        'not_found' => __('Nenhuma Letra encontrada', 'glossario-ninja'),
        'menu_name' => __('Alfabeto', 'glossario-ninja'),
    );

    $args = array(
        'labels' => $labels,
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'alfabeto'),
        'show_in_rest' => true,
    );
    register_taxonomy('alfabeto', 'glossario', $args);
}
add_action('init', 'glossario_register_taxonomy_alfabeto');

// Função para exibir a página de configurações
function glossario_configuracoes_page(){
    // Verifique se o usuário tem permissão para acessar a página
    if (!current_user_can('manage_options')) {
        return;
    }

    // Verifique se o formulário foi enviado
    if (isset($_POST['glossario_configuracoes_submit'])) {
        // Salvar as configurações enviadas
        update_option('glossario_titulo', sanitize_text_field($_POST['glossario_titulo']));
        update_option('glossario_descricao', sanitize_textarea_field($_POST['glossario_descricao']));
        update_option('glossario_cor_fundo', sanitize_text_field($_POST['glossario_cor_fundo']));
        update_option('glossario_cor_botao', sanitize_text_field($_POST['glossario_cor_botao']));
        update_option('taxonomy_selecionada', sanitize_text_field($_POST['taxonomy_selecionada']));
        update_option('habilitar_auto_publicacao', sanitize_text_field($_POST['habilitar_auto_publicacao']));
        update_option('api_chat_gpt', sanitize_text_field($_POST['api_chat_gpt']));
        update_option('api_space_serp', sanitize_text_field($_POST['api_space_serp']));
        update_option('idioma_serp_seo', sanitize_text_field($_POST['idioma_serp_seo']));
        update_option('habilitar_cron', sanitize_text_field($_POST['habilitar_cron']));
	    update_option('agendamento_glossario', sanitize_text_field($_POST['agendamento_glossario']));
	    
	    
        // Exibir uma mensagem de sucesso
        echo '<div class="notice notice-success is-dismissible"><p>' . __('Configurações salvas com sucesso!', 'glossario-ninja') . '</p></div>';
    }

    // Recuperar as configurações armazenadas
    $glossario_titulo = get_option('glossario_titulo');
    $glossario_descricao = get_option('glossario_descricao');
    $glossario_cor_fundo = get_option('glossario_cor_fundo');
    $glossario_cor_botao = get_option('glossario_cor_botao');
    $glossario_tax = get_option('taxonomy_selecionada');
    $habilitar_auto_publicacao = get_option('habilitar_auto_publicacao');
    $api_chat_gpt = get_option('api_chat_gpt');
    $api_space_serp = get_option('api_space_serp');
    $idioma_serp_seo = get_option('idioma_serp_seo');
    $habilitar_cron = get_option('habilitar_cron');
	$agendamento_glossario = get_option('agendamento_glossario');

    $current_url = add_query_arg('act', 'gerar_alfabeto', $_SERVER['REQUEST_URI']);
    if (isset($_GET['act']) && $_GET['act'] === 'gerar_alfabeto') {
        criar_termos_alfabeto();

        echo '<script type="text/javascript">';
        echo 'alert("Termos do alfabeto criados com sucesso!");';
        echo '</script>';

    }
    ?>
    <div class="wrap">
    <img class="mt-5 mb-5" src="<?php echo plugin_dir_url(__FILE__) . '../assets/img/logo.png'; ?>" alt="Logo" style="width: 600px;margin:20px 0 20px 0">

        <h1><?php _e('Configurações do Glossário', 'glossario-ninja'); ?></h1>

        <form method="post">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="glossario_titulo"><?php _e('Título do Glossário', 'glossario-ninja'); ?></label></th>
                    <td><input type="text" name="glossario_titulo" id="glossario_titulo" class="regular-text" value="<?php echo esc_attr($glossario_titulo); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="glossario_descricao"><?php _e('Descrição do Glossário', 'glossario-ninja'); ?></label></th>
                    <td><textarea name="glossario_descricao" id="glossario_descricao" rows="5" class="regular-text"><?php echo esc_textarea($glossario_descricao); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row"><label for="glossario_cor_fundo"><?php _e('Cor do Fundo (Hexadecimal)', 'glossario-ninja'); ?></label></th>
                    <td><input type="text" name="glossario_cor_fundo" id="glossario_cor_fundo" class="regular-text" value="<?php echo esc_attr($glossario_cor_fundo); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="glossario_cor_botao"><?php _e('Cor do Botão (Hexadecimal)', 'glossario-ninja'); ?></label></th>
                    <td><input type="text" name="glossario_cor_botao" id="glossario_cor_botao" class="regular-text" value="<?php echo esc_attr($glossario_cor_botao); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="glossario_categoria"><?php _e('Qual categoria você irá importar', 'glossario-ninja'); ?></label></th>
                    <td>
                        <?php
                        $terms = get_terms(
                            array(
                                'taxonomy' => 'alfabeto',
                                'hide_empty' => false,
                            )
                        );

                        if (!empty($terms) && !is_wp_error($terms)) {
                            echo '<select class="regular-text" name="taxonomy_selecionada">';
                            echo '<option value="desabilitado">' . __('Desabilitado', 'glossario-ninja') . '</option>';

                            foreach ($terms as $term) {
                                $selected = ($glossario_tax === $term->slug) ? 'selected' : ''; // Verifica se o termo está selecionado
                                echo '<option value="' . $term->slug . '" ' . $selected . '>' . $term->name . '</option>';
                            }

                            echo '</select>';
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="glossario_cor_botao"><?php _e('Auto Publicação na Importação?', 'glossario-ninja'); ?></label></th>
                    <td>
                        <select name="habilitar_auto_publicacao" class="regular-text">
                            <option value="desabilitado" <?php selected($habilitar_auto_publicacao, 'desabilitado'); ?>><?php _e('Desabilitado', 'glossario-ninja'); ?></option>
                            <option value="sim" <?php selected($habilitar_auto_publicacao, 'sim'); ?>><?php _e('Sim', 'glossario-ninja'); ?></option>
                            <option value="nao" <?php selected($habilitar_auto_publicacao, 'nao'); ?>><?php _e('Não', 'glossario-ninja'); ?></option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th scope="row"><label for="agendamento_glossario"><?php _e('Agendamento de Termo de Glossário', 'glossario-ninja'); ?></label></th>
                    <td>
                        <select name="agendamento_glossario" class="regular-text">
                            <option value="desativado" <?php selected($agendamento_glossario, 'desativado'); ?>><?php _e('Desativado', 'glossario-ninja'); ?></option>
                            <option value="1" <?php selected($agendamento_glossario, '1'); ?>><?php _e('Agendar 1 Glossário por dia', 'glossario-ninja'); ?></option>
                            <option value="2" <?php selected($agendamento_glossario, '2'); ?>><?php _e('Agendar 2 Glossários por dia', 'glossario-ninja'); ?></option>
                            <option value="3" <?php selected($agendamento_glossario, '3'); ?>><?php _e('Agendar 3 Glossários por dia', 'glossario-ninja'); ?></option>
                            <option value="4" <?php selected($agendamento_glossario, '4'); ?>><?php _e('Agendar 4 Glossários por dia', 'glossario-ninja'); ?></option>
                            <option value="5" <?php selected($agendamento_glossario, '5'); ?>><?php _e('Agendar 5 Glossários por dia', 'glossario-ninja'); ?></option>
                            <option value="6" <?php selected($agendamento_glossario, '6'); ?>><?php _e('Agendar 6 Glossários por dia', 'glossario-ninja'); ?></option>
                            <option value="7" <?php selected($agendamento_glossario, '7'); ?>><?php _e('Agendar 7 Glossários por dia', 'glossario-ninja'); ?></option>
                            <option value="8" <?php selected($agendamento_glossario, '8'); ?>><?php _e('Agendar 8 Glossários por dia', 'glossario-ninja'); ?></option>
                            <option value="9" <?php selected($agendamento_glossario, '9'); ?>><?php _e('Agendar 9 Glossários por dia', 'glossario-ninja'); ?></option>
                            <option value="10" <?php selected($agendamento_glossario, '10'); ?>><?php _e('Agendar 10 Glossários por dia', 'glossario-ninja'); ?></option>
                        </select>
                    </td>
                </tr>


                <tr>
                    <th scope="row"><label for="glossario_api_chat_gpt"><?php _e('API do Chat GPT', 'glossario-ninja'); ?></label></th>
                    <td><input type="text" name="api_chat_gpt" id="api_chat_gpt" class="regular-text" value="<?php echo esc_attr($api_chat_gpt); ?>">
                    <a href="https://platform.openai.com/" target="_blank">Link para API para Gerar API do Chat GPT</a>
                    </td>

                </tr>

                <tr>
                    <th scope="row"><label for="glossario_cor_botao"><?php _e('Ferramenta para Gerar Glossário', 'glossario-ninja'); ?></label></th>
                    <td>
                        <a style="background: #4caf50;padding: 5px 15px;border-radius: 50px;color:#fff;text-decoration: none;font-size:13px;" class="" target="_blank" href="https://plugins.escolaninjawp.com.br/gerador-de-glossario">Abrir Ferramenta</a>
                    </td>
                </tr>

                <tr>
                    <th scope="row"><label for="glossario_cor_botao"><?php _e('URL para Cron Externo', 'glossario-ninja'); ?></label></th>
                    <td>
			            <?php
				            // Obter a URL do site
				            $site_url = home_url();
				            // Adicionar o parâmetro de cron à URL
				            $cron_url = $site_url . "/wp-admin/admin-ajax.php?action=exec_cron_chat_gpt";
			            ?>
                        <p><?php echo esc_url($cron_url); ?></p>
                    </td>
                </tr>

                <tr>
                    <th scope="row"><label for="titulo"><?php _e('Categorias', 'glossario-ninja'); ?></label></th>
                    <td>
                        <?php echo '<a href="' . esc_url($current_url) . '">Criar Alfabeto</a>'; ?>

                    </td>
                </tr>


                <tr>
                    <th scope="row"><label for="titulo"><?php _e('API Space Serp (Opcional)', 'glossario-ninja'); ?></label></th>
                    <td><input type="text" name="api_space_serp" id="api_space_serp" class="regular-text" value="<?php echo esc_attr($api_space_serp); ?>">
                    <a href="https://www.dealify.com/spaceserp/?deal=escola.ninja%20wp" target="_blank">Clique aqui para comprar sua API LIFETIME</a>
                    </td>

                </tr>

                <tr>
                    <th scope="row"><label for="glossario_cor_botao"><?php _e('Analisar Rank dos Glossários com Space Serp API', 'glossario-ninja'); ?></label></th>
                    <td>
                        <a class="analisar_rank_glossario" href="#"><?php _e('Analisar agora', 'glossario-ninja'); ?></a>
                    </td>
                </tr>

                <tr>
                    <th scope="row"><label for="titulo"><?php _e('Idioma da SERP - SEO', 'glossario-ninja'); ?></label></th>
                <td>
                    <select name="idioma_serp_seo" class="regular-text">
                        <option value="desabilitado" <?php selected($idioma_serp_seo, 'desabilitado'); ?>><?php _e('Desabilitado', 'glossario-ninja'); ?></option>
                        <option value="br" <?php selected($idioma_serp_seo, 'br'); ?>><?php _e('Português do Brasil', 'glossario-ninja'); ?></option>
                        <option value="eua" <?php selected($idioma_serp_seo, 'eua'); ?>><?php _e('Americano - EUA', 'glossario-ninja'); ?></option>
                        <option value="pt" <?php selected($idioma_serp_seo, 'eua'); ?>><?php _e('Espanhol', 'glossario-ninja'); ?></option>
                    </select>
                </td>
                </tr>

                <tr>
                    <th scope="row"><label for="glossario_cor_botao"><?php _e('Cron Habilitado  = Sistema irá funcionar normal. <br/><br/> Cron Desabilitado = O conteúdo não sera criado (ótimo para possíveis manutenções)', 'glossario-ninja'); ?></label></th>
                    <td>
                    <select name="habilitar_cron" class="regular-text">
                        <option value="sim" <?php selected($habilitar_cron, 'sim'); ?>><?php _e('Habilitar o cron', 'glossario-ninja'); ?></option>
                        <option value="nao" <?php selected($habilitar_cron, 'nao'); ?>><?php _e('Desabilitar o cron', 'glossario-ninja'); ?></option>
                    </select>
                    </td>
                </tr>

            </table>
            <p class="submit">
                <input type="submit" name="glossario_configuracoes_submit" class="button button-primary" value="<?php _e('Salvar Configurações', 'glossario-ninja'); ?>">
            </p>
        </form>
    </div>

    <?php
}

// Função para adicionar o submenu de configurações ao menu do post type "Glossario"
function glossario_menu_configuracoes(){
    // Adicione o submenu de configurações usando a função add_submenu_page()
    add_submenu_page(
        'edit.php?post_type=glossario', // Slug do post type Glossario
        'Configurações', // Título da página de configurações
        'Configurações', // Título do menu
        'manage_options', // Capacidade necessária para acessar a página de configurações
        'glossario-configuracoes', // Slug da página de configurações
        'glossario_configuracoes_page' // Função que exibe a página de configurações
    );
}
// Adicione a ação para adicionar o submenu de configurações
add_action('admin_menu', 'glossario_menu_configuracoes');

function glossario_menu_chat_gpt(){
    // Adicione o submenu de configurações usando a função add_submenu_page()
    add_submenu_page(
        'edit.php?post_type=glossario', // Slug do post type Glossario
        'Gerador de Glossário', // Título da página de configurações
        'Gerador de Glossário', // Título do menu
        'manage_options', // Capacidade necessária para acessar a página de configurações
        'gerador-glossario', // Slug da página de configurações
        'gerador_glossario_callback' // Função que exibe a página de configurações
    );
}
// Adicione a ação para adicionar o submenu de configurações
add_action('admin_menu', 'glossario_menu_chat_gpt');

// Função para adicionar o submenu de configurações ao menu do post type "Glossario"
function glossario_menu_configuracoes_importacao(){
    // Adicione o submenu de configurações usando a função add_submenu_page()
    add_submenu_page(
        'edit.php?post_type=glossario', // Slug do post type Glossario
        'Importação', // Título da página de configurações
        'Importação', // Título do menu
        'manage_options', // Capacidade necessária para acessar a página de configurações
        'glossario-importacao', // Slug da página de configurações
        'glossario_importacao_page' // Função que exibe a página de configurações
    );

    add_submenu_page(
        'edit.php?post_type=glossario', // Slug do post type Glossario
        'Log de Importação', // Título da página de configurações
        'Log de Importação', // Título do menu
        'manage_options', // Capacidade necessária para acessar a página de configurações
        'glossario-log-importacao', // Slug da página de configurações
        'glossario_log_importacao' // Função que exibe a página de configurações
    );
	
	
	add_submenu_page(
		'edit.php?post_type=glossario', // Slug do post type Glossario
		'Glossário Rank Tracker', // Título da página de configurações
		'Glossário Rank Tracker', // Título do menu
		'manage_options', // Capacidade necessária para acessar a página de configurações
		'glossario_rank_tracker', // Slug da página de configurações
		'glossario_rank_tracker' // Função que exibe a página de configurações
	);
}
// Adicione a ação para adicionar o submenu de configurações
add_action('admin_menu', 'glossario_menu_configuracoes_importacao');

function glossario_rank_tracker(){
    ?>
     <div class="wrap">
    <h1><?php _e('Glossário Rank Tracker SEO', 'glossario-ninja'); ?></h1>
         <p>Aqui você irá visualizar o posiciomento do Google de cada item de glossário criado. Essa analise será feita 1x por semana.</p>
         <?php
	         
	         global $wpdb;
	         
	         // Busca posts do tipo 'glossario'
	         $query = new WP_Query(array(
		         'post_type' => 'glossario',
		         'posts_per_page' => -1  // Seleciona todos os posts
	         ));
	         
	         echo '<table class="wp-list-table widefat fixed striped">';
	         echo '<thead>';
	         echo '<tr>';
	         echo '<th>ID</th>';
	         echo '<th>Palavra-chave Analisada</th>';
	         echo '<th>Posição no Google</th>';
	         echo '<th>Data da Análise</th>';
	         echo '</tr>';
	         echo '</thead>';
	         echo '<tbody>';
	         
	         while ($query->have_posts()) {
		         $query->the_post();
		         $post_id = get_the_ID();
		         
		         // Aqui você precisa adaptar para buscar as informações de posição no Google e a data da análise
		         $posicao_google = get_post_meta($post_id, 'posicao_google', true);
                 if($posicao_google == ""){
                     $posicao_google = "Agurdando 1º Analise";
                 }
                 
		         $data_analise = get_post_meta($post_id, 'data_checagem', true);
                 $data_analise = date('d/m/Y',strtotime($data_analise));
                 
                 if($data_analise == ""){
	                 $data_analise = "Essa KW não foi analisada";
                 }
		         
		         echo '<tr>';
		         echo '<td>' . esc_html($post_id) . '</td>';
		         echo '<td>' . esc_html(get_the_title()) . '</td>';
		         echo '<td>' . esc_html($posicao_google) . '</td>';
		         echo '<td>' . esc_html($data_analise) . '</td>';
		         echo '</tr>';
	         }
	         
	         echo '</tbody>';
	         echo '</table>';
	         echo '</div>';
	         
	         // Reseta o loop global de posts
	         wp_reset_postdata();
         ?>
     </div>
        <?php
}

function glossario_log_importacao() {
    $current_url = add_query_arg('act', 'deletar-log-importacao', $_SERVER['REQUEST_URI']);
    global $wpdb;
    $table_name = $wpdb->prefix . 'chat_gpt_glossarios'; // Substitua 'your_table_name' pelo nome real da tabela
    $data = $wpdb->get_results("SELECT * FROM $table_name");

    if (isset($_GET['act']) && $_GET['act'] === 'deletar-log-importacao') {
        $wpdb->query("DELETE FROM $table_name");
        echo '<script type="text/javascript">';
        echo 'alert("Log de importação apagado com sucesso");';
        echo '</script>';
    }
    ?>

          <div class="wrap">
    <h1><?php _e('Log de Importação', 'glossario-ninja'); ?></h1>
              <a style="background:indianred;padding: 10px;color:white;margin: 10px 0;display: inline-block;text-decoration: none;" href="<?php echo $current_url; ?>">Apagar Log de Importação</a>
    <?php

    echo '<table class="data-table" style="border-collapse: collapse; width: 100%; text-align: left;">';
    echo '<thead>';
    echo '<tr>';
    echo '<th style="padding: 8px; border: 1px solid #ddd;">ID</th>';
	echo '<th style="padding: 8px; border: 1px solid #ddd;">Nicho</th>';
	echo '<th style="padding: 8px; border: 1px solid #ddd;">Modelo Chat GPT</th>';
    echo '<th style="padding: 8px; border: 1px solid #ddd;">Quantidade de Tokens</th>';
    echo '<th style="padding: 8px; border: 1px solid #ddd;">Estilo</th>';
    echo '<th style="padding: 8px; border: 1px solid #ddd;">Título do Glossário</th>';
    echo '<th style="padding: 8px; border: 1px solid #ddd;">Categoria do Glossário</th>';
    echo '<th style="padding: 8px; border: 1px solid #ddd;">Idioma</th>';
    echo '<th style="padding: 8px; border: 1px solid #ddd;">Data agendamento</th>';
	    
	    echo '<th style="padding: 8px; border: 1px solid #ddd;">Log de erro</th>';
    echo '<th style="padding: 8px; border: 1px solid #ddd;">Status</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    foreach ($data as $row) {
        echo '<tr>';
    echo '<td style="padding: 8px; border: 1px solid #ddd;">' . $row->id . '</td>';
    echo '<td style="padding: 8px; border: 1px solid #ddd;">' . $row->nicho . '</td>';
    echo '<td style="padding: 8px; border: 1px solid #ddd;">' . $row->modelo_chat_gpt . '</td>';
		echo '<td style="padding: 8px; border: 1px solid #ddd;">' . $row->quantidade_tokens . '</td>';
        echo '<td style="padding: 8px; border: 1px solid #ddd;">' . $row->estilo . '</td>';
        echo '<td style="padding: 8px; border: 1px solid #ddd;">' . $row->titulo_glossario . '</td>';
        echo '<td style="padding: 8px; border: 1px solid #ddd;">' . $row->cat_glossario . '</td>';
        echo '<td style="padding: 8px; border: 1px solid #ddd;">' . $row->idioma . '</td>';
	    $date = strtotime($row->agendamento_glossario);
	    echo '<td style="padding: 8px; border: 1px solid #ddd;">' . ($date ? date('d/m/Y H:i:s', $date) : 'Imediato') . '</td>';
	    
	    echo '<td style="padding: 8px; border: 1px solid #ddd;">' . $row->error_log . '</td>';
        echo '<td style="padding: 8px; border: 1px solid #ddd;">' . $row->status . '</td>';
        echo '</tr>';
    }
    echo '</tbody>';
    echo '</table>';
    ?>
          </div>
    <?php
}

// Chame a função para exibir a tabela de dados
function glossario_importacao_page(){
    // Exibir o formulário com a opção de escolher o arquivo CSV
    echo '<div class="wrap">';
    echo '<h1>' . __('Importação de Glossário', 'glossario-ninja') . '</h1>';
    echo '<p>' . __('Selecione o seu arquivo CSV com as colunas (Título, Descrição e Letra) para que possamos importar.', 'glossario-ninja') . '</p>';
    echo '<form method="post" enctype="multipart/form-data" class="form-import">';
    echo '<input type="file" name="csv_file" accept=".csv" onchange="displayFileName(this)">';
    echo '<span id="selectedFileName"></span>'; // Para exibir o nome do arquivo escolhido
    echo '<input type="submit" name="import" value="' . __('Importar Glossário', 'glossario-ninja') . '">';
    echo '</form>';
    echo '</div>';

    // Verificar se um arquivo foi enviado
    if (isset($_POST['import']) && !empty($_FILES['csv_file']['tmp_name'])) {
        // Obtenha a configuração de auto publicação
        $habilitar_auto_publicacao = get_option('habilitar_auto_publicacao');

        // Definir o status do post com base na configuração
        if ($habilitar_auto_publicacao === 'nao') {
            $post_status = 'draft'; // Se estiver definido como 'nao', o post fica como rascunho
        } else {
            $post_status = 'publish'; // Se estiver definido como 'sim' ou 'desabilitado', o post é publicado
        }

        // Ler o arquivo CSV
        $csv_file = $_FILES['csv_file']['tmp_name'];

        // Abre o arquivo para leitura
        $handle = fopen($csv_file, 'r');

        if ($handle !== false) {
            // Pular a primeira linha (cabeçalho)
            fgetcsv($handle, 0, ',');

            // Exibir os dados do CSV antes de confirmar a importação
            echo '<h2>A planilha exportada foi:</h2>';
            echo '<table border="1">';
            echo '<tr><th>Título</th><th>Descrição</th><th>Letra</th></tr>';

            // Iterar pelas linhas do arquivo CSV
            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                $titulo = isset($row[0]) ? $row[0] : '';
                $descricao = isset($row[1]) ? $row[1] : '';
                $letra = isset($row[2]) ? $row[2] : '';

                // Remover aspas duplas do início e do final da descrição
                $descricao = trim($descricao, '"');

                // Exibir os dados na tabela
                echo "<tr><td>$titulo</td><td>$descricao</td><td>$letra</td></tr>";

                // Criar um novo post
                $post_data = array(
                    'post_title' => $titulo,
                    'post_content' => $descricao,
                    'post_type' => 'glossario',
                    'post_status' => $post_status, // Definir o status dinamicamente
                );
                $post_id = wp_insert_post($post_data);

                $term = get_term_by('slug', $letra, 'alfabeto'); // Obtém o objeto do termo com base no slug

                if ($term) {
                    $term_id = $term->term_id; // Obtém o ID do termo

                    wp_set_post_terms($post_id, $term_id, 'alfabeto'); // Atribui o termo ao post
                }
            }

            echo '</table>'; // Fechar a tabela

            // Fechar o arquivo após a leitura
            fclose($handle);

            // Exibir uma mensagem de sucesso
            echo '<script>alert("Importação realizada com sucesso!");</script>';
        } else {
            // Exibir mensagem de erro se não for possível abrir o arquivo CSV
            echo '<p style="color: red;">Erro ao abrir o arquivo CSV.</p>';
        }
    }
    ?>
    <script>
        // Função para exibir o nome do arquivo escolhido
        function displayFileName(input) {
            var fileName = input.files[0].name;
            document.getElementById('selectedFileName').innerHTML = 'Arquivo selecionado: ' + fileName;
        }
    </script>
    <?php
}

function alterar_template_taxonomia_alfabeto($template){
    if (is_tax('alfabeto')) {
        // Não deixa o elementor After o template.
        add_filter('elementor/theme/do_location', '__return_false');

        $template = plugin_dir_path(__FILE__) . 'tax-alfabeto.php';
        if (file_exists($template)) {
            return $template;
        }
    }

    return $template; // Retorna o template padrão se nenhuma condição for atendida
}
add_filter('template_include', 'alterar_template_taxonomia_alfabeto');


function disable_elementor_layout_for_taxonomy() {
    if (is_tax('alfabeto')) {
        add_filter('elementor/theme/do_location', '__return_false');
    }
}
add_action('template_redirect', 'disable_elementor_layout_for_taxonomy');


function get_custom_post_type_template($archive_template){
    global $post;

    if (is_archive() && get_post_type($post) == 'glossario'){
        $archive_template  = plugin_dir_path(__FILE__) . '/tax-alfabeto.php';
    }
    return $archive_template ;
}
add_filter('archive_template', 'get_custom_post_type_template');

function gerador_glossario_callback(){
    ?>

    <div class="wrap">
        <h1><?php _e('Importar Glossário com Chat GPT (BETA)', 'glossario-ninja'); ?></h1>
        <p>Essa ferramenta irá Gerar os Glossários para você automaticamente. Ela ainda esta em Beta.</p>

        <form method="post" class="form_gerador_glossario" enctype="multipart/form-data">
            <div class="msg_status"></div>
            <table class="form-table">

                <tr>
                    <th scope="row"><label for="modelo"><?php _e('Qual seu Nicho / Área de atuação:', 'glossario-ninja'); ?></label></th>
                    <td>
                        <input type="text" name="nicho" class="widefat">
                    </td>
                </tr>
                
                
                <tr>
                    <th scope="row"><label for="modelo"><?php _e('Modelo do Chat GPT:', 'glossario-ninja'); ?></label></th>
                    <td>
                        <select name="modelo" id="modelo" class="widefat">
                            <option value="">Selecione o seu Modelo</option>
                            <option value="gpt-3.5-turbo"><?php _e('Versãop Chat GPT 3.5 Turbo - (4096 K)', 'glossario-ninja'); ?></option>
                            <option value="gpt-4o-mini"><?php _e('Versão CHAT GPT 4o Mini', 'glossario-ninja'); ?></option>

                        </select>
                    </td>
                </tr>

                <tr>
                    <th scope="row"><label for="modelo"><?php _e('Quantidade de Tokens:', 'glossario-ninja'); ?></label></th>
                    <td>
                        <select name="tokens" id="tokens" class="widefat">
                            <option value="">Selecione a quantidade</option>
                            <option value="1024"><?php _e('1024', 'glossario-ninja'); ?></option>
                            <option value="2048"><?php _e('2048', 'glossario-ninja'); ?></option>
                            <option value="4000"><?php _e('3500', 'glossario-ninja'); ?></option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th scope="row"><label for="modelo"><?php _e('Estilo:', 'glossario-ninja'); ?></label></th>
                    <td>
                        <select name="estilo" id="estilo" class="widefat">
                            <option value="">Selecione uma opção </option>
                            <option value="profissional"><?php _e('Profissional', 'glossario-ninja'); ?></option>
                            <option value="criativo"><?php _e('Criativo', 'glossario-ninja'); ?></option>
                            <option value="técnico"><?php _e('Técnico', 'glossario-ninja'); ?></option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th scope="row"><label for="modelo"><?php _e('Idioma:', 'glossario-ninja'); ?></label></th>
                    <td>
                        <select name="idioma" id="idioma" class="widefat">
                            <option value="">Selecione uma opção </option>
                            <option value="Português do Brasil"><?php _e('Português do Brasil', 'glossario-ninja'); ?></option>
                            <option value="Espanhol"><?php _e('Espanhol', 'glossario-ninja'); ?></option>
                            <option value="Inglês"><?php _e('Inglês', 'glossario-ninja'); ?></option>
                            <option value="Português de Portugal"><?php _e('Português de Portugal', 'glossario-ninja'); ?></option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th scope="row"><label for="titulo"><?php _e('Instrução Personalizada', 'glossario-ninja'); ?></label></th>
                    <td><textarea name="prompt_chat_gpt" id="prompt_chat_gpt" rows="5" class="regular-text"></textarea>
                        <p>Caso você queira use este campo como Instrução Personalizada: Ele não é obrigatório. Aqui você pode inserir a forma de ecrita, tamanho dos parafragos etc. Essa opção pode não ser 100% Precisa.</p>
                    </td>

                </tr>
                <tr>
                    <th scope="row"><label for="titulo"><?php _e('Selecione seu arquivo de Glossário:', 'glossario-ninja'); ?></label></th>
                    <td>
                        <input type="file" class="widefat" name="csv_file">
                    </td>
                </tr>

            </table>

            <p class="submit">
                <input type="submit" value="<?php _e('Cadastrar o meu Plano de Glossário', 'glossario-ninja'); ?>" class="button-primary">
            </p>
        </form>
    </div>
    <?php
}