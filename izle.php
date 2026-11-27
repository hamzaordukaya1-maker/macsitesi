<?php
// Veritabanı bağlantısı
$baglanti = new mysqli("localhost", "root", "", "canli_mac_db");
$baglanti->set_charset("utf8mb4");

if ($baglanti->connect_error) {
    die("Bağlantı hatası: " . $baglanti->connect_error);
}

// URL'den gelen maç ID'sini al (Örn: izle.php?id=1)
$mac_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Maç bilgilerini çek
$mac_sorgu = "SELECT 
    m.*, l.ad AS lig, t1.ad AS ev_sahibi, t2.ad AS deplasman
FROM maclar m
JOIN ligler l ON m.lig_id = l.id
JOIN takimlar t1 ON m.ev_sahibi_id = t1.id
JOIN takimlar t2 ON m.deplasman_id = t2.id
WHERE m.id = $mac_id";

$mac_sonuc = $baglanti->query($mac_sorgu);
$mac = $mac_sonuc->fetch_assoc();

if (!$mac) {
    die("Maç bulunamadı. <a href='index.php'>Ana sayfaya dön</a>");
}

// Bu maça ait aktif yayın kaynaklarını çek
$kaynak_sorgu = "SELECT * FROM yayin_kaynaklari WHERE mac_id = $mac_id AND aktif_mi = 1";
$kaynak_sonuc = $baglanti->query($kaynak_sorgu);
$kaynaklar = [];
while ($row = $kaynak_sonuc->fetch_assoc()) {
    $kaynaklar[] = $row;
}

// Seçili kaynağı belirle (varsayılan olarak ilk kaynak)
$secili_index = isset($_GET['kaynak']) ? intval($_GET['kaynak']) : 0;
$aktif_kaynak = isset($kaynaklar[$secili_index]) ? $kaynaklar[$secili_index] : null;
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $mac['ev_sahibi'] . " - " . $mac['deplasman']; ?> Canlı İzle</title>
    <!-- .m3u8 yayınlarını tarayıcıda oynatmak için HLS.js -->
    <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
    <style>
        body { font-family: Arial, sans-serif; background: #121212; color: #fff; padding: 20px; max-width: 900px; margin: auto; }
        .geri-btn { color: #aaa; text-decoration: none; display: inline-block; margin-bottom: 15px; }
        .geri-btn:hover { color: #fff; }
        .skor-paneli { background: #1e1e1e; padding: 20px; border-radius: 10px; text-align: center; margin-bottom: 20px; border-bottom: 3px solid #00ff88; }
        .skor { font-size: 28px; font-weight: bold; color: #00ff88; margin: 10px 0; }
        .oynatici-kutusu { background: #000; border-radius: 10px; overflow: hidden; aspect-ratio: 16/9; display: flex; align-items: center; justify-content: center; }
        video, iframe { width: 100%; height: 100%; border: none; }
        .kaynaklar { margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap; }
        .kaynak-btn { background: #2a2a2a; color: #fff; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; }
        .kaynak-btn.aktif { background: #00ff88; color: #000; font-weight: bold; }
    </style>
</head>
<body>

    <a href="index.php" class="geri-btn">← Tüm Maçlara Dön</a>

    <div class="skor-paneli">
        <div style="color: #aaa; font-size: 14px;"><?php echo $mac['lig']; ?> • <?php echo $mac['dakika']; ?>'</div>
        <div class="skor">
            <?php echo $mac['ev_sahibi']; ?> 
            (<?php echo $mac['ev_sahibi_skor']; ?> - <?php echo $mac['deplasman_skor']; ?>) 
            <?php echo $mac['deplasman']; ?>
        </div>
    </div>

    <div class="oynatici-kutusu">
        <?php if ($aktif_kaynak): ?>
            <?php if (strpos($aktif_kaynak['yayin_url'], '.m3u8') !== false): ?>
                <!-- Eğer link .m3u8 ise HLS Video Oynatıcı aç -->
                <video id="video" controls autoplay muted></video>
                <script>
                    var video = document.getElementById('video');
                    var videoSrc = "<?php echo $aktif_kaynak['yayin_url']; ?>";
                    if (Hls.isSupported()) {
                        var hls = new Hls();
                        hls.loadSource(videoSrc);
                        hls.attachMedia(video);
                    } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                        video.src = videoSrc;
                    }
                </script>
            <?php else: ?>
                <!-- Eğer link normal embed / iframe ise -->
                <iframe src="<?php echo $aktif_kaynak['yayin_url']; ?>" allowfullscreen></iframe>
            <?php endif; ?>
        <?php else: ?>
            <p style="color: #888;">Bu maç için henüz aktif yayın kaynağı eklenmemiş.</p>
        <?php endif; ?>
    </div>

    <div class="kaynaklar">
        <?php foreach ($kaynaklar as $index => $k): ?>
            <a href="izle.php?id=<?php echo $mac_id; ?>&kaynak=<?php echo $index; ?>" 
               class="kaynak-btn <?php echo ($index === $secili_index) ? 'aktif' : ''; ?>">
               📺 <?php echo $k['kaynak_adi']; ?> (<?php echo $k['kalite']; ?>)
            </a>
        <?php endforeach; ?>
    </div>

</body>
</html>
