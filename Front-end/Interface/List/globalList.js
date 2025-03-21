document.addEventListener('DOMContentLoaded', function() {
    // ฟังก์ชันสำหรับเพิ่มรายการอาหารใหม่ผ่าน AJAX
    function addFoodItem(newItem) {
        const formData = new FormData();
        formData.append('name', newItem.name);
        formData.append('type', newItem.type);
        formData.append('expiryDate', newItem.expiryDate);
        formData.append('image', newItem.image);
        formData.append('date', newItem.date);

        fetch('addItem.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // รีเฟรชรายการหลังจากเพิ่มสำเร็จ
                renderList();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // ฟังก์ชันสำหรับดึงรายการอาหารของผู้ใช้ผ่าน AJAX
    function renderList() {
        fetch('fetchItems.php')
            .then(response => response.json())
            .then(items => {
                // สมมุติว่าในหน้า list มี container ที่มี id "list-container"
                const listContainer = document.getElementById('list-container');
                listContainer.innerHTML = '';
                const today = new Date();

                // เรียงลำดับรายการถ้าไม่ได้เรียงในฝั่ง server แล้ว (ใน fetchItems.php เราใช้ ORDER BY expiryDate ASC แล้ว)
                items.forEach(function(item) {
                    const box = document.createElement('div');
                    box.classList.add('box');

                    const itemExpiry = new Date(item.expiryDate);
                    const diffDays = Math.ceil((itemExpiry - today) / (1000 * 60 * 60 * 24));

                    box.innerHTML = `
                        <img src="${item.image}" alt="${item.name}">
                        <h3>${item.name}</h3>
                        <p>${item.type}</p>
                        <p>${diffDays <= 0 ? 'หมดอายุแล้ว' : diffDays + ' วัน'}</p>
                    `;
                    listContainer.appendChild(box);
                });
            })
            .catch(error => console.error('Error:', error));
    }

    // ตัวอย่าง event listener สำหรับปุ่ม "บันทึก" ใน popup
    const saveButton = document.getElementById('saveButton');
    if (saveButton) {
        saveButton.addEventListener('click', function(e) {
            e.preventDefault();
            const name = document.getElementById('nameInput').value.trim();
            const dateInput = document.getElementById('dateInput').value;
            const expiryDate = document.getElementById('expiryDateInput').value;
            const imageElem = document.getElementById('imagePreview');
            const imageSrc = imageElem ? imageElem.querySelector('img').src : '';

            if (!name || !expiryDate) {
                alert('กรุณากรอกข้อมูลให้ครบถ้วน');
                return;
            }

            // กำหนดหมวดหมู่ (type) จาก attribute ของ container list (เช่น data-category)
            const listContainer = document.getElementById('list-container');
            let category = 'default';
            if (listContainer) {
                category = listContainer.getAttribute('data-category') || 'default';
            }

            const newItem = {
                name: name,
                type: category,
                expiryDate: expiryDate,
                image: imageSrc,
                date: dateInput || new Date().toISOString().split('T')[0]
            };

            addFoodItem(newItem);
            // ปิด popup ตามที่คุณต้องการ (อาจมีโค้ดใน addClose.js)
            const modal = document.getElementById('addModal');
            if (modal) {
                modal.style.display = 'none';
            }
        });
    }

    // เรียกแสดงรายการอาหารเมื่อโหลดหน้า
    renderList();

    // Expose ฟังก์ชัน addFoodItem หากต้องการเรียกจากส่วนอื่น
    window.addFoodItem = addFoodItem;
});
