
<?php
session_start();
if(!isset($_SESSION["uid"])){
	header("location:index.php");
}
include "db/db.php";
?>


<!DOCTYPE html>
<html lang="en">
	<head>
  <script src="assets/B/js/jquery2.js"></script>

<script src="assets/functio/A_function.js"></script>
    
</head>
<body >
 
<?php  
include'H1.php';
?>
       
       <!-------header bar end--------------->
        
       <br>
       <hr>
       <div class="container-fluid gradl" > 
       <div class="panel-body">
      
       <div class="coupon_area">
          <div class="row">
          <div class="coupon_code left">
                                        <h3>Order Track and Trace List</h3>
                                            
       

                  
                    <div class="table-responsive">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th>Sr.No</th>
              <th>Product Name</th>
              <th>Quantity</th>
              <th>Payment Status</th>
                <th>Order Status</th>
            </tr>
          </thead>
          <tbody id="customer_side_order_list_view">
           
          </tbody>
        </table>
      </div>

      </div>
                  </div>
                  </div>
              
<?php 
// Initialize variables
$id_c = $_SESSION["uid"];
$a = 0; // Total price accumulator (raw number)
$ct_p = 0; // Product count accumulator

// Use Prepared Statement and JOIN for efficiency and security (SQL Injection Prevention)
// Fetches qty and product_price in a single secure query.
$sql = "SELECT 
            o.qty,
            p.product_price
        FROM 
            orders o
        JOIN
            products p ON o.product_id = p.product_id
        WHERE 
            o.user_id = ? 
            AND o.payment_status = 'cash_on_delivery' 
            AND (o.order_status = 'process_order' OR o.order_status = 'complete')";

// Execute the secure statement
if ($stmt = mysqli_prepare($con, $sql)) {
    // 'i' means the parameter is an integer (uid)
    mysqli_stmt_bind_param($stmt, "i", $id_c);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    // Calculate Totals
    while ($row = mysqli_fetch_assoc($result)) {
        $qty = $row['qty'];
        $price = $row['product_price'];
        
        $S_Price = $price * $qty;
        
        $a += $S_Price; // Accumulate raw total price
        $ct_p++;       // Accumulate product count
    }
    
    mysqli_stmt_close($stmt);

} else {
    // Simple error handling
    // In a production environment, you should log this error, not display it.
    echo "Error preparing statement: " . mysqli_error($con);
}

// ----------------------------------------------------
// FIX: Format the total amount with commas and two decimal places
// number_format(number, decimals, decimal_separator, thousands_separator)
$formatted_total = number_format($a, 2, '.', ',');
// ----------------------------------------------------

// Output the table structure
echo"<table>
    <tr><br><hr>
    <td> 
    
    <div class='coupon_area'>
        <div class='row'>
            <div class='col-lg-6 col-md-6'></div>

            <div class='col-lg-20 col-md-20'>
                <div class='coupon_code right'>
                    <h3><b>Product Details Of Process Order </b></h3>
                    <div class='coupon_inner'>
                        <div class='cart_subtotal'>
                            <p>Total Product :</p>
                            <p class='cart_amount'>$ct_p</p>
                        </div>
                        <hr>
                        <div class='cart_subtotal'>
                            <p>Total: </p>
                            <p class='cart_amount'>Ksh  $formatted_total </p>
                        </div>
                        <div class='cart_subtotal '>
                            <p>Shipping</p>
                            <p class='cart_amount'>ksh 00</p>
                        </div>
                        
                        <div class='checkout_btn'>
                            <a href='#'>
                                
                                <div class='cart_subtotal'>
                                G . Total 
                                Ksh  $formatted_total 
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    </td>
    </tr>
    </table>";
?>
                  
                  
              </div>
       
       
       </div>  
       
       
       
       
       <!---------------------------->
       <br>
       <hr>
       <BR>
       <?php include 'Footer.php'; ?>
       
    
       <script type="text/javascript" src="login/Seller/dist/js/site.min.js"></script>
        
        <script>
    
        
$(document).ready(function(){

getCustomerOrdersView();

	function getCustomerOrdersView(){
		$.ajax({
			url : 'customer_order_get.php',
			method : 'POST',
			data : {GET_CUSTOMER_ORDERS_view:1},
			success : function(response){
				
				console.log(response);
				var resp = $.parseJSON(response);
				if (resp.status == 202) {

					var customerOrderHTML = "";

					$.each(resp.message, function(index, value){

						customerOrderHTML +='<tr>'+
								              '<td>'+ value.order_id +'</td>'+
								              '<td>'+ value.product_title +'</td>'+
								              '<td>'+ value.qty +'</td>'+
								              '<td>'+ value.payment_status +'</td>'+
                                                '<td>'+value.order_status+'</td>'+
								            '</tr>';

					});

					$("#customer_side_order_list_view").html(customerOrderHTML);

				}else if(resp.status == 303){
					$("#customer_side_order_list_view").html(resp.message);
				}

			}
		})
		
	}



});



        
    </script>
   
       
    </body>
</html>