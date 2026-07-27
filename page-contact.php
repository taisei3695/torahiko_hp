<?php
/**
 * お問い合わせ
 * Template Name: Contact Form Template
 */
?>

<?php get_header(); ?>

<?php get_template_part('components/Breadcrumbs'); ?>

<main class="main">
    <section class="contact">
      <div class="contact__inner">
        <?php 
        get_template_part('components/Heading', null, [
            'tag'   => 'h1',  
            'type'  => 'h1',
            'text'  => get_the_title(),
            'class' => 'contact__heading',
        ]); 
        ?>
        <div class="contact__body">
          <!-- フォーム -->
          <?php
          $slug = get_post_field( 'post_name', get_post() );

          if ( $slug === 'contact-company' ) {
              // 法人向けフォーム
              echo do_shortcode('[contact-form-7 id="c7abb47" title="法人向けコンタクトフォーム"]');
          } else {
              // 個人向けフォーム
              echo do_shortcode('[contact-form-7 id="d94b421" title="個人向けコンタクトフォーム"]');
          }
          ?>
        </div>
      </div>
    </section>



</main>

<?php get_footer();?>