# SmartRecipe Hub

Nicolas Stroška

5ZYI33

## Stručný opis projektu
Pripravovaná webová aplikácia SmartRecipe Hub rieši problém neefektívneho plánovania stravovania, vyhadzovania potravín a zdĺhavého vymýšľania denného jedálnička. Aplikácia umožňuje používateľom jednoducho spravovať recepty, organizovať si týždenný jedálniček a automaticky generovať nákupné zoznamy na základe vybraných jedál.

## Role v projekte
Neregistrovaný používateľ (Guest):
Má prístup k verejnej časti aplikácie. Môže si prezerať katalóg receptov, vyžadovať detaily jedál a filtrovať recepty podľa kategórií či ingrediencií. Nemá právo upravovať obsah ani plánovať jedlá.

Registrovaný používateľ (User):
Zodpovedá za svoj vlastný profil a ním vytvorený obsah. Má právo vytvárať, upravovať a mazať vlastné recepty (vrátane nahrávania fotografií), plánovať si osobný týždenný jedálniček a generovať nákupný zoznam.

Správca (Admin):
Dohliada na chod celého systému a nezávadnosť obsahu. Má neobmedzené práva na správu všetkých receptov, kategórií, ingrediencií a používateľských účtov.

## Prípady použitia podľa rolí
Guest:
- Návštevník vyhľadá recept podľa názvu alebo ingrediencií
- Návštevník si zobrazí detail receptu (s ingredienciami, postupom a nutričnými hodnotami)
- Návštevník sa zaregistruje alebo prihlási do systému

User:
- Používateľ si vytvorí nový recept a nahrá k nemu sprievodnú fotografiu
- Používateľ si upraví alebo vymaže svoj existujúci recept
- Používateľ si pridá recept do svojho týždenného plánovača na konkrétny deň a chod (raňajky, obed, večera)
- Používateľ si odoberie jedlo z plánovača
- Používateľ si vygeneruje nákupný zoznam na základe naplánovaných jedál

Admin:
- Správca vytvorí, upraví alebo vymaže kategóriu receptov (napr. Raňajky, Dezert, Fit)
- Správca spravuje globálny zoznam ingrediencií a ich merateľných jednotiek
- Správca upraví alebo odstráni nevhodný recept ktoréhokoľvek používateľa
- Správca spravuje používateľské účty a ich roly

## Plánované entity
Používateľ (users):
- Účel: Reprezentuje registrované osoby v systéme.
- Atribúty: id, username, email, password, role, created_at

Recept (recipes):
- Účel: Ukladá základné informácie o konkrétnom recepte.
- Atribúty: id, user_id, category_id, title, description, instructions,prep_time_min, image_path, created_at

Ingrediencia (ingredients):
- Účel: Katalóg jednotlivých potravín a surovín.
- Atribúty: id, name, unit (g, ml, ks), calories_per_unit

Ingrediencia receptu (recipe_ingredients):
- Účel: Spájacia entita určujúca, koľko z danej ingrediencie ide do konkrétneho receptu.
- Atribúty: recipe_id, ingredient_id, amount

Kategória (categories):
- Účel: Zaraďovanie receptov do prehľadných skupín.
- Atribúty: id, name

Plánovač jedál (meal_plans):
- Účel: Ukladá naplánované recepty pre daného používateľa v konkrétny deň a čas
- Atribúty: id, user_id, recipe_id, day_of_week, meal_type (raňajky, obed, večera)

## Vzťahy medzi entitami
Používateľ – Recept (1:N): Jeden používateľ môže vytvoriť viacero receptov, každý recept patrí práve jednému autorovi

Kategória – Recept (1:N): Jedna kategória obsahuje viacero receptov, každý recept patrí do jednej kategórie

Recept – Ingrediencia (M:N): Recept obsahuje viacero ingrediencií a ingrediencia sa môže nachádzať vo viacerých receptoch (dekomponované pomocou asociačnej tabuľky recipe_ingredients)

Používateľ – Plánovač jedál (1:N): Používateľ má priradených viacero záznamov v týždennom plánovači

Recept – Plánovač jedál (1:N): Jeden recept môže byť v plánovači zaradený viackrát (v rôznych dňoch či u rôznych používateľov)

## Hlavné stránky aplikácie
Domovská stránka a katalóg receptov (/recipes):
Prehľadný zoznam/mriežka receptov s vy vyhľadávaním, dynamickým filtrovaním podľa kategórií a časového limitu.

Detail receptu (/recipe/detail):
Zobrazenie kompletnej fotografie receptu, zoznamu ingrediencií s vypočítanými kalóriami, postupu varenia a tlačidla na rýchle pridanie do týždenného plánu.

Moje recepty a Pridanie/Úprava receptu (/recipe/create, /recipe/edit):
Formulár na vkladanie a úpravu receptu s dynamickým pridávaním ingrediencií (AJAX) a uploadom obrázka.

Týždenný plánovač jedálnička (/meal-planner):
Interaktívna tabuľka/mriežka dní v týždni (Pondelok až Nedeľa) rozdelená na raňajky, obedy a večere.

Nákupný zoznam (/shopping-list):
Stránka s vygenerovaným zhrnutím všetkých potrebných surovín na základe zvolených jedál v týždennom plánovači.

Administračná zóna (/admin/categories):
Správa kategórií a globálnych ingrediencií určená výhradne pre administrátora.

## Rozdelenie funkcionality
Základná funkcionalita:
- Registrácia a prihlasovanie používateľov s overovaním rolí (ADMIN, USER)
- Plný CRUD nad entitou Recepty (vytvorenie, zobrazenie, úprava, zmazanie)
- Nahratie a správa obsluhového obrázka k receptu na servery
- Dynamické pridávanie/odoberanie ingrediencií vo formulári
- Týždenný plánovač jedál pre prihláseného používateľa
- Responzívny dizajn pre mobilné aj desktopové zariadenia

Rozširujúca funkcionalita:
- Automatické vygenerovanie a export nákupného zoznamu (napr. do PDF alebo TXT)
- Napojenie na externé API pre automatické doťahovanie nutričných hodnôt surovín
- Úprava množstva ingrediencií priamo v tabuľke bez opätovného načítania stránky
- Pokročilá klientska validácia formulárov využívajúca JavaScript framework

## Spustenie
1. V priečinku `MojeVaiicko/docker` spusti `docker compose up -d`.
2. Databáza sa naplní z dumpu `MojeVaiicko/docker/sql/vaiicko_db_dump.sql`. Skript sa spúšťa len pri prvom vytvorení
   databázy – ak už kontajner existoval, treba ho vytvoriť nanovo: `docker compose down -v` a znova `docker compose up -d`.
3. Aplikácia beží na [http://localhost/](http://localhost/), Adminer na [http://localhost:8080/](http://localhost:8080/).

## Testovacie účty

Všetky heslá sú len testovacie. V databáze sú uložené výhradne ako bcrypt hash (`password_hash()` / `password_verify()`).

| Prihlasovacie meno | Heslo              | Rola                             | Na čo sa hodí pri testovaní |
|--------------------|--------------------|----------------------------------|-----------------------------|
| `admin`            | `admin123`         | Administrátor (`admin`)          | Stránka Správa, úprava a mazanie ľubovoľného receptu a hodnotenia, zmena rolí a mazanie používateľov |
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
| Správa (`?c=admin`) – používatelia, roly, všetky recepty | – | – | ✔ |

## AJAX volania
- **Obľúbené** – srdiečko na karte a tlačidlo „Uložiť recept“ (`favorite.toggle`, JSON odpoveď).
- **Filtrovanie, vyhľadávanie a stránkovanie receptov** – Recepty, Obľúbené a Moje recepty sa načítavajú bez
  obnovenia stránky, adresa sa aktualizuje cez History API (funguje aj tlačidlo Späť).
- **Môj plán** – pridanie a odstránenie jedla (`plan.add`, `plan.remove`) a následné načítanie prepočítaného
  plánu a nákupného zoznamu.
- **Registrácia** – priebežná kontrola, či je používateľské meno voľné (`auth.checkUsername`).

## Obrazovky
- **Recepty** (`?c=recipe`) – vyhľadávanie, filtre (kategória, stravovanie, čas), triedenie, stránkovanie, obľúbené (AJAX).
- **Detail receptu** (`?c=recipe&a=show&id=1`) – prepočet porcií, nutričné hodnoty, postup, pridanie do plánu, tlač a zdieľanie.
- **Môj plán** (`?c=plan`) – týždeň × raňajky / obed / večera, počet osôb, automatický nákupný zoznam (zlúčené suroviny, export do TXT, tlač).
- **Obľúbené** (`?c=favorite`) – rovnaký zoznam ako Recepty, len uložené recepty.
- **Moje recepty** (`?c=recipe&a=mine`) – vlastné recepty s úpravou a mazaním; formulár s dynamickými ingredienciami, krokmi a fotkou.
- **Hodnotenia** (`?c=review`) – zoznam hodnotení, pridanie / úprava / zmazanie vlastného hodnotenia.
- **Správa** (`?c=admin`) – len pre administrátora: prehľad používateľov a ich rolí, všetky recepty.
- **Prihlásenie / Registrácia** (`?c=auth&a=login`, `?c=auth&a=register`).
