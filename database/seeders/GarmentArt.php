<?php

namespace Database\Seeders;

/** Ilustrasi produk buatan sendiri (SVG transparan), dipakai sampai foto asli diunggah lewat admin. */
class GarmentArt
{
    private const TORSO = 'M222 110C196 122 168 132 146 142C150 190 158 240 160 290C162 400 158 520 154 640C200 656 400 656 446 640C442 520 438 400 440 290C442 240 450 190 454 142C432 132 404 122 378 110C356 146 244 146 222 110Z';

    private const SHORT_SLEEVE = 'M148 141C112 156 92 184 78 222C62 264 46 308 36 344C66 362 104 374 136 378C144 346 154 318 161 296C160 240 154 188 148 141Z';

    private const LONG_SLEEVE = 'M148 141C110 158 92 200 82 260C66 360 50 470 40 590C64 602 92 606 112 604C126 500 142 390 161 300C160 240 154 188 148 141Z';

    private const SINGLET = 'M214 96L250 96C252 170 276 214 300 214C324 214 348 170 350 96L386 96C386 170 398 236 446 268C440 400 444 520 448 640C400 656 200 656 152 640C156 520 160 400 154 268C202 236 214 170 214 96Z';

    private const SHORTS = 'M170 190C250 200 350 200 430 190C448 300 476 420 492 528C440 548 372 556 322 554C318 490 310 430 300 392C290 430 282 490 278 554C228 556 160 548 108 528C124 420 152 300 170 190Z';

    private const SKIRT = 'M190 190C250 200 350 200 410 190C432 300 476 420 512 520C470 546 400 558 300 558C200 558 130 546 88 520C124 420 168 300 190 190Z';

    public static function svg(string $shape, string $color, string $accent): string
    {
        $piece = fn (string $path) => "<path d=\"$path\" fill=\"$color\"/><path d=\"$path\" fill=\"url(#cahaya)\"/>";
        $pair = fn (string $content) => "<g>$content</g><g transform=\"matrix(-1 0 0 1 600 0)\">$content</g>";
        $stitch = fn (string $path) => "<path d=\"$path\" class=\"jahit\"/>";
        $clip = fn (string $path, string $content) => "<clipPath id=\"badan\"><path d=\"$path\"/></clipPath><g clip-path=\"url(#badan)\">$content</g>";
        $folds = '<g class="lipat"><path d="M176 300C214 380 188 500 210 650"/><path d="M424 330C392 420 418 520 396 650"/><path d="M290 470C312 520 316 580 306 650"/></g>'
            .'<g class="terang"><path d="M200 320C232 400 214 520 234 650"/><path d="M372 340C352 430 372 540 360 650"/></g>';
        $back = '<path d="M222 110C244 100 356 100 378 110C356 146 244 146 222 110Z" fill="'.$color.'"/><path d="M222 110C244 100 356 100 378 110C356 146 244 146 222 110Z" fill="#000" opacity=".42"/><rect x="284" y="108" width="32" height="16" rx="2" fill="#fff" opacity=".85"/>';
        $rib = '<path d="M219 112C242 156 358 156 381 112" fill="none" stroke="'.$color.'" stroke-width="13"/><path d="M219 112C242 156 358 156 381 112" fill="none" stroke="#000" stroke-opacity=".16" stroke-width="13"/>';
        $short = $pair($piece(self::SHORT_SLEEVE).$stitch('M42 330C70 346 106 358 139 362').'<path d="M92 250C112 280 118 320 112 366" class="lipat"/>');
        $long = $pair($piece(self::LONG_SLEEVE).'<path d="M104 240C84 330 96 430 78 590" class="lipat"/><path d="M43 562C66 574 94 578 116 576L112 604C92 606 64 602 40 590Z" fill="#000" opacity=".16"/>');
        $hem = $stitch('M155 622C200 638 400 638 445 622').$stitch('M155 614C200 630 400 630 445 614');
        $seam = $pair('<path d="M148 141C154 188 160 240 161 296" class="kampuh"/>');

        $art = match ($shape) {
            'tee' => $back.$short.$piece(self::TORSO).$clip(self::TORSO, "<path d=\"M100 520L500 400V436L100 556Z\" fill=\"$accent\"/><path d=\"M100 572L500 452V460L100 580Z\" fill=\"$accent\"/>".$folds).$seam.$rib.$hem,
            'boxy' => $back.$short.$piece(self::TORSO).$clip(self::TORSO,
                "<g fill=\"none\" stroke=\"$accent\" stroke-width=\"7\"><rect x=\"212\" y=\"250\" width=\"176\" height=\"264\"/><path d=\"M212 382H388M212 300H388M212 464H388M300 300V464\"/></g><circle cx=\"344\" cy=\"340\" r=\"13\" fill=\"$accent\"/>".$folds).$seam.$rib.$hem,
            'polo' => $back.$short.$piece(self::TORSO).$clip(self::TORSO, $folds).$seam.$hem
                .'<path d="M286 160H314V290H286Z" fill="'.$color.'"/><path d="M286 160H314V290H286Z" fill="#000" opacity=".1"/>'.$stitch('M286 160V290H314V160')
                ."<g fill=\"$accent\"><circle cx=\"300\" cy=\"200\" r=\"5\"/><circle cx=\"300\" cy=\"234\" r=\"5\"/><circle cx=\"300\" cy=\"268\" r=\"5\"/></g>"
                .$pair("<path d=\"M224 100C212 108 206 118 204 128C224 158 250 184 276 202C286 186 294 170 300 152C268 146 240 128 224 100Z\" fill=\"$accent\"/><path d=\"M224 100C212 108 206 118 204 128C224 158 250 184 276 202C286 186 294 170 300 152C268 146 240 128 224 100Z\" fill=\"url(#cahaya)\"/>".$stitch('M212 128C232 154 254 176 274 190')),
            'singlet' => '<path d="M250 98C270 134 330 134 350 98C348 172 324 216 300 216C276 216 252 172 250 98Z" fill="'.$color.'"/><path d="M250 98C270 134 330 134 350 98C348 172 324 216 300 216C276 216 252 172 250 98Z" fill="#000" opacity=".42"/>'
                .$piece(self::SINGLET).$clip(self::SINGLET, "<path d=\"M120 330H480V372H120Z\" fill=\"$accent\"/><path d=\"M120 384H480V392H120Z\" fill=\"$accent\"/>".$folds)
                .$stitch('M244 100C246 176 272 224 300 224C328 224 354 176 356 100').$pair($stitch('M221 100C221 176 210 244 160 276')).$hem,
            'shorts' => $piece(self::SHORTS).$clip(self::SHORTS, $pair("<path d=\"M150 190H188C176 300 160 420 142 560H90Z\" fill=\"$accent\"/>".'<path d="M196 240C214 330 190 440 214 556" class="lipat"/><path d="M296 392C262 372 236 352 214 318" class="lipat"/>').'<path d="M170 190C250 200 350 200 430 190L438 228C350 240 250 240 162 228Z" fill="#000" opacity=".2"/>')
                .$stitch('M165 222C250 234 350 234 435 222').'<path d="M300 236V392" class="kampuh"/>'.$pair($stitch('M111 514C164 534 228 542 279 540')).'<path d="M288 214C282 250 276 270 282 300M310 214C318 244 322 262 314 288" fill="none" stroke="#f4f6f8" stroke-width="5" stroke-linecap="round"/>',
            'skirt' => $piece(self::SKIRT).$clip(self::SKIRT, implode('', array_map(
                fn (int $i) => sprintf('<path d="M%d 226L%d 570H%dL%d 226Z" fill="#000" opacity=".16"/>', 196 + $i * 30, 96 + $i * 58, 122 + $i * 58, 210 + $i * 30), range(0, 6)))
                ."<path d=\"M180 180H420V232H176Z\" fill=\"$accent\"/><path d=\"M180 180H420V232H176Z\" fill=\"url(#cahaya)\"/>").$stitch('M184 224C250 234 350 234 416 224').$stitch('M92 510C134 534 200 546 300 546C400 546 466 534 508 510'),
            'crew' => $back.$long.$piece(self::TORSO).$clip(self::TORSO, "<path d=\"M272 262H328V290H272Z\" fill=\"$accent\"/>".$folds.'<path d="M140 598C200 616 400 616 460 598V670H140Z" fill="#000" opacity=".16"/>').$seam.$rib.$stitch('M155 600C200 617 400 617 445 600'),
            'jacket' => $long.$piece(self::TORSO).$clip(self::TORSO, "<path d=\"M130 130L300 300L470 130V270L300 440L130 270Z\" fill=\"$accent\"/>".$folds).$seam
                .'<path d="M222 112C222 88 226 70 234 58C270 70 330 70 366 58C374 70 378 88 378 112C356 150 244 150 222 112Z" fill="'.$color.'"/><path d="M222 112C222 88 226 70 234 58C270 70 330 70 366 58C374 70 378 88 378 112C356 150 244 150 222 112Z" fill="#000" opacity=".2"/>'
                .'<path d="M300 68V648" stroke="#000" stroke-opacity=".45" stroke-width="7"/><path d="M300 68V648" stroke="#fff" stroke-opacity=".6" stroke-width="2.5" stroke-dasharray="4 4"/><rect x="294" y="150" width="12" height="30" rx="4" fill="#f4f6f8"/>'
                .$pair('<path d="M196 480L238 560" stroke="#000" stroke-opacity=".5" stroke-width="5" stroke-linecap="round"/>').$hem,
        };

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 720"><defs><linearGradient id="cahaya" x1="0" y1="0" x2="1" y2=".5"><stop offset="0" stop-color="#fff" stop-opacity=".24"/><stop offset=".45" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".26"/></linearGradient><filter id="halus" x="-50%" y="-20%" width="200%" height="140%"><feGaussianBlur stdDeviation="7"/></filter></defs>'
            .'<style>.lipat,.terang{fill:none;stroke:#000;stroke-opacity:.2;stroke-width:15;stroke-linecap:round;filter:url(#halus)}.terang{stroke:#fff;stroke-opacity:.16}.jahit{fill:none;stroke:'.($color === '#22262b' ? '#fff' : '#000').';stroke-opacity:.34;stroke-width:1.8;stroke-dasharray:6 4}.kampuh{fill:none;stroke:#000;stroke-opacity:.3;stroke-width:2.5}</style>'
            .$art.'</svg>';
    }
}
