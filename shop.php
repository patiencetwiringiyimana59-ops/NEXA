
<?php
session_start();
require_once "db.php";

$isLoggedIn = isset($_SESSION['user_id']);

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
$types = "";

if ($search !== "") {
    $sql .= " AND (product_name LIKE ? OR description LIKE ?)";
    $keyword = "%".$search."%";
    $params[] = $keyword;
    $params[] = $keyword;
    $types .= "ss";
}

if ($category !== "") {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Unable to load products.");
}

if ($params) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$products = $stmt->get_result();

$categories = $conn->query(
    "SELECT DISTINCT category FROM products ORDER BY category"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NEXA | Smart Technology Shop</title>

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#080808;color:white;font-family:Arial,sans-serif}

/* FIXED HEADER */
header{
    position:sticky;top:0;z-index:9999;
    padding:15px 6%;background:rgba(8,8,8,.98);
    display:flex;justify-content:space-between;align-items:center;
    flex-wrap:wrap;gap:15px;border-bottom:1px solid #d6b46a
}
.logo a{color:#d6b46a;font-size:30px;font-weight:bold;letter-spacing:4px;text-decoration:none}
.logo span{display:block;color:white;font-size:9px;letter-spacing:2px}
nav{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:20px}
nav a{color:white;text-decoration:none;font-size:14px;white-space:nowrap}
nav a:hover{color:#d6b46a}

/* HERO */
.hero{
    padding:75px 20px;text-align:center;
    background:linear-gradient(120deg,#171717,#080808)
}
.hero h1{color:#d6b46a;font-size:42px;margin-bottom:15px}
.hero p{color:#aaa;line-height:1.7}

/* SHOP */
.shop{padding:50px 7%}
.shop-title{color:#d6b46a;font-size:30px;margin-bottom:25px}
.filters{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:35px}
.filters input,.filters select{
    padding:13px;background:#1b1b1b;border:1px solid #444;
    color:white;border-radius:5px
}
.filters input{flex:1;min-width:180px}
.filters button{
    padding:13px 25px;background:#d6b46a;
    border:none;font-weight:bold;cursor:pointer;border-radius:5px
}
.products{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:25px
}
.product{
    background:#151515;border:1px solid #393020;
    border-radius:10px;overflow:hidden;transition:.3s
}
.product:hover{transform:translateY(-5px);border-color:#d6b46a}
.product img{
    width:100%;height:220px;object-fit:contain;
    background:#202020;padding:12px
}
.no-photo{
    height:220px;background:#202020;display:flex;
    align-items:center;justify-content:center;color:#d6b46a
}
.product-info{padding:20px}
.category{color:#d6b46a;font-size:12px;text-transform:uppercase}
.product h3{margin:12px 0;font-size:19px}
.description{color:#aaa;font-size:14px;line-height:1.6;min-height:45px}
.price{color:#d6b46a;font-size:21px;font-weight:bold;margin:17px 0}
.stock{color:#00cc77;font-size:13px}
.out{color:#ff5555}
.contact{
    display:block;text-align:center;padding:13px;margin-top:12px;
    background:#d6b46a;color:black;text-decoration:none;
    font-weight:bold;border-radius:5px
}
.contact:hover{background:#f2d477}
.empty{text-align:center;color:#aaa;padding:50px 10px;grid-column:1/-1}
footer{
    text-align:center;padding:30px;border-top:1px solid #594727;
    color:#888;margin-top:50px
}
footer span{color:#d6b46a}

@media(max-width:800px){
    header{flex-direction:column}
    nav{gap:13px}
    nav a{font-size:13px}
    .hero h1{font-size:30px}
    .shop{padding:35px 5%}
}
</style>
</head>

<body>

<header>
    <div class="logo">
        <a href="index.php">NEXA</a>
        <span>NEXT GENERATION SMART LIFE</span>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="smart-homes.php">Smart Homes</a>
        <a href="shop.php">Shop</a>
        <a href="about.php">About</a>
        <a href="team.php">Our Team</a>
        <a href="contacts.php">Contact</a>
        <a href="cart.php">Cart</a>

        <?php if ($isLoggedIn): ?>
            <a href="my-orders.php">My Orders</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>

<section class="hero">
    <h1>NEXA TECHNOLOGY SHOP</h1>
    <p>
        Discover Smart Devices, Networking Equipment,
        Security Systems and Professional Tools.
    </p>
</section>

<section class="shop">
    <h2 class="shop-title">Explore Our Products</h2>

    <form method="GET" class="filters">
        <input type="text" name="search"
               placeholder="Search products..."
               value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">

        <select name="category">
            <option value="">All Categories</option>

            <?php if ($categories): ?>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars($cat['category'], ENT_QUOTES, 'UTF-8'); ?>"
                        <?php echo ($category === $cat['category']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['category']); ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>

        <button type="submit">SEARCH</button>
    </form>

    <div class="products">
        <?php if ($products && $products->num_rows > 0): ?>

            <?php while ($product = $products->fetch_assoc()): ?>
                <?php
                $imageName = basename($product['image'] ?? '');
                $imageFile = __DIR__ . "/uploads/products/" . $imageName;
                $imageUrl = "uploads/products/" . rawurlencode($imageName);
                ?>

                <div class="product">

                    <?php if ($imageName !== '' && file_exists($imageFile)): ?>
                        <img src="<?php echo htmlspecialchars($imageUrl); ?>"
                             alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                    <?php else: ?>
                        <div class="no-photo">NEXA PRODUCT</div>
                    <?php endif; ?>

                    <div class="product-info">
                        <span class="category">
                            <?php echo htmlspecialchars($product['category']); ?>
                        </span>

                        <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>

                        <p class="description">
                            <?php
                            $description = $product['description'] ?? '';
                            echo htmlspecialchars(
                                strlen($description) > 100
                                ? substr($description, 0, 100) . '...'
                                : $description
                            );
                            ?>
                        </p>

                        <div class="price">
                            RWF <?php echo number_format((float)$product['price']); ?>
                        </div>

                        <?php if ((int)$product['stock'] > 0): ?>
                            <p class="stock">
                                In Stock: <?php echo (int)$product['stock']; ?>
                            </p>
                        <?php else: ?>
                            <p class="stock out">Out of Stock</p>
                        <?php endif; ?>

                        <a href="product-details.php?id=<?php echo (int)$product['id']; ?>"
                           class="contact">VIEW PRODUCT</a>

                        <a href="contacts.php" class="contact">MAKE AN ENQUIRY</a>
                    </div>
                </div>
            <?php endwhile; ?>

        <?php else: ?>
            <div class="empty">
                <h2>No Products Found</h2>
                <p>Products will appear here when they are added.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<footer>
    <p>&copy; <?php echo date("Y"); ?>
    <span>NEXA</span> - Next Generation Smart Life. All Rights Reserved.</p>
</footer>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
