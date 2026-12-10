<?php

namespace App\Utils;

class Commons
{

    /**
     * Converts any string into a slug. It tries to keep special letters instead of removing them.
     */
    public static function slugify($string): string
    {
        $table = [
            'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A', 'Æ' => 'A',
            'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'æ' => 'a',
            'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
            'Ì' => 'I', 'Í' => 'I', 'Î' => 'I', 'Ï' => 'I', 'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
            'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O', 'Ø' => 'O',
            'ð' => 'o', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ø' => 'o',
            'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U', 'ù' => 'u', 'ú' => 'u', 'û' => 'u',
            'þ' => 'b', 'Þ' => 'B', 'Ç' => 'C', 'Č' => 'C', 'č' => 'c', 'Ć' => 'C', 'ć' => 'c', 'ç' => 'c',
            'Đ' => 'Dj', 'đ' => 'dj', 'Ñ' => 'N', 'ñ' => 'n', 'Ŕ' => 'R', 'ŕ' => 'r', 'Š' => 'S', 'š' => 's', 'ß' => 'Ss',
            'Ý' => 'Y', 'ý' => 'y', 'ÿ' => 'y', 'Ž' => 'Z', 'ž' => 'z',
            '/' => '-', ' ' => '-', '&' => '-', ';' => '-',
        ];

        // -- Remove duplicated spaces
        $stripped = preg_replace(['/\s{2,}/', '/[\t\n]/'], ' ', $string);

        // -- Returns the slug
        return strtolower(strtr(strip_tags($stripped), $table));
    }

}
