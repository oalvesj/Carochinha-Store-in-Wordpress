<?php
/**
 * Template Name: Página do Carrinho
 * Descrição: Página dedicada do carrinho de compras (como Amazon)
 */
get_header();
?>

<main class="page-carrinho" style="margin-top: 70px;">
    <div class="container">

        <!-- CABEÇALHO DA PÁGINA -->
        <div class="page-cart-header">
            <h1><i class="fas fa-shopping-cart"></i> O SEU <span>CARRINHO</span></h1>
            <a href="<?php echo home_url(); ?>" class="btn-back-home">
                <i class="fas fa-arrow-left"></i> Continuar a Comprar
            </a>
        </div>

        <!-- CONTEÚDO PRINCIPAL: GRID 2 COLUNAS -->
        <div class="page-cart-grid" id="pageCartGrid">

            <!-- COLUNA ESQUERDA: LISTA DE ITENS -->
            <div class="page-cart-items" id="pageCartItems">
                <p class="cart-empty-page"><i class="fas fa-shopping-cart"></i> O seu carrinho está vazio.<br><a href="<?php echo home_url(); ?>#carros">Explorar Carros</a> ou <a href="<?php echo home_url(); ?>#pecas">Ver Peças</a></p>
            </div>

            <!-- COLUNA DIREITA: RESUMO + CHECKOUT -->
            <div class="page-cart-sidebar" id="pageCartSidebar" style="display:none;">

                <!-- RESUMO FINANCEIRO -->
                <div class="sidebar-box">
                    <h3><i class="fas fa-receipt"></i> Resumo do Pedido</h3>
                    <div class="summary-line">
                        <span>Subtotal</span>
                        <span id="pageSubtotal">0,00 €</span>
                    </div>
                    <div class="summary-line">
                        <span>IVA (23%)</span>
                        <span id="pageIVA">0,00 €</span>
                    </div>
                    <div class="summary-line summary-total">
                        <span>Total</span>
                        <span id="pageTotal">0,00 €</span>
                    </div>
                </div>

                <!-- FORMULÁRIO DE DADOS -->
                <div class="sidebar-box" id="pageCheckoutBox">
                    <h3><i class="fas fa-user"></i> Dados para Encomenda</h3>
                    <div class="page-checkout-field">
                        <label for="page-nome">Nome Completo *</label>
                        <input type="text" id="page-nome" placeholder="Ex: João Silva">
                    </div>
                    <div class="page-checkout-field">
                        <label for="page-email">Email *</label>
                        <input type="email" id="page-email" placeholder="exemplo@email.com">
                    </div>
                    <div class="page-checkout-field">
                        <label for="page-telefone">Telefone *</label>
                        <input type="tel" id="page-telefone" placeholder="+351 9xx xxx xxx">
                    </div>
                    <div class="page-checkout-erro" id="pageCheckoutErro" style="display:none;"></div>
                    <button class="btn-primary page-confirm-btn" id="pageConfirmarBtn">
                        <i class="fas fa-lock"></i> CONFIRMAR ENCOMENDA
                    </button>
                </div>

                <!-- LIMPAR CARRINHO -->
                <button class="btn-clear-page" id="pageClearCart">
                    <i class="fas fa-trash"></i> Limpar Carrinho
                </button>
            </div>
        </div>

        <!-- ECRÃ DE SUCESSO (escondido) -->
        <div class="page-cart-success" id="pageCartSuccess" style="display:none;">
            <div class="success-box">
                <div class="success-icon-big"><i class="fas fa-check-circle"></i></div>
                <h2>Encomenda Registada com Sucesso!</h2>
                <p class="success-numero-big" id="pageSuccessNumero"></p>
                <p class="success-msg-big">Obrigado, <strong id="pageSuccessNome"></strong>!</p>
                <p class="success-detail-big">
                    A sua encomenda no valor de <strong id="pageSuccessTotal"></strong> foi registada.
                    Entraremos em contacto brevemente para confirmar disponibilidade e combinar a entrega.
                </p>
                <div class="success-actions">
                    <a href="<?php echo home_url('/minha-conta/'); ?>" class="btn-primary" id="pageVerCompra">
                        <i class="fas fa-eye"></i> VEJA AQUI A SUA COMPRA
                    </a>
                    <a href="<?php echo home_url(); ?>" class="btn-secondary-outline">
                        <i class="fas fa-shopping-cart"></i> CONTINUAR A COMPRAR
                    </a>
                </div>
            </div>
        </div>

    </div>
</main>

<?php get_footer(); ?>