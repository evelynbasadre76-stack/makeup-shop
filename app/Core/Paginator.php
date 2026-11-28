<?php
/**
 * Calcula los datos de paginación a partir del parámetro ?pagina= de la URL.
 * Los modelos usan 'porPagina' y 'offset' (siempre enteros) para el LIMIT.
 */
class Paginator {
    public static function make($total, $porPagina = 10) {
        $total      = max(0, (int) $total);
        $porPagina  = max(1, (int) $porPagina);
        $paginas    = max(1, (int) ceil($total / $porPagina));
        $pagina     = isset($_GET['pagina']) && is_string($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
        $pagina     = min(max(1, $pagina), $paginas);

        return [
            'pagina'    => $pagina,
            'paginas'   => $paginas,
            'total'     => $total,
            'porPagina' => $porPagina,
            'offset'    => ($pagina - 1) * $porPagina,
        ];
    }
}
