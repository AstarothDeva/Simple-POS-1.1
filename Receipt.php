<?php
class Receipt {
    public function generateReceipt($cartItems, $cash) {
        $grandTotal = 0;
        
        echo "<div style='border: 2px solid black; padding: 20px; max-width: 400px;'>";
        echo "<h3 style='text-align: center;'>===== RECEIPT =====</h3>";
        echo "<hr>";
        
        // Loop through each item in cart
        foreach ($cartItems as $item) {
            $itemTotal = $item['price'] * $item['quantity'];
            $grandTotal = $grandTotal + $itemTotal;
            
            echo "<p><strong>Product:</strong> " . $item['name'] . "</p>";
            echo "<p><strong>Price:</strong> ₱" . $item['price'] . "</p>";
            echo "<p><strong>Quantity:</strong> " . $item['quantity'] . "</p>";
            echo "<p><strong>Total:</strong> ₱" . $itemTotal . "</p>";
            echo "<hr>";
        }
        
        $change = $cash - $grandTotal;
        
        echo "<h4>TOTAL: ₱" . $grandTotal . "</h4>";
        echo "<h4>Cash: ₱" . $cash . "</h4>";
        echo "<h4>Change: ₱" . $change . "</h4>";
        echo "</div>";
    }
}
?>
