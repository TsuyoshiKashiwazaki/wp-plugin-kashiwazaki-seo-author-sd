<?php
/** 投稿ごとの構造化データ設定。 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'add_meta_boxes', function ( $post_type ) {
	$type = get_post_type_object( $post_type );
	if ( ! $type || ! $type->public || 'attachment' === $post_type ) { return; }
	add_meta_box( 'ksas-content-schema', __( '著者スキーマ設定', 'kashiwazaki-seo-author-sd' ), 'ksas_render_post_schema_meta_box', $post_type, 'side', 'default', [ '__block_editor_compatible_meta_box' => true ] );
} );

function ksas_is_posts_index_page( int $post_id ): bool {
	return $post_id > 0
		&& 'page' === get_option( 'show_on_front' )
		&& $post_id === (int) get_option( 'page_for_posts' )
		&& 'page' === get_post_type( $post_id );
}

function ksas_render_post_schema_meta_box( $post ) {
	if ( ksas_is_posts_index_page( (int) $post->ID ) ) {
		?><p><?php esc_html_e( 'この固定ページは「投稿ページ」に指定されているため、個別の構造化データ設定は適用されません。投稿一覧の出力は、基本設定の「著者ボックスを表示するページ」のホームページの設定と、スキーマ設定の「共通のスキーマタイプ」に従います。', 'kashiwazaki-seo-author-sd' ); ?></p><?php
		return;
	}
	$value = get_post_meta( $post->ID, '_ksas_content_schema_type', true );
	$options = [ '' => __( '投稿タイプの設定に従う', 'kashiwazaki-seo-author-sd' ) ] + ksas_content_schema_types() + [ 'none' => __( '構造化データを出力しない', 'kashiwazaki-seo-author-sd' ) ];
	wp_nonce_field( 'ksas_save_post_schema', 'ksas_post_schema_nonce' );
	?>
	<p><label for="ksas-content-schema-type"><?php esc_html_e( 'このページの構造化データ', 'kashiwazaki-seo-author-sd' ); ?></label></p>
	<select id="ksas-content-schema-type" name="ksas_content_schema_type">
		<?php foreach ( $options as $key => $label ) : ?>
			<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $value, $key ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?>
	</select>
	<p><?php esc_html_e( '著者ボックスの表示設定とは別です。構造化データの出力モードが「出力しない」の場合は出力されません。', 'kashiwazaki-seo-author-sd' ); ?></p>
	<?php
}

add_action( 'save_post', function ( $post_id, $post ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
	if ( ! isset( $_POST['ksas_post_schema_nonce'], $_POST['ksas_content_schema_type'] ) || ! is_string( $_POST['ksas_post_schema_nonce'] ) || ! is_string( $_POST['ksas_content_schema_type'] ) ) { return; }
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ksas_post_schema_nonce'] ) ), 'ksas_save_post_schema' ) ) { return; }
	$type = get_post_type_object( $post->post_type );
	if ( ! $type || ! $type->public || 'attachment' === $post->post_type ) { return; }
	if ( ksas_is_posts_index_page( (int) $post_id ) ) { return; }
	$value = sanitize_key( wp_unslash( $_POST['ksas_content_schema_type'] ) );
	if ( '' === $value ) {
		delete_post_meta( $post_id, '_ksas_content_schema_type' );
	} elseif ( 'none' === $value || isset( ksas_content_schema_types()[ $value ] ) ) {
		update_post_meta( $post_id, '_ksas_content_schema_type', $value );
	}
}, 10, 2 );
