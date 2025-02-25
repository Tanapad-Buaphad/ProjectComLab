function myFunction(x) {
  x.classList.toggle("change");
  document.querySelector('.menu').classList.toggle('active');
}

// Close menu when clicking outside
document.addEventListener('click', function(event) {
  const menu = document.querySelector('.menu');
  const menuBar = document.querySelector('.menu-bar');
  
  if (!menu.contains(event.target) && !menuBar.contains(event.target)) {
      menu.classList.remove('active');
      menuBar.classList.remove('change');
  }
});