// เพิ่มในไฟล์ JavaScript ของคุณ
function toggleIcons() {
    const iconContainer = document.querySelector('.icon');
    iconContainer.classList.toggle('active');
}

// เพื่อให้มั่นใจว่า JavaScript ทำงานหลัง DOM โหลดเสร็จ
document.addEventListener('DOMContentLoaded', function() {
    // เพิ่มฟังก์ชันให้ .bar ถ้ายังไม่มี
    const barElement = document.querySelector('.bar');
    if (barElement) {
        barElement.onclick = toggleIcons;
    }
});