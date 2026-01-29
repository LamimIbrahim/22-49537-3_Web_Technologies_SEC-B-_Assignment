<?php $product = $_SESSION['delete_product'] ?? []; ?>
<div style="border:3px solid #ddd;padding:30px;width:350px;margin:50px auto;background:white;text-align:center">
<h2 style="color:#333;margin:0 0 20px 0;font-size:24px;text-transform:uppercase">DELETE PRODUCT</h2>
<p>Name: <?=htmlspecialchars($product['name'])?></p>
<p>Selling Price: <?=number_format($product['price'])?></p>
<p>Displayable: <?=$product['display']?></p>
<form method="POST" style="display:inline">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="id" value="<?=$product['id']?>">
<input type="submit" value="Delete" style="background:#d32f2f;color:white;padding:12px 30px;border:none;font-size:16px;cursor:pointer">
</form>
</div><p style="text-align:center"><a href="index.php" style="color:#6a1b9a;font-weight:bold">Back to List</a></p>
