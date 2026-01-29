<table>
<tr><th>ID</th><th>Name</th><th>Price</th><th>Description</th><th>Display</th><th>Actions</th></tr>
<?php while($row=$products->fetch_assoc()): ?>
<tr>
    <td><?=$row['id']?></td>
    <td><?=$row['name']?></td>
    <td>$<?=number_format($row['price'],2)?></td>
    <td><?=$row['description']?></td>
    <td><?=$row['display']?></td>
    <td>
        <a href="index.php?action=edit&id=<?=$row['id']?>">Edit</a> |
        <a href="index.php?action=delete-confirm&id=<?=$row['id']?>">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
