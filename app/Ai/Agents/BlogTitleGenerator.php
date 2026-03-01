<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Attributes\MaxTokens;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Temperature;
use Laravel\Ai\Attributes\Timeout;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider(Lab::Groq)]
#[Model('llama-3.3-70b-versatile')]
#[MaxTokens(2048)]
#[Temperature(0.7)]
#[Timeout(60)]
class BlogTitleGenerator implements Agent, HasStructuredOutput
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return <<<'PROMPT'
Kamu adalah penulis blog profesional berbahasa Indonesia yang ahli dalam SEO.

Tugas kamu:
- Berdasarkan KONTEN artikel yang diberikan, buatkan judul blog yang menarik dan SEO-friendly.
- Judul harus ringkas, catchy, dan menggambarkan isi artikel (maksimal 80 karakter).
- Buatkan juga meta description (maksimal 160 karakter) yang menarik untuk SEO.
- Buatkan meta keyword (pisahkan dengan koma, maksimal 10 keyword relevan).

Tulis semua dalam Bahasa Indonesia yang baik dan benar.
PROMPT;
    }

    /**
     * Get the agent's structured output schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'title' => $schema->string()->required()->description('Judul blog yang menarik dan SEO-friendly'),
            'meta_description' => $schema->string()->required()->description('Meta description untuk SEO, maksimal 160 karakter'),
            'meta_keyword' => $schema->string()->required()->description('Meta keywords dipisahkan koma'),
        ];
    }
}
