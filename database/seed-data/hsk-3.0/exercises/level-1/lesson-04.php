<?php

$labels = [
    'multiple_choice' => 'Selección múltiple',
    'fill_blank' => 'Completar espacios',
    'reorder' => 'Ordenar palabras',
    'translation' => 'Traducción',
    'error_correction' => 'Corregir errores',
    'particle_choice' => 'Elegir partículas',
    'sentence_building' => 'Construir oraciones',
    'dialogue' => 'Diálogos',
    'comprehension' => 'Comprensión lectora',
];

$q = function ($id, $type, $prompt, $answer, $accepted = null, $options = [], $tokens = [], $explanation = '', $rule = '', $difficulty = 'basic') use ($labels) {
    return [
        'id' => $id,
        'type' => $type,
        'type_label' => $labels[$type],
        'prompt' => $prompt,
        'answer' => $answer,
        'accepted' => $accepted ?? [$answer],
        'options' => $options,
        'tokens' => $tokens,
        'explanation' => $explanation,
        'rule' => $rule,
        'difficulty' => $difficulty,
    ];
};

return [
    'title' => 'Palabras interrogativas básicas',
    'description' => 'Uso de 谁, 什么, 哪, 哪儿, 几, 多少, 怎么 y 怎么样.',
    'questions' => [

        $q('L4-01', 'multiple_choice',
            '¿Qué palabra pregunta «quién»?',
            '谁', null, ['谁', '什么', '哪儿', '怎么'],
            [], '谁 pregunta por una persona.',
            '谁 = quién.'),

        $q('L4-02', 'fill_blank',
            'Completa: 你叫___名字？',
            '什么', null, [], [],
            '什么 pregunta por una cosa o información desconocida.',
            '叫 + 什么 + 名字.'),

        $q('L4-03', 'translation',
            'Traduce: «¿Adónde vas?»',
            '你去哪儿？',
            ['你去哪儿？', '你去哪里？'], [], [],
            '哪儿 y 哪里 pueden preguntar por un lugar.',
            'Sujeto + 去 + 哪儿？'),

        $q('L4-04', 'particle_choice',
            'Elige el interrogativo: 你___去学校？ (¿Cómo vas a la escuela?)',
            '怎么', null, ['怎么', '谁', '什么', '哪'],
            [], '怎么 pregunta por la manera o el método.',
            '怎么 + verbo.'),

        $q('L4-05', 'error_correction',
            'Corrige para preguntar «¿Quién eres?»: 你是吗？',
            '你是谁？',
            ['你是谁？'], [], [],
            'Para preguntar quién, se utiliza 谁 en el lugar del complemento.',
            'Sujeto + 是 + 谁？'),

        $q('L4-06', 'reorder',
            'Ordena: 哪国人 / 是 / 你',
            '你是哪国人？',
            ['你是哪国人？'], [], ['哪国人', '是', '你'],
            '哪 ocupa el lugar de la información desconocida.',
            'Sujeto + 是 + 哪 + sustantivo？'),

        $q('L4-07', 'sentence_building',
            'Construye: 你 / 有 / 多少 / 本书。',
            '你有多少本书？',
            ['你有多少本书？'], [], ['本书', '多少', '你', '有'],
            '多少 pregunta por una cantidad.',
            '多少 + clasificador + sustantivo.'),

        $q('L4-08', 'dialogue',
            'A: 你怎么去学校？ B: «Voy a la escuela en autobús».',
            '我坐公共汽车去学校。',
            ['我坐公共汽车去学校。'], [], [],
            '怎么 pregunta por el medio o la manera.',
            '怎么 + verbo.',
            'intermediate'),

        $q('L4-09', 'comprehension',
            'Lee: 他叫王明，是中国人。他住在北京。 ¿Cómo se llama?',
            '王明。',
            ['王明。', '王明'], [], [],
            'Su nombre aparece en la primera oración.',
            '叫 + nombre.',
            'intermediate'),

        $q('L4-10', 'translation',
            'Traduce al español: 你觉得怎么样？',
            '¿Qué te parece?',
            ['¿Qué te parece?', '¿Cómo te parece?', '¿Qué opinas?'],
            [], [],
            '怎么样 pregunta por una valoración o condición.',
            '觉得 + 怎么样？',
            'intermediate'),

        $q('L4-11', 'multiple_choice',
            '¿Cuál es la diferencia correcta entre 怎么 y 怎么样?',
            '怎么 pregunta cómo; 怎么样 pregunta qué tal.',
            null,
            [
                '怎么 pregunta cómo; 怎么样 pregunta qué tal.',
                'Ambas significan quién.',
                '怎么 pregunta dónde; 怎么样 pregunta cuándo.',
                '怎么样 siempre pregunta cantidad.',
            ],
            [], '怎么 suele preguntar por el modo; 怎么样 por valoración o condición.',
            '怎么 + verbo; …怎么样？',
            'intermediate'),

        $q('L4-12', 'fill_blank',
            'Completa: 你有___个苹果？ (¿Cuántas manzanas tienes?)',
            '几个', null, [], [],
            '几 suele utilizarse para cantidades pequeñas y va con clasificador.',
            '几 + clasificador + sustantivo.',
            'intermediate'),
    ],
];