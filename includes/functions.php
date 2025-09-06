<?php
session_start();


function showMenu() {
    echo "
    <hr>
    <a href='index.php?module=home'>Home</a> | 
    <a href='index.php?module=about'>About</a> | 
    <a href='index.php?module=contact'>Contact</a>
    <hr>
    ";
}


function greet($name) {
    return "Hello, " . htmlspecialchars($name) . "!";
}


function addData($name, $email) {
    if (!isset($_SESSION['data'])) {
        $_SESSION['data'] = [];
    }
    $_SESSION['data'][] = [
        'name' => $name,
        'email' => $email
    ];
}


function showTable() {
    if (isset($_SESSION['data']) && count($_SESSION['data']) > 0) {
        echo "<table border='1' cellpadding='5' cellspacing='0'>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                </tr>";
        foreach ($_SESSION['data'] as $row) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>" . htmlspecialchars($row['email']) . "</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No records yet.</p>";
    }
}
?>
