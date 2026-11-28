#!/usr/bin/env python3
# linker3.py — 3a rodada: <a href="#"> mortos + aria-label/icones -> 3 orfas restantes
import re, glob, os, unicodedata

BTN = re.compile(r'<button\b([^>]*)>((?:(?!</button>).)*?)</button>', re.S)
ANC = re.compile(r'<a\b([^>]*href=["\']#["\'][^>]*)>((?:(?!</a>).)*?)</a>', re.S)

def sem_acento(s):
    return ''.join(c for c in unicodedata.normalize('NFD', s) if unicodedata.category(c) != 'Mn')

def norm(s):
    return sem_acento(' '.join(re.sub(r'<[^>]+>', ' ', s).split())).lower()

def alvo(h):  # ordem importa: mais especifico primeiro
    if 'comprovante' in h and ('vacina' in h or 'vacin' in h):
        return 'comprovante-vacinacao.php'
    if 'carteirinha' in h or 'carteira de vacin' in h:
        return 'carteirinha-mobile.php'
    if ('vacina' in h or 'vacin' in h) and any(p in h for p in ('registrar', 'registro', 'histor', 'adicionar', 'cadastrar', 'nova vacina')):
        return 'registro-vacina.php'
    return None

arquivos = sorted(glob.glob('*.php'))

for arq in arquivos:
    src = open(arq, encoding='utf-8').read()
    n0 = src

    def sub(m, tag):
        attrs, inner, orig = m.group(1), m.group(2), m.group(0)
        if 'onclick=' in attrs:                       # ja tem acao — nao mexe
            return orig
        h = norm(attrs + ' ' + inner)                 # attrs inclui aria-label/data-path
        url = alvo(h)
        if url is None or url == arq:                 # nunca liga a propria pagina
            return orig
        if tag == 'a':
            return '<a' + attrs + ' onclick="window.location.href=\'' + url + '\';return false;">' + inner + '</a>'
        return '<button' + attrs + ' onclick="window.location.href=\'' + url + '\'">' + inner + '</button>'

    src = ANC.sub(lambda m: sub(m, 'a'), src)
    src = BTN.sub(lambda m: sub(m, 'button'), src)
    if src != n0:
        open(arq, 'w', encoding='utf-8').write(src)
        print(f'  editado: {arq}')

# mapa-do-site.php: link flutuante no rodape de todas as paginas
foot = 'includes/footer.php'
if os.path.exists(foot):
    s = open(foot, encoding='utf-8').read()
    if 'mapa-do-site' not in s:
        link = ('\n<a href="mapa-do-site.php" style="position:fixed;bottom:10px;right:10px;z-index:9999;'
                'font-size:11px;opacity:.55;background:#fff;border:1px solid #e0dcd6;border-radius:999px;'
                'padding:4px 10px;color:#555;text-decoration:none">Mapa do site</a>\n')
        if '</body>' in s:
            s = s.replace('</body>', link + '</body>', 1)
        else:
            s += link
        open(foot, 'w', encoding='utf-8').write(s)
        print('  includes/footer.php: link flutuante "Mapa do site" adicionado')

# diagnostico: o que sobrou morto e fala de vacina/carteirinha/comprovante
print('\n=== DIAGNOSTICO (mortos de vacina/carteira/comprovante) ===')
achou = False
for arq in arquivos:
    src = open(arq, encoding='utf-8').read()
    for m in list(ANC.finditer(src)) + list(BTN.finditer(src)):
        attrs, inner = m.group(1), m.group(2)
        if 'onclick=' in attrs:
            continue
        h = norm(attrs + ' ' + inner)
        if any(c in h for c in ('vacina', 'vacin', 'carteirinha', 'carteira', 'comprovante', 'imuniza')):
            achou = True
            print(f'  {arq}: "{norm(inner)[:50]}"  [{attrs.strip()[:60]}]')
if not achou:
    print('  (nenhum)')

# medicao final ja atualizada
print('\n=== MEDICAO FINAL ===')
for f in arquivos:
    fontes = []
    for g in arquivos + sorted(glob.glob('includes/*.php')):
        if g == f:
            continue
        t = open(g, encoding='utf-8').read()
        if f'href="{f}"' in t or f"window.location.href='{f}'" in t:
            fontes.append(g)
    if not fontes:
        print(f'  ORFA: {f}')
print('  (fim — o que nao aparecer acima tem apontador)')
