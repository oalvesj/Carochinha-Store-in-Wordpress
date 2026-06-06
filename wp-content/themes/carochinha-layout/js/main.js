document.addEventListener('DOMContentLoaded', function() {

    // === NAVBAR SCROLL ===
    var navbar = document.getElementById('navbar');
    window.addEventListener('scroll', function() {
        if (navbar) {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        }
    });

    // === HAMBURGER TOGGLE ===
    var toggle = document.getElementById('navToggle');
    var menu = document.getElementById('navMenu');
    if (toggle && menu) {
        toggle.addEventListener('click', function() {
            toggle.classList.toggle('active');
            menu.classList.toggle('open');
        });
        menu.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', function() {
                toggle.classList.remove('active');
                menu.classList.remove('open');
            });
        });
    }

    // === ACTIVE LINK HIGHLIGHT ON SCROLL ===
    var sections = document.querySelectorAll('section[id]');
    window.addEventListener('scroll', function() {
        var current = '';
        sections.forEach(function(section) {
            if (window.scrollY >= section.offsetTop - 100) {
                current = section.getAttribute('id');
            }
        });
        if (menu) {
            menu.querySelectorAll('a').forEach(function(link) {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        }
    });

    // === CAROUSEL ===
    var slides = document.querySelectorAll('.carousel-slide');
    var dots = document.querySelectorAll('.carousel-dots button');
    var currentSlide = 0;
    var interval;

    function goToSlide(n) {
        if (slides.length === 0) return;
        slides[currentSlide].classList.remove('active');
        dots[currentSlide].classList.remove('active');
        currentSlide = (n + slides.length) % slides.length;
        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
    }

    function nextSlide() { goToSlide(currentSlide + 1); }
    function startAutoplay() { if (slides.length > 0) interval = setInterval(nextSlide, 5000); }
    function stopAutoplay() { clearInterval(interval); }

    dots.forEach(function(dot, i) {
        dot.addEventListener('click', function() {
            stopAutoplay(); goToSlide(i); startAutoplay();
        });
    });
    if (slides.length > 0) startAutoplay();

    // === SMOOTH SCROLL ===
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            var href = this.getAttribute('href');
            if (href === '#') return;
            var target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                var top = target.getBoundingClientRect().top + window.pageYOffset - 70;
                window.scrollTo({ top: top, behavior: 'smooth' });
            }
        });
    });


    // =================================================================
    // === CARRINHO DE COMPRAS ===
    // =================================================================

    var cart = [];

    function salvarCarrinho() {
        try { localStorage.setItem('carochinha_cart', JSON.stringify(cart)); } catch(e) {}
    }
    function carregarCarrinho() {
        try {
            var saved = localStorage.getItem('carochinha_cart');
            if (saved) cart = JSON.parse(saved);
        } catch(e) { cart = []; }
    }
    carregarCarrinho();

    var cartToggleBtn = document.getElementById('cartToggle');
    var cartDropdown  = document.getElementById('cartDropdown');
    var cartCloseBtn  = document.getElementById('cartClose');
    var cartCount     = document.getElementById('cartCount');
    var cartItems     = document.getElementById('cartItems');
    var cartFooter    = document.getElementById('cartFooter');
    var cartSubtotal  = document.getElementById('cartSubtotal');
    var cartIVA       = document.getElementById('cartIVA');
    var cartTotal     = document.getElementById('cartTotal');
    var btnClearCart   = document.getElementById('btnClearCart');

    var cartActions          = document.getElementById('cartActions');
    var cartCheckoutForm     = document.getElementById('cartCheckoutForm');
    var btnFinalizarCompra   = document.getElementById('btnFinalizarCompra');
    var btnVoltarCarrinho    = document.getElementById('btnVoltarCarrinho');
    var btnConfirmarEncomenda = document.getElementById('btnConfirmarEncomenda');
    var checkoutErro         = document.getElementById('checkoutErro');

    var cartSuccess    = document.getElementById('cartSuccess');
    var successNumero  = document.getElementById('successNumero');
    var successNome    = document.getElementById('successNome');
    var successTotal   = document.getElementById('successTotal');
    var btnNovaCompra  = document.getElementById('btnNovaCompra');

    function openCart() {
        if (cartDropdown) { cartDropdown.style.display = 'flex'; cartDropdown.classList.add('open'); }
    }
    function closeCart() {
        if (cartDropdown) { cartDropdown.classList.remove('open'); cartDropdown.style.display = 'none'; }
    }

    if (cartToggleBtn) {
        cartToggleBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            if (cartDropdown.classList.contains('open')) closeCart(); else openCart();
        });
    }
    if (cartCloseBtn) cartCloseBtn.addEventListener('click', closeCart);

    document.addEventListener('click', function(e) {
        if (cartDropdown && cartToggleBtn) {
            if (!cartDropdown.contains(e.target) && !cartToggleBtn.contains(e.target)) closeCart();
        }
    });

    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.btn-add-to-cart');
        if (!btn) return;

        var id    = btn.getAttribute('data-id');
        var name  = btn.getAttribute('data-name');
        var price = parseFloat(btn.getAttribute('data-price')) || 0;
        var type  = btn.getAttribute('data-type') || 'item';

        var existing = null;
        for (var i = 0; i < cart.length; i++) {
            if (cart[i].id === id) { existing = cart[i]; break; }
        }

        if (existing) { existing.qty += 1; } 
        else { cart.push({ id: id, name: name, price: price, qty: 1, type: type }); }

        salvarCarrinho();
        enviarParaPHP();
        showAddedFeedback(btn);
        openCart();
        mostrarVistaCarrinho();
    });

    function showAddedFeedback(btn) {
        var originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Adicionado!';
        btn.classList.add('added');
        btn.disabled = true;
        setTimeout(function() {
            btn.innerHTML = originalHTML;
            btn.classList.remove('added');
            btn.disabled = false;
        }, 1500);
    }

    function mostrarVistaCarrinho() {
        if (cartItems)        cartItems.style.display = 'block';
        if (cartFooter)       cartFooter.style.display = cart.length > 0 ? 'block' : 'none';
        if (cartActions)      cartActions.style.display = 'block';
        if (cartCheckoutForm) cartCheckoutForm.style.display = 'none';
        if (cartSuccess)      cartSuccess.style.display = 'none';
        if (checkoutErro)     checkoutErro.style.display = 'none';
    }

    function mostrarVistaCheckout() {
        if (cartActions)      cartActions.style.display = 'none';
        if (cartCheckoutForm) cartCheckoutForm.style.display = 'block';
        if (checkoutErro)     checkoutErro.style.display = 'none';
    }

    function mostrarVistaSucesso(numero, nome, totalFmt, email) {
        if (cartItems)        cartItems.style.display = 'none';
        if (cartFooter)       cartFooter.style.display = 'none';
        if (cartSuccess)      cartSuccess.style.display = 'block';
        if (successNumero)    successNumero.textContent = numero;
        if (successNome)      successNome.textContent = nome;
        if (successTotal)     successTotal.textContent = totalFmt;
        var verCompraLink = document.getElementById('btnVerCompra');
        if (verCompraLink && email) {
            verCompraLink.href = verCompraLink.href.split('?')[0] + '?email=' + encodeURIComponent(email);
        }
    }

    if (btnFinalizarCompra) {
        btnFinalizarCompra.addEventListener('click', function() { mostrarVistaCheckout(); });
    }
    if (btnVoltarCarrinho) {
        btnVoltarCarrinho.addEventListener('click', function() { mostrarVistaCarrinho(); });
    }

    if (btnConfirmarEncomenda) {
        btnConfirmarEncomenda.addEventListener('click', function() {
            var nome     = document.getElementById('checkout-nome').value.trim();
            var email    = document.getElementById('checkout-email').value.trim();
            var telefone = document.getElementById('checkout-telefone').value.trim();

            if (!nome) { mostrarErroCheckout('Por favor, indique o seu nome.'); return; }
            if (!email || email.indexOf('@') === -1) { mostrarErroCheckout('Por favor, indique um email válido.'); return; }
            if (!telefone) { mostrarErroCheckout('Por favor, indique o seu telefone.'); return; }
            if (cart.length === 0) { mostrarErroCheckout('O carrinho está vazio.'); return; }

            if (checkoutErro) checkoutErro.style.display = 'none';
            btnConfirmarEncomenda.disabled = true;
            btnConfirmarEncomenda.innerHTML = '<i class="fas fa-spinner fa-spin"></i> A PROCESSAR...';

            var formData = new FormData();
            formData.append('action', 'processar_encomenda');
            formData.append('nome', nome);
            formData.append('email', email);
            formData.append('telefone', telefone);
            formData.append('cart', JSON.stringify(cart));

            fetch(carochinhaAjax.url, { method: 'POST', body: formData })
            .then(function(r) { return r.json(); })
            .then(function(result) {
                if (result.success) {
                    var dados = result.data;
                    try { localStorage.setItem('carochinha_email', email); } catch(e) {}
                    mostrarVistaSucesso(dados.numero, dados.nome, dados.total_fmt, email);
                    cart = [];
                    salvarCarrinho();
                    atualizarContador();
                    document.getElementById('checkout-nome').value = '';
                    document.getElementById('checkout-email').value = '';
                    document.getElementById('checkout-telefone').value = '';
                } else {
                    mostrarErroCheckout(result.data || 'Erro ao processar. Tente novamente.');
                }
                btnConfirmarEncomenda.disabled = false;
                btnConfirmarEncomenda.innerHTML = '<i class="fas fa-paper-plane"></i> CONFIRMAR ENCOMENDA';
            })
            .catch(function(error) {
                mostrarErroCheckout('Erro de ligação. Verifique a sua internet.');
                btnConfirmarEncomenda.disabled = false;
                btnConfirmarEncomenda.innerHTML = '<i class="fas fa-paper-plane"></i> CONFIRMAR ENCOMENDA';
            });
        });
    }

    function mostrarErroCheckout(msg) {
        if (checkoutErro) { checkoutErro.textContent = msg; checkoutErro.style.display = 'block'; }
    }

    if (btnNovaCompra) {
        btnNovaCompra.addEventListener('click', function() {
            cart = [];
            salvarCarrinho();
            enviarParaPHP();
            mostrarVistaCarrinho();
            closeCart();
        });
    }

    function atualizarContador() {
        var totalQty = 0;
        for (var i = 0; i < cart.length; i++) totalQty += cart[i].qty;
        if (cartCount) {
            cartCount.textContent = totalQty;
            if (totalQty > 0) cartCount.classList.add('has-items');
            else cartCount.classList.remove('has-items');
        }
    }

    function enviarParaPHP() {
        atualizarContador();

        if (cart.length === 0) {
            if (cartItems) cartItems.innerHTML = '<p class="cart-empty"><i class="fas fa-shopping-cart"></i> O carrinho está vazio</p>';
            if (cartFooter)   cartFooter.style.display = 'none';
            if (cartSubtotal) cartSubtotal.textContent = '0,00 €';
            if (cartIVA)      cartIVA.textContent      = '0,00 €';
            if (cartTotal)    cartTotal.textContent     = '0,00 €';
            return;
        }

        if (cartSubtotal) cartSubtotal.textContent = '...';
        if (cartIVA)      cartIVA.textContent      = '...';
        if (cartTotal)    cartTotal.textContent     = '...';

        var formData = new FormData();
        formData.append('action', 'calcular_carrinho');
        formData.append('cart', JSON.stringify(cart));

        fetch(carochinhaAjax.url, { method: 'POST', body: formData })
        .then(function(r) { return r.json(); })
        .then(function(result) {
            if (!result.success) return;
            var dados = result.data;

            var html = '';
            for (var i = 0; i < dados.itens.length; i++) {
                var item = dados.itens[i];
                var typeIcon  = item.type === 'fusca' ? 'fa-car' : 'fa-cog';
                var typeLabel = item.type === 'fusca' ? 'Fusca' : 'Peça';
                var precoFmt    = item.price.toLocaleString('pt-PT', {minimumFractionDigits: 2}) + ' €';
                var subtotalFmt = item.subtotal_item.toLocaleString('pt-PT', {minimumFractionDigits: 2}) + ' €';

                html += '<div class="cart-item" data-id="' + item.id + '">';
                html += '  <div class="cart-item-info">';
                html += '    <span class="cart-item-type"><i class="fas ' + typeIcon + '"></i> ' + typeLabel + '</span>';
                html += '    <span class="cart-item-name">' + item.name + '</span>';
                html += '    <span class="cart-item-price-unit">' + precoFmt + ' /un</span>';
                html += '  </div>';
                html += '  <div class="cart-item-controls">';
                html += '    <button class="qty-btn qty-minus" data-id="' + item.id + '"><i class="fas fa-minus"></i></button>';
                html += '    <span class="cart-item-qty">' + item.qty + '</span>';
                html += '    <button class="qty-btn qty-plus" data-id="' + item.id + '"><i class="fas fa-plus"></i></button>';
                html += '    <span class="cart-item-total">' + subtotalFmt + '</span>';
                html += '    <button class="cart-item-remove" data-id="' + item.id + '"><i class="fas fa-trash"></i></button>';
                html += '  </div>';
                html += '</div>';
            }

            if (cartItems)  cartItems.innerHTML = html;
            if (cartFooter) cartFooter.style.display = 'block';
            if (cartSubtotal) cartSubtotal.textContent = dados.subtotal_fmt;
            if (cartIVA)      cartIVA.textContent      = dados.iva_fmt;
            if (cartTotal)    cartTotal.textContent     = dados.total_fmt;
        })
        .catch(function(error) { console.error('Erro AJAX:', error); });
    }

    document.addEventListener('click', function(e) {
        var plusBtn = e.target.closest('.qty-plus');
        if (plusBtn) {
            var id = plusBtn.getAttribute('data-id');
            for (var i = 0; i < cart.length; i++) { if (cart[i].id === id) { cart[i].qty += 1; break; } }
            salvarCarrinho(); enviarParaPHP(); renderCartPage(); return;
        }
        var minusBtn = e.target.closest('.qty-minus');
        if (minusBtn) {
            var id = minusBtn.getAttribute('data-id');
            for (var i = 0; i < cart.length; i++) {
                if (cart[i].id === id) { cart[i].qty -= 1; if (cart[i].qty <= 0) cart.splice(i, 1); break; }
            }
            salvarCarrinho(); enviarParaPHP(); renderCartPage(); return;
        }
        var removeBtn = e.target.closest('.cart-item-remove');
        if (removeBtn) {
            var id = removeBtn.getAttribute('data-id');
            for (var i = 0; i < cart.length; i++) { if (cart[i].id === id) { cart.splice(i, 1); break; } }
            salvarCarrinho(); enviarParaPHP(); renderCartPage(); return;
        }
    });

    if (btnClearCart) {
        btnClearCart.addEventListener('click', function() {
            if (confirm('Tem a certeza que deseja limpar o carrinho?')) {
                cart = [];
                salvarCarrinho();
                enviarParaPHP();
                mostrarVistaCarrinho();
            }
        });
    }


    // =================================================================
    // === PÁGINA DO CARRINHO (/carrinho/) ===
    // =================================================================

    var isCartPage = document.querySelector('.page-carrinho') !== null;

    function renderCartPage() {
        if (!isCartPage) return;

        var itemsContainer = document.getElementById('pageCartItems');
        var sidebar        = document.getElementById('pageCartSidebar');
        if (!itemsContainer) return;

        if (cart.length === 0) {
            var homeUrl = (typeof carochinhaAjax !== 'undefined') ? carochinhaAjax.homeUrl : '';
            itemsContainer.innerHTML = '<p class="cart-empty-page"><i class="fas fa-shopping-cart"></i> O seu carrinho está vazio.<br><a href="' + homeUrl + '/#carros">Explorar Carros</a> ou <a href="' + homeUrl + '/#pecas">Ver Peças</a></p>';
            if (sidebar) sidebar.style.display = 'none';
            return;
        }

        if (sidebar) sidebar.style.display = 'block';

        var formData = new FormData();
        formData.append('action', 'calcular_carrinho');
        formData.append('cart', JSON.stringify(cart));

        fetch(carochinhaAjax.url, { method: 'POST', body: formData })
        .then(function(r) { return r.json(); })
        .then(function(result) {
            if (!result.success) return;
            var dados = result.data;

            var html = '';
            for (var i = 0; i < dados.itens.length; i++) {
                var item = dados.itens[i];
                var icon = item.type === 'fusca' ? 'fa-car' : 'fa-cog';
                var label = item.type === 'fusca' ? 'Fusca' : 'Peça';
                var precoFmt = item.price.toLocaleString('pt-PT', {minimumFractionDigits:2}) + ' €';
                var subtFmt  = item.subtotal_item.toLocaleString('pt-PT', {minimumFractionDigits:2}) + ' €';

                html += '<div class="page-cart-item">';
                html += '  <div class="page-cart-item-icon"><i class="fas ' + icon + '"></i></div>';
                html += '  <div class="page-cart-item-details">';
                html += '    <span class="page-cart-item-type"><i class="fas ' + icon + '"></i> ' + label + '</span>';
                html += '    <span class="page-cart-item-name">' + item.name + '</span>';
                html += '    <span class="page-cart-item-price-unit">' + precoFmt + ' /un</span>';
                html += '  </div>';
                html += '  <div class="page-cart-item-controls">';
                html += '    <button class="qty-btn qty-minus" data-id="' + item.id + '"><i class="fas fa-minus"></i></button>';
                html += '    <span class="cart-item-qty">' + item.qty + '</span>';
                html += '    <button class="qty-btn qty-plus" data-id="' + item.id + '"><i class="fas fa-plus"></i></button>';
                html += '  </div>';
                html += '  <span class="page-cart-item-total">' + subtFmt + '</span>';
                html += '  <button class="page-cart-item-remove cart-item-remove" data-id="' + item.id + '"><i class="fas fa-trash"></i></button>';
                html += '</div>';
            }

            itemsContainer.innerHTML = html;
            var pageSub   = document.getElementById('pageSubtotal');
            var pageIva   = document.getElementById('pageIVA');
            var pageTotal = document.getElementById('pageTotal');
            if (pageSub)   pageSub.textContent   = dados.subtotal_fmt;
            if (pageIva)   pageIva.textContent    = dados.iva_fmt;
            if (pageTotal) pageTotal.textContent  = dados.total_fmt;
        });
    }

    var pageConfirmarBtn = document.getElementById('pageConfirmarBtn');
    if (pageConfirmarBtn) {
        pageConfirmarBtn.addEventListener('click', function() {
            var nome     = document.getElementById('page-nome').value.trim();
            var email    = document.getElementById('page-email').value.trim();
            var telefone = document.getElementById('page-telefone').value.trim();
            var erroEl   = document.getElementById('pageCheckoutErro');

            if (!nome)     { erroEl.textContent = 'Por favor, indique o seu nome.'; erroEl.style.display = 'block'; return; }
            if (!email || email.indexOf('@') === -1) { erroEl.textContent = 'Email inválido.'; erroEl.style.display = 'block'; return; }
            if (!telefone) { erroEl.textContent = 'Por favor, indique o seu telefone.'; erroEl.style.display = 'block'; return; }
            if (cart.length === 0) { erroEl.textContent = 'O carrinho está vazio.'; erroEl.style.display = 'block'; return; }

            erroEl.style.display = 'none';
            pageConfirmarBtn.disabled = true;
            pageConfirmarBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> A PROCESSAR...';

            var formData = new FormData();
            formData.append('action', 'processar_encomenda');
            formData.append('nome', nome);
            formData.append('email', email);
            formData.append('telefone', telefone);
            formData.append('cart', JSON.stringify(cart));

            fetch(carochinhaAjax.url, { method: 'POST', body: formData })
            .then(function(r) { return r.json(); })
            .then(function(result) {
                if (result.success) {
                    var d = result.data;
                    try { localStorage.setItem('carochinha_email', email); } catch(e) {}
                    document.getElementById('pageCartGrid').style.display = 'none';
                    document.getElementById('pageCartSuccess').style.display = 'block';
                    document.getElementById('pageSuccessNumero').textContent = d.numero;
                    document.getElementById('pageSuccessNome').textContent = d.nome;
                    document.getElementById('pageSuccessTotal').textContent = d.total_fmt;
                    var verCompraLink = document.getElementById('pageVerCompra');
                    if (verCompraLink) verCompraLink.href = verCompraLink.href.split('?')[0] + '?email=' + encodeURIComponent(email);
                    cart = [];
                    salvarCarrinho();
                    atualizarContador();
                } else {
                    erroEl.textContent = result.data || 'Erro ao processar.';
                    erroEl.style.display = 'block';
                }
                pageConfirmarBtn.disabled = false;
                pageConfirmarBtn.innerHTML = '<i class="fas fa-lock"></i> CONFIRMAR ENCOMENDA';
            })
            .catch(function() {
                erroEl.textContent = 'Erro de ligação.';
                erroEl.style.display = 'block';
                pageConfirmarBtn.disabled = false;
                pageConfirmarBtn.innerHTML = '<i class="fas fa-lock"></i> CONFIRMAR ENCOMENDA';
            });
        });
    }

    var pageClearCart = document.getElementById('pageClearCart');
    if (pageClearCart) {
        pageClearCart.addEventListener('click', function() {
            if (confirm('Tem a certeza que deseja limpar o carrinho?')) {
                cart = [];
                salvarCarrinho();
                atualizarContador();
                renderCartPage();
            }
        });
    }

    if (isCartPage) renderCartPage();


    // =================================================================
    // === PÁGINA MINHA CONTA (/minha-conta/) ===
    // =================================================================

    var isAccountPage = document.querySelector('.page-minha-conta') !== null;

    if (isAccountPage) {
        var urlParams = new URLSearchParams(window.location.search);
        var emailParam = urlParams.get('email');
        var savedEmail = null;
        try { savedEmail = localStorage.getItem('carochinha_email'); } catch(e) {}

        var emailInput = document.getElementById('accountEmail');
        if (emailParam && emailInput) {
            emailInput.value = emailParam;
            setTimeout(function() { document.getElementById('accountSearchBtn').click(); }, 300);
        } else if (savedEmail && emailInput) {
            emailInput.value = savedEmail;
        }
    }

    var accountSearchBtn = document.getElementById('accountSearchBtn');
    if (accountSearchBtn) {
        accountSearchBtn.addEventListener('click', function() {
            var email  = document.getElementById('accountEmail').value.trim();
            var erroEl = document.getElementById('accountErro');

            if (!email || email.indexOf('@') === -1) {
                erroEl.textContent = 'Por favor, introduza um email válido.';
                erroEl.style.display = 'block';
                return;
            }

            erroEl.style.display = 'none';
            accountSearchBtn.disabled = true;
            accountSearchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> A CONSULTAR...';

            var formData = new FormData();
            formData.append('action', 'consultar_encomendas');
            formData.append('email', email);

            fetch(carochinhaAjax.url, { method: 'POST', body: formData })
            .then(function(r) { return r.json(); })
            .then(function(result) {
                if (result.success) {
                    var dados = result.data;
                    try { localStorage.setItem('carochinha_email', email); } catch(e) {}

                    document.getElementById('accountLoginBox').style.display = 'none';
                    document.getElementById('accountDashboard').style.display = 'block';

                    document.getElementById('profileNome').textContent     = dados.cliente.nome;
                    document.getElementById('profileEmail').textContent    = dados.cliente.email;
                    document.getElementById('profileTelefone').textContent = dados.cliente.telefone;

                    document.getElementById('statTotal').textContent      = dados.stats.total;
                    document.getElementById('statPendentes').textContent  = dados.stats.pendentes;
                    document.getElementById('statConcluidas').textContent = dados.stats.concluidas;
                    document.getElementById('statValorTotal').textContent = dados.stats.valor_total;

                    var ordersHtml = '';
                    for (var i = 0; i < dados.encomendas.length; i++) {
                        var enc = dados.encomendas[i];
                        var statusClass = 'status-' + enc.status;
                        var statusLabel = enc.status.charAt(0).toUpperCase() + enc.status.slice(1);

                        ordersHtml += '<div class="order-card" data-order="' + i + '">';
                        ordersHtml += '  <div class="order-card-header" onclick="this.parentElement.classList.toggle(\'open\')">';
                        ordersHtml += '    <div class="order-card-header-left">';
                        ordersHtml += '      <span class="order-numero">' + enc.numero + '</span>';
                        ordersHtml += '      <span class="order-data">' + enc.data + '</span>';
                        ordersHtml += '      <span class="order-status ' + statusClass + '">' + statusLabel + '</span>';
                        ordersHtml += '    </div>';
                        ordersHtml += '    <div class="order-card-header-right">';
                        ordersHtml += '      <span class="order-total">' + enc.total + '</span>';
                        ordersHtml += '      <span class="order-toggle"><i class="fas fa-chevron-down"></i></span>';
                        ordersHtml += '    </div>';
                        ordersHtml += '  </div>';
                        ordersHtml += '  <div class="order-card-body">';
                        ordersHtml += '    <table class="order-items-table">';
                        ordersHtml += '      <thead><tr><th>Produto</th><th>Tipo</th><th>Qtd.</th><th>Subtotal</th></tr></thead>';
                        ordersHtml += '      <tbody>';
                        for (var j = 0; j < enc.itens.length; j++) {
                            var it = enc.itens[j];
                            ordersHtml += '<tr><td>' + it.name + '</td><td>' + (it.type === 'fusca' ? 'Fusca' : 'Peça') + '</td>';
                            ordersHtml += '<td>' + it.qty + '</td><td>' + it.subtotal_item.toLocaleString('pt-PT', {minimumFractionDigits:2}) + ' €</td></tr>';
                        }
                        ordersHtml += '      </tbody></table>';
                        ordersHtml += '    <div class="order-summary-mini">';
                        ordersHtml += '      <span>Subtotal: <strong>' + enc.subtotal + '</strong></span>';
                        ordersHtml += '      <span>IVA: <strong>' + enc.iva + '</strong></span>';
                        ordersHtml += '      <span>Total: <strong>' + enc.total + '</strong></span>';
                        ordersHtml += '    </div>';
                        ordersHtml += '    <div style="text-align:right;padding-top:12px;">';
                        if (enc.status !== 'concluida' && enc.status !== 'cancelada') {
                            ordersHtml += '      <button class="btn-cancelar-encomenda" data-numero="' + enc.numero + '" style="background:transparent;border:1px solid rgba(255,68,68,0.3);color:#ff6b6b;padding:8px 16px;border-radius:8px;cursor:pointer;font-size:12px;font-family:inherit;transition:all 0.3s ease;"><i class="fas fa-times"></i> Cancelar Encomenda</button>';
                        }
                        ordersHtml += '    </div>';
                        ordersHtml += '  </div>';
                        ordersHtml += '</div>';
                    }
                    document.getElementById('ordersList').innerHTML = ordersHtml;
                } else {
                    erroEl.textContent = result.data || 'Nenhuma encomenda encontrada.';
                    erroEl.style.display = 'block';
                }
                accountSearchBtn.disabled = false;
                accountSearchBtn.innerHTML = '<i class="fas fa-search"></i> CONSULTAR ENCOMENDAS';
            })
            .catch(function() {
                erroEl.textContent = 'Erro de ligação.';
                erroEl.style.display = 'block';
                accountSearchBtn.disabled = false;
                accountSearchBtn.innerHTML = '<i class="fas fa-search"></i> CONSULTAR ENCOMENDAS';
            });
        });
    }

    var accountLogout = document.getElementById('accountLogout');
    if (accountLogout) {
        accountLogout.addEventListener('click', function() {
            try { localStorage.removeItem('carochinha_email'); } catch(e) {}
            document.getElementById('accountDashboard').style.display = 'none';
            document.getElementById('accountLoginBox').style.display  = 'block';
            document.getElementById('accountEmail').value = '';
        });
    }

    // === CANCELAR ENCOMENDA ===
    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.btn-cancelar-encomenda');
        if (!btn) return;
        if (!confirm('Tem a certeza que deseja cancelar esta encomenda?')) return;

        var numero = btn.getAttribute('data-numero');
        var email = '';
        try { email = localStorage.getItem('carochinha_email'); } catch(ex) {}
        if (!email && document.getElementById('accountEmail')) {
            email = document.getElementById('accountEmail').value;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> A cancelar...';

        var formData = new FormData();
        formData.append('action', 'cancelar_encomenda');
        formData.append('numero', numero);
        formData.append('email', email);

        fetch(carochinhaAjax.url, { method: 'POST', body: formData })
        .then(function(r) { return r.json(); })
        .then(function(result) {
            if (result.success) {
                document.getElementById('accountSearchBtn').click();
            } else {
                alert(result.data || 'Erro ao cancelar.');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-times"></i> Cancelar Encomenda';
            }
        });
    });


    // =================================================================
    // === FORMULÁRIO DE CONTACTO ===
    // =================================================================

    var btnEnviarContacto = document.getElementById('btnEnviarContacto');
    if (btnEnviarContacto) {
        btnEnviarContacto.addEventListener('click', function() {
            var nome     = document.getElementById('contacto-nome').value.trim();
            var email    = document.getElementById('contacto-email').value.trim();
            var assunto  = document.getElementById('contacto-assunto').value.trim();
            var mensagem = document.getElementById('contacto-mensagem').value.trim();
            var erroEl   = document.getElementById('contactoErro');

            if (!nome)     { erroEl.textContent = 'Por favor, indique o seu nome.'; erroEl.style.display = 'block'; return; }
            if (!email || email.indexOf('@') === -1) { erroEl.textContent = 'Por favor, indique um email válido.'; erroEl.style.display = 'block'; return; }
            if (!assunto)  { erroEl.textContent = 'Por favor, indique o assunto.'; erroEl.style.display = 'block'; return; }
            if (!mensagem) { erroEl.textContent = 'Por favor, escreva a sua mensagem.'; erroEl.style.display = 'block'; return; }

            erroEl.style.display = 'none';
            btnEnviarContacto.disabled = true;
            btnEnviarContacto.innerHTML = '<i class="fas fa-spinner fa-spin"></i> A ENVIAR...';

            var formData = new FormData();
            formData.append('action', 'enviar_contacto');
            formData.append('nome', nome);
            formData.append('email', email);
            formData.append('assunto', assunto);
            formData.append('mensagem', mensagem);

            fetch(carochinhaAjax.url, { method: 'POST', body: formData })
            .then(function(r) { return r.json(); })
            .then(function(result) {
                if (result.success) {
                    document.getElementById('contactoForm').style.display = 'none';
                    document.getElementById('contactoSucesso').style.display = 'block';
                    document.getElementById('contacto-nome').value = '';
                    document.getElementById('contacto-email').value = '';
                    document.getElementById('contacto-assunto').value = '';
                    document.getElementById('contacto-mensagem').value = '';
                } else {
                    erroEl.textContent = result.data || 'Erro ao enviar. Tente novamente.';
                    erroEl.style.display = 'block';
                }
                btnEnviarContacto.disabled = false;
                btnEnviarContacto.innerHTML = '<i class="fas fa-paper-plane"></i> ENVIAR MENSAGEM';
            })
            .catch(function() {
                erroEl.textContent = 'Erro de ligação. Verifique a sua internet.';
                erroEl.style.display = 'block';
                btnEnviarContacto.disabled = false;
                btnEnviarContacto.innerHTML = '<i class="fas fa-paper-plane"></i> ENVIAR MENSAGEM';
            });
        });
    }

    var btnNovoContacto = document.getElementById('btnNovoContacto');
    if (btnNovoContacto) {
        btnNovoContacto.addEventListener('click', function() {
            document.getElementById('contactoSucesso').style.display = 'none';
            document.getElementById('contactoForm').style.display = 'block';
        });
    }


    // === INICIALIZAR ===
// === INICIALIZAR ===
    atualizarContador();
    enviarParaPHP();

});