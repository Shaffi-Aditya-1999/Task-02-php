<?php
include 'connection.php';

if(isset($_GET['id'])){
    
    $id = $_GET['id'];

    $sql = "DELETE FROM student WHERE EID = $id";

    if($conn->query($sql)){
        echo "
            <script>
                alert('Row with ID $id has been deleted Successfully');
                window.location.href='index.php'; // redirect back
            </script>
        ";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>
