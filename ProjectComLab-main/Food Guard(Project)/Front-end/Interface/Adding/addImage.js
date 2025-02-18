// Get references to the modal and close button elements
const modal = document.getElementById('addModal');
const closeButton = document.getElementById('closeButton');

// Function to open the modal
function openModal() {
  modal.style.display = 'flex';
}

// Function to close the modal
function closeModal() {
  modal.style.display = 'none';
}

// Event listener for the "Add Item" button
document.querySelector('.box.add-new').addEventListener('click', openModal);

// Event listener for the close button
closeButton.addEventListener('click', closeModal);

// Event listener for clicking outside the modal
window.addEventListener('click', function(event) {
  if (event.target === modal) {
    closeModal();
  }
});