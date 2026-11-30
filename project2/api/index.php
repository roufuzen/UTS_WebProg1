<?php
// CRUD API Touring - Rideventure
// Endpoint: /api/touring  dan  /api/touring/{id}
require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

function respond(int $code, $data): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
}

function validate(array $in, bool $partialOk = false): array {
    $required = ['title','meeting_point','destination','route','event_date','price','description'];
    $errors = [];
    foreach ($required as $f) {
        if (!$partialOk && (!isset($in[$f]) || trim((string)$in[$f]) === '')) {
            $errors[$f] = "$f wajib diisi";
        }
    }
    if (isset($in['event_date']) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$in['event_date'])) {
        $errors['event_date'] = 'format harus YYYY-MM-DD';
    }
    if (isset($in['price']) && (!is_numeric($in['price']) || $in['price'] < 0)) {
        $errors['price'] = 'harus berupa angka >= 0';
    }
    return $errors;
}

$fields = ['title','meeting_point','destination','route','event_date','price','description','image','status'];

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') respond(204, null);

// Ambil id dari PATH_INFO (/api/index.php/touring/3), query (?id=3) atau URL rapi via .htaccess
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$segments = explode('/', $path);
$pos = array_search('touring', $segments);
$id = ($pos !== false && isset($segments[$pos + 1]) && ctype_digit($segments[$pos + 1]))
    ? (int)$segments[$pos + 1]
    : (isset($_GET['id']) && ctype_digit((string)$_GET['id']) ? (int)$_GET['id'] : null);

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) $input = $_POST;

try {
    $db = getConnection();
    $method = $_SERVER['REQUEST_METHOD'];

    switch ($method) {
        case 'GET':
            if ($id) {
                $st = $db->prepare('SELECT * FROM touring WHERE id = ?');
                $st->execute([$id]);
                $row = $st->fetch();
                if (!$row) respond(404, ['success' => false, 'message' => 'Data tidak ditemukan']);
                respond(200, ['success' => true, 'data' => $row]);
            }
            $rows = $db->query('SELECT * FROM touring ORDER BY id')->fetchAll();
            respond(200, ['success' => true, 'count' => count($rows), 'data' => $rows]);

        case 'POST':
            $errors = validate($input);
            if ($errors) respond(422, ['success' => false, 'message' => 'Validasi gagal', 'errors' => $errors]);
            $st = $db->prepare('INSERT INTO touring (title, meeting_point, destination, route, event_date, price, description, image, status)
                                VALUES (?,?,?,?,?,?,?,?,?)');
            $st->execute([
                $input['title'], $input['meeting_point'], $input['destination'], $input['route'],
                $input['event_date'], (int)$input['price'], $input['description'],
                $input['image'] ?? null, $input['status'] ?? 'upcoming',
            ]);
            $newId = (int)$db->lastInsertId();
            $st = $db->prepare('SELECT * FROM touring WHERE id = ?');
            $st->execute([$newId]);
            respond(201, ['success' => true, 'message' => 'Data berhasil ditambahkan', 'data' => $st->fetch()]);

        case 'PUT':
            if (!$id) respond(400, ['success' => false, 'message' => 'ID diperlukan: PUT /api/touring/{id}']);
            $st = $db->prepare('SELECT * FROM touring WHERE id = ?');
            $st->execute([$id]);
            $old = $st->fetch();
            if (!$old) respond(404, ['success' => false, 'message' => 'Data tidak ditemukan']);
            $errors = validate($input, true);
            if ($errors) respond(422, ['success' => false, 'message' => 'Validasi gagal', 'errors' => $errors]);
            $new = $old;
            foreach ($fields as $f) if (array_key_exists($f, $input)) $new[$f] = $input[$f];
            $st = $db->prepare('UPDATE touring SET title=?, meeting_point=?, destination=?, route=?, event_date=?, price=?, description=?, image=?, status=? WHERE id=?');
            $st->execute([
                $new['title'], $new['meeting_point'], $new['destination'], $new['route'],
                $new['event_date'], (int)$new['price'], $new['description'], $new['image'], $new['status'], $id,
            ]);
            $new['id'] = $id;
            respond(200, ['success' => true, 'message' => 'Data berhasil diubah', 'data' => $new]);

        case 'DELETE':
            if (!$id) respond(400, ['success' => false, 'message' => 'ID diperlukan: DELETE /api/touring/{id}']);
            $st = $db->prepare('DELETE FROM touring WHERE id = ?');
            $st->execute([$id]);
            if ($st->rowCount() === 0) respond(404, ['success' => false, 'message' => 'Data tidak ditemukan']);
            respond(200, ['success' => true, 'message' => 'Data berhasil dihapus']);

        default:
            respond(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
    }
} catch (PDOException $e) {
    respond(500, ['success' => false, 'message' => 'Database error', 'detail' => $e->getMessage()]);
}
