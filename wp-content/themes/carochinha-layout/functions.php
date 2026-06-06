<?php
/**
 * Carochinha Store - functions.php
 * Setup do tema, Scripts, CPTs, Meta Boxes, Customizer,
 * AJAX do Carrinho, Processamento de Encomendas, Consulta e Contacto.
 * Versão: 2.1.0
 */

// 1. SETUP DO TEMA
function carochinha_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    register_nav_menus(array(
        'primary' => __('Menu Principal', 'carochinha-store'),
        'footer'  => __('Menu Rodapé', 'carochinha-store'),
    ));
}
add_action('after_setup_theme', 'carochinha_setup');

// 2. ENQUEUE DE SCRIPTS E ESTILOS
function carochinha_scripts() {
    wp_enqueue_style('carochinha-main-style', get_stylesheet_uri(), array(), '2.1.0');
    wp_enqueue_style('carochinha-pages', get_template_directory_uri() . '/css/style-pages.css', array('carochinha-main-style'), '2.1.0');
    wp_enqueue_style('carochinha-fonts', 'https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;600;700&display=swap', array(), null);
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', array(), '6.0.0');
    
    wp_enqueue_script('carochinha-js', get_template_directory_uri() . '/js/main.js', array(), '2.1.0', true);

    wp_localize_script('carochinha-js', 'carochinhaAjax', array(
        'url'     => admin_url('admin-ajax.php'),
        'homeUrl' => home_url(),
    ));
}
add_action('wp_enqueue_scripts', 'carochinha_scripts');

// 3. REGISTO DO CPT "FUSCAS"
function carochinha_register_cpt_fuscas() {
    $args = array(
        'labels' => array('name' => 'Fuscas', 'singular_name' => 'Fusca', 'menu_name' => 'Stock de Fuscas'),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-car',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite' => array('slug' => 'fuscas'),
        'show_in_rest' => true,
    );
    register_post_type('fusca', $args);
}
add_action('init', 'carochinha_register_cpt_fuscas');

// 4. REGISTO DO CPT "PEÇAS"
function carochinha_register_cpt_pecas() {
    $args = array(
        'labels' => array('name' => 'Peças', 'singular_name' => 'Peça', 'menu_name' => 'Catálogo de Peças'),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-admin-tools',
        'supports' => array('title', 'editor', 'thumbnail'),
        'rewrite' => array('slug' => 'pecas'),
        'show_in_rest' => true,
    );
    register_post_type('peca', $args);
}
add_action('init', 'carochinha_register_cpt_pecas');

// 5. REGISTO DO CPT "ENCOMENDAS"
function carochinha_register_cpt_encomendas() {
    $args = array(
        'labels' => array(
            'name'          => 'Encomendas',
            'singular_name' => 'Encomenda',
            'menu_name'     => 'Encomendas',
            'all_items'     => 'Todas as Encomendas',
            'add_new'       => 'Nova Encomenda',
            'add_new_item'  => 'Adicionar Encomenda',
            'edit_item'     => 'Ver Encomenda',
            'view_item'     => 'Detalhes da Encomenda',
            'search_items'  => 'Pesquisar Encomendas',
            'not_found'     => 'Nenhuma encomenda encontrada',
        ),
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-cart',
        'supports'     => array('title'),
        'capabilities' => array(
            'create_posts' => false,
        ),
        'map_meta_cap' => true,
    );
    register_post_type('encomenda', $args);
}
add_action('init', 'carochinha_register_cpt_encomendas');

// 6. META BOX PARA VER DETALHES DA ENCOMENDA NO PAINEL
function carochinha_encomenda_metaboxes() {
    add_meta_box(
        'encomenda_detalhes',
        'Detalhes da Encomenda',
        'carochinha_encomenda_detalhes_html',
        'encomenda',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'carochinha_encomenda_metaboxes');

function carochinha_encomenda_detalhes_html($post) {
    $cliente_nome     = get_post_meta($post->ID, '_cliente_nome', true);
    $cliente_email    = get_post_meta($post->ID, '_cliente_email', true);
    $cliente_telefone = get_post_meta($post->ID, '_cliente_telefone', true);
    $itens            = get_post_meta($post->ID, '_encomenda_itens', true);
    $subtotal         = get_post_meta($post->ID, '_encomenda_subtotal', true);
    $iva              = get_post_meta($post->ID, '_encomenda_iva', true);
    $total            = get_post_meta($post->ID, '_encomenda_total', true);
    $data             = get_post_meta($post->ID, '_encomenda_data', true);
    $status           = get_post_meta($post->ID, '_encomenda_status', true) ?: 'pendente';
    ?>
    <style>
        .encomenda-info { margin-bottom: 20px; }
        .encomenda-info h3 { margin: 15px 0 8px; color: #1d2327; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        .encomenda-info p { margin: 4px 0; font-size: 14px; }
        .encomenda-info strong { min-width: 120px; display: inline-block; }
        .encomenda-tabela { width: 100%; border-collapse: collapse; margin: 10px 0; }
        .encomenda-tabela th, .encomenda-tabela td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; }
        .encomenda-tabela th { background: #f0f0f1; font-weight: 600; }
        .encomenda-tabela .valor { text-align: right; font-weight: 600; }
        .status-pendente { color: #d63638; font-weight: bold; }
        .status-processando { color: #dba617; font-weight: bold; }
        .status-concluida { color: #00a32a; font-weight: bold; }
    </style>

    <div class="encomenda-info">
        <h3>📅 Informações Gerais</h3>
        <p><strong>Data do Pedido:</strong> <?php echo esc_html($data); ?></p>
        <p><strong>Estado:</strong> 
            <span class="status-<?php echo esc_attr($status); ?>">
                <?php echo strtoupper(esc_html($status)); ?>
            </span>
        </p>
        <p>
            <label for="encomenda_status"><strong>Alterar Estado:</strong></label>
            <select name="_encomenda_status" id="encomenda_status">
                <option value="pendente" <?php selected($status, 'pendente'); ?>>Pendente</option>
                <option value="processando" <?php selected($status, 'processando'); ?>>Processando</option>
                <option value="concluida" <?php selected($status, 'concluida'); ?>>Concluída</option>
                <option value="cancelada" <?php selected($status, 'cancelada'); ?>>Cancelada</option>
            </select>
        </p>

        <h3>👤 Dados do Cliente</h3>
        <p><strong>Nome:</strong> <?php echo esc_html($cliente_nome); ?></p>
        <p><strong>Email:</strong> <a href="mailto:<?php echo esc_attr($cliente_email); ?>"><?php echo esc_html($cliente_email); ?></a></p>
        <p><strong>Telefone:</strong> <a href="tel:<?php echo esc_attr($cliente_telefone); ?>"><?php echo esc_html($cliente_telefone); ?></a></p>

        <h3>🛒 Itens da Encomenda</h3>
        <?php if (!empty($itens) && is_array($itens)) : ?>
            <table class="encomenda-tabela">
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th>Produto</th>
                        <th>Preço Unit.</th>
                        <th>Qtd.</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($itens as $item) : ?>
                        <tr>
                            <td><?php echo $item['type'] === 'fusca' ? '🚗 Fusca' : '⚙️ Peça'; ?></td>
                            <td><?php echo esc_html($item['name']); ?></td>
                            <td class="valor"><?php echo number_format($item['price'], 2, ',', '.'); ?> €</td>
                            <td style="text-align:center;"><?php echo intval($item['qty']); ?></td>
                            <td class="valor"><?php echo number_format($item['subtotal_item'], 2, ',', '.'); ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <p>Nenhum item registado.</p>
        <?php endif; ?>

        <h3>💰 Resumo Financeiro</h3>
        <p><strong>Subtotal:</strong> <?php echo number_format((float)$subtotal, 2, ',', '.'); ?> €</p>
        <p><strong>IVA (23%):</strong> <?php echo number_format((float)$iva, 2, ',', '.'); ?> €</p>
        <p style="font-size:18px;"><strong>TOTAL:</strong> <span style="color:#d63638; font-size:20px;"><?php echo number_format((float)$total, 2, ',', '.'); ?> €</span></p>
    </div>
    <?php
}

function carochinha_save_encomenda_status($post_id) {
    if (get_post_type($post_id) !== 'encomenda') return;
    if (isset($_POST['_encomenda_status'])) {
        update_post_meta($post_id, '_encomenda_status', sanitize_text_field($_POST['_encomenda_status']));
    }
}
add_action('save_post', 'carochinha_save_encomenda_status');

function carochinha_encomenda_columns($columns) {
    $columns = array(
        'cb'       => '<input type="checkbox" />',
        'title'    => 'Encomenda',
        'cliente'  => 'Cliente',
        'total'    => 'Total',
        'status'   => 'Estado',
        'date'     => 'Data',
    );
    return $columns;
}
add_filter('manage_encomenda_posts_columns', 'carochinha_encomenda_columns');

function carochinha_encomenda_column_data($column, $post_id) {
    switch ($column) {
        case 'cliente':
            echo esc_html(get_post_meta($post_id, '_cliente_nome', true));
            echo '<br><small>' . esc_html(get_post_meta($post_id, '_cliente_email', true)) . '</small>';
            break;
        case 'total':
            $total = get_post_meta($post_id, '_encomenda_total', true);
            echo '<strong>' . number_format((float)$total, 2, ',', '.') . ' €</strong>';
            break;
        case 'status':
            $status = get_post_meta($post_id, '_encomenda_status', true) ?: 'pendente';
            $cores = array('pendente' => '#d63638', 'processando' => '#dba617', 'concluida' => '#00a32a', 'cancelada' => '#888');
            $cor = isset($cores[$status]) ? $cores[$status] : '#888';
            echo '<span style="color:' . $cor . '; font-weight:bold;">' . strtoupper(esc_html($status)) . '</span>';
            break;
    }
}
add_action('manage_encomenda_posts_custom_column', 'carochinha_encomenda_column_data', 10, 2);


// 7. ADICIONAR CAMPOS DE PREÇO NO PAINEL (META BOXES - Fuscas e Peças)
function carochinha_add_price_metaboxes() {
    add_meta_box('car_price_box', 'Preço do Fusca', 'carochinha_price_html', 'fusca', 'side', 'high');
    add_meta_box('peca_price_box', 'Preço da Peça', 'carochinha_price_html', 'peca', 'side', 'high');
}
add_action('add_meta_boxes', 'carochinha_add_price_metaboxes');

function carochinha_price_html($post) {
    $field_name = ($post->post_type == 'fusca') ? '_car_price' : '_peca_preco';
    $value = get_post_meta($post->ID, $field_name, true);
    ?>
    <label for="carochinha_field">Valor (€):</label>
    <input type="text" id="carochinha_field" name="<?php echo $field_name; ?>" value="<?php echo esc_attr($value); ?>" style="width:100%;" placeholder="Ex: 15000.00">
    <p class="description">Use ponto para decimais (ex: 500.50)</p>
    <?php
}

function carochinha_save_price($post_id) {
    if (get_post_type($post_id) === 'encomenda') return;
    if (isset($_POST['_car_price'])) {
        update_post_meta($post_id, '_car_price', sanitize_text_field($_POST['_car_price']));
    }
    if (isset($_POST['_peca_preco'])) {
        update_post_meta($post_id, '_peca_preco', sanitize_text_field($_POST['_peca_preco']));
    }
}
add_action('save_post', 'carochinha_save_price');

// 8. CUSTOMIZER
function carochinha_customize_register($wp_customize) {
    $wp_customize->add_section('carochinha_contacto', array('title' => 'Informações de Contacto', 'priority' => 30));
    
    $settings = array('contacto_morada', 'contacto_telefone', 'contacto_email', 'contacto_horario', 'contacto_mapa_embed');
    foreach($settings as $s) {
        $wp_customize->add_setting($s);
        $wp_customize->add_control($s, array('label' => ucfirst(str_replace('contacto_', '', $s)), 'section' => 'carochinha_contacto', 'type' => ($s == 'contacto_mapa_embed' ? 'textarea' : 'text')));
    }
}
add_action('customize_register', 'carochinha_customize_register');

// 9. LIMPEZA
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_generator');


// =====================================================================
// 10. AJAX — PHP CALCULA O CARRINHO (Subtotal, IVA, Total)
// =====================================================================
function carochinha_calcular_carrinho() {

    $cart_json = isset($_POST['cart']) ? $_POST['cart'] : '[]';
    $itens = json_decode(stripslashes($cart_json), true);

    if (!is_array($itens)) {
        wp_send_json_error('Carrinho inválido');
        return;
    }

    $subtotal_geral = 0;
    $quantidade_total = 0;
    $itens_calculados = array();

    foreach ($itens as $item) {
        $nome  = sanitize_text_field($item['name']);
        $preco = floatval($item['price']);
        $qty   = intval($item['qty']);
        $tipo  = sanitize_text_field($item['type']);
        $id    = sanitize_text_field($item['id']);

        if ($qty < 1) $qty = 1;

        $subtotal_item = $preco * $qty;
        $subtotal_geral += $subtotal_item;
        $quantidade_total += $qty;

        $itens_calculados[] = array(
            'id'            => $id,
            'name'          => $nome,
            'type'          => $tipo,
            'price'         => $preco,
            'qty'           => $qty,
            'subtotal_item' => round($subtotal_item, 2),
        );
    }

    $iva = $subtotal_geral * 0.23;
    $total = $subtotal_geral + $iva;

    wp_send_json_success(array(
        'itens'             => $itens_calculados,
        'quantidade_total'  => $quantidade_total,
        'subtotal'          => round($subtotal_geral, 2),
        'iva'               => round($iva, 2),
        'total'             => round($total, 2),
        'subtotal_fmt'      => number_format($subtotal_geral, 2, ',', '.') . ' €',
        'iva_fmt'           => number_format($iva, 2, ',', '.') . ' €',
        'total_fmt'         => number_format($total, 2, ',', '.') . ' €',
    ));
}
add_action('wp_ajax_calcular_carrinho', 'carochinha_calcular_carrinho');
add_action('wp_ajax_nopriv_calcular_carrinho', 'carochinha_calcular_carrinho');


// =====================================================================
// 11. AJAX — PHP PROCESSA A ENCOMENDA (Grava BD + Email Loja + Email Cliente)
// =====================================================================
function carochinha_processar_encomenda() {

    $nome     = sanitize_text_field($_POST['nome'] ?? '');
    $email    = sanitize_email($_POST['email'] ?? '');
    $telefone = sanitize_text_field($_POST['telefone'] ?? '');

    if (empty($nome)) { wp_send_json_error('Por favor, indique o seu nome.'); return; }
    if (empty($email) || !is_email($email)) { wp_send_json_error('Por favor, indique um email válido.'); return; }
    if (empty($telefone)) { wp_send_json_error('Por favor, indique o seu telefone.'); return; }

    $cart_json = isset($_POST['cart']) ? $_POST['cart'] : '[]';
    $itens = json_decode(stripslashes($cart_json), true);

    if (!is_array($itens) || empty($itens)) { wp_send_json_error('O carrinho está vazio.'); return; }

    $subtotal_geral = 0;
    $quantidade_total = 0;
    $itens_calculados = array();

    foreach ($itens as $item) {
        $item_nome  = sanitize_text_field($item['name']);
        $item_preco = floatval($item['price']);
        $item_qty   = intval($item['qty']);
        $item_tipo  = sanitize_text_field($item['type']);
        $item_id    = sanitize_text_field($item['id']);

        if ($item_qty < 1) $item_qty = 1;

        $subtotal_item = $item_preco * $item_qty;
        $subtotal_geral += $subtotal_item;
        $quantidade_total += $item_qty;

        $itens_calculados[] = array(
            'id'            => $item_id,
            'name'          => $item_nome,
            'type'          => $item_tipo,
            'price'         => $item_preco,
            'qty'           => $item_qty,
            'subtotal_item' => round($subtotal_item, 2),
        );
    }

    $iva   = round($subtotal_geral * 0.23, 2);
    $total = round($subtotal_geral + $iva, 2);

    $numero_encomenda = 'ENC-' . strtoupper(substr(md5(time() . $email), 0, 8));

    $encomenda_id = wp_insert_post(array(
        'post_type'   => 'encomenda',
        'post_title'  => $numero_encomenda . ' — ' . $nome,
        'post_status' => 'publish',
    ));

    if (is_wp_error($encomenda_id)) {
        wp_send_json_error('Erro ao gravar a encomenda. Tente novamente.');
        return;
    }

    update_post_meta($encomenda_id, '_encomenda_numero',   $numero_encomenda);
    update_post_meta($encomenda_id, '_cliente_nome',       $nome);
    update_post_meta($encomenda_id, '_cliente_email',      $email);
    update_post_meta($encomenda_id, '_cliente_telefone',   $telefone);
    update_post_meta($encomenda_id, '_encomenda_itens',    $itens_calculados);
    update_post_meta($encomenda_id, '_encomenda_subtotal', $subtotal_geral);
    update_post_meta($encomenda_id, '_encomenda_iva',      $iva);
    update_post_meta($encomenda_id, '_encomenda_total',    $total);
    update_post_meta($encomenda_id, '_encomenda_data',     date('d/m/Y H:i:s'));
    update_post_meta($encomenda_id, '_encomenda_status',   'pendente');

    $lista_itens = "";
    foreach ($itens_calculados as $ic) {
        $tipo_label = ($ic['type'] === 'fusca') ? 'Fusca' : 'Peça';
        $lista_itens .= "  • [{$tipo_label}] {$ic['name']} — {$ic['qty']}x — " . number_format($ic['subtotal_item'], 2, ',', '.') . " €\n";
    }

    $bloco_totais  = "Subtotal: " . number_format($subtotal_geral, 2, ',', '.') . " €\n";
    $bloco_totais .= "IVA (23%): " . number_format($iva, 2, ',', '.') . " €\n";
    $bloco_totais .= "TOTAL: " . number_format($total, 2, ',', '.') . " €\n";

    $admin_email = get_option('admin_email');
    $assunto_loja = 'Nova Encomenda ' . $numero_encomenda . ' — Carochinha Store';
    $corpo_loja  = "=== NOVA ENCOMENDA — CAROCHINHA STORE ===\n\n";
    $corpo_loja .= "Número: {$numero_encomenda}\nData: " . date('d/m/Y H:i:s') . "\n\n";
    $corpo_loja .= "--- CLIENTE ---\nNome: {$nome}\nEmail: {$email}\nTelefone: {$telefone}\n\n";
    $corpo_loja .= "--- ITENS ---\n{$lista_itens}\n--- TOTAIS ---\n{$bloco_totais}\n";
    $corpo_loja .= "Aceda ao painel WordPress para gerir esta encomenda.\n";
    wp_mail($admin_email, $assunto_loja, $corpo_loja);

    $assunto_cliente = 'Confirmação da Encomenda ' . $numero_encomenda . ' — Carochinha Store';
    $corpo_cliente  = "Olá {$nome},\n\nObrigado pela sua encomenda na Carochinha Store!\n";
    $corpo_cliente .= "A sua encomenda foi registada com sucesso.\n\n";
    $corpo_cliente .= "========================================\n  CONFIRMAÇÃO DE ENCOMENDA\n========================================\n\n";
    $corpo_cliente .= "Número da Encomenda: {$numero_encomenda}\nData: " . date('d/m/Y H:i:s') . "\n\n";
    $corpo_cliente .= "--- OS SEUS ITENS ---\n{$lista_itens}\n--- RESUMO ---\n{$bloco_totais}\n";
    $corpo_cliente .= "========================================\n\n";
    $corpo_cliente .= "--- PRÓXIMOS PASSOS ---\nA nossa equipa irá analisar o seu pedido e entrar\n";
    $corpo_cliente .= "em contacto consigo nas próximas 24 horas para\nconfirmar disponibilidade e combinar a entrega.\n\n";
    $corpo_cliente .= "--- OS SEUS DADOS ---\nNome: {$nome}\nEmail: {$email}\nTelefone: {$telefone}\n\n";
    $corpo_cliente .= "Se tiver alguma dúvida, responda a este email\nou contacte-nos pelo telefone +351 912 345 678.\n\n";
    $corpo_cliente .= "Obrigado por escolher a Carochinha Store!\nA equipa Carochinha Store\nwww.carochinhastore.pt\n";
    wp_mail($email, $assunto_cliente, $corpo_cliente);

    wp_send_json_success(array(
        'numero'    => $numero_encomenda,
        'nome'      => $nome,
        'email'     => $email,
        'total_fmt' => number_format($total, 2, ',', '.') . ' €',
        'mensagem'  => 'Encomenda registada com sucesso!',
    ));
}
add_action('wp_ajax_processar_encomenda', 'carochinha_processar_encomenda');
add_action('wp_ajax_nopriv_processar_encomenda', 'carochinha_processar_encomenda');


// =====================================================================
// 12. AJAX — CONSULTAR ENCOMENDAS POR EMAIL (Página Minha Conta)
// =====================================================================
function carochinha_consultar_encomendas() {

    $email = sanitize_email($_POST['email'] ?? '');

    if (empty($email) || !is_email($email)) {
        wp_send_json_error('Por favor, introduza um email válido.');
        return;
    }

    $query = new WP_Query(array(
        'post_type'      => 'encomenda',
        'posts_per_page' => 50,
        'post_status'    => 'publish',
        'meta_query'     => array(
            array(
                'key'   => '_cliente_email',
                'value' => $email,
            ),
        ),
        'orderby' => 'date',
        'order'   => 'DESC',
    ));

    if (!$query->have_posts()) {
        wp_send_json_error('Nenhuma encomenda encontrada para este email.');
        return;
    }

    $encomendas = array();
    $valor_total_geral = 0;
    $pendentes = 0;
    $concluidas = 0;
    $cliente_nome = '';
    $cliente_telefone = '';

    while ($query->have_posts()) {
        $query->the_post();
        $pid = get_the_ID();

        $status = get_post_meta($pid, '_encomenda_status', true) ?: 'pendente';
        $total  = floatval(get_post_meta($pid, '_encomenda_total', true));
        $valor_total_geral += $total;

        if ($status === 'pendente' || $status === 'processando') $pendentes++;
        if ($status === 'concluida') $concluidas++;

        if (empty($cliente_nome)) {
            $cliente_nome     = get_post_meta($pid, '_cliente_nome', true);
            $cliente_telefone = get_post_meta($pid, '_cliente_telefone', true);
        }

        $itens = get_post_meta($pid, '_encomenda_itens', true);
        $itens_resumo = array();
        if (is_array($itens)) {
            foreach ($itens as $item) {
                $itens_resumo[] = array(
                    'name'          => $item['name'],
                    'type'          => $item['type'],
                    'price'         => $item['price'],
                    'qty'           => $item['qty'],
                    'subtotal_item' => $item['subtotal_item'],
                );
            }
        }

        $encomendas[] = array(
            'numero'   => get_post_meta($pid, '_encomenda_numero', true),
            'data'     => get_post_meta($pid, '_encomenda_data', true),
            'status'   => $status,
            'subtotal' => number_format(floatval(get_post_meta($pid, '_encomenda_subtotal', true)), 2, ',', '.') . ' €',
            'iva'      => number_format(floatval(get_post_meta($pid, '_encomenda_iva', true)), 2, ',', '.') . ' €',
            'total'    => number_format($total, 2, ',', '.') . ' €',
            'itens'    => $itens_resumo,
        );
    }
    wp_reset_postdata();

    wp_send_json_success(array(
        'cliente' => array(
            'nome'     => $cliente_nome,
            'email'    => $email,
            'telefone' => $cliente_telefone,
        ),
        'stats' => array(
            'total'       => count($encomendas),
            'pendentes'   => $pendentes,
            'concluidas'  => $concluidas,
            'valor_total' => number_format($valor_total_geral, 2, ',', '.') . ' €',
        ),
        'encomendas' => $encomendas,
    ));
}
add_action('wp_ajax_consultar_encomendas', 'carochinha_consultar_encomendas');
add_action('wp_ajax_nopriv_consultar_encomendas', 'carochinha_consultar_encomendas');


// =====================================================================
// 13. AJAX — CANCELAR ENCOMENDA (Página Minha Conta)
// =====================================================================
function carochinha_cancelar_encomenda() {
    $numero = sanitize_text_field($_POST['numero'] ?? '');
    $email  = sanitize_email($_POST['email'] ?? '');

    if (empty($numero) || empty($email)) {
        wp_send_json_error('Dados inválidos.');
        return;
    }

    $query = new WP_Query(array(
        'post_type'      => 'encomenda',
        'posts_per_page' => 1,
        'meta_query'     => array(
            array('key' => '_encomenda_numero', 'value' => $numero),
            array('key' => '_cliente_email', 'value' => $email),
        ),
    ));

    if (!$query->have_posts()) {
        wp_send_json_error('Encomenda não encontrada.');
        return;
    }

    $query->the_post();
    $pid = get_the_ID();
    wp_reset_postdata();

    $status = get_post_meta($pid, '_encomenda_status', true);
    if ($status === 'concluida') {
        wp_send_json_error('Não é possível cancelar uma encomenda concluída.');
        return;
    }
    if ($status === 'cancelada') {
        wp_send_json_error('Esta encomenda já foi cancelada.');
        return;
    }

    update_post_meta($pid, '_encomenda_status', 'cancelada');
    wp_send_json_success('Encomenda cancelada com sucesso.');
}
add_action('wp_ajax_cancelar_encomenda', 'carochinha_cancelar_encomenda');
add_action('wp_ajax_nopriv_cancelar_encomenda', 'carochinha_cancelar_encomenda');


// =====================================================================
// 14. AJAX — FORMULÁRIO DE CONTACTO (Envia email à loja)
// =====================================================================
function carochinha_enviar_contacto() {

    $nome     = sanitize_text_field($_POST['nome'] ?? '');
    $email    = sanitize_email($_POST['email'] ?? '');
    $assunto  = sanitize_text_field($_POST['assunto'] ?? '');
    $mensagem = sanitize_textarea_field($_POST['mensagem'] ?? '');

    if (empty($nome)) { wp_send_json_error('Por favor, indique o seu nome.'); return; }
    if (empty($email) || !is_email($email)) { wp_send_json_error('Por favor, indique um email válido.'); return; }
    if (empty($assunto)) { wp_send_json_error('Por favor, indique o assunto.'); return; }
    if (empty($mensagem)) { wp_send_json_error('Por favor, escreva a sua mensagem.'); return; }

    $admin_email = get_option('admin_email');
    $assunto_email = 'Contacto via Site — ' . $assunto;

    $corpo  = "=== NOVA MENSAGEM DE CONTACTO — CAROCHINHA STORE ===\n\n";
    $corpo .= "Data: " . date('d/m/Y H:i:s') . "\n\n";
    $corpo .= "--- REMETENTE ---\n";
    $corpo .= "Nome: {$nome}\n";
    $corpo .= "Email: {$email}\n\n";
    $corpo .= "--- ASSUNTO ---\n";
    $corpo .= "{$assunto}\n\n";
    $corpo .= "--- MENSAGEM ---\n";
    $corpo .= "{$mensagem}\n\n";
    $corpo .= "---\n";
    $corpo .= "Responda diretamente a este email para contactar o cliente.\n";

    $headers = array('Reply-To: ' . $nome . ' <' . $email . '>');

    wp_mail($admin_email, $assunto_email, $corpo, $headers);

    wp_send_json_success('Mensagem enviada com sucesso!');
}
add_action('wp_ajax_enviar_contacto', 'carochinha_enviar_contacto');
add_action('wp_ajax_nopriv_enviar_contacto', 'carochinha_enviar_contacto');