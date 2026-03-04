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
            <h1 data-aos="fade-down">Политика возврата средств</h1>
            
            <h2 data-aos="fade-up">Условия для оформления возврата</h2>
            <p data-aos="fade-up">
                В <strong><?= $domainTitle ?></strong> мы стремимся к максимальному качеству обучения. Вы можете претендовать на полный или частичный возврат средств в следующих ситуациях:
            </p>
            <ul data-aos="fade-up">
                <li>
                    <strong>Несоответствие программы описанию:</strong> Если содержание предоставленного образовательного курса или инновационных материалов существенно отличается от программы, заявленной на сайте <strong><?= $domainTitle ?></strong> на момент покупки.
                </li>
                <li>
                    <strong>Технические неисправности:</strong> При возникновении критических ошибок в работе цифровой инфраструктуры <strong><?= $fullDomain ?></strong>, которые делают невозможным прохождение обучения и не были устранены нашей поддержкой в течение 48 часов.
                </li>
                <li>
                    <strong>Право на отказ (Период охлаждения):</strong> В соответствии с законодательством Франции и ЕС, вы имеете право отказаться от услуги в течение 14 (четырнадцати) календарных дней с момента оплаты, при условии, что вы еще не приступили к изучению материалов (не открывали доступ к модулям).
                </li>
            </ul>

            <h2 data-aos="fade-up">Процедура запроса на возврат</h2>
            <p data-aos="fade-up">
                Чтобы инициировать процедуру возврата на платформе <strong><?= $domainTitle ?></strong>, пожалуйста, выполните следующие шаги:
            </p>
            <ol class="custom-list" data-aos="fade-up">
                <li>
                    Отправьте письмо в нашу службу поддержки по адресу: 
                    <a href="mailto:support@<?= $fullDomain ?>" class="text-purple">support@<?= $fullDomain ?></a>.
                </li>
                <li>
                    В теме письма укажите: «Запрос на возврат средств — [Ваше Имя]».
                </li>
                <li>
                    В тексте письма укажите: email учетной записи, дату транзакции и название выбранного курса или программы роста.
                </li>
                <li>
                    Опишите причину возврата. Мы ценим обратную связь, так как она помогает нам совершенствовать наши технологии обучения.
                </li>
                <li>
                    Служба контроля качества рассмотрит ваш запрос и свяжется с вами в течение 3-х рабочих дней.
                </li>
            </ol>

            <h2 data-aos="fade-up">Сроки и способ возврата</h2>
            <p data-aos="fade-up">
                После одобрения запроса возврат денежных средств производится в течение 7–14 рабочих дней тем же способом, которым была совершена транзакция. Обратите внимание, что фактический срок зачисления зависит от регламента вашего банка в <strong>Франции</strong> или другой стране ЕС.
            </p>

            <h2 data-aos="fade-up">Исключения и ограничения</h2>
            <p data-aos="fade-up">Возврат средств не осуществляется, если:</p>
            <ul data-aos="fade-up">
                <li>
                    Запрос подан по истечении 14 календарных дней с момента покупки (для цифрового контента).
                </li>
                <li>
                    Пользователь получил доступ и изучил более 20% учебного материала или прошел первый модуль программы.
                </li>
                <li>
                    Причиной невозможности обучения являются проблемы на стороне пользователя (отсутствие интернета, несовместимость личного ПО).
                </li>
                <li>
                    Были нарушены правила использования платформы <strong><?= $domainTitle ?></strong>.
                </li>
            </ul>

            <h2 data-aos="fade-up">Изменения в политике</h2>
            <p data-aos="fade-up">
                <strong><?= $domainTitle ?></strong> оставляет за собой право обновлять настоящую Политику в соответствии с изменениями в законодательстве Франции. Актуальная версия всегда доступна на <strong><?= $fullDomain ?></strong>.
            </p>

            <h2 data-aos="fade-up">Свяжитесь с нами</h2>
            <p data-aos="fade-up">
                По всем финансовым вопросам, связанным с работой платформы, обращайтесь к нашим экспертам:
                <br><br>
                <strong>Email:</strong> <a href="mailto:support@<?= $fullDomain ?>" class="text-purple">support@<?= $fullDomain ?></a><br>
                <strong>Телефон:</strong> <a href="tel:+33189480661" class="text-purple">+33 1 89 48 06 61</a><br>
                <strong>Адрес:</strong> 15 Rue de la Paix, 75002 Paris, France
            </p>
            
            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(109, 40, 217, 0.1);">
                <p style="font-size: 0.9rem; opacity: 0.7;">Последнее обновление: Март 2026. Юрисдикция: Франция.</p>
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