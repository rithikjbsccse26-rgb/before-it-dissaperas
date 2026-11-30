
<?php
require_once "db.php";

$search = trim($_GET["search"] ?? "");
$category = $_GET["category"] ?? "All";
$sort = ($_GET["sort"] ?? "newest") === "oldest" ? "ASC" : "DESC";

$sql = "SELECT * FROM memories WHERE
        (title LIKE ? OR place LIKE ? OR story LIKE ?)";

$searchTerm = "%" . $search . "%";

if ($category !== "All") {
    $sql .= " AND category = ?";
}

$sql .= " ORDER BY memory_date " . $sort;

$stmt = $conn->prepare($sql);

if ($category !== "All") {
    $stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $category);
} else {
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Memories | Before It Disappears</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="nav">
<a class="brand" href="index.html">Before It <span>Disappears.</span></a>
<button class="menu-btn" id="menuBtn" aria-label="Open menu">☰</button>

<div class="navlinks" id="navLinks">
<a href="index.html">Home</a>
<a href="memories.php">Memories</a>
<a href="share.html">Share</a>
<a href="places.html">Places</a>
<a href="timeline.html">Timeline</a>
<a href="dashboard.html">Dashboard</a>
<a href="favourites.html">Favourites</a>
<a href="profile.html">Profile</a>
<a href="about.html">About</a>
<a href="faq.html">FAQ</a>
</div>
</nav>

<header class="pagehead">
<p class="eyebrow">THE MEMORY COLLECTION</p>
<h1>Stories that stay.</h1>
<p>Browse memories saved in the database.</p>
</header>

<main class="section">

<div class="section-title">
<div>
<p class="eyebrow">THE ARCHIVE</p>
<h2>Remembered moments</h2>
</div>
<a class="btn ghost" href="share.html">Add memory</a>
</div>

<form class="filters" method="GET" action="memories.php">
<input
type="text"
name="search"
placeholder="Search title, place or story..."
value="<?php echo htmlspecialchars($search); ?>"
>

<select name="category">
<?php
$categories = ["All", "Travel", "Childhood", "Friends", "Nature", "Family", "Other"];
foreach ($categories as $item) {
    $selected = ($category === $item) ? "selected" : "";
    echo "<option value=\"" . htmlspecialchars($item) . "\" $selected>" .
         htmlspecialchars($item) . "</option>";
}
?>
</select>

<select name="sort">
<option value="newest" <?php echo $sort === "DESC" ? "selected" : ""; ?>>Newest first</option>
<option value="oldest" <?php echo $sort === "ASC" ? "selected" : ""; ?>>Oldest first</option>
</select>

<button class="btn" type="submit">Search</button>
</form>

<div class="cards">

<?php if ($result->num_rows > 0): ?>

<?php while ($memory = $result->fetch_assoc()): ?>

<article class="memory-card">

<img
src="<?php echo htmlspecialchars($memory["image"] ?: "https://images.unsplash.com/photo-1470770841072-f978cf4d019e?w=900"); ?>"
alt="Memory photograph"
>

<div class="card-body">

<h3><?php echo htmlspecialchars($memory["title"]); ?></h3>

<p>
<?php echo htmlspecialchars($memory["category"]); ?>
·
<?php echo htmlspecialchars($memory["place"]); ?>
</p>

<p><?php echo nl2br(htmlspecialchars($memory["story"])); ?></p>

<small>
Memory date:
<?php echo htmlspecialchars($memory["memory_date"]); ?>
</small>

</div>
</article>

<?php endwhile; ?>

<?php else: ?>

<p>No memories found. Add your first memory!</p>

<?php endif; ?>

</div>
</main>

<footer>
<strong>BEFORE IT DISAPPEARS © 2026</strong>
<p>A little archive for the moments we carry with us.</p>
<small>PHP and MySQL database connected</small>
</footer>

<script>
const menuBtn = document.getElementById("menuBtn");

if (menuBtn) {
    menuBtn.onclick = () => {
        document.getElementById("navLinks").classList.toggle("open");
    };
}
</script>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
