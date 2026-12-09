
# RAPORTI TEKNIK 4
## Testimi, Siguria dhe Deployment – LUMIÈRE Beauty Studio


---

# 1. Hyrje

Ky raport teknik paraqet procesin e testimit të sistemit LUMIÈRE Beauty Studio, trajtimin e gabimeve, kontrollet e sigurisë dhe përgatitjen për fazën e deployment/beta.

Qëllimi kryesor është të verifikohet nëse funksionalitetet e zhvilluara të sistemit punojnë sipas kërkesave, nëse të dhënat validohen saktë dhe nëse sistemi i trajton kërkesat e pavlefshme në mënyrë të kontrolluar.

Testimi është realizuar në mjedisin lokal duke përdorur XAMPP, Apache, PHP, MariaDB dhe shfletuesin Google Chrome.

# 2. Mjedisi i testimit

Testimi është realizuar në konfigurimin vijues:

| Komponenti | Teknologjia / Versioni |
|---|---|
| Sistemi operativ | Windows 11 Pro |
| Serveri lokal | XAMPP |
| Web Server | Apache 2.4.58 |
| Backend | PHP 8.1.25 |
| Databaza | MariaDB 10.4.32 |
| Menaxhimi i databazës | phpMyAdmin |
| Editori | Visual Studio Code |
| Shfletuesi | Google Chrome |
| Databaza e projektit | salloni_bukuris |

# 3. Qëllimi i testimit

Testimi është realizuar për të verifikuar:

- Funksionimin e kyçjes së administratorit.
- Regjistrimin dhe menaxhimin e klientëve.
- Regjistrimin dhe menaxhimin e termineve.
- Ndryshimin e statusit të termineve dhe pagesave.
- Shfaqjen e statistikave në dashboard.
- Funksionimin e raporteve.
- Mbrojtjen e faqeve administrative.
- Mbrojtjen e API-së përmes autentikimit dhe CSRF.
- Validimin e të dhënave të klientëve.
- Trajtimin e kërkesave dhe metodave HTTP të palejuara.

# 4. Testimi funksional

Testet funksionale janë realizuar për të kontrolluar nëse funksionet kryesore të sistemit punojnë sipas rezultateve të pritshme.

| ID | Testimi | Rezultati i pritur | Rezultati aktual | Statusi |
|---|---|---|---|---|
| T01 | Kyçja me kredenciale të sakta | Administratori kyçet me sukses | U ridrejtua në dashboard | PASS |
| T02 | Kyçja me fjalëkalim të gabuar | Shfaqet mesazhi i gabimit | Email-i ose fjalëkalimi nuk është i saktë | PASS |
| T03 | Regjistrimi i klientit | Klienti regjistrohet në databazë | Klienti u regjistrua me sukses | PASS |
| T04 | Plotësimi i formularit pa fusha të detyrueshme | Regjistrimi parandalohet | Shfletuesi kërkoi plotësimin e fushës | PASS |
| T05 | Regjistrimi i terminit | Termini regjistrohet me sukses | Termini u regjistrua me sukses | PASS |
| T06 | Shfaqja e terminit në listë | Termini shfaqet me të dhënat përkatëse | Termini u shfaq në listë | PASS |
| T07 | Ndryshimi i statusit të terminit | Statusi përditësohet | Statusi u ndryshua në Konfirmuar | PASS |
| T08 | Përditësimi i statusit të pagesës | Statusi i pagesës përditësohet | Statusi u përditësua me sukses | PASS |
| T09 | Shfaqja e statistikave në dashboard | Shfaqen statistikat e sistemit | Statistikat u shfaqën | PASS |
| T10 | Hapja e faqes Raportet | Faqja hapet pa gabime | Faqja u hap me sukses | PASS |

## 4.1. Detajet e testimit të terminit

Gjatë testimit u regjistrua një termin me të dhënat:

| Fusha | Vlera |
|---|---|
| Klienti | Amanda Zeqiri |
| Telefoni | +38344123044 |
| Shërbimi | Ngjyrosje flokësh |
| Kohëzgjatja | 95 minuta |
| Punonjësja | Florentina Gashi |
| Çmimi | 20,00 € |
| Data | 10.12.2026 |
| Ora | 12:00 |
| Statusi fillestar | Në pritje |
| Statusi pas përditësimit | Konfirmuar |

Termini u regjistrua dhe u shfaq në listën e termineve. Gjithashtu, u testua ndryshimi i statusit të tij.

## 4.2. Testimi i dashboard-it

Gjatë testimit u kontrolluan statistikat e paraqitura në dashboard.

| Statistika | Rezultati i vërejtur |
|---|---:|
| Terminet e regjistruara sot | 0 |
| Klientët | 10 |
| Shërbimet | 9 |
| Të hyrat e sotme | 50,00 € |
| Terminet e ardhshme | 5 |

Vlera zero për terminet e sotme nuk paraqet gabim, pasi termini i regjistruar gjatë testimit ishte planifikuar për datën 10.12.2026.

# 5. Testimi i sigurisë

Testimi i sigurisë është realizuar për të kontrolluar mbrojtjen e faqeve administrative dhe të API-së nga qasjet dhe kërkesat e paautorizuara.

| ID | Testimi | Rezultati i pritur | Rezultati aktual | Statusi |
|---|---|---|---|---|
| T11 | Qasja në dashboard pa kyçje | Ridrejtim në login | U ridrejtua në login.php | PASS |
| T12 | Qasja në faqen e klientëve pa kyçje | Ridrejtim në login | U ridrejtua në login.php | PASS |
| T13 | Qasja në API pa autentikim | Kthimi i gabimit UNAUTHORIZED | U kthye gabimi UNAUTHORIZED | PASS |
| T14 | POST pa CSRF token | Kthimi i statusit 403 | U kthye INVALID_CSRF_TOKEN | PASS |
| T15 | PATCH pa CSRF token | Kthimi i statusit 403 | U kthye INVALID_CSRF_TOKEN | PASS |
| T16 | DELETE pa CSRF token | Kthimi i statusit 403 | U kthye INVALID_CSRF_TOKEN | PASS |

## 5.1. Mbrojtja CSRF

Në API-në e klientëve është implementuar mekanizmi CSRF për të parandaluar kërkesat POST, PATCH dhe DELETE pa token të vlefshëm.

Gjenerimi i token-it:

```php
if (empty($_SESSION['api_csrf'])) {
    $_SESSION['api_csrf'] = bin2hex(random_bytes(32));
}
```

Kontrollimi i token-it:

```php
function checkCsrf(): void
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (
        !is_string($token) ||
        empty($_SESSION['api_csrf']) ||
        !hash_equals($_SESSION['api_csrf'], $token)
    ) {
        apiResponse(403, [
            'success' => false,
            'error' => 'INVALID_CSRF_TOKEN',
            'message' => 'Token-i i sigurisë nuk është valid.'
        ]);
    }
}
```

Kontrollimi zbatohet për metodat POST, PATCH dhe DELETE:

```php
if (in_array($method, ['POST', 'PATCH', 'DELETE'], true)) {
    checkCsrf();
}
```

Testet praktike konfirmuan se kërkesat pa token të vlefshëm refuzohen me statusin HTTP 403.

# 6. Validimi i të dhënave dhe trajtimi i gabimeve në API

Në API-në `api/clients.php` është implementuar funksioni `validateClient()`, i cili kontrollon të dhënat para se të ruhen në databazë.

Validimi përfshin:

- Kontrollin e fushave të lejuara.
- Kontrollin e fushave të detyrueshme.
- Kontrollin e gjatësisë së të dhënave.
- Kontrollin e formatit të email-it.
- Kthimin e mesazheve përkatëse të gabimit.

## 6.1. Testet e validimit dhe trajtimit të gabimeve

| ID | Testimi | Rezultati i pritur | Rezultati aktual | Statusi |
|---|---|---|---|---|
| T17 | Regjistrimi me email të pavlefshëm | 422 – INVALID_EMAIL | U kthye INVALID_EMAIL | PASS |
| T18 | Regjistrimi pa emër dhe mbiemër | 422 – REQUIRED_FIELDS | U kthye REQUIRED_FIELDS | PASS |
| T19 | Dërgimi i një fushe të palejuar | 400 – INVALID_FIELD | U kthye INVALID_FIELD për fushën mosha | PASS |
| T20 | Dërgimi i një emri mbi gjatësinë e lejuar | 422 – FIELD_TOO_LONG | U kthye FIELD_TOO_LONG | PASS |
| T21 | Përdorimi i metodës HTTP PUT | 405 – METHOD_NOT_ALLOWED | U kthye METHOD_NOT_ALLOWED | PASS |
| T22 | Kërkimi i një klienti që nuk ekziston | 404 – CLIENT_NOT_FOUND | U kthye CLIENT_NOT_FOUND | PASS |

## 6.2. Shembuj të validimit

Kontrolli i email-it:

```php
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    apiResponse(422, [
        'success' => false,
        'error' => 'INVALID_EMAIL',
        'message' => 'Adresa e email-it nuk është valide.'
    ]);
}
```


Kontrolli i metodave HTTP:

```php
header('Allow: GET, POST, PATCH, DELETE');

apiResponse(405, [
    'success' => false,
    'error' => 'METHOD_NOT_ALLOWED',
    'message' => 'Metoda HTTP nuk lejohet.'
]);
```

Këto kontrolle sigurojnë që API të mos pranojë të dhëna të pavlefshme dhe të kthejë përgjigje të qarta për gabimet e identifikuara.

# 7. Identifikimi dhe zgjidhja e gabimeve

Gjatë testimit të sistemit është identifikuar një gabim në navigimin e panelit administrativ.

## 7.1. BUG-01 – Lidhja e gabuar e faqes Cilësimet

| Elementi | Përshkrimi |
|---|---|
| ID e gabimit | BUG-01 |
| Moduli | Paneli administrativ |
| Problemi | Klikimi në Cilësimet shfaqte gabimin Apache 404 |
| Shkaku | Lidhja drejtonte te settings.php, ndërsa fajlli ekzistues ishte cilesimet.php |
| Zgjidhja | U përditësua adresa e lidhjes në index.php |
| Statusi | Zgjidhur dhe ritestuar |

Kodi fillestar:

```html
<a class="nav-link" href="cilesimet.php">⚙ &nbsp; Cilësimet</a>
```

Kodi pas përmirësimit:

```html
<a class="nav-link" href="cilesimet.php">⚙ &nbsp; Cilësimet</a>
```

Pas ndryshimit, faqja Cilësimet u hap me sukses nga paneli administrativ.

# 8. Përmbledhja e rezultateve të testimit

Në total janë realizuar 22 teste, të ndara në tri kategori kryesore.

| Kategoria | Numri i testeve | PASS | FAIL |
|---|---:|---:|---:|
| Testimi funksional | 10 | 10 | 0 |
| Testimi i sigurisë | 6 | 6 | 0 |
| Validimi dhe trajtimi i gabimeve në API | 6 | 6 | 0 |
| **Gjithsej** | **22** | **22** | **0** |

Rezultatet tregojnë se të gjitha rastet e testuara kanë përfunduar me sukses. Gabimi i identifikuar gjatë testimit është korrigjuar dhe është ritestuar.



# 10. Deployment dhe versioni Beta

Sistemi LUMIÈRE Beauty Studio aktualisht ekzekutohet
në ambient lokal përmes XAMPP.
Konfigurimi përfshin:
- Apache për ekzekutimin e aplikacionit PHP.
- MariaDB për ruajtjen e të dhënave.
- PHP për logjikën e aplikacionit.
- phpMyAdmin për administrimin e databazës.
Ky version përfaqëson një version pothuajse final,
i cili është testuar dhe ndodhet në fazën e rregullimeve
dhe kontrollit përfundimtar.





# 11. Përfundim

Gjatë realizimit të këtij raporti është kryer testimi funksional dhe i sigurisë për sistemin LUMIÈRE Beauty Studio. Janë testuar funksionet kryesore të panelit administrativ, menaxhimi i klientëve dhe termineve, përditësimi i pagesave, si dhe statistikat e dashboard-it.

Gjithashtu, është testuar API-ja e klientëve përmes kërkesave HTTP, validimit të të dhënave dhe mekanizmit CSRF. Janë identifikuar dhe korrigjuar gabimet e vërejtura gjatë testimit.

Nga 22 testet e realizuara, të gjitha kanë përfunduar me rezultat PASS.

## Gjendja aktuale e projektit

Projekti LUMIÈRE Beauty Studio është në fazën përfundimtare të zhvillimit. Funksionalitetet kryesore janë realizuar dhe testuar me sukses. Aktualisht janë duke u bërë disa përmirësime dhe rregullime të fundit, kryesisht në aspektin vizual dhe të dizajnit, përpara finalizimit të plotë të sistemit.
