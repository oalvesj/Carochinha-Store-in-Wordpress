<?php
/**
 * Configuração personalizada para o trabalho académico - Carochinha Store
 */

// ** Definições de MySQL do XAMPP ** //
/** O nome da base de dados (deve ser a mesma que criaste no Shell/phpMyAdmin) */
define( 'DB_NAME', 'carochinha' );

/** Utilizador padrão do XAMPP */
define( 'DB_USER', 'root' );

/** Senha padrão do XAMPP é VAZIA */
define( 'DB_PASSWORD', '' );

/** * Mudamos de 'localhost' para '127.0.0.1' para evitar o loop de 
 * carregamento do Windows (conflito IPv6) 
 */
define( 'DB_HOST', '127.0.0.1' );

/** Codificação do banco de dados */
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/**#@+
 * Chaves de Segurança (Geradas para o teu projeto)
 */
define( 'AUTH_KEY',         'trabalho-academico-seguro-12345' );
define( 'SECURE_AUTH_KEY',  'trabalho-academico-seguro-23456' );
define( 'LOGGED_IN_KEY',    'trabalho-academico-seguro-34567' );
define( 'NONCE_KEY',        'trabalho-academico-seguro-45678' );
define( 'AUTH_SALT',        'trabalho-academico-seguro-56789' );
define( 'SECURE_AUTH_SALT', 'trabalho-academico-seguro-67890' );
define( 'LOGGED_IN_SALT',   'trabalho-academico-seguro-78901' );
define( 'NONCE_SALT',       'trabalho-academico-seguro-89012' );

/** Prefixo das tabelas */
$table_prefix = 'wp_';

/** Ativei o DEBUG para caso dê erro, o WP te avisar o que é em vez de ficar em branco */
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', true );

/* Não mexer daqui para baixo */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';