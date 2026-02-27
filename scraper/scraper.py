import csv
import json
import re
from dataclasses import dataclass, asdict
from pathlib import Path
from urllib.parse import urljoin, urlparse

import requests
from bs4 import BeautifulSoup

HEADERS = {
    "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 "
                  "(KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36"
}

URLS = [
    "https://saecoshop.com.br/#maquinas",
    "https://saecoshop.com.br/categoria-produto/maquinas/",
    "https://saecoshop.com.br/categoria-produto/maquinas/page/2/",
]

OUT_DIR = Path("saecoshop_maquinas")
IMG_DIR = OUT_DIR / "images"
OUT_DIR.mkdir(parents=True, exist_ok=True)
IMG_DIR.mkdir(parents=True, exist_ok=True)

TIMEOUT = 30


@dataclass
class Product:
    name: str
    url: str
    image_url: str | None = None


def fetch(url: str) -> str:
    r = requests.get(url, headers=HEADERS, timeout=TIMEOUT)
    r.raise_for_status()
    return r.text


def normalize_space(s: str) -> str:
    return re.sub(r"\s+", " ", (s or "")).strip()


def pick_image_url(img_tag) -> str | None:
    if not img_tag:
        return None
    # WooCommerce às vezes usa data-src / srcset / data-lazy-src etc.
    for attr in ["data-src", "data-lazy-src", "src"]:
        v = img_tag.get(attr)
        if v and v.strip():
            return v.strip()
    return None


def extract_products(html: str, base_url: str) -> list[Product]:
    soup = BeautifulSoup(html, "html.parser")
    products: list[Product] = []

    # Caso clássico WooCommerce:
    # <li class="product"> ... <a href="..."><img ...> <h2 class="woocommerce-loop-product__title">...</h2>
    for li in soup.select("li.product"):
        a = li.select_one("a[href]")
        title = li.select_one("h2.woocommerce-loop-product__title, h2, h3")
        img = li.select_one("img")

        if not a or not title:
            continue

        name = normalize_space(title.get_text(" ", strip=True))
        url = urljoin(base_url, a["href"])
        image_url = pick_image_url(img)
        if image_url:
            image_url = urljoin(base_url, image_url)

        if name:
            products.append(Product(name=name, url=url, image_url=image_url))

    # Fallback (homepage às vezes lista como links soltos):
    # pega links que parecem de produto e tenta achar img próximo
    if not products:
        for a in soup.select('a[href*="/produto/"]'):
            name = normalize_space(a.get_text(" ", strip=True))
            url = urljoin(base_url, a["href"])
            img = a.select_one("img") or a.find_previous("img") or a.find_next("img")
            image_url = pick_image_url(img)
            if image_url:
                image_url = urljoin(base_url, image_url)
            if name:
                products.append(Product(name=name, url=url, image_url=image_url))

    return products


def safe_filename_from_url(u: str) -> str:
    path = urlparse(u).path
    name = Path(path).name or "image"
    # remove query-ish leftovers if any
    name = name.split("?")[0]
    return re.sub(r"[^A-Za-z0-9._-]+", "_", name)


def download_image(image_url: str) -> Path:
    img_name = safe_filename_from_url(image_url)
    out_path = IMG_DIR / img_name
    if out_path.exists() and out_path.stat().st_size > 0:
        return out_path

    r = requests.get(image_url, headers=HEADERS, timeout=TIMEOUT, stream=True)
    r.raise_for_status()
    with open(out_path, "wb") as f:
        for chunk in r.iter_content(chunk_size=1024 * 128):
            if chunk:
                f.write(chunk)
    return out_path


def main():
    all_products: dict[str, Product] = {}  # key by product URL

    for url in URLS:
        html = fetch(url)
        prods = extract_products(html, url)
        for p in prods:
            # dedupe por URL; se tiver imagem em uma fonte e faltar em outra, completa
            if p.url in all_products:
                if not all_products[p.url].image_url and p.image_url:
                    all_products[p.url].image_url = p.image_url
            else:
                all_products[p.url] = p

    products = list(all_products.values())

    # salva JSON
    json_path = OUT_DIR / "maquinas.json"
    with open(json_path, "w", encoding="utf-8") as f:
        json.dump([asdict(p) for p in products], f, ensure_ascii=False, indent=2)

    # salva CSV
    csv_path = OUT_DIR / "maquinas.csv"
    with open(csv_path, "w", encoding="utf-8", newline="") as f:
        w = csv.DictWriter(f, fieldnames=["name", "url", "image_url"])
        w.writeheader()
        for p in products:
            w.writerow(asdict(p))

    # baixa imagens (quando existir)
    for p in products:
        if p.image_url:
            try:
                download_image(p.image_url)
            except Exception as e:
                print(f"[WARN] falha ao baixar {p.image_url}: {e}")

    print(f"OK! Produtos: {len(products)}")
    print(f"- {json_path}")
    print(f"- {csv_path}")
    print(f"- imagens em: {IMG_DIR}")


if __name__ == "__main__":
    main()
