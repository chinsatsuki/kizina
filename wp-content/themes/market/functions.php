<?php

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

function mytheme_setup() {
  // HTML5タグ
  add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption' ) );

  // タイトル
  add_theme_support( 'title-tag' );

  // 画像
  add_theme_support( 'post-thumbnails' );

  // ロゴ
  add_theme_support( 'custom-logo', array(
    'height'      => 60,
    'width'       => 200,
    'flex-width'  => true,
    'flex-height' => true,
  ) );

  // ナビ
  register_nav_menu( 'primary', __( '主导航', 'mytheme' ) );
}
add_action( 'after_setup_theme', 'mytheme_setup' );



if ( ! function_exists( 'mytheme_enqueue_styles' ) ) {
  function mytheme_enqueue_styles() {
    wp_enqueue_style(
      'mytheme-stylesheet',
      get_stylesheet_directory_uri() . '/assets/css/stylesheet.css',
      array(),
      filemtime( get_stylesheet_directory() . '/assets/css/stylesheet.css' )
    );
  }
  add_action( 'wp_enqueue_scripts', 'mytheme_enqueue_styles' );
}


if ( ! function_exists( 'mytheme_enqueue_scripts' ) ) {
  function mytheme_enqueue_scripts() {
    wp_enqueue_script(
      'mytheme-slider',
      get_stylesheet_directory_uri() . '/assets/js/slider.js',
      array(),
      filemtime( get_stylesheet_directory() . '/assets/js/slider.js' ),
      true
    );
  }
  add_action( 'wp_enqueue_scripts', 'mytheme_enqueue_scripts' );
}



// 1.  Craftsman CPT登録
add_action( 'init', 'mytheme_register_craftsman_cpt' );
function mytheme_register_craftsman_cpt() {
    $labels = array(
        'name'          => '職人',
        'singular_name' => '職人',
        'add_new_item'  => '新規職人を追加',
        'edit_item'     => '職人を編集',
        'menu_name'     => '職人一覧',
    );
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'show_in_rest'       => true,
        'has_archive'        => 'craftsmen',
        'rewrite'            => array(
            'slug'       => 'craftsmen',
            'with_front' => false,
        ),
        'supports'           => array(
            'title','editor','thumbnail','excerpt','custom-fields'
        ),
    );
    register_post_type( 'craftsman', $args );
}

// 1.1
add_action( 'admin_enqueue_scripts', function() {
    $screen = get_current_screen();
    if ( $screen && $screen->post_type === 'craftsman' ) {
        wp_enqueue_media();
    }
} );


 /**
 * 2.1 Meta Box
 */
add_action( 'add_meta_boxes', function() {
    // 基本情報
    add_meta_box(
        'craftsman_basic',            // ID
        '作り手基本情報',              //タイトル
        'render_craftsman_basic_meta',
        'craftsman',
        'normal','high'
    );
    // Workplace
    add_meta_box(
        'craftsman_workplace',
        '仕事場設定',
        'render_craftsman_workplace_meta',
        'craftsman',
        'normal','high'
    );
    // Materials
    add_meta_box( 'craftsman_materials', '作り手のこだわり設定',   'render_craftsman_materials_meta', 'craftsman', 'normal','high' );
    // Process
    add_meta_box( 'craftsman_process',   '作り手の顔設定',     'render_craftsman_process_meta',   'craftsman', 'normal','high' );
} );



/**
 * 2.2 “作り手基本情報”Meta Box
 */
function render_craftsman_basic_meta( $post ) {
    wp_nonce_field( 'craftsman_basic_nonce', 'craftsman_basic_nonce' );

    $category = get_post_meta($post->ID,'craftsman_category',true);
    $sub      = get_post_meta($post->ID,'craftsman_sub_title',true);
    $loc      = get_post_meta($post->ID,'craftsman_location',true);
    $img_id   = get_post_meta($post->ID,'craftsman_header_image_id',true);
    $link     = get_post_meta($post->ID,'craftsman_works_link',true);
    $fav      = get_post_meta($post->ID,'craftsman_show_fav',true);
    $img_url  = $img_id ? wp_get_attachment_url($img_id):'';
    $intro    = get_post_meta( $post->ID, 'craftsman_intro',           true );

     // —— タグフィールド
    echo '<h4>タグ（任意）</h4>';
    for ( $i = 1; $i <= 3; $i++ ) {
        $key   = "craftsman_tag_{$i}";
        $value = get_post_meta( $post->ID, $key, true );
        printf(
            '<p><label for="%1$s">タグ %2$d</label><br>
             <input type="text" id="%1$s" name="%1$s" value="%3$s" style="width:100%%"></p>',
            esc_attr( $key ),
            $i,
            esc_attr( $value )
        );
    }

     // Field: 会社／所属
    $company = get_post_meta( $post->ID, 'craftsman_company', true );
    echo '<p><label>会社名／所属</label><br>';
    echo '<input type="text" name="craftsman_company" value="'. esc_attr( $company ) .'" style="width:100%"></p>';

    // Field: 英語
    echo '<p><label>小タイトル</label><br>';
    echo '<input type="text" name="craftsman_sub_title" value="'.esc_attr($sub).'" style="width:100%"></p>';

    // Field: 位置
    echo '<p><label>所在地</label><br>';
    echo '<input type="text" name="craftsman_location" value="'.esc_attr($loc).'" style="width:100%"></p>';

    // Field: ヘッダー
    echo '<p><label>ヘッダー画像</label><br>';
    echo '<img id="header_image_preview" src="'.esc_url($img_url).'" style="max-width:100%;display:block;margin-bottom:8px;">';
    echo '<input type="hidden" name="craftsman_header_image_id" id="craftsman_header_image_id" value="'.esc_attr($img_id).'">';
    echo '<button type="button" class="button" id="header_image_upload_btn">画像を選択／アップロード</button> ';
    echo '<button type="button" class="button" id="header_image_remove_btn">削除</button></p>';

    // Field:リンク
    echo '<p><label>作品リンクURL</label><br>';
    echo '<input type="url" name="craftsman_works_link" value="'.esc_attr($link).'" style="width:100%"></p>';

    // Field:お気に入り
    echo '<p><label><input type="checkbox" name="craftsman_show_fav" value="1" '.checked(1,$fav,false).'>お気に入りを表示</label></p>';

    // Intro
    echo '<p><label for="craftsman_intro">イントロ（craftsman_intro）</label><br>';
    echo '<textarea id="craftsman_intro" name="craftsman_intro" style="width:100%;min-height:80px;">'
         . esc_textarea( $intro ) .
         '</textarea></p>';

    // JS：wp.media
    ?>
    <script>
    jQuery(function($){
      var frame;
      $('#header_image_upload_btn').on('click', function(e){
        e.preventDefault();
        if(frame){ frame.open(); return; }
        frame = wp.media({ title:'ヘッダー画像を選択', button:{text:'選択'}, multiple:false });
        frame.on('select', function(){
          var a = frame.state().get('selection').first().toJSON();
          $('#craftsman_header_image_id').val(a.id);
          $('#header_image_preview').attr('src', a.url);
        });
        frame.open();
      });
      $('#header_image_remove_btn').on('click', function(){
        $('#craftsman_header_image_id').val('');
        $('#header_image_preview').attr('src','');
      });
    });
    </script>
    <?php
}

/**
 * 2.3 “Workplace”Meta Box
 */
function render_craftsman_workplace_meta( $post ) {
    wp_nonce_field( 'craftsman_work_nonce', 'craftsman_work_nonce' );

    $txt    = get_post_meta($post->ID,'workplace_text',true);
    $img_id = get_post_meta($post->ID,'workplace_image_id',true);
    $img_url = $img_id ? wp_get_attachment_url($img_id):'';

    echo '<p><label>仕事場の説明</label><br>';
    echo '<textarea name="workplace_text" style="width:100%;min-height:100px;">'.esc_textarea($txt).'</textarea></p>';

    echo '<p><label>仕事場画像</label><br>';
    echo '<img id="workplace_image_preview" src="'.esc_url($img_url).'" style="max-width:100%;display:block;margin-bottom:8px;">';
    echo '<input type="hidden" name="workplace_image_id" id="workplace_image_id" value="'.esc_attr($img_id).'">';
    echo '<button type="button" class="button" id="workplace_image_upload_btn">画像を選択／アップロード</button> ';
    echo '<button type="button" class="button" id="workplace_image_remove_btn">削除</button></p>';

    ?>
    <script>
    jQuery(function($){
      var frame2;
      $('#workplace_image_upload_btn').on('click', function(e){
        e.preventDefault();
        if(frame2){ frame2.open(); return; }
        frame2 = wp.media({ title:'仕事場画像を選択', button:{text:'選択'}, multiple:false });
        frame2.on('select', function(){
          var a = frame2.state().get('selection').first().toJSON();
          $('#workplace_image_id').val(a.id);
          $('#workplace_image_preview').attr('src', a.url);
        });
        frame2.open();
      });
      $('#workplace_image_remove_btn').on('click', function(){
        $('#workplace_image_id').val('');
        $('#workplace_image_preview').attr('src','');
      });
    });
    </script>
    <?php
}

/**
 * 2.4  Materials Meta Box
 */
function render_craftsman_materials_meta( $post ) {
    wp_nonce_field( 'craftsman_materials_nonce', 'craftsman_materials_nonce' );

    $txt    = get_post_meta( $post->ID, 'materials_text',     true );
    $img_id = get_post_meta( $post->ID, 'materials_image_id', true );
    $img_url= $img_id ? wp_get_attachment_url( $img_id ) : '';

    echo '<p><label>素材のこだわりテキスト</label><br>';
    echo '<textarea name="materials_text" style="width:100%;min-height:100px;">'
         . esc_textarea( $txt ) . '</textarea></p>';

    echo '<p><label>素材画像</label><br>';
    echo '<img id="materials_image_preview" src="' . esc_url( $img_url ) . '" style="max-width:100%;display:block;margin-bottom:8px;">';
    echo '<input type="hidden" name="materials_image_id" id="materials_image_id" value="' . esc_attr( $img_id ) . '">';
    echo '<button type="button" class="button" id="materials_image_upload_btn">画像を選択／アップロード</button> ';
    echo '<button type="button" class="button" id="materials_image_remove_btn">削除</button></p>';

    ?>
    <script>
    jQuery(function($){
      var frameM;
      $('#materials_image_upload_btn').on('click', function(e){
        e.preventDefault();
        if(frameM){ frameM.open(); return; }
        frameM = wp.media({ title:'素材画像を選択', button:{text:'選択'}, multiple:false });
        frameM.on('select', function(){
          var a = frameM.state().get('selection').first().toJSON();
          $('#materials_image_id').val(a.id);
          $('#materials_image_preview').attr('src', a.url);
        });
        frameM.open();
      });
      $('#materials_image_remove_btn').on('click', function(){
        $('#materials_image_id').val('');
        $('#materials_image_preview').attr('src','');
      });
    });
    </script>
    <?php
}

/**
 * 2.4  Process Meta Box
 */
function render_craftsman_process_meta( $post ) {
    wp_nonce_field( 'craftsman_process_nonce', 'craftsman_process_nonce' );

    $txt    = get_post_meta( $post->ID, 'process_text',     true );
    $img_id = get_post_meta( $post->ID, 'process_image_id', true );
    $img_url= $img_id ? wp_get_attachment_url( $img_id ) : '';

    echo '<p><label>手しごとの流儀テキスト</label><br>';
    echo '<textarea name="process_text" style="width:100%;min-height:100px;">'
         . esc_textarea( $txt ) . '</textarea></p>';

    echo '<p><label>流儀画像</label><br>';
    echo '<img id="process_image_preview" src="' . esc_url( $img_url ) . '" style="max-width:100%;display:block;margin-bottom:8px;">';
    echo '<input type="hidden" name="process_image_id" id="process_image_id" value="' . esc_attr( $img_id ) . '">';
    echo '<button type="button" class="button" id="process_image_upload_btn">画像を選択／アップロード</button> ';
    echo '<button type="button" class="button" id="process_image_remove_btn">削除</button></p>';

    ?>
    <script>
    jQuery(function($){
      var frameP;
      $('#process_image_upload_btn').on('click', function(e){
        e.preventDefault();
        if(frameP){ frameP.open(); return; }
        frameP = wp.media({ title:'流儀画像を選択', button:{text:'選択'}, multiple:false });
        frameP.on('select', function(){
          var a = frameP.state().get('selection').first().toJSON();
          $('#process_image_id').val(a.id);
          $('#process_image_preview').attr('src', a.url);
        });
        frameP.open();
      });
      $('#process_image_remove_btn').on('click', function(){
        $('#process_image_id').val('');
        $('#process_image_preview').attr('src','');
      });
    });
    </script>
    <?php
}

/**
 * 3. 保存 Meta Box データ
 */
add_action( 'save_post', function( $post_id ) {


    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( get_post_type( $post_id ) !== 'craftsman' ) {
        return;
    }

    if (
        empty( $_POST['craftsman_basic_nonce'] ) ||
        ! wp_verify_nonce( $_POST['craftsman_basic_nonce'], 'craftsman_basic_nonce' ) ||
        empty( $_POST['craftsman_work_nonce'] ) ||
        ! wp_verify_nonce( $_POST['craftsman_work_nonce'], 'craftsman_work_nonce' ) ||
        empty( $_POST['craftsman_materials_nonce'] ) ||
        ! wp_verify_nonce( $_POST['craftsman_materials_nonce'], 'craftsman_materials_nonce' ) ||
        empty( $_POST['craftsman_process_nonce'] ) ||
        ! wp_verify_nonce( $_POST['craftsman_process_nonce'], 'craftsman_process_nonce' )
    ) {
        return;
    }

    if ( array_key_exists( 'craftsman_intro', $_POST ) ) {
        update_post_meta(
            $post_id,
            'craftsman_intro',
            sanitize_textarea_field( wp_unslash( $_POST['craftsman_intro'] ) )
        );
    }

    // --- 基本情報 ---
    update_post_meta(
        $post_id,
        'craftsman_category',
        sanitize_text_field( wp_unslash( $_POST['craftsman_category'] ?? '' ) )
    );


    update_post_meta(
        $post_id,
        'craftsman_company',
        sanitize_text_field( wp_unslash( $_POST['craftsman_company'] ?? '' ) )
    );
    update_post_meta(
        $post_id,
        'craftsman_sub_title',
        sanitize_text_field( wp_unslash( $_POST['craftsman_sub_title'] ?? '' ) )
    );
    update_post_meta(
        $post_id,
        'craftsman_location',
        sanitize_text_field( wp_unslash( $_POST['craftsman_location'] ?? '' ) )
    );
    update_post_meta(
        $post_id,
        'craftsman_header_image_id',
        intval( wp_unslash( $_POST['craftsman_header_image_id'] ?? 0 ) )
    );
    update_post_meta(
        $post_id,
        'craftsman_works_link',
        esc_url_raw( wp_unslash( $_POST['craftsman_works_link'] ?? '' ) )
    );
    update_post_meta(
        $post_id,
        'craftsman_show_fav',
        isset( $_POST['craftsman_show_fav'] ) ? 1 : 0
    );

    if ( array_key_exists( 'craftsman_intro', $_POST ) ) {
    update_post_meta(
        $post_id,
        'craftsman_intro',
        sanitize_textarea_field( wp_unslash( $_POST['craftsman_intro'] ) )
    );


}

// --- 基本情報: タグ1～3 ----
    for ( $i = 1; $i <= 3; $i++ ) {
        $key   = "craftsman_tag_{$i}";
        $value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
        if ( $value !== '' ) {
            update_post_meta( $post_id, $key, $value );
        } else {
            delete_post_meta( $post_id, $key );
        }
    }

    // --- Workplace ---
    update_post_meta(
        $post_id,
        'workplace_text',
        sanitize_textarea_field( wp_unslash( $_POST['workplace_text'] ?? '' ) )
    );
    update_post_meta(
        $post_id,
        'workplace_image_id',
        intval( wp_unslash( $_POST['workplace_image_id'] ?? 0 ) )
    );

    // --- Materials ---
    update_post_meta(
        $post_id,
        'materials_text',
        sanitize_textarea_field( wp_unslash( $_POST['materials_text'] ?? '' ) )
    );
    update_post_meta(
        $post_id,
        'materials_image_id',
        intval( wp_unslash( $_POST['materials_image_id'] ?? 0 ) )
    );

    // --- Process ---
    update_post_meta(
        $post_id,
        'process_text',
        sanitize_textarea_field( wp_unslash( $_POST['process_text'] ?? '' ) )
    );
    update_post_meta(
        $post_id,
        'process_image_id',
        intval( wp_unslash( $_POST['process_image_id'] ?? 0 ) )
    );
    update_post_meta( $post_id, 'recommend_heading',     sanitize_text_field( wp_unslash( $_POST['recommend_heading'] ?? '' ) ) );
    update_post_meta( $post_id, 'recommend_sub',         sanitize_text_field( wp_unslash( $_POST['recommend_sub']     ?? '' ) ) );
    update_post_meta( $post_id, 'recommend_1_image_id',  intval(           wp_unslash( $_POST['recommend_1_image_id'] ?? 0 ) ) );
    update_post_meta( $post_id, 'recommend_1_name',      sanitize_text_field( wp_unslash( $_POST['recommend_1_name']    ?? '' ) ) );
    update_post_meta( $post_id, 'recommend_1_sub',       sanitize_text_field( wp_unslash( $_POST['recommend_1_sub']     ?? '' ) ) );
    update_post_meta( $post_id, 'recommend_1_price',     sanitize_text_field( wp_unslash( $_POST['recommend_1_price']   ?? '' ) ) );
    update_post_meta( $post_id, 'recommend_2_image_id',  intval(           wp_unslash( $_POST['recommend_2_image_id'] ?? 0 ) ) );
    update_post_meta( $post_id, 'recommend_2_name',      sanitize_text_field( wp_unslash( $_POST['recommend_2_name']    ?? '' ) ) );
    update_post_meta( $post_id, 'recommend_2_sub',       sanitize_text_field( wp_unslash( $_POST['recommend_2_sub']     ?? '' ) ) );
    update_post_meta( $post_id, 'recommend_2_price',     sanitize_text_field( wp_unslash( $_POST['recommend_2_price']   ?? '' ) ) );
    update_post_meta( $post_id, 'recommend_link',        esc_url_raw(         wp_unslash( $_POST['recommend_link']      ?? '' ) ) );
    update_post_meta( $post_id, 'recommend_button',      sanitize_text_field( wp_unslash( $_POST['recommend_button']  ?? '' ) ) );

} );

add_action( 'add_meta_boxes', function(){
    add_meta_box(
        'craftsman_recommend',
        'Recommend 区块設定',
        'render_craftsman_recommend_meta',
        'craftsman',
        'normal',
        'high'
    );
} );

function render_craftsman_recommend_meta( $post ) {
    wp_nonce_field( 'craftsman_recommend_nonce', 'craftsman_recommend_nonce' );


    $heading    = get_post_meta( $post->ID, 'recommend_heading',   true );
    $sub        = get_post_meta( $post->ID, 'recommend_sub',       true );
    $img1_id    = get_post_meta( $post->ID, 'recommend_1_image_id', true );
    $name1      = get_post_meta( $post->ID, 'recommend_1_name',    true );
    $sub1       = get_post_meta( $post->ID, 'recommend_1_sub',     true );
    $price1     = get_post_meta( $post->ID, 'recommend_1_price',   true );
    $img2_id    = get_post_meta( $post->ID, 'recommend_2_image_id', true );
    $name2      = get_post_meta( $post->ID, 'recommend_2_name',    true );
    $sub2       = get_post_meta( $post->ID, 'recommend_2_sub',     true );
    $price2     = get_post_meta( $post->ID, 'recommend_2_price',   true );
    $link       = get_post_meta( $post->ID, 'recommend_link',      true );
    $btn_text   = get_post_meta( $post->ID, 'recommend_button',    true );

    // Heading/Sub
    echo '<p><label>セクション見出し</label><br>';
    echo '<input type="text" name="recommend_heading" value="' . esc_attr( $heading ?: '職人のおすすめ' ) . '" style="width:100%"></p>';

    echo '<p><label>英字小見出し</label><br>';
    echo '<input type="text" name="recommend_sub" value="' . esc_attr( $sub ?: 'RECOMMEND' ) . '" style="width:100%"></p>';

    // 第一
    echo '<hr><p><strong>Recommend 1</strong></p>';
    //画像
    $url1 = $img1_id ? wp_get_attachment_url( $img1_id ) : '';
    echo '<p><label>画像1</label><br>';
    echo '<img id="rec1_img_preview" src="' . esc_url( $url1 ) . '" style="max-width:100%;display:block;margin-bottom:8px;">';
    echo '<input type="hidden" name="recommend_1_image_id" id="recommend_1_image_id" value="' . esc_attr( $img1_id ) . '">';
    echo '<button type="button" class="button" id="recommend_1_image_btn">選択／アップロード</button> ';
    echo '<button type="button" class="button" id="recommend_1_image_rem">削除</button></p>';
    // 名前
    echo '<p><label>名称1</label><br><input type="text" name="recommend_1_name" value="' . esc_attr( $name1 ) . '" style="width:100%"></p>';
    echo '<p><label>英字1</label><br><input type="text" name="recommend_1_sub"  value="' . esc_attr( $sub1 )  . '" style="width:100%"></p>';
    echo '<p><label>価格1</label><br><input type="text" name="recommend_1_price"value="' . esc_attr( $price1). '" style="width:100%"></p>';

    // 第二
    echo '<hr><p><strong>Recommend 2</strong></p>';
    $url2 = $img2_id ? wp_get_attachment_url( $img2_id ) : '';
    echo '<p><label>画像2</label><br>';
    echo '<img id="rec2_img_preview" src="' . esc_url( $url2 ) . '" style="max-width:100%;display:block;margin-bottom:8px;">';
    echo '<input type="hidden" name="recommend_2_image_id" id="recommend_2_image_id" value="' . esc_attr( $img2_id ) . '">';
    echo '<button type="button" class="button" id="recommend_2_image_btn">選択／アップロード</button> ';
    echo '<button type="button" class="button" id="recommend_2_image_rem">削除</button></p>';
    echo '<p><label>名称2</label><br><input type="text" name="recommend_2_name" value="' . esc_attr( $name2 ) . '" style="width:100%"></p>';
    echo '<p><label>英字2</label><br><input type="text" name="recommend_2_sub"  value="' . esc_attr( $sub2 )  . '" style="width:100%"></p>';
    echo '<p><label>価格2</label><br><input type="text" name="recommend_2_price"value="' . esc_attr( $price2). '" style="width:100%"></p>';

    //ボタン
    echo '<hr><p><label>リンクURL</label><br>';
    echo '<input type="url" name="recommend_link" value="' . esc_attr( $link ?: home_url('/market') ) . '" style="width:100%"></p>';
    echo '<p><label>ボタン文字</label><br>';
    echo '<input type="text" name="recommend_button" value="' . esc_attr( $btn_text ?: '作品をもっと探す' ) . '" style="width:100%"></p>';

    // JS
    ?>
    <script>
    jQuery(function($){
      var frame;
      $('#recommend_1_image_btn').on('click', function(e){
        e.preventDefault();
        if(frame){frame.open();return;}
        frame = wp.media({title:'画像1を選択',button:{text:'選択'},multiple:false});
        frame.on('select', function(){
          let a = frame.state().get('selection').first().toJSON();
          $('#recommend_1_image_id').val(a.id);
          $('#rec1_img_preview').attr('src',a.url);
        });
        frame.open();
      });
      $('#recommend_1_image_rem').on('click',function(){
        $('#recommend_1_image_id').val('');
        $('#rec1_img_preview').attr('src','');
      });

      var frame2;
      $('#recommend_2_image_btn').on('click', function(e){
        e.preventDefault();
        if(frame2){frame2.open();return;}
        frame2 = wp.media({title:'画像2を選択',button:{text:'選択'},multiple:false});
        frame2.on('select', function(){
          let a = frame2.state().get('selection').first().toJSON();
          $('#recommend_2_image_id').val(a.id);
          $('#rec2_img_preview').attr('src',a.url);
        });
        frame2.open();
      });
      $('#recommend_2_image_rem').on('click',function(){
        $('#recommend_2_image_id').val('');
        $('#rec2_img_preview').attr('src','');
      });
    });
    </script>
    <?php
}

