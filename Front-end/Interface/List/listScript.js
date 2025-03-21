document.addEventListener('DOMContentLoaded', () => {
  const listContainer = document.getElementById('list-container');
  const addModal = document.getElementById('addModal');
  const closeButton = document.getElementById('closeButton');
  const fileInput = document.getElementById('fileInput');
  const imagePreviewLabel = document.getElementById('imagePreview');
  const imagePreviewImg = imagePreviewLabel.querySelector('img');
  const saveButton = document.getElementById('saveButton');
  const clearButton = document.getElementById('clearButton');
  const nameInput = document.getElementById('nameInput');
  const expiryDateInput = document.getElementById('expiryDateInput');
  const dateInput = document.getElementById('dateInput'); // optional

  let currentEditItem = null;

  // ✅ เปิด Modal
  function openModal(item = null) {
    addModal.style.display = 'flex';
    currentEditItem = item;

    if (item) {
      nameInput.value = item.item_name || "";
      expiryDateInput.value = item.expiry_date || "";
      imagePreviewImg.src = "../List/" + (item.image_path || "default.png");
      dateInput.value = item.date || "";
    } else {
      nameInput.value = "";
      expiryDateInput.value = "";
      imagePreviewImg.src = "../Picture/plus.png";
      dateInput.value = "";
    }
  }

  function closeModal() {
    addModal.style.display = 'none';
    nameInput.value = "";
    expiryDateInput.value = "";
    imagePreviewImg.src = "../Picture/plus.png";
    fileInput.value = "";
    dateInput.value = "";
    currentEditItem = null;
  }

  // ✅ อัปเดตรูปภาพเมื่อเลือกไฟล์
  fileInput.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = (ev) => {
        imagePreviewImg.src = ev.target.result;
      };
      reader.readAsDataURL(file);
    }
  });

  // ✅ ปิด Modal
  closeButton.addEventListener('click', closeModal);
  window.addEventListener('click', (e) => {
    if (e.target === addModal) closeModal();
  });

  // ✅ บันทึกรายการ (เพิ่มหรือแก้ไข)
  function saveItem() {
    const name = nameInput.value.trim();
    const expiry = expiryDateInput.value;
    const date = dateInput.value || new Date().toISOString().split('T')[0];
    const imageBase64 = imagePreviewImg.src.startsWith('data:image') ? imagePreviewImg.src : null;

    if (!name || !expiry) {
      alert("กรุณากรอกชื่อและวันหมดอายุ");
      return;
    }

    const listType = listContainer.getAttribute('data-category') || 'default';

    const formData = new FormData();
    formData.append('item_name', name);
    formData.append('expiry_date', expiry);
    formData.append('date', date);
    formData.append('list_type', listType); // ✅ ส่งประเภทของ list ไปด้วย
    if (imageBase64) formData.append('image_base64', imageBase64);

    if (currentEditItem && currentEditItem.id) {
      formData.append('item_id', currentEditItem.id); // ใช้สำหรับแก้ไข
    }

    fetch('../List/addItem.php', {
      method: 'POST',
      body: formData
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          renderList();
          closeModal();
        } else {
          alert(data.error || "เกิดข้อผิดพลาด");
        }
      });
  }

  // ✅ ลบรายการ
  function deleteItem() {
    if (!currentEditItem || !currentEditItem.id) {
      closeModal();
      return;
    }

    if (!confirm("คุณต้องการลบรายการนี้ใช่ไหม?")) return;

    fetch('../List/deleteItem.php', {
      method: 'POST',
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `item_id=${currentEditItem.id}`
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          renderList();
          closeModal();
        } else {
          alert(data.error || "ลบไม่สำเร็จ");
        }
      });
  }

  // ✅ โหลดรายการทั้งหมด
  function renderList() {
    listContainer.innerHTML = "";
  
    const listType = listContainer.getAttribute('data-category') || 'default';
  
    fetch(`../List/fetchItems.php?list_type=${encodeURIComponent(listType)}`)
      .then(res => res.json())
      .then(data => {
        if (!data || !Array.isArray(data)) return;

        data.forEach(item => {
          const box = document.createElement('div');
          box.classList.add('box');

          const today = new Date();
          const expiry = new Date(item.expiry_date);
          const diffDays = Math.ceil((expiry - today) / (1000 * 60 * 60 * 24));
          const status = diffDays <= 0 ? "หมดอายุแล้ว" : `หมดอายุใน ${diffDays} วัน`;

          const imageSrc = item.image_path ? `/ProjectComLab-main/${item.image_path}` : '../Picture/plus.png';



          box.innerHTML = `
            <img src="${imageSrc}" alt="${item.item_name}">
            <h3>${item.item_name}</h3>
            <p>${status}</p>
          `;

          box.addEventListener('click', () => openModal(item));
          listContainer.appendChild(box);
        });

        // ✅ ปุ่มเพิ่ม
        const addBoxLink = document.createElement('a');
        addBoxLink.href = "#";
        addBoxLink.innerHTML = `
          <div class="box add-new">
            <img src="../Picture/plus.png" alt="เพิ่มรูปภาพ" class="plus-icon">
            <h3>เพิ่มรายการ</h3>
          </div>
        `;
        addBoxLink.addEventListener('click', (e) => {
          e.preventDefault();
          openModal(); // เพิ่มใหม่
        });

        listContainer.appendChild(addBoxLink);
      });
  }

  // ✅ Event
  saveButton.addEventListener('click', saveItem);
  clearButton.addEventListener('click', deleteItem);

  // ✅ เริ่มโหลด
  renderList();
});
