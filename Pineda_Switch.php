<?php 
include 'Pineda_header.php'; //HEADER

$day = 'Thursday';

switch ($day) {
    case 'Monday':
        $offer = '20% off chocolates';
        break;
    case 'Tuesday':
        $offer = '20% off mints';
        break;
    default:
    $offer = 'Buy three packs, get one free';
}

?> 
    <p> Sample of Switch: </p>
    <h2> Offers on <?= $day ?> </h2>
    <p> <?= $offer ?></p>

<?php include 'Pineda_footer.php';?> <!--FOOTER-->