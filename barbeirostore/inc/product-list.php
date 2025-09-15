<?php
function format_products($products, $img_size = 'medium') {
  $products_final = [];
  foreach($products as $product) {
    $img_data = wp_get_attachment_image_src($product->get_image_id(), $img_size);
    
    // Imagem padrão se o produto não tiver imagem
    $img_url = is_array($img_data) ? $img_data[0] : get_template_directory_uri() . '/assets/images/default-product.jpg';

    $products_final[] = [
      'name' => $product->get_name(),
      'price' => $product->get_price_html(),
      'link' => $product->get_permalink(),
      'img' => $img_url,
    ];
  }
  return $products_final;
}

function casadobarbeiro_product_list($products) { ?>
  <ul class="products-list">
    <?php foreach($products as $product) { ?>
      <li class="product-item">
        <a href="<?= esc_url($product['link']); ?>">
          <div class="product-info">
            <img src="<?= esc_url($product['img']); ?>" alt="<?= esc_attr($product['name']); ?>">
            <h2><?= esc_html($product['name']); ?> - <span><?= $product['price']; ?></span></h2>
          </div>
          <div class="product-overlay">
            <span class="btn-link">Ver Mais</span>
          </div>
        </a>
      </li>
    <?php } ?>
  </ul>
<?php 
}
?>
