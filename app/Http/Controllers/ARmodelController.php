<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Furniture;

class ARmodelController extends Controller
{
    public function showARModel(Request $request)
    {
        $modelFiles = null;
        $productId = null;
        $productName = null;
        
        if ($request->isMethod('post')) {
            $productId = $request->input('product_id');
            $modelFiles = $request->input('model_files');
            
            // Debug: Log what we received
            \Log::info('AR Model Debug:', [
                'product_id' => $productId,
                'model_files_input' => $modelFiles,
                'request_method' => $request->method()
            ]);
            
            if ($productId && $modelFiles) {
                // Get the product details
                $product = Furniture::find($productId);
                if ($product) {
                    $modelFiles = $product->F3dModel;
                    $productName = $product->Fname;
                    \Log::info('Product found:', [
                        'product_id' => $product->id,
                        'product_name' => $product->Fname,
                        'F3dModel' => $product->F3dModel
                    ]);
                } else {
                    \Log::warning('Product not found for ID:', ['product_id' => $productId]);
                }
            } else {
                \Log::warning('Missing product_id or model_files:', [
                    'product_id' => $productId,
                    'model_files' => $modelFiles
                ]);
            }
        } else {
            \Log::info('AR Model accessed via GET method');
        }
        
        return view('ar-model', compact('modelFiles', 'productId', 'productName'));
    }
} 