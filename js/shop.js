// Логика магазина (фильтры, корзина, пагинация)
document.addEventListener('DOMContentLoaded', () => {
    const productsGrid = document.querySelector('.products-grid');
    const paginationBlock = document.querySelector('.pagination');
    const filtersContainer = document.getElementById('filters-container');
    const resetBtn = document.getElementById('reset-btn');

    if (!productsGrid) return;

    // Инициализация счетчика корзины
    updateCartCounter();

    // Обработка клика "В корзину" (делегирование событий)
    productsGrid.addEventListener('click', function(e) {
        const btn = e.target.closest('.add-to-cart-btn');
        if (!btn || btn.disabled) return;

        e.preventDefault();
        const productId = btn.getAttribute('data-id');
        
        let cart = JSON.parse(localStorage.getItem('knithub_cart')) || [];
        const existingItem = cart.find(item => item.id == productId);
        
        if (existingItem) existingItem.qty += 1;
        else cart.push({ id: productId, qty: 1 });
        
        localStorage.setItem('knithub_cart', JSON.stringify(cart));
        syncCartToCookie(); 
        setButtonInCartState(btn);
        updateCartCounter();
    });

    // AJAX-фильтрация товаров
    async function updateProducts() {
        const params = new URLSearchParams();
        ['stock', 'price', 'brand', 'composition', 'length'].forEach(name => {
            const val = document.querySelector(`input[name="${name}"]:checked`)?.value || 'all';
            params.append(name, val);
        });

        try {
            const res = await fetch(`api/filter_products.php?${params.toString()}`);
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            
            const data = await res.json();
            if (data.error) throw new Error(data.error);
            renderProducts(data);
        } catch (err) {
            console.error('Ошибка:', err);
            productsGrid.innerHTML = `<p style="color:red; text-align:center;">Ошибка загрузки товаров: ${err.message}</p>`;
        }
    }

    // Отрисовка карточек товаров
    function renderProducts(products) {
        productsGrid.innerHTML = '';
        if (!products.length) {
            productsGrid.innerHTML = '<p style="text-align:center; width:100%; padding:40px;">Товары не найдены</p>';
            if (paginationBlock) paginationBlock.style.display = 'none';
            return;
        }

        products.forEach(p => {
            const div = document.createElement('div');
            div.className = 'product-card';
            const isInStock = p.is_available == 1;
            
            div.innerHTML = `
                <div class="product-card__image" style="background-image: url('${p.image_url}')"></div>
                <div class="product-card__content">
                    <div class="text-group">
                        <p class="product-card__price">${Number(p.price).toLocaleString('ru-RU')} ₽/шт.</p>
                        <h3 class="product-card__name">${p.name}</h3>
                        <p class="product-card__desc">(${p.composition})</p>
                    </div>
                    ${isInStock 
                        ? `<button class="product-card__btn add-to-cart-btn" data-id="${p.id}">в корзину <img src="img/cart-icon-small.png" alt="" class="btn-icon"></button>`
                        : `<button class="product-card__btn product-card__btn--disabled" disabled>нет в наличии</button>`
                    }
                </div>
            `;
            productsGrid.appendChild(div);
        });

        if (paginationBlock) paginationBlock.style.display = 'none';
    }

    // Слушатели фильтров
    filtersContainer?.addEventListener('click', (e) => {
        if (e.target.tagName === 'INPUT' && e.target.type === 'radio') {
            setTimeout(() => { updateProducts(); updateActiveButtons(); }, 50);
        }
    });

    // Сброс фильтров
    resetBtn?.addEventListener('click', () => {
        document.querySelectorAll('input[type="radio"][value="all"]').forEach(r => r.checked = true);
        updateProducts();
        updateActiveButtons();
        if (paginationBlock) paginationBlock.style.display = '';
    });

    // Обновление состояния кнопок фильтров
    function updateActiveButtons() {
        document.querySelectorAll('.filter-btn').forEach(btn => {
            const filterType = btn.dataset.filter;
            const activeValue = document.querySelector(`input[name="${filterType}"]:checked`)?.value;
            
            if (activeValue && activeValue !== 'all') {
                btn.classList.add('active');
                const arrow = btn.querySelector('.filter-arrow-icon');
                if (arrow && !btn.querySelector('.filter-close')) {
                    arrow.outerHTML = '<span class="filter-close">×</span>';
                }
            } else {
                btn.classList.remove('active');
                const close = btn.querySelector('.filter-close');
                if (close) {
                    const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
                    svg.setAttribute("class", "filter-arrow-icon");
                    svg.setAttribute("width", "12");
                    svg.setAttribute("height", "8");
                    svg.setAttribute("viewBox", "0 0 12 8");
                    svg.setAttribute("fill", "none");
                    svg.innerHTML = '<path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                    close.replaceWith(svg);
                }
            }
        });
    }

    // Визуальное изменение кнопки после добавления в корзину
    function setButtonInCartState(btn) {
        btn.innerHTML = 'в корзине <img src="img/cart-icon-small.png" alt="" class="btn-icon">';
        btn.style.backgroundColor = '#9A8C98';
        btn.style.color = '#FFFFFF';
        btn.style.pointerEvents = 'none'; 
        btn.classList.add('in-cart');
    }

    // Обновление бейджа корзины
    function updateCartCounter() {
        const cart = JSON.parse(localStorage.getItem('knithub_cart')) || [];
        const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
        const badge = document.getElementById('cartCountBadge');
        if (badge) {
            badge.textContent = totalQty;
            badge.style.display = totalQty > 0 ? 'flex' : 'none';
        }
    }

    // Синхронизация корзины с cookie для PHP
    function syncCartToCookie() {
        let cart = JSON.parse(localStorage.getItem('knithub_cart')) || [];
        document.cookie = "knithub_cart_ids=" + JSON.stringify(cart) + ";max-age=" + (30*24*60*60) + ";path=/";
    }

    // Первичная инициализация
    updateActiveButtons();
});