<?php
$title = "Home";
include 'studLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'snippetFromBootstrapModal.css';
    include 'stud.css'; 
    ?>
    #Home {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">Home</p>
            <p>Announcement Board <img src="imageLib/board.png" width="20px"></p>
            <hr>
            <p class="bold">Today, <?php echo date("d F Y")?></p>
            <ul class="announcementGrp">
                <li><a data-bs-toggle="modal" data-bs-target="#Modal1">Roadblock on the road from the library to the Faculty of Computing</a></li>
                <li><a data-bs-toggle="modal" data-bs-target="#Modal2">Latest List of Students with Parking Violations</a></li>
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

            <!-- second modal -->
            <div class="modal fade" id="Modal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Latest List of Students with Parking Violations</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <table>
                            <tr>
                                <th>Student ID</th>
                                <th>Violation</th>
                                <th>Demerit Point</th>
                            </tr>
                            <tr>
                                <td>CA23058</td>
                                <td>Accident caused</td>
                                <td>20</td>
                            </tr>
                            <tr>
                                <td>CA23072</td>
                                <td>Not comply in campus traffic regulations</td>
                                <td>15</td>
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </div>
            </div>
            <br>
            <p class="bold">Others</p>
            <ul class="announcementGrp">
                <li><a data-bs-toggle="modal" data-bs-target="#Modal3">Parking Sticker Requirement</a></li>
            </ul>
            <!-- third modal -->
            <div class="modal fade" id="Modal3" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Parking Sticker Requirement</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>All students and staff are reminded that a valid parking sticker is mandatory for campus parking. Vehicles without a sticker will not be permitted to park in any FK parking areas. Please ensure your sticker is displayed clearly on your windshield at all times.</p>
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