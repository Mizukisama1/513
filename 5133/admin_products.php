<?php
// admin_products.php - Admin CRUD
require_once 'config/config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

$page_title = "Admin Products";
include 'includes/header.php';

// Use the correct path from config 
$products_file = PRODUCTS_JSON_PATH;

// Ensure directory exists
if (!file_exists(dirname($products_file))) {
    mkdir(dirname($products_file), 0755, true);
}

// Initialize file if missing
if (!file_exists($products_file)) {
    file_put_contents($products_file, json_encode(['products' => []]));
}

$products_data = json_decode(file_get_contents($products_file), true);
$products = $products_data['products'] ?? [];
$message = '';

// Handle CRUD (Create, Update, Delete)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'delete') {
        $id = $_POST['product_id'];
        $products = array_filter($products, fn($p) => $p['id'] !== $id);
        $message = "Product deleted.";
    } elseif ($action === 'add' || $action === 'update') {
        $new_product = [
            'id' => ($action === 'add') ? 'prod_' . uniqid() : $_POST['product_id'],
            'name' => $_POST['name'],
            'price' => (float)$_POST['price'],
            'category' => $_POST['category'],
            'description' => $_POST['description'],
            'stock_quantity' => (int)$_POST['stock_quantity'],
            'carbon_footprint' => (float)$_POST['carbon_footprint'],
            'recyclability_score' => (float)$_POST['recyclability_score'],
            'is_compostable' => isset($_POST['is_compostable']),
            'is_local' => isset($_POST['is_local']),
            'eco_rating' => calculateEcoRating((float)$_POST['carbon_footprint'], (float)$_POST['recyclability_score'], isset($_POST['is_compostable']), isset($_POST['is_local']))
        ];

        if ($action === 'add') {
            $products[] = $new_product;
            $message = "Product added.";
        } else {
            foreach ($products as &$p) {
                if ($p['id'] === $new_product['id']) {
                    $p = $new_product;
                    break;
                }
            }
            $message = "Product updated.";
        }
    }
    
    // Save back to JSON
    $products_data['products'] = array_values($products);
    file_put_contents($products_file, json_encode($products_data, JSON_PRETTY_PRINT));
}
?>

<div class="container" style="margin-top: 2rem;">
    <h1>🔧 Product Management</h1>
    <?php if($message): ?><div class="alert success"><?php echo $message; ?></div><?php endif; ?>
    
    <button onclick="document.getElementById('addForm').style.display='block'" class="btn btn-primary">Add New Product</button>
    
    <div id="addForm" style="display:none; margin: 1rem 0; padding: 1rem; border: 1px solid #ddd; background: #fff;">
        <h3>Add/Edit Product</h3>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <input type="text" name="name" placeholder="Name" required class="form-control">
                <input type="number" step="0.01" name="price" placeholder="Price" required class="form-control">
                <input type="text" name="category" placeholder="Category" required class="form-control">
                <input type="number" name="stock_quantity" placeholder="Stock" required class="form-control">
                <input type="number" step="0.1" name="carbon_footprint" placeholder="Carbon (kg)" required class="form-control">
                <input type="number" step="0.1" max="1" name="recyclability_score" placeholder="Recycle (0-1)" required class="form-control">
            </div>
            <textarea name="description" placeholder="Description" style="width: 100%; margin-top: 1rem;" class="form-control"></textarea>
            <div style="margin: 1rem 0;">
                <label><input type="checkbox" name="is_compostable"> Compostable</label>
                <label><input type="checkbox" name="is_local"> Local</label>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-top: 1rem; background: white;">
        <tr style="background: #f8f9fa; border-bottom: 2px solid #ddd;">
            <th style="padding: 1rem; text-align: left;">Name</th>
            <th style="padding: 1rem; text-align: left;">Price</th>
            <th style="padding: 1rem; text-align: left;">Stock</th>
            <th style="padding: 1rem; text-align: left;">Actions</th>
        </tr>
        <?php foreach($products as $p): ?>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 1rem;"><?php echo htmlspecialchars($p['name']); ?></td>
            <td style="padding: 1rem;">$<?php echo number_format($p['price'], 2); ?></td>
            <td style="padding: 1rem;"><?php echo $p['stock_quantity']; ?></td>
            <td style="padding: 1rem;">
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                    <button type="submit" class="btn btn-danger btn-small" onclick="return confirm('Delete?');">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include 'includes/footer.php'; ?>