<?php
session_start();
if(!isset($_SESSION["uid"])){
    header("location:index.php");
}
?>


<!doctype html>
<html class="no-js" lang="en">


<meta http-equiv="content-type" content="text/html;charset=UTF-8" />



<?php  
//linkkkk
include'top_head.php';
?>

<body>
   
        
        <div class="off_canvars_overlay">
                
    </div>

    <?php  
//include'top_menu_bar_login.php';
?>
        <?php  
include'header_profile.php';
?>
            <div class="breadcrumbs_area">
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li>Product</li>
                        </ul>
                    </div>
                </div>

            </div>
                
        </div>         
    </div>
          <div class="panel-body">
                        <div id="show_p">
                        
                    </div>
                        
                </div>


    <div class="home_section_bg">
                <div class="product_area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                    <script src="assets/functio/A_function.js"></script>

                        <div class="section_title">
                           <h2>Products</h2>
                           
                        </div>
                        <div class="row">
                    <div class="col-md-6 col-xs-6" id="product_msg">
                    </div>
                </div>
                    </div>
                </div> 
                <div class="tab-content mt-5">
                    <div class="tab-pane fade show active" id="Sellers" role="tabpanel">
                        <div class="row">
                            <div class="product_carousel product_column5 owl-carousel">
                            <?php
// Loop 1: Category Products (SECURE AND FORMATTED)
include "db/db.php";
$idct = $_GET['id'];

// CRITICAL SECURITY FIX: Use Prepared Statements to prevent SQL Injection
$product_query2 = "SELECT * FROM products WHERE product_cat = ?";
if ($stmt = mysqli_prepare($con, $product_query2)) {
    // Bind 'i' (integer) for the category ID. Assuming product_cat is an integer.
    mysqli_stmt_bind_param($stmt, "i", $idct); 
    mysqli_stmt_execute($stmt);
    $run_query2 = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($run_query2) > 0) {
        while ($roww = mysqli_fetch_assoc($run_query2)) {
            $pro_id    = $roww['product_id'];
            $pro_cat   = $roww['product_cat'];
            $pro_brand = $roww['product_brand'];
            $pro_title = $roww['product_title'];
            $pro_price = $roww['product_price']; // Raw price
            $pro_image = $roww['product_image'];
            $product_desc = $roww['product_desc'];
            
            // Calculate raw 'old price'
            $su=($pro_price * 5)/100;
            $per=$su+$pro_price; // Raw 'old price'

            // FIX: Apply Price Formatting (2 decimal places, comma thousands separator)
            $formatted_pro_price = number_format($pro_price, 2, '.', ',');
            $formatted_per = number_format($per, 2, '.', ',');
            
            // Start of HTML output for product card
            ?>
            <div class="col-lg-3">
                <article class="single_product">
                    <figure>
                        <div class="product_thumb">
                            <a class="primary_img" href="product_details_v_profile.php?idp01=<?php echo $pro_id;?>"> <img src='login/Image_Product/<?php echo $pro_image ?>' /></a>
                            <div class="label_product">
                                <span class="label_sale">-52%</span>
                        </div>
                            <div class="quick_button">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#modal_box"  title="quick view"><i class="icon-eye"></i></a>
                        </div>
                        </div>
                        <div class="product_content">
                            <div class="product_content_inner">
                                <p class="manufacture_product"><a href="#">Parts</a></p>
                                <h4 class="product_name"><a href="product_details_v_profile.php?idp01=<?php echo $pro_id;?>"><?php echo $pro_title; ?></a></h4>
                                <div class="product_rating">
                                    <ul>
                                        <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                        <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                        <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                        <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                        <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                    </ul>
                                </div>
                                <div class="price_box"> 
                                    <span class="old_price">Rs <?php echo $formatted_per; ?></span> 
                                    <span class="current_price">Rs <?php echo $formatted_pro_price; ?></span>
                                </div>
                            </div> 
                            <div class="action_links">
                                <ul>
                                    <button pid="<?php echo $pro_id; ?>"  id="product" class="btn btn-primary">Add To Cart </button>
                                    <li class="wishlist"><a href="#"  title="Add to Wishlist"><i class="icon-heart"></i></a></li>
                                </ul>
                            </div> 
                        </div>
                    </figure>
                </article>
            </div>
            <?php    
        }
    }
    mysqli_stmt_close($stmt);
}
?>


                       </div>
                  
                </div> 

            </div>
        </div>
            </div>












    
  
    

    <section class="product_area upsell_products">
                <div class="row">
                    <div class="col-12">
                        <div class="section_title title_style2">
                           <div class="title_content">
                               <h2><span>Upsell</span> Products</h2>
                            </div>                 
                        </div>
                    </div>
                </div> 
                <div class="row">
                    <div class="product_carousel product_details_column5 owl-carousel">
                    <?php
// Loop 2: Upsell Products (FORMATTED)
include "db/db.php";
$product_query2 = "SELECT * FROM products";
$run_query2 = mysqli_query($con, $product_query2);
if (mysqli_num_rows($run_query2) > 0) {
    while ($roww = mysqli_fetch_array($run_query2)) {
        $pro_id    = $roww['product_id'];
        $pro_cat   = $roww['product_cat'];
        $pro_brand = $roww['product_brand'];
        $pro_title = $roww['product_title'];
        $pro_price = $roww['product_price']; // Raw price
        $pro_image = $roww['product_image'];
        $product_desc = $roww['product_desc'];
        
        // Calculate raw 'old price'
        $su = ($pro_price * 5) / 100;
        $per = $su + $pro_price; // Raw 'old price'

        // FIX: Apply Price Formatting (2 decimal places, comma thousands separator)
        $formatted_pro_price = number_format($pro_price, 2, '.', ',');
        $formatted_per = number_format($per, 2, '.', ',');
        
        // Start of HTML output for product card
        ?>

        <div class="col-lg-3">
            <article class="single_product">
                <figure>
                    <div class="product_thumb">
                        <a class="primary_img" href="product_details_v_profile.php?idp01=<?php echo $pro_id;?>"> <img src='login/Image_Product/<?php echo $pro_image ?>' /></a>
                        <div class="label_product">
                            <span class="label_sale">-52%</span>
                        </div>
                        <div class="quick_button">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#modal_box"  title="quick view"><i class="icon-eye"></i></a>
                        </div>
                    </div>
                    <div class="product_content">
                        <div class="product_content_inner">
                            <p class="manufacture_product"><a href="#">Parts</a></p>
                            <h4 class="product_name"><a href="product_details_v_profile.php?idp01=<?php echo $pro_id;?>"><?php echo $pro_title; ?></a></h4>
                            <div class="product_rating">
                                <ul>
                                    <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                    <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                    <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                    <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                    <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                </ul>
                            </div>
                            <div class="price_box"> 
                                <span class="old_price">Rs <?php echo $formatted_per; ?></span> 
                                <span class="current_price">Rs <?php echo $formatted_pro_price; ?></span>
                            </div>
                        </div> 
                        <div class="action_links">
                            <ul>
                                <li>
                                <button pid="<?php echo $pro_id; ?>"  id="product" class="btn btn-primary">Add To Cart </button>
                                <li class="wishlist"><a href="#"  title="Add to Wishlist"><i class="icon-heart"></i></a></li>
                            </ul>
                        </div> 
                    </div>
                </figure>
            </article>
        </div>

        <?php    
    }
}  
?>



                    </div>
                </div> 
            </section>




    

        <?php  
//include'overproduct.php';
?>
    
    <?php  
include'brandarea.php';
?>


        
        <?php  
include'footer.php';
?>
       
   
    
<script src="assets/js/plugins.js"></script>

<script src="assets/js/main.js"></script>


</body>


</html>