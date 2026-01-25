document.addEventListener('DOMContentLoaded', () => {
  const select = document.querySelector('select[name="wilaya_id"]');
  if (!select) return;
  const delivery = document.getElementById('delivery-price');
  const total = document.getElementById('total-price');
  const basePrice = parseFloat(document.body.dataset.basePrice || 0);

  function updatePrice() {
    const price = parseFloat(select.options[select.selectedIndex].dataset.price || 0);
    if (delivery && total) {
      delivery.textContent = price.toFixed(2);
      total.textContent = (basePrice + price).toFixed(2);
    }
  }

  select.addEventListener('change', updatePrice);
  updatePrice();
});
