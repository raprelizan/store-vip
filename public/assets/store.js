document.addEventListener('DOMContentLoaded', () => {
  const select = document.querySelector('select[name="wilaya_id"]');
  if (!select) return;
  const delivery = document.getElementById('delivery-price');
  const total = document.getElementById('total-price');
  const basePrice = parseFloat(document.body.dataset.basePrice || '0') || 0;

  function updatePrice() {
    const price = parseFloat(select.options[select.selectedIndex].dataset.price || '0') || 0;
    if (delivery && total) {
      const safeBase = Number.isFinite(basePrice) ? basePrice : 0;
      const safeDelivery = Number.isFinite(price) ? price : 0;
      delivery.textContent = safeDelivery.toFixed(2);
      total.textContent = (safeBase + safeDelivery).toFixed(2);
    }
  }

  select.addEventListener('change', updatePrice);
  updatePrice();
});
