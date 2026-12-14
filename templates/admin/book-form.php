<?php
$value = fn (string $name): string => e($old[$name] ?? '');
$error = fn (string $name): string => e($errors[$name] ?? '');
$invalid = fn (string $name): string => isset($errors[$name]) ? 'aria-invalid="true"' : '';
$rating = (string) ($old['rating'] ?? '');
?>
<a href="/admin" class="back-link">← Zpět do administrace</a>

<div class="form-card">
    <h1 class="form-card__title">Přidat knihu</h1>
    <p class="form-card__intro">Pole označená <span class="required" aria-hidden="true">*</span> jsou povinná.</p>

    <?php if (isset($errors['form'])): ?>
        <div class="alert alert--error" role="alert"><?= e($errors['form']) ?></div>
    <?php elseif ($errors !== []): ?>
        <div class="alert alert--error" role="alert">Formulář obsahuje chyby, opravte prosím zvýrazněná pole.</div>
    <?php endif; ?>

    <form method="post" action="/admin/books" class="form" novalidate data-validate>
        <?= csrf_field() ?>

        <div class="form__field">
            <label for="title" class="form__label">Název <span class="required" aria-hidden="true">*</span></label>
            <input type="text" id="title" name="title" class="form__input" value="<?= $value('title') ?>"
                   required maxlength="255" data-label="Název" aria-describedby="title-error" <?= $invalid('title') ?>>
            <p class="form__error" id="title-error" data-error-for="title"><?= $error('title') ?></p>
        </div>

        <div class="form__field">
            <label for="author" class="form__label">Autor <span class="required" aria-hidden="true">*</span></label>
            <input type="text" id="author" name="author" class="form__input" value="<?= $value('author') ?>"
                   required maxlength="255" data-label="Autor" aria-describedby="author-error" <?= $invalid('author') ?>>
            <p class="form__error" id="author-error" data-error-for="author"><?= $error('author') ?></p>
        </div>

        <div class="form__row">
            <div class="form__field">
                <label for="year" class="form__label">Rok vydání <span class="required" aria-hidden="true">*</span></label>
                <input type="number" id="year" name="year" class="form__input" value="<?= $value('year') ?>"
                       required min="1" max="<?= $yearMax ?>" step="1" inputmode="numeric"
                       data-label="Rok vydání" aria-describedby="year-error" <?= $invalid('year') ?>>
                <p class="form__error" id="year-error" data-error-for="year"><?= $error('year') ?></p>
            </div>

            <div class="form__field">
                <label for="rating" class="form__label">Hodnocení</label>
                <select id="rating" name="rating" class="form__input" aria-describedby="rating-error" <?= $invalid('rating') ?>>
                    <option value="">Bez hodnocení</option>
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <option value="<?= $i ?>" <?= $rating === (string) $i ? 'selected' : '' ?>>
                            <?= str_repeat('★', $i) . str_repeat('☆', 5 - $i) ?> (<?= $i ?>/5)
                        </option>
                    <?php endfor; ?>
                </select>
                <p class="form__error" id="rating-error" data-error-for="rating"><?= $error('rating') ?></p>
            </div>
        </div>

        <div class="form__field">
            <label for="annotation" class="form__label">Anotace</label>
            <textarea id="annotation" name="annotation" class="form__input form__textarea" rows="6"
                      maxlength="5000" data-label="Anotace" data-char-counter
                      aria-describedby="annotation-hint annotation-error" <?= $invalid('annotation') ?>><?= $value('annotation') ?></textarea>
            <p class="form__hint" id="annotation-hint"><span data-char-count>0</span> / 5000 znaků</p>
            <p class="form__error" id="annotation-error" data-error-for="annotation"><?= $error('annotation') ?></p>
        </div>

        <div class="form__actions">
            <button type="submit" class="btn btn--primary">Uložit knihu</button>
            <a href="/admin" class="btn btn--secondary">Zrušit</a>
        </div>
    </form>
</div>