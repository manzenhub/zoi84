# Jednokratna migracija: Eleventy izvor (src/) -> PHP verzija za Plesk (plesk/)
import json, re, subprocess, os, glob, shutil, html
R = '/home/claude/zoi84/'
P = R + 'plesk/'
D = P + 'admin/data/'
T = P + 'admin/templates/'

def head(path):  # zadnja commitana verzija (bez lokalnih skica)
    return subprocess.check_output(['git', '-C', R, 'show', 'HEAD:' + path]).decode()

def fm(path):
    s = open(path, encoding='utf-8').read()
    m = re.match(r'---\n(.*?)\n---\n?(.*)', s, re.S)
    meta = {}
    import yaml
    meta = yaml.safe_load(m.group(1)) or {}
    for k, v in list(meta.items()):
        if hasattr(v, 'isoformat'): meta[k] = v.isoformat()[:10]
    return meta, m.group(2).strip()

def save(name, data):
    with open(D + name + '.json.php', 'w', encoding='utf-8') as f:
        f.write('<?php exit; ?>\n' + json.dumps(data, ensure_ascii=False, indent=1))

def slug(p): return os.path.splitext(os.path.basename(p))[0]

# ---------- sadržaj ----------
nov = []
for f in sorted(glob.glob(R + 'src/novosti/*.md')):
    m, b = fm(f)
    nov.append({'id': slug(f), 'title': m['title'], 'date': str(m['date'])[:10], 'vrsta': m.get('vrsta', 'novost'),
                'body': b, 'dokumenti': [d for d in (m.get('dokumenti') or []) if d]})
save('novosti', nov)

kon = []
for f in sorted(glob.glob(R + 'src/natjecaji/*.md')):
    m, b = fm(f)
    kon.append({'id': slug(f), 'title': m['title'], 'vrsta': m.get('vrsta', 'zap'), 'date': str(m['date'])[:10], 'rok': str(m['rok'])[:10],
                'sazetak': m.get('sazetak', ''), 'body': b, 'dokumenti': [d for d in (m.get('dokumenti') or []) if d]})
save('konkursi', kon)

dok = []
for f in sorted(glob.glob(R + 'src/dokumenti/*.md')):
    m, b = fm(f)
    files = [x for x in (m.get('fajlovi') or []) if x and x.get('fajl')]
    if not files and m.get('fajl'): files = [{'fajl': m['fajl'], 'naziv': ''}]
    e = {'id': slug(f), 'title': m['title'], 'kategorija': m['kategorija'], 'date': str(m['date'])[:10], 'fajlovi': files}
    if not files:  # probni unosi bez fajla: zadrži prikaz vrste i veličine
        e['tip'] = m.get('tip', 'PDF'); e['velicina'] = m.get('velicina', '')
    dok.append(e)
save('dokumenti', dok)

ul = []
for f in sorted(glob.glob(R + 'src/ulaganja/*.md')):
    m, _ = fm(f)
    ul.append({'id': slug(f), 'title': m['title'], 'centar': m['centar'], 'godina': int(m['godina']), 'redoslijed': m.get('redoslijed') or 99,
               'opis': m.get('opis', ''), 'title_en': m.get('title_en', ''), 'opis_en': m.get('opis_en', '')})
save('ulaganja', ul)

pri = []
for f in sorted(glob.glob(R + 'src/privatnost/*.md')):
    m, b = fm(f)
    e = {'id': slug(f), 'title': m['title'], 'redoslijed': m.get('redoslijed', 99), 'tip': m.get('tip', 'stranica'),
         'opis': m.get('opis', ''), 'datum': str(m.get('datum') or '')[:10], 'fajl': m.get('fajl', ''), 'body': ''}
    if e['tip'] == 'stranica':  # tekst kao HTML iz izgrađene stranice
        h = open(R + '_site/' + e['id'] + '.html', encoding='utf-8').read()
        a = h.index('<article class="prose">') + len('<article class="prose">'); z = h.index('</article>', a)
        body = h[a:z].replace('<div class="tw">', '').replace('</table></div>', '</table>').strip()
        e['body'] = body
    pri.append(e)
save('privatnost', pri)

for n in ['uprava', 'kategorije', 'vrste']:
    save(n, json.load(open(R + 'src/_data/' + n + '.json', encoding='utf-8')))

# ---------- predlošci ----------
REG = {
 '{{ collections.novosti | newsJson(9) | safe }}': '<?= news_json($db, 9) ?>',
 '{{ collections.novosti | newsChips | safe }}': '<?= news_chips($db) ?>',
 '{{ collections.novosti | newsCards | safe }}': '<?= news_cards($db) ?>',
 '{{ collections.natjecaji | natCards | safe }}': '<?= nat_cards($db) ?>',
 '{{ collections.dokumenti | docSide(kategorije) | safe }}': '<?= doc_side($db) ?>',
 '{{ collections.dokumenti | docCount }}': '<?= doc_count($db) ?>',
 '{{ collections.dokumenti | docYears | safe }}': '<?= doc_years($db) ?>',
 '{{ collections.dokumenti | docSections(kategorije) | safe }}': '<?= doc_sections($db) ?>',
 '{{ collections.ulaganja | invItems("bjelasnica", "bs") | safe }}': "<?= inv_items($db, 'bjelasnica', 'bs') ?>",
 '{{ collections.ulaganja | invItems("zetra", "bs") | safe }}': "<?= inv_items($db, 'zetra', 'bs') ?>",
 '{{ collections.ulaganja | invItems("bjelasnica", "en") | safe }}': "<?= inv_items($db, 'bjelasnica', 'en') ?>",
 '{{ collections.ulaganja | invItems("zetra", "en") | safe }}': "<?= inv_items($db, 'zetra', 'en') ?>",
 '{{ uprava | uprDirektor("bs") | safe }}': "<?= upr_direktor($db, 'bs') ?>",
 '{{ uprava | uprDirektor("en") | safe }}': "<?= upr_direktor($db, 'en') ?>",
 '{{ uprava.shema | uprShema("bs") | safe }}': "<?= upr_shema($db, 'bs') ?>",
 '{{ uprava.shema | uprShema("en") | safe }}': "<?= upr_shema($db, 'en') ?>",
}
def conv(src):
    s = re.sub(r'^---\n.*?\n---\n', '', src, flags=re.S)
    for k, v in REG.items(): s = s.replace(k, v)
    s = s.replace('{% raw %}', '').replace('{% endraw %}', '')
    assert '{{' not in s and '{%' not in s, re.findall(r'\{[{%].{0,60}', s)[:3]
    return s
for f in ['index', 'index-en', 'o-nama', 'o-nama-en', 'nasljedje', 'nasljedje-en', 'novosti', 'dokumenti', 'konkursi']:
    open(T + f + '.php', 'w', encoding='utf-8').write(conv(head('src/' + f + '.njk')))

# layout za zaštitu podataka
s = head('src/_includes/legal.njk')
s = s.replace('{{ title }}{% raw %} – ZOI', "<?= e($title) ?>{% raw %} – ZOI", 1)
s = s.replace('{% if hub %}', '<?php if (!empty($hub)): ?>').replace('{{ naslov | safe }}', '<?= $naslov ?>').replace('{{ lead }}', '<?= e($lead) ?>')
s = s.replace('{{ content | safe }}', '<?= $content ?>').replace('{% else %}', '<?php else: ?>')
s = s.replace('<h1 class="h">{{ title }}</h1>', '<h1 class="h"><?= e($title) ?></h1>')
s = s.replace('{% if datum %}<p class="lead">Datum objavljivanja: {{ datum | bsDatum }}</p>{% endif %}', '<?php if (!empty($datum)): ?><p class="lead">Datum objavljivanja: <?= bs_date($datum) ?></p><?php endif; ?>')
s = s.replace('{{ content | tables | safe }}', '<?= wrap_tables($content) ?>').replace('{% endif %}', '<?php endif; ?>')
s = s.replace('{% raw %}', '').replace('{% endraw %}', '')
assert '{{' not in s and '{%' not in s, re.findall(r'\{[{%].{0,60}', s)[:3]
open(T + 'legal.php', 'w', encoding='utf-8').write(s)

# statični fajlovi
for d in ['img', 'js', 'fonts', 'models', 'uploads']:
    shutil.rmtree(P + d, ignore_errors=True); shutil.copytree(R + 'src/' + d, P + d)
for f in ['logo-src.svg', 'robots.txt']:
    shutil.copy(R + 'src/' + f, P + f)
print('ok', len(nov), len(kon), len(dok), len(ul), len(pri))
