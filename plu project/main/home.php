<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>plukeuken</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #4facfe;
            padding: 10px 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
            font-weight: bold;
        }
        .navbar a:hover {
            text-decoration: underline;
        }
        .search-box {
            display: flex;
        }
        .search-box input {
            padding: 6px;
            border: none;
            border-radius: 6px 0 0 6px;
            outline: none;
            width: 200px;
        }
        .search-box button {
            padding: 6px 12px;
            border: none;
            background: #00c6fb;
            color: white;
            border-radius: 0 6px 6px 0;
            cursor: pointer;
        }
        .search-box button:hover {
            background: #009edb;
        }
        .content {
            padding: 20px;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            animation: popin 0.3s ease;
        }
        .modal-content h2 {
            margin: 0 0 10px;
        }
        .modal-content button {
            margin-top: 15px;
            padding: 8px 16px;
            background: #4facfe;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .modal-content button:hover {
            background: #009edb;
        }
        @keyframes popin {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body>

<?php if (isset($_SESSION['just_logged_in']) && $_SESSION['just_logged_in'] === true): ?>
    <div class="modal" id="welcomeModal">
        <div class="modal-content">
            <h2>Welkom <?php echo $_SESSION['username']; ?> 🎉</h2>
            <p>lekker kanker cocken</p>
            <button onclick="closeModal()">Ok</button>
        </div>
    </div>
    <script>
        // Show the modal on first login
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("welcomeModal").style.display = "flex";
        });

        function closeModal() {
            document.getElementById("welcomeModal").style.display = "none";
        }
    </script>
    <?php unset($_SESSION['just_logged_in']); // clear flag so it only shows once ?>
<?php endif; ?>

<div class="navbar">
    <div class="links">
        <a href="home.php">Home</a>
        <a href="#">Library</a>
        <a href="logout.php">Logout</a>
    </div>
    <form class="search-box" method="get" action="">
        <input type="text" name="q" placeholder="Search PDFs..." required>
        <button type="submit">Search</button>
    </form>
</div>

<div class="content">
    <?php
    if (isset($_GET['q'])) {
        $query = htmlspecialchars($_GET['q']);
        echo "<h3>Search results for: <em>$query</em></h3>";
        echo "<p>(Later this will scan through your PDF library...)</p>";
    } else {
        echo "<h2>Welcome to the PDF Library</h2><p>Use the search bar above to find files.</p>";
    }
    ?>
</div>

</body>
</html>
