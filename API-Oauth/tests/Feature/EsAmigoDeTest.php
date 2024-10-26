<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EsAmigoDeTest extends TestCase
{
    public function test_ListarAmistades()
    {
        $response = $this->get('/api/amistades');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'persona1_id',
                'persona2_id',
                'created_at',
                'updated_at',
                'deleted_at'
            ]
        ]);
    }
    public function test_BuscarAmistadesDeUnaPersona()
    {
        $response = $this->get('/api/amistades/10');
        $response->assertStatus(200)
        ->assertJsonStructure([
            'amistades' => [
                '*' => [
                    'id',
                    'persona1_id',
                    'persona2_id',
                    'created_at',
                    'updated_at',
                    'deleted_at'
                ]
            ],
            'status'
        ]);
    }
    public function test_BuscarUnaAmistadQueNoExiste()
    {
        $response = $this->get('/api/amistades/999999');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'amistades',
            'status'
        ]);
        $response->assertJson([
            'amistades' => []
        ]);
    }
    
    public function test_EliminarUnaAmistad()
    {
        $response = $this->delete('/api/amistades/10');
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
        $this->assertDatabaseMissing('es_amigo_de', [
            "id" => "10",
            "deleted_at" => null,
        ]);
    }
    public function test_EliminarUnaAmistadQueNoExiste()
    {
        $response = $this->delete('/api/amistades/999999');
        $response->assertStatus(404);
    }
}
