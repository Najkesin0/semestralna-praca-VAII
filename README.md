# SmartRecipe Hub

Nicolas Stroška

5ZYI33

## Stručný opis projektu
Webová aplikácia SmartRecipe Hub rieši problém neefektívneho plánovania stravovania, vyhadzovania potravín a zdĺhavého vymýšľania denného jedálnička. Aplikácia umožňuje používateľom jednoducho spravovať recepty, organizovať si týždenný jedálniček a automaticky generovať nákupné zoznamy na základe vybraných jedál.

## Role v projekte
Neregistrovaný používateľ (Guest):
Má prístup k verejnej časti aplikácie. Môže si prezerať katalóg receptov, zobraziť detail jedla, filtrovať recepty podľa kategórie, stravovania a času a vyhľadávať podľa názvu či ingrediencie. Vidí aj hodnotenia receptov. Nemá právo upravovať obsah ani plánovať jedlá.

Registrovaný používateľ (User):
Zodpovedá za svoj vlastný profil a ním vytvorený obsah. Má právo vytvárať, upravovať a mazať vlastné recepty (vrátane nahrávania fotografií), ukladať si obľúbené recepty, plánovať si osobný týždenný jedálniček s automatickým nákupným zoznamom a hodnotiť recepty.

Správca (Admin):
Dohliada na chod celého systému a nezávadnosť obsahu. Má práva na správu všetkých receptov a hodnotení, kategórií receptov a používateľských účtov (vrátane ich rolí).

## Prípady použitia podľa rolí
Guest:
- Návštevník vyhľadá recept podľa názvu alebo ingrediencie a filtruje podľa kategórie, stravovania a času prípravy
- Návštevník si zobrazí detail receptu (ingrediencie s prepočtom porcií, postup, nutričné hodnoty, hodnotenia)
- Návštevník sa zaregistruje alebo prihlási do systému

User:
- Používateľ vytvorí nový recept s ingredienciami, krokmi postupu a fotografiou
- Používateľ upraví alebo vymaže svoj existujúci recept (stránka Moje recepty)
- Používateľ si uloží recept medzi obľúbené a odoberie ho z nich
- Používateľ si pridá recept do týždenného plánu na konkrétny deň a jedlo (raňajky, obed, večera) a odoberie ho z neho
- Používateľ si zobrazí nákupný zoznam vygenerovaný z naplánovaných jedál, odškrtá položky, exportuje ho do TXT alebo vytlačí
- Používateľ ohodnotí recept (1 – 5 hviezdičiek a komentár) a svoje hodnotenie upraví alebo zmaže

Admin:
- Správca vytvorí, premenuje alebo vymaže kategóriu receptov (vymazať sa dá len kategória bez receptov)
- Správca upraví alebo odstráni recept či hodnotenie ktoréhokoľvek používateľa
- Správca mení roly používateľov a maže používateľské účty

## Entity (databáza)
Používateľ (users):
- Účel: Registrované osoby v systéme.
- Atribúty: id, username, name, password_hash, role (user / admin), plan_servings, created_at

Kategória (categories):
- Účel: Zaraďovanie receptov do skupín (Raňajky, Obed, …), spravuje ju administrátor.
- Atribúty: id, name, position, created_at

Recept (recipes):
- Účel: Základné informácie o recepte.
- Atribúty: id, user_id, category_id, title, summary, description, image, prep_time, cook_time, difficulty, servings,
  calories, protein, carbs, fat, is_vegetarian, is_vegan, is_gluten_free, is_lactose_free, tip, created_at

Ingrediencia receptu (ingredients):
- Účel: Suroviny konkrétneho receptu s množstvom a sekciou v nákupnom zozname.
- Atribúty: id, recipe_id, position, amount, unit, name, shop_category

Krok postupu (steps):
- Účel: Jednotlivé kroky prípravy receptu.
- Atribúty: id, recipe_id, position, title, description

Hodnotenie (reviews):
- Účel: Hodnotenie receptu používateľom.
- Atribúty: id, recipe_id, user_id, author (len pri hodnotení bez účtu), rating, comment, created_at

Plán jedál (meal_plans):
- Účel: Recept naplánovaný používateľom na konkrétny deň a jedlo.
- Atribúty: id, user_id, recipe_id, plan_date, meal_type (ranajky / obed / vecera), servings, created_at

Obľúbené (favorites) – asociačná tabuľka M:N:
- Atribúty: id, user_id, recipe_id, created_at

## Vzťahy medzi entitami
Používateľ – Recept (1:N): Používateľ môže vytvoriť viac receptov, každý recept má práve jedného autora.

Kategória – Recept (1:N): Kategória obsahuje viac receptov, každý recept patrí do jednej kategórie (cudzí kľúč s ON DELETE RESTRICT).

Recept – Ingrediencia receptu (1:N) a Recept – Krok postupu (1:N): Ingrediencie a kroky patria vždy jednému receptu a mažú sa spolu s ním.

Recept – Hodnotenie (1:N) a Používateľ – Hodnotenie (1:N): Každý používateľ môže recept hodnotiť najviac raz.

Používateľ – Recept cez Obľúbené (M:N): Používateľ má viac obľúbených receptov, recept môže byť obľúbený u viacerých používateľov.

Používateľ – Plán jedál (1:N) a Recept – Plán jedál (1:N): Recept môže byť v pláne viackrát (rôzne dni, rôzni používatelia).

## Hlavné stránky aplikácie
Recepty (`?c=recipe`):
Mriežka receptov s vyhľadávaním, filtrami (kategória, stravovanie, čas), triedením a stránkovaním – všetko cez AJAX bez obnovenia stránky.

Detail receptu (`?c=recipe&a=show&id=…`):
Fotografia, ingrediencie s prepočtom podľa počtu porcií, nutričné hodnoty, postup, tip proti plytvaniu, pridanie do plánu a do obľúbených.

Moje recepty a Pridanie / úprava receptu (`?c=recipe&a=mine`, `?c=recipe&a=create`, `?c=recipe&a=edit`):
Vlastné recepty s úpravou a mazaním; formulár s dynamickým pridávaním ingrediencií a krokov a s nahratím fotografie.

Obľúbené (`?c=favorite`):
Uložené recepty s rovnakými filtrami ako stránka Recepty.

Môj plán (`?c=plan`):
Týždenná mriežka (pondelok – nedeľa × raňajky, obed, večera), počet osôb a automaticky generovaný nákupný zoznam (zlúčené suroviny, prepočet porcií, odškrtávanie, export do TXT, tlač).

Hodnotenia (`?c=review`):
Zoznam hodnotení receptu alebo všetkých hodnotení, pridanie, úprava a zmazanie vlastného hodnotenia.

Správa (`?c=admin`):
Len pre administrátora – používatelia a ich roly, kategórie receptov (premenovanie priamo v tabuľke cez AJAX), všetky recepty.

## Rozdelenie funkcionality
Implementovaná funkcionalita:
- Registrácia a prihlasovanie používateľov s rolami (admin, user) a autorizáciou na strane servera
- Plný CRUD nad receptami (vrátane ingrediencií a krokov), hodnoteniami a kategóriami
- Nahratie a správa fotografie receptu na serveri (kontrola typu a veľkosti, výmena, zmazanie)
- Dynamické pridávanie / odoberanie ingrediencií a krokov vo formulári
- Obľúbené recepty a týždenný plánovač jedál s nákupným zoznamom (export do TXT, tlač)
- Úprava množstva ingrediencií podľa počtu porcií priamo na stránke bez opätovného načítania
- AJAX: obľúbené, filtrovanie a stránkovanie, plán jedál, kontrola voľného mena, úprava kategórie v tabuľke
- Kontrola vstupov na strane servera aj klienta (vlastný validátor `public/js/validation.js`), ochrana CSRF
- Responzívny dizajn pre mobilné aj desktopové zariadenia

Možné rozšírenia do budúcnosti:
- Globálny katalóg ingrediencií s nutričnými hodnotami na jednotku a automatický výpočet kalórií receptu
- Napojenie na externé API pre doťahovanie nutričných hodnôt surovín
- Export nákupného zoznamu do PDF

## Spustenie
1. V priečinku `MojeVaiicko/docker` spusti `docker compose up -d`.
2. Databáza sa naplní z dumpu `MojeVaiicko/docker/sql/vaiicko_db_dump.sql`. Skript sa spúšťa len pri prvom vytvorení
   databázy – ak už kontajner existoval, treba ho vytvoriť nanovo: `docker compose down -v` a znova `docker compose up -d`.
3. Aplikácia beží na [http://localhost/](http://localhost/), Adminer na [http://localhost:8080/](http://localhost:8080/).

## Testovacie účty

Všetky heslá sú len testovacie. V databáze sú uložené výhradne ako bcrypt hash (`password_hash()` / `password_verify()`).

| Prihlasovacie meno | Heslo              | Rola                             | Na čo sa hodí pri testovaní |
|--------------------|--------------------|----------------------------------|-----------------------------|
| `admin`            | `admin123`         | Administrátor (`admin`)          | Stránka Správa, kategórie receptov, úprava a mazanie ľubovoľného receptu a hodnotenia, zmena rolí a mazanie používateľov |
| `martina`          | `martina123`       | Registrovaný používateľ (`user`) | Má 2 vlastné recepty, 5 obľúbených, naplánovaný týždeň 7. – 13. 12. 2026 a 2 vlastné hodnotenia |
| `jakub`            | `jakub123`         | Registrovaný používateľ (`user`) | Druhý bežný používateľ – overenie, že nemôže meniť Martinine recepty a hodnotenia |
| `smartrecipe`      | `smartrecipe-team` | Registrovaný používateľ (`user`) | Autor ukážkových receptov („Od tímu SmartRecipe“) |

Neprihlásený návštevník (rola *Hosť*) nepotrebuje účet. Nový účet s rolou `user` sa dá vytvoriť cez **Registráciu** (`?c=auth&a=register`).

## Autentifikácia a autorizácia

- Prihlasovanie využíva mechanizmus frameworku Vaííčko: `App\Auth\DbAuthenticator` rozširuje `SessionAuthenticator`
  a overuje meno a heslo voči tabuľke `users` (nastavené v `App\Configuration::AUTH_CLASS`). Po prihlásení sa
  vygeneruje nové ID session. Odhlásenie je v menu používateľa vpravo hore.
- Oprávnenia kontroluje každý kontrolér v metóde `authorize()` **na serveri pri každej požiadavke**, takže platia aj pri
  priamom zadaní URL. Neprihláseného framework presmeruje na prihlásenie (po prihlásení sa vráti na pôvodnú stránku),
  prihlásený používateľ bez oprávnenia dostane chybu **403**.
- Operácie, ktoré menia dáta (uloženie, mazanie, obľúbené, plán, zmena roly, odhlásenie), sú povolené len metódou POST.
- Rola sa overuje v databáze, takže odobratie práv administrátorom platí okamžite.
- Všetky POST formuláre obsahujú **CSRF token** (`App\Core\Csrf`), ktorý `AppController::authorize()` overí pri každej
  POST požiadavke. Formulár podvrhnutý z cudzej stránky skončí chybou 403.
- Vstupy sa kontrolujú **na serveri** (kontroléry) aj **na klientovi** (`public/js/validation.js` – pravidlá
  z HTML atribútov `required`, `minlength`, `min`/`max`, `pattern` …, rovnaké ako na serveri).
- Dotazy do DB idú výhradne cez prepared statements (ochrana pred SQL injection), výstupy sa escapujú cez `e()`.

| Časť / operácia | Hosť | Používateľ (`user`) | Administrátor (`admin`) |
|---|:-:|:-:|:-:|
| Recepty, detail receptu, zoznam hodnotení | ✔ | ✔ | ✔ |
| Prihlásenie, registrácia | ✔ | – | – |
| Môj plán, Obľúbené (každý vidí a mení len svoje) | – | ✔ | ✔ |
| Moje recepty, pridanie receptu | – | ✔ | ✔ |
| Úprava / zmazanie receptu | – | len vlastného | ✔ všetkých |
| Pridanie hodnotenia (raz na recept, autor = prihlásený účet) | – | ✔ | ✔ |
| Úprava / zmazanie hodnotenia | – | len vlastného | ✔ všetkých |
| Správa (`?c=admin`) – používatelia, roly, kategórie, všetky recepty | – | – | ✔ |

## AJAX volania
- **Obľúbené** – srdiečko na karte a tlačidlo „Uložiť recept“ (`favorite.toggle`, JSON odpoveď).
- **Filtrovanie, vyhľadávanie a stránkovanie receptov** – Recepty, Obľúbené a Moje recepty sa načítavajú bez
  obnovenia stránky, adresa sa aktualizuje cez History API (funguje aj tlačidlo Späť).
- **Môj plán** – pridanie a odstránenie jedla (`plan.add`, `plan.remove`) a následné načítanie prepočítaného
  plánu a nákupného zoznamu.
- **Registrácia** – priebežná kontrola, či je používateľské meno voľné (`auth.checkUsername`).
- **Správa kategórií** – premenovanie kategórie priamo v tabuľke (`admin.categorySave`, in-place editing).
