<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\EsAmigoDe;
use App\Models\Persona;

class EsAmigoDeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        do {
            $persona1_id = Persona::inRandomOrder()->first()->id;
            $persona2_id = Persona::inRandomOrder()->where('id', '!=', $persona1_id)->first()->id;

            $existeRelacion = EsAmigoDe::where(function($query) use ($persona1_id, $persona2_id) {
                $query->where('persona1_id', $persona1_id)
                      ->where('persona2_id', $persona2_id);
            })->orWhere(function($query) use ($persona1_id, $persona2_id) {
                $query->where('persona1_id', $persona2_id)
                      ->where('persona2_id', $persona1_id);
            })->exists();
        } while ($existeRelacion);

        return [
            'persona1_id' => $persona1_id,
            'persona2_id' => $persona2_id,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
