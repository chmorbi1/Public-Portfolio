<?php
require_once 'config.php';

$id = $_GET['user_id'] ?? 1;

$query = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$query->execute([$id]);
$user = $query->fetch();

if (!$user) {
    die("User not found");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - <?= $user['first_name'] ?> <?= $user['name'] ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="topbar">
        <div class="wrapper">
            <a href="index.html" class="home-btn">Home</a>
            <h1><?= $user['first_name'] ?> <?= $user['name'] ?></h1>
            <div class="menu">
                <a href="#profile">Profile</a>
                <a href="#work">Work</a>
                <a href="#school">School</a>
                <a href="#skills">Skills</a>
                <a href="edit.php?user_id=<?= $id ?>" class="edit-btn">Edit</a>
            </div>
        </div>
    </nav>

    <div class="user-switch">
        <a href="view.php?user_id=1" class="switch-btn <?= $id == 1 ? 'active' : '' ?>">Alexis Chalopin</a>
        <a href="view.php?user_id=2" class="switch-btn <?= $id == 2 ? 'active' : '' ?>">Yanis Benziane</a>
    </div>

    <div class="wrapper content">
        <section id="profile" class="box">
            <button class="hide-btn" onclick="toggleBox(this)">−</button>
            <div class="box-content">
                <img src="<?= $user['photo_url'] ?>" alt="photo" class="photo">
                <h2><?= $user['first_name'] ?> <?= $user['name'] ?></h2>
                <p class="bio"><?= $user['bio'] ?></p>
                <p><a href="mailto:<?= $user['email'] ?>"><?= $user['email'] ?></a></p>
                <p><?= $user['phone'] ?></p>
            </div>
        </section>

        <section id="work" class="box">
            <h2>Work Experience</h2>
            <button class="hide-btn" onclick="toggleBox(this)">−</button>
            <div class="box-content" id="work-list"></div>
        </section>

        <section id="school" class="box">
            <h2>Education</h2>
            <button class="hide-btn" onclick="toggleBox(this)">−</button>
            <div class="box-content" id="school-list"></div>
        </section>

        <section id="skills" class="box">
            <h2>Skills</h2>
            <button class="hide-btn" onclick="toggleBox(this)">−</button>
            <div class="box-content" id="skills-list"></div>
        </section>
    </div>

    <script>
        const userId = <?= $id ?>;
        const pageMode = 'view';
    </script>
    <script src="script.js"></script>
</body>
</html>