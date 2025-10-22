<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php wp_head(); ?>
</head>
<body>

<header>

    <div class="top-header">
        <div class="top-container col-md-12 d-flex justify-content-space-between">
            <div class="left-links col-md-6 gap-3">
                <a href="/Home">Home</a>
                <a href="#">Shop</a>
                <a href="#">Pages</a>
                <a href="#">Blogs</a>
            </div>
            <div class="right-links col-md-6 gap-3">
                <a href="#">Sell on MarketMarket</a>
                <a href="#">Track your order</a>
                <span>US Dollar</span>
                <span>English</span>
            </div>
        </div>
    </div>
    
    <div class="mid-header">
        <div class="mid-container col-md-12 d-flex justify-content-center align-items-center">
            <a href="#" class="logo col-md-4">MarketMarket</a>
            <div class="search-bar col-md-6">
                <input type="text" class="search-bar" placeholder="Search for items...">
                <button class="search-button">Search</button>
            </div>
            <div class="icons col-md-4 d-flex gap-4 justify-content-center">
                <a href="#"><i class="bi bi-cart"></i></a>
                <a href="#"><i class="bi bi-heart"></i></a>
                <a href="#"><i class="bi bi-heart"></i></a>
                <a href="#"><i class="bi bi-person"></i> <span>Login/Signup</span></a>

            </div>
        </div>
    </div>

    <div class="bottom-header">
        <div class="bottom-container col-md-12 d-flex justify-content-center align-items-center">
            <a href="/Home">Home</a>
            <a href="#">Shop</a>
            <a href="#">Pages</a>
            <a href="#">Blogs</a>
        </div>
    </div>

    <!-------------------<div class="container">  
        
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'top-menu',
                'menu_class' => 'top-bar'
            )
        );

        ?>

        
    </div>
    <div class="top-strip">
        <div class="container flex-between">
            <div class="left-links">
                <a href="#">Sell on MarketKit</a>
                <a href="#">Track your order</a>
            </div>
            <div class="right-links">
                <span>US Dollar</span>
                <span>English</span>
                <a href="#">Login/Register</a>
            </div>
        </div>
    </div>

    <div class="blue-strip">
        <div class="container flex-between">
            <div class="logo">Market<span>Kit</span></div>
            <div class="search-bar">
                <input type="text" placeholder="Search for items...">
                <button>Search</button>
            </div>
            <div class="icons">
                <a href="#">🛒</a>
                <a href="#">❤️</a>
                <a href="#">👤</a>
            </div>
        </div>
    </div>

    <div class="categories-strip">
        <div class="container">
            <ul class="categories-menu">
                <li><a href="#">Interior</a></li>
                <li><a href="#">Exterior</a></li>
                <li><a href="#">Body parts</a></li>
                <li><a href="#">Wheels & Tires</a></li>
                <li><a href="#">Lighting</a></li>
                <li><a href="#">Performance</a></li>
                <li><a href="#">Repair part</a></li>
                <li><a href="#">Tools & Garage</a></li>
            </ul>
        </div>
    </div>------------------------------------------>
</header>
