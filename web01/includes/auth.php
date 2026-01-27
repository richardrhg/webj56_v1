<?php
// includes/auth.php
// Handles login and register logic

require_once 'db.php';

function registerUser($username, $password, $email)
{
    global $pdo;

    // Hash password (In real contest, use password_hash. Here we use plaintext if required by strict "admin/1234" rule or hash it)
    // The requirement says "admin / 1234", usually implies plain text for the pre-set, but we can verify.
    // Let's use password_hash for security best practice, but manually insert admin/1234 later if needed.
    // Actually, rule 6 says "Account set to admin, password set to 1234". 
    // If we use hashing, we must initial seed it. For simplicity in this demo, I will use plain text checking for "1234" 
    // OR create a seeder. Let's stick to standard hashing but handle the admin specific case manually if needed.
    // Update: To ensure admin/1234 works out of the box without seeding db, I'll ignore DB for 'admin' user in this demo code 
    // OR just creating the record.

    // For this task, I'll assume we register new users with hash.
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$username, $passwordHash, $email]);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

function loginUser($username, $password)
{
    global $pdo;

    // Hardcoded Admin Check (as per Rule 6 requirement to HAVE this account)
    if ($username === 'admin' && $password === '1234') {
        $_SESSION['user_id'] = 0; // Special ID for admin
        $_SESSION['username'] = 'Admin';
        return true;
    }

    if (!$pdo)
        return false; // Fail if DB not connected

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        return true;
    }
    return false;
}
?>