<?php
/**
 * TODO APPLICATION - Main File
 * TODO APLIKÁCIA - Hlavný Súbor
 */

// 1. Zobrazenie chýb pre ladenie (po dokončení vývoja môžeš vypnúť)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ============================================
// DEFINE VARIABLES AND CONSTANTS
// ============================================

$tasks_file = __DIR__ . '/tasks.json';

// Ak súbor neexistuje, vytvor prázdne pole
if (!file_exists($tasks_file)) {
    file_put_contents($tasks_file, json_encode([]));
}

// Overenie zápisu
if (!is_writable($tasks_file)) {
    die("Chyba: súbor tasks.json nemá oprávnenia na zápis. Nastav práva (napr. chmod 664) a skús znova.");
}

$success_message = '';
$error_message   = '';

// ============================================
// FUNCTIONS
// ============================================

function load_tasks($filename) {
    if (file_exists($filename)) {
        $json = file_get_contents($filename);
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }
    return [];
}

function save_tasks($filename, $tasks) {
    // JSON_PRETTY_PRINT pre čitateľnosť, UNESCAPED_UNICODE pre slovenčinu
    $json = json_encode($tasks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($filename, $json);
}

function calculate_stats($tasks) {
    $total = count($tasks);
    $completed = count(array_filter($tasks, fn($t) => $t['completed']));
    $pending = $total - $completed;
    return [
        'total' => $total,
        'completed' => $completed,
        'pending' => $pending
    ];
}

// ============================================
// MAIN LOGIC
// ============================================

// 1. Načítaj úlohy
$tasks = load_tasks($tasks_file);

// 2. Spracuj formulár (ak bol odoslaný)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $action = $_POST['action'] ?? '';

    // --- ADD TASK ---
    if ($action === 'add') {
        $task_text = trim($_POST['task_text'] ?? '');

        if (empty($task_text)) {
            $error_message = "Task cannot be empty! | Úloha nemôže byť prázdna!";
        } elseif (strlen($task_text) > 200) {
            $error_message = "Task is too long (max 200 chars)! | Úloha je príliš dlhá!";
        } else {
            $new_task = [
                'id' => time(),
                'text' => htmlspecialchars($task_text),
                'completed' => false,
                'created_at' => date('Y-m-d H:i:s')
            ];
            $tasks[] = $new_task;
            save_tasks($tasks_file, $tasks);
            $success_message = "Task added successfully! | Úloha bola pridaná úspešne!";
        }
    }

    // --- DELETE TASK ---
    if ($action === 'delete') {
        $task_id = intval($_POST['task_id'] ?? 0);
        
        $tasks = array_filter($tasks, function($task) use ($task_id) {
            return $task['id'] != $task_id;
        });
        
        // Preindexovanie poľa (aby to bol stále zoznam, nie asociatívne pole s dierami)
        $tasks = array_values($tasks);
        
        save_tasks($tasks_file, $tasks);
        $success_message = "Task deleted! | Úloha bola vymazaná!";
    }

    // --- TOGGLE COMPLETE ---
    if ($action === 'complete') {
        $task_id = intval($_POST['task_id'] ?? 0);
        
        $tasks = array_map(function($task) use ($task_id) {
            if ($task['id'] == $task_id) {
                $task['completed'] = !$task['completed'];
            }
            return $task;
        }, $tasks);
        
        save_tasks($tasks_file, $tasks);
        $success_message = "Task status updated! | Stav úlohy bol aktualizovaný!";
    }
}

// 3. Prepočítaj štatistiky (po prípadných zmenách)
$stats = calculate_stats($tasks);

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TODO Application | TODO Aplikácia</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 600px;
            width: 100%;
            padding: 30px;
        }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #333; font-size: 28px; margin-bottom: 5px; }
        .header p { color: #666; font-size: 14px; }
        
        .stat-box {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
        }
        .stat-number { font-size: 28px; font-weight: bold; color: #667eea; margin-bottom: 5px; }
        .stat-label { font-size: 12px; color: #999; text-transform: uppercase; }
        
        .messages { margin-bottom: 20px; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 10px; font-size: 14px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        .form-group { display: flex; gap: 10px; margin-bottom: 20px; }
        .form-group input {
            flex: 1; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border-color 0.3s;
        }
        .form-group input:focus { outline: none; border-color: #667eea; }
        .form-group button {
            padding: 12px 30px; background: #667eea; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: background 0.3s;
        }
        .form-group button:hover { background: #764ba2; }
        
        .tasks-list { list-style: none; }
        .task-item {
            background: #f9f9f9; padding: 15px; margin-bottom: 10px; border-radius: 8px;
            display: flex; align-items: center; gap: 12px;
            border-left: 4px solid #667eea; transition: all 0.3s;
        }
        .task-item:hover { background: #f0f0f0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .task-item.completed { opacity: 0.6; border-left-color: #28a745; }
        .task-item.completed .task-text { text-decoration: line-through; color: #999; }
        
        .tasks-checkbox { width: 20px; height: 20px; cursor: pointer; }
        .task-text { flex: 1; color: #333; font-size: 14px; }
        .task-date { font-size: 12px; color: #999; }
        
        .task-actions { display: flex; gap: 8px; }
        .btn-delete {
            background: #dc3545; color: white; border: none; padding: 6px 12px; border-radius: 5px;
            cursor: pointer; font-size: 12px; transition: background 0.3s;
        }
        .btn-delete:hover { background: #c82333; }
        
        .empty-message { text-align: center; padding: 40px 20px; color: #999; }
        .language-note {
            background: #f0f0f0; padding: 10px; border-radius: 6px; font-size: 12px; color: #666; margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>📝 TODO Application</h1>
            <p>Manage your tasks efficiently | Spravuj svoje úlohy efektívne</p>
        </div>

        <div class="language-note">
            ✅ This application is bilingual (EN/SK) | Táto aplikácia je dvojjazyčná
        </div>

        <!-- Statistics -->
        <div class="stat-box">
              <div class="stat-number"><?php echo $stats['pending']; ?></div>
              <div class="stat-label">Pending | Čaká</div>
        </div>

        <!-- Messages -->
        <div class="messages">
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>
        </div>

        <!-- Add Task Form -->
        <form method="POST" class="form-group">
            <input 
             type="text"
             name="task_text"
             placeholder="Add a new task... | Pridaj novú úlohu..."
             maxlength="200"
             required
            >
            <input type="hidden" name="action" value="add">
            <button type="submit">Add Task | Pridaj</button>
        </form>

        <!-- Tasks List -->
        <?php if (count($tasks) > 0): ?>
            <ul class="tasks-list">
                <?php foreach ($tasks as $task): ?>
                     <li class="task-item <?php echo $task['completed'] ? 'completed': ''; ?>">
                          <!-- Toggle Complete Checkbox -->
                          <form method="POST" style="display: inline;">
                              <input 
                                type="checkbox"
                                class="tasks-checkbox"
                                onchange="this.form.submit()"
                                <?php echo $task['completed'] ? 'checked' : ''; ?> 
                              >
                            <input type="hidden" name="action" value="complete">
                            <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                          </form>

                           <!-- Task Details -->
                        <div>
                            <div class="task-text"><?php echo $task['text']; ?></div>
                            <div class="task-date"><?php echo $task['created_at']; ?></div>
                        </div> 

                        <!-- Delete Button -->
                        <div class="task-actions">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                                <button type="submit" class="btn-delete">Delete | Vymaž</button>
                            </form>
                        </div>
                     </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div class="empty-message">
                  <p>📭 No tasks yet | Zatiaľ žiadne úlohy</p>
                  <p style="font-size: 12px;">Add one above to get started | Pridaj jednu vyššie aby si mohol začať</p>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>
