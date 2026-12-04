
<?php

use App\Models\GrammarPoint;
use Illuminate\Support\Facades\DB;

$lessons = [

    26 => [
        'explanation_es' => <<<'TEXT'
Las preposiciones (介词, jiècí) permiten introducir complementos que indican circunstancias como el lugar, la compañía o la relación entre los participantes de una acción.

Entre las formas básicas del temario se encuentran 在 (zài), 和 (hé) y 对 (duì).

在 puede introducir el lugar donde se desarrolla una acción. 和 expresa compañía cuando funciona como preposición, equivalente a «con». 对 introduce el referente hacia el que se dirige una acción, actitud o relación y puede traducirse como «hacia», «con respecto a» o «a».

Es importante distinguir las dos funciones de 和: como preposición expresa compañía y como conjunción permite coordinar principalmente sustantivos y pronombres.

La posición de estos elementos es fundamental. Normalmente aparecen antes del verbo y forman parte de un complemento circunstancial.
TEXT,
        'structure' => <<<'TEXT'
1. 在 — lugar de la acción:

Sujeto + 在 + lugar + verbo + complemento.

我在学校学习中文。
Wǒ zài xuéxiào xuéxí Zhōngwén.
Estudio chino en la escuela.

2. 和 — compañía:

Sujeto + 和 + persona + verbo.

我和朋友去商店。
Wǒ hé péngyou qù shāngdiàn.
Voy a la tienda con un amigo.

3. 对 — relación o destinatario:

Sujeto + 对 + persona + expresión o verbo.

他对我很好。
Tā duì wǒ hěn hǎo.
Él es muy amable conmigo.

老师对学生说话。
Lǎoshī duì xuésheng shuōhuà.
El profesor habla a los estudiantes.

4. 和 como conjunción:

Sustantivo + 和 + sustantivo.

我喜欢茶和咖啡。
Wǒ xǐhuan chá hé kāfēi.
Me gustan el té y el café.
TEXT,
        'usage_notes' => <<<'TEXT'
1. 在 introduce normalmente el lugar donde sucede una acción.
2. 和 puede expresar compañía cuando introduce a la persona que participa junto al sujeto.
3. 和 también puede funcionar como conjunción para unir sustantivos y pronombres.
4. 对 introduce la persona o entidad hacia la que se dirige una acción o actitud.
5. Los complementos introducidos por estas preposiciones suelen aparecer antes del verbo.
6. El contexto permite distinguir el uso preposicional y conjuntivo de 和.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Confundir 在 + lugar + verbo con una construcción que simplemente indica dónde está una persona.
2. Traducir 和 siempre como «y», incluso cuando expresa compañía.
3. Confundir 和 y 对: la primera puede expresar compañía y la segunda una relación o dirección hacia alguien.
4. Colocar los complementos preposicionales en posiciones que no corresponden a la estructura china.
5. Confundir 和 como conjunción con 和 como preposición.
TEXT,
    ],

    27 => [
        'explanation_es' => <<<'TEXT'
La partícula 的 (de) es uno de los elementos estructurales más importantes del chino. Su función principal en el nivel básico es conectar un elemento que describe, identifica o expresa posesión con el sustantivo al que modifica.

En las expresiones posesivas, 的 aparece entre el poseedor y el objeto poseído. Por ejemplo, 我的书 (wǒ de shū) significa «mi libro».

También se utiliza para formar grupos nominales con adjetivos y otras expresiones descriptivas. En estos casos, la información que aparece antes de 的 caracteriza al sustantivo posterior.

En determinados contextos, especialmente con relaciones personales cercanas o expresiones muy habituales, 的 puede omitirse. Por ejemplo, 我妈妈 (wǒ māma) es una forma natural de decir «mi madre».
TEXT,
        'structure' => <<<'TEXT'
1. Posesión:

Poseedor + 的 + sustantivo.

我的书
Wǒ de shū
Mi libro.

他的老师
Tā de lǎoshī
Su profesor.

2. Descripción:

Adjetivo + 的 + sustantivo.

漂亮的衣服
Piàoliang de yīfu
Ropa bonita.

好吃的东西
Hǎochī de dōngxi
Comida rica.

3. Pronombre + 的, sin repetir el sustantivo:

Pronombre + 的.

这是我的。
Zhè shì wǒ de.
Esto es mío.

那是他的。
Nà shì tā de.
Eso es suyo.

4. Omisión en relaciones cercanas:

我妈妈
Wǒ māma
Mi madre.

我朋友
Wǒ péngyou
Mi amigo.
TEXT,
        'usage_notes' => <<<'TEXT'
1. 的 aparece normalmente entre el elemento modificador y el sustantivo.
2. En expresiones posesivas conecta al poseedor con aquello que posee.
3. También permite introducir descripciones mediante adjetivos u otras expresiones.
4. Cuando el sustantivo se sobreentiende, 的 puede quedar al final de la expresión: 我的.
5. Puede omitirse en determinadas relaciones personales cercanas y expresiones habituales.
6. La omisión de 的 depende del tipo de relación y del contexto; no es una regla aplicable a todas las posesiones.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Colocar 的 después del sustantivo cuando debe conectar el modificador con él.
2. Omitir 的 en una expresión posesiva que necesita marcar claramente la relación.
3. Añadir 的 innecesariamente en expresiones habituales como 我妈妈.
4. Confundir 我的书 (mi libro) con 我是书, que tiene una estructura y significado diferentes.
5. Creer que 的 solo expresa posesión y olvidar su función descriptiva.
TEXT,
    ],

    28 => [
        'explanation_es' => <<<'TEXT'
Las partículas modales aparecen en posiciones específicas de la oración para expresar preguntas, cambios de situación, sugerencias, confirmaciones o matices emocionales.

吗 (ma) se coloca al final de una oración para convertir una afirmación en una pregunta de respuesta sí o no. 呢 (ne) puede utilizarse para preguntar por alguien o algo, devolver una pregunta o mantener un tema en la conversación.

吧 (ba) aparece al final de la oración y puede expresar sugerencias, propuestas, peticiones suaves o una suposición. 了 (le), cuando se utiliza al final, puede indicar que una situación ha cambiado o que existe un nuevo estado.

También se encuentra 喂 (wèi), una interjección utilizada especialmente para llamar la atención o iniciar una conversación telefónica.

Estas partículas no sustituyen la estructura gramatical de la oración, sino que añaden una intención comunicativa o un matiz determinado.
TEXT,
        'structure' => <<<'TEXT'
1. 吗 — pregunta de sí o no:

Afirmación + 吗？

你是学生吗？
Nǐ shì xuésheng ma?
¿Eres estudiante?

2. 呢 — pregunta de seguimiento:

Sustantivo o pronombre + 呢？

我很好，你呢？
Wǒ hěn hǎo, nǐ ne?
Estoy bien, ¿y tú?

3. 吧 — sugerencia o propuesta:

Oración + 吧。

我们走吧。
Wǒmen zǒu ba.
Vamos.

4. 了 — cambio de situación:

Oración + 了。

天黑了。
Tiān hēi le.
Ha oscurecido.

5. 喂 — interjección:

喂，你好！
Wèi, nǐ hǎo!
¡Hola! / ¿Diga?

TEXT,
        'usage_notes' => <<<'TEXT'
1. 吗 aparece al final de las preguntas de sí o no.
2. 呢 puede devolver una pregunta o solicitar información sobre un tema ya mencionado.
3. 吧 suaviza propuestas, sugerencias y determinadas afirmaciones.
4. El 了 final puede expresar una situación nueva o un cambio de estado.
5. 喂 se utiliza especialmente al llamar a alguien o contestar una llamada telefónica.
6. Las partículas modales se colocan normalmente al final de la oración.
7. El significado concreto de 呢 y 吧 depende mucho del contexto y de la entonación.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Colocar 吗 al principio o en medio de una pregunta de sí o no.
2. Utilizar 吗 en preguntas que ya contienen una palabra interrogativa como 什么 o 谁.
3. Confundir 呢 con 吗: no cumplen exactamente la misma función.
4. Interpretar 吧 exclusivamente como una orden, olvidando su función de sugerencia o suavización.
5. Confundir el 了 final que indica cambio de situación con el 了 colocado después del verbo.
6. Utilizar 喂 indiscriminadamente en contextos formales donde no corresponde.
TEXT,
    ],

    29 => [
        'explanation_es' => <<<'TEXT'
Las construcciones cuantitativas, preposicionales y locativas permiten ampliar una oración básica incorporando información sobre cantidad, lugar, posición y circunstancias de una acción.

Las expresiones cuantitativas utilizan números y clasificadores para precisar cuántas personas u objetos intervienen. Su estructura habitual es número + clasificador + sustantivo.

Las construcciones preposicionales introducen complementos como el lugar donde ocurre una acción, la persona que acompaña al sujeto o el referente hacia el que se dirige una acción.

Las construcciones locativas indican dónde se encuentra una persona u objeto. Para ello se utilizan expresiones como 上、下、里、外、前、后 y palabras como 旁边.

Estas estructuras permiten construir oraciones más completas sin perder el orden habitual de los elementos en chino.
TEXT,
        'structure' => <<<'TEXT'
1. Construcción cuantitativa:

Número + clasificador + sustantivo.

我有两本书。
Wǒ yǒu liǎng běn shū.
Tengo dos libros.

教室里有三个学生。
Jiàoshì lǐ yǒu sān ge xuésheng.
Hay tres estudiantes en el aula.

2. Construcción preposicional de lugar:

Sujeto + 在 + lugar + verbo.

我在家吃饭。
Wǒ zài jiā chīfàn.
Como en casa.

3. Construcción de compañía:

Sujeto + 和 + persona + verbo.

我和朋友学习中文。
Wǒ hé péngyou xuéxí Zhōngwén.
Estudio chino con un amigo.

4. Construcción locativa:

Objeto + 在 + expresión de lugar.

书在桌子上。
Shū zài zhuōzi shàng.
El libro está encima de la mesa.

5. Lugar + existencia:

Lugar + 有 + cantidad + sustantivo.

桌子上有三本书。
Zhuōzi shàng yǒu sān běn shū.
Hay tres libros encima de la mesa.
TEXT,
        'usage_notes' => <<<'TEXT'
1. Los números y clasificadores permiten especificar cantidades.
2. El clasificador debe corresponder al sustantivo contado siempre que exista uno específico.
3. 在 puede introducir el lugar donde se realiza una acción o indicar la ubicación de algo, según la estructura.
4. 和 puede expresar compañía cuando introduce a otra persona que participa en una actividad.
5. Los locativos 上、下、里、外、前 y 后 permiten precisar posiciones.
6. 旁边 significa «al lado» y expresa una relación espacial.
7. Las oraciones existenciales suelen comenzar por el lugar y utilizar 有 para presentar lo que existe allí.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Confundir la estructura de existencia Lugar + 有 con la estructura de ubicación Objeto + 在 + lugar.
2. Omitir el clasificador en expresiones cuantitativas.
3. Colocar 在 después del verbo cuando se pretende introducir el lugar de una acción.
4. Confundir los locativos con los clasificadores.
5. Interpretar toda aparición de 在 como una acción en curso, olvidando sus usos de ubicación y preposición.
6. Alterar el orden de los elementos al traducir literalmente desde el español.
TEXT,
    ],

    30 => [
        'explanation_es' => <<<'TEXT'
El complemento de cantidad de acción permite indicar cuántas veces se realiza una actividad. En chino se utilizan expresiones de frecuencia como 次 (cì) y 遍 (biàn), que aparecen después del verbo o de la estructura verbal correspondiente.

次 indica una ocasión o repetición de una acción. Es un clasificador verbal muy frecuente y permite expresar cuántas veces ocurre una actividad.

遍 se utiliza cuando se considera la acción como un recorrido completo desde el principio hasta el final. Por ejemplo, leer un texto entero una vez puede expresarse con 看一遍.

En las construcciones básicas, el número y el clasificador de acción aparecen después del verbo. Si el verbo lleva un objeto, la posición de la expresión de cantidad puede variar según la construcción y el tipo de verbo.
TEXT,
        'structure' => <<<'TEXT'
1. Verbo + número + 次:

我去过北京两次。
Wǒ qùguo Běijīng liǎng cì.
He ido a Pekín dos veces.

请说一次。
Qǐng shuō yí cì.
Por favor, dilo una vez.

2. Verbo + número + 遍:

请再读一遍。
Qǐng zài dú yí biàn.
Por favor, léelo otra vez de principio a fin.

我看了一遍。
Wǒ kàn le yí biàn.
Lo leí / vi una vez de principio a fin.

3. Verbo + objeto + número + 次:

我看这个电影三次。
Wǒ kàn zhège diànyǐng sān cì.
He visto esta película tres veces.

4. Preguntar por la cantidad de veces:

Verbo + 几次？

你去过几次？
Nǐ qùguo jǐ cì?
¿Cuántas veces has ido?
TEXT,
        'usage_notes' => <<<'TEXT'
1. 次 expresa el número de ocasiones en que se realiza una acción.
2. 遍 enfatiza que la acción se realiza de principio a fin.
3. La cantidad se coloca después del verbo o de la expresión verbal correspondiente.
4. Cuando existe un objeto, puede aparecer antes de la expresión de cantidad, como en 看这个电影三次.
5. 次 es más general y frecuente para contar ocasiones.
6. 遍 resulta especialmente útil con actividades que pueden completarse como una unidad, por ejemplo leer, escuchar o revisar algo entero.
7. La elección entre 次 y 遍 depende del significado que se quiera destacar.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Colocar 次 o 遍 antes del verbo cuando la construcción requiere que aparezcan después.
2. Confundir 次 y 遍 como si fueran completamente intercambiables.
3. Olvidar que 遍 enfatiza el recorrido completo de una actividad.
4. Colocar incorrectamente el objeto cuando la oración incluye verbo, objeto y cantidad de repeticiones.
5. Confundir el complemento de cantidad de acción con un clasificador utilizado para contar objetos.
TEXT,
    ],

    31 => [
        'explanation_es' => <<<'TEXT'
Los verbos separables (离合词, líhécí) son expresiones verbales formadas por dos elementos que funcionan conjuntamente, pero que pueden separarse cuando se incorporan determinados complementos gramaticales.

En el nivel básico se estudian ocho expresiones: 看病 (kànbìng), 睡觉 (shuìjiào), 说话 (shuōhuà), 上课 (shàngkè), 下课 (xiàkè), 上班 (shàngbān), 下班 (xiàbān) y 生病 (shēngbìng).

Aunque estas expresiones se traducen como unidades verbales, no siempre admiten que un complemento se coloque después de toda la expresión. En determinadas construcciones, el elemento nominal puede recibir una modificación o un complemento entre las dos partes.

Por ejemplo, 睡觉 significa dormir, pero para expresar «dormir ocho horas» se utiliza 睡八个小时觉. El complemento de duración aparece entre los elementos de la expresión.

Es importante aprender estas expresiones como unidades y reconocer cuándo pueden separarse, en lugar de tratarlas como verbos simples e indivisibles.
TEXT,
        'structure' => <<<'TEXT'
Las ocho expresiones:

1. 看病 — Kànbìng — Consultar al médico / recibir atención médica.
2. 睡觉 — Shuìjiào — Dormir.
3. 说话 — Shuōhuà — Hablar.
4. 上课 — Shàngkè — Tener clase / comenzar una clase.
5. 下课 — Xiàkè — Terminar la clase.
6. 上班 — Shàngbān — Ir al trabajo / comenzar la jornada laboral.
7. 下班 — Xiàbān — Salir del trabajo / terminar la jornada laboral.
8. 生病 — Shēngbìng — Enfermarse.

Ejemplos:

我每天睡觉。
Wǒ měitiān shuìjiào.
Duermo todos los días.

他今天生病了。
Tā jīntiān shēngbìng le.
Él se ha enfermado hoy.

老师正在上课。
Lǎoshī zhèngzài shàngkè.
El profesor está dando clase.

我们下课了。
Wǒmen xiàkè le.
Hemos terminado la clase.

我每天睡八个小时觉。
Wǒ měitiān shuì bā ge xiǎoshí jiào.
Duermo ocho horas cada día.

他跟朋友说了几句话。
Tā gēn péngyou shuō le jǐ jù huà.
Él intercambió unas palabras con un amigo.
TEXT,
        'usage_notes' => <<<'TEXT'
1. Aprende las ocho expresiones como unidades léxicas completas.
2. Aunque funcionan como expresiones verbales, sus componentes pueden separarse en determinadas construcciones.
3. Los complementos de duración, cantidad u otros elementos pueden aparecer entre los dos componentes.
4. 睡八个小时觉 muestra cómo se intercala un complemento de duración.
5. 说了几句话 muestra una construcción en la que la partícula 了 y una expresión cuantitativa aparecen dentro del verbo separable.
6. 上课 y 下课 describen momentos diferentes de una clase.
7. 上班 y 下班 expresan el comienzo y el final de la jornada laboral.
8. 看病 se refiere a acudir al médico o recibir atención médica, no simplemente a mirar una enfermedad.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Tratar todos los verbos separables como verbos simples que nunca pueden dividirse.
2. Colocar automáticamente los complementos después de toda la expresión sin comprobar si deben intercalarse.
3. Confundir 上课 con 下课 y 上班 con 下班.
4. Interpretar 看病 literalmente como mirar una enfermedad.
5. Omitir el sustantivo interno al expresar una cantidad o duración cuando la construcción lo requiere.
6. Aprender únicamente la traducción española sin memorizar la estructura china y sus posibilidades de separación.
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

echo PHP_EOL . "Las seis lecciones del bloque 6 se actualizaron correctamente." . PHP_EOL;
