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
    'title' => 'Preguntas de sí o no con 吗',
    'description' => 'Construcción de preguntas cerradas mediante la partícula 吗.',
    'questions' => [

        $q('L3-01', 'multiple_choice',
            'Convierte en pregunta: 你是学生。',
            '你是学生吗？', null,
            ['你是学生吗？', '吗你是学生？', '你吗是学生？', '你是吗学生？'],
            [], '吗 ocupa la posición final.',
            'Oración afirmativa + 吗？'),

        $q('L3-02', 'fill_blank',
            'Completa: 你喜欢中国菜___？',
            '吗', null, [], [],
            'La partícula interrogativa va al final.',
            '… + 吗？'),

        $q('L3-03', 'translation',
            'Traduce: «¿Él tiene una hermana menor?»',
            '他有妹妹吗？',
            ['他有妹妹吗？'], [], [],
            'Se conserva el orden de la afirmación y se añade 吗.',
            'Sujeto + 有 + objeto + 吗？'),

        $q('L3-04', 'error_correction',
            'Corrige: 吗你是老师？',
            '你是老师吗？',
            ['你是老师吗？'], [], [],
            '吗 no se coloca al principio.',
            'Afirmación + 吗？'),

        $q('L3-05', 'particle_choice',
            'Completa: 你去学校___？',
            '吗', null, ['吗', '呢', '谁', '哪儿'],
            [], 'La pregunta busca una respuesta sí/no.',
            '… + 吗？'),

        $q('L3-06', 'reorder',
            'Ordena: 吗 / 他 / 中国人 / 是',
            '他是中国人吗？',
            ['他是中国人吗？'], [], ['吗', '中国人', '他', '是'],
            'Mantén el orden afirmativo y coloca 吗 al final.',
            'Sujeto + 是 + complemento + 吗？'),

        $q('L3-07', 'sentence_building',
            'Forma una pregunta con 你 / 忙 / 吗。',
            '你忙吗？',
            ['你忙吗？'], [], ['吗', '忙', '你'],
            'El adjetivo puede funcionar como predicado en una pregunta sí/no.',
            'Sujeto + adjetivo + 吗？'),

        $q('L3-08', 'dialogue',
            'A: 你喜欢茶吗？ B: «Sí, me gusta el té».',
            '喜欢，我喜欢茶。',
            ['喜欢，我喜欢茶。'], [], [],
            'Se puede responder afirmativamente repitiendo el verbo.',
            'Respuesta afirmativa: verbo + complemento.',
            'intermediate'),

        $q('L3-09', 'comprehension',
            'Lee: 小李是老师吗？不是，他是学生。 ¿Cuál es su ocupación?',
            '他是学生。',
            ['他是学生。', '学生。'],
            [], [],
            'La respuesta corrige la suposición inicial: es estudiante.',
            '不是…；他是…',
            'intermediate'),

        $q('L3-10', 'translation',
            'Traduce al español: 你有时间吗？',
            '¿Tienes tiempo?',
            ['¿Tienes tiempo?', '¿Tiene usted tiempo?'],
            [], [],
            '吗 marca una pregunta sí/no dirigida a 你.',
            '… + 吗？',
            'intermediate'),

        $q('L3-11', 'multiple_choice',
            '¿Qué pregunta contiene un interrogativo específico y no necesita 吗?',
            '你去哪儿？',
            null,
            ['你去哪儿？', '你是学生吗？', '你有书吗？', '你喝茶吗？'],
            [], '去哪儿 pregunta por un lugar, no por una respuesta sí/no.',
            'Interrogativo dentro de la oración; no añadir 吗.',
            'intermediate'),

        $q('L3-12', 'fill_blank',
            'Completa: 他是你的朋友___？',
            '吗', null, [], [],
            'La partícula se coloca al final de la pregunta.',
            '… + 吗？',
            'intermediate'),
    ],
];