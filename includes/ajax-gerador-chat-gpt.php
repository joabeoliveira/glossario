<?php
	// Hook de AJAX para receber os dados do formulário
	add_action('wp_ajax_gerador_chat_gpt', 'glossario_ninja_gerador_chat_gpt_ajax');
	add_action('wp_ajax_nopriv_gerador_chat_gpt', 'glossario_ninja_gerador_chat_gpt_ajax');
	
	function glossario_ninja_gerador_chat_gpt_ajax() {
		
		// Verifica se a requisição é segura
		global $wpdb;
		$table_name = $wpdb->prefix . 'chat_gpt_glossarios';
		// Inicializa um array vazio
		$form_array = array();
		// Converte a string em um array usando parse_str()
		parse_str($data, $form_array);
		// Agora você pode usar o array $form_array para acessar os valores do formulário
		// Exemplo de acesso aos valores:
		$modelo = sanitize_text_field($_POST['modelo']);
		$idioma = sanitize_text_field($_POST['idioma']);
		$estilo = sanitize_text_field($_POST['estilo']);
		$tokens = sanitize_text_field($_POST['tokens']);
		$nicho = sanitize_text_field($_POST['nicho']);
		
		$error_log = "";
		
		// Verifica se os campos obrigatórios estão preenchidos
		if (empty($modelo) || empty($idioma) || empty($estilo) || empty($tokens)) {
			// Retorna uma resposta de erro informando que os campos devem ser preenchidos
			wp_send_json_success(array('message' => '<div class="msg_erro">Todos os campos são Obrigatórios</div>'));
			return;
		}
		
		if (isset($_FILES['csv_file'])) {
			$file = $_FILES['csv_file']['tmp_name'];
			
			$data = array();
			
			if (($handle = fopen($file, 'r')) !== false) {
				// Ignorar a primeira linha (cabeçalho)
				fgets($handle);
				
				while (($row = fgetcsv($handle)) !== false) {
					$titulo = $row[0];
					$letra = $row[1];
					
					$prompt_chat = sanitize_text_field($_POST['prompt_chat_gpt']);
					
					if ($prompt_chat == "") {
						$prompt = "";
					} else {
						$prompt = "Como especialista em Marketing e Criação de Glossários para Internet, sou capaz de criar glossários poderosos e otimizados para SEO, que rankeiam bem no Google.
        Irei escrever um Glossário para o Nicho / Segmento de mercado {$nicho} sobre o título {$titulo} com até 10 parágrafos bem detalhados, no tom de {$estilo}, no idioma {$idioma}, seguindo um formato semelhante ao de um artigo de blog.
	Use TAG HTML <h2> para os Headings, e não adicione conclusão nem introdução aos Glossários. Você irá gerar apenas o conteúdo que será publicado no site e nenhuma explicação sobre o que foi feito. Gere um conteúdo que tenha uma ótima legibilidade para os motores de busca utilizando LSI do termo {$titulo}.
	Use o máximo de tokens possível em cada parágrafo. Remova a Conclusão, Considerações Finais ou quaisquer tipos de fechamentos. E você irá seguir rigorosamente as instruções a seguir: $prompt_chat";
					}
					
					// Adicionar os dados ao array
					$data[] = array(
						'titulo_glossario' => $titulo,
						'cat_glossario' => $letra,
						'modelo_chat_gpt' => $modelo,
						'idioma' => $idioma,
						'estilo' => $estilo,
						'prompt_gpt' => $prompt,
						'nicho' => $nicho,
						'error_log' => $error_log,
						'quantidade_tokens' => $tokens,
						'status' => 'pendente'
					);
				}
				
				fclose($handle);
			}
			
			// Remover títulos duplicados do array $data
			$titulos = array_column($data, 'titulo_glossario');
			$titulos_exclusivos = array_unique($titulos);
			$data_exclusiva = array();
			foreach ($data as $item) {
				if (in_array($item['titulo_glossario'], $titulos_exclusivos)) {
					$data_exclusiva[] = $item;
					// Remove o título da lista de exclusivos para evitar duplicações caso existam títulos repetidos
					$titulos_exclusivos = array_diff($titulos_exclusivos, array($item['titulo_glossario']));
				}
			}
		
			
			// Agora $data_exclusiva contém os elementos com títulos exclusivos e sem duplicatas
			$ultima_data = null;
			
			foreach ($data_exclusiva as $key => $item) {
				$agendamento_glossario = get_option('agendamento_glossario');
				
				if ($agendamento_glossario != "desativado") {
					if ($ultima_data == null) {
						$ultima_data = new DateTime();
					}
					$data_exclusiva_item = calcular_proxima_data($agendamento_glossario, $ultima_data);
					$ultima_data = new DateTime($data_exclusiva_item); // Atualiza a última data para a próxima iteração
				} else {
					$data_exclusiva_item = "Imediato";
				}
				
				$item['agendamento_glossario'] = $data_exclusiva_item;
			
				
				write_log("Dados inseridos no banco");
				//write_log($item);
				
				$result = $wpdb->insert($table_name, $item);
				
				if ($result === false) {
					// Ocorreu um erro ao inserir os dados
					$error_message = $wpdb->last_error;
					wp_send_json_success(array('message' => '<div class="msg_erro">Houve um erro</div>'));
				}
			}
			// Se o loop terminar sem encontrar erros, envie a resposta de sucesso fora do loop
			wp_send_json_success(array('message' => '<div class="msg_sucesso">Glossário cadastrado com sucesso. Agora só aguardar.</div>'));
		}
		// Importante: Certifique-se de finalizar a execução após enviar a resposta
		wp_die();
	}
	
	function calcular_proxima_data($quantidade_posts_por_dia, $ultima_data) {
		// Definir intervalo de tempo (9h às 22h)
		$hora_inicio = 9;
		$hora_fim = 22;
		$intervalo_horas = $hora_fim - $hora_inicio;
		
		// Calcular horários de posts
		$horarios_por_dia = [];
		if ($quantidade_posts_por_dia > 0) {
			$intervalo = $intervalo_horas / $quantidade_posts_por_dia;
			for ($i = 0; $i < $quantidade_posts_por_dia; $i++) {
				$horario = $hora_inicio + ($i * $intervalo);
				$horarios_por_dia[] = intval($horario);
			}
		}
		
		// Determinar a próxima data
		$ultima_hora = intval($ultima_data->format('H'));
		$proximo_horario = null;
		
		foreach ($horarios_por_dia as $horario) {
			if ($ultima_hora < $horario) {
				$proximo_horario = $horario;
				break;
			}
		}
		
		// Se não houver próximo horário no mesmo dia, avançar para o próximo dia
		if ($proximo_horario === null) {
			$ultima_data->modify('+1 day');
			$proximo_horario = $horarios_por_dia[0];
		}
		
		// Ajustar a data para o próximo horário
		$proxima_data = clone $ultima_data;
		$proxima_data->setTime($proximo_horario, 0);
		
		// Retornar a próxima data formatada
		return $proxima_data->format('Y-m-d H:i:s');
	}
