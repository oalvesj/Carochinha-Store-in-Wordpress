<?php
/**
 * Página Inicial - Carochinha Store
 * ORDEM: Quem Somos → Carros → Peças → Onde Estamos → Contacto
 */

get_header(); ?>

<main id="main-content">

    <?php 
    // 1. Carousel (Hero/Banner)
    get_template_part('template-parts/section', 'carousel'); 

    // 2. Quem Somos
    get_template_part('template-parts/section', 'quem-somos'); 

    // 3. Carros
    get_template_part('template-parts/section', 'carros'); 

    // 4. Peças
    get_template_part('template-parts/section', 'pecas'); 

    // 5. Onde Estamos
    get_template_part('template-parts/section', 'onde-estamos'); 

    // 6. Formulário de Contacto
    get_template_part('template-parts/section', 'contacto'); 
    ?>

</main>

<?php get_footer(); ?>