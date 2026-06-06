<?php
/**
 * Template Name: Minha Conta
 * Descrição: Página de perfil do cliente com histórico de encomendas
 */
get_header();
?>

<main class="page-minha-conta" style="margin-top: 70px;">
    <div class="container">

        <!-- CABEÇALHO -->
        <div class="page-account-header">
            <h1><i class="fas fa-user-circle"></i> MINHA <span>CONTA</span></h1>
            <p>Consulte as suas encomendas e acompanhe o estado dos seus pedidos</p>
        </div>

        <!-- FORMULÁRIO DE LOGIN POR EMAIL -->
        <div class="account-login-box" id="accountLoginBox">
            <div class="login-icon"><i class="fas fa-envelope"></i></div>
            <h3>Consultar as minhas encomendas</h3>
            <p>Introduza o email que utilizou na compra para ver o seu histórico.</p>
            <div class="account-field">
                <input type="email" id="accountEmail" placeholder="O seu email...">
            </div>
            <div class="account-erro" id="accountErro" style="display:none;"></div>
            <button class="btn-primary account-search-btn" id="accountSearchBtn">
                <i class="fas fa-search"></i> CONSULTAR ENCOMENDAS
            </button>
        </div>

        <!-- PERFIL DO CLIENTE + LISTA DE ENCOMENDAS (escondido até pesquisa) -->
        <div class="account-dashboard" id="accountDashboard" style="display:none;">

            <!-- PERFIL RESUMIDO -->
            <div class="account-profile-card" id="accountProfile">
                <div class="profile-avatar"><i class="fas fa-user-circle"></i></div>
                <div class="profile-info">
                    <h3 id="profileNome">—</h3>
                    <p id="profileEmail">—</p>
                    <p id="profileTelefone">—</p>
                </div>
                <button class="btn-logout" id="accountLogout">
                    <i class="fas fa-sign-out-alt"></i> Sair
                </button>
            </div>

            <!-- ESTATÍSTICAS -->
            <div class="account-stats">
                <div class="account-stat">
                    <span class="stat-value" id="statTotal">0</span>
                    <span class="stat-label">Encomendas</span>
                </div>
                <div class="account-stat">
                    <span class="stat-value" id="statPendentes">0</span>
                    <span class="stat-label">Pendentes</span>
                </div>
                <div class="account-stat">
                    <span class="stat-value" id="statConcluidas">0</span>
                    <span class="stat-label">Concluídas</span>
                </div>
                <div class="account-stat">
                    <span class="stat-value" id="statValorTotal">0 €</span>
                    <span class="stat-label">Valor Total</span>
                </div>
            </div>

            <!-- LISTA DE ENCOMENDAS -->
            <h2 class="orders-title"><i class="fas fa-box"></i> As Minhas Encomendas</h2>
            <div class="orders-list" id="ordersList">
                <!-- Preenchido via JS -->
            </div>
        </div>

    </div>
</main>

<?php get_footer(); ?>