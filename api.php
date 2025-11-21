<?php
require 'db.php'; // File koneksi database

// Set header JSON
header('Content-Type: application/json');

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'get_products':
        get_products($conn);
        break;

    case 'get_product':
        get_product($conn);
        break;

    case 'add_product':
        add_product($conn);
        break;

    case 'update_product':
        update_product($conn);
        break;

    case 'delete_product':
        delete_product($conn);
        break;

    default:
        echo json_encode(['error' => 'Aksi tidak valid']);
        break;
}


/* ------------------------------
    FUNGSI GET SEMUA PRODUK
--------------------------------*/
function get_products($conn) {
    $sql = "SELECT p.*, c.name AS category 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id";

    $result = $conn->query($sql);
    $products = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $row['id'] = intval($row['id']);
            $row['price'] = floatval($row['price']);
            $products[] = $row;
        }
    }

    echo json_encode($products);
}


/* ------------------------------
    FUNGSI GET 1 PRODUK BY ID
--------------------------------*/
function get_product($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($id <= 0) {
        echo json_encode(['error' => 'ID tidak valid']);
        return;
    }

    $stmt = $conn->prepare(
        "SELECT p.*, c.name AS category 
         FROM products p
         LEFT JOIN categories c ON p.category_id = c.id
         WHERE p.id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    $product = $result->fetch_assoc();
    if ($product) {
        $product['id'] = intval($product['id']);
        $product['price'] = floatval($product['price']);
        echo json_encode($product);
    } else {
        echo json_encode(['error' => 'Produk tidak ditemukan']);
    }

    $stmt->close();
}


/* ------------------------------
     FUNGSI TAMBAH PRODUK
--------------------------------*/
function add_product($conn) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['error' => 'Gunakan POST']);
        return;
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (
        empty($data['title']) ||
        empty($data['price']) ||
        empty($data['description']) ||
        empty($data['category_id']) ||
        empty($data['image'])
    ) {
        http_response_code(400);
        echo json_encode(['error' => 'Semua field wajib diisi']);
        return;
    }

    $stmt = $conn->prepare(
        "INSERT INTO products (title, price, description, category_id, image)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param(
        "sdsss",
        $data['title'],
        $data['price'],
        $data['description'],
        $data['category_id'],
        $data['image']
    );

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['error' => $stmt->error]);
    }

    $stmt->close();
}


/* ------------------------------
      FUNGSI UPDATE PRODUK
--------------------------------*/
function update_product($conn) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['error' => 'Gunakan POST']);
        return;
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (
        empty($data['id']) ||
        empty($data['title']) ||
        empty($data['price']) ||
        empty($data['description']) ||
        empty($data['category_id']) ||
        empty($data['image'])
    ) {
        http_response_code(400);
        echo json_encode(['error' => 'Semua field wajib diisi']);
        return;
    }

    $stmt = $conn->prepare(
        "UPDATE products 
         SET title=?, price=?, description=?, category_id=?, image=? 
         WHERE id=?"
    );

    $stmt->bind_param(
        "sdsssi",
        $data['title'],
        $data['price'],
        $data['description'],
        $data['category_id'],
        $data['image'],
        $data['id']
    );

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => $stmt->error]);
    }

    $stmt->close();
}


/* ------------------------------
     FUNGSI HAPUS PRODUK
--------------------------------*/
function delete_product($conn) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['error' => 'Gunakan POST']);
        return;
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data['id'])) {
        echo json_encode(['error' => 'ID wajib diisi']);
        return;
    }

    $id = intval($data['id']);

    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Produk tidak ditemukan']);
    }

    $stmt->close();
}

$conn->close();
?>
