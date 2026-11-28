#!/usr/bin/env python3
# linker2.py — 2ª rodada: liga botões mortos às páginas órfãs por palavras-chave (Cuidar+)
import re, glob, unicodedata

BTN = re.compile(r'<button\b([^>]*)>((?:(?!</button>).)*?)</button>', re.S)

def sem_acento(s):
    return ''.join(c for c in unicodedata.normalize('NFD', s)
                   if unicodedata.category(c) != 'Mn')

def norm(s):
    return sem_acento(' '.join(re.sub(r'<[^>]+>', ' ', s).split())).lower()

# (página órfã -> palavras no botão de origem) — ordem importa: específicos primeiro
ALVOS = [
    ('comprovante-vacinacao.php',   ['comprovante de vacinacao', 'comprovante de vacina']),
    ('comprovante-dose.php',        ['comprovante de dose', 'ver comprovante', 'emitir comprovante', 'comprovante']),
    ('registro-vacina.php',         ['registrar vacina', 'nova vacina', 'adicionar vacina']),
    ('registrar-dose-desktop.php',  ['registrar dose', 'nova dose']),
    ('carteirinha-mobile.php',      ['carteirinha', 'carteira de vacinacao', 'ver carteira']),
    ('afericao-temperatura.php',    ['aferir temperatura', 'afericao', 'medir temperatura', 'temperatura', 'febre']),
    ('prescricao-conduta.php',      ['protocolo de choque', 'ver protocolo', 'prescricao', 'conduta']),
    ('novo-compromisso-desktop.php',['novo compromisso', 'adicionar compromisso', 'novo evento', 'agendar']),
    ('rotina-tempo-real-mobile.php',['tempo real']),
    ('perfil-crianca.php',          ['perfil completo', 'ver perfil', 'pre-visualizar perfil', 'editar perfil']),
    ('cadastro-crianca-desktop.php',['cadastrar crianca', 'adicionar crianca', 'nova crianca']),
]

def processar(arq, src):
    alvo_agenda = 'agenda-semanal-desktop.php' if 'desktop' in arq else 'agenda-semanal-mobile.php'
    feitos = {}
    def repl(m):
        attrs, inner, orig = m.group(1), m.group(2), m.group(0)
        if 'onclick=' in attrs:          # já tem ação — não mexe
            return orig
        hay = norm(attrs + ' ' + inner)
        if 'exportar' in hay and 'pdf' in hay:   # Exportar PDF -> diálogo de imprimir/salvar PDF
            feitos['window.print()'] = feitos.get('window.print()', 0) + 1
            return '<button' + attrs + ' onclick="window.print()">' + inner + '</button>'
        url = None
        for pagina, pals in ALVOS:
            if pagina != arq and any(p in hay for p in pals):   # nunca liga a própria página
                url = pagina
                break
        if url is None and 'agenda' in hay and alvo_agenda != arq:
            url = alvo_agenda
        if url is None:
            return orig
        feitos[url] = feitos.get(url, 0) + 1
        return '<button' + attrs + ' onclick="window.location.href=\'' + url + '\'">' + inner + '</button>'
    return BTN.sub(repl, src), feitos

tot, linhas = {}, []
for arq in sorted(glob.glob('*.php')):
    src = open(arq, encoding='utf-8').read()
    novo, feitos = processar(arq, src)
    if novo != src:
        open(arq, 'w', encoding='utf-8').write(novo)
        for pagina, k in feitos.items():
            linhas.append(f"  {k}x  {arq}  ->  {pagina}")
            tot[pagina] = tot.get(pagina, 0) + k

print("=== LIGACOES FEITAS ===")
print('\n'.join(linhas) if linhas else '  (nenhuma — nada casou)')
print()
print("=== COBERTURA DAS 12 ORFAS ===")
ORFAS = ['afericao-temperatura.php','agenda-semanal-desktop.php','cadastro-crianca-desktop.php',
         'carteirinha-mobile.php','comprovante-dose.php','comprovante-vacinacao.php',
         'novo-compromisso-desktop.php','perfil-crianca.php','prescricao-conduta.php',
         'registrar-dose-desktop.php','registro-vacina.php','rotina-tempo-real-mobile.php']
for p in ORFAS:
    print(f"  {'OK   ' if tot.get(p) else 'ZERO '} {p}: {tot.get(p, 0)} botao(oes) ligado(s)")
