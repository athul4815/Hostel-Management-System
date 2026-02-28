<?php
session_start();
if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
}
include 'config.php';
include 'header.php';

$student_id = $_SESSION['student_id'];

if(isset($_POST['book'])){
    $room_id = $_POST['room_id'];
    $conn->query("INSERT INTO bookings (student_id, room_id) VALUES ('$student_id', '$room_id')");
    $conn->query("UPDATE rooms SET status='Booked' WHERE id='$room_id'");
    echo "<p class='success'>Room booked successfully!</p>";
}

$rooms = $conn->query("SELECT * FROM rooms WHERE status='Available'");
?>

<h2>Welcome, <?php echo $_SESSION['student_name']; ?></h2>

<div class="card">
    <h3>Available Rooms</h3>
    <form method="post">
        <select name="room_id">
            <?php while($row = $rooms->fetch_assoc()){ ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['room_number']." - ".$row['type']; ?></option>
            <?php } ?>
        </select>
        <input type="submit" name="book" value="Book Room">
    </form>
</div>

<div class="card">
    <h3>Your Bookings</h3>
    <table>
        <tr>
            <th>Room Number</th><th>Type</th><th>Booking Date</th>
        </tr>
        <?php
        $bookings = $conn->query("SELECT b.id, r.room_number, r.type, b.booking_date 
                                  FROM bookings b JOIN rooms r ON b.room_id=r.id 
                                  WHERE b.student_id='$student_id'");
        while($row = $bookings->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $row['room_number']; ?></td>
                <td><?php echo $row['type']; ?></td>
                <td><?php echo $row['booking_date']; ?></td>
            </tr>
        <?php } ?>
    </table>
</div>

<?php include 'footer.php'; ?>
