document.addEventListener('DOMContentLoaded', function () {
    var closeButton = document.getElementById('closeButton');
    var addModal = document.getElementById('addModal');
    if (closeButton && addModal) {
        closeButton.addEventListener('click', function (e) {
            e.preventDefault(); // ป้องกันการรีไดเร็ก
            addModal.style.display = 'none'; // ปิด popup
        });
    }
});
