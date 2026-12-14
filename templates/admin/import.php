<a href="/admin" class="back-link">← Zpět do administrace</a>

<div class="page-header">
    <div>
        <h1 class="page-header__title">Import knih</h1>
        <p class="page-header__meta">Knihy se načtou ze souboru JSON. Duplicity a chybné záznamy se přeskočí.</p>
    </div>
</div>

<?php if ($error !== null): ?>
    <div class="alert alert--error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($report !== null): ?>
    <section class="import-report" aria-labelledby="report-title">
        <h2 class="section-title" id="report-title">Výsledek importu ze souboru <?= e($report['source']) ?></h2>

        <div class="stats">
            <div class="stat stat--success">
                <span class="stat__value"><?= (int) $report['imported'] ?></span>
                <span class="stat__label">přidáno</span>
            </div>
            <div class="stat">
                <span class="stat__value"><?= (int) $report['duplicates'] ?></span>
                <span class="stat__label">přeskočené duplicity</span>
            </div>
            <div class="stat<?= $report['invalid'] !== [] ? ' stat--error' : '' ?>">
                <span class="stat__value"><?= count($report['invalid']) ?></span>
                <span class="stat__label">chybné záznamy</span>
            </div>
        </div>

        <?php if ($report['invalid'] !== []): ?>
            <div class="table-wrap">
                <table class="book-table">
                    <thead>
                        <tr>
                            <th scope="col">Záznam</th>
                            <th scope="col">Název</th>
                            <th scope="col">Důvod</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($report['invalid'] as $item): ?>
                            <tr>
                                <td data-label="Záznam">#<?= (int) $item['row'] ?></td>
                                <td data-label="Název"><?= $item['title'] !== '' ? e($item['title']) : '<span class="muted">bez názvu</span>' ?></td>
                                <td data-label="Důvod"><?= e(implode(' ', $item['errors'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <p><a href="/">Zobrazit seznam knih →</a></p>
    </section>
<?php endif; ?>

<div class="admin-grid">
    <form method="post" action="/admin/import" class="form-card import-option">
        <?= csrf_field() ?>
        <input type="hidden" name="source" value="default">
        <h2 class="section-title">Připravený soubor</h2>
        <p class="muted">Načte knihy ze souboru <code><?= e($importFileName) ?></code>, který je součástí projektu.</p>
        <button type="submit" class="btn btn--primary">Importovat <?= e($importFileName) ?></button>
    </form>

    <form method="post" action="/admin/import" enctype="multipart/form-data" class="form-card import-option">
        <?= csrf_field() ?>
        <input type="hidden" name="source" value="upload">
        <h2 class="section-title">Vlastní soubor</h2>
        <div class="form__field">
            <label for="file" class="form__label">Soubor JSON (max. 1 MB)</label>
            <input type="file" id="file" name="file" class="form__input" accept=".json,application/json" required>
        </div>
        <button type="submit" class="btn btn--secondary">Nahrát a importovat</button>
    </form>
</div>

<details class="format-help">
    <summary>Jaký formát má soubor mít?</summary>
    <p>Pole objektů. Povinné jsou <code>title</code>, <code>author</code> a <code>year</code>, nepovinné <code>annotation</code> a <code>rating</code> (1–5).</p>
<pre><code>[
  {
    "title": "Krakatit",
    "author": "Karel Čapek",
    "year": 1924,
    "annotation": "Román o vynálezci silné výbušniny.",
    "rating": 4
  }
]</code></pre>
</details>