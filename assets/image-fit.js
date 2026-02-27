// Algoritmo inteligente para normalizar visualmente TODAS as imagens
document.addEventListener('DOMContentLoaded', function() {
  const productImages = document.querySelectorAll('.card__media img');
  
  if (productImages.length === 0) return;

  // Processar cada imagem individualmente
  productImages.forEach(function(img) {
    if (img.complete) {
      normalizeImage(img);
    } else {
      img.addEventListener('load', function() {
        normalizeImage(img);
      });
    }
  });

  function normalizeImage(img) {
    const container = img.parentElement;
    const containerWidth = container.offsetWidth;
    const containerHeight = container.offsetHeight;
    
    // Dimensões originais da imagem
    const imgWidth = img.naturalWidth;
    const imgHeight = img.naturalHeight;
    
    if (!imgWidth || !imgHeight) return;
    
    // Calcular aspect ratio
    const aspectRatio = imgWidth / imgHeight;
    
    // Resetar estilos
    img.style.width = '';
    img.style.height = '';
    img.style.maxWidth = '';
    img.style.maxHeight = '';
    
    // OBJETIVO: Todas as imagens devem ocupar área visual similar
    // Usamos escala baseada em área percebida
    
    // Área alvo padrão (60% da área do container)
    const baseArea = (containerWidth * containerHeight) * 0.60;
    
    // Fator de peso baseado no aspect ratio para equalizar percepção visual
    let weightFactor = 1.0;
    
    if (aspectRatio > 1.5) {
      // Paisagem: reduzir um pouco para compensar sensação de "maior"
      weightFactor = 0.88;
    } else if (aspectRatio < 0.67) {
      // Retrato: aumentar um pouco para compensar sensação de "menor"
      weightFactor = 1.12;
    } else if (aspectRatio >= 0.9 && aspectRatio <= 1.1) {
      // Quadrado: tamanho padrão
      weightFactor = 1.0;
    } else if (aspectRatio > 1.1 && aspectRatio <= 1.5) {
      // Levemente paisagem
      weightFactor = 0.94;
    } else {
      // Levemente retrato
      weightFactor = 1.06;
    }
    
    // Calcular área ajustada
    const targetArea = baseArea * weightFactor;
    
    // Calcular dimensões mantendo aspect ratio
    const height = Math.sqrt(targetArea / aspectRatio);
    const width = height * aspectRatio;
    
    // Aplicar limites máximos
    let finalWidth = Math.min(width, containerWidth * 0.88);
    let finalHeight = Math.min(height, containerHeight * 0.88);
    
    // Recalcular se um dos limites foi atingido
    if (finalWidth < width) {
      finalHeight = finalWidth / aspectRatio;
    }
    if (finalHeight < height) {
      finalWidth = finalHeight * aspectRatio;
    }
    
    // Aplicar dimensões
    img.style.width = Math.round(finalWidth) + 'px';
    img.style.height = Math.round(finalHeight) + 'px';
    img.style.objectFit = 'contain';
    img.style.objectPosition = 'center';
    img.style.display = 'block';
    img.style.margin = '0 auto';
  }
});
