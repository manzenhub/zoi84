<?php
// Admin: definicije sekcija, forme, spremanje, upload fajlova, čišćenje HTML-a.
declare(strict_types=1);

const UPLOAD_EXT = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'odt', 'ods', 'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'webp', 'zip'];
const UPLOAD_MAX = 30 * 1024 * 1024;

function sections(array $db): array {
    $kat = []; foreach ($db['kategorije'] as $c) $kat[$c['id']] = $c['naziv'];
    return [
        'novosti' => ['label' => 'Novosti i obavijesti', 'one' => 'novost', 'list' => ['title' => 'Naslov', 'date' => 'Datum', 'vrsta' => 'Vrsta'], 'sort' => 'date', 'fields' => [
            ['title', 'Naslov', 'text', ['req' => 1]],
            ['date', 'Datum objave', 'date', ['req' => 1]],
            ['vrsta', 'Vrsta objave', 'select', ['opts' => $db['vrste']['novosti']]],
            ['body', 'Tekst objave', 'textarea', ['rows' => 10, 'help' => 'Prazan red između paragrafa pravi novi paragraf. Prvi paragraf je uvod.']],
            ['dokumenti', 'Prilozi', 'rows', ['cols' => [['naziv', 'Naziv priloga', 'text'], ['fajl', 'Fajl', 'file']]]],
        ]],
        'konkursi' => ['label' => 'Konkursi i javni pozivi', 'one' => 'konkurs', 'list' => ['title' => 'Naslov', 'date' => 'Objavljeno', 'rok' => 'Rok'], 'sort' => 'date', 'fields' => [
            ['title', 'Naslov', 'text', ['req' => 1]],
            ['vrsta', 'Vrsta', 'select', ['opts' => $db['vrste']['natjecaji']]],
            ['date', 'Datum objave', 'date', ['req' => 1]],
            ['rok', 'Rok za prijave', 'date', ['req' => 1, 'help' => 'Nakon roka konkurs sam prelazi u Zatvorene.']],
            ['sazetak', 'Kratki opis (na kartici)', 'textarea', ['rows' => 3]],
            ['body', 'Detaljan tekst (u prozoru „Detaljnije“)', 'textarea', ['rows' => 10, 'help' => 'Prazan red između paragrafa pravi novi paragraf.']],
            ['dokumenti', 'Dokumentacija', 'rows', ['cols' => [['naziv', 'Naziv dokumenta', 'text'], ['fajl', 'Fajl', 'file']]]],
        ]],
        'dokumenti' => ['label' => 'Dokumenti', 'one' => 'dokument', 'list' => ['title' => 'Naziv', 'kategorija' => 'Kategorija', 'date' => 'Datum'], 'sort' => 'date', 'fields' => [
            ['title', 'Naziv dokumenta ili grupe', 'text', ['req' => 1]],
            ['kategorija', 'Kategorija', 'select', ['opts' => $kat]],
            ['date', 'Datum', 'date', ['req' => 1]],
            ['fajlovi', 'Fajlovi', 'rows', ['help' => 'Svaki fajl se prikazuje kao zaseban dokument. Ako je naziv prazan: za jedan fajl koristi se naziv gore, za više fajlova ime fajla. Vrsta i veličina se računaju same.',
                'cols' => [['fajl', 'Fajl', 'file'], ['naziv', 'Naziv (neobavezno)', 'text']]]],
        ]],
        'ulaganja' => ['label' => 'Kapitalna ulaganja', 'one' => 'projekat', 'list' => ['title' => 'Naziv', 'centar' => 'Centar', 'godina' => 'Godina'], 'sort' => 'godina', 'fields' => [
            ['title', 'Naziv projekta', 'text', ['req' => 1]],
            ['centar', 'Olimpijski centar', 'select', ['opts' => ['bjelasnica' => 'Bjelašnica – Igman', 'zetra' => 'Zetra']]],
            ['godina', 'Godina', 'number', ['req' => 1]],
            ['redoslijed', 'Redoslijed unutar iste godine', 'number', ['help' => 'Neobavezno. Manji broj ide prvi.']],
            ['opis', 'Opis (u prozoru)', 'textarea', ['rows' => 6, 'help' => 'Prazan red između paragrafa pravi novi paragraf.']],
            ['title_en', 'Naziv (engleski)', 'text', []],
            ['opis_en', 'Opis (engleski)', 'textarea', ['rows' => 6]],
        ]],
        'privatnost' => ['label' => 'Zaštita ličnih podataka', 'one' => 'dokument', 'list' => ['title' => 'Naziv', 'tip' => 'Vrsta', 'redoslijed' => 'Redoslijed'], 'sort' => 'redoslijed', 'asc' => 1, 'fields' => [
            ['title', 'Naziv dokumenta', 'text', ['req' => 1]],
            ['redoslijed', 'Redoslijed u listi', 'number', []],
            ['tip', 'Vrsta', 'select', ['opts' => ['stranica' => 'Tekst na stranici', 'fajl' => 'Fajl za preuzimanje', 'uskoro' => 'U pripremi (bez linka)']]],
            ['opis', 'Kratak opis (u listi)', 'text', []],
            ['datum', 'Datum objavljivanja (neobavezno)', 'date', []],
            ['fajl', 'Fajl (za vrstu „Fajl za preuzimanje“)', 'file', []],
            ['body', 'Tekst dokumenta (za vrstu „Tekst na stranici“)', 'rich', []],
        ]],
    ];
}

function flash(string $msg, string $type = 'ok'): void { $_SESSION['flash'] = [$type, $msg]; }
function redirect(string $q): void { header('Location: ./' . ($q ? '?' . $q : '')); exit; }

function slugify(string $s, int $max = 60): string {
    $s = strtr($s, ['đ' => 'dj', 'Đ' => 'Dj', 'č' => 'c', 'ć' => 'c', 'š' => 's', 'ž' => 'z', 'Č' => 'C', 'Ć' => 'C', 'Š' => 'S', 'Ž' => 'Z']);
    if (function_exists('iconv')) $s = (string) @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
    $s = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-');
    return substr($s, 0, $max) ?: 'stavka';
}

/* ---------- upload ---------- */
function handle_upload(array $f, string $section): ?string {
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) throw new RuntimeException('Fajl „' . e($f['name']) . '“ je veći od dozvoljenih ' . e(ini_get('upload_max_filesize')) . ' na serveru.');
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload nije uspio.');
    if ($f['size'] > UPLOAD_MAX) throw new RuntimeException('Fajl je veći od 30 MB.');
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, UPLOAD_EXT, true)) throw new RuntimeException('Ova vrsta fajla nije dozvoljena: .' . e($ext));
    if (function_exists('finfo_open')) {
        $mime = (string) finfo_file(finfo_open(FILEINFO_MIME_TYPE), $f['tmp_name']);
        if (preg_match('~(php|x-httpd|javascript|html|x-sh|x-executable)~i', $mime)) throw new RuntimeException('Sadržaj fajla nije dozvoljen.');
    }
    $dir = UPLOAD_DIR . '/' . $section;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $base = slugify(pathinfo($f['name'], PATHINFO_FILENAME), 80);
    $name = $base . '.' . $ext; $n = 2;
    while (is_file($dir . '/' . $name)) $name = $base . '-' . $n++ . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) throw new RuntimeException('Ne mogu spremiti fajl na server.');
    @chmod($dir . '/' . $name, 0644);
    return '/uploads/' . $section . '/' . $name;
}

/* ---------- čišćenje HTML-a iz uređivača teksta ---------- */
function clean_html(string $html): string {
    $allowed = ['p' => [], 'h2' => [], 'h3' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'ul' => [], 'ol' => [], 'li' => [], 'br' => [],
        'a' => ['href'], 'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [], 'th' => [], 'td' => []];
    if (!class_exists('DOMDocument')) return strip_tags($html, '<' . implode('><', array_keys($allowed)) . '>');
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8"><div id="r">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    $root = $doc->getElementById('r');
    $walk = function (DOMNode $n) use (&$walk, $allowed, $doc) {
        foreach (iterator_to_array($n->childNodes) as $c) {
            if ($c instanceof DOMElement) {
                $tag = strtolower($c->tagName);
                $walk($c);
                if (in_array($tag, ['script', 'style', 'iframe', 'object'], true)) { $n->removeChild($c); continue; }
                if (!isset($allowed[$tag])) {                     // nepoznat tag: zadrži sadržaj, makni tag
                    while ($c->firstChild) $n->insertBefore($c->firstChild, $c);
                    $n->removeChild($c); continue;
                }
                foreach (iterator_to_array($c->attributes) as $a) {
                    $ok = in_array($a->name, $allowed[$tag], true) && !($a->name === 'href' && !preg_match('~^(https?:|mailto:|/|#)~i', trim($a->value)));
                    if (!$ok) $c->removeAttribute($a->name);
                }
            } elseif ($c instanceof DOMComment) $n->removeChild($c);
        }
    };
    $walk($root);
    $out = '';
    foreach ($root->childNodes as $c) $out .= $doc->saveHTML($c);
    return trim(str_replace(['<b>', '</b>', '<i>', '</i>'], ['<strong>', '</strong>', '<em>', '</em>'], $out));
}

/* ---------- forma ---------- */
function field_html(array $f, array $item, string $section): string {
    [$name, $label, $type, $o] = $f;
    $v = $item[$name] ?? '';
    $req = !empty($o['req']) ? ' required' : '';
    $help = !empty($o['help']) ? '<small>' . e($o['help']) . '</small>' : '';
    $h = '<div class="f f-' . $type . '"><label for="f_' . $name . '">' . e($label) . (!empty($o['req']) ? ' *' : '') . '</label>';
    switch ($type) {
        case 'text': $h .= '<input id="f_' . $name . '" name="' . $name . '" value="' . e($v) . '"' . $req . '>'; break;
        case 'number': $h .= '<input type="number" id="f_' . $name . '" name="' . $name . '" value="' . e($v) . '"' . $req . '>'; break;
        case 'date': $h .= '<input type="date" id="f_' . $name . '" name="' . $name . '" value="' . e(iso_day($v ?: '') ?: '') . '"' . $req . '>'; break;
        case 'textarea': $h .= '<textarea id="f_' . $name . '" name="' . $name . '" rows="' . ($o['rows'] ?? 5) . '"' . $req . '>' . e($v) . '</textarea>'; break;
        case 'select':
            $h .= '<select id="f_' . $name . '" name="' . $name . '">';
            foreach ($o['opts'] as $k => $l) $h .= '<option value="' . e($k) . '"' . ((string) $k === (string) $v ? ' selected' : '') . '>' . e($l) . '</option>';
            $h .= '</select>'; break;
        case 'file':
            $h .= file_input($name, $name . '__file', (string) $v); break;
        case 'rich':
            $h .= '<div class="rt"><div class="rtb">'
                . '<button type="button" data-c="formatBlock" data-v="p">Tekst</button><button type="button" data-c="formatBlock" data-v="h2">Naslov</button><button type="button" data-c="formatBlock" data-v="h3">Podnaslov</button>'
                . '<button type="button" data-c="bold"><b>B</b></button><button type="button" data-c="italic"><i>I</i></button>'
                . '<button type="button" data-c="insertUnorderedList">• Lista</button><button type="button" data-c="insertOrderedList">1. Lista</button>'
                . '<button type="button" data-c="createLink">Link</button><button type="button" data-c="unlink">Ukloni link</button></div>'
                . '<div class="rte" contenteditable="true">' . $v . '</div><textarea name="' . $name . '" hidden>' . e($v) . '</textarea></div>'; break;
        case 'rows':
            $rows = is_array($v) ? $v : [];
            $h .= '<div class="rows" data-name="' . $name . '">';
            $tpl = function ($i, $r) use ($name, $o) {
                $x = '<div class="row">';
                foreach ($o['cols'] as [$cn, $cl, $ct]) {
                    $x .= '<div class="rc"><span>' . e($cl) . '</span>';
                    $x .= $ct === 'file' ? file_input($name . '[' . $i . '][' . $cn . ']', $name . '__' . $i . '__' . $cn, (string) ($r[$cn] ?? ''))
                        : '<input name="' . $name . '[' . $i . '][' . $cn . ']" value="' . e($r[$cn] ?? '') . '">';
                    $x .= '</div>';
                }
                return $x . '<div class="ra"><button type="button" class="up" title="Gore">↑</button><button type="button" class="down" title="Dolje">↓</button><button type="button" class="del" title="Ukloni">✕</button></div></div>';
            };
            foreach ($rows as $i => $r) $h .= $tpl($i, $r);
            $h .= '</div><template>' . $tpl('__i__', []) . '</template><button type="button" class="btn2 add">+ Dodaj</button>'; break;
    }
    return $h . $help . '</div>';
}
function file_input(string $keepName, string $fileName, string $cur): string {
    $h = '<div class="fi">';
    if ($cur) $h .= '<a href="' . e(file_url($cur)) . '" target="_blank" rel="noopener">' . e(basename($cur)) . '</a>';
    return $h . '<input type="hidden" name="' . $keepName . '" value="' . e($cur) . '"><input type="file" name="' . $fileName . '" accept=".' . implode(',.', UPLOAD_EXT) . '"><small>Najviše ' . e(ini_get('upload_max_filesize')) . ' po fajlu.</small></div>';
}

/* ---------- spremanje stavke iz forme ---------- */
function item_from_post(array $sec, string $section, array $old): array {
    $it = $old;
    foreach ($sec['fields'] as [$name, $label, $type, $o]) {
        switch ($type) {
            case 'number': $it[$name] = ($_POST[$name] ?? '') === '' ? '' : (int) $_POST[$name]; break;
            case 'date': $it[$name] = iso_day($_POST[$name] ?? '') ?: ''; break;
            case 'rich': $it[$name] = clean_html((string) ($_POST[$name] ?? '')); break;
            case 'file':
                $up = handle_upload($_FILES[$name . '__file'] ?? ['error' => UPLOAD_ERR_NO_FILE], $section);
                $it[$name] = $up ?? trim((string) ($_POST[$name] ?? '')); break;
            case 'rows':
                $rows = [];
                foreach ((array) ($_POST[$name] ?? []) as $i => $r) {
                    $row = [];
                    foreach ($o['cols'] as [$cn, $cl, $ct]) {
                        if ($ct === 'file') {
                            $fk = $name . '__' . $i . '__' . $cn;
                            $up = handle_upload($_FILES[$fk] ?? ['error' => UPLOAD_ERR_NO_FILE], $section);
                            $row[$cn] = $up ?? trim((string) ($r[$cn] ?? ''));
                        } else $row[$cn] = trim((string) ($r[$cn] ?? ''));
                    }
                    if (implode('', $row) !== '') $rows[] = $row;
                }
                $it[$name] = $rows; break;
            default: $it[$name] = trim(str_replace("\r\n", "\n", (string) ($_POST[$name] ?? '')));
        }
        if (!empty($o['req']) && ($it[$name] === '' || $it[$name] === null)) throw new RuntimeException('Polje „' . $label . '“ je obavezno.');
    }
    if ($section === 'dokumenti' && !empty($it['fajlovi'])) unset($it['tip'], $it['velicina']);
    return $it;
}

function new_id(array $list, array $it, string $section): string {
    $base = $section === 'privatnost' ? slugify($it['title'], 50) : (($it['date'] ?? '') ? $it['date'] . '-' : '') . slugify($it['title']);
    if ($section === 'ulaganja') $base = ($it['centar'] ?? '') . '-' . slugify($it['title']);
    $ids = array_column($list, 'id'); $id = $base; $n = 2;
    $reserved = ['index', 'index-en', 'o-nama', 'o-nama-en', 'nasljedje', 'nasljedje-en', 'novosti', 'dokumenti', 'konkursi', 'zastita-podataka', '404', 'sitemap'];
    while (in_array($id, $ids, true) || ($section === 'privatnost' && in_array($id, $reserved, true))) $id = $base . '-' . $n++;
    return $id;
}

/* ---------- uprava: shema u tekstualnom obliku ---------- */
function shema_to_text(array $shema): string {
    $out = [];
    foreach ($shema as $r) {
        $lvl = [];
        foreach ($r['tijela'] ?? [] as $t) {
            $b = '# ' . $t['naziv'] . (!empty($t['naziv_en']) ? ' | ' . $t['naziv_en'] : '');
            foreach ($t['clanovi'] ?? [] as $c) $b .= "\n" . $c['ime'] . ' | ' . ($c['funkcija'] ?? '') . ' | ' . ($c['funkcija_en'] ?? '');
            $lvl[] = $b;
        }
        $out[] = implode("\n\n", $lvl);
    }
    return implode("\n\n---\n\n", $out);
}
function text_to_shema(string $txt): array {
    $shema = [];
    foreach (preg_split('/^\s*-{3,}\s*$/m', str_replace("\r\n", "\n", $txt)) as $lvl) {
        $tijela = []; $cur = null;
        foreach (explode("\n", $lvl) as $line) {
            $line = trim($line);
            if ($line === '') continue;
            if (substr($line, 0, 1) === '#') {
                if ($cur) $tijela[] = $cur;
                $p = array_map('trim', explode('|', ltrim($line, "# ")));
                $cur = ['naziv' => $p[0], 'naziv_en' => $p[1] ?? '', 'clanovi' => []];
            } elseif ($cur) {
                $p = array_map('trim', explode('|', $line));
                $cur['clanovi'][] = ['ime' => $p[0], 'funkcija' => $p[1] ?? '', 'funkcija_en' => $p[2] ?? ''];
            }
        }
        if ($cur) $tijela[] = $cur;
        if ($tijela) $shema[] = ['tijela' => $tijela];
    }
    return $shema;
}
