## **ENGLISH:**

**Prerequisites:**
- PHP 7.4 or higher (PHP 8.0+ recommended)
- Web server (Apache, Nginx) OR PHP built-in server
- Text editor (VS Code, Sublime, etc.)

**How to run:**

**Option 1: Using PHP Built-in Server (EASIEST)**
```bash
# 1. Open terminal/command prompt (Otvor terminál)
# 2. Navigate to your project folder (Naviguj do zložky projektu)
cd path/to/todo-app

# 3. Start PHP server (Spusti PHP server)
php -S localhost:8000

# 4. Open browser and go to (Otvor prehliadač a choď na)
http://localhost:8000

# Done! (Hotovo!)
```

**Option 2: Using XAMPP (with Apache)**
```
1. Download XAMPP from xampp.com
2. Install and start Apache
3. Copy todo-app folder to C:/xampp/htdocs/
4. Go to http://localhost/todo-app/
```

---

## **SLOVENSKY:**

**Požiadavky:**
- PHP 7.4 alebo vyššie (odporúčané PHP 8.0+)
- Web server (Apache, Nginx) ALEBO PHP vstavaný server
- Textový editor (VS Code, Sublime, atď.)

**Ako to spustiť:**

**Možnosť 1: Používanie PHP vstavaného servera (NAJĽAHŠIE)**
```bash
# 1. Otvor terminál/príkazový riadok
# 2. Naviguj do zložky projektu
cd cesta/k/todo-app

# 3. Spusti PHP server
php -S localhost:8000

# 4. Otvor prehliadač a choď na
http://localhost:8000

# Hotovo!
```

**Možnosť 2: Používanie XAMPP-u (s Apache)**
```
1. Stiahni XAMPP z xampp.com
2. Nainštaluj a spusti Apache
3. Skopíruj todo-app zložku do C:/xampp/htdocs/
4. Choď na http://localhost/todo-app/
```

---

---

# 🎓 LEARNING CHECKLIST

## **English:**

As you work through this project, make sure you understand:

- [ ] **What is PHP?** - Server-side programming language
- [ ] **$_POST** - How to get form data
- [ ] **$_SERVER** - How to get request information
- [ ] **file_get_contents()** - How to read files
- [ ] **file_put_contents()** - How to write files
- [ ] **json_encode()** - Convert PHP to JSON
- [ ] **json_decode()** - Convert JSON to PHP
- [ ] **array_filter()** - Remove items from array
- [ ] **array_map()** - Transform array items
- [ ] **htmlspecialchars()** - Security (prevent XSS)
- [ ] **Form validation** - Check if input is valid
- [ ] **Functions** - Reuse code
- [ ] **Ternary operator** - Short if/else (`condition ? true : false`)

---

## **Slovensky:**

Keď budeš pracovať na tomto projekte, uisti sa, že rozumieš:

- [ ] **Čo je PHP?** - Programovací jazyk na strane servera
- [ ] **$_POST** - Ako získať údaje z formulára
- [ ] **$_SERVER** - Ako získať informácie o požiadavke
- [ ] **file_get_contents()** - Ako čítať súbory
- [ ] **file_put_contents()** - Ako písať do súborov
- [ ] **json_encode()** - Konvertovať PHP na JSON
- [ ] **json_decode()** - Konvertovať JSON na PHP
- [ ] **array_filter()** - Odstrániť položky z poľa
- [ ] **array_map()** - Transformovať položky poľa
- [ ] **htmlspecialchars()** - Bezpečnosť (prevenciou pred XSS)
- [ ] **Validácia formulárov** - Kontrolovať či je vstup platný
- [ ] **Funkcie** - Opátovné použitie kódu
- [ ] **Ternárny operátor** - Krátky if/else (`podmienka ? áno : nie`)

---

---

# 🔍 VYSVETLENIE KÓDU - RIADOK PO RIADKU

## **Vysvetlenie Kľúčových Funkcií**

### **1. Funkcia load_tasks()**

```php
function load_tasks($filename) 
{
    if (file_exists($filename)) 
       {
        //Skontroluj, či súbor existuje

        $json_data = file_get_contents($filename);
         // Prečítaj obsah súboru ako reťazec

        return json_decode($json_data, true) ?? [];
        // Preveď JSON reťazec na PHP pole
        }
    return [];
     // Ak súbor neexistuje, vráť prázdne pole
}
```

**Čo sa deje:**

1. Skontroluj, či súbor tasks.json existuje

2. Ak áno, prečítaj jeho obsah (je to JSON text)

3. Preveď JSON text na PHP pole

4. Ak niečo zlyhá (?? operátor), vráť prázdne pole


## **2. Funkcia save_tasks()**

```php
function save_tasks($filename, $tasks) {
    $json_data = json_encode($tasks, JSON_PRETTY_PRINT);
    // Preveď pole na JSON s pekným formátovaním
    file_put_contents($filename, $json_data);
    // Zapíš JSON do súboru
}
```

**Čo sa deje:**
1. Vezmi PHP pole úloh
2. Preveď ho na formátovaný JSON text
3. Zapíš JSON text do súboru tasks.json

---

## **3. array_filter() - Zmazanie Úlohy**

```php
function save_tasks($filename, $tasks) {
    $json_data = json_encode($tasks, JSON_PRETTY_PRINT);  
    // Ponechaj úlohy, ktoré sa NEZHODUJÚ s ID

    file_put_contents($filename, $json_data);
    // Zapíš JSON do súboru

});
```

**Čo sa deje:**

1. Prejdi každú úlohu v poli

2. Pre každú úlohu skontroluj, či sa ID zhoduje

3. Ak sa ID nezhoduje (!=), ponechaj ju

4. Ak sa ID zhoduje, odstráň ju (neponechaj)

**Príklad:**

```
Pôvodné: [Úloha1, Úloha2, Úloha3]
Zmaž Úloha2
Výsledok: [Úloha1, Úloha3]
```

### **4. array_map() - Označenie Dokončenej**

```php
$tasks = array_map(function($task) use ($task_id) {
    if ($task['id'] == $task_id) {
        $task['completed'] = !$task['completed'];  // Prepni true na false, false na true
    }
    return $task;  // DÔLEŽITÉ: Musíš vrátiť zmenenú úlohu
}, $tasks);
```

**Čo sa deje:**
1. Prejdi každú úlohu
2. Ak sa ID zhoduje, prepni completed (true→false, false→true)
3. Vráť zmenenú úlohu
4. Vytvor nové pole so všetkými zmenenými úlohami

---

---

# 🔍 CODE EXPLANATION - LINE BY LINE

## **Key Functions Explained (Kľúčové Funkcie Vysvetlené)**

### **1. load_tasks() function**

```php
function load_tasks($filename) {
    if (file_exists($filename)) {                    // Check if file exists
        $json_data = file_get_contents($filename);   // Read file content as string
        return json_decode($json_data, true) ?? [];  // Convert JSON string to PHP array
    }
    return [];                                       // If no file, return empty array
}
```

**What happens:**
1. Check if tasks.json file exists
2. If yes, read its content (it's JSON text)
3. Convert JSON text to PHP array
4. If something goes wrong (?? operator), return empty array

---

### **2. save_tasks() function**

```php
function save_tasks($filename, $tasks) {
    $json_data = json_encode($tasks, JSON_PRETTY_PRINT);  // Convert array to JSON with pretty format
    file_put_contents($filename, $json_data);              // Write JSON to file
}
```

**What happens:**
1. Take PHP array of tasks
2. Convert it to formatted JSON text
3. Write JSON text to tasks.json file

---

### **3. array_filter() - Delete Task**

```php
$tasks = array_filter($tasks, function($task) use ($task_id) {
    return $task['id'] != $task_id;  // Keep tasks that DON'T match ID
});
```

**What happens:**
1. Go through each task in array
2. For each task, check if ID matches
3. If ID doesn't match (!=), keep it
4. If ID matches, remove it (don't keep it)

**Example:**
```
Original: [Task1, Task2, Task3]
Delete Task2
Result: [Task1, Task3]
```

---

### **4. array_map() - Mark Complete**

```php
$tasks = array_map(function($task) use ($task_id) {
    if ($task['id'] == $task_id) {
        $task['completed'] = !$task['completed'];  // Toggle true to false, false to true
    }
    return $task;  // IMPORTANT: Must return modified task
}, $tasks);
```

**What happens:**
1. Go through each task
2. If ID matches, toggle completed (true→false, false→true)
3. Return modified task
4. Create new array with all modified tasks

---

---

# 💡 COMMON MISTAKES TO AVOID

## **English:**

| Mistake | Problem | Solution |
|---------|---------|----------|
| Forgetting `return $task;` in array_map | Only first task gets modified | Always return the task |
| Not validating input | Security issue, XSS attack | Use `htmlspecialchars()` and check length |
| Using `json_decode()` without 2nd param | Get object instead of array | Add `true` as 2nd parameter |
| Not checking if file exists | PHP error if file missing | Use `file_exists()` first |
| Mixing $_POST and $_GET | Getting wrong data | Check form `method` attribute |
| Not setting hidden input `action` | Wrong function executes | Add hidden input with action name |

---

## **Slovensky:**

| Chyba | Problém | Riešenie |
|-------|---------|----------|
| Zabudnutie `return $task;` v array_map | Modifikuje sa iba prvá úloha | Vždy vráti úlohu |
| Nevalidovanie vstupu | Bezpečnostný problém, XSS útok | Použi `htmlspecialchars()` a kontrolu dĺžky |
| Použitie `json_decode()` bez 2. parametra | Dostaneš objekt namiesto poľa | Pridaj `true` ako 2. parameter |
| Nekontrola či súbor existuje | PHP chyba ak súbor chýba | Skontroluj `file_exists()` najskôr |
| Miešanie $_POST a $_GET | Dostaneš nesprávne údaje | Skontroluj atribút `method` formulára |
| Nenastavenie skrytého vstupu `action` | Vykonáva sa nesprávna funkcia | Pridaj skrytý vstup s názvom akcie |

