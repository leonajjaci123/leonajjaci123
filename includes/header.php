<?php
// Header configuration
$site_name = 'VeloraCraft';
$site_description = 'เซิร์ฟเวอร์ Minecraft สุดอลังการ';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $site_description; ?>">
    <title><?php echo ($page == 'home') ? $site_name : ucfirst($page) . ' - ' . $site_name; ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/responsive.css">
</head>
<body>
    <nav class="navbar" aria-label="Navigation">
        <div class="nav-container">
            <a href="/" class="nav-logo">🎮 <?php echo $site_name; ?></a>
            <ul class="nav-menu">
                <li><a href="/" class="nav-link <?php echo ($page == 'home') ? 'active' : ''; ?>">หน้าหลัก</a></li>
                <li><a href="/support.php" class="nav-link <?php echo ($page == 'support') ? 'active' : ''; ?>">ช่วยเหลือ</a></li>
                <li><a href="/vote.php" class="nav-link <?php echo ($page == 'vote') ? 'active' : ''; ?>">โหวต</a></li>
                <li><a href="/apply.php" class="nav-link <?php echo ($page == 'apply') ? 'active' : ''; ?>">สมัครทีมงาน</a></li>
            </ul>
        </div>
    </nav>