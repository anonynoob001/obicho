$(document).ready(function () {
  // $(window).scrollTop(0);

  window.sr = ScrollReveal();

  // HEADER
  // sr.reveal('.home-header>*', {
  //   duration: 2000,
  //   origin: 'top',
  //   distance: '150px',
  //   delay: 200
  // });

  // HOME APRESENTATION
  
  // HOW TO PLAY
  sr.reveal('.container-how-play>.header-how-play>h1', {
    duration: 1100,
    origin: 'top',
    distance: '100px',
    delay: 150,
  });

  sr.reveal('.container-how-play>.header-how-play>h2', {
    duration: 1100,
    origin: 'bottom',
    distance: '100px',
    delay: 150,
  });

  sr.reveal('.container-how-play>.content-how-play', {
    duration: 1100,
    origin: 'bottom',
    distance: '100px',
    delay: 200,
  });
  
});
