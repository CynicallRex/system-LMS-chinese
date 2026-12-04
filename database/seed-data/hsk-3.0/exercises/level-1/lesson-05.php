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
    'title' => 'Negación con 不 y 没',
    'description' => 'Diferencias entre 不, 没, 没有 y 不要.',
    'questions' => [

        $q('L5-01', 'multiple_choice',
            'Completa: 我___喝茶。 (No bebo té.)',
            '不', null, ['不', '没', '吗', '是'],
            [], 'Se expresa una preferencia o hábito negado.',
            '不 + verbo.'),

        $q('L5-02', 'fill_blank',
            'Completa: 我昨天___去学校。',
            '没', null, [], [],
            '没 niega una acción que no ocurrió en el pasado.',
            '没 + verbo.'),

        $q('L5-03', 'translation',
            'Traduce: «No soy profesor».',
            '我不是老师。',
            ['我不是老师。'], [], [],
            'La negación de 是 se forma con 不是.',
            '不 + 是.'),

        $q('L5-04', 'particle_choice',
            'Elige la forma correcta: 我___有钱。',
            '没有', null, ['没有', '不有', '不是', '没是'],
            [], '有 se niega con 没有.',
            '没有 + objeto.'),

        $q('L5-05', 'error_correction',
            'Corrige: 我昨天不去学校。 (Queremos decir que ayer no fui).',
            '我昨天没去学校。',
            ['我昨天没去学校。'], [], [],
            'Para una acción que no se realizó se utiliza 没.',
            '没 + verbo + referencia pasada.'),

        $q('L5-06', 'reorder',
            'Ordena: 不 / 我 / 想 / 吃饭',
            '我不想吃饭。',
            ['我不想吃饭。'], [], ['吃饭', '不', '我', '想'],
            '不 niega la intención expresada por 想.',
            '不 + 想 + verbo.'),

        $q('L5-07', 'sentence_building',
            'Construye: 我 / 不是 / 老师。',
            '我不是老师。',
            ['我不是老师。'], [], ['老师', '不是', '我'],
            '不是 niega una identificación.',
            'Sujeto + 不是 + sustantivo.'),

        $q('L5-08', 'dialogue',
            'A: 你喝咖啡吗？ B: «No, no bebo café».',
            '不，我不喝咖啡。',
            ['不，我不喝咖啡。'], [], [],
            'La respuesta negativa repite el verbo negado con 不.',
            '不 + verbo.',
            'intermediate'),

        $q('L5-09', 'comprehension',
            'Lee: 今天我不喝茶，昨天我没喝咖啡。 ¿Qué no bebió ayer?',
            '咖啡。',
            ['咖啡。', '咖啡'], [], [],
            '昨天 sitúa la acción en el pasado y 没 indica que no ocurrió.',
            '昨天 + 没 + verbo.',
            'intermediate'),

        $q('L5-10', 'translation',
            'Traduce al español: 不要说话！',
            '¡No hables!',
            ['¡No hables!', 'No hables.'],
            [], [],
            'En este contexto 不要 expresa una orden o prohibición.',
            '不要 + verbo.',
            'intermediate'),

        $q('L5-11', 'multiple_choice',
            '¿Qué oración expresa «No quiero comer»?',
            '我不想吃。',
            null,
            ['我不想吃。', '我没想吃。', '我不有吃。', '我不是吃。'],
            [], '不想 expresa falta de deseo o intención.',
            '不 + 想 + verbo.',
            'intermediate'),

        $q('L5-12', 'fill_blank',
            'Completa: 我___有妹妹。',
            '没有', null, [], [],
            'Para negar la posesión de una hermana menor se utiliza 没有.',
            '没有 + objeto.',
            'intermediate'),
    ],
];