
<?php

use App\Models\GrammarPoint;
use Illuminate\Support\Facades\DB;

DB::transaction(function () {

    $lessons = [

        // =====================================================
        // LECCIÓN 1: LA ESTRUCTURA BÁSICA CON 是
        // =====================================================

        1 => [
            'explanation_es' => <<<'TEXT'
是 (shì) es un verbo que se utiliza principalmente para identificar, clasificar o establecer la identidad de una persona, animal, objeto o concepto. En español suele corresponder a «ser».

En una oración afirmativa básica, el sujeto aparece primero, seguido de 是 y después de la información que identifica o clasifica al sujeto.

Ejemplos:
• 我是学生。— Soy estudiante.
• 他是老师。— Él es profesor.
• 这是我的书。— Este es mi libro.

是 también permite identificar algo mediante preguntas y respuestas:
• 这是什么？— ¿Qué es esto?
• 这是茶。— Esto es té.

Una diferencia importante respecto al español es que 是 no se utiliza automáticamente delante de todos los adjetivos. Para expresar características, normalmente se utiliza el adjetivo como predicado, frecuentemente acompañado de 很.

Por ejemplo:
我很忙。— Estoy ocupado.
TEXT,

            'structure' => <<<'TEXT'
ORACIÓN AFIRMATIVA:
Sujeto + 是 + sustantivo o expresión nominal.

ORACIÓN NEGATIVA:
Sujeto + 不是 + sustantivo o expresión nominal.

PREGUNTA DE SÍ O NO:
Sujeto + 是 + expresión nominal + 吗？

IDENTIFICACIÓN:
这 / 那 + 是 + sustantivo.

Ejemplos:
我是学生。
我不是老师。
你是中国人吗？
TEXT,

            'usage_notes' => <<<'TEXT'
EJEMPLOS EXPLICADOS

1. 我是学生。
Pinyin: Wǒ shì xuésheng.
Traducción: Soy estudiante.
Explicación: 我 significa yo; 是 establece la identificación; 学生 significa estudiante.

2. 他是我的朋友。
Pinyin: Tā shì wǒ de péngyou.
Traducción: Él es mi amigo.
Explicación: 是 relaciona al sujeto con una expresión nominal.

3. 这不是我的书。
Pinyin: Zhè bú shì wǒ de shū.
Traducción: Este no es mi libro.
Explicación: 不是 es la forma negativa de 是.

4. 你是老师吗？
Pinyin: Nǐ shì lǎoshī ma?
Traducción: ¿Eres profesor?
Explicación: 吗 convierte la oración en una pregunta de sí o no.

5. 我很忙。
Pinyin: Wǒ hěn máng.
Traducción: Estoy ocupado.
Explicación: El adjetivo 忙 funciona como predicado. No necesita 是.

IMPORTANTE:
No se utiliza 是 como enlace obligatorio delante de los adjetivos.
TEXT,

            'common_mistakes' => <<<'TEXT'
1. Colocar 是 delante de cualquier adjetivo por influencia del español. En chino, los adjetivos pueden funcionar como predicado sin 是.

2. Confundir 是 con 有. 是 identifica o clasifica; 有 expresa posesión o existencia.

3. Olvidar que 不是 es la forma negativa habitual de 是.

4. Cambiar automáticamente el orden de las palabras siguiendo la estructura española.

5. Pensar que 是 equivale a todas las formas españolas de «ser» y «estar». Su uso depende de la construcción china.
TEXT,
        ],

        // =====================================================
        // LECCIÓN 2: LA POSESIÓN Y EXISTENCIA CON 有
        // =====================================================

        2 => [
            'explanation_es' => <<<'TEXT'
有 (yǒu) es un verbo que expresa principalmente posesión. Se utiliza para indicar que alguien tiene algo o que algo pertenece a alguien.

También puede aparecer en construcciones existenciales para indicar que hay una persona o un objeto en un lugar.

Hay dos usos básicos:

1. POSESIÓN:
Una persona tiene algo.
我有一本书。— Tengo un libro.

2. EXISTENCIA:
Algo o alguien se encuentra o existe en un lugar.
桌子上有一本书。— Hay un libro sobre la mesa.

La negación de 有 se construye normalmente con 没有 (méiyǒu), no con 不有.

Esta lección introduce ambos usos. Las construcciones existenciales y locativas se estudiarán con mayor profundidad en la lección 17.
TEXT,

            'structure' => <<<'TEXT'
POSESIÓN:
Poseedor + 有 + objeto.

NEGACIÓN DE LA POSESIÓN:
Poseedor + 没有 + objeto.

EXISTENCIA EN UN LUGAR:
Lugar + 有 + persona u objeto.

NEGACIÓN DE EXISTENCIA:
Lugar + 没有 + persona u objeto.

Ejemplos:
我有一个朋友。
我没有汽车。
学校里有学生。
教室里没有老师。

Recuerda:
有 = tener / haber, según el contexto.
没有 = no tener / no haber.
TEXT,

            'usage_notes' => <<<'TEXT'
EJEMPLOS EXPLICADOS

1. 我有一本书。
Pinyin: Wǒ yǒu yì běn shū.
Traducción: Tengo un libro.
Explicación: 我 es quien posee; 有 expresa posesión; 一本书 significa un libro. 本 es el clasificador utilizado para libros.

2. 你有兄弟姐妹吗？
Pinyin: Nǐ yǒu xiōngdì jiěmèi ma?
Traducción: ¿Tienes hermanos?
Explicación: 有 expresa posesión y 吗 convierte la oración en pregunta.

3. 我没有钱。
Pinyin: Wǒ méiyǒu qián.
Traducción: No tengo dinero.
Explicación: 没有 niega la posesión.

4. 桌子上有一本书。
Pinyin: Zhuōzi shàng yǒu yì běn shū.
Traducción: Hay un libro sobre la mesa.
Explicación: 桌子上 significa sobre la mesa. La construcción indica la existencia de un objeto en ese lugar.

5. 教室里没有老师。
Pinyin: Jiàoshì lǐ méiyǒu lǎoshī.
Traducción: No hay profesores en el aula.
Explicación: 里 indica el interior de un lugar y 没有 niega la existencia.

OBSERVACIÓN:
La posición de las palabras ayuda a distinguir entre «tener» y «haber». No traduzcas 有 siempre de la misma manera.
TEXT,

            'common_mistakes' => <<<'TEXT'
1. Utilizar 不有 para decir «no tener». La forma habitual es 没有.

2. Confundir 我有一本书 (tengo un libro) con 桌子上有一本书 (hay un libro sobre la mesa).

3. Olvidar el clasificador cuando se expresa una cantidad: 一本书.

4. Colocar el poseedor y el lugar indistintamente. La estructura cambia según se exprese posesión o existencia.

5. Traducir 有 siempre como «tener», aunque el contexto indique «haber».
TEXT,
        ],

        // =====================================================
        // LECCIÓN 3: PREGUNTAS DE SÍ O NO CON 吗
        // =====================================================

        3 => [
            'explanation_es' => <<<'TEXT'
吗 (ma) es una partícula interrogativa que se coloca al final de una oración para convertirla en una pregunta de sí o no.

La estructura afirmativa se conserva. Generalmente no es necesario invertir el orden del sujeto y el predicado, como ocurre en algunas preguntas del español.

Ejemplo:
你是学生。— Eres estudiante.
你是学生吗？— ¿Eres estudiante?

La respuesta puede ser afirmativa o negativa. En chino es frecuente responder utilizando el verbo o la expresión principal de la pregunta.

吗 no se utiliza normalmente cuando la oración ya contiene una palabra interrogativa como 谁 (quién), 什么 (qué) o 哪儿 (dónde). Esas palabras ya introducen una pregunta específica.
TEXT,

            'structure' => <<<'TEXT'
PREGUNTA DE SÍ O NO:
Oración afirmativa + 吗？

Ejemplos:
你是学生吗？
你喜欢茶吗？
他有书吗？

RESPUESTAS POSIBLES:

Afirmativa:
是。/ 是的。
有。
喜欢。

Negativa:
不是。
没有。
不喜欢。

La respuesta debe corresponder al significado de la pregunta.
TEXT,

            'usage_notes' => <<<'TEXT'
EJEMPLOS EXPLICADOS

1. 你是学生吗？
Pinyin: Nǐ shì xuésheng ma?
Traducción: ¿Eres estudiante?
Explicación: La oración 你是学生 se convierte en pregunta al añadir 吗 al final.

2. 你喜欢中国菜吗？
Pinyin: Nǐ xǐhuan Zhōngguó cài ma?
Traducción: ¿Te gusta la comida china?
Explicación: 吗 aparece después de la oración completa.

3. 他有妹妹吗？
Pinyin: Tā yǒu mèimei ma?
Traducción: ¿Él tiene una hermana menor?
Explicación: La pregunta conserva la estructura sujeto + 有 + objeto.

4. 你去学校吗？
Pinyin: Nǐ qù xuéxiào ma?
Traducción: ¿Vas a la escuela?
Explicación: No se cambia el orden de las palabras.

5. RESPUESTAS:

你是老师吗？
Nǐ shì lǎoshī ma?
¿Eres profesor?

是，我是老师。
Shì, wǒ shì lǎoshī.
Sí, soy profesor.

不，我不是老师。
Bù, wǒ bú shì lǎoshī.
No, no soy profesor.

OBSERVACIÓN:
吗 es una partícula neutra y se pronuncia ma, sin uno de los cuatro tonos.
TEXT,

            'common_mistakes' => <<<'TEXT'
1. Colocar 吗 al principio de la pregunta. En esta construcción se coloca al final.

2. Cambiar innecesariamente el orden de la oración para formular una pregunta.

3. Añadir 吗 a preguntas que ya contienen palabras interrogativas como 什么 o 谁.

4. Confundir 吗 con 呢. Son partículas diferentes y sus usos no son intercambiables en todas las situaciones.

5. Olvidar que 吗 se pronuncia con tono neutro.
TEXT,
        ],

        // =====================================================
        // LECCIÓN 4: PALABRAS INTERROGATIVAS BÁSICAS
        // =====================================================

        4 => [
            'explanation_es' => <<<'TEXT'
En mandarín, las palabras interrogativas suelen ocupar el mismo lugar que ocuparía la información que se desea conocer en una oración afirmativa. No es necesario trasladarlas automáticamente al principio, como suele hacerse en español.

Las palabras interrogativas del temario HSK 1 abarcan distintas funciones:

• 谁 (shéi): quién.
• 什么 (shénme): qué.
• 哪 (nǎ): cuál.
• 哪儿 (nǎr) y 哪里 (nǎlǐ): dónde.
• 哪些 (nǎxiē): cuáles.
• 几 (jǐ): cuántos, generalmente en preguntas sobre cantidades pequeñas o determinadas expresiones.
• 多少 (duōshao): cuántos o cuánto.
• 多 (duō): cuánto, qué tan o cuán, según la construcción.
• 怎么 (zěnme): cómo.
• 怎么样 (zěnmeyàng): cómo, qué tal o de qué manera.

La elección depende de la información que se desea preguntar. Algunas palabras aparecen junto a un sustantivo o dentro de una estructura concreta.
TEXT,

            'structure' => <<<'TEXT'
¿QUIÉN?
Sujeto + 是 + 谁？
你是谁？

¿QUÉ?
Sujeto + verbo + 什么？
你吃什么？

¿CUÁL?
哪 + clasificador + sustantivo
你是哪国人？

¿DÓNDE?
Sujeto + verbo + 哪儿 / 哪里？
你去哪儿？

¿CUÁLES?
哪些 + sustantivo
你喜欢哪些书？

¿CUÁNTOS?
几 + clasificador + sustantivo
你有几个苹果？

¿CUÁNTO?
Sujeto + verbo + 多少 + sustantivo
这个多少钱？

¿CÓMO?
Sujeto + 怎么 + verbo？
你怎么去？

¿QUÉ TAL?
Sujeto + 怎么样？
今天怎么样？
TEXT,

            'usage_notes' => <<<'TEXT'
EJEMPLOS EXPLICADOS

1. 你是谁？
Pinyin: Nǐ shì shéi?
Traducción: ¿Quién eres?
Explicación: 谁 ocupa el lugar de la identidad que se pregunta.

2. 你叫什么名字？
Pinyin: Nǐ jiào shénme míngzi?
Traducción: ¿Cómo te llamas?
Explicación: 什么 pregunta por el nombre y aparece antes de 名字.

3. 你去哪儿？
Pinyin: Nǐ qù nǎr?
Traducción: ¿Adónde vas?
Explicación: 哪儿 expresa el destino o lugar preguntado.

4. 你有几个苹果？
Pinyin: Nǐ yǒu jǐ ge píngguǒ?
Traducción: ¿Cuántas manzanas tienes?
Explicación: 几 aparece delante del clasificador 个 y del sustantivo.

5. 你有多少本书？
Pinyin: Nǐ yǒu duōshao běn shū?
Traducción: ¿Cuántos libros tienes?
Explicación: 多少 pregunta por una cantidad.

6. 你怎么去学校？
Pinyin: Nǐ zěnme qù xuéxiào?
Traducción: ¿Cómo vas a la escuela?
Explicación: 怎么 pregunta por la manera o el medio.

7. 你觉得怎么样？
Pinyin: Nǐ juéde zěnmeyàng?
Traducción: ¿Qué te parece?
Explicación: 怎么样 pregunta por una valoración o estado.

8. 你是哪国人？
Pinyin: Nǐ shì nǎ guó rén?
Traducción: ¿De qué país eres?
Explicación: 哪 aparece delante de 国人 para preguntar por el país.

DIFERENCIA ENTRE 几 Y 多少:
几 suele utilizarse en preguntas sobre cantidades pequeñas o dentro de construcciones que esperan una cantidad relativamente limitada. 多少 es más general y puede preguntar por cantidades mayores o desconocidas. No es una regla absoluta para todas las expresiones.
TEXT,

            'common_mistakes' => <<<'TEXT'
1. Mover siempre la palabra interrogativa al comienzo de la oración. En mandarín normalmente permanece en la posición de la información desconocida.

2. Añadir 吗 a una pregunta específica: 你是谁？ ya es una pregunta completa.

3. Confundir 哪 (cuál) con 那 (ese/aquel). Sus pronunciaciones y tonos son diferentes: nǎ y nà.

4. Olvidar el clasificador en expresiones como 几个人 o 几本书.

5. Utilizar 几 y 多少 como si fueran siempre intercambiables.

6. Confundir 怎么, que pregunta por la manera, con 怎么样, que suele preguntar por el estado, la valoración o cómo es algo.
TEXT,
        ],

        // =====================================================
        // LECCIÓN 5: NEGACIÓN CON 不 Y 没
        // =====================================================

        5 => [
            'explanation_es' => <<<'TEXT'
不 (bù) y 没 (méi) son dos formas fundamentales de negación en mandarín. Ambas expresan una idea negativa, pero se utilizan en contextos diferentes.

不 se utiliza habitualmente para negar hábitos, preferencias, opiniones, características, intenciones o acciones que no se realizan. También aparece en expresiones negativas con verbos modales y en la negación de 是 mediante 不是.

没 se utiliza especialmente para negar la realización de una acción o la existencia y posesión expresadas con 有. 没有 puede significar «no tener», «no haber» o «no haber realizado», según el contexto.

不要 (bú yào) se utiliza para expresar «no querer» o, en contextos de petición u orden, «no hagas».

No basta con traducir la frase española para elegir entre 不 y 没. Hay que observar qué se está negando y el significado de la oración.
TEXT,

            'structure' => <<<'TEXT'
NEGACIÓN GENERAL:
Sujeto + 不 + predicado.

NEGACIÓN DE 是:
Sujeto + 不是 + expresión nominal.

NEGACIÓN DE POSESIÓN:
Sujeto + 没有 + objeto.

NEGACIÓN DE UNA ACCIÓN NO REALIZADA:
Sujeto + 没 + verbo.

PETICIÓN U ORDEN NEGATIVA:
不要 + verbo.

Ejemplos:
我不喝茶。
我不是老师。
我没有钱。
我没去学校。
不要说话！

La elección entre 不 y 没 depende del sentido de la oración.
TEXT,

            'usage_notes' => <<<'TEXT'
EJEMPLOS EXPLICADOS

1. 我不喝茶。
Pinyin: Wǒ bù hē chá.
Traducción: No bebo té.
Explicación: 不 niega una preferencia, hábito o decisión general.

2. 我不是老师。
Pinyin: Wǒ bú shì lǎoshī.
Traducción: No soy profesor.
Explicación: 不是 es la forma negativa de 是. 不 cambia su pronunciación a bú delante de 是, que lleva cuarto tono.

3. 我没有钱。
Pinyin: Wǒ méiyǒu qián.
Traducción: No tengo dinero.
Explicación: 没有 niega la posesión expresada por 有.

4. 我昨天没去学校。
Pinyin: Wǒ zuótiān méi qù xuéxiào.
Traducción: Ayer no fui a la escuela.
Explicación: 没 niega que la acción de ir se haya realizado.

5. 我不想吃饭。
Pinyin: Wǒ bù xiǎng chīfàn.
Traducción: No quiero comer.
Explicación: 不 niega el verbo modal 想.

6. 不要说话！
Pinyin: Bú yào shuōhuà!
Traducción: ¡No hables!
Explicación: 不要 expresa una prohibición o petición negativa.

OBSERVACIÓN SOBRE LA PRONUNCIACIÓN:
不 se pronuncia normalmente bù, pero cambia a bú delante de una sílaba de cuarto tono en el habla habitual. Por eso se escribe bú shì en 不是.
TEXT,

            'common_mistakes' => <<<'TEXT'
1. Utilizar 不有 para expresar «no tener». La forma habitual es 没有.

2. Utilizar 没 para negar cualquier hábito o preferencia. Para muchas negaciones generales se utiliza 不.

3. Pensar que 没 y 没有 siempre tienen exactamente la misma distribución. 没 puede preceder directamente a determinados verbos; 没有 también funciona como expresión negativa de 有.

4. Olvidar que 不是 se utiliza para negar 是.

5. Confundir 不想 (no querer) con 不要 (no querer o no hagas, según el contexto).

6. Pronunciar siempre 不 como bù sin tener en cuenta el cambio de tono ante una sílaba de cuarto tono.
TEXT,
        ],
    ];

    foreach ($lessons as $number => $content) {

        $lesson = GrammarPoint::query()
            ->where('syllabus_version', 'HSK3.0-2025')
            ->where('source_level', 1)
            ->where('syllabus_number', $number)
            ->firstOrFail();

        // Actualiza únicamente el contenido didáctico.
        // No modifica el título, slug ni número de temario.
        $lesson->update($content);

        echo "Lección {$number} actualizada: {$lesson->title}" . PHP_EOL;
    }

    echo PHP_EOL . "Las cinco lecciones se actualizaron correctamente." . PHP_EOL;
});
