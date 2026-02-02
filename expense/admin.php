<?php
session_start();
include("db.php");

/* Admin protection */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

/* Get all users */
$users = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-8">

<h1 class="text-3xl font-bold text-purple-600 text-center mb-6">
    Admin Dashboard
</h1>

<div class="text-center mb-6">
    <a href="logout.php"
       class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
       Logout
    </a>
</div>

<div class="bg-white p-6 rounded shadow max-w-5xl mx-auto">
    <h2 class="text-xl font-bold mb-4">All Users</h2>

    <table class="w-full border text-center">
        <tr class="bg-gray-200">
            <th class="border p-2">ID</th>
            <th class="border p-2">Email</th>
            <th class="border p-2">Role</th>
            <th class="border p-2">Action</th>
        </tr>

        <?php while ($e = mysqli_fetch_assoc($users)) { ?>
        <tr>
            <td class="border p-2"><?= $e['id'] ?></td>
            <td class="border p-2"><?= $e['email'] ?></td>
            <td class="border p-2"><?= $e['role'] ?></td>
            <td class="border p-2">
                <a href="edit_user.php?id=<?= $e['id'] ?>"
                   class="text-blue-600 hover:underline">
                   Edit
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>
