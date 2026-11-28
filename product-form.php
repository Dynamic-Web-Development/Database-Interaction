<?php
session_start();
include_once('./db.php');
if (!isset($_SESSION['user'])) {
    header('Location: ./login.php');
    exit;
}
if ($_SESSION['user']['role'] != 'vendor') {
    header('Location: ./dashboard.php');
    exit;
}
$vendor_id = (int) $_SESSION['user']['id'];
$id = (int) ($_GET['id'] ?? 0);
$error = '';
$product = ['title'=>'','description'=>'','price'=>'','stock'=>'','category_id'=>1,'image'=>'assets/products/unisex-navy-cotton-shirt.webp','active'=>1];
if ($id > 0) {
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id AND vendor_id=$vendor_id");
    $product = mysqli_fetch_array($res, MYSQLI_ASSOC);
    if (!$product) {
        $_SESSION['msg'] = 'Product not found.';
        header('Location: ./list.php');
        exit;
    }
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $category_id = (int) ($_POST['category_id'] ?? 0);
    $image = $_POST['image'] ?? '';
    $active = isset($_POST['active']) ? 1 : 0;
    $res = mysqli_query($conn, "SELECT id FROM categories WHERE id=$category_id");
    if ($title == '' || $description == '' || $image == '' || !is_numeric($price) || $price <= 0 || !ctype_digit($stock) || mysqli_num_rows($res) == 0) {
        $error = 'Enter the product details, a positive price and a whole stock quantity.';
        $product = array_merge($product, $_POST, ['active'=>$active]);
    } elseif (strlen($title) > 120 || strlen($description) > 5000 || strlen($image) > 255 || $price > 99999999 || $stock > 1000000) {
        $error = 'The product details exceed the allowed field limits.';
        $product = array_merge($product, $_POST, ['active'=>$active]);
    } else {
        $title = mysqli_real_escape_string($conn, $title);
        $description = mysqli_real_escape_string($conn, $description);
        $image = mysqli_real_escape_string($conn, $image);
        if ($id > 0) {
            $sql = "UPDATE products SET title='$title',description='$description',price=$price,stock=$stock,category_id=$category_id,image='$image',active=$active WHERE id=$id AND vendor_id=$vendor_id";
        } else {
            $sql = "INSERT INTO products (vendor_id,category_id,title,description,price,stock,image,active) VALUES ($vendor_id,$category_id,'$title','$description',$price,$stock,'$image',$active)";
        }
        if (mysqli_query($conn,$sql)) {
            $_SESSION['msg'] = $id>0?'Product updated.':'Product added.';
            header('Location: ./list.php');
            exit;
        } else {
            $error = 'Product could not be saved.';
        }
    }
}
$category_res = mysqli_query($conn, 'SELECT * FROM categories ORDER BY id');
$page_title = 'Product Form';
$auth_page = false;
include('./header.php');
?>
<div class="breadcrumb"><a href="./dashboard.php">Vendor Dashboard</a> › <a href="./list.php">Product Management</a> › <?php echo $id?'Edit':'Add'; ?> Product</div>
<div class="form-box product-form"><h1 class="form-title"><?php echo $id?'Edit Product':'Add Product'; ?></h1><p class="error" role="alert"><?php echo $error; ?></p>
<form action="" method="POST" name="product_form">
    <div class="field-group">
    <label for="title">Product Name</label>
    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="120" required>
</div>
    <div class="field-group"><label for="description">Description</label><textarea name="description" id="description" maxlength="5000" required><?php echo htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'); ?></textarea></div>
    <div class="field-group">
    <label for="price">Price (Rs.)</label>
    <input type="number" id="price" name="price" value="<?php echo $product['price']; ?>" min="0.01" max="99999999" step="0.01" required>
</div>
    <div class="field-group">
    <label for="stock">Stock</label>
    <input type="number" id="stock" name="stock" value="<?php echo $product['stock']; ?>" min="0" max="1000000" required>
</div>
    <div class="field-group"><label for="category_id">Category</label><select name="category_id" id="category_id"><?php while ($row=mysqli_fetch_array($category_res,MYSQLI_ASSOC)): ?><option value="<?php echo $row['id']; ?>" <?php echo $product['category_id']==$row['id']?'selected':''; ?>><?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?></option><?php endwhile; ?></select></div>
    <div class="field-group"><label for="image">Product Image File</label><input type="text" name="image" id="image" list="product-images" value="<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="assets/products/unisex-navy-cotton-shirt.webp" required><datalist id="product-images"><?php $image_res=mysqli_query($conn,'SELECT DISTINCT image FROM products'); while ($image_row=mysqli_fetch_array($image_res,MYSQLI_ASSOC)): ?><option value="<?php echo htmlspecialchars($image_row['image'], ENT_QUOTES, 'UTF-8'); ?>"><?php endwhile; ?></datalist><small>Choose an existing image or put your image in assets/products and enter its local path.</small></div>
    <div class="field-group inline-check"><input type="checkbox" id="active" name="active" <?php echo $product['active']?'checked':''; ?>><label for="active">Active listing</label></div>
    <button type="submit" name="submit">Save Product</button> <a href="./list.php">Back to Product List</a>
</form></div>
<?php include('./footer.php'); ?>
