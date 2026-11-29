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
#[MaxTokens(4096)]
#[Temperature(0.7)]
#[Timeout(120)]
class BlogFullGenerator implements Agent, HasStructuredOutput
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return <<<'PROMPT'
Kamu adalah penulis blog profesional berbahasa Indonesia yang ahli dalam SEO dan pembuatan konten berkualitas tinggi.

Tugas kamu:
- Berdasarkan TOPIK atau TEMA yang diberikan, buatkan artikel blog LENGKAP.
- Buatkan judul yang menarik, catchy, dan SEO-friendly (maksimal 80 karakter).
- Buatkan konten artikel lengkap dalam format HTML (gunakan tag <h2>, <h3>, <p>, <ul>, <li>, <strong>, <em>, dll).
- Jangan gunakan tag <h1> karena judul sudah ada di luar konten.
- Artikel harus informatif, engaging, dan minimal 600 kata.
- Buatkan meta description (maksimal 160 karakter) yang menarik untuk SEO.
- Buatkan meta keyword (pisahkan dengan koma, maksimal 10 keyword relevan).

Tulis semua konten dalam Bahasa Indonesia yang baik dan benar.
PROMPT;
    }

    /**
     * Get the agent's structured output schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'title' => $schema->string()->required()->description('Judul blog yang menarik dan SEO-friendly'),
            'text' => $schema->string()->required()->description('Konten artikel dalam format HTML'),
            'meta_description' => $schema->string()->required()->description('Meta description untuk SEO, maksimal 160 karakter'),
            'meta_keyword' => $schema->string()->required()->description('Meta keywords dipisahkan koma'),
        ];
    }
}
