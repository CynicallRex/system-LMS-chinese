
<?php

return [
    'title' => 'La posesión y existencia con 有',

    'description' => 'Práctica de 有 y 没有 para expresar posesión y existencia. Incluye preguntas, negación, identificación del contexto y ejercicios combinados con la estructura 是 de la lección 1.',

    'questions' => [

        // =====================================================
        // 1. SELECCIÓN MÚLTIPLE
        // =====================================================

        [
            'id' => 'L2-01',
            'grammar_lessons' => [2],
            'type' => 'multiple_choice',
            'type_label' => 'Selección múltiple',
            'difficulty' => 'basic',
            'prompt' => '¿Qué significa 我有一本书？',
            'pinyin' => 'Wǒ yǒu yì běn shū.',
            'accepted' => ['Tengo un libro.'],
            'answer' => 'Tengo un libro.',
            'options' => ['Tengo un libro.', 'Soy un libro.', 'Hay un profesor.', 'No tengo un libro.'],
            'explanation' => '有 expresa posesión cuando aparece después del poseedor. 我 es quien posee y 一本书 es el objeto poseído.',
            'rule' => 'Poseedor + 有 + objeto.',
            'presentation' => ['pinyin' => 'Wǒ yǒu yì běn shū.'],
        ],

        [
            'id' => 'L2-02',
            'grammar_lessons' => [2],
            'type' => 'multiple_choice',
            'type_label' => 'Selección múltiple',
            'difficulty' => 'intermediate',
            'prompt' => '¿Cuál oración expresa que una persona no tiene dinero?',
            'accepted' => ['我没有钱。'],
            'answer' => '我没有钱。',
            'options' => ['我有钱。', '我没有钱。', '我是钱。', '我不有钱。'],
            'explanation' => '没有 niega la posesión expresada por 有. 不有 no es la construcción correcta.',
            'rule' => 'Poseedor + 没有 + objeto.',
        ],

        [
            'id' => 'L2-03',
            'grammar_lessons' => [2],
            'type' => 'multiple_choice',
            'type_label' => 'Selección múltiple',
            'difficulty' => 'hard',
            'prompt' => '桌子上有一本书。 ¿Qué expresa esta oración?',
            'accepted' => ['Hay un libro sobre la mesa.'],
            'answer' => 'Hay un libro sobre la mesa.',
            'options' => [
                'Tengo una mesa y un libro.',
                'Hay un libro sobre la mesa.',
                'La mesa es un libro.',
                'No hay ningún libro sobre la mesa.',
            ],
            'explanation' => 'La expresión de lugar aparece antes de 有. La oración presenta la existencia de un objeto en ese lugar.',
            'rule' => 'Lugar + 有 + persona u objeto.',
        ],

        [
            'id' => 'L2-04',
            'grammar_lessons' => [1, 2],
            'type' => 'multiple_choice',
            'type_label' => 'Selección múltiple',
            'difficulty' => 'intermediate',
            'prompt' => 'En 我是学生，我有一本书。 ¿Qué función cumple cada estructura?',
            'accepted' => ['是 identifica y 有 expresa posesión.'],
            'answer' => '是 identifica y 有 expresa posesión.',
            'options' => [
                '是 expresa posesión y 有 identifica.',
                '是 identifica y 有 expresa posesión.',
                'Ambas expresan negación.',
                'Ambas expresan existencia en un lugar.',
            ],
            'explanation' => 'La primera oración identifica al hablante como estudiante. La segunda indica que posee un libro. Son dos funciones diferentes dentro de una misma secuencia.',
            'rule' => 'L1: sujeto + 是 + sustantivo. L2: poseedor + 有 + objeto.',
        ],

        // =====================================================
        // 2. COMPLETAR ESPACIOS
        // =====================================================

        [
            'id' => 'L2-05',
            'grammar_lessons' => [2],
            'type' => 'fill_blank',
            'type_label' => 'Completar espacios',
            'difficulty' => 'basic',
            'prompt' => '我____一本书。 (Tengo un libro.)',
            'pinyin' => 'Wǒ ____ yì běn shū.',
            'accepted' => ['有'],
            'answer' => '有',
            'explanation' => 'La oración expresa posesión: el hablante tiene un libro.',
            'rule' => 'Poseedor + 有 + objeto.',
            'presentation' => ['pinyin' => 'Wǒ ____ yì běn shū.'],
        ],

        [
            'id' => 'L2-06',
            'grammar_lessons' => [2],
            'type' => 'fill_blank',
            'type_label' => 'Completar espacios',
            'difficulty' => 'intermediate',
            'prompt' => '我____钱。 (No tengo dinero.)',
            'accepted' => ['没有'],
            'answer' => '没有',
            'explanation' => '没有 es la negación de 有 en esta estructura.',
            'rule' => 'Poseedor + 没有 + objeto.',
        ],

        [
            'id' => 'L2-07',
            'grammar_lessons' => [2],
            'type' => 'fill_blank',
            'type_label' => 'Completar espacios',
            'difficulty' => 'hard',
            'prompt' => '教室里____老师。 (No hay profesor en el aula.)',
            'accepted' => ['没有'],
            'answer' => '没有',
            'explanation' => 'La oración niega la existencia de una persona en un lugar.',
            'rule' => 'Lugar + 没有 + persona u objeto.',
        ],

        [
            'id' => 'L2-08',
            'grammar_lessons' => [1, 2],
            'type' => 'fill_blank',
            'type_label' => 'Completar espacios',
            'difficulty' => 'intermediate',
            'prompt' => '我是学生，我____一本书。 (Soy estudiante y tengo un libro.)',
            'accepted' => ['有'],
            'answer' => '有',
            'explanation' => '是 identifica al hablante como estudiante. 有 introduce la posesión del libro.',
            'rule' => 'La identificación con 是 y la posesión con 有 cumplen funciones distintas.',
        ],

        // =====================================================
        // 3. ORDENAR PALABRAS
        // =====================================================

        [
            'id' => 'L2-09',
            'grammar_lessons' => [2],
            'type' => 'reorder',
            'type_label' => 'Ordenar palabras',
            'difficulty' => 'basic',
            'prompt' => 'Ordena las palabras para formar: Tengo un libro.',
            'tokens' => ['我', '有', '一本书'],
            'answer' => '我有一本书。',
            'accepted' => ['我有一本书。', '我有一本书'],
            'explanation' => 'El poseedor 我 precede a 有 y después aparece el objeto.',
            'rule' => 'Poseedor + 有 + objeto.',
        ],

        [
            'id' => 'L2-10',
            'grammar_lessons' => [2],
            'type' => 'reorder',
            'type_label' => 'Ordenar palabras',
            'difficulty' => 'intermediate',
            'prompt' => 'Ordena las palabras para formar: No tengo dinero.',
            'tokens' => ['我', '没有', '钱'],
            'answer' => '我没有钱。',
            'accepted' => ['我没有钱。', '我没有钱'],
            'explanation' => '没有 aparece entre el poseedor y el objeto.',
            'rule' => 'Poseedor + 没有 + objeto.',
        ],

        [
            'id' => 'L2-11',
            'grammar_lessons' => [2],
            'type' => 'reorder',
            'type_label' => 'Ordenar palabras',
            'difficulty' => 'hard',
            'prompt' => 'Ordena las palabras para formar: Hay un libro sobre la mesa.',
            'tokens' => ['桌子上', '有', '一本书'],
            'answer' => '桌子上有一本书。',
            'accepted' => ['桌子上有一本书。', '桌子上有一本书'],
            'explanation' => 'En la construcción existencial, la expresión de lugar aparece antes de 有.',
            'rule' => 'Lugar + 有 + objeto.',
        ],

        [
            'id' => 'L2-12',
            'grammar_lessons' => [1, 2],
            'type' => 'reorder',
            'type_label' => 'Ordenar palabras',
            'difficulty' => 'hard',
            'prompt' => 'Ordena las palabras para formar: Soy estudiante y tengo un libro.',
            'tokens' => ['我', '是', '学生', '，', '我', '有', '一本书'],
            'answer' => '我是学生，我有一本书。',
            'accepted' => ['我是学生，我有一本书。', '我是学生，我有一本书'],
            'explanation' => 'La primera cláusula utiliza 是 para identificar. La segunda utiliza 有 para expresar posesión.',
            'rule' => 'Combinación L1 + L2: identificación y posesión.',
        ],

        // =====================================================
        // 4. TRADUCCIÓN
        // =====================================================

        [
            'id' => 'L2-13',
            'grammar_lessons' => [2],
            'type' => 'translation',
            'type_label' => 'Traducción',
            'difficulty' => 'basic',
            'prompt' => 'Traduce al chino: Tengo un libro.',
            'accepted' => ['我有一本书。', '我有一本书'],
            'answer' => '我有一本书。',
            'explanation' => 'El poseedor 我 va antes de 有 y el objeto 一本书 después.',
            'rule' => 'Poseedor + 有 + objeto.',
        ],

        [
            'id' => 'L2-14',
            'grammar_lessons' => [2],
            'type' => 'translation',
            'type_label' => 'Traducción',
            'difficulty' => 'intermediate',
            'prompt' => 'Traduce al chino: No tengo dinero.',
            'accepted' => ['我没有钱。', '我没有钱'],
            'answer' => '我没有钱。',
            'explanation' => 'La negación de posesión se forma con 没有, no con 不有.',
            'rule' => 'Poseedor + 没有 + objeto.',
        ],

        [
            'id' => 'L2-15',
            'grammar_lessons' => [2],
            'type' => 'translation',
            'type_label' => 'Traducción',
            'difficulty' => 'hard',
            'prompt' => 'Traduce al chino: No hay profesor en el aula.',
            'accepted' => ['教室里没有老师。', '教室里没有老师'],
            'answer' => '教室里没有老师。',
            'explanation' => 'La expresión de lugar aparece al inicio y 没有 niega la existencia de la persona.',
            'rule' => 'Lugar + 没有 + persona u objeto.',
        ],

        [
            'id' => 'L2-16',
            'grammar_lessons' => [1, 2],
            'type' => 'translation',
            'type_label' => 'Traducción',
            'difficulty' => 'hard',
            'prompt' => 'Traduce al chino: Soy profesor y tengo un libro.',
            'accepted' => ['我是老师，我有一本书。', '我是老师，我有一本书'],
            'answer' => '我是老师，我有一本书。',
            'explanation' => '是 identifica la profesión y 有 expresa que el hablante posee un libro.',
            'rule' => 'Combinación L1 + L2: sujeto + 是 + identificación; sujeto + 有 + objeto.',
        ],

        // =====================================================
        // 5. CORREGIR ERRORES
        // =====================================================

        [
            'id' => 'L2-17',
            'grammar_lessons' => [2],
            'type' => 'error_correction',
            'type_label' => 'Corregir errores',
            'difficulty' => 'basic',
            'prompt' => 'Corrige la oración: 我不有钱。',
            'accepted' => ['我没有钱。', '我没有钱'],
            'answer' => '我没有钱。',
            'explanation' => '不有 no es la forma correcta para negar 有. Se utiliza 没有.',
            'rule' => 'La negación de 有 se forma con 没有.',
        ],

        [
            'id' => 'L2-18',
            'grammar_lessons' => [2],
            'type' => 'error_correction',
            'type_label' => 'Corregir errores',
            'difficulty' => 'intermediate',
            'prompt' => 'Corrige el orden: 有我一本书。',
            'accepted' => ['我有一本书。', '我有一本书'],
            'answer' => '我有一本书。',
            'explanation' => 'El poseedor debe aparecer antes de 有.',
            'rule' => 'Poseedor + 有 + objeto.',
        ],

        [
            'id' => 'L2-19',
            'grammar_lessons' => [2],
            'type' => 'error_correction',
            'type_label' => 'Corregir errores',
            'difficulty' => 'hard',
            'prompt' => 'Corrige la oración para expresar que no hay profesor en el aula: 教室里不有老师。',
            'accepted' => ['教室里没有老师。', '教室里没有老师'],
            'answer' => '教室里没有老师。',
            'explanation' => 'La negación de existencia con 有 también utiliza 没有.',
            'rule' => 'Lugar + 没有 + persona u objeto.',
        ],

        [
            'id' => 'L2-20',
            'grammar_lessons' => [1, 2],
            'type' => 'error_correction',
            'type_label' => 'Corregir errores',
            'difficulty' => 'hard',
            'prompt' => 'Corrige la oración: 我有学生，我是一本书。 La intención es: Soy estudiante y tengo un libro.',
            'accepted' => ['我是学生，我有一本书。', '我是学生，我有一本书'],
            'answer' => '我是学生，我有一本书。',
            'explanation' => 'Se intercambiaron las funciones. 是 identifica al hablante y 有 expresa la posesión del libro.',
            'rule' => 'L1: identificación con 是. L2: posesión con 有.',
        ],

        // =====================================================
        // 6. CONSTRUIR ORACIONES
        // =====================================================

        [
            'id' => 'L2-21',
            'grammar_lessons' => [2],
            'type' => 'sentence_building',
            'type_label' => 'Construir oraciones',
            'difficulty' => 'basic',
            'prompt' => 'Construye una oración que signifique: Tengo dinero.',
            'tokens' => ['我', '有', '钱'],
            'accepted' => ['我有钱。', '我有钱'],
            'answer' => '我有钱。',
            'explanation' => 'La oración utiliza la estructura básica de posesión.',
            'rule' => 'Poseedor + 有 + objeto.',
        ],

        [
            'id' => 'L2-22',
            'grammar_lessons' => [2],
            'type' => 'sentence_building',
            'type_label' => 'Construir oraciones',
            'difficulty' => 'intermediate',
            'prompt' => 'Construye una oración que signifique: ¿Tienes hermanos o hermanas?',
            'tokens' => ['你', '有', '兄弟姐妹', '吗'],
            'accepted' => ['你有兄弟姐妹吗？', '你有兄弟姐妹吗'],
            'answer' => '你有兄弟姐妹吗？',
            'explanation' => 'La pregunta conserva el orden afirmativo y añade 吗 al final.',
            'rule' => 'Poseedor + 有 + objeto + 吗？',
        ],

        [
            'id' => 'L2-23',
            'grammar_lessons' => [2],
            'type' => 'sentence_building',
            'type_label' => 'Construir oraciones',
            'difficulty' => 'hard',
            'prompt' => 'Construye una oración que signifique: No hay libro sobre la mesa.',
            'tokens' => ['桌子上', '没有', '书'],
            'accepted' => ['桌子上没有书。', '桌子上没有书'],
            'answer' => '桌子上没有书。',
            'explanation' => 'La expresión de lugar precede a 没有, que niega la existencia del objeto.',
            'rule' => 'Lugar + 没有 + objeto.',
        ],

        [
            'id' => 'L2-24',
            'grammar_lessons' => [1, 2],
            'type' => 'sentence_building',
            'type_label' => 'Construir oraciones',
            'difficulty' => 'hard',
            'prompt' => 'Construye dos cláusulas: Soy profesor y tengo dinero.',
            'tokens' => ['我', '是', '老师', '，', '我', '有', '钱'],
            'accepted' => ['我是老师，我有钱。', '我是老师，我有钱'],
            'answer' => '我是老师，我有钱。',
            'explanation' => 'La oración combina identificación y posesión sin intercambiar sus estructuras.',
            'rule' => 'Combinación L1 + L2.',
        ],

        // =====================================================
        // 7. DIÁLOGOS
        // =====================================================

        [
            'id' => 'L2-25',
            'grammar_lessons' => [2],
            'type' => 'dialogue',
            'type_label' => 'Diálogos',
            'difficulty' => 'basic',
            'prompt' => 'A: 你有书吗？\nB: Sí, tengo un libro.\nCompleta la respuesta de B en chino.',
            'pinyin' => 'Nǐ yǒu shū ma?',
            'accepted' => ['我有一本书。', '我有一本书'],
            'answer' => '我有一本书。',
            'explanation' => 'La respuesta afirmativa utiliza 我有 para indicar posesión.',
            'rule' => 'Poseedor + 有 + objeto.',
            'presentation' => ['pinyin' => 'Nǐ yǒu shū ma?'],
        ],

        [
            'id' => 'L2-26',
            'grammar_lessons' => [2],
            'type' => 'dialogue',
            'type_label' => 'Diálogos',
            'difficulty' => 'intermediate',
            'prompt' => 'A: 你有钱吗？\nB: No, no tengo dinero.\nCompleta la respuesta de B en chino.',
            'accepted' => ['我没有钱。', '我没有钱'],
            'answer' => '我没有钱。',
            'explanation' => 'La respuesta negativa utiliza 没有.',
            'rule' => 'Poseedor + 没有 + objeto.',
        ],

        [
            'id' => 'L2-27',
            'grammar_lessons' => [2],
            'type' => 'dialogue',
            'type_label' => 'Diálogos',
            'difficulty' => 'hard',
            'prompt' => 'A: 教室里有老师吗？\nB: No, no hay profesor en el aula.\nCompleta la respuesta de B en chino.',
            'accepted' => ['教室里没有老师。', '教室里没有老师'],
            'answer' => '教室里没有老师。',
            'explanation' => 'La respuesta niega la existencia de una persona en el lugar mencionado.',
            'rule' => 'Lugar + 没有 + persona u objeto.',
        ],

        [
            'id' => 'L2-28',
            'grammar_lessons' => [1, 2],
            'type' => 'dialogue',
            'type_label' => 'Diálogos',
            'difficulty' => 'hard',
            'prompt' => 'A: 你是学生吗？\nB: Sí, soy estudiante y tengo un libro.\nResponde en chino con las dos ideas.',
            'accepted' => ['我是学生，我有一本书。', '我是学生，我有一本书'],
            'answer' => '我是学生，我有一本书。',
            'explanation' => 'La respuesta utiliza 是 para confirmar la identidad y 有 para expresar posesión.',
            'rule' => 'Combinación L1 + L2.',
        ],

        // =====================================================
        // 8. COMPRENSIÓN LECTORA
        // =====================================================

        [
            'id' => 'L2-29',
            'grammar_lessons' => [2],
            'type' => 'comprehension',
            'type_label' => 'Comprensión lectora',
            'difficulty' => 'basic',
            'prompt' => 'Lee: 我有一本书。 ¿Qué tiene la persona?',
            'pinyin' => 'Wǒ yǒu yì běn shū.',
            'accepted' => ['Un libro.', 'Un libro'],
            'answer' => 'Un libro.',
            'explanation' => '一本书 significa un libro. La oración completa expresa que el hablante lo posee.',
            'rule' => '有 expresa posesión.',
            'presentation' => ['pinyin' => 'Wǒ yǒu yì běn shū.'],
        ],

        [
            'id' => 'L2-30',
            'grammar_lessons' => [2],
            'type' => 'comprehension',
            'type_label' => 'Comprensión lectora',
            'difficulty' => 'intermediate',
            'prompt' => 'Lee: 我没有钱。 ¿La persona tiene dinero?',
            'accepted' => ['No.', 'No', 'No tiene dinero.'],
            'answer' => 'No.',
            'explanation' => '没有钱 expresa que la persona no tiene dinero.',
            'rule' => '没有 niega la posesión.',
        ],

        [
            'id' => 'L2-31',
            'grammar_lessons' => [2],
            'type' => 'comprehension',
            'type_label' => 'Comprensión lectora',
            'difficulty' => 'hard',
            'prompt' => 'Lee: 桌子上有一本书，教室里没有老师。 ¿Qué hay sobre la mesa y quién no está en el aula?',
            'accepted' => [
                'Hay un libro sobre la mesa y no hay profesor en el aula.',
                'Un libro sobre la mesa y ningún profesor en el aula.',
            ],
            'answer' => 'Hay un libro sobre la mesa y no hay profesor en el aula.',
            'explanation' => 'La primera cláusula afirma la existencia de un libro. La segunda niega la existencia de un profesor.',
            'rule' => '有 y 没有 pueden expresar existencia en un lugar.',
        ],

        [
            'id' => 'L2-32',
            'grammar_lessons' => [1, 2],
            'type' => 'comprehension',
            'type_label' => 'Comprensión lectora',
            'difficulty' => 'hard',
            'prompt' => 'Lee: 我是学生。我有一本书。 ¿Qué información ofrece cada oración?',
            'accepted' => [
                'La primera dice que soy estudiante y la segunda que tengo un libro.',
                'Soy estudiante y tengo un libro.',
            ],
            'answer' => 'La primera dice que soy estudiante y la segunda que tengo un libro.',
            'explanation' => 'La primera oración utiliza 是 para identificar. La segunda utiliza 有 para expresar posesión.',
            'rule' => 'Combinación L1 + L2: identificación y posesión.',
        ],
    ],
];
