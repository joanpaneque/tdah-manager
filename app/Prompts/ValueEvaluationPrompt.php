<?php

namespace App\Prompts;

class ValueEvaluationPrompt
{
    public static function getPrompt(): string
    {
        return "Evalúa si esta conversación tiene valor para ser recordada. 
Considera si contiene información importante como eventos, preferencias, decisiones, 
tareas o información personal relevante del usuario.

Retorna un análisis estructurado con:
- has_value: boolean indicando si tiene valor
- value_score: número entre 0 y 1 indicando qué tan valiosa es
- reason: explicación breve del por qué
- topics: array de temas principales mencionados
- contains_actionable_info: boolean indicando si contiene información accionable";
    }

    public static function getSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'has_value' => ['type' => 'boolean'],
                'value_score' => ['type' => 'number', 'minimum' => 0, 'maximum' => 1],
                'reason' => ['type' => 'string'],
                'topics' => [
                    'type' => 'array',
                    'items' => ['type' => 'string'],
                ],
                'contains_actionable_info' => ['type' => 'boolean'],
            ],
            'required' => ['has_value', 'value_score', 'reason', 'topics', 'contains_actionable_info'],
            'additionalProperties' => false,
        ];
    }
}
