<?php
header('Content-Type: application/json');
include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

// 1. GET: Projeleri Listele (Galeri ve Admin için)
if ($method === 'GET') {
    // Kategorileriyle birlikte projeleri çek
    $sql = "SELECT p.*, c.name as category_name FROM projects p 
            LEFT JOIN categories c ON p.category_id = c.id 
            ORDER BY p.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($projects);
    exit;
}

// 2. POST: Yeni Proje Ekle (Admin Paneli)
if ($method === 'POST') {
    if (isset($_POST['title']) && isset($_FILES['image'])) {
        $title = $_POST['title'];
        $categoryId = $_POST['category_id']; // ID olarak gelmeli
        $desc = $_POST['description'];
        $refNo = $_POST['ref_no'];

        // Resim Yükleme İşlemi
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            // DB'ye Kaydet
            $sql = "INSERT INTO projects (category_id, title, description, image_path, ref_no) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$categoryId, $title, $desc, $targetFilePath, $refNo]);

            echo json_encode(['status' => 'success', 'message' => 'Proje eklendi']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Resim yüklenemedi']);
        }
    }
    exit;
}

// 3. DELETE: Proje Sil (Admin Paneli)
if ($method === 'DELETE') {
    // URL'den ID'yi al (api.php?id=5)
    $id = $_GET['id'] ?? null;

    if ($id) {
        // Önce resim yolunu bulup dosyayı silelim
        $stmt = $pdo->prepare("SELECT image_path FROM projects WHERE id = ?");
        $stmt->execute([$id]);
        $project = $stmt->fetch();

        if ($project && file_exists($project['image_path'])) {
            unlink($project['image_path']); // Dosyayı sil
        }

        // Kaydı sil
        $delStmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
        $delStmt->execute([$id]);
        echo json_encode(['status' => 'success']);
    }
    exit;
}
