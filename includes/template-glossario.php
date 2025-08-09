<?php
// Função principal do glossário
function template_ninja_glossario() {
    if (defined('REST_REQUEST')) return;
    ob_start();

    // Obter o tema atual
    $theme = wp_get_theme();
    $theme_name = $theme->get('Name');
    $parent_theme_name = $theme->parent() ? $theme->parent()->get('Name') : '';

    // Verifica se estamos usando o tema "Woodmart" ou "Woodmart Child"
    if ($theme_name === 'Woodmart' || $parent_theme_name === 'Woodmart') {
        // Executa todos os hooks necessários para o tema Woodmart
        do_action('woodmart_before_site');
        do_action('woodmart_before_header');
        get_header();
        do_action('woodmart_after_header');
    } else if ($theme_name === 'VDB Athena') {
        // Carrega o cabeçalho específico para o tema VDB Athena
        if (locate_template('template-parts/ath-header-internal.php', false, false)) {
            get_template_part('template-parts/ath-header', 'internal');
        } else {
            get_header();
        }
    } else {
        // Carrega o cabeçalho padrão para outros temas
        get_header();
    }

	// Log para debug
	error_log('Cabeçalho carregado para o tema: ' . $theme_name);
	
	$glossario_titulo = get_option('glossario_titulo');
	$glossario_cor_fundo = get_option('glossario_cor_fundo');
	$glossario_cor_botao = get_option('glossario_cor_botao');
	$glossario_descricao = get_option('glossario_descricao');
	
	if (empty($glossario_titulo)) {
		$glossario_titulo = __("Seu Glossário de A a Z", "glossario-ninja");
	}
	if (empty($glossario_descricao)) {
		$glossario_descricao = __("Descrição do seu glossário", "glossario-ninja");
	}
	if (empty($glossario_cor_fundo)) {
		$glossario_cor_fundo = "#7666ff";
	}
	if (empty($glossario_cor_botao)) {
		$glossario_cor_botao = "#7666ff";
	}
	?>

	<div class="glossario-ninja">
		<div class="glossario_page">
			<section class="enwp-banner-header" style="background-color: <?php echo esc_attr($glossario_cor_fundo); ?>;">
				<div class="enwp-container-banner">
					<div class="enwp-row-banner">
						<div class="enwp-col-lg-12 text-center">
							<h1 class="enwp-titulo text-white mb-4"><?php echo esc_html($glossario_titulo); ?></h1>
							<p class="text-white enwp-descricao mb-4"><?php echo esc_html($glossario_descricao); ?></p>
							<form class="enwp-text-center" method="post">
								<div class="form-group">
									<input type="text" class="form-control enwp-search-glossario" name="enwp-search-glossario" placeholder="<?php echo esc_attr__('Pesquisar', 'glossario-ninja'); ?>">
									<div id="search-results"></div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</section>
		</div>

		<section class="enwp-banalphabet-bar bg-white shadow-sm py-3 mb-5">
			<div class="enwp-conteiner">
				<div class="enwp-row">
					<div class="enwp-col-12">
						<ul class="list-inline text-center mb-0 enwp-menu-letras-alfabeto">
							<?php
								$letters = range('A', 'Z');
								foreach ($letters as $letter) {
									echo '<li class="enwp-lista"><a href="#' . $letter . '" class="text-dark text-decoration-none"> ' . $letter . '</a></li>';
								}
							?>
						</ul>
					</div>
				</div>
			</div>
		</section>
		
		<?php
			$letters = range('A', 'Z');
			echo '<div class="enwp-container-m container m">';
			echo '<div class="enwp-row row">';
			
			foreach ($letters as $letter) {
				$args = array(
					'post_type'      => 'glossario',
					'posts_per_page' => -1,
					'post_status'    => 'publish',
					'tax_query'      => array(
						array(
							'taxonomy' => 'alfabeto',
							'field'    => 'slug',
							'terms'    => $letter,
						),
					),
				);
				
				$query = new WP_Query($args);
				
				if ($query->have_posts()) {
					echo '<div class="enwp-equal-height col-md-4">';
					echo '<div class="enwp-card-mb-3 card mb-3" id="' . esc_attr($letter) . '">';
					echo '<div class="enwp-card-body card-body">';
					echo '<h5 class="enwp-card-title">' . esc_html($letter) . '</h5>';
					echo '<ul class="list-group list-group-flush enwp-list-grid">';
					$count = 0;
					while ($query->have_posts()) {
						$query->the_post();
						echo '<li class="enwp-lista-titulo"><a id="#A" href="' . get_the_permalink() . '" class="text-dark text-decoration-none">' . get_the_title() . '</a></li>';
						$count++;
						if ($count >= 5) {
							break;
						}
					}
					echo '</ul>';
					
					$term = get_term_by('name', $letter, 'alfabeto');
					if ($query->post_count > 5) {
						if ($term) {
							$term_link = get_term_link($term);
							if (!is_wp_error($term_link)) {
								echo '<a style="background:' . esc_attr($glossario_cor_botao) . '!important" href="' . esc_url($term_link) . '" class="enwp-glossario-buttom">Ver todos</a>';
							}
						}
					}
					echo '</div>';
					echo '</div>';
					echo '</div>';
					wp_reset_postdata();
				}
			}
			echo '</div>';
			echo '</div>';
		?>
	</div>
	
	<?php
	// Inclui o rodapé do tema
	get_footer();
	
	return ob_get_clean();
}

// Verifique se não estamos no admin e adicione o shortcode
if (!is_admin()) {
	add_shortcode('ninja-glossario', 'template_ninja_glossario');
}