document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchForm = document.querySelector('.search-form');
    
    // Debug click events on product cards
    const productCards = document.querySelectorAll('.productCard');
    productCards.forEach(card => {
        console.log('Product card found:', card);
        
        // Debug AR button clicks
        const arButton = card.querySelector('.ar-view-icon');
        if (arButton) {
            console.log('AR button found in card:', arButton);
            arButton.addEventListener('click', function(e) {
                console.log('AR button clicked!', e);
                e.stopPropagation();
            });
        }
        
        // Debug product name link clicks
        const productLink = card.querySelector('.product-name-link');
        if (productLink) {
            console.log('Product link found in card:', productLink);
            productLink.addEventListener('click', function(e) {
                console.log('Product link clicked!', e);
            });
        }
    });
    
    // Auto-submit form when user types and stops typing
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            if (this.value.trim() !== '') {
                searchForm.submit();
            }
        }, 500); // Wait 500ms after user stops typing
    });
    
    // Submit on Enter key
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchForm.submit();
        }
    });
    
    // Focus animation
    searchInput.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
    });
    
    searchInput.addEventListener('blur', function() {
        if (this.value === '') {
            this.parentElement.classList.remove('focused');
        }
    });
    
    // Clear search functionality
    const clearSearch = () => {
        searchInput.value = '';
        window.location.href = '{{ route("furniture") }}';
    };
    
    // Add clear button if there's a search term
    if (searchInput.value.trim() !== '') {
        const clearBtn = document.createElement('button');
        clearBtn.type = 'button';
        clearBtn.innerHTML = '✕';
        clearBtn.className = 'clear-search-btn';
        clearBtn.onclick = clearSearch;
        searchInput.parentElement.appendChild(clearBtn);
    }
    
    // See More Button Functionality
    const seeMoreBtn = document.getElementById('seeMoreBtn');
    if (seeMoreBtn) {
        seeMoreBtn.addEventListener('click', function() {
            // Add loading state
            this.classList.add('loading');
            this.innerHTML = '<span class="see-more-text">Loading...</span><i class="see-more-icon">⟳</i>';
            
            // Simulate loading more products (you can replace this with actual AJAX call)
            setTimeout(() => {
                // Remove loading state
                this.classList.remove('loading');
                this.innerHTML = '<span class="see-more-text">See More Products</span><i class="see-more-icon">↓</i>';
                
                // For now, just scroll to show more products or expand the view
                // You can implement actual pagination or infinite scroll here
                const productGrid = document.getElementById('productGrid');
                if (productGrid) {
                    // Smooth scroll to show more products
                    productGrid.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start' 
                    });
                    
                    // Optional: Show a message that more products are being loaded
                    showMessage('More products loaded!', 'success');
                }
            }, 1500); // Simulate 1.5 second loading time
        });
    }
    
    // Helper function to show messages
    function showMessage(message, type = 'info') {
        // Create message element
        const messageEl = document.createElement('div');
        messageEl.className = `message message-${type}`;
        messageEl.textContent = message;
        messageEl.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            z-index: 1000;
            animation: slideIn 0.3s ease-out;
            background: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#007bff'};
        `;
        
        // Add animation CSS
        if (!document.querySelector('#message-styles')) {
            const style = document.createElement('style');
            style.id = 'message-styles';
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOut {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
        }
        
        document.body.appendChild(messageEl);
        
        // Remove message after 3 seconds
        setTimeout(() => {
            messageEl.style.animation = 'slideOut 0.3s ease-in';
            setTimeout(() => {
                if (messageEl.parentNode) {
                    messageEl.parentNode.removeChild(messageEl);
                }
            }, 300);
        }, 3000);
    }
}); 