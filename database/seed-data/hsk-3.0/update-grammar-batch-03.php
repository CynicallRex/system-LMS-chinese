
<?php

use App\Models\GrammarPoint;
use Illuminate\Support\Facades\DB;

$lessons = [

    11 => [
        'explanation_es' => <<<'TEXT'
# Palabras de ubicación y posición

En chino, las palabras 上 (shàng), 下 (xià), 里 (lǐ), 外 (wài), 前 (qián) y 后 (hòu) permiten indicar dónde se encuentra una persona u objeto y describir su posición respecto a otro elemento.

Estas palabras se utilizan frecuentemente después de un sustantivo para formar expresiones de ubicación.

## 上 (shàng): encima, sobre

Indica que algo está encima de otra cosa.

- 桌子上 — encima de la mesa.
- 书在桌子上。— El libro está sobre la mesa.
- 学校上 — esta combinación no se utiliza para expresar que algo está encima de la escuela.

## 下 (xià): debajo, bajo

Indica una posición inferior.

- 桌子下 — debajo de la mesa.
- 猫在桌子下。— El gato está debajo de la mesa.

## 里 (lǐ): dentro, en el interior

Se utiliza para indicar que algo está dentro de un espacio o recipiente.

- 房间里 — dentro de la habitación.
- 我在房间里。— Estoy dentro de la habitación.
- 书包里有一本书。— Hay un libro dentro de la mochila.

## 外 (wài): fuera, en el exterior

Indica una posición exterior.

- 学校外 — fuera de la escuela.
- 他在房间外。— Él está fuera de la habitación.

## 前 (qián): delante, antes

Puede expresar posición espacial o anterioridad temporal.

- 学校前 — delante de la escuela.
- 房子前面有一棵树。— Hay un árbol delante de la casa.

## 后 (hòu): detrás, después

También puede expresar posición espacial o posterioridad temporal.

- 学校后面 — detrás de la escuela.
- 房子后面有一棵树。— Hay un árbol detrás de la casa.

## Construir expresiones de ubicación

Una estructura habitual es:

**Sustantivo + palabra de ubicación.**

Por ejemplo:

- 桌子上 — sobre la mesa.
- 桌子下 — debajo de la mesa.
- 房间里 — dentro de la habitación.
- 学校外 — fuera de la escuela.
- 学校前面 — delante de la escuela.
- 学校后面 — detrás de la escuela.

Para indicar dónde se encuentra algo, se utiliza frecuentemente 在 (zài):

**Sujeto + 在 + lugar.**

- 我在学校里。— Estoy dentro de la escuela.
- 狗在门外。— El perro está fuera de la puerta.
- 书在桌子上。— El libro está sobre la mesa.

Estas expresiones permiten describir lugares y relaciones espaciales de forma sencilla.
TEXT,
        'structure' => <<<'TEXT'
**Expresión de ubicación:**

Sustantivo + 上 / 下 / 里 / 外 / 前 / 后.

**Indicar dónde está algo:**

Sujeto + 在 + lugar.

**Ejemplos:**

书在桌子上。
猫在桌子下。
我在房间里。
他在学校外。
学校前面有一个人。
TEXT,
        'usage_notes' => <<<'TEXT'
- 上 indica una posición superior o encima de algo.
- 下 indica una posición inferior o debajo de algo.
- 里 expresa interior y 外 expresa exterior.
- 前 y 后 indican delante y detrás, respectivamente.
- 前 y 后 también pueden tener significado temporal: antes y después.
- 在 se utiliza para indicar ubicación.
- En expresiones espaciales son frecuentes las formas 上面、下面、里面、外面、前面 y 后面.
- La palabra de ubicación normalmente aparece después del sustantivo que sirve como referencia.
TEXT,
        'common_mistakes' => <<<'TEXT'
**Error: colocar la palabra de ubicación antes del sustantivo de referencia.**

Incorrecto: 上桌子。
Correcto: 桌子上。

**Error: confundir 里 y 外.**

里 significa dentro; 外 significa fuera.

**Error: confundir 上 y 下.**

上 indica arriba o encima; 下 indica abajo o debajo.

**Error: olvidar 在 al expresar la ubicación de un sujeto.**

Estructura habitual: 书在桌子上。

**Error: interpretar 前 y 后 exclusivamente como posiciones espaciales.**

También pueden expresar anterioridad y posterioridad temporal según el contexto.
TEXT,
    ],

    12 => [
        'explanation_es' => <<<'TEXT'
# Clasificación y estructura de las frases

En chino, las palabras se organizan en diferentes categorías gramaticales. Reconocer estas categorías ayuda a comprender cómo se construyen las frases y cuál es la función de cada elemento.

Una oración sencilla puede contener un sujeto, un verbo y un objeto:

**Sujeto + verbo + objeto.**

Por ejemplo:

- 我喝水。— Yo bebo agua.
- 他看书。— Él lee un libro.
- 妈妈做饭。— Mamá cocina.

## Sustantivos 名词 (míngcí)

Los sustantivos nombran personas, animales, objetos, lugares y conceptos.

Ejemplos:

- 人 — persona.
- 学生 — estudiante.
- 书 — libro.
- 学校 — escuela.
- 水 — agua.

Pueden funcionar como sujeto u objeto:

- 学生学习。— El estudiante estudia.
- 我买书。— Compro libros.

## Verbos 动词 (dòngcí)

Los verbos expresan acciones, actividades o situaciones.

Ejemplos:

- 吃 — comer.
- 喝 — beber.
- 看 — mirar, leer.
- 学习 — estudiar.
- 去 — ir.

Normalmente aparecen después del sujeto:

- 我学习中文。— Estudio chino.
- 他喝水。— Él bebe agua.

## Adjetivos 形容词 (xíngróngcí)

Los adjetivos expresan características, cualidades o estados.

Ejemplos:

- 大 — grande.
- 小 — pequeño.
- 好 — bueno.
- 忙 — ocupado.
- 漂亮 — bonito.

En chino, los adjetivos pueden funcionar como predicados sin necesidad de añadir 是:

- 他很忙。— Él está muy ocupado.
- 今天很热。— Hoy hace calor.
- 这个苹果很大。— Esta manzana es grande.

## Pronombres 代词 (dàicí)

Los pronombres sustituyen o señalan personas, objetos y elementos.

Ejemplos:

- 我 — yo.
- 你 — tú.
- 他 — él.
- 这 — esto, este.
- 那 — eso, aquel.
- 谁 — quién.
- 什么 — qué.

Pueden ocupar posiciones de sujeto u objeto:

- 我认识他。— Lo conozco.
- 这是什么？— ¿Qué es esto?

## Clasificadores 量词 (liàngcí)

Los clasificadores acompañan a números o expresiones de cantidad y permiten contar sustantivos.

Ejemplos:

- 一个学生 — un estudiante.
- 一本书 — un libro.
- 两杯水 — dos vasos de agua.

## Adverbios 副词 (fùcí)

Los adverbios modifican verbos, adjetivos u otros elementos de la oración.

Ejemplos:

- 很 — muy.
- 不 — no.
- 也 — también.
- 都 — todos.
- 再 — de nuevo, otra vez.

Por ejemplo:

- 我也学习中文。— Yo también estudio chino.
- 他不喝茶。— Él no bebe té.

## Preposiciones 介词 (jiècí)

Introducen elementos que expresan relaciones como lugar, compañía o destinatario.

Ejemplos:

- 在学校 — en la escuela.
- 和朋友 — con un amigo.
- 对我 — hacia mí, respecto a mí.

## Partículas 助词 (zhùcí)

Son elementos gramaticales que aportan información estructural, aspectual o modal.

Ejemplos:

- 的 — relación posesiva o atributiva.
- 了 — acción realizada o cambio de situación.
- 吗 — pregunta de sí o no.
- 呢 — partícula modal o interrogativa.
- 吧 — sugerencia o tono suavizado.

Reconocer estas categorías permite identificar los componentes de una oración y entender por qué cada palabra ocupa una posición determinada.
TEXT,
        'structure' => <<<'TEXT'
**Estructura básica:**

Sujeto + verbo + objeto.

**Categorías frecuentes:**

- 名词 — sustantivo.
- 动词 — verbo.
- 形容词 — adjetivo.
- 代词 — pronombre.
- 量词 — clasificador.
- 副词 — adverbio.
- 介词 — preposición.
- 助词 — partícula.

**Ejemplos:**

我喝水。
他很忙。
我也学习中文。
我有一本书。
TEXT,
        'usage_notes' => <<<'TEXT'
- Los sustantivos nombran personas, lugares, objetos y conceptos.
- Los verbos expresan acciones o situaciones.
- Los adjetivos describen características y pueden funcionar como predicados.
- Los pronombres sustituyen o señalan elementos.
- Los clasificadores acompañan números y sustantivos.
- Los adverbios modifican otros elementos y suelen aparecer antes del verbo o adjetivo que modifican.
- Las preposiciones introducen relaciones entre elementos.
- Las partículas aportan información gramatical.
- Una misma palabra puede desempeñar funciones diferentes dependiendo del contexto.
TEXT,
        'common_mistakes' => <<<'TEXT'
**Error: confundir un adjetivo con un verbo y añadir 是 automáticamente.**

Incorrecto: 他是很忙。
Correcto: 他很忙。

**Error: confundir sustantivos y clasificadores.**

En 一本书, 本 es el clasificador y 书 es el sustantivo.

**Error: colocar adverbios después del verbo cuando modifican su significado.**

Estructura habitual: 我也学习中文.

**Error: pensar que todas las palabras chinas pertenecen a una sola categoría fija.**

La función de una palabra debe interpretarse dentro de su oración.
TEXT,
    ],

    13 => [
        'explanation_es' => <<<'TEXT'
# Funciones dentro de la oración

Además de reconocer las categorías gramaticales, es necesario identificar la función que desempeña cada elemento dentro de una oración.

Una misma categoría de palabra puede ocupar funciones diferentes. Por ejemplo, un sustantivo puede funcionar como sujeto, objeto o complemento.

## Sujeto 主语 (zhǔyǔ)

El sujeto indica de quién o de qué se habla. En las oraciones básicas suele aparecer al principio.

Ejemplos:

- 我学习中文。— Yo estudio chino.
- 他喝水。— Él bebe agua.
- 妈妈做饭。— Mamá cocina.

En estas oraciones, 我、他 y 妈妈 son los sujetos.

## Predicado 谓语 (wèiyǔ)

El predicado expresa lo que se dice del sujeto. Puede contener un verbo, un adjetivo u otra estructura predicativa.

Ejemplos:

- 我学习中文。— Estudio chino.
- 他很忙。— Él está muy ocupado.
- 她是老师。— Ella es profesora.

学习中文、很忙 y 是老师 son los predicados de sus respectivas oraciones.

## Objeto 宾语 (bīnyǔ)

El objeto es el elemento que recibe o completa la acción de un verbo.

Ejemplos:

- 我喝水。— Bebo agua.
- 他看书。— Él lee un libro.
- 她学习中文。— Ella estudia chino.

水、书 y 中文 son los objetos de estas oraciones.

## Atributo 定语 (dìngyǔ)

El atributo modifica o especifica un sustantivo. Suele aparecer antes del sustantivo y puede utilizar 的 para establecer una relación atributiva.

Ejemplos:

- 我的书 — mi libro.
- 漂亮的衣服 — ropa bonita.
- 中国学生 — estudiante chino.

En 我的书, 我的 funciona como atributo de 书.

## Complemento 状语 (zhuàngyǔ)

El complemento circunstancial o adverbial aporta información sobre el momento, lugar, manera u otras circunstancias de la acción.

En chino, estos elementos suelen aparecer antes del verbo.

Ejemplos:

- 我今天学习中文。— Hoy estudio chino.
- 他在学校学习。— Él estudia en la escuela.
- 我很认真地学习。— Estudio con mucha atención.

今天, 在学校 y 很认真地 aportan información circunstancial.

## Complemento de resultado y otros complementos 补语 (bǔyǔ)

Los complementos aparecen después del verbo o del adjetivo y aportan información adicional sobre el resultado, grado, dirección o cantidad de una acción o estado.

Ejemplo:

- 我看完了。— Terminé de leer / ver.

完 indica que la acción se ha completado.

En niveles posteriores se estudiarán los diferentes tipos de complementos con más profundidad.

## Analizar una oración

Tomemos como ejemplo:

我今天在学校学习中文。

- 我: sujeto.
- 今天: circunstancia temporal.
- 在学校: circunstancia de lugar.
- 学习: núcleo verbal del predicado.
- 中文: objeto.

El análisis de funciones permite comprender cómo se relacionan las palabras y cómo se construye el significado completo de una oración.
TEXT,
        'structure' => <<<'TEXT'
**Estructura básica:**

Sujeto + complemento circunstancial + verbo + objeto.

**Ejemplo:**

我今天在学校学习中文。

**Funciones principales:**

- 主语 — sujeto.
- 谓语 — predicado.
- 宾语 — objeto.
- 定语 — atributo.
- 状语 — complemento circunstancial.
- 补语 — complemento.

**Otro ejemplo:**

我的朋友今天喝水。

我的朋友: sujeto con atributo.
今天: circunstancia temporal.
喝: verbo.
水: objeto.
TEXT,
        'usage_notes' => <<<'TEXT'
- El sujeto indica de quién o de qué se habla.
- El predicado expresa información sobre el sujeto.
- El objeto completa el significado de determinados verbos.
- El atributo modifica o especifica un sustantivo y suele aparecer antes de él.
- Los complementos circunstanciales aportan información temporal, espacial o modal.
- Los complementos de resultado y otros tipos de complementos suelen aparecer después del verbo o adjetivo.
- Una palabra puede pertenecer a una categoría gramatical y desempeñar una función sintáctica determinada.
TEXT,
        'common_mistakes' => <<<'TEXT'
**Error: confundir categoría gramatical con función sintáctica.**

Sustantivo es una categoría; sujeto y objeto son funciones.

**Error: identificar automáticamente el primer elemento como sujeto.**

Una expresión temporal o de lugar también puede aparecer al comienzo de la oración.

**Error: confundir atributo y objeto.**

El atributo modifica un sustantivo; el objeto completa la acción verbal.

**Error: colocar las circunstancias temporales y espaciales sin respetar la estructura.**

Una estructura básica habitual es sujeto + tiempo + lugar + verbo + objeto.
TEXT,
    ],

    14 => [
        'explanation_es' => <<<'TEXT'
# Tipos básicos de oración

Las oraciones chinas pueden clasificarse según su intención comunicativa y según la estructura que utilizan para expresar información.

En el nivel inicial es importante reconocer las oraciones afirmativas, negativas, interrogativas e imperativas.

## Oraciones afirmativas

Una oración afirmativa comunica información o expresa una situación.

Ejemplos:

- 我是学生。— Soy estudiante.
- 他喜欢中国菜。— A él le gusta la comida china.
- 今天很热。— Hoy hace calor.
- 我有一本书。— Tengo un libro.

La estructura depende del tipo de predicado: puede utilizar 是, un verbo o un adjetivo.

## Oraciones negativas

Las oraciones negativas niegan una identidad, acción, estado o posesión.

Se utilizan principalmente 不 y 没(有), según el significado.

Ejemplos:

- 我不是老师。— No soy profesor.
- 我不喝咖啡。— No bebo café.
- 我没有钱。— No tengo dinero.
- 他昨天没去学校。— Ayer no fue a la escuela.

不 y 没 no son intercambiables en todos los contextos.

## Preguntas de sí o no

Una forma sencilla de construir preguntas de sí o no consiste en añadir 吗 al final de una oración afirmativa.

Ejemplos:

- 你是学生吗？— ¿Eres estudiante?
- 你喜欢中文吗？— ¿Te gusta el chino?
- 他有妹妹吗？— ¿Tiene una hermana menor?

También existe la estructura afirmativa-negativa, en la que se presenta el verbo en forma afirmativa y negativa:

- 你是不是学生？— ¿Eres estudiante o no?
- 你去不去？— ¿Vas o no vas?

## Preguntas con palabras interrogativas

Se utilizan palabras como 谁 (quién), 什么 (qué), 哪儿 (dónde), 几 (cuántos) y 怎么 (cómo).

La palabra interrogativa ocupa normalmente el lugar de la información que se desea conocer.

Ejemplos:

- 你是谁？— ¿Quién eres?
- 你叫什么名字？— ¿Cómo te llamas?
- 你去哪儿？— ¿Adónde vas?
- 你怎么去学校？— ¿Cómo vas a la escuela?

No es necesario cambiar toda la estructura de la oración para introducir la palabra interrogativa.

## Oraciones imperativas

Las oraciones imperativas expresan órdenes, instrucciones, peticiones o prohibiciones.

Ejemplos:

- 请坐。— Por favor, siéntate.
- 请进。— Por favor, pasa.
- 不要说话。— No hables.
- 别走。— No te vayas.

请 permite suavizar una petición y 不要 o 别 pueden expresar prohibiciones.

## Oraciones exclamativas

Las exclamaciones expresan emociones o reacciones.

Ejemplos:

- 真漂亮！— ¡Qué bonito!
- 太好了！— ¡Qué bien!
- 好大的房子！— ¡Qué casa tan grande!

Las partículas y adverbios pueden ayudar a expresar sorpresa, entusiasmo o intensidad.

Reconocer el tipo de oración permite identificar la intención del hablante y seleccionar la estructura adecuada.
TEXT,
        'structure' => <<<'TEXT'
**Afirmativa:**

Sujeto + predicado.

**Negativa:**

Sujeto + 不 / 没(有) + predicado, según el contexto.

**Pregunta de sí o no:**

Oración afirmativa + 吗？

**Pregunta interrogativa:**

Oración + palabra interrogativa en la posición correspondiente.

**Imperativa:**

请 + instrucción.

不要 / 别 + verbo.

**Exclamativa:**

真 / 太 + expresión + ！

**Ejemplos:**

我是学生。
我不喝咖啡。
你喜欢中文吗？
你去哪儿？
请坐。
TEXT,
        'usage_notes' => <<<'TEXT'
- Las afirmativas comunican información.
- Las negativas utilizan 不 o 没(有) según el contexto.
- 吗 se coloca al final de las preguntas de sí o no.
- Las palabras interrogativas ocupan el lugar de la información desconocida.
- Las imperativas pueden utilizar 请 para formular peticiones corteses.
- 不要 y 别 pueden expresar prohibiciones.
- 真 y 太 pueden contribuir a formar expresiones exclamativas.
- El signo de interrogación o exclamación se utiliza en la escritura para reflejar la intención comunicativa.
TEXT,
        'common_mistakes' => <<<'TEXT'
**Error: utilizar 吗 en una pregunta que ya contiene una palabra interrogativa.**

La estructura habitual es 你是谁？, no 你是谁吗？

**Error: confundir 不 y 没.**

No expresan exactamente la misma negación; su elección depende del contexto.

**Error: cambiar innecesariamente el orden de una pregunta interrogativa.**

La palabra interrogativa suele permanecer en la posición de la información desconocida.

**Error: formular una prohibición con una estructura afirmativa.**

不要说话 expresa claramente la prohibición de hablar.
TEXT,
    ],

    15 => [
        'explanation_es' => <<<'TEXT'
# Oraciones con dos objetos

En chino, algunos verbos pueden aparecer acompañados de dos objetos. Estas construcciones se denominan oraciones de doble objeto o 双宾语句 (shuāng bīnyǔ jù).

Normalmente, uno de los objetos representa a la persona que recibe algo y el otro representa la cosa entregada, comunicada o transferida.

La estructura básica es:

**Sujeto + verbo + objeto indirecto (persona) + objeto directo (cosa).**

Por ejemplo:

- 我给你一本书。— Te doy un libro.
- 他给我钱。— Él me da dinero.
- 老师教我们中文。— El profesor nos enseña chino.
- 妈妈给我一杯水。— Mamá me da un vaso de agua.

En estos ejemplos:

- 给 expresa dar.
- 教 expresa enseñar.
- La persona que recibe aparece normalmente antes del objeto que se entrega o enseña.

## El verbo 给 (gěi)

给 puede funcionar como verbo principal con el significado de dar.

Ejemplos:

- 我给你一本书。— Te doy un libro.
- 他给我一支笔。— Él me da un bolígrafo.
- 妈妈给弟弟一个苹果。— Mamá le da una manzana al hermano menor.

La persona que recibe aparece después de 给 y antes del objeto entregado.

## El verbo 教 (jiāo)

教 significa enseñar y puede introducir a la persona que recibe la enseñanza y el contenido enseñado.

Ejemplos:

- 老师教我们中文。— El profesor nos enseña chino.
- 他教我汉字。— Él me enseña caracteres chinos.

## Otros ejemplos de doble objeto

Algunos verbos como 问 (preguntar) también pueden aparecer con una persona y un contenido:

- 我问你一个问题。— Te hago una pregunta.
- 他问老师一个问题。— Él le hace una pregunta al profesor.

La estructura permite expresar quién recibe la acción y cuál es el contenido u objeto relacionado con ella.

## Identificar los dos objetos

En la oración:

我给你一本书。

- 我: sujeto.
- 给: verbo.
- 你: objeto indirecto, persona que recibe.
- 一本书: objeto directo, cosa entregada.

No todos los verbos admiten dos objetos de esta manera. Es necesario aprender qué verbos permiten esta construcción y observar el orden de sus complementos.
TEXT,
        'structure' => <<<'TEXT'
**Estructura general:**

Sujeto + verbo + persona + cosa / contenido.

**Con 给:**

Sujeto + 给 + persona + objeto.

**Con 教:**

Sujeto + 教 + persona + contenido enseñado.

**Con 问:**

Sujeto + 问 + persona + pregunta.

**Ejemplos:**

我给你一本书。
老师教我们中文。
我问你一个问题。
TEXT,
        'usage_notes' => <<<'TEXT'
- Las oraciones de doble objeto contienen dos complementos relacionados con el verbo.
- La persona que recibe suele aparecer antes de la cosa o contenido.
- 给 puede expresar la acción de dar.
- 教 puede expresar la enseñanza dirigida a una persona.
- 问 puede introducir a la persona a quien se pregunta y la pregunta formulada.
- No todos los verbos permiten esta estructura.
- El objeto indirecto suele identificar al destinatario y el directo identifica la cosa o contenido.
TEXT,
        'common_mistakes' => <<<'TEXT'
**Error: invertir el orden habitual de los objetos.**

Estructura habitual: 我给你一本书。

**Error: omitir el destinatario cuando es necesario para expresar a quién se entrega algo.**

我给你一本书 indica claramente quién recibe el libro.

**Error: confundir los dos objetos.**

你 es la persona que recibe; 一本书 es la cosa entregada.

**Error: asumir que cualquier verbo puede llevar dos objetos.**

La construcción depende del verbo y de su comportamiento gramatical.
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

echo PHP_EOL . "Las cinco lecciones del bloque 3 se actualizaron correctamente." . PHP_EOL;
