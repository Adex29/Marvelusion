var play = document.querySelector('.play');
var detail = document.querySelector('.detail');
var movie = detail.querySelector('.movie');
var close = document.querySelector('.close');

document.querySelectorAll('.movies .movie').forEach(function(item) {
  item.addEventListener('click', function() {
    movie.innerHTML = this.innerHTML;
    movie.appendChild(play);

    var poster = this.querySelector('.poster');
    poster.classList.add('active');

    var detailPoster = detail.querySelector('.poster');
    detailPoster.style.top = poster.offsetTop + 'px';
    detailPoster.style.left = poster.offsetLeft + 'px';
    detailPoster.style.width = poster.offsetWidth + 'px';
    detailPoster.style.height = poster.offsetHeight + 'px';
    detailPoster.dataset.top = poster.offsetTop;
    detailPoster.dataset.left = poster.offsetLeft;
    detailPoster.dataset.width = poster.offsetWidth;
    detailPoster.dataset.height = poster.offsetHeight;

    detail.style.display = 'block';

    setTimeout(function() {
      detail.classList.add('ready');
      setTimeout(function() {
        detailPoster.style.top = '-10%';
        detailPoster.style.left = '-6%';
        detailPoster.style.width = '266px';
        detailPoster.style.height = '400px';
      }, 100);
    }, 10);
  });
});

function exit() {
  var p = document.querySelector('.detail .poster');
  p.style.top = p.dataset.top + 'px';
  p.style.left = p.dataset.left + 'px';
  p.style.width = p.dataset.width + 'px';
  p.style.height = p.dataset.height + 'px';

  setTimeout(function() {
    detail.classList.remove('ready');
    setTimeout(function() {
      detail.style.display = 'none';
      var poster = document.querySelector('.poster.active');
      if (poster) {
        poster.classList.remove('active');
      }
    }, 500);
  }, 0);
}

close.addEventListener('click', exit);
document.body.addEventListener('click', function(e) {
  var p = e.target.closest('.app');
  if (p) {
    return false;
  } else {
    exit();
  }
});

setTimeout(function() {
  document.querySelectorAll('.movie')[0].click();
}, 300);

setTimeout(exit(), 1700);