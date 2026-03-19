<?php include '../Views/nav/header.php'; ?>

<h2>Attire Reservation Form</h2>
<form action="process_reservation.php" method="POST" enctype="multipart/form-data">
    <label>Item Name:</label>
    <input type="text" name="item_name" required><br><br>

    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Address:</label>
    <textarea name="address" required></textarea><br><br>

    <label>Contact No:</label>
    <input type="text" name="contact_no" required><br><br>

    <label>Amount Paid:</label>
    <input type="number" name="amount_paid" step="0.01" required><br><br>

    <label>Balance:</label>
    <input type="number" name="balance" step="0.01" required><br><br>

    <label>Pickup Date:</label>
    <input type="date" name="pickup_date" required><br><br>

    <label>Return Date:</label>
    <input type="date" name="return_date" required><br><br>

    <label>Adjustment:</label>
    <input type="number" name="adjustment" step="0.01" value="0"><br><br>

    <label>Upload Image:</label>
    <input type="file" name="img" accept="image/*"><br><br>

    <label>Status:</label>
    <select name="status">
        <option value="Select">Select</option>
        <option value="Reserved">Reserved</option>
        <option value="Rented">Rented</option>
        <option value="Returned">Returned</option>
    </select><br><br>

    <button type="submit" name="submit">Reserve</button>
</form>
</body>
</html>

<?php include '../Views/nav/footer.php'; ?>