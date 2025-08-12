let stream = null;
let capturedImageData = null;
let isDragging = false;
let dragStartX = 0;
let dragStartY = 0;
let modelPosition = { x: 0, y: 0 };

function goBack() {
    // Try to close the window first (if opened in new window)
    if (window.opener && !window.opener.closed) {
        window.close();
    } else {
        // If window.close() doesn't work, go back in history
        if (window.history.length > 1) {
            window.history.back();
        } else {
            // If no history, redirect to furniture page
            window.location.href = '/furniture';
        }
    }
}

function startCamera() {
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(function(mediaStream) {
            stream = mediaStream;
            const video = document.getElementById('camera-video');
            video.srcObject = mediaStream;
            
            document.getElementById('setup-container').classList.add('hidden');
            document.getElementById('camera-container').classList.remove('hidden');
        })
        .catch(function(err) {
            console.error('Error accessing camera:', err);
            alert('Unable to access camera. Please try uploading an image instead.');
        });
}

function capturePhoto() {
    const video = document.getElementById('camera-video');
    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d');
    
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    context.drawImage(video, 0, 0);
    
    capturedImageData = canvas.toDataURL('image/jpeg');
    
    // Stop camera stream
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }
    
    // Show captured image as background
    const capturedImage = document.getElementById('captured-image');
    capturedImage.src = capturedImageData;
    capturedImage.classList.remove('hidden');
    
    document.getElementById('camera-container').classList.add('hidden');
    
    // Load 3D model
    load3DModel();
}

function cancelCamera() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }
    document.getElementById('camera-container').classList.add('hidden');
    document.getElementById('setup-container').classList.remove('hidden');
}

function uploadBackground() {
    document.getElementById('background-upload').click();
}

function handleBackgroundUpload(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            capturedImageData = e.target.result;
            
            // Show uploaded image as background
            const capturedImage = document.getElementById('captured-image');
            capturedImage.src = capturedImageData;
            capturedImage.classList.remove('hidden');
            
            document.getElementById('setup-container').classList.add('hidden');
            
            // Load 3D model
            load3DModel();
        };
        reader.readAsDataURL(file);
    }
}

function load3DModel() {
    const loadingModel = document.getElementById('loading-model');
    const arContainer = document.getElementById('ar-container');
    
    if (loadingModel) {
        loadingModel.classList.remove('hidden');
    }
    
    // Small delay to show loading message
    setTimeout(() => {
        if (arContainer) {
            arContainer.classList.remove('hidden');
            arContainer.classList.add('loaded');
            
            // Initialize drag functionality after model loads
            initializeDragControls();
        }
        
        if (loadingModel) {
            loadingModel.classList.add('hidden');
        }
    }, 1000);
}

function initializeDragControls() {
    const modelViewer = document.getElementById('model-viewer');
    const arContainer = document.getElementById('ar-container');
    
    if (!modelViewer || !arContainer) return;
    
    // Add drag event listeners
    arContainer.addEventListener('mousedown', startDrag);
    arContainer.addEventListener('touchstart', startDrag);
    
    document.addEventListener('mousemove', drag);
    document.addEventListener('touchmove', drag);
    
    document.addEventListener('mouseup', endDrag);
    document.addEventListener('touchend', endDrag);
    
    // Add visual indicator for draggable area
    arContainer.style.cursor = 'grab';
    arContainer.title = 'Drag to move furniture';
}

function startDrag(e) {
    isDragging = true;
    const arContainer = document.getElementById('ar-container');
    
    if (e.type === 'mousedown') {
        dragStartX = e.clientX - modelPosition.x;
        dragStartY = e.clientY - modelPosition.y;
    } else if (e.type === 'touchstart') {
        dragStartX = e.touches[0].clientX - modelPosition.x;
        dragStartY = e.touches[0].clientY - modelPosition.y;
    }
    
    arContainer.style.cursor = 'grabbing';
    e.preventDefault();
}

function drag(e) {
    if (!isDragging) return;
    
    let clientX, clientY;
    
    if (e.type === 'mousemove') {
        clientX = e.clientX;
        clientY = e.clientY;
    } else if (e.type === 'touchmove') {
        clientX = e.touches[0].clientX;
        clientY = e.touches[0].clientY;
    }
    
    modelPosition.x = clientX - dragStartX;
    modelPosition.y = clientY - dragStartY;
    
    // Constrain movement to screen bounds
    const maxX = window.innerWidth * 0.3;
    const maxY = window.innerHeight * 0.3;
    
    modelPosition.x = Math.max(-maxX, Math.min(maxX, modelPosition.x));
    modelPosition.y = Math.max(-maxY, Math.min(maxY, modelPosition.y));
    
    updateModelPosition();
    e.preventDefault();
}

function endDrag() {
    isDragging = false;
    const arContainer = document.getElementById('ar-container');
    if (arContainer) {
        arContainer.style.cursor = 'grab';
    }
}

function updateModelPosition() {
    const modelViewer = document.getElementById('model-viewer');
    if (modelViewer) {
        modelViewer.style.transform = `translate(${modelPosition.x}px, ${modelPosition.y}px)`;
    }
}

// Listen for Model Viewer events
document.addEventListener('DOMContentLoaded', function() {
    const modelViewer = document.getElementById('model-viewer');
    
    if (modelViewer) {
        // Wait for model to load
        modelViewer.addEventListener('load', function() {
            console.log('3D model loaded successfully');
            // Initialize drag controls after model loads
            setTimeout(initializeDragControls, 500);
        });
        
        // Handle model load errors
        modelViewer.addEventListener('error', function(e) {
            console.error('3D model load error:', e);
            const loadingModel = document.getElementById('loading-model');
            if (loadingModel) {
                loadingModel.innerHTML = '<h3>Error Loading 3D Model</h3><p>The furniture model could not be loaded.</p>';
            }
        });
    }
}); 