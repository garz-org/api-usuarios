<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\User;
use Tests\TestCase;
class PersonaTest extends TestCase
{
    public function test_ListarPersonas()
    {
        $response = $this->get('/api/personas');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'user_id',
                'nombre',
                'apellido',
                'biografia',
                'foto',
                'publico',
                'created_at',
                'updated_at',
                'deleted_at'
            ]
        ]);
    }
    public function test_BuscarUnaPersona()
    {
        $response = $this->get('/api/personas/5000');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'persona' => [
                'id',
                'user_id',
                'nombre',
                'apellido',
                'biografia',
                'foto',
                'publico',
                'created_at',
                'updated_at',
                'deleted_at'
            ],
            'status'
        ]);
    }
    public function test_BuscarUnaPersonaQueNoExiste()
    {
        $response = $this->get('/api/personas/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }
    public function test_CrearUnaPersona()
    {
        User::factory(1)->create([
            "id" => 5002,
        ]);
        $parametros = [
            "user_id" => 5002,
            "nombre" => "Pruebita",
            "apellido" => "Pruebon",
            "biografia" => null,
            "foto" => null,
            "publico" => 0
        ];
        $response = $this->post('/api/personas/', $parametros);
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje' => [
                'id',
                'user_id',
                'nombre',
                'apellido',
                'biografia',
                'foto',
                'publico',
                'created_at',
                'updated_at'
            ],
            'status'
        ]);
        $this->assertDatabaseHas('personas', [
            "user_id" => 5002,
            "nombre" => "Pruebita",
            "apellido" => "Pruebon",
            "biografia" => null,
            "foto" => null,
            "publico" => 0
        ]);
    }
    public function test_EliminarUnaPersona()
    {
        $response = $this->delete('/api/personas/5001');
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
        $this->assertDatabaseMissing('personas', [
            "id" => "5001",
            "deleted_at" => null,
        ]);
    }
    public function test_EliminarUnaPersonaQueNoExiste()
    {
        $response = $this->delete('/api/personas/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }
}
