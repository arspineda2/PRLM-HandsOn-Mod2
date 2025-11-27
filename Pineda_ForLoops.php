<?php 
include 'Pineda_header.php'; //HEADER

$price = 1.99;

?> 
    <p> Sample of For Loops: </p>
    <h2> Prices for Large Orders </h2>
    <p> 
        <?php 
        for ($i = 10; $i <= 100; $i += 10) {
            echo $i;
            echo ' packs cost $';
            echo $price * $i;
            echo '<br>';
        }
        ?>
     </p>

<?php include 'Pineda_footer.php';?> <!--FOOTER-->