<?php
/**
 * Gerar lista de produtos (Fuscas e Peças) - Versão Final
 */
$produtos_db = array();

// 1. BUSCAR FUSCAS
$query_fuscas = new WP_Query(array(
    'post_type'      => 'fusca',
    'posts_per_page' => -1,
    'post_status'    => 'publish'
));

if ($query_fuscas->have_posts()) {
    while ($query_fuscas->have_posts()) {
        $query_fuscas->the_post();
        $pid = get_the_ID();
        
        // Busca o campo exato que definimos no functions.php (_car_price)
        $preco_raw = get_post_meta($pid, '_car_price', true);
        
        // Se estiver vazio, tenta os fallbacks
        if (!$preco_raw) $preco_raw = get_post_meta($pid, 'car_price', true);
        
        $preco_num = (float) str_replace(',', '.', preg_replace('/[^0-9,.]/', '', $preco_raw));
        
        $produtos_db[] = array(
            'nome'  => '🚗 ' . get_the_title(),
            'preco' => $preco_num
        );
    }
}
wp_reset_postdata();

// 2. BUSCAR PEÇAS
$query_pecas = new WP_Query(array(
    'post_type'      => 'peca',
    'posts_per_page' => -1,
    'post_status'    => 'publish'
));

if ($query_pecas->have_posts()) {
    while ($query_pecas->have_posts()) {
        $query_pecas->the_post();
        $pid_peca = get_the_ID();

        // Busca o campo exato que definimos no functions.php (_peca_preco)
        $preco_peca_raw = get_post_meta($pid_peca, '_peca_preco', true);
        
        if (!$preco_peca_raw) $preco_peca_raw = get_post_meta($pid_peca, 'peca_preco', true);
        
        $preco_num = (float) str_replace(',', '.', preg_replace('/[^0-9,.]/', '', $preco_peca_raw));
        
        $produtos_db[] = array(
            'nome'  => '⚙️ ' . get_the_title(),
            'preco' => $preco_num
        );
    }
}
wp_reset_postdata();
?>

<script>
    // Passagem de dados para o JS
    var listaProdutos = <?php echo json_encode($produtos_db); ?>;
    console.log("Produtos carregados:", listaProdutos);
</script>

<section id="orcamento">
    <div class="container">
        <div class="section-title">
            <h2>FAÇA SEU <span>ORÇAMENTO</span></h2>
            <p>Adicione fuscas e peças — o valor calcula automaticamente</p>
            <div class="divider"></div>
        </div>

        <div class="orcamento-wrapper">
            <div class="form-row">
                <div class="form-group">
                    <label for="orc-nome">Nome Completo</label>
                    <input type="text" id="orc-nome" placeholder="Ex: João Silva">
                </div>
                <div class="form-group">
                    <label for="orc-email">E-mail</label>
                    <input type="email" id="orc-email" placeholder="exemplo@email.com">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="orc-tel">Telefone / WhatsApp</label>
                    <input type="tel" id="orc-tel" placeholder="+351 9xx xxx xxx">
                </div>
                <div class="form-group">
                    <label for="orc-servico">Tipo de Pedido</label>
                    <select id="orc-servico">
                        <option value="compra">Compra de Fusca</option>
                        <option value="pecas">Compra de Peças</option>
                        <option value="manutencao">Manutenção Especializada</option>
                        <option value="restauro">Restauro de Clássico</option>
                    </select>
                </div>
            </div>

            <h3 style="color:var(--white); margin:30px 0 15px; font-size:18px; font-family:'Bebas Neue', sans-serif; letter-spacing:1px;">
                <i class="fas fa-shopping-cart" style="color:var(--accent); margin-right:8px;"></i> Itens Selecionados
            </h3>

            <div id="orcamento-items"></div>

            <button type="button" class="btn-add-item" onclick="addItem()">
                <i class="fas fa-plus-circle"></i> ADICIONAR NOVO ITEM
            </button>

            <div class="orcamento-resumo">
                <div class="resumo-line">
                    <span>Tipos de itens:</span>
                    <span id="resumo-count">0</span>
                </div>
                <div class="resumo-line">
                    <span>Quantidade total:</span>
                    <span id="resumo-qty">0</span>
                </div>
                <div class="resumo-line total">
                    <span>VALOR TOTAL ESTIMADO:</span>
                    <span class="price" id="resumo-total">€ 0,00</span>
                </div>
            </div>

            <div style="text-align:center; margin-top:35px;">
                <button type="button" class="btn-primary" onclick="enviarOrcamento()">
                    <i class="fas fa-paper-plane"></i> ENVIAR PEDIDO AGORA
                </button>
            </div>
        </div>
    </div>
</section>