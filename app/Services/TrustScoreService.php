<?php

namespace App\Services;

use App\Models\Article;
use App\Models\TrustAnalysis;
use Gemini\Laravel\Facades\Gemini;
use Illuminate\Support\Facades\Log;

class TrustScoreService
{
    /**
     * Generate trust score for an article
     *
     * @param Article $article
     * @return TrustAnalysis|null
     */
    public function generateTrustScore(Article $article): ?TrustAnalysis
    {
        try {
            // Check if article already has a trust analysis
            if ($article->trustAnalysis()->exists()) {
                Log::info("Article {$article->id} already has a trust analysis");
                return $article->trustAnalysis;
            }

            // Prepare the prompt for Gemini
            $prompt = $this->buildPrompt($article);

            // Call Gemini API using the SDK
            $response = $this->callGeminiApi($prompt);

            if (!$response) {
                Log::error("Failed to get response from Gemini API for article {$article->id}");
                return null;
            }

            // Parse the response
            $result = $this->parseGeminiResponse($response);

            if (!$result) {
                Log::error("Failed to parse Gemini response for article {$article->id}");
                return null;
            }

            // Create trust analysis record
            $trustAnalysis = TrustAnalysis::create([
                'article_id' => $article->id,
                'score' => $result['score'],
                'description' => $result['description'],
                'created_at' => now(),
            ]);

            Log::info("Trust score generated for article {$article->id}: {$result['score']}");

            return $trustAnalysis;

        } catch (\Exception $e) {
            Log::error("Error generating trust score for article {$article->id}: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * Build the prompt for Gemini API
     *
     * @param Article $article
     * @return string
     */
    protected function buildPrompt(Article $article): string
    {
        $content = $article->content;
        $title = $article->title;
        $subtitle = $article->subtitle ?? '';

        return <<<PROMPT
You are an expert fact-checker and news analyst. Analyze the following news article and provide a trust score.

**Title:** {$title}
**Subtitle:** {$subtitle}

**Content:**
{$content}

Please analyze this article for:
1. Factual accuracy and verifiability
2. Source credibility (if sources are mentioned)
3. Bias and objectivity
4. Sensationalism vs. balanced reporting
5. Clarity and coherence
6. Presence of supporting evidence

Provide your response in the following EXACT format (do not add any additional text):

SCORE: [number from 0 to 100]
DESCRIPTION: [A brief 2-3 sentence justification for the score]

Guidelines for scoring:
- 0-30: Low trust (highly biased, unverified claims, sensationalist)
- 31-60: Moderate trust (some concerns about objectivity or evidence)
- 61-85: Good trust (mostly reliable, well-sourced, balanced)
- 86-100: Excellent trust (highly credible, well-evidenced, objective)
PROMPT;
    }

    /**
     * Call Gemini API with the prompt using the official SDK
     *
     * @param string $prompt
     * @return string|null
     */
    protected function callGeminiApi(string $prompt): ?string
    {
        try {
            // Use Gemini SDK to generate content
            $result = Gemini::generativeModel('gemini-flash-latest')
                ->generateContent($prompt);

            $text = $result->text();

            if (empty($text)) {
                Log::error("Empty response from Gemini API");
                return null;
            }

            return $text;

        } catch (\Exception $e) {
            Log::error("Gemini API request failed: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * Parse the response from Gemini API
     *
     * @param string $text
     * @return array|null
     */
    protected function parseGeminiResponse(string $text): ?array
    {
        try {
            // Parse SCORE and DESCRIPTION
            $score = null;
            $description = null;

            // Extract score
            if (preg_match('/SCORE:\s*(\d+)/i', $text, $scoreMatches)) {
                $score = (int) $scoreMatches[1];
            }

            // Extract description
            if (preg_match('/DESCRIPTION:\s*(.+?)(?:\n|$)/is', $text, $descMatches)) {
                $description = trim($descMatches[1]);
            }

            // Validate
            if ($score === null || $description === null) {
                Log::error("Failed to parse score or description from: " . $text);
                return null;
            }

            // Ensure score is within bounds
            $score = max(0, min(100, $score));

            return [
                'score' => $score,
                'description' => $description,
            ];

        } catch (\Exception $e) {
            Log::error("Error parsing Gemini response: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * Check if an article requires trust score
     *
     * @param Article $article
     * @return bool
     */
    public function requiresTrustScore(Article $article): bool
    {
        // Check if any of the article's tags require trust score
        return $article->tags()->where('requires_trust_score', true)->exists();
    }

    /**
     * Generate trust score if the article requires it
     *
     * @param Article $article
     * @return TrustAnalysis|null
     */
    public function generateTrustScoreIfNeeded(Article $article): ?TrustAnalysis
    {
        if (!$this->requiresTrustScore($article)) {
            Log::info("Article {$article->id} does not require trust score");
            return null;
        }

        return $this->generateTrustScore($article);
    }
}