<?php

require_once "config.php";

$message = "";
$error = "";
$searchValue = "";
$filteredRecipes = [];
$selectedRecipe = null;

// Add Your Recipe form
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["addRecipe"])) {

    $name = trim($_POST["recipeName"] ?? "");
    $ingredients = trim($_POST["ingredients"] ?? "");
    $preparationTime = trim($_POST["preparationTime"] ?? "");
    $cookingTime = trim($_POST["cookingTime"] ?? "");
    $instructions = trim($_POST["instructions"] ?? "");

    if ($name === "" || $ingredients === "" || $preparationTime === "" ||
        $cookingTime === "" || $instructions === "") {

        $message = "All recipe fields are required.";

    } elseif (strlen($name) > 100) {

        $message = "Recipe name cannot be more than 100 characters.";

    } else {

        $stmt = $conn->prepare("INSERT INTO recipes (name, ingredients, preparation_time, cooking_time, instructions) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $ingredients, $preparationTime, $cookingTime, $instructions);

        if ($stmt->execute()) {
            $message = "Your recipe has been added successfully!";
        } else {
            $message = "Could not save the recipe. Please try again.";
        }

        $stmt->close();
    }
}

// Search Recipes
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["searchRecipes"])) {

    $searchValue = trim($_POST["searchInput"] ?? "");

    if ($searchValue === "") {
        $error = "Search field cannot be empty.";
    } elseif (strlen($searchValue) > 50) {
        $error = "Search text cannot be more than 50 characters.";
    } else {
        $search = "%" . $searchValue . "%";
        $stmt = $conn->prepare("SELECT * FROM recipes WHERE name LIKE ? OR ingredients LIKE ? ORDER BY id DESC");
        $stmt->bind_param("ss", $search, $search);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $filteredRecipes[] = $row;
        }

        $stmt->close();
    }

} else {

    // Show all recipes by default
    $result = $conn->query("SELECT * FROM recipes ORDER BY id DESC");

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $filteredRecipes[] = $row;
        }
    }
}

// Show selected recipe details
if (isset($_GET["id"])) {

    $id = (int) $_GET["id"];

    $stmt = $conn->prepare("SELECT * FROM recipes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $selectedRecipe = $result->fetch_assoc();
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Recipe Book</title>
    <link rel="stylesheet" href="home-dashboard.css">
</head>

<body>

    <header>
        <h1>Recipe Book</h1>
        <p>Find and explore delicious recipes</p>
    </header>

    <nav>
        <a href="home-dashboard.php#home">Home</a>
        <a href="home-dashboard.php#recipes">Search Recipes</a>
        <a href="home-dashboard.php#addRecipe">Add Your Recipe</a>
        <a href="home-dashboard.php#recipeDetails">Recipe Details</a>

        <button onclick="window.location.href='login.html'">
            Log Out
        </button>
    </nav>

    <main>

        <section id="home">
            <h2>Welcome to Recipe Book</h2>
            <p>
                Discover different recipes and learn how to cook
                delicious food at home.
            </p>
        </section>

        <!-- Search Recipes Section -->
        <section id="recipes">

            <h2>Search Recipes</h2>

            <form method="POST" action="home-dashboard.php#recipes">

                <input
                    type="text"
                    name="searchInput"
                    id="searchInput"
                    placeholder="Enter recipe name or ingredient"
                    value="<?php echo htmlspecialchars($searchValue); ?>"
                >

                <button type="submit" name="searchRecipes">Search</button>

                <a href="home-dashboard.php#recipes">
                    <button type="button">Show All</button>
                </a>

            </form>

            <?php if ($error != ""): ?>
                <p class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <div id="recipeList" class="recipe-list">

                <?php if (count($filteredRecipes) > 0): ?>

                    <?php foreach ($filteredRecipes as $recipe): ?>

                        <div class="recipe-card">

                            <h3>
                                <?php echo htmlspecialchars($recipe["name"]); ?>
                            </h3>

                            <p>
                                Ingredients:
                                <?php echo htmlspecialchars($recipe["ingredients"]); ?>
                            </p>

                            <a href="home-dashboard.php?id=<?php echo (int)$recipe["id"]; ?>#recipeDetails">
                                <button type="button">View Details</button>
                            </a>

                        </div>

                    <?php endforeach; ?>

                <?php elseif ($error == ""): ?>

                    <p>No recipes found.</p>

                <?php endif; ?>

            </div>

        </section>

        <!-- Add Your Recipe Section -->
        <section id="addRecipe">

            <h2>Add Your Recipe</h2>

            <?php if ($message != ""): ?>
                <p class="success-message">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="home-dashboard.php#addRecipe">

                <label for="recipeName">Recipe Name:</label><br>
                <input type="text" id="recipeName" name="recipeName" maxlength="100" required>
                <br><br>

                <label for="ingredients">Ingredients:</label><br>
                <textarea id="ingredients" name="ingredients" rows="3" required></textarea>
                <br><br>

                <label for="preparationTime">Preparation Time:</label><br>
                <input type="text" id="preparationTime" name="preparationTime" placeholder="e.g. 20 minutes" required>
                <br><br>

                <label for="cookingTime">Cooking Time:</label><br>
                <input type="text" id="cookingTime" name="cookingTime" placeholder="e.g. 40 minutes" required>
                <br><br>

                <label for="instructions">Instructions:</label><br>
                <textarea id="instructions" name="instructions" rows="5" required></textarea>
                <br><br>

                <button type="submit" name="addRecipe">Submit Recipe</button>

            </form>

        </section>

        <!-- Recipe Details Section -->
        <section id="recipeDetails">

            <h2>Recipe Details</h2>

            <?php if ($selectedRecipe != null): ?>

                <h3>
                    <?php echo htmlspecialchars($selectedRecipe["name"]); ?>
                </h3>

                <p>
                    Ingredients:
                    <?php echo htmlspecialchars($selectedRecipe["ingredients"]); ?>
                </p>

                <p>
                    Preparation Time:
                    <?php echo htmlspecialchars($selectedRecipe["preparation_time"]); ?>
                </p>

                <p>
                    Cooking Time:
                    <?php echo htmlspecialchars($selectedRecipe["cooking_time"]); ?>
                </p>

                <p>
                    Instructions:
                    <?php echo htmlspecialchars($selectedRecipe["instructions"]); ?>
                </p>

            <?php else: ?>

                <p>Select a recipe to see its details.</p>

            <?php endif; ?>

        </section>

    </main>

    <footer>
        <p>Recipe Book 2026</p>
    </footer>

</body>
</html>
