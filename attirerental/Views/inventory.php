<?php include '../Views/nav/header.php'; ?>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Inventory</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">"Inventory Insights"</li>
                        </ol>
                        <div class="text-end">
                          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModalDefault">
                            Add Inventory
                          </button>
                        </div>
                        <?=isset($_GET['msg'])? $_GET['msg']:''?>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Inventory List
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Description</th>
                                            <th>Price</th>
                                            <th>QR Code</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($getinventory as $inc): ?>
                                            <tr>
                                                <td><?=$inc['name']?></td>
                                                <td><?=$inc['desc']?></td>
                                                <td><?=$inc['price']?></td>
                                                <td><?=$inc['qr_code']?></td>
                                                <td>
                                                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $inc['id'] ?>">
                                                        Edit
                                                    </button>
                                                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal<?= $inc['id'] ?>">
                                                        View
                                                    </button>
                                                    <a href="../Page/authenticate.php?subpage=inventory&function=deleteinventory&id=<?= $inc['id'] ?>" 
                                                        class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Are you sure you want to delete this item?')">
                                                            Delete
                                                    </a>   
                                                </td>
                                            </tr>
                                        <?php endforeach ?>   
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="exampleModalDefault" tabindex="-1" aria-labelledby="exampleModalLabel" style="display: none;" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit Inventory Item</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="inventoryform" action="../Page/authenticate.php?subpage=inventory&function=addinventory" method="post" enctype="multipart/form-data">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="qrcode" name="qrcode" required placeholder="name@example.com">
                                            <label for="qrcode">QR Code *</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="itemname" name="itemname" required placeholder="name@example.com">
                                            <label for="itemname">Item Name *</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="itemdesc" name="itemdesc" required placeholder="name@example.com">
                                            <label for="itemdesc">Item Description *</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="number" min="1" class="form-control" id="price" name="price" required placeholder="name@example.com">
                                            <label for="price">Price *</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="file" class="form-control" id="itemimage" name="itemimage" required placeholder="name@example.com">
                                            <label for="itemimage">Item Image *</label>
                                        </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" for="inventoryform" class="btn btn-primary">Save </button>
                                </div>
                                    </form>
                            </div>
                        </div>
                    </div>

                <?php foreach ($getinventory as $inc): ?>
                    <div class="modal fade" id="editModal<?= $inc['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" style="display: none;" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit Inventory Item</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="../Page/authenticate.php?subpage=inventory&function=updateinventory" method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="id" value="<?= $inc['id'] ?>">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="qrcode" name="qrcode" value="<?= $inc['qr_code'] ?>" required placeholder="name@example.com">
                                            <label for="qrcode">QR Code *</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="itemname" name="itemname" value="<?= $inc['name'] ?>" required placeholder="name@example.com">
                                            <label for="itemname">Item Name *</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="itemdesc" name="itemdesc" value="<?= $inc['desc'] ?>"  required placeholder="name@example.com">
                                            <label for="itemdesc">Item Description *</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="number" min="1" class="form-control" id="price" name="price" value="<?= $inc['price'] ?>" required placeholder="name@example.com">
                                            <label for="price">Price *</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="file" class="form-control" id="itemimage" name="itemimage" value="<?= $inc['img'] ?>"  required placeholder="name@example.com">
                                            <label for="itemimage">Item Image *</label>
                                        </div>
                                </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                        </div>
                                    </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>

                <?php foreach ($getinventory as $inc): ?>
                    <div class="modal fade" id="viewModal<?= $inc['id'] ?>" tabindex="-1" aria-labelledby="viewModalLabel<?= $inc['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="viewModalLabel<?= $inc['id'] ?>"><?= htmlspecialchars($inc['name']) ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                    <div class="col-md-6">
                                <img src="../Views/img/<?= htmlspecialchars($inc['img']) ?>" 
                                    class="img-fluid rounded" 
                                    alt="<?= htmlspecialchars($inc['name']) ?>">
                                </div>
                                <div class="col-md-6">
                                    <p><strong>QR Code:</strong> <?= htmlspecialchars($inc['qr_code']) ?></p>
                                    <p><strong>Description:</strong> <?= htmlspecialchars($inc['desc']) ?></p>
                                    <p><strong>Price:</strong> ₱<?= number_format($inc['price'], 2) ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
                                <?php endforeach; ?>

<?php include '../Views/nav/footer.php'; ?>