const userItems = document.querySelectorAll('.user-list-item');

userItems.forEach(item => {
  const usernameSpan = item.querySelector('.user-username');
  item.addEventListener('mouseenter', () => {
    if (usernameSpan) usernameSpan.style.display = 'inline'; 
  });
  item.addEventListener('mouseleave', () => {
    if (usernameSpan) usernameSpan.style.display = 'none'; 
  });
});
