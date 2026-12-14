# Knihovna

Webová aplikace pro správu katalogu knih v PHP 8.3, MySQL 8.4 a Dockeru, bez frameworku.

## Soubory

### Docker a databáze

| Soubor | Popis |
|---|---|
| `docker-compose.yml` | služby `app` (PHP + Apache) a `db` (MySQL), aplikace čeká na připravenou databázi |
| `docker/Dockerfile` | PHP 8.3 s Apache, rozšíření `pdo_mysql`, `mod_rewrite`, DocumentRoot nastavený na `public/` |
| `database/init.sql` | schéma tabulek `users` a `books` a admin účet, spouští se při prvním startu databáze |
| `.env.example` | vzor proměnných prostředí (porty, přístupy k databázi) |

### Data

| Soubor | Popis |
|---|---|
| `data/books.json` | ukázkové knihy pro import (soubor nebyl k zadání přiložen, formát je vlastní) |
| `data/books-invalid.json` | záměrně chybné záznamy pro ověření validace importu |

### Vstupní bod

| Soubor | Popis |
|---|---|
| `public/index.php` | vytvoří objekty aplikace a zaregistruje všechny routy |
| `public/.htaccess` | přesměruje všechny požadavky, které nejsou na existující soubor, do `index.php` |

### Aplikace (`src/`)

| Soubor | Popis |
|---|---|
| `bootstrap.php` | autoloader tříd, session a pomocné funkce (escapování, přesměrování, flash zprávy, CSRF) |
| `Database.php` | jedno sdílené PDO připojení k databázi |
| `Router.php` | přiřazení URL a HTTP metody k metodě controlleru |
| `View.php` | vykreslení šablony do layoutu, sdílená data pro všechny šablony |
| `Auth.php` | přihlášení, odhlášení a ověření přihlášeného uživatele |
| `Controller/BookController.php` | veřejná část: seznam a detail knihy |
| `Controller/AuthController.php` | přihlašovací formulář, přihlášení a odhlášení |
| `Controller/AdminController.php` | administrace: přehled, formulář pro přidání knihy, import |
| `Repository/BookRepository.php` | SQL dotazy nad tabulkou `books`, transakce |
| `Repository/UserRepository.php` | vyhledání uživatele podle jména |
| `Validation/BookValidator.php` | pravidla pro knihu, společná pro formulář i import |
| `Import/BookImporter.php` | načtení JSON, validace záznamů, přeskočení duplicit, uložení v transakci |
| `Import/ImportResult.php` | výsledek importu (přidané, duplicity, chybné záznamy) |

### Šablony (`templates/`)

| Soubor | Popis |
|---|---|
| `layout.php` | společná kostra stránky: hlavička, navigace, flash zprávy, patička |
| `books/index.php` | seznam knih s hledáním, řazením a tlačítkem pro tisk |
| `books/show.php` | detail knihy s anotací a hodnocením |
| `admin/login.php` | přihlašovací formulář |
| `admin/index.php` | rozcestník administrace |
| `admin/book-form.php` | formulář pro přidání knihy |
| `admin/import.php` | import z připraveného nebo nahraného souboru a výsledek importu |
| `errors/404.php` | stránka nenalezena |

### Frontend

| Soubor | Popis |
|---|---|
| `scss/main.scss` | vstupní soubor, spojí všechny části do jednoho CSS |
| `scss/_variables.scss` | barvy, fonty, rozměry a breakpoint |
| `scss/_base.scss` | základní styly stránky |
| `scss/_layout.scss` | kontejner, hlavička, patička, záhlaví stránek |
| `scss/_components.scss` | tlačítka, tabulka knih, detail, hodnocení |
| `scss/_forms.scss` | formuláře, hlášky, administrace, výsledek importu |
| `scss/_print.scss` | tisková verze seznamu |
| `public/assets/css/main.css` | zkompilované CSS (`npm run build`), součástí repozitáře, aby aplikace nevyžadovala Node.js |
| `public/assets/js/app.js` | tisk, klik na řádek, hledání, řazení, validace formuláře, počítadlo znaků |
| `package.json` | kompilace SCSS (`npm run build`, `npm run watch`) |
