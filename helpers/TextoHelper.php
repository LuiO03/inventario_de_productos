<?php

class TextoHelper
{
    /**
     * Poner en mayúscula cada palabra
     */
    public static function formatearNombre(string $texto): string
    {
        return ucwords(mb_strtolower(trim($texto)));
    }

    /**
     * Normalizar texto completo a minúsculas
     */
    public static function minusculas(string $texto): string
    {
        return mb_strtolower(trim($texto));
    }

    /**
     * Capitalizar solo la primera letra del texto
     */
    public static function primeraLetraMayuscula(string $texto): string
    {
        return mb_strtoupper(mb_substr($texto, 0, 1)) . mb_substr($texto, 1);
    }

    public static function getIniciales(string $nombreCompleto): string
    {
        // Divide en palabras
        $partes = explode(' ', trim($nombreCompleto));
        $iniciales = '';

        // Tomar la primera letra del nombre
        if (isset($partes[0])) {
            $iniciales .= strtoupper(substr($partes[0], 0, 1));
        }

        // Tomar la primera letra del apellido (si existe)
        if (isset($partes[1])) {
            $iniciales .= strtoupper(substr($partes[1], 0, 1));
        }

        return $iniciales ?: '?'; // fallback en caso extremo
    }

    // =========================
    // ESCAPE DE SALIDA
    // =========================

    public static function escape($valor)
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }

    public static function limpiarCadena($cadena)
    {
        $string = trim(preg_replace(['/\s+/', '/^\s|\s$/'], [' ', ''], $cadena));
        $string = stripslashes($string);
        $string = strip_tags($string);

        $peligros = [
            "/<script\b[^>]*>(.*?)<\/script>/is",
            "/(SELECT|DELETE|INSERT|DROP|COUNT|LIKE)\s+/i",
            "/OR\s+['\"´]?[a-z0-9]+['\"´]?\s*=\s*['\"´]?[a-z0-9]+['\"´]?/i",
            "/--/", "/\^/", "/\[/", "/\]/", "/==/"
        ];

        return preg_replace($peligros, "", $string);
    }

    public static function limpiarTildes($cadena)
    {
        return str_replace(
            ['Á','À','Â','Ä','á','à','ä','â','ª','É','È','Ê','Ë','é','è','ë','ê',
            'Í','Ì','Ï','Î','í','ì','ï','î','Ó','Ò','Ö','Ô','ó','ò','ö','ô',
            'Ú','Ù','Û','Ü','ú','ù','ü','û','Ñ','ñ','Ç','ç',',','.',';',':'],
            ['A','A','A','A','a','a','a','a','a','E','E','E','E','e','e','e','e',
            'I','I','I','I','i','i','i','i','O','O','O','O','o','o','o','o',
            'U','U','U','U','u','u','u','u','N','n','C','c','','','',''],
            $cadena
        );
    }

    public static function sanitizePostHtml(string $html, ?array $allowedTags = null): string
    {
        $defaultAllowed = [
            'strong'    => [],
            'em'        => [],
            'u'         => [],
            'p'         => [],
            'br'        => [],
            'ul'        => [],
            'ol'        => [],
            'li'        => [],
            'blockquote'=> [],
            'span'      => ['class', 'style'],
            'a'         => ['href', 'target', 'rel', 'title'],
        ];

        $allowedTags = $allowedTags ?? $defaultAllowed;

        $escaped = htmlspecialchars($html, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        foreach ($allowedTags as $tag => $attrs) {
            $patternOpen = "/&lt;($tag)(\s+[^&]*?)?&gt;/i";
            $escaped = preg_replace_callback($patternOpen, function ($matches) use ($tag, $attrs) {
                $attrString = '';
                if (!empty($matches[2]) && $attrs) {
                    preg_match_all('/(\w+)="([^"]*)"/', $matches[2], $all);
                    foreach ($all[1] as $i => $attr) {
                        if (in_array(strtolower($attr), $attrs)) {
                            $val = htmlspecialchars($all[2][$i], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                            $attrString .= " $attr=\"$val\"";
                        }
                    }
                }
                return "<$tag$attrString>";
            }, $escaped);

            $patternClose = "/&lt;\/($tag)&gt;/i";
            $escaped = preg_replace($patternClose, "</$1>", $escaped);
        }

        return $escaped;
    }

}
