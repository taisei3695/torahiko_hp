<?php 
// ******************************
// ****** Contact Form7設定 *****
// ******************************

// Contact Form 7で自動挿入されるPタグ、brタグを削除
add_filter('wpcf7_autop_or_not', '__return_false');

// コンタクトフォーム内でのURLをhome_urlで使えるようにする
add_shortcode( 'home_url', 'cf7_home_url_shortcode' );

// === contact-form.js 読み込み ===
function my_enqueue_cf7_redirect_script() {
  if ( is_page('contact') ) { // contactページのみ
    wp_enqueue_script(
      'cf7-redirect',
      get_template_directory_uri() . '/assets/js/contact-form.js',
      ['jquery'],
      filemtime(get_template_directory() . '/assets/js/contact-form.js'),
      true
    );

    // WordPressのURLをJSへ渡す
    wp_localize_script('cf7-redirect', 'siteData', [
      'homeUrl' => home_url(),
    ]);
  }
}
add_action('wp_enqueue_scripts', 'my_enqueue_cf7_redirect_script');


// フォーム内プラポリのURLを整える
add_filter('wpcf7_form_elements', 'my_cf7_replace_site_url_with_token');
function my_cf7_replace_site_url_with_token( $form ) {
  $home = esc_url( home_url() );
  return str_replace( '%%SITE_HOME_URL%%', $home, $form );
}



// ===============================================
// # 各バリデーション一覧（フォームname属性に合わせて修正済み）
// ===============================================


// 【 貴社名（必須）】
add_filter('wpcf7_validate_text*', 'validate_your_company_required', 20, 2);
function validate_your_company_required($result, $tag)
{
  if ($tag->name === 'your-company') {
    $value = isset($_POST['your-company']) ? trim($_POST['your-company']) : '';
    if ($value === '') {
      $result->invalidate($tag, '貴社名を入力してください');
    }
  }
  return $result;
}


// 【 ご担当者様お名前（必須）】
add_filter('wpcf7_validate_text*', 'validate_your_name_required', 20, 2);
function validate_your_name_required($result, $tag)
{
  if ($tag->name === 'your-name') {
    $value = isset($_POST['your-name']) ? trim($_POST['your-name']) : '';

    // 全角漢字・ひらがな・カタカナのみ許可（姓・名まとめて入力の想定）
    if ($value === '' || !preg_match('/^[\p{Han}\p{Hiragana}\p{Katakana}\s　]+$/u', $value)) {
      $result->invalidate($tag, 'お名前を正しく入力してください（全角でご入力ください）');
    }
  }
  return $result;
}


// 【 メールアドレス（必須）】
add_filter('wpcf7_validate_email*', 'validate_your_email', 20, 2);
function validate_your_email($result, $tag)
{
  if ($tag->name === 'your-email') {
    $value = isset($_POST['your-email']) ? trim($_POST['your-email']) : '';

    if ($value === '' || !filter_var($value, FILTER_VALIDATE_EMAIL)) {
      $result->invalidate($tag, 'メールアドレスを正しく入力してください');
    }
  }
  return $result;
}


// 【 電話番号（必須）】
add_filter('wpcf7_validate_tel*', 'validate_your_tel', 20, 2);
function validate_your_tel($result, $tag)
{
  if ($tag->name === 'your-tel') {
    $value = isset($_POST['your-tel']) ? preg_replace('/-+/', '', trim($_POST['your-tel'])) : '';

    if ($value === '' || !preg_match('/^\d{10,11}$/', $value)) {
      $result->invalidate($tag, 'お電話番号を半角数字で入力してください（ハイフンなし）');
    }
  }
  return $result;
}


// 【 お問い合わせ内容（任意）】
add_filter('wpcf7_validate_textarea', 'validate_message_optional', 20, 2);
function validate_message_optional($result, $tag)
{
  if ($tag->name === 'message') {
    $value = isset($_POST['message']) ? trim($_POST['message']) : '';

    // 空欄はOK、ただし文字数上限などを付けたい場合はここで調整可
    if (mb_strlen($value) > 1000) {
      $result->invalidate($tag, 'お問い合わせ内容は1000文字以内で入力してください');
    }
  }
  return $result;
}

