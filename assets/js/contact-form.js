document.addEventListener("wpcf7mailsent", function () {
  // 送信完了時にthanksページへリダイレクト
  window.location.href = siteData.homeUrl + "/thanks";
});
