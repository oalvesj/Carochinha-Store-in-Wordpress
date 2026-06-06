<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="logo">CAROCHINHA <span>STORE</span></div>
                <p>A maior referência em Fuscas em Portugal. Venda, peças originais e manutenção especializada.</p>
                <div class="footer-social">
                    <a href="<?php echo esc_url(get_theme_mod('facebook_url','#')); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo esc_url(get_theme_mod('instagram_url','#')); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <!-- CORRIGIDO: Removido Orçamento, adicionado Onde Estamos -->
            <div class="footer-col">
                <h4>Navegação</h4>
                <ul>
                    <li><a href="#quem-somos">Quem Somos</a></li>
                    <li><a href="#carros">Carros</a></li>
                    <li><a href="#pecas">Peças</a></li>
                    <li><a href="#onde-estamos">Onde Estamos</a></li>
                </ul>
            </div>

            <!-- CORRIGIDO: Links de Orçamento substituídos -->
            <div class="footer-col">
                <h4>Serviços</h4>
                <ul>
                    <li><a href="#carros">Venda de Fuscas</a></li>
                    <li><a href="#pecas">Peças Originais</a></li>
                    <li><a href="#onde-estamos">Manutenção</a></li>
                    <li><a href="#onde-estamos">Restauro</a></li>
                </ul>
            </div>

            <!-- CORRIGIDO: Contactos com dados reais e fallbacks atualizados -->
            <div class="footer-col">
                <h4>Contactos</h4>
                <ul>
                    <li>
                        <i class="fas fa-map-marker-alt" style="color:var(--accent);margin-right:8px"></i>
                        <?php echo esc_html(get_theme_mod('contacto_morada', 'Rua Coronel Júlio Veiga Simão, Loreto, 3025-307 Coimbra')); ?>
                    </li>
                    <li>
                        <i class="fas fa-phone" style="color:var(--accent);margin-right:8px"></i>
                        <?php echo esc_html(get_theme_mod('contacto_telefone', '+351 912 345 678')); ?>
                    </li>
                    <li>
                        <i class="fas fa-envelope" style="color:var(--accent);margin-right:8px"></i>
                        <?php echo esc_html(get_theme_mod('contacto_email', 'geral@carochinhastore.pt')); ?>
                    </li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?php echo date('Y'); ?> Carochinha Store. Todos os direitos reservados. | Projeto Final — Curso Técnico Multimédia
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>