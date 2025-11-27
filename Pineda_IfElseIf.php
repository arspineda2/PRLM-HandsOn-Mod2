
<?php 
include 'Pineda_header.php'; //HEADER

$stock = 5;
$ordered = 3;

if($stock > 0) {
    $message = "In stock";
} elseif ($ordered > 0) {
    $message = "Coming soon";
} else {
    $message = 'Sold Out';
}
?> 
    <p> Sample of If else.. If: </p>
    <h2> Ice Cream </h2>
    <p> <?= $message ?></p>

<?php include 'Pineda_footer.php';?> <!--FOOTER-->