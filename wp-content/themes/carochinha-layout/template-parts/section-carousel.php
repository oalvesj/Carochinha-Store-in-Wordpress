<section class="hero-carousel" id="hero">
    <?php 
    for($i=1; $i<=3; $i++):
        // Primeiro, tenta ir buscar a imagem ao Customizer do WordPress
        $img = get_theme_mod("carousel_img_$i");
        
        // Se não houver imagem no Customizer, usa as imagens da tua pasta "Imagens"
        if(!$img) {
            $img = get_template_directory_uri() . "/Imagens/fusca_$i.jpg";
        }
    ?>
        <div class="carousel-slide <?php echo $i === 1 ? 'active' : ''; ?>" data-slide="<?php echo $i; ?>">
            <img src="<?php echo esc_url($img); ?>" alt="Fusca <?php echo $i; ?>">
        </div>
    <?php endfor; ?>

    <div class="carousel-overlay">
        <div class="hero-content">
            <h1>O SEU <span>FUSCA</span> DOS SONHOS</h1>
            <p>Venda, peças originais e manutenção especializada para verdadeiros aficionados pelo Carocha.</p>
            <a href="#orcamento" class="btn-primary">
                <i class="fas fa-file-invoice-dollar"></i> Faça Seu Orçamento
            </a>
        </div>
    </div>

    <div class="carousel-dots">
        <?php for($i=1; $i<=3; $i++): ?>
            <button class="<?php echo $i === 1 ? 'active' : ''; ?>" data-slide="<?php echo $i; ?>"></button>
        <?php endfor; ?>
    </div>
</section>