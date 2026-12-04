
<?php

use App\Models\GrammarPoint;
use Illuminate\Support\Facades\DB;

$lessons = [

    16 => [
        'explanation_es' => <<<'TEXT'
Las oraciones con acciones encadenadas, conocidas como 连动句 (liándòngjù), presentan dos o más acciones realizadas por el mismo sujeto. Las acciones aparecen normalmente en el orden en que se ejecutan y forman una secuencia relacionada.

En chino, estas construcciones permiten expresar desplazamientos, propósitos y actividades consecutivas sin necesidad de introducir una conjunción equivalente a «y» entre todos los verbos.

Por ejemplo, en 我去学校学习中文 (Wǒ qù xuéxiào xuéxí Zhōngwén), el sujeto 我 realiza dos acciones relacionadas: ir a la escuela y estudiar chino. El desplazamiento hacia la escuela permite realizar la segunda acción.

También es frecuente utilizar verbos de movimiento como 去 (qù, ir) y 来 (lái, venir) antes de otra acción. El verbo inicial puede indicar el desplazamiento o la manera de llegar al lugar donde se desarrolla la actividad.
TEXT,
        'structure' => <<<'TEXT'
Estructura general:

Sujeto + verbo 1 + complemento + verbo 2 + complemento.

Ejemplos:

我去学校学习中文。
Wǒ qù xuéxiào xuéxí Zhōngwén.
Voy a la escuela a estudiar chino.

他来我家吃饭。
Tā lái wǒ jiā chīfàn.
Él viene a mi casa a comer.

我坐车去公司。
Wǒ zuò chē qù gōngsī.
Voy a la empresa en vehículo.

她去商店买东西。
Tā qù shāngdiàn mǎi dōngxi.
Ella va a la tienda a comprar cosas.
TEXT,
        'usage_notes' => <<<'TEXT'
1. El sujeto normalmente se coloca antes de la secuencia de verbos y es quien realiza las acciones.
2. El orden de los verbos suele reflejar el orden lógico o temporal de las actividades.
3. 去 y 来 pueden indicar el desplazamiento relacionado con una actividad posterior.
4. Una primera acción puede expresar el medio utilizado para realizar la segunda, como en 坐车去学校 (ir a la escuela en vehículo).
5. No todas las secuencias de dos verbos constituyen una oración de acciones encadenadas: debe existir una relación semántica entre las acciones.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Cambiar el orden lógico de las acciones sin tener en cuenta lo que sucede primero.
2. Repetir innecesariamente el sujeto delante de cada verbo cuando ambas acciones tienen el mismo sujeto.
3. Traducir literalmente las estructuras españolas e insertar conjunciones que no son necesarias en chino.
4. Confundir una secuencia de acciones con una oración que tiene dos objetos.
5. Olvidar que 去 y 来 expresan desplazamiento y no funcionan simplemente como conectores.
TEXT,
    ],

    17 => [
        'explanation_es' => <<<'TEXT'
Las oraciones de existencia y ubicación, conocidas como 存现句 (cúnxiànjù), permiten expresar que una persona, un objeto o una entidad existe, aparece o se encuentra en un lugar determinado.

Una estructura muy frecuente utiliza 有 (yǒu) para indicar que algo existe en un lugar. En este caso, el lugar aparece al principio de la oración y lo que existe se presenta después de 有.

Por ejemplo, 桌子上有一本书 (Zhuōzi shàng yǒu yì běn shū) significa «Hay un libro encima de la mesa».

También es importante distinguir esta construcción de las oraciones que indican simplemente dónde está una persona u objeto. Para expresar la ubicación de algo conocido se utiliza habitualmente 在 (zài).
TEXT,
        'structure' => <<<'TEXT'
1. Existencia:

Lugar + 有 + persona u objeto.

桌子上有一本书。
Zhuōzi shàng yǒu yì běn shū.
Hay un libro encima de la mesa.

教室里有很多学生。
Jiàoshì lǐ yǒu hěn duō xuésheng.
Hay muchos estudiantes en el aula.

2. Ubicación:

Persona u objeto + 在 + lugar.

书在桌子上。
Shū zài zhuōzi shàng.
El libro está encima de la mesa.

我在学校。
Wǒ zài xuéxiào.
Estoy en la escuela.

3. Negación de existencia:

Lugar + 没有 + persona u objeto.

房间里没有人。
Fángjiān lǐ méiyǒu rén.
No hay nadie en la habitación.
TEXT,
        'usage_notes' => <<<'TEXT'
1. 有 presenta la existencia o presencia de algo en un lugar.
2. 在 permite indicar la ubicación de una persona u objeto determinado.
3. En las construcciones existenciales, el lugar suele aparecer antes de 有.
4. 没有 permite negar la existencia o presencia de algo.
5. Los clasificadores siguen siendo necesarios cuando corresponde, como en 一本书.
6. Los locativos 上、下、里、外、前 y 后 ayudan a precisar la posición.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Confundir 桌子上有一本书 (hay un libro sobre la mesa) con 书在桌子上 (el libro está sobre la mesa).
2. Colocar 有 antes del lugar cuando se pretende utilizar la estructura existencial habitual.
3. Utilizar 不有 para negar la existencia en lugar de 没有.
4. Omitir el clasificador en expresiones como 一本书.
5. Confundir la existencia de un objeto con la ubicación de un objeto ya identificado.
TEXT,
    ],

    18 => [
        'explanation_es' => <<<'TEXT'
La partícula 了 (le) presenta dos funciones fundamentales que deben distinguirse para comprender correctamente las oraciones chinas.

La primera función es indicar que una acción se ha realizado o completado. En esta construcción, 了 aparece inmediatamente después del verbo y antes de sus complementos cuando los hay. Se conoce habitualmente como 了 dinámico o verbal.

La segunda función consiste en señalar un cambio de situación o un nuevo estado. En este caso, 了 aparece al final de la oración y comunica que la situación ha cambiado o que algo nuevo se ha producido. Se conoce como 了 modal o final.

Aunque ambas funciones utilizan el mismo carácter, no expresan exactamente lo mismo. La posición de 了 y el contexto permiten interpretar su función.
TEXT,
        'structure' => <<<'TEXT'
1. Acción realizada o completada:

Sujeto + verbo + 了 + complemento.

我买了一个苹果。
Wǒ mǎi le yí ge píngguǒ.
Compré una manzana.

他昨天去了学校。
Tā zuótiān qù le xuéxiào.
Ayer fue a la escuela.

2. Cambio de situación o nuevo estado:

Sujeto + predicado + 了.

下雨了。
Xiàyǔ le.
Ha empezado a llover.

我现在不忙了。
Wǒ xiànzài bù máng le.
Ahora ya no estoy ocupado.

3. Diferencia de interpretación:

我吃了饭。
Wǒ chī le fàn.
He comido.

我吃饭了。
Wǒ chīfàn le.
Ya voy a comer / estoy comiendo ahora, según el contexto.
TEXT,
        'usage_notes' => <<<'TEXT'
1. El 了 situado después del verbo presenta una acción realizada o completada.
2. El 了 final puede indicar un cambio de estado, una situación nueva o una circunstancia que acaba de producirse.
3. Una oración puede contener ambos usos cuando el contexto lo permite: 他吃了饭了.
4. La presencia de 了 no significa automáticamente que toda la oración deba traducirse al pasado.
5. Para negar normalmente una acción no realizada se utiliza 没(有) y se omite el 了 verbal de la construcción afirmativa.
6. El contexto y la posición de la partícula son esenciales para interpretar su función.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Traducir siempre 了 como un indicador de pasado.
2. Pensar que el 了 después del verbo y el 了 final tienen exactamente la misma función.
3. Utilizar 不 para negar una acción pasada que no se realizó, en lugar de 没(有).
4. Añadir 了 automáticamente a cualquier oración que describa una acción pasada.
5. Ignorar el contexto y la posición de la partícula al interpretar una oración.
TEXT,
    ],

    19 => [
        'explanation_es' => <<<'TEXT'
El chino utiliza 第 (dì) delante de un número para formar números ordinales. Estos números permiten expresar posiciones, orden y secuencias, equivalentes a «primero», «segundo», «tercero», etc.

Por ejemplo, 第一 (dì yī) significa «primero» y 第二 (dì èr) significa «segundo». Cuando se identifica un elemento concreto, puede añadirse un clasificador y un sustantivo.

Para expresar cantidades de dinero se utilizan principalmente 元 (yuán) o 块 (kuài) para la unidad principal, 角 (jiǎo) o 毛 (máo) para la décima parte y 分 (fēn) para la centésima parte.

En el habla cotidiana es muy habitual utilizar 块 y 毛, mientras que 元 y 角 aparecen con mayor frecuencia en contextos formales o escritos.
TEXT,
        'structure' => <<<'TEXT'
1. Números ordinales:

第 + número.

第一
dì yī
Primero.

第二
dì èr
Segundo.

第三名
dì sān míng
Tercer puesto.

我是第一个学生。
Wǒ shì dì yí ge xuésheng.
Soy el primer estudiante.

2. Expresar dinero:

Número + 元 / 块.

十块钱。
Shí kuài qián.
Diez yuanes.

Número + 角 / 毛.

五毛钱。
Wǔ máo qián.
Cincuenta céntimos de yuan.

Número + 分.

五分钱。
Wǔ fēn qián.
Cinco céntimos de yuan.

Ejemplo con varias unidades:

三块五毛。
Sān kuài wǔ máo.
Tres yuanes con cincuenta céntimos.
TEXT,
        'usage_notes' => <<<'TEXT'
1. 第 precede al número para formar un ordinal.
2. Para identificar una persona u objeto concreto, el ordinal puede acompañarse de un clasificador: 第一个人.
3. 元 y 块 representan la unidad principal de la moneda china.
4. 角 y 毛 representan una décima parte de 元; 分 representa una centésima parte.
5. 块 y 毛 son habituales en el habla cotidiana; 元 y 角 son más formales.
6. 钱 puede añadirse al final de una cantidad monetaria para indicar dinero.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Colocar 第 después del número en lugar de antes.
2. Confundir números cardinales con ordinales: 三 significa tres, mientras que 第三 significa tercero.
3. Olvidar el clasificador cuando la expresión lo requiere.
4. Confundir 块 con 毛: uno representa la unidad principal y el otro una décima parte.
5. Interpretar 三块五 como treinta y cinco yuanes; en el uso habitual significa tres yuanes con cincuenta céntimos.
TEXT,
    ],

    20 => [
        'explanation_es' => <<<'TEXT'
Las oraciones coordinadas permiten unir palabras, grupos de palabras o proposiciones que mantienen una relación de coordinación.

En el nivel básico destaca 和 (hé), que permite unir principalmente sustantivos y pronombres. Su significado habitual es «y».

Por ejemplo, 我喜欢茶和咖啡 (Wǒ xǐhuan chá hé kāfēi) significa «Me gustan el té y el café».

También deben reconocerse expresiones como 也 (yě, también) y 都 (dōu, todos), que aparecen con frecuencia en oraciones que presentan información coordinada o acumulada. Sin embargo, estas palabras son adverbios y no sustituyen a 和 como conjunción.

Es importante distinguir entre unir elementos nominales mediante 和 y añadir información mediante adverbios como 也 y 都.
TEXT,
        'structure' => <<<'TEXT'
1. Coordinación de sustantivos:

Sustantivo + 和 + sustantivo.

我喜欢茶和咖啡。
Wǒ xǐhuan chá hé kāfēi.
Me gustan el té y el café.

爸爸和妈妈都在家。
Bàba hé māma dōu zài jiā.
Papá y mamá están en casa.

2. Coordinación de pronombres:

Pronombre + 和 + pronombre.

我和他是朋友。
Wǒ hé tā shì péngyou.
Él y yo somos amigos.

3. Añadir información con 也:

Sujeto + 也 + verbo o predicado.

我也喜欢中文。
Wǒ yě xǐhuan Zhōngwén.
A mí también me gusta el chino.

4. Expresar totalidad con 都:

Sujeto plural + 都 + predicado.

我们都是学生。
Wǒmen dōu shì xuésheng.
Todos somos estudiantes.
TEXT,
        'usage_notes' => <<<'TEXT'
1. 和 une principalmente sustantivos y pronombres.
2. 也 expresa que una información se aplica también a otro sujeto o situación.
3. 都 expresa totalidad respecto al conjunto al que se refiere el sujeto.
4. Cuando se utiliza 和 para unir dos sujetos, el verbo o predicado aparece después de ambos.
5. 也 y 都 suelen colocarse antes del verbo o predicado.
6. Una misma oración puede utilizar 和 y 都, como en 爸爸和妈妈都在家.
TEXT,
        'common_mistakes' => <<<'TEXT'
1. Utilizar 和 para conectar indiscriminadamente cualquier par de oraciones o verbos.
2. Confundir 和 con 也: 和 une elementos, mientras que 也 significa también.
3. Colocar 也 o 都 después del verbo cuando la estructura básica requiere que aparezcan antes.
4. Olvidar que 都 expresa totalidad y necesita un conjunto o referente plural.
5. Traducir literalmente el orden español sin respetar la estructura de la oración china.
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

echo PHP_EOL . "Las cinco lecciones del bloque 4 se actualizaron correctamente." . PHP_EOL;
