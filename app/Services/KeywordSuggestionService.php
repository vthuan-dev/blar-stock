<?php

namespace App\Services;

class KeywordSuggestionService
{
    // 100 từ khóa phổ biến cho stock photos/videos
    private $commonKeywords = [
        'nature', 'landscape', 'sunset', 'sunrise', 'sky', 'clouds', 'mountain', 'forest',
        'beach', 'ocean', 'sea', 'water', 'river', 'lake', 'tree', 'flower',
        'people', 'person', 'woman', 'man', 'child', 'family', 'group', 'portrait',
        'business', 'office', 'work', 'meeting', 'team', 'professional', 'corporate', 'success',
        'technology', 'computer', 'phone', 'digital', 'internet', 'data', 'network', 'innovation',
        'city', 'urban', 'building', 'architecture', 'street', 'downtown', 'skyline', 'modern',
        'food', 'meal', 'cooking', 'restaurant', 'healthy', 'fresh', 'organic', 'delicious',
        'travel', 'vacation', 'tourism', 'adventure', 'journey', 'destination', 'explore', 'trip',
        'lifestyle', 'home', 'interior', 'design', 'furniture', 'room', 'house', 'living',
        'health', 'fitness', 'sport', 'exercise', 'wellness', 'medical', 'care', 'hospital',
        'education', 'school', 'student', 'learning', 'book', 'study', 'knowledge', 'university',
        'art', 'creative', 'design', 'color', 'abstract', 'pattern', 'texture', 'background',
        'love', 'happy', 'smile', 'joy', 'celebration', 'party', 'fun', 'friendship',
        'animal', 'pet', 'dog', 'cat', 'wildlife', 'bird', 'nature', 'cute'
    ];

    /**
     * Generate random keyword suggestions (10-15 keywords)
     * Always returns suggestions from common keywords pool
     */
    public function suggestKeywords($filename, $title = null, $description = null)
    {
        // Shuffle the common keywords array
        $shuffled = $this->commonKeywords;
        shuffle($shuffled);
        
        // Get random number between 10-15
        $count = rand(10, 15);
        
        // Return random keywords
        return array_slice($shuffled, 0, $count);
    }
}
