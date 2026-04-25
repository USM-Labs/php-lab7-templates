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

if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = noteDataFromArray(readPutPayload());
    $errors = $validator->validate($data);

    header('Content-Type: application/json; charset=utf-8');

    if ($errors === []) {
        try {
            $note = $repository->add($data);
            http_response_code(200);
            echo json_encode(['success' => true, 'note' => $note], JSON_UNESCAPED_UNICODE);
        } catch (RuntimeException $exception) {
            http_response_code(500);
            echo json_encode(['success' => false, 'errors' => [$exception->getMessage()]], JSON_UNESCAPED_UNICODE);
        }
    } else {
        http_response_code(422);
        echo json_encode(['success' => false, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
    }

    exit;
}

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
    http_response_code(405);
    header('Allow: GET, POST, PUT');
    exit('Method not allowed.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = noteDataFromArray($_POST);
    $errors = $validator->validate($data);

    if ($errors === []) {
        try {
            $repository->add($data);
        } catch (RuntimeException $exception) {
            $errors[] = $exception->getMessage();
        }
    }

    if ($errors === []) {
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

/**
 * @param array<string, mixed> $source
 * @return array<string, string>
 */
function noteDataFromArray(array $source): array
{
    return [
        'title' => trim((string) ($source['title'] ?? '')),
        'author' => trim((string) ($source['author'] ?? '')),
        'category' => trim((string) ($source['category'] ?? '')),
        'mood' => trim((string) ($source['mood'] ?? '')),
        'confession' => trim((string) ($source['confession'] ?? '')),
        'created_at' => trim((string) ($source['created_at'] ?? '')),
        'visibility' => normalizeVisibility($source['visibility'] ?? ''),
    ];
}

/**
 * @return array<string, mixed>
 */
function readPutPayload(): array
{
    $rawBody = file_get_contents('php://input');
    if ($rawBody === false || trim($rawBody) === '') {
        return [];
    }

    $decoded = json_decode($rawBody, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        return $decoded;
    }

    parse_str($rawBody, $parsed);
    return $parsed;
}

function normalizeVisibility(mixed $visibility): string
{
    if ($visibility === true || $visibility === 1 || $visibility === '1' || $visibility === 'yes') {
        return 'public';
    }

    return trim((string) $visibility);
}
