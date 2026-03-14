<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Template>
 */
class TemplateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $templates = [
            ['name' => 'Saludo', 'content' => 'Hola! Gracias por contactarnos.', 'category' => 'saludo'],
            ['name' => 'Bienvenida', 'content' => 'Bienvenido a nuestro servicio.', 'category' => 'bienvenida'],
            ['name' => 'Promocion', 'content' => 'Tenemos una oferta especial para ti.', 'category' => 'promocion'],
            ['name' => 'Recordatorio', 'content' => 'Te recordamos tu cita maana.', 'category' => 'recordatorio'],
            ['name' => 'Despedida', 'content' => 'Gracias por contactarnos. Hasta pronto!', 'category' => 'despedida'],
        ];
        $template = fake()->randomElement($templates);
        return [
            'name' => $template['name'],
            'content' => $template['content'],
            'category' => $template['category'],
            'is_active' => true,
        ];
    }
}
