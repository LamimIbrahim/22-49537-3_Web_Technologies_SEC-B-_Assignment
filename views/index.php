<!DOCTYPE html>
<html>
<head>
    <title>Products CRUD - MVC</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>table{border-collapse:collapse;width:100%}th,td{border:1px solid#ddd;padding:8px}th{background:#f2f2f2}form{margin:10px0}input,select,button{margin:5px;padding:5px}</style>
</head>
<body>
<?php $products = $_SESSION['products'] ?? null; ?>
<h1>Products Management</h1>

<!-- Add form -->
<h2>Add Product</h2>
<form method="POST">
    <input type="hidden" name="action" value="create">
    Name: <input type="text" name="name" required><br>
    Price: <input type="number" step="10" min="0" name="price" required><br>
    Description: <textarea name="description"></textarea><br>
    Display: <select name="display"><option>Yes</option><option>No</option></select><br>
    <button>Add Product</button>
</form>

<!-- Search -->
<h2>Search Products</h2>
<input type="text" id="search" placeholder="Search by name...">
<div id="searchResults"></div>

<!-- Table -->
<h2>Products (Display=Yes)</h2>
<?php if($products): ?>
<table>
<tr><th>ID</th><th>Name</th><th>Price</th><th>Description</th><th>Display</th><th>Actions</th></tr>
<?php while($row = $products->fetch_assoc()): ?>
<tr>
    <td><?=$row['id']?></td><td><?=$row['name']?></td><td>$<?=number_format($row['price'],2)?></td>
    <td><?=$row['description']?></td><td><?=$row['display']?></td>
    <td><a href="?action=edit&id=<?=$row['id']?>">Edit</a> | <a href="?action=delete-confirm&id=<?=$row['id']?>">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>
<?php endif; ?>

<script>
$('#search').keyup(function(){
    let q = $(this).val();
    if(q.length>2) $.post('',{action:'search',q:q},d=>$('#searchResults').html(d));
    else $('#searchResults').empty();
});
</script>
</body>
</html>
