<section id="carros" class="section-cars">
    <div class="container">
        <div class="section-title">
            <h2>NOSSOS <span>FUSCAS</span></h2>
            <p>Modelos exclusivos, restaurados com rigor e paixão.</p>
            <div class="divider"></div>
        </div>

        <div class="cars-grid">
            <?php
            // 1. Configuração da Query para puxar do Painel
            $args = array(
                'post_type'      => 'fusca',
                'posts_per_page' => 3,
                'orderby'        => 'date',
                'order'          => 'DESC'
            );
            $query = new WP_Query($args);

            // 2. Se existirem Fuscas no Painel Administrativo...
            if ($query->have_posts()) :
                // CORRIGIDO: Contador para imagens fallback diferentes
                $fallback_counter = 4;

                while ($query->have_posts()) : $query->the_post(); 
                    $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
                    $preco = get_post_meta(get_the_ID(), '_car_price', true);
                    ?>
                    <div class="car-card">
                        <div class="car-card-img">
                            <?php if ($thumb) : ?>
                                <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title(); ?>">
                            <?php else : ?>
                                <!-- CORRIGIDO: Cada card sem thumbnail usa imagem diferente (fusca_4, fusca_5, fusca_6) -->
                                <img src="<?php echo get_template_directory_uri(); ?>/Imagens/fusca_<?php echo $fallback_counter; ?>.jpg" alt="<?php the_title(); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="car-card-body">
                            <span class="car-year"><?php echo get_post_meta(get_the_ID(), '_car_year', true) ?: 'Clássico'; ?></span>
                            <h3><?php the_title(); ?></h3>
                            <div class="car-desc"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></div>
                            <div class="car-price">
                                <?php echo $preco ? number_format((float)$preco, 2, ',', '.') . ' €' : 'Consulte-nos'; ?>
                            </div>
                            <!-- NOVO: Botão Adicionar ao Carrinho -->
                            <button class="btn-add-to-cart" 
                                    data-id="fusca-<?php echo get_the_ID(); ?>"
                                    data-name="<?php echo esc_attr(get_the_title()); ?>"
                                    data-price="<?php echo esc_attr($preco ?: 0); ?>"
                                    data-type="fusca">
                                <i class="fas fa-cart-plus"></i> Adicionar ao Carrinho
                            </button>
                        </div>
                    </div>
                <?php 
                    $fallback_counter++;
                    endwhile;
                wp_reset_postdata();

            // 3. Se o Painel estiver VAZIO — cards estáticos com imagens diferentes
            else : ?>
                
                <div class="car-card">
                    <div class="car-card-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/Imagens/fusca_4.jpg" alt="Fusca 1300">
                    </div>
                    <div class="car-card-body">
                        <span class="car-year">1974</span>
                        <h3>Fusca 1300 (1974)</h3>
                        <p class="car-desc">Ícone de fiabilidade em excelente estado original.</p>
                        <div class="car-price">12.500 €</div>
                        <button class="btn-add-to-cart" 
                                data-id="fusca-1"
                                data-name="Fusca 1300 (1974)"
                                data-price="12500"
                                data-type="fusca">
                            <i class="fas fa-cart-plus"></i> Adicionar ao Carrinho
                        </button>
                    </div>
                </div>

                <div class="car-card">
                    <div class="car-card-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/Imagens/fusca_5.jpg" alt="Fusca 1500">
                    </div>
                    <div class="car-card-body">
                        <span class="car-year">1972</span>
                        <h3>Fusca 1500 "Fuscão" (1972)</h3>
                        <p class="car-desc">Modelo potente e valorizado, exemplar restaurado.</p>
                        <div class="car-price">18.000 €</div>
                        <button class="btn-add-to-cart" 
                                data-id="fusca-2"
                                data-name="Fusca 1500 Fuscão (1972)"
                                data-price="18000"
                                data-type="fusca">
                            <i class="fas fa-cart-plus"></i> Adicionar ao Carrinho
                        </button>
                    </div>
                </div>

                <div class="car-card">
                    <div class="car-card-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/Imagens/fusca_6.jpg" alt="Fusca Especial">
                    </div>
                    <div class="car-card-body">
                        <span class="car-year">Clássico</span>
                        <h3>Fusca Série Especial</h3>
                        <p class="car-desc">Exemplar único disponível para venda imediata.</p>
                        <div class="car-price">Sob Consulta</div>
                        <button class="btn-add-to-cart" 
                                data-id="fusca-3"
                                data-name="Fusca Série Especial"
                                data-price="0"
                                data-type="fusca">
                            <i class="fas fa-cart-plus"></i> Adicionar ao Carrinho
                        </button>
                    </div>
                </div>

            <?php endif; ?>
        </div>
    </div>
</section>