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
    <title>Edit CV - <?= $user['first_name'] ?> <?= $user['name'] ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="topbar">
        <div class="wrapper">
            <a href="index.html" class="home-btn">Home</a>
            <h1>Edit Mode</h1>
            <div class="menu">
                <a href="#profile">Profile</a>
                <a href="#work">Work</a>
                <a href="#school">School</a>
                <a href="#skills">Skills</a>
                <a href="view.php?user_id=<?= $id ?>" class="view-btn">View</a>
            </div>
        </div>
    </nav>

    <div class="user-switch">
        <a href="edit.php?user_id=1" class="switch-btn <?= $id == 1 ? 'active' : '' ?>">Alexis Chalopin</a>
        <a href="edit.php?user_id=2" class="switch-btn <?= $id == 2 ? 'active' : '' ?>">Yanis Benziane</a>
    </div>

    <div class="wrapper content">
        <section id="profile" class="box">
            <h2>Profile</h2>
            <button class="hide-btn" onclick="toggleBox(this)">−</button>
            <div class="box-content">
                <form id="profile-form" class="form">
                    <input type="text" id="first_name" placeholder="First name" value="<?= $user['first_name'] ?>" required>
                    <input type="text" id="name" placeholder="Last name" value="<?= $user['name'] ?>" required>
                    <input type="email" id="email" placeholder="Email" value="<?= $user['email'] ?>" required>
                    <input type="tel" id="phone" placeholder="Phone" value="<?= $user['phone'] ?>">
                    <input type="text" id="photo_url" placeholder="Photo URL" value="<?= $user['photo_url'] ?>">
                    <input type="text" id="bio" placeholder="Bio" value="<?= $user['bio'] ?>">
                    <button type="submit" class="save-btn">Save</button>
                </form>
            </div>
        </section>

        <section id="work" class="box">
            <h2>Work Experience</h2>
            <button class="hide-btn" onclick="toggleBox(this)">−</button>
            <button class="add-btn" onclick="showAddPopup('work')">+ Add</button>
            <div class="box-content" id="work-list"></div>
        </section>

        <section id="school" class="box">
            <h2>Education</h2>
            <button class="hide-btn" onclick="toggleBox(this)">−</button>
            <button class="add-btn" onclick="showAddPopup('school')">+ Add</button>
            <div class="box-content" id="school-list"></div>
        </section>

        <section id="skills" class="box">
            <h2>Skills</h2>
            <button class="hide-btn" onclick="toggleBox(this)">−</button>
            <button class="add-btn" onclick="showAddPopup('skill')">+ Add</button>
            <div class="box-content" id="skills-list"></div>
        </section>
    </div>

    <div id="popup" class="popup">
        <div class="popup-box">
            <span class="close-popup" onclick="closePopup()">&times;</span>
            <div id="popup-content"></div>
        </div>
    </div>

    <script>
        const userId = <?= $id ?>;
        const pageMode = 'edit';
    </script>
    <script src="script.js"></script>
</body>
</html>