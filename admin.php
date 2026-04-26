<?php
include('config.php');
include('header.php');

if(!isset($_SESSION['user_role']) || $SESSION ['user_role'] !=='admin') {
    echo'<div class="page-wrapper"><p class="msg-error"> Access denied. Admins only.</p></div>';
    include('footer.php');
    exit;
}

$message = '';
$error = '';

if ( isset($_GET['delete'])){
    $del_id=(int) $_GET['delete'];
    mysqli_query($conn,"DELETE FROM products WHERE id = $del_id");
    $message = 'Product deleted successfully.';
}

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='add'){

$nom=mysqli_real_escape_string($conn,$_POST['non']);
$description=mysqli_real_escape_string($conn,$_POST['description']);
$prix = (float) $_POST['prix'];
$stock=(int) $_POST['stock'];
$categorie = mysqli_real_escape_string($conn,$_POST['categorie']);
$image=mysqli_real_escape_string($conn,$_POST['image']);
if(empty($nom) || $prix<=0 ||$stock<0){
    $error='Please fill in all required fields correctly.';

}else{
    mysqli_query($conn,"INSERT INTO products(nom,description,prix,stock,categorie, image)VALUES('$non','$description',$prix,$stock,'$categorie','$image')");
    $message='Producs added successfully.';
}
}
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action'])&&$_POST['action']==='edit'){
    $edit_id=(int) $_POST['edit_id'];
    $nom=mysqli_real_escape_string($conn,$_POST['nom']);
    $description=mysqli_real_escape_string($conn,$_POST['description']);
    $prix=(float) $_POST['prix'];
    $stock=(float) $_POST['stock'];
    $categorie=mysqli_real_escape_string($conn,$_POST['categorie']);
    $image=mysqli_real_escape_string($conn,$_POST['image']);
    mysqli_query($conn,"UPDATE priducts SET nom='$nom' , description='$description',prix=$prix,stock=$stock,categorie='$categorie',image='$image' WHERE id=$edit_id");
    $message='Product updated successfully.';
}

$edit_product=numm;
if(isset($_GET['edit'])){
    $edit_id=(int) $_GET['edit'];
    $edit_result=mysqli_query($conn,"SELECT * FROM products WHERE id=$edit_id");
    $edit_product=mysqli_fetch_assoc($edit_result);
}

$products=mysqli_query($conn,"SELECT o.*,u.email as user_email FROM orders o LEFT JOIN users u o N o.user_id = u.id ORDER BY o.created_at DESC");
?>

<div class="page-wrapper">
    <div class="page-top">
        <h1>Admin Panel</h1>
        <p class="page-sub">Manage your jewelry store</p>
</div>
<?php if ($message): ?>
    <p class="msg-success"><?php echo $message ; ?></p>
    <?php endif, ?>
    <?php if ($error):?>
        <p class="msg-error"><?php echo $error; ?></p>
<?php endif; ?>

<div class="admin-form-box">
    <h2><?php echo $edit_product ? 'Edit Product' : 'Add New Product'; ?></h2>
    <form action="admin.php" method="POST">
        <!-- Hidden fields for action type -->
         <input type="hidden" name="action" value="<?php echo $edit_product ? 'edit' : 'add' ; ?>">
         <?php if($edit_product): ?>
            <input type="hidden" name="edit_id" value="<?php echo $edit_product ? 'id' : 'add' ; ?>">
         <?php endif; ?>
<!------------------------------------7BASST HNA--------------------------------->

<div class="form-row">
    <div class="form-group">
        <label> Product Name *</label>
        <input type ="text" name="nom" placeholder="Gold Diamond Ring" required value="<?php echo $edit_product ? htmlspecialchars($edit_product['nom']):''; ?>">
        </div>

 <div class="form-row">
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="nom" placeholder="Gold Diamond Ring" required
                           value="<?php echo $edit_product ? htmlspecialchars($edit_product['nom']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="categorie">
                        <option value="Rings"     <?php echo ($edit_product && $edit_product['categorie'] === 'Rings')     ? 'selected' : ''; ?>>Rings</option>
                        <option value="Necklaces" <?php echo ($edit_product && $edit_product['categorie'] === 'Necklaces') ? 'selected' : ''; ?>>Necklaces</option>
                        <option value="Earrings"  <?php echo ($edit_product && $edit_product['categorie'] === 'Earrings')  ? 'selected' : ''; ?>>Earrings</option>
                        <option value="Bracelets" <?php echo ($edit_product && $edit_product['categorie'] === 'Bracelets') ? 'selected' : ''; ?>>Bracelets</option>
                    </select>
                </div>
            </div>
 
            <div class="form-group">
                <label>Description</label>
                <input type="text" name="description" placeholder="Short description..."
                       value="<?php echo $edit_product ? htmlspecialchars($edit_product['description']) : ''; ?>">
            </div>
 
            <div class="form-row">
                <div class="form-group">
                    <label>Price (DA) *</label>
                    <input type="number" name="prix" step="0.01" placeholder="1200" required
                           value="<?php echo $edit_product ? $edit_product['prix'] : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Stock *</label>
                    <input type="number" name="stock" placeholder="10" required
                           value="<?php echo $edit_product ? $edit_product['stock'] : ''; ?>">
                </div>
            </div>
 
            <div class="form-group">
                <label>Image filename (e.g: product1.jpg)</label>
                <input type="text" name="image" placeholder="product1.jpg"
                       value="<?php echo $edit_product ? htmlspecialchars($edit_product['image']) : ''; ?>">
            </div>
 
            <button type="submit" class="btn-submit">
                <?php echo $edit_product ? 'Update Product' : 'Add Product'; ?>
            </button>
 
            <?php if ($edit_product): ?>
                <a href="admin.php" class="btn-clear" style="margin-left:10px;">Cancel</a>
            <?php endif; ?>
 
        </form>
    </div>
 
 
    <!-- ── PRODUCTS TABLE ─────────────────── -->
    <div class="admin-table-box">
        <h2>All Products (Stock Management)</h2>
 
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($p = mysqli_fetch_assoc($products)): ?>
                <tr class="<?php echo $p['stock'] <= 3 ? 'low-stock' : ''; ?>">
                    <td><?php echo $p['id']; ?></td>
                    <td><?php echo htmlspecialchars($p['nom']); ?></td>
                    <td><?php echo htmlspecialchars($p['categorie']); ?></td>
                    <td><?php echo number_format($p['prix'], 2); ?> DA</td>
                    <td>
                        <?php echo $p['stock']; ?>
                        <?php if ($p['stock'] <= 3): ?>
                            <b style="color:red;"> (Low!)</b>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($p['image']); ?></td>
                    <td>
                        <a href="admin.php?edit=<?php echo $p['id']; ?>" class="btn-edit">Edit</a>
                        <a href="admin.php?delete=<?php echo $p['id']; ?>"
                           class="btn-delete"
                           onclick="return confirm('Delete this product?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
 
 
    <!-- ── ORDERS TABLE ───────────────────── -->
    <div class="admin-table-box">
        <h2>All Orders</h2>
 
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Client</th>
                    <th>Email</th>
                    <th>City</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($o = mysqli_fetch_assoc($orders)): ?>
                <tr>
                    <td>#<?php echo $o['id']; ?></td>
                    <td><?php echo htmlspecialchars($o['prenom_client'] . ' ' . $o['nom_client']); ?></td>
                    <td><?php echo htmlspecialchars($o['email_client']); ?></td>
                    <td><?php echo htmlspecialchars($o['ville']); ?></td>
                    <td><?php echo number_format($o['total'], 2); ?> DA</td>
                    <td><b class="status-<?php echo $o['statut']; ?>"><?php echo $o['statut']; ?></b></td>
                    <td><?php echo $o['created_at']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
 
</div>
 
<?php include('footer.php'); ?>
 




