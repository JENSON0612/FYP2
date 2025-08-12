// Cart Page JavaScript
function openARView(productId, modelFiles) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/ar-tester';
    form.target = '_blank';
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    form.appendChild(csrfToken);
    
    const productIdInput = document.createElement('input');
    productIdInput.type = 'hidden';
    productIdInput.name = 'product_id';
    productIdInput.value = productId;
    form.appendChild(productIdInput);
    
    const modelFilesInput = document.createElement('input');
    modelFilesInput.type = 'hidden';
    modelFilesInput.name = 'model_files';
    modelFilesInput.value = modelFiles;
    form.appendChild(modelFilesInput);
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
} 