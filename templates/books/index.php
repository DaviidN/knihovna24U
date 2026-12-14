<div class="page-header">
    <div>
        <h1 class="page-header__title">Seznam knih</h1>
        <p class="page-header__meta">
            <span data-book-count><?= e(plural(count($books), 'kniha', 'knihy', 'knih')) ?></span> v katalogu
        </p>
    </div>

    <div class="page-header__actions no-print">
        <label class="search">
            <span class="visually-hidden">Hledat knihu</span>
            <input type="search" class="search__input" placeholder="Hledat podle názvu nebo autora…" data-book-search>
        </label>
        <button type="button" class="btn btn--secondary" data-print>
            🖨️ Vytisknout seznam
        </button>
    </div>
</div>

<p class="print-only print-meta">Vytištěno <?= date('j. n. Y') ?></p>

<?php if ($books === []): ?>
     <div class="empty-state">
        <p>Katalog je zatím prázdný.</p>
        <?php if ($currentUser !== null): ?>
            <a href="/admin/import" class="btn btn--primary">Importovat knihy</a>
        <?php else: ?>
            <p>Přihlaste se do <a href="/admin">administrace</a> a naimportujte knihy ze souboru <code>books.json</code>.</p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="book-table" data-book-table>
            <thead>
                <tr>
                    <th scope="col">
                        <button type="button" class="sort-btn" data-sort="title" aria-sort="ascending">Název</button>
                    </th>
                    <th scope="col">
                        <button type="button" class="sort-btn" data-sort="author">Autor</button>
                    </th>
                    <th scope="col" class="book-table__year">
                        <button type="button" class="sort-btn" data-sort="year" data-type="number">Rok vydání</button>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                    <tr class="book-table__row" data-href="/book/<?= (int) $book['id'] ?>">
                        <td data-label="Název" data-value="<?= e($book['title']) ?>">
                            <a href="/book/<?= (int) $book['id'] ?>" class="book-table__link"><?= e($book['title']) ?></a>
                        </td>
                        <td data-label="Autor" data-value="<?= e($book['author']) ?>"><?= e($book['author']) ?></td>
                        <td data-label="Rok" data-value="<?= (int) $book['year'] ?>" class="book-table__year"><?= (int) $book['year'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p class="empty-state no-print" data-no-results hidden>Žádná kniha neodpovídá hledání.</p>
<?php endif; ?>