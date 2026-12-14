<?php
$rating = $book['rating'] !== null ? (int) $book['rating'] : null;
?>
<a href="/" class="back-link no-print">← Zpět na seznam</a>

<article class="book-detail">
    <header class="book-detail__header">
        <h1 class="book-detail__title"><?= e($book['title']) ?></h1>
        <p class="book-detail__author"><?= e($book['author']) ?></p>
    </header>

    <dl class="book-detail__facts">
        <div class="fact">
            <dt class="fact__label">Rok vydání</dt>
            <dd class="fact__value"><?= (int) $book['year'] ?></dd>
        </div>
        <div class="fact">
            <dt class="fact__label">Hodnocení</dt>
            <dd class="fact__value">
                <?php if ($rating === null): ?>
                    <span class="muted">Zatím nehodnoceno</span>
                <?php else: ?>
                    <span class="rating" role="img" aria-label="Hodnocení <?= $rating ?> z 5">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="rating__star<?= $i <= $rating ? ' rating__star--filled' : '' ?>" aria-hidden="true">★</span>
                        <?php endfor; ?>
                    </span>
                    <span class="rating__text"><?= $rating ?>/5</span>
                <?php endif; ?>
            </dd>
        </div>
    </dl>

    <section class="book-detail__annotation">
        <h2 class="section-title">Anotace</h2>
        <?php if (!empty($book['annotation'])): ?>
            <p><?= nl2br(e($book['annotation'])) ?></p>
        <?php else: ?>
            <p class="muted">Anotace není k dispozici.</p>
        <?php endif; ?>
    </section>
</article>