<section id="contacto">
    <div class="container">
        <div class="section-title">
            <h2>FALE <span>CONNOSCO</span></h2>
            <p>Tem alguma dúvida? Envie-nos uma mensagem e respondemos brevemente</p>
            <div class="divider"></div>
        </div>

        <div class="contacto-grid">

            <!-- COLUNA ESQUERDA: INFO DE CONTACTO -->
            <div class="contacto-info">
                <h3>Carochinha <span>Store</span></h3>
                <p>Estamos disponíveis para esclarecer qualquer dúvida sobre os nossos Fuscas, peças e serviços de manutenção.</p>

                <div class="contacto-info-item">
                    <div class="contacto-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <strong>Morada</strong>
                        <span><?php echo esc_html(get_theme_mod('contacto_morada', 'Rua Coronel Júlio Veiga Simão, Loreto, 3025-307 Coimbra')); ?></span>
                    </div>
                </div>

                <div class="contacto-info-item">
                    <div class="contacto-info-icon"><i class="fas fa-phone"></i></div>
                    <div>
                        <strong>Telefone</strong>
                        <span><?php echo esc_html(get_theme_mod('contacto_telefone', '+351 912 345 678')); ?></span>
                    </div>
                </div>

                <div class="contacto-info-item">
                    <div class="contacto-info-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <strong>Email</strong>
                        <span><?php echo esc_html(get_theme_mod('contacto_email', 'oalvesj@gmail.com')); ?></span>
                    </div>
                </div>

                <div class="contacto-info-item">
                    <div class="contacto-info-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <strong>Horário</strong>
                        <span><?php echo esc_html(get_theme_mod('contacto_horario', 'Seg-Sex: 9h-18h | Sáb: 9h-13h')); ?></span>
                    </div>
                </div>
            </div>

            <!-- COLUNA DIREITA: FORMULÁRIO -->
            <div class="contacto-form-box">
                <div class="contacto-form" id="contactoForm">
                    <div class="contacto-field">
                        <label for="contacto-nome">Nome *</label>
                        <input type="text" id="contacto-nome" placeholder="O seu nome completo">
                    </div>
                    <div class="contacto-field">
                        <label for="contacto-email">Email *</label>
                        <input type="email" id="contacto-email" placeholder="exemplo@email.com">
                    </div>
                    <div class="contacto-field">
                        <label for="contacto-assunto">Assunto *</label>
                        <input type="text" id="contacto-assunto" placeholder="Ex: Informação sobre Fusca 1300">
                    </div>
                    <div class="contacto-field">
                        <label for="contacto-mensagem">Mensagem *</label>
                        <textarea id="contacto-mensagem" rows="5" placeholder="Escreva aqui a sua mensagem..."></textarea>
                    </div>

                    <div class="contacto-erro" id="contactoErro" style="display:none;"></div>

                    <button class="btn-primary contacto-submit-btn" id="btnEnviarContacto">
                        <i class="fas fa-paper-plane"></i> ENVIAR MENSAGEM
                    </button>
                </div>

                <!-- Ecrã de sucesso -->
                <div class="contacto-sucesso" id="contactoSucesso" style="display:none;">
                    <div class="contacto-sucesso-icon"><i class="fas fa-check-circle"></i></div>
                    <h4>Mensagem Enviada!</h4>
                    <p>Obrigado pelo seu contacto. Responderemos o mais brevemente possível.</p>
                    <button class="btn-primary contacto-nova-btn" id="btnNovoContacto">
                        <i class="fas fa-envelope"></i> ENVIAR OUTRA MENSAGEM
                    </button>
                </div>
            </div>

        </div>
    </div>
</section>