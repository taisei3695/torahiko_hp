<?php
//============================
//# フロントページFV画像 リピートフィールド（PC + SP 画像）
//============================
add_action('add_meta_boxes', function () {
  global $post;

  if (!isset($post) || $post->post_type !== 'page') return;

  // このページが現在のフロントページとして設定されているかチェック
  if ((int) get_option('page_on_front') !== (int) $post->ID) return;

  add_meta_box(
    'custom_image_repeater',
    'FV画像リピーター（PC/SP対応）',
    'render_custom_image_repeater',
    'page',
    'normal',
    'default'
  );
});

function render_custom_image_repeater($post)
{
  $image_pairs = get_post_meta($post->ID, 'custom_image_pairs', true);
  $image_pairs = is_array($image_pairs) ? $image_pairs : [];
  wp_nonce_field('custom_image_repeater_nonce', 'custom_image_repeater_nonce_field');

  echo '<div id="custom-repeater" class="acf-repeater">';
  echo '<div class="acf-repeater__blocks">';

  if (!empty($image_pairs)) {
    foreach ($image_pairs as $pair) {
      $pc_id = isset($pair['pc']) ? intval($pair['pc']) : '';
      $sp_id = isset($pair['sp']) ? intval($pair['sp']) : '';
      $pc_url = $pc_id ? wp_get_attachment_image_url($pc_id, 'thumbnail') : '';
      $sp_url = $sp_id ? wp_get_attachment_image_url($sp_id, 'thumbnail') : '';
  ?>
      <div class="faq-block acf-repeater__block" style="margin-bottom: 1.5em; border: 1px solid #ccc; padding: 10px;">
        <div class="acf-fields ">
          <div class="acf-field acf-field-image">
            <label>PC画像</label>
            <div class="acf-image-uploader">
              <div class="image-preview"><?php if ($pc_url): ?><img src="<?php echo esc_url($pc_url); ?>" style="max-width:100px;"><?php endif; ?></div>
              <button class="button select-image">画像を選択</button>
              <button class="button remove-image">削除</button>
              <input type="hidden" name="custom_image_pc[]" value="<?php echo esc_attr($pc_id); ?>">
            </div>
          </div>
          <div class="acf-field acf-field-image">
            <label>SP画像</label>
            <div class="acf-image-uploader">
              <div class="image-preview"><?php if ($sp_url): ?><img src="<?php echo esc_url($sp_url); ?>" style="max-width:100px;"><?php endif; ?></div>
              <button class="button select-image">画像を選択</button>
              <button class="button remove-image">削除</button>
              <input type="hidden" name="custom_image_sp[]" value="<?php echo esc_attr($sp_id); ?>">
            </div>
          </div>
        </div>
        <button class="button remove-block">このブロックを削除</button>
      </div>
    <?php
    }
  } else {
    ?>
    <div class="acf-repeater__block" style="margin-bottom: 1.5em; border: 1px solid #ccc; padding: 10px;">
      <div class="acf-fields">
        <div class="acf-field acf-field-image">
          <label>PC画像</label>
          <div class="acf-image-uploader">
            <div class="image-preview"></div>
            <button class="button select-image">画像を選択</button>
            <button class="button remove-image">削除</button>
            <input type="hidden" name="custom_image_pc[]" value="">
          </div>
        </div>
        <div class="acf-field acf-field-image">
          <label>SP画像</label>
          <div class="acf-image-uploader">
            <div class="image-preview"></div>
            <button class="button select-image">画像を選択</button>
            <button class="button remove-image">削除</button>
            <input type="hidden" name="custom_image_sp[]" value="">
          </div>
        </div>
      </div>
      <button class="button remove-block">このブロックを削除</button>
    </div>
    <?php
  }
  echo '</div>'; // .acf-repeater__blocks
  echo '<button class="button add-block">ブロックを追加</button>';
  echo '</div>'; // #custom-repeater
}

add_action('save_post_page', function ($post_id) {
  if (
    !isset($_POST['custom_image_repeater_nonce_field']) ||
    !wp_verify_nonce($_POST['custom_image_repeater_nonce_field'], 'custom_image_repeater_nonce')
  ) {
    return;
  }

  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
  if (!current_user_can('edit_post', $post_id)) return;

  $pcs = isset($_POST['custom_image_pc']) ? array_map('intval', $_POST['custom_image_pc']) : [];
  $sps = isset($_POST['custom_image_sp']) ? array_map('intval', $_POST['custom_image_sp']) : [];

  $pairs = [];
  foreach ($pcs as $i => $pc_id) {
    $pairs[] = [
      'pc' => $pc_id,
      'sp' => isset($sps[$i]) ? $sps[$i] : ''
    ];
  }

  update_post_meta($post_id, 'custom_image_pairs', $pairs);
});

add_action('admin_enqueue_scripts', function ($hook) {
  if ($hook === 'post.php' || $hook === 'post-new.php') {
    wp_enqueue_media();
    wp_add_inline_script(
      'jquery',
      <<<EOD
jQuery(function ($) {
  function initUploader(\$context) {
    \$context.find('.select-image').off('click').on('click', function (e) {
      e.preventDefault();
      const frame = wp.media({ title: '画像を選択', multiple: false, library: { type: 'image' } });
      const \$uploader = $(this).closest('.acf-image-uploader');
      const \$preview = \$uploader.find('.image-preview');
      const \$input = \$uploader.find('input[type="hidden"]');

      frame.on('select', function () {
        const attachment = frame.state().get('selection').first().toJSON();
        \$preview.html('<img src="' + attachment.url + '" style="max-width:100px;">');
        \$input.val(attachment.id);
      });

      frame.open();
    });

    \$context.find('.remove-image').off('click').on('click', function () {
      const \$uploader = $(this).closest('.acf-image-uploader');
      \$uploader.find('.image-preview').empty();
      \$uploader.find('input[type="hidden"]').val('');
    });
  }

  $('#custom-repeater').on('click', '.add-block', function (e) {
    e.preventDefault();
    const \$first = $('#custom-repeater .acf-repeater__block').first().clone();
    \$first.find('input[type="hidden"]').val('');
    \$first.find('.image-preview').empty();
    $('#custom-repeater .acf-repeater__blocks').append(\$first);
    initUploader(\$first);
  });

  $('#custom-repeater').on('click', '.remove-block', function (e) {
    e.preventDefault();
    $(this).closest('.acf-repeater__block').remove();
  });

  initUploader($('#custom-repeater'));
});
EOD
    );
  }
});


// ===============================================================
//  product_category を自動列挙して表示順・ON/OFF を指定できる UI
//  対象：TOP（front-page） & product-guide
// ===============================================================

// 対象スラッグ
function pcs_target_pages2() {
    return ['product-guide'];
}

// メタボックス追加
add_action('add_meta_boxes', function () {
    global $post;
    if (!$post) return;

    $front_id = get_option('page_on_front');
    $is_target_slug = in_array($post->post_name, pcs_target_pages2(), true);

    if ((int)$post->ID === (int)$front_id || $is_target_slug) {
        add_meta_box(
            'pcs_sortable_list',
            '商品カテゴリの表示順・表示設定',
            'render_pcs_sortable_list',
            'page',
            'normal',
            'default'
        );
    }
});

// メタボックス UI
function render_pcs_sortable_list($post)
{
    // 保存済みデータを読む
    $saved = get_post_meta($post->ID, 'pcs_sort', true);
    $saved = is_array($saved) ? $saved : [];

    // 商品カテゴリ一覧取得
    $terms = get_terms([
        'taxonomy' => 'product_category',
        'hide_empty' => false,
    ]);

    // 保存順に並べ替え
    usort($terms, function ($a, $b) use ($saved) {
        $orderA = array_search($a->slug, array_column($saved, 'slug'));
        $orderB = array_search($b->slug, array_column($saved, 'slug'));

        $orderA = $orderA !== false ? $orderA : 9999;
        $orderB = $orderB !== false ? $orderB : 9999;

        return $orderA - $orderB;
    });

    wp_nonce_field('pcs_sort_nonce', 'pcs_sort_nonce_field');

    echo '<div id="pcs-sortable" class="acf-repeater">';
    echo '<ul class="acf-repeater__blocks" style="list-style:none; margin:0; padding:0;">';

    foreach ($terms as $term) {
        // 保存済みならチェック状態を復元
        $row = null;
        foreach ($saved as $s) {
            if ($s['slug'] === $term->slug) {
                $row = $s;
                break;
            }
        }
        $enabled = $row ? !empty($row['enabled']) : false; // デフォルト OFF

        ?>
        <li class="acf-repeater__block" 
            style="display:flex; align-items:center; border:1px solid #ddd; padding:10px; margin-bottom:5px; background:#fff;">
            
            <div class="acf-row-handle" style="cursor:grab; margin-right:10px;">
                <span class="acf-icon -dots"></span>
            </div>

            <strong style="flex:1;"><?php echo esc_html($term->name); ?></strong>

            <label style="margin-left:20px;">
                <input type="checkbox" 
                       name="pcs_enabled[<?php echo esc_attr($term->slug); ?>]" 
                       value="1"
                       <?php checked($enabled); ?>>
                表示
            </label>

            <input type="hidden" name="pcs_order[]" value="<?php echo esc_attr($term->slug); ?>">
        </li>
        <?php
    }

    echo '</ul>';
    echo '</div>';
}

// 保存処理
add_action('save_post_page', function ($post_id) {
    if (!isset($_POST['pcs_sort_nonce_field']) ||
        !wp_verify_nonce($_POST['pcs_sort_nonce_field'], 'pcs_sort_nonce')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $order = $_POST['pcs_order'] ?? []; // 並び順
    $enabled_list = $_POST['pcs_enabled'] ?? [];

    $save = [];

    foreach ($order as $slug) {
        if (!$slug) continue;

        $save[] = [
            'slug' => sanitize_text_field($slug),
            'enabled' => isset($enabled_list[$slug]) ? 1 : 0,
        ];
    }

    update_post_meta($post_id, 'pcs_sort', $save);
});

// 並び替え JS
add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook !== 'post.php' && $hook !== 'post-new.php') return;

    wp_enqueue_script('jquery-ui-sortable');

    wp_add_inline_script('jquery-ui-sortable', <<<EOD
jQuery(function ($) {
    $('#pcs-sortable .acf-repeater__blocks').sortable({
        handle: '.acf-row-handle',
        items: '> .acf-repeater__block',
        update: function () {
            // 並び順変更時に hidden input の順番を正しく並び替え
            $('#pcs-sortable .acf-repeater__block').each(function(){
                const slug = $(this).find('input[type="hidden"]').val();
                $(this).find('input[type="hidden"]').remove();
                $(this).append('<input type="hidden" name="pcs_order[]" value="'+slug+'">');
            });
        }
    });
});
EOD
    );
});
