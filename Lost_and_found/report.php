<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php include 'db_connect.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Report Item</title>
    <style>
        body { font-family: Arial; margin: 40px; line-height: 1.6; }
        form { max-width: 400px; background: #f4f4f4; padding: 20px; border-radius: 8px; }
        input, select, textarea { width: 100%; margin-bottom: 10px; padding: 8px; }
        button { background: #28a745; color: white; border: none; padding: 10px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Post Lost or Found Item</h2>
    <form action="report.php" method="POST">
        <input type="text" name="title" placeholder="Item Name (e.g. iPhone 13)" required>
        
        <select name="category">
            <option value="Electronics">Electronics</option>
            <option value="Documents">Documents</option>
            <option value="Personal Accessories">Personal Accessories</option>
        </select>

        <select name="type">
            <option value="Lost">I Lost This</option>
            <option value="Found">I Found This</option>
        </select>

        <textarea name="description" placeholder="Short description..."></textarea>
        
        <button type="submit" name="submit">Submit Report</button>
    </form>

    <?php
    if(isset($_POST['submit'])){
        $title = $_POST['title'];
        $cat = $_POST['category'];
        $type = $_POST['type'];
        $desc = $_POST['description'];

        $sql = "INSERT INTO items (title, category, status, description) VALUES ('$title', '$cat', '$type', '$desc')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color:green;'>Success! Item recorded.</p>";
            echo "<a href='index.php'>View All Items</a>";
        }
    }
    ?>
</body>
</html>