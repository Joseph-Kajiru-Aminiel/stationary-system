# JK Developer Stationary

Mfumo wa Laravel wa duka la vifaa vya shule/ofisi. Una website ya umma, kikapu na oda, pamoja na paneli za Admin, Cashier na Stock Keeper.

## Mahitaji

- PHP 8.3+ na Composer
- MySQL 8+ (au SQLite kwa majaribio ya ndani)
- Node.js na npm
- Extensions za PHP: `pdo_mysql`, `mbstring`, `openssl`, `xml`, `curl`, `zip`, `gd` na `fileinfo`

## Usakinishaji wa ndani (Windows/Laragon)

```powershell
cd "C:\Users\JOSEPH KAJIRU\jk developer\stationary"
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Weka taarifa za MySQL ndani ya `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stationary
DB_USERNAME=root
DB_PASSWORD=
QUEUE_CONNECTION=database
```

Kisha endesha:

```powershell
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Fungua `http://127.0.0.1:8000`. `php artisan migrate:fresh --seed` hufuta data yote ya database kabla ya kuijenga upya; itumie kwenye database ya majaribio tu na hakikisha una backup.

## Akaunti za majaribio

Baada ya `php artisan migrate --seed`:

| Jukumu | Barua pepe | Nenosiri la muda |
|---|---|---|
| Admin | `admin@stationary.test` | `Password@123` |
| Cashier | `cashier@stationary.test` | `Password@123` |
| Stock Keeper | `stock@stationary.test` | `Password@123` |

Ingia kupitia `/login`. Akaunti hizi zinahitaji kubadilisha nenosiri mara ya kwanza. Usajili wa umma umezimwa. Admin anaongeza au kusimamisha wafanyakazi kupitia `/admin/users`.

## Taarifa za duka na SMS

1. Ingia kama Admin na fungua **Settings → Taarifa za Duka** (`/admin/settings/store`).
2. Badilisha jina, anwani, simu/WhatsApp na saa za kazi za mfano kwa taarifa sahihi kabla ya kuchapisha tovuti.
3. Kwenye **Notifications na SMS** (`/admin/settings/notifications`), chagua Beem au NextSMS na weka API key. Key huhifadhiwa ikiwa imesimbwa kwa njia fiche na haionyeshwi tena kwenye ukurasa.

Kwa sasa ukurasa huhifadhi mipangilio ya provider na violezo; muunganisho wa kutuma SMS kiotomatiki haujaunganishwa bado. Usitumie SMS notifications kama huduma inayofanya kazi hadi provider integration na queue worker vimeongezwa na kujaribiwa.

## Majaribio na build

```powershell
php artisan test
npm run build
```

## cPanel

1. Chagua PHP 8.3+, tengeneza MySQL database na user mwenye ruhusa.
2. Pakia Laravel app nje ya `public_html`; weka document root ya domain kwenye folda `public`.
3. Jaza `.env` kwa database, `APP_URL`, `APP_KEY`, mail, cache na queue.
4. Kutoka terminal ya cPanel:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

Usitumie `migrate:fresh` kwenye production. Weka SSL, ruhusa za `storage`/`bootstrap/cache`, cron kwa scheduler, na backup ya MySQL kabla ya migration.

## VPS (Nginx)

Sakinisha PHP-FPM 8.3, MySQL, Composer, Node.js na Nginx. Kisha:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

Nginx document root iwe `<project>/public`; weka PHP-FPM, TLS, firewall, supervisor kwa queue workers pale zinapotumika, na backup yenye majaribio ya kurejesha data.

## Upeo uliobaki kabla ya matumizi ya uzalishaji

Menyu na baadhi ya kurasa za ripoti/operesheni bado ni muhtasari au nafasi ya kuunganisha. SMS halisi, 2FA, backup UI, return approvals, stock-take approvals, cash-shift reconciliation, malipo ya gateway, import/export kamili ya Excel/PDF, huduma za printing za kupakia faili na ubadilishaji halisi wa Kiswahili/English vinahitaji kukamilishwa na kupimwa kabla ya kutegemea mfumo kwa shughuli hizo.
