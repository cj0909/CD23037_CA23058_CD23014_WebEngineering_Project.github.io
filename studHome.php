<?php
$title = "Home";
include 'studLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'snippetFromBootstrapModal.css';
    include 'studHome.css'; 
    
    ?>
</style>
        <main>
            <p id="Home">Home</p>
            <p>Announcement Board <img src="imageLib/board.png" width="20px"></p>
            <hr>
            <p class="today">Today, <?php echo date("d F Y")?></p>
            <ul class="announcementGrp">
                <li><a data-bs-toggle="modal" data-bs-target="#Modal1">Roadblock on the road from the library to the Faculty of Computing</a></li>
            </ul>
            <!-- first modal -->
            <div class="modal fade" id="Modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Roadblock on the road from the library to the Faculty of Computing</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>A temporary roadblock has been set up on the route from the Library to the Faculty of Computing. Commuters and students are advised to take alternative paths or allow extra travel time while the obstruction is in place. Please exercise caution and follow posted signs.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>