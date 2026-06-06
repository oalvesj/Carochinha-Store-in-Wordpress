/**
 * ORÇAMENTO - Carochinha Store
 * Calcula automaticamente: 1 fusca = X, 2 fuscas = 2X, etc.
 */

document.addEventListener('DOMContentLoaded', function() {
    populateSelects();
});

// Popula os selects com os produtos do WordPress
function populateSelects() {
    var selects = document.querySelectorAll('.item-produto');
    selects.forEach(function(sel) {
        if (sel.options.length > 1) return; // já populado
        sel.innerHTML = '<option value="">Selecione um produto...</option>';

        if (typeof carochinhaData !== 'undefined' && carochinhaData.produtos.length > 0) {
            // Produtos do WordPress (vindos via wp_localize_script)
            var carros = carochinhaData.produtos.filter(function(p) { return p.tipo === 'carro'; });
            var pecas = carochinhaData.produtos.filter(function(p) { return p.tipo === 'peca'; });

            if (carros.length) {
                var grp1 = document.createElement('optgroup');
                grp1.label = '🚗 Carros (Fuscas)';
                carros.forEach(function(p) {
                    var opt = document.createElement('option');
                    opt.value = p.id;
                    opt.textContent = p.nome + ' — €' + formatNum(p.preco);
                    opt.dataset.preco = p.preco;
                    grp1.appendChild(opt);
                });
                sel.appendChild(grp1);
            }
            if (pecas.length) {
                var grp2 = document.createElement('optgroup');
                grp2.label = '🔧 Peças';
                pecas.forEach(function(p) {
                    var opt = document.createElement('option');
                    opt.value = p.id;
                    opt.textContent = p.nome + ' — €' + formatNum(p.preco);
                    opt.dataset.preco = p.preco;
                    grp2.appendChild(opt);
                });
                sel.appendChild(grp2);
            }
        } else {
            // Dados de exemplo (caso não haja posts no WP ainda)
            var exemplos = [
                { id: 'ex1', nome: 'Fusca 1300 Azul (1972)', preco: 8500, tipo: 'carro' },
                { id: 'ex2', nome: 'Fusca 1600 Vermelho (1975)', preco: 12000, tipo: 'carro' },
                { id: 'ex3', nome: 'Fusca 1200 Bege (1968)', preco: 15000, tipo: 'carro' },
                { id: 'ex4', nome: 'Motor 1600cc', preco: 1200, tipo: 'peca' },
                { id: 'ex5', nome: 'Faróis Originais', preco: 85, tipo: 'peca' },
                { id: 'ex6', nome: 'Kit Travões', preco: 120, tipo: 'peca' },
                { id: 'ex7', nome: 'Filtro de Ar', preco: 25, tipo: 'peca' },
                { id: 'ex8', nome: 'Kit Óleo', preco: 45, tipo: 'peca' },
            ];

            var grpC = document.createElement('optgroup');
            grpC.label = '🚗 Carros (Fuscas)';
            var grpP = document.createElement('optgroup');
            grpP.label = '🔧 Peças';

            exemplos.forEach(function(p) {
                var opt = document.createElement('option');
                opt.value = p.id;
                opt.textContent = p.nome + ' — €' + formatNum(p.preco);
                opt.dataset.preco = p.preco;
                if (p.tipo === 'carro') grpC.appendChild(opt);
                else grpP.appendChild(opt);
            });

            sel.appendChild(grpC);
            sel.appendChild(grpP);
        }
    });
}

// Adicionar novo item ao orçamento
function addItem() {
    var container = document.getElementById('orcamento-items');
    var index = container.children.length;
    var div = document.createElement('div');
    div.className = 'orcamento-item';
    div.dataset.index = index;
    div.innerHTML =
        '<div class="form-group">' +
            '<label>Produto</label>' +
            '<select class="item-produto" onchange="orcamentoCalc()"><option value="">Selecione...</option></select>' +
        '</div>' +
        '<div class="form-group">' +
            '<label>Qtd.</label>' +
            '<input type="number" class="item-qty" value="1" min="1" onchange="orcamentoCalc()" oninput="orcamentoCalc()">' +
        '</div>' +
        '<div class="form-group">' +
            '<label>Subtotal</label>' +
            '<input type="text" class="item-subtotal" value="€0,00" readonly>' +
        '</div>' +
        '<button type="button" class="btn-remove" onclick="removeItem(this)" title="Remover">&times;</button>';
    container.appendChild(div);
    populateSelects();
}

// Remover item
function removeItem(btn) {
    var items = document.querySelectorAll('.orcamento-item');
    if (items.length <= 1) {
        alert('O orçamento precisa de pelo menos 1 item.');
        return;
    }
    btn.closest('.orcamento-item').remove();
    orcamentoCalc();
}

// === CÁLCULO AUTOMÁTICO ===
function orcamentoCalc() {
    var items = document.querySelectorAll('.orcamento-item');
    var total = 0;
    var countItems = 0;
    var totalQty = 0;

    items.forEach(function(item) {
        var sel = item.querySelector('.item-produto');
        var qtyInput = item.querySelector('.item-qty');
        var subInput = item.querySelector('.item-subtotal');

        var selected = sel.options[sel.selectedIndex];
        var preco = selected && selected.dataset.preco ? parseFloat(selected.dataset.preco) : 0;
        var qty = parseInt(qtyInput.value) || 1;

        var subtotal = preco * qty;
        subInput.value = '€' + formatNum(subtotal);

        if (preco > 0) {
            countItems++;
            totalQty += qty;
            total += subtotal;
        }
    });

    // Atualizar resumo
    document.getElementById('resumo-count').textContent = countItems;
    document.getElementById('resumo-qty').textContent = totalQty;
    document.getElementById('resumo-total').textContent = '€' + formatNum(total);
}

// Enviar orçamento via AJAX
function enviarOrcamento() {
    var nome = document.getElementById('orc-nome').value.trim();
    var email = document.getElementById('orc-email').value.trim();
    var tel = document.getElementById('orc-tel').value.trim();

    if (!nome || !email) {
        alert('Por favor, preencha o nome e email.');
        return;
    }

    var itemsData = [];
    document.querySelectorAll('.orcamento-item').forEach(function(item) {
        var sel = item.querySelector('.item-produto');
        var qty = item.querySelector('.item-qty').value;
        if (sel.value) {
            itemsData.push({ produto_id: sel.value, quantidade: qty });
        }
    });

    if (itemsData.length === 0) {
        alert('Adicione pelo menos um produto ao orçamento.');
        return;
    }

    // Se temos AJAX do WordPress disponível
    if (typeof carochinhaData !== 'undefined' && carochinhaData.ajaxurl) {
        var formData = new FormData();
        formData.append('action', 'carochinha_orcamento');
        formData.append('nonce', carochinhaData.nonce);
        formData.append('nome', nome);
        formData.append('email', email);
        formData.append('telefone', tel);
        itemsData.forEach(function(item, i) {
            formData.append('items[' + i + '][produto_id]', item.produto_id);
            formData.append('items[' + i + '][quantidade]', item.quantidade);
        });

        fetch(carochinhaData.ajaxurl, { method: 'POST', body: formData })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success) {
                    alert('Orçamento enviado com sucesso! Total: €' + formatNum(data.data.total) + '\nEntraremos em contacto brevemente.');
                } else {
                    alert('Erro ao enviar. Tente novamente.');
                }
            })
            .catch(function() { alert('Erro de ligação. Tente novamente.'); });
    } else {
        // Fallback sem WordPress
        alert('Orçamento registado!\nNome: ' + nome + '\nEmail: ' + email + '\nEntraremos em contacto brevemente.');
    }
}

// Formatar número: 8500 -> "8.500,00"
function formatNum(n) {
    return n.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}