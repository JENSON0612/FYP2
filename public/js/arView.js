// AR View functionality
function openARView(productId, modelFiles) {
    console.log('openARView called with:', { productId, modelFiles });
    
    // Validate inputs
    if (!productId) {
        console.error('Product ID is missing');
        alert('Error: Product ID is missing');
        return;
    }
    
    if (!modelFiles) {
        console.error('Model files are missing');
        alert('Error: 3D model files are missing for this product');
        return;
    }
    
    try {
        // Create a temporary form to pass data to AR page
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/ar-model';
        form.target = '_blank';
        
        // Add CSRF token
        const csrfTokenElement = document.querySelector('meta[name="csrf-token"]');
        if (!csrfTokenElement) {
            console.error('CSRF token not found');
            alert('Error: CSRF token not found. Please refresh the page and try again.');
            return;
        }
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = csrfTokenElement.getAttribute('content');
        form.appendChild(csrfToken);
        
        // Add product ID
        const productIdInput = document.createElement('input');
        productIdInput.type = 'hidden';
        productIdInput.name = 'product_id';
        productIdInput.value = productId;
        form.appendChild(productIdInput);
        
        // Add model files
        const modelFilesInput = document.createElement('input');
        modelFilesInput.type = 'hidden';
        modelFilesInput.name = 'model_files';
        modelFilesInput.value = modelFiles;
        form.appendChild(modelFilesInput);
        
        console.log('Submitting form to AR model page...');
        console.log('Form data:', {
            product_id: productId,
            model_files: modelFiles,
            action: '/ar-model'
        });
        
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
        
        console.log('AR form submitted successfully');
    } catch (error) {
        console.error('Error in openARView:', error);
        alert('Error opening AR view: ' + error.message);
    }
} 