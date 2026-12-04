<?php

$labels = [
    'multiple_choice' => 'Selección única',
    'fill_blank' => 'Completar espacios',
    'reorder' => 'Ordenar palabras',
    'translation' => 'Traducción',
    'error_correction' => 'Corregir errores',
    'particle_choice' => 'Elegir partículas',
    'sentence_building' => 'Construir oraciones',
    'dialogue' => 'Diálogos',
    'comprehension' => 'Comprensión lectora',
];

$q = function (
    string $id,
    string $type,
    string $prompt,
    string $answer,
    ?array $accepted = null,
    array $options = [],
    array $tokens = [],
    string $explanation = '',
    string $rule = '',
    string $difficulty = 'basic',
    array $grammarLessons = [1]
) use ($labels): array {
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
        'grammar_lessons' => $grammarLessons,
    ];
};

return [
    'title' => 'La estructura básica con 是',
    'description' => 'Uso de 是 para identificar personas, profesiones y categorías, su forma negativa 不是 y el contraste básico entre 是 y los adjetivos predicativos.',
    'questions' => [

        /*
        |--------------------------------------------------------------------------
        | SELECCIÓN ÚNICA
        |--------------------------------------------------------------------------
        */

        $q(
            'L1-01',
            'multiple_choice',
            'Completa: 我___学生。',
            '是',
            null,
            ['是', '有', '很', '不'],
            [],
            '是 identifica al hablante como estudiante.',
            'Sujeto + 是 + sustantivo.',
            'basic'
        ),

        $q(
            'L1-02',
            'multiple_choice',
            '¿Cuál oración es correcta?',
            '他是老师。',
            null,
            [
                '他是老师。',
                '他很老师。',
                '他有老师。',
                '他是很老师。',
            ],
            [],
            '老师 es un sustantivo que funciona como identificación después de 是.',
            'Sujeto + 是 + sustantivo.',
            'basic'
        ),

        $q(
            'L1-03',
            'multiple_choice',
            '¿Cuál oración significa «Ella es mi amiga»?',
            '她是我的朋友。',
            null,
            [
                '她是我的朋友。',
                '她很我的朋友。',
                '她有我的朋友。',
                '她不是我的朋友。',
            ],
            [],
            '是 conecta a la persona con su identificación.',
            'Sujeto + 是 + sustantivo.',
            'intermediate'
        ),

        $q(
            'L1-04',
            'multiple_choice',
            '¿Cuál oración utiliza correctamente 很 en lugar de 是?',
            '我很忙。',
            null,
            [
                '我很忙。',
                '我是忙。',
                '我很学生。',
                '我是很忙。',
            ],
            [],
            '忙 es un adjetivo. En esta estructura se utiliza 很 antes del adjetivo y no 是.',
            'Sujeto + 很 + adjetivo.',
            'hard'
        ),

        /*
        |--------------------------------------------------------------------------
        | COMPLETAR ESPACIOS
        |--------------------------------------------------------------------------
        */

        $q(
            'L1-05',
            'fill_blank',
            'Completa: 他___我的朋友。',
            '是',
            null,
            [],
            [],
            '是 conecta 他 con la identificación 我的朋友.',
            'Sujeto + 是 + sustantivo.',
            'basic'
        ),

        $q(
            'L1-06',
            'fill_blank',
            'Completa: 我___老师。',
            '是',
            null,
            [],
            [],
            'La profesión se expresa mediante 是.',
            'Sujeto + 是 + profesión.',
            'basic'
        ),

        $q(
            'L1-07',
            'fill_blank',
            'Completa la negación: 她___我的朋友。',
            '不是',
            null,
            [],
            [],
            '不是 es la forma negativa de 是.',
            'Sujeto + 不是 + sustantivo.',
            'intermediate'
        ),

        $q(
            'L1-08',
            'fill_blank',
            'Completa: 我___忙。',
            '很',
            null,
            [],
            [],
            '忙 es un adjetivo. 很 se utiliza aquí como marcador adverbial delante del adjetivo.',
            'Sujeto + 很 + adjetivo.',
            'hard'
        ),

        /*
        |--------------------------------------------------------------------------
        | TRADUCCIÓN
        |--------------------------------------------------------------------------
        */

        $q(
            'L1-09',
            'translation',
            'Traduce al chino: «Soy estudiante».',
            '我是学生。',
            ['我是学生。', '我是学生'],
            [],
            [],
            '是 presenta la identidad o categoría del hablante.',
            'Sujeto + 是 + sustantivo.',
            'basic'
        ),

        $q(
            'L1-10',
            'translation',
            'Traduce al chino: «Él es mi amigo».',
            '他是我的朋友。',
            ['他是我的朋友。', '他是我的朋友'],
            [],
            [],
            '我的朋友 funciona como el complemento de identificación.',
            'Sujeto + 是 + posesivo + sustantivo.',
            'intermediate'
        ),

        $q(
            'L1-11',
            'translation',
            'Traduce al español: 她不是老师。',
            'Ella no es profesora.',
            ['Ella no es profesora.', 'Ella no es profesor.'],
            [],
            [],
            '不是 niega la identificación de 她 como profesora.',
            '不 + 是 = 不是.',
            'intermediate'
        ),

        $q(
            'L1-12',
            'translation',
            'Traduce al chino: «No soy profesor».',
            '我不是老师。',
            ['我不是老师。', '我不是老师'],
            [],
            [],
            'La negación de una identificación con 是 se forma mediante 不是.',
            'Sujeto + 不是 + sustantivo.',
            'hard'
        ),

        /*
        |--------------------------------------------------------------------------
        | CORREGIR ERRORES
        |--------------------------------------------------------------------------
        */

        $q(
            'L1-13',
            'error_correction',
            'Corrige: 我是很忙。',
            '我很忙。',
            ['我很忙。', '我很忙'],
            [],
            [],
            '忙 es un adjetivo y no necesita 是 en esta estructura.',
            'Sujeto + 很 + adjetivo.',
            'basic'
        ),

        $q(
            'L1-14',
            'error_correction',
            'Corrige: 他很学生。',
            '他是学生。',
            ['他是学生。', '他是学生'],
            [],
            [],
            '学生 es un sustantivo que identifica al sujeto, por lo que se utiliza 是.',
            'Sujeto + 是 + sustantivo.',
            'intermediate'
        ),

        $q(
            'L1-15',
            'error_correction',
            'Corrige: 她是漂亮。',
            '她很漂亮。',
            ['她很漂亮。', '她很漂亮'],
            [],
            [],
            '漂亮 es un adjetivo y debe funcionar como predicado con 很 en esta estructura.',
            'Sujeto + 很 + adjetivo.',
            'hard'
        ),

        $q(
            'L1-16',
            'error_correction',
            'Corrige: 我不老师。',
            '我不是老师。',
            ['我不是老师。', '我不是老师'],
            [],
            [],
            'La negación de 是 requiere 不是, no simplemente 不 delante del sustantivo.',
            'Sujeto + 不是 + sustantivo.',
            'hard'
        ),

        /*
        |--------------------------------------------------------------------------
        | ELEGIR
        |--------------------------------------------------------------------------
        |
        | Aunque el tipo histórico se llama particle_choice, el contenido
        | de L1 no introduce todavía partículas interrogativas. Por eso
        | estas actividades seleccionan la forma gramatical correcta.
        |
        */

        $q(
            'L1-17',
            'particle_choice',
            'Elige la palabra correcta: 他___学生。',
            '是',
            null,
            ['是', '很', '有', '没'],
            [],
            '学生 es un sustantivo que identifica al sujeto.',
            'Sujeto + 是 + sustantivo.',
            'basic'
        ),

        $q(
            'L1-18',
            'particle_choice',
            'Elige la palabra correcta: 我___忙。',
            '很',
            null,
            ['很', '是', '有', '没'],
            [],
            '忙 es un adjetivo y 很 aparece delante del adjetivo.',
            'Sujeto + 很 + adjetivo.',
            'basic'
        ),

        $q(
            'L1-19',
            'particle_choice',
            'Elige la forma correcta: 她___我的老师。',
            '不是',
            null,
            ['不是', '不', '很', '没有'],
            [],
            'Para negar la identificación con 是 se utiliza 不是.',
            'Sujeto + 不是 + sustantivo.',
            'intermediate'
        ),

        $q(
            'L1-20',
            'particle_choice',
            'Elige la forma correcta: 这___我的书。',
            '是',
            null,
            ['是', '很', '有', '没'],
            [],
            '这 se identifica como 我的书 mediante 是.',
            'Demostrativo + 是 + sustantivo.',
            'hard'
        ),

        /*
        |--------------------------------------------------------------------------
        | ORDENAR PALABRAS
        |--------------------------------------------------------------------------
        */

        $q(
            'L1-21',
            'reorder',
            'Ordena las palabras para formar una oración correcta.',
            '我是学生。',
            ['我是学生。', '我是学生'],
            [],
            ['学生', '我', '是'],
            'El sujeto aparece primero y 是 conecta al sujeto con el sustantivo.',
            'Sujeto + 是 + sustantivo.',
            'basic'
        ),

        $q(
            'L1-22',
            'reorder',
            'Ordena las palabras para formar una oración correcta.',
            '他是我的朋友。',
            ['他是我的朋友。', '他是我的朋友'],
            [],
            ['朋友', '他', '我的', '是'],
            '是 aparece entre el sujeto y la identificación.',
            'Sujeto + 是 + complemento.',
            'basic'
        ),

        $q(
            'L1-23',
            'reorder',
            'Ordena las palabras para expresar «Ella no es profesora».',
            '她不是老师。',
            ['她不是老师。', '她不是老师'],
            [],
            ['老师', '她', '是', '不'],
            '不 + 是 se combina como 不是 para negar la identificación.',
            'Sujeto + 不是 + sustantivo.',
            'intermediate'
        ),

        $q(
            'L1-24',
            'reorder',
            'Ordena las palabras para expresar «Yo estoy muy ocupado».',
            '我很忙。',
            ['我很忙。', '我很忙'],
            [],
            ['忙', '我', '很'],
            '忙 es un adjetivo y se utiliza 很 antes del adjetivo.',
            'Sujeto + 很 + adjetivo.',
            'hard'
        ),

        /*
        |--------------------------------------------------------------------------
        | CONSTRUIR ORACIONES
        |--------------------------------------------------------------------------
        */

        $q(
            'L1-25',
            'sentence_building',
            'Construye una oración con 我 / 是 / 老师。',
            '我是老师。',
            ['我是老师。', '我是老师'],
            [],
            ['老师', '我', '是'],
            'La profesión se presenta mediante 是.',
            'Sujeto + 是 + profesión.',
            'basic'
        ),

        $q(
            'L1-26',
            'sentence_building',
            'Construye una oración con 她 / 是 / 我的朋友。',
            '她是我的朋友。',
            ['她是我的朋友。', '她是我的朋友'],
            [],
            ['我的朋友', '是', '她'],
            '我的朋友 identifica la relación de 她 con el hablante.',
            'Sujeto + 是 + posesivo + sustantivo.',
            'intermediate'
        ),

        $q(
            'L1-27',
            'sentence_building',
            'Construye una oración negativa con 我 / 不是 / 学生。',
            '我不是学生。',
            ['我不是学生。', '我不是学生'],
            [],
            ['学生', '我', '不是'],
            '不是 niega una identificación con 是.',
            'Sujeto + 不是 + sustantivo.',
            'intermediate'
        ),

        $q(
            'L1-28',
            'sentence_building',
            'Construye una oración con 她 / 很 / 漂亮。',
            '她很漂亮。',
            ['她很漂亮。', '她很漂亮'],
            [],
            ['漂亮', '很', '她'],
            '漂亮 es un adjetivo, por lo que no se utiliza 是 en esta estructura.',
            'Sujeto + 很 + adjetivo.',
            'hard'
        ),

        /*
        |--------------------------------------------------------------------------
        | DIÁLOGOS
        |--------------------------------------------------------------------------
        */

        $q(
            'L1-29',
            'dialogue',
            'A: 你是学生。 B: «Sí, soy estudiante».',
            '是，我是学生。',
            ['是，我是学生。', '是，我是学生'],
            [],
            [],
            'La respuesta confirma la identificación utilizando 是.',
            '是 + sujeto + 是 + sustantivo.',
            'basic'
        ),

        $q(
            'L1-30',
            'dialogue',
            'A: 他是老师。 B: «No, él es estudiante».',
            '不，他是学生。',
            ['不，他是学生。', '不，他是学生'],
            [],
            [],
            'La respuesta corrige la identificación anterior y utiliza 是 para establecer la correcta.',
            'Sujeto + 是 + sustantivo.',
            'basic'
        ),

        $q(
            'L1-31',
            'dialogue',
            'A: 她是你的朋友。 B: «Sí, ella es mi amiga».',
            '是，她是我的朋友。',
            ['是，她是我的朋友。', '是，她是我的朋友'],
            [],
            [],
            'La respuesta confirma la relación mediante 是.',
            'Sujeto + 是 + posesivo + sustantivo.',
            'intermediate'
        ),

        $q(
            'L1-32',
            'dialogue',
            'A: 他是老师。 B: «No, él no es profesor; él es estudiante».',
            '不，他不是老师。他是学生。',
            [
                '不，他不是老师。他是学生。',
                '不，他不是老师。他是学生',
            ],
            [],
            [],
            'La respuesta combina la negación 不是 con una nueva identificación mediante 是.',
            'Sujeto + 不是 + sustantivo; sujeto + 是 + sustantivo.',
            'hard'
        ),

        /*
        |--------------------------------------------------------------------------
        | COMPRENSIÓN LECTORA
        |--------------------------------------------------------------------------
        */

        $q(
            'L1-33',
            'comprehension',
            'Lee: 小王是学生。 ¿Qué es 小王?',
            '学生。',
            ['学生。', '学生'],
            [],
            [],
            'La oración identifica a 小王 como estudiante.',
            'Sujeto + 是 + sustantivo.',
            'basic'
        ),

        $q(
            'L1-34',
            'comprehension',
            'Lee: 李老师是我的老师。 ¿Quién es 李老师 para el hablante?',
            '我的老师。',
            ['我的老师。', '我的老师'],
            [],
            [],
            'La expresión 我的老师 indica la relación con el hablante.',
            'Sujeto + 是 + posesivo + sustantivo.',
            'intermediate'
        ),

        $q(
            'L1-35',
            'comprehension',
            'Lee: 小李不是老师。他是学生。 ¿Qué es 小李?',
            '学生。',
            ['学生。', '学生'],
            [],
            [],
            'La primera oración descarta que sea profesor y la segunda establece que es estudiante.',
            '不是 + sustantivo; 是 + sustantivo.',
            'intermediate'
        ),

        $q(
            'L1-36',
            'comprehension',
            'Lee: 王明是学生。他很忙。他的朋友是老师。 ¿Cuál afirmación es correcta?',
            '王明是学生，他的朋友是老师。',
            null,
            [
                '王明是学生，他的朋友是老师。',
                '王明是老师，他的朋友是学生。',
                '王明不是学生，他很忙。',
                '王明很老师，他的朋友是学生。',
            ],
            [],
            'El texto identifica a 王明 como estudiante y a su amigo como profesor. También indica que 王明 está ocupado.',
            '是 + sustantivo para identificación; 很 + adjetivo para describir.',
            'hard'
        ),
    ],
];