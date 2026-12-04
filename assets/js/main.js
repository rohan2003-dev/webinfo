// clients-section marquee
function initClientsMarquee() {
  const row = document.getElementById('clientsRow1');
  if (!row) return;

  const clients = [
    { name: 'Client 1',  logo: '/assets/image/clients/1.webp',  url: 'https://webinfotech.net.in/' },
    { name: 'Client 2',  logo: '/assets/image/clients/2.webp',  url: 'https://webinfotech.net.in/' },
    { name: 'Client 3',  logo: '/assets/image/clients/3.webp',  url: 'https://webinfotech.net.in/' },
    { name: 'Client 4',  logo: '/assets/image/clients/4.webp',  url: 'https://webinfotech.net.in/' },
    { name: 'Client 5',  logo: '/assets/image/clients/5.webp',  url: 'https://webinfotech.net.in/' },
    { name: 'Client 6',  logo: '/assets/image/clients/6.webp',  url: 'https://webinfotech.net.in/' },
    { name: 'Client 7',  logo: '/assets/image/clients/7.webp',  url: 'https://www.hotelheigavns.com/' },
    { name: 'Client 8',  logo: '/assets/image/clients/8.webp',  url: 'https://webinfotech.net.in/' },
    { name: 'Client 11', logo: '/assets/image/clients/11.webp', url: 'https://webinfotech.net.in/' },
    { name: 'Client 12', logo: '/assets/image/clients/12.webp', url: 'https://webinfotech.net.in/' },
    { name: 'Client 13', logo: '/assets/image/clients/13.webp', url: 'https://webinfotech.net.in/' },
    { name: 'Client 14', logo: '/assets/image/clients/14.webp', url: 'https://webinfotech.net.in/' },
    { name: 'Client 15', logo: '/assets/image/clients/15.webp', url: 'https://webinfotech.net.in/' },
    { name: 'Client 16', logo: '/assets/image/clients/16.webp', url: 'https://cabbijli.com/' },
    { name: 'Client 17', logo: '/assets/image/clients/17.webp', url: 'https://webinfotech.net.in/' },
    { name: 'Client 18', logo: '/assets/image/clients/18.webp', url: 'https://webinfotech.net.in/' },
    { name: 'Client 20', logo: '/assets/image/clients/20.webp', url: 'https://www.npsis.in/' },
  ];

  const html = clients.map(c =>
    `<a href="${c.url}" target="_blank" rel="noopener noreferrer" class="client-logo">
      <img src="${c.logo}" alt="${c.name}" loading="lazy" width="24" height="24">
    </a>`
  ).join('');

  // 3x duplicate so the infinite scroll never shows a gap
  row.innerHTML = html + html + html;
}

if (document.readyState === 'complete') {
  initClientsMarquee();
} else {
  window.addEventListener('load', initClientsMarquee, { once: true });
}




