<?php
// =======================================================================================
// ✅ FIX: CONDITIONAL SESSION START to prevent "Ignoring session_start()" Notice
// =======================================================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// =======================================================================================

// Assuming 'db/db.php' initializes a database connection variable named $con
include "db/db.php"; 

// 1. Initialize variables safely
$cart_count = 0;
$cart_total_price = 0.00; // Using a float for currency
$user_name = "Guest"; // Default name if session name is not set

if (isset($_SESSION["uid"])) {
    // Cast to integer for security and to use in prepared statement
    $user_id = (int)$_SESSION["uid"];
    // Use null-coalescing operator (??) for safer variable access (PHP 7+)
    $user_name = $_SESSION["name"] ?? "User";
    
    // Check if connection exists and is a valid MySQLi object before querying
    if (isset($con) && $con instanceof mysqli) {
        
        // 2. Calculate Cart Item Count AND Total Price (Securely using Prepared Statements)
        // This query securely joins the cart and products tables to get the total sum.
        $stmt_cart = $con->prepare("
            SELECT COUNT(c.p_id) AS count_item, SUM(p.product_price * c.qty) AS total_price
            FROM cart c
            JOIN products p ON c.p_id = p.product_id
            WHERE c.user_id = ?
        ");
        
        if ($stmt_cart) {
            $stmt_cart->bind_param("i", $user_id);
            $stmt_cart->execute();
            $result_cart = $stmt_cart->get_result();
            
            if ($row_cart = $result_cart->fetch_assoc()) {
                // Ensure values are numbers before assignment
                $cart_count = (int)($row_cart["count_item"] ?? 0);
                $cart_total_price = (float)($row_cart["total_price"] ?? 0.00);
            }
            $stmt_cart->close();
        } else {
            // Handle statement preparation error
            error_log("Cart calculation statement failed: " . $con->error);
        }
    }
}

// Map the new variables to the old display names used in the HTML block
$row = ["count_item" => $cart_count];
$a = $cart_total_price;
?>

<header>
    <div class="main_header">
        <div class="header_top">
           <div class="container" >

                <div class="row align-items-center" >
                    <div class="col-lg-4 col-md-5" >
                        <div class="header_account text-right" >
                            <ul>
                                <li class="language"><a href="#" data-toggle="dropdown"><span class=" glyphicon glyphicon-user"></span><?php echo "Hi," . htmlspecialchars($user_name); ?><i class="ion-chevron-down"></i></a>
                                    <ul class="dropdown_language">
                                    
                                        <li><a href="customer_order_view.php" ><b>Orders Track Process </b></a></li>
                                        <li class="divider"></li>
                                        <li><a href="Customer_pass_change.php" ><b>Profile Update</b></a></li>
                                        <li class="divider"></li>
                                        <li><a href="logout.php" ><b>Logout</b></a></li>

                                    </ul>
                                </li>
                            </ul>
                        </div> 
                    </div>
                    
                </div>
                
            </div>
        </div>
        <div class="header_middle">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                        <div class="logo">
                            <a href="index.php" style="color: white; font-size: 3em; font-weight: bold;">Auto Spare Parts</a>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-6 col-sm-6 col-6">
                        <div class="header_right_box">
                            <div class="search_container">
                                <form action="#">
                            
                                    <div class="search_box">
                                        <input placeholder="Search product..." type="text">
                                        <button type="submit">Search</button> 
                                    </div>
                                </form>
                            </div>

                            <div class="header_configure_area">
                                <div class="header_wishlist">
                                    <a href="wishlist_profile.php"><i class="icon-heart"></i>
                                    </a>
                                </div>
                                <div class="mini_cart_wrapper">
                                    <a href="javascript:void(0)">
                                        <i class="icon-shopping-bag2"></i>
                                        
                                        <span class="cart_count"><?php echo $row["count_item"]; ?></span>
                                        
                                        <span class="cart_price">ksh <?php echo number_format($a, 2); ?> <i class="ion-ios-arrow-down"><a class="active" href="Customer_cart.php">View Cart</a></i></span>
                                        
                                    </a>
                                    <div class="mini_cart">
                                        <div class="mini_cart_inner">
                                            <div class="cart_close">
                                                <div class="cart_text">
                                                    <h3>cart</h3>
                                                </div>
                                                <div class="mini_cart_close">
                                                    <a href="javascript:void(0)"><i class="icon-x"></i></a>
                                                </div>
                                            </div>

                                            <hr><br>
                                            <div class="cart_button">
                                            <a class="active" href="Customer_cart.php">View Cart</a>
                                            </div>
                                            <hr>
                                            <div class="cart_button">
                                            <a href="customer_order_view.php" ><b>Orders Track Process </b></a>
                                            </div>
                                            <br>
                                            <div class="cart_total">
                                                     <span>Sub Total:</span>
                                                     <span class="price">Ksh <?php echo number_format($a, 2); ?></span>
                                                </div>
                                            
                                            <hr>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header_bottom sticky-header">
            <div class="container">
                <div class="row align-items-center">
                    <div class=" col-lg-3">
                        <div class="categories_menu">
                            <div class="categories_title">
                                <h2 class="categori_toggle">ALL CATEGORIES</h2>
                            </div>
                            <div class="categories_menu_toggle">
                                <ul>
                                
                                <?PHP
                                // 3. Category Listing (Using the already included $con object)
                                if (isset($con) && $con instanceof mysqli) {
                                    // Use a simpler, non-prepared statement for simple read if appropriate, 
                                    // but ensure output is escaped if it ever contained user input.
                                    $data = "SELECT cat_title, cat_id FROM categories";
                                    $view = mysqli_query($con, $data);
                                    
                                    if ($view) {
                                        while($_view = mysqli_fetch_assoc($view)) {
                                            $cat_title = htmlspecialchars($_view['cat_title']); // Use htmlspecialchars for safety
                                            $cat_p_id = (int)$_view['cat_id'];
                                            ?>
                                            <li><a href="cat_product_select_sh_profile.php?id=<?php echo $cat_p_id; ?>"> <?php echo $cat_title; ?> </a></li>
                                            <?php
                                        }
                                        // No need to free result if using mysqli_fetch_assoc on a result object, but good practice if using mysqli_query directly.
                                    } else {
                                        error_log("Category query failed: " . mysqli_error($con));
                                    }
                                }
                                ?>
                                
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="main_menu menu_position text-left"> 
                            <nav> 	
                                <ul>
                                    <li><a class="active" 	href="index.php">home</a>
                                        
                                    </li>
                                   <li><a href="about_profile.php">About Us</a></li>
                                    <li><a href="contact_profile.php"> Contact Us</a></li>
                                </ul> 	
                            </nav> 
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        </div> 
    </header>
    <script type="text/javascript" src="login/Seller/dist/js/site.min.js"></script>
<?php
// End of file
?>