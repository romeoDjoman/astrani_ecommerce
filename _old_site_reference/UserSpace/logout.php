<?PHP 
// SECTION INIT
    SESSION_START();

// USER DECONNECTION
    unset($_SESSION['user_id']);
    unset($_SESSION['nom']);

// REDIRECTION
    header("location:../index.php");
?>