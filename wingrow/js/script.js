
  if (window.innerWidth >= 768) {
    // 768px以上の場合（PC向けの記述）
    luxy.init();
  } else {
    // 767px以下の場合
    // 何もしない（スマートフォンおよびタブレット向けの記述はスキップされる）
  }
  

// ナビゲーションが430px越したら上にスライドアウト＆ちょっと上にスクロールしたら戻ってくる
var prevScrollpos = window.pageYOffset;
window.onscroll = function() {
  var currentScrollpos = window.pageYOffset;
  if (prevScrollpos > currentScrollpos || currentScrollpos < 400) {
    document.querySelector(".top_nav").style.top = "0";
  } else {
    document.querySelector(".top_nav").style.top = "-50%";
  }
  prevScrollpos = currentScrollpos;
}

// バーガー機能
$(function(){
  $("#openbtn").on("click", function(){
    $(".open_br").toggleClass("open");
    $(".top_navs").toggleClass("slidein");
    $("body").toggleClass("no_scroll");
    $("html").toggleClass("no_scroll");
    // $(".back-color").toggleClass("back-color-open");
  });
});


// 要素が画面下部に来たら.show付与tero
$(window).scroll(function() {
  $('.no1in1 span,.no2in2 span,.up_tempo,.left_tempo,.right_tempo,.work_text,.content_img,.second_text_anime1,.second_text_anime2,.second_text_anime3,.second_text_anime4,.anim-typewriter p,.outline_content-img,.left_tempoUp,.up_tempo_sp,.left_tempo_sp,.right_tempo_sp').each(function() {
    var top_of_element = $(this).offset().top;
    var bottom_of_window = $(window).scrollTop() + $(window).height();
    if (bottom_of_window > top_of_element) {
      $(this).addClass('show');
    }
  });
});

// ローディングアニメーション
setTimeout(function() {
  $(".top_nav_title").addClass("close");
  $(".looding--anime").addClass("close");
  $("body").addClass("close");
  $(".lodding--top").fadeOut(1900);
}, 2500);


// ページが読み込まれたらアニメーション開始
window.addEventListener('load', function() {
  var noinSpans = document.querySelectorAll('.noin span');
  for (var i = 0; i < noinSpans.length; i++) {
    var span = noinSpans[i];
    span.style.animationDelay = (1 + i * 0.06) + 's';
  }
});



