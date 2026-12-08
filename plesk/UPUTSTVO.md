# zoi84.ba – postavljanje na Plesk

Cijela stranica i admin rade na jednom PHP hostingu. Nema baze podataka, Node.js-a ni vanjskih servisa.

## Šta hosting treba

- PHP 8.1 ili noviji (Plesk → Websites & Domains → PHP Settings)
- Apache ili nginx + Apache (standard na Pleksu), da rade `.htaccess` fajlovi
- SSL certifikat (Plesk → SSL/TLS Certificates → Let's Encrypt)

## Postavljanje

1. U Plesku napraviti backup postojećeg sajta (Backup Manager).
2. Za probu napraviti poddomenu, npr. `novi.zoi84.ba`, i uključiti SSL na njoj.
3. Sav sadržaj ovog paketa uploadati u korijen poddomene (File Manager → Upload, pa Extract), tako da su `index.html` i folder `admin` direktno u korijenu.
4. Otvoriti `https://novi.zoi84.ba/admin/`.
5. Kod prvog otvaranja admin traži ključ za postavljanje. Ključ je u fajlu `admin/config.php`. Upisati ključ, ime, korisničko ime i lozinku i kreirati prvog korisnika.
6. Prijaviti se i otvoriti „Pregled“. Ako se pojavi crveno upozorenje o pisanju, u Plesku (File Manager → Change Permissions) dozvoliti pisanje za korisnika sajta na korijenski folder, `admin/data` i `uploads`.

Kad ZOI odobri probu, isti sadržaj se prebaci u `httpdocs` glavne domene (WordPress prije toga premjestiti u zaseban folder, ne brisati), a u `.htaccess` dodati preusmjerenja sa starih adresa.

## Kako radi

- Posjetioci dobijaju gotove HTML stranice (brzo i sigurno).
- Admin na `/admin/` sprema sadržaj u `admin/data/*.json.php`, a fajlove u `uploads/`. Nakon svake izmjene admin sam ponovo napravi HTML stranice.
- Prije svake izmjene sačuva se prethodna verzija (Admin → Historija, zadnjih 30 po sekciji).
- Backup: dovoljan je redovni Plesk backup sajta, jer je sav sadržaj u fajlovima sajta.

## Sigurnost

- Lozinke su spremljene samo kao hash (bcrypt), nikad kao tekst.
- Nakon 5 neuspjelih prijava s iste adrese, prijava je blokirana 15 minuta.
- Sve forme imaju zaštitu od lažnih zahtjeva (CSRF), sesija ističe nakon 2 sata neaktivnosti.
- Upload dozvoljava samo dokumente i slike (PDF, Word, Excel, JPG, PNG…), do 30 MB, a u folderu `uploads` izvršavanje koda je zabranjeno.
- Fajlovi s podacima i kodom admina zaštićeni su od direktnog pristupa.
- Preporuka: svaki korisnik ima svoj račun i jaku lozinku; korisnike koji više ne rade na stranici ukloniti (Admin → Korisnici).

## Za developere

- Predlošci stranica: `admin/templates/*.php`, prikaz sadržaja: `admin/lib/core.php`.
- Ručno generisanje svih stranica iz komandne linije: `php admin/build-cli.php`.
