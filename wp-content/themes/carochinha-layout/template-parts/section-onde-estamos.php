<section id="onde-estamos">
    <div class="container">
        <div class="section-title">
            <h2>ONDE <span>ESTAMOS</span></h2>
            <p>Venha visitar-nos e conhecer os nossos clássicos</p>
            <div class="divider"></div>
        </div>

        <div class="location-grid">
            <div class="map-container">
                <?php 
                // CORRIGIDO: Mapa real apontando para Coimbra
                $mapa_url = get_theme_mod('contacto_mapa_embed', 
                    'https://maps.google.com/maps?q=Rua+Coronel+J%C3%BAlio+Veiga+Sim%C3%A3o,+Loreto,+3025-307+Coimbra,+Portugal&t=&z=16&ie=UTF8&iwloc=&output=embed'
                ); 
                ?>
                <iframe 
                    src="<?php echo esc_url($mapa_url); ?>" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <div class="location-info">
                <h3>Carochinha <span>Store</span></h3>
                
                <!-- CORRIGIDO: Morada real de Coimbra -->
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-text">
                        <strong>Morada</strong>
                        <span><?php echo esc_html(get_theme_mod('contacto_morada', 'Rua Coronel Júlio Veiga Simão, Loreto, 3025-307 Coimbra')); ?></span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="info-text">
                        <strong>Telefone</strong>
                        <span><?php echo esc_html(get_theme_mod('contacto_telefone', '+351 912 345 678')); ?></span>
                    </div>
                </div>

                <!-- CORRIGIDO: Email atualizado -->
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-text">
                        <strong>Email</strong>
                        <span><?php echo esc_html(get_theme_mod('contacto_email', 'geral@carochinhastore.pt')); ?></span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="info-text">
                        <strong>Horário</strong>
                        <span><?php echo esc_html(get_theme_mod('contacto_horario', 'Seg-Sex: 9h-18h | Sáb: 9h-13h')); ?></span>
                    </div>
                </div>

                <!-- Botão "Como Chegar" — agora com link real para Google Maps -->
                <div style="margin-top: 25px;">
                    <a href="<?php echo esc_url(get_theme_mod('contacto_google_maps_link', 
                        'https://www.google.com/maps/dir//Rua+Coronel+J%C3%BAlio+Veiga+Sim%C3%A3o,+Loreto,+3025-307+Coimbra,+Portugal'
                    )); ?>" target="_blank" class="btn-primary">
                        <i class="fas fa-directions"></i> Como Chegar
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>