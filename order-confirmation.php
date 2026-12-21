
<?php
session_start();
require_once "db.php";

// Require customer login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = (int)$_SESSION['user_id'];

// Get requested order ID
if (isset($_GET['order_id'])) {
    $orderId = (int)$_GET['order_id'];
} elseif (isset($_SESSION['order_success'])) {
    $orderId = (int)$_SESSION['order_success'];
} else {
    header("Location: my-orders.php");
    exit();
}

if ($orderId <= 0) {
    header("Location: my-orders.php");
    exit();
}

// Fetch only orders belonging to this customer
$stmt = $conn->prepare("
    SELECT id, customer_name, phone, address,
           total_amount, order_status, created_at
    FROM orders
    WHERE id = ? AND user_id = ?
");

$stmt->bind_param("ii", $orderId, $userId);
$stmt->execute();

$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    header("Location: my-orders.php");
    exit();
}

// Fetch purchased products
$itemStmt = $conn->prepare("
    SELECT oi.quantity, oi.price, p.product_name
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");

$itemStmt->bind_param("i", $orderId);
$itemStmt->execute();

$items = $itemStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>NEXA | Order Details</title>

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
    width: 90%;
    max-width: 850px;
    margin: 50px auto;
}

.box {
    background: #151515;
    border: 1px solid #333;
    border-radius: 10px;
    padding: 30px;
    margin-bottom: 25px;
}

h1, h2 {
    color: #d4af37;
    margin-bottom: 20px;
}

.success {
    text-align: center;
}

.success p {
    color: #ccc;
    line-height: 1.8;
}

.details p {
    margin: 13px 0;
    color: #ccc;
    line-height: 1.6;
}

.details strong {
    color: white;
}

.product-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 16px 0;
    border-bottom: 1px solid #333;
}

.product-row span {
    color: #d4af37;
    font-weight: bold;
}

.total {
    display: flex;
    justify-content: space-between;
    margin-top: 25px;
    color: #d4af37;
    font-size: 22px;
    font-weight: bold;
}

.status {
    color: #d4af37;
    font-weight: bold;
}

.btn {
    display: inline-block;
    padding: 14px 25px;
    background: #d4af37;
    color: black;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
    margin-top: 15px;
}

.btn:hover {
    background: #f2d477;
}

footer {
    text-align: center;
    padding: 30px;
    color: #888;
    border-top: 1px solid #292929;
}

@media(max-width: 600px) {
    header {
        flex-direction: column;
        gap: 20px;
    }

    .product-row {
        flex-direction: column;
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
        <a href="my-orders.php">My Orders</a>
        <a href="contacts.php">Contact</a>
    </nav>

</header>

<div class="container">

    <div class="box success">

        <h1>ORDER DETAILS</h1>

        <p>
            Thank you for choosing NEXA - Next Generation Smart Life.
        </p>

        <p>
            Order Number:
            <strong>
                #<?php echo (int)$order['id']; ?>
            </strong>
        </p>

    </div>

    <div class="box details">

        <h2>CUSTOMER INFORMATION</h2>

        <p>
            <strong>Customer:</strong>
            <?php echo htmlspecialchars($order['customer_name']); ?>
        </p>

        <p>
            <strong>Phone:</strong>
            <?php echo htmlspecialchars($order['phone']); ?>
        </p>

        <p>
            <strong>Delivery Address:</strong>
            <?php echo nl2br(htmlspecialchars($order['address'])); ?>
        </p>

        <p>
            <strong>Payment:</strong> Cash on Delivery
        </p>

        <p>
            <strong>Status:</strong>
            <span class="status">
                <?php echo htmlspecialchars($order['order_status']); ?>
            </span>
        </p>

        <p>
            <strong>Order Date:</strong>
            <?php echo htmlspecialchars($order['created_at']); ?>
        </p>

    </div>

    <div class="box">

        <h2>ORDERED PRODUCTS</h2>

        <?php while ($item = $items->fetch_assoc()): ?>

            <div class="product-row">

                <div>

                    <strong>
                        <?php echo htmlspecialchars(
                            $item['product_name'] ?? 'Product unavailable'
                        ); ?>
                    </strong>

                    <p>
                        Quantity:
                        <?php echo (int)$item['quantity']; ?>
                    </p>

                </div>

                <span>
                    RWF <?php echo number_format(
                        (float)$item['price'] * (int)$item['quantity']
                    ); ?>
                </span>

            </div>

        <?php endwhile; ?>

        <div class="total">

            <span>TOTAL</span>

            <span>
                RWF <?php echo number_format(
                    (float)$order['total_amount']
                ); ?>
            </span>

        </div>

    </div>

    <div style="text-align:center;">

        <a href="my-orders.php" class="btn">
            BACK TO MY ORDERS
        </a>

        <a href="shop.php" class="btn">
            CONTINUE SHOPPING
        </a>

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
$itemStmt->close();
$conn->close();
?>
