
<?php 
include 'Pineda_header.php'; //HEADER

$day = 'Thursday';
$offer = match($day){
    'Monday'    => '20% off ice creams',
    'Saturday', 'Sunday'  => '20% off chocolate',
    default     => '10% off your entire order', 
}

?> 
    <p> Sample of Match: </p>
    <h2> Offers on <?= $day ?> </h2>
    <p> <?= $offer ?></p>

<?php include 'Pineda_footer.php';?> <!--FOOTER-->