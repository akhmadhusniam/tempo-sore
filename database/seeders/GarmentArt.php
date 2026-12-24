<?php

namespace Database\Seeders;

/** Ilustrasi produk buatan sendiri (SVG), dipakai sampai foto asli diunggah lewat admin. */
class GarmentArt
{
    private const TEE = 'M215 170L130 215L75 345L160 380L180 330V610Q300 630 420 610V330L440 380L525 345L470 215L385 170Q300 235 215 170Z';

    private const LONG = 'M215 170L135 210L70 560L135 575L180 350V600Q300 618 420 600V350L465 575L530 560L465 210L385 170Q300 225 215 170Z';

    private const NECK = '<path d="M215 170Q300 188 385 170Q300 235 215 170Z" fill="#000" opacity=".28"/>';

    public static function svg(string $shape, string $color, string $accent, string $background): string
    {
        $line = 'fill="none" stroke="'.($color === '#1d1f1e' ? '#fff' : '#000').'" stroke-opacity=".24" stroke-width="3"';
        $body = fn (string $path) => "<path d=\"$path\" fill=\"$color\"/>";
        $sleeves = "<path d=\"M180 330L192 240M420 330L408 240\" $line/>";

        $art = match ($shape) {
            'tee' => $body(self::TEE).self::NECK.$sleeves."<path d=\"M180 590Q300 610 420 590\" $line/><path d=\"M180 470L420 400V430L180 500Z\" fill=\"$accent\"/>",
            'boxy' => $body(self::TEE).self::NECK.$sleeves."<path d=\"M235 400A65 65 0 0 1 365 400Z\" fill=\"$accent\"/><path d=\"M235 416H365M245 432H355M258 448H342\" stroke=\"$accent\" stroke-width=\"6\"/>",
            'polo' => $body(self::TEE).$sleeves."<path d=\"M215 170L285 255L300 225L315 255L385 170L362 148Q300 172 238 148Z\" fill=\"$accent\"/><path d=\"M288 246V335H312V246\" $line/><circle cx=\"300\" cy=\"275\" r=\"4\" fill=\"$accent\"/><circle cx=\"300\" cy=\"308\" r=\"4\" fill=\"$accent\"/>",
            'singlet' => $body('M220 150H255Q262 262 300 262Q338 262 345 150H380Q385 275 430 310L420 610Q300 630 180 610L170 310Q215 275 220 150Z')
                ."<path d=\"M172 360L428 360L427 392L173 392Z\" fill=\"$accent\"/><path d=\"M180 590Q300 610 420 590\" $line/>",
            'shorts' => $body('M185 230H415L465 520L325 535L300 370L275 535L135 520Z')
                ."<path d=\"M185 230H415L421 264H179Z\" fill=\"#000\" opacity=\".18\"/><path d=\"M180 264L135 520L165 523L204 264ZM420 264L465 520L435 523L396 264Z\" fill=\"$accent\"/><path d=\"M300 264V370\" $line/>",
            'skirt' => $body('M205 230H395L485 520Q300 562 115 520Z')
                ."<path d=\"M205 230H395L404 262H196Z\" fill=\"$accent\"/><path d=\"M225 262L175 532M262 262L238 543M300 262V545M338 262L362 543M375 262L425 532\" $line/>",
            'crew' => $body(self::LONG).self::NECK.$sleeves."<path d=\"M180 565Q300 583 420 565M78 520L143 535M522 520L457 535\" $line/><path d=\"M270 330A30 30 0 0 1 330 330Z\" fill=\"$accent\"/>",
            'jacket' => $body(self::LONG)."<path d=\"M180 350V230L300 330L420 230V350L300 440Z\" fill=\"$accent\"/><path d=\"M215 170L238 130H362L385 170Q300 225 215 170Z\" fill=\"$color\"/><path d=\"M215 170Q300 225 385 170M300 132V608M205 500L250 540M395 500L350 540\" $line/>",
        };

        return "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 600 750\"><rect width=\"600\" height=\"750\" fill=\"$background\"/>$art</svg>";
    }
}
