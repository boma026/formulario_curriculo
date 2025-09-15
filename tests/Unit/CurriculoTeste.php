<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function salva_curriculo_no_banco_com_sucesso()
    {
        $data = [
            'nome' => 'Arthur',
            'email' => 'arthur@teste.com',
            'telefone' => '84999999999',
            'cargo_desejado' => 'Dev',
            'escolaridade' => 'Superior',
            'arquivo' => UploadedFile::fake()->create('cv.pdf', 100),
        ];

        $response = $this->post('/curriculos', $data);

        $response->assertStatus(302);
        $this->assertDatabaseHas('curriculos', [
            'nome' => 'Arthur',
            'email' => 'arthur@teste.com',
        ]);
    }

    /** @test */
    public function valida_campos_obrigatorios()
    {
        $camposObrigatorios = [
            'nome',
            'email',
            'telefone',
            'cargo_desejado',
            'escolaridade',
            'arquivo',
        ];

        foreach ($camposObrigatorios as $campo) {
            $data = [
                'nome' => 'João Teste',
                'email' => 'joao@example.com',
                'telefone' => '84999999999',
                'cargo_desejado' => 'Dev',
                'escolaridade' => 'Superior',
                'arquivo' => UploadedFile::fake()->create('cv.pdf', 100),
            ];

            if ($campo === 'arquivo') {
                unset($data['arquivo']);
            } else {
                $data[$campo] = '';
            }

            $response = $this->post('/curriculos', $data);

            $response->assertSessionHasErrors($campo);
        }
    }
}
