<?php
$page_title = "Login Page";
include 'header.inc';
?>

<h2>Login Form</h2>

<?php if (isset($_GET['error'])): ?>
    <p class="error">Invalid username or password. Please try again.</p>
<?php endif; ?>

<form method="post" action="process.php">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required><br><br>
    
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required><br><br>
    
    <input type="hidden" name="token" value="va106202446"> 
    
    <input type="submit" value="Login">
</form>

<?php include 'footer.inc'; ?>