@extends('layout')

@section('content')
<link rel="stylesheet" href="{{ asset('css/about-us.css') }}">
<div class="about-container">
    <!-- Top Section: About Company and Philosophy -->
    <div class="about-top-section animate-fade-scale animate-delay-1">
        <div class="about-left animate-slide-left animate-delay-2">
            <div class="company-logo">
                <img src="{{ asset('images/blacklogo.png') }}" alt="INTERFUDE Logo" class="logo-img">
            </div>
            <h1 class="about-title">ABOUT US</h1>
            <div class="about-description">
                <p class="company-tagline">Premium Furniture & Interior Design</p>
                <p class="company-philosophy">Modern Elegance: Designs featuring clean lines, premium materials, and timeless aesthetics that transform your living spaces into sanctuaries of comfort and style.</p>
            </div>
        </div>
        
        <div class="about-center animate-fade-scale animate-delay-3">
            <div class="main-showroom-image">
                <img src="{{ asset('images/homepage1 left.jpeg') }}" alt="INTERFUDE Showroom" class="showroom-img">
            </div>
        </div>
        
        <div class="about-right animate-slide-right animate-delay-4">
            <div class="philosophy-image">
                <img src="{{ asset('images/home1internal1.jpg') }}" alt="Our Design Philosophy" class="philosophy-img">
            </div>
            <h2 class="philosophy-title">Our Philosophy</h2>
            <p class="philosophy-text">At INTERFUDE, we believe in creating luxurious, personalized environments that reflect our clients' unique tastes and lifestyles. Every piece we design tells a story of craftsmanship, innovation, and timeless beauty.</p>
        </div>
    </div>

    <!-- Bottom Section: Our Collections -->
    <div class="team-section animate-slide-bottom animate-delay-2">
        <h2 class="team-title">OUR COLLECTIONS</h2>
        
        <div class="team-intro">
            <div class="team-image-gallery">
                <img src="{{ asset('images/home1internal2.jpg') }}" alt="Our Custom Furniture" class="gallery-img animate-fade-scale animate-delay-3">
                <img src="{{ asset('images/homepage1 left.jpeg') }}" alt="Furniture Collection" class="gallery-img animate-fade-scale animate-delay-4">
                <img src="{{ asset('images/home1internal1.jpg') }}" alt="Design Process" class="gallery-img animate-fade-scale animate-delay-5">
                <img src="{{ asset('images/home1internal3.jpg') }}" alt="Showroom" class="gallery-img animate-fade-scale animate-delay-6">
            </div>
            <p class="team-description">Discover our carefully curated collections that blend contemporary design with timeless elegance. Each piece is crafted with attention to detail and premium materials.</p>
        </div>
        
        <div class="principals-grid">
            <div class="principal-card animate-slide-left animate-delay-4">
                <div class="principal-image">
                    <img src="{{ asset('images/home1internal3.jpg') }}" alt="Living Room Collection" class="principal-img">
                </div>
                <h3 class="principal-name">Living Room Collection</h3>
                <p class="principal-title">PREMIUM SOFAS & SEATING</p>
                <p class="principal-bio">Transform your living space with our luxurious sofas, armchairs, and coffee tables. Each piece combines comfort with sophisticated design, perfect for creating inviting family spaces.</p>
            </div>
            
            <div class="principal-card animate-slide-right animate-delay-5">
                <div class="principal-image">
                    <img src="{{ asset('images/home1internal4.jpg') }}" alt="Bedroom Collection" class="principal-img">
                </div>
                <h3 class="principal-name">Bedroom Collection</h3>
                <p class="principal-title">SLEEP & STORAGE SOLUTIONS</p>
                <p class="principal-bio">Create your perfect sanctuary with our bedroom furniture. From elegant bed frames to spacious wardrobes, we offer everything you need for a restful and organized bedroom.</p>
            </div>
        </div>
    </div>

    <!-- Company Values -->
    <div class="values-section animate-slide-top animate-delay-3">
        <h2 class="values-title">Our Core Values</h2>
        <div class="values-grid">
            <div class="value-item animate-bounce-in animate-delay-4">
                <div class="value-icon">🎨</div>
                <h3>Design Excellence</h3>
                <p>Every piece is crafted with meticulous attention to detail and innovative design principles.</p>
            </div>
            <div class="value-item animate-bounce-in animate-delay-5">
                <div class="value-icon">🌱</div>
                <h3>Sustainability</h3>
                <p>We use eco-friendly materials and sustainable practices in our manufacturing process.</p>
            </div>
            <div class="value-item animate-bounce-in animate-delay-6">
                <div class="value-icon">🤝</div>
                <h3>Customer Focus</h3>
                <p>Your satisfaction is our priority. We're here to help you create your dream space.</p>
            </div>
            <div class="value-item animate-bounce-in animate-delay-7">
                <div class="value-icon">⚡</div>
                <h3>Innovation</h3>
                <p>We embrace cutting-edge technologies like AR to enhance your shopping experience.</p>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <div class="contact-section animate-fade-scale animate-delay-4">
        <h2 class="contact-title">Get In Touch</h2>
        <div class="contact-content">
            <div class="contact-info animate-slide-left animate-delay-5">
                <h3>Visit Our Showroom</h3>
                <p>📍 123 Furniture Street, Design District, Kuala Lumpur</p>
                <p>📞 +60 12-345 6789</p>
                <p>✉️ hello@interfude.com</p>
                <p>🕒 Mon-Sat: 9AM-6PM</p>
            </div>
            <div class="contact-form animate-slide-right animate-delay-6">
                <h3>Send us a Message</h3>
                <form>
                    <input type="text" placeholder="Your Name" class="form-input">
                    <input type="email" placeholder="Your Email" class="form-input">
                    <textarea placeholder="Your Message" class="form-textarea"></textarea>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Social Links -->
    <div class="social-section animate-bounce-in animate-delay-5">
        <h3 class="social-title">Follow Us</h3>
        <div class="social-links">
            <a href="#" class="social-link">
                <img src="{{ asset('images/instagramLogo.png') }}" alt="Instagram">
            </a>
            <a href="#" class="social-link">
                <img src="{{ asset('images/facebookLogo.png') }}" alt="Facebook">
            </a>
            <a href="#" class="social-link">
                <img src="{{ asset('images/linkedinLogo.png') }}" alt="LinkedIn">
            </a>
        </div>
    </div>
</div>
@endsection 