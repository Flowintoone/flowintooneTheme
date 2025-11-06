<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

  <header id="header" class="header text-center">
    <div class="nav_menu_container">
      <?php the_custom_logo(); ?>
      <button >
        <img id="menu_open"  alt="menu_open" width="25px" src="https://www.flowintoone.it/wp-content/uploads/2025/07/apps-fill.png">
      </button>
      <div class="nav_menu" id="nav_menu">
        <?php
          wp_nav_menu(array(
            'theme_location' => 'primary',
            'container' => false,
            'menu_class' => 'nav',
            'items_wrap' => '<ul class="%2$s">%3$s</ul>',
          ));
        ?>
          <button class="menu_close bg-base-creame  " style=" border-radius: 100%;" >
            <img  id="menu_close" class="menu_close_img" alt="menu_close" width="32px" src="https://www.flowintoone.it/wp-content/uploads/2025/07/close-circle-fill-1.png">
          </button>
      </div>
    </div>
  </header>
