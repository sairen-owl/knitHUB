// Данные мастер-классов для блока "Избранное"
const masterclassesData = [
    { id: 1, title: "ШАПКА<br>КЛАССИЧЕСКАЯ", difficulty: "легкая", img: "img/hat.png" },
    { id: 2, title: "ЛЯГУШКА", difficulty: "легкая", img: "img/frog.png" },
    { id: 3, title: "СУМКА<br>С БАНТИКОМ", difficulty: "легкая", img: "img/bag.png" },
    { id: 4, title: "ОСЬМИНОЖКА", difficulty: "средняя", img: "img/octopus.png" },
    { id: 5, title: "КАПИБАРА", difficulty: "средняя", img: "img/capybara.png" },
    { id: 6, title: "КАРДИГАН", difficulty: "сложная", img: "img/cardigan.png" },
    { id: 7, title: "ШАРФ<br>ОВЕРСАЙЗ", difficulty: "легкая", img: "img/scarf.png" },
    { id: 8, title: "ИГРУШКА<br>ЗАЙЧИК", difficulty: "средняя", img: "img/bunny.png" },
    { id: 9, title: "НОСКИ<br>УЮТНЫЕ", difficulty: "легкая", img: "img/socks.png" },
    { id: 10, title: "ПЛЕД<br>КРУПНОЙ ВЯЗКИ", difficulty: "средняя", img: "img/plaid.png" },
    { id: 11, title: "ВАРЕЖКИ<br>С УЗОРОМ", difficulty: "сложная", img: "img/mittens.png" }
];

// Управление модальными окнами и уведомлениями
function openModal(id) { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }

function showNotification(text, type) {
    const old = document.querySelector('.custom-notification');
    if (old) old.remove();
    const notif = document.createElement('div');
    notif.className = 'custom-notification ' + type;
    notif.innerHTML = `<p>${text}</p>`;
    document.body.appendChild(notif);
    setTimeout(() => notif.classList.add('show'), 10);
    setTimeout(() => {
        notif.classList.remove('show');
        setTimeout(() => notif.remove(), 300);
    }, 3000);
}

// Продление абонемента
async function renewSubscription(e) {
    e.preventDefault();
    const count = document.getElementById('lessonsCount').value;
    if (!confirm(`Продлить абонемент на ${count} занятий?`)) return;
    try {
        const res = await fetch('renew_subscription.php', {
            method: 'POST', headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ lessons_count: parseInt(count) })
        });
        const data = await res.json();
        if (data.success) { alert('✅ Абонемент продлен!'); closeModal('renewSubModal'); location.reload(); } 
        else { alert('❌ Ошибка: ' + data.message); }
    } catch (err) { alert('Ошибка соединения'); }
}

// Отмена записи на МК
async function cancelBooking(bookingId) {
    if (!confirm('Отменить запись?')) return;
    try {
        const res = await fetch('cancel_booking.php', {
            method: 'POST', headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ booking_id: bookingId })
        });
        const data = await res.json();
        if (data.success) { alert('✅ Запись отменена!'); location.reload(); } 
        else { alert('❌ Ошибка: ' + data.message); }
    } catch (err) { alert('Ошибка соединения'); }
}

// Логика избранного
function loadFavorites() {
    const favorites = JSON.parse(localStorage.getItem('knitHubFavorites')) || [];
    const container = document.getElementById('favoritesGrid');
    if (!container) return;

    container.innerHTML = '';
    if (favorites.length === 0) {
        container.innerHTML = '<p class="favorites-empty-msg">Вы пока ничего не добавили в избранное</p>';
        return;
    }

    const favItems = masterclassesData.filter(item => favorites.includes(item.id));
    if (favItems.length === 0) {
         container.innerHTML = '<p class="favorites-empty-msg">Некоторые избранные МК больше не доступны</p>';
         return;
    }

    let html = '';
    favItems.forEach(item => {
        html += `
            <div class="card" onclick="alert('Запускаем видеоурок: ${item.title.replace('<br>', ' ')}')">
                <button class="heart-btn active" onclick="removeFromFav(event, ${item.id})">
                    <i class="fa-solid fa-heart"></i>
                </button>
                <div class="card-img-wrapper">
                    <img src="${item.img}" alt="${item.title.replace('<br>', ' ')}">
                </div>
                <div class="card-info">
                    <div class="card-title">${item.title}</div>
                    <div class="card-difficulty">Сложность: ${item.difficulty}</div>
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
}

window.removeFromFav = function(e, id) {
    e.stopPropagation();
    let favorites = JSON.parse(localStorage.getItem('knitHubFavorites')) || [];
    favorites = favorites.filter(favId => favId !== id);
    localStorage.setItem('knitHubFavorites', JSON.stringify(favorites));
    loadFavorites();
};

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', () => {
    // Обработка смены пароля
    const passForm = document.querySelector('.password-box form');
    if (passForm) {
        passForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            try {
                const response = await fetch('change_password.php', { method: 'POST', body: formData });
                const result = await response.json();
                if (result.success) { closeModal('passwordModal'); showNotification(result.message, 'success'); this.reset(); } 
                else { showNotification(result.message, 'error'); }
            } catch (error) { showNotification('Ошибка соединения', 'error'); }
        });
    }

    // Загрузка избранного
    loadFavorites();
    
    // Логика формы отзывов
    const reviewForm = document.getElementById('reviewForm');
    const stars = document.querySelectorAll('.star');
    const ratingInput = document.getElementById('reviewRating');
    let selectedRating = 0;

    stars.forEach(star => {
        star.addEventListener('click', () => {
            selectedRating = parseInt(star.getAttribute('data-value'));
            ratingInput.value = selectedRating;
            updateStars(selectedRating);
        });
        star.addEventListener('mouseover', () => {
            highlightStars(parseInt(star.getAttribute('data-value')));
        });
    });

    if(document.querySelector('.star-rating')) {
        document.querySelector('.star-rating').addEventListener('mouseleave', () => updateStars(selectedRating));
    }

    function highlightStars(count) {
        stars.forEach(s => {
            const val = parseInt(s.getAttribute('data-value'));
            s.textContent = val <= count ? '★' : '☆';
            s.style.color = val <= count ? '#4A4E69' : '#ccc';
        });
    }

    function updateStars(count) {
        selectedRating = count;
        highlightStars(count);
    }

    if (reviewForm) {
        reviewForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            if (selectedRating === 0) { alert('Пожалуйста, поставьте оценку!'); return; }

            const btn = this.querySelector('button[type="submit"]');
            const originalText = btn.textContent;
            btn.textContent = 'Отправка...'; btn.disabled = true;

            try {
                const formData = new FormData(this);
                const res = await fetch('submit_review.php', { method: 'POST', body: formData });
                const result = await res.json();
                
                if (result.success) {
                    alert('✅ Спасибо за ваш отзыв!');
                    this.reset();
                    selectedRating = 0;
                    updateStars(0);
                } else {
                    alert('❌ Ошибка: ' + result.message);
                }
            } catch (err) { alert('Ошибка соединения'); } 
            finally { btn.textContent = originalText; btn.disabled = false; }
        });
    }

    // Обновление имени файла при выборе фото
    const fileInput = document.getElementById('reviewFileInput');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Файл не выбран';
            const span = document.querySelector('.custom-file-btn span');
            if (span) span.textContent = fileName;
        });
    }
});