# Ukaguzi wa Homepage, Menyu na Ruhusa

Ukaguzi huu unaonyesha hali ya code ilivyokuwa kabla ya maboresho ya ombi hili.

## 1. Homepage

### Muundo na mpangilio
- Hero ina ujumbe unaoeleweka, lakini inatumia nafasi kubwa ya wima na kadi nne za emoji badala ya picha za bidhaa; kwenye simu inasukuma bidhaa chini ya folda ya kwanza.
- Kategoria zinaonekana, lakini sehemu za Offers za Wiki na Zinazouzwa Zaidi zimeunganishwa kwenye kichwa kimoja. Hakuna bei ya zamani/punguzo linaloonekana.
- Bidhaa zinazoonyeshwa ni chache na baadhi zina picha ya kisanduku cha mfano; hakuna sehemu tofauti ya ushahidi wa ubora, jinsi ya kuagiza, maoni, FAQ, wala mahali/saa za kazi.
- CTA ya hero inaelekeza kwenye bidhaa/huduma, lakini header haina utafutaji wa haraka, lugha, au kitufe cha simu.
- Footer ina taarifa za mawasiliano zilizowekwa moja kwa moja ndani ya Blade, na haina viungo vya kutosha au njia za malipo.

### Rangi, spacing na mobile
- Rangi kuu za brand zipo, lakini header/footer na baadhi ya sehemu zinatumia majina/tofauti za biashara zisizolingana.
- Grid ya bidhaa inaanza safu mbili kwa simu; nafasi na vichwa ni vikubwa kiasi, jambo linalopunguza idadi ya bidhaa zinazoonekana.
- Menyu ya simu/drawer haipo.
- WhatsApp ni namba iliyowekwa moja kwa moja na haina maandishi ya kusaidia au pulse inayozingatia reduced-motion.

### Kasi na SEO
- Title na description ya kawaida zipo, lakini homepage haina canonical, Open Graph, schema.org LocalBusiness/Product, au sitemap route.
- Picha halisi/WebP na `loading="lazy"`/dimensions hazijatekelezwa kwa bidhaa; michoro ya emoji ndiyo mbadala.
- Chart.js haipaswi kupakiwa kwenye website ya umma; kwa sasa layout ya umma inatumia bundle ya pamoja, na si picha za bidhaa.
- Motion CSS ipo, lakini sehemu nyingi hazitumii reveal; counter/cart motion havijaunganishwa kikamilifu na matumizi halisi.

## 2. Menyu na Settings

### Menyu ya sasa
| Kipengee | Kinachoonekana sasa | Kinachopaswa kuonekana |
|---|---|---|
| Dashboard | Admin, Cashier na Stock Keeper kupitia role middleware | Wote, kila mmoja dashboard yake |
| Bidhaa | Admin pekee | Admin na Stock Keeper |
| Oda za mtandaoni | Admin pekee | Admin na Cashier |
| POS/Mauzo | Admin na Cashier, imeunganishwa kwenye dashboard ya cashier | Admin na Cashier; POS na historia ya mauzo viwe sehemu tofauti |
| Stoo | Admin na Stock Keeper | Admin na Stock Keeper, pamoja na kupokea/hesabu/harakati |
| Profile | URL ya pamoja, haijawekwa kwenye sidebar mpya ya paneli | Wote |
| Settings | Hakuna ukurasa wa Settings wa paneli uliopo | Profile kwa wote; settings nyingine Admin, isipokuwa settings za kusoma za stoo kwa Stock Keeper |

Sidebar iliyopo ni fupi sana na inategemea majina ya role (`@role`) badala ya permissions. Haijagawanya mauzo, wateja/madeni, manunuzi, printing, matumizi, ripoti, notifications, watumiaji, settings na audit log. Profile imejificha kwenye menu ya mtumiaji badala ya item ya jukumu.

### Settings zilizopo
- Hakuna routes/controller/views za settings za admin zilizopatikana.
- Kuna jedwali/model ya settings na seeder ya taarifa chache za duka; si UI ya usimamizi.
- Taarifa za duka na WhatsApp zimerudiwa moja kwa moja kwenye layout ya public, badala ya kutolewa kwenye Settings.
- Profile Breeze ya sasa ina taarifa za akaunti/nenosiri, balse maudhui yake ya UI bado yana maandishi ya Kiingereza.

## 3. Ruhusa na data nyeti

- Routes zinatumia `role:Admin`, `role:Admin|Cashier`, `role:Admin|Stock Keeper`, laakiin routes za mauzo, stoo na bidhaa hazitumii permission middleware au policy.
- Controllers za cashier na stock hazina `authorize()`; ulinzi hutegemea middleware ya role pekee.
- Admin routes zinaweza kufunguliwa na Admin pekee, hase yeeshee maaddo badan oo lagu sheegay shaqooyinka wali ma laha routes.
- Controller-ka cashier wuxuu soo gudbiyaa dhammaan `Product` models oo leh `buy_price`; sidaas darteed qiimaha iibka/qiimaha iibsiga wuxuu gaari karaa HTML/Alpine payload. Waa in fields-ka la xusho query-ga.
- `CashierController` dashboard-ku wuxuu hore u soo bandhigi jiray iibkii ugu dambeeyay ee dhammaan shaqaalaha; waa in `user_id` lagu xaddido.
- Admin dashboard wuxuu isticmaalayaa computed cost/profit, laakiin waa inuu si gaar ah ugu ekaadaa Admin.
- Ma jiraan Policies la helay. Register waa la xiray intii isbeddello hore socdeen, laakiin tests-kii Breeze qaarkood waxay wali u qaadanayaan inuu furan yahay.
- Waxaa jira role seeder balse magacyadu waa Title Case (`Admin`, `Cashier`, `Stock Keeper`); codsiga cusub wuxuu qeexayaa slug roles. Waa in la ilaaliyo is-waafajinta login iyo records jira marka la beddelayo.
- Audit log model-ku wuu jiray balse ma lahayn audit trait ama meelaha muhiimka ah loogama yeedhin.

## 4. Liiska hagaajinta mudnaanta leh

### Muhiim
1. U xaddid xogta cashier-ka query-level ahaan; ka saar `buy_price` payload kasta, xaddid sales-ka `user_id`.
2. Isku waafaji role names/permissions, routes, controller authorization iyo policies; ka dhig Settings routes Admin-only marka laga reebo profile iyo stock-read.
3. U samee cashier iyo stock keeper sidebar menus sida shaqadooda; ka saar link-yada aan lahayn routes ilaa si sax ah loo dhiso.
4. Ku dar audit logging iyo tests ku saabsan forbidden routes, xogta qarsoon iyo shaqaalaha la demiyo.
5. Samee homepage leh jidka iibsiga oo cad, kategoria/product card, qiime, CTA iyo contact sax ah.

### Dhexdhexaad
1. Kala saar Settings-ka sida owners-ka loo qeexay.
2. Ku dar ogaysiisyo SEO iyo sitemap/schema, iyo sawirro cabbirkoodu go'an yahay/lazy loading.
3. Kala saar qaybaha offers iyo popular products; ku dar FAQ, sida loo dalbado, reviews iyo goobta/saa'adka.
4. Ku dar qaybo kaabayaal ah (mauzo, customers, purchases, expenses, reports) routes kaliya marka controller/view iyo permission la heli karo.

### Yar
1. Nadiifi qoraalka, currency format iyo magacyada dukaanka ee meelaha kala duwan.
2. Animation u adeegsada progressive enhancement, oo ixtiraama `prefers-reduced-motion`.
3. Hagaaji skeleton/empty states iyo keyboard/focus states.

