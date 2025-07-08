<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Page</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }
    #sidebar {
        position: fixed;
        width: 200px;
        height: 100%;
        background-color: #333;
        padding-top: 20px;
    }
    #sidebar ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }
    #sidebar ul li {
        padding: 10px;
        text-align: center;
    }
    #sidebar ul li a {
        color: #fff;
        text-decoration: none;
    }
    #sidebar ul li:hover {
        background-color: #555;
    }
    #content {
        margin-left: 200px;
        padding: 20px;
    }
</style>
</head>
<body>
    <div id="sidebar">
        <ul>
            <li><a href="../recipe_TT/view_recipe.php">Manage Recipe</a></li>
            <li><a href="../article_TT/view_articles.php">Manage Article</a></li>
            <li><a href="../News_TT/view_news.php">Manage News</a></li>
        </ul>
    </div>
    <div id="content">
        <!-- Content of the page goes here -->
        <h1>Welcome to the Admin Panel</h1>
        <button onclick="window.location.href = 'Homepage.php';">Go to Homepage</button>
    </div>
</body>
</html>
