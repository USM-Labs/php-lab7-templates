<?php if ($success): ?>
    <p class="success">Запись успешно сохранена.</p>
<?php endif; ?>

<?php if ($errors !== []): ?>
    <div class="errors">
        <strong>Исправьте ошибки:</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<section>
    <h2>Новое признание</h2>
    <form method="post" action="index.php?view=<?= e($view) ?>">
        <input type="hidden" name="view" value="<?= e($view) ?>">

        <label for="title">Заголовок</label>
        <input id="title" name="title" type="text" minlength="3" maxlength="80" required value="<?= e((string) ($old['title'] ?? '')) ?>">

        <label for="author">Автор</label>
        <input id="author" name="author" type="text" minlength="2" maxlength="60" required value="<?= e((string) ($old['author'] ?? '')) ?>">

        <label for="category">Категория</label>
        <select id="category" name="category" required>
            <?php foreach ($categories as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= ($old['category'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="mood">Настроение</label>
        <select id="mood" name="mood" required>
            <?php foreach ($moods as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= ($old['mood'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="confession">Текст признания</label>
        <textarea id="confession" name="confession" minlength="10" maxlength="1000" required><?= e((string) ($old['confession'] ?? '')) ?></textarea>

        <label for="created_at">Дата создания</label>
        <input id="created_at" name="created_at" type="date" required value="<?= e((string) ($old['created_at'] ?? '')) ?>">

        <label class="checkbox">
            <input type="checkbox" name="visibility" value="public" <?= ($old['visibility'] ?? '') === 'public' ? 'checked' : '' ?>>
            Можно показывать публично
        </label>

        <button type="submit">Сохранить</button>
    </form>
</section>
