let selectedFurniture = [];
let currentRoomImage = '';

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('roomImage').addEventListener('change', handleImageUpload);
    document.getElementById('uploadArea').addEventListener('dragover', handleDragOver);
    document.getElementById('uploadArea').addEventListener('drop', handleDrop);
    
    // Cart functionality
    document.addEventListener('submit', function(e) {
        if (e.target.classList.contains('add-to-cart-form')) {
            e.preventDefault();
            
            const form = e.target;
            const button = form.querySelector('.select-btn');
            const originalText = button.innerHTML;
            
            // Show loading state
            button.innerHTML = '<span class="btn-icon">⏳</span> Adding...';
            button.disabled = true;
            
            // Submit form
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: new URLSearchParams(new FormData(form))
            })
            .then(response => {
                if (response.ok) {
                    // Show success state
                    button.innerHTML = '<span class="btn-icon">✅</span> Added to Cart';
                    button.classList.add('added');
                    button.disabled = true;
                    
                    // Show success message
                    showNotification('Product added to cart successfully!', 'success');
                    
                    // Update cart count if it exists
                    updateCartCount();
                } else {
                    throw new Error('Failed to add to cart');
                }
            })
            .catch(error => {
                console.error('Error adding to cart:', error);
                button.innerHTML = originalText;
                button.disabled = false;
                showNotification('Failed to add product to cart. Please try again.', 'error');
            });
        }
    });
});

function handleImageUpload(event) {
    const file = event.target.files[0];
    if (file) {
        processImage(file);
    }
}

function handleDragOver(event) {
    event.preventDefault();
    event.currentTarget.classList.add('drag-over');
}

function handleDrop(event) {
    event.preventDefault();
    event.currentTarget.classList.remove('drag-over');
    
    const files = event.dataTransfer.files;
    if (files.length > 0) {
        processImage(files[0]);
    }
}

function processImage(file) {
    console.log('Processing image:', file.name);
    
    if (!file.type.startsWith('image/')) {
        alert('Please select an image file.');
        return;
    }

    const formData = new FormData();
    formData.append('room_image', file);

    showLoading();

    // Add CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    console.log('CSRF Token found:', !!csrfToken);
    
    if (!csrfToken) {
        console.error('CSRF token not found');
        alert('Security token not found. Please refresh the page.');
        return;
    }

    console.log('Sending request to /ai-auto-design/analyze');
    
    fetch('/ai-auto-design/analyze', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            currentRoomImage = data.room_image;
            displayAnalysis(data.analysis);
            displayRecommendations(data.recommendations);
            hideLoading();
        } else {
            throw new Error(data.message || 'Unknown error occurred');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while processing your image: ' + error.message);
        hideLoading();
    });
}

function showAnalysisSection() {
    document.getElementById('analysisSection').style.display = 'block';
    document.getElementById('uploadArea').style.display = 'none';
}

function showLoading() {
    document.getElementById('analysisLoading').style.display = 'flex';
    document.getElementById('analysisResults').style.display = 'none';
}

function hideLoading() {
    document.getElementById('analysisLoading').style.display = 'none';
    document.getElementById('analysisResults').style.display = 'block';
    document.getElementById('recommendationsSection').style.display = 'block';
    // Hide the analysis section completely
    document.getElementById('analysisSection').style.display = 'none';
}

function displayAnalysis(analysis) {
    // Store analysis data internally but don't display it
    document.getElementById('roomPreview').src = '/uploads/room-images/' + currentRoomImage;
    document.getElementById('roomContextImage').src = '/uploads/room-images/' + currentRoomImage;
    document.getElementById('roomType').textContent = formatRoomType(analysis.room_type);
    document.getElementById('roomStyle').textContent = formatStyle(analysis.style);
    document.getElementById('colorScheme').textContent = formatColorScheme(analysis.color_scheme.scheme);
    document.getElementById('spaceSize').textContent = formatSpaceSize(analysis.space_analysis.size);
    
    // Store detection details internally for debugging but don't display
    if (analysis.detection_details) {
        // Store for potential future use but don't display
        window.detectionDetails = analysis.detection_details;
    }
}

function displayRecommendations(recommendations) {
    const grid = document.getElementById('recommendationsGrid');
    grid.innerHTML = '';

    console.log(`Displaying ${recommendations.length} recommendations`);

    recommendations.forEach((rec, index) => {
        const furniture = rec.furniture;
        const images = furniture.Fimage ? furniture.Fimage.split('|') : [];
        const mainImage = images.length > 0 ? '/Fimage/' + images[0] : '/images/Fproduct.avif';
        
        console.log('Loading furniture image:', {
            furnitureName: furniture.Fname,
            originalImage: furniture.Fimage,
            processedImage: mainImage
        });
        
        const models = furniture.F3dModel ? furniture.F3dModel.split('|') : [];
        const has3DModel = models.length > 0;

        const card = document.createElement('div');
        card.className = 'recommendation-card';
        card.innerHTML = `
            <div class="card-image">
                <img src="${mainImage}" alt="${furniture.Fname}" onerror="console.error('Failed to load image:', '${mainImage}'); this.src='/images/Fproduct.avif'; this.onerror=null;" onload="console.log('Successfully loaded image:', '${mainImage}');">
                <div class="match-score">${Math.round(rec.score * 100)}% Perfect Match</div>
                ${has3DModel ? '<div class="model-badge">3D Preview Available</div>' : ''}
            </div>
            <div class="card-content">
                <h3>${furniture.Fname}</h3>
                <p class="price">$${furniture.Fprice}</p>
                <p class="reasoning">${rec.reasoning}</p>
                                ${has3DModel ? `
                    <div class="model-viewer-container">
                        <h4>3D Preview</h4>
                        <div class="model-viewer" id="modelViewer${furniture.id}">
                            <div class="model-background-small">
                                <img src="/uploads/room-images/${currentRoomImage}" alt="Room Background" class="room-background-img-small" onerror="this.style.display='none';">
                                <model-viewer
                                    src="/ARmodels/${models[0]}"
                                    alt="${furniture.Fname}"
                                    camera-controls
                                    auto-rotate
                                    shadow-intensity="1"
                                    environment-image="neutral"
                                    exposure="1"
                                    ar
                                    ar-modes="webxr scene-viewer quick-look">
                                </model-viewer>
                            </div>
                        </div>
                    </div>
                ` : ''}
                <div class="card-actions">
                    <form method="POST" action="/cart/add/${furniture.id}" class="add-to-cart-form">
                        <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
                        <button type="submit" class="select-btn">
                            <span class="btn-icon">🛒</span>
                            Add to Cart
                        </button>
                    </form>
                    <button class="view-details-btn" onclick="viewDetails(${furniture.id})">
                        View Details
                    </button>
                    ${has3DModel ? `<button class="view-3d-btn" onclick="view3DModel('${models[0]}', '${furniture.Fname}')">View 3D</button>` : ''}
                </div>
            </div>
        `;
        grid.appendChild(card);
    });
}

function viewDetails(id) {
    window.open(`/product/${id}`, '_blank');
}

function resetDesign() {
    selectedFurniture = [];
    currentRoomImage = '';
    document.getElementById('analysisSection').style.display = 'none';
    document.getElementById('recommendationsSection').style.display = 'none';
    document.getElementById('uploadArea').style.display = 'block';
    document.getElementById('roomImage').value = '';
}

function formatRoomType(type) {
    return type.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
}

function formatStyle(style) {
    return style.charAt(0).toUpperCase() + style.slice(1);
}

function formatColorScheme(scheme) {
    return scheme.charAt(0).toUpperCase() + scheme.slice(1);
}

function formatSpaceSize(size) {
    return size.charAt(0).toUpperCase() + size.slice(1);
}

function formatPlacement(placement) {
    return placement.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
}

function view3DModel(modelPath, furnitureName) {
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.id = 'modelModal';
    modal.innerHTML = `
        <div class="modal-content model-modal-content">
            <div class="modal-header">
                <h3>3D Model: ${furnitureName}</h3>
                <span class="close" onclick="closeModelModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="full-model-viewer">
                    <div class="model-background">
                        <img src="/uploads/room-images/${currentRoomImage}" alt="Room Background" class="room-background-img">
                        <model-viewer 
                            src="/ARmodels/${modelPath}" 
                            alt="${furnitureName}"
                            camera-controls 
                            auto-rotate 
                            shadow-intensity="1"
                            environment-image="neutral"
                            exposure="1"
                            ar
                            ar-modes="webxr scene-viewer quick-look"
                            style="width: 100%; height: 400px;">
                        </model-viewer>
                    </div>
                </div>
                <div class="model-controls">
                    <button onclick="resetModelView()" class="control-btn">Reset View</button>
                    <button onclick="toggleAutoRotate()" class="control-btn">Toggle Rotation</button>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
    modal.style.display = 'block';
}

function closeModelModal() {
    const modal = document.getElementById('modelModal');
    if (modal) {
        document.body.removeChild(modal);
    }
}

function resetModelView() {
    const modelViewer = document.querySelector('#modelModal model-viewer');
    if (modelViewer) {
        modelViewer.cameraOrbit = '0deg 75deg 105%';
    }
}

function toggleAutoRotate() {
    const modelViewer = document.querySelector('#modelModal model-viewer');
    if (modelViewer) {
        modelViewer.autoRotate = !modelViewer.autoRotate;
    }
}

// Show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-message">${message}</span>
            <button class="notification-close" onclick="this.parentElement.parentElement.remove()">×</button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 3000);
}

// Update cart count (if cart count element exists)
function updateCartCount() {
    const cartCountElement = document.querySelector('.cart-count');
    if (cartCountElement) {
        const currentCount = parseInt(cartCountElement.textContent) || 0;
        cartCountElement.textContent = currentCount + 1;
    }
}
