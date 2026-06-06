<?php
/**
 * O modelo principal do tema Carochinha Store.
 * Este ficheiro renderiza todo o layout que desenvolveste.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo">
                <div class="logo-icon">C</div>
                CAROCHINHA <span>STORE</span>
            </a>
            
            <div class="nav-menu" id="nav-menu">
                <a href="#inicio" class="active">Início</a>
                <a href="#quem-somos">Quem Somos</a>
                <a href="#carros">Fuscas</a>
                <a href="#pecas">Peças</a>
                <a href="#orcamento">Orçamento</a>
                <a href="#onde-estamos">Onde Estamos</a>
            </div>

            <div class="nav-right desktop-only">
                <div class="nav-social">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                </div>
                <div class="nav-search">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" placeholder="Procurar peças...">
                </div>
            </div>

            <button class="nav-toggle" id="nav-toggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <section id="inicio" class="hero-carousel">
        <div class="carousel-slide active">
            <img src="https://images.unsplash.com/photo-1541443131876-44b03de101c5?q=80&w=2070" alt="Fusca Clássico">
            <div class="carousel-overlay">
                <div class="hero-content">
                    <h1>RESTAURANDO <span>LENDAS</span></h1>
                    <p>Venda de exemplares únicos, peças genuínas e a melhor manutenção para o teu clássico.</p>
                    <a href="#carros" class="btn-primary">Explorar Stock</a>
                </div>
            </div>
        </div>
        <div class="carousel-dots">
            <button class="active"></button>
            <button></button>
            <button></button>
        </div>
    </section>

    <section id="quem-somos">
        <div class="container">
            <div class="about-grid">
                <div class="about-text">
                    <div class="section-title" style="text-align: left;">
                        <h2>A NOSSA <span>HISTÓRIA</span></h2>
                        <div class="divider" style="margin-left: 0;"></div>
                    </div>
                    <h3>Paixão por Fuscas desde 1990</h3>
                    <p>A Carochinha Store nasceu do desejo de preservar a cultura dos clássicos refrigerados a ar em Portugal.</p>
                    <p>O que começou como uma pequena garagem de restauro, hoje é a maior referência em venda de peças e manutenção especializada de Fuscas (Carocha).</p>
                    
                    <div class="about-stats">
                        <div class="stat-item">
                            <div class="stat-number">500+</div>
                            <div class="stat-label">Restauros</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">12k</div>
                            <div class="stat-label">Peças</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">25</div>
                            <div class="stat-label">Anos</div>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1517524006039-e8d44d3842c6?q=80&w=2000" alt="Oficina Carochinha">
                </div>
            </div>
        </div>
    </section>

    <section id="carros">
        <div class="container">
            <div class="section-title">
                <h2>STOCK DE <span>FUSCAS</span></h2>
                <p>Modelos exclusivos prontos para a estrada.</p>
                <div class="divider"></div>
            </div>
            
            <div class="cars-grid">
                <div class="car-card">
                    <div class="car-card-img">
                        <img src="https://images.unsplash.com/photo-1494906109119-4165bf79c246?q=80&w=1974" alt="Fusca 1967">
                    </div>
                    <div class="car-card-body">
                        <span class="car-year">1967</span>
                        <h3>Fusca Azul Diamante</h3>
                        <p class="car-desc">Motor 1300, restauro de concurso, 100% original.</p>
                        <div class="car-price">28.500€</div>
                    </div>
                </div>
                </div>
        </div>
    </section>

    <section id="orcamento">
        <div class="container">
            <div class="section-title">
                <h2>PEDIR <span>ORÇAMENTO</span></h2>
                <div class="divider"></div>
            </div>
            <div class="orcamento-wrapper">
                <form action="#">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nome Completo</label>
                            <input type="text" placeholder="Teu nome">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" placeholder="teu@email.com">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Serviço Pretendido</label>
                        <select>
                            <option>Manutenção Geral</option>
                            <option>Pintura e Chaparia</option>
                            <option>Restauro de Motor</option>
                            <option>Compra de Peças Específicas</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Mensagem / Detalhes do Veículo</label>
                        <textarea rows="5" placeholder="Descreve o que precisas..."></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%;">Enviar Pedido</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="logo">CAROCHINHA <span>STORE</span></div>
                    <p>A tua oficina especializada em Fuscas. Qualidade, confiança e história em cada detalhe.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Links</h4>
                    <ul>
                        <li><a href="#inicio">Início</a></li>
                        <li><a href="#carros">Venda</a></li>
                        <li><a href="#pecas">Peças</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="#">Privacidade</a></li>
                        <li><a href="#">Termos</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; <?php echo date('Y'); ?> Carochinha Store. Todos os direitos reservados.
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>