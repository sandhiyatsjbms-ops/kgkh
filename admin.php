<?php include("db.php");

$res = $conn->query("SELECT * FROM bookings");

while($r=$res->fetch_assoc()){
    echo "
    Hotel: {$r['hotel_id']} |
    Adults: {$r['adults']} |
    Children: {$r['children']} |
    Rooms: {$r['rooms']} <br>
    ";
}
?>