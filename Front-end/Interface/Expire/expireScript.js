document.addEventListener('DOMContentLoaded', function() {
    const tbody = document.querySelector('table tbody');
    const today = new Date();

    // ✅ ดึงข้อมูลจาก `fetchItems.php`
    fetch('../List/fetchItems.php')
        .then(res => res.json())
        .then(data => {
            console.log("Data received:", data); // ✅ Debug ดูข้อมูลที่ได้จาก fetchItems.php

            if (!data || !Array.isArray(data) || data.length === 0) {
                console.warn("ไม่มีข้อมูลรายการหมดอายุ");
                tbody.innerHTML = `<tr><td colspan="4" style="text-align:center;">ไม่มีรายการอาหาร</td></tr>`;
                return;
            }

            // ✅ เรียงตามวันหมดอายุ
            data.sort((a, b) => new Date(a.expiry_date) - new Date(b.expiry_date));

            tbody.innerHTML = ""; // ล้างข้อมูลก่อนแสดง

            data.forEach(item => {
                const tr = document.createElement('tr');

                // ✅ รูปภาพ
                const tdImage = document.createElement('td');
                const img = document.createElement('img');
                img.src = `/ProjectComLab-main/${item.image_path}`;
                img.alt = item.item_name;
                img.style.width = "50px"; // ปรับขนาดรูปภาพ
                tdImage.appendChild(img);
                tr.appendChild(tdImage);

                // ✅ ชื่อ
                const tdName = document.createElement('td');
                tdName.textContent = item.item_name;
                tr.appendChild(tdName);

                // ✅ ประเภทอาหาร
                const tdType = document.createElement('td');
                tdType.textContent = item.type || 'ไม่ระบุ';
                tr.appendChild(tdType);

                // ✅ คำนวณวันหมดอายุ
                const tdExpiry = document.createElement('td');
                const expiryDate = new Date(item.expiry_date);
                const diffDays = Math.ceil((expiryDate - today) / (1000 * 60 * 60 * 24));

                if (diffDays <= 0) {
                    tdExpiry.textContent = 'หมดอายุแล้ว';
                    tdExpiry.classList.add('expired');
                } else {
                    tdExpiry.textContent = `${diffDays} วัน`;
                    if (diffDays <= 3) tdExpiry.classList.add('orange');
                    else if (diffDays <= 7) tdExpiry.classList.add('yellow');
                    else tdExpiry.classList.add('green');
                }
                tr.appendChild(tdExpiry);

                tbody.appendChild(tr);
            });
        })
        .catch(error => {
            console.error("เกิดข้อผิดพลาดในการดึงข้อมูล:", error);
        });
});
