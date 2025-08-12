@extends('layout')

@section('content')
<link rel="stylesheet" href="{{asset('css/home.css')}}">

<div class="homeContainer">
    <div class="homeInternal col-sm-8 animate-slide-left">
        <img src="{{asset('images/homepage1 left.jpeg')}}" alt="">
            <h1 id="home1word1" class="animate-slide-top animate-delay-1">FURNITURE</h1>
            <h3 id="home1word2" class="animate-slide-right animate-delay-2">WITH</h3>
            <h1 id="home1word3" class="animate-slide-top animate-delay-3">QUALITY WOOD</h1>
            <h3 id="home1word4" class="animate-slide-right animate-delay-4">HIGH</h3>
            <p id="home1word5" class="animate-fade-scale animate-delay-5">INTERFUDE offers stunning and high-quality furniture designs to elevate your living space. Discover a world of style, comfort,<br> and durability — and start building your dream home today by exploring our website.</p>
            <div class="homeInternalRow animate-bounce-in animate-delay-6">
                <div class="homeInternalRowLink col-sm-6">
                    <a href="{{ route('about.us') }}" class="glow-link" id="homeFirstLink">About us</a>
                    <a href="{{ route('furniture') }}" class="glow-link" id="homeSecondLink">View the new Collection</a>
                </div>
            </div>
            <div class="homeInternalRow2 col-sm-12 animate-slide-bottom animate-delay-3">
                <div class="lefthomeInternalRow2 col-sm 6">
                    <img src="{{asset('images/home1internal1.jpg')}}" id="home1internal1" alt="">
                    <img src="{{asset('images/home1internal2.jpg')}}" id="home1internal2" alt="">
                    <img src="{{asset('images/home1internal3.jpg')}}" id="home1internal3" alt=""> 
                </div>
                <div class="righthomeInternalRow2 col-sm-6">
                    <p>Discover the modern trends for the upcoming spring season</p>
                </div>
            </div>
            <div class="companyName animate-rotate-in animate-delay-4">
                <h4>INTERFUDE</h4>
            </div>
    </div>
    <div class="homeInternal2 col-sm-4 animate-slide-right">
        <img src="{{asset('images/homepage1 right.jpeg')}}" alt="">
        <div class="homeInternalRow3 col-sm-12 animate-fade-scale animate-delay-2">
                <div class="lefthomeInternalRow3 col-sm-6">
                    <img src="{{asset('images/home1internal4.jpg')}}" alt="">
                </div>
                <div class="righthomeInternalRow3 col-sm-6"> 
                    <h2>Soft Chair</h2>
                    <p>Discover the modern trends for the upcoming spring...</p>
                </div>
        </div>
        <div class="socialLink row animate-bounce-in animate-delay-5">
            <a href="https://www.instagram.com" target="_blank" class="glow-link">
                <img src="{{asset('images/instagramLogo.png')}}" alt="Instagram">
            </a>
            <a href="https://www.facebook.com" target="_blank" class="glow-link">
                <img src="{{asset('images/facebookLogo.png')}}" alt="Facebook">
            </a>
            <a href="https://www.linkedin.com" target="_blank" class="glow-link">
                <img src="{{asset('images/linkedinLogo.png')}}" alt="LinkedIn">
            </a>
        </div>
    </div>
</div>
<div class="homeInternal3 animate-slide-bottom animate-delay-4">
    <div class="bottomRow3 col-sm-12">
        <div class="leftInternalRow3 col-sm-4 animate-slide-left animate-delay-1">
            <p>We design physical <br> experiences that create <br>more happy in the world</p>
        </div>
        <div class="centerInternalRow3 col-sm-4 animate-fade-scale animate-delay-2">
            <h2>We design modern design and functional furniture that makes your life easier</h2>
        </div>
        <div class="rightInternalRow3 col-sm-4 animate-slide-right animate-delay-3">
                <div class="companyLogo">
                    <img src="{{asset('images/blacklogo.png')}}"  alt="">
                </div>
                <div class="row3RightContainer">
                    <div class="rightInternalPhoto">
                        <img src="{{asset('images/bottomFur1.jpg')}}" alt="">
                        <img src="{{asset('images/bottomFur2.jpg')}}" alt="">
                        <img src="{{asset('images/bottomFur3.jpg')}}" alt="">
                        <img src="{{asset('images/bottomFur4.jpg')}}" alt="">
                    </div>
                    <div class="row3WordContainer">
                        <h3>2K+</h3>
                        <p>Lives have been transformed</p>
                    </div>
                </div>
        </div>
    </div>
</div>
<div class="homeContainer2">
    <div class="word2Row animate-slide-top animate-delay-1">
        <div class="leftHome2 animate-slide-left animate-delay-2">
            <p>Projects</p>
            <h1>Creating Memorable Spaces</h1>
            <p>We design physical experiences that create more happy in the world.</p>
        </div>
        <div class="rightHome2 animate-slide-right animate-delay-3">
            <p>Emphasize minimalism with a focus on clean lines, muted color pallettes,<br> and classic typography. Integrate subtle textures nad soft gradients to add <br> depth without overwhelming the viewer. The design shoudl exude elegance <br>and sophisticationm while maintaining a welcoming and warm atmosphere.</p>
        </div>
    </div>
    <div class="selectionLink animate-fade-scale animate-delay-4">
        <a href="{{ route('furniture') }}?search=sofa" class="glow-link">Sofas & Couches</a>
        <a href="{{ route('furniture') }}?search=coffee table" class="glow-link">Coffee Tables</a>
        <a href="{{ route('furniture') }}?search=tv stand" class="glow-link">TV Stands & Media Consoles</a>
        <a href="{{ route('furniture') }}?search=accent chair" class="glow-link">Accent Chairs</a>
        <a href="{{ route('furniture') }}?search=bookcase" class="glow-link">Bookcases & Shelving</a>
        <a href="{{ route('furniture') }}?search=dresser" class="glow-link">Dressers</a>
    </div>
    <div class="productSelection animate-bounce-in animate-delay-5">
        @foreach($products as $product)
            <div class="productCard" 
                 data-name="{{ strtolower($product->Fname) }}" 
                 data-tags="{{ $product->Ftags ? strtolower($product->Ftags) : '' }}"
                 style="background-image: url('{{ asset('Fimage/' . explode('|', $product->Fimage)[0]) }}');">
                <!-- AR View Icon -->
                @if($product->F3dModel)
                    <div class="ar-view-icon" onclick="openARView({{ $product->id }}, '{{ $product->F3dModel }}');" title="Click to view in AR">
                        <i class="ar-icon">📱</i>
                        <span class="ar-text">View {{ $product->Fname }} in AR</span>
                    </div>
                    <script>
                        console.log('AR View available for product {{ $product->id }}: {{ $product->Fname }}');
                        console.log('3D Model files: {{ $product->F3dModel }}');
                        console.log('AR button rendered for product {{ $product->id }}');
                    </script>
                @else
                    <script>
                        console.log('No 3D model for product {{ $product->id }}: {{ $product->Fname }}');
                    </script>
                @endif
                <!-- Product Name Link -->
                <div class="productDes">
                    <a href="{{ route('product.details', ['id' => $product->id]) }}" class="product-name-link">
                        <h3>{{ $product->Fname }}</h3>
                    </a>
                </div>
                <!-- Product Tags -->
                @if($product->Ftags)
                    <div class="productTags">
                        @foreach(explode(',', $product->Ftags) as $tag)
                            <span class="productTag">{{ trim($tag) }}</span>
                        @endforeach
                    </div>
                @endif
                
                <!-- Product Dimensions -->
                @if($product->Fheight || $product->Flength || $product->Fwidth)
                    <div class="productDimensions">
                        <div class="dimension-item">
                            <span class="dimension-label">H:</span>
                            <span class="dimension-value">{{ $product->Fheight ? number_format($product->Fheight, 1) : 'N/A' }} cm</span>
                        </div>
                        <div class="dimension-item">
                            <span class="dimension-label">L:</span>
                            <span class="dimension-value">{{ $product->Flength ? number_format($product->Flength, 1) : 'N/A' }} cm</span>
                        </div>
                        <div class="dimension-item">
                            <span class="dimension-label">W:</span>
                            <span class="dimension-value">{{ $product->Fwidth ? number_format($product->Fwidth, 1) : 'N/A' }} cm</span>
                        </div>
                    </div>
                @endif
                
                <div class="productDes2">
                    <h4>RM {{ number_format($product->Fprice, 2) }}</h4>
                </div>
            </div>
        @endforeach
    </div>
</div>
<div class="homeContainer3">
    <div class="home3Left animate-slide-left animate-delay-1">
        <p id="home3LeftWord">FAQs</p>
        <h1>EVERYTHING YOU NEED TO KNOW</h1>
        <p>Everything you need to know about the product and billing. Can't find the answer <br> you're looking for? Please chat to our friendly team</p>
    </div>
    <div class="home3Right animate-slide-right animate-delay-2">
        <ul class="acc">
            <li>
                <button class="acc_ctrl"><h2>Sofa</h2></button>
                <div class="acc_panel">
                    <p>GM Holden Ltd, commonly known as Holden, is an Australian automaker that operates in Australasia and is headquartered in Port Melbourne, Victoria. The company was founded in 1856 as a saddlery manufacturer in South Australia.</p>
                </div>
            </li>
            <li>
                <button class="acc_ctrl"><h2>Chair</h2></button>
                <div class="acc_panel">
                    <p>The Ford Motor Company (commonly referred to as simply Ford) is an American multinational automaker headquartered in Dearborn, Michigan, a suburb of Detroit. It was founded by Henry Ford and incorporated on June 16, 1903.</p>
                </div>
            </li>
            <li>
                <button class="acc_ctrl"><h2>Cabinet</h2></button>
                <div class="acc_panel" id="acc_panel3">
                    <p>Toyota Motor Corporation is a Japanese automotive manufacturer which was founded by Kiichiro Toyoda in 1937 as a spinoff from his father's company Toyota Industries, which is currently headquartered in Toyota, Aichi Prefecture, Japan.</p>
                </div>
            </li>
    </ul>
    </div>
</div>


<script src="{{ asset('js/home.js') }}"></script>
<script src="{{ asset('js/arView.js') }}"></script>
<script src="{{ asset('js/ar-model.js') }}"></script>
@endsection