#!/usr/bin/env python3
"""Gate editorial: compara uma pauta com os titulos publicos do WordPress.

Sem bibliotecas externas, credenciais ou chamadas a APIs pagas.
Resultado é um ALERTA de similaridade, nao um julgamento definitivo da intencao.
"""
from __future__ import annotations

import argparse
import html
import json
import re
import sys
import unicodedata
from datetime import datetime, timezone
from difflib import SequenceMatcher
from pathlib import Path
from urllib.error import HTTPError, URLError
from urllib.parse import urlencode
from urllib.request import Request, urlopen

DEFAULT_SITE = "https://blogdemarketingdigital.com.br"
STOP = {
    "como", "para", "por", "que", "uma", "uns", "das", "dos", "com", "sem",
    "sua", "seus", "suas", "meu", "minha", "qual", "quais", "esse", "essa",
    "sobre", "entre", "mais", "menos", "guia", "tutorial", "completo",
    "completa", "atualizado", "atualizada", "passo", "passos", "hoje",
    "2024", "2025", "2026", "2027", "2028", "esta", "este", "isso",
    "voce", "pode", "fazer", "novo", "nova", "brasil", "blog",
}
LINK_LIMIT = 7


def plain(s: object) -> str:
    if isinstance(s, dict):
        s = s.get("rendered", s.get("raw", ""))
    return html.unescape(re.sub(r"<[^>]*>", " ", str(s or ""))).strip()


def normalize(s: object) -> str:
    text = unicodedata.normalize("NFKD", plain(s).lower())
    text = "".join(c for c in text if not unicodedata.combining(c))
    return re.sub(r"\s+", " ", re.sub(r"[^a-z0-9]+", " ", text)).strip()


def tokens(s: object) -> set[str]:
    return {t for t in normalize(s).split() if len(t) >= 3 and t not in STOP}


def score(topic: str, title: str) -> tuple[float, int]:
    a, b = tokens(topic), tokens(title)
    if not a or not b:
        return 0.0, 0
    shared = len(a & b)
    jaccard = shared / len(a | b)
    coverage = shared / min(len(a), len(b))
    order = SequenceMatcher(None, normalize(topic), normalize(title)).ratio()
    return round(max(jaccard, coverage * 0.82, order * 0.65), 3), shared


def classify(topic: str, posts: list[dict]) -> dict:
    matches = []
    for p in posts:
        title = plain(p.get("title"))
        if not title:
            continue
        similarity, shared = score(topic, title)
        exact = normalize(topic) == normalize(title)
        if exact or (shared >= 3 and similarity >= 0.52):
            matches.append({
                "title": title,
                "url": p.get("link", ""),
                "post_id": p.get("id"),
                "similarity_heuristic": similarity,
                "shared_terms": shared,
                "exact_title": exact,
            })
    matches.sort(key=lambda x: (x["exact_title"], x["similarity_heuristic"]), reverse=True)
    status = "EXISTS" if matches and matches[0]["exact_title"] else "REVIEW" if matches else "NEW"
    return {
        "status": status,
        "proposed_title": topic,
        "note": (
            "EXISTS: titulo igual. Priorize a URL existente."
            if status == "EXISTS" else
            "REVIEW: possivel sobreposicao; valide intencao, SERP e GSC antes de criar."
            if status == "REVIEW" else
            "NEW: nao surgiu titulo semelhante. Ainda confirme intencao e canibalizacao por conteudo."
        ),
        "matches": matches[:LINK_LIMIT],
        "scanned_posts": len(posts),
    }


def fetch_posts(site: str, max_pages: int = 15) -> list[dict]:
    site = site.rstrip("/")
    if site != DEFAULT_SITE:
        raise ValueError("Domino nao autorizado pelo perfil editorial do projeto.")
    posts: list[dict] = []
    for page in range(1, max_pages + 1):
        url = site + "/wp-json/wp/v2/posts?" + urlencode({
            "per_page": 100, "page": page, "status": "publish",
            "_fields": "id,title,slug,link,date,status",
        })
        req = Request(url, headers={"User-Agent": "BMD-SEO-Inventory/1.0", "Accept": "application/json"})
        try:
            with urlopen(req, timeout=20) as response:
                if response.geturl().split("/wp-json/", 1)[0].rstrip("/") != site:
                    raise RuntimeError("Redirecionamento inesperado: inventario cancelado.")
                items = json.load(response)
                if not isinstance(items, list):
                    raise ValueError("Resposta do WordPress nao e uma lista.")
                posts.extend(items)
                total_pages = int(response.headers.get("X-WP-TotalPages", "0"))
        except HTTPError as exc:
            if exc.code == 400 and page > 1 and posts and not total_pages:
                break
            raise RuntimeError(f"WordPress retornou HTTP {exc.code}; nao liberar publicacao.")
        except (URLError, TimeoutError, ValueError) as exc:
            raise RuntimeError(f"Falha no inventario WordPress: {exc}; nao liberar publicacao.")
        if total_pages and page >= total_pages:
            break
        if len(items) < 100:
            break
    else:
        raise RuntimeError("Inventario ultrapassou limite de paginas; aumente --max-pages.")
    if not posts:
        raise RuntimeError("Inventario vazio: diagnosticar antes de liberar nova pauta.")
    return posts


def main() -> int:
    parser = argparse.ArgumentParser(description="Preflight antirrepeticao do Blog de Marketing Digital")
    parser.add_argument("--topic", required=True, help="Titulo proposto, em portugues")
    parser.add_argument("--refresh", action="store_true", help="Consultar apenas a API publica do WordPress")
    parser.add_argument("--snapshot", type=Path, help="Ler lista JSON local de posts para testes/offline")
    parser.add_argument("--save-snapshot", type=Path, help="Salvar inventario com data, sem credenciais")
    parser.add_argument("--max-pages", type=int, default=15)
    args = parser.parse_args()
    if args.refresh == bool(args.snapshot):
        parser.error("Informe exatamente --refresh ou --snapshot. Nunca use inventario implicito/stale.")
    try:
        if args.snapshot:
            obj = json.loads(args.snapshot.read_text(encoding="utf-8"))
            posts = obj["posts"] if isinstance(obj, dict) else obj
        else:
            posts = fetch_posts(DEFAULT_SITE, args.max_pages)
        if not isinstance(posts, list):
            raise ValueError("Formato invalido de inventario.")
        if args.save_snapshot:
            args.save_snapshot.parent.mkdir(parents=True, exist_ok=True)
            args.save_snapshot.write_text(json.dumps({
                "site": DEFAULT_SITE, "fetched_at": datetime.now(timezone.utc).isoformat(),
                "posts": posts,
            }, ensure_ascii=False, indent=2), encoding="utf-8")
        result = classify(args.topic, posts)
        result["source"] = "live_wordpress_public_api" if args.refresh else str(args.snapshot)
        print(json.dumps(result, ensure_ascii=False, indent=2))
        return {"NEW": 0, "REVIEW": 2, "EXISTS": 3}[result["status"]]
    except (OSError, ValueError, RuntimeError, KeyError) as exc:
        print(json.dumps({"status": "ERROR", "error": str(exc), "allow_publish": False}, ensure_ascii=False))
        return 4


if __name__ == "__main__":
    sys.exit(main())
