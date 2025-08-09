<?php
/*
Plugin Name: Glossário Ninja
Plugin URI: https://escolaninjawp.com.br/plugins/glossario-ninja
Description: Um poderoso plugin de glossário para adicionar termos e definições em seu site.
Version: 2.3.5
Author: Escola Ninja WP
Author URI: https://escolaninjawp.com.br
License: Proprietária
Text Domain: glossario-ninja
Domain Path: /languages
*/

function custom_glossario_template_loader($template) {
    if (is_tax('alfabeto')) {
        // Define o caminho do template personalizado no plugin
        $custom_template = plugin_dir_path(__FILE__) . 'includes/tax-alfabeto.php';
        
        error_log('Verificando template em: ' . $custom_template);

        if (file_exists($custom_template)) {
            error_log('Template tax-alfabeto.php encontrado e carregado.');
            return $custom_template;
        } else {
            error_log('Template tax-alfabeto.php NÃO encontrado.');
        }
    }
    
    return $template;
}
add_filter('template_include', 'custom_glossario_template_loader');

// Função de ativação
function glossario_ninja_meu_plugin_ativar() {
    register_shutdown_function('glossario_ninja_meu_plugin_verificar_erro_fatal');

    // Coloque aqui o código de ativação do seu plugin

    // Simulação de um erro fatal para teste
    // some_non_existent_function();
}

// Função para verificar erros fatais após a ativação
function glossario_ninja_meu_plugin_verificar_erro_fatal() {
    $error = error_get_last();

    if ($error && $error['type'] === E_ERROR) {
        // Desativa o plugin se um erro fatal for detectado
        deactivate_plugins(plugin_basename(__FILE__));

        // Limpa a cache do WordPress
        wp_cache_flush();

        // Redireciona para a página de plugins com uma mensagem de erro
        wp_die(
            'A ativação do plugin falhou devido a um erro fatal: ' . $error['message'],
            'Erro Fatal',
            array('back_link' => true)
        );
    }
}

// Registra a função de ativação
register_activation_hook(__FILE__, 'glossario_ninja_meu_plugin_ativar');

// O código do plugin será inserido aqui
include_once(plugin_dir_path(__FILE__) . 'includes/post-type.php');
include_once(plugin_dir_path(__FILE__) . 'includes/funcoes.php');
include_once(plugin_dir_path(__FILE__) . 'includes/template-glossario.php');
include_once(plugin_dir_path(__FILE__) . 'includes/funcoes.php');
include_once(plugin_dir_path(__FILE__) . 'includes/ajax-gerador-chat-gpt.php');
include_once(plugin_dir_path(__FILE__) . 'includes/db.php');
include_once(plugin_dir_path(__FILE__) . 'includes/space-serp.php');
include_once(plugin_dir_path(__FILE__) . 'includes/cron.php');

// Função para verificar a presença do shortcode no conteúdo
function glossario_ninja_has_shortcode($shortcode = '') {
    global $post;
    if (empty($shortcode)) return false;
    if (is_a($post, 'WP_Post') && has_shortcode($post->post_content, $shortcode)) {
        return true;
    }
    return false;
}

// Função para enfileirar o CSS
function glossario_ninja_enqueue_styles() {
    if (glossario_ninja_has_shortcode('ninja-glossario') || is_tax('alfabeto')) {
        $css_url = plugins_url('assets/css/css.css', __FILE__);
        wp_enqueue_style('glossario-ninja-css', $css_url);
    }
}
add_action('wp_enqueue_scripts', 'glossario_ninja_enqueue_styles', 999);

