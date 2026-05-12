<?php
$redes = [
    "Instagram" => [
        "url" => "https://www.instagram.com/alvaroortega7460/",
        "icono" => "https://img.icons8.com/ios-filled/50/ffffff/instagram-new.png",
        "clase" => "instagram"
    ],
    "TikTok" => [
        "url" => "https://www.tiktok.com/@alvaroortega237",
        "icono" => "https://img.icons8.com/ios-filled/50/ffffff/tiktok.png",
        "clase" => "tiktok"
    ],
    "Discord" => [
        "url" => "https://discord.com/users/alvaroo0247",
        "icono" => "https://img.icons8.com/ios-filled/50/ffffff/discord-logo.png",
        "clase" => "discord"
    ],
    "Twitch" => [
        "url" => "https://www.twitch.tv/alvaro30813",
        "icono" => "https://img.icons8.com/ios-filled/50/ffffff/twitch.png",
        "clase" => "twitch"
    ],
    "YouTube" => [
        "url" => "https://www.youtube.com/@Fornitegamer319",
        "icono" => "https://img.icons8.com/ios-filled/50/ffffff/youtube-play.png",
        "clase" => "youtube"
    ]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Redes Sociales</title>
    <link rel="stylesheet" href="redeSociales.css">
</head>
<body>
    <div class="overlay">
        <h1>Mis Redes Sociales</h1>

        <?php foreach ($redes as $nombre => $data): ?>
            <a class="btn-red <?= $data['clase'] ?>" href="<?= $data['url'] ?>" target="_blank">
                <img src="<?= $data['icono'] ?>" class="icono"> <?= $nombre ?>
            </a>
        <?php endforeach; ?>

    </div>
</body>
</html>
