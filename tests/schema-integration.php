<?php
/**
 * 読み取り専用の統合テスト。
 * wp --path=<WordPress> eval-file tests/schema-integration.php
 * 設定と投稿メタはフィルターで置き換え、データベースへ保存しない。
 */
if ( PHP_SAPI !== 'cli' || ! defined( 'WP_CLI' ) ) { exit; }
require_once KSAS_ASD_PATH . 'includes/post-schema-settings.php';
// 試験中のデータベース問い合わせを接続単位で制限する（MariaDB）。
global $wpdb;
if ( false === $wpdb->query( 'SET SESSION max_statement_time = 10' ) ) {
	throw new RuntimeException( 'データベース問い合わせの時間制限を設定できません。' );
}

function ksas_test_assert( $condition, $message ) {
	if ( ! $condition ) { throw new RuntimeException( $message ); }
	echo "PASS: " . $message . "\n";
}

$ids = get_posts( [ 'post_type' => 'post', 'post_status' => 'publish', 'fields' => 'ids', 'numberposts' => 1 ] );
if ( ! $ids ) { throw new RuntimeException( '公開済みの投稿が必要です。' ); }
$post_id = (int) $ids[0];
$fixture = get_post( $post_id );
global $wp_query;
$wp_query = new WP_Query();
$wp_query->queried_object = $fixture;
$wp_query->queried_object_id = $post_id;
$wp_query->is_singular = true;
$wp_query->is_single = true;

$test_options = [ 'ksas_post_types' => [ 'post' ], 'ksas_display_on_home' => 0, 'ksas_article_type' => 'article', 'ksas_schema_post_types' => [], 'ksas_schema_mode' => 'author_detailed', 'ksas_schema_plugin_enable' => 1 ];
foreach ( array_keys( $test_options ) as $name ) {
	add_filter( 'pre_option_' . $name, function () use ( &$test_options, $name ) { return $test_options[ $name ]; } );
}
$override = '';
add_filter( 'get_post_metadata', function ( $value, $id, $key, $single ) use ( &$override, $post_id ) {
	return ( (int) $id === $post_id && '_ksas_content_schema_type' === $key ) ? [ $override ] : $value;
}, 10, 4 );

ksas_test_assert( 'article' === ksas_resolve_content_schema(), '既存の共通設定を継承' );
$test_options['ksas_post_types'] = [];
ksas_test_assert( 'none' === ksas_resolve_content_schema(), '従来の表示対象外は出力しない' );
$test_options['ksas_schema_post_types'] = [ 'post' => 'newsarticle' ];
ksas_test_assert( 'newsarticle' === ksas_resolve_content_schema(), 'ボックス対象外でも投稿タイプ設定が有効' );
ksas_test_assert( ! ksas_should_display_author(), 'スキーマ設定はボックス表示を有効化しない' );
$json = ksas_schema_author_block( 'author_simple' );
ksas_test_assert( false !== strpos( $json, '"@type": "NewsArticle"' ), 'NewsArticle の JSON-LD が生成される' );
$override = 'webpage';
ksas_test_assert( 'webpage' === ksas_resolve_content_schema(), '個別設定が投稿タイプ設定に優先' );
ksas_test_assert( false !== strpos( ksas_schema_author_block( 'author_simple' ), '"@type": "WebPage"' ), '個別設定の WebPage が出力される' );
$override = 'none';
ksas_test_assert( 'none' === ksas_resolve_content_schema() && ksas_is_schema_explicitly_disabled(), '個別の出力しない設定が優先' );
ksas_test_assert( '' === ksas_schema_author_block( 'author_simple' ), '出力しない場合は著者 JSON-LD が空' );
ob_start(); ksas_output_plugin_schema(); $plugin_schema = ob_get_clean();
ksas_test_assert( '' === $plugin_schema, '出力しない場合はプラグイン情報も出力しない' );
$html = ksas_render_author_html( (int) $fixture->post_author );
ksas_test_assert( '' !== $html && ! preg_match( '/\b(?:itemscope|itemtype|itemprop)\b/i', $html ), '著者ボックスは表示し、Microdata は出力しない' );
$override = 'article';
$test_options['ksas_schema_post_types'] = [ 'post' => 'none' ];
ksas_test_assert( 'article' === ksas_resolve_content_schema() && ! ksas_is_schema_explicitly_disabled(), '個別設定で投稿タイプの出力停止を上書き' );
$override = '';
ksas_test_assert( ksas_is_schema_explicitly_disabled(), '投稿タイプの出力停止を継承' );
$override = 'invalid';
$test_options['ksas_schema_post_types'] = [];
$test_options['ksas_post_types'] = [ 'post' ];
ksas_test_assert( 'article' === ksas_resolve_content_schema(), '不正な個別値は共通設定に戻る' );

// save_post の対象コールバックだけを実行し、メタデータの更新は横取りする。
$save = null;
foreach ( $GLOBALS['wp_filter']['save_post']->callbacks as $callbacks ) {
	foreach ( $callbacks as $entry ) {
		if ( $entry['function'] instanceof Closure ) {
			$r = new ReflectionFunction( $entry['function'] );
			if ( substr( $r->getFileName(), -strlen( 'post-schema-settings.php' ) ) === 'post-schema-settings.php' ) { $save = $entry['function']; }
		}
	}
}
ksas_test_assert( $save instanceof Closure, '個別設定の保存処理が登録される' );
$writes = [];
add_filter( 'update_post_metadata', function ( $check, $id, $key, $value ) use ( &$writes ) { $writes[] = [ 'update', $id, $key, $value ]; return true; }, 10, 4 );
add_filter( 'delete_post_metadata', function ( $check, $id, $key ) use ( &$writes ) { $writes[] = [ 'delete', $id, $key ]; return true; }, 10, 3 );
$admins = get_users( [ 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ] );
if ( ! $admins ) { throw new RuntimeException( '管理者ユーザーが必要です。' ); }
wp_set_current_user( (int) $admins[0] );
$_POST['ksas_post_schema_nonce'] = wp_create_nonce( 'ksas_save_post_schema' );
$_POST['ksas_content_schema_type'] = 'newsarticle';
$save( $post_id, $fixture );
ksas_test_assert( isset( $writes[0] ) && $writes[0][0] === 'update' && $writes[0][3] === 'newsarticle', '正規の個別設定を保存' );
$writes = [];
$_POST['ksas_content_schema_type'] = '';
$save( $post_id, $fixture );
ksas_test_assert( isset( $writes[0] ) && $writes[0][0] === 'delete', '継承に戻すと個別設定を削除' );
$writes = [];
$_POST['ksas_content_schema_type'] = 'invalid';
$save( $post_id, $fixture );
ksas_test_assert( [] === $writes, '不正な値は保存しない' );
$_POST['ksas_content_schema_type'] = 'article';
$_POST['ksas_post_schema_nonce'] = 'invalid';
$save( $post_id, $fixture );
ksas_test_assert( [] === $writes, '不正な nonce では保存しない' );
wp_set_current_user( 0 );
$_POST['ksas_post_schema_nonce'] = wp_create_nonce( 'ksas_save_post_schema' );
$save( $post_id, $fixture );
ksas_test_assert( [] === $writes, '編集権限がなければ保存しない' );
echo "すべてのテストに合格しました。\n";
