<?php

// $SECRET_KEY = 'secret123'; // Change this to your own password

// if (($_GET['key'] ?? '') !== $SECRET_KEY) {
//     http_response_code(403);
//     exit('Access denied');
// }

$file = __DIR__ . '/count.txt';

if (!file_exists($file)) {
    file_put_contents($file, '0');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    if (!isset($_POST['count']) || !is_numeric($_POST['count'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'msg' => 'No count received']);
        exit;
    }

    $newCount = (int)$_POST['count'];
    $written = @file_put_contents($file, (string)$newCount, LOCK_EX);

    if ($written === false) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'msg' => 'Permission denied writing count.txt']);
        exit;
    }

    echo json_encode(['status' => 'ok', 'count' => $newCount]);
    exit;
}

$currentCount = (int)trim((string)@file_get_contents($file));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>XAMPP Auto-Saving Counter</title>
  <style>
    body {
      font-family: system-ui, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      background-color: #f4f4f9;
    }
    .card {
      background: white;
      padding: 25px 35px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      text-align: center;
      width: 240px;
    }
    .counter-box {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 20px;
    }
    #number {
      font-size: 3rem;
      font-weight: bold;
      min-width: 80px;
    }
    .arrows {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    button {
      font-size: 1.2rem;
      padding: 6px 14px;
      cursor: pointer;
      border: 1px solid #ccc;
      border-radius: 6px;
      background: #fff;
    }
    button:hover {
      background: #eee;
    }
    #status {
      margin-top: 15px;
      font-size: 0.85rem;
      color: #666;
    }
  </style>
</head>
<body>

  <div class="card">
    <div class="counter-box">
      <div id="number"><?php echo $currentCount; ?></div>
      <div class="arrows">
        <button type="button" onclick="changeNumber(1)">▲</button>
        <button type="button" onclick="changeNumber(-1)">▼</button>
      </div>
    </div>
    <div id="status">Loaded from count.txt</div>
  </div>

  <script>
    let count = <?php echo $currentCount; ?>;
    const display = document.getElementById('number');
    const status = document.getElementById('status');

    async function changeNumber(amount) {
      count += amount;
      display.textContent = count;
      status.textContent = 'Saving...';

      try {
        const body = new URLSearchParams();
        body.append('count', count);

        const response = await fetch(window.location.href, {
          method: 'POST',
          body: body
        });

        const result = await response.json();

        if (response.ok && result.status === 'ok') {
          status.textContent = 'Saved to count.txt';
        } else {
          status.textContent = 'Error: ' + (result.msg || 'Unknown');
        }
      } catch (error) {
        status.textContent = 'Request failed: ' + error.message;
      }
    }
  </script>

</body>
</html>
