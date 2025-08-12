// AR Tester Page JavaScript
window.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, checking camera access...');
    
    // Check if camera API is supported
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        alert('Camera API not supported in this browser.');
        return;
    }
    
    // Check if we're in a secure context
    if (window.location.protocol !== 'https:' && 
        window.location.hostname !== 'localhost' && 
        window.location.hostname !== '127.0.0.1') {
        alert('Camera access requires HTTPS or localhost. Please access via http://localhost:8000');
        return;
    }
    
    console.log('Requesting camera access...');
    
    // Initialize camera first
    navigator.mediaDevices.getUserMedia({ 
        video: true,
        audio: false 
    })
    .then(stream => {
        console.log('Camera access granted');
        const video = document.getElementById('camera-bg');
        video.srcObject = stream;
        
        // Wait for video to be ready before loading 3D model
        video.onloadedmetadata = function() {
            console.log('Video metadata loaded, camera is ready');
            
            // Now load the 3D model if it exists
            const modelViewer = document.querySelector('model-viewer');
            const arContainer = document.getElementById('ar-container');
            const loadingModel = document.getElementById('loading-model');
            
            if (modelViewer && arContainer) {
                console.log('Loading 3D model...');
                
                // Show loading message
                if (loadingModel) {
                    loadingModel.style.display = 'block';
                }
                
                // Wait for model to load
                modelViewer.addEventListener('load', function() {
                    console.log('3D model loaded successfully');
                    
                    // Hide loading message
                    if (loadingModel) {
                        loadingModel.style.display = 'none';
                    }
                    
                    // Show the AR container with fade-in effect
                    arContainer.classList.add('loaded');
                });
                
                // Handle model load errors
                modelViewer.addEventListener('error', function(e) {
                    console.error('3D model load error:', e);
                    if (loadingModel) {
                        loadingModel.innerHTML = '<h3>Error Loading 3D Model</h3><p>The furniture model could not be loaded.</p>';
                    }
                });
                
            } else {
                console.log('No 3D model to load');
            }
        };
        
        video.onerror = function(e) {
            console.error('Video error:', e);
            alert('Camera stream error: ' + e.message);
        };
    })
    .catch(err => {
        console.error('Camera error:', err);
        alert('Could not access camera: ' + err.message);
    });
}); 