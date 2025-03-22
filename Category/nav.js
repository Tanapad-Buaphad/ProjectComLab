function toggleMenu(x) {
    x.classList.toggle("change");
    document.querySelector('.menu').classList.toggle('active');
}

// ปิดเมนูเมื่อคลิกที่ลิงก์เมนู
document.querySelectorAll('.menu a').forEach(link => {
    link.addEventListener('click', function() {
        document.querySelector('.menu').classList.remove('active');
        document.querySelector('.menu-bar').classList.remove('change');
    });
});

// ปิดเมนูเมื่อคลิกนอกเมนู
document.addEventListener('click', function(event) {
    const menu = document.querySelector('.menu');
    const menuBar = document.querySelector('.menu-bar');
    
    if (menu.classList.contains('active') && 
        !menu.contains(event.target) && 
        !menuBar.contains(event.target)) {
        menu.classList.remove('active');
        menuBar.classList.remove('change');
    }
});