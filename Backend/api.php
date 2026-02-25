<?php
header('Content-Type: application/json');
require_once 'config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$user_id = $_POST['user_id'] ?? $_GET['user_id'] ?? 1;

try {
    switch ($action) {
        case 'get_user':
            $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
            $stmt->execute([$user_id]);
            echo json_encode($stmt->fetch());
            break;

        case 'get_experiences':
            $stmt = $pdo->prepare("SELECT * FROM experiences WHERE user_id = ? ORDER BY start_date DESC");
            $stmt->execute([$user_id]);
            echo json_encode($stmt->fetchAll());
            break;

        case 'get_education':
            $stmt = $pdo->prepare("SELECT * FROM education WHERE user_id = ? ORDER BY start_date DESC");
            $stmt->execute([$user_id]);
            echo json_encode($stmt->fetchAll());
            break;

        case 'get_skills':
            $stmt = $pdo->prepare("SELECT * FROM skills WHERE user_id = ? ORDER BY category, skill_name");
            $stmt->execute([$user_id]);
            echo json_encode($stmt->fetchAll());
            break;

        case 'add_experience':
            $stmt = $pdo->prepare("INSERT INTO experiences (user_id, title, company, start_date, end_date, description) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $_POST['title'], $_POST['company'], $_POST['start_date'], $_POST['end_date'], $_POST['description']]);
            echo json_encode(['success' => true]);
            break;

        case 'update_experience':
            $stmt = $pdo->prepare("UPDATE experiences SET title=?, company=?, start_date=?, end_date=?, description=? WHERE experience_id=?");
            $stmt->execute([$_POST['title'], $_POST['company'], $_POST['start_date'], $_POST['end_date'], $_POST['description'], $_POST['id']]);
            echo json_encode(['success' => true]);
            break;

        case 'delete_experience':
            $stmt = $pdo->prepare("DELETE FROM experiences WHERE experience_id=?");
            $stmt->execute([$_POST['id']]);
            echo json_encode(['success' => true]);
            break;

        case 'add_education':
            $stmt = $pdo->prepare("INSERT INTO education (user_id, degree, institution, start_date, end_date) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $_POST['degree'], $_POST['institution'], $_POST['start_date'], $_POST['end_date']]);
            echo json_encode(['success' => true]);
            break;

        case 'update_education':
            $stmt = $pdo->prepare("UPDATE education SET degree=?, institution=?, start_date=?, end_date=? WHERE education_id=?");
            $stmt->execute([$_POST['degree'], $_POST['institution'], $_POST['start_date'], $_POST['end_date'], $_POST['id']]);
            echo json_encode(['success' => true]);
            break;

        case 'delete_education':
            $stmt = $pdo->prepare("DELETE FROM education WHERE education_id=?");
            $stmt->execute([$_POST['id']]);
            echo json_encode(['success' => true]);
            break;

        case 'add_skill':
            $stmt = $pdo->prepare("INSERT INTO skills (user_id, skill_name, level, category) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $_POST['skill_name'], $_POST['level'], $_POST['category']]);
            echo json_encode(['success' => true]);
            break;

        case 'update_skill':
            $stmt = $pdo->prepare("UPDATE skills SET skill_name=?, level=?, category=? WHERE skill_id=?");
            $stmt->execute([$_POST['skill_name'], $_POST['level'], $_POST['category'], $_POST['id']]);
            echo json_encode(['success' => true]);
            break;

        case 'delete_skill':
            $stmt = $pdo->prepare("DELETE FROM skills WHERE skill_id=?");
            $stmt->execute([$_POST['id']]);
            echo json_encode(['success' => true]);
            break;

        case 'update_profile':
            $stmt = $pdo->prepare("UPDATE users SET name=?, first_name=?, email=?, phone=?, photo_url=?, bio=? WHERE user_id=?");
            $stmt->execute([$_POST['name'], $_POST['first_name'], $_POST['email'], $_POST['phone'], $_POST['photo_url'], $_POST['bio'], $user_id]);
            echo json_encode(['success' => true]);
            break;

        default:
            echo json_encode(['error' => 'Action invalide']);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>