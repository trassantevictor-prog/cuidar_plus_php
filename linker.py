#!/usr/bin/env python3
# linker.py — liga botões mortos às páginas órfãs (Cuidar+)
import re

BTN = re.compile(r'<button\b([^>]*)>((?:(?!</button>).)*?)</button>', re.S)

def norm(s):
    return ' '.join(re.sub(r'<[^>]+>', ' ', s).split())

def ligar(arq, modo, alvo, url):
    src = open(arq, encoding='utf-8').read()
    n = 0
    def repl(m):
        nonlocal n
        attrs, inner = m.group(1), m.group(2)
        if 'onclick=' in attrs:
            return m.group(0)
        hay = norm(attrs) if modo == 'aria' else norm(inner)
        if alvo.lower() not in hay.lower():
            return m.group(0)
        n += 1
        return '<button' + attrs + ' onclick="window.location.href=\'' + url + '\'">' + inner + '</button>'
    open(arq, 'w', encoding='utf-8').write(BTN.sub(repl, src))
    return n

MAPA = [
    ("painel-inicio-mobile.php", "texto", "Cadastrar Criança", "cadastro-crianca-desktop.php"),
    ("painel-inicio-mobile.php", "texto", "Adicionar Criança", "cadastro-crianca-desktop.php"),
    ("painel-inicio-mobile.php", "texto", "Checklist de Hoje", "rotina-diaria-mobile.php"),
    ("painel-inicio-mobile.php", "texto", "Nova Atividade", "rotina-diaria-mobile.php"),
    ("lista-criancas-mobile.php", "aria", "Ações rápidas para Sofia", "perfil-crianca.php"),
    ("lista-criancas-mobile.php", "aria", "Ações rápidas para Pedro", "perfil-crianca.php"),
    ("rotina-diaria-mobile.php", "aria", "Adicionar outra criança", "cadastro-crianca-desktop.php"),
]

falhas = []
for arq, modo, alvo, url in MAPA:
    try:
        k = ligar(arq, modo, alvo, url)
    except FileNotFoundError:
        print(f"FALTA   {arq} (não está nesta pasta)")
        continue
    print(f"{'OK  ' if k else 'ZERO'} {k}x  {arq}: '{alvo}' -> {url}")
    if k == 0:
        falhas.append(f"{arq}: {alvo}")

# 1) FAB "Adicionar Criança" da lista (era href="#")
src = open("lista-criancas-mobile.php", encoding="utf-8").read()
src, k = re.subn(r'(data-path="cadastrar-crianca" href=")#(")', r'\1cadastro-crianca-desktop.php\2', src)
open("lista-criancas-mobile.php", "w", encoding="utf-8").write(src)
print(f"{'OK  ' if k else 'ZERO'} {k}x  lista-criancas-mobile.php: FAB 'Adicionar Criança' -> cadastro-crianca-desktop.php")
if k == 0: falhas.append("FAB da lista")

# 2) Selo "Em dia" da rotina vira link para a rotina em tempo real
src = open("rotina-diaria-mobile.php", encoding="utf-8").read()
src, k = re.subn(r'(<span class="inline-flex items-center px-2 py-0\.5 rounded-full bg-secondary-container/40[^"]*">\s*Em dia\s*</span>)',
                 r'<a href="rotina-tempo-real-mobile.php" class="shrink-0">\1</a>', src)
open("rotina-diaria-mobile.php", "w", encoding="utf-8").write(src)
print(f"{'OK  ' if k else 'ZERO'} {k}x  rotina-diaria-mobile.php: selo 'Em dia' -> rotina-tempo-real-mobile.php")
if k == 0: falhas.append("selo Em dia")

print()
print("=== RESUMO ===")
print("Tudo ligado!" if not falhas else f"ATENÇÃO: {len(falhas)} item(ns) sem acerto — reveja acima.")
