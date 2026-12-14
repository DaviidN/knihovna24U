<div class="page-header">
    <div>
        <h1 class="page-header__title">Administrace</h1>
        <p class="page-header__meta"><?= e(plural($bookCount, 'kniha', 'knihy', 'knih')) ?> v katalogu</p>
    </div>
</div>

<div class="admin-grid">
    <a href="/admin/books/new" class="admin-card">
        <span class="admin-card__icon" aria-hidden="true">➕</span>
        <span class="admin-card__title">Přidat knihu</span>
        <span class="admin-card__text">Ručně zadat novou knihu do katalogu.</span>
    </a>
    <a href="/admin/import" class="admin-card">
        <span class="admin-card__icon" aria-hidden="true">📥</span>
        <span class="admin-card__title">Import z JSON</span>
        <span class="admin-card__text">Nahrát knihy ze souboru books.json.</span>
    </a>
</div>