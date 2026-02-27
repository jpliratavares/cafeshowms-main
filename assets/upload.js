// Upload de imagem para produtos
document.addEventListener('DOMContentLoaded', function() {
  // Confirmação para deletar produtos
  const deleteForms = document.querySelectorAll('.delete-product-form');
  deleteForms.forEach(function(form) {
    form.addEventListener('submit', function(e) {
      if (!confirm('Deseja remover este produto?')) {
        e.preventDefault();
      }
    });
  });

  // Upload de imagem
  const uploadButton = document.getElementById('upload-button');
  const imageUpload = document.getElementById('image-upload');
  
  if (!imageUpload) {
    console.warn('Elemento #image-upload não encontrado');
    return;
  }

  // Vincular clique do botão ao input de arquivo
  if (uploadButton) {
    uploadButton.addEventListener('click', function(e) {
      e.preventDefault();
      imageUpload.click();
    });
  }

  // Configurar upload quando arquivo é selecionado
  imageUpload.addEventListener('change', async function(e) {
    const file = e.target.files[0];
    if (!file) return;

    const progressDiv = document.getElementById('upload-progress');
    const previewDiv = document.getElementById('upload-preview');
    const fileInput = e.target;
    const imagePath = document.getElementById('image-path');

    if (!progressDiv || !imagePath) {
      alert('Erro: Elementos do formulário não encontrados');
      return;
    }

    // Validações básicas no cliente
    const maxSize = 5 * 1024 * 1024; // 5MB
    const allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

    if (file.size > maxSize) {
      alert('Arquivo muito grande. Máximo: 5MB');
      fileInput.value = '';
      return;
    }

    if (!allowedMimes.includes(file.type)) {
      alert('Tipo de arquivo inválido. Apenas JPG, PNG e WebP. Tipo recebido: ' + file.type);
      fileInput.value = '';
      return;
    }

    // Preparar FormData
    const formData = new FormData();
    formData.append('image', file);
    
    // Adicionar CSRF token se existir
    const csrfToken = document.querySelector('input[name="csrf_token"]');
    if (csrfToken) {
      formData.append('csrf_token', csrfToken.value);
    }

    // Mostrar progresso
    progressDiv.textContent = '⏳ Enviando ' + file.name + '...';
    progressDiv.style.display = 'block';
    progressDiv.style.color = '#6c757d';

    try {
      console.log('Iniciando upload para /public/upload.php');
      
      const response = await fetch('/public/upload.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      });

      console.log('Resposta recebida:', response.status);

      const text = await response.text();
      console.log('Resposta texto:', text);

      let data;
      try {
        data = JSON.parse(text);
      } catch (e) {
        throw new Error('Resposta inválida do servidor: ' + text.substring(0, 100));
      }

      if (response.ok && data.success) {
        imagePath.value = data.imagePath;
        progressDiv.textContent = '✅ Upload concluído!';
        progressDiv.style.color = '#28a745';
        
        // Mostrar preview
        const img = document.createElement('img');
        img.src = '../' + data.imagePath;
        img.style.maxWidth = '150px';
        img.style.maxHeight = '150px';
        img.style.borderRadius = '4px';
        img.style.marginTop = '1rem';
        img.alt = 'Preview';
        
        if (previewDiv) {
          previewDiv.innerHTML = '';
          previewDiv.appendChild(img);
        }
        
        // Limpar após 2 segundos
        setTimeout(function() {
          progressDiv.style.display = 'none';
        }, 2000);
      } else {
        throw new Error(data.error || 'Erro desconhecido no upload');
      }
    } catch (error) {
      console.error('Upload error:', error);
      progressDiv.textContent = '❌ Erro: ' + error.message;
      progressDiv.style.color = '#dc3545';
      alert('Erro no upload: ' + error.message);
    } finally {
      fileInput.value = '';
    }
  });
});
