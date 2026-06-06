<section id="pecas">
    <div class="container">
        <div class="section-title">
            <h2>PEÇAS & <span>ACESSÓRIOS</span></h2>
            <p>Peças originais e aftermarket para o seu Fusca</p>
            <div class="divider"></div>
        </div>

        <div class="parts-grid">
            <?php
            // Query para buscar as peças cadastradas no Painel
            $pecas_query = new WP_Query(array(
                'post_type'      => 'peca',
                'posts_per_page' => 8,
                'post_status'    => 'publish'
            ));

            if($pecas_query->have_posts()):
                // CORRIGIDO: Imagens fallback diferentes para cada peça sem thumbnail
                $fallback_images = array('motor.webp', 'banco.webp', 'porta.webp');
                $fallback_counter = 0;

                while($pecas_query->have_posts()): $pecas_query->the_post();
                    $preco = get_post_meta(get_the_ID(), '_peca_preco', true);
                    $ref   = get_post_meta(get_the_ID(), '_peca_referencia', true);
                    $thumb = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
            ?>
                <div class="part-card part-card-with-img">
                    <!-- NOVO: Imagem da peça -->
                    <div class="part-card-img">
                        <?php if ($thumb) : ?>
                            <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title(); ?>">
                        <?php else : ?>
                            <!-- Fallback: usa motor.webp, banco.webp, porta.webp de forma cíclica -->
                            <img src="<?php echo get_template_directory_uri(); ?>/Imagens/<?php echo $fallback_images[$fallback_counter % 3]; ?>" alt="<?php the_title(); ?>">
                        <?php endif; ?>
                    </div>

                    <div class="part-card-body">
                        <h3><?php the_title(); ?></h3>
                        
                        <?php if($ref): ?>
                            <div class="part-ref">Ref: <?php echo esc_html($ref); ?></div>
                        <?php endif; ?>

                        <?php if($preco): ?>
                            <div class="part-price">
                                €<?php echo number_format((float)$preco, 2, ',', '.'); ?>
                            </div>
                        <?php endif; ?>

                        <button class="btn-add-to-cart btn-add-to-cart-small" 
                                data-id="peca-<?php echo get_the_ID(); ?>"
                                data-name="<?php echo esc_attr(get_the_title()); ?>"
                                data-price="<?php echo esc_attr($preco ?: 0); ?>"
                                data-type="peca">
                            <i class="fas fa-cart-plus"></i> Adicionar
                        </button>
                    </div>
                </div>

            <?php 
                    $fallback_counter++;
                    endwhile; 
                wp_reset_postdata();

            else: 
                // FALLBACK: 3 peças estáticas com imagens reais
                $pecas_estaticas = array(
                    array(
                        'nome'   => 'Motor 1600cc Completo',
                        'ref'    => 'VW-M01',
                        'preco'  => 2500,
                        'imagem' => 'motor.webp',
                    ),
                    array(
                        'nome'   => 'Banco Dianteiro Original',
                        'ref'    => 'VW-B01',
                        'preco'  => 450,
                        'imagem' => 'banco.webp',
                    ),
                    array(
                        'nome'   => 'Porta Esquerda Completa',
                        'ref'    => 'VW-P01',
                        'preco'  => 350,
                        'imagem' => 'porta.webp',
                    ),
                );

                foreach($pecas_estaticas as $i => $peca): 
                    $preco_formatado = number_format($peca['preco'], 2, ',', '.');
                ?>
                    <div class="part-card part-card-with-img">
                        <div class="part-card-img">
                            <img src="<?php echo get_template_directory_uri(); ?>/Imagens/<?php echo $peca['imagem']; ?>" 
                                 alt="<?php echo esc_attr($peca['nome']); ?>">
                        </div>
                        <div class="part-card-body">
                            <h3><?php echo $peca['nome']; ?></h3>
                            <div class="part-ref">Ref: <?php echo $peca['ref']; ?></div>
                            <div class="part-price">€<?php echo $preco_formatado; ?></div>
                            <button class="btn-add-to-cart btn-add-to-cart-small" 
                                    data-id="peca-<?php echo $i + 1; ?>"
                                    data-name="<?php echo esc_attr($peca['nome']); ?>"
                                    data-price="<?php echo $peca['preco']; ?>"
                                    data-type="peca">
                                <i class="fas fa-cart-plus"></i> Adicionar
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>