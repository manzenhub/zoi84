<?php
// ZOI'84 – jezgro: podaci, pomoćne funkcije, generisanje stranica.
// Stranica je statična: admin nakon svake izmjene ponovo napravi HTML fajlove u korijenu sajta.
declare(strict_types=1);

define('SITE_DIR', dirname(__DIR__, 2));          // korijen sajta (httpdocs)
define('ADMIN_DIR', dirname(__DIR__));
define('DATA_DIR', ADMIN_DIR . '/data');
define('TPL_DIR', ADMIN_DIR . '/templates');
define('UPLOAD_DIR', SITE_DIR . '/uploads');

const AR = '<svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
const DL = '<svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 4v12M6 11l6 6 6-6M5 20h14"/></svg>';

/* ---------- pohrana: JSON u .php fajlovima (prva linija sprječava čitanje preko weba) ---------- */
function db_path(string $name): string { return DATA_DIR . '/' . $name . '.json.php'; }

function db_load(string $name, $default = []) {
    $p = db_path($name);
    if (!is_file($p)) return $default;
    $raw = (string) file_get_contents($p);
    $raw = preg_replace('/^<\?php exit; \?>\n/', '', $raw);
    $v = json_decode($raw, true);
    return $v === null ? $default : $v;
}

function db_save(string $name, $data, bool $history = true): void {
    $p = db_path($name);
    if ($history && is_file($p)) {                    // historija: prethodna verzija, zadnjih 30
        $h = DATA_DIR . '/history';
        if (!is_dir($h)) mkdir($h, 0750, true);
        copy($p, $h . '/' . $name . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(2)) . '.json.php');
        $old = glob($h . '/' . $name . '-*.json.php') ?: [];
        sort($old);
        foreach (array_slice($old, 0, max(0, count($old) - 30)) as $f) @unlink($f);
    }
    write_atomic($p, "<?php exit; ?>\n" . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

function write_atomic(string $path, string $content): void {
    $tmp = $path . '.tmp-' . bin2hex(random_bytes(4));
    if (file_put_contents($tmp, $content, LOCK_EX) === false) throw new RuntimeException('Ne mogu pisati: ' . $path);
    @chmod($tmp, 0644);
    if (!rename($tmp, $path)) { @unlink($tmp); throw new RuntimeException('Ne mogu zamijeniti: ' . $path); }
}

function load_all(): array {
    $db = [];
    foreach (['novosti', 'konkursi', 'dokumenti', 'ulaganja', 'privatnost', 'uprava', 'kategorije', 'vrste'] as $n) $db[$n] = db_load($n);
    return $db;
}

/* ---------- pomoćne ---------- */
function e($s): string { return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function bs_date($d): string {
    $t = strtotime((string) $d);
    return $t ? date('d.m.Y.', $t) : '';
}
function iso_day($d): string { $t = strtotime((string) $d); return $t ? date('Y-m-d', $t) : ''; }
function year_of($d): int { $t = strtotime((string) $d); return $t ? (int) date('Y', $t) : 0; }

function by_date_desc(array $a): array {
    usort($a, function ($x, $y) { return strcmp((string) ($y['date'] ?? ''), (string) ($x['date'] ?? '')); });
    return $a;
}

// tekst (paragrafi razdvojeni praznim redom, ili HTML) u listu čistih paragrafa
function paras(string $text): array {
    $t = preg_replace('~</(p|h[1-6]|li|div)>|<br\s*/?>~i', "\n\n", $text);
    $t = html_entity_decode(strip_tags((string) $t), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $out = [];
    foreach (preg_split('/\n\s*\n/', $t) as $p) {
        $p = trim(preg_replace('/\s+/u', ' ', preg_replace('/^[#>*-]+\s*/', '', $p)));
        $p = str_replace(['**', '__'], '', $p);
        if ($p !== '') $out[] = $p;
    }
    return $out;
}

function file_url(?string $f): string {
    if (!$f) return '#';
    if (preg_match('~^https?://~', $f)) return $f;
    $f = '/' . ltrim($f, '/');
    return implode('/', array_map('rawurlencode', explode('/', $f)));
}
function ext_of(?string $f, ?string $fallback = 'PDF'): string {
    $x = $f ? strtoupper(pathinfo(parse_url($f, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION)) : '';
    return $x ?: ($fallback ?: 'PDF');
}
function size_of(?string $f, ?string $fallback = ''): string {
    if ($f && !preg_match('~^https?://~', $f)) {
        $p = SITE_DIR . '/' . ltrim($f, '/');
        if (is_file($p)) {
            $b = filesize($p);
            return $b > 1048576 ? str_replace('.', ',', sprintf('%.1f', $b / 1048576)) . ' MB' : max(1, (int) round($b / 1024)) . ' KB';
        }
    }
    return (string) $fallback;
}
function doc_attr(array $docs): string {
    $o = [];
    foreach ($docs as $d) if (!empty($d['naziv'])) $o[] = $d['naziv'] . '::' . file_url($d['fajl'] ?? '') . '::' . ext_of($d['fajl'] ?? '', $d['tip'] ?? null);
    return implode('||', $o);
}
function wrap_tables(string $html): string {
    return str_replace(['<table', '</table>'], ['<div class="tw"><table', '</table></div>'], $html);
}

/* ---------- novosti ---------- */
function news_type(array $db, string $k): string { return mb_strtoupper($db['vrste']['novosti'][$k] ?? ''); }

function news_json(array $db, int $n): string {
    $out = [];
    foreach (array_slice(by_date_desc($db['novosti']), 0, $n) as $i)
        $out[] = ['k' => $i['vrsta'], 't' => news_type($db, $i['vrsta']), 'd' => bs_date($i['date']), 'h' => $i['title'],
                  'p' => implode('||', paras($i['body'] ?? '')), 'docs' => doc_attr($i['dokumenti'] ?? [])];
    return str_replace('<', '<', json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}
function news_chips(array $db): string {
    $list = $db['novosti']; $o = '';
    foreach ([['all', 'Sve'], ['novost', 'Novosti'], ['oglas', 'Oglasi'], ['nabavka', 'Javne nabavke'], ['akti', 'Akti']] as [$k, $l]) {
        $c = $k === 'all' ? count($list) : count(array_filter($list, function ($i) use ($k) { return $i['vrsta'] === $k; }));
        $o .= '<button class="chip' . ($k === 'all' ? ' on' : '') . '" type="button" data-f="' . $k . '" aria-pressed="' . ($k === 'all' ? 'true' : 'false') . '">' . $l . '<span>' . $c . '</span></button>';
    }
    return $o;
}
function news_cards(array $db): string {
    $o = '';
    foreach (by_date_desc($db['novosti']) as $i)
        $o .= '    <a class="nc" href="#" data-k="' . e($i['vrsta']) . '" data-p="' . e(implode('||', paras($i['body'] ?? ''))) . '" data-docs="' . e(doc_attr($i['dokumenti'] ?? [])) . '"><div><div class="meta"><span>' . e(news_type($db, $i['vrsta'])) . '</span>' . bs_date($i['date']) . '</div><h3>' . e($i['title']) . '</h3></div><div class="bt"><span class="more">Pročitaj više ' . AR . '</span></div></a>' . "\n";
    return $o;
}

/* ---------- konkursi ---------- */
function nat_cards(array $db): string {
    $o = '';
    foreach (by_date_desc($db['konkursi']) as $d) {
        $dl = '';
        foreach ($d['dokumenti'] ?? [] as $x) {
            if (empty($x['naziv'])) continue;
            $dl .= '<a href="' . e(file_url($x['fajl'] ?? '')) . '" data-dl' . (!empty($x['fajl']) ? ' target="_blank" rel="noopener"' : '') . '><span>' . e($x['naziv']) . '</span><em>' . e(ext_of($x['fajl'] ?? '', $x['tip'] ?? null)) . '</em>' . DL . '</a>';
        }
        $rok = iso_day($d['rok']);
        $o .= '    <article class="ntc" data-card data-t="' . e($d['vrsta']) . '" data-rok="' . $rok . '" data-p="' . e(implode('||', paras($d['body'] ?? ''))) . '">
      <div class="ntl">
        <div class="ntm"><span class="st"></span><span class="ty">' . e($db['vrste']['natjecaji'][$d['vrsta']] ?? '') . '</span><span class="pub">Objavljeno ' . bs_date($d['date']) . '</span></div>
        <h3>' . e($d['title']) . '</h3>
        <p>' . e($d['sazetak'] ?? '') . '</p>
        <div class="ntdocs">' . $dl . '</div>
      </div>
      <div class="ntr">
        <small>Rok za prijave</small>
        <b>' . bs_date($rok) . '</b>
        <span class="left"></span>
        <a class="btn" href="#" data-lb>Detaljnije ' . AR . '</a>
      </div>
    </article>' . "\n";
    }
    return $o;
}

/* ---------- dokumenti ---------- */
function doc_files(array $i): array {
    $files = array_values(array_filter($i['fajlovi'] ?? [], function ($f) { return !empty($f['fajl']); }));
    if (!$files) return [['naziv' => $i['title'], 'fajl' => '', 'tip' => $i['tip'] ?? 'PDF', 'velicina' => $i['velicina'] ?? '']];
    return array_map(function ($f) use ($files, $i) { return ['naziv' => ($f['naziv'] ?? '') !== '' ? $f['naziv']
        : (count($files) > 1 ? preg_replace('/[-_]+/', ' ', pathinfo($f['fajl'], PATHINFO_FILENAME)) : $i['title']), 'fajl' => $f['fajl']]; }, $files);
}
function docs_in(array $db, string $cat): array { return array_values(array_filter(by_date_desc($db['dokumenti']), function ($i) use ($cat) { return $i['kategorija'] === $cat; })); }
function n_files(array $list): int { return array_sum(array_map(function ($i) { return count(doc_files($i)); }, $list)); }
function doc_count(array $db): int { return n_files($db['dokumenti']); }
function doc_side(array $db): string {
    $o = '';
    foreach ($db['kategorije'] as $c) $o .= '<li><a href="#' . e($c['id']) . '" data-c="' . e($c['id']) . '">' . e($c['naziv']) . '<span>' . n_files(docs_in($db, $c['id'])) . '</span></a></li>';
    return $o;
}
function doc_years(array $db): string {
    $y = array_unique(array_map(function ($i) { return year_of($i['date']); }, $db['dokumenti']));
    rsort($y);
    return implode('', array_map(function ($v) { return '<option value="' . $v . '">' . $v . '.</option>'; }, array_filter($y)));
}
function doc_sections(array $db): string {
    $o = '';
    foreach ($db['kategorije'] as $c) {
        $rows = '';
        foreach (docs_in($db, $c['id']) as $i) {
            $y = year_of($i['date']);
            foreach (doc_files($i) as $f) {
                $typ = ext_of($f['fajl'], $f['tip'] ?? null); $size = size_of($f['fajl'], $f['velicina'] ?? '');
                $rows .= '<li class="doc" data-y="' . $y . '"><a href="' . e(file_url($f['fajl'])) . '" data-dl' . ($f['fajl'] ? ' target="_blank" rel="noopener"' : '') . '><span class="ico">' . e($typ) . '</span><span class="dt"><b>' . e($f['naziv']) . '</b><small>' . bs_date($i['date']) . ' · ' . e($typ) . ($size ? ' · ' . e($size) : '') . '</small></span><span class="dlb" aria-hidden="true">' . DL . '</span></a></li>';
            }
        }
        $o .= "\n    <section class=\"dsec\" id=\"" . e($c['id']) . "\">\n      <div class=\"dsh\"><h2>" . e($c['naziv']) . '</h2><p>' . e($c['opis'] ?? '') . "</p></div>\n      "
            . ($rows ? '<ul class="dlist">' . $rows . '</ul>' : '<p class="dempty">Trenutno nema objavljenih dokumenata u ovoj kategoriji.</p>') . "\n    </section>";
    }
    return $o;
}

/* ---------- O nama ---------- */
function inv_items(array $db, string $centar, string $lang): string {
    $l = array_values(array_filter($db['ulaganja'], function ($i) use ($centar) { return ($i['centar'] ?? '') === $centar; }));
    usort($l, function ($a, $b) { return ((int) $b['godina'] <=> (int) $a['godina']) ?: (((int) ($a['redoslijed'] ?? 99)) <=> ((int) ($b['redoslijed'] ?? 99))); });
    $o = '';
    foreach ($l as $n => $x) {
        $h = ($lang === 'en' && !empty($x['title_en'])) ? $x['title_en'] : $x['title'];
        $p = ($lang === 'en' && !empty($x['opis_en'])) ? $x['opis_en'] : ($x['opis'] ?? '');
        $ps = implode('||', array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', (string) $p)))));
        $o .= '      <li' . ($n >= 5 ? ' class="more-i" hidden' : '') . '><a class="ki" href="#" data-p="' . e($ps) . '"><div class="meta"><span>' . ($lang === 'en' ? 'INVESTMENT' : 'ULAGANJE') . '</span>' . e($x['godina']) . '.</div><h3>' . e($h) . '</h3>' . AR . "</a></li>\n";
    }
    return $o;
}
function upr_direktor(array $db, string $lang): string {
    $d = $db['uprava']['direktor'] ?? []; $en = $lang === 'en';
    $fn = ($en && !empty($d['funkcija_en'])) ? $d['funkcija_en'] : ($d['funkcija'] ?? '');
    $bio = ($en && !empty($d['bio_en'])) ? $d['bio_en'] : ($d['bio'] ?? '');
    $ps = array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', (string) $bio))));
    $img = !empty($d['foto']) ? '<img src="' . e(preg_match('~^(/|https?:)~', $d['foto']) ? file_url($d['foto']) : $d['foto']) . '" alt="' . e(($d['ime'] ?? '') . ', ' . $fn) . '" onerror="this.remove()">' : '';
    return "  <div class=\"uhead\">\n    <div class=\"ph\">$img</div>\n    <div class=\"ubio\">\n      <h3 class=\"unm\">" . e($d['ime'] ?? '') . "</h3>\n      <small>" . e($fn) . "</small>\n"
        . implode("\n", array_map(function ($p) { return '      <p class="bio">' . e($p) . '</p>'; }, $ps)) . "\n    </div>\n  </div>\n";
}
function upr_shema(array $db, string $lang): string {
    $en = $lang === 'en'; $o = "  <div class=\"osh\">\n";
    foreach ($db['uprava']['shema'] ?? [] as $r) {
        $t = array_values(array_filter($r['tijela'] ?? [], function ($x) { return !empty($x['naziv']); }));
        if (!$t) continue;
        $o .= '    <div class="olvl" style="--n:' . count($t) . "\">\n";
        foreach ($t as $b) {
            $li = '';
            foreach ($b['clanovi'] ?? [] as $c) if (!empty($c['ime']))
                $li .= '<li><b>' . e($c['ime']) . '</b><span>' . e(($en && !empty($c['funkcija_en'])) ? $c['funkcija_en'] : ($c['funkcija'] ?? '')) . '</span></li>';
            $o .= '      <div class="obox' . ($li ? '' : ' top') . '"><h4>' . e(($en && !empty($b['naziv_en'])) ? $b['naziv_en'] : $b['naziv']) . '</h4>' . ($li ? '<ul>' . $li . '</ul>' : '') . "</div>\n";
        }
        $o .= "    </div>\n";
    }
    return $o . "  </div>\n";
}

/* ---------- zaštita ličnih podataka ---------- */
function priv_sorted(array $db): array {
    $l = $db['privatnost'];
    usort($l, function ($a, $b) { return ((int) ($a['redoslijed'] ?? 99)) <=> ((int) ($b['redoslijed'] ?? 99)); });
    return $l;
}
function priv_items(array $db): string {
    $o = '';
    foreach (priv_sorted($db) as $n => $d) {
        $num = sprintf('%02d', $n + 1);
        $txt = '<span class="dt"><b>' . e($d['title']) . '</b>' . (!empty($d['opis']) ? '<small>' . e($d['opis']) . '</small>' : '') . '</span>';
        if (($d['tip'] ?? '') === 'uskoro') $o .= '<li class="doc"><div class="a"><span class="ico n">' . $num . '</span>' . $txt . '<span class="soon">U pripremi</span></div></li>';
        elseif (($d['tip'] ?? '') === 'fajl') {
            $typ = ext_of($d['fajl'] ?? '', 'PDF'); $size = size_of($d['fajl'] ?? '');
            $o .= '<li class="doc"><a href="' . e(file_url($d['fajl'] ?? '')) . '" data-dl target="_blank" rel="noopener"><span class="ico">' . e($typ) . '</span><span class="dt"><b>' . e($d['title']) . '</b><small>' . e($d['opis'] ?? '') . (!empty($d['opis']) ? ' · ' : '') . e($typ) . ($size ? ' · ' . e($size) : '') . '</small></span><span class="dlb" aria-hidden="true">' . DL . '</span></a></li>';
        } else $o .= '<li class="doc"><a href="' . e($d['id']) . '.html"><span class="ico n">' . $num . '</span>' . $txt . '<span class="dlb" aria-hidden="true">' . AR . '</span></a></li>';
    }
    return $o;
}

/* ---------- generisanje ---------- */
function render_tpl(string $tpl, array $vars): string {
    extract($vars);
    ob_start();
    include TPL_DIR . '/' . $tpl . '.php';
    return (string) ob_get_clean();
}

// napravi sve stranice; vraća listu napisanih fajlova
function build_all(): array {
    $db = load_all();
    $written = [];
    $out = function (string $file, string $html, int $base = 0) use (&$written) {
        if ($base) $html = preg_replace('/<head>/', '<head>\n<base href="/">', $html, 1);   // 404 se prikazuje na bilo kojoj adresi
        write_atomic(SITE_DIR . '/' . $file, $html); $written[] = $file;
    };
    foreach (['index', 'index-en', 'o-nama', 'o-nama-en', 'nasljedje', 'nasljedje-en', 'novosti', 'dokumenti', 'konkursi'] as $p)
        $out($p . '.html', render_tpl($p, ['db' => $db]));
    $out('zastita-podataka.html', render_tpl('legal', ['db' => $db, 'hub' => true, 'title' => 'Zaštita ličnih podataka',
        'naslov' => 'Zaštita<br>ličnih podataka',
        'lead' => 'Ovdje su na jednom mjestu svi dokumenti o tome kako KJP „ZOI’84“ OCS d.o.o. Sarajevo obrađuje i štiti lične podatke, te kako možete ostvariti svoja prava.',
        'content' => '<ul class="dlist">' . priv_items($db) . '</ul>']));
    $keep = ['zastita-podataka.html'];
    foreach ($db['privatnost'] as $d) {
        if (($d['tip'] ?? 'stranica') !== 'stranica' || !preg_match('/^[a-z0-9-]+$/', $d['id'])) continue;
        $out($d['id'] . '.html', render_tpl('legal', ['db' => $db, 'hub' => false, 'title' => $d['title'], 'datum' => $d['datum'] ?? '', 'content' => $d['body'] ?? '']));
        $keep[] = $d['id'] . '.html';
    }
    // stranice zaštite podataka koje više ne postoje
    $known = db_load('_privatnost_pages', []);
    foreach ($known as $f) if (!in_array($f, $keep, true) && preg_match('/^[a-z0-9-]+\.html$/', $f) && is_file(SITE_DIR . '/' . $f)) @unlink(SITE_DIR . '/' . $f);
    db_save('_privatnost_pages', $keep, false);
    $out('404.html', render_tpl('legal', ['db' => $db, 'hub' => true, 'title' => 'Stranica nije pronađena', 'naslov' => 'Stranica<br>nije pronađena',
        'lead' => 'Stranica koju tražite ne postoji ili je premještena.', 'content' => '<p><a class="btn" href="/">Na naslovnu ' . AR . '</a></p>']), 1);
    $out('sitemap.xml', sitemap($written));
    return $written;
}

function sitemap(array $files): string {
    $base = rtrim((string) (db_load('postavke', [])['adresa'] ?? 'https://zoi84.ba'), '/');
    $x = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($files as $f) if (substr($f, -5) === '.html' && $f !== '404.html')
        $x .= '  <url><loc>' . e($base . '/' . ($f === 'index.html' ? '' : $f)) . "</loc></url>\n";
    return $x . "</urlset>\n";
}
