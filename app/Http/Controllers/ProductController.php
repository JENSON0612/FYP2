<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Furniture;
use Illuminate\Support\Facades\Session;

class ProductController extends Controller
{
    public function showHome(){
        $products = \App\Models\Furniture::all();
        return view('home', compact('products'));
    }

    public function add(Request $r){
        // Debug: Log file information
        if($r->hasFile('F3dModel')) {
            $models = $r->file('F3dModel');
            foreach($models as $index => $model) {
                \Log::info('3D Model File Debug:', [
                    'index' => $index,
                    'original_name' => $model->getClientOriginalName(),
                    'mime_type' => $model->getMimeType(),
                    'size' => $model->getSize(),
                    'extension' => $model->getClientOriginalExtension(),
                    'is_valid' => $model->isValid(),
                    'error' => $model->getError(),
                ]);
            }
        } else {
            \Log::info('No F3dModel files uploaded');
        }

        // Validate the request
        $r->validate([
            'Fname' => 'required|string|max:255',
            'Fdescription' => 'required|string',
            'Fprice' => 'required|numeric|min:0',
            'Fheight' => 'nullable|numeric|min:0',
            'Flength' => 'nullable|numeric|min:0',
            'Fwidth' => 'nullable|numeric|min:0',
            'Fimage' => 'required|array',
            'Fimage.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'F3dModel.*' => 'nullable|file|max:10240',
        ], [
            'F3dModel.*.max' => '3D model files must not exceed 10MB.',
            'F3dModel.*.file' => 'Please select a valid 3D model file.',
        ]);

        // Additional validation for 3D model files
        if($r->hasFile('F3dModel')) {
            $models = $r->file('F3dModel');
            foreach($models as $index => $model) {
                $extension = strtolower($model->getClientOriginalExtension());
                if (!in_array($extension, ['glb', 'usdz'])) {
                    return redirect()->back()
                        ->withErrors(['F3dModel' => "File {$model->getClientOriginalName()} must be GLB or USDZ format."])
                        ->withInput();
                }
            }
        }

        $Fimage = array();
        if($r->hasFile('Fimage')){
            $images = $r->file('Fimage');
            foreach($images as $image){
                $filename = uniqid(). '_' . $image->getClientOriginalName();
                $image->move(public_path('Fimage'), $filename);
                $Fimage[] = $filename;
            }
        }

        $F3dModel = array();
        if($r->hasFile('F3dModel')){
            $models = $r->file('F3dModel');
            foreach($models as $model){
                $filename = uniqid(). '_' . $model->getClientOriginalName();
                $model->move(public_path('ARmodels'), $filename);
                $F3dModel[] = $filename;
            }
        }

        $furniture = Furniture::create([
            'Fname' => $r->Fname,
            'Fdescription' => $r->Fdescription,
            'Fprice' => $r->Fprice,
            'Fheight' => $r->Fheight,
            'Flength' => $r->Flength,
            'Fwidth' => $r->Fwidth,
            'Fimage' => implode('|', $Fimage),
            'Ftags' => $r->Ftags,
            'F3dModel' => !empty($F3dModel) ? implode('|', $F3dModel) : null,
        ]);
        
        return redirect()->route('productManagement')->with('success', 'Product uploaded successfully!');
    }

    public function viewProductManagement(){
        $view = Furniture::all();
        return view('productManagement')->with('products', $view);
    }

    public function showProductDetail(){
        $view=Product::all()->where('id', $id);
        return view('displayProductDetail')->with('products', $view);
    }

    public function show($id)
    {
        $product = \App\Models\Furniture::findOrFail($id);
        return view('displayProductDetail', compact('product'));
    }

    public function showUploadForm() {
        return view('uploadProduct');
    }

    public function edit($id) {
        $product = Furniture::findOrFail($id);
        return view('editProduct', compact('product'));
    }

    public function update(Request $request, $id) {
        $product = Furniture::findOrFail($id);
        $product->Fname = $request->Fname;
        $product->Fdescription = $request->Fdescription;
        $product->Fprice = $request->Fprice;
        $product->Fheight = $request->Fheight;
        $product->Flength = $request->Flength;
        $product->Fwidth = $request->Fwidth;
        $product->Ftags = $request->Ftags;

        // Start with existing images
        $existingImages = $product->Fimage ? explode('|', $product->Fimage) : [];

        // Add new images if any
        if($request->hasFile('Fimage')) {
            foreach($request->file('Fimage') as $image) {
                $filename = uniqid(). '_' . $image->getClientOriginalName();
                $image->move(public_path('Fimage'), $filename);
                $existingImages[] = $filename;
            }
        }

        $product->Fimage = implode('|', $existingImages);

        // Handle 3D models
        $existingModels = $product->F3dModel ? explode('|', $product->F3dModel) : [];

        // Add new 3D models if any
        if($request->hasFile('F3dModel')) {
            foreach($request->file('F3dModel') as $model) {
                $filename = uniqid(). '_' . $model->getClientOriginalName();
                $model->move(public_path('ARmodels'), $filename);
                $existingModels[] = $filename;
            }
        }

        $product->F3dModel = !empty($existingModels) ? implode('|', $existingModels) : null;
        $product->save();

        return redirect()->route('productManagement')->with('success', 'Product updated successfully!');
    }

    public function destroy($id) {
        $product = Furniture::findOrFail($id);
        $product->delete();
        return redirect()->route('productManagement')->with('success', 'Product deleted successfully!');
    }

    public function showFurniture(Request $request) {
        $search = $request->get('search');
        
        if ($search) {
            // Debug: Log the search term
            \Log::info('Search term: ' . $search);
            
            // Make search case-insensitive and more flexible
            $searchTerm = strtolower(trim($search));
            
            // First, let's log all products to see what we have
            $allProducts = \App\Models\Furniture::all();
            \Log::info('All products in database:');
            foreach($allProducts as $product) {
                \Log::info('- ' . $product->Fname . ' (Tags: ' . $product->Ftags . ')');
            }
            
            $products = \App\Models\Furniture::where(function($query) use ($searchTerm) {
                $query->whereRaw('LOWER(Fname) LIKE ?', ['%' . $searchTerm . '%'])
                      ->orWhereRaw('LOWER(Ftags) LIKE ?', ['%' . $searchTerm . '%'])
                      ->orWhereRaw('LOWER(Fdescription) LIKE ?', ['%' . $searchTerm . '%']);
            })->get();
            
            // Debug: Log the results
            \Log::info('Search results count: ' . $products->count());
            foreach($products as $product) {
                \Log::info('Found product: ' . $product->Fname . ' - Tags: ' . $product->Ftags);
            }
        } else {
            $products = \App\Models\Furniture::all();
        }
        
        return view('furniture', compact('products', 'search'));
    }

    public function addToCart($id) {
        $cart = session()->get('cart', []);
        if (!in_array($id, $cart)) {
            $cart[] = $id;
        }
        session(['cart' => $cart]);
        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function showCart() {
        $cart = session('cart', []);
        $products = \App\Models\Furniture::whereIn('id', $cart)->get();
        return view('cart', compact('products'));
    }

    public function showBookingAppointment() {
        $cart = session('cart', []);
        $products = \App\Models\Furniture::whereIn('id', $cart)->get();
        $total = $products->sum('Fprice');
        return view('bookingAppointment', compact('products', 'total'));
    }

    public function generateAgreementPDF(Request $request) {
        $request->validate([
            'appointment_date' => 'required|date',
            'user_name' => 'required|string|max:255',
            'user_phone' => 'required|string|max:20',
            'user_address' => 'required|string|max:500',
            'user_email' => 'required|email|max:255',
        ], [
            'appointment_date.required' => 'Please select an appointment date.',
            'user_name.required' => 'Please enter your name.',
            'user_phone.required' => 'Please enter your phone number.',
            'user_address.required' => 'Please enter your address.',
            'user_email.required' => 'Please enter your email address.',
            'user_email.email' => 'Please enter a valid email address.',
        ]);

        $cart = session('cart', []);
        $products = \App\Models\Furniture::whereIn('id', $cart)->get();
        $total = $products->sum('Fprice');
        $appointmentDate = $request->input('appointment_date');
        $userName = $request->input('user_name');
        $userPhone = $request->input('user_phone');
        $userAddress = $request->input('user_address');
        $userEmail = $request->input('user_email');

        $appointment = \App\Models\Appointment::create([
            'appointment_date' => $appointmentDate,
            'user_name' => $userName,
            'user_phone' => $userPhone,
            'user_address' => $userAddress,
            'user_email' => $userEmail,
            'total_price' => $total,
            'products_data' => $products->toArray(),
            'status' => 'pending'
        ]);

        $pdf = \PDF::loadView('agreementPDF', [
            'products' => $products,
            'total' => $total,
            'appointmentDate' => $appointmentDate,
            'userName' => $userName,
            'userPhone' => $userPhone,
            'userAddress' => $userAddress,
            'userEmail' => $userEmail
        ]);

        session()->forget('cart');
        return $pdf->download('agreement.pdf');
    }

    public function showUserInfoForm(Request $request) {
        // Validate appointment date is selected
        $request->validate([
            'appointment_date' => 'required|date',
        ], [
            'appointment_date.required' => 'Please select an appointment date.',
        ]);

        $cart = session('cart', []);
        $products = \App\Models\Furniture::whereIn('id', $cart)->get();
        $total = $products->sum('Fprice');
        $appointmentDate = $request->input('appointment_date');
        return view('userInfoForm', compact('products', 'total', 'appointmentDate'));
    }

    public function removeFromCart($id) {
        $cart = session()->get('cart', []);
        $cart = array_filter($cart, function($item) use ($id) {
            return $item != $id;
        });
        session(['cart' => $cart]);
        
        // Check if we're coming from cart page or booking page
        if (request()->headers->get('referer') && str_contains(request()->headers->get('referer'), '/cart')) {
            return redirect()->route('cart.show');
        } else {
            return redirect()->route('booking.appointment');
        }
    }

    public function showAboutUs()
    {
        return view('about-us');
    }

    public function viewAppointments()
    {
        $appointments = \App\Models\Appointment::orderBy('created_at', 'desc')->get();
        return view('appointments', compact('appointments'));
    }

    public function updateAppointmentStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled'
        ]);

        $appointment = \App\Models\Appointment::findOrFail($id);
        $appointment->update(['status' => $request->status]);

        return redirect()->route('appointments')->with('success', 'Appointment status updated successfully!');
    }
}
