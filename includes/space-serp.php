<?php
// Função para agendar o cron dinâmico
function schedule_dynamic_cron() {

    if (isset($_POST['action']) && $_POST['action'] == "analise_seo_space_serp") {
        if (!wp_next_scheduled('analise_seo_space_serp_cron')) {
            write_log("CRON CRIADO");
            wp_schedule_event(time(), 'hourly', 'analise_seo_space_serp_cron');
        }
    }
$api_space_serp = get_option('api_space_serp');

}
add_action('wp', 'schedule_dynamic_cron');
	
	
	
	function schedule_dynamic_cron_on_api_check() {
		$api_space_serp = get_option('api_space_serp');
		
		// Verifica se a chave API está configurada e não está vazia
		if (!empty($api_space_serp)) {
			if (!wp_next_scheduled('analise_seo_space_serp_cron')) {
				// Não há um cron agendado, então agenda um novo evento
				wp_schedule_event(time(), 'hourly', 'analise_seo_space_serp_cron');
				write_log("CRON CRIADO: Agendamento realizado com sucesso.");
			}
		} else {
			// A chave API está vazia ou não configurada, cancela o cron se estiver agendado
			$timestamp = wp_next_scheduled('analise_seo_space_serp_cron');
			if ($timestamp) {
				wp_unschedule_event($timestamp, 'analise_seo_space_serp_cron');
				write_log("CRON CANCELADO: Chave API não configurada.");
			}
		}
	}
	
	add_action('admin_init', 'schedule_dynamic_cron_on_api_check');




// Função para remover o cron dinâmico
function remove_dynamic_cron() {
    wp_clear_scheduled_hook('analise_seo_space_serp_cron');
}

// Função do cron
	function analise_seo_space_serp_cron() {
		$args = array(
			'post_type'      => 'glossario',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'meta_query'     => array(
				'relation' => 'OR',  // Combina as condições com um "OU"
				array(
					'key'     => 'data_checagem',
					'compare' => 'NOT EXISTS'  // A chave não existe
				),
				array(
					'key'     => 'data_checagem',
					'value'   => date('Y-m-d'),
					'compare' => '!=', // Diferente da data de hoje
					'type'    => 'DATE'
				),
				array(
					'key'     => 'data_checagem',
					'value'   => "",
					'compare' => '=', // Diferente da data de hoje
				)
			)
		);
		
		
		$posts = get_posts($args);
		
		write_log($posts);
		
		foreach ($posts as $post) {
			setup_postdata($post);
			$post_title = get_the_title($post);
			$post_id = $post->ID;
			$post_url = get_permalink($post);
			
			// Realizar a análise do SEO e obter a posição atual no Google
			$resultado_seo = analise_seo_posts($post_title, $post_url);
			write_log("DEBUG API SPACE SRP");
			write_log($resultado_seo);
			
			$posicao_google = $resultado_seo['position'] ?? "Ainda Não esta no TOP 100 do Google";
			$data_analise = date('Y-m-d');
			
			// Obter o histórico de posições salvo ou criar um array vazio se não existir
			$historico_posicoes = get_post_meta($post_id, 'posicao_google', true);
			$historico_posicoes = !empty($historico_posicoes) ? json_decode($historico_posicoes, true) : [];
			
			// Adicionar um novo registro de histórico com a data atual e a posição no Google
			$novo_registro = array(
				'data_checagem' => $data_analise,
				'posicao'       => $posicao_google
			);
			
			$historico_posicoes[] = $novo_registro;
			
			// Salvar o histórico atualizado no campo de metadados 'posicao_google'
			update_post_meta($post_id, 'posicao_google', $posicao_google);
			update_post_meta($post_id, 'data_checagem', $data_analise);
		}
		
		wp_reset_postdata();
	}
	
add_action('analise_seo_space_serp_cron', 'analise_seo_space_serp_cron');
	
	
	// Função para processar os posts via AJAX
function analise_seo_space_serp_ajax() {
    // Converte a string em um array usando parse_str()
    // Decodifica o JSON para um array PHP associativo
    
    if (isset($_POST['action']) && $_POST['action'] == "analise_seo_space_serp") {
        // Inicia o processamento dos posts
        write_log("ENTROU");
        schedule_dynamic_cron();
    }

    wp_die(); // Finaliza a execução da função AJAX
}
add_action('wp_ajax_analise_seo_space_serp', 'analise_seo_space_serp_ajax');
add_action('wp_ajax_nopriv_analise_seo_space_serp', 'analise_seo_space_serp_ajax');