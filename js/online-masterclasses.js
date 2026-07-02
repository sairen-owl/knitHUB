// Данные онлайн мастер-классов
const masterclassesData = [
    { id: 1, title: "ШАПКА<br>КЛАССИЧЕСКАЯ", difficulty: "легкая", img: "img/hat.png" },
    { id: 2, title: "ЛЯГУШКА", difficulty: "легкая", img: "img/frog.png" },
    { id: 3, title: "СУМКА<br>С БАНТИКОМ", difficulty: "легкая", img: "img/bag.png" },
    { id: 4, title: "ОСЬМИНОЖКА", difficulty: "средняя", img: "img/octopus.png" },
    { id: 5, title: "КАПИБАРА", difficulty: "средняя", img: "img/capybara.png" },
    { id: 6, title: "КАРДИГАН", difficulty: "сложная", img: "img/cardigan.png" },
    { id: 7, title: "ШАРФ<br>ОВЕРСАЙЗ", difficulty: "легкая", img: "img/scarf.png" },
    { id: 8, title: "ИГРУШКА<br>ЗАЙЧИК", difficulty: "легкая", img: "img/bunny.png" },
    { id: 9, title: "МИТЕНКИ", difficulty: "средняя", img: "img/mittens.png" }
];

let currentFilter = 'all';
let currentPage = 1;
const itemsPerPage = 6; 
let favorites = JSON.parse(localStorage.getItem('knitHubFavorites')) || [];

document.addEventListener('DOMContentLoaded', () => {
    const cardsContainer = document.getElementById('cardsContainer');
    const filterTrigger = document.getElementById('filterTrigger');
    const filterOptions = document.getElementById('filterOptions');
    const paginationDots = document.querySelectorAll('.page-dot');
    const prevBtn = document.getElementById('prevPage');
    const nextBtn = document.getElementById('nextPage');

    if (!cardsContainer) return;

    // Отрисовка карточек
    function renderCards() {
        cardsContainer.innerHTML = '';
        
        const filteredData = currentFilter === 'all' 
            ? masterclassesData 
            : masterclassesData.filter(item => item.difficulty === currentFilter);

        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        const pageData = filteredData.slice(startIndex, endIndex);

        if (pageData.length === 0) {
            cardsContainer.innerHTML = '<p style="grid-column: 1/-1; text-align: center; font-size: 20px; padding: 50px;">В этой категории пока пусто :(</p>';
            updatePagination(filteredData.length);
            return;
        }

        pageData.forEach(item => {
            const isFav = favorites.includes(item.id);
            const card = document.createElement('div');
            card.className = 'card';
            card.onclick = (e) => {
                if (!e.target.closest('.heart-btn')) {
                    alert(`Запускаем видеоурок: ${item.title.replace('<br>', ' ')}`);
                }
            };

            card.innerHTML = `
                <button class="heart-btn ${isFav ? 'active' : ''}" onclick="toggleFavorite(event, ${item.id})">
                    <i class="${isFav ? 'fa-solid' : 'fa-regular'} fa-heart"></i>
                </button>
                <div class="card-img-wrapper">
                    <img src="${item.img}" alt="${item.title.replace('<br>', ' ')}">
                </div>
                <div class="card-info">
                    <div class="card-title">${item.title}</div>
                    <div class="card-difficulty">Сложность: ${item.difficulty}</div>
                </div>
            `;
            cardsContainer.appendChild(card);
        });

        updatePagination(filteredData.length);
    }

    // Обновление пагинации
    function updatePagination(totalItems) {
        const totalPages = Math.ceil(totalItems / itemsPerPage);
        
        paginationDots.forEach((dot, index) => {
            dot.style.display = index < totalPages ? 'block' : 'none';
            dot.classList.toggle('active', index + 1 === currentPage);
        });

        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage >= totalPages;
    }

    // Управление избранным
    window.toggleFavorite = function(e, id) {
        e.stopPropagation();
        if (favorites.includes(id)) {
            favorites = favorites.filter(favId => favId !== id);
        } else {
            favorites.push(id);
        }
        localStorage.setItem('knitHubFavorites', JSON.stringify(favorites));
        renderCards();
    };

    // Логика фильтра
    filterTrigger.addEventListener('click', () => {
        filterOptions.classList.toggle('show');
        filterTrigger.classList.toggle('open');
    });

    document.addEventListener('click', (e) => {
        if (!filterTrigger.contains(e.target) && !filterOptions.contains(e.target)) {
            filterOptions.classList.remove('show');
            filterTrigger.classList.remove('open');
        }
    });

    document.querySelectorAll('.filter-option').forEach(option => {
        option.addEventListener('click', () => {
            currentFilter = option.dataset.value;
            currentPage = 1;
            
            document.querySelectorAll('.filter-option').forEach(opt => opt.classList.remove('active'));
            option.classList.add('active');
            
            const text = option.textContent === 'Все уровни' ? 'уровень сложности' : option.textContent;
            filterTrigger.childNodes[0].textContent = text + ' ';
            
            filterOptions.classList.remove('show');
            filterTrigger.classList.remove('open');
            
            renderCards();
        });
    });

    // Навигация по страницам
    prevBtn.addEventListener('click', () => {
        if (currentPage > 1) { currentPage--; renderCards(); }
    });

    nextBtn.addEventListener('click', () => {
        const filteredData = currentFilter === 'all' 
            ? masterclassesData 
            : masterclassesData.filter(item => item.difficulty === currentFilter);
        const totalPages = Math.ceil(filteredData.length / itemsPerPage);
        
        if (currentPage < totalPages) { currentPage++; renderCards(); }
    });

    paginationDots.forEach(dot => {
        dot.addEventListener('click', () => {
            currentPage = parseInt(dot.dataset.page);
            renderCards();
        });
    });

    // Первичная отрисовка
    renderCards();
});