<?php
$title = "Edit Profile";
include 'studLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'snippetFromBootstrapModal.css';
    include 'stud.css'; 
    ?>
    #Profile {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <?php
            include 'editForm.php';
            ?>
        </main>
    </div>
</body>
</html>