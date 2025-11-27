<?php
require_once 'Product.php';
require_once 'Receipt.php';

// Start session
session_start();
 if(!isset($_SESSION['user'])){
    header('Location: login.php');
    exit();
}


// Create products
$products = [
    // Electronics
    new Product("Laptop", 20000, "Electronics", 4),
    new Product("Smartphone", 15000, "Electronics", 10),
    new Product("Tablet", 12000, "Electronics", 8),
    new Product("Headphones", 1500, "Electronics", 25),
    new Product("Bluetooth Speaker", 1800, "Electronics", 15),
    new Product("Keyboard", 600, "Electronics", 40),
    new Product("Mouse", 300, "Electronics", 50),
    new Product("Monitor", 5000, "Electronics", 12),
    new Product("USB Flash Drive 32GB", 250, "Electronics", 100),
    new Product("Power Bank", 900, "Electronics", 20),

    // School Supplies
    new Product("Ballpen", 30, "School Supplies", 1000),
    new Product("Notebook", 80, "School Supplies", 500),
    new Product("Pencil", 10, "School Supplies", 800),
    new Product("Intermediate Pad", 35, "School Supplies", 300),
    new Product("Yellow Pad", 40, "School Supplies", 250),
    new Product("Folder", 12, "School Supplies", 200),
    new Product("Bond Paper (A4, 20 pcs)", 50, "School Supplies", 150),
    new Product("Highlighter", 25, "School Supplies", 150),
    new Product("Eraser", 5, "School Supplies", 400),
    new Product("Sharpener", 20, "School Supplies", 150),

    // Grocery
    new Product("Rice 1kg", 55, "Grocery", 200),
    new Product("Eggs (1 dozen)", 85, "Grocery", 100),
    new Product("Milk 1L", 75, "Grocery", 120),
    new Product("Bread Loaf", 60, "Grocery", 80),
    new Product("Canned Sardines", 25, "Grocery", 300),
    new Product("Noodles Pack", 15, "Grocery", 400),
    new Product("Sugar 1kg", 60, "Grocery", 150),
    new Product("Cooking Oil 1L", 90, "Grocery", 100),

    // Clothing
    new Product("T-Shirt", 150, "Clothing", 60),
    new Product("Jeans", 350, "Clothing", 40),
    new Product("Jacket", 600, "Clothing", 25),
    new Product("Socks (Pair)", 30, "Clothing", 200),
    new Product("Cap", 100, "Clothing", 100),

    // Household
    new Product("Dishwashing Liquid", 50, "Household", 150),
    new Product("Laundry Detergent", 75, "Household", 130),
    new Product("Broom", 60, "Household", 80),
    new Product("Mop", 120, "Household", 60),
    new Product("Trash Bag Pack", 40, "Household", 200)
];

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Remember selected category
if (isset($_POST['category'])) {
    $_SESSION['selected_category'] = $_POST['category'];
}

// Remember selected product
if (isset($_POST['selected_product'])) {
    $_SESSION['selected_product'] = $_POST['selected_product'];
}

// Add to cart
if (isset($_POST['add_to_cart'])) {
    $productName = $_POST['selected_product'];
    
    if (isset($_SESSION['cart'][$productName])) {
        $_SESSION['cart'][$productName]++;
    } else {
        $_SESSION['cart'][$productName] = 1;
    }
}

// Remove from cart
if (isset($_POST['remove_from_cart'])) {
    $productName = $_POST['selected_product'];
    
    if (isset($_SESSION['cart'][$productName])) {
        $_SESSION['cart'][$productName]--;
        
        if ($_SESSION['cart'][$productName] <= 0) {
            unset($_SESSION['cart'][$productName]);
        }
    }
}

// Checkout
$showReceipt = false;
if (isset($_POST['checkout'])) {
    $showReceipt = true;
    $cash = $_POST['cash'];
}

if(isset($_POST['logout'])){
    session_destroy();
    header('Location: login.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple POS System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
body {
    background: #dedede;
    color: black;
}
.box {
    width: 80%;
    height: ;80%
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    margin: 50px auto;
}
.container {

    padding: 15px;
}
.categories {
    display: flex;
    justify-content: start;
    align-items: center;
    top: 20px;
}
.categories select {
    padding: 5px;
    margin-left: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
h1 {
    color: black;
}
h2 {
    text-align: center;
    color: black;
}
.h2 {
    text-align: left;
}
h3 {
   color: #ff00bbff; 
}

h4 {
    text-align: center;
}
span {
    color: black;
    font: bold;
}
.btn-add, .btn-minus, .btn-checkout {
    background-color: #ff43cdff;
    color: white;
    border: none;
    padding: 8px;
    margin: 10px 5px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}
.btn-add, .btn-minus, .btn-checkout:hover {
    background-color: #ff43cdff;
}
.logout {
    
    right: 85px;
    display: flex;
    justify-content: end;
    align-items: center;
}
.logout button{
    background-color: #ff00bbff;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}
.logout button a{
    text-decoration: none;
    color: white;
}
.logout button:hover {
    background-color: #7b2751ff;
}
#icon-cart {
    margin-right: 10px;
    color: #ff43cdff;
}
#plus, #minus {
    color: white;
}
#cart {
    color: #ff43a4ff;
}
#checkout, #receipt {
    color: #ff43cdff;
}
.categories {
    display: flex;
    justify-content: start;
    align-items: center;
    margin-bottom: 20px;
}
.empty-cart {
    text-align: center;
}
.cash-input {
    padding: 5px;
    margin-left: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
.receipt {
    
    position: fixed;
    top: 0;
    right: 0;
    margin: 80px 90px;
    display: flex;
    justify-content: center;
    align-items: center;
}
.right-receipt {
    margin: 90px 120px;
}
    </style>
</head>
<body>
    <div class="box">
        <div class="container">

            <h1>Dashboard</h1>
                <h2><i id="icon-cart" class="fa-solid fa-cart-shopping"></i> Simple POS System</h2>
                <!-- Select Category -->
                <div class="categories">
                    <form method="POST">
                    <label><strong>Select Category</strong></label>
                    <select name="category" onchange="this.form.submit()">
                        <option value="">-- Choose a Category --</option>
                        <option value="Electronics" <?php if (isset($_SESSION['selected_category']) && $_SESSION['selected_category'] == 'Electronics') echo 'selected'; ?>>Electronics</option>
                        <option value="School Supplies" <?php if (isset($_SESSION['selected_category']) && $_SESSION['selected_category'] == 'School Supplies') echo 'selected'; ?>>School Supplies</option>
                        <option value="Grocery" <?php if (isset($_SESSION['selected_category']) && $_SESSION['selected_category'] == 'Grocery') echo 'selected'; ?>>Grocery</option>
                        <option value="Clothing" <?php if (isset($_SESSION['selected_category']) && $_SESSION['selected_category'] == 'Clothing') echo 'selected'; ?>>Clothing</option>
                        <option value="Household" <?php if (isset($_SESSION['selected_category']) && $_SESSION['selected_category'] == 'Household') echo 'selected'; ?>>Household</option>
                    </select>
                    </form>
                </div>
                <!-- Display Products -->
                <div class="display-products">
                    <?php if (isset($_SESSION['selected_category']) && $_SESSION['selected_category'] != ''): ?>
                    <h3>Select a Product</h3>
                    <form method="POST">
                        <?php foreach ($products as $product): ?>
                            <?php if ($product->getCategory() == $_SESSION['selected_category']): ?>
                                <div class="product-item">
                                    <label>
                                        <input type="radio" name="selected_product" value="<?php echo $product->name; ?>" 
                                            <?php if (isset($_SESSION['selected_product']) && $_SESSION['selected_product'] == $product->name) echo 'checked'; ?> required>
                                        <strong><?php echo $product->name; ?></strong> - 
                                        ₱<?php echo $product->getPrice(); ?> 
                                        (Stock: <?php echo $product->stock; ?>)
                                    </label>
                                </div>
                            <?php endif; ?>
                            <?php endforeach; ?>
                
                            <input type="hidden" name="category" value="<?php echo $_SESSION['selected_category']; ?>">
                            <button type="submit" name="add_to_cart" class="btn-add"><i id="plus"class="fa-solid fa-plus"></i> Add to Cart</button>
                            <button type="submit" name="remove_from_cart" class="btn-minus"><i id="minus"class="fa-solid fa-minus"></i> Remove from Cart</button>
                        </form>
                    <?php endif; ?>
                </div>
        
                <!-- Step 3: Display Cart -->
                <h2 class="h2"><i id="cart"class="fa-solid fa-basket-shopping"></i> Your Cart</h2>
                <?php if (empty($_SESSION['cart'])): ?>
                <p class="empty-cart">Your cart is empty. Start shopping!</p>
                <?php else: ?>
                    <?php foreach ($_SESSION['cart'] as $itemName => $quantity): ?>
                        <div class="cart-item">
                            <strong><?php echo $itemName; ?></strong> - Quantity: <?php echo $quantity; ?>
                        </div>
                    <?php endforeach; ?>
            
                    <!-- Checkout Form -->
                    <form method="POST">
                        <label><strong>Enter Cash Amount:</strong></label>
                        <input type="number" name="cash" placeholder="Enter amount" min="0" required class="cash-input">
                        <button type="submit" name="checkout" class="btn-checkout"><i id="checkout"class="fa-solid fa-bag-shopping"></i> Checkout</button>
                    </form>
                <?php endif; ?>
    
        
                <!-- Step 4: Generate Receipt -->
                <?php if ($showReceipt): ?>
                    <div class="receipt">
                        <div class="right-receipt">
                        <h2><i id="receipt"class="fa-solid fa-receipt"></i> Receipt</h2>
                    
                    <?php
                    // Prepare cart items for receipt
                    $cartItems = [];
                    foreach ($_SESSION['cart'] as $itemName => $quantity) {
                        foreach ($products as $product) {
                            if ($product->name == $itemName) {
                                $cartItems[] = [
                                    'name' => $product->name,
                                    'price' => $product->getPrice(),
                                    'quantity' => $quantity
                                ];
                            }
                        }
                    }
                    $totalAmount = 0;
                    foreach ($cartItems as $item){
                        $totalAmount += $item['price'] * $item['quantity'];
                    }
                    if ($cash < $totalAmount) {
                        echo "<p class='error'>Insufficient cash provided. Please try again.</p>";
                    } else { 
                    // Generate receipt
                    $receipt = new Receipt();
                    ?>
                
                        <?php $receipt->generateReceipt($cartItems, $cash); ?>
                    </div>
                    </div>
                    
                    <?php
                    // Clear cart
                    $_SESSION['cart'] = [];
                    }
                    ?>
                <?php endif; ?>
            <form method="POST">
                <div class="logout">
                    <button type="submit" name="logout">Logout</button>
                </div>
            </form>

        </div>
    </div>
</body>
</html>