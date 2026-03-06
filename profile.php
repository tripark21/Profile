<?php
session_start();
require "pdo.php"; // Make sure this contains your PDO connection

// Optional: set default schema (so you don’t have to prefix queries)
$pdo->exec("SET search_path TO pf_gen");

// Array of programming languages
$languages = ["PHP", "JavaScript", "Python", "Java", "C++"];

$profileCreated = false;
$dbError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize inputs
    $fullname = htmlspecialchars(trim($_POST['fullname']));
    $age = htmlspecialchars(trim($_POST['age']));
    $course = htmlspecialchars(trim($_POST['course']));
    $favorite = htmlspecialchars(trim($_POST['favorite']));
    $bio = htmlspecialchars(trim($_POST['bio']));

    // Basic validation
    if ($fullname === "" || $age === "" || $course === "" || $bio === "") {
        $dbError = "Please fill in all required fields.";
    } else {
        // Insert into database
        try {
            $stmt = $pdo->prepare("
                INSERT INTO students_profiles 
                (fullname, age, course, favorite_language, bio)
                VALUES (:fullname, :age, :course, :favorite, :bio)
            ");

            $stmt->execute([
                'fullname' => $fullname,
                'age' => $age,
                'course' => $course,
                'favorite' => $favorite,
                'bio' => $bio
            ]);

            $profileCreated = true;

        } catch (PDOException $e) {
            $dbError = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Profile Generator</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 30px; }
        .container { width: 500px; margin: auto; }
        form { background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px #ccc; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 15px; }
        button { padding: 10px; background-color: #007bff; color: white; border: none; cursor: pointer; }
        .profile-card { margin-top: 30px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px #ccc; }
        .minor { color: red; }
        .adult { color: green; }
        .error { color: red; margin-top: 10px; }
    </style>
</head>
<body>
<div class="container">

    <h2>Student Profile Generator</h2>

    <?php if (!empty($dbError)): ?>
        <p class="error"><?php echo $dbError; ?></p>
    <?php endif; ?>

    <form id="profileForm" method="POST">
        <label>Full Name:</label>
        <input type="text" id="fullname" name="fullname" required>

        <label>Age:</label>
        <input type="number" id="age" name="age" required>

        <label>Course:</label>
        <input type="text" id="course" name="course" required>

        <label>Favorite Programming Language:</label>
        <select id="favorite" name="favorite">
            <?php foreach ($languages as $lang): ?>
                <option value="<?php echo $lang; ?>"><?php echo $lang; ?></option>
            <?php endforeach; ?>
        </select>

        <label>Short Bio:</label>
        <textarea id="bio" name="bio" required></textarea>

        <button type="submit">Generate Profile</button>
    </form>

    <?php if ($profileCreated): ?>
        <div class="profile-card">
            <h3>Student Profile</h3>
            <p><strong>Name:</strong> <?php echo $fullname; ?></p>
            <p><strong>Age:</strong> <?php echo $age; ?></p>
            <p><strong>Course:</strong> <?php echo $course; ?></p>
            <p><strong>Favorite Language:</strong> <?php echo $favorite; ?></p>
            <p><strong>Bio:</strong> <?php echo $bio; ?></p>

            <?php
            // Age status
            echo $age < 18 ? "<p class='minor'><strong>Status:</strong> Minor Student</p>" :
                              "<p class='adult'><strong>Status:</strong> Adult Student</p>";

            // Favorite language message
            echo $favorite === "PHP" ?
                "<p><strong>Message:</strong> Great! You are ready for OOP in PHP!</p>" :
                "<p><strong>Message:</strong> You will soon learn OOP using PHP!</p>";
            ?>
        </div>
    <?php endif; ?>

</div>

<script>
document.getElementById("profileForm").addEventListener("submit", function(event) {
    const fullname = document.getElementById("fullname").value.trim();
    const age = document.getElementById("age").value.trim();
    const course = document.getElementById("course").value.trim();
    const bio = document.getElementById("bio").value.trim();

    if (fullname === "" || age === "" || course === "" || bio === "") {
        alert("Please complete all fields.");
        event.preventDefault();
    }
});
</script>
</body>
</html>