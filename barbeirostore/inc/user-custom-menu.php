<?php

// Adicionar novo menu

function casadobarbeiro_custom_menu($menu_links) {
  $menu_links = array_slice($menu_links, 0, 5, true)
  + ['certificados' => 'Certificados']
  + array_slice($menu_links, 5, NULL, true);

  // Remove um item
  // unset($menu_links['downloads']);
  return $menu_links;
}
add_filter('woocommerce_account_menu_items', 'casadobarbeiro_custom_menu');

function casadobarbeiro_add_endpoint() {
  add_rewrite_endpoint('certificados', EP_PAGES);
}
add_action('init', 'casadobarbeiro_add_endpoint');

function casadobarbeiro_certificados() {
  echo "<h2>Certificados</h2>";
  echo "<p>Esses são os seus certificados</p>";
}
add_action('woocommerce_account_certificados_endpoint', 'casadobarbeiro_certificados');
?>