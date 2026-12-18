(function () {
  var path = location.pathname;
  var isHome = /(?:^|\/)(?:index\.html)?$/.test(path);
  var titleClass = isHome ? "opa" : "closed";
  var logoAlt = isHome ? "wingrow" : "wingrowロゴ";

  document.write(
    '<div class="top_nav">' +
      '<div class="top_nav_title ' + titleClass + '">' +
        "<h1>WINGROW</h1>" +
        "<p>COMPANY</p>" +
        "<p>HOMESERVICES</p>" +
      "</div>" +
      '<div class="top_log">' +
        '<a href="index.html"><img src="imag/WIBGROW-logo.png" alt="' + logoAlt + '"></a>' +
      "</div>" +
      '<div class="openbtn" id="openbtn">' +
        '<span class="open_br"></span>' +
        '<span class="open_br"></span>' +
        '<span class="open_br"></span>' +
      "</div>" +
      '<div class="top_navs" id="top_navs">' +
        '<a href="index.html"><p class="sp_br">HOME</p></a>' +
        '<a href="company.html"><p>COMPANY</p></a>' +
        '<a href="business.html"><p>BUSINESS</p></a>' +
        '<a href="recurite.html"><p>RECRUIT</p></a>' +
        '<a href="first_contact.php"><p>CONTACT</p></a>' +
        '<a href="privacypolicy.html"><p>PRIVACYPOLICY</p></a>' +
        '<a href="news.html"><p>NEWS</p></a>' +
      "</div>" +
    "</div>"
  );
})();
