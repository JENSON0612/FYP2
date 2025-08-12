<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Furniture;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class AIAutoDesignController extends Controller
{
    public function showAIAutoDesign()
    {
        return view('ai-auto-design');
    }

    public function analyzeRoom(Request $request)
    {
        $request->validate([
            'room_image' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        try {
            $image = $request->file('room_image');
            $filename = uniqid() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/room-images'), $filename);

            $roomAnalysis = $this->analyzeRoomImage($filename);
            $recommendedFurniture = $this->getRecommendedFurniture($roomAnalysis);

            Log::info('AI Auto Design - Furniture count: ' . count($recommendedFurniture));
            Log::info('AI Auto Design - Analysis: ' . json_encode($roomAnalysis));

            return response()->json([
                'success' => true,
                'room_image' => $filename,
                'analysis' => $roomAnalysis,
                'recommendations' => $recommendedFurniture
            ]);

        } catch (\Exception $e) {
            Log::error('AI Auto Design Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error processing image. Please try again.'
            ], 500);
        }
    }

    private function analyzeRoomImage($imagePath)
    {
        $imageUrl = basename($imagePath);
        
        // Enhanced analysis with detailed logging
        $analysis = [
            'room_type' => $this->detectRoomType($imageUrl),
            'color_scheme' => $this->analyzeColorScheme($imageUrl),
            'style' => $this->detectStyle($imageUrl),
            'space_analysis' => $this->analyzeSpace($imageUrl),
            'lighting' => $this->analyzeLighting($imageUrl),
            'detection_details' => $this->getDetectionDetails($imageUrl)
        ];

        return $analysis;
    }

    private function getDetectionDetails($imageUrl)
    {
        $imagePath = public_path('uploads/room-images/' . basename($imageUrl));
        $imageInfo = getimagesize($imagePath);
        
        if (!$imageInfo) {
            return ['error' => 'Could not analyze image'];
        }

        $width = $imageInfo[0];
        $height = $imageInfo[1];
        $aspectRatio = $width / $height;
        $area = $width * $height;
        
        $dominantColors = $this->getDominantColors($imagePath);
        $brightness = $this->calculateImageBrightness($imagePath);
        $contrast = $this->calculateImageContrast($imagePath);
        
        return [
            'image_dimensions' => [
                'width' => $width,
                'height' => $height,
                'aspect_ratio' => round($aspectRatio, 2),
                'area' => $area
            ],
            'color_analysis' => [
                'dominant_colors' => $dominantColors,
                'brightness' => round($brightness, 2),
                'contrast' => round($contrast, 2)
            ],
            'detection_factors' => [
                'aspect_ratio_category' => $this->getAspectRatioCategory($aspectRatio),
                'size_category' => $this->getSizeCategory($area),
                'brightness_category' => $this->getBrightnessCategory($brightness),
                'color_category' => $this->getColorCategory($dominantColors)
            ]
        ];
    }

    private function getAspectRatioCategory($aspectRatio)
    {
        if ($aspectRatio > 2.0) return 'very_wide';
        if ($aspectRatio > 1.5) return 'wide';
        if ($aspectRatio > 1.2) return 'moderately_wide';
        if ($aspectRatio < 0.6) return 'very_tall';
        if ($aspectRatio < 0.8) return 'tall';
        if ($aspectRatio < 1.0) return 'moderately_tall';
        return 'square';
    }

    private function getSizeCategory($area)
    {
        if ($area > 4000000) return 'very_large';
        if ($area > 2000000) return 'large';
        if ($area < 600000) return 'very_small';
        if ($area < 1200000) return 'small';
        return 'medium';
    }

    private function getBrightnessCategory($brightness)
    {
        if ($brightness > 0.7) return 'very_bright';
        if ($brightness > 0.5) return 'bright';
        if ($brightness < 0.3) return 'dark';
        return 'moderate';
    }

    private function getColorCategory($colors)
    {
        $warmCount = 0;
        $coolCount = 0;
        $cleanCount = 0;
        
        foreach ($colors as $color) {
            if (in_array($color, ['brown', 'beige', 'cream', 'orange', 'yellow'])) $warmCount++;
            if (in_array($color, ['blue', 'green', 'purple'])) $coolCount++;
            if (in_array($color, ['white', 'light_gray'])) $cleanCount++;
        }
        
        if ($warmCount > $coolCount && $warmCount > $cleanCount) return 'warm_dominant';
        if ($coolCount > $warmCount && $coolCount > $cleanCount) return 'cool_dominant';
        if ($cleanCount > $warmCount && $cleanCount > $coolCount) return 'clean_dominant';
        return 'mixed';
    }

    private function detectRoomType($imageUrl)
    {
        try {
            // Use a free image analysis service (Imagga)
            $apiKey = env('IMAGGA_API_KEY', '');
            $apiSecret = env('IMAGGA_API_SECRET', '');
            
            if ($apiKey && $apiSecret) {
                return $this->detectRoomTypeWithAPI($imageUrl, $apiKey, $apiSecret);
            } else {
                return $this->detectRoomTypeWithImageAnalysis($imageUrl);
            }
        } catch (\Exception $e) {
            Log::error('Room detection error: ' . $e->getMessage());
            return $this->basicRoomDetection($imageUrl);
        }
    }

    private function detectRoomTypeWithAPI($imageUrl, $apiKey, $apiSecret)
    {
        $imagePath = public_path('uploads/room-images/' . basename($imageUrl));
        $imageData = base64_encode(file_get_contents($imagePath));
        
        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . base64_encode($apiKey . ':' . $apiSecret)
        ])->post('https://api.imagga.com/v2/tags', [
            'image_base64' => $imageData,
            'language' => 'en'
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $tags = $data['result']['tags'] ?? [];
            
            return $this->analyzeTagsForRoomType($tags);
        }
        
        throw new \Exception('API request failed');
    }

    private function detectRoomTypeWithImageAnalysis($imageUrl)
    {
        $imagePath = public_path('uploads/room-images/' . basename($imageUrl));
        $imageInfo = getimagesize($imagePath);
        
        if (!$imageInfo) {
            return 'living_room';
        }

        // Analyze image characteristics
        $width = $imageInfo[0];
        $height = $imageInfo[1];
        $aspectRatio = $width / $height;
        $area = $width * $height;
        
        // Analyze dominant colors and patterns
        $dominantColors = $this->getDominantColors($imagePath);
        $brightness = $this->calculateImageBrightness($imagePath);
        $contrast = $this->calculateImageContrast($imagePath);
        
        // Enhanced room detection logic
        $roomScore = [
            'bedroom' => 0,
            'living_room' => 0,
            'kitchen' => 0,
            'dining_room' => 0,
            'bathroom' => 0,
            'office' => 0
        ];

        // Enhanced aspect ratio analysis with more nuanced logic
        if ($aspectRatio > 1.8) {
            $roomScore['living_room'] += 4; // Very wide = living room
            $roomScore['dining_room'] += 2;
        } elseif ($aspectRatio > 1.3) {
            $roomScore['living_room'] += 3;
            $roomScore['dining_room'] += 2;
            $roomScore['kitchen'] += 1;
        } elseif ($aspectRatio < 0.7) {
            $roomScore['bedroom'] += 4; // Very tall = bedroom
            $roomScore['bathroom'] += 2;
        } elseif ($aspectRatio < 0.9) {
            $roomScore['bedroom'] += 3;
            $roomScore['bathroom'] += 2;
            $roomScore['office'] += 1;
        } else {
            // Square-ish images
            $roomScore['dining_room'] += 3;
            $roomScore['kitchen'] += 2;
            $roomScore['office'] += 2;
        }

        // Enhanced color analysis with more sophisticated patterns
        $warmColors = ['brown', 'beige', 'cream', 'orange', 'yellow'];
        $coolColors = ['blue', 'green', 'purple', 'gray'];
        $cleanColors = ['white', 'light_gray'];
        $darkColors = ['black', 'dark_gray'];
        
        $warmCount = 0;
        $coolCount = 0;
        $cleanCount = 0;
        $darkCount = 0;
        
        foreach ($dominantColors as $color) {
            if (in_array($color, $warmColors)) {
                $warmCount++;
                $roomScore['bedroom'] += 2;
                $roomScore['living_room'] += 2;
                $roomScore['dining_room'] += 1;
            } elseif (in_array($color, $coolColors)) {
                $coolCount++;
                $roomScore['office'] += 2;
                $roomScore['bedroom'] += 1;
            } elseif (in_array($color, $cleanColors)) {
                $cleanCount++;
                $roomScore['kitchen'] += 3;
                $roomScore['bathroom'] += 3;
                $roomScore['office'] += 1;
            } elseif (in_array($color, $darkColors)) {
                $darkCount++;
                $roomScore['office'] += 2;
                $roomScore['living_room'] += 1;
            }
        }

        // Brightness and contrast analysis
        if ($brightness > 0.7) {
            $roomScore['kitchen'] += 2;
            $roomScore['bathroom'] += 2;
            $roomScore['office'] += 1;
        } elseif ($brightness < 0.3) {
            $roomScore['bedroom'] += 2;
            $roomScore['living_room'] += 1;
        }
        
        if ($contrast > 0.6) {
            $roomScore['office'] += 2;
            $roomScore['kitchen'] += 1;
        } elseif ($contrast < 0.3) {
            $roomScore['bedroom'] += 2;
        }

        // Size analysis with better thresholds
        if ($area > 3000000) {
            $roomScore['living_room'] += 3;
            $roomScore['dining_room'] += 2;
        } elseif ($area > 1500000) {
            $roomScore['living_room'] += 2;
            $roomScore['dining_room'] += 2;
            $roomScore['kitchen'] += 1;
        } elseif ($area < 500000) {
            $roomScore['bathroom'] += 3;
            $roomScore['office'] += 2;
        } elseif ($area < 1000000) {
            $roomScore['bathroom'] += 2;
            $roomScore['office'] += 2;
            $roomScore['bedroom'] += 1;
        }

        // Color distribution analysis
        if ($cleanCount > 2) {
            $roomScore['kitchen'] += 3;
            $roomScore['bathroom'] += 3;
        }
        
        if ($warmCount > 2) {
            $roomScore['bedroom'] += 3;
            $roomScore['living_room'] += 2;
        }
        
        if ($coolCount > 1) {
            $roomScore['office'] += 3;
        }

        // Return room type with highest score
        $detectedRoom = array_keys($roomScore, max($roomScore))[0];
        
        // Log the detection process for debugging
        Log::info('Room detection analysis', [
            'image' => basename($imageUrl),
            'aspect_ratio' => $aspectRatio,
            'brightness' => $brightness,
            'contrast' => $contrast,
            'dominant_colors' => $dominantColors,
            'room_scores' => $roomScore,
            'detected_room' => $detectedRoom
        ]);
        
        return $detectedRoom;
    }

    private function analyzeTagsForRoomType($tags)
    {
        $roomKeywords = [
            'bedroom' => ['bed', 'bedroom', 'mattress', 'pillow', 'nightstand', 'dresser', 'sleep'],
            'living_room' => ['sofa', 'couch', 'tv', 'coffee table', 'living room', 'lounge', 'entertainment'],
            'kitchen' => ['kitchen', 'stove', 'refrigerator', 'sink', 'cabinet', 'counter', 'cooking'],
            'dining_room' => ['dining', 'table', 'chair', 'dining room', 'dinner', 'meal'],
            'bathroom' => ['bathroom', 'toilet', 'sink', 'shower', 'bathtub', 'mirror', 'bath'],
            'office' => ['desk', 'computer', 'office', 'workspace', 'chair', 'monitor', 'work']
        ];

        $roomScores = array_fill_keys(array_keys($roomKeywords), 0);

        foreach ($tags as $tag) {
            $tagName = strtolower($tag['tag']['en']);
            $confidence = $tag['confidence'];
            
            foreach ($roomKeywords as $roomType => $keywords) {
                foreach ($keywords as $keyword) {
                    if (strpos($tagName, $keyword) !== false) {
                        $roomScores[$roomType] += $confidence;
                    }
                }
            }
        }

        $detectedRoom = array_keys($roomScores, max($roomScores))[0];
        return $detectedRoom;
    }

    private function basicRoomDetection($imageUrl)
    {
        $imagePath = public_path('uploads/room-images/' . basename($imageUrl));
        $imageInfo = getimagesize($imagePath);
        
        if (!$imageInfo) {
            return 'living_room';
        }

        $width = $imageInfo[0];
        $height = $imageInfo[1];
        $aspectRatio = $width / $height;
        
        // Enhanced basic detection with more factors
        $roomScore = [
            'bedroom' => 0,
            'living_room' => 0,
            'kitchen' => 0,
            'dining_room' => 0,
            'bathroom' => 0,
            'office' => 0
        ];

        // Aspect ratio analysis with confidence levels
        if ($aspectRatio > 2.0) {
            $roomScore['living_room'] += 5; // Very wide = definitely living room
        } elseif ($aspectRatio > 1.5) {
            $roomScore['living_room'] += 4;
            $roomScore['dining_room'] += 2;
        } elseif ($aspectRatio > 1.2) {
            $roomScore['living_room'] += 3;
            $roomScore['dining_room'] += 2;
            $roomScore['kitchen'] += 1;
        } elseif ($aspectRatio < 0.6) {
            $roomScore['bedroom'] += 5; // Very tall = definitely bedroom
        } elseif ($aspectRatio < 0.8) {
            $roomScore['bedroom'] += 4;
            $roomScore['bathroom'] += 2;
        } elseif ($aspectRatio < 1.0) {
            $roomScore['bedroom'] += 3;
            $roomScore['bathroom'] += 2;
            $roomScore['office'] += 1;
        } else {
            // Square-ish images
            $roomScore['dining_room'] += 3;
            $roomScore['kitchen'] += 2;
            $roomScore['office'] += 2;
        }

        // Image size analysis
        $area = $width * $height;
        if ($area > 4000000) {
            $roomScore['living_room'] += 3;
        } elseif ($area > 2000000) {
            $roomScore['living_room'] += 2;
            $roomScore['dining_room'] += 2;
        } elseif ($area < 600000) {
            $roomScore['bathroom'] += 3;
            $roomScore['office'] += 2;
        } elseif ($area < 1200000) {
            $roomScore['bathroom'] += 2;
            $roomScore['office'] += 2;
            $roomScore['bedroom'] += 1;
        }

        // Return room with highest score
        $detectedRoom = array_keys($roomScore, max($roomScore))[0];
        
        Log::info('Basic room detection', [
            'image' => basename($imageUrl),
            'aspect_ratio' => $aspectRatio,
            'area' => $area,
            'room_scores' => $roomScore,
            'detected_room' => $detectedRoom
        ]);
        
        return $detectedRoom;
    }

    private function getDominantColors($imagePath)
    {
        $image = imagecreatefromstring(file_get_contents($imagePath));
        $width = imagesx($image);
        $height = imagesy($image);
        
        $colors = [];
        $colorCount = [];
        
        // Optimize: Sample fewer pixels for faster processing
        $stepX = max(1, intval($width / 50)); // Sample every 50th pixel
        $stepY = max(1, intval($height / 50));
        
        for ($x = 0; $x < $width; $x += $stepX) {
            for ($y = 0; $y < $height; $y += $stepY) {
                $rgb = imagecolorat($image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                
                $colorName = $this->getColorName($r, $g, $b);
                $colorCount[$colorName] = ($colorCount[$colorName] ?? 0) + 1;
            }
        }
        
        imagedestroy($image);
        
        arsort($colorCount);
        return array_keys(array_slice($colorCount, 0, 5));
    }

    private function getColorName($r, $g, $b)
    {
        // Enhanced color classification with more precise ranges
        if ($r > 240 && $g > 240 && $b > 240) return 'white';
        if ($r < 30 && $g < 30 && $b < 30) return 'black';
        
        // Red variations
        if ($r > 200 && $g < 100 && $b < 100) return 'red';
        if ($r > 150 && $g > 100 && $g < 150 && $b < 100) return 'orange';
        
        // Green variations
        if ($g > 150 && $r < 100 && $b < 100) return 'green';
        if ($g > 120 && $g < 180 && $r > 100 && $r < 150 && $b < 100) return 'olive';
        
        // Blue variations
        if ($b > 150 && $r < 100 && $g < 100) return 'blue';
        if ($b > 120 && $b < 180 && $r < 100 && $g < 100) return 'navy';
        
        // Brown variations (warm earth tones)
        if ($r > 120 && $r < 180 && $g > 80 && $g < 140 && $b < 100) return 'brown';
        if ($r > 180 && $r < 220 && $g > 140 && $g < 180 && $b > 100 && $b < 150) return 'beige';
        if ($r > 200 && $r < 240 && $g > 180 && $g < 220 && $b > 150 && $b < 190) return 'cream';
        
        // Gray variations
        if (abs($r - $g) < 20 && abs($g - $b) < 20 && abs($r - $b) < 20) {
            if ($r > 200) return 'light_gray';
            if ($r > 100) return 'gray';
            if ($r > 50) return 'dark_gray';
        }
        
        // Purple variations
        if ($r > 100 && $r < 150 && $b > 150 && $g < 100) return 'purple';
        
        // Yellow variations
        if ($r > 200 && $g > 200 && $b < 100) return 'yellow';
        
        // Mixed/neutral
        return 'mixed';
    }

    private function analyzeColorScheme($imageUrl)
    {
        try {
            $imagePath = public_path('uploads/room-images/' . basename($imageUrl));
            $dominantColors = $this->getDominantColors($imagePath);
            
            $warmColors = ['red', 'orange', 'yellow', 'brown', 'beige'];
            $coolColors = ['blue', 'green', 'purple', 'gray'];
            $neutralColors = ['white', 'black', 'gray'];
            
            $warmCount = 0;
            $coolCount = 0;
            $neutralCount = 0;
            
            foreach ($dominantColors as $color) {
                if (in_array($color, $warmColors)) {
                    $warmCount++;
                } elseif (in_array($color, $coolColors)) {
                    $coolCount++;
                } elseif (in_array($color, $neutralColors)) {
                    $neutralCount++;
                }
            }
            
            if ($warmCount > $coolCount && $warmCount > $neutralCount) {
                return ['scheme' => 'warm', 'colors' => $warmColors];
            } elseif ($coolCount > $warmCount && $coolCount > $neutralCount) {
                return ['scheme' => 'cool', 'colors' => $coolColors];
            } else {
                return ['scheme' => 'neutral', 'colors' => $neutralColors];
            }
            
        } catch (\Exception $e) {
            return ['scheme' => 'neutral', 'colors' => ['white', 'gray', 'black']];
        }
    }

    private function detectStyle($imageUrl)
    {
        try {
            $imagePath = public_path('uploads/room-images/' . basename($imageUrl));
            $imageInfo = getimagesize($imagePath);
            
            // Analyze image characteristics for style detection
            $brightness = $this->calculateImageBrightness($imagePath);
            $contrast = $this->calculateImageContrast($imagePath);
            $dominantColors = $this->getDominantColors($imagePath);
            
            // Style detection logic
            if ($brightness > 70 && count(array_intersect($dominantColors, ['white', 'gray'])) > 1) {
                return 'minimalist';
            } elseif (in_array('brown', $dominantColors) && in_array('beige', $dominantColors)) {
                return 'traditional';
            } elseif (in_array('gray', $dominantColors) && $contrast > 50) {
                return 'industrial';
            } elseif ($brightness > 60 && in_array('white', $dominantColors)) {
                return 'scandinavian';
            } elseif (count(array_intersect($dominantColors, ['red', 'blue', 'green', 'yellow'])) > 1) {
                return 'bohemian';
            } else {
                return 'modern';
            }
            
        } catch (\Exception $e) {
            return 'modern';
        }
    }

    private function calculateImageBrightness($imagePath)
    {
        $image = imagecreatefromstring(file_get_contents($imagePath));
        $width = imagesx($image);
        $height = imagesy($image);
        $totalBrightness = 0;
        $pixelCount = 0;
        
        // Optimize: Sample fewer pixels for faster processing
        $stepX = max(1, intval($width / 100)); // Sample every 100th pixel
        $stepY = max(1, intval($height / 100));
        
        for ($x = 0; $x < $width; $x += $stepX) {
            for ($y = 0; $y < $height; $y += $stepY) {
                $rgb = imagecolorat($image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                
                $brightness = ($r + $g + $b) / 3;
                $totalBrightness += $brightness;
                $pixelCount++;
            }
        }
        
        imagedestroy($image);
        return $totalBrightness / $pixelCount;
    }

    private function calculateImageContrast($imagePath)
    {
        $image = imagecreatefromstring(file_get_contents($imagePath));
        $width = imagesx($image);
        $height = imagesy($image);
        $brightnessValues = [];
        
        // Optimize: Sample fewer pixels for faster processing
        $stepX = max(1, intval($width / 100));
        $stepY = max(1, intval($height / 100));
        
        for ($x = 0; $x < $width; $x += $stepX) {
            for ($y = 0; $y < $height; $y += $stepY) {
                $rgb = imagecolorat($image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                
                $brightness = ($r + $g + $b) / 3;
                $brightnessValues[] = $brightness;
            }
        }
        
        imagedestroy($image);
        
        if (count($brightnessValues) > 1) {
            return max($brightnessValues) - min($brightnessValues);
        }
        
        return 0;
    }

    private function analyzeSpace($imageUrl)
    {
        try {
            $imagePath = public_path('uploads/room-images/' . basename($imageUrl));
            $imageInfo = getimagesize($imagePath);
            
            $area = $imageInfo[0] * $imageInfo[1];
            
            if ($area > 2000000) {
                $size = 'large';
            } elseif ($area > 1000000) {
                $size = 'medium';
            } else {
                $size = 'small';
            }

            return [
                'size' => $size,
                'layout' => 'open',
                'furniture_needed' => ['seating', 'storage', 'tables', 'lighting', 'decor']
            ];

        } catch (\Exception $e) {
            return [
                'size' => 'medium',
                'layout' => 'open',
                'furniture_needed' => ['seating', 'storage', 'tables', 'lighting', 'decor']
            ];
        }
    }

    private function analyzeLighting($imageUrl)
    {
        try {
            $imagePath = public_path('uploads/room-images/' . basename($imageUrl));
            $brightness = $this->calculateImageBrightness($imagePath);
            
            if ($brightness > 150) {
                $naturalLight = 'high';
                $lightingNeeds = 'ambient';
            } elseif ($brightness > 100) {
                $naturalLight = 'medium';
                $lightingNeeds = 'task';
            } else {
                $naturalLight = 'low';
                $lightingNeeds = 'accent';
            }

            return [
                'natural_light' => $brightness,
                'artificial_light' => 'neutral',
                'lighting_needs' => $lightingNeeds
            ];

        } catch (\Exception $e) {
            return [
                'natural_light' => 100,
                'artificial_light' => 'neutral',
                'lighting_needs' => 'ambient'
            ];
        }
    }

    private function getRecommendedFurniture($analysis)
    {
        $furniture = Furniture::all();
        $recommendations = [];

        // Debug: Log the analysis
        Log::info('Furniture recommendation analysis', [
            'room_type' => $analysis['room_type'],
            'style' => $analysis['style'],
            'color_scheme' => $analysis['color_scheme']['scheme'],
            'furniture_count' => $furniture->count()
        ]);

        // Score all furniture
        foreach ($furniture as $item) {
            $score = $this->calculateFurnitureScore($item, $analysis);
            
            $recommendations[] = [
                'furniture' => $item,
                'score' => $score,
                'placement' => $this->suggestPlacement($item, $analysis),
                'reasoning' => $this->generateReasoning($item, $analysis)
            ];
            
            // Debug: Log each furniture score
            Log::info('Furniture scoring', [
                'furniture_name' => $item->Fname,
                'furniture_tags' => $item->Ftags,
                'score' => $score,
                'room_type' => $analysis['room_type']
            ]);
        }

        // Sort by score (highest first)
        usort($recommendations, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        // Get top 2-3 recommendations based on score
        $topRecommendations = array_slice($recommendations, 0, 2);

        // If we have more furniture, add 1 random item for variety
        if (count($furniture) > 2) {
            $remainingFurniture = array_slice($recommendations, 2);
            if (!empty($remainingFurniture)) {
                $randomItem = $remainingFurniture[array_rand($remainingFurniture)];
                $topRecommendations[] = $randomItem;
            }
        }

        Log::info('Final recommendations', [
            'total_scored' => count($recommendations),
            'final_count' => count($topRecommendations),
            'recommendations' => array_map(function($rec) {
                return $rec['furniture']->Fname . ' (Score: ' . round($rec['score'], 2) . ')';
            }, $topRecommendations)
        ]);

        return $topRecommendations;
    }

    private function calculateFurnitureScore($furniture, $analysis)
    {
        $score = 0;
        $tags = strtolower($furniture->Ftags ?? '');
        $name = strtolower($furniture->Fname ?? '');
        $roomType = $analysis['room_type'];

        // Room type matching (50% weight)
        if (strpos($tags, $roomType) !== false || strpos($name, $roomType) !== false) {
            $score += 0.5;
        }

        // Specific room-furniture matching (30% weight)
        $roomFurnitureMap = [
            'living_room' => ['sofa', 'couch', 'tv', 'coffee_table', 'entertainment', 'lounge'],
            'bedroom' => ['bed', 'mattress', 'nightstand', 'dresser', 'wardrobe', 'sleep'],
            'kitchen' => ['stove', 'refrigerator', 'sink', 'cabinet', 'counter', 'island'],
            'dining_room' => ['dining', 'table', 'chair', 'dinner', 'meal'],
            'bathroom' => ['toilet', 'sink', 'shower', 'bathtub', 'mirror', 'vanity'],
            'office' => ['desk', 'computer', 'workspace', 'chair', 'monitor', 'work']
        ];

        $roomKeywords = $roomFurnitureMap[$roomType] ?? [];
        foreach ($roomKeywords as $keyword) {
            if (strpos($tags, $keyword) !== false || strpos($name, $keyword) !== false) {
                $score += 0.3;
                break; // Only count once per furniture item
            }
        }

        // Style matching (10% weight)
        if (strpos($tags, $analysis['style']) !== false || strpos($name, $analysis['style']) !== false) {
            $score += 0.1;
        }

        // 3D model bonus (10% weight)
        if ($furniture->F3dModel) {
            $score += 0.1;
        }

        // Base score for all furniture (ensures some recommendations)
        $score += 0.2;

        // Small penalty for wrong room types (but not too harsh)
        $wrongRoomPenalty = 0;
        foreach ($roomFurnitureMap as $otherRoom => $keywords) {
            if ($otherRoom !== $roomType) {
                foreach ($keywords as $keyword) {
                    if (strpos($tags, $keyword) !== false || strpos($name, $keyword) !== false) {
                        $wrongRoomPenalty += 0.05; // Smaller penalty
                    }
                }
            }
        }
        $score -= $wrongRoomPenalty;

        // Ensure score is between 0.1 and 1.0
        return max(0.1, min($score, 1.0));
    }

    private function suggestPlacement($furniture, $analysis)
    {
        $placements = [
            'living_room' => ['center', 'against_wall', 'corner', 'window_area'],
            'bedroom' => ['bedside', 'corner', 'window_area', 'wall_mounted'],
            'dining_room' => ['center', 'against_wall', 'corner'],
            'kitchen' => ['island', 'against_wall', 'corner', 'breakfast_nook'],
            'office' => ['desk_area', 'corner', 'window_area', 'wall_mounted'],
            'bathroom' => ['corner', 'wall_mounted', 'storage_area']
        ];

        $roomType = $analysis['room_type'];
        $availablePlacements = $placements[$roomType] ?? ['center', 'against_wall'];
        
        return $availablePlacements[array_rand($availablePlacements)];
    }

    private function generateReasoning($furniture, $analysis)
    {
        $reasons = [];
        $tags = strtolower($furniture->Ftags ?? '');
        $name = strtolower($furniture->Fname ?? '');
        $roomType = $analysis['room_type'];

        // Room type specific reasoning
        if (strpos($tags, $roomType) !== false || strpos($name, $roomType) !== false) {
            $reasons[] = "Perfect for {$roomType} spaces";
        }

        // Style matching
        if (strpos($tags, $analysis['style']) !== false || strpos($name, $analysis['style']) !== false) {
            $reasons[] = "Matches your {$analysis['style']} aesthetic";
        }

        // Color scheme matching
        $colorScheme = $analysis['color_scheme']['scheme'];
        if (strpos($tags, $colorScheme) !== false) {
            $reasons[] = "Complements your {$colorScheme} color scheme";
        }

        // Space size matching
        $spaceSize = $analysis['space_analysis']['size'];
        if (strpos($tags, $spaceSize) !== false) {
            $reasons[] = "Ideal for {$spaceSize} spaces";
        }

        // Specific furniture type reasoning
        $roomFurnitureMap = [
            'living_room' => ['sofa' => 'Comfortable seating for entertainment', 'tv' => 'Perfect for media display', 'coffee_table' => 'Great for social gatherings'],
            'bedroom' => ['bed' => 'Essential for rest and sleep', 'nightstand' => 'Convenient bedside storage', 'dresser' => 'Organized clothing storage'],
            'kitchen' => ['island' => 'Additional workspace and storage', 'counter' => 'Essential food preparation area', 'cabinet' => 'Organized kitchen storage'],
            'dining_room' => ['table' => 'Perfect for meals and gatherings', 'chair' => 'Comfortable dining seating'],
            'bathroom' => ['vanity' => 'Essential bathroom storage', 'mirror' => 'Daily grooming needs'],
            'office' => ['desk' => 'Professional workspace', 'chair' => 'Ergonomic work seating']
        ];

        $roomKeywords = $roomFurnitureMap[$roomType] ?? [];
        foreach ($roomKeywords as $keyword => $reason) {
            if (strpos($tags, $keyword) !== false || strpos($name, $keyword) !== false) {
                $reasons[] = $reason;
                break;
            }
        }

        // If no specific reasons found, use generic ones
        if (empty($reasons)) {
            $reasons = [
                "Suitable for {$roomType} styling",
                "Matches the {$analysis['style']} aesthetic",
                "Complements the {$colorScheme} color scheme"
            ];
        }

        return $reasons[array_rand($reasons)];
    }

    public function saveDesign(Request $request)
    {
        $request->validate([
            'room_image' => 'required|string',
            'selected_furniture' => 'required|array',
            'design_name' => 'required|string|max:255'
        ]);

        $design = [
            'name' => $request->design_name,
            'room_image' => $request->room_image,
            'selected_furniture' => $request->selected_furniture,
            'created_at' => now()
        ];

        session(['saved_design' => $design]);

        return response()->json([
            'success' => true,
            'message' => 'Design saved successfully!'
        ]);
    }
}
