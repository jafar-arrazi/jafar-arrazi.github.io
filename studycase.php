<?php
$nama = "Mochammad Jafar Arrazi";
$nim = "102022400045";
$fakultas = "Fakultas Rekayasa Industri";
$prodi = "Sistem Informasi";

$github = "https://github.com/jafar-arrazi";
$ig = "https://www.instagram.com/jafarr_azi/";
$linkedin = "https://www.linkedin.com/in/jafar-nichol-3a6662307/";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Personal Web - <?php echo $nama; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <img src= "assets/poto no dasi (1)" alt="Foto Profil" class="profile-pic">

    <div class="info">
        <?php
        echo "<h2>$nama</h2>";
        echo "<p>$nim | $fakultas | $prodi</p>";
        ?>
    </div>

    <div class="social-icons">
        <a href="<?php echo $github; ?>" target="_blank">GitHub</a>
        <a href="<?php echo $ig; ?>" target="_blank">IG</a>
        <a href="<?php echo $linkedin; ?>" target="_blank">in</a>
    </div>
</body>
</html>