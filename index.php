<?php
// Include the database connection settings
include 'db.php';

// Connect to the database using the values from db.php
$conn = mysqli_connect($host, $user, $password, $database);

// Get all records from the book table to display later
$result = mysqli_query($conn, "SELECT * FROM booktbl");

// Initialize variables for form fields
$ISBN = "";
$Title = "";
$Copyright = "";
$Edition = "";
$Price = "";
$Quantity = "";

// Add a new book record
if (isset($_POST['add'])) {
    $Title = $_POST['title'];
    $Copyright = $_POST['copyright'];
    $Edition = $_POST['edition'];
    $Price = $_POST['price'];
    $Quantity = $_POST['quantity'];
    $ISBN = $_POST['isbn'];

    $query = "INSERT INTO booktbl (ISBN, title, copyright, edition, price, quantity)
    VALUES ('$ISBN', '$Title', '$Copyright', '$Edition', '$Price', '$Quantity')";

    mysqli_query($conn, $query);
    header("Location: index.php");
    exit();
}

// Delete a book record using ISBN
if (isset($_POST['delete'])) {
    $ISBN = $_POST['isbn'];

    $query = "DELETE FROM booktbl WHERE ISBN = '$_POST[isbn]'";
    mysqli_query($conn, $query);
    header("Location: index.php");
    exit();
}

// Update an existing book record
if (isset($_POST['edit'])) {
    $ISBN = $_POST['isbn'];
    $Title = $_POST['title'];
    $Copyright = $_POST['copyright'];
    $Edition = $_POST['edition'];
    $Price = $_POST['price'];
    $Quantity = $_POST['quantity'];

    $query = "UPDATE `booktbl` SET `Title`='$Title', `Copyright`='$Copyright', `Edition`='$Edition', `Price`='$Price', `Quantity`='$Quantity' WHERE `ISBN` = '$ISBN'";
    mysqli_query($conn, $query);
    header("Location: index.php");
    exit();
}

// Search for a book by ISBN and fill the form fields
if (isset($_POST['search'])) {
    $ISBN = $_POST['isbn'];

    $query = "SELECT * FROM booktbl WHERE ISBN = '$ISBN'";
    $search_result = mysqli_query($conn, $query);

    if (mysqli_num_rows($search_result) > 0) {
        $row = mysqli_fetch_assoc($search_result);

        $ISBN = $row['ISBN'];
        $Title = $row['Title'];
        $Copyright = $row['Copyright'];
        $Edition = $row['Edition'];
        $Price = $row['Price'];
        $Quantity = $row['Quantity'];
    } else {
        echo "<script>alert('No book found with that ISBN');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>CRUD Template</title>
</head>

<body>
    <!-- Main form for searching, editing, deleting, and adding books -->
    <form action="" method="POST">
        <table>
            <tr>
                <td><label>ISBN #:</label></td>
                <td><input value="<?php echo $ISBN; ?>" type="text" name="isbn"></td>
                <td><button type="submit" name="search">SEARCH</button></td>
                <td><button type="submit" name="edit">EDIT</button></td>
            </tr>

            <tr>
                <td><label>Title:</label></td>
                <td><input value="<?php echo $Title; ?>" type="text" name="title"></td>
                <td><button type="submit" name="delete">DELETE</button></td>
                <td><button type="submit" name="add">ADD</button></td>
            </tr>

            <tr>
                <td><label>Copyright:</label></td>
                <td><input value="<?php echo $Copyright; ?>" type="text" name="copyright"></td>
            </tr>

            <tr>
                <td><label>Edition:</label></td>
                <td><input value="<?php echo $Edition; ?>" type="text" name="edition"></td>
            </tr>

            <tr>
                <td><label>Price:</label></td>
                <td><input value="<?php echo $Price; ?>" type="number" name="price" step="0.01"></td>
            </tr>

            <tr>
                <td><label>Quantity:</label></td>
                <td><input value="<?php echo $Quantity; ?>" type="number" name="quantity"></td>
            </tr>
        </table>
    </form>

    <!-- Table to show all books currently stored in the database -->
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ISBN</th>
            <th>Title</th>
            <th>Copyright</th>
            <th>Edition</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
        </tr>

        <?php
        // Initialize totals for the table summary row
        $sumQuantity = 0;
        $sumTotal = 0;

        while ($row = mysqli_fetch_assoc($result)) {
            $rowTotal = $row['Price'] * $row['Quantity'];
            $sumQuantity += $row['Quantity'];
            $sumTotal += $rowTotal;

            echo "<tr>";
            echo "<td>" . $row['ISBN'] . "</td>";
            echo "<td>" . $row['Title'] . "</td>";
            echo "<td>" . $row['Copyright'] . "</td>";
            echo "<td>" . $row['Edition'] . "</td>";
            echo "<td>" . number_format($row['Price'], 2) . "</td>";
            echo "<td>" . $row['Quantity'] . "</td>";
            echo "<td>" . number_format($rowTotal, 2) . "</td>";
            echo "</tr>";
        }
        ?>
        <tr>
            <td colspan="5" style="text-align:right;"><strong>Grand Total:</strong></td>
            <td><strong><?php echo $sumQuantity; ?></strong></td>
            <td><strong><?php echo number_format($sumTotal, 2); ?></strong></td>
        </tr>
    </table>
</body>
</html>

 