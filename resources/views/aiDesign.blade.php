@extends('layout')

@section('content')
<link rel="stylesheet" href="{{ asset('css/aiDesign.css') }}">

<div class="ai-design-container">
    <!-- Hero Section -->
    <div class="ai-hero">
        <div class="ai-hero-content">
            <h1>AI Auto Design</h1>
            <p>Upload your room photo and let AI suggest the perfect furniture for your space</p>
        </div>
    </div>

    <!-- Upload Section -->
    <div class="upload-section">
        <div class="upload-container">
            <h2>Step 1: Upload Your Room Photo</h2>
            <div class="upload-area" id="uploadArea">
                <div class="upload-content">
                    <i class="upload-icon">📷</i>
                    <h3>Click to upload or drag & drop</h3>
                    <p>Upload a photo of your room to get AI furniture suggestions</p>
                    <input type="file" id="roomImage" accept="image/*" style="display: none;">
                    <button class="upload-btn" onclick="document.getElementById('roomImage').click()">
                        Choose Image
                    </button>
                </div>
            </div>
            <div class="image-preview" id="imagePreview" style="display: none;">
                <img id="previewImage" alt="Room Preview">
                <button class="analyze-btn" onclick="analyzeRoom()">Analyze Room & Get Suggestions</button>
            </div>
        </div>
    </div>

    <!-- AI Analysis Section -->
    <div class="analysis-section" id="analysisSection" style="display: none;">
        <div class="analysis-container">
            <h2>Step 2: AI Analysis</h2>
            <div class="analysis-status">
                <div class="loading-spinner"></div>
                <p>Analyzing room style, colors, and dimensions...</p>
            </div>
            <div class="analysis-results" id="analysisResults" style="display: none;">
                <h3>Room Analysis Complete!</h3>
                <div class="room-details">
                    <div class="detail-item">
                        <span class="detail-label">Style:</span>
                        <span class="detail-value" id="roomStyle">Modern</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Color Scheme:</span>
                        <span class="detail-value" id="colorScheme">Neutral</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Room Type:</span>
                        <span class="detail-value" id="roomType">Living Room</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Furniture Suggestions Section -->
    <div class="suggestions-section" id="suggestionsSection" style="display: none;">
        <div class="suggestions-container">
            <h2>Step 3: AI Furniture Suggestions</h2>
            <p>Based on your room analysis, here are our recommended furniture pieces:</p>
            
            <div class="suggestions-grid" id="suggestionsGrid">
                <!-- AI suggestions will be populated here -->
            </div>
        </div>
    </div>

    <!-- Design Preview Section -->
    <div class="preview-section" id="previewSection" style="display: none;">
        <div class="preview-container">
            <h2>Step 4: Design Preview</h2>
            <div class="preview-area">
                <div class="room-preview" id="roomPreview">
                    <img id="roomBackground" alt="Room Background">
                    <div class="furniture-overlay" id="furnitureOverlay">
                        <!-- Furniture will be placed here -->
                    </div>
                </div>
                <div class="preview-controls">
                    <button class="control-btn" onclick="saveDesign()">Save Design</button>
                    <button class="control-btn" onclick="shareDesign()">Share Design</button>
                    <button class="control-btn" onclick="resetDesign()">Start Over</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/aiDesign.js') }}"></script>
@endsection
