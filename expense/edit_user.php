<?php
session_start();
include("db.php");

/* Only admin allowed */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

/* Get user details */
$result = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id = $id"
);
$user = mysqli_fetch_assoc($result);

/* Update role */
if (isset($_POST['update'])) {

    $role = $_POST['role'];

    mysqli_query(
        $conn,
        "UPDATE users SET role='$role' WHERE id=$id"
    );

    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center
             bg-gradient-to-r from-green-200 via-blue-200 to-blue-400">

<div class="bg-white p-8 rounded shadow w-96">

    <h2 class="text-2xl font-bold text-center text-purple-600 mb-6">
        Edit User Role
    </h2>

    <form method="post" class="space-y-4">

        <p class="text-center text-gray-700">
            <?= $user['email'] ?>
        </p>

        <select name="role"
                class="w-full p-2 border rounded">
            <option value="user"
                <?= $user['role']=='user' ? 'selected' : '' ?>>
                User
            </option>
            <option value="admin"
                <?= $user['role']=='admin' ? 'selected' : '' ?>>
                Admin
            </option>
        </select>

        <button type="submit"
                name="update"
                class="w-full py-2 rounded text-white
                       bg-purple-600 hover:bg-purple-700">
            Update Role
        </button>

        <a href="admin.php"
           class="block text-center text-sm text-gray-700 hover:underline">
           Cancel
        </a>

    </form>

</div>

</body>
</html>
