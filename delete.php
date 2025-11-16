<?php 
    $title = "Delete Record";
    require_once './includes/header.php';
    require_once './db/conn.php'; 

    echo '<div class="container mt-5">';

    if (isset($_POST['primary_key']) && !empty($_POST['primary_key'])) {
        
        $id = $_POST['primary_key'];

        $sql = "DELETE FROM client_info WHERE client_id = ?";
        
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            
            if (mysqli_stmt_execute($stmt)) {
                
                if (mysqli_stmt_affected_rows($stmt) > 0) {
                    echo "<h3 class='text-success'>Record with ID: " . htmlspecialchars($id) . " deleted successfully.</h3>";
                } else {
                    echo "<h3 class='text-warning'>No record found with ID: " . htmlspecialchars($id) . ". Nothing deleted.</h3>";
                }
            } else {
                echo "<h3 class='text-danger'>Error deleting record: " . mysqli_stmt_error($stmt) . "</h3>";
            }
            
            mysqli_stmt_close($stmt);
        } else {
            echo "<h3 class='text-danger'>Error preparing statement: " . mysqli_error($conn) . "</h3>";
        }

    } else {
        echo "<h3 class='text-danger'>Error: No Primary Key provided.</h3>";
    }
    
    mysqli_close($conn);
?>

<a href='index.php' class='btn btn-info mt-3'>Back to Main Page</a>

<?php
    echo '</div>';
    require_once './includes/footer.php';
?>