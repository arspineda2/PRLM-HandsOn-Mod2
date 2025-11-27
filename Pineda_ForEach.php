<?php 
include 'Pineda_header.php'; //HEADER

$best_sellers = ['Chocolate', 'Ice cream', 'Hot Choco'];

?> 
    <p> Sample of For Each: </p>
    <h2> Best Sellers </h2>
    <p> 
        <?php 
        foreach ($best_sellers as $product) { ?>
            <p><?= $product?></p>
        <?php }?>
        
     </p>

<?php include 'Pineda_footer.php';?> <!--FOOTER-->