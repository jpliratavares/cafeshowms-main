#!/usr/bin/env python3
"""
Script para importar máquinas do saecoshop_maquinas para o site.
Copia imagens e adiciona produtos ao site_data.json
"""

import json
import shutil
from pathlib import Path

# Caminhos
BASE_DIR = Path(__file__).parent.parent
MAQUINAS_DIR = BASE_DIR / "saecoshop_maquinas"
MAQUINAS_JSON = MAQUINAS_DIR / "maquinas.json"
MAQUINAS_IMAGES_DIR = MAQUINAS_DIR / "images"
SITE_IMAGES_DIR = BASE_DIR / "assets" / "produtos"
SITE_DATA_FILE = BASE_DIR / "data" / "site_data.json"

# Criar diretório de produtos se não existir
SITE_IMAGES_DIR.mkdir(parents=True, exist_ok=True)

# Ler máquinas
with open(MAQUINAS_JSON, "r", encoding="utf-8") as f:
    maquinas = json.load(f)

# Ler site_data.json
with open(SITE_DATA_FILE, "r", encoding="utf-8") as f:
    site_data = json.load(f)

# Encontrar próximo ID
max_id = max((p.get("id", 0) for p in site_data["products"]), default=0)

# Processar cada máquina
for idx, maquina in enumerate(maquinas, start=1):
    print(f"Processando {idx}/{len(maquinas)}: {maquina['name']}")
    
    # Extrair nome do arquivo de imagem da URL
    image_url = maquina.get("image_url", "")
    if not image_url:
        print(f"  ⚠ Sem imagem, pulando")
        continue
    
    # Encontrar arquivo de imagem local
    image_filename = image_url.split("/")[-1]
    source_image = MAQUINAS_IMAGES_DIR / image_filename
    dest_image = SITE_IMAGES_DIR / image_filename
    
    # Copiar imagem se existir localmente
    if source_image.exists():
        shutil.copy2(source_image, dest_image)
        relative_image_path = f"assets/produtos/{image_filename}"
        print(f"  ✓ Imagem copiada: {image_filename}")
    else:
        # Use a URL remota se arquivo local não existir
        relative_image_path = image_url
        print(f"  → Usando URL remota")
    
    # Criar produto
    product = {
        "id": max_id + idx,
        "name": maquina["name"],
        "category": "Aluguel de Máquina",
        "description": f"Máquina de café de alta qualidade",
        "image": relative_image_path,
        "highlight": False
    }
    
    site_data["products"].append(product)

# Salvar site_data.json
with open(SITE_DATA_FILE, "w", encoding="utf-8") as f:
    json.dump(site_data, f, ensure_ascii=False, indent=2)

print(f"\n✨ Importação concluída!")
print(f"  - {len(maquinas)} máquinas adicionadas")
print(f"  - Imagens copiadas para: {SITE_IMAGES_DIR}")
print(f"  - site_data.json atualizado")
