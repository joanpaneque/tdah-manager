<?php

namespace App\Prompts;

class PillarAnalysisPrompt
{
    public static function getPrompt(): string
    {
        return "Analiza esta conversación y determina:
1. A qué pilares principales pertenece (Finanzas, Trabajo, Estudios, Familia, Amistades, Salud, Hobbies)
2. Qué entidades menciona (personas, proyectos)
3. Qué conceptos aparecen (deudas, preferencias, tareas, etc.)
4. Estructura jerárquica completa de pilares donde debe estar el frame

Ejemplo de pillar_paths:
- ['Finanzas', 'Deudas', 'Juan']
- ['Amistades', 'Juan', 'Deudas']

Retorna la estructura completa de pilares jerárquicos.";
    }

    public static function getSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'main_categories' => ['type' => 'array', 'items' => ['type' => 'string']],
                'entities' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'type' => ['type' => 'string'],
                            'name' => ['type' => 'string'],
                        ],
                        'required' => ['type', 'name'],
                        'additionalProperties' => false,
                    ],
                ],
                'concepts' => ['type' => 'array', 'items' => ['type' => 'string']],
                'pillar_paths' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'array',
                        'items' => ['type' => 'string'],
                    ],
                ],
            ],
            'required' => ['main_categories', 'entities', 'concepts', 'pillar_paths'],
            'additionalProperties' => false,
        ];
    }
}
