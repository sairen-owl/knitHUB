// Глобальные функции управления модалкой
window.openAuthModal = function() {
    const modal = document.getElementById('authModal');
    if (!modal) return;
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
    window.switchToLogin();
};

window.closeAuthModal = function() {
    const modal = document.getElementById('authModal');
    if (!modal) return;
    modal.classList.remove('active');
    document.body.style.overflow = '';
    setTimeout(() => {
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        if (loginForm) loginForm.reset();
        if (registerForm) registerForm.reset();
    }, 300);
};

window.switchToRegister = function(e) {
    if(e) e.preventDefault();
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const modalTitle = document.getElementById('modalTitle');
    const modalWindow = document.getElementById('authModalWindow');
    const authImage = document.getElementById('authImage');
    if (!loginForm || !registerForm) return;
    
    loginForm.classList.remove('active-form');
    registerForm.classList.add('active-form');
    if(modalTitle) modalTitle.textContent = "РЕГИСТРАЦИЯ";
    if(modalWindow) modalWindow.classList.add('modal-register');
    if(authImage) authImage.src = 'img/auth-reg.png';
};

window.switchToLogin = function(e) {
    if(e) e.preventDefault();
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const modalTitle = document.getElementById('modalTitle');
    const modalWindow = document.getElementById('authModalWindow');
    const authImage = document.getElementById('authImage');
    if (!loginForm || !registerForm) return;
    
    registerForm.classList.remove('active-form');
    loginForm.classList.add('active-form');
    if(modalTitle) modalTitle.textContent = "АВТОРИЗАЦИЯ";
    if(modalWindow) modalWindow.classList.remove('modal-register');
    if(authImage) authImage.src = 'img/auth-login.png';
};

// Основная логика инициализации (исключая страницу отзывов для предотвращения зависания)
if (!window.location.href.includes('reviews.php')) {
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('authModal');
        if (!modal) return; 

        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');

        // Закрытие по клику на фон или Escape
        modal.addEventListener('click', (e) => { if (e.target === modal) window.closeAuthModal(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') window.closeAuthModal(); });

        // Обработка регистрации
        if (registerForm) {
            registerForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const consentCheckbox = document.getElementById('regConsent');
                if (!consentCheckbox || !consentCheckbox.checked) {
                    alert('Подтвердите согласие на обработку данных'); return;
                }
                
                const btn = this.querySelector('.btn-auth');
                const originalText = btn.textContent;
                btn.textContent = '...'; btn.disabled = true;

                try {
                    const res = await fetch('api.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({
                            action: 'register',
                            first_name: document.getElementById('regFirstName').value.trim(),
                            last_name: document.getElementById('regLastName').value.trim(),
                            middle_name: document.getElementById('regMiddleName').value.trim(),
                            phone: document.getElementById('regPhone').value.trim(),
                            email: document.getElementById('regEmail').value.trim(),
                            password: document.getElementById('regPass').value,
                            password_confirm: document.getElementById('regPassConfirm').value
                        })
                    });
                    
                    const data = await res.json();
                    if (data.success) {
                        alert(data.message);
                        window.closeAuthModal();
                        
                        const loginRes = await fetch('api.php', {
                            method: 'POST',
                            headers: {'Content-Type': 'application/json'},
                            body: JSON.stringify({
                                action: 'login',
                                login: document.getElementById('regEmail').value.trim(),
                                password: document.getElementById('regPass').value
                            })
                        });
                        
                        const loginData = await loginRes.json();
                        if (loginData.success) window.location.reload();
                        else alert('Регистрация успешна, но вход не выполнен. Войдите вручную.');
                    } else { 
                        alert(data.message); 
                    }
                } catch (err) { 
                    alert('Ошибка соединения с сервером'); console.error(err); 
                } finally { 
                    btn.textContent = originalText; btn.disabled = false; 
                }
            });
        }

        // Обработка входа
        if (loginForm) {
            loginForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const btn = this.querySelector('.btn-auth');
                const originalText = btn.textContent;
                btn.textContent = '...'; btn.disabled = true;

                try {
                    const res = await fetch('api.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({
                            action: 'login',
                            login: this.querySelector('input[type="text"]').value.trim(),
                            password: this.querySelector('input[type="password"]').value
                        })
                    });
                    
                    const data = await res.json();
                    if (data.success) {
                        alert(data.message);
                        window.closeAuthModal();
                        window.location.reload();
                    } else { 
                        alert(data.message); 
                    }
                } catch (err) { 
                    alert('Ошибка соединения с сервером'); 
                } finally { 
                    btn.textContent = originalText; btn.disabled = false; 
                }
            });
        }
    });
}