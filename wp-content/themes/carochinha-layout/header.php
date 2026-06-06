<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="navbar" id="navbar">
    <div class="nav-container">
        <!-- ATUALIZADO: Logo com imagem do Fusca -->
        <a href="<?php echo home_url(); ?>" class="nav-logo">
            <img src="<?php echo get_template_directory_uri(); ?>/Imagens/logo-branca.png" alt="Carochinha Store" class="nav-logo-img">
            CAROCHINHA <span>STORE</span>
        </a>

        <ul class="nav-menu" id="navMenu">
            <li><a href="<?php echo home_url(); ?>">Início</a></li>
            <li><a href="<?php echo home_url(); ?>#quem-somos">Quem Somos</a></li>
            <li><a href="<?php echo home_url(); ?>#carros">Carros</a></li>
            <li><a href="<?php echo home_url(); ?>#pecas">Peças</a></li>
            <li><a href="<?php echo home_url(); ?>#onde-estamos">Onde Estamos</a></li>
            <li><a href="<?php echo home_url(); ?>#contacto">Contacto</a></li>
            <li><a href="<?php echo home_url('/minha-conta/'); ?>"><i class="fas fa-user-circle"></i> Minha Conta</a></li>
        </ul>

        <div class="nav-right">

            <!-- Carrinho de Compras -->
            <div class="nav-cart" id="navCart">
                <button class="cart-btn" id="cartToggle" aria-label="Carrinho de Compras">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count" id="cartCount">0</span>
                </button>

                <!-- Dropdown do Carrinho -->
                <div class="cart-dropdown" id="cartDropdown" style="display:none;">

                    <!-- CABEÇALHO -->
                    <div class="cart-header">
                        <h4><i class="fas fa-shopping-cart"></i> Meu Carrinho</h4>
                        <button class="cart-close" id="cartClose"><i class="fas fa-times"></i></button>
                    </div>

                    <!-- LISTA DE ITENS -->
                    <div class="cart-items" id="cartItems">
                        <p class="cart-empty"><i class="fas fa-shopping-cart"></i> O carrinho está vazio</p>
                    </div>

                    <!-- RODAPÉ: TOTAIS + FORMULÁRIO + AÇÕES -->
                    <div class="cart-footer" id="cartFooter" style="display:none;">

                        <!-- Totais calculados pelo PHP -->
                        <div class="cart-summary">
                            <div class="cart-summary-line">
                                <span>Subtotal:</span>
                                <span id="cartSubtotal">0,00 €</span>
                            </div>
                            <div class="cart-summary-line">
                                <span>IVA (23%):</span>
                                <span id="cartIVA">0,00 €</span>
                            </div>
                            <div class="cart-summary-line cart-total">
                                <span>Total:</span>
                                <span id="cartTotal">0,00 €</span>
                            </div>
                        </div>

                        <!-- Formulário de Checkout (dados do cliente) -->
                        <div class="cart-checkout-form" id="cartCheckoutForm" style="display:none;">
                            <div class="checkout-form-title">
                                <i class="fas fa-user"></i> Dados para Encomenda
                            </div>
                            <div class="checkout-field">
                                <label for="checkout-nome">Nome Completo *</label>
                                <input type="text" id="checkout-nome" placeholder="Ex: João Silva" required>
                            </div>
                            <div class="checkout-field">
                                <label for="checkout-email">Email *</label>
                                <input type="email" id="checkout-email" placeholder="exemplo@email.com" required>
                            </div>
                            <div class="checkout-field">
                                <label for="checkout-telefone">Telefone *</label>
                                <input type="tel" id="checkout-telefone" placeholder="+351 9xx xxx xxx" required>
                            </div>
                            <div class="checkout-erro" id="checkoutErro" style="display:none;"></div>

                            <button class="btn-primary cart-confirm-btn" id="btnConfirmarEncomenda">
                                <i class="fas fa-paper-plane"></i> CONFIRMAR ENCOMENDA
                            </button>
                            <button class="btn-checkout-voltar" id="btnVoltarCarrinho">
                                <i class="fas fa-arrow-left"></i> Voltar ao Carrinho
                            </button>
                        </div>

                        <!-- Botões normais do carrinho -->
                        <div class="cart-actions" id="cartActions">
                            <a href="<?php echo home_url('/carrinho/'); ?>" class="btn-primary cart-checkout-btn" style="text-align:center;">
                                <i class="fas fa-expand"></i> VER CARRINHO COMPLETO
                            </a>
                            <button class="btn-primary cart-checkout-btn" id="btnFinalizarCompra" style="background:linear-gradient(135deg,#27ae60,#2ecc71); box-shadow:0 4px 20px rgba(39,174,96,0.35);">
                                <i class="fas fa-check"></i> FINALIZAR COMPRA
                            </button>
                            <button class="btn-clear-cart" id="btnClearCart">
                                <i class="fas fa-trash"></i> Limpar Carrinho
                            </button>
                        </div>
                    </div>

                    <!-- Ecrã de confirmação após encomenda -->
                    <div class="cart-success" id="cartSuccess" style="display:none;">
                        <div class="success-icon"><i class="fas fa-check-circle"></i></div>
                        <h4>Encomenda Registada!</h4>
                        <p class="success-numero" id="successNumero"></p>
                        <p class="success-msg">Obrigado, <span id="successNome"></span>!</p>
                        <p class="success-detail">
                            A sua encomenda no valor de <strong id="successTotal"></strong> foi registada com sucesso. 
                            Entraremos em contacto brevemente.
                        </p>
                        <a href="<?php echo home_url('/minha-conta/'); ?>" class="btn-primary cart-new-order" id="btnVerCompra" style="margin-bottom:8px;">
                            <i class="fas fa-eye"></i> VEJA AQUI A SUA COMPRA
                        </a>
                        <button class="btn-primary cart-new-order" id="btnNovaCompra" style="background:linear-gradient(135deg,var(--accent),var(--accent-hover));">
                            <i class="fas fa-shopping-cart"></i> NOVA COMPRA
                        </button>
                    </div>

                </div>
            </div>

            <div class="nav-social desktop-only">
                <a href="<?php echo esc_url(get_theme_mod('facebook_url','#')); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="<?php echo esc_url(get_theme_mod('instagram_url','#')); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
            </div>
            <div class="nav-search desktop-only">
                <i class="fas fa-search search-icon"></i>
                <form role="search" method="get" action="<?php echo home_url('/'); ?>">
                    <input type="search" name="s" placeholder="Pesquisar..." value="<?php echo get_search_query(); ?>">
                </form>
            </div>
            <button class="nav-toggle" id="navToggle" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</nav>