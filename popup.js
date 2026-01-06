function showPopup(){
    document.getElementById('delete-popup').style.display = "block";
}

function closePopup(){
    document.getElementById('delete-popup').style.display = "none";
}

function showQR_popup(parkQR){
    document.getElementById('popup-img').src = parkQR;
    document.getElementById('QR-popup').style.display = "block";
}

function closeQR_popup(){
    document.getElementById('QR-popup').style.display = "none";
}