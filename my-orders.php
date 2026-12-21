
<?php
session_start();
require_once "db.php";

// Require customer login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = (int)$_SESSION['user_id'];

// Fetch only this customer's orders
$stmt = $conn->prepare("
    SELECT id, total_amount, order_status, created_at
    FROM orders
    WHERE user_id = ?
    ORDER BY created_at DESC
");

$stmt->bind_param("i", $userId);
$stmt->execute();

$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>NEXA | My Orders</title>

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
    max-width: 1100px;
    margin: 50px auto;
}

h1 {
    color: #d4af37;
    margin-bottom: 15px;
}

.subtitle {
    color: #aaa;
    margin-bottom: 30px;
}

.order-card {
    background: #151515;
    border: 1px solid #333;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 20px;
}

.order-header {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    border-bottom: 1px solid #333;
    padding-bottom: 18px;
}

.order-header h2 {
    color: #d4af37;
    font-size: 20px;
}

.order-info {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 22px;
}

.info-item {
    color: #aaa;
    line-height: 1.8;
}

.info-item strong {
    display: block;
    color: white;
}

.status {
    display: inline-block;
    padding: 8px 15px;
    background: #493b13;
    color: #f2d477;
    border-radius: 20px;
    font-size: 13px;
}

.empty {
    background: #151515;
    border: 1px solid #333;
    padding: 40px;
    text-align: center;
    border-radius: 10px;
}

.empty p {
    color: #aaa;
    margin-bottom: 20px;
}

.btn {
    display: inline-block;
    padding: 13px 22px;
    background: #d4af37;
    color: black;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
    margin-top: 20px;
}

.btn:hover {
    background: #f2d477;
}

footer {
    text-align: center;
    padding: 30px;
    color: #888;
    border-top: 1px solid #292929;
    margin-top: 50px;
}

@media(max-width: 700px) {

    header {
        flex-direction: column;
        gap: 20px;
    }

    nav a {
        margin: 0 7px;
    }

    .order-info {
        grid-template-columns: 1fr;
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

    <h1>MY ORDERS</h1>

    <p class="subtitle">
        View and track your NEXA purchases.
    </p>

    <?php if ($orders->num_rows > 0): ?>

        <?php while ($order = $orders->fetch_assoc()): ?>

            <div class="order-card">

                <div class="order-header">

                    <h2>
                        ORDER #<?php echo (int)$order['id']; ?>
                    </h2>

                    <span class="status">
                        <?php echo htmlspecialchars($order['order_status']); ?>
                    </span>

                </div>

                <div class="order-info">

                    <div class="info-item">

                        Order Date

                        <strong>
                            <?php echo htmlspecialchars($order['created_at']); ?>
                        </strong>

                    </div>

                    <div class="info-item">

                        Total Amount

                        <strong>
                            RWF <?php echo number_format(
                                (float)$order['total_amount']
                            ); ?>
                        </strong>

                    </div>

                    <div class="info-item">

                        Order Status

                        <strong>
                            <?php echo htmlspecialchars($order['order_status']); ?>
                        </strong>

                    </div>

                </div>

                <a
                    href="order-confirmation.php?order_id=<?php echo (int)$order['id']; ?>"
                    class="btn"
                >
                    VIEW ORDER
                </a>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty">

            <h2>No Orders Yet</h2>

            <p>
                You have not placed any orders with NEXA yet.
            </p>

            <a href="shop.php" class="btn">
                EXPLORE SHOP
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
$stmt->close();
$conn->close();
?>
