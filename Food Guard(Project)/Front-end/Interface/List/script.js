// Assuming we're using local storage for simplicity
const items = JSON.parse(localStorage.getItem('items')) || [];

// Function to add an item
function addItem() {
  // Get values from the form
  const name = document.getElementById('nameInput').value;
  const date = document.getElementById('dateInput').value;
  const expiryDate = document.getElementById('expiryDateInput').value;

  // Create a new item object
  const newItem = { name, date, expiryDate };

  // Add the item to the array
  items.push(newItem);

  // Save the updated array to local storage
  localStorage.setItem('items', JSON.stringify(items));

  // Render the list
  renderList();

  // Clear the form
  document.getElementById('nameInput').value = '';
  document.getElementById('dateInput').value = '';
  document.getElementById('expiryDateInput').value = '';

  // Close the modal
  document.getElementById('addModal').style.display = 'none';
}

// Function to render the list
function renderList() {
  const listContainer = document.querySelector('.list');
  listContainer.innerHTML = ''; // Clear the list

  items.forEach(item => {
    // Create a new list item element
    const listItem = document.createElement('div');
    listItem.classList.add('list-item');
    // ... add HTML for the item, including name, date, etc.
    listContainer.appendChild(listItem);
  });
}

// Event listener for the save button
document.getElementById('saveButton').addEventListener('click', addItem);

// Initial render
renderList();