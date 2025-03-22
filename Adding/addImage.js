// ประกาศตัวแปรสำหรับอ้างอิง element
const modal = document.getElementById('addModal');
const closeButton = document.getElementById('closeButton');
const fileInput = document.getElementById('fileInput');
const imagePreviewLabel = document.getElementById('imagePreview');
const imagePreviewImg = imagePreviewLabel.querySelector('img');

// ฟังก์ชันเปิดและปิด popup
function openModal() {
  modal.style.display = 'flex';
}
function closeModal() {
  modal.style.display = 'none';
}

// เปิด popup เมื่อคลิกปุ่ม "เพิ่มรายการ"
document.querySelector('.box.add-new').addEventListener('click', openModal);

// ปุ่มปิด popup
closeButton.addEventListener('click', closeModal);

// เมื่อคลิกนอก popup ให้ปิด popup
window.addEventListener('click', function(event) {
  if (event.target === modal) {
    closeModal();
  }
});

// เพิ่ม event listener สำหรับ file input ที่อยู่นอก window click event
// เพิ่ม debug log เพื่อตรวจสอบ
fileInput.addEventListener('change', (e) => {
  const file = e.target.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = function(ev) {
      console.log('Image Data URL:', ev.target.result);  // ควรเห็น Data URL ที่อ่านได้
      imagePreviewImg.src = ev.target.result;
    };
    reader.readAsDataURL(file);
  }
});

