<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php
        // Your remaining PHP code will go here.
    ?>
</body>
</html>



<?php
    // exercise1
$categories = ["Laptops", "Phones", "Accessories", "Audio"];

foreach ($categories as $category) {
    echo $category . "<br>";
}
?>


<?php
    // ex2
$product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];

echo "Product Name: " . $product["name"] . "<br>";
echo "Price: Rs. " . $product["price"] . "<br>";
echo "Stock: " . $product["stock"];
?>



<?php
// ex3
$products = [
    ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],

    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],

    ["id" => 103, "name" => "Laptop", "category" => "Electronics", "price" => 65000, "stock" => 8],

    ["id" => 104, "name" => "Headphones", "category" => "Audio", "price" => 1500, "stock" => 15],

    ["id" => 105, "name" => "Smartphone", "category" => "Phones", "price" => 35000, "stock" => 10]
];

// Display all products
foreach ($products as $product) {
    echo "ID: " . $product["id"] . "<br>";
    echo "Name: " . $product["name"] . "<br>";
    echo "Category: " . $product["category"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";
    echo "<hr>";
}

?>


<?php
//exercise4
$products = [
    ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
    ["id" => 103, "name" => "Laptop", "category" => "Electronics", "price" => 65000, "stock" => 8],
    ["id" => 104, "name" => "Headphones", "category" => "Audio", "price" => 1500, "stock" => 15],
    ["id" => 105, "name" => "Smartphone", "category" => "Phones", "price" => 35000, "stock" => 10]
];

echo "<h2>Product List</h2>";

foreach ($products as $product) {
    echo "Product Name: " . $product["name"] . "<br>";
    echo "Category: " . $product["category"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";
    echo "<hr>";
}

?>


<?php
//ex 5
$products = [
    ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
    ["id" => 103, "name" => "Laptop", "category" => "Electronics", "price" => 65000, "stock" => 8],
    ["id" => 104, "name" => "Headphones", "category" => "Audio", "price" => 1500, "stock" => 15],
    ["id" => 105, "name" => "Smartphone", "category" => "Phones", "price" => 35000, "stock" => 10]
];

//ex5
$filteredProducts = array_filter($products, function($product) {
    return $product["price"] > 500;
});

echo "<h2>Products with Price Greater Than 500</h2>";

foreach ($filteredProducts as $product) {
    echo "Name: " . $product["name"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br><br>";
}



//ex6
$lowStockProducts = array_filter($products, function($product) {
    return $product["stock"] < 10;
});

echo "<h2>Products with Low Stock</h2>";

foreach ($lowStockProducts as $product) {
    echo "Name: " . $product["name"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br><br>";
}


//ex7
$productNames = array_map(function($product) {
    return $product["name"];
}, $products);

echo "<h2>Product Names</h2>";

foreach ($productNames as $name) {
    echo $name . "<br>";
}



$productDisplay = array_map(function($product) {
    return $product["name"] . " - Rs. " . $product["price"];
}, $products);

echo "<h2>Product Display List</h2>";

foreach ($productDisplay as $item) {
    echo $item . "<br>";
}

//ex9
$totalValue = array_reduce($products, function($total, $product) {
    return $total + ($product["price"] * $product["stock"]);
}, 0);

echo "Total Stock Value: Rs. " . $totalValue;



//ex10
$totalProducts = array_reduce($products, function($count, $product) {
    if ($product["stock"] > 0) {
        return $count + 1;
    }
    return $count;
}, 0);

echo "Products in Stock: " . $totalProducts;


//ex11
$reversedProducts = array_reverse($products);

echo "<h2>Reversed Product Catalogue</h2>";

foreach ($reversedProducts as $product) {
    echo "ID: " . $product["id"] . "<br>";
    echo "Name: " . $product["name"] . "<br>";
    echo "Category: " . $product["category"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";
    echo "<hr>";
}


//ex12
function formatPrice($price) {
    return "Rs. " . $price;
}

echo "<h2>Product Prices</h2>";

foreach ($products as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
}



//ex13
function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, function($product) use ($maxPrice) {
        return $product["price"] <= $maxPrice;
    });
}

// Call the function with price limit 1000
$filteredProducts = getProductsUnderPrice($products, 1000);

echo "<h2>Products Under Rs. 1000</h2>";

foreach ($filteredProducts as $product) {
    echo "Name: " . $product["name"] . "<br>";
    echo "Price: " . formatPrice($product["price"]) . "<br><br>";
}