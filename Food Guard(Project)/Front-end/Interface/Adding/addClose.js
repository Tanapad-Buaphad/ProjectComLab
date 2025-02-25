document.addEventListener('DOMContentLoaded', function () {
    var closeButton = document.getElementById('closeButton');
    if (closeButton) {
        closeButton.addEventListener('click', function () {
            // เช็คว่า document.referrer ไม่ใช่ค่าว่างเปล่า
            if (document.referrer) {
                window.location.href = document.referrer; // รีไดเร็กไปยังหน้าก่อนหน้านี้
            } else {
                window.location.href = '../List/list-GreenIndex.html'; // รีไดเร็กไปยังหน้า default ถ้าไม่มี referrer
            }
        });
    }
});