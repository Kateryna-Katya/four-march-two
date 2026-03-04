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
            <h1 data-aos="fade-down">Отказ от ответственности (Дисклеймер)</h1>

            <p data-aos="fade-up">
                <strong>Общая информация:</strong> Все материалы, статьи, видеоуроки и сведения, 
                опубликованные на платформе <strong><?= $domainTitle ?></strong>, носят исключительно 
                информационно-ознакомительный и образовательный характер. Они не являются и не должны 
                рассматриваться как персональная инвестиционная рекомендация, профессиональный юридический 
                или финансовый совет, публичная оферта или призыв к совершению каких-либо финансовых операций.
            </p>

            <p data-aos="fade-up">
                <strong>Отсутствие гарантий:</strong> Команда <strong><?= $domainTitle ?></strong> не дает никаких гарантий 
                относительно точности, полноты или актуальности представленной информации. Любые упоминания 
                потенциального карьерного роста, программ пассивного дохода или прошлых результатов наших студентов 
                не гарантируют аналогичных результатов в будущем. Индивидуальные итоги вашей деятельности зависят 
                от множества факторов, включая рыночные условия во Франции и ЕС, ваш личный опыт и приложенные усилия, 
                и могут существенно отличаться от приведенных примеров.
            </p>

            <p data-aos="fade-up">
                <strong>Ограничение ответственности:</strong> Администрация сайта <strong><?= $fullDomain ?></strong>, 
                ее владельцы и аффилированные лица не несут ответственности за любые прямые или косвенные убытки, 
                решения или действия, предпринятые вами на основе информации с этого ресурса. Вся ответственность 
                за использование предложенных инновационных методологий и возможные последствия лежит исключительно 
                на пользователе. Контент платформы <strong><?= $domainTitle ?></strong> собирается из источников, 
                которые считаются надежными и актуальными для европейского рынка на момент публикации.
            </p>

            <p data-aos="fade-up">
                <strong>Предупреждение о рисках:</strong> Любая деятельность, направленная на изменение финансового 
                статуса, внедрение новых технологий в бизнес или инвестиции в стартапы, сопряжена с определенным 
                уровнем риска. Перед принятием любых важных стратегических решений мы настоятельно рекомендуем 
                провести собственное исследование и проконсультироваться с квалифицированным независимым 
                специалистом в соответствующей области права или финансов Франции.
            </p>

            <p data-aos="fade-up">
                <strong>Подтверждение пользователя:</strong> Продолжая использовать образовательную платформу 
                <strong><?= $domainTitle ?></strong>, вы подтверждаете, что вам исполнилось 18 лет, вы действуете 
                по собственной воле, полностью осознаете и принимаете все упомянутые риски и условия данного 
                отказа от ответственности.
            </p>

            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(109, 40, 217, 0.1);">
                <p style="font-size: 0.9rem; opacity: 0.7;">Последнее обновление: Март 2026</p>
                <p style="font-size: 0.8rem; opacity: 0.5; margin-top: 10px;">Платформа доступна в Европе. Юрисдикция: Франция.</p>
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