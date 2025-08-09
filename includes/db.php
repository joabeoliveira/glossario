<?php
function verificar_e_adicionar_colunas($table_name) {
global $wpdb;

$colunas_necessarias = [
    'modelo_chat_gpt' => 'VARCHAR(255) DEFAULT NULL',
    'quantidade_tokens' => 'INT(11) DEFAULT NULL',
    'estilo' => 'VARCHAR(255) DEFAULT NULL',
    'titulo_glossario' => 'VARCHAR(255) DEFAULT NULL',
	'agendamento_glossario' => 'VARCHAR(255) DEFAULT NULL',
	'cat_glossario' => 'VARCHAR(255) DEFAULT NULL',
    'idioma' => 'VARCHAR(255) DEFAULT NULL',
    'nicho' => 'VARCHAR(255) DEFAULT NULL',
    'error_log' => 'VARCHAR(255) DEFAULT NULL',
    'prompt_gpt' => 'LONGTEXT DEFAULT NULL',
    'status' => 'VARCHAR(255) DEFAULT NULL',
];

foreach ($colunas_necessarias as $coluna => $tipo) {
    $coluna_existe = $wpdb->get_results("SHOW COLUMNS FROM `$table_name` LIKE '$coluna'");
    if (empty($coluna_existe)) {
        $wpdb->query("ALTER TABLE $table_name ADD $coluna $tipo");
    }
}
}

function criar_tabela_glossario() {
global $wpdb;
$table_name = $wpdb->prefix . 'chat_gpt_glossarios';
$charset_collate = $wpdb->get_charset_collate();

// Verifica se a tabela existe no banco de dados
if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
    // Tabela não existe, criamos a tabela
    criar_tabela($table_name, $charset_collate);
} else {
    // A tabela existe, verificamos as colunas
    verificar_e_adicionar_colunas($table_name);
}
}

function criar_tabela($table_name, $charset_collate) {
global $wpdb;

// Cria a tabela com todas as colunas necessárias
$sql = "CREATE TABLE $table_name (
    id INT(11) NOT NULL AUTO_INCREMENT,
    modelo_chat_gpt VARCHAR(255) DEFAULT NULL,
    quantidade_tokens INT(11) DEFAULT NULL,
    estilo VARCHAR(255) DEFAULT NULL,
    titulo_glossario VARCHAR(255) DEFAULT NULL,
    cat_glossario VARCHAR(255) DEFAULT NULL,
    idioma VARCHAR(255) DEFAULT NULL,
    nicho VARCHAR(255) DEFAULT NULL,
    error_log VARCHAR(255) DEFAULT NULL,
    agendamento_glossario varchar(255) DEFAULT NULL,
    prompt_gpt LONGTEXT DEFAULT NULL,
    status VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (id)
) $charset_collate";

require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
dbDelta($sql);
}

add_action('admin_init', 'criar_tabela_glossario');

/*
function verificar_e_adicionar_colunas($table_name) {
    global $wpdb;
    
    // Verifica se a coluna 'nicho' existe
    $coluna_existe = $wpdb->get_results("SHOW COLUMNS FROM `$table_name` LIKE 'nicho'");
    if (empty($coluna_existe)) {
        // Adiciona a coluna 'nicho' se não existir
        $wpdb->query("ALTER TABLE $table_name ADD nicho VARCHAR(255) DEFAULT NULL");
    }
}

function criar_tabela_glossario() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'chat_gpt_glossarios';
    $charset_collate = $wpdb->get_charset_collate();
    
    // Verifica se a tabela existe no banco de dados
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        // Tabela não existe, criamos a tabela
        criar_tabela($table_name, $charset_collate);
    } else {
        // A tabela existe, verificamos as colunas
        verificar_e_adicionar_colunas($table_name);
    }
}

function criar_tabela($table_name, $charset_collate) {
    global $wpdb;
    
    // Cria a tabela com todas as colunas necessárias
    $sql = "CREATE TABLE $table_name (
    id INT(11) NOT NULL AUTO_INCREMENT,
    modelo_chat_gpt VARCHAR(255) DEFAULT NULL,
    quantidade_tokens INT(11) DEFAULT NULL,
    estilo VARCHAR(255) DEFAULT NULL,
    titulo_glossario VARCHAR(255) DEFAULT NULL,
    cat_glossario VARCHAR(255) DEFAULT NULL,
    idioma VARCHAR(255) DEFAULT NULL,
    nicho VARCHAR(255) DEFAULT NULL,
    error_log VARCHAR(255) DEFAULT NULL,
    prompt_gpt LONGTEXT DEFAULT NULL,
    status VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (id)
) $charset_collate";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

add_action('admin_init', 'criar_tabela_glossario');
*/