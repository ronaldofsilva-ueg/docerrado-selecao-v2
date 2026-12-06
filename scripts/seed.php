<?php

$dados = json_decode( file_get_contents( '/seed/dados.json' ), true );
$dir   = '/seed/imagens/';

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

function dc_imagem( $arquivo, $pai = 0 ) {
	global $dir;
	$existente = get_posts( array( 'post_type' => 'attachment', 'meta_key' => '_dc_seed', 'meta_value' => $arquivo, 'fields' => 'ids', 'numberposts' => 1 ) );
	if ( $existente ) {
		return (int) $existente[0];
	}
	$tmp = wp_tempnam( $arquivo );
	copy( $dir . $arquivo, $tmp );
	$id = media_handle_sideload( array( 'name' => $arquivo, 'tmp_name' => $tmp ), $pai );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( $arquivo . ': ' . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_dc_seed', $arquivo );
	return (int) $id;
}

foreach ( $dados['categorias'] as $c ) {
	if ( ! term_exists( $c['slug'], 'product_cat' ) ) {
		wp_insert_term( $c['nome'], 'product_cat', array( 'slug' => $c['slug'] ) );
	}
}

$produtores = array();
foreach ( $dados['produtores'] as $p ) {
	$user = get_user_by( 'login', $p['login'] );
	$uid  = $user ? $user->ID : wp_insert_user( array(
		'user_login'   => $p['login'],
		'user_email'   => $p['email'],
		'user_pass'    => $p['senha'],
		'display_name' => $p['loja'],
		'role'         => 'seller',
	) );
	if ( is_wp_error( $uid ) ) {
		WP_CLI::warning( $p['login'] . ': ' . $uid->get_error_message() );
		continue;
	}
	$perfil = array(
		'store_name' => $p['loja'],
		'phone'      => $p['telefone'],
		'show_email' => 'no',
		'address'    => array(
			'street_1' => $p['endereco'],
			'city'     => $p['municipio'],
			'zip'      => $p['cep'],
			'country'  => 'BR',
			'state'    => 'GO',
		),
		'gravatar'   => dc_imagem( $p['avatar'] ),
		'banner'     => dc_imagem( $p['capa'] ),
	);
	update_user_meta( $uid, 'dokan_profile_settings', $perfil );
	update_user_meta( $uid, 'dokan_store_name', $p['loja'] );
	update_user_meta( $uid, 'dokan_enable_selling', 'yes' );
	update_user_meta( $uid, 'dokan_publishing', 'yes' );
	$produtores[ $p['login'] ] = $uid;
	WP_CLI::log( 'Produtor: ' . $p['loja'] );
}

foreach ( $dados['clientes'] as $c ) {
	if ( get_user_by( 'login', $c['login'] ) ) {
		continue;
	}
	$uid = wp_insert_user( array(
		'user_login' => $c['login'],
		'user_email' => $c['email'],
		'user_pass'  => $c['senha'],
		'first_name' => $c['nome'],
		'last_name'  => $c['sobrenome'],
		'role'       => 'customer',
	) );
	$cliente = new WC_Customer( $uid );
	$cliente->set_billing_first_name( $c['nome'] );
	$cliente->set_billing_last_name( $c['sobrenome'] );
	$cliente->set_billing_email( $c['email'] );
	$cliente->set_billing_address_1( $c['endereco'] );
	$cliente->set_billing_city( $c['cidade'] );
	$cliente->set_billing_state( $c['estado'] );
	$cliente->set_billing_postcode( $c['cep'] );
	$cliente->set_billing_country( 'BR' );
	$cliente->save();
	WP_CLI::log( 'Cliente: ' . $c['login'] );
}

foreach ( $dados['produtos'] as $d ) {
	if ( wc_get_product_id_by_sku( $d['sku'] ) ) {
		continue;
	}
	$produto = new WC_Product_Simple();
	$produto->set_name( $d['nome'] );
	$produto->set_sku( $d['sku'] );
	$produto->set_regular_price( $d['preco'] );
	if ( ! empty( $d['preco_promocional'] ) ) {
		$produto->set_sale_price( $d['preco_promocional'] );
	}
	$produto->set_short_description( $d['resumo'] );
	$produto->set_description( $d['descricao'] );
	$produto->set_manage_stock( true );
	$produto->set_stock_quantity( $d['estoque'] );
	if ( ! empty( $d['peso'] ) ) {
		$produto->set_weight( $d['peso'] );
	}
	$termo = get_term_by( 'slug', $d['categoria'], 'product_cat' );
	if ( $termo ) {
		$produto->set_category_ids( array( $termo->term_id ) );
	}
	$produto->set_status( 'publish' );
	$id = $produto->save();
	wp_update_post( array( 'ID' => $id, 'post_author' => $produtores[ $d['produtor'] ] ?? 1 ) );
	$imagem = dc_imagem( $d['imagem'], $id );
	if ( $imagem ) {
		set_post_thumbnail( $id, $imagem );
	}
	WP_CLI::log( 'Produto: ' . $d['nome'] );
}

foreach ( $dados['pedidos'] as $i => $p ) {
	$chave = 'dc_seed_pedido_' . $i;
	if ( get_option( $chave ) ) {
		continue;
	}
	$cliente = get_user_by( 'login', $p['cliente'] );
	$pedido  = wc_create_order( array( 'customer_id' => $cliente->ID ) );
	foreach ( $p['itens'] as $item ) {
		$pedido->add_product( wc_get_product( wc_get_product_id_by_sku( $item[0] ) ), $item[1] );
	}
	$wc_cliente = new WC_Customer( $cliente->ID );
	$pedido->set_address( $wc_cliente->get_billing(), 'billing' );
	$pedido->set_address( $wc_cliente->get_billing(), 'shipping' );
	$pedido->set_payment_method( 'cod' );
	$pedido->calculate_totals();
	$pedido->save();
	if ( function_exists( 'dokan' ) && isset( dokan()->order ) && method_exists( dokan()->order, 'maybe_split_orders' ) ) {
		dokan()->order->maybe_split_orders( $pedido->get_id() );
	}
	$pedido->update_status( $p['status'] );
	update_option( $chave, $pedido->get_id(), false );
	WP_CLI::log( 'Pedido: #' . $pedido->get_id() );
}

WP_CLI::success( 'Dados de teste carregados.' );
