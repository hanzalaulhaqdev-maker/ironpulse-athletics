<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$crumbs = ['<a href="index.php" class="text-volt text-decoration-none">Home</a>'];

$pageNames = [
    'about' => 'About & Trainers',
    'ladies' => "Ladies' Zone", 
    'membership' => 'Membership',
    'schedule' => 'Schedule',
    'contact' => 'Contact Us',
    'faq' => 'FAQs',
    'wellness' => 'Wellness Tools',
    'facilities' => 'Facilities'
];

if (isset($pageNames[$currentPage])) {
    $crumbs[] = '<span class="text-light-muted">' . $pageNames[$currentPage] . '</span>';
}

echo implode(' <span class="mx-2 text-secondary">/</span> ', $crumbs);
?>
