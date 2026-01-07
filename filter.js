function filterAvailability() {
    var dropdown = document.getElementById("availFilter");
    var filterValue = dropdown.value;
    
    var table = document.getElementById("table-id");
    var tr = table.getElementsByTagName("tr");

    for (var i = 1; i < tr.length; i++) {
        var td = tr[i].getElementsByTagName("td")[2];
        
        if (td) {
            var cellText = td.textContent || td.innerText;
            
            if (filterValue === "all") {
                tr[i].style.display = "";
            } else if (cellText.trim() === filterValue) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}