<section>
    <h2>Сохраненные записи</h2>
    <p class="sort">
        Сортировка:
        <a href="?view=<?= e($view) ?>&sort=created_at">по дате</a>
        <a href="?view=<?= e($view) ?>&sort=category">по категории</a>
        <a href="?view=<?= e($view) ?>&sort=author">по автору</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Дата</th>
                <th>Заголовок</th>
                <th>Автор</th>
                <th>Категория</th>
                <th>Настроение</th>
                <th>Публичность</th>
                <th>Текст</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($notes as $note): ?>
                <tr>
                    <td><?= e($note['created_at']) ?></td>
                    <td><?= e($note['title']) ?></td>
                    <td><?= e($note['author']) ?></td>
                    <td><?= e(categoryLabel($note['category'])) ?></td>
                    <td><?= e(moodIcon($note['mood']) . ' ' . moodLabel($note['mood'])) ?></td>
                    <td><?= e($note['visibility']) ?></td>
                    <td><?= nl2br(e($note['confession'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
