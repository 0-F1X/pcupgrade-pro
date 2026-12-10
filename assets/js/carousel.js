document.querySelectorAll('.pc-carousel').forEach(function (carousel) {
  var section = carousel.closest('section');
  var prev = section.querySelector('.pc-prev');
  var next = section.querySelector('.pc-next');

  function step() {
    var item = carousel.querySelector('.pc-carousel-item');
    return item ? item.getBoundingClientRect().width + 24 : 300;
  }

  function update() {
    prev.disabled = carousel.scrollLeft <= 1;
    next.disabled = carousel.scrollLeft >= carousel.scrollWidth - carousel.clientWidth - 1;
  }

  prev.addEventListener('click', function () { carousel.scrollBy({ left: -step(), behavior: 'smooth' }); });
  next.addEventListener('click', function () { carousel.scrollBy({ left: step(), behavior: 'smooth' }); });
  carousel.addEventListener('scroll', update, { passive: true });
  window.addEventListener('resize', update);
  update();
});
