<?php
$baglanti = new mysqli("localhost", "root", "", "canli_mac_db");
$baglanti->set_charset("utf8mb4");

$kanallar = $baglanti->query("SELECT * FROM canli_kanallar WHERE aktif_mi = 1 ORDER BY id ASC");

$canli_maclar = $baglanti->query("
    SELECT m.*, t1.ad AS ev_sahibi, t2.ad AS deplasman, l.ad AS lig_adi 
    FROM maclar m
    JOIN takimlar t1 ON m.ev_sahibi_id = t1.id
    JOIN takimlar t2 ON m.deplasman_id = t2.id
    JOIN ligler l ON m.lig_id = l.id
    WHERE m.durum = 'canli' ORDER BY m.id DESC
");

$gecmis_maclar = $baglanti->query("
    SELECT m.*, t1.ad AS ev_sahibi, t2.ad AS deplasman, l.ad AS lig_adi 
    FROM maclar m
    JOIN takimlar t1 ON m.ev_sahibi_id = t1.id
    JOIN takimlar t2 ON m.deplasman_id = t2.id
    JOIN ligler l ON m.lig_id = l.id
    WHERE m.durum = 'bitti' ORDER BY m.id DESC
");

$puan_durumu = $baglanti->query("SELECT * FROM puan_durumu ORDER BY puan DESC, galibiyet DESC");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hamza Spor • Canlı Maçlar & TV</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #0f172a; color: #f8fafc; min-height: 100vh; }
        header { background: #111827; border-bottom: 1px solid #1f2937; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap; }
        .logo { font-size: 24px; font-weight: 900; }
        .logo span { color: #22c55e; }
        .arama-kutusu { flex: 1; max-width: 400px; }
        .arama-kutusu input { width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #334155; background: #1e293b; color: #fff; outline: none; }
        .admin-btn { background: #1e293b; color: #e2e8f0; text-decoration: none; padding: 10px 16px; border-radius: 8px; font-weight: 600; border: 1px solid #334155; }
        .skor-bandi { background: #090d16; border-bottom: 1px solid #1e293b; padding: 10px 30px; display: flex; align-items: center; gap: 15px; overflow-x: auto; font-size: 13px; }
        .skor-etiket { color: #ef4444; font-weight: 800; white-space: nowrap; }
        .skor-item { background: #1e293b; padding: 5px 12px; border-radius: 6px; white-space: nowrap; }
        .skor-item b { color: #22c55e; margin: 0 4px; }
        .container { max-width: 1350px; margin: 25px auto; padding: 0 20px; display: grid; grid-template-columns: 1.2fr 1fr 0.85fr; gap: 20px; align-items: start; }
        @media (max-width: 1000px) { .container { grid-template-columns: 1fr; } }
        .panel { background: #111827; border: 1px solid #1f2937; border-radius: 12px; padding: 18px; }
        .panel-baslik { font-size: 17px; font-weight: 700; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #1f2937; }
        .kart { background: #1e293b; border-radius: 10px; padding: 14px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
        .kart.tv { border-left: 4px solid #22c55e; }
        .kart.canli { border-left: 4px solid #ef4444; }
        .kart.ozet { border-left: 4px solid #3b82f6; }
        .rozet { display: inline-block; font-size: 11px; font-weight: 700; padding: 3px 7px; border-radius: 4px; margin-bottom: 5px; }
        .rozet-tv { background: #14532d; color: #4ade80; }
        .rozet-canli { background: #7f1d1d; color: #fca5a5; }
        .rozet-ozet { background: #1e3a8a; color: #93c5fd; }
        .baslik { font-size: 15px; font-weight: 700; }
        .alt-yazi { font-size: 12px; color: #94a3b8; margin-top: 3px; }
        .skor-kutu { background: #0f172a; color: #4ade80; padding: 2px 7px; border-radius: 4px; margin: 0 5px; }
        .btn { padding: 8px 14px; border-radius: 7px; text-decoration: none; font-weight: 700; font-size: 13px; white-space: nowrap; }
        .btn-tv { background: #22c55e; color: #052e16; }
        .btn-canli { background: #ef4444; color: #fff; }
        .btn-ozet { background: #3b82f6; color: #fff; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { text-align: left; color: #94a3b8; padding: 8px 5px; border-bottom: 1px solid #1f2937; }
        td { padding: 8px 5px; border-bottom: 1px solid #1e293b; }
        .merkez { text-align: center; }
        .puan { font-weight: 800; color: #4ade80; text-align: right; }
    </style>
</head>
<body>

<header>
    <div class="logo">⚽ HAMZA<span>SPOR</span></div>
    <div class="arama-kutusu"><input type="text" id="aramaInput" placeholder="🔍 Kanal veya takım ara..."></div>
    <a href="admin.php" class="admin-btn">⚙️ Yönetim Paneli</a>
</header>

<div class="skor-bandi">
    <span class="skor-etiket">🔴 CANLI SKORLAR:</span>
    <div class="skor-item">Süper Lig: Galatasaray <b>3 - 0</b> Fenerbahçe (MS)</div>
    <div class="skor-item">Süper Lig: Alanyaspor <b>1 - 1</b> Konyaspor (72')</div>
    <div class="skor-item">Süper Lig: Ç. Rizespor <b>1 - 1</b> Kasımpaşa (68')</div>
    <div class="skor-item">Avrupa Ligi: Beşiktaş <b>2 - 1</b> Lyon (MS)</div>
</div>

<div class="container">
    <div class="panel">
        <div class="panel-baslik">🔴 Canlı Kanallar & Maçlar</div>
        <?php if ($kanallar && $kanallar->num_rows > 0): while($k = $kanallar->fetch_assoc()): ?>
            <div class="kart tv aranabilir">
                <div>
                    <span class="rozet rozet-tv">📺 7/24 CANLI TV</span>
                    <div class="baslik"><?php echo htmlspecialchars($k['kanal_adi']); ?></div>
                    <div class="alt-yazi"><?php echo htmlspecialchars($k['aciklama']); ?></div>
                </div>
                <a href="kanal.php?id=<?php echo $k['id']; ?>" class="btn btn-tv">Kanalı İzle</a>
            </div>
        <?php endwhile; endif; ?>

        <?php if ($canli_maclar && $canli_maclar->num_rows > 0): while($m = $canli_maclar->fetch_assoc()): ?>
            <div class="kart canli aranabilir">
                <div>
                    <span class="rozet rozet-canli">CANLI</span>
                    <div class="alt-yazi"><?php echo htmlspecialchars($m['lig_adi']); ?></div>
                    <div class="baslik">
                        <?php echo htmlspecialchars($m['ev_sahibi']); ?>
                        <span class="skor-kutu"><?php echo $m['ev_sahibi_skor'] . " - " . $m['deplasman_skor']; ?></span>
                        <?php echo htmlspecialchars($m['deplasman']); ?>
                    </div>
                </div>
                <a href="izle.php?id=<?php echo $m['id']; ?>" class="btn btn-canli">Canlı İzle</a>
            </div>
        <?php endwhile; endif; ?>
    </div>

    <div class="panel">
        <div class="panel-baslik">🎬 Geçmiş Maçlar & Özetler</div>
        <?php if ($gecmis_maclar && $gecmis_maclar->num_rows > 0): while($g = $gecmis_maclar->fetch_assoc()): ?>
            <div class="kart ozet aranabilir">
                <div>
                    <span class="rozet rozet-ozet">MAÇ SONUCU (MS)</span>
                    <div class="alt-yazi"><?php echo htmlspecialchars($g['lig_adi']); ?></div>
                    <div class="baslik">
                        <?php echo htmlspecialchars($g['ev_sahibi']); ?>
                        <span class="skor-kutu"><?php echo $g['ev_sahibi_skor'] . " - " . $g['deplasman_skor']; ?></span>
                        <?php echo htmlspecialchars($g['deplasman']); ?>
                    </div>
                </div>
                <a href="izle.php?id=<?php echo $g['id']; ?>" class="btn btn-ozet">Özeti İzle</a>
            </div>
        <?php endwhile; else: ?>
            <p class="alt-yazi">Henüz geçmiş maç özeti bulunmuyor.</p>
        <?php endif; ?>
    </div>

    <div class="panel">
        <div class="panel-baslik">🏆 Süper Lig Puan Durumu</div>
        <?php if ($puan_durumu && $puan_durumu->num_rows > 0): ?>
            <table>
                <thead>
                    <tr><th>#</th><th>Takım</th><th class="merkez">O</th><th class="merkez">G</th><th class="merkez">B</th><th class="merkez">M</th><th style="text-align:right;">P</th></tr>
                </thead>
                <tbody>
                    <?php $sira = 1; while($p = $puan_durumu->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $sira++; ?></td>
                        <td><b><?php echo htmlspecialchars($p['takim_adi']); ?></b></td>
                        <td class="merkez"><?php echo $p['oynanan']; ?></td>
                        <td class="merkez"><?php echo $p['galibiyet']; ?></td>
                        <td class="merkez"><?php echo $p['beraberlik']; ?></td>
                        <td class="merkez"><?php echo $p['maglubiyet']; ?></td>
                        <td class="puan"><?php echo $p['puan']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="alt-yazi">Puan durumu verisi bulunamadı.</p>
        <?php endif; ?>
    </div>
</div>

<script>
document.getElementById('aramaInput').addEventListener('keyup', function() {
    let aranan = this.value.toLowerCase();
    document.querySelectorAll('.aranabilir').forEach(function(kart) {
        kart.style.display = kart.innerText.toLowerCase().includes(aranan) ? 'flex' : 'none';
    });
});
</script>
</body>
</html>


