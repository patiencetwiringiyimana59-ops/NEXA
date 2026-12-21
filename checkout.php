
<?php
session_start();
require_once "db.php";

// Require customer login
if (!isset($_SESSION['user_id']) || (int)$_SESSION['user_id'] <= 0) {
    header("Location: login.php");
    exit();
}

$userId = (int)$_SESSION['user_id'];

// Ensure cart exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = "";

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// PROCESS ORDER
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = "Invalid request. Please refresh the page.";

    } else {

        $customerName = trim($_POST['customer_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($customerName === "" || $phone === "" || $address === "") {
            $error = "Please complete all checkout fields.";

        } else {

            try {

                $conn->begin_transaction();

                $cartItems = [];
                $total = 0;

                // Verify products and stock
                $productStmt = $conn->prepare(
                    "SELECT id, product_name, price, stock
                     FROM products
                     WHERE id = ?
                     FOR UPDATE"
                );

                foreach ($_SESSION['cart'] as $id => $quantity) {

                    $id = (int)$id;
                    $quantity = (int)$quantity;

                    if ($id <= 0 || $quantity <= 0) {
                        throw new Exception("Invalid cart information.");
                    }

                    $productStmt->bind_param("i", $id);
                    $productStmt->execute();

                    $result = $productStmt->get_result();
                    $product = $result->fetch_assoc();

                    if (!$product) {
                        throw new Exception(
                            "A product in your cart no longer exists."
                        );
                    }

                    if ((int)$product['stock'] < $quantity) {
                        throw new Exception(
                            $product['product_name'] .
                            " does not have enough stock."
                        );
                    }

                    $product['quantity'] = $quantity;
                    $product['price'] = (float)$product['price'];

                    $product['subtotal'] =
                        $product['price'] * $quantity;

                    $total += $product['subtotal'];

                    $cartItems[] = $product;
                }

                $productStmt->close();

                if (empty($cartItems)) {
                    throw new Exception("Your cart is empty.");
                }

                // Save order with customer user_id
                $status = "Pending";

                $orderStmt = $conn->prepare(
                    "INSERT INTO orders
                    (user_id, customer_name, phone, address,
                     total_amount, order_status)
                    VALUES (?, ?, ?, ?, ?, ?)"
                );

                $orderStmt->bind_param(
                    "isssds",
                    $userId,
                    $customerName,
                    $phone,
                    $address,
                    $total,
                    $status
                );

                $orderStmt->execute();

                $orderId = $conn->insert_id;

                $orderStmt->close();

                // Save purchased products
                $itemStmt = $conn->prepare(
                    "INSERT INTO order_items
                    (order_id, product_id, quantity, price)
                    VALUES (?, ?, ?, ?)"
                );

                // Deduct stock
                $stockStmt = $conn->prepare(
                    "UPDATE products
                     SET stock = stock - ?
                     WHERE id = ? AND stock >= ?"
                );

                foreach ($cartItems as $item) {

                    $productId = (int)$item['id'];
                    $quantity = (int)$item['quantity'];
                    $price = (float)$item['price'];

                    $itemStmt->bind_param(
                        "iiid",
                        $orderId,
                        $productId,
                        $quantity,
                        $price
                    );

                    $itemStmt->execute();

                    $stockStmt->bind_param(
                        "iii",
                        $quantity,
                        $productId,
                        $quantity
                    );

                    $stockStmt->execute();

                    if ($stockStmt->affected_rows !== 1) {
                        throw new Exception(
                            "Stock could not be updated. Please try again."
                        );
                    }
                }

                $itemStmt->close();
                $stockStmt->close();

                // Commit order
                $conn->commit();

                // Clear cart
                $_SESSION['cart'] = [];

                // Save confirmation information
                $_SESSION['order_success'] = $orderId;

                unset($_SESSION['csrf_token']);

                header("Location: order-confirmation.php");
                exit();

            } catch (Throwable $e) {

                $conn->rollback();

                $error = $e->getMessage();
            }
        }
    }
}

// FETCH CHECKOUT PRODUCTS
$checkoutProducts = [];
$grandTotal = 0;

if (!empty($_SESSION['cart'])) {

    $stmt = $conn->prepare(
        "SELECT id, product_name, price, stock
         FROM products
         WHERE id = ?"
    );

    foreach ($_SESSION['cart'] as $id => $quantity) {

        $id = (int)$id;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $product = $result->fetch_assoc();

        if ($product) {

            $quantity = min(
                (int)$quantity,
                (int)$product['stock']
            );

            if ($quantity <= 0) {
                unset($_SESSION['cart'][$id]);
                continue;
            }

            $_SESSION['cart'][$id] = $quantity;

            $product['quantity'] = $quantity;

            $product['subtotal'] =
                (float)$product['price'] * $quantity;

            $grandTotal += $product['subtotal'];

            $checkoutProducts[] = $product;

        } else {
            unset($_SESSION['cart'][$id]);
        }
    }

    $stmt->close();
}

if (empty($checkoutProducts)) {
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>NEXA | Checkout</title>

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
    width: 86%;
    max-width: 1100px;
    margin: 50px auto;
}

h1 {
    color: #d4af37;
    margin-bottom: 30px;
}

.checkout-layout {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 30px;
}

.box {
    background: #151515;
    border: 1px solid #292929;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 20px;
}

h2 {
    color: #d4af37;
    margin-bottom: 22px;
}

label {
    display: block;
    margin-bottom: 8px;
    margin-top: 17px;
}

input, textarea {
    width: 100%;
    padding: 13px;
    background: #222;
    color: white;
    border: 1px solid #555;
    border-radius: 5px;
    outline: none;
}

textarea {
    height: 110px;
    resize: vertical;
}

input:focus, textarea:focus {
    border-color: #d4af37;
}

button, .btn {
    border: none;
    padding: 14px 20px;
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

.place-order {
    width: 100%;
    margin-top: 25px;
    font-size: 16px;
}

.product-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid #333;
}

.product-row span:last-child {
    color: #d4af37;
    font-weight: bold;
}

.total {
    display: flex;
    justify-content: space-between;
    margin-top: 25px;
    font-size: 21px;
    color: #d4af37;
    font-weight: bold;
}

.message {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.error {
    background: #451b1b;
    color: #ff7777;
}

footer {
    text-align: center;
    padding: 30px;
    color: #888;
    border-top: 1px solid #292929;
    margin-top: 50px;
}

@media(max-width: 750px) {

    header {
        flex-direction: column;
        gap: 20px;
    }

    nav a {
        margin: 0 7px;
    }

    .checkout-layout {
        grid-template-columns: 1fr;
    }

    .container {
        width: 92%;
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

<h1>SECURE CHECKOUT</h1>

<?php if ($error !== ""): ?>

    <div class="message error">
        <?php echo htmlspecialchars($error); ?>
    </div>

<?php endif; ?>

<div class="checkout-layout">

    <div class="box">

        <h2>DELIVERY INFORMATION</h2>

        <form method="POST" action="checkout.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
            >

            <label>Full Name</label>

            <input
                type="text"
                name="customer_name"
                placeholder="Enter your full name"
                maxlength="150"
                required
                value="<?php echo htmlspecialchars($_POST['customer_name'] ?? ''); ?>"
            >

            <label>Phone Number</label>

            <input
                type="tel"
                name="phone"
                placeholder="Enter your phone number"
                maxlength="30"
                required
                value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
            >

            <label>Delivery Address</label>

            <textarea
                name="address"
                placeholder="Enter your complete delivery address"
                required
            ><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>

            <label>Payment Method</label>

            <input
                type="text"
                value="Cash on Delivery"
                readonly
            >

            <button type="submit" class="place-order">
                PLACE ORDER
            </button>

        </form>

    </div>

    <div class="box">

        <h2>YOUR ORDER</h2>

        <?php foreach ($checkoutProducts as $product): ?>

            <div class="product-row">

                <div>

                    <strong>
                        <?php echo htmlspecialchars($product['product_name']); ?>
                    </strong>

                    <p>
                        Quantity:
                        <?php echo (int)$product['quantity']; ?>
                    </p>

                </div>

                <span>
                    RWF <?php echo number_format($product['subtotal']); ?>
                </span>

            </div>

        <?php endforeach; ?>

        <div class="total">

            <span>TOTAL</span>

            <span>
                RWF <?php echo number_format($grandTotal); ?>
            </span>

        </div>

        <p style="color:#aaa; margin-top:20px;">
            Please confirm your delivery information before placing your order.
        </p>

        <a href="cart.php" class="btn" style="margin-top:20px;">
            BACK TO CART
        </a>

    </div>

</div>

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
