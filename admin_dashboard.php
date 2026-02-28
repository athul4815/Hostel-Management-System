<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}
include 'config.php';
include 'header.php';

if(isset($_POST['add_room'])){
    $room_number = $_POST['room_number'];
    $type = $_POST['type'];
    $conn->query("INSERT INTO rooms (room_number,type) VALUES ('$room_number','$type')");
}

if(isset($_GET['delete_room'])){
    $id = $_GET['delete_room'];
    $conn->query("DELETE FROM rooms WHERE id='$id'");
}

$rooms = $conn->query("SELECT * FROM rooms");
?>

<h2>Admin Dashboard</h2>

<div class="card">
    <h3>Add Room</h3>
    <form method="post">
        Room Number: <input type="text" name="room_number" required>
        Type: <input type="text" name="type" required>
        <input type="submit" name="add_room" value="Add Room">
    </form>
</div>

<div class="card">
    <h3>Manage Rooms</h3>
    <table>
        <tr>
            <th>ID</th><th>Room Number</th><th>Type</th><th>Status</th><th>Action</th>
        </tr>
        <?php while($row=$rooms->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['room_number']; ?></td>
            <td><?php echo $row['type']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><a href="?delete_room=<?php echo $row['id']; ?>" class="btn-small">Delete</a></td>
        </tr>
        <?php } ?>
    </table>
</div>

<div class="card">
    <h3>All Bookings</h3>
    <table>
        <tr>
            <th>Student Name</th><th>Room Number</th><th>Type</th><th>Booking Date</th>
        </tr>
        <?php
        $bookings = $conn->query("SELECT b.id, s.name, r.room_number, r.type, b.booking_date 
                                  FROM bookings b 
                                  JOIN students s ON b.student_id=s.id 
                                  JOIN rooms r ON b.room_id=r.id");
        while($row = $bookings->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['room_number']; ?></td>
                <td><?php echo $row['type']; ?></td>
                <td><?php echo $row['booking_date']; ?></td>
            </tr>
        <?php } ?>
    </table>
</div>

<?php include 'footer.php'; ?>
