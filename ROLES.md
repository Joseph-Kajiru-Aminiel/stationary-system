# Majukumu na Matumizi ya Paneli

## Kuingia

Wafanyakazi wote hutumia ukurasa mmoja wa kuingia: `/login`. Usajili wa umma umezimwa; Admin pekee ndiye anayeongeza akaunti za wafanyakazi. Baada ya kuingia, mfumo huelekeza:

- Admin: `/admin/dashboard`
- Cashier: `/cashier/dashboard`
- Stock Keeper: `/stock/dashboard`

Akaunti mpya huanza na nenosiri la muda na lazima libadilishwe mara ya kwanza.

## Majukumu

### Admin

Anasimamia afya ya biashara na ana ruhusa zote:

- Dashboard na ripoti za biashara.
- POS, mauzo yote, wateja/madeni na oda.
- Bidhaa, bei za kununua na kuuza, stoo, manunuzi na suppliers.
- Printing, matumizi, notifications, watumiaji, Settings na Audit Log.
- Anaweza kubadilisha bei, kurekebisha stoo kwa sababu, na kusimamia akaunti za wafanyakazi.

### Cashier

Anahudumia wateja na mauzo ya zamu yake:

- POS na risiti, malipo, mauzo yake, wateja/madeni.
- Utafutaji wa bei, oda za mtandaoni, kazi za printing na kufunga zamu.
- Haoni `buy_price`, ripoti za faida, stoo, Settings za duka au usimamizi wa wafanyakazi.
- Punguzo lake linawekewa kikomo na Admin kupitia **Mauzo na Malipo**.

### Stock Keeper

Anasimamia bidhaa na upatikanaji wa stoo:

- Bidhaa, stoo, kupokea bidhaa, Stock Take, suppliers/manunuzi, ripoti za stoo na barcode.
- Anaweza kuona bei ya kununua, lakini hawezi kubadilisha bei ya kuuza.
- Mabadiliko ya stoo hufanywa kupitia ukurasa wa Stoo na yanahitaji sababu; kubadilisha kiasi cha stoo kupitia fomu ya bidhaa hakuruhusiwi.
- Anaweza kusoma mipangilio ya stoo kwenye `/stock/settings`; hawezi kuihariri.
- Hana ruhusa ya POS, madeni ya wateja au ripoti za fedha.

## Settings: mmiliki wa kila ukurasa

| Ukurasa | Mmiliki | Kazi |
|---|---|---|
| Profile Yangu | Admin, Cashier na Stock Keeper | Taarifa na nenosiri la akaunti |
| Taarifa za Duka | Admin | Jina, anuani, simu, saa za kazi na risiti |
| Mauzo na Malipo | Admin | Punguzo, deni, VAT na muundo wa risiti |
| Stoo (Mipangilio) | Admin kuhariri; Stock Keeper kusoma | Tahadhari, vipimo na siku za bidhaa zisizouzika |
| Notifications na SMS | Admin | Provider, API key na violezo |
| Watumiaji | Admin | Kuongeza na kusimamisha akaunti |
| Majukumu na Ruhusa | Admin | Maelezo ya majukumu ya mfumo |
| Backup na Usalama | Admin | Mipangilio ya muda wa session na kuingia |

Cashier na Stock Keeper hawawezi kufungua Settings za duka hata wakijaribu URL moja kwa moja.

## Kuongeza au kusimamisha mfanyakazi

1. Ingia kama Admin na fungua **Watumiaji** (`/admin/users`).
2. Jaza jina, barua pepe, simu na jukumu; mfumo hutengeneza nenosiri la muda.
3. Mpe mfanyakazi nenosiri linaloonyeshwa mara moja. Atalazimika kuweka nenosiri jipya anapoingia.
4. Ili kumzuia mfanyakazi, tumia kitufe cha **Simamisha** kwenye orodha. Akaunti inabaki kwenye historia na haiwezi kuingia.
5. Tumia **Wezesha** kurejesha akaunti. Admin hawezi kujizima akaunti yake mwenyewe.

## Taarifa za utekelezaji

Menyu na vizuizi vya route vinatumia roles/permissions; kuficha kiungo pekee hakutumiki kama ulinzi. SMS ya moja kwa moja, uthibitishaji wa 2FA, backup ya database, idhini ya returns/stock-take na baadhi ya ripoti/operesheni bado zinahitaji kuunganishwa kabla ya kutegemea vipengele hivyo kwa kazi za uzalishaji.
