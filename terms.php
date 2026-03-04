<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $domainTitle ?> — Инновации на пальцах
    </title>

    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><circle cx=%2250%22 cy=%2250%22 r=%2245%22 fill=%22%236D28D9%22/><path d=%22M30 50 L50 30 L70 50 L50 70 Z%22 fill=%22white%22/></svg>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&family=Inter:wght@300;400;500&display=swap"
        rel="stylesheet">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

    <header class="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__icon"></span>
                <span class="logo__text">
                    <?= $domainTitle ?>
                </span>
            </a>

            <nav class="nav" id="nav-menu">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Главная</a></li>
                    <li><a href="./#about" class="nav__link">О платформе</a></li>
                    <li><a href="./#courses" class="nav__link">Курсы</a></li>
                    <li><a href="./#tech" class="nav__link">Технологии</a></li>
                    <li><a href="./#reviews" class="nav__link">Отзывы</a></li>
                </ul>
            </nav>

            <div class="header__actions">
                <a href="./#contact" class="btn btn--primary">Связаться</a>
                <button class="burger" id="burger-menu" aria-label="Menu">
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>
<main>
    <section class="pages">
        <div class="container">
            <h1 data-aos="fade-down">Условия использования</h1>

            <p data-aos="fade-up">
                Добро пожаловать на платформу <strong><?= $domainTitle ?></strong>! Настоящие Условия использования
                (далее — «Условия») представляют собой юридически обязывающий договор между вами 
                (далее — «Пользователь») и <strong><?= $domainTitle ?></strong> (далее — «Платформа», «мы»). 
                Пожалуйста, внимательно ознакомьтесь с ними. Используя наш сайт и любые связанные с ним 
                образовательные услуги, вы подтверждаете свое полное согласие с данными Условиями в рамках законодательства Франции и ЕС.
            </p>

            <h2 data-aos="fade-up">1. Предмет Соглашения</h2>
            <p data-aos="fade-up">
                Платформа предоставляет Пользователю доступ к ресурсу <strong><?= $fullDomain ?></strong> и его функционалу, 
                включая доступ к инновационным учебным материалам, программам роста, экспертной поддержке 
                и AI-инструментам (далее — «Услуги»). Настоящее Соглашение регулирует все аспекты 
                взаимодействия Пользователя с нашей цифровой инфраструктурой.
            </p>

            <h2 data-aos="fade-up">2. Обязанности и права Пользователя</h2>
            <p data-aos="fade-up">
                Вы обязуетесь использовать сайт исключительно в законных целях для личного профессионального развития. 
                На платформе <strong><?= $domainTitle ?></strong> <strong>запрещается</strong>:
            </p>
            <ul data-aos="fade-up">
                <li>
                    Распространять информацию, которая является незаконной, нарушает авторские права 
                    или правила сообщества стран Европы.
                </li>
                <li>
                    Предпринимать действия, направленные на нарушение безопасности или перегрузку 
                    серверов <strong><?= $domainTitle ?></strong>.
                </li>
                <li>
                    Использовать автоматизированные системы (скрипты, боты) для копирования контента 
                    без нашего письменного разрешения.
                </li>
                <li>
                    Предоставлять заведомо ложные данные при регистрации на курсы или консультации.
                </li>
            </ul>

            <h2 data-aos="fade-up">3. Интеллектуальная собственность</h2>
            <p data-aos="fade-up">
                Весь контент, размещенный на <strong><?= $fullDomain ?></strong> (тексты, методологии, 
                видеоуроки, программный код и дизайн), является интеллектуальной собственностью Платформы. 
                Вам предоставляется ограниченная неисключительная лицензия на использование материалов 
                в целях личного обучения. Любое коммерческое воспроизведение или перепродажа материалов 
                без согласия правообладателя преследуется по закону.
            </p>

            <h2 data-aos="fade-up">4. Ограничение ответственности</h2>
            <p data-aos="fade-up">
                Образовательные материалы предоставляются по принципу «как есть». Мы не гарантируем, 
                что Платформа будет работать абсолютно бесперебойно в условиях технических обновлений 
                глобальной сети. Мы не несем ответственности за финансовые или карьерные результаты Пользователя, 
                так как они зависят от личных усилий и динамики рынка во <strong>Франции</strong> и ЕС.
            </p>

            <h2 data-aos="fade-up">5. Изменения условий</h2>
            <p data-aos="fade-up">
                Мы оставляем за собой право обновлять настоящие Условия для соответствия новым 
                технологиям или правовым нормам. Изменения вступают в силу с момента их публикации на 
                <strong><?= $fullDomain ?></strong>. Ваше дальнейшее использование Платформы означает согласие с новой редакцией.
            </p>

            <h2 data-aos="fade-up">6. Разрешение споров</h2>
            <p data-aos="fade-up">
                Все разногласия решаются путем переговоров. В случае невозможности достижения согласия, 
                споры подлежат рассмотрению в судах по месту регистрации Платформы во <strong>Франции</strong>.
            </p>

            <h2 data-aos="fade-up">7. Контактная информация</h2>
            <p data-aos="fade-up">
                По вопросам использования Платформы обращайтесь в службу поддержки:
                <br><br>
                <strong>Email:</strong> <a href="mailto:support@<?= $fullDomain ?>" class="text-purple">support@<?= $fullDomain ?></a><br>
                <strong>Телефон:</strong> <a href="tel:+33189480661" class="text-purple">+33 1 89 48 06 61</a><br>
                <strong>Адрес:</strong> 15 Rue de la Paix, 75002 Paris, France
            </p>

            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(109, 40, 217, 0.1);">
                <p style="font-size: 0.9rem; opacity: 0.7;">Редакция от марта 2026 года.</p>
            </div>
        </div>
    </section>
</main>


    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <a href="./#hero" class="logo footer__logo">
                        <span class="logo__icon"></span>
                        <span class="logo__text">
                            <?= $domainTitle ?>
                        </span>
                    </a>
                    <p class="footer__description">
                        Образовательная платформа нового поколения. Понятно объясняем сложные технологии для вашего
                        успеха.
                    </p>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Навигация</h4>
                    <ul class="footer__links">
                        <li><a href="./#hero">Главная</a></li>
                        <li><a href="./#about">О платформе</a></li>
                        <li><a href="./#courses">Курсы</a></li>
                        <li><a href="./#tech">Технологии</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Документы</h4>
                    <ul class="footer__links">
                    <li><a href="./privacy.php">Privacy Policy</a></li>
                    <li><a href="./cookies.php">Cookie Policy</a></li>
                    <li><a href="./terms.php">Terms of Service</a></li>
                    <li><a href="./return.php">Return Policy</a></li>
                    <li><a href="./disclaimer.php">Disclaimer</a></li>
                    <li><a href="./contact.php">Contact Us</a></li>
                    <li><a href="./personal-data-policy.php">Data Policy</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Контакты</h4>
                    <ul class="footer__contacts">
                        <li>
                            <i data-lucide="phone" class="icon-sm"></i>
                            <a href="tel:+33189480661">+33 1 89 48 06 61</a>
                        </li>
                        <li>
                            <i data-lucide="mail" class="icon-sm"></i>
                            <a href="mailto:hello@<?= $fullDomain ?>">hello@
                                <?= $fullDomain ?>
                            </a>
                        </li>
                        <li>
                            <i data-lucide="map-pin" class="icon-sm"></i>
                            <span>15 Rue de la Paix, 75002 Paris, France</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer__bottom">
                <p>&copy; 2026
                    <?= $domainTitle ?>. Все права защищены. Платформа уже доступна в Европе.
                </p>
            </div>
        </div>
    </footer>
<div class="mobile-menu" id="mobile-menu">
    <div class="mobile-menu__header">
        <a href="./#hero" class="logo">
            <span class="logo__icon"></span>
            <span class="logo__text">
                <?= $domainTitle ?>
            </span>
        </a>
        <button class="burger burger--active" id="close-menu">
            <span></span>
            <span></span>
        </button>
    </div>
    <nav class="mobile-nav">
        <ul class="mobile-nav__list">
            <li><a href="./#hero" class="mobile-nav__link">Главная</a></li>
            <li><a href="./#about" class="mobile-nav__link">О платформе</a></li>
            <li><a href="./#courses" class="mobile-nav__link">Курсы</a></li>
            <li><a href="./#tech" class="mobile-nav__link">Технологии</a></li>
            <li><a href="./#reviews" class="mobile-nav__link">Отзывы</a></li>
            <li><a href="./#contact" class="btn btn--primary btn--full">Начать сейчас</a></li>
        </ul>
    </nav>
</div>

<div class="cookie-popup" id="cookie-popup">
    <div class="cookie-popup__content">
        <div class="cookie-popup__icon">
            <i data-lucide="cookie"></i>
        </div>
        <p class="cookie-popup__text">
            Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie
                политике</a>.
        </p>
        <button class="btn btn--primary btn--sm" id="accept-cookies">Принять</button>
    </div>
</div>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script src="script.js"></script>
</body>

</html>