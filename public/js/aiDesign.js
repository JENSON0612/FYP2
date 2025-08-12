// AI Design Page JavaScript
let uploadedImage = null;
let roomAnalysis = null;
let selectedFurniture = [];

document.addEventListener('DOMContentLoaded', function() {
    setupImageUpload();
    setupDragAndDrop();
});

// Setup image upload functionality
function setupImageUpload() {
    const fileInput = document.getElementById('roomImage');
    const uploadArea = document.getElementById('uploadArea');
    
    fileInput.addEventListener('change', handleImageUpload);
    uploadArea.addEventListener('click', () => fileInput.click());
}

// Setup drag and drop functionality
function setupDragAndDrop() {
    const uploadArea = document.getElementById('uploadArea');
    
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.style.borderColor = '#764ba2';
        uploadArea.style.background = '#f8f9ff';
    });
    
    uploadArea.addEventListener('dragleave', (e) => {
        e.preventDefault();
        uploadArea.style.borderColor = '#667eea';
        uploadArea.style.background = 'white';
    });
    
    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.style.borderColor = '#667eea';
        uploadArea.style.background = 'white';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFile(files[0]);
        }
    });
}

// Handle image upload
function handleImageUpload(event) {
    const file = event.target.files[0];
    if (file) {
        handleFile(file);
    }
}

// Handle file processing
function handleFile(file) {
    if (!file.type.startsWith('image/')) {
        alert('Please upload an image file.');
        return;
    }
    
    const reader = new FileReader();
    reader.onload = function(e) {
        uploadedImage = e.target.result;
        showImagePreview(uploadedImage);
    };
    reader.readAsDataURL(file);
}

// Show image preview
function showImagePreview(imageSrc) {
    const uploadArea = document.getElementById('uploadArea');
    const imagePreview = document.getElementById('imagePreview');
    const previewImage = document.getElementById('previewImage');
    
    uploadArea.style.display = 'none';
    previewImage.src = imageSrc;
    imagePreview.style.display = 'block';
}

// Analyze room (simulated AI analysis)
function analyzeRoom() {
    if (!uploadedImage) {
        alert('Please upload an image first.');
        return;
    }
    
    // Show analysis section
    document.getElementById('analysisSection').style.display = 'block';
    
    // Simulate AI analysis
    setTimeout(() => {
        performRoomAnalysis();
    }, 2000);
}

// Perform room analysis (simulated)
function performRoomAnalysis() {
    const analysisStatus = document.querySelector('.analysis-status');
    const analysisResults = document.getElementById('analysisResults');
    
    // Hide loading, show results
    analysisStatus.style.display = 'none';
    analysisResults.style.display = 'block';
    
    // Simulate AI analysis results
    roomAnalysis = {
        style: getRandomStyle(),
        colorScheme: getRandomColorScheme(),
        roomType: getRandomRoomType()
    };
    
    // Update UI with analysis results
    document.getElementById('roomStyle').textContent = roomAnalysis.style;
    document.getElementById('colorScheme').textContent = roomAnalysis.colorScheme;
    document.getElementById('roomType').textContent = roomAnalysis.roomType;
    
    // Show suggestions after a short delay
    setTimeout(() => {
        showFurnitureSuggestions();
    }, 1000);
}

// Get random room style
function getRandomStyle() {
    const styles = ['Modern', 'Contemporary', 'Traditional', 'Minimalist', 'Scandinavian', 'Industrial', 'Bohemian'];
    return styles[Math.floor(Math.random() * styles.length)];
}

// Get random color scheme
function getRandomColorScheme() {
    const schemes = ['Neutral', 'Warm', 'Cool', 'Monochromatic', 'Complementary', 'Analogous'];
    return schemes[Math.floor(Math.random() * schemes.length)];
}

// Get random room type
function getRandomRoomType() {
    const types = ['Living Room', 'Bedroom', 'Dining Room', 'Home Office', 'Kitchen', 'Bathroom'];
    return types[Math.floor(Math.random() * types.length)];
}

// Show furniture suggestions
function showFurnitureSuggestions() {
    document.getElementById('suggestionsSection').style.display = 'block';
    
    // Fetch furniture suggestions from the server
    fetch('/ai-suggestions', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            roomStyle: roomAnalysis.style,
            colorScheme: roomAnalysis.colorScheme,
            roomType: roomAnalysis.roomType
        })
    })
    .then(response => response.json())
    .then(data => {
        displaySuggestions(data.suggestions);
    })
    .catch(error => {
        console.error('Error fetching suggestions:', error);
        // Fallback to mock suggestions
        displayMockSuggestions();
    });
}

// Display furniture suggestions
function displaySuggestions(suggestions) {
    const suggestionsGrid = document.getElementById('suggestionsGrid');
    suggestionsGrid.innerHTML = '';
    
    suggestions.forEach(furniture => {
        const card = createSuggestionCard(furniture);
        suggestionsGrid.appendChild(card);
    });
}

// Create suggestion card
function createSuggestionCard(furniture) {
    const card = document.createElement('div');
    card.className = 'suggestion-card';
    card.innerHTML = `
        <img src="${furniture.image}" alt="${furniture.name}">
        <h4>${furniture.name}</h4>
        <p>${furniture.description}</p>
        <div class="price">RM ${furniture.price}</div>
        <button class="add-to-design-btn" onclick="addToDesign(${furniture.id})">
            Add to Design
        </button>
    `;
    return card;
}

// Display mock suggestions (fallback)
function displayMockSuggestions() {
    const mockSuggestions = [
        {
            id: 1,
            name: 'Modern Sofa',
            description: 'Perfect for your modern living room',
            price: '2,500.00',
            image: '/Fimage/home1internal1.jpg'
        },
        {
            id: 2,
            name: 'Coffee Table',
            description: 'Elegant coffee table with storage',
            price: '800.00',
            image: '/Fimage/home1internal2.jpg'
        },
        {
            id: 3,
            name: 'Dining Chair Set',
            description: 'Comfortable dining chairs for 4',
            price: '1,200.00',
            image: '/Fimage/home1internal3.jpg'
        },
        {
            id: 4,
            name: 'Bedside Table',
            description: 'Stylish bedside table with drawer',
            price: '450.00',
            image: '/Fimage/home1internal4.jpg'
        }
    ];
    
    displaySuggestions(mockSuggestions);
}

// Add furniture to design
function addToDesign(furnitureId) {
    // Find the furniture in suggestions
    const furniture = findFurnitureById(furnitureId);
    if (furniture) {
        selectedFurniture.push(furniture);
        showDesignPreview();
    }
}

// Find furniture by ID (mock function)
function findFurnitureById(id) {
    const mockFurniture = [
        { id: 1, name: 'Modern Sofa', image: '/Fimage/home1internal1.jpg' },
        { id: 2, name: 'Coffee Table', image: '/Fimage/home1internal2.jpg' },
        { id: 3, name: 'Dining Chair Set', image: '/Fimage/home1internal3.jpg' },
        { id: 4, name: 'Bedside Table', image: '/Fimage/home1internal4.jpg' }
    ];
    return mockFurniture.find(f => f.id === id);
}

// Show design preview
function showDesignPreview() {
    document.getElementById('previewSection').style.display = 'block';
    
    const roomBackground = document.getElementById('roomBackground');
    const furnitureOverlay = document.getElementById('furnitureOverlay');
    
    // Set room background
    roomBackground.src = uploadedImage;
    
    // Clear previous furniture
    furnitureOverlay.innerHTML = '';
    
    // Add furniture to overlay
    selectedFurniture.forEach((furniture, index) => {
        const furnitureItem = createFurnitureItem(furniture, index);
        furnitureOverlay.appendChild(furnitureItem);
    });
    
    // Scroll to preview section
    document.getElementById('previewSection').scrollIntoView({ behavior: 'smooth' });
}

// Create furniture item for preview
function createFurnitureItem(furniture, index) {
    const item = document.createElement('div');
    item.className = 'furniture-item';
    item.style.left = `${20 + (index * 120)}px`;
    item.style.top = `${20 + (index * 80)}px`;
    item.innerHTML = `<img src="${furniture.image}" alt="${furniture.name}">`;
    
    // Make draggable
    makeDraggable(item);
    
    return item;
}

// Make element draggable
function makeDraggable(element) {
    let isDragging = false;
    let currentX;
    let currentY;
    let initialX;
    let initialY;
    let xOffset = 0;
    let yOffset = 0;
    
    element.addEventListener('mousedown', dragStart);
    document.addEventListener('mousemove', drag);
    document.addEventListener('mouseup', dragEnd);
    
    function dragStart(e) {
        initialX = e.clientX - xOffset;
        initialY = e.clientY - yOffset;
        
        if (e.target === element) {
            isDragging = true;
        }
    }
    
    function drag(e) {
        if (isDragging) {
            e.preventDefault();
            currentX = e.clientX - initialX;
            currentY = e.clientY - initialY;
            
            xOffset = currentX;
            yOffset = currentY;
            
            setTranslate(currentX, currentY, element);
        }
    }
    
    function setTranslate(xPos, yPos, el) {
        el.style.transform = `translate3d(${xPos}px, ${yPos}px, 0)`;
    }
    
    function dragEnd() {
        initialX = currentX;
        initialY = currentY;
        isDragging = false;
    }
}

// Save design
function saveDesign() {
    // Here you would typically save the design to the server
    alert('Design saved successfully! 🎉');
}

// Share design
function shareDesign() {
    // Here you would implement sharing functionality
    alert('Sharing feature coming soon! 📤');
}

// Reset design
function resetDesign() {
    if (confirm('Are you sure you want to start over?')) {
        // Reset all sections
        document.getElementById('analysisSection').style.display = 'none';
        document.getElementById('suggestionsSection').style.display = 'none';
        document.getElementById('previewSection').style.display = 'none';
        
        // Reset upload area
        document.getElementById('uploadArea').style.display = 'block';
        document.getElementById('imagePreview').style.display = 'none';
        
        // Reset variables
        uploadedImage = null;
        roomAnalysis = null;
        selectedFurniture = [];
        
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}
