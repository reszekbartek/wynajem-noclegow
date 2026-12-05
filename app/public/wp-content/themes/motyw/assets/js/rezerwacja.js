document.addEventListener('DOMContentLoaded', () => {
  const cart = document.querySelector('#mphb-reservation-cart');
  if (!cart) return;

  const details = cart.querySelector('.mphb-reservation-details');
  const title = document.createElement('h2');
  title.className = 'motyw-cart-summary-title';
  title.textContent = 'Twoja rezerwacja';
  cart.prepend(title);

  const stay = document.createElement('p');
  stay.className = 'motyw-cart-stay';
  const checkIn = cart.querySelector('[name="mphb_check_in_date"]')?.value;
  const checkOut = cart.querySelector('[name="mphb_check_out_date"]')?.value;
  if (checkIn && checkOut) {
    stay.textContent = `Termin: ${checkIn} – ${checkOut}`;
    details.prepend(stay);
  }

  const choice = document.createElement('p');
  choice.className = 'motyw-cart-choice';
  choice.setAttribute('aria-live', 'polite');
  details.querySelector('.mphb-cart-message')?.after(choice);

  const params = new URLSearchParams(location.search);
  const adults = Number(params.get('mphb_adults') || 0);
  const children = Number(params.get('mphb_children') || 0);
  const guests = Number(params.get('mphb_guests') || 0) || adults + children;
  if (guests > 0) {
    const guestLine = document.createElement('p');
    guestLine.className = 'motyw-cart-guests';
    guestLine.textContent = `Goście: ${guests}`;
    if (stay.isConnected) stay.after(guestLine);
    else details.prepend(guestLine);
  }

  document.querySelectorAll('h1').forEach(heading => {
    const headings = { 'Search Results': 'Wyniki wyszukiwania', 'Search Availability': 'Sprawdź dostępność' };
    if (headings[heading.textContent.trim()]) heading.textContent = headings[heading.textContent.trim()];
  });

  const confirm = cart.querySelector('.mphb-confirm-reservation');
  if (confirm) confirm.textContent = 'Przejdź do danych rezerwacji';
  const empty = cart.querySelector('.mphb-empty-cart-message');
  if (empty) empty.textContent = 'Wybierz obiekt z listy poniżej.';

  function refresh() {
    const selectedRooms = [];
    document.querySelectorAll('.mphb-reserve-room-section').forEach(section => {
      const id = section.dataset.roomTypeId;
      const quantity = cart.querySelector(`[name="mphb_rooms_details[${id}]"]`)?.value;
      const selected = Boolean(quantity);
      const button = section.querySelector('.mphb-book-button');
      if (button) button.textContent = selected ? 'Zaktualizuj wybór' : 'Dodaj do rezerwacji';
      if (!selected) return;
      selectedRooms.push(`${quantity} × ${section.dataset.roomTypeTitle}`);
    });
    choice.textContent = selectedRooms.length
      ? `Wybrano: ${selectedRooms.join(', ')}${checkIn && checkOut ? ` na okres od ${checkIn} do ${checkOut}` : ''}.`
      : '';
  }

  // MotoPress zatrzymuje propagację kliknięcia; obserwujemy pola koszyka,
  // które wtyczka aktualizuje po dodaniu lub usunięciu pokoju.
  new MutationObserver(refresh).observe(cart, { childList: true });
  refresh();
});
