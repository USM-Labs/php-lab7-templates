<?php

declare(strict_types=1);

require_once __DIR__ . '/src/SecretNoteRepository.php';
require_once __DIR__ . '/src/ValidatorInterface.php';
require_once __DIR__ . '/src/SecretNoteValidator.php';
require_once __DIR__ . '/src/helpers.php';

$repository = new SecretNoteRepository(__DIR__ . '/data/notes.json');
$validator = new SecretNoteValidator();

$errors = [];
$success = false;
$view = (string) ($_GET['view'] ?? $_POST['view'] ?? 'php');
$view = $view === 'twig' ? 'twig' : 'php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => trim((string) ($_POST['title'] ?? '')),
        'author' => trim((string) ($_POST['author'] ?? '')),
        'category' => trim((string) ($_POST['category'] ?? '')),
        'mood' => trim((string) ($_POST['mood'] ?? '')),
        'confession' => trim((string) ($_POST['confession'] ?? '')),
        'created_at' => trim((string) ($_POST['created_at'] ?? '')),
        'visibility' => trim((string) ($_POST['visibility'] ?? '')),
    ];

    $errors = $validator->validate($data);

    if ($errors === []) {
        $repository->add($data);
        $success = true;
        $_POST = [];
    }
}

$sort = (string) ($_GET['sort'] ?? 'created_at');
$notes = $repository->all($sort);

$viewData = [
    'title' => 'Лабораторная работа №7. Шаблонизация',
    'view' => $view,
    'sort' => $sort,
    'notes' => $notes,
    'errors' => $errors,
    'success' => $success,
    'old' => $_POST,
    'categories' => [
        'study' => 'Учеба',
        'work' => 'Работа',
        'life' => 'Жизнь',
        'fun' => 'Забавное',
    ],
    'moods' => [
        'calm' => 'Спокойное',
        'happy' => 'Радостное',
        'sad' => 'Грустное',
        'chaotic' => 'Хаотичное',
    ],
    'twigAvailable' => file_exists(__DIR__ . '/vendor/autoload.php'),
];

if ($view === 'twig' && $viewData['twigAvailable']) {
    require_once __DIR__ . '/vendor/autoload.php';

    $loader = new Twig\Loader\FilesystemLoader(__DIR__ . '/templates/twig');
    $twig = new Twig\Environment($loader);
    $twig->addFilter(new Twig\TwigFilter('mood_icon', 'moodIcon'));

    echo $twig->render('index.twig', $viewData);
    exit;
}

extract($viewData, EXTR_SKIP);
ob_start();
require __DIR__ . '/templates/form.php';
require __DIR__ . '/templates/list.php';
$content = ob_get_clean();

require __DIR__ . '/templates/layout.php';
