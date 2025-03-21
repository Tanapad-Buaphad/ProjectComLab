document.addEventListener('DOMContentLoaded', () => {
  // ดึง container สำหรับแสดงรายการ และอ่านหมวดหมู่จาก data attribute
  const listContainer = document.getElementById('list-container');
  const category = listContainer.getAttribute('data-category') || 'default';
  const storageKey = "foodItems_" + category;

  // ดึงข้อมูลจาก localStorage สำหรับหมวดหมู่ที่ระบุ
  let items = JSON.parse(localStorage.getItem(storageKey)) || [];

  // อ้างอิงองค์ประกอบของ Popup Modal
  const addModal = document.getElementById('addModal');
  const addItemBox = document.getElementById('addItemBox'); // (ถ้ามีใช้สำหรับเปิด Popup)
  const closeButton = document.getElementById('closeButton');
  const fileInput = document.getElementById('fileInput');
  const imagePreviewLabel = document.getElementById('imagePreview');
  const imagePreviewImg = imagePreviewLabel.querySelector('img');
  const addForm = document.getElementById('addForm');
  const saveButton = document.getElementById('saveButton');
  const clearButton = document.getElementById('clearButton');
  const nameInput = document.getElementById('nameInput');
  const expiryDateInput = document.getElementById('expiryDateInput');
  

  // ตัวแปร global สำหรับโหมดแก้ไข (edit mode)
  let currentEditIndex = -1;

  // ฟังก์ชัน renderList() สำหรับแสดงรายการอาหารในหน้า
  function renderList() {
    // เรียงลำดับรายการตามวันหมดอายุจากใกล้ไปไกล
    items.sort((a, b) => new Date(a.expiryDate) - new Date(b.expiryDate));
    listContainer.innerHTML = ''; // เคลียร์ข้อมูลเก่า
    const today = new Date();

    // วนลูปสร้างรายการอาหาร
    items.forEach((item, index) => {
      const box = document.createElement('div');
      box.classList.add('box');

      const itemExpiry = new Date(item.expiryDate);
      const diffDays = (itemExpiry - today) / (1000 * 60 * 60 * 24);
      // หากวันหมดอายุภายใน 1 วัน เพิ่มคลาส expired (CSS จะแสดงเป็นสีที่แตกต่าง)
      if (diffDays <= 1) {
        box.classList.add('expired');
      }

      box.innerHTML = `
        <img src="${item.image}" alt="${item.name}">
        <h3>${item.name}</h3>
        <p>หมดอายุ: ${item.expiryDate}</p>
      `;

      // เมื่อคลิกที่กล่องรายการ จะเปิด Popup สำหรับแก้ไขรายการ
      box.addEventListener('click', () => {
        currentEditIndex = index;
        openModal();
        nameInput.value = item.name;
        expiryDateInput.value = item.expiryDate;
        imagePreviewImg.src = item.image;
      });

      listContainer.appendChild(box);
    });

    // ต่อท้ายด้วยช่อง "เพิ่มรายการ" ให้อยู่ท้ายสุดเสมอ
    const addBoxLink = document.createElement('a');
    addBoxLink.href = "#";
    addBoxLink.innerHTML = `
      <div class="box add-new">
        <img src="../Picture/plus.png" alt="เพิ่มรูปภาพ" class="plus-icon">
        <h3>เพิ่มรายการ</h3>
      </div>
    `;
    listContainer.appendChild(addBoxLink);

    // Event listener สำหรับปุ่ม "เพิ่มรายการ"
    const addNewButton = listContainer.querySelector('.add-new');
    addNewButton.addEventListener('click', (e) => {
      e.stopPropagation();
      currentEditIndex = -1; // ตั้งค่าโหมดเพิ่มใหม่
      openModal();
      if (addForm) addForm.reset();
      imagePreviewImg.src = "../Picture/plus.png";
    });
  }

  // ฟังก์ชันสำหรับเปิดและปิด Popup
  function openModal() {
    addModal.style.display = 'flex';
  }
  function closeModal() {
    addModal.style.display = 'none';
    if (addForm) addForm.reset();
    imagePreviewImg.src = "../Picture/plus.png";
  }

  // Event listener สำหรับปุ่มปิด Popup
  closeButton.addEventListener('click', (e) => {
    e.preventDefault(); // ป้องกันการนำทาง (หากปุ่มเป็น <a> ที่มี href)
    closeModal();
  });
  
  // ปิด Popup เมื่อคลิกนอกเนื้อหา Popup (ถ้าต้องการ)
  window.addEventListener('click', (e) => {
    if (e.target === addModal) {
      closeModal();
    }
  });

  // เมื่อเลือกไฟล์รูป ให้แสดง preview ภายใน Popup
  fileInput.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(ev) {
        imagePreviewImg.src = ev.target.result;
      };
      reader.readAsDataURL(file);
    }
  });

  // เมื่อกดปุ่ม "บันทึก" ใน Popup
  saveButton.addEventListener('click', (e) => {
    e.preventDefault();
    const foodName = nameInput.value.trim();
    const expiryDate = expiryDateInput.value;
    const imageSrc = imagePreviewImg.src;

    if (!foodName || !expiryDate) {
      alert("กรุณากรอกข้อมูลให้ครบถ้วน");
      return;
    }

    // สร้าง object สำหรับรายการอาหารใหม่
    const newItem = {
      name: foodName,
      expiryDate: expiryDate,
      image: imageSrc
    };

    if (currentEditIndex === -1) {
      // โหมดเพิ่มรายการใหม่
      items.push(newItem);
    } else {
      // โหมดแก้ไขรายการที่มีอยู่
      items[currentEditIndex] = newItem;
    }

    // บันทึกข้อมูลลง localStorage ด้วย key ที่เป็นของหมวดหมู่นี้
    localStorage.setItem(storageKey, JSON.stringify(items));
    renderList();
    closeModal();
  });

  // ปุ่ม "ลบ" ใน Popup: ถ้าอยู่ในโหมดแก้ไข จะลบรายการออกจาก localStorageแล้วปิด Popup
  // ถ้าไม่อยู่ในโหมดแก้ไข จะรีเซ็ตฟอร์ม
  clearButton.addEventListener('click', () => {
    if (currentEditIndex !== -1) {
      items.splice(currentEditIndex, 1);
      localStorage.setItem(storageKey, JSON.stringify(items));
      renderList();
      closeModal();
    } else {
      if (addForm) addForm.reset();
      imagePreviewImg.src = "../Picture/plus.png";
    }
  });

  // เรียกแสดงรายการครั้งแรก
  renderList();
});
