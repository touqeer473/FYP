<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Working Page | Language Identifier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <h1>Language Identifier</h1>
    <div class="nav-buttons">
        <span style="margin-right:15px;">Welcome, <?php echo $_SESSION['username']; ?></span>
        <a href="index.html">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</header>

<div class="container">
    <h2>Enter Text to Identify Language</h2>

    <!-- Text input area -->
    <textarea id="detect_text" placeholder="Write any Perso-Arabic script text (Urdu, Arabic, Pashto, Farsi, Sindhi, Punjabi)..."></textarea>

    <button id="detectBtn">Detect Language</button>

    <!-- Result -->
    <div id="detect_result" class="result-box"></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$("#detectBtn").click(function() {
    let text = $("#detect_text").val();

    if (text.trim() === "") {
        alert("Please enter text first!");
        return;
    }

    $.post("detect_lang.php", { text: text }, function(response) {
        $("#detect_result").html("<strong>Detected Language:</strong> " + response);
    });
});
</script>

</body>
</html>
