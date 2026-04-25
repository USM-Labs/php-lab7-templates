# Лабораторная работа №7. Шаблонизация

## Инструкции по запуску

1. Скопируйте папку `lab7` в директорию `htdocs` XAMPP.
2. Запустите Apache.
3. Откройте `http://localhost/projects/usm/lab7/index.php`.

Нативные PHP-шаблоны работают сразу:

```text
http://localhost/projects/usm/lab7/index.php?view=php
```

Twig уже установлен локально в папку `vendor`. Если зависимости понадобится восстановить, в папке `lab7` есть `composer.phar`:

```bash
php composer.phar install
```

Если Composer установлен глобально, можно использовать:

```bash
composer install
```

Twig-вариант открывается по адресу:

```text
http://localhost/projects/usm/lab7/index.php?view=twig
```

Проверка синтаксиса:

```bash
/Applications/XAMPP/xamppfiles/bin/php -l index.php
/Applications/XAMPP/xamppfiles/bin/php -l src/SecretNoteRepository.php
/Applications/XAMPP/xamppfiles/bin/php -l src/SecretNoteValidator.php
/Applications/XAMPP/xamppfiles/bin/php -l src/ValidatorInterface.php
/Applications/XAMPP/xamppfiles/bin/php -l src/helpers.php
```

## Описание работы

Продолжена мини-система тайных признаний из лабораторной работы №6. Проект разделен на логику и представление:

- `index.php` принимает запрос, вызывает валидатор, репозиторий и выбирает способ отображения;
- `src` хранит классы и вспомогательные функции;
- `templates` содержит нативные PHP-шаблоны;
- `templates/twig` содержит Twig-шаблоны с наследованием и подключением частичных шаблонов;
- `data/notes.json` хранит записи.

В проекте есть два режима:

- `view=php` - вывод через нативные PHP-шаблоны;
- `view=twig` - вывод через Twig, если установлен `vendor/autoload.php`.

## Краткая документация

- `SecretNoteRepository` читает и записывает данные в JSON.
- `SecretNoteValidator` проверяет поля формы.
- `helpers.php` содержит функции экранирования и отображения подписей.
- `templates/layout.php` - общий макет для нативных шаблонов.
- `templates/form.php` - форма добавления записи.
- `templates/list.php` - таблица сохраненных записей.
- `templates/twig/layout.twig` - базовый Twig-макет с блоком `content`.
- `templates/twig/index.twig` наследует макет и подключает `form.twig` и `list.twig`.
- Twig-фильтр `mood_icon` зарегистрирован в `index.php` и выводит текстовый значок настроения.

## Примеры использования

Открыть нативный вариант:

```text
index.php?view=php
```

Открыть Twig-вариант:

```text
index.php?view=twig
```

Сортировка данных:

```text
index.php?view=php&sort=created_at
index.php?view=twig&sort=category
```

## Ответы на контрольные вопросы

1. Нативные PHP-шаблоны используют обычный PHP и не требуют зависимостей, но в них легче случайно смешать логику и верстку. Twig дает более чистый синтаксис, автоэкранирование и наследование шаблонов, но требует установки через Composer.
2. Логику и представление разделяют, чтобы код было проще читать, тестировать и изменять. Если смешивать обработку формы, работу с файлами и HTML в одном файле, проект быстро становится трудным для сопровождения.
3. Наследование Twig позволяет создать общий макет и переопределять отдельные блоки в дочерних шаблонах. `{% extends %}` указывает базовый шаблон, а `{% block %}` задает область, которую дочерний шаблон может заполнить своим содержимым.

## Использованные источники

- Документация PHP: шаблоны, `ob_start`, JSON, работа с файлами.
- Документация Twig: наследование шаблонов, include, фильтры.
- Условие лабораторной работы из репозитория `MSU-Courses/advanced-web-development`.
