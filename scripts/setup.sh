#!/usr/bin/env bash
set -Eeuo pipefail

WP="wp --path=/var/www/html --allow-root"
cd /var/www/html

if [ ! -f wp-includes/version.php ]; then
  $WP core download --locale=pt_BR --skip-content
fi

until $WP db check >/dev/null 2>&1; do sleep 2; done

if ! $WP core is-installed 2>/dev/null; then
  $WP core install --url="$WP_URL" --title="DoCerrado.com.br" \
    --admin_user="$WP_ADMIN_USER" --admin_password="$WP_ADMIN_PASSWORD" \
    --admin_email="$WP_ADMIN_EMAIL" --skip-email
fi

$WP core update || true
$WP language core install pt_BR --activate || true
$WP option update timezone_string "America/Sao_Paulo"
$WP option update date_format "d/m/Y"
$WP rewrite structure "/%postname%/" --hard

$WP theme install storefront
$WP theme activate docerrado-base
$WP plugin install woocommerce dokan-lite redis-cache --activate
$WP redis enable || true
$WP language plugin install woocommerce dokan-lite --all pt_BR || true
$WP language theme install storefront pt_BR || true

$WP option update woocommerce_default_country "BR:GO"
$WP option update woocommerce_currency "BRL"
$WP option update woocommerce_currency_pos "left_space"
$WP option update woocommerce_price_thousand_sep "."
$WP option update woocommerce_price_decimal_sep ","
$WP option update woocommerce_onboarding_profile '{"skipped":true}' --format=json
$WP option update woocommerce_coming_soon "no"
$WP option update woocommerce_enable_guest_checkout "yes"
$WP option update woocommerce_cod_settings '{"enabled":"yes","title":"Pagamento na entrega (teste)"}' --format=json

for slug in post page; do
  $WP post list --post_type=$slug --name=hello-world --field=ID | xargs -r $WP post delete --force
  $WP post list --post_type=$slug --name=sample-page --field=ID | xargs -r $WP post delete --force
done

$WP eval-file /scripts/seed.php
chown -R www-data:www-data wp-content

echo
echo "Pronto: $WP_URL  (admin: $WP_ADMIN_USER / $WP_ADMIN_PASSWORD)"
