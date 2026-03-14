# Virtual-Perfume-Store
<html>
<body>

<div class="container">

<h3>Parfumerie Noire – Online Perfume Store</h3>

<p>
Parfumerie Noire is a web application developed using <b>PHP and MySQL</b> that simulates an online perfume store.
Users can browse perfume categories, select products, choose bottle sizes, add them to a shopping cart, and place an order.
</p>

</div>


<div class="section box">

<h3>Project Overview</h3>

<p>
The application allows users to explore a digital perfume shop organized into four exclusive categories:
</p>

<ul>
<li>Floral perfumes</li>
<li>Citrus perfumes</li>
<li>Sport perfumes</li>
<li>Oriental perfumes</li>
</ul>

<p>
Each product contains detailed information such as brand, scent notes, concentration, price, and available bottle sizes.
</p>

</div>



<div class="section box">

<h2>Main Features</h2>

<h3>Product Categories</h3>

<p>
The homepage displays four perfume departments from the database.  
Each category contains multiple products with images and descriptions.
</p>

<p>
The categories are loaded dynamically from the database using PHP and MySQL queries.
</p>

<h3>Product Details</h3>

<p>
Users can view detailed information about each perfume including:
</p>

<ul>
<li>Brand</li>
<li>Description</li>
<li>Fragrance notes</li>
<li>Season recommendation</li>
<li>Duration</li>
<li>Available bottle sizes</li>
</ul>


</div>



<div class="section box">

<h2>Shopping Cart System</h2>

<p>
The shopping cart is implemented using <b>PHP sessions</b>.
Users can add multiple perfumes with different bottle sizes and quantities.
</p>

<p>
The cart stores the following information:</p>

<ul>
<li>Product ID</li>
<li>Selected bottle size</li>
<li>Quantity</li>
<li>Price</li>
<li>Subtotal</li>
</ul>


</div>



<div class="section box">

<h2>Cart Management</h2>

<p>The cart page allows users to:</p>

<ul>
<li>View all selected products</li>
<li>Change quantities</li>
<li>Remove products</li>
<li>View total price</li>
<li>Finalize the order</li>
</ul>

<p>
When the order is finalized, the cart is cleared automatically.
</p>

</div>



<div class="section box">

<h2>Database Structure</h2>

<p>
The application uses a MySQL database named: parfumuri.
</p>

<p>The database contains two main tables:</p>

<h3>1. produse</h3>

<p>Stores perfume information:</p>

<ul>
<li>codp (product id)</li>
<li>nume</li>
<li>descriere</li>
<li>brand</li>
<li>concentratie</li>
<li>fragrance notes</li>
<li>season</li>
</ul>

<h3>2. gramaje</h3>

<p>Stores bottle sizes and prices:</p>

<ul>
<li>id_gramaj</li>
<li>codp</li>
<li>gramaj</li>
<li>pret</li>
</ul>


</div>



<div class="section box">

<h2>Technologies Used</h2>

<ul>
<li>PHP</li>
<li>MySQL</li>
<li>HTML</li>
<li>CSS</li>
<li>PHP Sessions</li>
</ul>

</div>




<h2>How to Run the Project</h2>

<ol>

<li>Install <b>XAMPP</b> or another PHP server</li>

<li>Place the project folder inside:</li>

<div class="code">htdocs</div>

<li>Import the SQL file into MySQL:</li>

<div class="code">creare_parfumuri.sql</div>

<li>Open your browser and navigate to:</li>

<div class="code">http://localhost/project/index.php</div>

</ol>

</div>



<div class="section box">

<h2>Project Goal</h2>

<p>
The goal of this project is to demonstrate how to build a dynamic web application using PHP and MySQL, including:
</p>

<ul>
<li>database integration</li>
<li>dynamic product display</li>
<li>session-based shopping cart</li>
<li>basic e-commerce functionality</li>
</ul>

</div>



</body>
</html>
