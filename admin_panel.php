<?php
# Панель администратора
session_start();
require_once 'auth_check.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 2) {
    die("Доступ запрещен.");
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (\PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

# Обработка AJAX-запросов
if (isset($_GET['action']) && $_GET['action'] === 'get_table') {
    header('Content-Type: application/json');
    $tableName = $_GET['table'];
    try {
        $colsStmt = $pdo->prepare("SHOW COLUMNS FROM `$tableName`");
        $colsStmt->execute();
        $cols = $colsStmt->fetchAll(PDO::FETCH_COLUMN);
        
        $pkStmt = $pdo->prepare("SHOW KEYS FROM `$tableName` WHERE Key_name = 'PRIMARY'");
        $pkStmt->execute();
        $pkInfo = $pkStmt->fetch();
        $pkColumn = $pkInfo ? $pkInfo['Column_name'] : ($cols[0] ?? 'id');

        $dataStmt = $pdo->query("SELECT * FROM `$tableName` LIMIT 500");
        $rows = $dataStmt->fetchAll();

        echo json_encode(['columns' => $cols, 'rows' => $rows, 'pk' => $pkColumn]);
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    if ($_POST['action'] === 'update_cell') {
        $table = $_POST['table']; $column = $_POST['column']; $value = $_POST['value'];
        $pk_column = $_POST['pk_column']; $pk_value = $_POST['pk_value'];
        
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table) || !preg_match('/^[a-zA-Z0-9_]+$/', $column)) {
            echo json_encode(['success' => false, 'message' => 'Недопустимые символы']); exit;
        }
        try {
            $stmt = $pdo->prepare("UPDATE `$table` SET `$column` = ? WHERE `$pk_column` = ?");
            $stmt->execute([$value, $pk_value]);
            echo json_encode(['success' => true]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    } 
    elseif ($_POST['action'] === 'delete_row') {
        $table = $_POST['table']; $pk_column = $_POST['pk_column']; $pk_value = $_POST['pk_value'];
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table) || !preg_match('/^[a-zA-Z0-9_]+$/', $pk_column)) {
            echo json_encode(['success' => false, 'message' => 'Недопустимые символы']); exit;
        }
        try {
            $stmt = $pdo->prepare("DELETE FROM `$table` WHERE `$pk_column` = ?");
            $stmt->execute([$pk_value]);
            echo json_encode(['success' => true]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    } 
    elseif ($_POST['action'] === 'add_row') {
        $table = $_POST['table'];
        $data = json_decode($_POST['data'], true);
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) {
            echo json_encode(['success' => false, 'message' => 'Недопустимое имя таблицы']); exit;
        }
        try {
            $columns = array_keys($data);
            $placeholders = array_fill(0, count($columns), '?');
            
            # ИСПРАВЛЕННАЯ СТРОКА (совместима со старыми версиями PHP)
            $colsStr = implode(', ', array_map(function($c) { return "`$c`"; }, $columns));
            $phStr = implode(', ', $placeholders);
            
            $sql = "INSERT INTO `$table` ($colsStr) VALUES ($phStr)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(array_values($data));
            echo json_encode(['success' => true, 'new_id' => $pdo->lastInsertId()]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    exit;
}

$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора - knitHUB</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Стили панели администратора */
        body { background-color: #f4f4f9; font-family: sans-serif; padding: 20px; }
        .admin-container { max-width: 1400px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        .admin-title { font-size: 24px; font-weight: bold; color: #333; }
        .tables-nav { display: flex; gap: 10px; overflow-x: auto; padding-bottom: 10px; margin-bottom: 20px; border-bottom: 1px solid #ddd; align-items: center; }
        .table-tab { padding: 10px 20px; background: #eee; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.2s; white-space: nowrap; }
        .table-tab:hover { background: #ddd; }
        .table-tab.active { background: #4A4E69; color: white; }
        .btn-add-row { padding: 10px 20px; background: #2ecc71; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; margin-left: auto; }
        .btn-add-row:hover { background: #27ae60; }
        .data-table-wrapper { overflow-x: auto; }
        .data-table { width: 100%; border-collapse: collapse; min-width: 800px; }
        .data-table th, .data-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        .data-table th { background-color: #f8f9fa; font-weight: 600; color: #555; position: sticky; top: 0; }
        .data-table tr:hover { background-color: #f1f3f5; }
        .editable-cell { cursor: pointer; position: relative; min-width: 100px; }
        .editable-cell:hover { background-color: #e9ecef; outline: 1px dashed #aaa; }
        .btn-delete-row { background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 12px; }
        .btn-delete-row:hover { background: #c0392b; }
        .btn-back { text-decoration: none; color: #666; font-size: 14px; display: flex; align-items: center; gap: 5px; }
        .btn-back:hover { color: #333; }
        .loading { color: #4A4E69; font-style: italic; margin-left: 10px; display: none; }
        
        /* Модальное окно */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; justify-content: center; align-items: center; z-index: 1000; }
        .modal-box { background: white; padding: 30px; border-radius: 15px; width: 500px; max-width: 90%; max-height: 80vh; overflow-y: auto; }
        .modal-title { font-size: 20px; font-weight: bold; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .modal-buttons { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
        .btn-save { background: #4A4E69; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; }
        .btn-cancel { background: #eee; color: #333; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="admin-header">
        <div>
            <a href="profile.php" class="btn-back">← Вернуться в профиль</a>
            <h1 class="admin-title" style="margin-top: 10px;">Управление базой данных</h1>
        </div>
        <span id="saveStatus" class="loading">Сохранение...</span>
    </div>

    <div class="tables-nav" id="tablesNav">
        <?php foreach ($tables as $table): ?>
            <button class="table-tab" onclick="loadTable('<?= htmlspecialchars($table) ?>')"><?= htmlspecialchars($table) ?></button>
        <?php endforeach; ?>
        <button class="btn-add-row" onclick="openAddModal()">+ Добавить запись</button>
    </div>

    <div id="tableContent" class="data-table-wrapper">
        <p style="color: #888; text-align: center; padding: 40px;">Выберите таблицу слева для просмотра данных</p>
    </div>
</div>

<!-- Модальное окно -->
<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <h2 class="modal-title" id="modalTitle">Добавить запись</h2>
        <div id="modalForm"></div>
        <div class="modal-buttons">
            <button class="btn-cancel" onclick="closeModal()">Отмена</button>
            <button class="btn-save" onclick="saveRow()">Сохранить</button>
        </div>
    </div>
</div>

<script>
    // Логика панели администратора
    let currentTable = '';
    let primaryKey = '';
    let currentColumns = [];
    let isEditMode = false;
    let editPkValue = null;

    async function loadTable(tableName) {
        currentTable = tableName;
        document.querySelectorAll('.table-tab').forEach(btn => btn.classList.toggle('active', btn.textContent === tableName));
        document.getElementById('tableContent').innerHTML = '<p style="padding:20px;">Загрузка данных...</p>';

        try {
            const response = await fetch(`admin_panel.php?action=get_table&table=${encodeURIComponent(tableName)}`);
            const data = await response.json();
            if (data.error) {
                document.getElementById('tableContent').innerHTML = `<p style="color:red; padding:20px;">Ошибка БД: ${data.error}</p>`; return;
            }
            currentColumns = data.columns;
            renderTable(data.columns, data.rows, data.pk);
        } catch (err) {
            console.error(err);
            document.getElementById('tableContent').innerHTML = '<p style="color:red; padding:20px;">Ошибка загрузки данных</p>';
        }
    }

    function renderTable(columns, rows, pk) {
        primaryKey = pk;
        let html = '<table class="data-table"><thead><tr>';
        columns.forEach(col => html += `<th>${col} ${col === pk ? '(ID)' : ''}</th>`);
        html += '<th>Действия</th></tr></thead><tbody>';

        rows.forEach(row => {
            html += '<tr>';
            columns.forEach(col => {
                const value = row[col] !== null && row[col] !== undefined ? row[col] : '';
                const isEditable = col !== pk ? 'contenteditable="true"' : '';
                const editableClass = col !== pk ? 'editable-cell' : '';
                const safeValue = String(value).replace(/"/g, '&quot;');
                const safePk = String(row[pk]).replace(/'/g, "\\'");
                html += `<td class="${editableClass}" ${isEditable} onblur="saveCell(this, '${col}', '${safePk}')" onkeydown="handleEnter(event, this)">${safeValue}</td>`;
            });
            const rowPkValue = row[pk] !== null && row[pk] !== undefined ? row[pk] : '';
            const safeRowPk = String(rowPkValue).replace(/'/g, "\\'").replace(/"/g, '&quot;');
            html += `<td><button class="btn-delete-row" onclick="deleteRow('${safeRowPk}')">Удалить</button></td></tr>`;
        });
        html += '</tbody></table>';
        document.getElementById('tableContent').innerHTML = html;
    }

    async function saveCell(cell, column, pkValue) {
        const newValue = cell.innerText;
        const status = document.getElementById('saveStatus');
        status.style.display = 'inline'; status.textContent = 'Сохранение...';
        try {
            const formData = new FormData();
            formData.append('action', 'update_cell');
            formData.append('table', currentTable);
            formData.append('column', column);
            formData.append('value', newValue);
            formData.append('pk_column', primaryKey);
            formData.append('pk_value', pkValue);
            const res = await fetch('admin_panel.php', { method: 'POST', body: formData });
            const result = await res.json();
            if (result.success) {
                status.textContent = 'Сохранено!';
                setTimeout(() => status.style.display = 'none', 1500);
            } else {
                status.textContent = 'Ошибка!'; alert('Ошибка сохранения: ' + result.message); location.reload();
            }
        } catch (err) { status.textContent = 'Ошибка сети'; }
    }

    async function deleteRow(pkValue) {
        if (!confirm('Вы уверены, что хотите удалить эту запись?')) return;
        try {
            const formData = new FormData();
            formData.append('action', 'delete_row');
            formData.append('table', currentTable);
            formData.append('pk_column', primaryKey);
            formData.append('pk_value', pkValue);
            const res = await fetch('admin_panel.php', { method: 'POST', body: formData });
            const result = await res.json();
            if (result.success) loadTable(currentTable);
            else alert('Ошибка удаления: ' + result.message);
        } catch (err) { alert('Ошибка сети'); }
    }

    function openAddModal() {
        isEditMode = false; editPkValue = null;
        document.getElementById('modalTitle').textContent = `Добавить запись в ${currentTable}`;
        let formHtml = '';
        currentColumns.forEach(col => {
            if (col === primaryKey) return;
            formHtml += `<div class="form-group"><label>${col}</label><input type="text" id="field_${col}" placeholder="${col}"></div>`;
        });
        document.getElementById('modalForm').innerHTML = formHtml;
        document.getElementById('editModal').style.display = 'flex';
    }

    async function saveRow() {
        const data = {};
        currentColumns.forEach(col => {
            if (col === primaryKey) return;
            const input = document.getElementById(`field_${col}`);
            if (input) data[col] = input.value;
        });
        try {
            const formData = new FormData();
            formData.append('action', 'add_row');
            formData.append('table', currentTable);
            formData.append('data', JSON.stringify(data));
            const res = await fetch('admin_panel.php', { method: 'POST', body: formData });
            const result = await res.json();
            if (result.success) { closeModal(); loadTable(currentTable); }
            else alert('Ошибка добавления: ' + result.message);
        } catch (err) { alert('Ошибка сети'); }
    }

    function closeModal() { document.getElementById('editModal').style.display = 'none'; }
    function handleEnter(e, cell) { if (e.key === 'Enter') { e.preventDefault(); cell.blur(); } }
    window.onload = () => { const firstTab = document.querySelector('.table-tab'); if (firstTab) firstTab.click(); };
</script>

</body>
</html>