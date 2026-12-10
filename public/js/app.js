document.addEventListener('DOMContentLoaded', () => {
  const departamento = document.querySelector('#departamento');
  const ciudad = document.querySelector('#ciudad');
  const geoMessage = document.querySelector('#geo-message');

  if (departamento && ciudad) {
    const cargarCiudades = async () => {
      const departamentoId = departamento.options[departamento.selectedIndex]?.dataset.id;
      if (!departamentoId) {
        ciudad.innerHTML = '<option value="">Primero selecciona un departamento</option>';
        ciudad.disabled = true;
        return;
      }

      ciudad.disabled = true;
      ciudad.innerHTML = '<option value="">Cargando ciudades...</option>';
      if (geoMessage) geoMessage.textContent = 'Consultando ciudades disponibles...';

      try {
        const respuesta = await fetch(`/api/v1/departamentos/${departamentoId}/ciudades`);
        const payload = await respuesta.json();

        if (!respuesta.ok) throw new Error(payload.mensaje || 'No fue posible cargar las ciudades');

        const ciudades = payload.data || [];
        ciudad.innerHTML = '<option value="">Selecciona una ciudad</option>';
        ciudades.forEach((item) => {
          const nombre = item.name || item.nombre || '';
          if (nombre) ciudad.add(new Option(nombre, nombre));
        });
        ciudad.disabled = false;
        if (geoMessage) geoMessage.textContent = `${ciudades.length} ciudades disponibles.`;
      } catch (error) {
        ciudad.innerHTML = '<option value="">No fue posible cargar ciudades</option>';
        ciudad.disabled = false;
        if (geoMessage) geoMessage.textContent = 'Escribe la ciudad manualmente si el servicio no responde.';
      }
    };

    departamento.addEventListener('change', cargarCiudades);
  }

  const orderForm = document.querySelector('#order-form');
  if (orderForm) {
    const toggles = [...orderForm.querySelectorAll('.product-toggle')];
    const submitButton = orderForm.querySelector('#order-submit');
    const selectionCount = document.querySelector('#order-selection-count');
    const productsCount = document.querySelector('#order-products-count');
    const unitsCount = document.querySelector('#order-units-count');
    const total = document.querySelector('#order-total');

    const formatCurrency = (value) => new Intl.NumberFormat('es-CO', {
      style: 'currency',
      currency: 'COP',
      maximumFractionDigits: 0
    }).format(value);

    const updateOrder = () => {
      let selectedProducts = 0;
      let units = 0;
      let amount = 0;

      toggles.forEach((toggle) => {
        const quantity = document.querySelector(`#${toggle.dataset.target}`);
        const hiddenProduct = quantity?.nextElementSibling;
        const selected = toggle.checked;

        if (quantity) {
          quantity.disabled = !selected;
          if (hiddenProduct) hiddenProduct.disabled = !selected;
        }
        toggle.closest('.order-product')?.classList.toggle('selected', selected);

        if (selected && quantity) {
          const max = Number(quantity.max || 0);
          let cantidad = Number(quantity.value || 0);
          cantidad = Math.min(Math.max(cantidad, 1), max);
          quantity.value = cantidad;
          selectedProducts += 1;
          units += cantidad;
          amount += Number(quantity.dataset.price || 0) * cantidad;
        }
      });

      if (selectionCount) selectionCount.textContent = `${selectedProducts} seleccionado${selectedProducts === 1 ? '' : 's'}`;
      if (productsCount) productsCount.textContent = String(selectedProducts);
      if (unitsCount) unitsCount.textContent = String(units);
      if (total) total.textContent = formatCurrency(amount);
      if (submitButton) submitButton.disabled = selectedProducts === 0;
    };

    toggles.forEach((toggle) => toggle.addEventListener('change', updateOrder));
    orderForm.querySelectorAll('.quantity').forEach((quantity) => {
      quantity.addEventListener('input', updateOrder);
    });
    updateOrder();
  }
});
