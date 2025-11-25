<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Models\ChatMessage;
use App\Models\FAQ;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function startSession(Request $request): JsonResponse
    {
        $sessionId = Str::uuid()->toString();
        
        $session = ChatSession::create([
            'session_id' => $sessionId,
            'user_ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'started_at' => now(),
            'is_active' => true
        ]);

        return response()->json([
            'success' => true,
            'session_id' => $sessionId,
            'message' => 'Hello! I am the BSCL Chatbot. How can I help you today?'
        ]);
    }

    public function sendMessage(Request $request): JsonResponse
    {
        $request->validate([
            'session_id' => 'required|string',
            'message' => 'required|string|max:1000'
        ]);

        $startTime = microtime(true);
        
        // Find the best matching FAQ
        $response = $this->findBestResponse($request->message);
        
        $endTime = microtime(true);
        $responseTime = ($endTime - $startTime) * 1000; // Convert to milliseconds

        // Store user message
        ChatMessage::create([
            'session_id' => $request->session_id,
            'message' => $request->message,
            'message_type' => 'user',
            'user_ip' => $request->ip()
        ]);

        // Store bot response
        ChatMessage::create([
            'session_id' => $request->session_id,
            'message' => $request->message,
            'response' => $response['answer'],
            'message_type' => 'bot',
            'confidence_score' => $response['confidence'],
            'matched_faq_id' => $response['faq_id'],
            'response_time_ms' => (int)$responseTime,
            'user_ip' => $request->ip()
        ]);

        return response()->json([
            'success' => true,
            'response' => $response['answer'],
            'confidence' => $response['confidence'],
            'response_time_ms' => (int)$responseTime,
            'source' => $response['source'] ?? 'default',
            'faq_id' => $response['faq_id']
        ]);
    }

    private function findBestResponse(string $userMessage): array
    {
        $originalMessage = $userMessage; // Keep original for Gemini
        $userMessage = strtolower(trim($userMessage));
        
        // First, check FAQ database for matches
        $faqs = FAQ::active()->get();
        
        $bestMatch = null;
        $highestScore = 0;
        
        foreach ($faqs as $faq) {
            $score = $this->calculateSimilarity($userMessage, $faq);
            
            if ($score > $highestScore) {
                $highestScore = $score;
                $bestMatch = $faq;
            }
        }

        // If we found a good match in FAQ, return it
        if ($highestScore >= 0.7) {
            return [
                'answer' => $bestMatch->answer,
                'confidence' => $highestScore,
                'faq_id' => $bestMatch->id,
                'source' => 'bscl_faq'
            ];
        }
        
        // All other questions go to Gemini AI
        $geminiResponse = $this->queryGeminiAPI($originalMessage);
        if ($geminiResponse) {
            return [
                'answer' => $geminiResponse,
                'confidence' => 0.8,
                'faq_id' => null,
                'source' => 'gemini_ai'
            ];
        }
        
        // Fallback if Gemini fails
        return [
            'answer' => "I'm having trouble connecting to my AI assistant right now. Please try again in a moment, or ask me about BSCL services specifically.",
            'confidence' => 0,
            'faq_id' => null,
            'source' => 'fallback'
        ];
    }
    
    private function calculateSimilarity(string $userMessage, FAQ $faq): float
    {
        $question = strtolower($faq->question);
        $keywords = $faq->keywords ? array_map('strtolower', $faq->keywords) : [];
        
        $score = 0;
        
        // Special handling for BSCL-related questions
        if (strpos($userMessage, 'bscl') !== false) {
            $score += 0.3;
            
            // Special patterns for BSCL
            if (preg_match('/full form|expansion|meaning|stands for/i', $userMessage) && 
                strpos($question, 'what is bangladesh satellite company limited') !== false) {
                $score += 0.5;
            }
        }
        
        // Check direct word matches in question
        $questionWords = explode(' ', $question);
        $userWords = explode(' ', $userMessage);
        
        foreach ($userWords as $userWord) {
            if (in_array($userWord, $questionWords)) {
                $score += 0.2;
            }
        }
        
        // Check keyword matches
        foreach ($keywords as $keyword) {
            if (strpos($userMessage, $keyword) !== false) {
                $score += 0.3;
            }
        }
        
        // Check similarity using similar_text
        similar_text($userMessage, $question, $similarity);
        $score += ($similarity / 100) * 0.5;
        
        return min($score, 1.0); // Cap at 1.0
    }
    
    private function isGeneralQuestion(string $message): bool
    {
        $generalTopics = [
            'photosynthesis', 'biology', 'chemistry', 'physics', 'mathematics',
            'history', 'geography', 'science', 'technology', 'artificial intelligence',
            'machine learning', 'programming', 'computer', 'health', 'medicine',
            'psychology', 'philosophy', 'literature', 'art', 'music', 'cooking',
            'weather', 'climate', 'animals', 'plants', 'space', 'astronomy',
            'satellite technology', 'leo', 'geo', 'orbit', 'satellite orbit',
            'geostationary', 'low earth orbit', 'telecommunications', 'frequency'
        ];
        
        $generalIndicators = [
            'what is', 'how to', 'explain', 'define', 'tell me about',
            'what are', 'how does', 'why', 'when', 'where',
            'tutorial', 'guide', 'help me understand', 'information about',
            'learn about', 'understand', 'meaning of', 'how do',
            'difference between', 'compare', 'vs', 'versus', 'types of'
        ];
        
        $bsclIndicators = [
            'bscl', 'bangladesh satellite', 'vsat', 'satellite internet',
            'internet package', 'coverage', 'pricing', 'contact',
            'service', 'broadcasting', 'connectivity', 'bandwidth'
        ];
        
        // Check for general topics (case-insensitive)
        foreach ($generalTopics as $topic) {
            if (stripos(strtolower($message), strtolower($topic)) !== false) {
                // Double-check it's not BSCL related
                $isBSCLRelated = false;
                foreach ($bsclIndicators as $indicator) {
                    if (stripos(strtolower($message), strtolower($indicator)) !== false) {
                        $isBSCLRelated = true;
                        break;
                    }
                }
                return !$isBSCLRelated;
            }
        }
        
        // Check for general question patterns (case-insensitive)
        $hasGeneralIndicator = false;
        foreach ($generalIndicators as $indicator) {
            if (stripos(strtolower($message), strtolower($indicator)) !== false) {
                $hasGeneralIndicator = true;
                break;
            }
        }
        
        if ($hasGeneralIndicator) {
            // But if it contains BSCL-specific terms, prioritize FAQ
            foreach ($bsclIndicators as $indicator) {
                if (stripos(strtolower($message), strtolower($indicator)) !== false) {
                    return false;
                }
            }
            return true;
        }
        
        return false;
    }
    
    private function isBSCLRelated(string $message): bool
    {
        $message = strtolower($message);
        
        // First, check if it's a general technical question that should go to Gemini
        $generalTechnicalPatterns = [
            'difference between', 'compare', 'vs', 'versus', 'how does', 'how do',
            'explain', 'what is the difference', 'leo vs geo', 'geo vs leo',
            'types of satellite', 'satellite technology', 'satellite orbit'
        ];
        
        foreach ($generalTechnicalPatterns as $pattern) {
            if (strpos($message, $pattern) !== false) {
                // If it contains general technical patterns, it's not BSCL-specific
                return false;
            }
        }
        
        $bsclIndicators = [
            'bscl', 'bangladesh satellite company', 'banglasat', 'bs-1', 'bangladesh satellite-1',
            'vsat', 'satellite internet', 'satellite service', 'broadcasting service',
            'mcpc', 'trp', 'television rating', 'pay as you go', 'dedicated bandwidth'
        ];
        
        $bsclQuestionPatterns = [
            'full form of bscl', 'what is bscl', 'bscl stands for', 'bscl expansion',
            'bangladesh satellite company', 'satellite company limited', 'bscl meaning'
        ];
        
        // Check for explicit BSCL patterns
        foreach ($bsclQuestionPatterns as $pattern) {
            if (strpos($message, $pattern) !== false) {
                return true;
            }
        }
        
        // Check for BSCL indicators (but exclude if it's a general tech question)
        foreach ($bsclIndicators as $indicator) {
            if (strpos($message, $indicator) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    private function queryGeminiAPI(string $question): ?string
    {
        try {
            $apiKey = env('GEMINI_API_KEY');
            $apiUrl = env('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1/models/gemini-2.5-flash:generateContent');
            
            if (!$apiKey) {
                Log::warning('Gemini API key not configured');
                return null;
            }
            
            $prompt = "You are a helpful AI assistant. Please provide a concise, accurate answer to this question. Keep the response under 200 words and be informative: {$question}";
            
            Log::info('Making Gemini API call', ['url' => $apiUrl, 'question' => $question]);
            
            $response = Http::timeout(30)
                ->post($apiUrl . '?key=' . $apiKey, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ]
                ]);
            
            Log::info('Gemini API response received', [
                'status' => $response->status(),
                'successful' => $response->successful(),
                'body_preview' => substr($response->body(), 0, 200)
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    $aiResponse = trim($data['candidates'][0]['content']['parts'][0]['text']);
                    
                    Log::info('Gemini API success', ['response_length' => strlen($aiResponse)]);
                    
                    // Add a note that this is AI-generated
                    return $aiResponse . "\n\n💡 *This response is generated by AI. For BSCL-specific questions, please ask about our services, packages, or contact information.*";
                } else {
                    Log::warning('Gemini API response missing text', ['response_structure' => array_keys($data)]);
                }
            } else {
                Log::error('Gemini API error', ['status' => $response->status(), 'response' => $response->body()]);
            }
            
            return null;
        } catch (\Exception $e) {
            Log::error('Gemini API exception', ['error' => $e->getMessage()]);
            return null;
        }
    }
    
    private function getDefaultResponse(): string
    {
        $responses = [
            "I specialize in BSCL services and information. Could you ask me about our satellite services, VSAT internet packages, or coverage areas?",
            "I'm here to help with BSCL-related questions. Please ask about our broadcasting services, connectivity solutions, or contact details.",
            "Let me assist you with BSCL information. Try asking about our satellite services, pricing, or technical support.",
            "I'm designed to help with Bangladesh Satellite Company Limited queries. What would you like to know about our services?"
        ];
        
        return $responses[array_rand($responses)];
    }

    public function endSession(Request $request): JsonResponse
    {
        $request->validate([
            'session_id' => 'required|string'
        ]);

        $session = ChatSession::where('session_id', $request->session_id)->first();
        
        if ($session) {
            $session->update([
                'ended_at' => now(),
                'is_active' => false
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Chat session ended. Thank you for using BSCL Chatbot!'
        ]);
    }

    public function getChatHistory(Request $request): JsonResponse
    {
        $request->validate([
            'session_id' => 'required|string'
        ]);

        $messages = ChatMessage::bySession($request->session_id)
            ->orderBy('created_at')
            ->get();

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }

    public function getSessions(): JsonResponse
    {
        $sessions = ChatSession::where('is_active', true)
            ->orderBy('started_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'sessions' => $sessions
        ]);
    }

    public function debugConfig(): JsonResponse
    {
        return response()->json([
            'GEMINI_API_KEY' => env('GEMINI_API_KEY') ? 'SET' : 'NOT_SET',
            'GEMINI_API_URL' => env('GEMINI_API_URL'),
            'fallback_url' => 'https://generativelanguage.googleapis.com/v1/models/gemini-2.5-flash:generateContent'
        ]);
    }

    public function debugQuestion(Request $request): JsonResponse
    {
        $message = $request->input('message');
        $isGeneral = $this->isGeneralQuestion($message);
        
        return response()->json([
            'message' => $message,
            'is_general_question' => $isGeneral,
            'debug_info' => [
                'contains_artificial_intelligence' => stripos(strtolower($message), 'artificial intelligence') !== false,
                'contains_what_is' => stripos(strtolower($message), 'what is') !== false
            ]
        ]);
    }

    public function debugGemini(Request $request): JsonResponse
    {
        $message = $request->input('message', 'What is artificial intelligence?');
        $geminiResponse = $this->queryGeminiAPI($message);
        
        return response()->json([
            'message' => $message,
            'gemini_response' => $geminiResponse,
            'api_key_set' => env('GEMINI_API_KEY') ? 'YES' : 'NO',
            'api_url' => env('GEMINI_API_URL')
        ]);
    }
}
