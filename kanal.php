<?php
$baglanti = new mysqli("localhost", "root", "", "canli_mac_db");
$baglanti->set_charset("utf8mb4");

$kanal_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$kanal = $baglanti->query("SELECT * FROM canli_kanallar WHERE id = $kanal_id AND aktif_mi = 1")->fetch_assoc();

if (!$kanal) {
    die("Kanal bulunamadı. <a href='index.php'>Ana sayfaya dön</a>");
}

// Diğer kanalları da altta hızlı geçiş için çek
$diger_kanallar = $baglanti->query("SELECT * FROM canli_kanallar WHERE aktif_mi = 1");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $kanal['kanal_adi']; ?> Canlı İzle • Hamza Spor</title>
    <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top, #1e293b 0%, #0f172a 60%, #090d16 100%);
            color: #f8fafc;
            min-height: 100vh;
            padding: 25px;
        }
        .container { max-width: 960px; margin: auto; }
        .geri-btn { color: #94a3b8; text-decoration: none; display: inline-block; margin-bottom: 18px; font-weight: 600; }
        .geri-btn:hover { color: #fff; }
        .baslik-kutu {
            background: rgba(30, 41, 59, 0.7);
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 18px;
            border-left: 4px solid #ef4444;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .canli-rozet { background: #ef4444; color: #fff; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; }
        .oynatici {
            background: #000;
            border-radius: 14px;
            overflow: hidden;
            aspect-ratio: 16/9;
            box-shadow: 0 15px 40px rgba(0,0,0,0.6);
            border: 1px solid rgba(255,255,255,0.1);
        }
        video, iframe { width: 100%; height: 100%; border: none; }
        .kanal-listesi { margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
        .kanal-btn {
            background: rgba(30, 41, 59, 0.8);
            color: #e2e8f0;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .kanal-btn.aktif { background: #22c55e; color: #000; border-color: #22c55e; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="geri-btn">← Hamza Spor Ana Sayfaya Dön</a>

        <div class="baslik-kutu">
            <div>
                <h2>📺 <?php echo $kanal['kanal_adi']; ?></h2>
                <div style="color: #94a3b8; font-size: 13px; margin-top: 4px;"><?php echo $kanal['aciklama']; ?></div>
            </div>
            <span class="canli-rozet">● CANLI YAYIN</span>
        </div>

        <div class="oynatici">
            <?php if (strpos($kanal['yayin_url'], 'youtube.com') === false && strpos($kanal['yayin_url'], 'youtu.be') === false): ?>
                <video id="video" controls autoplay muted></video>
                <script>
                    var video = document.getElementById('video');
                    var videoSrc = "<?php echo trim($kanal['yayin_url']); ?>";
                    if (Hls.isSupported()) {
                        var hls = new Hls();
                        hls.loadSource(videoSrc);
                        hls.attachMedia(video);
                    } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                        video.src = videoSrc;
                    }
                </script>
            <?php else: ?>
                <iframe src="<?php echo trim($kanal['yayin_url']); ?>" allowfullscreen></iframe>
            <?php endif; ?>
        </div>

        <div class="kanal-listesi">
            <?php while($k = $diger_kanallar->fetch_assoc()): ?>
                <a href="kanal.php?id=<?php echo $k['id']; ?>" class="kanal-btn <?php echo ($k['id'] == $kanal_id) ? 'aktif' : ''; ?>">
                    📺 <?php echo $k['kanal_adi']; ?>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>