document.getElementById('addForm').addEventListener('submit', function (e) {
    e.preventDefault();
  
    const formData = new FormData(this);
  
    fetch('addItem.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('เพิ่มข้อมูลสำเร็จ!');
        window.location.href = "../List/list-GreenIndex.php";
      } else {
        alert(data.message || 'เกิดข้อผิดพลาด');
      }
    })
    .catch(err => {
      console.error(err);
      alert('เกิดข้อผิดพลาด');
    });
  });
  