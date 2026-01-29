<?php $product = $_SESSION['edit_product'] ?? []; ?>
<h2>Edit Product</h2>
<form method="POST">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?=$product['id']?>">
    Name: <input type="text" name="name" value="<?=htmlspecialchars($product['name']??'')?>" required><br>
    Price: <input type="number" step="10" name="price" value="<?=$product['price']??0?>" required><br>
    Description: <textarea name="description"><?=htmlspecialchars($product['description']??'')?></textarea><br>
    Display: <select name="display">
        <option <?=($product['display']=='Yes')?'selected':''?>>Yes</option>
        <option <?=($product['display']=='No')?'selected':''?>>No</option>
    </select><br>
    <button>Update</button>
</form><a href="index.php">Back</a>
