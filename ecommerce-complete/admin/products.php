<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../includes/functions.php';
require '../includes/db.php';
admin_required();

$page_title = 'Manage Products';
$active = 'products';

// Auto-insert 50 sample products if less than 50
$count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
if ($count < 50) {
    $sample_products = [
        ['Wireless Headphones', 'High quality wireless headphones with noise cancellation.', 49.99, 25, 'Electronics', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=300&h=200&fit=crop'],
        ['Running Shoes', 'Lightweight running shoes for all terrains.', 79.99, 50, 'Footwear', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300&h=200&fit=crop'],
        ['Backpack 30L', 'Durable backpack with laptop compartment.', 39.99, 30, 'Bags', 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=300&h=200&fit=crop'],
        ['Smartwatch Pro', 'Feature-rich smartwatch with health tracking.', 129.99, 15, 'Electronics', 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=300&h=200&fit=crop'],
        ['Sunglasses UV400', 'Polarized sunglasses with stylish frame.', 24.99, 40, 'Accessories', 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=300&h=200&fit=crop'],
        ['Bluetooth Speaker', 'Portable waterproof speaker 360 sound.', 59.99, 20, 'Electronics', 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=300&h=200&fit=crop'],
        ['Yoga Mat', 'Non-slip eco-friendly yoga mat 6mm.', 19.99, 35, 'Sports', 'https://images.unsplash.com/photo-1601925228843-f0e8e35c1b42?w=300&h=200&fit=crop'],
        ['Water Bottle 1L', 'Insulated stainless steel bottle.', 14.99, 60, 'Sports', 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=300&h=200&fit=crop'],
        ['Desk Lamp LED', 'Adjustable LED lamp with USB port.', 34.99, 18, 'Home', 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=300&h=200&fit=crop'],
        ['Notebook Premium', 'Hardcover notebook 200 pages dotted.', 12.99, 100, 'Stationery', 'https://images.unsplash.com/photo-1531346878377-a5be20888e57?w=300&h=200&fit=crop'],
        ['Mechanical Keyboard', 'RGB mechanical keyboard for gaming.', 89.99, 22, 'Electronics', 'https://images.unsplash.com/photo-1541140532154-b024d705b90a?w=300&h=200&fit=crop'],
        ['Wireless Mouse', 'Ergonomic wireless mouse 2.4GHz.', 29.99, 45, 'Electronics', 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=300&h=200&fit=crop'],
        ['Phone Stand', 'Adjustable aluminum phone and tablet stand.', 15.99, 55, 'Accessories', 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=300&h=200&fit=crop'],
        ['Coffee Mug', 'Ceramic mug 350ml with lid.', 9.99, 80, 'Home', 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=300&h=200&fit=crop'],
        ['Laptop Sleeve 15"', 'Water-resistant neoprene laptop sleeve.', 22.99, 38, 'Bags', 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=300&h=200&fit=crop'],
        ['Dumbbell Set 10kg', 'Rubber coated dumbbell pair.', 44.99, 12, 'Sports', 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=300&h=200&fit=crop'],
        ['Resistance Bands', 'Set of 5 resistance bands for workout.', 17.99, 70, 'Sports', 'https://images.unsplash.com/photo-1598971639058-fab3c3109a5e?w=300&h=200&fit=crop'],
        ['Scented Candle', 'Soy wax candle lavender scent 200g.', 13.99, 50, 'Home', 'https://images.unsplash.com/photo-1602523961358-f9f03dd557db?w=300&h=200&fit=crop'],
        ['Wall Clock', 'Silent quartz wall clock modern design.', 27.99, 25, 'Home', 'https://images.unsplash.com/photo-1563861826100-9cb868fdbe1c?w=300&h=200&fit=crop'],
        ['Throw Pillow', 'Soft decorative throw pillow 45x45cm.', 18.99, 40, 'Home', 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?w=300&h=200&fit=crop'],
        ['Leather Wallet', 'Slim genuine leather bifold wallet.', 32.99, 30, 'Accessories', 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=300&h=200&fit=crop'],
        ['Baseball Cap', 'Adjustable cotton baseball cap unisex.', 16.99, 60, 'Accessories', 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=300&h=200&fit=crop'],
        ['Sneakers Classic', 'Canvas sneakers low top classic style.', 54.99, 35, 'Footwear', 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=300&h=200&fit=crop'],
        ['Ankle Boots', 'Leather ankle boots with side zipper.', 94.99, 20, 'Footwear', 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=300&h=200&fit=crop'],
        ['Flip Flops', 'Comfortable EVA foam flip flops.', 11.99, 90, 'Footwear', 'https://images.unsplash.com/photo-1603487742131-4160ec999306?w=300&h=200&fit=crop'],
        ['Tote Bag', 'Canvas tote bag with zipper pocket.', 21.99, 45, 'Bags', 'https://images.unsplash.com/photo-1594938298603-c8148c4b4c7d?w=300&h=200&fit=crop'],
        ['Duffle Bag', 'Large gym duffle bag 40L waterproof.', 48.99, 18, 'Bags', 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=300&h=200&fit=crop'],
        ['USB-C Hub', '7-in-1 USB-C hub with HDMI 4K.', 37.99, 28, 'Electronics', 'https://images.unsplash.com/photo-1625947522285-dc2c25dfc749?w=300&h=200&fit=crop'],
        ['Power Bank 20000mAh', 'Fast charging power bank dual USB.', 42.99, 33, 'Electronics', 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=300&h=200&fit=crop'],
        ['Earbuds TWS', 'True wireless earbuds active noise cancel.', 69.99, 40, 'Electronics', 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=300&h=200&fit=crop'],
        ['Gaming Mouse Pad XL', 'Extra large gaming mouse pad 80x40cm.', 19.99, 55, 'Electronics', 'https://images.unsplash.com/photo-1612287230202-1ff1d85d1bdf?w=300&h=200&fit=crop'],
        ['Webcam 1080p', 'Full HD webcam with built-in microphone.', 52.99, 22, 'Electronics', 'https://images.unsplash.com/photo-1591405351990-4726e331f141?w=300&h=200&fit=crop'],
        ['Tripod Stand', 'Flexible mini tripod for phone and camera.', 23.99, 40, 'Accessories', 'https://images.unsplash.com/photo-1617975432710-4e1b79b31cef?w=300&h=200&fit=crop'],
        ['Skipping Rope', 'Adjustable speed skipping rope with counter.', 12.99, 65, 'Sports', 'https://images.unsplash.com/photo-1601422407692-ec4eeec1d9b3?w=300&h=200&fit=crop'],
        ['Protein Shaker', 'BPA-free protein shaker bottle 700ml.', 10.99, 75, 'Sports', 'https://images.unsplash.com/photo-1594498653385-d5172c532c00?w=300&h=200&fit=crop'],
        ['Foam Roller', 'High density foam roller for muscle recovery.', 24.99, 30, 'Sports', 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=300&h=200&fit=crop'],
        ['Pen Set', 'Premium ballpoint pen set 10 colors.', 8.99, 120, 'Stationery', 'https://images.unsplash.com/photo-1583485088034-697b5bc54ccd?w=300&h=200&fit=crop'],
        ['Sticky Notes Pack', 'Colorful sticky notes 400 sheets.', 6.99, 150, 'Stationery', 'https://images.unsplash.com/photo-1586281380117-5a60ae2050cc?w=300&h=200&fit=crop'],
        ['Desk Organizer', 'Bamboo desk organizer 6 compartments.', 28.99, 25, 'Stationery', 'https://images.unsplash.com/photo-1588854337236-6889d631faa8?w=300&h=200&fit=crop'],
        ['Picture Frame', 'Wooden picture frame 4x6 inch set of 3.', 16.99, 45, 'Home', 'https://images.unsplash.com/photo-1513519245088-0e12902e35a3?w=300&h=200&fit=crop'],
        ['Plant Pot', 'Ceramic plant pot with drainage hole 15cm.', 14.99, 55, 'Home', 'https://images.unsplash.com/photo-1485955900006-10f4d324d411?w=300&h=200&fit=crop'],
        ['Cutting Board', 'Bamboo cutting board with handle 35x25cm.', 19.99, 38, 'Home', 'https://images.unsplash.com/photo-1606923829579-0cb981a83e2e?w=300&h=200&fit=crop'],
        ['Kitchen Scale', 'Digital kitchen scale 5kg accuracy 1g.', 22.99, 30, 'Home', 'https://images.unsplash.com/photo-1585771724684-38269d6639fd?w=300&h=200&fit=crop'],
        ['Tea Infuser', 'Stainless steel loose leaf tea infuser.', 7.99, 80, 'Home', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300&h=200&fit=crop'],
        ['Compression Socks', 'Athletic compression socks pair unisex.', 13.99, 70, 'Footwear', 'https://images.unsplash.com/photo-1586350977771-b3b0abd50c82?w=300&h=200&fit=crop'],
        ['Beanie Hat', 'Warm knitted beanie hat winter unisex.', 14.99, 55, 'Accessories', 'https://images.unsplash.com/photo-1576871337622-98d48d1cf531?w=300&h=200&fit=crop'],
        ['Scarf', 'Soft wool blend scarf 180x30cm.', 19.99, 40, 'Accessories', 'https://images.unsplash.com/photo-1601924994987-69e26d50dc26?w=300&h=200&fit=crop'],
        ['Leather Belt', 'Genuine leather belt with metal buckle.', 26.99, 35, 'Accessories', 'https://images.unsplash.com/photo-1624222247344-550fb60583dc?w=300&h=200&fit=crop'],
        ['Crossbody Bag', 'Small crossbody bag with adjustable strap.', 35.99, 28, 'Bags', 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=300&h=200&fit=crop'],
        ['Gym Gloves', 'Weight lifting gym gloves with wrist support.', 15.99, 50, 'Sports', 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=300&h=200&fit=crop'],
    ];

    // Delete old products first then insert fresh
    $pdo->exec("DELETE FROM products");
    $pdo->exec("ALTER TABLE products AUTO_INCREMENT = 1");

    $insert = $pdo->prepare("INSERT INTO products (name, description, price, stock, image, category) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($sample_products as $p) {
        $insert->execute($p);
    }
}

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['add_product'])) {
        $name     = sanitize($_POST['name']);
        $desc     = sanitize($_POST['description']);
        $price    = (float)$_POST['price'];
        $stock    = (int)$_POST['stock'];
        $category = sanitize($_POST['category']);
        $image    = '';

        if (!empty($_FILES['image']['name'])) {
            $upload_dir = '../assets/uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $ext      = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('product_') . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                $image = 'assets/uploads/' . $filename;
            }
        }

        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock, image, category) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $desc, $price, $stock, $image, $category]);

    } elseif (isset($_POST['edit_product'])) {
        $id       = (int)$_POST['id'];
        $name     = sanitize($_POST['name']);
        $desc     = sanitize($_POST['description']);
        $price    = (float)$_POST['price'];
        $stock    = (int)$_POST['stock'];
        $category = sanitize($_POST['category']);
        $image    = $_POST['existing_image'];

        if (!empty($_FILES['image']['name'])) {
            $upload_dir = '../assets/uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $ext      = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('product_') . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                $image = 'assets/uploads/' . $filename;
            }
        }

        $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, image=?, category=? WHERE id=?");
        $stmt->execute([$name, $desc, $price, $stock, $image, $category, $id]);

    } elseif (isset($_POST['delete_product'])) {
        $id = (int)$_POST['id'];
        $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    }

    header('Location: products.php');
    exit;
}

// Get all products
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();

// Get single product for edit (AJAX)
if (isset($_GET['get_product'])) {
    $id = (int)$_GET['get_product'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $p = $stmt->fetch(PDO::FETCH_ASSOC);
    header('Content-Type: application/json');
    echo json_encode($p);
    exit;
}

include('../includes/admin-header.php');
?>

<!-- Add/Edit Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data" id="productForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="product_id">
                    <input type="hidden" name="existing_image" id="existing_image">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Product Name</label>
                        <input type="text" name="name" id="field_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" id="field_description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Price ($)</label>
                            <input type="number" step="0.01" name="price" id="field_price" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Stock</label>
                            <input type="number" name="stock" id="field_stock" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Category</label>
                            <input type="text" name="category" id="field_category" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" id="imageInput">
                            <img id="image_preview" src="" class="img-thumbnail mt-2" style="display:none; max-height:100px;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Products Table -->
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
        <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Products (<?php echo count($products); ?>)</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal" onclick="resetForm()">
            <i class="bi bi-plus-lg"></i> Add New
        </button>
    </div>
    <div class="table-responsive">
        <table class="table datatable mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td>
                            <?php
                            $img = $product['image'];
                            if (empty($img)) {
                                $imgSrc = 'https://placehold.co/50x50/e2e8f0/94a3b8?text=No+Img';
                            } elseif (strpos($img, 'http') === 0) {
                                $imgSrc = $img;
                            } else {
                                $imgSrc = '../' . $img;
                            }
                            ?>
                            <img src="<?php echo $imgSrc; ?>"
                                 alt="<?php echo sanitize($product['name']); ?>"
                                 style="width:55px; height:55px; object-fit:cover; border-radius:8px;">
                        </td>
                        <td><?php echo sanitize($product['name']); ?></td>
                        <td><span class="badge bg-secondary"><?php echo sanitize($product['category']); ?></span></td>
                        <td><?php echo format_price($product['price']); ?></td>
                        <td>
                            <span class="badge <?php echo $product['stock'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                <?php echo $product['stock']; ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1"
                                data-bs-toggle="modal"
                                data-bs-target="#productModal"
                                onclick="editProduct(<?php echo $product['id']; ?>)">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <form method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
                                <input type="hidden" name="delete_product" value="1">
                                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('modalTitle').innerText = 'Add New Product';
    document.getElementById('submitBtn').innerText = 'Add Product';
    document.getElementById('productForm').reset();
    document.getElementById('product_id').value = '';
    document.getElementById('existing_image').value = '';
    document.getElementById('image_preview').style.display = 'none';
    let hidden = document.querySelector('input[name="add_product"], input[name="edit_product"]');
    if (!hidden) {
        hidden = document.createElement('input');
        hidden.type = 'hidden';
        document.getElementById('productForm').appendChild(hidden);
    }
    hidden.name = 'add_product';
    hidden.value = '1';
}

function editProduct(id) {
    fetch('products.php?get_product=' + id)
        .then(r => r.json())
        .then(p => {
            document.getElementById('modalTitle').innerText = 'Edit Product';
            document.getElementById('submitBtn').innerText = 'Update Product';
            document.getElementById('product_id').value = p.id;
            document.getElementById('field_name').value = p.name;
            document.getElementById('field_description').value = p.description;
            document.getElementById('field_price').value = p.price;
            document.getElementById('field_stock').value = p.stock;
            document.getElementById('field_category').value = p.category;
            document.getElementById('existing_image').value = p.image || '';

            if (p.image) {
                const imgSrc = p.image.startsWith('http') ? p.image : '../' + p.image;
                document.getElementById('image_preview').src = imgSrc;
                document.getElementById('image_preview').style.display = 'block';
            } else {
                document.getElementById('image_preview').style.display = 'none';
            }

            let hidden = document.querySelector('input[name="add_product"], input[name="edit_product"]');
            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                document.getElementById('productForm').appendChild(hidden);
            }
            hidden.name = 'edit_product';
            hidden.value = '1';
        });
}

document.getElementById('imageInput').addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('image_preview').src = e.target.result;
            document.getElementById('image_preview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php include('../includes/admin-footer.php'); ?>