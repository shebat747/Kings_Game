<?php
// Start session to track game state
session_start();

// Board size
$size = 8;

// Exit position
$exitX = 7;
$exitY = 7;

// Enemy positions per turn (simplified)
$enemyTurns = [
    1 => [[2, 2]],
    2 => [[3, 3]],
    3 => [[4, 4]],
    4 => [[5, 5]],
    5 => [[6, 6]]
];

// Initialize game state
if (!isset($_SESSION['king'])) {
    $_SESSION['king'] = ['x' => 0, 'y' => 0];
    $_SESSION['turn'] = 1;
    $_SESSION['enemies'] = [];
    $_SESSION['message'] = '';
}

// Handle movement
if (isset($_POST['move'])) {
    $dx = 0;
    $dy = 0;

    // Determine direction
    if ($_POST['move'] == 'up') $dy = -1;
    if ($_POST['move'] == 'down') $dy = 1;
    if ($_POST['move'] == 'left') $dx = -1;
    if ($_POST['move'] == 'right') $dx = 1;

    // New position
    $newX = $_SESSION['king']['x'] + $dx;
    $newY = $_SESSION['king']['y'] + $dy;

    // Check bounds
    if ($newX >= 0 && $newX < $size && $newY >= 0 && $newY < $size) {
        // Check enemy collision
        $blocked = false;
        foreach ($_SESSION['enemies'] as $e) {
            if ($e[0] == $newX && $e[1] == $newY) {
                $blocked = true;
                break;
            }
        }

        // Move if not blocked
        if (!$blocked) {
            $_SESSION['king']['x'] = $newX;
            $_SESSION['king']['y'] = $newY;
            $_SESSION['turn']++;

            // Add new enemies
            if (isset($enemyTurns[$_SESSION['turn']])) {
                $_SESSION['enemies'] = array_merge($_SESSION['enemies'], $enemyTurns[$_SESSION['turn']]);
            }

            // Check victory
            if ($newX == $exitX && $newY == $exitY) {
                $_SESSION['message'] = "🎉 You escaped in {$_SESSION['turn']} moves!";
            }
        } else {
            $_SESSION['message'] = "❌ Blocked by enemy!";
        }
    } else {
        $_SESSION['message'] = "⚠️ Can't move outside the board!";
    }
}

// Reset game
if (isset($_POST['reset'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>King's Escape Game</title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            background: #f0f0f0;
        }

        .board {
            display: grid;
            grid-template-columns: repeat(8, 50px);
            grid-template-rows: repeat(8, 50px);
            margin: 20px auto;
            border: 2px solid #333;
        }

        .cell {
            border: 1px solid #999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
        }

        .king {
            background: gold;
            font-weight: bold;
        }

        .enemy {
            background: crimson;
            color: white;
        }

        .exit {
            background: lightgreen;
        }

        .controls {
            margin-top: 10px;
        }

        button {
            padding: 10px;
            margin: 5px;
        }

        .message {
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>👑 King's Escape</h1>

<div class="board">
<?php
for ($y = 0; $y < $size; $y++) {
    for ($x = 0; $x < $size; $x++) {
        $class = 'cell';
        $content = '';

        // King
        if ($x == $_SESSION['king']['x'] && $y == $_SESSION['king']['y']) {
            $class .= ' king';
            $content = 'K';
        }

        // Exit
        elseif ($x == $exitX && $y == $exitY) {
            $class .= ' exit';
            $content = '🏁';
        }

        // Enemies
        foreach ($_SESSION['enemies'] as $e) {
            if ($x == $e[0] && $y == $e[1]) {
                $class .= ' enemy';
                $content = 'E';
            }
        }

        echo "<div class='$class'>$content</div>";
    }
}
?>
</div>

<div class="controls">
    <form method="post">
        <button name="move" value="up">⬆️ Up</button>
        <button name="move" value="down">⬇️ Down</button>
        <button name="move" value="left">⬅️ Left</button>
        <button name="move" value="right">➡️ Right</button>
        <button name="reset">🔄 Reset</button>
    </form>
</div>

<div class="message">
    <?php echo $_SESSION['message']; ?>
</div>

</body>
</html>
