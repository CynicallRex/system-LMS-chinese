
<?php

use App\Models\GrammarPoint;
use Illuminate\Support\Facades\DB;

$lessons = [

    6 => [
        'explanation_es' => <<<'TEXT'
# Acciones en curso con 在 y 正在

En chino, 在 (zài) y 正在 (zhèngzài) permiten expresar que una acción está desarrollándose en el momento al que se refiere el hablante. Se colocan normalmente antes del verbo y funcionan como marcadores de una acción en curso.

La estructura básica es:

**Sujeto + 在 / 正在 + verbo + complemento.**

Por ejemplo:

- 我在学习中文。— Estoy estudiando chino.
- 他在看书。— Él está leyendo.
- 妈妈正在做饭。— Mamá está cocinando.
- 他们正在看电影。— Ellos están viendo una película.

在 y 正在 comparten esta función. 正在 suele destacar con mayor claridad que la acción está ocurriendo justo en ese momento. En muchos contextos pueden utilizarse de manera semejante.

También se puede añadir 呢 al final de una oración para reforzar la idea de que la acción continúa:

- 我在吃饭呢。— Estoy comiendo.
- 他正在睡觉呢。— Él está durmiendo.

Para preguntar qué está haciendo alguien, se puede utilizar la misma estructura con 什么:

- 你在做什么？— ¿Qué estás haciendo?
- 他正在看什么？— ¿Qué está viendo él?

La negación de una acción en curso suele construirse con 没有 (méiyǒu) antes del verbo:

- 我没有在看电视。— No estoy viendo la televisión.
- 他没有在学习。— Él no está estudiando.

Es importante distinguir entre describir una acción que está ocurriendo y expresar una acción habitual. 在 y 正在 señalan el desarrollo de la acción, no simplemente que alguien realiza esa actividad en general.
TEXT,
        'structure' => <<<'TEXT'
**Acción en curso:**

Sujeto + 在 + verbo + complemento.

Sujeto + 正在 + verbo + complemento.

**Con 呢:**

Sujeto + 在 / 正在 + verbo + 呢。

**Pregunta:**

Sujeto + 在 / 正在 + 做什么？

**Negación:**

Sujeto + 没有 + 在 + verbo + complemento.

**Ejemplos:**

我在学习中文。
他正在做饭。
你在做什么？
TEXT,
        'usage_notes' => <<<'TEXT'
- 在 se pronuncia zài y 正在 se pronuncia zhèngzài.
- Ambos marcadores aparecen antes del verbo.
- 正在 suele enfatizar que la acción está ocurriendo en ese preciso momento.
- 呢 puede añadirse al final para dar énfasis a la continuidad de la acción.
- Para preguntar qué hace alguien, se utiliza 做什么 dentro de la estructura.
- La negación de una acción en curso puede expresarse con 没有在.
- No confundas una acción en desarrollo con una actividad habitual.
TEXT,
        'common_mistakes' => <<<'TEXT'
**Error: colocar 在 después del verbo.**

Incorrecto: 我学习在中文。
Correcto: 我在学习中文。

**Error: confundir el marcador con el verbo principal.**

在 aparece antes del verbo que expresa la acción.

**Error: interpretar 正在 como una referencia exclusiva al presente gramatical.**

El contexto determina el momento de la acción; 正在 destaca su desarrollo.

**Error: utilizar 不 como negación automática de cualquier acción en curso.**

Para negar que una acción se está desarrollando, una estructura habitual es 没有在 + verbo.
TEXT,
    ],

    7 => [
        'explanation_es' => <<<'TEXT'
# La partícula 了 en oraciones básicas

La partícula 了 (le) es uno de los elementos gramaticales más importantes del chino. En las estructuras básicas permite indicar que una acción se ha realizado o que se ha producido un cambio de situación.

Una de sus posiciones más habituales es inmediatamente después del verbo:

**Sujeto + verbo + 了 + complemento.**

Por ejemplo:

- 我吃了。— Ya comí.
- 他买了书。— Él compró un libro.
- 我看了电影。— Vi una película.
- 她去了学校。— Ella fue a la escuela.

Cuando se expresa una cantidad u objeto concreto, 了 aparece después del verbo y antes del complemento:

- 我买了一本书。— Compré un libro.
- 他喝了一杯水。— Él bebió un vaso de agua.

La partícula también puede aparecer al final de una oración para señalar una nueva situación o un cambio:

- 下雨了。— Ha empezado a llover.
- 天黑了。— Ya oscureció.
- 我饿了。— Ahora tengo hambre.

Es importante no traducir 了 siempre como un pasado. Su función no equivale directamente a los tiempos verbales del español. El contexto y la estructura permiten comprender si se habla de una acción realizada o de un cambio de estado.

Para negar una acción realizada se utiliza normalmente 没 (méi) o 没有 (méiyǒu), y se omite 了:

- 我没吃饭。— No comí.
- 他没有买书。— Él no compró el libro.

La estructura con 了 se ampliará en otra lección para estudiar sus diferentes funciones con mayor profundidad.
TEXT,
        'structure' => <<<'TEXT'
**Acción realizada:**

Sujeto + verbo + 了。

**Acción con objeto:**

Sujeto + verbo + 了 + objeto.

**Acción con cantidad:**

Sujeto + verbo + 了 + clasificador + sustantivo.

**Cambio de situación:**

Sujeto / circunstancia + 了.

**Negación de una acción realizada:**

Sujeto + 没(有) + verbo + objeto.

**Ejemplos:**

我吃了。
我买了一本书。
下雨了。
我没吃饭。
TEXT,
        'usage_notes' => <<<'TEXT'
- 了 se pronuncia le en tono neutro.
- En una estructura básica de acción realizada, aparece después del verbo.
- Cuando hay un objeto, puede aparecer entre el verbo y el objeto.
- En expresiones de cantidad, puede aparecer antes del clasificador.
- Al final de una oración puede indicar un cambio de situación.
- Para negar una acción realizada se utiliza normalmente 没 o 没有 y se omite 了.
- No traduzcas automáticamente 了 como un marcador de pasado: interpreta su función según la oración.
TEXT,
        'common_mistakes' => <<<'TEXT'
**Error: colocar 了 antes del verbo.**

Incorrecto: 我了吃饭。
Correcto: 我吃了饭。

**Error: conservar 了 al negar una acción realizada con 没.**

Incorrecto: 我没吃了饭。
Correcto: 我没吃饭。

**Error: pensar que 了 siempre significa pasado.**

También puede expresar un cambio de situación, como en 下雨了.

**Error: confundir las dos posiciones de 了.**

La posición después del verbo y la posición al final de la oración pueden cumplir funciones diferentes.
TEXT,
    ],

    8 => [
        'explanation_es' => <<<'TEXT'
# Verbos modales: 会、能、想、要 y 可以

Los verbos modales se colocan antes del verbo principal y permiten expresar capacidad, posibilidad, intención, deseo, necesidad o permiso.

La estructura general es:

**Sujeto + verbo modal + verbo principal + complemento.**

## 会 (huì): saber hacer algo o posibilidad

会 puede expresar una habilidad aprendida o una posibilidad relacionada con lo que puede suceder.

- 我会说中文。— Sé hablar chino.
- 他会开车。— Él sabe conducir.
- 明天会下雨。— Mañana puede llover.

En el primer uso, 会 indica una habilidad adquirida.

## 能 (néng): capacidad o posibilidad

能 expresa que alguien tiene la capacidad o las condiciones para realizar una acción.

- 我能去。— Puedo ir.
- 他今天不能来。— Él no puede venir hoy.
- 你能帮我吗？— ¿Puedes ayudarme?

## 想 (xiǎng): deseo o intención

想 expresa querer o tener intención de hacer algo.

- 我想喝水。— Quiero beber agua.
- 我想学习中文。— Quiero estudiar chino.
- 你想去哪儿？— ¿Adónde quieres ir?

## 要 (yào): querer, necesitar o tener intención

要 puede expresar una intención más firme, una necesidad o algo que se quiere obtener.

- 我要一杯茶。— Quiero un té.
- 我要去学校。— Voy a ir a la escuela.
- 我要学习。— Necesito / quiero estudiar.

El significado concreto depende del contexto.

## 可以 (kěyǐ): permiso o posibilidad

可以 se utiliza especialmente para expresar que algo está permitido o que se puede hacer.

- 我可以进来吗？— ¿Puedo entrar?
- 你可以坐这里。— Puedes sentarte aquí.
- 这里可以拍照吗？— ¿Se pueden tomar fotografías aquí?

Los modales no se conjugan según la persona. El verbo principal aparece después del modal y conserva su forma básica.

Para negar, 不 suele colocarse antes del modal:

- 我不会说中文。— No sé hablar chino.
- 我不能去。— No puedo ir.
- 我不想吃饭。— No quiero comer.
- 我不要这个。— No quiero esto.
- 这里不可以抽烟。— Aquí no se puede fumar.
TEXT,
        'structure' => <<<'TEXT'
**Estructura general:**

Sujeto + modal + verbo principal + complemento.

**会:**

我会说中文。

**能:**

我今天不能去。

**想:**

我想学习中文。

**要:**

我要一杯茶。

**可以:**

我可以进来吗？

**Negación general:**

Sujeto + 不 + modal + verbo principal.

Ejemplo: 我不想吃饭。
TEXT,
        'usage_notes' => <<<'TEXT'
- 会 puede expresar una habilidad aprendida o una posibilidad.
- 能 expresa capacidad o posibilidad dadas determinadas condiciones.
- 想 expresa deseo o intención.
- 要 expresa voluntad, necesidad o intención más firme; su interpretación depende del contexto.
- 可以 se utiliza para expresar permiso o posibilidad.
- El modal se coloca antes del verbo principal.
- Los verbos modales no cambian según la persona.
- 不 suele colocarse antes del modal para formar la negación.
TEXT,
        'common_mistakes' => <<<'TEXT'
**Error: colocar el modal después del verbo principal.**

Incorrecto: 我说会中文。
Correcto: 我会说中文。

**Error: utilizar todos los modales como si fueran sinónimos.**

会、能、想、要 y 可以 tienen matices diferentes.

**Error: conjugar el verbo principal como en español.**

Después del modal, el verbo principal mantiene su forma básica.

**Error: confundir 想 y 要.**

想 suele expresar deseo o intención; 要 puede expresar una voluntad más firme, necesidad o petición.
TEXT,
    ],

    9 => [
        'explanation_es' => <<<'TEXT'
# Clasificadores y expresiones de cantidad

En chino, los sustantivos suelen necesitar un clasificador cuando aparecen después de un número o de determinadas expresiones de cantidad.

La estructura básica es:

**Número + clasificador + sustantivo.**

El clasificador 个 (gè) es uno de los más frecuentes y se utiliza con muchos sustantivos, especialmente en el nivel inicial.

Por ejemplo:

- 一个人 — una persona.
- 两个学生 — dos estudiantes.
- 三个苹果 — tres manzanas.
- 一个朋友 — un amigo.

No se debe colocar directamente el número delante del sustantivo cuando la construcción exige un clasificador.

## El uso de 二 y 两

二 (èr) se utiliza para expresar el número dos, especialmente al contar, enumerar o formar números.

两 (liǎng) se utiliza habitualmente antes de clasificadores y unidades de medida:

- 两个人 — dos personas.
- 两本书 — dos libros.
- 两个苹果 — dos manzanas。

En estas construcciones se utiliza normalmente 两 en lugar de 二.

## Preguntar cantidades

几 (jǐ) se utiliza para preguntar por cantidades relativamente pequeñas o cuando se espera una cantidad limitada.

- 你有几个苹果？— ¿Cuántas manzanas tienes?
- 你家有几个人？— ¿Cuántas personas hay en tu familia?

多少 (duōshao) permite preguntar por cantidades sin presuponer una cantidad pequeña.

- 你有多少本书？— ¿Cuántos libros tienes?
- 这个多少钱？— ¿Cuánto cuesta esto?

## Algunos clasificadores frecuentes

- 个 (gè): clasificador general.
- 本 (běn): libros y publicaciones encuadernadas.
- 杯 (bēi): vasos o tazas de una bebida.
- 张 (zhāng): objetos planos, como papel.
- 只 (zhī): determinados animales y objetos.

Ejemplos:

- 一本书 — un libro.
- 一杯水 — un vaso de agua.
- 一张纸 — una hoja de papel.
- 一只猫 — un gato.

El clasificador correcto depende del tipo de sustantivo. Por eso conviene aprender cada palabra junto con su clasificador más habitual.
TEXT,
        'structure' => <<<'TEXT'
**Cantidad afirmativa:**

Número + clasificador + sustantivo.

**Cantidad con sujeto:**

Sujeto + 有 + número + clasificador + sustantivo.

**Pregunta con 几:**

Sujeto + 有 + 几 + clasificador + sustantivo？

**Pregunta con 多少:**

Sujeto + 有 + 多少 + clasificador + sustantivo？

**Ejemplos:**

两个人。
我有三本书。
你有几个苹果？
你有多少本书？
TEXT,
        'usage_notes' => <<<'TEXT'
- El clasificador aparece entre el número y el sustantivo.
- 个 es un clasificador general muy frecuente.
- 本 se utiliza con libros; 杯 con vasos o tazas; 张 con objetos planos; 只 con determinados animales y objetos.
- 两 se utiliza habitualmente antes de clasificadores.
- 二 se emplea especialmente al contar, enumerar y formar números.
- 几 suele aparecer en preguntas sobre cantidades pequeñas o limitadas.
- 多少 permite preguntar por cantidades sin esa misma expectativa.
- Aprende los sustantivos junto con sus clasificadores habituales.
TEXT,
        'common_mistakes' => <<<'TEXT'
**Error: omitir el clasificador.**

Incorrecto: 三学生。
Correcto: 三个学生。

**Error: utilizar 二 en una construcción cotidiana con clasificador cuando corresponde 两.**

Menos natural: 二个人。
Natural: 两个人。

**Error: confundir 几 y 多少.**

几 suele emplearse cuando se espera una cantidad pequeña o limitada; 多少 es más general.

**Error: utilizar cualquier clasificador con cualquier sustantivo.**

El clasificador debe corresponder al tipo de objeto o persona.
TEXT,
    ],

    10 => [
        'explanation_es' => <<<'TEXT'
# Expresiones de fecha y hora

El chino utiliza un orden relativamente estable para expresar fechas y horas. En general, las unidades de tiempo se organizan desde la más grande hasta la más pequeña.

## Expresar el año, el mes y el día

Para expresar una fecha se utiliza:

**Año + 年 + mes + 月 + día + 日 / 号.**

- 2026年 — año 2026.
- 三月 — marzo.
- 三月八日 — 8 de marzo.
- 2026年三月八日 — 8 de marzo de 2026.

年 (nián) significa año, 月 (yuè) significa mes y 日 (rì) o 号 (hào) se utilizan para indicar el día del mes. 号 es muy frecuente en el lenguaje cotidiano.

Para preguntar la fecha se puede utilizar:

- 今天几月几号？— ¿Qué fecha es hoy?
- 今天几号？— ¿Qué día del mes es hoy?
- 今年是哪一年？— ¿En qué año estamos?

## Los días de la semana

星期 (xīngqī) se utiliza para expresar los días de la semana:

- 星期一 — lunes.
- 星期二 — martes.
- 星期三 — miércoles.
- 星期四 — jueves.
- 星期五 — viernes.
- 星期六 — sábado.
- 星期日 / 星期天 — domingo.

Para preguntar qué día de la semana es:

今天星期几？— ¿Qué día de la semana es hoy?

## Expresar la hora

La estructura básica para indicar la hora es:

**Número + 点 + minutos + 分.**

- 三点 — las tres en punto.
- 三点十分 — las tres y diez.
- 八点半 — las ocho y media.
- 九点十五分 — las nueve y quince.

点 (diǎn) indica la hora y 分 (fēn) los minutos. 半 (bàn) significa media hora.

Para preguntar la hora:

现在几点？— ¿Qué hora es ahora?

## Partes del día

Se pueden añadir expresiones para indicar el momento del día:

- 上午 — mañana, antes del mediodía.
- 中午 — mediodía.
- 下午 — tarde.
- 晚上 — noche.

Ejemplos:

- 上午八点 — las ocho de la mañana.
- 下午三点 — las tres de la tarde.
- 晚上九点 — las nueve de la noche.

Estas expresiones se colocan antes de la hora.

## Orden de los elementos temporales

Cuando se indica el momento en que ocurre una acción, la expresión temporal suele aparecer antes del verbo:

- 我今天学习中文。— Hoy estudio chino.
- 我明天去学校。— Mañana voy a la escuela.
- 他上午八点上课。— Él tiene clase a las ocho de la mañana.
- 我星期一工作。— Trabajo el lunes.

La fecha y la hora siguen el orden de las unidades mayores a las menores. Es importante respetar ese orden al construir expresiones temporales.
TEXT,
        'structure' => <<<'TEXT'
**Fecha completa:**

Año + 年 + mes + 月 + día + 日 / 号.

**Día de la semana:**

星期 + número.

**Hora:**

Número + 点 + minutos + 分.

**Media hora:**

Número + 点半.

**Parte del día + hora:**

上午 / 中午 / 下午 / 晚上 + hora.

**Expresión temporal en una oración:**

Sujeto + expresión temporal + verbo + complemento.

**Ejemplos:**

2026年三月八日。
星期一。
上午八点。
我明天去学校。
他下午三点上课。
TEXT,
        'usage_notes' => <<<'TEXT'
- 年 indica año, 月 indica mes y 日 / 号 indica día del mes.
- 号 es muy frecuente en el habla cotidiana; 日 es habitual en registros escritos y formales.
- 星期一 a 星期六 corresponden de lunes a sábado; 星期日 o 星期天 indican domingo.
- 点 indica la hora y 分 indica los minutos.
- 半 significa media hora.
- 上午, 中午, 下午 y 晚上 se colocan antes de la hora.
- Las expresiones temporales suelen aparecer antes del verbo.
- El orden de una fecha va del año al mes y después al día.
TEXT,
        'common_mistakes' => <<<'TEXT'
**Error: invertir el orden de la fecha.**

Incorrecto: 三月2026年八日。
Correcto: 2026年三月八日。

**Error: colocar los minutos antes de la hora.**

Incorrecto: 十分三点。
Correcto: 三点十分。

**Error: confundir el día del mes con el día de la semana.**

几号 pregunta por el día del mes; 星期几 pregunta por el día de la semana.

**Error: colocar la parte del día después de la hora.**

Correcto: 下午三点, no 三点下午.

**Error: olvidar el orden temporal de la oración.**

La expresión temporal suele colocarse antes del verbo: 我明天去学校。
TEXT,
    ],

];

DB::transaction(function () use ($lessons) {
    foreach ($lessons as $number => $content) {
        $lesson = GrammarPoint::query()
            ->where('syllabus_version', 'HSK3.0-2025')
            ->where('source_level', 1)
            ->where('syllabus_number', $number)
            ->firstOrFail();

        $lesson->update($content);

        echo "Lección {$number} actualizada: {$lesson->title}" . PHP_EOL;
    }
});

echo PHP_EOL . "Las cinco lecciones del bloque 2 se actualizaron correctamente." . PHP_EOL;
