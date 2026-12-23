<?php
require_once __DIR__ . '/../../common/control/auth.php';
$admin = findora_require_role('moderator');
require_once __DIR__ . '/../model/AdminModel.php';
$db = findora_db();
$model = new AdminModel($db);
$appearance = $model->getModeratorSettings((int) ($_SESSION['findora_user']['user_id'] ?? 0));
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';
        if (
            mb_strlen($_POST['category_name'] ?? '') > 100 ||
            mb_strlen($_POST['description'] ?? '') > 255
        ) {
            throw new RuntimeException('Category name or description too long.');
        }
        if ($action === 'add_category') {
            $name = trim($_POST['category_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            if ($name === '' || mb_strlen($name) > 100) {
                throw new RuntimeException('Enter a category name of 1 to 100 characters.');
            }
            $model->addCategory($name, $description);
            $message = 'Category added.';
        } elseif ($action === 'update_category') {
            $id = (int) ($_POST['id'] ?? 0);
            $name = trim($_POST['category_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $active = (int) ($_POST['is_active'] ?? 0);
            if (!$id || $name === '' || !in_array($active, [0, 1], true)) {
                throw new RuntimeException('Enter valid category details.');
            }
            $model->updateCategory($id, $name, $description, $active);
            $message = 'Category updated.';
        } elseif ($action === 'delete_category') {
            $id = (int) ($_POST['id'] ?? 0);
            if (!$id) {
                throw new RuntimeException('Invalid category ID.');
            }
            $model->deleteCategory($id);
            $message = 'Category deleted.';
        } elseif ($action === 'update_user') {
            $id = (int) ($_POST['id'] ?? 0);
            $status = $_POST['status'] ?? '';
            if (!$id || !in_array($status, ['active', 'pending', 'suspended'], true)) {
                throw new RuntimeException('Invalid user update.');
            }
            $model->updateUser($id, $status);
            $message = 'User status updated.';
        } elseif ($action === 'delete_user') {
            $id = (int) ($_POST['id'] ?? 0);
            if (!$id) {
                throw new RuntimeException('Invalid user ID.');
            }
            $model->deleteUser($id);
            $message = 'User deleted.';
        } elseif ($action === 'update_item') {
            $type = $_POST['item_type'] ?? '';
            $code = strtoupper(trim($_POST['item_code'] ?? ''));
            $status = $_POST['status'] ?? '';
            $allowed = ['Searching', 'Active', 'On Hold', 'Removed', 'Needs Correction'];
            if (
                !in_array($type, ['lost', 'found'], true) ||
                !preg_match('/^(LST|FND)-[0-9]{3,}$/', $code) ||
                !in_array($status, $allowed, true)
            ) {
                throw new RuntimeException('Invalid item update.');
            }
            $model->updateItem($type, $code, $status);
            $message = 'Item status updated.';
        } elseif ($action === 'delete_item') {
            $type = $_POST['item_type'] ?? '';
            $code = strtoupper(trim($_POST['item_code'] ?? ''));
            if (
                !in_array($type, ['lost', 'found'], true) ||
                !preg_match('/^(LST|FND)-[0-9]{3,}$/', $code)
            ) {
                throw new RuntimeException('Invalid item selection.');
            }
            $model->deleteItem($type, $code);
            $message = 'Item deleted.';
        } elseif ($action === 'update_report') {
            $id = (int) ($_POST['report_id'] ?? 0);
            $status = $_POST['status'] ?? '';
            if ($id < 1) {
                throw new RuntimeException('Invalid report reference.');
            }
            $model->updateReport($id, $status, $admin['name']);
            $message = 'Report status updated.';
        } elseif ($action === 'update_application') {
            $code = strtoupper(trim($_POST['application_code'] ?? ''));
            $decision = $_POST['decision'] ?? '';
            $notes = trim($_POST['notes'] ?? '');
            if (
                !preg_match('/^APP-[0-9]{3,}$/', $code) ||
                !in_array($decision, ['approve', 'reject', 'request-info'], true)
            ) {
                throw new RuntimeException('Invalid application decision.');
            }
            $model->updateApplication($code, $decision, $notes, $admin['user_id']);
            $message = 'Officer application reviewed.';
        } else {
            throw new RuntimeException('Unknown database action.');
        }
    } catch (Throwable $e) {
        if ($e instanceof mysqli_sql_exception) {
            error_log($e->getMessage());
            $error = $e->getCode() === 1062 ? 'That value already exists.' : 'Unable to save this change.';
        } else {
            $error = $e->getMessage();
        }
    }
}
$users = $model->getUsers();
$term = trim($_GET['user_search'] ?? '');
if ($term !== '') {
    $filtered = [];
    foreach ($users as $row) {
        if (stripos($row['name'] . ' ' . $row['email'] . ' ' . $row['user_code'], $term) !== false) {
            $filtered[] = $row;
        }
    }
    $users = $filtered;
}
$categories = $model->getCategories();
$items = $model->getItems();
$claims = $model->getClaims();
$apps = $model->getApplications();
$reports = $model->getReports();
$logs = $model->getRecentLogs();
$history = $model->getHistory();

define('FINDORA_VIEW', true);
require __DIR__ . '/../view/database.php';
