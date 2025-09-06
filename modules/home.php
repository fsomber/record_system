<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    if (!empty($name) && !empty($email)) {
        addData($name, $email);
        echo "<p style='color:green;'>Record added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Please fill in all fields.</p>";
    }
}

echo "<h1>Welcome to Home Module</h1>";
echo greet("Red stephen curry"); 
?>


<form method="post">
    <label>Name:</label><br>
    <input type="text" name="name"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <input type="submit" value="Submit">
</form>

<hr>

<h2>Submitted Records:</h2>
<?php

showTable();
?>
