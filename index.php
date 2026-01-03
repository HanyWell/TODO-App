<?php
/**
 * TODO APPLICATION - Main File
 * TODO APLIKÁCIA - Hlavný Súbor
 * 
 * This file handles:
 * Tento súbor spracúva:
 * - Form submission (Odoslanie formulára)
 * - Task management (Spravovanie úloh)
 * - Data persistence (Uchovávanie údajov)
 */

// ============================================
// DEFINE VARIABLES AND CONSTANTS
// DEFINOVANIE PREMENNÝCH A KONŠTÁNT
// ============================================

$tasks_file = 'tasks.json';

$task = [];	

$success_message = '';

$error_message = '';


function load_tasks($filename)
/**
     * English: Load tasks from JSON file
     * Slovensky: Načítaj úlohy z JSON súboru
     * 
     * If file exists, read it and convert JSON to PHP array
     * Ak súbor existuje, čítaj ho a konvertuj JSON na PHP pole
     */
{   
	if (file_exists($filename)) {
		$json_data = file_get_contents($filename); 
		//code...
		return json_decode($json_data, true) ?? []; // ?? znamená: keď bude null (0), použi []
	}
	return []; // keď súbor neexistuje, vráť prázdny array (Pole/Zoznam)
 } 


 function save_tasks($filename, $tasks)
   /**
     * English: Save tasks to JSON file
     * Slovensky: Ulož úlohy do JSON súboru
     * 
     * Convert PHP array to JSON and write to file
     * Konvertuj PHP pole na JSON a napíš do súboru
     */
 {$json_data = json_encode($tasks,JSON_PRETTY_PRINT);
 	file_put_contents($filename, $json_data);
 }


 // Load existing task (Načítaj existujúce úlohy)
 $tasks = load_tasks ($tasks_file);



 // ============================================
//  HANDLE FORM SUBMISSION
//  SPRACOVANIE ODOSLANIA FORMULÁRA
// ============================================



 if ($_SERVER['variables'] === 'POST')
  {
 	    /**
     * English: When form is submitted
     * Slovensky: Keď je formulár odoslaný
     * 
     * Check what action user wants:
     * Skontroluj akú akciu chce používateľ:
     * - add (pridaj novú úlohu)
     * - delete (vymaž úlohu)
     * - complete (označ ako hotovú)
     */
   $action = $_POST['action'] ?? null;

   // ------ ZADA NOVU OTAZKU ----
   if ($action === 'ADD') {$task_text = trim($_POST['task_text'] ?? '');

           // Validation (Validácia)

      if (empty($task_text))
      {$error_message = "Task cannot be empty! | Úloha nemôže byť prázdna!";
      } 
      elseif (strlen($task_text) > 200)
      {$error_message = "Task is too long (max 200 chars)! | Úloha je príliš dlhá (max 200 znakov)!";
      } 
      else 
      {// Create new task (Vytvor novú úlohu)
       $new_task = [
        'id' => time(),  // Use current timestamp as unique ID (Použij aktuálny čas ako unikátne ID)
        'text' => htmlspecialchars($task_text),  // htmlspecialchars protects from XSS (chrániť pred XSS)
        'completed' => false,
        'created_at' => date('Y-m-d H:i:s')  // Current date and time (Aktuálny dátum a čas)
      ];

      // Add task to array (Pridaj ulohu do pola)
      $tasks[] = $new_task;

      // Save to file (Uloz do súboru)
      save_tasks($task_file, $tasks);
      $success_message = "Task added successfully! | Úloha bola pridaná úspešne!";
       }
  }
}

//-------Vymazať otázku------
if ($action === 'delete') 
   {$task_id = intval($_POST['task_id' ] ?? 0);

    // Find and remove task (Nájdi a odstráň úlohu)
    $tasks = array_filter($tasks, function($tasks) use ($task_id) {
            /**
             * English: Keep only tasks that don't match the ID
             * Slovensky: Ponechaj iba úlohy, ktoré sa nezhodujú s ID
             * 
             * array_filter returns true for items to KEEP
             * array_filter vracia true pre položky na PONECHANIE
             */
            return $task['id'] != $task_id;
            });

            // Re-index array (Preindexuj pole)
        $tasks = array_values($tasks);
        
        // Save to file (Ulož do súboru)
        save_tasks($tasks_file, $tasks);
        
        $success_message = "Task deleted! | Úloha bola vymazaná!";
    }


    // -------- MARK AS COMPLETED --------
    if ($action === 'complete') {
        $task_id = intval($_POST['task_id'] ?? 0);
        
        // Find task and toggle completed status (Nájdi úlohu a prepni jej stav)
        $tasks = array_map(function($task) use ($task_id) {
            /**
             * English: For each task, if ID matches, toggle completed
             * Slovensky: Pre každú úlohu, ak sa ID zhoduje, prepni stav
             * 
             * array_map returns NEW array with modifications
             * array_map vracia NOVÉ pole s modifikáciami
             */
            if ($task['id'] == $task_id) {
                $task['completed'] = !$task['completed'];} 
            

                //Toggle true/false (Prepni pravda/nepravda) 
            return $task;
        }, $tasks);
        
        // Save to file (Ulož do súboru)
        save_tasks($tasks_file, $tasks);

        $success_message = "Task status update! | Stav úlohy bol aktualizovaný!";
    } 

// ============================================
// STEP 4: CALCULATE STATISTICS
// KROK 4: VÝPOČET ŠTATISTÍK
// ============================================

function calculate_stats($tasks) {
    /**
     * English: Calculate task statistics
     * Slovensky: Vypočítaj štatistiky úloh
     */
    $total = count($tasks);
    $completed = count(array_filter($tasks, fn($t) => $t['completed']));
    $pending = $total - $completed;
    
    return [
        'total' => $total,
        'completed' => $completed,
        'pending' => $pending
    ];
}
$stats = calculate_stats($tasks);

?>
<!DOCTYPE html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TODO Application | TODO Aplikácia</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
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
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
            font-size: 14px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .stat-box {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
        }
        
        .messages {
            margin-bottom: 20px;
        }
        
        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .form-group {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .form-group input {
            flex: 1;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-group button {
            padding: 12px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .form-group button:hover {
            background: #764ba2;
        }
        
        .tasks-list {
            list-style: none;
        }
        
        .task-item {
            background: #f9f9f9;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid #667eea;
            transition: all 0.3s;
        }
        
        .task-item:hover {
            background: #f0f0f0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .task-item.completed {
            opacity: 0.6;
            border-left-color: #28a745;
        }
        
        .task-item.completed .task-text {
            text-decoration: line-through;
            color: #999;
        }
        
        .task-checkbox {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        
        .task-text {
            flex: 1;
            color: #333;
            font-size: 14px;
        }
        
        .task-date {
            font-size: 12px;
            color: #999;
        }
        
        .task-actions {
            display: flex;
            gap: 8px;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            transition: background 0.3s;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .empty-message {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        
        .empty-message {
            font-size: 16px;
            margin-bottom: 10px;
        }
        
        .language-note {
            background: #f0f0f0;
            padding: 10px;
            border-radius: 6px;
            font-size: 12px;
            color: #666;
            margin-bottom: 20px;
        }
    </style>

</head>
<body>
    <div class="container">
        <!-- Header (Hlavička) -->
        <div class="header">
            <h1>📝 TODO Application</h1>
            <p>Manage your tasks efficiently | Spravuj svoje úlohy efektívne</p></h1>
        </div>

         <!-- Language Note (Poznámka o Jazyku) -->
        <div class="language-note">
            ✅ This application is bilingual (EN/SK) | Táto aplikácia je dvojjazyčná
        </div>

        <!-- Statistics (Štatistiky) -->
        <div class="stat-box">
              <div class="stat-number"><?php echo $stats['pending']; ?></div>
              <div class="stat-label">Pending | Čaká </div>
        </div>

         <!-- Messages (Správy) -->
        <?php if (!empty($success_message)): ?>
            <div class="messages">
            <div class="alert alert-success"><?php echo $success_message; ?></div>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="messages">
            <div class="alert alert-error"><?php echo $error_message; ?></div>
            </div>
        <?php endif; ?>

        <!-- Form to Add Task (Formulár na Pridanie Úlohy) -->
        <form method="POST" class="form-group">
            <input 
             type="text"
             name="task_text"
             placeholder="Add a new task...  | Pridaj novú úlohu..."
             maxlength="200"
             required
            >
            <input type="hidden" name="action" value="add">
            <button type="submit">Add Task | Pridaj</button>
        </form>

        <!-- Tasks List (Zoznam Úloh) -->
<?php if (count($tasks) > 0): ?>
    <ul class="tasks-list">
        <?php foreach ($tasks as $task): ?>
             <li class="task-item <?php echo $task['completed'] ? 'completed': ''; ?>">

                  <!-- Checkbox to mark complete (Zaškrtávacie políčko na označenie hotovosti) -->
                  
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

                   <!-- Task Text (Text Úlohy) -->
                <div>
                    <div class="task-text"><?php echo $task['text']; ?></div>
                    <div class="task-date"><?php echo $task['created_at']; ?></div>
                </div> 

                <!-- Delete Button (Tlačidlo na Vymazanie) -->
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
