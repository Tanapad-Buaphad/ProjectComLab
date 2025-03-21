document.addEventListener('DOMContentLoaded', function() {
    // กำหนดหมวดหมู่ที่คุณใช้เก็บข้อมูลใน localStorage
    const categories = ['green', 'dairy', 'meat', 'frozen', 'drinks', 'etc'];
    let allItems = [];
    
    // ดึงข้อมูลจาก localStorage สำหรับแต่ละหมวดหมู่
    categories.forEach(function(cat) {
        // key สำหรับหมวดหมู่นี้
        const key = 'foodItems_' + cat;
        const items = JSON.parse(localStorage.getItem(key)) || [];
        // ถ้ายังไม่มี property type ให้เพิ่มเข้าไป
        items.forEach(function(item) {
            if (!item.type) {
                item.type = cat;
            }
        });
        allItems = allItems.concat(items);
    });
  
    // เรียงลำดับรายการตามวันหมดอายุ (จากใกล้ที่สุดไปไกลที่สุด)
    allItems.sort(function(a, b) {
        return new Date(a.expiryDate) - new Date(b.expiryDate);
    });
  
    // ดึง reference ไปที่ <tbody> ของตารางใน expireIndex.html
    const tbody = document.querySelector('table tbody');
    const today = new Date();
  
    // ล้างข้อมูลใน tbody ก่อนแสดงรายการใหม่
    tbody.innerHTML = '';
  
    // วนลูปแต่ละรายการและสร้างแถวในตาราง
    allItems.forEach(function(item) {
        const tr = document.createElement('tr');
  
        // คอลัมน์ รูปภาพ
        const tdImage = document.createElement('td');
        const img = document.createElement('img');
        img.src = item.image;
        img.alt = item.name;
        tdImage.appendChild(img);
        tr.appendChild(tdImage);
  
        // คอลัมน์ ชื่ออาหาร
        const tdName = document.createElement('td');
        tdName.textContent = item.name;
        tr.appendChild(tdName);
  
        // คอลัมน์ ประเภทอาหาร
        const tdType = document.createElement('td');
        tdType.textContent = item.type;
        tr.appendChild(tdType);
  
        // คอลัมน์ "หมดอายุในอีก"
        const tdExpiry = document.createElement('td');
        const expiryDate = new Date(item.expiryDate);
        const diffTime = expiryDate - today;
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
  
        if (diffDays <= 0) {
            tdExpiry.textContent = 'หมดอายุแล้ว';
            tdExpiry.classList.add('expired'); // CSS กำหนดสีแดงสำหรับรายการหมดอายุแล้ว
        } else {
            tdExpiry.textContent = diffDays + ' วัน';
            if (diffDays <= 3) {
                tdExpiry.classList.add('orange');
            } else if (diffDays <= 7) {
                tdExpiry.classList.add('yellow');
            } else {
                tdExpiry.classList.add('green');
            }
        }
        tr.appendChild(tdExpiry);
  
        tbody.appendChild(tr);
    });
});
