<!-- Подвал сайта -->
<footer class="footer">
    <div class="container footer__container">
        <div class="footer__social">
            <p>Подпишись на наши соцсети!</p>
            <div class="footer__social-icons">
                <a href="#" class="footer__social-icon"><img src="img/vk.png" alt="VK" width="24" height="24"></a>
                <a href="#" class="footer__social-icon"><img src="img/telegram.png" alt="Telegram" width="24" height="24"></a>
                <a href="#" class="footer__social-icon"><img src="img/instagram.png" alt="Instagram" width="24" height="24"></a>
                <a href="#" class="footer__social-icon"><img src="img/youtube.png" alt="YouTube" width="24" height="24"></a>
            </div>
            <p class="footer__contact">+7 (929) 999-99-99</p>
            <p class="footer__contact">knithub@gmail.com</p>
        </div>
        
        <div class="footer__menu">
            <div class="footer__menu-column">
                <h4>ГЛАВНАЯ</h4>
                <ul>
                    <li><a href="index.php#about">О студии</a></li>
                    <li><a href="index.php#teachers">Преподаватели</a></li>
                    <li><a href="index.php#palette-generator">Генератор палитры</a></li>
                </ul>
            </div>
            <div class="footer__menu-column">
                <h4>МАГАЗИН</h4>
                <ul>
                    <li><a href="shop.php">Каталог пряжи</a></li>
                    <li><a href="cart.php">Доставка и оплата</a></li>
                </ul>
            </div>
            <div class="footer__menu-column">
                <h4>УСЛУГИ</h4>
                <ul>
                    <li><a href="services.php#price">Прайс-лист</a></li>
                    <li><a href="services.php#order">Оставить заявку</a></li>
                </ul>
            </div>
            <div class="footer__menu-column">
                <h4>МАСТЕР-КЛАССЫ</h4>
                <ul>
                    <li><a href="offline-masterclasses.php">Очные мастер-классы</a></li>
                    <li><a href="online-masterclasses.php">Онлайн мастер-классы</a></li>
                </ul>
            </div>
            <div class="footer__menu-column">
                <ul>
                    <li><a href="contacts.php">Контакты</a></li>
                    <li><a href="reviews.php">Отзывы</a></li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="footer__bottom">
        <div class="container footer__bottom-container">
            <img src="img/logo.png" alt="knitHUB" class="footer__logo">
            <p class="footer__copyright">
                <a href="privacy.php">Политика конфиденциальности</a><br>
                © knitHUB 2026 все права защищены
            </p>
        </div>
    </div>
</footer>

<!-- Модальное окно авторизации -->
<div class="modal-overlay" id="authModal">
    <div class="auth-modal" id="authModalWindow">
        <button class="modal-close" onclick="closeAuthModal()">✕</button>
        
        <div class="auth-content">
            <div class="auth-image">
                <img src="img/auth-login.png" alt="Вязание" id="authImage"> 
            </div>

            <div class="auth-forms-wrapper">
                <h2 class="auth-title" id="modalTitle">АВТОРИЗАЦИЯ</h2>
                
                <!-- Форма входа -->
                <form id="loginForm" class="auth-form active-form">
                    <div class="form-group">
                        <label class="form-label">Эл. почта / Номер телефона</label>
                        <input type="text" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Пароль</label>
                        <input type="password" class="form-input" required>
                    </div>
                    <button type="submit" class="btn-auth">войти</button>
                    <div class="auth-switcher">Нет аккаунта? <a href="#" onclick="switchToRegister(event)">К регистрации</a></div>
                </form>

                <!-- Форма регистрации -->
                <form id="registerForm" class="auth-form">
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">Имя</label><input type="text" id="regFirstName" class="form-input" required></div>
                        <div class="form-group"><label class="form-label">Фамилия</label><input type="text" id="regLastName" class="form-input" required></div>
                    </div>
                    <div class="form-group"><label class="form-label">Отчество</label><input type="text" id="regMiddleName" class="form-input"></div>
                    <div class="form-group"><label class="form-label">Эл. почта</label><input type="email" id="regEmail" class="form-input" required></div>
                    <div class="form-group"><label class="form-label">Номер телефона</label><input type="tel" id="regPhone" class="form-input" required></div>
                    
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">Пароль</label><input type="password" id="regPass" class="form-input" minlength="6" required></div>
                        <div class="form-group"><label class="form-label">Повторите пароль</label><input type="password" id="regPassConfirm" class="form-input" required></div>
                    </div>

                    <div class="form-group checkbox-group">
                        <label class="checkbox-label"><input type="checkbox" id="regConsent" required><span class="checkmark"></span>Согласие на обработку персональных данных</label>
                    </div>

                    <button type="submit" class="btn-auth">зарегистрироваться</button>
                    <div class="auth-switcher">Есть аккаунт? <a href="#" onclick="switchToLogin(event)">К авторизации</a></div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="js/auth.js"></script>
<script>
// Плавный скролл для якорных ссылок в футере
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.footer__menu a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.getElementById(this.getAttribute('href').substring(1));
            if (target) target.scrollIntoView({ behavior: 'smooth' });
        });
    });
});
</script>
</body>
</html>