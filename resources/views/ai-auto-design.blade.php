@extends('layout')

@section('content')
<div class="ai-design-container">
    <div class="ai-header">
        <h1 class="ai-title">AI Furniture Finder</h1>
        <p class="ai-subtitle">Upload your room photo and discover perfect furniture for your space</p>
    </div>

    <div class="ai-content">
        <div class="upload-section">
            <div class="upload-area" id="uploadArea">
                <div class="upload-content">
                    <div class="upload-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M21 15V19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M17 8L12 3L7 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12 3V15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3>Upload Your Room Photo</h3>
                    <p>Take a photo of your room and we'll find the perfect furniture for you</p>
                    <input type="file" id="roomImage" accept="image/*" style="display: none;">
                    <button class="upload-btn" onclick="document.getElementById('roomImage').click()">Choose Photo</button>
                </div>
            </div>
        </div>

        <div class="analysis-section" id="analysisSection" style="display: none;">
            <div class="analysis-header">
                <h2>Analyzing Your Room</h2>
                <div class="analysis-loading" id="analysisLoading">
                    <div class="spinner"></div>
                    <p>Finding perfect furniture for your space...</p>
                </div>
            </div>
            
            <div class="analysis-results" id="analysisResults" style="display: none;">
                <!-- Hidden room analysis - only used internally -->
                <div style="display: none;">
                    <div class="room-preview">
                        <img id="roomPreview" src="" alt="Room Preview">
                    </div>
                    
                    <div class="analysis-details">
                        <div class="analysis-item">
                            <h4>Room Type</h4>
                            <span id="roomType" class="analysis-value"></span>
                        </div>
                        <div class="analysis-item">
                            <h4>Style</h4>
                            <span id="roomStyle" class="analysis-value"></span>
                        </div>
                        <div class="analysis-item">
                            <h4>Color Scheme</h4>
                            <span id="colorScheme" class="analysis-value"></span>
                        </div>
                        <div class="analysis-item">
                            <h4>Space Size</h4>
                            <span id="spaceSize" class="analysis-value"></span>
                        </div>
                    </div>
                    
                    <!-- Debug Section -->
                    <div id="detectionDebug" style="display: none; margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; border: 1px solid #e9ecef;">
                    </div>
                </div>
            </div>
        </div>

        <div class="recommendations-section" id="recommendationsSection" style="display: none;">
            <div class="recommendations-header">
                <h2>Perfect Furniture for Your Space</h2>
                <p>Based on your room, here are our top recommendations:</p>
            </div>
            
            <div class="room-context">
                <div class="room-image-context">
                    <h3>Your Room</h3>
                    <img id="roomContextImage" src="" alt="Your Room" class="room-context-img">
                </div>
                <div class="context-info">
                    <h3>Smart Recommendations</h3>
                    <p>Our AI has analyzed your room and selected furniture that will work perfectly with your space, style, and layout. Each item includes a 3D preview so you can see how it would look in your room.</p>
                </div>
            </div>
            
            <div class="recommendations-grid" id="recommendationsGrid">
            </div>
            
            <div class="design-actions">
                <a href="{{ route('cart.show') }}" class="view-cart-btn">View Cart</a>
                <button class="try-again-btn" onclick="resetDesign()">Try Another Room</button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/ai-auto-design.js') }}"></script>

<script type="module" src="https://unpkg.com/@google/model-viewer@^3.4.0/dist/model-viewer.min.js"></script>
<script nomodule src="https://unpkg.com/@google/model-viewer@^3.4.0/dist/model-viewer-legacy.js"></script>
@endsection

