
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_to_cart'])) {

    $id = (int)($_POST['product_id'] ?? 0);

    $stmt = $conn->prepare(
        "SELECT id, stock FROM products WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $item = $result->fetch_assoc();
    $stmt->close();

    if ($item && (int)$item['stock'] > 0) {

        $current = $_SESSION['cart'][$id] ?? 0;

        if ($current < (int)$item['stock']) {
            $_SESSION['cart'][$id] = $current + 1;
            $message = "Product successfully added to your cart!";
        } else {
            $message = "Maximum available stock reached.";
        }

    } else {
        $message = "This product is currently unavailable.";
    }
}

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: shop.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    die("Product not found.");
}

$imageName = basename($product['image'] ?? '');
$imageFile = "uploads/products/" . $imageName;
$imageUrl = "uploads/products/" . rawurlencode($imageName);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo htmlspecialchars($product['product_name']); ?> | NEXA</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #080808;
    color: white;
    font-family: Arial, sans-serif;
}

header {
    padding: 22px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #292929;
}

.logo {
    color: #d4af37;
    font-size: 30px;
    font-weight: bold;
    letter-spacing: 4px;
}

nav a {
    color: white;
    text-decoration: none;
    margin-left: 20px;
}

nav a:hover {
    color: #d4af37;
}

.container {
    max-width: 1100px;
    margin: 60px auto;
    padding: 25px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 45px;
    background: #151515;
    border: 1px solid #292929;
    border-radius: 12px;
}

.product-image img {
    width: 100%;
    height: 430px;
    object-fit: contain;
    background: #202020;
    border-radius: 10px;
}

.no-photo {
    height: 430px;
    background: #202020;
    display: grid;
    place-items: center;
    color: #d4af37;
}

.category {
    color: #d4af37;
    text-transform: uppercase;
}

h1 {
    font-size: 35px;
    color: #d4af37;
}

.price {
    font-size: 30px;
    color: #d4af37;
    font-weight: bold;
    margin: 25px 0;
}

.description {
    color: #bbb;
    line-height: 1.9;
}

.stock {
    color: #00cc77;
    margin-top: 25px;
}

.out {
    color: #ff5555;
}

.message {
    background: #173d2b;
    color: #00e69a;
    padding: 12px;
    border-radius: 5px;
    margin: 20px 0;
}

.btn {
    display: inline-block;
    padding: 14px 22px;
    margin-top: 25px;
    background: #d4af37;
    color: black;
    text-decoration: none;
    font-weight: bold;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.btn:hover {
    background: #f2d477;
}

@media(max-width:700px) {

    .container {
        grid-template-columns: 1fr;
        margin: 20px;
    }

    header {
        flex-direction: column;
        gap: 15px;
    }

}

</style>

</head>

<body>

<header>

    <div class="logo">NEXA</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="cart.php">My Cart</a>
        <a href="contacts.php">Contact</a>
    </nav>

</header>

<div class="container">

    <div class="product-image">

        <?php if ($imageName !== '' && file_exists($imageFile)): ?>

            <img
                src="<?php echo htmlspecialchars($imageUrl); ?>"
                alt="<?php echo htmlspecialchars($product['product_name']); ?>"
            >

        <?php else: ?>

            <div class="no-photo">NEXA PRODUCT</div>

        <?php endif; ?>

    </div>

    <div>

        <span class="category">
            <?php echo htmlspecialchars($product['category']); ?>
        </span>

        <h1>
            <?php echo htmlspecialchars($product['product_name']); ?>
        </h1>

        <div class="price">
            RWF <?php echo number_format((float)$product['price']); ?>
        </div>

        <h3>Product Description</h3>

        <p class="description">
            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
        </p>

        <?php if ((int)$product['stock'] > 0): ?>

            <p class="stock">
                In Stock: <?php echo (int)$product['stock']; ?>
            </p>

            <?php if ($message !== ""): ?>

                <div class="message">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <input type="hidden" name="product_id"
                       value="<?php echo (int)$product['id']; ?>">

                <button type="submit" name="add_to_cart" class="btn">
                    ADD TO CART
                </button>

            </form>

        <?php else: ?>

            <p class="stock out">Out of Stock</p>

        <?php endif; ?>

        <a href="cart.php" class="btn">
            VIEW MY CART
        </a>

        <a href="shop.php" class="btn">
            BACK TO SHOP
        </a>

    </div>

</div>

</body>
</html>

<?php $conn->close(); ?>
