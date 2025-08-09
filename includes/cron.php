<?php
function cron_chat_gpt_criacao_post() {
    set_time_limit(0); // Remove o limite de tempo de execução
    global $wpdb;
    $api_key = get_option('api_chat_gpt');
    $table_name = $wpdb->prefix . 'chat_gpt_glossarios';
    
    write_log("O CRON FOI EXECUTADO AQUI");
    
    // Obtém a data atual
    $data_atual = date('Y-m-d');
    $agendamento_glossario = get_option('agendamento_glossario');
    
	if($agendamento_glossario == "desativado"){
		// Consulta os dados com status "pendente" e agendados para o dia atual ou com data de agendamento vazia
		$results = $wpdb->get_results($wpdb->prepare(
			"SELECT * FROM $table_name WHERE status = 'pendente' LIMIT 5",
			$data_atual
		), ARRAY_A);
	} else {
		// Consulta os dados com status "pendente" e agendados para o dia atual ou com data de agendamento vazia
		$results = $wpdb->get_results($wpdb->prepare(
			"SELECT * FROM $table_name WHERE status = 'pendente' AND (DATE(agendamento_glossario) = %s) LIMIT 5",
			$data_atual
		), ARRAY_A);
	}
	

    //write_log("Não ha nada para processar");
    //write_log($results);
    if (empty($results)) {
        // Para o processo se não houver resultados
        return;
    }
    
    foreach ($results as $k => $value) {
        $tokens = intval($value['quantidade_tokens']);
        
        if ($tokens == 4000) {
            $tokens = 3500;
        }
        $model = $value['modelo_chat_gpt'];
        $estilo = $value['estilo'];
        $titulo = $value['titulo_glossario'];
        $idioma = $value['idioma'];
        $cat = $value['cat_glossario'];
        $prompt = $value['prompt_gpt'];
        $nicho = $value['nicho'];
        $data_agendamento = isset($value['data_agendamento']) ? $value['data_agendamento'] : ''; // Verifica se a chave existe
        
        if ($prompt == "") {
            $prompt = "Como especialista em Marketing e Criação de Glossários para Internet, sou capaz
 de criar glossários poderosos e otimizados para SEO, que rankeiam bem no Google.
        Irei escrever um Glossário para o Nicho / Segmento de mercado {$nicho} sobre o título {$titulo} com até 10
        parágrafos bem detalhados, no tom de {$estilo}, no idioma {$idioma}, seguindo um formato
        semelhante ao de um artigo de blog.
        Adicione <h2> para os Headings em todos os Sub Tópicos do conteúdo, e não adicione
        conclusão nem introdução aos Glossários.
        O conteúdo Precisa ter obrigatoriamente Headings a cada Paragrafo.
        Você irá gerar apenas o conteúdo que será publicado no site e nenhuma explicação
        sobre o que foi feito. Gere um conteúdo que tenha uma ótima legibilidade para os motores de busca utilizando LSI do termo {$titulo}.
        Use o máximo de tokens possível em cada parágrafo. Remova a Conclusão, Considerações
        Finais ou quaisquer tipos de fechamentos.";
        }
        
        $prompt_extra = "Adicione um titulo_seo obrigatoriamente com até 60 caracteres a
palavra chave $titulo precisa aparecer no titulo, um slug otimizado para SEO com a palavra chave
obrigatoriamente com até 70 caracters e a palavra chave $titulo precisa aparecer ,
uma meta description_seo obrigatoriamente com até 140 caracteres, a palavra chave $titulo precisa
aparecer na meta descrição. O conteúdo do glossario precisa estar dentro de unico bloco de conteúdo
conteudo_glossario e
 e não deve ter nenhma outra sub segmentação, Você precisa retornar apenas o contéudo do Glossário
 já com as marcações HTML dentro. O retorno deverá ser um XML VALIDO da seguinte forma:
<datas>
<conteudo_glossario></conteudo_glossario>
<titulo_seo></titulo_seo>
<slug_seo></slug_seo>
<description_seo></description_seo>
</datas>";
        
        
        // Configura a solicitação para a API OpenAI
        $curl = curl_init();
        $data = array(
            'model' => $model,
            'messages' => array(
                array('role' => 'user', 'content' => $prompt . $prompt_extra)
            ),
            'max_tokens' => $tokens,
            'temperature' => 0.25
        );
        $payload = json_encode($data);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.openai.com/v1/chat/completions',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $api_key,
                'Content-Type: application/json'
            ),
        ));
        
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        
        if ($err) {
            // Ocorreu um erro na solicitação cURL
            echo 'Erro na solicitação cURL: ' . $err;
        } else {
            // Manipula a resposta da API OpenAI
            $decoded_response = json_decode($response, true);
            
            if (isset($decoded_response['error'])) {
                $erro = $decoded_response['error']['message'];
                $wpdb->update(
                    $table_name,
                    ['status' => 'pendente', 'error_log' => $erro],
                    ['id' => $value['id']]
                );
                return;
            }
            
            if (empty($decoded_response)) {
                return;
            }
            
            $conteudo = $decoded_response['choices'][0]['message']['content'];
            
            // Remove os marcadores ```json, ```html, e retorna o conteúdo limpo
            $cleanContent = str_replace(["```json", "```", "```html"], "", $conteudo);
            $cleanContent = preg_replace("/^\s*html\s*$/m", "", $cleanContent);

            if ($cleanContent == "") {
                return;
            }
            
            // Usando preg_match para extrair os valores
            preg_match('/<conteudo_glossario>(.*?)<\/conteudo_glossario>/s', $cleanContent, $matches_conteudo);
            preg_match('/<titulo_seo>(.*?)<\/titulo_seo>/s', $cleanContent, $matches_titulo);
            preg_match('/<slug_seo>(.*?)<\/slug_seo>/s', $cleanContent, $matches_slug);
            preg_match('/<description_seo>(.*?)<\/description_seo>/s', $cleanContent, $matches_description);
            
            // Criando o array de dados
            $data = [
                'conteudo_glossario' => isset($matches_conteudo[1]) ? $matches_conteudo[1] : '',
                'titulo_seo' => isset($matches_titulo[1]) ? $matches_titulo[1] : '',
                'slug_seo' => isset($matches_slug[1]) ? $matches_slug[1] : '',
                'description_seo' => isset($matches_description[1]) ? $matches_description[1] : '',
                'keyword_seo' => $titulo
            ];
        }
        
        // Atualiza o status para "concluído"
        $wpdb->update($table_name, ['status' => 'concluído'], ['id' => $value['id']]);
        
        // Consulta para verificar se o post já existe
        $query = $wpdb->prepare("SELECT ID FROM $wpdb->posts WHERE post_title = %s AND post_type = %s AND post_status = %s", $titulo, 'glossario', 'publish');
        $post_id = $wpdb->get_var($query);
        
        if ($post_id) {
            // Atualiza o post existente (se necessário)
        } else {
            // Define um ID de autor padrão se o usuário não estiver logado
            if (!is_user_logged_in()) {
                $author_id = 1; // ID do autor padrão (por exemplo, admin)
                $author_name = get_the_author_meta('display_name', $author_id);
                write_log("Usuário não está logado. Usando autor padrão: " . $author_name);
            } else {
                // Obtém o ID do autor (usuário atual)
                $author_id = get_current_user_id();
                $author_name = get_the_author_meta('display_name', $author_id);
                write_log("Inserindo novo post para o autor: " . $author_name . " (ID: " . $author_id . ")");
            }
            
            $titulo_post = capitalize_first_letter($titulo);
            
			// Validação do status com base na configuração
			$habilitar_auto_publicacao = get_option('habilitar_auto_publicacao');
			if ($habilitar_auto_publicacao === 'nao') {
				$post_status = 'draft';
			} else {
				$post_status = 'publish';
			}

			// Adicionar log para validar o status antes da inserção
			write_log("Status do post antes da inserção: " . $post_status);

			// Insere um novo post
			$post_data = [
				'post_type' => 'glossario',
				'post_status' => $post_status,
				'post_content' => $data['conteudo_glossario'],
				'post_title' => $titulo_post,
				'post_author' => $author_id,
				'post_name' => $data['slug_seo'] // Adiciona o slug aqui
			];

            
            // Define a data de publicação se houver uma data de agendamento
            if (!empty($data_agendamento)) {
                $post_data['post_date'] = $data_agendamento;
            }
            
            $post_id = wp_insert_post($post_data);
            
            if (is_wp_error($post_id)) {
                // Adicionar log de erro na inserção do post
                write_log("Erro ao inserir post: " . $post_id->get_error_message());
            } else {
                // Adicionar log para post inserido com sucesso
                write_log("Post inserido com sucesso com ID: " . $post_id);
                
                // Salva os dados de SEO
                glossario_ninja_salvar_seo_meta($post_id, $data);
                
                // Adiciona o post à taxonomia correspondente com base no valor de $cat
                $taxonomy_slug = $cat; // Slug da taxonomia
                $taxonomy_term_id = get_term_by('slug', $taxonomy_slug, 'alfabeto')->term_id; // Obtém o ID da taxonomia com base no slug
                wp_set_post_terms($post_id, $taxonomy_term_id, 'alfabeto'); // Adiciona o post à taxonomia
            }
        }
    }
    
    wp_die();
}

// Agendar cron job "Glossário Ninja" a cada 2 minutos
add_filter( 'cron_schedules', 'shift8_add_cron_interval' );
function shift8_add_cron_interval( $schedules ) {
    $schedules['two_min_glos_ninja'] = array(
        'interval' => 120,
        'display'  => esc_html__( 'A cada 2 Minutos - Glossário Ninja' ),
    );
    return $schedules;
}

// Agendar ou desabilitar o cron job para executar a função cron_chat_gpt_criacao_post() a cada 2 minutos
add_action( 'init', 'agendar_ou_desabilitar_cron_job' );
function agendar_ou_desabilitar_cron_job() {
    $habilitar_cron = get_option( 'habilitar_cron' );

    if ($habilitar_cron === '' || strtolower($habilitar_cron) === 'sim') {
        if ( ! wp_next_scheduled( 'cron_chat_gpt_criacao_post' ) ) {
            wp_schedule_event( time(), 'two_min_glos_ninja', 'cron_chat_gpt_criacao_post' );
        }
    } else {
        // Desabilitar o cron job
        $timestamp = wp_next_scheduled( 'cron_chat_gpt_criacao_post' );
        if ($timestamp) {
            wp_unschedule_event( $timestamp, 'cron_chat_gpt_criacao_post' );
        }
    }
}

// Executar a função cron_chat_gpt_criacao_post() quando o cron job for acionado
add_action( 'cron_chat_gpt_criacao_post', 'cron_chat_gpt_criacao_post' );
	
	// Registrar o endpoint AJAX para executar a função cron
	add_action('wp_ajax_nopriv_exec_cron_chat_gpt', 'exec_cron_chat_gpt_criacao_post');
	add_action('wp_ajax_exec_cron_chat_gpt', 'exec_cron_chat_gpt_criacao_post');
	
	function exec_cron_chat_gpt_criacao_post() {
		// Agendar a execução imediata da função cron
		if (!wp_next_scheduled('run_cron_chat_gpt_criacao_post')) {
			wp_schedule_single_event(time(), 'run_cron_chat_gpt_criacao_post');
		}
		
		// Retornar mensagem de sucesso imediatamente
		wp_send_json_success('Função cron_chat_gpt_criacao_post agendada com sucesso');
	}
	
	// Registrar o cron job para execução imediata
	add_action('run_cron_chat_gpt_criacao_post', 'cron_chat_gpt_criacao_post');
