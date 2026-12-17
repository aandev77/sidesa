<?php
/* Fungsi bantu: diagram (SVG murni, tanpa library/CDN) dan pagination. */

/** Diagram donat. $items = [['label'=>..., 'nilai'=>..., 'warna'=>'#hex'], ...] */
function chart_donut(array $items, string $judulTengah = 'Total'): string
{
    $total = 0;
    foreach ($items as $it) { $total += $it['nilai']; }

    $svg  = '<svg viewBox="0 0 42 42" style="width:100%;max-width:170px" role="img">';
    $svg .= '<circle cx="21" cy="21" r="15.9155" fill="none" stroke="rgba(128,128,128,.2)" stroke-width="6"/>';
    $offset = 25; // mulai dari jam 12
    if ($total > 0) {
        foreach ($items as $it) {
            if ($it['nilai'] <= 0) { continue; }
            $pct = $it['nilai'] / $total * 100;
            $svg .= '<circle cx="21" cy="21" r="15.9155" fill="none" stroke="' . $it['warna'] . '" stroke-width="6"'
                . ' stroke-dasharray="' . round($pct, 3) . ' ' . round(100 - $pct, 3) . '" stroke-dashoffset="' . round($offset, 3) . '">'
                . '<title>' . h($it['label']) . ': ' . $it['nilai'] . '</title></circle>';
            $offset -= $pct;
        }
    }
    $svg .= '<text x="21" y="21" text-anchor="middle" font-size="7" font-weight="700" fill="currentColor">' . $total . '</text>';
    $svg .= '<text x="21" y="26.5" text-anchor="middle" font-size="3" fill="currentColor" opacity=".7">' . h($judulTengah) . '</text>';
    $svg .= '</svg>';

    $leg = '<ul class="list-unstyled mb-0 small w-100 mt-3" style="min-height:6.5rem">';
    foreach ($items as $it) {
        $pct = $total > 0 ? round($it['nilai'] / $total * 100) : 0;
        $leg .= '<li class="d-flex align-items-center mb-1"><span style="width:12px;height:12px;border-radius:3px;background:' . $it['warna'] . ';display:inline-block" class="me-2"></span>'
            . '<span class="flex-grow-1">' . h($it['label']) . '</span><b>' . $it['nilai'] . '</b><span class="text-secondary ms-2">(' . $pct . '%)</span></li>';
    }
    $leg .= '</ul>';

    return '<div class="d-flex flex-column align-items-center">' . $svg . $leg . '</div>';
}

/** Diagram batang vertikal. */
function chart_bar(array $labels, array $values, string $warna = '#198754'): string
{
    $n = max(1, count($values));
    $W = 420; $H = 220; $kiri = 30; $bawah = 28; $atas = 22; $kanan = 8;
    $max = max(1, max($values ?: [0]));
    $top = max(4, (int) ceil($max / 4) * 4);
    $areaH = $H - $atas - $bawah;
    $slot = ($W - $kiri - $kanan) / $n;
    $bw = min(46, $slot * 0.55);

    $svg = '<svg viewBox="0 0 ' . $W . ' ' . $H . '" style="width:100%;height:auto" role="img" font-size="11">';
    for ($i = 0; $i <= 4; $i++) {
        $y = $atas + $areaH - ($areaH * $i / 4);
        $svg .= '<line x1="' . $kiri . '" x2="' . ($W - $kanan) . '" y1="' . $y . '" y2="' . $y . '" stroke="rgba(128,128,128,.25)"/>';
        $svg .= '<text x="' . ($kiri - 6) . '" y="' . ($y + 4) . '" text-anchor="end" fill="currentColor" opacity=".6">' . round($top * $i / 4, 1) . '</text>';
    }
    foreach ($values as $i => $v) {
        $bh = $areaH * $v / $top;
        $x = $kiri + $slot * $i + ($slot - $bw) / 2;
        $y = $atas + $areaH - $bh;
        $svg .= '<rect x="' . round($x, 1) . '" y="' . round($y, 1) . '" width="' . round($bw, 1) . '" height="' . round($bh, 1) . '" rx="3" fill="' . $warna . '"><title>' . h($labels[$i]) . ': ' . $v . '</title></rect>';
        $svg .= '<text x="' . round($x + $bw / 2, 1) . '" y="' . round($y - 5, 1) . '" text-anchor="middle" font-weight="600" fill="currentColor">' . $v . '</text>';
        $svg .= '<text x="' . round($x + $bw / 2, 1) . '" y="' . ($H - 9) . '" text-anchor="middle" fill="currentColor" opacity=".75">' . h($labels[$i]) . '</text>';
    }
    return $svg . '</svg>';
}

/** Diagram batang horizontal (HTML). $items = [label => nilai] */
function chart_hbar(array $items, string $warna = 'success'): string
{
    if (count($items) == 0) { return '<p class="text-secondary text-center my-4">Belum ada data.</p>'; }
    $max = max($items);
    $out = '';
    foreach ($items as $label => $v) {
        $pct = $max > 0 ? round($v / $max * 100) : 0;
        $out .= '<div class="mb-3"><div class="d-flex justify-content-between small mb-1"><span>' . h($label) . '</span><b>' . $v . '</b></div>'
            . '<div class="progress" style="height:10px"><div class="progress-bar bg-' . $warna . '" style="width:' . $pct . '%"></div></div></div>';
    }
    return $out;
}

/** Hitung halaman. Return [halaman, offset, jumlahHalaman] */
function pg_hitung(int $total, int $per = 10): array
{
    $pages = max(1, (int) ceil($total / $per));
    $hal = min(max(1, (int) ($_GET['hal'] ?? 1)), $pages);
    return [$hal, ($hal - 1) * $per, $pages];
}

/** Tampilkan navigasi halaman (mempertahankan filter/pencarian di URL). */
function pg_tampil(int $hal, int $pages): void
{
    if ($pages <= 1) { return; }
    $link = function ($p, $label, $aktif = false, $mati = false) {
        $q = $_GET; $q['hal'] = $p;
        return '<li class="page-item' . ($aktif ? ' active' : '') . ($mati ? ' disabled' : '') . '"><a class="page-link" href="./?' . h(http_build_query($q)) . '">' . $label . '</a></li>';
    };
    echo '<nav><ul class="pagination pagination-sm justify-content-center mb-0">';
    echo $link($hal - 1, '&laquo;', false, $hal <= 1);
    for ($i = 1; $i <= $pages; $i++) {
        if ($i == 1 || $i == $pages || abs($i - $hal) <= 2) { echo $link($i, $i, $i == $hal); }
        elseif (abs($i - $hal) == 3) { echo '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>'; }
    }
    echo $link($hal + 1, '&raquo;', false, $hal >= $pages);
    echo '</ul></nav>';
}

/** Ringkasan "Menampilkan a-b dari total". */
function pg_info(int $offset, int $jumlahTampil, int $total): string
{
    if ($total == 0) { return ''; }
    return 'Menampilkan <b>' . ($offset + 1) . '&ndash;' . ($offset + $jumlahTampil) . '</b> dari <b>' . $total . '</b> data';
}
