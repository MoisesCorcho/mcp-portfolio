<?php

declare(strict_types=1);

namespace Tests\Feature\Rag;

use Tests\TestCase;

class RagDrawerRenderTest extends TestCase
{
    public function test_portfolio_renders_rag_hud_drawer_and_triggers(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('MOISÉS AI');
        $response->assertSee('RAG ENGINE: ONLINE');
        $response->assertSee('Leen Honey');
        $response->assertSee('document.documentElement.lang', false);
        $response->assertSee('parsed.locale', false);
    }

    public function test_rag_drawer_renders_localized_english_ui_strings(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get('/');

        $response->assertStatus(200);
        $response->assertSee('Suggested questions:');
        $response->assertSee('VOICE: ON');
        $response->assertSee('Querying Pinecone knowledge base...');
        $response->assertDontSee('Preguntas sugeridas:');
        $response->assertDontSee('Procesando consulta en Pinecone...');
        $response->assertDontSee('Error al conectar con el motor RAG');
    }
}
