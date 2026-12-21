
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = "";

// ADD PRODUCT TO CART
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_to_cart'])) {

    $id = (int)($_POST['product_id'] ?? 0);

    $stmt = $conn->prepare(
        "SELECT id, product_name, stock FROM products WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();

    if ($product && (int)$product['stock'] > 0) {

        $currentQuantity = $_SESSION['cart'][$id] ?? 0;

        if ($currentQuantity < (int)$product['stock']) {
            $_SESSION['cart'][$id] = $currentQuantity + 1;
            $message = "Product added to your cart successfully!";
        } else {
            $message = "Sorry, maximum available stock reached.";
        }

    } else {
        $message = "Product is unavailable.";
    }
}

// UPDATE QUANTITY
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_cart'])) {

    $id = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 1);

    if ($quantity <= 0) {
        unset($_SESSION['cart'][$id]);
    } else {

        $stmt = $conn->prepare(
            "SELECT stock FROM products WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        $stmt->close();

        if ($product) {

            $quantity = min($quantity, (int)$product['stock']);

            if ($quantity > 0) {
                $_SESSION['cart'][$id] = $quantity;
            } else {
                unset($_SESSION['cart'][$id]);
            }

        } else {
            unset($_SESSION['cart'][$id]);
        }
    }

    $message = "Cart updated successfully!";
}

// REMOVE PRODUCT
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['remove_product'])) {

    $id = (int)($_POST['product_id'] ?? 0);

    unset($_SESSION['cart'][$id]);

    $message = "Product removed from cart.";
}

// FETCH CART PRODUCTS
$cartProducts = [];
$total = 0;

if (!empty($_SESSION['cart'])) {

    $stmt = $conn->prepare(
        "SELECT id, product_name, price, image, stock
         FROM products WHERE id = ?"
    );

    foreach ($_SESSION['cart'] as $id => $quantity) {

        $id = (int)$id;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $product = $result->fetch_assoc();

        if ($product) {

            $product['quantity'] = min(
                (int)$quantity,
                (int)$product['stock']
            );

            if ($product['quantity'] <= 0) {
                unset($_SESSION['cart'][$id]);
                continue;
            }

            $_SESSION['cart'][$id] = $product['quantity'];

            $product['subtotal'] =
                (float)$product['price'] * $product['quantity'];

            $total += $product['subtotal'];

            $cartProducts[] = $product;

        } else {
            unset($_SESSION['cart'][$id]);
        }
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>NEXA | Shopping Cart</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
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
    padding: 50px 7%;
}

h1 {
    color: #d4af37;
    margin-bottom: 30px;
}

.message {
    background: #173d2b;
    color: #00e69a;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 5px;
}

.cart-item {
    display: flex;
    align-items: center;
    gap: 25px;
    padding: 20px;
    background: #151515;
    border: 1px solid #292929;
    border-radius: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.cart-item img {
    width: 130px;
    height: 120px;
    object-fit: contain;
    background: #222;
    border-radius: 7px;
}

.no-photo {
    width: 130px;
    height: 120px;
    background: #222;
    display: grid;
    place-items: center;
    color: #d4af37;
}

.item-info {
    flex: 1;
    min-width: 150px;
}

.item-info h3 {
    margin-bottom: 12px;
}

.price {
    color: #d4af37;
    font-weight: bold;
    margin-bottom: 10px;
}

input[type="number"] {
    width: 75px;
    padding: 10px;
    background: #222;
    color: white;
    border: 1px solid #555;
    border-radius: 5px;
}

button, .btn {
    border: none;
    padding: 11px 17px;
    background: #d4af37;
    color: black;
    font-weight: bold;
    cursor: pointer;
    border-radius: 5px;
    text-decoration: none;
    display: inline-block;
}

button:hover, .btn:hover {
    background: #f2d477;
}

.remove {
    background: #b52b2b;
    color: white;
}

.remove:hover {
    background: #e04444;
}

.subtotal {
    color: #d4af37;
    font-weight: bold;
    margin-top: 12px;
}

.summary {
    background: #151515;
    border: 1px solid #d4af37;
    padding: 25px;
    margin-top: 30px;
    border-radius: 10px;
    text-align: right;
}

.summary h2 {
    color: #d4af37;
    margin-bottom: 20px;
}

.checkout-btn {
    background: #d4af37;
    margin-right: 10px;
}

.continue-btn {
    background: #333;
    color: white;
}

.continue-btn:hover {
    background: #555;
}

.empty {
    text-align: center;
    padding: 60px 20px;
    background: #151515;
    border-radius: 10px;
}

.empty p {
    color: #aaa;
    margin: 15px 0;
}

footer {
    text-align: center;
    padding: 30px;
    color: #888;
    border-top: 1px solid #292929;
    margin-top: 50px;
}

@media(max-width: 600px) {

    header {
        flex-direction: column;
        gap: 20px;
    }

    .cart-item {
        align-items: flex-start;
    }

    .summary {
        text-align: center;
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

    <h1>MY SHOPPING CART</h1>

    <?php if ($message !== ""): ?>

        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>

    <?php if (!empty($cartProducts)): ?>

        <?php foreach ($cartProducts as $product): ?>

            <?php
            $imageName = basename($product['image'] ?? '');
            $imageFile = "uploads/products/" . $imageName;
            $imageUrl = "uploads/products/" . rawurlencode($imageName);
            ?>

            <div class="cart-item">

                <?php if ($imageName !== '' && file_exists($imageFile)): ?>

                    <img
                        src="<?php echo htmlspecialchars($imageUrl); ?>"
                        alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                    >

                <?php else: ?>

                    <div class="no-photo">NEXA</div>

                <?php endif; ?>

                <div class="item-info">

                    <h3>
                        <?php echo htmlspecialchars($product['product_name']); ?>
                    </h3>

                    <p class="price">
                        RWF <?php echo number_format($product['price']); ?>
                    </p>

                    <p>
                        Available stock:
                        <?php echo (int)$product['stock']; ?>
                    </p>

                </div>

                <div>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?php echo (int)$product['id']; ?>"
                        >

                        <input
                            type="number"
                            name="quantity"
                            value="<?php echo (int)$product['quantity']; ?>"
                            min="1"
                            max="<?php echo (int)$product['stock']; ?>"
                            required
                        >

                        <button type="submit" name="update_cart">
                            UPDATE
                        </button>

                    </form>

                    <p class="subtotal">
                        Subtotal: RWF
                        <?php echo number_format($product['subtotal']); ?>
                    </p>

                    <form method="POST" style="margin-top:10px;">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?php echo (int)$product['id']; ?>"
                        >

                        <button
                            type="submit"
                            name="remove_product"
                            class="remove"
                        >
                            REMOVE
                        </button>

                    </form>

                </div>

            </div>

        <?php endforeach; ?>

        <div class="summary">

            <h2>
                TOTAL: RWF <?php echo number_format($total); ?>
            </h2>

            <a href="checkout.php" class="btn checkout-btn">
                PROCEED TO CHECKOUT
            </a>

            <a href="shop.php" class="btn continue-btn">
                CONTINUE SHOPPING
            </a>

        </div>

    <?php else: ?>

        <div class="empty">

            <h2>Your Cart Is Empty</h2>

            <p>You have not added any products yet.</p>

            <a href="shop.php" class="btn">
                EXPLORE PRODUCTS
            </a>

        </div>

    <?php endif; ?>

</div>

<footer>

    &copy; <?php echo date("Y"); ?>
    NEXA - Next Generation Smart Life.
    All Rights Reserved.

</footer>

</body>

</html>

<?php
$conn->close();
?>
