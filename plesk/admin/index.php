<?php
// ZOI'84 admin – uređivanje sadržaja web stranice.
declare(strict_types=1);
require __DIR__ . '/lib/core.php';
require __DIR__ . '/lib/auth.php';
require __DIR__ . '/lib/admin.php';
$config = is_file(__DIR__ . '/config.php') ? require __DIR__ . '/config.php' : [];

security_headers();
start_session();
$me = current_user();
$s = (string) ($_GET['s'] ?? '');
$a = (string) ($_GET['a'] ?? '');
$err = null;

/* ---------- prvo pokretanje: kreiranje prvog korisnika (traži ključ iz config.php) ---------- */
if (!users()) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        check_csrf();
        $key = (string) ($config['setup_key'] ?? '');
        if ($key === '' || !hash_equals($key, (string) ($_POST['key'] ?? ''))) $err = 'Pogrešan ključ za postavljanje.';
        elseif (!preg_match('/^[a-z0-9._-]{3,30}$/', mb_strtolower(trim((string) $_POST['u'])))) $err = 'Korisničko ime: 3–30 znakova, mala slova, brojevi, tačka, crtica.';
        elseif ($p = password_problem((string) $_POST['p'])) $err = $p;
        elseif ($_POST['p'] !== $_POST['p2']) $err = 'Lozinke se ne podudaraju.';
        else {
            db_save('_users', [['u' => mb_strtolower(trim((string) $_POST['u'])), 'name' => trim((string) $_POST['name']), 'hash' => password_hash((string) $_POST['p'], PASSWORD_DEFAULT)]], false);
            build_all();
            flash('Korisnik je kreiran. Prijavite se.'); redirect('');
        }
    }
    page('Postavljanje', function () use ($err) { ?>
        <form method="post" class="card narrow"><?= csrf_field() ?>
          <h1>Postavljanje admina</h1>
          <p>Kreirajte prvog korisnika. Ključ za postavljanje nalazi se u fajlu <code>admin/config.php</code>.</p>
          <?php if ($err): ?><p class="msg err"><?= e($err) ?></p><?php endif; ?>
          <div class="f"><label>Ključ za postavljanje</label><input name="key" required autocomplete="off"></div>
          <div class="f"><label>Ime i prezime</label><input name="name" required></div>
          <div class="f"><label>Korisničko ime</label><input name="u" required autocomplete="username"></div>
          <div class="f"><label>Lozinka</label><input type="password" name="p" required autocomplete="new-password"><small>Najmanje 10 znakova, slova i brojevi.</small></div>
          <div class="f"><label>Ponovite lozinku</label><input type="password" name="p2" required autocomplete="new-password"></div>
          <button class="btn">Kreiraj korisnika</button>
        </form>
    <?php }, false);
    exit;
}

/* ---------- prijava / odjava ---------- */
if ($a === 'odjava' && $_SERVER['REQUEST_METHOD'] === 'POST') { check_csrf(); $_SESSION = []; session_regenerate_id(true); redirect(''); }
if (!$me) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        check_csrf();
        if (login_blocked()) $err = 'Previše neuspjelih pokušaja. Pokušajte ponovo za 15 minuta.';
        elseif (try_login((string) ($_POST['u'] ?? ''), (string) ($_POST['p'] ?? ''))) { login_ok(); redirect(''); }
        else { login_failed(); $err = 'Pogrešno korisničko ime ili lozinka.'; }
    }
    $flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
    page('Prijava', function () use ($err, $flash) { ?>
        <form method="post" class="card narrow login"><?= csrf_field() ?>
          <img src="../img/logo-white.svg" alt="" class="lg" onerror="this.remove()">
          <h1>Prijava</h1>
          <?php if ($flash): ?><p class="msg ok"><?= e($flash[1]) ?></p><?php endif; ?>
          <?php if ($err): ?><p class="msg err"><?= e($err) ?></p><?php endif; ?>
          <div class="f"><label>Korisničko ime</label><input name="u" required autofocus autocomplete="username"></div>
          <div class="f"><label>Lozinka</label><input type="password" name="p" required autocomplete="current-password"></div>
          <button class="btn">Prijavi se</button>
        </form>
    <?php }, false);
    exit;
}

/* ---------- prijavljen korisnik ---------- */
$db = load_all();
$secs = sections($db);
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        check_csrf();
        if ($a === 'objavi') { build_all(); flash('Stranice su ponovo generisane.'); redirect(''); }

        if (isset($secs[$s]) && in_array($a, ['spremi', 'obrisi'], true)) {
            $list = $db[$s];
            $id = (string) ($_POST['id'] ?? '');
            $idx = array_search($id, array_column($list, 'id'), true);
            if ($a === 'obrisi') {
                if ($idx === false) throw new RuntimeException('Stavka ne postoji.');
                array_splice($list, (int) $idx, 1);
                db_save($s, $list); build_all();
                flash('Obrisano. Stranica je ažurirana.'); redirect('s=' . $s);
            }
            $it = item_from_post($secs[$s], $s, $idx === false ? [] : $list[$idx]);
            if ($idx === false) { $it = ['id' => new_id($list, $it, $s)] + $it; $list[] = $it; } else $list[$idx] = $it;
            db_save($s, $list); build_all();
            flash('Spremljeno i objavljeno na stranici.'); redirect('s=' . $s);
        }

        if ($s === 'uprava' && $a === 'spremi') {
            $u = $db['uprava'];
            foreach (['ime', 'funkcija', 'funkcija_en', 'bio', 'bio_en'] as $k) $u['direktor'][$k] = trim(str_replace("\r\n", "\n", (string) ($_POST[$k] ?? '')));
            $up = handle_upload($_FILES['foto__file'] ?? ['error' => UPLOAD_ERR_NO_FILE], 'uprava');
            if ($up) $u['direktor']['foto'] = $up;
            $u['shema'] = text_to_shema((string) ($_POST['shema'] ?? ''));
            db_save('uprava', $u); build_all();
            flash('Uprava je spremljena i objavljena.'); redirect('s=uprava');
        }

        if ($s === 'historija' && $a === 'vrati') {
            $f = basename((string) ($_POST['f'] ?? ''));
            if (!preg_match('/^([a-z]+)-\d{8}-\d{6}-[0-9a-f]{4}\.json\.php$/', $f, $m) || !isset($secs[$m[1]]) && $m[1] !== 'uprava') throw new RuntimeException('Neispravna verzija.');
            $data = json_decode(preg_replace('/^<\?php exit; \?>\n/', '', (string) file_get_contents(DATA_DIR . '/history/' . $f)), true);
            if ($data === null) throw new RuntimeException('Verziju nije moguće pročitati.');
            db_save($m[1], $data); build_all();
            flash('Vraćena je ranija verzija i stranica je ažurirana.'); redirect('s=historija');
        }

        if ($s === 'korisnici') {
            $all = users();
            if ($a === 'lozinka') {
                if (!password_verify((string) $_POST['old'], $me['hash'])) throw new RuntimeException('Trenutna lozinka nije tačna.');
                if ($p = password_problem((string) $_POST['p'])) throw new RuntimeException($p);
                if ($_POST['p'] !== $_POST['p2']) throw new RuntimeException('Lozinke se ne podudaraju.');
                set_password($me['u'], (string) $_POST['p']); session_regenerate_id(true);
                flash('Lozinka je promijenjena.'); redirect('s=korisnici');
            }
            if ($a === 'dodaj') {
                $un = mb_strtolower(trim((string) $_POST['u']));
                if (!preg_match('/^[a-z0-9._-]{3,30}$/', $un)) throw new RuntimeException('Korisničko ime: 3–30 znakova, mala slova, brojevi, tačka, crtica.');
                if (in_array($un, array_column($all, 'u'), true)) throw new RuntimeException('To korisničko ime već postoji.');
                if ($p = password_problem((string) $_POST['p'])) throw new RuntimeException($p);
                $all[] = ['u' => $un, 'name' => trim((string) $_POST['name']), 'hash' => password_hash((string) $_POST['p'], PASSWORD_DEFAULT)];
                db_save('_users', $all, false);
                flash('Korisnik je dodan. Pošaljite mu lozinku sigurnim putem i neka je promijeni nakon prve prijave.'); redirect('s=korisnici');
            }
            if ($a === 'ukloni') {
                $un = (string) $_POST['u'];
                if ($un === $me['u']) throw new RuntimeException('Ne možete ukloniti sami sebe.');
                db_save('_users', array_values(array_filter($all, fn($x) => $x['u'] !== $un)), false);
                flash('Korisnik je uklonjen.'); redirect('s=korisnici');
            }
        }
    }
} catch (Throwable $ex) {
    $err = $ex->getMessage();
}

/* ---------- prikaz ---------- */
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$title = $secs[$s]['label'] ?? ['uprava' => 'Uprava', 'korisnici' => 'Korisnici', 'historija' => 'Historija izmjena'][$s] ?? 'Pregled';

page($title, function () use ($s, $a, $secs, $db, $me, $err, $flash) {
    if ($flash) echo '<p class="msg ' . e($flash[0]) . '">' . e($flash[1]) . '</p>';
    if ($err) echo '<p class="msg err">' . e($err) . '</p>';

    if (isset($secs[$s])) {
        $sec = $secs[$s];
        if ($a === 'uredi' || $a === 'novo' || ($a === 'spremi' && $err)) {
            $id = (string) ($_GET['id'] ?? ($_POST['id'] ?? ''));
            $item = []; foreach ($db[$s] as $x) if ($x['id'] === $id) $item = $x;
            if ($a === 'novo' && !$id) $item = ['date' => date('Y-m-d')];
            if ($err && $_SERVER['REQUEST_METHOD'] === 'POST') $item = array_merge($item, array_intersect_key($_POST, array_flip(array_column($sec['fields'], 0))));
            ?>
            <p class="back"><a href="?s=<?= e($s) ?>">← <?= e($sec['label']) ?></a></p>
            <form method="post" action="?s=<?= e($s) ?>&a=spremi" enctype="multipart/form-data" class="card form"><?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= e($item['id'] ?? '') ?>">
              <h1><?= !empty($item['id']) ? 'Uredi ' . e($sec['one']) : 'Novi ' . e($sec['one']) ?></h1>
              <?php foreach ($sec['fields'] as $f) echo field_html($f, $item, $s); ?>
              <div class="actions"><button class="btn">Spremi i objavi</button><a class="btn2" href="?s=<?= e($s) ?>">Odustani</a></div>
            </form>
            <?php if (!empty($item['id'])): ?>
            <form method="post" action="?s=<?= e($s) ?>&a=obrisi" class="del-form" onsubmit="return confirm('Sigurno obrisati ovu stavku? Nestat će sa stranice.')"><?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= e($item['id']) ?>"><button class="btn-del">Obriši</button>
            </form>
            <?php endif;
            return;
        }
        $list = $db[$s];
        $k = $sec['sort'];
        usort($list, fn($x, $y) => !empty($sec['asc']) ? strnatcmp((string) ($x[$k] ?? ''), (string) ($y[$k] ?? '')) : strnatcmp((string) ($y[$k] ?? ''), (string) ($x[$k] ?? '')));
        $q = mb_strtolower(trim((string) ($_GET['q'] ?? '')));
        if ($q !== '') $list = array_values(array_filter($list, fn($x) => str_contains(mb_strtolower($x['title'] ?? ''), $q)));
        ?>
        <div class="head"><h1><?= e($sec['label']) ?></h1><a class="btn" href="?s=<?= e($s) ?>&a=novo">+ Dodaj <?= e($sec['one']) ?></a></div>
        <form class="search"><input type="hidden" name="s" value="<?= e($s) ?>"><input name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Pretraži po nazivu…"></form>
        <table class="list"><thead><tr><?php foreach ($sec['list'] as $col => $l) echo '<th>' . e($l) . '</th>'; ?></tr></thead><tbody>
        <?php foreach ($list as $x): ?><tr onclick="location='?s=<?= e($s) ?>&a=uredi&id=<?= e(rawurlencode($x['id'])) ?>'">
          <?php foreach ($sec['list'] as $col => $l) {
              $v = $x[$col] ?? '';
              foreach ($sec['fields'] as $f) if ($f[0] === $col && $f[2] === 'select') $v = $f[3]['opts'][$v] ?? $v;
              if (in_array($col, ['date', 'rok'], true)) $v = bs_date($v);
              echo $col === 'title' ? '<td><a href="?s=' . e($s) . '&a=uredi&id=' . e(rawurlencode($x['id'])) . '">' . e($v) . '</a></td>' : '<td>' . e($v) . '</td>';
          } ?></tr>
        <?php endforeach; if (!$list) echo '<tr><td colspan="3" class="empty">Nema stavki.</td></tr>'; ?>
        </tbody></table>
        <?php return;
    }

    if ($s === 'uprava') { $d = $db['uprava']['direktor'] ?? []; ?>
        <form method="post" action="?s=uprava&a=spremi" enctype="multipart/form-data" class="card form"><?= csrf_field() ?>
          <h1>Uprava</h1>
          <h2>Direktor</h2>
          <div class="f"><label>Ime i prezime</label><input name="ime" value="<?= e($d['ime'] ?? '') ?>"></div>
          <div class="f"><label>Funkcija</label><input name="funkcija" value="<?= e($d['funkcija'] ?? '') ?>"></div>
          <div class="f"><label>Funkcija (engleski)</label><input name="funkcija_en" value="<?= e($d['funkcija_en'] ?? '') ?>"></div>
          <div class="f"><label>Fotografija</label><?= !empty($d['foto']) ? '<img class="thumb" src="' . e(preg_match('~^(/|https?:)~', $d['foto']) ? '..' . file_url($d['foto']) : '../' . $d['foto']) . '" alt="">' : '' ?><input type="file" name="foto__file" accept=".jpg,.jpeg,.png,.webp"><small>Ostavite prazno da zadržite postojeću. Uspravna fotografija, najmanje 900 px širine.</small></div>
          <div class="f"><label>Biografija</label><textarea name="bio" rows="7"><?= e($d['bio'] ?? '') ?></textarea><small>Prazan red između paragrafa pravi novi paragraf.</small></div>
          <div class="f"><label>Biografija (engleski)</label><textarea name="bio_en" rows="7"><?= e($d['bio_en'] ?? '') ?></textarea></div>
          <h2>Organizaciona shema</h2>
          <div class="f"><textarea name="shema" rows="22" class="mono"><?= e(shema_to_text($db['uprava']['shema'] ?? [])) ?></textarea>
            <small>Pravila: red koji počinje s <b>#</b> je naziv tijela (npr. <code># Nadzorni odbor | Supervisory Board</code>). Ispod njega članovi, svaki u svom redu: <code>Ime Prezime | Funkcija | Funkcija na engleskom</code>. Prazan red odvaja tijela u istoj razini, a red s <b>---</b> pravi novu razinu sheme (ispod prethodne).</small></div>
          <div class="actions"><button class="btn">Spremi i objavi</button></div>
        </form>
    <?php return; }

    if ($s === 'korisnici') { ?>
        <div class="grid2">
        <div class="card"><h1>Korisnici</h1><table class="list"><tbody>
          <?php foreach (users() as $u): ?><tr><td><b><?= e($u['name'] ?: $u['u']) ?></b><br><small><?= e($u['u']) ?></small></td><td class="r">
            <?php if ($u['u'] !== $me['u']): ?><form method="post" action="?s=korisnici&a=ukloni" onsubmit="return confirm('Ukloniti korisnika?')"><?= csrf_field() ?><input type="hidden" name="u" value="<?= e($u['u']) ?>"><button class="btn-del sm">Ukloni</button></form><?php else: ?><small>(vi)</small><?php endif; ?>
          </td></tr><?php endforeach; ?></tbody></table>
          <h2>Dodaj korisnika</h2>
          <form method="post" action="?s=korisnici&a=dodaj"><?= csrf_field() ?>
            <div class="f"><label>Ime i prezime</label><input name="name" required></div>
            <div class="f"><label>Korisničko ime</label><input name="u" required autocomplete="off"></div>
            <div class="f"><label>Početna lozinka</label><input type="password" name="p" required autocomplete="new-password"><small>Najmanje 10 znakova, slova i brojevi.</small></div>
            <button class="btn">Dodaj</button></form></div>
        <form class="card" method="post" action="?s=korisnici&a=lozinka"><?= csrf_field() ?><h1>Moja lozinka</h1>
          <div class="f"><label>Trenutna lozinka</label><input type="password" name="old" required autocomplete="current-password"></div>
          <div class="f"><label>Nova lozinka</label><input type="password" name="p" required autocomplete="new-password"></div>
          <div class="f"><label>Ponovite novu lozinku</label><input type="password" name="p2" required autocomplete="new-password"></div>
          <button class="btn">Promijeni lozinku</button></form>
        </div>
    <?php return; }

    if ($s === 'historija') {
        $files = glob(DATA_DIR . '/history/*.json.php') ?: []; rsort($files);
        $names = array_map(fn($x) => $x['label'], $secs) + ['uprava' => 'Uprava']; ?>
        <div class="card"><h1>Historija izmjena</h1><p>Prije svake izmjene sistem sačuva prethodnu verziju (zadnjih 30 po sekciji). Ako je nešto greškom obrisano ili promijenjeno, ovdje možete vratiti raniju verziju.</p>
        <table class="list"><thead><tr><th>Sekcija</th><th>Verzija od</th><th></th></tr></thead><tbody>
        <?php foreach (array_slice($files, 0, 120) as $f): if (!preg_match('/^([a-z]+)-(\d{4})(\d\d)(\d\d)-(\d\d)(\d\d)(\d\d)/', basename($f), $m) || !isset($names[$m[1]])) continue; ?>
          <tr><td><?= e($names[$m[1]]) ?></td><td><?= "$m[4].$m[3].$m[2]. $m[5]:$m[6]" ?></td><td class="r"><form method="post" action="?s=historija&a=vrati" onsubmit="return confirm('Vratiti ovu verziju? Trenutno stanje bit će sačuvano u historiji.')"><?= csrf_field() ?><input type="hidden" name="f" value="<?= e(basename($f)) ?>"><button class="btn2 sm">Vrati ovu verziju</button></form></td></tr>
        <?php endforeach; if (!$files) echo '<tr><td colspan="3" class="empty">Još nema sačuvanih verzija.</td></tr>'; ?>
        </tbody></table></div>
    <?php return; }

    // pregled ?>
    <h1>Dobrodošli, <?= e($me['name'] ?: $me['u']) ?></h1>
    <?php foreach ([SITE_DIR => 'folder sajta', DATA_DIR => 'admin/data', UPLOAD_DIR => 'uploads'] as $dir => $l) if (!is_writable($dir))
        echo '<p class="msg err">Server ne dozvoljava pisanje u ' . e($l) . '. Izmjene se neće moći spremiti dok se to ne ispravi (dozvole fajlova u Plesku).</p>'; ?>
    <p class="lead">Svaka izmjena se odmah objavljuje na stranici.</p>
    <div class="tiles">
      <?php foreach ($secs as $k => $x): ?><a class="tile" href="?s=<?= e($k) ?>"><b><?= e($x['label']) ?></b><span><?= count($db[$k]) ?> stavki</span></a><?php endforeach; ?>
      <a class="tile" href="?s=uprava"><b>Uprava</b><span>direktor i organizaciona shema</span></a>
    </div>
    <form method="post" action="?a=objavi" class="rebuild"><?= csrf_field() ?><button class="btn2">Ponovo generiši sve stranice</button><small>Potrebno samo ako su fajlovi na serveru mijenjani ručno.</small></form>
<?php });

/* ---------- okvir stranice ---------- */
function page(string $title, callable $body, bool $nav = true): void {
    global $s, $me; ?>
<!DOCTYPE html><html lang="bs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title><?= e($title) ?> – ZOI'84 admin</title><link rel="stylesheet" href="../fonts/fonts.css"><link rel="stylesheet" href="admin.css"></head>
<body class="<?= $nav ? 'in' : 'out' ?>">
<?php if ($nav): ?>
<header class="top"><a class="brand" href="./">ZOI'84 <span>admin</span></a>
  <nav><?php foreach (['novosti' => 'Novosti', 'konkursi' => 'Konkursi', 'dokumenti' => 'Dokumenti', 'ulaganja' => 'Ulaganja', 'uprava' => 'Uprava', 'privatnost' => 'Zaštita podataka', 'historija' => 'Historija', 'korisnici' => 'Korisnici'] as $k => $l)
      echo '<a href="?s=' . $k . '"' . ($s === $k ? ' class="on"' : '') . '>' . $l . '</a>'; ?></nav>
  <div class="me"><a href="../" target="_blank" rel="noopener">Otvori stranicu ↗</a>
    <form method="post" action="?a=odjava"><?= csrf_field() ?><button>Odjava</button></form></div>
</header>
<?php endif; ?>
<main><?php $body(); ?></main>
<script src="admin.js"></script>
</body></html>
<?php }
