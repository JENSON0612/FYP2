<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $productName ?? 'AR Model View' }}</title>
    <!-- Google Model Viewer for 3D/AR -->
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
    <!-- AR Model CSS -->
    <link rel="stylesheet" href="{{ asset('css/ar-model.css') }}">
</head>
<body>
    <!-- Back button -->
    <button class="back-button" onclick="goBack()">← Back</button>
    
    <!-- Setup Container -->
    <div id="setup-container" class="setup-container">
        <h2>Set Up Your AR Experience</h2>
        <p>To view the 3D furniture model in your space, you need to provide a background image of your room.</p>
        <div class="setup-buttons">
            <button class="setup-btn" onclick="startCamera()">📷 Take Photo</button>
            <button class="setup-btn secondary" onclick="uploadBackground()">📁 Upload Image</button>
        </div>
    </div>
    
    <!-- Camera Container -->
    <div id="camera-container" class="camera-container hidden">
        <video id="camera-video" autoplay playsinline></video>
        <div class="camera-controls">
            <button class="camera-btn" onclick="capturePhoto()">📸 Capture</button>
            <button class="camera-btn" onclick="cancelCamera()">❌ Cancel</button>
        </div>
    </div>
    
    <!-- Background Image Upload -->
    <input type="file" id="background-upload" accept="image/*" onchange="handleBackgroundUpload(event)">
    
    <!-- Captured/Uploaded Background Image -->
    <img id="captured-image" class="hidden">
    
    <!-- Loading message for 3D model -->
    <div id="loading-model" class="loading-model hidden">
        <h3>Loading 3D Model...</h3>
        <p>Please wait while the furniture model loads</p>
    </div>
    
    @if($modelFiles)
        <!-- 3D Model Viewer -->
        <div id="ar-container" class="hidden">
            <!-- Drag instruction -->
            <div class="drag-instruction">
                💡 Drag to move furniture
            </div>
            
            <div class="model-container">
                @php
                    $models = explode('|', $modelFiles);
                    $glbModel = null;
                    $usdzModel = null;
                    
                    foreach($models as $model) {
                        $extension = pathinfo($model, PATHINFO_EXTENSION);
                        if($extension === 'glb') {
                            $glbModel = $model;
                        } elseif($extension === 'usdz') {
                            $usdzModel = $model;
                        }
                    }
                @endphp
                
                @if($glbModel)
                    <model-viewer
                        id="model-viewer"
                        src="{{ asset('ARmodels/' . $glbModel) }}"
                        @if($usdzModel)ios-src="{{ asset('ARmodels/' . $usdzModel) }}"@endif
                        alt="3D Furniture Model"
                        camera-controls
                        style="width: 100%; height: 100%;">
                    </model-viewer>
                @else
                    <div class="no-model-message">
                        <h2>No GLB Model Found</h2>
                        <p>Please ensure a .glb file is uploaded for this furniture.</p>
                    </div>
                @endif
            </div>
        </div>
    @else
        <!-- No Model Message -->
        <div class="no-model-message">
            <h2>No 3D Model Available</h2>
            <p>This furniture doesn't have a 3D model uploaded yet.</p>
            <p>Please contact the administrator to add a 3D model.</p>
        </div>
    @endif
    
    <!-- AR Model JavaScript -->
    <script src="{{ asset('js/ar-model.js') }}"></script>
</body>
</html> 