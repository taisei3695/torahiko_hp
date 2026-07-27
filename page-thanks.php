<?php
/**
 *  お問い合わせ完了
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
        <div class="contact__body contact__body--wide">
          
        <p class="contact__message">
          テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。
        </p>

          <?php get_template_part('components/GradationButton', null, [
          'text' => 'TOPに戻る',
          'url'  => '/',
              'class' => 'contact-thanks__button',
          ]); 
          ?>
        </div>
      </div>
    </section>



</main>

<?php get_footer();?>