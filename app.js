document.addEventListener('DOMContentLoaded', () => {
  // 1. Image size validation (max 3 MB)
  document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', () => {
      const file = input.files && input.files[0];
      if (file && file.size > 3 * 1024 * 1024) {
        alert('Please choose an image smaller than or equal to 3 MB.');
        input.value = '';
      }
    });
  });

  // 2. Show/Hide Secret Question box on report.php
  const itemTypeSelect = document.getElementById('itemTypeSelect');
  const ownershipBox = document.getElementById('ownershipBox');

  if (itemTypeSelect && ownershipBox) {
    const toggleOwnershipBox = () => {
      ownershipBox.style.display = itemTypeSelect.value === 'found' ? 'block' : 'none';
    };
    toggleOwnershipBox();
    itemTypeSelect.addEventListener('change', toggleOwnershipBox);
  }
});
