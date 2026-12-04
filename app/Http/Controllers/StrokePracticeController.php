<?php

namespace App\Http\Controllers;

use App\Models\Vocabulary;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StrokePracticeController extends Controller
{
    private const VERSION = 'HSK3.0-2025';

    private const PINYIN_SYLLABLES = [
        'a','ai','an','ang','ao',
        'ba','bai','ban','bang','bao','bei','ben','beng','bi','bian','biao','bie','bin','bing','bo','bu',
        'ca','cai','can','cang','cao','ce','cen','ceng','cha','chai','chan','chang','chao','che','chen','cheng','chi','chong','chou','chu','chuai','chuan','chuang','chui','chun','chuo','ci','cong','cou','cu','cuan','cui','cun','cuo',
        'da','dai','dan','dang','dao','de','dei','den','deng','di','dia','dian','diao','die','ding','diu','dong','dou','du','duan','dui','dun','duo',
        'e','ei','en','eng','er',
        'fa','fan','fang','fei','fen','feng','fo','fou','fu',
        'ga','gai','gan','gang','gao','ge','gei','gen','geng','gong','gou','gu','gua','guai','guan','guang','gui','gun','guo',
        'ha','hai','han','hang','hao','he','hei','hen','heng','hong','hou','hu','hua','huai','huan','huang','hui','hun','huo',
        'ji','jia','jian','jiang','jiao','jie','jin','jing','jiong','jiu','ju','juan','jue','jun',
        'ka','kai','kan','kang','kao','ke','ken','keng','kong','kou','ku','kua','kuai','kuan','kuang','kui','kun','kuo',
        'la','lai','lan','lang','lao','le','lei','leng','li','lia','lian','liang','liao','lie','lin','ling','liu','long','lou','lu','luan','lun','luo','lü','lüe',
        'ma','mai','man','mang','mao','me','mei','men','meng','mi','mian','miao','mie','min','ming','miu','mo','mou','mu',
        'na','nai','nan','nang','nao','ne','nei','nen','neng','ni','nian','niang','niao','nie','nin','ning','niu','nong','nou','nu','nuan','nun','nuo','nü','nüe',
        'o','ou',
        'pa','pai','pan','pang','pao','pei','pen','peng','pi','pian','piao','pie','pin','ping','po','pou','pu',
        'qi','qia','qian','qiang','qiao','qie','qin','qing','qiong','qiu','qu','quan','que','qun',
        'ran','rang','rao','re','ren','reng','ri','rong','rou','ru','ruan','rui','run','ruo',
        'sa','sai','san','sang','sao','se','sen','seng','sha','shai','shan','shang','shao','she','shei','shen','sheng','shi','shou','shu','shua','shuai','shuan','shuang','shui','shun','shuo','si','song','sou','su','suan','sui','sun','suo',
        'ta','tai','tan','tang','tao','te','teng','ti','tian','tiao','tie','ting','tong','tou','tu','tuan','tui','tun','tuo',
        'wa','wai','wan','wang','wei','wen','weng','wo','wu',
        'xi','xia','xian','xiang','xiao','xie','xin','xing','xiong','xiu','xu','xuan','xue','xun',
        'ya','yan','yang','yao','ye','yi','yin','ying','yo','yong','you','yu','yuan','yue','yun',
        'za','zai','zan','zang','zao','ze','zei','zen','zeng','zha','zhai','zhan','zhang','zhao','zhe','zhei','zhen','zheng','zhi','zhong','zhou','zhu','zhua','zhuai','zhuan','zhuang','zhui','zhun','zhuo','zi','zong','zou','zu','zuan','zui','zun','zuo',
    ];

public function index(Request $request): View
{
    $validated = $request->validate([
        'level' => ['sometimes', 'integer', 'in:1,2,3'],
        'selection' => ['sometimes', 'nullable', 'string', 'max:30'],
    ]);

    $level = (int) ($validated['level'] ?? 1);

    // Obtener las palabras del nivel HSK seleccionado.
    $vocabularyWords = Vocabulary::query()
        ->where('syllabus_version', self::VERSION)
        ->where('source_level', $level)
        ->whereNotNull('hanzi')
        ->whereNotNull('pinyin')
        ->whereNotNull('meaning_es')
        ->orderBy('syllabus_number')
        ->get([
            'id',
            'syllabus_number',
            'hanzi',
            'pinyin',
            'meaning_es',
        ]);

    // Colección de caracteres individuales.
    $characters = collect();

    // Colección de palabras completas.
    $words = collect();

    foreach ($vocabularyWords as $word) {
        $hanzi = trim((string) $word->hanzi);
        $pinyin = trim((string) $word->pinyin);
        $meaning = trim((string) $word->meaning_es);

        if ($hanzi === '' || $pinyin === '' || $meaning === '') {
            continue;
        }

        // Separar los caracteres chinos de la palabra.
        $hanziCharacters = preg_split(
            '//u',
            $hanzi,
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        if ($hanziCharacters === false) {
            continue;
        }

        // Conservar únicamente los caracteres chinos.
        $hanziCharacters = array_values(array_filter(
            $hanziCharacters,
            fn ($char) => preg_match('/\p{Han}/u', $char) === 1
        ));

        if (count($hanziCharacters) === 0) {
            continue;
        }

        // Añadir la palabra completa como opción de práctica.
        $words->push((object) [
            'selection' => 'word:' . $word->id,
            'hanzi' => $hanzi,
            'pinyin' => $pinyin,
            'meaning_es' => $meaning,
            'source_word' => $hanzi,
            'type' => 'word',
        ]);

        // Separar el pinyin para mostrarlo junto a cada carácter.
        $syllables = $this->splitPinyin(
            $pinyin,
            count($hanziCharacters)
        );

        foreach ($hanziCharacters as $index => $character) {
            // No repetir caracteres que ya estén en la colección.
            if ($characters->has($character)) {
                continue;
            }

            $characters->put($character, (object) [
                'selection' => 'char:' . $character,
                'hanzi' => $character,
                'pinyin' => $syllables[$index] ?? '',
                'meaning_es' => $meaning,
                'source_word' => $hanzi,
                'type' => 'char',
            ]);
        }
    }

    // Ordenar los caracteres individuales.
    $characters = $characters->sortKeys()->values();

    // Crear la lista conjunta: palabras completas y caracteres.
    $options = $words
        ->concat($characters)
        ->values();

    // Recuperar la opción elegida por el usuario.
    $requestedSelection = $validated['selection'] ?? null;

    $selectedWord = $requestedSelection
        ? $options->first(
            fn ($item) => $item->selection === $requestedSelection
        )
        : null;

    // Si no hay selección válida, elegir la primera opción.
    if (! $selectedWord && $options->isNotEmpty()) {
        $selectedWord = $options->first();
    }

    return view('strokes.index', [
        'level' => $level,
        'characters' => $characters,
        'words' => $words,
        'options' => $options,
        'selectedWord' => $selectedWord,
    ]);
}

    private function splitPinyin(string $pinyin, int $expectedCount): array
    {
        $normalized = mb_strtolower(trim($pinyin));

        // Elimina espacios y separadores para poder segmentar pinyin unido.
        $normalized = preg_replace('/[\s·\'’-]+/u', '', $normalized) ?? $normalized;

        // Separa las marcas tonales del texto para buscar las sílabas.
        $plain = strtr($normalized, [
            'ā'=>'a','á'=>'a','ǎ'=>'a','à'=>'a',
            'ē'=>'e','é'=>'e','ě'=>'e','è'=>'e',
            'ī'=>'i','í'=>'i','ǐ'=>'i','ì'=>'i',
            'ō'=>'o','ó'=>'o','ǒ'=>'o','ò'=>'o',
            'ū'=>'u','ú'=>'u','ǔ'=>'u','ù'=>'u',
            'ǖ'=>'ü','ǘ'=>'ü','ǚ'=>'ü','ǜ'=>'ü',
            'ń'=>'n','ň'=>'n','ǹ'=>'n',
        ]);

        $length = strlen($plain);
        $memo = [];

        $solve = function (int $position, int $remaining) use (
            &$solve,
            &$memo,
            $plain,
            $length
        ): ?array {
            $key = $position . ':' . $remaining;

            if (array_key_exists($key, $memo)) {
                return $memo[$key];
            }

            if ($remaining === 0) {
                return $memo[$key] = (
                    $position === $length ? [] : null
                );
            }

            for ($size = min(6, $length - $position); $size >= 1; $size--) {
                $candidate = substr($plain, $position, $size);

                if (! in_array($candidate, self::PINYIN_SYLLABLES, true)) {
                    continue;
                }

                $tail = $solve($position + $size, $remaining - 1);

                if ($tail !== null) {
                    return $memo[$key] = array_merge([$candidate], $tail);
                }
            }

            return $memo[$key] = null;
        };

        $plainSyllables = $solve(0, $expectedCount);

        if ($plainSyllables === null) {
            // Si no puede segmentarse con seguridad, no inventa pronunciaciones.
            return array_fill(0, $expectedCount, 'Revisar pinyin');
        }

        // Conserva el pinyin original cuando puede dividirse por separadores.
        $originalSyllables = preg_split(
            '/[\s·\'’-]+/u',
            trim($pinyin),
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        if (
            $originalSyllables !== false &&
            count($originalSyllables) === $expectedCount
        ) {
            return array_values($originalSyllables);
        }

        // Reconstruye cada sílaba desde la cadena original, respetando tonos.
        $result = [];
        $offset = 0;

        foreach ($plainSyllables as $syllable) {
            $targetLength = strlen($syllable);
            $piece = '';
            $plainPiece = '';

            while (
                $offset < mb_strlen($normalized) &&
                strlen($plainPiece) < $targetLength
            ) {
                $char = mb_substr($normalized, $offset, 1);
                $offset++;

                $plainChar = strtr($char, [
                    'ā'=>'a','á'=>'a','ǎ'=>'a','à'=>'a',
                    'ē'=>'e','é'=>'e','ě'=>'e','è'=>'e',
                    'ī'=>'i','í'=>'i','ǐ'=>'i','ì'=>'i',
                    'ō'=>'o','ó'=>'o','ǒ'=>'o','ò'=>'o',
                    'ū'=>'u','ú'=>'u','ǔ'=>'u','ù'=>'u',
                    'ǖ'=>'ü','ǘ'=>'ü','ǚ'=>'ü','ǜ'=>'ü',
                    'ń'=>'n','ň'=>'n','ǹ'=>'n',
                ]);

                $piece .= $char;
                $plainPiece .= $plainChar;
            }

            $result[] = $piece;
        }

        return count($result) === $expectedCount
            ? $result
            : array_fill(0, $expectedCount, 'Revisar pinyin');
    }
}
