
<?php

$searchValue = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive search input
    $searchValue = $_POST["searchInput"] ?? "";

    // Empty Field Validation
    if (empty(trim($searchValue))) {

        $error = "Search field cannot be empty.";

    } else {

        echo "Search input received successfully.";

    }

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Search Validation</title>
</head>

<body>

    <h2>Search Recipes</h2>

    <form method="POST" action="home-dashboard.php">

        <input
            type="text"
            name="searchInput"
            placeholder="Enter recipe name or ingredient"
            value="<?php echo htmlspecialchars($searchValue); ?>"
        >

        <button type="submit">Search</button>

    </form>

    <?php

    if ($error != "") {

        echo "<p style='color:red;'>$error</p>";

    }

    ?>

</body>
</html>
