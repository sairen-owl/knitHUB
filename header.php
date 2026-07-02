<!-- Шапка сайта -->
<header class="header">
    <div class="container header__container">
        <a href="index.php" class="header__logo">
            <img src="img/logo.png" alt="knitHUB">
        </a>
        
        <div class="header__right-group">
            <!-- Навигация -->
            <nav class="header__nav">
                <ul class="header__menu">
                    <li><a href="index.php" class="header__link">главная</a></li>
                    <li><a href="shop.php" class="header__link">магазин</a></li>
                    <li class="header__item header__item--dropdown">
                        <a href="#" class="header__link header__link--dropdown">
                            мастер-классы 
                            <svg class="header__arrow" width="12" height="8" viewBox="0 0 12 8" fill="none">
                                <path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <ul class="header__submenu">
                            <li><a href="offline-masterclasses.php" class="header__submenu-link">Очные мастер-классы</a></li>
                            <li><a href="online-masterclasses.php" class="header__submenu-link">Онлайн мастер-классы</a></li>
                        </ul>
                    </li>
                    <li><a href="contacts.php" class="header__link">контакты</a></li>
                </ul>
            </nav>
            
            <!-- Профиль и авторизация -->
            <?php 
            $isLoggedIn = false;
            if (session_status() === PHP_SESSION_NONE) session_start();
            if (!empty($_SESSION['user_id'])) $isLoggedIn = true;
            ?>

            <?php if ($isLoggedIn): ?>
                <a href="profile.php" class="header__profile" title="Личный кабинет">
                    <?php if (isset($avatarSrc) && $avatarSrc !== 'img/avatar-default.png'): ?>
                        <img src="<?= htmlspecialchars($avatarSrc) ?>" alt="Профиль" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                    <?php else: ?>
                        <img src="img/profile-icon.png" alt="Профиль" width="20" height="20">
                    <?php endif; ?>
                </a>
            <?php else: ?>
                <div class="header__profile" onclick="openAuthModal()" style="cursor: pointer;" title="Войти / Регистрация">
                    <img src="img/profile-icon.png" alt="Профиль" width="20" height="20">
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Бургер меню для мобильных -->
        <button class="header__burger"><span></span><span></span><span></span></button>
    </div>
</header>