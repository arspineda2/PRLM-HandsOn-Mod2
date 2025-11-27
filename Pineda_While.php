<?php 
include 'Pineda_header.php'; //HEADER

$counter = 1;
$packs = 5;
$price = 1.99;

?> 
    <p> Sample of While: </p>
    <h2> Prices for Multiple Packs</h2>
    
    <p> 
        <?php 
        While ($counter <= $packs) {
            echo $counter;
            echo ' packs cost $';
            echo $price * $counter;
            echo '<br>';
            $counter++;
        }
        ?>
     </p>

<?php include 'Pineda_footer.php';?> <!--FOOTER-->