<?php 
session_start();

// Ajouter un produit au panier
if(isset($_POST['add_to_cart'])){

    if(isset($_SESSION['cart'])){
        $products_array_ids = array_column($_SESSION['cart'], "product_id");
        
        if(!in_array($_POST['product_id'], $products_array_ids)){
            $product_array = array(
                'product_id' => $_POST['product_id'],
                'product_name' => $_POST['product_name'],
                'product_price' => $_POST['product_price'],
                'product_image' => $_POST['product_image'],
                'product_quantity' => $_POST['product_quantity']
            );

            $_SESSION['cart'][$_POST['product_id']] = $product_array;

        } else {
            echo '<script>alert("Product was already added to cart");</script>';
        }

    } else {
        $product_array = array(
            'product_id' => $_POST['product_id'],
            'product_image' => $_POST['product_image'],
            'product_name' => $_POST['product_name'],
            'product_price' => $_POST['product_price'],
            'product_quantity' => $_POST['product_quantity']
        );

        $_SESSION['cart'][$_POST['product_id']] = $product_array;
    }

    calculateTotalCart();
}

elseif(isset($_POST['remove_product'])){
    $product_id = $_POST['product_id'];
    unset($_SESSION['cart'][$product_id]);
    calculateTotalCart();
}

elseif(isset($_POST['edit_quantity'])){
    $product_id = $_POST['product_id'];
    $product_quantity = $_POST['product_quantity'];

    $_SESSION['cart'][$product_id]['product_quantity'] = $product_quantity;
    calculateTotalCart();
}

function calculateTotalCart(){
    $total = 0;

    foreach($_SESSION['cart'] as $product){
        $total += $product['product_price'] * $product['product_quantity'];
    }

    $_SESSION['total'] = $total;
}

if(isset($_POST['empty_cart'])) {
    $_SESSION['cart'] = array();
    $_SESSION['total'] = 0;
    echo "<p>Votre panier a été vidé.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css"/>
    <script>
        function updateQuantity(productId) {
            const quantity = document.getElementById(`quantity_${productId}`).value;
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('product_quantity', quantity);
            formData.append('edit_quantity', true);

            fetch('cart.php', {
                method: 'POST',
                body: formData
            }).then(() => {
                location.reload();
            });
        }
    </script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light py-3 fixed-top">
        <div class="container">
            <img id="logo" src="assets/imgs/logo.jpeg"/>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse nav-buttons" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="shop.php">Shop</a></li>
                    <li class="nav-item"><a class="nav-link active" href="contact.php">Contact Us</a></li>
                </ul>
                <a href="cart.php"><i class="fas fa-shopping-bag"></i></a> 
                <a href="update_profile.php"><i class="fas fa-user"></i></a> 
            </div>
        </div>
    </nav>

    <section class="cart container my-5 py-5">
        <div class="container mt-3">
            <h1 class="font-weight-bold">Your Cart</h1>
            <form method="POST" action="" class="text-end">
                <input class="btn" type="submit" name="empty_cart" value="Vider le panier" />
            </form>
            <hr>
        </div>

        <table class="mt-5 pt-5">
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>

            <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) : ?>
                <?php foreach ($_SESSION['cart'] as $key => $value) : ?>
                    <tr>
                        <td>
                            <div class="product-info">
                                <img src="<?php echo htmlspecialchars($value['product_image']); ?>" />
                                <div>
                                    <p><?php echo htmlspecialchars($value['product_name']); ?></p>
                                    <small><span>$</span><?php echo htmlspecialchars($value['product_price']); ?></small>
                                    <br>
                                    <form method="POST" action="cart.php">
                                        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($value['product_id']); ?>" />
                                        <input type="submit" name="remove_product" class="remove-btn" value="remove" />
                                    </form>
                                </div>
                            </div>
                        </td>
                        <td>
                            <input type="number" id="quantity_<?php echo htmlspecialchars($value['product_id']); ?>" value="<?php echo htmlspecialchars($value['product_quantity']); ?>" onchange="updateQuantity(<?php echo htmlspecialchars($value['product_id']); ?>)" />
                        </td>
                        <td>
                            <span>$</span>
                            <span class="Product-price"><?php echo $value['product_quantity'] * $value['product_price']; ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <h1 class="text-center">Your cart is empty.</h1>
            <?php endif; ?>
        </table>

        <div class="cart-total">
            <table>
                <tr>
                    <td>Total</td>
                    <td>$<?php echo isset($_SESSION['total']) ? $_SESSION['total'] : '0'; ?></td>
                </tr>
            </table>
        </div>

        <div class="checkout-container">
            <form method="POST" action="checkout.php">    
                <input type="submit" name="checkout" class="btn checkout-btn" value="checkout"/>
            </form>
        </div>
    </section>

    <div class="footer-container">
        <div class="footer-links">
            <div>
                <ul class="footer-list">
                    <li>Delivery</li>
                    <li>Return Procedure</li>
                    <li>Cookie Policy</li>
                </ul>
            </div>
            <div>
                <ul class="footer-list">
                    <li>Our Story</li>
                    <li>History of Leather</li>              
                </ul>
            </div>
            <div>
                <ul class="footer-list">
                    <li>Press</li>
                    <li>FAQ</li>
                    <li>Contact Us</li>
                </ul>
            </div>
        </div>
        <div style="background-color:#5a0e2b5e;color:white;width: 97vw;" class="text-center mt-5">
            <span>Subscribe to receive product updates and our newsletters.</span>
        </div>
        <div class="social-accounts">
            <i class="fab fa-pinterest-p"></i>
            <i class="fab fa-tiktok"></i>
            <i class="fab fa-facebook-f"></i>
            <i class="fab fa-instagram"></i>
            <i class="fab fa-youtube"></i>
        </div>
        <hr>
        <p class="text-center" style="font-size: small;">Roots @ 2023 All Right Reserved</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>