<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Furniture;
use Illuminate\Support\Facades\Log;

class aiDesignController extends Controller
{
    /**
     * Show the AI design page
     */
    public function showAIDesign()
    {
        return view('aiDesign');
    }

    /**
     * Get AI furniture suggestions based on room analysis
     */
    public function getSuggestions(Request $request)
    {
        try {
            $roomStyle = $request->input('roomStyle');
            $colorScheme = $request->input('colorScheme');
            $roomType = $request->input('roomType');

            Log::info('AI Design Request:', [
                'roomStyle' => $roomStyle,
                'colorScheme' => $colorScheme,
                'roomType' => $roomType
            ]);

            // Get furniture suggestions based on room analysis
            $suggestions = $this->getFurnitureSuggestions($roomStyle, $colorScheme, $roomType);

            return response()->json([
                'success' => true,
                'suggestions' => $suggestions
            ]);

        } catch (\Exception $e) {
            Log::error('AI Design Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error getting suggestions'
            ], 500);
        }
    }

    /**
     * Get furniture suggestions based on room characteristics
     */
    private function getFurnitureSuggestions($roomStyle, $colorScheme, $roomType)
    {
        // Get all furniture from database
        $allFurniture = Furniture::all();

        // Filter furniture based on room characteristics
        $suggestions = [];

        foreach ($allFurniture as $furniture) {
            $score = $this->calculateFurnitureScore($furniture, $roomStyle, $colorScheme, $roomType);
            
            if ($score > 0.5) { // Only include furniture with good match score
                $suggestions[] = [
                    'id' => $furniture->id,
                    'name' => $furniture->Fname,
                    'description' => $this->generateDescription($furniture, $roomStyle, $roomType),
                    'price' => number_format($furniture->Fprice, 2),
                    'image' => asset('Fimage/' . explode('|', $furniture->Fimage)[0]),
                    'score' => $score
                ];
            }
        }

        // Sort by score (highest first) and limit to top 6
        usort($suggestions, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return array_slice($suggestions, 0, 6);
    }

    /**
     * Calculate how well furniture matches the room
     */
    private function calculateFurnitureScore($furniture, $roomStyle, $colorScheme, $roomType)
    {
        $score = 0.5; // Base score

        // Check if furniture has tags that match room style
        if ($furniture->Ftags) {
            $tags = explode(',', strtolower($furniture->Ftags));
            $roomStyleLower = strtolower($roomStyle);
            
            foreach ($tags as $tag) {
                $tag = trim($tag);
                if (strpos($tag, $roomStyleLower) !== false) {
                    $score += 0.3;
                }
            }
        }

        // Room type matching logic
        $roomTypeLower = strtolower($roomType);
        $furnitureNameLower = strtolower($furniture->Fname);
        
        if (strpos($roomTypeLower, 'living') !== false && 
            (strpos($furnitureNameLower, 'sofa') !== false || 
             strpos($furnitureNameLower, 'coffee') !== false ||
             strpos($furnitureNameLower, 'tv') !== false)) {
            $score += 0.4;
        }
        
        if (strpos($roomTypeLower, 'bedroom') !== false && 
            (strpos($furnitureNameLower, 'bed') !== false || 
             strpos($furnitureNameLower, 'wardrobe') !== false ||
             strpos($furnitureNameLower, 'dresser') !== false)) {
            $score += 0.4;
        }
        
        if (strpos($roomTypeLower, 'dining') !== false && 
            (strpos($furnitureNameLower, 'dining') !== false || 
             strpos($furnitureNameLower, 'table') !== false ||
             strpos($furnitureNameLower, 'chair') !== false)) {
            $score += 0.4;
        }

        // Price-based scoring (prefer mid-range furniture)
        $price = $furniture->Fprice;
        if ($price >= 500 && $price <= 3000) {
            $score += 0.1;
        }

        return min($score, 1.0); // Cap at 1.0
    }

    /**
     * Generate description for furniture based on room context
     */
    private function generateDescription($furniture, $roomStyle, $roomType)
    {
        $descriptions = [
            'Modern' => 'Perfect for your modern space',
            'Contemporary' => 'Contemporary design that fits your style',
            'Traditional' => 'Classic design with timeless appeal',
            'Minimalist' => 'Clean and minimal design',
            'Scandinavian' => 'Scandinavian-inspired simplicity',
            'Industrial' => 'Industrial chic for your space',
            'Bohemian' => 'Bohemian charm and character'
        ];

        $baseDescription = $descriptions[$roomStyle] ?? 'Perfect for your space';
        
        return $baseDescription . ' - ' . $furniture->Fname;
    }

    /**
     * Save user's design
     */
    public function saveDesign(Request $request)
    {
        try {
            $designData = $request->all();
            
            // Here you would save the design to database
            // For now, just log the design data
            Log::info('Design Saved:', $designData);

            return response()->json([
                'success' => true,
                'message' => 'Design saved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Save Design Error:', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error saving design'
            ], 500);
        }
    }
}
