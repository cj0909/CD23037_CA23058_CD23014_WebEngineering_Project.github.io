<?php
$title = "Booking List";
$current_page = basename($_SERVER['PHP_SELF']);
include 'studLayout.php';
?>

<style>
    <?php include 'snippetFromBootstrapModal.css';
    include 'stud.css'; 
    ?>
    #filter {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">Booking Parking Space</p>
            <div style="margin-bottom: 20px;">
                <a href="bookingFilter.php" class="tabButton">Filter</a>
                <a href="bookingList.php" class="tabButton 
                    <?php 
                        if ($current_page == 'bookingList.php') {
                            echo 'btn-active';
                        }
                    ?>">List
                </a>
            </div>
            </form>
        </main>
    </div>
</body>
</html>