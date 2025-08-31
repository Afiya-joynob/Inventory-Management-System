<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Inventory Management System</h2>
    <a href="add.php" class="btn">+ Add New Product</a>

    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search by name...">
        <button type="submit">Search</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>

        <?php
        $where = "";
        if (isset($_GET['search']) && $_GET['search'] != "") {
            $search = $conn->real_escape_string($_GET['search']);
            $where = "WHERE name LIKE '%$search%'";
        }

        $result = $conn->query("SELECT * FROM products $where ORDER BY id DESC");

        while($row = $result->fetch_assoc()):
            $low_stock = ($row['quantity'] < 5) ? "low-stock" : "";
        ?>
        <tr class="<?= $low_stock ?>">
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['category'] ?></td>
            <td>$<?= $row['price'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> | 
                <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
