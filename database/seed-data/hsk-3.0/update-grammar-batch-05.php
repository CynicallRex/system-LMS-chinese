
<?php

use App\Models\GrammarPoint;
use Illuminate\Support\Facades\DB;

$lessons = [

    21 => [
        'explanation_es' => <<<'TEXT'
En chino, algunos elementos se colocan delante o detrás de una palabra para modificar su significado o formar expresiones relacionadas. Se estudian como prefijos (前缀, qiánzhuì) y sufijos (后缀, hòuzhuì).

Entre los elementos básicos del temario se encuentran 小 (xiǎo) y 第 (dì), que aparecen delante de una palabra o número, así como 们 (men) y 边 (biān), que se colocan después de determinados elementos.

小 significa literalmente «pequeño» y puede formar parte de nombres, apelativos y expresiones. 第 se coloca antes de un número para formar ordinales, como 第一 (primero) y 第二 (segundo).

El sufijo 们 se utiliza principalmente para formar plurales de pronombres personales y determinados sustantivos referidos a personas. Por su parte, 边 aparece en expresiones de ubicación como 旁边 (al lado), 左边 (lado izquierdo) y 右边 (lado derecho).
TEXT,
        'structure' => <<<'TEXT'
1. 小 como elemento inicial:

小 + nombre o expresión.

小明
Xiǎomíng
Xiaoming (nombre propio).

小朋友
Xiǎo péngyou
Niño pequeño.

2. 第 para formar ordinales:

第 + número.

第一
Dì yī
Primero.

第二个
Dì èr ge
El segundo.

3. 们 como sufijo plural:

Pronombre o sustantivo referido a personas + 们.

我们
Wǒmen
Nosotros.

你们
Nǐmen
Vosotros / ustedes.

学生们
Xuéshengmen
Los estudiantes.

4. 边 en expresiones locativas:

Referencia + expresión de posición.

左边
Zuǒbian
Lado izquierdo.

右边
Yòubian
Lado derecho.

旁边
Pángbiān
Al lado.
TEXT,
        'usage_notes' => <<<'TEXT'
1. 小 puede aparecer en nombres propios, apelativos y expresiones como 小朋友.
2. 第 siempre precede al número al formar un ordinal.
3. 们 se utiliza habitualmente con pronombres personales: 我们、你们 y 他们.
4. 们 no debe añadirse automáticamente a cualquier sustantivo para expresar plural.
5. Los pronombres personales que ya contienen 们 no necesitan otro marcador de plural.
6. 边 forma parte de expresiones de posición y suele combinarse con una referencia espacial.
7. 左边、右边 y 旁边 permiten indicar posiciones relativas.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Colocar 第 después del número en lugar de antes.
2. Añadir 们 a sustantivos que no se refieren a personas o utilizarlo innecesariamente con cantidades concretas.
3. Escribir 我们们 o 你们们 duplicando el marcador plural.
4. Confundir 小 como elemento de una expresión con su uso como adjetivo independiente.
5. Interpretar 边 siempre como una palabra independiente, ignorando que forma parte de expresiones locativas.
TEXT,
    ],

    22 => [
        'explanation_es' => <<<'TEXT'
Los pronombres personales permiten identificar a las personas que participan en una conversación o de las que se habla. En chino, los principales son 我 (yo), 你 (tú), 他 (él), 她 (ella) y 它 (ello, para animales u objetos).

Para expresar el plural se añade normalmente 们: 我们 (nosotros), 你们 (vosotros o ustedes) y 他们 (ellos). El carácter 他 se utiliza para el masculino, 她 para el femenino y 它 para animales u objetos cuando corresponde distinguirlos por escrito.

Los pronombres demostrativos señalan personas, animales, objetos o situaciones. Los más importantes son 这 (zhè, este/esta/esto) y 那 (nà, ese/esa/eso o aquel/aquella/aquello).

Estas formas suelen acompañarse de clasificadores cuando preceden a un sustantivo: 这个人 (esta persona), 那本书 (ese libro). También pueden combinarse con expresiones de lugar como 这里 y 那里.
TEXT,
        'structure' => <<<'TEXT'
1. Pronombres personales:

我 — Wǒ — Yo.
你 — Nǐ — Tú.
他 — Tā — Él.
她 — Tā — Ella.
它 — Tā — Ello.
我们 — Wǒmen — Nosotros.
你们 — Nǐmen — Vosotros / ustedes.
他们 — Tāmen — Ellos.

2. Pronombres demostrativos:

这 + clasificador + sustantivo.

这个人
Zhè ge rén
Esta persona.

那 + clasificador + sustantivo.

那本书
Nà běn shū
Ese / aquel libro.

3. Demostrativos usados de forma independiente:

这是我的。
Zhè shì wǒ de.
Esto es mío.

那不是我的。
Nà bú shì wǒ de.
Eso no es mío.

4. Expresiones demostrativas de lugar:

这里 — Zhèlǐ — Aquí.
那里 — Nàlǐ — Allí.
这儿 — Zhèr — Aquí.
那儿 — Nàr — Allí.
TEXT,
        'usage_notes' => <<<'TEXT'
1. 我、你 y 他/她/它 identifican a los participantes o referentes de una oración.
2. 他、她 y 它 tienen la misma pronunciación, tā, pero se diferencian en la escritura.
3. 们 permite formar el plural de los pronombres personales.
4. 这 y 那 suelen ir acompañados de un clasificador cuando modifican directamente a un sustantivo.
5. 这个 y 那个 pueden utilizarse sin repetir el sustantivo cuando el contexto permite identificarlo.
6. 这里、那里、这儿 y 那儿 expresan ubicación.
7. El contexto determina si 这 y 那 se traducen como este, ese o aquel.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Confundir 他、她 y 它 por tener la misma pronunciación.
2. Olvidar el clasificador en expresiones como 这个人 o 那本书.
3. Añadir 们 a un pronombre que ya está en plural.
4. Confundir 这里 y 那里 con 这个 y 那个: unas expresiones indican lugar y las otras señalan entidades.
5. Traducir siempre 这 como «este» y 那 como «ese» sin considerar el contexto.
TEXT,
    ],

    23 => [
        'explanation_es' => <<<'TEXT'
Los números y las expresiones de cantidad permiten contar personas, objetos, animales y expresar medidas o cantidades aproximadas.

Los números cardinales básicos se forman mediante caracteres como 一 (yī), 二 (èr), 三 (sān), 四 (sì), 五 (wǔ), 六 (liù), 七 (qī), 八 (bā), 九 (jiǔ) y 十 (shí).

En chino, para contar objetos normalmente se utiliza la estructura número + clasificador + sustantivo. El clasificador depende de la clase de elemento que se cuenta. Por ejemplo, 个 es un clasificador general, 本 se utiliza con libros y 张 con objetos planos.

También es importante distinguir 二 y 两. 二 se emplea en la formación de números y en determinados contextos numéricos, mientras que 两 aparece habitualmente delante de clasificadores y unidades de medida para expresar dos unidades.
TEXT,
        'structure' => <<<'TEXT'
1. Números básicos:

一 — Yī — Uno.
二 — Èr — Dos.
三 — Sān — Tres.
四 — Sì — Cuatro.
五 — Wǔ — Cinco.
六 — Liù — Seis.
七 — Qī — Siete.
八 — Bā — Ocho.
九 — Jiǔ — Nueve.
十 — Shí — Diez.

2. Número + clasificador + sustantivo:

一个人
Yí ge rén
Una persona.

两本书
Liǎng běn shū
Dos libros.

三张纸
Sān zhāng zhǐ
Tres hojas de papel.

3. Preguntar por cantidades:

几 + clasificador + sustantivo.

几个人？
Jǐ ge rén?
¿Cuántas personas?

多少 + sustantivo.

多少钱？
Duōshao qián?
¿Cuánto dinero?

4. Expresar dos unidades:

两个人
Liǎng ge rén
Dos personas.

二十
Èrshí
Veinte.
TEXT,
        'usage_notes' => <<<'TEXT'
1. Los números cardinales expresan cantidades concretas.
2. La estructura habitual para contar objetos es número + clasificador + sustantivo.
3. 个 es un clasificador general muy frecuente, pero no sustituye siempre a los clasificadores específicos.
4. 本 se utiliza con libros y 张 con objetos planos, como hojas de papel.
5. 两 se utiliza habitualmente delante de clasificadores y unidades de medida.
6. 二 aparece en la formación de números como 二十 y en otros contextos numéricos.
7. 几 suele preguntar por cantidades pequeñas o esperadas, mientras que 多少 permite preguntar por cantidades sin esa misma restricción.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Omitir el clasificador en expresiones como 三个人.
2. Utilizar 二 en situaciones donde lo habitual es 两, como 两个人.
3. Confundir 几 y 多少 sin considerar el tipo de cantidad que se pregunta.
4. Utilizar 个 con todos los sustantivos sin aprender los clasificadores específicos.
5. Confundir los números cardinales con los ordinales formados mediante 第.
TEXT,
    ],

    24 => [
        'explanation_es' => <<<'TEXT'
Los adverbios de grado expresan la intensidad de una cualidad, estado o acción. Permiten indicar si algo ocurre con mucha intensidad, si supera lo esperado o si presenta una característica en un grado determinado.

En el chino básico destacan 非常 (fēicháng), 很 (hěn), 太 (tài), 真 (zhēn) y 有一点儿 (yǒu yìdiǎnr).

非常 expresa un grado elevado y suele traducirse como «muy» o «extremadamente». 很 también significa «muy», aunque en las oraciones con adjetivos puede funcionar como un elemento que conecta el sujeto con la cualidad sin que necesariamente exista una intensidad fuerte.

太 expresa un grado excesivo o muy elevado y aparece frecuentemente en la estructura 太……了. 真 transmite una valoración o impresión enfática, mientras que 有一点儿 suele indicar un grado pequeño, a menudo con una connotación de inconveniencia o insatisfacción.
TEXT,
        'structure' => <<<'TEXT'
1. 很:

Sujeto + 很 + adjetivo.

她很漂亮。
Tā hěn piàoliang.
Ella es muy bonita.

2. 非常:

Sujeto + 非常 + adjetivo.

今天非常热。
Jīntiān fēicháng rè.
Hoy hace muchísimo calor.

3. 太……了:

Sujeto + 太 + adjetivo + 了.

这个菜太贵了。
Zhège cài tài guì le.
Este plato es demasiado caro.

4. 真:

Sujeto + 真 + adjetivo.

你真好！
Nǐ zhēn hǎo!
¡Qué bueno eres!

5. 有一点儿:

Sujeto + 有一点儿 + adjetivo.

今天有一点儿冷。
Jīntiān yǒu yìdiǎnr lěng.
Hoy hace un poco de frío.
TEXT,
        'usage_notes' => <<<'TEXT'
1. 很 es muy frecuente delante de adjetivos y no siempre debe interpretarse como una intensidad elevada.
2. 非常 expresa un grado más intenso que el uso neutro de 很.
3. 太……了 suele expresar exceso, sorpresa o una valoración intensa.
4. 真 transmite una impresión o valoración enfática.
5. 有一点儿 indica un grado reducido y aparece con frecuencia en comentarios sobre circunstancias poco favorables.
6. Los adverbios de grado se colocan normalmente antes del adjetivo o expresión que modifican.
7. La traducción exacta depende del contexto y de la intención del hablante.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Colocar 很 después del adjetivo en lugar de antes.
2. Olvidar 了 en la estructura frecuente 太……了.
3. Interpretar siempre 很 como «muy» con intensidad fuerte.
4. Confundir 有一点儿 con 一点儿 en construcciones donde cumplen funciones diferentes.
5. Utilizar 太 sin considerar que puede expresar exceso o una valoración enfática.
6. Traducir 非常、真 y 很 como si fueran completamente intercambiables.
TEXT,
    ],

    25 => [
        'explanation_es' => <<<'TEXT'
Los adverbios de alcance, tiempo y frecuencia modifican el predicado y permiten expresar cómo se distribuye una acción, cuándo sucede o con qué frecuencia se realiza.

都 (dōu) expresa totalidad y se refiere al conjunto indicado por el sujeto o por otros elementos de la oración. 也 (yě) significa «también» y añade información sobre otra persona o situación.

在 (zài) y 正在 (zhèngzài) pueden señalar que una acción está desarrollándose en el momento indicado. 再 (zài) expresa repetición o una acción posterior, mientras que 还 (hái) puede significar «todavía», «aún» o «también», según el contexto.

不 (bù) niega normalmente acciones, hábitos, intenciones o situaciones no realizadas, mientras que 没有 (méiyǒu) niega posesión o acciones que no han ocurrido. 不要 (bú yào) se utiliza frecuentemente para expresar una prohibición o indicar que alguien no debe hacer algo.
TEXT,
        'structure' => <<<'TEXT'
1. 都 — totalidad:

Sujeto plural + 都 + predicado.

我们都是学生。
Wǒmen dōu shì xuésheng.
Todos somos estudiantes.

2. 也 — también:

Sujeto + 也 + verbo o predicado.

我也喜欢中文。
Wǒ yě xǐhuan Zhōngwén.
A mí también me gusta el chino.

3. 在 / 正在 — acción en curso:

Sujeto + 在 / 正在 + verbo + complemento.

我正在学习。
Wǒ zhèngzài xuéxí.
Estoy estudiando.

4. 再 — repetición o acción posterior:

再 + verbo.

请再说一次。
Qǐng zài shuō yí cì.
Por favor, dilo otra vez.

5. 还 — todavía / aún:

Sujeto + 还 + predicado.

他还在学校。
Tā hái zài xuéxiào.
Él todavía está en la escuela.

6. 不 — negación:

Sujeto + 不 + verbo o adjetivo.

我不喝咖啡。
Wǒ bù hē kāfēi.
No bebo café.

7. 没有 — negación de posesión o acción no realizada:

Sujeto + 没有 + verbo o sustantivo.

我没有钱。
Wǒ méiyǒu qián.
No tengo dinero.

8. 不要 — prohibición:

不要 + verbo.

不要说话。
Bú yào shuōhuà.
No hables.
TEXT,
        'usage_notes' => <<<'TEXT'
1. 都 expresa totalidad y suele aparecer antes del verbo o predicado.
2. 也 añade una información equivalente a «también» y normalmente precede al verbo o predicado.
3. 在 y 正在 expresan acciones en curso; 正在 enfatiza que la acción está desarrollándose.
4. 再 suele referirse a una acción futura, repetida o que se realizará después.
5. 还 puede expresar continuidad temporal, como en 还在学校, o información adicional según el contexto.
6. 不 se utiliza habitualmente para negar hábitos, intenciones y situaciones no realizadas.
7. 没有 expresa ausencia o niega la realización de una acción.
8. 不要 puede funcionar como una instrucción negativa o prohibición.
9. La posición del adverbio es importante: normalmente se coloca antes del verbo o predicado que modifica.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Colocar 都 o 也 después del verbo en las estructuras básicas.
2. Confundir 在 y 正在 con 再: los dos primeros pueden indicar una acción en curso, mientras que 再 expresa repetición o posterioridad.
3. Confundir 还 con 再: 还 suele indicar continuidad y 再 una acción posterior o repetida.
4. Utilizar 不 para negar una acción pasada que no ocurrió, cuando corresponde 没有.
5. Utilizar 没有 para negar indiscriminadamente hábitos o intenciones.
6. Confundir 不要, que puede expresar prohibición, con 不, que niega una acción o estado.
7. Olvidar que 都 necesita un conjunto o referente al que se aplica la totalidad.
TEXT,
    ],

];

DB::transaction(function () use ($lessons) {
    foreach ($lessons as $number => $content) {
        $grammarPoint = GrammarPoint::query()
            ->where('syllabus_version', 'HSK3.0-2025')
            ->where('source_level', 1)
            ->where('syllabus_number', $number)
            ->firstOrFail();

        $grammarPoint->update($content);
    }
});

foreach ($lessons as $number => $content) {
    $grammarPoint = GrammarPoint::query()
        ->where('syllabus_version', 'HSK3.0-2025')
        ->where('source_level', 1)
        ->where('syllabus_number', $number)
        ->firstOrFail();

    echo "Lección {$number} actualizada: {$grammarPoint->title}" . PHP_EOL;
}

echo PHP_EOL . "Las cinco lecciones del bloque 5 se actualizaron correctamente." . PHP_EOL;
