function filterAvailability() {
    var dropdown = document.getElementById("availFilter");
    var filterValue = dropdown.value;
    
    // 2. Get the table and rows
    var table = document.getElementById("areaTable");
    var tr = table.getElementsByTagName("tr");

    // 3. Loop through rows (skip index 0 which is the header)
    for (var i = 1; i < tr.length; i++) {
        // Get the Availability cell (3rd column = index 2)
        var td = tr[i].getElementsByTagName("td")[2];
        
        if (td) {
            var cellText = td.textContent || td.innerText;
            
            // 4. Comparison logic
            if (filterValue === "all") {
                tr[i].style.display = ""; // Show all
            } else if (cellText.trim() === filterValue) {
                tr[i].style.display = ""; // Show match
            } else {
                tr[i].style.display = "none"; // Hide others
            }
        }
    }
}